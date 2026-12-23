<x-layouts.app title="Edit Student">
    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold">Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        
        <x-students.form :student="$student" />

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Update Student</button>
            <a class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-100" href="{{ route('students.show', $student) }}">Cancel</a>
        </div>

    </form>
    </section>

</x-layouts.app>
