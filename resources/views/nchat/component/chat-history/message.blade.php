@if(isset($message) && $message)
@php $messageChat = isset($chat) ? $chat : $message->chat @endphp

<div class="nchat-message {{$message->is_read ? 'message-read': ''}} {{$message->user_id == auth()->user()->id ? 'outgoing': ''}}" data-message-id="{{$message->id}}">
    <div class="nchat-message-content">
        <div class="emoji-reaction-group align-self-center px-2">
            <a href="javascript:void(0)" data-bs-toggle="dropdown" class="message-emoji-btn"><i class="bi bi-emoji-smile"></i></a>
            <div class="dropdown-menu">
                <div class="reaction-row">
                    @foreach(emojiList() as $emoji)
                        <span class="message-reaction-btn" data-message-id="{{$message->id}}" data-reaction="{{$emoji}}">{{$emoji}}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="nchat-message-content-body">
            @if(is_countable($message->replyToAttachments) && count($message->replyToAttachments) > 0)
                <div class="replied-attachments-list mb-2">
                    @if($message->replyToAttachments[0]->user)
                        <div class="fw-bold fs-6 text-primary">{{$message->replyToAttachments[0]->user->id == auth()->user()->id ? 'You' : $message->replyToAttachments[0]->user->full_name}}</div>
                    @endif
                    @foreach($message->replyToAttachments as $replyToAttachmentItem)
                        @if(Str::startsWith($replyToAttachmentItem->attachment->mime_type, 'image/'))
                            <div data-reply-to-attachment-id="{{$replyToAttachmentItem->attachment->id}}" class="replied-attachment-item d-inline-block w-100px mb-1">
                                <img src="{{ route('nchat.attachment.show', $replyToAttachmentItem->attachment->id) }}" loading="lazy" class="img-thumbnail">
                            </div>
                        @else
                            <div data-reply-to-attachment-id="{{$replyToAttachmentItem->attachment->id}}" class="mb-1 text-muted replied-attachment-item nchat-message-file">
                                {{ $replyToAttachmentItem->attachment->file_name }}
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif


            @if($message->replyToMessage)
                <a href="#" data-reply-to-message-id="{{$message->reply_to_message_id}}" class="reply-to-message-content-text">
                    <div class="fw-bold fs-6 text-primary">{{$message->replyToMessage->user->full_name}}</div>
                    @if($message->replyToMessage)
                        @if(!empty($message->replyToMessage->message))
                            {!! nl2br($message->replyToMessage->message) !!}
                        @else
                            @if(is_countable($message->replyToMessage->attachments) && count($message->replyToMessage->attachments) > 0)
                                @if(Str::startsWith($message->replyToMessage->attachments[0]->mime_type, 'image/'))
                                    <img src="{{ route('nchat.attachment.show', $message->replyToMessage->attachments[0]->id) }}" loading="lazy" class="img-thumbnail max-w-80px">
                                @else
                                    {!! implode(', ', $message->replyToMessage->attachments[0]->pluck('file_name')->toArray()) !!}
                                @endif
                            @endif
                        @endif
                    @endif
                </a>
            @endif

            <div>
                @if($messageChat->is_group)
                    <div class="fw-bold fs-6 text-primary">{{$message->user->full_name}}</div>
                @endif
                <div class="nchat-message-text">
                    {!! nl2br($message->message) !!}
                </div>
            </div>


            <div class="nchat-message-attachment">
                @foreach ($message->attachments as $attachment)
                    @if(Str::startsWith($attachment->mime_type, 'image/'))
                        <div class="nchat-attachment-item mt-2" data-attachment-id="{{$attachment->id}}">
                            <input type="checkbox" value="{{$attachment->id}}" data-attachment-id="{{$attachment->id}}" class="attachment-selector-input me-2">
                            <div>
                                <img src="{{ route('nchat.attachment.show', $attachment->id) }}?v={{ $attachment->updated_at->timestamp }}" data-attachment-id="{{$attachment->id}}" loading="lazy" data-attachment-name="{{$attachment->file_name}}" class="nchat-message-image nchat-attachment-file">
                            </div>
                        </div>
                    @else
                        <div class="nchat-attachment-item mt-2" data-attachment-id="{{$attachment->id}}">
                            <input type="checkbox" value="{{$attachment->id}}" data-attachment-id="{{$attachment->id}}" class="attachment-selector-input me-2">
                            <div>
                                <a href="{{ route('nchat.attachment.show', $attachment->id) }}?v={{ $attachment->updated_at->timestamp }}" data-attachment-id="{{$attachment->id}}" data-attachment-name="{{$attachment->file_name}}" class="nchat-message-file nchat-attachment-file">
                                    Download {{ $attachment->file_name }}
                                </a>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <time class="nchat-message-time">{{\Illuminate\Support\Carbon::parse($message->created_at)->format('d M h:i A')}}</time>
                @if($message->user_id == auth()->user()->id)
                    @if($messageChat->is_group)
                        <a href="javascript:void(0)" data-url="{{route('nchat.message.read.by', [$message->id])}}" class="nchat-message-read-status check-read-by"><i class="bi bi-check-all"></i></a>
                    @else
                        <span class="nchat-message-read-status"><i class="bi bi-check-all"></i></span>
                    @endif
                @endif
                <div class="nchat-message-reactions">
                    @foreach($message->reactions as $reaction)
                        <span class="message-reacted" data-user-id="{{$reaction->user_id}}" title="{{$reaction->user->name}}">{{$reaction->reaction}}</span>
                    @endforeach
                </div>
            </div>

            @if($message->forwardedFrom)
                <div class="message-forwarded">
                    <small class="fst-italic"><i class="bi bi-arrow-90deg-right"></i> Forwarded</small>
                </div>
            @endif
        </div>
    </div>


    <div class="nchat-message-info ">
        <div class="dropdown">
            <button class="btn btn-sm" data-bs-toggle="dropdown" data-bs-boundary="scrollParent" type="button" data-message-id="{{ $message->id }}">
                <i class="ti ti-dots"></i>
            </button>
            <div class="dropdown-menu shadow p-2">
                @if($message->user_id == auth()->user()->id && $message->created_at > \Carbon\Carbon::now()->subMinute(10))
                    <a href="javascript:void(0)" data-url="{{route('nchat.edit.message', $message->id)}}" data-expire-at="{{\Carbon\Carbon::parse($message->created_at)->addMinute(10)->toIso8601String()}}" data-countdown class="dropdown-item px-2 edit-message auto-expire"><i class="bi bi-pencil-square text-primary fs-4 me-1"></i> Edit</a>
                    <a href="javascript:void(0)" data-url="{{route('nchat.delete.message', $message->id)}}" data-expire-at="{{\Carbon\Carbon::parse($message->created_at)->addMinute(10)->toIso8601String()}}" data-countdown class="dropdown-item px-2 delete-message auto-expire"><i class="bi bi-trash text-primary fs-4 me-1"></i> Delete</a>
                @endif
                <a href="javascript:void(0)" data-message-id="{{$message->id}}" class="dropdown-item px-2 reply-message"><i class="bi bi-reply text-primary fs-4 me-1"></i> Reply</a>
                <a href="javascript:void(0)" data-message-id="{{$message->id}}"  data-url="{{route('nchat.users.for.forward.message', [$message->id])}}"  class="dropdown-item px-2 forward-message"><i class="bi bi-arrow-90deg-right text-primary fs-4 me-1"></i> Forward to</a>
                @if($message->pinedMessage)
                    <a href="javascript:void(0)" data-url="{{route('nchat.toggle.message.pin', $message->id)}}" data-message-id="{{$message->id}}" class="dropdown-item px-2 toggle-message-pin pined">Unpin message</a>
                @else
                    <a href="javascript:void(0)" data-url="{{route('nchat.toggle.message.pin', $message->id)}}" data-message-id="{{$message->id}}" class="dropdown-item px-2 toggle-message-pin">Pin message</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
