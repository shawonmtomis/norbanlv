@if(isset($chats) && is_countable($chats) && count($chats) > 0)
    <ul class="nchat-contact-list">
        @foreach($chats as $chat)
        <li class="nchat-contact-item {{$chat->is_group ? 'group': ''}} {{$chat->is_pined ? 'chat-pined': ''}}" data-chat-id="{{$chat->id}}">
            <div class="position-relative">
                @if($chat->is_group)
                    <div class="nchat-contact align-items-center">
                        <div class="nchat-avatar-group">
                            @if($chat->chat_group_image_path)
                                <img src="{{asset('storage/'.$chat->chat_group_image_path)}}" alt="Avatar" class="nchat-avatar nchat-avatar-md">
                            @else
                                <span class="nchat-avatar nchat-avatar-md"><i class="bi bi-people fs-3"></i></span>
                            @endif
                            <span class="nchat-online-status"></span>
                        </div>
                        <div class="nchat-user-info flex-grow-1 min-w-0 ps-3">
                            <div class="d-flex justify-content-between mb-05">
                                <h5 class="nchat-contact-name">{{ $chat->chat_name != null && $chat->chat_name != "" ? $chat->chat_name : 'Group Chat'}}</h5>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="nchat-contact align-items-center">
                        <div class="nchat-avatar-group">
                            @if($chat->singleChatReceiver->user->photo)
                                <img src="{{ asset('storage/' . $chat->singleChatReceiver->user->photo)}}" alt="user-image" class="nchat-avatar nchat-avatar-md">
                            @else
                                <span class="nchat-avatar nchat-avatar-md">{{ucfirst(substr($chat->singleChatReceiver->user->full_name, 0, 1))}}</span>
                            @endif
                            <span class="nchat-online-status {{$chat->singleChatReceiver->user->is_online ? 'online': 'offline'}}"></span>
                        </div>
                        <div class="nchat-user-info flex-grow-1 min-w-0 ps-3">
                            <div class="d-flex justify-content-between mb-05">
                                <h5 class="nchat-contact-name text-ellipsis">{{$chat->singleChatReceiver->user->full_name}}</h5>
                            </div>
                        </div>
                    </div>
                @endif
                <label class="nchat-overlay-element d-flex justify-content-end align-items-center pe-2">
                    <input type="checkbox" name="existing_contact_chat_input" value="{{$chat->id}}" class="nchat-new-contact-selector">
                </label>
            </div>
        </li>
    @endforeach
    </ul>
@endif

