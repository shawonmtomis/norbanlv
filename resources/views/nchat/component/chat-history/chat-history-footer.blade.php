@if(isset($openedChat) && $openedChat)
<form action="{{route('nchat.send.message', [$openedChat->id])}}" method="post" enctype="multipart/form-data" class="nchat-message-form">
    @csrf
    <div class="nchat-message-form-group">
        <div class="nchat-input-attachment-appear"></div>
        <div class="d-flex gap-2 align-items-center nchat-message-input-group">
            <div class="flex-grow-1">
                <textarea name="message" rows="1" class="nchat-message-input" placeholder="Enter message"></textarea>
            </div>
            <div>
                <label class="nchat-attachment-label">
                    <input type="file" class="nchat-message-file-input" multiple>
                    <span><i class="ti ti-paperclip"></i></span>
                </label>
            </div>
            <div>
                <button type="submit" class="nchat-send-btn"><i class="bi bi-send"></i> Send</button>
            </div>
        </div>
    </div>
    <div class="nchat-message-sending-error text-danger"></div>
</form>
@endif
<div class="nchat-upload-progress d-none mt-2">
    <div class="progress" style="height: 12px;">
        <div class="progress-bar progress-bar-striped" style="width:0%"></div>
    </div>
</div>
