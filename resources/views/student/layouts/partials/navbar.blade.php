<nav class="sticky top-0 z-50 border-b border-white/10 bg-[#182635] shadow-sm"
    x-data="{ mobileMenuOpen: false }">

    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:h-20 sm:px-6 lg:px-8">

        {{-- BRAND / LOGO --}}
        <a href="{{ route('student.beranda') }}" class="flex items-center gap-2 sm:gap-3">
            <div class="h-8 w-8 sm:h-10 sm:w-10">
                <img src="{{ asset('assets/logo sekolah.webp') }}"
                    alt="Logo EskaHub"
                    class="h-full w-full object-contain">
            </div>
            <span class="text-lg font-bold tracking-wide text-white sm:text-xl">
                EskaHub
            </span>
        </a>

        {{-- MENU NAVIGASI DESKTOP --}}
        <ul class="hidden items-center gap-6 md:flex lg:gap-8">
            <li>
                <a href="{{ route('student.beranda') }}"
                    class="text-sm font-medium transition {{ request()->routeIs('student.beranda') && !request()->has('section') ? 'font-semibold text-amber-500' : 'text-gray-300 hover:text-white' }}">
                    Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('student.beranda') }}#ekstra"
                    class="text-sm font-medium transition {{ request()->routeIs('student.beranda') && request('section') === 'ekstra' ? 'font-semibold text-amber-500' : 'text-gray-300 hover:text-white' }}">
                    Ekstrakurikuler
                </a>
            </li>
            <li>
                <a href="{{ route('student.beranda') }}#pendaftaran"
                    class="text-sm font-medium text-gray-300 transition hover:text-white">
                    Pendaftaran
                </a>
            </li>
            <li>
                <a href="{{ route('student.beranda') }}#pengumuman"
                    class="text-sm font-medium text-gray-300 transition hover:text-white">
                    Pengumuman
                </a>
            </li>
        </ul>

        {{-- AKSI KANAN DESKTOP --}}
        <div class="hidden items-center gap-5 md:flex lg:gap-6">

            {{-- SEARCH DESKTOP --}}
            <div class="relative" x-data="{ searchOpen: false }">
                <button type="button"
                    aria-label="Cari"
                    @click="searchOpen = !searchOpen"
                    class="text-gray-300 transition hover:text-white focus:outline-none">
                    <i class="fa-solid fa-magnifying-glass text-lg"></i>
                </button>

                {{-- SEARCH DROPDOWN --}}
                <div x-show="searchOpen"
                    @click.outside="searchOpen = false"
                    x-transition
                    class="absolute right-0 top-full z-[100] mt-4 w-80 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xl lg:w-[380px]"
                    style="display: none;">

                    <div class="border-b border-gray-100 px-5 py-4">
                        <h3 class="text-sm font-bold text-[#182635]">Cari di EskaHub</h3>
                        <p class="mt-1 text-xs text-gray-400">Temukan ekstrakurikuler yang kamu minati</p>
                    </div>

                    <form action="{{ route('student.ekstra') }}" method="GET" class="p-4">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                            <input type="text"
                                name="search"
                                placeholder="Cari ekstrakurikuler..."
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 pl-11 pr-4 text-sm text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-[#f6bd24] focus:bg-white focus:ring-2 focus:ring-[#f6bd24]/20">
                        </div>
                    </form>

                    <div class="px-5 pb-5">
                        <p class="mb-3 text-xs font-bold uppercase tracking-wider text-gray-400">
                            Pencarian Populer
                        </p>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Basket', 'Futsal', 'Robotika', 'PMR'] as $item)
                                <a href="{{ route('student.ekstra', ['search' => $item]) }}"
                                    class="rounded-full border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 transition hover:border-[#f6bd24] hover:bg-[#f6bd24]/10 hover:text-[#182635]">
                                    {{ $item }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- PROFILE --}}
            <a href="{{ route('student.profil') }}"
                aria-label="Profil"
                class="inline-flex items-center text-gray-300 transition hover:text-white">
                <i class="fa-regular fa-user text-lg"></i>
            </a>

            {{-- NOTIFIKASI DESKTOP --}}
            <div class="relative" x-data="{ open: false }">
                <button type="button"
                    aria-label="Notifikasi"
                    @click="open = !open"
                    class="relative text-gray-300 transition hover:text-white focus:outline-none">
                    <i class="fa-regular fa-bell text-lg"></i>

                    @if(isset($notifikasis) && $notifikasis->count() > 0)
                        <span class="absolute -right-1.5 -top-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-amber-500 text-[10px] font-bold text-white">
                            {{ $notifikasis->count() }}
                        </span>
                    @endif
                </button>

                {{-- DROPDOWN NOTIFIKASI (PERBAIKAN UTAMA) --}}
                <div x-show="open"
                    @click.outside="open = false"
                    x-transition
                    class="absolute right-0 top-full z-[100] mt-4 w-80 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-xl sm:w-96"
                    style="display: none;">

                    {{-- Header Dropdown --}}
                    <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                        <h3 class="text-sm font-bold text-[#182635]">Notifikasi</h3>
                        @if(isset($notifikasis) && $notifikasis->count() > 0)
                            <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                                {{ $notifikasis->count() }} Baru
                            </span>
                        @endif
                    </div>

                    {{-- List Notifikasi (Scrollable) --}}
                    <div class="max-h-96 divide-y divide-gray-100 overflow-y-auto">
                        @forelse($notifikasis ?? [] as $notif)
                            <div class="relative p-4 transition hover:bg-slate-50">
                                {{-- Titik indikator --}}
                                <span class="absolute left-4 top-5 h-2 w-2 rounded-full bg-amber-400"></span>

                                <div class="pl-4">
                                    {{-- Baris Judul + Waktu --}}
                                    <div class="flex items-start justify-between gap-3">
                                        <h4 class="text-sm font-bold leading-snug text-slate-900">
                                            @if($notif instanceof \App\Models\Pengumuman)
                                                {{ $notif->judul }}
                                                <span class="mt-0.5 block text-xs font-bold text-amber-500">
                                                    {{ $notif->ekstrakurikuler->nama ?? '' }}
                                                </span>
                                            @elseif($notif instanceof \App\Models\JadwalSeleksi)
                                                Jadwal Seleksi: {{ $notif->tahap_seleksi }}
                                                <span class="mt-0.5 block text-xs font-bold text-blue-500">
                                                    {{ $notif->pendaftaran->ekstrakurikuler->nama ?? '' }}
                                                    — {{ \Carbon\Carbon::parse($notif->tanggal)->format('d M Y') }},
                                                    {{ $notif->jam_mulai }}-{{ $notif->jam_selesai }}
                                                </span>
                                            @else
                                                Jadwal Latihan Baru: {{ $notif->jenis_latihan }}
                                                <span class="mt-0.5 block text-xs font-bold text-emerald-500">
                                                    {{ $notif->ekstrakurikuler->nama ?? '' }}
                                                    — {{ $notif->hari }}, {{ $notif->jam_mulai }}
                                                </span>
                                            @endif
                                        </h4>

                                        <span class="shrink-0 text-[11px] font-medium text-slate-400">
                                            {{ $notif->created_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    {{-- Preview isi --}}
                                    <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-600">
                                        @if($notif instanceof \App\Models\Pengumuman)
                                            {{ $notif->isi }}
                                        @elseif($notif instanceof \App\Models\JadwalSeleksi)
                                            Seleksi diadakan di {{ $notif->tempat }}. Metode: {{ $notif->metode }}.
                                        @else
                                            Latihan akan dilaksanakan di {{ $notif->tempat }}.
                                        @endif
                                    </p>

                                   {{-- Tombol aksi: langsung ke detail notifikasi spesifik --}}
<div class="mt-2.5">
    @php
        if ($notif instanceof \App\Models\Pengumuman) {
            $detailUrl = route('student.notifikasi.detail', ['tipe' => 'pengumuman', 'id' => $notif->id]);
        } elseif ($notif instanceof \App\Models\JadwalSeleksi) {
            $detailUrl = route('student.notifikasi.detail', ['tipe' => 'jadwal-seleksi', 'id' => $notif->id]);
        } else {
            $detailUrl = route('student.notifikasi.detail', ['tipe' => 'jadwal-latihan', 'id' => $notif->id]);
        }
    @endphp

    <a href="{{ $detailUrl }}"
        class="inline-flex items-center text-xs font-bold text-[#182635] transition hover:text-amber-600">
        Lihat Detail →
    </a>
</div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-sm text-slate-500">
                                Belum ada notifikasi baru.
                            </div>
                        @endforelse
                    </div>

                
                </div>
            </div>

        </div>

        {{-- AKSI MOBILE --}}
        <div class="flex items-center gap-4 md:hidden">
            {{-- NOTIFIKASI MOBILE --}}
            <a href="{{ route('student.pengumuman-saya') }}"
                aria-label="Notifikasi"
                class="relative text-gray-300 transition hover:text-white">
                <i class="fa-regular fa-bell text-lg"></i>

                @if(isset($notifikasis) && $notifikasis->count() > 0)
                    <span class="absolute -right-1.5 -top-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-amber-500 text-[10px] font-bold text-white">
                        {{ $notifikasis->count() }}
                    </span>
                @endif
            </a>

            {{-- HAMBURGER --}}
            <button @click="mobileMenuOpen = !mobileMenuOpen"
                type="button"
                class="text-gray-300 transition hover:text-white"
                aria-label="Menu">
                <i class="fa-solid text-2xl" :class="mobileMenuOpen ? 'fa-xmark' : 'fa-bars'"></i>
            </button>
        </div>
    </div>

    {{-- MOBILE MENU DROPDOWN --}}
    <div x-show="mobileMenuOpen"
        @click.outside="mobileMenuOpen = false"
        x-transition
        class="border-t border-white/10 bg-[#182635] px-4 py-4 sm:px-6 md:hidden"
        style="display: none;">

        {{-- SEARCH MOBILE --}}
        <form action="{{ route('student.ekstra') }}" method="GET" class="mb-4">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                <input type="text"
                    name="search"
                    placeholder="Cari ekstrakurikuler..."
                    class="w-full rounded-xl border border-white/10 bg-white/5 py-2.5 pl-11 pr-4 text-sm text-white outline-none transition placeholder:text-gray-400 focus:border-[#f6bd24] focus:bg-white/10 focus:ring-2 focus:ring-[#f6bd24]/20">
            </div>
        </form>

        {{-- MENU MOBILE --}}
        <ul class="space-y-1">
            <li>
                <a href="{{ route('student.beranda') }}"
                    class="block rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('student.beranda') ? 'bg-white/5 font-semibold text-amber-500' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('student.beranda') }}#ekstra"
                    @click="mobileMenuOpen = false"
                    class="block rounded-lg px-3 py-2.5 text-sm font-medium text-gray-300 transition hover:bg-white/5 hover:text-white">
                    Ekstrakurikuler
                </a>
            </li>
            <li>
                <a href="{{ route('student.beranda') }}#pendaftaran"
                    @click="mobileMenuOpen = false"
                    class="block rounded-lg px-3 py-2.5 text-sm font-medium text-gray-300 transition hover:bg-white/5 hover:text-white">
                    Pendaftaran
                </a>
            </li>
            <li>
                <a href="{{ route('student.beranda') }}#pengumuman"
                    @click="mobileMenuOpen = false"
                    class="block rounded-lg px-3 py-2.5 text-sm font-medium text-gray-300 transition hover:bg-white/5 hover:text-white">
                    Pengumuman
                </a>
            </li>
            <li>
                <a href="{{ route('student.profil') }}"
                    class="block rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('student.profil*') ? 'bg-white/5 font-semibold text-amber-500' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    Profil Saya
                </a>
            </li>
        </ul>
    </div>

</nav>

{{-- ALPINE JS --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>