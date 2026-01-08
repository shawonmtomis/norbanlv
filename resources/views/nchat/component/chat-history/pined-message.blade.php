@if(isset($pinedMessage) && $pinedMessage)
<div class="pined-message {{isset($active) && $active ? 'active': ''}}" data-message-id="{{$pinedMessage->id}}">
    <i class="bi bi-pin-fill fs-5 me-2"></i> {!! $pinedMessage->message ? nl2br(\Illuminate\Support\Str::limit($pinedMessage->message, 120)) : ($pinedMessage->attachments && $pinedMessage->attachments[0] ? $pinedMessage->attachments[0]->file_name : '') !!}
</div>
@endif
