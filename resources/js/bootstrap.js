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
    console.log(e)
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

    // document.getElementById('notification_banner').style.top = "-170px"
    // document.getElementById('notification_banner').classList.value += " transform translate-y-full transition-transform ease-out duration-500"
    // document.getElementById('notification_card').classList.value += " transform translate-y-full transition-transform ease-out duration-500"
    // document.getElementById('notification_content_title').textContent = e.message
    // document.getElementById('notification_user_profile_photo').setAttribute('src', e.user_from_profile_photo)

    // if(e.data_assigned !== null){
    //     // The message that an user sent to the logged
    //     var data_assigned = document.createElement('span')
    //     data_assigned.classList.value = "text-sm text-gray-600"
    //     data_assigned.setAttribute('id', 'notification_content_assigned')
    //     data_assigned.textContent = e.data_assigned

    //     document.getElementById('notification_content').appendChild(data_assigned)
    // } else {
    //     document.getElementById('notification_content').classList.value = "w-full ml-2 my-auto"
    // }
    
    // setTimeout(() => {
    //     document.getElementById('notification_banner').classList.value = "w-full fixed z-10 transform -translate-y-full transition-transform ease-out duration-1000"
    //     document.getElementById('notification_card').classList.value = `sm:max-w-sm sm:mx-auto 
    //         md:max-w-sm md:mx-auto 
    //         lg:max-w-sm lg:mx-auto 
    //         mx-2 mt-1 p-4 bg-gray-200 
    //         h-auto rounded-2xl 
    //         shadow-md border border-gray-300
    //         transform -translate-y-full transition-transform ease-out duration-1000`

    //     document.getElementById('notification_banner').style.top = "-100px"
    // }, 2500)

    // setTimeout(() => {
    //     document.getElementById('notification_banner').classList.value = "w-full fixed z-10"
    //     document.getElementById('notification_card').classList.value = `sm:max-w-sm sm:mx-auto 
    //         md:max-w-sm md:mx-auto 
    //         lg:max-w-sm lg:mx-auto 
    //         mx-2 mt-1 p-4 bg-gray-200 
    //         h-auto rounded-2xl 
    //         shadow-md border border-gray-300`

    //     document.getElementById('notification_content_title').textContent = null
    //     document.getElementById('notification_user_profile_photo').removeAttribute('src')
        
    //     if(e.data_assigned !== null){
    //         document.getElementById('notification_content_assigned').remove()
    //     }
    // }, 2600)
})
