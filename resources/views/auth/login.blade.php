@extends('layouts.auth')

@section('title', 'Login - Talenavi')

@section('content')
<!-- Mobile title: white, Desktop title: dark -->
<h2 class="text-[24px] font-medium lg:font-bold text-center text-white lg:text-black mb-10" style="line-height: 100%;">Selamat Datang Kembali!</h2>

<form id="loginForm" class="w-full max-w-[367px] flex flex-col gap-4" onsubmit="handleLogin(event)">
    
    <div>
        <!-- Label hidden on mobile -->
        <label for="email" class="hidden lg:block text-xs font-bold text-black mb-1.5 ml-1">Email</label>
        <input type="email" id="email" name="email" 
            class="w-full px-4 py-3 rounded-lg border lg:bg-white bg-transparent border-gray-400 lg:border-gray-200 text-white lg:text-black text-sm focus:ring-1 focus:ring-gray-300 focus:border-gray-300 outline-none placeholder-gray-300 lg:placeholder-gray-400"
            placeholder="Enter your email">
        <p id="emailError" class="text-red-500 text-xs mt-1.5 ml-1 hidden">Email harus format valid.</p>
    </div>

    <div>
        <!-- Label hidden on mobile -->
        <label for="password" class="hidden lg:block text-xs font-bold text-black mb-1.5 ml-1">Password</label>
        <input type="password" id="password" name="password" 
            class="w-full px-4 py-3 rounded-lg border lg:bg-white bg-transparent border-gray-400 lg:border-gray-200 text-white lg:text-black text-sm focus:ring-1 focus:ring-gray-300 focus:border-gray-300 outline-none placeholder-gray-300 lg:placeholder-gray-400"
            placeholder="Enter your password">
        <p id="passwordError" class="text-red-500 text-xs mt-1.5 ml-1 hidden">Password minimal 6 karakter.</p>
    </div>

    <!-- Forgot Password link -->
    <div class="flex justify-end mt-[-8px]">
        <a href="#" class="text-[12px] text-white lg:text-black font-bold lg:font-bold hover:underline">Lupa Password?</a>
    </div>

    <button type="submit" 
        class="w-full h-[46px] btn-brand hover:opacity-90 text-white font-medium rounded-lg shadow-sm transition-opacity text-sm mt-4">
        Sign In
    </button>
    
    <div class="text-center mt-6">
        <p class="text-[14px] font-medium" style="line-height: 140%;">
            <span class="text-blue-500 lg:text-blue-600">Belum punya akun?</span> 
            <a href="/register" class="text-white lg:text-black font-medium lg:font-bold lg:underline hover:underline ml-1">Daftar di sini</a>
        </p>
    </div>
</form>
@endsection

@section('scripts')
<script>
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    async function handleLogin(event) {
        event.preventDefault();
        
        const btn = event.target.querySelector('button[type="submit"]');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        
        const email = emailInput.value.trim();
        const password = passwordInput.value;
        
        let isValid = true;
        
        if (!validateEmail(email)) {
            emailError.classList.remove('hidden');
            emailInput.classList.add('border-red-500');
            isValid = false;
        } else {
            emailError.classList.add('hidden');
            emailInput.classList.remove('border-red-500');
        }
        
        if (password.length < 6) {
            passwordError.classList.remove('hidden');
            passwordInput.classList.add('border-red-500');
            isValid = false;
        } else {
            passwordError.classList.add('hidden');
            passwordInput.classList.remove('border-red-500');
        }
        
        if (isValid) {
            btn.disabled = true;
            btn.innerText = "Signing in...";
            try {
                const res = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });
                
                if (res.ok) {
                    localStorage.setItem('userEmail', email);
                    localStorage.setItem('loginTime', new Date().toISOString());
                    
                    alert("Login berhasil!");
                    console.log("Login berhasil");
                    window.location.href = '/todos';
                } else {
                    alert("Gagal: Email atau password salah.");
                }
            } catch (e) {
                alert("Koneksi bermasalah.");
            } finally {
                btn.disabled = false;
                btn.innerText = "Sign In";
            }
        }
    }
</script>
@endsection
