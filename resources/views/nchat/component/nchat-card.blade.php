<div class="nchat-card">

    <div class="nchat-aside">
        <div class="nchat-aside-header">
            @include('nchat.component.nchat-filter-user')
        </div>
        <div class="nchat-aside-body">
            <ul class="nchat-contact-list">
                @foreach($chats as $chat)
                    @include('nchat.component.nchat-contact', ['chat' => $chat])
                @endforeach
            </ul>
        </div>
        <div class="nchat-inside-footer"></div>
    </div>

    <div class="nchat-body">
        @include('nchat.component.chat-history.chat-history')
    </div>
</div>
