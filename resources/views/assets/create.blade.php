@extends('layouts.vertical', ['title' => 'Create Asset'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Create Asset'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title">Add New Asset</h4>
                        <a href="{{ route('assets.index') }}" class="btn btn-secondary btn-sm">
                            <i class="ti ti-arrow-left me-1"></i> Back to Assets
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @include('assets._form')
                        
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('assets.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="ti ti-device-floppy me-1"></i> Create Asset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // File upload handling for Asset photo and invoice (same style as knit-woven)
    $(document).ready(function() {
        // Photo file upload handling with preview
        $('.asset-photo-file').on('change', function() {
            const fileInput = this;
            const filenameDisplay = $(this).siblings('.asset-photo-filename');
            const previewContainer = $(this).siblings('.asset-photo-preview');
            
            if (fileInput.files && fileInput.files[0]) {
                const fileName = fileInput.files[0].name;
                const fileSize = (fileInput.files[0].size / 1024 / 1024).toFixed(2); // Size in MB
                filenameDisplay.text(`📄 ${fileName} (${fileSize} MB)`).removeClass('text-muted').addClass('text-success');
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.html(`<img src="${e.target.result}" class="img-thumbnail" style="max-width: 150px; max-height: 150px;" alt="Photo Preview">`);
                };
                reader.readAsDataURL(fileInput.files[0]);
            } else {
                filenameDisplay.text('').removeClass('text-success').addClass('text-muted');
                previewContainer.html('');
            }
        });
        
        // Invoice file upload handling
        $('.asset-invoice-file').on('change', function() {
            const fileInput = this;
            const filenameDisplay = $(this).siblings('.asset-invoice-filename');
            
            if (fileInput.files && fileInput.files[0]) {
                const fileName = fileInput.files[0].name;
                const fileSize = (fileInput.files[0].size / 1024 / 1024).toFixed(2); // Size in MB
                filenameDisplay.text(`📄 ${fileName} (${fileSize} MB)`).removeClass('text-muted').addClass('text-success');
            } else {
                filenameDisplay.text('').removeClass('text-success').addClass('text-muted');
            }
        });

        // Click on preview to enlarge
        $(document).on('click', '.asset-photo-preview img', function() {
            const imgSrc = $(this).attr('src');
            // Create modal for larger view
            const modal = `
                <div class="modal fade" id="photoModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Photo Preview</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="${imgSrc}" class="img-fluid" alt="Photo Preview">
                            </div>
                        </div>
                    </div>
                </div>
            `;
            $('body').append(modal);
            $('#photoModal').modal('show');
            $('#photoModal').on('hidden.bs.modal', function () {
                $(this).remove();
            });
        });
    });
</script>
@endsection