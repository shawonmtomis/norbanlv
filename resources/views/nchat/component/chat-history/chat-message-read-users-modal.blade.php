<div class="modal fade" id="messageReadByUserModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Message Info</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <h5 class="mb-4 fw-normal">Message read by</h5>

                @foreach($message->myMessageReadsBy as $readBy)
                    <div class="d-flex mb-3">
                        <div class="nchat-avatar-group">
                            @if($readBy->user->photo)
                                <img src="{{ asset('storage/' . $readBy->user->photo)}}" alt="user-image" class="nchat-avatar nchat-avatar-md">
                            @else
                                <span class="nchat-avatar nchat-avatar-md">{{ucfirst(substr($readBy->user->full_name, 0, 1))}}</span>
                            @endif
                            <span class="nchat-online-status {{$readBy->user->is_online ? 'online': 'offline'}}"></span>
                        </div>
                        <div class="min-w-0 px-3">
                            <h5 class="nchat-contact-name">{{$readBy->user->full_name}} <span class="text-muted-dark fs-small">{{$readBy->user->designation ? '('.$readBy->user->designation->name.')' : ''}}</span></h5>
                            <span>{{\Carbon\Carbon::parse($readBy->created_at)->format('d M Y h:i A')}}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>


