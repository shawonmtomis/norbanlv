@if(isset($openedChat) && $openedChat)
    @php $historyMessages = $openedChat->messages @endphp
    @foreach($historyMessages as $historyMessageItem)
        @include('nchat.component.chat-history.message', ['message' => $historyMessageItem])
    @endforeach
@endif
