@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
    @php
        $notes = collect(config('demo.notes'));
    @endphp

    <div class="mb-4">
        <h2 class="page-title mb-1">Announcements</h2>
        <p class="text-muted mb-0">Post reminders and updates for students and faculty.</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">Post an announcement</div>
                <div class="card-body">
                    <form data-action-form="post-announcement">
                        <div class="mb-3">
                            <label class="form-label" for="announcement-audience">Audience</label>
                            <select class="form-select" id="announcement-audience" name="audience" required>
                                <option>All</option>
                                <option>Student</option>
                                <option>Faculty</option>
                                <option>Administrator</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="announcement-message">Message</label>
                            <textarea class="form-control" id="announcement-message" name="message" rows="4"
                                      placeholder="Write the announcement..." required></textarea>
                        </div>

                        <button class="btn btn-brand w-100" type="submit">
                            <i class="bi bi-megaphone"></i> Post announcement
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">Recent announcements</div>
                <div class="card-body" id="announcement-list">
                    @forelse ($notes as $note)
                        <div class="note-item">
                            <i class="bi bi-megaphone"></i>
                            <div class="flex-grow-1">
                                <div>{{ $note['text'] }}</div>
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">To: {{ $note['to'] }}</small>
                                    <small class="text-muted">{{ $note['date'] }}</small>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No announcements yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
