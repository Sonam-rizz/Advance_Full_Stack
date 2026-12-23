<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div><h1 class="text-2xl font-bold">Students</h1><p class="mt-1 text-gray-600">Browse and manage student records.</p></div>
        <a href="{{ route('students.create') }}" class="inline-flex justify-center rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Create Student</a>
    </div>

    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
    <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end">
        <div class="w-full sm:max-w-md"><label class="mb-1 block text-sm font-medium text-gray-700" for="student-search">Search students</label>
        <input class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="search" id="student-search" name="search" placeholder="Search students..."></div>
        <button type="button" id="search-button" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Search</button>
    </div>

    <div class="overflow-x-auto">
    <table class="w-full min-w-[700px] border-collapse text-left text-sm">
        <thead>
            <tr>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">ID</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Name</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Email</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Phone</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Date of Birth</th>
                <th class="border-b bg-gray-100 px-4 py-3 font-semibold">Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
        </tbody>
    </table>
    </div>

    <div id="student-pagination" class="mt-4 flex flex-wrap gap-2"></div>
    </section>
</x-layouts.app>
