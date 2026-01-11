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


// ======== This is Use For Automatic Check User online - offline ==============
window.refreshChatListThrottled = function () {
    const KEY = 'chat_list_last_refresh';
    const DELAY = 2 * 60 * 1000; // 2 minuit

    const now = Date.now();
    const last = Number(localStorage.getItem(KEY) || 0);

    if (now - last < DELAY) return;

    localStorage.setItem(KEY, now);

    fetch('/nchat/chat-connected-users', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
    })
        .then(r => r.json()) // ✅ parse JSON
        .then(res => {
            res.data.forEach(function (data) {
                const el = document.querySelector(
                    `.nchat-contact-item[data-chat-id="${data.chat_id}"]`
                );

                const statusEl = $(el).find('.nchat-online-status');
                // console.log(statusEl);
                if (data.is_online) {
                    statusEl.addClass('online');
                } else {
                    statusEl.removeClass('online');
                }
            });
        })
        .catch((error) => {
            console.log(error);
        });

};


// ====== Notification For Global Broadcasting ==========
window.Echo.channel('broadcast-notification')
    .listen('.notification.sent', (e) => {
        console.log(e.notification);
    });

// =========== Public Chat ==============
window.Echo.channel('public-chat')
    .listen('.nchat.sent', (e) => {
        console.log(e.message);
    });




