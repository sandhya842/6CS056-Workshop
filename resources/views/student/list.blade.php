<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <br><br>

    <input
        type="text"
        id="student-search"
        placeholder="Search students..."
    >

    <br><br>

    <div
        id="students-results"
        data-url="{{ route('students.index') }}"
    >
        @include('partials.student-list', ['students' => $students])
    </div>

</x-layouts.app>