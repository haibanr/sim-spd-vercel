@extends('layouts.dashboard')

@section('title', 'Pendaftar | Dashboard Admin SPD')

@section('content')
    <div class="flex flex-col justify-between gap-5 border-b border-slate-300 pb-7 sm:flex-row sm:items-end">
        <div>
            <p class="meta-label text-[10px] font-semibold text-amber-800">Seleksi calon anggota</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Daftar pendaftar</h1>
            <p class="mt-3 text-sm text-slate-600">{{ $registrations->total() }} pendaftaran</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="meta-label text-[10px] font-semibold text-blue-800 hover:text-blue-950">← Kembali ke ringkasan</a>
    </div>

    <form method="GET" action="{{ route('admin.applicants.index') }}" class="mt-7 grid gap-4 border border-slate-300 bg-white p-5 md:grid-cols-[1fr_240px_auto] md:items-end">
        <div>
            <label for="q" class="meta-label mb-2 block text-[9px] font-semibold text-slate-700">Cari nama, NIM / ID, atau email</label>
            <input id="q" name="q" type="search" value="{{ $search }}" class="min-h-11 w-full rounded-sm border-slate-300 text-sm focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800">
        </div>
        <div>
            <label for="status" class="meta-label mb-2 block text-[9px] font-semibold text-slate-700">Filter status</label>
            <select id="status" name="status" class="min-h-11 w-full rounded-sm border-slate-300 text-sm focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800">
                <option value="">Semua status</option>
                @foreach (\App\Models\Registration::STATUSES as $registrationStatus)
                    <option value="{{ $registrationStatus }}" @selected($status === $registrationStatus)>{{ ucfirst($registrationStatus) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="meta-label min-h-11 rounded-sm bg-slate-950 px-5 text-[10px] font-semibold text-white hover:bg-slate-800">Terapkan</button>
    </form>

    <div class="mt-6 overflow-x-auto border border-slate-300 bg-white">
        <table class="w-full min-w-[980px] border-collapse text-left text-sm">
            <thead class="border-b border-slate-300 bg-slate-100">
                <tr>
                    <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Nama / identitas</th>
                    <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Email</th>
                    <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Pilihan divisi</th>
                    <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Status</th>
                    <th class="meta-label px-4 py-3 text-[9px] font-semibold text-slate-700">Diterima</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registrations as $registration)
                    <tr class="border-b border-slate-200 last:border-0 hover:bg-slate-50">
                        <td class="px-4 py-4">
                            <p class="font-semibold text-slate-950">
                                <a href="{{ route('admin.applicants.show', $registration) }}" class="underline decoration-slate-300 underline-offset-4 hover:text-blue-800">{{ $registration->full_name ?? $registration->name }}</a>
                            </p>
                            <p class="meta-label mt-1 text-[9px] text-slate-600">{{ $registration->nim_or_id ?? $registration->student_id }}</p>
                        </td>
                        <td class="px-4 py-4 text-slate-700">{{ $registration->email }}</td>
                        <td class="px-4 py-4 text-slate-700">
                            {{ $registration->divisionFirst?->name ?? $registration->division_first }}
                            <span class="text-slate-400">/</span>
                            {{ $registration->divisionSecond?->name ?? $registration->division_second }}
                        </td>
                        <td class="px-4 py-4"><span class="meta-label border border-slate-300 px-2 py-1 text-[9px] text-slate-800">{{ $registration->status }}</span></td>
                        <td class="meta-label px-4 py-4 text-[9px] text-slate-600">{{ $registration->created_at?->format('d M Y') }}</td>
                        <td class="px-4 py-4 text-right">
                            <a href="{{ route('admin.applicants.show', $registration) }}" class="meta-label text-[9px] font-semibold text-slate-950 underline underline-offset-4">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-12 text-center text-slate-600">Tidak ada pendaftar yang cocok dengan filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $registrations->links() }}</div>
@endsection
