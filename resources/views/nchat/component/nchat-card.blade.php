<div class="nchat-card">

    <div class="nchat-aside">

        <div class="nchat-aside-header">
            @include('nchat.component.nchat-filter-user')
        </div>
        <div class="nchat-aside-body">
            <ul class="nchat-contact-list">
                @foreach($chats as $chat)
                    <li class="nchat-contact-item" data-chat-id="{{$chat->id}}">
                        @include('nchat.component.nchat-contact', ['chat' => $chat])
                    </li>
                @endforeach

            </ul>
        </div>
        <div class="nchat-inside-footer"></div>
    </div>

    <div class="nchat-body">
        @include('nchat.component.chat-history.chat-history')
    </div>
</div>
