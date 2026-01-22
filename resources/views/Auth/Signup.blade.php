<!DOCTYPE html>
<html lang="en" data-theme="business">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Tailwind + DaisyUI -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/daisyui@2.51.5/dist/full.js"></script>
</head>

<body class="flex items-center justify-center min-h-screen bg-gradient-to-r">

    <form action="/register" method="POST" class="bg-white p-8 rounded-xl shadow-lg w-80">
        @csrf

        <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">
            Create Account 🚀
        </h2>

        <!-- Name -->
        <label class="block text-sm font-semibold text-gray-600 mb-1">Name</label>
        <input type="text" name="name"
            class="input input-bordered w-full mb-1 focus:outline-none focus:ring-2 focus:ring-green-400"
            placeholder="Enter your name" value="{{ old('name') }}" required />
        @error('name')
            <p class="text-red-500 text-sm mb-3">{{ $message }}</p>
        @enderror

        <!-- Email -->
        <label class="block text-sm font-semibold text-gray-600 mb-1">Email</label>
        <input type="email" name="email"
            class="input input-bordered w-full mb-1 focus:outline-none focus:ring-2 focus:ring-green-400"
            placeholder="Enter your email" value="{{ old('email') }}" required />
        @error('email')
            <p class="text-red-500 text-sm mb-3">{{ $message }}</p>
        @enderror

        <!-- Password -->
        <label class="block text-sm font-semibold text-gray-600 mb-1">Password</label>
        <input type="password" name="password"
            class="input input-bordered w-full mb-1 focus:outline-none focus:ring-2 focus:ring-green-400"
            placeholder="Create a password" required />
        @error('password')
            <p class="text-red-500 text-sm mb-3">{{ $message }}</p>
        @enderror

        <!-- Button -->
        <button class="btn w-full bg-green-600 hover:bg-green-700 text-white border-none mt-3">
            Register
        </button>

        <!-- Footer -->
        <p class="text-center text-sm text-gray-500 mt-4">
            Already have an account?
            <a href="/login" class="text-green-600 font-semibold hover:underline">
                Login
            </a>
        </p>
    </form>

</body>

</html>
