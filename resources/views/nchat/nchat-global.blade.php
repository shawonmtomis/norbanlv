
@if(!(isset($isChatPage) && $isChatPage))
    @include('nchat.popup.nchat-popup')
@endif

@include('nchat.component.nchat-new-user-list-modal')
@include('nchat.component.nchat-forward-user-list-modal')
@include('nchat.component.nchat-add-user-to-group-modal')
@include('nchat.component.chat-history.message-action-dropdown')


<div id="nchatImageGallery" class="nchat-gallery d-none">
    <span class="nchat-gallery-close">&times;</span>
    <span class="nchat-gallery-prev">&#10094;</span>
    <img class="nchat-gallery-image" src="">
    <span class="nchat-gallery-next">&#10095;</span>
</div>


<div class="controls">

</div>



@push('script')
    @vite('public/plugins/summernote/summernote-lite.js')
@endpush
