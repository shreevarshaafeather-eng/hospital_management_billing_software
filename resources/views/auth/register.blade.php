<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhysioHospital - Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-lg rounded-2xl w-full max-w-md p-8 border border-gray-200">
        <div class="text-center mb-6">
            <div class="flex items-center justify-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 12h3l3 8 4-16 3 8h3"></path>
                </svg>
                <h1 class="text-xl font-semibold text-gray-800">PhysioHospital</h1>
            </div>
            <h2 class="text-lg font-bold text-gray-700">Create Account</h2>
            <p class="text-sm text-gray-500">Fill your details to register</p>
        </div>

        <div class="flex mb-6">
            <a href="{{ route('login') }}" class="flex-1 bg-gray-100 text-gray-500 font-semibold py-2 rounded-l-lg hover:bg-gray-200 text-center">Sign In</a>
            <button class="flex-1 bg-gray-200 text-gray-700 font-semibold py-2 rounded-r-lg focus:outline-none">Sign Up</button>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input type="text" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <button type="submit"
                    class="w-full bg-blue-800 text-white font-semibold py-2 rounded-lg hover:bg-blue-900 transition">
                Sign Up
            </button>
        </form>
    </div>

</body>
</html>
