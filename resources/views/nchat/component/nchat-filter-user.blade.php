<div class="d-flex gap-2 align-items-center">
{{--    <div>--}}
{{--        <img src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : '/images/users/user-2.jpg' }}" alt="user-image" class="nchat-avatar">--}}
{{--    </div>--}}
    <div class="flex-grow-1">
        <input type="search" name="filter_chat_user" placeholder="Search chat user . . ." class="form-control form-control-sm border-primary">
    </div>
    <div>
        <a href="javascript:void(0)" data-url="{{route('nchat.users')}}" class="fs-3 start-new-chat" data-bs-toggle="tooltip" title="New chat"><i class="ti ti-edit"></i></a>
    </div>
    <div>
{{--        <button type="button" class="nchat-popup-toggler"><i class="bi bi-dash-lg"></i></button>--}}
    </div>
</div>
