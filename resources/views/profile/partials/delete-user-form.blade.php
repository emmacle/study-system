<section>
    <div class="alert alert-danger border-0 mb-4" role="alert">
        <div class="fw-semibold mb-1">Delete account</div>
        <p class="mb-0">This action is permanent and removes your profile data from the study system.</p>
    </div>

    <form method="post" action="{{ route('profile.destroy') }}" class="row g-3">
        @csrf
        @method('delete')

        <div class="col-12">
            <label for="password" class="form-label fw-semibold">Confirm with your password</label>
            <input id="password" name="password" type="password" class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif" placeholder="Enter your current password">
            @if ($errors->userDeletion->has('password'))
                <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
            @endif
        </div>

        <div class="col-12 d-flex gap-3">
            <button type="submit" class="btn btn-danger">Delete account</button>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</section>
