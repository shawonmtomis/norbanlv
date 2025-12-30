@if(isset($users) && is_countable($users) && count($users) > 0)
<ul class="list-group list-group-flush">
    @foreach($users as $user)
        <li class="list-group-item nchat-user-item p-0">
            <label class="d-flex align-items-center gap-2 nchat-new-user py-2">
                <span>
                    <img src="{{ $user->photo ? asset('storage/' . Auth::user()->photo) : '/images/users/user-2.jpg' }}" alt="user-image" class="nchat-avatar">
                </span>
                <div class="nchat-user-info">
                    <div class="nchat-user-name">{{$user->full_name}}</div>
{{--                    <span>{{$user->department}} dsfdsf</span>--}}
                </div>
                <input type="checkbox" name="nchat_new_user" value="{{$user->id}}" data-user-name="{{$user->full_name}}" class="ms-auto nchat-new-user-selector">
            </label>
        </li>
    @endforeach
</ul>
@endif
