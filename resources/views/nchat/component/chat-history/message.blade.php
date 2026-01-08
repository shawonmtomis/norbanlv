@if(isset($message) && $message)
<div class="nchat-message {{$message->is_read ? 'message-read': ''}} {{$message->user_id == auth()->user()->id ? 'outgoing': ''}}" data-message-id="{{$message->id}}">
    <div class="nchat-message-content">
        <div class="nchat-message-content-body">
            @if($message->replyToMessage)
                <a href="#" data-reply-to-message-id="{{$message->reply_to_message_id}}" class="reply-to-message-content-text">
                    <div class="fw-bold fs-6 text-primary">{{$message->replyToMessage->user->full_name}}</div>
                    {!! nl2br($message->replyToMessage->message) !!}
                </a>
            @endif
            <div class="nchat-message-text">
                @if($message->chat->is_group)
                    <div class="fw-bold fs-6 text-primary">{{$message->user->full_name}}</div>
                @endif
                {!! nl2br($message->message) !!}
            </div>


            <div class="nchat-message-attachment">
                @foreach ($message->attachments as $attachment)
                    @if(Str::startsWith($attachment->mime_type, 'image/'))
                        <div class="mt-2">
                            <img src="{{ route('nchat.attachment.show', $attachment->id) }}" loading="lazy" class="nchat-message-image">
                        </div>
                    @else
                        <div class="mt-2">
                            <a href="{{ route('nchat.attachment.show', $attachment->id) }}" class="nchat-message-file">
                                Download {{ $attachment->file_name }}
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <time class="nchat-message-time">{{\Illuminate\Support\Carbon::parse($message->created_at)->format('H:i A')}}</time>
                @if($message->user_id == auth()->user()->id)
                    <span class="nchat-message-read-status"><i class="bi bi-check-all"></i></span>
                @endif
                <div class="nchat-message-reactions">
                    @foreach($message->reactions as $reaction)
                        <span class="message-reacted" data-user-id="{{$reaction->user_id}}" title="{{$reaction->user->name}}">{{$reaction->reaction}}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>


    <div class="nchat-message-info ">
        <div class="dropdown">
            <button class="btn btn-sm" data-bs-toggle="dropdown" data-bs-boundary="scrollParent" type="button" data-message-id="{{ $message->id }}">
                <i class="ti ti-dots"></i>
            </button>

            <div class="dropdown-menu shadow p-2">
                <a href="#" data-message-id="{{$message->id}}" class="dropdown-item px-2 reply-message"><i class="bi bi-reply text-primary fs-4 me-1"></i> Reply</a>
                @if($message->pinedMessage)
                    <a href="#" data-url="{{route('nchat.toggle.message.pin', $message->id)}}" data-message-id="{{$message->id}}" class="dropdown-item px-2 toggle-message-pin pined">Unpin message</a>
                @else
                    <a href="#" data-url="{{route('nchat.toggle.message.pin', $message->id)}}" data-message-id="{{$message->id}}" class="dropdown-item px-2 toggle-message-pin">Pin message</a>
                @endif

                <div class="reaction-row px-2 pt-2 pb-1">
                    @foreach(emojiList() as $emoji)
                        <span class="message-reaction-btn" data-message-id="{{$message->id}}" data-reaction="{{$emoji}}">{{$emoji}}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif
