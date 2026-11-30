<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Course
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h1>Create Course</h1>

                <form action="{{ route('courses.store') }}" method="POST">
                    @csrf

                    @include('courses._form')

                    <button type="submit" class="btn">
                        Create Course
                    </button>

                    <a href="{{ route('courses.index') }}">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>