@extends('layouts.auth')

@section('title', 'Register - Talenavi')

@section('content')
<!-- Mobile title: white, Desktop title: dark -->
<h2 class="text-[20px] lg:text-[24px] font-medium lg:font-bold text-center text-white lg:text-black mb-6 lg:mb-10" style="line-height: 100%;">Buat Akun Baru</h2>

<form id="registerForm" class="w-full max-w-[367px] flex flex-col gap-4" onsubmit="handleRegister(event)">
    
    <div>
        <!-- Label hidden on mobile -->
        <label for="name" class="hidden lg:block text-xs font-bold text-black mb-1.5 ml-1">Nama Lengkap</label>
        <input type="text" id="name" name="name" 
            class="w-full px-4 py-3 rounded-lg border lg:bg-white bg-transparent border-gray-400 lg:border-gray-200 text-white lg:text-black text-sm focus:ring-1 focus:ring-gray-300 focus:border-gray-300 outline-none placeholder-gray-300 lg:placeholder-gray-400"
            placeholder="Masukkan nama Anda">
        <p id="nameError" class="text-red-500 text-xs mt-1.5 ml-1 hidden">Nama wajib diisi.</p>
    </div>

    <div>
        <!-- Label hidden on mobile -->
        <label for="email" class="hidden lg:block text-xs font-bold text-black mb-1.5 ml-1">Email</label>
        <input type="email" id="email" name="email" 
            class="w-full px-4 py-3 rounded-lg border lg:bg-white bg-transparent border-gray-400 lg:border-gray-200 text-white lg:text-black text-sm focus:ring-1 focus:ring-gray-300 focus:border-gray-300 outline-none placeholder-gray-300 lg:placeholder-gray-400"
            placeholder="Enter your email">
        <p id="emailError" class="text-red-500 text-xs mt-1.5 ml-1 hidden">Format email tidak valid.</p>
    </div>

    <div>
        <!-- Label hidden on mobile -->
        <label for="password" class="hidden lg:block text-xs font-bold text-black mb-1.5 ml-1">Password</label>
        <input type="password" id="password" name="password" 
            class="w-full px-4 py-3 rounded-lg border lg:bg-white bg-transparent border-gray-400 lg:border-gray-200 text-white lg:text-black text-sm focus:ring-1 focus:ring-gray-300 focus:border-gray-300 outline-none placeholder-gray-300 lg:placeholder-gray-400"
            placeholder="Enter your password">
        <p id="passwordError" class="text-red-500 text-xs mt-1.5 ml-1 hidden">Password minimal 6 karakter.</p>
    </div>

    <div>
        <!-- Label hidden on mobile -->
        <label for="password_confirmation" class="hidden lg:block text-xs font-bold text-black mb-1.5 ml-1">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" 
            class="w-full px-4 py-3 rounded-lg border lg:bg-white bg-transparent border-gray-400 lg:border-gray-200 text-white lg:text-black text-sm focus:ring-1 focus:ring-gray-300 focus:border-gray-300 outline-none placeholder-gray-300 lg:placeholder-gray-400"
            placeholder="Ulangi password">
        <p id="confirmError" class="text-red-500 text-xs mt-1.5 ml-1 hidden">Password tidak cocok.</p>
    </div>

    <button type="submit" id="btnSubmit"
        class="w-full h-[46px] btn-brand hover:opacity-90 text-white font-medium rounded-lg shadow-sm transition-opacity text-sm mt-4">
        Register
    </button>
    
    <div class="text-center mt-4">
        <p class="text-[14px] font-medium" style="line-height: 140%;">
            <span class="text-blue-500 lg:text-blue-600">Sudah punya akun?</span> 
            <a href="/" class="text-white lg:text-black font-medium lg:font-bold lg:underline hover:underline ml-1">Masuk di sini</a>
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

    async function handleRegister(event) {
        event.preventDefault();
        
        const btn = document.getElementById('btnSubmit');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        
        const nameError = document.getElementById('nameError');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const confirmError = document.getElementById('confirmError');
        
        const name = nameInput.value.trim();
        const email = emailInput.value.trim();
        const password = passwordInput.value;
        const confirm = confirmInput.value;
        
        let isValid = true;

        if (!name) {
            nameError.classList.remove('hidden');
            nameInput.classList.add('border-red-500');
            isValid = false;
        } else {
            nameError.classList.add('hidden');
            nameInput.classList.remove('border-red-500');
        }
        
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

        if (password !== confirm) {
            confirmError.classList.remove('hidden');
            confirmInput.classList.add('border-red-500');
            isValid = false;
        } else {
            confirmError.classList.add('hidden');
            confirmInput.classList.remove('border-red-500');
        }
        
        if (isValid) {
            btn.disabled = true;
            btn.innerText = "Processing...";
            try {
                const res = await fetch('/api/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ name, email, password, password_confirmation: confirm })
                });
                const data = await res.json();
                if (res.ok) {
                    alert("Registrasi berhasil! Silakan login.");
                    window.location.href = '/';
                } else {
                    alert("Gagal: " + (data.message || "Email mungkin sudah digunakan."));
                }
            } catch (e) {
                alert("Koneksi gagal.");
            } finally {
                btn.disabled = false;
                btn.innerText = "Register";
            }
        }
    }
</script>
@endsection
