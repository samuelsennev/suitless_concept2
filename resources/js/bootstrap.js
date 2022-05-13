window._ = require('lodash');

/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

window.axios = require('axios');

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

import Echo from 'laravel-echo';
import store from './store';

window.Pusher = require('pusher-js');

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: process.env.MIX_PUSHER_APP_KEY,
    cluster: process.env.MIX_PUSHER_APP_CLUSTER,
    forceTLS: false, // For development
    // forceTLS: true, // For production
    wsHost: window.location.hostname,
    wsPort: 6001,
    auth: {

    }
});

const persisted_state = store.state

// Notification Websocket
window.Echo.private(`notification.channel.user.${persisted_state.user.id}`).listen('.SendNotification', (e) => {
    var notification_banner = document.getElementById('notification_banner')
    var notification_user_from_photo = document.getElementById('notification_user_from_photo')
    var notification_content = document.getElementById('notification_content')
    var notification_content_assigned = document.getElementById('notification_content_assigned')
    var notification_sent_at = document.getElementById('notification_sent_at')
    
    if(e.chat_room){
        notification_banner.setAttribute('room-key', e.chat_room)
    }
    
    notification_banner.setAttribute('data-type', e.type)
    notification_banner.style.top = '0px'
    notification_user_from_photo.setAttribute('src', e.user_from_profile_photo)
    notification_content.textContent = e.message

    if(e.data_assigned){
        notification_content_assigned.classList.remove('hidden')
        notification_content_assigned.textContent = `${e.user_from_name}: ${e.data_assigned}`
    } else {
        if(!notification_content_assigned.classList.contains('hidden')){
            notification_content_assigned.classList.add('hidden')
        }
    }

    notification_sent_at.textContent = 'Agora há pouco'

    switch (e.type){
        case 1:
            persisted_state.user.feed_notifications += 1;
            break;
        case 2:
            persisted_state.user.chat_notifications += 1;
            break;
        case 3:
            persisted_state.user.partnership_notifications += 1;
            break;
    }

    setTimeout(() => {
        notification_banner.removeAttribute('data-type')
        notification_banner.style.top = '-100px'
        notification_user_from_photo.removeAttribute('src')
        notification_content.textContent = ''

        if(e.data_assigned){
            notification_content_assigned.classList.add('hidden')
            notification_content_assigned.textContent = ''
        } else {
            if(!notification_content_assigned.classList.contains('hidden')){
                notification_content_assigned.classList.add('hidden')
            }
        }
    }, 3000)
})
