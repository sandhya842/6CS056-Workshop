
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Course Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h1>Course Details</h1>

                <p><strong>ID:</strong> {{ $course->id }}</p>
                <p><strong>Name:</strong> {{ $course->name }}</p>
                <p><strong>Description:</strong> {{ $course->description }}</p>
                <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
                <p><strong>Fee:</strong> {{ number_format($course->fee, 2) }}</p>
                <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
                <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

                @can('manage-course', $course)
                    <a href="{{ route('courses.edit', $course) }}" class="btn">
                        Edit Course
                    </a>
                @endcan

                <a href="{{ route('courses.index') }}">Back to Courses</a>

            </div>
        </div>
    </div>
</x-app-layout>
