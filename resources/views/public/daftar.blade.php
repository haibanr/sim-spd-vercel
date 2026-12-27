@extends('layouts.public')

@section('title', 'Pendaftaran | SPD')
@section('meta_description', 'Pelajari alur dan syarat pendaftaran anggota baru Satya Dharma Siswa.')

@section('content')
    <section class="bg-slate-950 px-5 pb-16 pt-36 text-white sm:px-8 sm:pb-20">
        <div class="mx-auto max-w-7xl">
            <p class="meta-label text-[10px] font-semibold text-amber-200">Buka kesempatan baru</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-semibold tracking-tight sm:text-5xl">Tumbuh bersama,<br><span class="text-amber-200">mulai dari sini.</span></h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-slate-300">Bergabung dengan SPD berarti belajar memimpin, bekerja sama, dan memberi dampak positif di lingkungan sekolah.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:px-8 lg:grid-cols-[0.8fr_1.2fr]">
        <div>
            <p class="meta-label text-[10px] font-semibold text-amber-800">Mulai perjalananmu</p>
            <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Alur pendaftaran</h2>
            <ol class="mt-7 space-y-5">
                @foreach ([
                    ['01', 'Isi formulir', 'Lengkapi identitas dan pilihan divisi dengan data yang benar.'],
                    ['02', 'Seleksi & perkenalan', 'Tim SPD akan menghubungi pendaftar untuk tahapan berikutnya.'],
                    ['03', 'Mulai berproses', 'Kenali tim, ikuti orientasi, dan bertumbuh bersama anggota.'],
                ] as [$number, $title, $description])
                    <li class="flex gap-4">
                        <span class="grid size-11 shrink-0 place-items-center rounded-sm bg-amber-100 font-mono text-xs font-medium text-amber-950">{{ $number }}</span>
                        <div>
                            <h3 class="font-extrabold text-slate-950">{{ $title }}</h3>
                            <p class="mt-1 text-sm leading-6 text-slate-600">{{ $description }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            <div class="mt-9 border border-red-200 bg-red-50 p-5">
                <h3 class="meta-label text-[10px] font-semibold text-red-900">Syarat umum</h3>
                <ul class="mt-3 space-y-2 text-sm leading-6 text-red-900/90">
                    <li>• Siswa aktif dan siap berkomitmen.</li>
                    <li>• Bersedia menjaga nilai disiplin dan saling menghargai.</li>
                    <li>• Mengisi data pendaftaran dengan lengkap dan jujur.</li>
                </ul>
            </div>
        </div>

        <div class="border border-slate-300 bg-white p-6 sm:p-9">
            <div>
                <p class="meta-label text-[10px] font-semibold text-blue-800">Formulir anggota baru</p>
                <h2 class="mt-2 text-2xl font-semibold text-slate-950">Ceritakan tentang dirimu</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Beri informasi yang dibutuhkan agar tim dapat mengenalmu.</p>
            </div>

            @if (session('success'))
                <div role="status" class="mt-6 rounded-sm border border-green-200 bg-green-50 px-4 py-3 text-sm font-semibold text-green-900">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mt-6 rounded-sm border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                    <p class="font-bold">Periksa kembali formulir:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('public.registration.store') }}" method="POST" class="mt-7 space-y-5">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="name" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required maxlength="120" class="min-h-12 w-full rounded-sm border-slate-300 text-sm text-slate-950 placeholder:text-slate-400 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800" placeholder="Nama sesuai identitas">
                        @error('name') <p class="mt-1 text-sm font-medium text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="student_id" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">NIM / ID siswa</label>
                        <input id="student_id" name="student_id" type="text" value="{{ old('student_id') }}" required maxlength="50" class="min-h-12 w-full rounded-sm border-slate-300 text-sm text-slate-950 placeholder:text-slate-400 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800" placeholder="Masukkan nomor identitas">
                        @error('student_id') <p class="mt-1 text-sm font-medium text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="email" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">Alamat email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="254" class="min-h-12 w-full rounded-sm border-slate-300 text-sm text-slate-950 placeholder:text-slate-400 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800" placeholder="nama@stis.ac.id">
                        <p class="mt-2 text-xs text-slate-500">Gunakan email resmi dengan domain @stis.ac.id.</p>
                        @error('email') <p class="mt-1 text-sm font-medium text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">Password akun</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" class="min-h-12 w-full rounded-sm border-slate-300 text-sm text-slate-950 placeholder:text-slate-400 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800" placeholder="Minimal 8 karakter">
                        @error('password') <p class="mt-1 text-sm font-medium text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">Konfirmasi password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8" class="min-h-12 w-full rounded-sm border-slate-300 text-sm text-slate-950 placeholder:text-slate-400 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800" placeholder="Ulangi password">
                    </div>
                    <div>
                        <label for="division_first" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">Pilihan divisi 1</label>
                        <select id="division_first" name="division_first" required class="min-h-12 w-full rounded-sm border-slate-300 text-sm text-slate-950 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800">
                            <option value="">Pilih divisi</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division }}" @selected(old('division_first') === $division)>{{ $division }}</option>
                            @endforeach
                        </select>
                        @error('division_first') <p class="mt-1 text-sm font-medium text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="division_second" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">Pilihan divisi 2</label>
                        <select id="division_second" name="division_second" required class="min-h-12 w-full rounded-sm border-slate-300 text-sm text-slate-950 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800">
                            <option value="">Pilih divisi</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division }}" @selected(old('division_second') === $division)>{{ $division }}</option>
                            @endforeach
                        </select>
                        @error('division_second') <p class="mt-1 text-sm font-medium text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="motivation" class="meta-label mb-2 block text-[10px] font-semibold text-slate-700">Pesan & motivasi</label>
                        <textarea id="motivation" name="motivation" rows="5" required minlength="20" maxlength="2000" class="w-full rounded-sm border-slate-300 text-sm leading-6 text-slate-950 placeholder:text-slate-400 focus:border-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-800" placeholder="Apa yang ingin kamu pelajari dan kontribusikan di SPD?">{{ old('motivation') }}</textarea>
                        <p class="mt-2 text-xs text-slate-500">Minimal 20 karakter.</p>
                        @error('motivation') <p class="mt-1 text-sm font-medium text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>
                <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-sm bg-amber-300 px-7 py-3 text-sm font-semibold text-slate-950 transition hover:bg-amber-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-700 sm:w-auto">Kirim pendaftaran <span class="ml-2" aria-hidden="true">→</span></button>
                <p class="text-xs leading-5 text-slate-600">Email dan password yang kamu isi akan menjadi akun untuk login. Setelah pendaftaran dikirim, kamu akan diarahkan ke halaman login untuk masuk menggunakan akun tersebut.</p>
                <p class="mt-2 text-xs leading-5 text-slate-500">Data hanya digunakan untuk proses pendaftaran anggota SPD.</p>
            </form>
        </div>
    </section>
@endsection
