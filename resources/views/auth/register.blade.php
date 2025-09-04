<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500">
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Register</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Name</label>
                <input type="text" name="name" required
                    class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Email</label>
                <input type="email" name="email" required
                    class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
            </div>
            <button type="submit"
                class="w-full bg-pink-600 text-white py-3 rounded-lg hover:bg-pink-700 transition">
                Register
            </button>
        </form>
        <p class="text-sm text-gray-600 mt-4 text-center">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-pink-600 hover:underline">Login</a>
        </p>
    </div>
</body>
</html>