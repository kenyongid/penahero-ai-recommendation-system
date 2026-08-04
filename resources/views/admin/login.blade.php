<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin — Penahero</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700&family=DM+Sans:opsz,wght@9..40,400;9..40,500&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<style>body{font-family:'DM Sans',sans-serif}.font-serif{font-family:'Cormorant Garamond',serif}</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#064E3B] via-[#0F766E] to-[#064E3B] flex items-center justify-center px-4">

<div class="w-full max-w-[400px] bg-white rounded-3xl shadow-2xl p-12">
  <div class="text-center mb-10">
    <div class="font-serif text-3xl font-bold tracking-[2px] uppercase text-[#064E3B] mb-2">
      PENA<span class="text-[#D4AF37]">HERO</span>
    </div>
    <p class="text-sm text-gray-400">Masuk ke Panel Admin</p>
  </div>

  @if(session('error'))
  <div class="bg-red-50 text-red-600 text-sm px-4 py-3 rounded-xl mb-5">{{ session('error') }}</div>
  @endif

  <form method="POST" action="{{ route('admin.login.post') }}" x-data="{ showPass: false }">
    @csrf
    <div class="mb-5">
      <label class="block text-xs font-medium text-gray-500 mb-2">Email</label>
      <input type="email" name="email" value="{{ old('email', 'admin@penahero.id') }}" required
             class="w-full px-4 py-3 rounded-xl border-[1.5px] @error('email') border-red-400 @else border-gray-200 @enderror bg-gray-50 text-sm text-gray-800 outline-none focus:border-[#0F766E] focus:bg-white transition-all"
             placeholder="admin@penahero.id">
      @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="mb-7 relative">
      <label class="block text-xs font-medium text-gray-500 mb-2">Password</label>
      <input :type="showPass ? 'text' : 'password'" name="password" required
             class="w-full px-4 py-3 pr-11 rounded-xl border-[1.5px] border-gray-200 bg-gray-50 text-sm text-gray-800 outline-none focus:border-[#0F766E] focus:bg-white transition-all"
             placeholder="••••••••">
      <button type="button" @click="showPass = !showPass"
              class="absolute right-3 top-[38px] text-gray-400 hover:text-gray-600 text-xs">
        <span x-text="showPass ? '🙈' : '👁️'"></span>
      </button>
    </div>

    <button type="submit" class="w-full py-3.5 bg-[#0F766E] text-white rounded-full text-sm font-medium hover:bg-[#064E3B] transition-all shadow-sm">
      Masuk ke Dashboard
    </button>
  </form>

  <p class="text-center text-xs text-gray-400 mt-6">
    Demo: <span class="font-mono text-gray-500">admin@penahero.id</span> / <span class="font-mono text-gray-500">penahero2025</span>
  </p>

  <div class="text-center mt-4">
    <a href="{{ route('home') }}" class="text-xs text-gray-400 hover:text-[#0F766E] transition-colors">← Kembali ke Situs</a>
  </div>
</div>

</body>
</html>
