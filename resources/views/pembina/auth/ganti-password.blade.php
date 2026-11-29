<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - EskaHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-amber-100 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-amber-800">
                <i class="fa-solid fa-shield-halved"></i> Keamanan Akun EskaHub
            </span>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-900">Ganti Password</h1>
                <p class="mt-1.5 text-sm text-slate-500">
                    Demi keamanan akun, silakan perbarui password Anda sebelum melanjutkan.
                </p>
            </div>

            <form action="{{ route('pembina.password.update') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Input Password Lama --}}
                <div x-data="{ show: false }">
                    <label class="mb-1.5 block text-xs font-bold text-slate-800">Password Saat Ini</label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="kata_sandi_lama" required placeholder="Masukkan password saat ini"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-11 text-sm text-slate-800 outline-none transition-all focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <i class="fa-solid text-sm" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    @error('kata_sandi_lama')
                        <span class="mt-1.5 block text-xs font-medium text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Input Password Baru --}}
                <div x-data="{ show: false }">
                    <label class="mb-1.5 block text-xs font-bold text-slate-800">Password Baru</label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="kata_sandi" required minlength="8" placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-11 text-sm text-slate-800 outline-none transition-all focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <i class="fa-solid text-sm" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    @error('kata_sandi')
                        <span class="mt-1.5 block text-xs font-medium text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Input Konfirmasi Password --}}
                <div x-data="{ show: false }" class="pb-2">
                    <label class="mb-1.5 block text-xs font-bold text-slate-800">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="kata_sandi_confirmation" required minlength="8" placeholder="Ulangi password baru"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-11 text-sm text-slate-800 outline-none transition-all focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <i class="fa-solid text-sm" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-xl bg-amber-500 py-3.5 text-sm font-bold text-white shadow-xs transition hover:bg-amber-600 active:scale-[0.99]">
                    Simpan Password Baru
                </button>
            </form>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>