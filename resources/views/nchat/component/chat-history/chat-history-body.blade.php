@if(isset($openedChat) && $openedChat)
    @php $historyMessages = $openedChat->messages @endphp
    @if(is_countable($historyMessages) && count($historyMessages) > 0)
        @foreach($historyMessages as $historyMessageItem)
            @include('nchat.component.chat-history.message', ['message' => $historyMessageItem])
        @endforeach
    @else
    <div class="h-100 d-flex flex-column justify-content-end align-items-start">
        <div class="bg-white p-3 rounded">
            <p class="m-0 text-muted">👍 {{$openedChat->created_by == auth()->user()->id ? "You started this chat" : $openedChat->createdBy->full_name . ' Started chat with you'}}</p>
        </div>
    </div>
    @endif
@endif
