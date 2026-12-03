<?php

namespace App\Http\Controllers\CDC;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Models\Course;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function __construct()
    {
        //
    }

    public function index(Request $request)
    {
        $query = Site::query()->with('courses');

        if ($request->boolean('include_archived')) {
            $query->where('is_archived', true);
        } else {
            $query->where('is_archived', false);
        }

        $sites = $query->orderBy('company_name')->paginate(25)->withQueryString();

        return view('cdc.sites.index', compact('sites'));
    }

    public function create()
    {
        $courses = Course::orderBy('code')->get();
        return view('cdc.sites.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:200'],
            'contact_person' => ['nullable', 'string', 'max:150'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'schedule' => ['nullable', 'string'],
            'allowance' => ['boolean'],
            'allowance_amount' => ['nullable', 'numeric', 'min:0'],
            'moa_status' => ['required', 'in:none,draft,signed,expired'],
            'moa_validity_date' => ['nullable', 'date'],
            'notes_from_past_batches' => ['nullable', 'string'],
            'course_ids' => ['nullable', 'array'],
            'course_ids.*' => ['exists:courses,id'],
            'is_archived' => ['boolean'],
        ]);

        $site = Site::create([
            ...$validated,
            'created_by' => auth()->id(),
            'allowance' => $request->boolean('allowance'),
            'is_archived' => $request->boolean('is_archived'),
        ]);

        $site->courses()->sync($validated['course_ids'] ?? []);

        return redirect()->route('cdc.sites.show', $site)
            ->with('success', 'Partner site created.');
    }

    public function show(Site $site)
    {
        $site->load('courses', 'slots.batch');
        return view('cdc.sites.show', compact('site'));
    }

    public function edit(Site $site)
    {
        $courses = Course::orderBy('code')->get();
        $selected = $site->courses->pluck('id')->toArray();
        return view('cdc.sites.edit', compact('site', 'courses', 'selected'));
    }

    public function update(Request $request, Site $site)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:200'],
            'contact_person' => ['nullable', 'string', 'max:150'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'schedule' => ['nullable', 'string'],
            'allowance' => ['boolean'],
            'allowance_amount' => ['nullable', 'numeric', 'min:0'],
            'moa_status' => ['required', 'in:none,draft,signed,expired'],
            'moa_validity_date' => ['nullable', 'date'],
            'notes_from_past_batches' => ['nullable', 'string'],
            'course_ids' => ['nullable', 'array'],
            'course_ids.*' => ['exists:courses,id'],
            'is_archived' => ['boolean'],
        ]);

        $site->update([
            ...$validated,
            'allowance' => $request->boolean('allowance'),
            'is_archived' => $request->boolean('is_archived'),
        ]);

        $site->courses()->sync($validated['course_ids'] ?? []);

        return redirect()->route('cdc.sites.show', $site)
            ->with('success', 'Partner site updated.');
    }

    public function destroy(Site $site)
    {
        $site->update(['is_archived' => true]);
        return redirect()->route('cdc.sites.index')
            ->with('success', 'Site archived.');
    }
}
