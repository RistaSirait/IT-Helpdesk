<!DOCTYPE html> 
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="min-h-screen bg-[#F3F7F5]">

<!-- Header -->
<header class="bg-[#0F6D3B] shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between text-white">
        <div class="flex items-center gap-3">
            <img src="/images/logo-ptpn4.png" class="w-10 h-10 object-contain bg-white rounded-full p-1">
            <span class="font-semibold text-sm sm:text-base leading-tight">
                PT PERKEBUNAN NUSANTARA IV REGIONAL II
            </span>
        </div>

        <button class="sm:hidden focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>
</header>

<!-- Login Card -->
<div class="flex items-center justify-center min-h-[calc(100vh-64px)] px-4">
    <div class="bg-white shadow-xl rounded-xl w-full max-w-md p-8">
        <div class="text-center mb-6">
            <img src="/images/logo-ptpn4.png" alt="Logo PTPN IV" class="mx-auto w-20 mb-3">
            <h2 class="text-xl font-bold text-[#0F6D3B]">Login Admin</h2>
            <p class="text-sm text-gray-500">IT Helpdesk</p>
            <p class="text-sm text-gray-500">PTPN IV REGIONAL II</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Username -->
            <div class="mb-4">
                <label class="text-sm text-gray-600">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" name="username"
                           class="w-full border rounded-lg pl-10 pr-3 py-2 focus:ring focus:ring-[#0F6D3B]/30 focus:border-[#0F6D3B]"
                           placeholder="Masukkan username"
                           required>
                </div>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="text-sm text-gray-600">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>

                    <input type="password" name="password" id="password"
                           class="w-full border rounded-lg pl-10 pr-10 py-2 focus:ring focus:ring-[#0F6D3B]/30 focus:border-[#0F6D3B]"
                           placeholder="Masukkan password"
                           required>

                    <button type="button"
                        onclick="togglePassword()"
                        class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-[#0F6D3B]">
                        <i class="fa-solid fa-eye-slash" id="eyeIcon"></i> 
                    </button>
                </div>
            </div>

            <button class="w-full bg-[#0F6D3B] hover:bg-[#0B5A30] text-white py-2 rounded-lg font-semibold transition">
                Login Sekarang
            </button>
        </form>

        <div class="my-4 text-center text-sm text-gray-400">atau</div>

        <a href="{{ route('google.login') }}"
           class="flex items-center justify-center gap-2 border rounded-lg py-2 hover:bg-[#E6F4ED] transition">
            <img src="https://www.svgrepo.com/show/355037/google.svg" class="w-5">
            <span class="text-sm text-gray-700">Sign in with Google</span>
        </a>
        
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');

    if (input.type === "password") {
        input.type = "text"; 
        icon.classList.replace("fa-eye-slash", "fa-eye");
    } else {
        input.type = "password"; 
        icon.classList.replace("fa-eye", "fa-eye-slash");
    }
}
</script>

</body>
</html>
