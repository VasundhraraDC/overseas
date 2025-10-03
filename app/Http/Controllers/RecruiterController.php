<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Mail\InterviewScheduledMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\InterviewNotification;
use App\Models\User;
use App\Models\JobApplication;
use App\Models\Recruiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

use Illuminate\Support\Facades\Log;
use App\Models\Message;
use App\Models\JobPost;
use App\Models\InterviewRequest;
use Illuminate\Support\Facades\DB;

class RecruiterController extends Controller
{

public function dashboard()
{
    $user = auth()->user();

    // Recruiter record for this user
    $recruiter = \App\Models\Recruiter::where('user_id', $user->id)->first();

    // Recruiter's latest jobs (with live applications_count)
    $jobs = [];
    if ($recruiter) {
        $jobs = \App\Models\JobPost::where('recruiter_id', $recruiter->id)
            ->latest()
            ->withCount('applications')   // adds applications_count
            ->take(5)
            ->get();
    }

    // --- Total Candidates = shortlisted (status 'review') for this recruiter ---
    $totalCandidates = 0;
    if ($recruiter) {
        // all job ids owned by this recruiter
        $jobIds = \App\Models\JobPost::where('recruiter_id', $recruiter->id)->pluck('id');

        if ($jobIds->isNotEmpty()) {
            // distinct users who are in 'review' on any of these jobs
            $totalCandidates = \App\Models\JobApplication::whereIn('job_id', $jobIds)
                ->where('status', 'review')
                ->distinct('user_id')
                ->count('user_id');
        }
    }

    // Active jobs count
    $activeJobsCount = $recruiter
        ? \App\Models\JobPost::where('recruiter_id', $recruiter->id)
            ->where('status', 'active')
            ->count()
        : 0;

    // --- Successful Placements = applications marked as 'hired' for this recruiter ---
    $successfulPlacements = 0;
    if ($recruiter) {
        $successfulPlacements = \App\Models\JobApplication::where('status', 'hired')
            ->whereHas('jobPost', function ($q) use ($recruiter) {
                $q->where('recruiter_id', $recruiter->id);
            })
            ->count();
    }


    return view('recruiters.dashboard', compact(
        'user',
        'recruiter',
        'jobs',
        'totalCandidates',
        'activeJobsCount',
        'successfulPlacements',
     
    ));
}
public function store(Request $request)
{
    $validated = $request->validate([
        'agency_name' => 'required|string|max:255',
        'organization_type' => 'required|string',
        'registration_number' => 'nullable|string|max:100',
        'date_of_incorporation' => 'nullable|date',
        'pan_number' => 'nullable|string|max:20',
        'gst_number' => 'nullable|string|max:20',
        'registered_office_address' => 'nullable|string',
        'branch_offices' => 'nullable|string',

        'authorized_name' => 'required|string|max:255',
        'designation' => 'nullable|string|max:255',
        'mobile_number' => 'required|string|max:15',
        'email' => 'required|email|unique:users,email',
        'alternate_contact' => 'nullable|string|max:15',

        'ra_number' => 'nullable|string|max:100',
        'valid_till' => 'nullable|date',
    ]);

    // Create user first
    $user = User::create([
        'first_name'    => $validated['authorized_name'],
        'email'         => $validated['email'],
        'mobile_number' => $validated['mobile_number'],
        'role'          => 'recruiter',
        'password'      => bcrypt(Str::random(12)), // or from form
    ]);

    // Create recruiter profile
    $validated['user_id'] = $user->id;
    $validated['status']  = 'pending';
    Recruiter::create($validated);
    

    return redirect()->route('recruiters.dashboard')
        ->with('success', 'Recruiter registered successfully!');
}

    public function showRegistrationForm()
    {
        return view('recruiters.register');
    }


    public function editProfile()
{
    $user = auth()->user();

    // load recruiter details linked to this user
    $recruiter = \App\Models\Recruiter::where('user_id', $user->id)->firstOrFail();

    // pass both user and recruiter to the blade
    return view('recruiters.recruiter-edit', compact('user','recruiter'));
}
    public function update(Request $request)
{
    $user = auth()->user();
    if (!$user || $user->role !== 'recruiter') {
        return redirect()->route('login')->withErrors('Please log in as a recruiter.');
    }

    $recruiter = \App\Models\Recruiter::where('user_id', $user->id)->firstOrFail();

    $validated = $request->validate([
        // --- Section A ---
        'agency_name' => 'required|string|max:255',
        'organization_type' => 'required|string',
        'registration_number' => 'nullable|string|max:100',
        'date_of_incorporation' => 'nullable|date',
        'pan_number' => 'nullable|string|max:20',
        'gst_number' => 'nullable|string|max:20',
        'registered_office_address' => 'nullable|string',
        'branch_offices' => 'nullable|string',

        // --- Section B ---
        'authorized_name' => 'required|string|max:255',
        'designation' => 'nullable|string|max:255',
        'mobile_number' => 'required|string|max:15',
        'email' => [
            'required',
            'email',
            \Illuminate\Validation\Rule::unique('users', 'email')->ignore($user->id),
        ],
        'alternate_contact' => 'nullable|string|max:15',

        // --- Section C ---
        'ra_number' => 'nullable|string|max:100',
        'valid_till' => 'nullable|date',
        'ra_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png',

        // --- Section D ---
        'sectors' => 'nullable|array',
        'sectors.*' => 'string',
        'countries' => 'nullable|string',
        'avg_candidates_per_year' => 'nullable|integer',
        'partnering_with_foreign_employers' => 'nullable|boolean',
        'mou_contract' => 'nullable|file|mimes:pdf,jpg,jpeg,png',

        // --- Section E ---
        'company_registration_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        'pan_card_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        'gst_certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        'emigration_certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        'mou_agreement_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        'company_profile_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        'office_photos' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        'authorized_signatory_id' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
    ]);

    // Handle file uploads (keep existing if nothing new uploaded)
    $fileFields = [
        'ra_certificate',
        'mou_contract',
        'company_registration_certificate',
        'pan_card_file',
        'gst_certificate_file',
        'emigration_certificate_file',
        'mou_agreement_file',
        'company_profile_file',
        'office_photos',
        'authorized_signatory_id',
    ];

    foreach ($fileFields as $field) {
        if ($request->hasFile($field)) {
            $validated[$field] = $request->file($field)->store('recruiters/'.$field, 'public');
        } else {
            // do not overwrite existing DB value with null
            unset($validated[$field]);
        }
    }

    // Normalize sectors back to string for DB (same as store)
    $validated['sectors'] = $request->filled('sectors')
        ? implode(',', (array) $request->input('sectors'))
        : null;

    // Checkbox normalization (if unchecked, it won't exist in request)
    $validated['partnering_with_foreign_employers'] = $request->boolean('partnering_with_foreign_employers');

    // Update User basic contact info
    $user->update([
        'first_name'     => $request->authorized_name,
        'last_name'      => $user->last_name, // unchanged
        'email'          => $request->email,
        'mobile_number'  => $request->mobile_number,
    ]);

    // Update Recruiter profile
    $recruiter->update($validated);

    return back()->with('success', 'Recruiter profile updated successfully!');
}


public function updateProfile(Request $request)
{
    try {
        $user = auth()->user(); // current recruiter
        if (!$user) {
            return redirect()->route('login');
        }

        // Validate (email unique except current user)
        $validated = $request->validate([
            // --- Section A ---
            'agency_name' => 'required|string|max:255',
            'organization_type' => 'required|string',
            'registration_number' => 'nullable|string|max:100',
            'date_of_incorporation' => 'nullable|date',
            'pan_number' => 'nullable|string|max:20',
            'gst_number' => 'nullable|string|max:20',
            'registered_office_address' => 'nullable|string',
            'branch_offices' => 'nullable|string',

            // --- Section B ---
            'authorized_name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'mobile_number' => 'required|string|max:15',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'alternate_contact' => 'nullable|string|max:15',

            // --- Section C ---
            'ra_number' => 'nullable|string|max:100',
            'valid_till' => 'nullable|date',
            'ra_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png',

            // --- Section D ---
            'sectors' => 'nullable|array',
            'sectors.*' => 'string',
            'countries' => 'nullable|string',
            'avg_candidates_per_year' => 'nullable|integer',
            'partnering_with_foreign_employers' => 'nullable|boolean',
            'mou_contract' => 'nullable|file|mimes:pdf,jpg,jpeg,png',

            // --- Section E ---
            'company_registration_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'pan_card_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'gst_certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'emigration_certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'mou_agreement_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'company_profile_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'office_photos' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'authorized_signatory_id' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        ]);

        // Update User table basics
        $user->first_name = $validated['authorized_name'] ?? $user->first_name;
        $user->email = $validated['email'] ?? $user->email;
        $user->mobile_number = $validated['mobile_number'] ?? $user->mobile_number;
        $user->save();

        // Recruiter row
        $recruiter = Recruiter::firstOrNew(['user_id' => $user->id]);

        // File fields
        $fileFields = [
            'ra_certificate',
            'mou_contract',
            'company_registration_certificate',
            'pan_card_file',
            'gst_certificate_file',
            'emigration_certificate_file',
            'mou_agreement_file',
            'company_profile_file',
            'office_photos',
            'authorized_signatory_id',
        ];
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $validated[$field] = $request->file($field)->store('recruiters/'.$field, 'public');
            } else {
                if (isset($recruiter->{$field})) {
                    $validated[$field] = $recruiter->{$field}; // preserve existing
                }
            }
        }

        // Multi-select sectors to CSV
        $validated['sectors'] = isset($validated['sectors'])
            ? implode(',', $validated['sectors'])
            : ($recruiter->sectors ?? null);

        // Checkbox boolean
        $validated['partnering_with_foreign_employers'] = $request->boolean('partnering_with_foreign_employers');

        $validated['user_id'] = $user->id;
        $recruiter->fill($validated)->save();

        return back()->with('success', 'Profile updated successfully.');
    } catch (\Throwable $e) {
        Log::error('Recruiter updateProfile failed', [
            'msg' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);
        return back()->withErrors('Could not save changes: '.$e->getMessage())->withInput();
    }
}
    


    public function applicants(\App\Models\JobPost $job)
{
    // eager-load applicants -> user
    $job->load(['applications.user']); // requires JobPost hasMany JobApplication as 'applications'

    return view('recruiters.applicants', [
        'job' => $job,
        'applications' => $job->applications, // collection
    ]);
}

public function aiCandidatesForJob(\Illuminate\Http\Request $request, \App\Models\JobPost $job)
{
    // simple auth check: only the owner recruiter can view; adjust as needed
    if (auth()->user()->role !== 'recruiter' || (int)$job->recruiter_id !== (int)auth()->id()) {
        abort(403);
    }

    // call the same matcher base you use elsewhere
    $base = $this->resolveMatcherBase(); // if you have it in another controller, copy that helper here or inject a service
    $k    = max(1, min((int)$request->query('k', 20), 100));
    $url  = rtrim($base, '/').'/recommend/candidates/'.urlencode((string)$job->id).'?k='.$k;

    $results = [];
    try {
        $resp = \Illuminate\Support\Facades\Http::timeout(20)->get($url);
        if ($resp->successful()) {
            $results = $resp->json('results') ?? [];
        }
    } catch (\Throwable $e) {
        \Log::error('AI candidate search error', ['err' => $e->getMessage()]);
    }

    // Build score map: accept various field names and normalize to 0..100 int
    $scoreById = [];
    foreach ($results as $row) {
        // accept both cand_id and id
        $cid = $row['cand_id'] ?? $row['id'] ?? null;

        // accept score | match | similarity (string with % or number 0..1 / 0..100)
        $rawScore = $row['score'] ?? $row['match'] ?? $row['similarity'] ?? null;

        if ($cid !== null && $rawScore !== null) {
            if (is_string($rawScore) && str_ends_with($rawScore, '%')) {
                $rawScore = rtrim($rawScore, '%');
            }
            $val = is_numeric($rawScore) ? (float)$rawScore : null;
            if ($val !== null) {
                if ($val > 0 && $val <= 1) {
                    $val *= 100; // 0..1 -> 0..100
                }
                $scoreById[(int)$cid] = (int) round($val);
            }
        }
    }

    // Eager-load candidate users (collect IDs from cand_id or id)
    $userIds = collect($results)
        ->map(fn($r) => $r['cand_id'] ?? $r['id'] ?? null)
        ->filter()
        ->unique()
        ->values()
        ->all();

    $users = \App\Models\User::whereIn('id', $userIds)->get()->keyBy('id');

    return view('recruiters.ai_candidates', compact('job','results','users','scoreById'));
}

public function aiCandidatesJson(Request $request)
{
    try {
        $q       = trim((string) $request->input('q', ''));       // free-text (skills / title)
        $jobId   = $request->input('job_id');                     // restrict to applicants for a job
        $expRaw  = trim((string) $request->input('exp', ''));     // "0-1", "2-4", "5+"
        $country = trim((string) $request->input('country', '')); // optional, filter by preferred country

        // Start from real candidates (role = user)
        $query = User::query()->where('role', 'user');

        // If a specific job is selected, restrict to applicants of that job
        if (!empty($jobId) && is_numeric($jobId)) {
            $applicantIds = JobApplication::where('job_id', (int) $jobId)
                ->pluck('user_id')
                ->filter()
                ->unique()
                ->values();

            if ($applicantIds->isEmpty()) {
                return response()->json(['results' => []], 200);
            }
            $query->whereIn('id', $applicantIds);
        }

        // Free-text search across known columns (now includes languages & preferred countries)
        if ($q !== '') {
            $like = '%'.mb_strtolower($q).'%';
            $query->where(function ($qq) use ($like) {
                $qq->orWhereRaw('LOWER(preferred_job_role) LIKE ?', [$like])
                   ->orWhereRaw('LOWER(additional_skills) LIKE ?',  [$like])
                   ->orWhereRaw('LOWER(district) LIKE ?',            [$like])
                   ->orWhereRaw('LOWER(tehsil) LIKE ?',              [$like])
                   ->orWhereRaw('LOWER(detail_address_for_communication) LIKE ?', [$like]);

                if (Schema::hasColumn('users', 'languages_known')) {
                    $qq->orWhereRaw('LOWER(languages_known) LIKE ?', [$like]);
                }
                if (Schema::hasColumn('users', 'other_languages_and_certifications')) {
                    $qq->orWhereRaw('LOWER(other_languages_and_certifications) LIKE ?', [$like]);
                }
                if (Schema::hasColumn('users', 'preferred_countries')) {
                    $qq->orWhereRaw('LOWER(preferred_countries) LIKE ?', [$like]);
                }
            });
        }

        // Experience filter (only if column exists)
        if ($expRaw !== '' && Schema::hasColumn('users', 'total_work_experience')) {
            if ($expRaw === '0-1') {
                $query->whereBetween('total_work_experience', [0, 1]);
            } elseif ($expRaw === '2-4') {
                $query->whereBetween('total_work_experience', [2, 4]);
            } elseif ($expRaw === '5+') {
                $query->where('total_work_experience', '>=', 5);
            }
        }

        // Country filter — matches text in preferred_countries (comma-separated TEXT)
        if ($country !== '' && Schema::hasColumn('users', 'preferred_countries')) {
            $query->whereRaw('LOWER(preferred_countries) LIKE ?', ['%'.mb_strtolower($country).'%']);
        }

        // Fetch lightweight fields for the UI
        $users = $query->orderByDesc('created_at')
            ->limit(20)
            ->get([
                'id', 'first_name', 'last_name',
                'preferred_job_role', 'additional_skills',
                'district', 'tehsil', 'detail_address_for_communication',
                'languages_known', 'other_languages_and_certifications',
                'preferred_countries',
                'profile_image',
            ]);

        // ⬇️ Ensure these candidates are upserted into the matcher
        foreach ($users as $u) {
            $this->matcherUpsertCandidateSilently($u);
        }

        // Map to JSON payload
$results = $users->map(function ($u) use ($jobId) {
    $name = trim(($u->first_name ?? '').' '.($u->last_name ?? ''));
    $name = $name !== '' ? $name : 'Candidate #'.$u->id;

    // ---- skills from profile first
    $skills = [];
    if (!empty($u->additional_skills) && strcasecmp($u->additional_skills, 'NA') !== 0) {
        $skills = array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', $u->additional_skills))));
    }

    // ---- if a job is selected, prefer the application’s skills for display
    if (!empty($jobId) && is_numeric($jobId)) {
        $appSkills = \App\Models\JobApplication::where('job_id', (int)$jobId)
            ->where('user_id', $u->id)
            ->value('skills');
        if ($appSkills) {
            $skills = array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', $appSkills))));
        }
    }

    // Languages (same as before) ...
    $langList = [];
    foreach ([(string)($u->languages_known ?? ''), (string)($u->other_languages_and_certifications ?? '')] as $src) {
        if ($src !== '' && strcasecmp($src, 'NA') !== 0) {
            foreach (array_map('trim', preg_split('/[,\\n]+/', $src)) as $p) {
                if ($p !== '') $langList[] = $p;
            }
        }
    }
    $languages = array_values(array_unique($langList));

    $prefCountries = [];
    if (!empty($u->preferred_countries) && strcasecmp($u->preferred_countries, 'NA') !== 0) {
        $prefCountries = array_values(array_filter(array_map('trim',
            preg_split('/[,\\n]+/', (string) $u->preferred_countries)
        )));
    }

    $location = collect([$u->tehsil, $u->district])->filter()->implode(', ');

    return [
        'id'                 => $u->id,
        'name'               => $name,
        'role'               => $u->preferred_job_role ?? '',
        'skills'             => $skills,              // <- now matches application when job selected
        'languages'          => $languages,
        'preferredCountries' => $prefCountries,
        'location'           => $location,
        'avatarUrl'          => $u->profile_image ? asset('storage/'.$u->profile_image) : null,
        'match_percent'      => null,
    ];
})->values()->all();

        // 🔗 If a job is selected, ensure it's in the matcher and fetch scores
        if (!empty($jobId) && is_numeric($jobId)) {
            $job = JobPost::find((int)$jobId);
            if ($job) {
                $this->matcherUpsertJobSilently($job);

                $scoreMap = $this->fetchMatcherScoresForJob((int)$jobId, 50);

                foreach ($results as &$r) {
                    $uid = (int)$r['id'];
                    if (isset($scoreMap[$uid])) {
                        $r['match_percent'] = (int)$scoreMap[$uid];
                    }
                }
                unset($r);
            }
        }

        return response()->json(['results' => $results], 200);

    } catch (\Throwable $e) {
        Log::error('AI candidate search failed', [
            'msg'  => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return response()->json([
            'results' => [],
            'error'   => 'Server error: '.$e->getMessage(),
        ], 500);
    }
}

private function resolveMatcherBase(): string
{
    // Prefer config/services.php ('matcher' => ['url' => 'https://...'])
    // Fallback to env MATCHER_API_URL
    return rtrim(config('services.matcher.url') ?: env('MATCHER_API_URL', 'http://127.0.0.1:8012'), '/');
}

private function matcherUpsertJobSilently(\App\Models\JobPost $job): bool
{
    try {
        $base = $this->resolveMatcherBase();
        if (!$base) return false;

        $payload = [
            'id'               => (string)$job->id,
            'title'            => (string)($job->job_title ?? ''),
            'roles'            => array_values(array_filter([
                (string)($job->sub_category ?? ''),
                (string)($job->category ?? ''),
            ])),
            'skills'           => $job->skills ? array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', (string)$job->skills)))) : [],
            'languages'        => $job->languages ? array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', (string)$job->languages)))) : [],
            'experience_years' => (int)($job->experience_years ?? 0),
            'location'         => collect([$job->city, $job->state, $job->country])->filter()->implode(', '),
            'summary'          => (string)($job->summary ?? ''),
        ];

        \Illuminate\Support\Facades\Http::timeout(15)
            ->post(rtrim($base, '/').'/jobs/upsert', $payload);
        return true;
    } catch (\Throwable $e) {
        \Log::warning('matcherUpsertJobSilently failed', ['err' => $e->getMessage()]);
        return false;
    }
}

private function fetchMatcherScoresForJob(int $jobId, int $k = 50): array
{
    $map = [];
    try {
        $base = $this->resolveMatcherBase();
        if (!$base) return $map;

        $url  = rtrim($base, '/').'/recommend/candidates/'.urlencode((string)$jobId);
        $resp = \Illuminate\Support\Facades\Http::timeout(20)->get($url, ['k' => $k]);

        if (!$resp->successful()) {
            \Log::warning('matcher recommend returned non-200', ['status' => $resp->status(), 'body' => $resp->body()]);
            return $map;
        }

        $data = $resp->json('results') ?? [];
        \Log::info('matcher recommend raw', ['job' => $jobId, 'data' => $resp->json()]); // debug

        foreach ($data as $row) {
            $cid  = $row['cand_id'] ?? $row['id'] ?? null;
            $sc   = $row['score'] ?? $row['match'] ?? $row['similarity'] ?? null;
            if ($cid === null || $sc === null) continue;

            if (is_string($sc) && str_ends_with($sc, '%')) $sc = rtrim($sc, '%');
            if (!is_numeric($sc)) continue;

            $val = (float)$sc;
            if ($val > 0 && $val <= 1) $val *= 100;
            $map[(int)$cid] = (int)round($val);
        }
    } catch (\Throwable $e) {
        \Log::error('fetchMatcherScoresForJob exception', ['err' => $e->getMessage()]);
    }
    return $map;
}

private function matcherUpsertCandidateSilently(\App\Models\User $user): bool
{
    try {
        $base = $this->resolveMatcherBase();
        if (!$base) return false;

        $payload = $this->buildMatcherCandidatePayload($user);

        \Illuminate\Support\Facades\Http::timeout(15)
            ->post(rtrim($base, '/').'/candidates/upsert', $payload);

        return true;
    } catch (\Throwable $e) {
        \Log::warning('matcherUpsertCandidateSilently failed', ['err' => $e->getMessage(), 'uid' => $user->id]);
        return false;
    }
}

private function buildMatcherCandidatePayload(\App\Models\User $user): array
{
    $roles = [];
    if (!empty($user->preferred_job_role) && strcasecmp($user->preferred_job_role, 'NA') !== 0) {
        $roles[] = (string)$user->preferred_job_role;
    }

    $skills = [];
    if (!empty($user->additional_skills) && strcasecmp($user->additional_skills, 'NA') !== 0) {
        $skills = array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', (string)$user->additional_skills))));
    }

    $licenses = [];
    if (!empty($user->other_languages_and_certifications) && strcasecmp($user->other_languages_and_certifications, 'NA') !== 0) {
        $licenses = array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', (string)$user->other_languages_and_certifications))));
    }
    if (!empty($user->driving_license) && strcasecmp($user->driving_license, 'NA') !== 0) {
        $licenses[] = 'Driving License';
    }

    $langList = [];
    foreach ([(string)($user->languages_known ?? ''), (string)($user->other_languages_and_certifications ?? '')] as $src) {
        if ($src !== '' && strcasecmp($src, 'NA') !== 0) {
            foreach (array_map('trim', preg_split('/[,\\n]+/', $src)) as $p) {
                if ($p !== '') $langList[] = $p;
            }
        }
    }
    $languages = array_values(array_unique($langList));

    $expYears = (int)($user->total_work_experience ?? 0);
    $location = collect([$user->tehsil, $user->district])->filter()->implode(', ');

    return [
        'id'               => (string)$user->id,
        'roles'            => $roles,
        'skills'           => $skills,
        'licenses'         => $licenses,
        'languages'        => $languages,
        'experience_years' => $expYears,
        'location'         => $location,
        'resume_text'      => null,
        'expected_salary'  => null,
    ];
}





public function sendMessage(\Illuminate\Http\Request $request)
{
    $sender = auth()->user();
    if (!$sender || $sender->role !== 'recruiter') {
        abort(403, 'Only recruiters can send messages.');
    }

    $validated = $request->validate([
        'recipient_id' => ['required','integer','exists:users,id'],
        'job_id'       => ['nullable','integer','exists:job_posts,id'],
        'subject'      => ['nullable','string','max:255'],
        'body'         => ['required','string'],
        'type'         => ['nullable','string','max:50'], // optional: defaults below
    ]);

    // Default type if not provided
    $validated['type'] = $validated['type'] ?? 'recruiter_message';

    // Create the message
    \App\Models\Message::create([
        'sender_id'   => $sender->id,
        'recipient_id'=> $validated['recipient_id'],
        'job_id'      => $validated['job_id'] ?? null,
        'subject'     => $validated['subject'] ?? null,
        'body'        => $validated['body'],
        'type'        => $validated['type'],
        'is_read'     => false,
    ]);

    return back()->with('success', 'Message sent to candidate.');
}

public function createMessage(Request $request)
{
    $recruiter = auth()->user();
    if (!$recruiter || $recruiter->role !== 'recruiter') {
        return redirect()->route('login')->withErrors('Please log in as a recruiter.');
    }

    try {
        $toId  = (int) $request->query('to');
        $jobId = $request->query('job_id');

        // Candidate to contact (must be a user/candidate)
        $candidate = \App\Models\User::where('id', $toId)
            ->where('role', 'user')
            ->firstOrFail();

        // Build jobs list with a safe owner filter (if your schema has one)
        $jobsQ = \App\Models\JobPost::query()->select('id', 'job_title', 'status');

        if (\Schema::hasColumn('job_posts', 'user_id')) {
            $jobsQ->where('user_id', $recruiter->id);
        } elseif (\Schema::hasColumn('job_posts', 'recruiter_id')) {
            $jobsQ->where('recruiter_id', $recruiter->id);
        }
        // else: no owner column — show recent jobs globally (or add your own filter)

        $jobs = $jobsQ->orderByDesc('created_at')->limit(25)->get();

        // If a job_id is provided, try to load it (no hard owner check to avoid schema assumptions)
        $job = null;
        if (!empty($jobId) && is_numeric($jobId)) {
            $job = \App\Models\JobPost::select('id', 'job_title', 'status')->find($jobId);
        }

        return view('recruiters.create', [
            'candidate' => $candidate,
            'jobs'      => $jobs,
            'job'       => $job,

        ]);
    } catch (\Throwable $e) {
        \Log::error('Create message failed', [
            'err'  => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);
        return back()->with('error', 'Could not open compose message: '.$e->getMessage());
    }
}

public function storeMessage(Request $request)
{
    // must be logged-in recruiter
    $me = auth()->user();
    if (!$me || $me->role !== 'recruiter') {
        return redirect()->route('login')->withErrors('Please log in as a recruiter.');
    }

    // validate
    $v = Validator::make($request->all(), [
        'candidate_id' => ['required','integer','exists:users,id'],
        'job_id'       => ['nullable','integer','exists:job_posts,id'],
        'subject'      => ['required','string','max:255'],
        'message'      => ['required','string','max:5000'],
    ]);
    if ($v->fails()) {
        return back()->withErrors($v)->withInput();
    }

    // ensure the target is actually a candidate
    $candidate = User::where('id', $request->candidate_id)
        ->where('role', 'user')
        ->first();
    if (!$candidate) {
        return back()->withErrors('Selected user is not a candidate.')->withInput();
    }

    // optional: ensure the job belongs to this recruiter (if provided)
    $jobId = $request->job_id ?: null;
    if ($jobId) {
        $owns = JobPost::where('id', $jobId)->where('recruiter_id', $me->recruiter->id ?? null)->exists();
        if (!$owns) {
            return back()->withErrors('You can only reference your own job posts.')->withInput();
        }
    }

   Message::create([
    'sender_id'    => $me->id,
    'recipient_id' => $candidate->id,
    'job_post_id'  => $jobId ?: null,   // map your validated $jobId to job_post_id
    'type'         => 'recruiter_to_candidate', // optional; remove if you don't use it
    'subject'      => $request->subject,
    'body'         => $request->message, // DB column is 'body'
    'is_read'      => 0,                  // start as unread
]);
    return back()->with('success', 'Message sent to the candidate.');
}

public function exportCandidates(Request $request): StreamedResponse
{
    // Treat both 'user' and 'candidate' as candidates
    $candidateRoles = ['user','candidate'];

    // Columns to export: "label" => "users.column" (or __computed)
    $wanted = [
        'ID'               => 'id',
        'First Name'       => 'first_name',
        'Middle Name'      => 'middle_name',
        'Last Name'        => 'last_name',
        'Full Name'        => '__full_name',      // computed
        'Email'            => 'email',
        'Mobile'           => 'mobile_number',
        'Preferred Role'   => 'preferred_job_role',
        'District'         => 'district',
        'State'            => 'state',
        'City'             => 'city',
        'Education'        => 'education_level',
        'Experience Years' => 'experience_years',
        'Skills'           => 'skills',
        'Registered At'    => 'created_at',
    ];

    // Keep only columns that actually exist (computed always included)
    $available = Schema::getColumnListing('users');
    $headers = [];
    $columns = [];
    foreach ($wanted as $label => $col) {
        if (str_starts_with($col, '__') || in_array($col, $available, true)) {
            $headers[] = $label;
            $columns[] = $col;
        }
    }

    $filename = 'candidates_'.now()->format('Ymd_His').'.csv';

    return tap(new StreamedResponse(function () use ($candidateRoles, $headers, $columns) {
        $out = fopen('php://output', 'w');

        // UTF-8 BOM so Excel shows characters correctly
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

        // Header row
        fputcsv($out, $headers);

        // Stream in chunks (memory friendly)
        User::whereIn('role', $candidateRoles)
            ->orderByDesc('created_at')
            ->chunk(1000, function ($chunk) use ($out, $columns) {
                foreach ($chunk as $u) {
                    $row = [];
                    foreach ($columns as $col) {
                        if ($col === '__full_name') {
                            $row[] = trim(implode(' ', array_filter([
                                $u->first_name ?? null,
                                $u->middle_name ?? null,
                                $u->last_name ?? null,
                            ])));
                            continue;
                        }
                        $val = $u->{$col} ?? '';
                        if ($col === 'created_at' && $val) {
                            $val = optional($u->created_at)->format('Y-m-d H:i');
                        }
                        $row[] = is_bool($val) ? ($val ? '1' : '0') : $val;
                    }
                    fputcsv($out, $row);
                }
            });

        fclose($out);
    }), function (StreamedResponse $resp) use ($filename) {
        $resp->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $resp->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');
        $resp->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate');
    });
}

public function shortlist(\Illuminate\Http\Request $request)
{
    $request->validate([
        'job_id'  => 'required|integer|exists:job_posts,id',
        'user_id' => 'required|integer|exists:users,id',
    ]);

    $recruiterUser = auth()->user();
    if (!$recruiterUser || $recruiterUser->role !== 'recruiter') {
        return response()->json(['ok' => false, 'error' => 'Unauthorized'], 401);
    }

    // Resolve recruiters.id for this user if your schema has a recruiters table
    $rid = null;
    if (\Illuminate\Support\Facades\Schema::hasTable('recruiters')) {
        $rid = \App\Models\Recruiter::where('user_id', $recruiterUser->id)->value('id');
    }

    // Ensure the job belongs to this recruiter (supports both styles of storing recruiter_id)
    $job = \App\Models\JobPost::where('id', $request->job_id)
        ->where(function ($q) use ($rid, $recruiterUser) {
            if (!is_null($rid)) {
                $q->where('recruiter_id', $rid);
            }
            // fallback if recruiter_id stores users.id
            $q->orWhere('recruiter_id', $recruiterUser->id);
        })
        ->first();

    if (!$job) {
        return response()->json(['ok' => false, 'error' => 'Job not found or not yours'], 403);
    }

    // Use the enum value exactly as in DB: 'review'
    $statusValue = 'review';

    // If your model uses $fillable, ensure ['job_id','user_id','status'] are fillable or set $guarded=[].
    $app = \App\Models\JobApplication::firstOrCreate(
        ['job_id' => $request->job_id, 'user_id' => $request->user_id],
        ['status' => $statusValue]
    );

    if ($app->status !== $statusValue) {
        $app->status = $statusValue;
        $app->save();
    }

    return response()->json(['ok' => true]);
}


public function shortlisted(\Illuminate\Http\Request $request)
{
    $request->validate([
        'job_id' => 'required|integer|exists:job_posts,id',
    ]);

    $recruiterUser = auth()->user();
    if (!$recruiterUser || $recruiterUser->role !== 'recruiter') {
        return response()->json(['user_ids' => []], 401);
    }

    // resolve recruiter id
    $rid = \App\Models\Recruiter::where('user_id', $recruiterUser->id)->value('id');

    // make sure the job belongs to this recruiter
    $job = \App\Models\JobPost::where('id', $request->job_id)
        ->where('recruiter_id', $rid ?? $recruiterUser->id)
        ->first();

    if (!$job) {
        return response()->json(['user_ids' => []], 403);
    }

    // all candidates already shortlisted
    $userIds = \App\Models\JobApplication::where('job_id', $request->job_id)
        ->where('status', 'review')
        ->pluck('user_id')
        ->unique()
        ->values();

    return response()->json(['user_ids' => $userIds]);
}


public function shortlistedIndex(\Illuminate\Http\Request $request)
{
    $user = auth()->user();
    $recruiter = \App\Models\Recruiter::where('user_id', $user->id)->firstOrFail();

    // Filters (from query string)
    $jobId  = (int) $request->query('job_id', 0);
    $minExp = $request->query('min_exp'); // years
    $maxExp = $request->query('max_exp');

    // For the Job filter dropdown
    $jobs = \App\Models\JobPost::where('recruiter_id', $recruiter->id)
        ->orderByDesc('created_at')
        ->get(['id', 'job_title', 'company_name']);

    // Base query: applications marked "review" (shortlisted) for this recruiter
    $q = \App\Models\JobApplication::query()
        ->where('status', 'review')
        ->whereHas('jobPost', function ($j) use ($recruiter) {
            $j->where('recruiter_id', $recruiter->id);
        })
        ->with([
            // load the job (use the relation method name: jobPost)
            'jobPost:id,job_title,company_name',
            // load the user with actual columns your users table has
            'user:id,first_name,middle_name,last_name,email,profile_image,languages_known,additional_skills',
        ])
        ->orderByDesc('created_at');

    if ($jobId > 0) {
        $q->where('job_id', $jobId);
    }

    // Experience filter against users.total_work_experience
    if (is_numeric($minExp)) {
        $q->whereHas('user', function ($u) use ($minExp) {
            $u->where('total_work_experience', '>=', (int) $minExp);
        });
    }
    if (is_numeric($maxExp)) {
        $q->whereHas('user', function ($u) use ($maxExp) {
            $u->where('total_work_experience', '<=', (int) $maxExp);
        });
    }

    $apps = $q->paginate(20)->appends($request->query());

    return view('recruiters.shortlisted.index', compact(
        'user', 'recruiter', 'jobs', 'apps', 'jobId', 'minExp', 'maxExp'
    ));
}


public function scheduleInterviewForm()
{
    $user = auth()->user();

    // recruiter row (you already use this pattern elsewhere)
    $recruiter = \App\Models\Recruiter::where('user_id', $user->id)->firstOrFail();

    // only this recruiter’s active jobs
    $jobs = JobPost::where('recruiter_id', $recruiter->id)
        ->orderByDesc('created_at')
        ->get(['id','job_title','company_name']);

    return view('recruiters.interviews.create', compact('user','recruiter','jobs'));
}

// RecruiterController@scheduleInterviewStore
public function scheduleInterviewStore(\Illuminate\Http\Request $request)
{
    $user = auth()->user();
    $recruiter = \App\Models\Recruiter::where('user_id', $user->id)->firstOrFail();

    // Validate incoming form
    $data = $request->validate([
        'job_id'        => 'required|integer|exists:job_posts,id',
        'mode'          => 'required|in:online,offline',
        'scheduled_at'  => 'required|date',            // <- form field
        'duration_min'  => 'nullable|integer|min:5|max:480',

        // Conditional fields
        'venue'         => 'nullable|required_if:mode,offline|string',
        'platform'      => 'nullable|required_if:mode,online|string',
        'platform_link' => 'nullable|required_if:mode,online|url',

        'timezone'      => 'nullable|string',
        'notes'         => 'nullable|string',
    ]);

    // Ensure this job belongs to this recruiter
    $job = \App\Models\JobPost::where('id', $data['job_id'])
        ->where('recruiter_id', $recruiter->id)
        ->firstOrFail();

    // Create InterviewRequest (map the form keys to DB columns)
    \App\Models\InterviewRequest::create([
        'recruiter_id'  => $recruiter->id,
        'job_post_id'   => $job->id,                              // <- map job_id -> job_post_id
        'mode'          => $data['mode'],
        'interview_at'  => \Carbon\Carbon::parse($data['scheduled_at']),  // <- map scheduled_at -> interview_at
        'duration_min'  => $data['duration_min'] ?? null,

        'venue'         => $data['mode'] === 'offline' ? ($data['venue'] ?? null) : null,
        'platform'      => $data['mode'] === 'online'  ? ($data['platform'] ?? null) : null,
        'meeting_link'  => $data['mode'] === 'online'  ? ($data['platform_link'] ?? null) : null, // <- map

        'timezone'      => $data['timezone'] ?? config('app.timezone', 'UTC'),
        'notes'         => $data['notes'] ?? null,

        'status'        => 'pending',
        'created_by'    => $user->id,
    ]);

    return redirect()
        ->route('recruiters.interviews.create')
        ->with('success', 'Interview request sent to admin for approval.');
}

public function interviewRequestsIndex(\Illuminate\Http\Request $request)
{
    $user = auth()->user();
    $recruiter = \App\Models\Recruiter::where('user_id', $user->id)->firstOrFail();

    $requests = InterviewRequest::with(['jobPost:id,job_title,company_name'])
        ->where('recruiter_id', $recruiter->id)
        ->orderByDesc('created_at')
        ->paginate(15);

    return view('recruiters.interviews.index', compact('user','recruiter','requests'));
}

/**
 * Notify all shortlisted candidates for the associated job.
 * Enabled ONLY if the request is approved (approved_at not null).
 */
public function interviewNotifyAll(\Illuminate\Http\Request $request, InterviewRequest $interviewRequest)
{
    $user = auth()->user();
    $recruiter = \App\Models\Recruiter::where('user_id', $user->id)->firstOrFail();

    // authorize
    if ((int)$interviewRequest->recruiter_id !== (int)$recruiter->id) {
        abort(403);
    }
    if (is_null($interviewRequest->approved_at)) {
        return back()->withErrors(['notify' => 'Admin approval required before notifying candidates.']);
    }

    // pull shortlisted candidates for that job (status = review)
    $apps = JobApplication::where('job_id', $interviewRequest->job_id)
        ->where('status', 'review')
        ->pluck('user_id');

    // TODO: send messages + emails to all $apps (queue mail + create message rows)
    // For now we just mark notified_at to avoid repeat (you can add a column in migration if you’d like)
    $interviewRequest->notified_at = now();
    $interviewRequest->save();

    // Your messaging/email implementation can be dropped here later:
    // Mail::to(...)->queue(...)
    // Message::create([...])

    return back()->with('status', "Notified {$apps->count()} shortlisted candidates.");
}

public function sendInterviewNotifications(\App\Models\InterviewRequest $interviewRequest)
{
    $user = auth()->user();
    $recruiter = \App\Models\Recruiter::where('user_id', $user->id)->firstOrFail();

    // must belong to this recruiter & be approved
    if ($interviewRequest->recruiter_id !== $recruiter->id || $interviewRequest->status !== 'approved') {
        abort(403);
    }

    $job = \App\Models\JobPost::findOrFail($interviewRequest->job_post_id);

    // All shortlisted applications for this job
    $apps = JobApplication::where('job_id', $job->id)
        ->where('status', 'review')   // shortlisted
        ->with('user:id,email,first_name,middle_name,last_name')
        ->get();

    if ($apps->isEmpty()) {
        return back()->with('status', 'No shortlisted candidates to notify.');
    }

    $sent = 0;
    foreach ($apps as $app) {
        $candidate = $app->user;
        if (!$candidate || empty($candidate->email)) {
            continue;
        }

        // Build in-app body text (your fixed helper)
        $body = $this->buildInAppBody($interviewRequest, $job);

        // 1) Email
        try {
            Mail::to($candidate->email)->send(
                new \App\Mail\InterviewScheduledMail($interviewRequest, $job, $candidate)
            );

            // log email notification
            InterviewNotification::create([
                'interview_request_id' => $interviewRequest->id,
                'user_id'              => $candidate->id,
                'notification_type'    => 'interview_invite',
                'channel'              => 'email',
                'sent_by'              => $user->id,   // <— NEW
                'sent_at'              => now(),
                'read_at'              => null,
                'error'                => null,
            ]);
            $sent++;
        } catch (\Throwable $e) {
            InterviewNotification::create([
                'interview_request_id' => $interviewRequest->id,
                'user_id'              => $candidate->id,
                'notification_type'    => 'interview_invite',
                'channel'              => 'email',
                'sent_by'              => $user->id,   // <— NEW
                'sent_at'              => null,
                'read_at'              => null,
                'error'                => $e->getMessage(),
            ]);
        }

        // 2) In-app message
        InterviewNotification::create([
            'interview_request_id' => $interviewRequest->id,
            'user_id'              => $candidate->id,
            'notification_type'    => 'interview_invite',
            'channel'              => 'in_app',
            'sent_by'              => $user->id,   // <— NEW
            'sent_at'              => now(),
            'read_at'              => null,
            'error'                => null,
        ]);

        // 3) Move application status from review → interview
        if ($app->status !== 'interview') {
            $app->update(['status' => 'interview']);
        }
    }

    return back()->with('status', "Notifications sent: {$sent}");
}

/**
 * Build the in-app message body for an interview invite.
 */
protected function buildInAppBody(
    \App\Models\InterviewRequest $r,
    \App\Models\JobPost $job
): string {
    // Format "When"
    $tz = $r->timezone ?: 'UTC';
    $dt = $r->interview_at
        ? \Carbon\Carbon::parse($r->interview_at, 'UTC')->setTimezone($tz)
        : null;

    $when = $dt ? $dt->format('d M Y, H:i') . " ({$tz})" : 'TBA';

    $lines = [];
    $lines[] = "You've been invited to an interview for: {$job->job_title}";
    $lines[] = "When: {$when}";

    if ($r->mode === 'offline') {
        $lines[] = "Mode: offline";
        $lines[] = "Venue: " . ($r->venue ?: 'TBA');
    } else {
        $lines[] = "Mode: online";
        if (!empty($r->platform)) {
            $lines[] = "Platform: {$r->platform}";
        }
        if (!empty($r->meeting_link)) {
            $lines[] = "Link: {$r->meeting_link}";
        }
    }

    if (!empty($r->notes)) {
        $lines[] = "Notes: {$r->notes}";
    }

    return implode("\n", $lines);
}

/**
 * Quick guard: does this application belong to the current recruiter?
 */
protected function assertOwnsApplication(JobApplication $application): void
{
    $user = auth()->user();
    $recruiter = \App\Models\Recruiter::where('user_id', $user->id)->firstOrFail();

    if (! $application->relationLoaded('jobPost')) {
        $application->load('jobPost:id,recruiter_id');
    }

    if (! $application->jobPost || (int)$application->jobPost->recruiter_id !== (int)$recruiter->id) {
        abort(403, 'You are not allowed to modify this application.');
    }
}

/**
 * Hire a candidate (status: hired)
 */
public function hireApplication(Request $request, JobApplication $application)
{
    $this->assertOwnsApplication($application);

    // allow hire from shortlisted/review or interview
    if (! in_array($application->status, ['review', 'interview'], true)) {
        return back()->with('status', 'Only shortlisted or interview-stage candidates can be hired.');
    }

    // idempotent
    if ($application->status !== 'hired') {
        $application->update([
            'status' => 'hired',
        ]);
    }

    return back()->with('status', 'Candidate marked as Hired.');
}

/**
 * Reject a candidate (status: rejected)
 */
public function rejectApplication(Request $request, JobApplication $application)
{
    $this->assertOwnsApplication($application);

    // allow reject from shortlisted/review or interview
    if (! in_array($application->status, ['review', 'interview'], true)) {
        return back()->with('status', 'Only shortlisted or interview-stage candidates can be rejected.');
    }

    // optional: reason (if you later add a column, wire it here)
    // $reason = (string) $request->input('reason', '');

    if ($application->status !== 'rejected') {
        $application->update([
            'status' => 'rejected',
            // 'reject_reason' => $reason,
        ]);
    }

    return back()->with('status', 'Candidate marked as Rejected.');
}

public function hiredIndex(\Illuminate\Http\Request $request)
{
    $user = auth()->user();
    $recruiter = \App\Models\Recruiter::where('user_id', $user->id)->firstOrFail();

    $jobId = (int) $request->query('job_id', 0);

    // For the job filter dropdown
    $jobs = \App\Models\JobPost::where('recruiter_id', $recruiter->id)
        ->orderByDesc('created_at')
        ->get(['id','job_title','company_name']);

    $q = \App\Models\JobApplication::query()
        ->where('status', 'hired')
        ->whereHas('jobPost', function ($j) use ($recruiter) {
            $j->where('recruiter_id', $recruiter->id);
        })
        ->when($jobId > 0, function ($qq) use ($jobId) {
            $qq->where('job_id', $jobId); // JobApplication uses job_id
        })
        ->with([
    'jobPost:id,job_title,company_name',
    'user:id,email,first_name,middle_name,last_name,profile_image,total_work_experience,tehsil,district,languages_known,additional_skills',
])
        ->orderByDesc('updated_at');

    $apps = $q->paginate(20)->appends($request->query());

    return view('recruiters.hired.index', compact('user','recruiter','jobs','apps','jobId'));
}
}
