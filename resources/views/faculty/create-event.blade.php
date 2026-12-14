@extends('layouts.app')

@section('title', 'Create Event')

@section('content')
    @php
        $profile = config('demo.profiles.Faculty');
        $initials = collect(explode(' ', $profile['name']))
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->implode('');
    @endphp

    <div class="mb-3">
        <a class="text-decoration-none text-muted small" href="{{ route('faculty.events') }}">
            <i class="bi bi-arrow-left"></i> Back to event feed
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="card post-composer">
                <div class="post-head">
                    <div class="post-avatar">{{ $initials }}</div>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h2 class="h5 mb-0">Post a new event proposal</h2>
                            <span class="badge-status active">Faculty</span>
                        </div>
                        <div class="post-meta">
                            {{ $profile['name'] }} &middot; Proposals start as <strong>Pending</strong> until an administrator approves them.
                        </div>
                    </div>
                </div>

                <div class="post-body">
                    <form data-action-form="create-proposal"
                          data-initials="{{ $initials }}"
                          data-initials-name="{{ $profile['name'] }}">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label" for="event-title">Event title</label>
                                <input class="form-control" id="event-title" name="title" type="text"
                                       placeholder="e.g. Foundation Day" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="event-date">Date</label>
                                <input class="form-control" id="event-date" name="date" type="date" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="event-desc">Description</label>
                                <textarea class="form-control" id="event-desc" name="description" rows="3"
                                          placeholder="What's this event about?" required></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="event-venue">Venue</label>
                                <input class="form-control" id="event-venue" name="venue" type="text"
                                       placeholder="e.g. School Gymnasium" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="event-budget">Proposed budget</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8369;</span>
                                    <input class="form-control" id="event-budget" name="budget" type="number" min="1" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="event-fee">Contribution per student</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8369;</span>
                                    <input class="form-control" id="event-fee" name="fee" type="number" min="1" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="event-students">Number of students</label>
                                <input class="form-control" id="event-students" name="students" type="number" min="1" required>
                            </div>

                            <div class="col-12">
                                <span class="form-label d-block">Attach images <span class="text-muted small fw-normal">(optional)</span></span>
                                <div class="attachment-dropzone">
                                    <i class="bi bi-images"></i>
                                    <div>
                                        <strong>Choose images to attach</strong>
                                        <div class="small text-muted">
                                            PNG or JPG, up to 6 images. Demo only — files are previewed in your browser and are not uploaded.
                                        </div>
                                    </div>
                                    <input class="attachment-input" id="event-images" name="images[]" type="file" accept="image/*" multiple>
                                </div>
                                <div class="small text-muted mt-2" id="image-count">No images attached yet</div>
                                <div class="attachment-preview" id="image-preview"></div>
                            </div>

                            <div class="col-12">
                                <span class="form-label d-block">Cover preview</span>
                                <div class="cover-preview post-cover post-cover-green">
                                    <img id="cover-preview-image" alt="Cover preview" hidden>
                                    <div class="cover-preview-fallback" id="cover-preview-fallback">
                                        <i class="bi bi-image"></i> No image selected — a gradient cover will be used.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="post-actions mt-3 px-0">
                            <button class="btn btn-brand" type="submit">
                                <i class="bi bi-send"></i> Post proposal
                            </button>
                            <a class="btn btn-light" href="{{ route('faculty.events') }}">Cancel</a>
                        </div>
                    </form>

                    <div id="proposal-preview"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
