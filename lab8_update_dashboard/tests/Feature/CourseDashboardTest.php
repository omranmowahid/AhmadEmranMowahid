<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_lists_only_the_authenticated_users_courses(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        Course::create($this->courseData($user, ['course_code' => 'WD021']));
        Course::create($this->courseData($otherUser, ['course_code' => 'CS101']));

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('WD021')
            ->assertDontSee('CS101');
    }

    public function test_user_can_register_view_edit_and_delete_a_course(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('courses.store'), [
                'course_code' => ' wd021 ',
                'course_name' => 'Web Development',
                'credit_hours' => 3,
                'semester' => 'Spring 2026',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success', 'Course registered.');

        $course = Course::firstOrFail();
        $this->assertSame('WD021', $course->course_code);
        $this->assertSame($user->id, $course->user_id);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Course Details')
            ->assertSee('Web Development');

        $this->get(route('courses.edit', $course))
            ->assertOk()
            ->assertSee('Edit Course')
            ->assertSee('value="WD021"', false);

        $this->put(route('courses.update', $course), [
            'course_code' => 'WD021',
            'course_name' => 'Advanced Web Development',
            'credit_hours' => 4,
            'semester' => 'Fall 2026',
        ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success', 'Course updated.');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'user_id' => $user->id,
            'course_name' => 'Advanced Web Development',
            'credit_hours' => 4,
        ]);

        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success', 'Course deleted.');

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_user_cannot_view_edit_update_or_delete_another_users_course(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = Course::create($this->courseData($owner));

        $this->actingAs($otherUser)
            ->get(route('courses.show', $course))
            ->assertNotFound();

        $this->get(route('courses.edit', $course))
            ->assertNotFound();

        $this->put(route('courses.update', $course), [
            'course_code' => 'WD021',
            'course_name' => 'Attempted Change',
            'credit_hours' => 3,
            'semester' => 'Spring 2026',
        ])->assertNotFound();

        $this->delete(route('courses.destroy', $course))
            ->assertNotFound();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'course_name' => 'Introduction to Web Development',
        ]);
    }

    public function test_course_input_is_validated_and_codes_are_unique_per_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        Course::create($this->courseData($user, ['course_code' => 'WD021']));

        $this->actingAs($otherUser)
            ->post(route('courses.store'), [
                'course_code' => 'WD021',
                'course_name' => 'Web Development',
                'credit_hours' => 3,
                'semester' => 'Spring 2026',
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseCount('courses', 2);

        $this->actingAs($user)
            ->post(route('courses.store'), [
                'course_code' => ' wd021 ',
                'course_name' => 'Duplicate',
                'credit_hours' => 7,
                'semester' => 'Winter 2026',
            ])
            ->assertSessionHasErrors([
                'course_code',
                'credit_hours',
                'semester',
            ]);

        $this->assertDatabaseCount('courses', 2);
    }

    private function courseData(User $user, array $overrides = []): array
    {
        return array_merge([
            'user_id' => $user->id,
            'course_code' => 'WD021',
            'course_name' => 'Introduction to Web Development',
            'credit_hours' => 3,
            'semester' => 'Spring 2026',
        ], $overrides);
    }
}
