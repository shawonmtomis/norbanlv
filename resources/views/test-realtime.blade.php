<!DOCTYPE html>
<html>
<head>
    <title>Real-time Chat Test</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
</head>
<body>
    <h1>Real-time Chat Test</h1>
    <div id="status">Initializing...</div>
    <div id="messages"></div>
    
    <script>
        const pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', {
            cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
            encrypted: true,
            authEndpoint: '/broadcasting/auth',
            auth: {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            }
        });

        // Connection events
        pusher.connection.bind('connecting', function() {
            document.getElementById('status').innerHTML = 'Connecting...';
        });

        pusher.connection.bind('connected', function() {
            document.getElementById('status').innerHTML = 'Connected!';
        });

        pusher.connection.bind('disconnected', function() {
            document.getElementById('status').innerHTML = 'Disconnected';
        });

        pusher.connection.bind('failed', function(err) {
            document.getElementById('status').innerHTML = 'Connection Failed: ' + JSON.stringify(err);
        });

        // Subscribe to a test conversation (replace 1 with actual conversation ID)
        const channel = pusher.subscribe('private-conversation.1');
        
        channel.bind('pusher:subscription_succeeded', function() {
            document.getElementById('messages').innerHTML += '<p>Successfully subscribed to conversation channel!</p>';
        });

        channel.bind('pusher:subscription_error', function(err) {
            document.getElementById('messages').innerHTML += '<p>Subscription error: ' + JSON.stringify(err) + '</p>';
        });

        channel.bind('message.sent', function(data) {
            document.getElementById('messages').innerHTML += '<p>New message: ' + JSON.stringify(data) + '</p>';
        });

        console.log('Pusher test initialized');
    </script>
</body>
</html>