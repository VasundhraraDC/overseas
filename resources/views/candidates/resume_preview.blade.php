@php
    $layout = (auth()->check() && auth()->user()->role === 'recruiter')
        ? 'layouts.recruiter'
        : 'layouts.candidate';

    // expected from controller:
    // $candidate (User), $form (array), $previewUrl (?string), optional $saved (bool)
@endphp

@extends($layout)

@section('content')
<div class="container py-6">
    <h2 class="mb-4">Resume Preview &amp; Edit</h2>

    {{-- Alerts --}}
    @if(session('error'))
        <div class="alert alert-danger mb-3">{{ session('error') }}</div>
    @endif
    @if(!empty($saved))
        <div class="alert alert-success mb-3">Preview updated.</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-warning mb-3">
            <strong>Fix the following:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        {{-- Left: Form --}}
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('candidates.resume.update') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $form['name'] ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="date_of_birth" class="form-control"
                                   value="{{ old('date_of_birth', $form['date_of_birth'] ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone', $form['phone'] ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $form['email'] ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $form['address'] ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Target Job Role</label>
                            <input type="text" name="job_target" class="form-control"
                                   value="{{ old('job_target', $form['job_target'] ?? '') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Skills (comma or newline separated)</label>
                            <textarea name="skills" class="form-control" rows="2">{{ old('skills', $form['skills'] ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Education (one line per item)</label>
                            <textarea name="education_text" class="form-control" rows="3">{{ old('education_text', $form['education_text'] ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Experience (one bullet per line)</label>
                            <textarea name="experience_text" class="form-control" rows="4">{{ old('experience_text', $form['experience_text'] ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Projects (one bullet per line)</label>
                            <textarea name="projects_text" class="form-control" rows="3">{{ old('projects_text', $form['projects_text'] ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Certifications (one per line)</label>
                            <textarea name="certs_text" class="form-control" rows="3">{{ old('certs_text', $form['certs_text'] ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Language</label>
                            <select name="lang" class="form-select">
                                @php $lang = old('lang', $form['lang'] ?? 'en'); @endphp
                                <option value="en" @selected($lang==='en')>English</option>
                                <option value="hi" @selected($lang==='hi')>Hindi</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            {{-- Update preview (posts to update route) --}}
                            <button type="submit" class="btn btn-primary">
                                Update Preview
                            </button>

                            {{-- Download final using same form fields (different route via formaction) --}}
                            <button type="submit"
                                    formaction="{{ route('candidates.resume.downloadEdited') }}"
                                    class="btn btn-success">
                                Download PDF
                            </button>

                            <a href="{{ route('candidates.dashboard') }}" class="btn btn-outline-secondary">
                                Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Right: PDF Preview --}}
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Live Preview</h5>

                    @if(!empty($previewUrl))
                        <div class="ratio ratio-1x1" style="--bs-aspect-ratio: 130%;">
                            <iframe src="{{ $previewUrl }}" style="border:0; width:100%; height:100%;"></iframe>
                        </div>
                        <div class="text-muted mt-2" style="font-size:.9rem;">
                            If the PDF looks cached, click <em>Update Preview</em> again. A cache-buster is appended automatically.
                        </div>
                    @else
                        <p class="text-muted">No preview yet. Fill the form and click <b>Update Preview</b>.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection