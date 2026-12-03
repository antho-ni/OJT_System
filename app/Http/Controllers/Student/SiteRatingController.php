<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\SiteRating;
use App\Models\Site;
use App\Models\Placement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteRatingController extends Controller
{
    public function create(Site $site)
    {
        $placement = Placement::where('student_id', Auth::id())
            ->where('site_id', $site->id)
            ->where('status', 'completed')
            ->first();

        if (!$placement) {
            return redirect()->route('student.sites.show', $site)
                ->with('error', 'You can only rate a site after completing OJT there.');
        }

        $existingRating = SiteRating::where('student_id', Auth::id())
            ->where('site_id', $site->id)
            ->first();

        if ($existingRating) {
            return redirect()->route('student.sites.show', $site)
                ->with('info', 'You have already rated this site.');
        }

        return view('student.site_ratings.create', compact('site'));
    }

    public function store(Request $request, Site $site)
    {
        $validated = $request->validate([
            'tasks_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'guidance_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'allowance_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string'],
        ]);

        SiteRating::create([
            'site_id' => $site->id,
            'student_id' => Auth::id(),
            'tasks_rating' => $validated['tasks_rating'],
            'guidance_rating' => $validated['guidance_rating'],
            'allowance_rating' => $validated['allowance_rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('student.sites.show', $site)
            ->with('success', 'Thank you for rating this site.');
    }
}
