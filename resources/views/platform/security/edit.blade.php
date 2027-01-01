@extends('platform.layouts.app')

@section('title', 'Password & Security')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-24">
    <div>
        <h6 class="fw-semibold mb-0">Password &amp; Security</h6>
        <span class="text-secondary-light text-sm">Change the password you use to sign in to this control panel.</span>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success radius-8 mb-24">{{ session('success') }}</div>
@endif

<div class="row gy-4">
    <div class="col-lg-7">
        <div class="card radius-12 border-0 shadow-sm h-100">
            <div class="card-header bg-base py-16 px-24"><h6 class="text-lg fw-semibold mb-0">Change password</h6></div>
            <div class="card-body p-24">
                <form method="POST" action="{{ route('platform.security.update') }}" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- Lets password managers match the new password to this account. --}}
                    <input type="text" name="username" value="{{ auth('admin')->user()?->email }}" autocomplete="username" hidden readonly>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="current_password">Current password</label>
                            <input type="password" name="current_password" id="current_password" required autocomplete="current-password"
                                   class="form-control @error('current_password') is-invalid @enderror">
                            @error('current_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password">New password</label>
                            <input type="password" name="password" id="password" required minlength="8" autocomplete="new-password"
                                   class="form-control @error('password') is-invalid @enderror" aria-describedby="passwordHelp">
                            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            <span id="passwordHelp" class="text-secondary-light text-xs">At least 8 characters.</span>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Confirm new password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password"
                                   class="form-control">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-32 py-12">Change password</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card radius-12 border-0 shadow-sm h-100">
            <div class="card-header bg-base py-16 px-24"><h6 class="text-lg fw-semibold mb-0">Forgot your password?</h6></div>
            <div class="card-body p-24 text-sm text-secondary-light">
                <p class="mb-12">
                    Sign out and choose <strong>Forgot password</strong> on the sign-in page. A reset link is sent to
                    <code>{{ auth('admin')->user()?->email }}</code>.
                </p>
                <p class="mb-0">
                    The link is sent with the email settings under
                    <a href="{{ route('platform.settings.index') }}">Settings → Transactional Email</a>,
                    so those must be working for it to arrive.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
