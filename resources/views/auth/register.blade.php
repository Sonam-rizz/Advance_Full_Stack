<x-layouts.app title="User Registration">
    <section class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="mb-6 text-2xl font-bold">User Registration</h1>

    <form action="{{ route('users.register') }}" method="POST" novalidate class="space-y-4">

    @csrf

    <label class="mb-1 block text-sm font-medium text-gray-700" for="name">Name</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" id="name" type="text" name="name" value="{{ old('name') }}" required>
    @error('name')
        <p class="text-sm text-red-700">{{ $message }}</p>
    @enderror

    <label class="mb-1 block text-sm font-medium text-gray-700" for="register-email">Email</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" id="register-email" type="email" name="email" value="{{ old('email') }}" required>
    @error('email')
        <p class="text-sm text-red-700">{{ $message }}</p>
    @enderror

    <label class="mb-1 block text-sm font-medium text-gray-700" for="register-password">Password</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" id="register-password" type="password" name="password" required>
    @error('password')
        <p class="text-sm text-red-700">{{ $message }}</p>
    @enderror

    <label class="mb-1 block text-sm font-medium text-gray-700" for="password-confirmation">Password Confirmation</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" id="password-confirmation" type="password" name="password_confirmation" required>
    @error('password_confirmation')
        <p class="text-sm text-red-700">{{ $message }}</p>
    @enderror


    <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Register</button>
    <a class="block text-sm text-blue-700 hover:underline" href="{{ route('login') }}">Already have an account? Login</a>

    </form>
    </section>

</x-layouts.app>
