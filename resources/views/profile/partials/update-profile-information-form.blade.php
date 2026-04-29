<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="row g-3" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="col-12">
            <div class="d-flex align-items-center gap-3 p-3 soft-panel">
                @if ($user->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="avatar-preview">
                @else
                    <div class="avatar-preview d-inline-flex align-items-center justify-content-center bg-light text-primary fw-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div>
                    <div class="fw-semibold">Profile avatar</div>
                    <div class="text-body-secondary small">Upload a JPG, PNG, or WebP image up to 2 MB.</div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <label for="name" class="form-label fw-semibold">Full name</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label fw-semibold">Email address</label>
            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="alert alert-warning mt-3 mb-0" role="alert">
                    <div class="fw-semibold mb-1">Email verification pending</div>
                    <p class="mb-2">{{ __('Your email address is unverified.') }}</p>
                    <button form="send-verification" class="btn btn-sm btn-outline-primary" type="submit">
                        Resend verification email
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <div class="small text-success mt-2">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="col-md-6">
            <label for="avatar" class="form-label fw-semibold">Avatar</label>
            <input id="avatar" name="avatar" type="file" class="form-control @error('avatar') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp">
            @error('avatar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="1" id="remove_avatar" name="remove_avatar">
                <label class="form-check-label" for="remove_avatar">
                    Remove current avatar
                </label>
            </div>
        </div>

        <div class="col-md-6">
            <label for="role" class="form-label fw-semibold">Role</label>
            <input id="role" type="text" class="form-control" value="{{ $user->role->label() }}" disabled>
        </div>

        <div class="col-md-6">
            <label for="member_since" class="form-label fw-semibold">Member since</label>
            <input id="member_since" type="text" class="form-control" value="{{ $user->created_at->format('M d, Y') }}" disabled>
        </div>

        <div class="col-12 d-flex flex-column flex-sm-row align-items-sm-center gap-3">
            <button type="submit" class="btn btn-primary">Save profile</button>

            @if (session('success'))
                <span class="small text-success fw-semibold">{{ session('success') }}</span>
            @endif
        </div>
    </form>
</section>
