<div class="modal fade show" id="nchatMessageEditModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4>Edit Message</h4>
                <button type="button" data-bs-dismiss="modal" class="close"><i class="bi bi-x-lg"></i></button>
            </div>

            <div class="modal-body">
                <ol class="mb-4">
                    @foreach ($message->attachments as $editMessageAttachment)
                        @if(Str::startsWith($editMessageAttachment->mime_type, 'image/'))
                            <li class="col-4 mb-2 px-0">
                                <img src="{{ route('nchat.attachment.show', $editMessageAttachment->id) }}?v={{ $editMessageAttachment->updated_at->timestamp }}" loading="lazy" class="img-thumbnail">
                            </li>
                        @else
                            <li class="mb-2">
                                <a href="{{ route('nchat.attachment.show', $editMessageAttachment->id) }}?v={{ $editMessageAttachment->updated_at->timestamp }}">
                                    {{ $editMessageAttachment->file_name }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ol>

                <form action="{{route('nchat.update.message', [$message->id])}}" method="post" class="edit-message-form">
                    @csrf
                    <textarea name="message" rows="1" class="nchat-message-input" placeholder="Enter message">{{$message->message}}</textarea>
                    <div class="text-end mt-2">
                        <button type="submit" class="nchat-send-btn"><i class="bi bi-send"></i> Update</button>
                    </div>

                    <div class="edit-message-error text-danger"></div>
                </form>
            </div>
        </div>
    </div>
</div>
