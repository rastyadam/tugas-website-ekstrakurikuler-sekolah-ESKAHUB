@extends('student.layouts.app')

@section('title', 'Ganti Password - EskaHub')

@section('content')
<div class="min-h-screen bg-slate-50 px-4 py-6 font-sans text-slate-800 sm:px-6 md:px-8 md:py-10">
    <div class="mx-auto max-w-xl">
        
        {{-- Tombol Kembali --}}
        <div class="mb-4">
            <a href="{{ route('student.profil') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 transition hover:text-slate-950">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Kembali ke Profil</span>
            </a>
        </div>

        {{-- Alert Sukses --}}
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-400 bg-emerald-50 px-4 py-3 text-emerald-700 shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        {{-- Alert Error --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-400 bg-red-50 px-4 py-3 text-red-700 shadow-sm">
                <div class="flex items-center gap-2 mb-1">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span class="text-sm font-bold">Terdapat kesalahan:</span>
                </div>
                <ul class="list-disc list-inside text-sm ml-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Card Form Ganti Password --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
            <div class="mb-6 border-b border-slate-100 pb-4">
                <h1 class="text-xl font-bold text-slate-900">Ganti Password</h1>
                <p class="mt-1 text-sm text-slate-500">Pastikan password baru kamu mudah diingat namun sulit ditebak.</p>
            </div>

            <form action="{{ route('student.password.update') }}" method="POST" class="space-y-5">
                @csrf
                
                {{-- Input Password Saat Ini --}}
                <div x-data="{ show: false }">
                    <label class="mb-2 block text-xs font-bold text-slate-800">
                        Password Saat Ini <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            :type="show ? 'text' : 'password'"
                            name="current_password"
                            required
                            placeholder="Masukkan password lama"
                            class="w-full rounded-xl border border-slate-300 bg-white pl-3.5 pr-11 py-2.5 text-sm font-medium text-slate-800 transition focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500"
                        >
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <i class="fa-solid text-sm" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                {{-- Input Password Baru --}}
                <div x-data="{ show: false }">
                    <label class="mb-2 block text-xs font-bold text-slate-800">
                        Password Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            :type="show ? 'text' : 'password'"
                            name="new_password"
                            required
                            minlength="8"
                            placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl border border-slate-300 bg-white pl-3.5 pr-11 py-2.5 text-sm font-medium text-slate-800 transition focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500"
                        >
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <i class="fa-solid text-sm" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                {{-- Input Konfirmasi Password Baru --}}
                <div x-data="{ show: false }">
                    <label class="mb-2 block text-xs font-bold text-slate-800">
                        Konfirmasi Password Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            :type="show ? 'text' : 'password'"
                            name="new_password_confirmation"
                            required
                            minlength="8"
                            placeholder="Ulangi password baru"
                            class="w-full rounded-xl border border-slate-300 bg-white pl-3.5 pr-11 py-2.5 text-sm font-medium text-slate-800 transition focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500"
                        >
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <i class="fa-solid text-sm" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-amber-500 py-3 text-sm font-bold text-white transition hover:bg-amber-600 active:scale-[0.98]">
                        <i class="fa-solid fa-shield-halved"></i>
                        Simpan Password Baru
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection