@if(isset($chat))
    @if($chat->is_group)
        <div class="position-relative">
            <div class="nchat-contact">
                <div class="nchat-avatar-group">
                    <span class="nchat-avatar nchat-avatar-md"><i class="bi bi-people fs-3"></i></span>
                    <span class="nchat-online-status"></span>
                </div>
                <div class="chat-contact-info flex-grow-1 min-w-0 ps-3">
                    <div class="d-flex justify-content-between mb-05">
                        <h5 class="nchat-contact-name">{{$chat->chat_name ??  'Group Chat'}}</h5>
                        @if($chat->lastMessage)
                            <small class="nchat-contact-time"> {{\Carbon\Carbon::parse($chat->lastMessage->created_at)->diffForHumans()}}</small>
                        @endif
                    </div>
{{--                    <small class="text-muted text-ellipsis pe-4">{{$chat->lastMessage ? substr($chat->lastMessage->message, 0, 40): 'No message yet'}}</small>--}}
                    <div class="d-flex gap-2">
                        <small>Total <span class="nchat-group-user-count">{{count($chat->users)}}</span>  Participant</small>
                        <div class="unread-chat-count ms-auto pe-4" data-unread-count="{{count($chat->unreadMessages)}}">
                            @if(count($chat->unreadMessages) > 0)
                                <span title="Total unread">{{count($chat->unreadMessages)}}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <a href="javascript:void(0)" data-url="{{route('nchat.open', [$chat->id])}}" class="nchat-opener nchat-overlay-element"></a>

{{--            <div class="dropdown">--}}
{{--                <a href="#" data-bs-toggle="dropdown" class="nchat-contact-overlay-btn"><i class="bi bi-chevron-down fw-bold"></i></a>--}}
{{--                <ul class="dropdown-menu dropdown-menu-end">--}}
{{--                    <li><a class="dropdown-item" href="#">Edit Group Name</a></li>--}}
{{--                    <li><a class="dropdown-item" href="#">Action</a></li>--}}
{{--                    <li><a class="dropdown-item" href="#">Another action</a></li>--}}
{{--                    <li><a class="dropdown-item" href="#">Something else here</a></li>--}}
{{--                </ul>--}}
{{--            </div>--}}
        </div>
    @else
        <div class="position-relative">
            <div class="nchat-contact">
                <div class="nchat-avatar-group">
                    @if($chat->singleChatReceiver->user->photo)
                        <img src="{{ asset('storage/' . $chat->singleChatReceiver->user->photo)}}" alt="user-image" class="nchat-avatar nchat-avatar-md">
                    @else
                        <span class="nchat-avatar nchat-avatar-md">{{ucfirst(substr($chat->singleChatReceiver->user->full_name, 0, 1))}}</span>
                    @endif
                    <span class="nchat-online-status"></span>
                </div>
                <div class="chat-contact-info flex-grow-1 min-w-0 ps-3">
                    <div class="d-flex justify-content-between mb-05">
                        <h5 class="nchat-contact-name text-ellipsis">{{$chat->singleChatReceiver->user->full_name}}</h5>
                        @if($chat->lastMessage)
                            <small class="nchat-contact-time"> {{\Carbon\Carbon::parse($chat->lastMessage->created_at)->diffForHumans()}}</small>
                        @endif
                    </div>
                    <div class="d-flex gap-2">
                        <small class="text-muted text-ellipsis pe-4">{{$chat->lastMessage ? substr($chat->lastMessage->message, 0, 40): 'No message yet'}}</small>
                        <div class="unread-chat-count ms-auto pe-4" data-unread-count="{{count($chat->unreadMessages)}}">
                            @if(count($chat->unreadMessages) > 0)
                                <span title="Total unread">{{count($chat->unreadMessages)}}</span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
            <a href="javascript:void(0)" data-url="{{route('nchat.open', [$chat->id])}}" class="nchat-opener nchat-overlay-element"></a>

{{--            <div class="dropdown">--}}
{{--                <a href="#" data-bs-toggle="dropdown" class="nchat-contact-overlay-btn"><i class="bi bi-chevron-down fw-bold"></i></a>--}}
{{--                <ul class="dropdown-menu dropdown-menu-end">--}}
{{--                    <li><a class="dropdown-item" href="#">Action</a></li>--}}
{{--                    <li><a class="dropdown-item" href="#">Another action</a></li>--}}
{{--                    <li><a class="dropdown-item" href="#">Something else here</a></li>--}}
{{--                </ul>--}}
{{--            </div>--}}

        </div>
    @endif
@endif

