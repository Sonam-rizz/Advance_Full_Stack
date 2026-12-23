@props(['name', 'label', 'value' => ''])

<div class="mb-4">
    <label class="mb-1 block text-sm font-medium text-gray-700" for="{{ $name }}">{{ $label }}</label>
    <textarea class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
