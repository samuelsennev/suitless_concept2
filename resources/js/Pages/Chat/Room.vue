<template>
    <app-layout :title="roomFound.title">
        <div class="max-w-2xl min-h-screen mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="min-h-screen pt-14 md:pt-14 lg:pt-14 w-full pl-0 md:p-4 md:space-y-4">
                        <!-- Chat box -->
                        <div class="mt-20 pt-1 md:pt-4 lg:pt-4 mx-3 my-3" id="chat_room_message_box">
                            <div class="w-full p-3 bg-white shadow-md rounded-t-2xl border-b border-gray-100 w-full">
                                <div class="flex items-center justify-between">
                                    <button @click="exitRoom()" class="bg-gray-200 mb-3 p-1 rounded-full flex items-center">
                                        <div class="flex inline-flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                            </svg>
                                        </div>
                                    </button>
                                    <button v-if="roomFound.destroyed != 0" @click="hideRoomForever()" class="mb-3 flex items-center text-red-500 font-semibold hover:underline">
                                        <div class="flex inline-flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <p class="ml-1">Apagar canal</p>
                                        </div>
                                    </button>
                                </div>
                                <!-- <p id="isUserActiveOnChatPage"></p> -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <img :src="this.roomFound.profile_photo_url" class="h-12 w-12 rounded-xl mx-auto inline-block object-cover flex-shrink-0">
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
                            <div class="messages shadow-md w-full flex flex-col bg-white overflow-y-auto p-3 overflow-y-auto overflow-hidden">
                                <div v-for="message in messages" :key="message.id" class="message" 
                                :class="message.type == 1 || message.type == 2 || message.type == 3 || message.type == 4 ? 'w-auto mx-auto' : ''">
                                    <div v-if="message.type == 1 || message.type == 2 || message.type == 3 || message.type == 4">
                                        <p class="bg-gray-100 rounded-xl mx-auto p-2 text-center font-semibold text-gray-500 my-2" style="word-wrap: break-word">{{ message.content }}</p>
                                    </div>
                                    <div v-else-if="message.user_from == $page.props.user.id" class="w-full block text-right">
                                        <div class="bg-gray-200 text-right rounded-2xl p-2 px-3 inline-block p-2 rounded-md overflow-hidden" 
                                            style="max-width: 75%; word-wrap: break-word">
                                            <p class="w-full py-2" style="word-wrap: break-word">{{ message.content }}</p>
                                            <span class="block mt-1 text-xs text-right text-gray-400">{{ formatDate(message.created_at) }}</span>
                                        </div>
                                    </div>
                                    <div v-else class="w-full block">
                                        <div class="bg-gray-100 text-left rounded-2xl p-2 px-3 inline-block p-2 rounded-md overflow-hidden" style="max-width: 75%; word-wrap: break-word">
                                            <div class="flex items-center" style="word-wrap: break-word">
                                                <img :src="message.user_from_data.profile_photo_url" :alt="message.user_from_data.name" class="h-10 w-10 rounded-full mr-2 inline-block object-cover flex-shrink-0">
                                                <div class="flex flex-col">
                                                    <Link 
                                                    :href="route('get-userPage', message.user_from_data.name.replaceAll(' ', '_') + '_' + message.user_from_data.id)" 
                                                    class="font-bold text-base text-black dark:text-white mr-2 hover:underline" style="word-wrap: break-word">
                                                        {{ message.user_from_data.name.split(' ')[0] + ' ' + message.user_from_data.name.split(' ')[1] }} 
                                                    </Link>
                                                    <span class="text-sm text-gray-500 dark:text-white" style="word-wrap: break-word">
                                                        {{ message.user_from_data.role }}
                                                    </span>
                                                </div>
                                            </div>
                                            <p class="w-full pt-2" style="word-wrap: break-word">{{ message.content }}</p>
                                            <span class="block mt-1 text-xs text-right text-gray-400">{{ formatDate(message.created_at) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-full shadow-md border-t border-gray-100 bg-white p-3 rounded-b-2xl">
                                <div v-if="roomFound.destroyed != 1">
                                    <div v-if="error.message" class="mb-2 rounded-2xl container flex items-center bg-red-500 text-white text-sm font-bold px-4 py-2 relative" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p>{{ error.message }}</p>
                                        <button @click="error.message = null" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>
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
                                <div v-else>
                                    <div class="w-full flex flex-col">
                                        <div class="w-auto mx-auto">
                                            <p class="w-full bg-gray-100 p-2 px-3 rounded-xl text-center text-lg text-red-500 font-semibold">Esse canal foi excluído</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-if="removed_user_message.status" :class="removed_user_message.classValue">
                            <p class="w-full mt-3 text-center text-gray-400 text-lg transform opacity-100 duration-700">{{ removed_user_message.message }}</p>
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
    import { Link } from '@inertiajs/inertia-vue3'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import axios from 'axios'
    import moment from 'moment';
    import { Inertia } from '@inertiajs/inertia'
    import store from '@/store'

    export default defineComponent({
        components: {
            AppLayout,
            Link,
            JetApplicationLogo,
        },

        props: {
            roomFound: Object,
        },

        data() {
            return {
                users_in_this_channel: [],
                offline_users: [],

                messages: this.roomFound.messages,

                message: '',

                error: {
                    message: ""
                },

                removed_user_message: {
                    status: false,
                    classValue: ['mt-20', 'pt-1', 'md:pt-4', 'lg:pt-4', 'mx-3', 'my-3'],
                    message: ''
                }
            }
        },
        
        methods: {
            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                }
            },

            //user is online on Suitless?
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
                await axios.post(route('api.storeMessage', this.roomFound.key), {
                    'content': this.message,
                }).then(response => {
                    if(response.data.error){
                        this.error.message = response.data.error
                        return
                    }

                    this.messages.push({
                        'user_from': this.$page.props.user.id,
                        'room_key': this.roomFound.key,
                        'content': this.message,
                        'created_at': new Date().toISOString(),
                        'updated_at': new Date().toISOString(),
                        'user_from_data': this.user
                    })

                    this.sendNotificationToOfflineUsers()

                    this.message = ''

                    return
                });

                this.scrollToBottom();
            },

            getOfflineUsers(){
                var users = this.roomFound.allowed_users

                users.forEach(user => {
                    if(!Object.values(this.users_in_this_channel).find(online_user => online_user.id == user.id)){
                        this.offline_users.push(user.id)
                    }
                })

                return this.offline_users
            },

            sendNotificationToOfflineUsers(){
                axios.post(route('api.storeChatNotification'), {
                    'user_from': this.$page.props.user.id,
                    'user_to': this.offline_users,
                    'room_key': this.roomFound.key,
                })
            },

            hideRoomForever(){
                axios.post(route('api.hideRoomForever', this.roomFound.key)).then(response => {
                    if(!response.data.error){
                        document.getElementById('chat_room_message_box').classList.add('transform', 'opacity-0', 'duration-500')

                        setTimeout(() => {
                            document.getElementById('chat_room_message_box').classList.remove('transform', 'opacity-0', 'duration-500')
                            document.getElementById('chat_room_message_box').classList.add('hidden')

                            this.removed_user_message.status = true
                            this.removed_user_message.message = 'Canal removido!'

                            setTimeout(() => {
                                return this.exitRoom()
                            }, 1000)
                        }, 500)
                    } else {
                        document.getElementById('chat_room_message_box').classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                        setTimeout(() => {
                            document.getElementById('chat_room_message_box').classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                            document.getElementById('chat_room_message_box').classList.add('hidden')

                            this.removed_user_message.status = true
                            this.removed_user_message.message = response.data.error

                            setTimeout(() => {
                                this.removed_user_message.classValue.push('transform', 'translate-x-full', 'transition', 'duration-300')

                                setTimeout(() => {
                                    this.removed_user_message.status = false
                                    this.removed_user_message.message = ''
                                    this.removed_user_message.classValue.splice(6, 4)
                                    document.getElementById('chat_room_message_box').classList.remove('hidden', 'transform', 'translate-x-full', 'transition', 'duration-300')
                                }, 300)
                            }, 1300)
                        }, 300)
                    }
                })
            },
            
            exitRoom: function(){
                return Inertia.get(route('web.chatRoomsPage'))
            },
        },

        mounted() {
            this.scrollToBottom()

            // console.log(this.roomFound.messages[0].user_from_data)

            axios.delete(route('api.destroyChatNotification', this.roomFound.key)).then(response => {
                store.state.user.chat_notifications = response.data.notifications_left
            })

            Echo.join(`chat.room.${this.roomFound.key}`).here((users) => {
                users.forEach(user => {
                    this.users_in_this_channel.unshift(user)
                })

                this.getOfflineUsers()
            })
            
            .joining((user) => {
                var index = this.offline_users.indexOf(user.id)
                
                //if user joining is included in offline_users, remove him(her)
                if(index > - 1){
                    this.offline_users.splice(index, 1)
                }

                //if user joining is not in users_in_this_chat, include him(her)
                if(!Object.values(this.users_in_this_channel).find(user_online => user_online.id == user.id)){
                    this.users_in_this_channel.unshift(user)
                }
            })
            
            .leaving((user) => {
                var user_leaving = Object.values(this.users_in_this_channel).find(user_online => user_online.id == user.id)

                if(user_leaving != null){
                    var index = this.users_in_this_channel.indexOf(user_leaving)
                    this.users_in_this_channel.splice(index, 1)
                }

                //if user leaving is not in offline_users, include him(her)
                if(!this.offline_users.includes(user.id)){
                    this.offline_users.push(user.id)
                }
            })

            .listen('.SendMessage', (e) => {
                this.messages.push(e.message)
                
                setTimeout(() => {
                    this.scrollToBottom()
                }, 1)
            })

            .listen('.RemovedUser', (e) => {
                if(e.user_removed.id == this.$page.props.user.id){
                    document.getElementById('chat_room_message_box').classList.add('transform', 'opacity-0', 'duration-1000')

                    setTimeout(() => {
                        document.getElementById('chat_room_message_box').classList.remove('transform', 'opacity-0', 'duration-1000')
                        document.getElementById('chat_room_message_box').classList.add('hidden')

                        this.removed_user_message.status = true
                        this.removed_user_message.message = 'O administrador removeu você do canal...'

                        setTimeout(() => {
                            return this.exitRoom()
                        }, 1500)
                    }, 1000)
                } else {
                    this.messages.push(e.message)

                    setTimeout(() => {
                        this.scrollToBottom()
                    }, 1)
                }
            })
        },

        beforeUnmount(){
            Echo.leave(`chat.room.${this.roomFound.key}`)
            Echo.private(`notification.channel.user.${this.$page.props.user.id}`)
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
