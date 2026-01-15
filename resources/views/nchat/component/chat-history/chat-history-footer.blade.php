@if(isset($openedChat) && $openedChat)
    <form action="{{route('nchat.send.message', [$openedChat->id])}}" method="post" enctype="multipart/form-data" class="nchat-message-form">
        @csrf
        <div class="nchat-message-form-group">
            <div class="nchat-input-attachment-appear"></div>
            <div class="nchat-message-input-group">
                <div class="flex-grow-1 overflow-auto py-1">
                    <textarea name="message" rows="1" class="nchat-message-input" placeholder="Enter message"></textarea>
                </div>
                <div class="d-flex align-items-center py-1 justify-content-end gap-2">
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

            @if($openedChat->is_group && is_countable($openedChatGroupUsers) && count($openedChatGroupUsers) > 0)
                <div class="dropdown-menu mention-dropdown">
                    <div class="p-1">
                        @foreach($openedChatGroupUsers as $openedChatGroupUser)
                            <label class="mb-2 mention-item" data-user-id="{{$openedChatGroupUser->id}}" data-user-name="{{$openedChatGroupUser->full_name}}">
                                <div class="d-flex align-items-center">
                                    <div class="nchat-avatar-group">
                                        @if($openedChatGroupUser->photo)
                                            <img src="{{ asset('storage/' . $openedChatGroupUser->photo)}}" alt="user-image" class="nchat-avatar nchat-avatar-md">
                                        @else
                                            <span class="nchat-avatar nchat-avatar-md">{{ucfirst(substr($openedChatGroupUser->full_name, 0, 1))}}</span>
                                        @endif
                                        <span class="nchat-online-status {{$openedChatGroupUser->is_online ? 'online': 'offline'}}"></span>
                                    </div>
                                    <div class="min-w-0 px-3">
                                        <h5 class="nchat-contact-name">{{$openedChatGroupUser->full_name}}</h5>
                                        {{--                                    <span class="text-muted-dark text-nowrap fs-small">{{$openedChatGroupUser->designation ? 'Title: '. $openedChatGroupUser->designation->name: ''}}</span>--}}
                                        <span class="text-muted-dark text-nowrap fs-small">{{$openedChatGroupUser->department ? ' Dept: '. $openedChatGroupUser->department->name : ''}}</span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        <div class="nchat-message-sending-error text-danger"></div>
    </form>



@endif
<div class="nchat-upload-progress d-none mt-2">
    <div class="progress" style="height: 12px;">
        <div class="progress-bar progress-bar-striped" style="width:0%"></div>
    </div>
</div>
