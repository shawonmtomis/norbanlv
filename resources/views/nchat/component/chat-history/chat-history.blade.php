@if(isset($openedChat) && $openedChat)
    <div class="nchat-history" data-chat-id="{{$openedChat->id}}" data-chat-type="{{$openedChat->type}}">
        <div class="nchat-history-header">
            @include('nchat.component.chat-history.chat-history-header')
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


