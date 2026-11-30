
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Course
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h1>Edit Course</h1>

                <form action="{{ route('courses.update', $course) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('courses._form')

                    <button type="submit" class="btn">
                        Update Course
                    </button>

                    <a href="{{ route('courses.show', $course) }}">Cancel</a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
