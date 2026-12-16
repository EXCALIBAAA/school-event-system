@props([
    'person',
    'role',
    'fields' => [],
])

<div class="card">
    <div class="card-header">Account details</div>
    <div class="card-body">
        <form data-action-form="update-profile">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="profile-name">Full name</label>
                    <input class="form-control" id="profile-name" name="name" type="text"
                           value="{{ $person['name'] }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="profile-email">Email address</label>
                    <input class="form-control" id="profile-email" name="email" type="email"
                           value="{{ $person['email'] }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="profile-role">Role</label>
                    <input class="form-control" id="profile-role" type="text" value="{{ $role }}" disabled>
                </div>
                @foreach ($fields as $field)
                    <div class="{{ $field['col'] ?? 'col-md-6' }}">
                        <label class="form-label" for="profile-{{ $field['name'] }}">{{ $field['label'] }}</label>
                        <input class="form-control" id="profile-{{ $field['name'] }}"
                               name="{{ $field['name'] }}" type="text"
                               value="{{ $field['value'] }}"
                               placeholder="{{ $field['placeholder'] ?? $field['label'] }}">
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-brand" type="submit"><i class="bi bi-check2"></i> Save changes</button>
                <button class="btn btn-light" type="reset">Reset</button>
            </div>
        </form>
    </div>
</div>
