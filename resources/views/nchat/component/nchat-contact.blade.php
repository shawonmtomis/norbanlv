@if(isset($chat))
    <li class="nchat-contact-item {{$chat->is_group ? 'group': ''}} {{$chat->is_pined ? 'chat-pined': ''}}" data-chat-id="{{$chat->id}}">
        <div class="position-relative">
            @if($chat->is_group)
                <div class="nchat-contact">
                    <div class="nchat-avatar-group">
                        @if($chat->chat_group_image_path)
                            <img src="{{asset('storage/'.$chat->chat_group_image_path)}}" alt="Avatar" class="nchat-avatar nchat-avatar-md">
                        @else
                            <span class="nchat-avatar nchat-avatar-md">
                                <i class="bi bi-people fs-3"></i>
                            </span>
                        @endif
                        <span class="nchat-online-status"></span>
                    </div>
                    <div class="chat-contact-info flex-grow-1 min-w-0 ps-3">
                        <div class="d-flex justify-content-between mb-05">
                            <h5 class="nchat-contact-name">{{ $chat->chat_name != null && $chat->chat_name != "" ? $chat->chat_name : 'Group Chat'}}</h5>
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
                @if(isset($allowCheckBoxSelector) && $allowCheckBoxSelector)
                    <label class="nchat-overlay-element d-flex justify-content-end align-items-center pe-2">
                        <input type="checkbox" name="existing_contact_chat_input" value="{{$chat->id}}" class="nchat-new-contact-selector">
                    </label>
                @else
                    <a href="javascript:void(0)" data-url="{{route('nchat.open', [$chat->id])}}" data-chat-id="{{$chat->id}}" class="nchat-opener nchat-overlay-element"></a>
                @endif
            @else
                <div class="nchat-contact">
                    <div class="nchat-avatar-group">
                        @if($chat->singleChatReceiver->user->photo)
                            <img src="{{ asset('storage/' . $chat->singleChatReceiver->user->photo)}}" alt="user-image" class="nchat-avatar nchat-avatar-md">
                        @else
                            <span class="nchat-avatar nchat-avatar-md">{{ucfirst(substr($chat->singleChatReceiver->user->full_name, 0, 1))}}</span>
                        @endif
                        <span class="nchat-online-status {{$chat->singleChatReceiver->user->is_online ? 'online': 'offline'}}"></span>
                    </div>
                    <div class="chat-contact-info flex-grow-1 min-w-0 ps-3">
                        <div class="d-flex justify-content-between mb-05">
                            <h5 class="nchat-contact-name text-ellipsis">{{$chat->singleChatReceiver->user->full_name}}</h5>
                        </div>
                        <div class="d-flex gap-2">
                            @if($chat->lastMessage)
                                <small class="nchat-contact-time pe-4"> {{\Carbon\Carbon::parse($chat->lastMessage->created_at)->diffForHumans()}}</small>
                            @else
                                <small class="nchat-contact-time pe-4">No message yet</small>
                            @endif
                            <div class="unread-chat-count ms-auto pe-4" data-unread-count="{{count($chat->unreadMessages)}}">
                                @if(count($chat->unreadMessages) > 0)
                                    <span title="Total unread">{{count($chat->unreadMessages)}}</span>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
                @if(isset($allowCheckBoxSelector) && $allowCheckBoxSelector)
                    <label class="nchat-overlay-element d-flex justify-content-end align-items-center pe-2">
                        <input type="checkbox" name="existing_contact_chat_input" value="{{$chat->id}}" class="nchat-new-contact-selector">
                    </label>
                @else
                    <a href="javascript:void(0)" data-url="{{route('nchat.open', [$chat->id])}}" data-chat-id="{{$chat->id}}" class="nchat-opener nchat-overlay-element"></a>
                @endif
           @endif

           <a href="javascript:void(0)" data-url="{{route('nchat.toggle.pin', [$chat->id])}}" title="{{$chat->is_pined ? 'Pined' : 'Set pin'}}" class="nchat-contact-overlay-btn toggle-chat-pin"><i class="bi bi-pin"></i></a>
        </div>
    </li>
@endif

