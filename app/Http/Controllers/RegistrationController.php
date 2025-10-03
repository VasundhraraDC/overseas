<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Message;
use Illuminate\Support\Str;
use App\Models\JobApplication;
use App\Models\CandidateProfileView; // if you have this model

class RegistrationController extends Controller
{
    /* ====================== DASHBOARD & BASIC VIEWS ====================== */

 public function dashboard()
{
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('login')->withErrors('Please log in first.');
    }

    /* ---- counts ---- */
    $activeApplicationsCount = \App\Models\JobApplication::where('user_id', $user->id)
        ->whereIn('status', ['submitted', 'review', 'interview'])
        ->count();

    $profileViews = class_exists(\App\Models\CandidateProfileView::class)
        ? \App\Models\CandidateProfileView::where('candidate_id', $user->id)->count()
        : 0;

    $recentApplications = \App\Models\JobApplication::with('jobPost')
        ->where('user_id', $user->id)
        ->latest()
        ->take(5)
        ->get();

    /* ---- recent messages for this candidate ---- */
    $recentMessages = \App\Models\Message::with(['sender:id,first_name,last_name', 'jobPost:id,job_title'])
        ->where('recipient_id', $user->id)
        ->latest()
        ->limit(5)
        ->get();

    $unreadCount = \App\Models\Message::where('recipient_id', $user->id)
        ->where('is_read', false)
        ->count();

    /* ---- profile completion logic ---- */
    $hasBasic =
        filled($user->first_name) &&
        filled($user->last_name) &&
        filled($user->gender) &&
        filled($user->date_of_birth) &&
        filled($user->mobile_number) &&
        filled($user->email) &&
        (filled($user->detail_address_for_communication) || filled($user->address_of_candidate)) &&
        filled($user->district) &&
        filled($user->tehsil) &&
        filled($user->pincode) &&
        filled($user->qualification);

    $hasWork =
        (
            strcasecmp((string)$user->previous_work_experience, 'No') === 0
            && filled($user->total_work_experience)
        )
        ||
        (
            strcasecmp((string)$user->previous_work_experience, 'Yes') === 0
            && filled($user->total_work_experience)
            && filled($user->national_work_experience_details)
            && filled($user->international_work_experience_details)
        );

    $hasSkills =
        filled($user->languages_known) &&
        filled($user->preferred_job_role) &&
        filled($user->additional_skills);

    // documents: try user table first, fallback to job_applications
    $docUserCols = [
        $user->resume_file ?? null,
        $user->passport_copy ?? null,
        $user->visa_or_work_permit ?? null,
        $user->education_certificates ?? null,
        $user->photograph ?? ($user->profile_image ?? null),
    ];
    $docsCount = collect($docUserCols)->filter(fn($v) => filled($v))->count();

    if ($docsCount === 0) {
        $latestApp = \App\Models\JobApplication::with('jobPost')
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        if ($latestApp) {
            $docsCount = collect([
                $latestApp->resume ?? null,
                $latestApp->passport ?? null,
                $latestApp->certificates ?? null,
                $latestApp->photo ?? null,
            ])->filter(fn($v) => filled($v))->count();
        }
    }
    $hasDocs = $docsCount >= 3;

    $profileCompletion =
          ($hasBasic ? 35 : 0)
        + ($hasWork  ? 25 : 0)
        + ($hasSkills ? 20 : 0)
        + ($hasDocs   ? 20 : 0);

    $sectionStatus = [
        'basic'  => $hasBasic,
        'work'   => $hasWork,
        'skills' => $hasSkills,
        'docs'   => $hasDocs,
    ];

    return view('candidates.candidates', [
        'user'                    => $user,
        'activeApplicationsCount' => $activeApplicationsCount,
        'profileViews'            => $profileViews,
        'profileCompletion'       => $profileCompletion,
        'sectionStatus'           => $sectionStatus,
        'recentApplications'      => $recentApplications,
        'recentMessages'          => $recentMessages,
        'unreadCount'             => $unreadCount,
    ]);
}


public function messages()
{
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('login')->withErrors('Please log in first.');
    }

    // All messages for this candidate
    $messages = Message::with(['sender:id,first_name,last_name', 'jobPost:id,job_title'])
        ->where('recipient_id', $user->id)
        ->latest()
        ->paginate(10); // paginate for inbox

    $unreadCount = Message::where('recipient_id', $user->id)
        ->where('is_read', false)
        ->count();

    return view('candidates.inbox', compact('messages', 'unreadCount'));
}


public function showCandidate($id)
{
    // The candidate being viewed
    $candidate = User::findOrFail($id);

    // If a recruiter (not the same user) is viewing, log a profile view (throttled)
    if (
        auth()->check() &&
        auth()->user()->role === 'recruiter' &&
        auth()->id() !== $candidate->id &&
        !CandidateProfileView::hasViewed($candidate->id, auth()->id(), 1) // 1 hour throttle
    ) {
        CandidateProfileView::create([
            'candidate_id' => $candidate->id,
            'recruiter_id' => auth()->id(),
        ]);
    }

    // Optional: show the most recent application from this candidate
    $application = JobApplication::where('user_id', $candidate->id)->latest()->first();

    return view('candidates.show', compact('candidate', 'application'));
}
    // Show all users (formerly candidates)
    public function index()
    {
        $users = User::all();
        return view('candidates.index', compact('users'));
    }

  // when candidate views their own profile
public function showProfile()
{
    $candidate = auth()->user();

    $latestApplication = \App\Models\JobApplication::where('user_id', $candidate->id)
        ->latest('id')
        ->first();

    return view('candidates.show', compact('candidate', 'latestApplication'));
}

// if you also have a route like candidates.show/{id} (recruiter opens profile)
public function showProfileById($id)
{
    $candidate = \App\Models\User::findOrFail($id);

    $latestApplication = \App\Models\JobApplication::where('user_id', $candidate->id)
        ->latest('id')
        ->first();

    return view('candidates.show', compact('candidate', 'latestApplication'));
}
    public function editProfile()
    {
        $candidate = auth()->user();
        if (!$candidate) {
            return redirect()->route('login')->withErrors('Please log in first.');
        }
        return view('candidates.edit', compact('candidate'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('candidates.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('candidates.edit', compact('user'));
    }

    /* ====================== REGISTRATION / SAVE ====================== */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'First_Name' => 'required|string|max:255',
            'Middle_Name' => 'nullable|string|max:255',
            'Last_Name' => 'nullable|string|max:255',
            'Gender' => 'required|string|max:10',
            'Date_of_Birth' => 'required|string|max:20',
            'Mobile_Number' => 'required|string|max:20|unique:users,mobile_number',
            'Whatsapp_Number' => 'nullable|string|max:20',
            'Email_ID' => 'required|email|max:255|unique:users,email',
            'Height_(in_cms)' => 'nullable|integer',
            'District' => 'nullable|string|max:255',
            'Tehsil' => 'nullable|string|max:255',
            'Detail_Address_for_Communication' => 'nullable|string|max:500',
            'Passport' => 'nullable|string|max:10',
            'Aadhaar_Details' => 'nullable|string|max:20',
            'Pincode' => 'nullable|string|max:10',
            'Driving_License' => 'nullable|string|max:100',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'Qualification' => 'nullable|string|max:100',
            'Graduation/Post_Graduation_Details' => 'nullable|string|max:500',
            'Previous_Work_Experience' => 'nullable|string|max:10',
            'Total_work_experience' => 'nullable|integer',
            'National_Work_experience_details' => 'nullable|string|max:500',
            'International_Work_experience_details' => 'nullable|string|max:500',
            'Languages_Known' => 'nullable|string|max:500',
            'Other_Languages_and_Certifications' => 'nullable|string|max:500',
            'Preferred_Job_Role' => 'nullable|string|max:255',
            'Additional_Skills' => 'nullable|string|max:500',
        ]);

        $profileImagePath = null;
        if ($request->hasFile('profile_image')) {
            $profileImagePath = $request->file('profile_image')->store('profile_images', 'public');
        }

        $user = new User();
        $user->first_name = $validated['First_Name'];
        $user->middle_name = $request->Middle_Name;
        $user->last_name = $request->Last_Name;
        $user->gender = $validated['Gender'];
        $user->date_of_birth = Carbon::parse($validated['Date_of_Birth'])->format('Y-m-d');
        $user->mobile_number = $validated['Mobile_Number'];
        $user->whatsapp_number = $request->Whatsapp_Number;
        $user->email = $validated['Email_ID'];
        $user->height_in_cms = $request->input('Height_(in_cms)');
        $user->district = $request->District;
        $user->tehsil = $request->Tehsil;
        $user->detail_address_for_communication = $request->Detail_Address_for_Communication;
        $user->passport = $request->Passport;
        $user->aadhaar_details = $request->Aadhaar_Details;
        $user->pincode = $request->Pincode;
        $user->driving_license = $request->Driving_License;
        $user->profile_image = $profileImagePath;
        $user->qualification = $request->Qualification;
        $user->graduation_post_graduation_details = $request->input('Graduation/Post_Graduation_Details');
        $user->previous_work_experience = $request->Previous_Work_Experience ?? "No";
        $user->total_work_experience = $request->Total_work_experience ?? 0;
        $user->national_work_experience_details = $request->National_Work_experience_details ?? null;
        $user->international_work_experience_details = $request->International_Work_experience_details ?? null;
        $user->languages_known = $request->Languages_Known ?? null;
        $user->other_languages_and_certifications = $request->Other_Languages_and_Certifications;
        $user->preferred_job_role = $request->Preferred_Job_Role;
        $user->additional_skills = $request->Additional_Skills;
        $user->save();

        // Non-blocking: upsert to matcher so candidate appears in recommendations
        $this->matcherUpsertCandidateSilently($user);

        return redirect()->route('login')
            ->with('success', 'You have successfully registered! Please login to continue.');
    }

    /* ====================== DIRECT RESUME DOWNLOAD (kept) ====================== */

    public function downloadResume(Request $request, $id = null)
    {
        return $this->downloadMyResume($request);
    }

    public function downloadMyResume(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $payload = $this->buildPayloadFromUser($user);

        try {
            $endpoint = $this->resolveResumeEndpoint();
            $resp = Http::timeout(60)->accept('application/pdf')->asJson()->post($endpoint, $payload);

            if (!$this->isPdfResponse($resp)) {
                Log::error('Resume API error (download)', [
                    'endpoint' => $endpoint, 'status' => $resp->status(),
                    'ct' => $resp->header('content-type'), 'body' => Str::limit($resp->body() ?? '', 800),
                ]);
                return back()->with('error', 'Could not generate resume. Please try again.');
            }

            $filename = 'resume_'.($user->id ?? 'me').'.pdf';
            return response($resp->body(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
            ]);
        } catch (\Throwable $e) {
            Log::error('Resume API exception (download)', ['err' => $e->getMessage()]);
            return back()->with('error', 'Error generating resume: '.$e->getMessage());
        }
    }

    /* ====================== PREVIEW → EDIT → DOWNLOAD FLOW ====================== */

    // 1) GET preview page with prefilled form + initial PDF preview
    public function previewResume(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $form = $this->prefillFormFromUser($user);
        $previewUrl = $this->generateAndStorePreview($form, $user);

        return view('candidates.resume_preview', [
            'candidate'  => $user,
            'form'       => $form,
            'previewUrl' => $previewUrl,
        ]);
    }

    // 2) POST updated fields → regenerate preview, stay on page
    public function updateResumePreview(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $form = $this->formFromRequest($request, $user);
        $previewUrl = $this->generateAndStorePreview($form, $user);

        return view('candidates.resume_preview', [
            'candidate'  => $user,
            'form'       => $form,
            'previewUrl' => $previewUrl,
            'saved'      => true,
        ]);
    }

    // 3) POST edited fields → download final PDF
    public function downloadEditedResume(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $form = $this->formFromRequest($request, $user);
        $payload = $this->buildPayloadFromForm($form);

        try {
            $endpoint = $this->resolveResumeEndpoint();
            $resp = Http::timeout(60)->accept('application/pdf')->asJson()->post($endpoint, $payload);

            if (!$this->isPdfResponse($resp)) {
                Log::error('Resume API error (downloadEdited)', [
                    'endpoint' => $endpoint, 'status' => $resp->status(),
                    'ct' => $resp->header('content-type'), 'body' => Str::limit($resp->body() ?? '', 800),
                ]);
                return back()->with('error', 'Could not generate resume. Please try again.');
            }

            $filename = 'resume_'.($user->id ?? 'me').'.pdf';
            return response($resp->body(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
            ]);
        } catch (\Throwable $e) {
            Log::error('Resume API exception (downloadEdited)', ['err' => $e->getMessage()]);
            return back()->with('error', 'Error generating resume: '.$e->getMessage());
        }
    }

    /* ====================== MATCHER: CANDIDATE-FACING ENDPOINTS ====================== */

    // JSON endpoint: top-K jobs recommended for the logged-in candidate (used by candidate UI)
  public function apiRecommendJobs(\Illuminate\Http\Request $request)
{
    $user = auth()->user();
    if (!$user) {
        return response()->json(['error' => 'unauthorized'], 401);
    }

    // ensure candidate exists in matcher (non-blocking)
    $this->matcherUpsertCandidateSilently($user);

    try {
        $base = $this->resolveMatcherBase();
        $k    = max(1, min((int)$request->query('k', 10), 50));
        $url  = rtrim($base, '/').'/recommend/jobs/'.urlencode((string)$user->id).'?k='.$k;

        $resp = \Illuminate\Support\Facades\Http::timeout(20)->get($url);
        if (!$resp->successful()) {
            \Log::warning('Matcher recommend jobs failed', [
                'status' => $resp->status(),
                'body'   => \Illuminate\Support\Str::limit($resp->body() ?? '', 300),
            ]);
            return response()->json(['results' => []], 200);
        }

        $rows = (array)($resp->json('results') ?? []);

        // collect job ids from matcher (preserve order)
        $jobIds = collect($rows)
            ->map(function ($r) { return (int)($r['job_id'] ?? $r['id'] ?? 0); })
            ->filter()
            ->unique()
            ->values();

        if ($jobIds->isEmpty()) {
            return response()->json(['results' => []], 200);
        }

        // load jobs to decorate cards
        $jobs = \App\Models\JobPost::whereIn('id', $jobIds->all())->get([
            'id',
            'job_title',
            'company_name',
            'skills',                 // comma/semicolon/newline separated
            'salary_min',
            'salary_max',
            'salary_period',
            'city', 'state', 'country',
            'created_at',
        ])->keyBy('id');

        // build results
        $results = [];
        foreach ($rows as $r) {
            $jid = (int)($r['job_id'] ?? $r['id'] ?? 0);
            if (!$jid) continue;

            // normalize score -> 0..100 int
            $raw = $r['match_percent'] ?? $r['score'] ?? null;
            $pct = null;
            if (is_numeric($raw)) {
                $pct = ($raw <= 1) ? (int)round($raw * 100) : (int)round($raw);
            }
            // skip low matches
            if ($pct !== null && $pct < 10) {
                continue;
            }

            $job = $jobs->get($jid);
            if (!$job) continue;

            // top-4 skills from job post
            $skills = [];
            if (!empty($job->skills)) {
                $skills = array_slice(
                    array_values(array_filter(array_map('trim', preg_split('/[,;\n]+/', (string)$job->skills)))),
                    0, 4
                );
            }

            // salary pretty text
            $per = (string)($job->salary_period ?? '');
            $min = is_null($job->salary_min) ? null : number_format((float)$job->salary_min, 0);
            $max = is_null($job->salary_max) ? null : number_format((float)$job->salary_max, 0);
            $salaryText = null;
            if ($min && $max)      $salaryText = "{$min} – {$max}" . ($per ? " {$per}" : '');
            elseif ($min)          $salaryText = "{$min}" . ($per ? " {$per}" : '');
            elseif ($max)          $salaryText = "{$max}" . ($per ? " {$per}" : '');

            $results[] = [
                'id'             => $jid,
                'title'          => $job->job_title ?? 'Job',
                'company'        => $job->company_name ?? '',
                'location'       => collect([$job->city, $job->state, $job->country])->filter()->implode(', '),
                'skills'         => $skills,                   // <= top 4 skills
                'salary_min'     => $job->salary_min,
                'salary_max'     => $job->salary_max,
                'salary_period'  => $job->salary_period,
                'salary_text'    => $salaryText,              // convenient for UI
                'created_at'     => optional($job->created_at)->toDateString(),
                'match_percent'  => $pct,                     // you can hide it in UI if you want
            ];
        }

        // sort by highest match first (optional but nice)
        usort($results, fn($a, $b) => ($b['match_percent'] ?? 0) <=> ($a['match_percent'] ?? 0));

        return response()->json(['results' => $results], 200);

    } catch (\Throwable $e) {
        \Log::error('Matcher recommend jobs exception', ['err' => $e->getMessage()]);
        return response()->json(['results' => []], 200);
    }
}

    // JSON helper: return this candidate’s match score for a given jobId (optional, for job cards)
    public function apiMyMatchForJob(Request $request, $jobId)
    {
        $user = auth()->user();
        if (!$user) return response()->json(['error' => 'unauthorized'], 401);

        try {
            $base = $this->resolveMatcherBase();
            $k = max(1, min((int)$request->query('k', 10), 50));
            $url = rtrim($base, '/').'/recommend/candidates/'.urlencode((string)$jobId).'?k='.$k;

            $resp = Http::timeout(20)->get($url);
            if (!$resp->successful()) {
                return response()->json(['score' => null], 200);
            }
            $data = $resp->json();
            $score = null;
            if (isset($data['results']) && is_array($data['results'])) {
                foreach ($data['results'] as $row) {
                    if ((string)($row['cand_id'] ?? '') === (string)$user->id) {
                        $score = $row['score'] ?? null;
                        break;
                    }
                }
            }
            return response()->json(['score' => $score], 200);
        } catch (\Throwable $e) {
            Log::error('Matcher my score exception', ['err' => $e->getMessage()]);
            return response()->json(['score' => null], 200);
        }
    }

    // Optional: manual upsert trigger for this candidate (AJAX call if needed)
    public function matcherUpsertSelf(Request $request)
    {
        $user = auth()->user();
        if (!$user) return response()->json(['ok' => false, 'error' => 'unauthorized'], 401);

        try {
            $ok = $this->matcherUpsertCandidateSilently($user);
            return response()->json(['ok' => $ok], 200);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /* ====================== INTERNAL: MATCHER HELPERS ====================== */

    private function resolveMatcherBase(): string
    {
        // Prefer config/services.php ('matcher' => ['url' => 'http://host:8012'])
        // Fallback to env MATCHER_API_URL (just base like http://127.0.0.1:8012)
        $base = config('services.matcher.url') ?: env('MATCHER_API_URL', 'http://127.0.0.1:8012');
        return rtrim($base, '/');
    }

    // Non-blocking upsert to matcher (called after store/update and before recommendations)
    private function matcherUpsertCandidateSilently($user): bool
    {
        try {
            $base = $this->resolveMatcherBase();
            $url  = rtrim($base, '/').'/candidates/upsert';
            $payload = $this->buildMatcherCandidatePayload($user);
            $resp = Http::timeout(15)->post($url, $payload);
            if (!$resp->successful()) {
                Log::warning('Matcher upsert failed', ['status' => $resp->status(), 'body' => Str::limit($resp->body() ?? '', 300)]);
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            Log::error('Matcher upsert exception', ['err' => $e->getMessage()]);
            return false;
        }
    }

    private function buildMatcherCandidatePayload($user): array
    {
        // roles
        $roles = [];
        if (!empty($user->preferred_job_role) && strcasecmp($user->preferred_job_role, 'NA') !== 0) {
            $roles[] = (string)$user->preferred_job_role;
        }

        // skills (comma or newline separated)
        $skills = $this->splitTokens($user->additional_skills ?? '');

        // licenses/certifications
        $licenses = $this->splitTokens($user->other_languages_and_certifications ?? '');
        // include 'Driving License' if present
        if (!empty($user->driving_license) && strcasecmp($user->driving_license, 'NA') !== 0) {
            $licenses[] = 'Driving License';
        }

        // languages
        $languages = $this->splitTokens($user->languages_known ?? '');

        // experience years
        $expYears = (int)($user->total_work_experience ?? 0);

        // location (city, state/district best-effort)
        $city = trim((string)($user->tehsil ?? ''));
        $state = trim((string)($user->district ?? ''));
        $location = trim($city . ( ($city && $state) ? ', ' : '' ) . $state);

        // resume_text (optional, cheap synthesis from a few fields)
        $resumeTextBits = [];
        if (!empty($roles))   $resumeTextBits[] = 'Roles: '.implode(', ', $roles);
        if (!empty($skills))  $resumeTextBits[] = 'Skills: '.implode(', ', $skills);
        if (!empty($licenses))$resumeTextBits[] = 'Licenses: '.implode(', ', $licenses);
        if (!empty($languages))$resumeTextBits[] = 'Languages: '.implode(', ', $languages);
        if (!empty($user->national_work_experience_details)) $resumeTextBits[] = (string)$user->national_work_experience_details;
        if (!empty($user->international_work_experience_details)) $resumeTextBits[] = (string)$user->international_work_experience_details;
        $resume_text = trim(implode(' | ', array_filter($resumeTextBits)));

        return [
            'id'               => (string)$user->id,
            'roles'            => $roles,
            'skills'           => $skills,
            'licenses'         => $licenses,
            'resume_text'      => $resume_text,
            'experience_years' => $expYears,
            'location'         => $location,
            'languages'        => $languages,
            'expected_salary'  => null,
        ];
    }

    /* ====================== RESUME API HELPERS ====================== */

private function resolveResumeEndpoint(): string
{
    $base = config('services.resume.url') ?: env('RESUME_API_URL', 'http://127.0.0.1:8001');
    $base = rtrim($base, '/');

    $path = parse_url($base, PHP_URL_PATH) ?: '';
    if (preg_match('~/(generate[_-]resume)$~i', $path)) {
        return $base;
    }

    $scheme   = parse_url($base, PHP_URL_SCHEME) ?: 'http';
    $host     = parse_url($base, PHP_URL_HOST);
    $port     = parse_url($base, PHP_URL_PORT);
    $hostOnly = $host ? $scheme.'://'.$host.($port?":$port":'') : $base;

    return $hostOnly.'/generate_resume';
}

private function isPdfResponse($resp): bool
{
    $ct = strtolower($resp->header('content-type') ?? '');
    return $resp->successful() && str_contains($ct, 'application/pdf');
}

private function sanitizeField($value): string
{
    $s = trim((string)($value ?? ''));
    if ($s === '' || strcasecmp($s, 'NA') === 0) {
        return '';
    }
    return $s;
}

/* ====================== MAPPERS ====================== */

private function mapEducation($user): array
{
    $items = [];
    if (!empty($user->qualification) && strcasecmp($user->qualification, 'NA') !== 0) {
        $items[] = $user->qualification;
    }
    if (!empty($user->graduation_post_graduation_details) && strcasecmp($user->graduation_post_graduation_details, 'NA') !== 0) {
        $items[] = $user->graduation_post_graduation_details;
    }
    return array_map(fn($x) => ['degree' => $x], $items);
}

private function mapExperience($user): array
{
    $points = [];
    if (!empty($user->national_work_experience_details) && strcasecmp($user->national_work_experience_details, 'NA') !== 0) {
        $points[] = $user->national_work_experience_details;
    }
    if (!empty($user->international_work_experience_details) && strcasecmp($user->international_work_experience_details, 'NA') !== 0) {
        $points[] = $user->international_work_experience_details;
    }

    return [[
        'role'    => $this->sanitizeField($user->preferred_job_role) ?: 'Worker',
        'company' => '',
        'from'    => '',
        'to'      => '',
        'summary' => $points ?: null,
    ]];
}

private function mapProjects($user): array
{
    // extend later if you add projects to user
    return [];
}

private function mapSkills($user): array
{
    $s = trim($user->additional_skills ?? '');
    if ($s === '' || strcasecmp($s, 'NA') === 0) return [];
    return array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', $s))));
}

private function mapCerts($user): array
{
    $s = trim($user->other_languages_and_certifications ?? '');
    if ($s === '' || strcasecmp($s, 'NA') === 0) return [];
    return array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', $s))));
}

/* ====================== TEXTAREA HELPERS ====================== */

private function educationToTextarea($user): string
{
    $lines = [];
    if (!empty($user->qualification) && strcasecmp($user->qualification, 'NA') !== 0) {
        $lines[] = $user->qualification;
    }
    if (!empty($user->graduation_post_graduation_details) && strcasecmp($user->graduation_post_graduation_details, 'NA') !== 0) {
        $lines[] = $user->graduation_post_graduation_details;
    }
    return implode("\n", $lines);
}

private function experienceToTextarea($user): string
{
    $lines = [];
    if (!empty($user->national_work_experience_details) && strcasecmp($user->national_work_experience_details, 'NA') !== 0) {
        $lines[] = $user->national_work_experience_details;
    }
    if (!empty($user->international_work_experience_details) && strcasecmp($user->international_work_experience_details, 'NA') !== 0) {
        $lines[] = $user->international_work_experience_details;
    }
    return implode("\n", $lines);
}

/* ====================== PAYLOAD BUILDERS ====================== */

private function buildPayloadFromUser($user): array
{
    $fullName = trim(($user->first_name ?? '').' '.($user->last_name ?? ''));
    if ($fullName === '' || strcasecmp($fullName, 'na') === 0) {
        $fullName = 'Candidate';
    }

    $dob = $user->date_of_birth ? Carbon::parse($user->date_of_birth)->format('Y-m-d') : null;

    return [
        'name'           => $fullName,
        'date_of_birth'  => $dob,
        'phone'          => $this->sanitizeField($user->mobile_number),
        'email'          => $this->sanitizeField($user->email ?? $user->email_id),
        'address'        => trim(implode(' ', array_filter([
            $this->sanitizeField($user->district),
            $this->sanitizeField($user->tehsil),
            $this->sanitizeField($user->detail_address_for_communication),
        ]))),
        'job_target'     => $this->sanitizeField($user->preferred_job_role),
        'education'      => $this->mapEducation($user),
        'experience'     => $this->mapExperience($user),
        'projects'       => $this->mapProjects($user),
        'skills'         => $this->mapSkills($user),
        'certifications' => $this->mapCerts($user),
        'lang'           => 'en',
    ];
}

private function prefillFormFromUser($user): array
{
    $fullName = trim(($user->first_name ?? '').' '.($user->last_name ?? ''));
    if ($fullName === '' || strcasecmp($fullName, 'na') === 0) {
        $fullName = '';
    }

    $dob = $user->date_of_birth ? Carbon::parse($user->date_of_birth)->format('Y-m-d') : '';

    return [
        'name'           => $fullName,
        'date_of_birth'  => $dob,
        'phone'          => $this->sanitizeField($user->mobile_number),
        'email'          => $this->sanitizeField($user->email ?? $user->email_id),
        'address'        => trim(implode(' ', array_filter([
            $this->sanitizeField($user->district),
            $this->sanitizeField($user->tehsil),
            $this->sanitizeField($user->detail_address_for_communication),
        ]))),
        'job_target'     => $this->sanitizeField($user->preferred_job_role),
        'skills'         => $this->sanitizeField($user->additional_skills),
        'education_text' => $this->educationToTextarea($user),
        'experience_text'=> $this->experienceToTextarea($user),
        'projects_text'  => '',
        'certs_text'     => $this->sanitizeField($user->other_languages_and_certifications),
        'lang'           => 'en',
    ];
}

private function formFromRequest(Request $r, $user): array
{
    return [
        'name'           => $this->sanitizeField($r->input('name', '')),
        'date_of_birth'  => trim($r->input('date_of_birth', '')),
        'phone'          => $this->sanitizeField($r->input('phone', '')),
        'email'          => $this->sanitizeField($r->input('email', '')),
        'address'        => $this->sanitizeField($r->input('address', '')),
        'job_target'     => $this->sanitizeField($r->input('job_target', '')),
        'skills'         => $this->sanitizeField($r->input('skills', '')),
        'education_text' => $this->sanitizeField($r->input('education_text', '')),
        'experience_text'=> $this->sanitizeField($r->input('experience_text', '')),
        'projects_text'  => $this->sanitizeField($r->input('projects_text', '')),
        'certs_text'     => $this->sanitizeField($r->input('certs_text', '')),
        'lang'           => in_array($r->input('lang'), ['en','hi']) ? $r->input('lang') : 'en',
    ];
}

private function buildPayloadFromForm(array $form): array
{
    $splitLines = function(string $s): array {
        if ($s === '') return [];
        $arr = preg_split('/\r\n|\r|\n/', $s);
        return array_values(array_filter(array_map('trim', $arr), fn($x) => $x !== '' && strcasecmp($x, 'NA') !== 0));
    };

    $education = array_map(fn($line) => ['degree' => $line], $splitLines($form['education_text'] ?? ''));

    $expBullets = $splitLines($form['experience_text'] ?? '');
    $experience = [[
        'role'    => $form['job_target'] ?: 'Worker',
        'company' => '',
        'from'    => '',
        'to'      => '',
        'summary' => $expBullets ?: null,
    ]];

    $projBullets = $splitLines($form['projects_text'] ?? '');
    $projects = !empty($projBullets) ? [['title' => 'Projects', 'points' => $projBullets]] : [];

    $skills = [];
    if (!empty($form['skills']) && strcasecmp($form['skills'], 'NA') !== 0) {
        $skills = array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', $form['skills']))));
    }

    $certs = $splitLines($form['certs_text'] ?? '');

    $dob = trim($form['date_of_birth'] ?? '') ?: null;

    return [
        'name'           => $form['name'] !== '' ? $form['name'] : 'Candidate',
        'date_of_birth'  => $dob,
        'phone'          => $form['phone'] ?? '',
        'email'          => $form['email'] ?? '',
        'address'        => $form['address'] ?? '',
        'job_target'     => $form['job_target'] ?? '',
        'education'      => $education,
        'experience'     => $experience,
        'projects'       => $projects,
        'skills'         => $skills,
        'certifications' => $certs,
        'lang'           => $form['lang'] ?? 'en',
    ];
}

private function generateAndStorePreview(array $form, $user): ?string
{
    try {
        $endpoint = $this->resolveResumeEndpoint();
        $payload  = $this->buildPayloadFromForm($form);

        $resp = Http::timeout(60)->accept('application/pdf')->asJson()->post($endpoint, $payload);
        if (!$this->isPdfResponse($resp)) {
            Log::error('Resume API error (preview)', [
                'endpoint' => $endpoint, 'status' => $resp->status(),
                'ct' => $resp->header('content-type'), 'body' => Str::limit($resp->body() ?? '', 600),
            ]);
            return null;
        }

        $bytes = $resp->body();
        $path  = 'previews/resume_'.$user->id.'.pdf';
        Storage::disk('public')->put($path, $bytes);

        return asset('storage/'.$path).'?t='.time(); // cache-buster
    } catch (\Throwable $e) {
        Log::error('Resume preview exception', ['err' => $e->getMessage()]);
        return null;
    }
}
    /* ====================== PROFILE UPDATE (OPTIONAL) ====================== */

   public function updateProfile(Request $request)
{
    $user = auth()->user();

    // 1) Validate inputs (tight file rules)
    $validated = $request->validate([
        // text fields (add more as you need)
        'first_name'                     => 'nullable|string|max:255',
        'middle_name'                    => 'nullable|string|max:255',
        'last_name'                      => 'nullable|string|max:255',
        'email'                          => 'nullable|email',
        'mobile_number'                  => 'nullable|string|max:20',
        'whatsapp_number'                => 'nullable|string|max:20',
        'gender'                         => 'nullable|string|max:20',
        'date_of_birth'                  => 'nullable|date',
        'height_in_cms'                  => 'nullable|numeric|min:0|max:300',
        'district'                       => 'nullable|string|max:255',
        'tehsil'                         => 'nullable|string|max:255',
        'pincode'                        => 'nullable|string|max:20',
        'detail_address_for_communication'=> 'nullable|string|max:2000',
        'address_of_candidate'           => 'nullable|string|max:2000',
        'passport'                       => 'nullable|string|max:50',
        'aadhaar_details'                => 'nullable|string|max:20',
        'driving_license'                => 'nullable|string|max:50',
        'license_details'                => 'nullable|string|max:500',
        'qualification'                  => 'nullable|string|max:255',
        'graduation_post_graduation_details' => 'nullable|string|max:1000',
        'previous_work_experience'       => 'nullable|string|max:50',
        'total_work_experience'          => 'nullable|numeric|min:0|max:600',
        'national_work_experience_details'=> 'nullable|string|max:2000',
        'international_work_experience_details'=> 'nullable|string|max:2000',
        'languages_known'                => 'nullable|string|max:2000',
        'other_languages_and_certifications'=> 'nullable|string|max:2000',
        'preferred_job_role'             => 'nullable|string|max:255',
        'additional_skills'              => 'nullable|string|max:2000',
        'tvl_lv_national'                => 'nullable|numeric|min:0|max:10',
        'tvl_lv_international'           => 'nullable|numeric|min:0|max:10',
        'tvl_hv_national'                => 'nullable|numeric|min:0|max:10',
        'tvl_hv_international'           => 'nullable|numeric|min:0|max:10',

        // files
        'profile_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=200,min_height=200',
        'resume_file'            => 'nullable|mimes:pdf|max:5120',
        'passport_copy'          => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        'visa_or_work_permit'    => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        'education_certificates' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        'photograph'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    ]);

    // 2) Fill non-file fields
    $user->fill($request->except([
        '_token',
        'profile_image',
        'resume_file',
        'passport_copy',
        'visa_or_work_permit',
        'education_certificates',
        'photograph',
    ]));

    // 3) Handle uploads (public disk so links work)
    if ($request->hasFile('profile_image')) {
        $user->profile_image = $request->file('profile_image')->store('candidates/profile', 'public');
    }
    if ($request->hasFile('resume_file')) {
        $user->resume_file = $request->file('resume_file')->store('candidates', 'public');
    }
    if ($request->hasFile('passport_copy')) {
        $user->passport_copy = $request->file('passport_copy')->store('candidates', 'public');
    }
    if ($request->hasFile('visa_or_work_permit')) {
        $user->visa_or_work_permit = $request->file('visa_or_work_permit')->store('candidates', 'public');
    }
    if ($request->hasFile('education_certificates')) {
        $user->education_certificates = $request->file('education_certificates')->store('candidates', 'public');
    }
    if ($request->hasFile('photograph')) {
        $user->photograph = $request->file('photograph')->store('candidates', 'public');
    }

    // 4) Save
    $user->save();

    return redirect()
        ->route('candidates.profile')
        ->with('success', 'Profile updated successfully!');
}
    /* ====================== GENERIC TOKEN SPLITTER ====================== */

    private function splitTokens(?string $s): array
    {
        $txt = trim((string)($s ?? ''));
        if ($txt === '') return [];
        $arr = preg_split('/[,;\n]+/u', $txt);
        $out = [];
        foreach ($arr as $t) {
            $t = trim((string)$t);
            if ($t !== '' && strcasecmp($t, 'NA') !== 0) $out[] = $t;
        }
        // de-dup case-insensitively
        $uniq = [];
        foreach ($out as $t) { $uniq[mb_strtolower($t)] = $t; }
        return array_values($uniq);
    }
}