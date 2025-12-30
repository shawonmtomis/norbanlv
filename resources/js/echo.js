import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
    disableStats: true,
});

// ======= Check Echo Is Connected ===========
console.log(window.Echo.connector.pusher.connection.state);


// ====== Notification ==========
window.Echo.channel('broadcast-notification')
    .listen('.notification.sent', (e) => {
        console.log(e.notification);
    });

// =========== Public Chat ==============
window.Echo.channel('public-chat')
    .listen('.nchat.sent', (e) => {
        console.log(e.message);
    });




