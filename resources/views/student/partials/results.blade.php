@forelse($students as $student)
    <tr class="border-b border-gray-200 hover:bg-gray-50">
        <td class="whitespace-nowrap px-4 py-3">{{ $student->id }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $student->name }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $student->email }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $student->phone }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $student->date_of_birth }}</td>

        <td class="whitespace-nowrap px-4 py-3">
            <a class="text-blue-700 hover:underline" href="{{ route('students.show', $student) }}">View</a>
            <a class="ml-2 text-blue-700 hover:underline" href="{{ route('students.edit', $student) }}">Edit</a>

            <x-delete-form :action="route('students.destroy', $student)" />
        </td>
    </tr>
@empty
    <tr>
        <td class="px-4 py-6 text-center text-gray-500" colspan="6">No students found.</td>
    </tr>
@endforelse
