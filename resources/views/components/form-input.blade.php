@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="mb-4">
    <label class="mb-1 block text-sm font-medium text-gray-700" for="{{ $name }}">{{ $label }}</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes }}>
    @error($name)
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
