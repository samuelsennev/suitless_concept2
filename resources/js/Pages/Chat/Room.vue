<template>
    <app-layout :title="roomFound.title">
        <div class="max-w-2xl min-h-screen mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="min-h-screen pt-14 md:pt-14 lg:pt-14 w-full pl-0 md:p-4 md:space-y-4">
                        <!-- Chat box -->
                        <chat-room-layout :roomFound="roomFound">
                            <div class="mt-20 pt-1 md:pt-4 lg:pt-4 mx-3 my-3">
                                <div v-if="this.roomFound" class="w-full">
                                    <div class="p-3 bg-white shadow-md rounded-t-2xl border-b border-gray-100 w-full">
                                        <button @click="exitRoom()" class="bg-gray-200 mb-3 p-1 rounded-full flex items-center">
                                            <div class="flex inline-flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                                </svg>
                                            </div>
                                        </button>
                                        <p id="isUserActiveOnChatPage"></p>
                                        <div class="flex items-center justify-between">
                                            <jet-nav-link :href="'#'" target="_blank">
                                                <div class="flex items-center">
                                                    <img :src="this.roomFound.profile_photo_url" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                    <div class="flex flex-col">
                                                        <jet-nav-link :href="'#'" class="font-bold text-lg text-black ml-2">
                                                            {{ this.roomFound.title }}
                                                        </jet-nav-link> 
                                                        <span class="text-md text-gray-500 ml-2" id="room_whisper">
                                                            <!-- {{ this.roomFound.description }} -->
                                                        </span>
                                                    </div>
                                                </div>
                                            </jet-nav-link>
                                            <div class="flex items-center">
                                                <jet-nav-link :href="route('web.chatRoomInfo', roomFound.key)" class="bg-indigo-500 p-2 rounded-full shadow-md" target="_blank">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </jet-nav-link>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="messages shadow-md w-full flex flex-col bg-white overflow-y-auto p-6 overflow-y-auto overflow-hidden">
                                    <div 
                                        v-for="message in messagesLoaded" :key="message.id"
                                        :class="(message.user_from == auth.user.id) ? 'text-right' : ''"
                                        class="w-full mb-3 message block">
                                        <p 
                                            :class="(message.user_from == auth.user.id) ? 'messageFromMe' : 'messageToMe'"
                                            class="inline-block p-2 rounded-md overflow-hidden" style="max-width: 75%; word-wrap: break-word">
                                            {{ message.content }}
                                        </p>
                                        
                                        <span class="block mt-1 text-xs text-gray-400">{{ formatDate(message.created_at) }}</span>
                                    </div>
                                </div>
                                <div class="w-full shadow-md border-t border-gray-100 bg-white p-3 rounded-b-2xl">
                                    <span class="mb-3 text-red-400 font-semibold">{{ error.message }}</span>
                                    <form v-on:submit.prevent="sendMessage">
                                        <div class="flex overflow-hidden">
                                            <input v-model="message" type="text" class="flex-1 px-4 ml-0 mr-2 py-2 bg-gray-200 text-sm border-transparent focus:border-transparent focus:ring-0 rounded-md">
                                            <button type="submit" class="px-6 rounded-md bg-indigo-500 hover:bg-indigo-600 text-white py-2">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </chat-room-layout>
                    </div>
                </div>
            </main>
        </div>
    </app-layout>
</template>

<script>
    import { defineComponent } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import ChatRoomLayout from '@/Layouts/ChatRoomLayout.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import axios from 'axios'
    import moment from 'moment';
    import store from '@/store';
    import { Inertia } from '@inertiajs/inertia'

    export default defineComponent({
        components: {
            AppLayout,
            ChatRoomLayout,
            JetNavLink,
            JetApplicationLogo
        },

        props: {
            roomFound: Object,
            messages: Object,
            auth: Object,
        },

        data() {
            return {
                messagesLoaded: this.messages,

                users_in_this_channel: null,

                message: '',
                
                error: {
                    message: ""
                },
            }
        },

        computed: {
            user() {
                return store.state.user;
            }
        },
        
        methods: {
            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                }
            },

            scrollToBottom: function() {
                // FIND THE LAST MESSAGE AND SCROLL TO IT
                // if(this.messages.length) {
                //     document.querySelectorAll('.message:last-child')[0].scrollIntoView();
                // }
            },
            
            // sendMessage: async function() {
            //     await axios.post(route('api.storeMessage'), {
            //         'content': this.message,
            //         'user_to': this.userFound.id,
            //     }).then(response => {
            //         if(response.data.error){
            //             this.error.message = response.data.error
            //         } else {
            //             this.messages.push({
            //                 'user_from': this.user.id,
            //                 'user_to': this.userFound.id,
            //                 'content': this.message,
            //                 'created_at': new Date().toISOString(),
            //                 'updated_at': new Date().toISOString(),
            //             })

            //             this.message = '';
            //         }
            //     });

            //     this.scrollToBottom();
            // },
            
            exitRoom: function(){
                return Inertia.get(route('web.chatRoomsPage'))
            },
        },

        mounted() {
            // this.scrollToBottom()

            // Echo.join(`chat.room.${this.roomFound.key}`)
            // .here((users) => {
            //     console.log(users)
            //     this.users_in_this_channel = users
            //     console.log(this.users_in_this_channel)

            // }).joining((user) => {
            //     if(! Object.values(this.users_in_this_channel).find(user_joining => user_joining.id == user.id)){
            //         this.users_in_this_channel.unshift(user)
            //     }
            //     // console.log(user.name + ' is joining');

            // }).leaving((user) => {
            //     if(Object.values(this.users_in_this_channel).find(user_leaving => user_leaving.id == user.id)){
            //         var index = this.users_in_this_channel.indexOf(user)
            //         if(index > - 1){
            //             this.users_in_this_channel.splice(index, 1)
            //         }
            //     }
            // })

                // if(this.userActive && this.userActive.id === e.message.user_from) {
                //     // userActive (userLogged's partner) sending messages to userLogged
                //     if(this.user.isWithChatOpen == true){
                //         // userActive and userLogged at the same messageBox
                //         await this.messages.push(e.message)

                //         this.scrollToBottom()
                //     } else {
                //         const user = this.usersLoaded.data.filter((user) => {
                //             if(user.id === e.message.user_from) {
                //                 return user;
                //             }
                //         })

                //         if(e.message.content.length > 30){
                //             e.message.content = e.message.content.splice(0, 30) + "..."
                //         }

                //         if(user) {
                //             await axios.post(route('api.storeChatNotification'), {
                //                 'user_from': user[0].id,
                //                 'user_to': this.user.id,
                //                 'chat_message': e.message.content
                //             }).then(response => {
                //                 user[0].last_notification = response.data.last_notification
                //             });

                //             user[0].last_message = e.message.content

                //             user[0].chat_notification = true
                //             if(user[0].chatNotificationCounter){
                //                 user[0].chatNotificationCounter += 1
                //             } else {
                //                 user[0].chatNotificationCounter = 1
                //             }

                //             this.chat_notification.push({'user_from': user[0].id})

                //         }

                //         this.$page.props.user.chat_notifications = true
                //     }
                // } else if(this.userActive && this.userActive.id === e.message.user_to) {

                //     // userLogged sending messages to his/her partner

                //     if(this.user.isWithChatOpen == true){

                //         // userActive and userLogged at the same messageBox

                //         await this.messages.push(e.message)

                //         this.usersLoaded.data.filter((user) => {
                //             if(user.id == this.userActive.id) {
                //                 user.last_message = e.message.content
                //                 user.last_message_created_at = e.message.created_at
                //             } else if(user.id == this.user.id) {
                //                 user.last_message = e.message.content
                //                 user.last_message_created_at = e.message.created_at
                //             }
                //         })

                //         this.scrollToBottom()
                //         this.orderedByLastMessage()
                //     } else {
                //         const user = this.usersLoaded.data.filter((user) => {
                //             if(user.id === e.message.user_from) {
                //                 user.last_message_created_at = e.message.created_at
                //                 return user;
                //             }
                //         })

                //         if(e.message.content.length > 30){
                //             e.message.content = e.message.content.splice(0, 30) + "..."
                //         }

                //         if(user) {
                //             await axios.post(route('api.storeChatNotification'), {
                //                 'user_from': user[0].id,
                //                 'user_to': this.user.id,
                //                 'chat_message': e.message.content
                //             }).then(response => {
                //                 user[0].last_notification = response.data.last_notification
                //             });

                //             user[0].last_message = e.message.content
                //             user[0].last_message_created_at = e.message.created_at

                //             user[0].chat_notification = true
                //             if(user[0].chatNotificationCounter){
                //                 user[0].chatNotificationCounter += 1
                //             } else {
                //                 user[0].chatNotificationCounter = 1
                //             }

                //             this.chat_notification.push({'user_from': user[0].id})

                //         }

                //         this.$page.props.user.chat_notifications = true
                //         this.orderedByLastMessage()
                //     }
                // } else {
                //     // a defferent partner sending messages to userLogged
                //     const user = this.usersLoaded.data.filter((user) => {
                //         if(user.id === e.message.user_from) {
                //             return user;
                //         }
                //     })

                //     if(e.message.content.length > 30){
                //         e.message.content = e.message.content.splice(0, 30) + "..."
                //     }

                //     if(user) {
                //         await axios.post(route('api.storeChatNotification'), {
                //             'user_from': user[0].id,
                //             'user_to': this.user.id,
                //             'chat_message': e.message.content
                //         }).then(response => {
                //             user[0].last_notification = response.data.last_notification
                //         });

                //         user[0].last_message = e.message.content
                //         user[0].last_message_created_at = e.message.created_at

                //         user[0].chat_notification = true
                //         if(user[0].chatNotificationCounter){
                //             user[0].chatNotificationCounter += 1
                //         } else {
                //             user[0].chatNotificationCounter = 1
                //         }

                //         this.chat_notification.push({'user_from': user[0].id})
                //     }

                //     this.$page.props.user.chat_notifications = true
                //     this.orderedByLastMessage()
                // }
        },
    })
</script>

<style>
.messages {
    min-height: 50vh;
}

@media screen and (min-height: 670px) {
    .messages {
        min-height: 59vh;
        max-height: 59vh;
    }
}

@media screen and (max-height: 670px) {
    .messages {
        min-height: 49vh;
        max-height: 49vh;
    }
}

.messageFromMe {
    background: #ff7247 300em;
    background: opacity 25em;
    color: white;
    text-align: left;
}

.messageToMe {
    background: rgb(223, 222, 222) 300em; 
    background: opacity 25em;
    text-align: left;
}
</style>
