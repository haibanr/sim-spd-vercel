<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ApplicantDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $registration = Registration::query()
            ->with(['divisionFirst:id,name', 'divisionSecond:id,name'])
            ->where('user_id', $request->user()->id)
            ->first();

        $audiences = ['all', 'applicants'];

        if ($registration?->status === 'accepted' || $request->user()->role === 'member') {
            $audiences[] = 'accepted_only';
        }

        $announcements = Announcement::query()
            ->whereIn('audience', $audiences)
            ->where('is_published', true)
            ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->latest('published_at')
            ->get();

        return view('applicant.dashboard', compact('announcements', 'registration'));
    }
}
