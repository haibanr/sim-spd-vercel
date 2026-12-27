<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateRegistrationStatusRequest;
use App\Models\Announcement;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $metrics = [
            'total' => Registration::query()->count(),
            'waiting' => Registration::query()->whereIn('status', ['pending', 'review'])->count(),
            'accepted' => Registration::query()->where('status', 'accepted')->count(),
            'rejected' => Registration::query()->where('status', 'rejected')->count(),
            'announcements' => Announcement::query()
                ->where('is_published', true)
                ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
                ->count(),
        ];

        $latestRegistrations = Registration::query()
            ->with(['user:id,name,email', 'divisionFirst:id,name'])
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('latestRegistrations', 'metrics'));
    }

    public function applicants(Request $request): View
    {
        $search = $request->query('q');
        $search = is_string($search) ? trim($search) : '';
        $status = $request->query('status');
        $status = is_string($status) && in_array($status, Registration::STATUSES, true) ? $status : '';

        $registrations = Registration::query()
            ->with(['user:id,name,email', 'divisionFirst:id,name', 'divisionSecond:id,name'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('full_name', 'like', '%'.$search.'%')
                        ->orWhere('nim_or_id', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.applicants.index', compact('registrations', 'search', 'status'));
    }

    public function showApplicant(Registration $registration): View
    {
        $registration->load([
            'user:id,name,email,role',
            'divisionFirst:id,name',
            'divisionSecond:id,name',
            'reviewer:id,name',
        ]);

        return view('admin.applicants.show', [
            'registration' => $registration,
            'statuses' => Registration::STATUSES,
        ]);
    }

    public function updateApplicant(
        UpdateRegistrationStatusRequest $request,
        Registration $registration,
    ): RedirectResponse {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $registration, $validated): void {
            $registration = Registration::query()
                ->with('user')
                ->lockForUpdate()
                ->findOrFail($registration->id);

            $registration->status = $validated['status'];
            $registration->stage_note = $validated['stage_note'] ?? null;
            $registration->reviewed_by = $request->user()->id;
            $registration->reviewed_at = now();
            $registration->save();

            if ($registration->user !== null && $registration->user->role !== 'admin') {
                $registration->user->role = $validated['status'] === 'accepted' ? 'member' : 'applicant';
                $registration->user->save();
            }
        });

        return to_route('admin.applicants.show', $registration)
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
