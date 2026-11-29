@extends('pembina.layouts.app')

@section('title', 'Profil Pembina - EskaHub')

@section('content')
<div class="min-h-screen bg-slate-50 px-4 py-6 font-sans text-slate-800 sm:px-6 md:px-8 md:py-10">
    <div class="mx-auto max-w-5xl">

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

        {{-- Header Profil + Tombol Keluar --}}
        <div class="mb-6 flex flex-col gap-4 border-b border-slate-200/80 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 md:text-3xl">Profil Pembina</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola informasi pribadi dan keamanan akun Anda.</p>
            </div>

            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin keluar dari akun EskaHub?')" class="self-start sm:self-auto">
                @csrf
                <button type="submit" class="group inline-flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-xs transition-all duration-200 hover:border-red-200 hover:bg-red-50 hover:text-red-600 active:scale-[0.98]">
                    <span>Keluar Akun</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            {{-- KOLOM KIRI --}}
            <div class="space-y-6 lg:col-span-5">
                {{-- Kartu Profil --}}
                <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
                    <div class="relative h-28 bg-slate-800">
                        <div class="absolute -bottom-10 left-1/2 -translate-x-1/2">
                            <div class="flex h-20 w-20 items-center justify-center overflow-hidden rounded-full border-4 border-white bg-amber-600 text-2xl font-bold text-white shadow-sm">
                                {{ strtoupper(substr($user->nama, 0, 2)) }}
                            </div>
                        </div>
                    </div>
                    <div class="px-4 pt-12 pb-5 text-center">
                        <h2 class="text-lg font-bold text-slate-900">{{ $user->nama }}</h2>
                        <p class="mt-1 text-xs font-medium text-slate-500">{{ $user->email }}</p>
                        <div class="mt-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-[11px] font-semibold text-amber-800">
                                <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                PEMBINA EKSTRAKURIKULER
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Info Ekskul Diampu --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                        <div class="flex items-center gap-1.5 text-xs font-bold tracking-wider text-slate-600">
                            <i class="fa-solid fa-star text-amber-500"></i>
                            <span>EKSTRAKURIKULER DIAMPU</span>
                        </div>
                        <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-medium text-slate-500">
                            {{ $ekskuls->count() }} Ekskul
                        </span>
                    </div>
                    <div class="space-y-2">
                        @forelse($ekskuls as $ekskul)
                            <div class="p-3 border border-slate-200 rounded-xl bg-slate-50 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-800 truncate">{{ $ekskul->nama }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $ekskul->kuota }} Kuota Anggota</p>
                                </div>
                                <span class="h-2 w-2 rounded-full bg-amber-500 shrink-0"></span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 py-3 text-center">Belum ada ekskul yang diampu.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN --}}
            <div class="space-y-6 lg:col-span-7">
                {{-- Informasi Personal --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-3.5 shadow-sm">
                    <div class="rounded-xl border-x border-b border-t-4 border-amber-400 bg-white p-5 md:p-6">
                        <h2 class="mb-6 text-base font-bold text-slate-900">Informasi Personal</h2>

                        <form action="{{ route('pembina.profil.update') }}" method="POST" class="space-y-5">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-xs font-bold text-slate-800">Nama Lengkap</label>
                                    <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-800 transition focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                </div>
                                <div>
                                    <label class="mb-2 block text-xs font-bold text-slate-800">Email</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-800 transition focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                                </div>
                            </div>
                            <div>
                                <label class="mb-2 block text-xs font-bold text-slate-800">Nomor Telepon / WhatsApp</label>
                                <input type="text" name="no_hp" value="{{ old('no_hp', $user->pembina->no_hp ?? '') }}" placeholder="Contoh: 081234567890" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-800 transition focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                            </div>
                            
                            <div class="flex justify-end pt-2">
                                <button type="submit" class="w-full sm:w-auto rounded-xl bg-amber-500 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-amber-600">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Kontak & Keamanan --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="mb-4 text-base font-bold text-slate-900">Keamanan Akun</h2>
                    <p class="text-xs text-slate-500 mb-4">Sangat disarankan untuk mengganti password secara berkala.</p>
                    
                    <a href="{{ route('pembina.password.sukarela') }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-slate-800">
    <i class="fa-solid fa-shield-halved"></i>
    Ganti Password
</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection