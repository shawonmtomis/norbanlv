@extends('layouts.vertical', ['title' => 'Chat'])

@section('content')
    @include('layouts.partials/page-title', ['title' => 'Chat', 'subtitle' => 'Messaging'])

    @include('nchat.component.nchat-card', ['chats' => $chats])

@endsection
