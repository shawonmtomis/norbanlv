@extends('layouts.vertical', ['title' => 'Chat'])

@section('content')
    @include('layouts.partials/page-title', ['title' => 'Chat', 'subtitle' => 'Messaging'])



    @include('nchat.component.nchat-card', ['chats' => $chats])


    @include('nchat.component.nchat-new-user-list-modal')
    @include('nchat.component.nchat-add-user-to-group-modal')
    @include('nchat.component.chat-history.message-action-dropdown')


    <div id="nchatImageGallery" class="nchat-gallery d-none">
        <span class="nchat-gallery-close">&times;</span>
        <span class="nchat-gallery-prev">&#10094;</span>
        <img class="nchat-gallery-image" src="">
        <span class="nchat-gallery-next">&#10095;</span>
    </div>

@endsection
