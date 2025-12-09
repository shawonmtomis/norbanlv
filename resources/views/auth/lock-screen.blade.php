@extends('layouts.base', ['title' => 'Lock Screen'])

@section('css')
@endsection

@section('content')

<div class="auth-box d-flex align-items-center">
    <div class="container-xxl">
        <div class="row align-items-center justify-content-center">
            <div class="col-xl-10">
                <div class="card rounded-4">
                    <div class="row justify-content-between g-0">
                        <div class="col-lg-6">
                            <div class="card-body">
                                <div class="auth-brand text-center mb-4">
                                    <a href="{{ route('dashboard') }}" class="logo-dark">
                                        <img src="/images/logo-black.png" alt="dark logo" height="32">
                                    </a>
                                    <a href="{{ route('dashboard') }}" class="logo-light">
                                        <img src="/images/logo.png" alt="logo" height="32">
                                    </a>
                                    <h4 class="fw-bold mt-4">Lock Screen ! | {{ config('app.name') }}</h4>
                                    <p class="text-muted w-lg-75 mx-auto">This screen is locked. Enter your password to continue.</p>
                                </div>

                                <div class="text-center mb-4">
                                    <img src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : '/images/users/user-2.jpg' }}" class="rounded-circle img-thumbnail avatar-xxl mb-2" alt="thumbnail">
                                    <h5 class="fs-md">{{ Auth::user()->name ?? 'Guest User' }}</h5>
                                    <p class="text-muted fs-sm">{{ Auth::user()->designation->name ?? 'User' }}</p>
                                </div>

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        @foreach ($errors->all() as $error)
                                            <p class="mb-0">{{ $error }}</p>
                                        @endforeach
                                    </div>
                                @endif

                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form method="POST" action="{{ url('auth1/lock-screen') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="userPassword" class="form-label">Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="ti ti-lock-password text-muted fs-xl"></i></span>
                                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                                   id="userPassword" name="password" placeholder="••••••••" required>
                                        </div>
                                        @error('password')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary fw-semibold py-2">Unlock</button>
                                    </div>
                                </form>

                                <p class="text-muted text-center mt-4 mb-0">
                                    Not you? 
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="text-decoration-underline link-offset-3 fw-semibold btn btn-link p-0">
                                            Sign Out
                                        </button>
                                    </form>
                                </p>

                                <p class="text-center text-muted mt-4 mb-0">
                                    © 1990 -
                                    <script>document.write(new Date().getFullYear())</script> {{ config('app.name') }} — by <span class="fw-semibold">Norban IT</span>
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="h-100 position-relative card-side-img rounded-end-4 rounded-end rounded-0 overflow-hidden">
                                <div class="p-4 card-img-overlay rounded-4 rounded-start-0 auth-overlay d-flex align-items-end justify-content-center"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
@endsection
