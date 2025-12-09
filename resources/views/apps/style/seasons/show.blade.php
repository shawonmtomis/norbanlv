@extends('layouts.vertical', ['title' => 'Season Details'])

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'Style', 'title' => 'Season Details'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Season Information</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('style.seasons.edit', $season) }}" class="btn btn-primary me-2">
                            <i class="ti ti-edit me-1"></i>Edit Season
                        </a>
                        <a href="{{ route('style.seasons.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th style="width: 150px;">Name</th>
                                <td>{{ $season->name }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $season->description ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Start Date</th>
                                <td>{{ $season->start_date ? $season->start_date->format('d M Y') : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>End Date</th>
                                <td>{{ $season->end_date ? $season->end_date->format('d M Y') : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Duration</th>
                                <td>
                                    @if($season->start_date && $season->end_date)
                                        {{ $season->start_date->diffInDays($season->end_date) }} days
                                    @else
                                        N/A
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-{{ $season->is_active ? 'success' : 'danger' }}">
                                        {{ $season->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $season->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $season->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
