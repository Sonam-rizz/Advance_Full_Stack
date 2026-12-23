@forelse ($courses as $course)
    <tr class="border-b border-gray-200 hover:bg-gray-50">
        <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $course->name }}</td>
        <td class="px-4 py-3">{{ $course->description }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $course->fee }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active }}</td>
        <td class="whitespace-nowrap px-4 py-3">
            <a class="text-blue-700 hover:underline" href="{{ route('courses.show', $course) }}">View</a>
            <a class="ml-2 text-blue-700 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a>
            <x-delete-form :action="route('courses.destroy', $course)" />
        </td>
    </tr>
    @empty
    <tr>
        <td class="px-4 py-6 text-center text-gray-500" colspan="8">
            No Courses Found.
        </td>
    </tr>
@endforelse
