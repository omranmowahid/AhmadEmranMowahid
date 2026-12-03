<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Validation\Rule;

class Coursecontroller extends Controller
{
    public function index(Request $request) {
        return $this->dashboard($request);
    }

    public function store(Request $request) {
        $data = $this->validatedData($request);
        $data['user_id'] = $request->user()->id;
        Course::create($data);
        return redirect()->route('dashboard')->with('success', 'Course registered successfuly');
    }

    public function show(Request $request, int $course_id) {
        $course = $this->ownedCourse($request, $course_id);
        return $this->dashboard($request, $course);
    }

    public function edit(Request $request, int $course_id) {
        $course = $this->ownedCourse($request, $course_id); 
        return $this->dashboard($request, null, $course);
    }

    public function update(Request $request, int $course_id) {
        $course = $this->ownedCourse($request, $course_id);
        $data = $this->validatedData($request, $course);
        $data['user_id'] = $request->user()->id;
        $course->update($data);
        return redirect()->route('dashboard')->with('success', 'Course registered successfuly');

    }

    public function destroy(Request $request, int $course_id) {
        $course = $this->ownedCourse($request, $course_id);
        $course->delete();
        return redirect()->route('dashboard')->with('success', 'Deleted successfuly');
    }

    private function validatedData(Request $request, ?Course $course=null) :array {
        $data = $request['course_code'];
        if(is_string($data)) {
            $request->merge([
                'course_code' => strtoupper(trim($request['course_code']))
            ]);
        }

        $unique = Rule::unique('courses', 'course_code')->where('user_id', $request->user()->id);

        if($course !== null) {
            $unique->ignore($course);
        }

        return $request->validate([
            'course_code' => ['required', 'string', 'max:20', $unique],
            'course_name' => ['required', 'string', 'max:150'], 
            'credit_hours' => ['required', 'integer', 'between:1,6'],
            'semester' => ['required', Rule::in(['Spring 2026', 'Fall 2026'])],
        ]);
    }

    private function ownedCourse(Request $request, int $course_id) :Course {
        return Course::where('user_id', $request->user()->id)->findOrFail($course_id);   
    }

    private function dashboard(Request $request, ?Course $viewing=null, ?Course $editing=null) {
        $courses = Course::where('user_id', $request->user()->id)->latest()->orderByDesc('id')->paginate(3);
        return view('dashboard', compact('courses', 'viewing', 'editing'));
    }
}
