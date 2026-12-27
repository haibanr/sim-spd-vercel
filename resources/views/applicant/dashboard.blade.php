@extends('layouts.dashboard')

@section('title', 'Dashboard Calon Anggota | SPD')

@section('content')
    @php
        $statusDetails = [
            'pending' => ['Pendaftaran diterima', 'Berkasmu sudah masuk. Tim SPD akan mulai memeriksa pendaftaran.', 'border-amber-300 bg-amber-50 text-amber-950'],
            'review' => ['Verifikasi berkas', 'Tim SPD sedang meninjau data dan berkas pendaftaranmu.', 'border-blue-300 bg-blue-50 text-blue-950'],
            'interview' => ['Tahap seleksi', 'Kamu masuk tahap wawancara atau seleksi. Periksa pengumuman untuk informasi lanjutan.', 'border-blue-300 bg-blue-50 text-blue-950'],
            'accepted' => ['Diterima', 'Selamat, kamu diterima sebagai anggota SPD. Sampai jumpa di kegiatan berikutnya.', 'border-green-300 bg-green-50 text-green-950'],
            'rejected' => ['Belum diterima', 'Terima kasih sudah mendaftar. Baca catatan dari tim SPD untuk informasi hasil seleksi.', 'border-red-300 bg-red-50 text-red-950'],
        ];
        $status = $registration?->status;
        [$statusTitle, $statusMessage, $statusClass] = $statusDetails[$status] ?? [
            'Status pendaftaran belum tersedia',
            'Hubungi pengurus SPD jika kamu sudah mengirim pendaftaran.',
            'border-slate-300 bg-white text-slate-900',
        ];
        $currentStep = match ($status) {
            'review' => 1,
            'interview' => 2,
            'accepted', 'rejected' => 3,
            default => 0,
        };
        $steps = ['Pendaftaran masuk', 'Verifikasi berkas', 'Wawancara / seleksi', 'Pengumuman akhir'];
    @endphp

    <div class="flex flex-col justify-between gap-5 border-b border-slate-300 pb-7 sm:flex-row sm:items-end">
        <div>
            <p class="meta-label text-[10px] font-semibold text-amber-800">Ruang calon anggota</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Halo, {{ auth()->user()->name }}</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">Pantau perkembangan pendaftaran dan informasi terbaru dari tim SPD di sini.</p>
        </div>
        <span class="meta-label text-[10px] text-slate-600">ID akun · {{ auth()->user()->id }}</span>
    </div>

    <section class="mt-8 border px-5 py-6 sm:px-7 {{ $statusClass }}" aria-live="polite">
        <p class="meta-label text-[10px] font-semibold">{{ $status ? str_replace('_', ' ', $status) : 'informasi' }}</p>
        <h2 class="mt-2 text-2xl font-semibold">{{ $statusTitle }}</h2>
        <p class="mt-2 max-w-3xl text-sm leading-6">{{ $statusMessage }}</p>
        @if ($registration?->stage_note)
            <div class="mt-5 border-t border-current/20 pt-4">
                <p class="meta-label text-[9px] font-semibold">Catatan tahapan</p>
                <p class="mt-2 whitespace-pre-line text-sm leading-6">{{ $registration->stage_note }}</p>
            </div>
        @endif
    </section>

    <section class="mt-10">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="meta-label text-[10px] font-semibold text-slate-600">Proses seleksi</p>
                <h2 class="mt-2 text-2xl font-semibold text-slate-950">Tahapan pendaftaran</h2>
            </div>
            <span class="meta-label text-[9px] text-slate-500">Pembaruan status oleh admin</span>
        </div>
        <ol class="mt-6 grid border border-slate-300 bg-white sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $index => $step)
                <li class="border-b border-slate-200 p-5 last:border-b-0 sm:border-r sm:last:border-r-0 lg:border-b-0">
                    <span class="meta-label inline-flex size-8 items-center justify-center border {{ $index <= $currentStep ? 'border-amber-700 bg-amber-100 text-amber-950' : 'border-slate-300 bg-white text-slate-500' }} text-[10px]">
                        {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <p class="mt-4 text-sm font-semibold {{ $index <= $currentStep ? 'text-slate-950' : 'text-slate-500' }}">{{ $step }}</p>
                    @if ($index === $currentStep)
                        <p class="meta-label mt-2 text-[9px] text-amber-800">Tahap saat ini</p>
                    @endif
                </li>
            @endforeach
        </ol>
    </section>

    <div class="mt-10 grid gap-8 lg:grid-cols-[1.1fr_0.9fr]">
        <section>
            <p class="meta-label text-[10px] font-semibold text-slate-600">Data pendaftaran</p>
            <h2 class="mt-2 text-2xl font-semibold text-slate-950">Ringkasan data</h2>
            @if ($registration)
                <dl class="mt-5 grid border border-slate-300 bg-white sm:grid-cols-2">
                    <div class="border-b border-slate-200 p-4 sm:border-r">
                        <dt class="meta-label text-[9px] text-slate-600">Nama lengkap</dt>
                        <dd class="mt-2 text-sm font-semibold text-slate-950">{{ $registration->full_name ?? $registration->name }}</dd>
                    </div>
                    <div class="border-b border-slate-200 p-4">
                        <dt class="meta-label text-[9px] text-slate-600">NIM / ID</dt>
                        <dd class="mt-2 font-mono text-sm text-slate-950">{{ $registration->nim_or_id ?? $registration->student_id }}</dd>
                    </div>
                    <div class="border-b border-slate-200 p-4 sm:border-r">
                        <dt class="meta-label text-[9px] text-slate-600">Email akun</dt>
                        <dd class="mt-2 break-all text-sm text-slate-950">{{ $registration->email }}</dd>
                    </div>
                    <div class="border-b border-slate-200 p-4">
                        <dt class="meta-label text-[9px] text-slate-600">Pilihan divisi</dt>
                        <dd class="mt-2 text-sm text-slate-950">{{ $registration->divisionFirst?->name ?? $registration->division_first }}<span class="mx-2 text-slate-400">/</span>{{ $registration->divisionSecond?->name ?? $registration->division_second }}</dd>
                    </div>
                    <div class="p-4 sm:col-span-2">
                        <dt class="meta-label text-[9px] text-slate-600">Pesan & motivasi</dt>
                        <dd class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $registration->notes ?? $registration->motivation }}</dd>
                    </div>
                </dl>
            @else
                <p class="mt-5 border border-slate-300 bg-white p-5 text-sm leading-6 text-slate-600">Belum ada data pendaftaran yang terhubung ke akun ini.</p>
            @endif
        </section>

        <section>
            <p class="meta-label text-[10px] font-semibold text-slate-600">Informasi penting</p>
            <h2 class="mt-2 text-2xl font-semibold text-slate-950">Pengumuman</h2>
            <div class="mt-5 space-y-4">
                @forelse ($announcements as $announcement)
                    <article class="border border-slate-300 bg-white p-5">
                        <p class="meta-label text-[9px] text-amber-800">{{ $announcement->published_at?->format('d M Y') ?? 'Pengumuman SPD' }}</p>
                        <h3 class="mt-2 text-lg font-semibold text-slate-950">{{ $announcement->title }}</h3>
                        <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $announcement->body }}</p>
                    </article>
                @empty
                    <p class="border border-slate-300 bg-white p-5 text-sm text-slate-600">Belum ada pengumuman untukmu.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
