<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Announcement;
use App\Models\Division;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class PublicPortalController extends Controller
{
    public function home(): View
    {
        $programs = collect($this->programs())
            ->where('status', 'upcoming')
            ->take(3)
            ->values()
            ->all();

        $news = collect([
            [
                'title' => 'Open Recruitment SPD',
                'excerpt' => 'Pendaftaran anggota baru SPD dibuka untuk siswa yang ingin belajar, bertumbuh, dan berkontribusi.',
                'image' => 'images/berita_Open_Recruitment.jpeg',
            ],
        ])
            ->filter(fn (array $item): bool => Storage::disk('public')->exists($item['image']))
            ->map(fn (array $item): array => [...$item, 'image_url' => Storage::disk('public')->url($item['image'])])
            ->values()
            ->all();

        $storageHero = storage_path('app/public/images/hero-spd.jpg');
        $publicHero = public_path('images/hero-spd.jpg');
        $heroImage = is_file($storageHero)
            ? asset('storage/images/hero-spd.jpg')
            : (is_file($publicHero) ? asset('images/hero-spd.jpg') : null);
        $publicAnnouncements = Announcement::query()
            ->where('audience', 'all')
            ->where('is_published', true)
            ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.home', compact('heroImage', 'news', 'programs', 'publicAnnouncements'));
    }

    public function struktur(): View
    {
        $divisionContent = [
            ['name' => 'DIKPER', 'description' => 'Pendidikan, Pelatihan, dan Personalia. Mengembangkan kompetensi serta kesiapan anggota SPD.', 'image' => 'images/divisi_dikper.jpeg'],
            ['name' => 'AOPP', 'description' => 'Absensi, Operasi, Pengamanan, dan Pelaporan. Mengawal kesiapan dan ketertiban pelaksanaan kegiatan.', 'image' => 'images/divisi_aopp.jpeg'],
            ['name' => 'PROK', 'description' => 'Keprotokolan. Mengatur tata acara dan protokol kegiatan resmi SPD.', 'image' => 'images/divisi_prok.jpeg'],
            ['name' => 'AKLH', 'description' => 'Administrasi, Keuangan, Logistik, dan Hubungan Masyarakat. Mendukung pengelolaan dan komunikasi organisasi.', 'image' => 'images/divisi_aklh.jpeg'],
            ['name' => 'DKE', 'description' => 'Dewan Kode Etik. Menjaga penerapan kode etik dan nilai organisasi SPD.', 'image' => 'images/divisi_dke.jpeg'],
            ['name' => 'KOMANDO', 'description' => 'Mengoordinasikan tugas lapangan dan memastikan arahan organisasi berjalan tertib.', 'image' => 'images/divisi_komando.jpeg'],
        ];
        $divisions = collect($divisionContent)
            ->filter(fn (array $division): bool => Storage::disk('public')->exists($division['image']))
            ->map(fn (array $division): array => [...$division, 'image_url' => Storage::disk('public')->url($division['image'])])
            ->values()
            ->all();

        return view('public.struktur', compact('divisions'));
    }

    public function prokerIndex(): View
    {
        $query = trim((string) request()->query('q', ''));
        $status = request()->query('status');
        $validStatuses = ['upcoming', 'ongoing', 'completed'];
        $status = is_string($status) && in_array($status, $validStatuses, true) ? $status : '';

        $filteredPrograms = collect($this->programs())
            ->filter(function (array $program) use ($query, $status): bool {
                $matchesStatus = $status === '' || $program['status'] === $status;
                $searchable = mb_strtolower($program['title'].' '.$program['short_description'].' '.$program['category']);
                $matchesQuery = $query === '' || str_contains($searchable, mb_strtolower($query));

                return $matchesStatus && $matchesQuery;
            })
            ->values();

        $perPage = 6;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $programs = new LengthAwarePaginator(
            $filteredPrograms->forPage($page, $perPage)->values(),
            $filteredPrograms->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => request()->query()],
        );

        return view('public.proker.index', compact('programs', 'query', 'status'));
    }

    public function prokerShow(string $slug): View
    {
        $program = collect($this->programs())->firstWhere('slug', $slug);

        abort_if($program === null, 404);

        return view('public.proker.show', compact('program'));
    }

    public function daftarForm(): View
    {
        $divisions = ['DIKPER', 'AOPP', 'PROK', 'AKLH', 'DKE', 'KOMANDO'];

        return view('public.daftar', compact('divisions'));
    }

    public function daftarStore(StoreRegistrationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $divisionIds = Division::query()
            ->whereIn('name', [$validated['division_first'], $validated['division_second']])
            ->pluck('id', 'name');
        $divisionFirstId = $divisionIds->get($validated['division_first']);
        $divisionSecondId = $divisionIds->get($validated['division_second']);

        if ($divisionFirstId === null || $divisionSecondId === null) {
            throw new RuntimeException('Divisi pendaftaran belum tersedia. Jalankan seeder SPD terlebih dahulu.');
        }

        $portfolioPath = null;

        if ($request->hasFile('portfolio')) {
            $portfolioPath = $request->file('portfolio')->store('registrations', 'public');

            if ($portfolioPath === false) {
                throw new RuntimeException('Berkas pendaftaran gagal disimpan.');
            }
        }

        try {
            $user = DB::transaction(function () use ($validated, $portfolioPath, $divisionFirstId, $divisionSecondId): User {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'applicant',
                ]);

                Registration::create([
                    'user_id' => $user->id,
                    'name' => $validated['name'],
                    'student_id' => $validated['student_id'],
                    'full_name' => $validated['name'],
                    'nim_or_id' => $validated['student_id'],
                    'email' => $validated['email'],
                    'division_first' => $validated['division_first'],
                    'division_second' => $validated['division_second'],
                    'division_first_id' => $divisionFirstId,
                    'division_second_id' => $divisionSecondId,
                    'portfolio_path' => $portfolioPath,
                    'cv_path' => $portfolioPath,
                    'motivation' => $validated['motivation'],
                    'notes' => $validated['motivation'],
                    'status' => 'pending',
                ]);

                return $user;
            });
        } catch (Throwable $exception) {
            if ($portfolioPath !== null) {
                Storage::disk('public')->delete($portfolioPath);
            }

            throw $exception;
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login')
            ->with('success', 'Pendaftaran berhasil dikirim. Silakan login menggunakan email dan password yang didaftarkan.')
            ->withInput(['email' => $user->email]);
    }

    /**
     * Contoh data program; ganti dengan query Eloquent dan eager loading (with()).
     *
     * @return array<int, array<string, mixed>>
     */
    private function programs(): array
    {
        $programs = [
            [
                'slug' => 'diklap',
                'title' => 'DIKLAP',
                'short_description' => 'Pendidikan dan latihan lapangan untuk membangun ketahanan, kerja sama, dan kepemimpinan anggota.',
                'status' => 'upcoming',
                'category' => 'Pendidikan dan Pelatihan',
                'image' => 'images/proker_DIKLAP.jpeg',
            ],
            [
                'slug' => 'diksar',
                'title' => 'DIKSAR',
                'short_description' => 'Pembekalan dasar bagi calon anggota untuk memahami disiplin, nilai, dan tanggung jawab SPD.',
                'status' => 'upcoming',
                'category' => 'Pendidikan Dasar',
                'image' => 'images/proker_DIKSAR.jpeg',
            ],
            [
                'slug' => 'open-recruitment',
                'title' => 'Open Recruitment',
                'short_description' => 'Penerimaan anggota baru untuk siswa yang siap belajar, bertumbuh, dan berkontribusi bersama SPD.',
                'status' => 'upcoming',
                'category' => 'Penerimaan Anggota',
                'image' => 'images/proker_Open_Recruitment.jpeg',
            ],
        ];

        return collect($programs)
            ->filter(fn (array $program): bool => Storage::disk('public')->exists($program['image']))
            ->map(fn (array $program): array => [...$program, 'image_url' => Storage::disk('public')->url($program['image'])])
            ->values()
            ->all();
    }
}
