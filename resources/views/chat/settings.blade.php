@extends('layouts.vertical', ['title' => 'Chat Settings'])

@section('css')
<style>
    /* Basic spacing for the settings page */
    .settings-section h5 {
        margin-top: 1.5rem;
    }
</style>
@endsection

@section('content')
@include('layouts.partials.page-title', ['title' => 'Chat Settings', 'subtitle' => 'Chat Customisation'])

<div class="card">
    <div class="card-body">
        <div class="settings-section">
            <h5>Theme Selection</h5>
            <form id="themeForm">
                @csrf
                <div class="mb-3">
                    <label for="themeSelect" class="form-label">Choose theme</label>
                    <select name="theme" id="themeSelect" class="form-select">
                        @foreach(['light' => 'Light', 'dark' => 'Dark', 'blue' => 'Blue', 'green' => 'Green'] as $val => $label)
                            <option value="{{ $val }}" {{ $user->chat_theme === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Save Theme</button>
            </form>
        </div>
        <hr>
        <div class="settings-section">
            <h5>Pinned Conversations</h5>
            <ul class="list-group">
                @forelse($pinned as $conv)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $conv->title ?: 'Conversation #' . $conv->id }}</span>
                        <form method="POST" action="{{ url('/chat/conversations/'.$conv->id.'/unpin') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Unpin</button>
                        </form>
                    </li>
                @empty
                    <li class="list-group-item">No pinned conversations.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('themeForm');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const theme = document.getElementById('themeSelect').value;
            fetch('/chat/theme', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ theme: theme })
            }).then(() => {
                // refresh page to apply new theme
                window.location.reload();
            }).catch(() => {
                alert('Failed to update theme');
            });
        });
    });
</script>
@endsection