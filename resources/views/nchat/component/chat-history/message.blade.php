@if(isset($message) && $message)
<div class="nchat-message {{$message->user_id == auth()->user()->id ? 'outgoing': ''}}" data-message-id="{{$message->id}}">
    <div class="nchat-message-content">
        <div class="nchat-message-content-body">
            <div class="nchat-message-text">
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
                <span class="nchat-message-read-status"><i class="bi bi-check-all"></i></span>
                <div class="nchat-message-reactions">
                    @foreach($message->reactions as $reaction)
                        <span class="message-reacted" data-user-id="{{$reaction->user_id}}">{{$reaction->reaction}}</span>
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

            <div class="dropdown-menu shadow">
{{--                <a href="#" class="dropdown-item reply-message">Reply</a>--}}
                <hr class="dropdown-divider m-0">

                <div class="reaction-row px-2 pt-2 pb-1">
                    <span class="message-reaction-btn" data-message-id="{{$message->id}}" data-reaction="👍">👍</span>
                    <span class="message-reaction-btn" data-message-id="{{$message->id}}" data-reaction="❤️">❤️</span>
                    <span class="message-reaction-btn" data-message-id="{{$message->id}}" data-reaction="😂">😂</span>
                    <span class="message-reaction-btn" data-message-id="{{$message->id}}" data-reaction="😮">😮</span>
                    <span class="message-reaction-btn" data-message-id="{{$message->id}}" data-reaction="😢">😢</span>
                    <span class="message-reaction-btn" data-message-id="{{$message->id}}" data-reaction="🙏">🙏</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
