@extends('layouts.vertical', ['title' => 'Create Performance Review'])

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Create Performance Review</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('daily-work.dashboard') }}">Daily Work</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('daily-work.performance-reviews.index') }}">Performance Reviews</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">New Performance Review</h4>
                    </div>
                    <div class="card-body">
                        
                        <form method="POST" action="{{ route('daily-work.performance-reviews.store') }}">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="user_id">User <span class="text-danger">*</span></label>
                                        <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                                            <option value="">Select User</option>
                                            @foreach(\App\Models\User::all() as $user)
                                                <option value="{{ $user->id }}" 
                                                    {{ old('user_id', $userId ?? '') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->full_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('user_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label" for="review_year">Review Year <span class="text-danger">*</span></label>
                                        <select class="form-select @error('review_year') is-invalid @enderror" id="review_year" name="review_year" required>
                                            @for($year = date('Y'); $year >= date('Y') - 2; $year--)
                                                <option value="{{ $year }}" 
                                                    {{ old('review_year', date('Y')) == $year ? 'selected' : '' }}>
                                                    {{ $year }}
                                                </option>
                                            @endfor
                                        </select>
                                        @error('review_year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label" for="review_month">Review Month <span class="text-danger">*</span></label>
                                        <select class="form-select @error('review_month') is-invalid @enderror" id="review_month" name="review_month" required>
                                            @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $index => $month)
                                                <option value="{{ $index + 1 }}" 
                                                    {{ old('review_month', date('n')) == ($index + 1) ? 'selected' : '' }}>
                                                    {{ $month }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('review_month')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="supervisor_score">Supervisor Score (0-100)</label>
                                        <input type="number" class="form-control @error('supervisor_score') is-invalid @enderror" 
                                               id="supervisor_score" name="supervisor_score" 
                                               min="0" max="100" step="0.01"
                                               value="{{ old('supervisor_score') }}" placeholder="Enter score out of 100">
                                        @error('supervisor_score')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
                                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                            <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="submitted" {{ old('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                                            <option value="locked" {{ old('status') == 'locked' ? 'selected' : '' }}>Locked</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="supervisor_comments">Supervisor Comments</label>
                                <textarea class="form-control @error('supervisor_comments') is-invalid @enderror" 
                                          id="supervisor_comments" name="supervisor_comments" rows="4"
                                          placeholder="Enter supervisor comments...">{{ old('supervisor_comments') }}</textarea>
                                @error('supervisor_comments')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end">
                                <a href="{{ route('daily-work.performance-reviews.index') }}" class="btn btn-secondary me-2">
                                    <i class="ri-close-line"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-save-line"></i> Create Review
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection