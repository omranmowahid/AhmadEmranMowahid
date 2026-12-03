<table border="1">
    <thead>
        <tr>
            <th>NO</th>
            <th>code</th>
            <th>course</th>
            <th>credits</th>
            <th>semester</th>
            <th>registered</th>
            <th>actions</th>
        </tr>
    </thead>

    <tbody>
        {{$courses->total()}}
        @forelse($courses as $course)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $course->course_code }}</td>
                <td>{{ $course->course_name }}</td>
                <td>{{ $course->credit_hours }}</td>
                <td>{{ $course->semester }}</td>
                <td>{{ $course->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('courses.edit', $course->id) }}">Edit</a>
                    <a href="{{ route('courses.show', $course->id) }}">View</a>
                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('You want to delete');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No course Registered Yet</td>
            </tr>
        @endforelse

    </tbody>
</table>
@if($courses->hasPages())
    {{ $courses->links('pagination::bootstrap-5') }}
@endif