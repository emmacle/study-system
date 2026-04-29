<section>
    <div class="mb-4">
        <h2 class="h4 mb-1">Password security</h2>
        <p class="text-body-secondary mb-0">Use a strong password to keep your account secure.</p>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="row g-3">
        @csrf
        @method('put')

        <div class="col-12">
            <label for="update_password_current_password" class="form-label fw-semibold">Current password</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password">
            @if ($errors->updatePassword->has('current_password'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div class="col-md-6">
            <label for="update_password_password" class="form-label fw-semibold">New password</label>
            <input id="update_password_password" name="password" type="password" class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password">
            @if ($errors->updatePassword->has('password'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div class="col-md-6">
            <label for="update_password_password_confirmation" class="form-label fw-semibold">Confirm password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif" autocomplete="new-password">
            @if ($errors->updatePassword->has('password_confirmation'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="col-12 d-flex flex-column flex-sm-row align-items-sm-center gap-3">
            <button type="submit" class="btn btn-outline-primary">Update password</button>

            @if (session('status') === 'password-updated')
                <span class="small text-success fw-semibold">Password updated successfully.</span>
            @endif
        </div>
    </form>
</section>
