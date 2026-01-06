<ul class="nchat-contact-list">
    @if(isset($chats) && is_countable($chats) && count($chats) > 0)
        @foreach($chats as $chat)
            @include('nchat.component.nchat-contact', ['chat' => $chat])
        @endforeach
    @endif
</ul>


