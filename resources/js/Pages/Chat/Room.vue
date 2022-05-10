<template>
    <app-layout :title="roomFound.title">
        <div class="max-w-2xl min-h-screen mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="min-h-screen pt-14 md:pt-14 lg:pt-14 w-full pl-0 md:p-4 md:space-y-4">
                        <!-- Chat box -->
                        <div class="mt-20 pt-1 md:pt-4 lg:pt-4 mx-3 my-3" id="chat_room_message_box">
                            <div class="w-full p-3 bg-white shadow-md rounded-t-2xl border-b border-gray-100 w-full">
                                <button @click="exitRoom()" class="bg-gray-200 mb-3 p-1 rounded-full flex items-center">
                                    <div class="flex inline-flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                        </svg>
                                    </div>
                                </button>
                                <p id="isUserActiveOnChatPage"></p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <img :src="this.roomFound.profile_photo_url" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                        <div class="flex flex-col">
                                            <div class="font-bold text-lg text-black ml-2">
                                                {{ this.roomFound.title }}
                                            </div> 
                                            <span class="text-md text-gray-500 ml-2" id="room_whisper">
                                                <!-- {{ this.roomFound.description }} -->
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-center">
                                        <button @click="showInfo()" class="bg-indigo-500 p-2 rounded-full shadow-md">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="messages shadow-md w-full flex flex-col bg-white overflow-y-auto p-6 overflow-y-auto overflow-hidden">
                                <div v-for="message in messages" :key="message.id" class="message">
                                    <div v-if="message.user_from == auth.user.id" class="w-full mb-3 block text-right">
                                        <div class="bg-gray-200 text-right rounded-2xl p-2 px-3 inline-block p-2 rounded-md overflow-hidden" 
                                            style="max-width: 75%; word-wrap: break-word">
                                            <p class="w-full py-2" style="word-wrap: break-word">{{ message.content }}</p>
                                            <span class="block mt-1 text-xs text-right text-gray-400">{{ formatDate(message.created_at) }}</span>
                                        </div>
                                    </div>
                                    <div v-else class="w-full mb-3 block">
                                        <div class="bg-gray-100 text-left rounded-2xl p-2 px-3 inline-block p-2 rounded-md overflow-hidden" style="max-width: 75%; word-wrap: break-word">
                                            <div class="flex items-center" style="word-wrap: break-word">
                                                <img :src="message.user_from_data.profile_photo_url" :alt="message.user_from_data.name" class="h-10 w-10 rounded-full mr-2 inline-block object-cover flex-shrink-0">
                                                <!-- <jet-nav-link 
                                                :href="route('get-userPage', message.user_from_data.name.replaceAll(' ', '_') + '_' + message.user_from_data.id)" 
                                                class="font-bold text-base text-black dark:text-white mr-2 hover:underline" style="word-wrap: break-word">
                                                    {{ message.user_from_data.name.split(' ')[0] }} 
                                                </jet-nav-link> -->
                                                <span class="text-sm text-gray-500 dark:text-white" style="word-wrap: break-word">
                                                    ({{ message.user_from_data.role }})
                                                </span>
                                            </div>
                                            <p class="w-full py-2" style="word-wrap: break-word">{{ message.content }}</p>
                                            <span class="block mt-1 text-xs text-right text-gray-400">{{ formatDate(message.created_at) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-full shadow-md border-t border-gray-100 bg-white p-3 rounded-b-2xl">
                                <span class="mb-3 text-red-400 font-semibold">{{ sendMessageForm.error.message }}</span>
                                <form v-on:submit.prevent="sendMessage">
                                    <div class="flex overflow-hidden">
                                        <input v-model="sendMessageForm.message" type="text" class="flex-1 px-4 ml-0 mr-2 py-2 bg-gray-200 text-sm border-transparent focus:border-transparent focus:ring-0 rounded-md">
                                        <button type="submit" class="px-6 rounded-md bg-indigo-500 hover:bg-indigo-600 text-white py-2">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </app-layout>
</template>

<script>
    import { defineComponent } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import axios from 'axios'
    import moment from 'moment';
    import store from '@/store';
    import { Inertia } from '@inertiajs/inertia'

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
            JetApplicationLogo,
        },

        props: {
            roomFound: Object,
            auth: Object,
        },

        data() {
            return {
                users_in_this_channel: [],
                offline_users: [],

                messages: this.roomFound.messages,

                sendMessageForm: this.$inertia.form({
                    method: '_POST',
                    message: '',
                    error: '',
                }),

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

            isUserOnline(userLastSeen){
                var now = new Date().getTime()
                var last_seen = new Date(userLastSeen).getTime()

                return now - last_seen <= (7 * 60) * 1000 ? true : false
            },

            scrollToBottom: function() {
                if(this.messages.length) {
                    // var all_messages = document.querySelectorAll('.messages')[0]
                    document.querySelectorAll('.message:last-child')[0].scrollIntoView()
                }
            },

            showInfo(){
                var chat_room_message_box = document.getElementById('chat_room_message_box')

                chat_room_message_box.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    chat_room_message_box.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                    chat_room_message_box.classList.add('hidden')

                    Inertia.get(route('web.chatRoomInfo', this.roomFound.key))
                }, 300)
            },
            
            sendMessage: async function() {
                await axios.post(route('api.storeMessage'), {
                    'content': this.sendMessageForm.message,
                    'room_key': this.roomFound.key,
                }).then(response => {
                    if(response.data.error){
                        this.error.message = response.data.error
                    } else {
                        this.messages.push({
                            'user_from': this.user.id,
                            'room_key': this.roomFound.key,
                            'content': this.sendMessageForm.message,
                            'created_at': new Date().toISOString(),
                            'updated_at': new Date().toISOString(),
                            'user_from_data': this.user
                        })

                        this.sendNotificationToOfflineUsers()

                        this.sendMessageForm.reset()
                    }
                });

                this.scrollToBottom();
            },

            getOfflineUsers(){
                this.roomFound.allowed_users.forEach(user => {
                    this.offline_users.push(user.id)
                })

                this.users_in_this_channel.forEach(online_user => {
                    if(this.offline_users.includes(online_user.id)){
                        var index = this.offline_users.indexOf(online_user.id)
                        
                        if(index > - 1){
                            this.offline_users.splice(index, 1)
                        }
                    }
                })

                return this.offline_users
            },

            sendNotificationToOfflineUsers(){
                axios.post(route('api.storeChatNotification'), {
                    'user_from': this.user.id,
                    'user_to': this.offline_users,
                    'room_key': this.roomFound.key,
                    'content': `Você tem uma nova mensagem no canal ${this.roomFound.title}`
                })
            },
            
            exitRoom: function(){
                Inertia.get(route('web.chatRoomsPage'))
            },
        },

        mounted() {
            this.scrollToBottom()

            Echo.join(`chat.room.${this.roomFound.key}`).here((users) => {
                users.forEach(user => {
                    this.users_in_this_channel.unshift(user)
                })

                this.getOfflineUsers()
                
            }).joining((user) => {
                console.log(user.name + ' is joining.')

            }).leaving((user) => {
                console.log(user.name + ' is leaving.')

            }).listen('.SendMessage', (e) => {
                this.messages.push(e.message)
                
                setTimeout(() => {
                    this.scrollToBottom()
                }, 1)
            })
        },
    })
</script>

<style>
.messages {
    min-height: 50vh;
}

/* width */
::-webkit-scrollbar {
  width: 10px;
}

/* Track */
::-webkit-scrollbar-track {
  background: #f1f1f1;
}

/* Handle */
::-webkit-scrollbar-thumb {
  background: #AAA;
  border-radius: 35px;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #555;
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
</style>
