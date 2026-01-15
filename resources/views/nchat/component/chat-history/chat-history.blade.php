@if(isset($openedChat) && $openedChat)
    @php
        $openedChatGroupUsers = $openedChat->is_group ? $openedChat->users->pluck('user') : collect([]);
    @endphp

    <div class="nchat-history" data-chat-id="{{$openedChat->id}}" data-chat-type="{{$openedChat->type}}">
        <div class="nchat-history-header position-relative">
            @include('nchat.component.chat-history.chat-history-header')
        </div>
        <div class="pined-messages-group {{count($openedChat->pinedMessages) == 0 ? 'collapsed': ''}}">
            <div class="pined-message-list flex-grow-1 min-w-0">
                @if(is_countable($openedChat->pinedMessages) && count($openedChat->pinedMessages) > 0)
                    @foreach($openedChat->pinedMessages as $key => $pinedMessage)
                        @include('nchat.component.chat-history.pined-message', ['pinedMessage' => $pinedMessage, 'active' => $key == (count($openedChat->pinedMessages) - 1)])
                    @endforeach
                @endif
            </div>
            <div class="pined-message-action-group align-self-center">
                <span class="pined-message-counter" data-count="{{count($openedChat->pinedMessages)}}">{{count($openedChat->pinedMessages)}}</span>
            </div>
        </div>

        <div class="nchat-history-body">
            @include('nchat.component.chat-history.chat-history-body')
        </div>

        <div class="nchat-history-footer">
            @include('nchat.component.chat-history.chat-history-footer')
        </div>


    </div>
@else
    <div class="nchat-history">
        <div class="h-100 d-flex flex-column justify-content-center align-items-center">
            <div class="text-center">
                <h3>Welcome to Norban Chat</h3>
                <p>Select a message or start <a href="javascript:void(0)" data-url="{{route('nchat.users')}}" class="start-new-chat" data-bs-toggle="tooltip" title="New chat">new chat</a></p>
            </div>
        </div>
    </div>
@endif
<div class="preloader"><div class="loader"></div></div>


