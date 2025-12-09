@extends('layouts.vertical', ['title' => 'Trashed Finalized Pivots'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Trashed Finalized Pivots', 'title' => 'Finalized Pivot Snapshots — Trash'])
    <div class="row justify-content-center">
        <div class="col-xxl-12">
            <div class="card shadow">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div></div>
                        <a href="{{ route('requisitions.knit-woven.pivot.finalized.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Back to Finalized</a>
                    </div>
                    <form id="bulk-trash-form" method="POST" action="{{ route('requisitions.knit-woven.pivot.finalized.bulk-restore') }}">
                        @csrf
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all-trash"></th>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Finalized By</th>
                                        <th>Finalized At</th>
                                        <th>Deleted At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pivots as $pivot)
                                    <tr>
                                        <td><input type="checkbox" class="trash-checkbox" name="ids[]" value="{{ $pivot->id }}"></td>
                                        <td>{{ $pivot->id }}</td>
                                        <td>
                                            @php
                                                $displayName = $pivot->name;
                                                if (!$displayName) {
                                                    $firstBuyerId = null;
                                                    if (isset($pivot->filters['buyer_id'])) {
                                                        $bid = $pivot->filters['buyer_id'];
                                                        if (is_array($bid)) $firstBuyerId = $bid[0] ?? null; else $firstBuyerId = $bid;
                                                    }
                                                    $buyerName = isset($buyers) && $firstBuyerId ? ($buyers->get($firstBuyerId) ?? null) : null;
                                                    $datePart = $pivot->finalized_at ? $pivot->finalized_at->format('j/n/Y') : now()->format('j/n/Y');
                                                    $displayName = 'Pre-Budget' . ($buyerName ? ('-' . $buyerName) : '') . '-' . $datePart;
                                                }
                                            @endphp
                                            {{ $displayName ?? 'No name' }}
                                        </td>
                                        <td>{{ $pivot->user ? $pivot->user->name : 'N/A' }}</td>
                                        <td>{{ $pivot->finalized_at ? $pivot->finalized_at->toDateTimeString() : '-' }}</td>
                                        <td>{{ $pivot->deleted_at ? $pivot->deleted_at->toDateTimeString() : '-' }}</td>
                                        <td>
                                            <a href="{{ route('requisitions.knit-woven.pivot.finalized.show', $pivot) }}" class="btn btn-sm btn-primary">View</a>
                                            <form method="POST" action="{{ route('requisitions.knit-woven.pivot.finalized.restore', $pivot) }}" style="display:inline">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-success">Restore</button>
                                            </form>
                                            <form method="POST" action="{{ route('requisitions.knit-woven.pivot.finalized.delete', $pivot) }}" style="display:inline" onsubmit="return confirm('Permanently delete this finalized pivot snapshot?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger ms-1">Delete Permanently</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-2 d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-outline-success" id="restore-selected">Restore Selected</button>
                            <button type="button" class="btn btn-sm btn-danger" id="delete-selected">Permanently Delete Selected</button>
                        </div>
                    </form>
                    <div class="mt-2">
                        {{ $pivots->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('select-all-trash');
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                document.querySelectorAll('.trash-checkbox').forEach(cb => cb.checked = selectAll.checked);
            });
        }
        const deleteBtn = document.getElementById('delete-selected');
        if (deleteBtn) {
            deleteBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const checkboxes = Array.from(document.querySelectorAll('.trash-checkbox:checked'));
                if (checkboxes.length === 0) { alert('Please select at least one pivot to delete'); return; }
                if (!confirm('Permanently delete selected pivot snapshots? This action cannot be undone.')) return;
                const ids = checkboxes.map(cb => cb.value);
                // Submit bulk delete as a form with method DELETE
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('requisitions.knit-woven.pivot.finalized.bulk-delete') }}';
                const token = document.createElement('input'); token.type = 'hidden'; token.name = '_token'; token.value = '{{ csrf_token() }}'; form.appendChild(token);
                const method = document.createElement('input'); method.type = 'hidden'; method.name = '_method'; method.value = 'DELETE'; form.appendChild(method);
                ids.forEach(id => { const inp = document.createElement('input'); inp.type = 'hidden'; inp.name = 'ids[]'; inp.value = id; form.appendChild(inp); });
                document.body.appendChild(form);
                form.submit();
            });
        }
    });
</script>
@endsection
