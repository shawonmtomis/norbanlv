<div class="nchat-group-details">

    <div class="text-center mb-4">
        <h5 class="nchat-group-name">{{$chatGroupInfo->chat_name}}</h5>

        <div class="d-flex justify-content-center gap-3 py-3">
            <div>
                <a href="#" data-bs-toggle="collapse" data-bs-target="#groupInfoUpdateNameCollapsible" class="btn btn-outline-primary px-3"><i class="ti ti-edit me-1"></i> Edit Group Name</a>
            </div>
            <div>
                <a href="#" data-chat-id="{{$chatGroupInfo->id}}" data-url="{{route('nchat.users')}}" class="btn btn-outline-primary px-3 add-nchat-group-user"><i class="bi bi-person-fill-add me-1"></i> Add User</a>
            </div>
        </div>

        <div class="collapse" id="groupInfoUpdateNameCollapsible">
            <div class="py-2">
                <form action="{{route('nchat.update.chat.name')}}" method="post" class="nchat-update-name-form">
                    @csrf
                    <input type="hidden" name="chat_id" value="{{$chatGroupInfo->id}}">
                    <div class="input-group mb-3">
                        <input type="text" value="{{$chatGroupInfo->chat_name}}" class="form-control" name="chat_name" placeholder="Enter group name">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                    <span class="nchat-name-form-error"></span>
                </form>
            </div>
        </div>

        <span>Created By: {{$chatGroupInfo->createdBy->full_name}}</span>
    </div>

    <div class="mb-4">
        <h5>{{count($chatGroupInfo->users)}} Members</h5>
        <ul class="list-unstyled">
            @foreach($chatGroupInfo->users as $groupInfoChatUser)
                <li class="d-flex gap-2 align-items-center mb-2">
                    <div class="nchat-avatar-group">
                        @if($groupInfoChatUser->user->photo)
                            <img src="{{ asset('storage/' . $groupInfoChatUser->user->photo)}}" alt="user-image" class="nchat-avatar nchat-avatar-md">
                        @else
                            <span class="nchat-avatar nchat-avatar-md">{{ucfirst(substr($groupInfoChatUser->user->full_name, 0, 1))}}</span>
                        @endif
                        <span class="nchat-online-status"></span>
                    </div>
                    <div>
                        <span>{{$groupInfoChatUser->user->name}}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

</div>
