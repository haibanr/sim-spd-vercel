@extends('layouts.dashboard')

@section('title', 'Detail Pendaftar | Dashboard Admin SPD')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-5 border-b border-slate-300 pb-7">
        <div>
            <a href="{{ route('admin.applicants.index') }}" class="meta-label text-[9px] font-semibold text-blue-800 hover:text-blue-950">← Daftar pendaftar</a>
            <p class="meta-label mt-6 text-[10px] font-semibold text-amber-800">Detail pendaftaran</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">{{ $registration->full_name ?? $registration->name }}</h1>
            <p class="meta-label mt-2 text-[10px] text-slate-600">{{ $registration->nim_or_id ?? $registration->student_id }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_0.85fr]">
        <section>
            <h2 class="text-xl font-semibold text-slate-950">Informasi pendaftar</h2>
            <dl class="mt-4 grid border border-slate-300 bg-white sm:grid-cols-2">
                <div class="border-b border-slate-200 p-4 sm:border-r">
                    <dt class="meta-label text-[9px] text-slate-600">Email</dt>
                    <dd class="mt-2 break-all text-sm text-slate-950">{{ $registration->email }}</dd>
                </div>
                <div class="border-b border-slate-200 p-4">
                    <dt class="meta-label text-[9px] text-slate-600">Status akun</dt>
                    <dd class="meta-label mt-2 text-[10px] text-slate-950">{{ $registration->user?->role ?? 'akun tidak tersedia' }}</dd>
                </div>
                <div class="border-b border-slate-200 p-4 sm:border-r">
                    <dt class="meta-label text-[9px] text-slate-600">Pilihan pertama</dt>
                    <dd class="mt-2 text-sm text-slate-950">{{ $registration->divisionFirst?->name ?? $registration->division_first }}</dd>
                </div>
                <div class="border-b border-slate-200 p-4">
                    <dt class="meta-label text-[9px] text-slate-600">Pilihan kedua</dt>
                    <dd class="mt-2 text-sm text-slate-950">{{ $registration->divisionSecond?->name ?? $registration->division_second }}</dd>
                </div>
                <div class="p-4 sm:col-span-2">
                    <dt class="meta-label text-[9px] text-slate-600">Motivasi pendaftaran</dt>
                    <dd class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $registration->motivation ?? $registration->notes }}</dd>
                </div>
            </dl>
            <div class="mt-4 border border-slate-300 bg-white p-4">
                <p class="meta-label text-[9px] text-slate-600">Tinjauan terakhir</p>
                <p class="mt-2 text-sm text-slate-800">
                    {{ $registration->reviewer?->name ?? 'Belum ditinjau' }}
                    @if ($registration->reviewed_at)
                        <span class="meta-label ml-2 text-[9px] text-slate-500">{{ $registration->reviewed_at->format('d M Y H:i') }}</span>
                    @endif
                </p>
            </div>
        </section>

        <section>
            <h2 class="text-xl font-semibold text-slate-950">Keputusan seleksi</h2>
            <form method="POST" action="{{ route('admin.applicants.update', $registration) }}" class="mt-4 space-y-5 border border-slate-300 bg-white p-5">
                @csrf
                @method('PATCH')
                <div>
                    <label for="status" class="meta-label mb-2 block text-[9px] font-semibold text-slate-700">Status pendaftaran</label>
                    <select id="status" name="status" required class="min-h-11 w-full rounded-sm border-slate-300 text-sm focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $registration->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="stage_note" class="meta-label mb-2 block text-[9px] font-semibold text-slate-700">Catatan tahapan</label>
                    <textarea id="stage_note" name="stage_note" rows="6" maxlength="5000" class="w-full rounded-sm border-slate-300 text-sm leading-6 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800" placeholder="Catatan yang dapat dilihat calon anggota">{{ old('stage_note', $registration->stage_note) }}</textarea>
                    @error('stage_note') <p class="mt-2 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="meta-label bg-amber-300 px-5 py-3 text-[10px] font-semibold text-slate-950 hover:bg-amber-200">Simpan keputusan</button>
            </form>
        </section>
    </div>
@endsection
