<h2>Course detail</h2>

<dl>
    <dt>Course Code: </dt>
    <dd>{{ $viewing->course_code }}</dd>

    <dt>Course name: </dt>
    <dd>{{ $viewing->course_name }}</dd>

    <dt>Credits: </dt>
    <dd>{{ $viewing->credit_hours }}</dd>

    <dt>semester: </dt>
    <dd>{{ $viewing->semester }}</dd>
</dl>

<a href="{{ route('dashboard') }}">Cancel</a>
<a href="{{ route('courses.edit', $viewing->id) }}">Edit</a>
