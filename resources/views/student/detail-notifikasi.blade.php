@extends('student.layouts.app')

@section('content')
@php
    $shareTitle = match($tipe) {
        'pengumuman' => $data->judul,
        'jadwal-seleksi' => 'Jadwal Seleksi: ' . $data->tahap_seleksi,
        default => 'Jadwal Latihan: ' . $data->jenis_latihan,
    };

    $ekskulNama = $tipe === 'jadwal-seleksi'
        ? ($data->pendaftaran->ekstrakurikuler->nama ?? 'EskaHub')
        : ($data->ekstrakurikuler->nama ?? 'EskaHub');

    $shareText = $ekskulNama . ' — ' . $shareTitle;
@endphp

<div class="min-h-screen bg-white">
    <div class="mx-auto max-w-2xl px-5 py-10 sm:px-6 sm:py-16">

        {{-- Top Bar Minimalis --}}
        <div class="mb-10 flex items-center justify-between">
            <a href="{{ route('student.beranda') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-neutral-500 transition hover:text-neutral-900">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Beranda</span>
            </a>

            <button type="button"
                id="btn-share"
                data-title="{{ $shareTitle }}"
                data-text="{{ $shareText }}"
                data-url="{{ url()->current() }}"
                onclick="bagikanHalaman(this)"
                class="inline-flex items-center gap-1.5 rounded-full border border-neutral-200 px-3.5 py-1.5 text-xs font-medium text-neutral-600 transition hover:border-neutral-300 hover:text-neutral-900">
                <i class="fa-solid fa-arrow-up-from-bracket"></i>
                <span>Bagikan</span>
            </button>
        </div>

        {{-- Meta Tag & Ekskul --}}
        <div class="mb-4 flex flex-wrap items-center gap-2 text-xs font-semibold">
            @if($tipe === 'pengumuman')
                <span class="rounded-md bg-amber-50 px-2.5 py-1 text-amber-700 ring-1 ring-inset ring-amber-600/20">
                    Pengumuman
                </span>
                <span class="text-neutral-300">•</span>
                <span class="text-neutral-700">{{ $data->ekstrakurikuler->nama ?? 'Umum' }}</span>
            @elseif($tipe === 'jadwal-seleksi')
                <span class="rounded-md bg-sky-50 px-2.5 py-1 text-sky-700 ring-1 ring-inset ring-sky-600/20">
                    Jadwal Seleksi
                </span>
                <span class="text-neutral-300">•</span>
                <span class="text-neutral-700">{{ $data->pendaftaran->ekstrakurikuler->nama ?? '' }}</span>
            @else
                <span class="rounded-md bg-emerald-50 px-2.5 py-1 text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                    Jadwal Latihan
                </span>
                <span class="text-neutral-300">•</span>
                <span class="text-neutral-700">{{ $data->ekstrakurikuler->nama ?? '' }}</span>
            @endif
        </div>

        {{-- Judul Utama --}}
        <h1 class="text-3xl font-bold tracking-tight text-neutral-950 sm:text-4xl sm:leading-[1.15]">
            @if($tipe === 'pengumuman')
                {{ $data->judul }}
            @elseif($tipe === 'jadwal-seleksi')
                {{ $data->tahap_seleksi }}
            @else
                {{ $data->jenis_latihan }}
            @endif
        </h1>

        {{-- Sub-meta waktu posting --}}
        <p class="mt-3 text-sm text-neutral-400">
            Diposting {{ $data->created_at->translatedFormat('d M Y, H:i') }}
        </p>

        <hr class="my-8 border-neutral-100">

        {{-- KONTEN UTAMA --}}
        @if($tipe === 'pengumuman')
            <div class="space-y-4 text-[16px] leading-relaxed text-neutral-700">
                {!! nl2br(e($data->isi)) !!}
            </div>

        @elseif($tipe === 'jadwal-seleksi')
            <div class="divide-y divide-neutral-100 border-y border-neutral-100">
                <div class="flex items-center justify-between py-4">
                    <span class="text-sm text-neutral-500">Tanggal</span>
                    <span class="text-sm font-semibold text-neutral-950">
                        {{ \Carbon\Carbon::parse($data->tanggal)->translatedFormat('l, d F Y') }}
                    </span>
                </div>

                <div class="flex items-center justify-between py-4">
                    <span class="text-sm text-neutral-500">Waktu</span>
                    <span class="text-sm font-semibold text-neutral-950">
                        {{ \Carbon\Carbon::parse($data->jam_mulai)->format('H:i') }} – {{ \Carbon\Carbon::parse($data->jam_selesai)->format('H:i') }} WIB
                    </span>
                </div>

                <div class="flex items-center justify-between py-4">
                    <span class="text-sm text-neutral-500">Lokasi</span>
                    <span class="text-right text-sm font-semibold text-neutral-950">
                        {{ $data->tempat }}
                    </span>
                </div>

                <div class="flex items-center justify-between py-4">
                    <span class="text-sm text-neutral-500">Metode</span>
                    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-neutral-950">
                        <span class="h-1.5 w-1.5 rounded-full {{ strtolower($data->metode) === 'online' ? 'bg-sky-500' : 'bg-amber-500' }}"></span>
                        {{ ucfirst($data->metode) }}
                    </span>
                </div>
            </div>

            @if($data->keterangan)
                <div class="mt-8">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Catatan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-700">
                        {{ $data->keterangan }}
                    </p>
                </div>
            @endif

            @php
                $start = \Carbon\Carbon::parse($data->tanggal . ' ' . $data->jam_mulai)->format('Ymd\THis');
                $end = \Carbon\Carbon::parse($data->tanggal . ' ' . $data->jam_selesai)->format('Ymd\THis');
                $gcalUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
                    . '&text=' . urlencode('Seleksi ' . ($data->pendaftaran->ekstrakurikuler->nama ?? '') . ': ' . $data->tahap_seleksi)
                    . '&dates=' . $start . '/' . $end
                    . '&location=' . urlencode($data->tempat)
                    . '&details=' . urlencode($data->keterangan ?? 'Jadwal seleksi ekstrakurikuler via EskaHub');
            @endphp
            <div class="mt-10">
                <a href="{{ $gcalUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#182635] px-5 py-3 text-sm font-semibold text-white transition hover:bg-neutral-800 sm:w-auto">
                    <i class="fa-regular fa-calendar-plus text-[#f6bd24]"></i>
                    <span>Tambahkan ke Google Calendar</span>
                </a>
            </div>

        @else
            <div class="divide-y divide-neutral-100 border-y border-neutral-100">
                <div class="flex items-center justify-between py-4">
                    <span class="text-sm text-neutral-500">Hari</span>
                    <span class="text-sm font-semibold text-neutral-950">{{ $data->hari }}</span>
                </div>

                <div class="flex items-center justify-between py-4">
                    <span class="text-sm text-neutral-500">Waktu</span>
                    <span class="text-sm font-semibold text-neutral-950">
                        {{ \Carbon\Carbon::parse($data->jam_mulai)->format('H:i') }} – {{ \Carbon\Carbon::parse($data->jam_selesai)->format('H:i') }} WIB
                    </span>
                </div>

                <div class="flex items-center justify-between py-4">
                    <span class="text-sm text-neutral-500">Lokasi</span>
                    <span class="text-right text-sm font-semibold text-neutral-950">{{ $data->tempat }}</span>
                </div>
            </div>

            @if($data->keterangan)
                <div class="mt-8">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Catatan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-700">
                        {{ $data->keterangan }}
                    </p>
                </div>
            @endif
        @endif

    </div>
</div>

<script>
    async function bagikanHalaman(btn) {
        const title = btn.dataset.title;
        const text = btn.dataset.text;
        const url = btn.dataset.url;
        const originalHTML = btn.innerHTML;

        if (navigator.share) {
            try {
                await navigator.share({ title, text, url });
                return;
            } catch (err) {
                if (err.name === 'AbortError') return;
            }
        }

        // Fallback untuk desktop/browser tanpa native share
        try {
            await navigator.clipboard.writeText(`${text}\n${url}`);
            btn.innerHTML = '<i class="fa-solid fa-check text-emerald-600"></i><span class="text-neutral-900">Tautan Tersalin</span>';
            setTimeout(() => {
                btn.innerHTML = originalHTML;
            }, 2000);
        } catch (err) {
            prompt('Salin tautan berikut:', url);
        }
    }
</script>
@endsection