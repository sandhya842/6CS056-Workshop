
<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
</head>
<body>

    <h1>Courses</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('courses.create') }}">Create Course</a>

    <hr>

    @forelse($courses as $course)

        <h3>{{ $course->name }}</h3>

        <p>{{ $course->description }}</p>

        @if($course->user)
            <p>Created by: {{ $course->user->name }}</p>
        @endif

        <a href="{{ route('courses.show', $course->id) }}">View</a>

        <a href="{{ route('courses.edit', $course->id) }}">Edit</a>

        <form action="{{ route('courses.destroy', $course->id) }}"
              method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>

        <hr>

    @empty

        <p>No courses found. Create your first course!</p>

    @endforelse

</body>
</html>
