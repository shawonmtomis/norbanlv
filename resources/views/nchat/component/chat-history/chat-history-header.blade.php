@if(isset($openedChat) && $openedChat)
    <div class="d-flex justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center position-relative">
            @if($openedChat->is_group)
                <div class="nchat-avatar-group">
                    @if($openedChat->chat_group_image_path)
                        <img src="{{asset('storage/'.$openedChat->chat_group_image_path)}}" alt="Avatar" class="nchat-avatar nchat-avatar-md">
                    @else
                        <span class="nchat-avatar nchat-avatar-md">
                            <i class="bi bi-people fs-3"></i>
                        </span>
                    @endif
                </div>
                <div class="px-3 min-w-0">
                    <h5 class="nchat-contact-name">
                        {{$openedChat->chat_name ??  'Group Chat'}}
                    </h5>
                    <div>
                        <small @if(is_countable($openedChatGroupUsers) && count($openedChatGroupUsers) > 0) title="{{implode(', ', $openedChatGroupUsers->pluck('full_name')->toArray())}}" @endif>Total <span class="nchat-group-user-count">{{count($openedChatGroupUsers)}}</span>  Participant</small>
                    </div>
                </div>
            @else
                @php $singleChatReceiverUser = $openedChat->singleChatReceiver ? $openedChat->singleChatReceiver->user : null @endphp
                @if($singleChatReceiverUser)
                    <div class="nchat-avatar-group">
                        @if($singleChatReceiverUser->photo)
                            <img src="{{ asset('storage/' . $singleChatReceiverUser->photo)}}" alt="user-image" class="nchat-avatar nchat-avatar-md">
                        @else
                            <span class="nchat-avatar nchat-avatar-md">{{ucfirst(substr($singleChatReceiverUser->full_name, 0, 1))}}</span>
                        @endif
                            <span class="nchat-online-status {{$singleChatReceiverUser->is_online ? 'online': 'offline'}}"></span>
                    </div>
                    <div class="min-w-0 px-3" data-bs-toggle="dropdown">
                        <h5 class="nchat-contact-name cursor-pointer">{{$singleChatReceiverUser->full_name}}</h5>

                        <div class="dropdown-menu min-w-280 border-0 shadow-sm p-0">
                            <table class="table table-sm table-bordered mb-0">
                                <tr>
                                    <td class="text-nowrap">Employee ID:</td>
                                    <td>{{$singleChatReceiverUser->emp_id}}</td>
                                </tr>
                                <tr>
                                    <td>Employee Name:</td>
                                    <td>{{$singleChatReceiverUser->full_name}}</td>
                                </tr>
                                @if($singleChatReceiverUser->factory)
                                    <tr>
                                        <td>Factory:</td>
                                        <td>{{$singleChatReceiverUser->factory->name}}</td>
                                    </tr>
                                @endif

                                @if($singleChatReceiverUser->location)
                                    <tr>
                                        <td>Factory:</td>
                                        <td>{{$singleChatReceiverUser->location->name}}</td>
                                    </tr>
                                @endif

                                @if($singleChatReceiverUser->department)
                                    <tr>
                                        <td>Department:</td>
                                        <td>{{$singleChatReceiverUser->department->name}}</td>
                                    </tr>
                                @endif

                                @if($singleChatReceiverUser->designation)
                                    <tr>
                                        <td>Designation:</td>
                                        <td>{{$singleChatReceiverUser->designation->name}}</td>
                                    </tr>
                                @endif

                            </table>
                        </div>

{{--                        <span class="text-muted-dark text-nowrap fs-small">{{$singleChatReceiverUser->designation ? 'Title: '. $singleChatReceiverUser->designation->name: ''}}</span>--}}
{{--                        <span class="text-muted-dark text-nowrap fs-small">{{$singleChatReceiverUser->department ? ' Dept: '. $singleChatReceiverUser->department->name : ''}}</span>--}}
                    </div>

                @endif
            @endif
        </div>
        <div class="d-flex align-items-center gap-2 align-self-start">
            <div>
                <div class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" data-bs-auto-close="false" class="text-primary fs-4"><i class="bi bi-search fw-bold"></i></a>
                    <div class="dropdown-menu dropdown-menu-end min-w-280">
                        <div class="px-2 py-1">
                            <div class="input-group input-group-sm chat-filter-group">
                                <input type="search" name="chat_history_filter" placeholder="Search message..." data-target=".nchat-history-body" data-filterable-content=".nchat-message" class="form-control form-control-sm rounded nchat-message-filter">
                                {{--                                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search fw-bold"></i></button>--}}
                                <button type="reset" class="btn btn-sm border-0 reset-filter"><i class="bi bi-x-lg fw-bold"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($openedChat->is_group)
            <div>
                <div class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="text-primary px-1 fs-4"><i class="bi bi-three-dots-vertical"></i></a>
                    <div class="dropdown-menu dropdown-menu-end min-w-280 p-2">
                        <a href="#" data-url="{{route('nchat.group.info', $openedChat->id)}}" class="dropdown-item py-2 nchat-group-info fs-5"><i class="bi bi-info-square me-2"></i> Group Info</a>
                        <a href="#" data-chat-id="{{$openedChat->id}}" data-url="{{route('nchat.users')}}" class="dropdown-item py-2 add-nchat-group-user fs-5"><i class="bi bi-person-fill-add me-2"></i> Add Group User</a>
                    </div>
                </div>
            </div>
            @endif

            <div>
                <button type="button" data-chat-id="{{$openedChat->id}}" data-chat-type="{{$openedChat->type}}" class="nchat-chat-closer"><i class="bi bi-x-lg"></i></button>
            </div>
        </div>
    </div>
@endif
