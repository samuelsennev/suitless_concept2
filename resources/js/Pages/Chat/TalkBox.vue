<template>
    <app-layout title="Chat">
        <div class="max-w-2xl min-h-screen mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="min-h-screen pt-14 md:pt-14 lg:pt-14 w-full pl-0 md:p-4 md:space-y-4">
                        <!-- Chat box -->
                        <div class="mt-20 pt-1 md:pt-4 lg:pt-4 mx-3 my-3">
                            <div v-if="this.userFound != null" class="w-full">
                                <div class="p-3 bg-white shadow-md rounded-t-2xl border-b border-gray-100 w-full">
                                    <button @click="exitChat()" class="bg-gray-200 mb-3 p-1 rounded-full flex items-center">
                                        <div class="flex inline-flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                            </svg>
                                        </div>
                                    </button>
                                    <p id="isUserActiveOnChatPage"></p>
                                    <div class="flex items-center justify-between">
                                        <jet-nav-link :href="route('get-userPage', this.userFound.name.replaceAll(' ', '_') + '_' + this.userFound.id)" target="_blank">
                                            <div class="flex items-center">
                                                <img :src="this.userFound.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                <div class="flex flex-col">
                                                    <jet-nav-link :href="route('get-userPage', this.userFound.name.replaceAll(' ', '_') + '_' + this.userFound.id)" class="font-bold text-md text-black dark:text-white ml-2">
                                                        {{ this.userFound.name }}
                                                    </jet-nav-link> 
                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                        {{ this.userFound.bio }}
                                                    </span>
                                                </div>
                                            </div>
                                        </jet-nav-link>
                                        <div v-if="this.userFound.role != null">
                                            <div class="flex items-center">
                                                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                    {{ this.userFound.role }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="messages shadow-md w-full flex flex-col bg-white overflow-y-auto p-6 overflow-y-auto overflow-hidden">
                                <div 
                                    v-for="message in messages" :key="message.id"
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
                            <div v-if="this.userFound" class="w-full shadow-md border-t border-gray-100 bg-white p-3 rounded-b-2xl">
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
    import store from '../../store';
    import { Inertia } from '@inertiajs/inertia'

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
            JetApplicationLogo
        },

        props: {
            userFound: Object,
            messages: Object,
            auth: Object,
        },

        data() {
            return {
                message: '',

                searchPartner: false,
                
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
                if(this.messages.length) {
                    document.querySelectorAll('.message:last-child')[0].scrollIntoView();
                }
            },
            
            sendMessage: async function() {
                await axios.post(route('api.storeMessage'), {
                    'content': this.message,
                    'user_to': this.userFound.id,
                }).then(response => {
                    if(response.data.error){
                        this.error.message = response.data.error
                    } else {
                        this.messages.push({
                            'user_from': this.user.id,
                            'user_to': this.userFound.id,
                            'content': this.message,
                            'created_at': new Date().toISOString(),
                            'updated_at': new Date().toISOString(),
                        })

                        // this.usersLoaded.data.filter((user) => {
                        //     if(user.id == this.userFound.id) {
                        //         user.last_message = "Você: " + this.message
                        //     } else if(user.id == this.user.id) {
                        //         user.last_message = this.message
                        //     }
                        // })

                        this.message = '';
                    }
                });

                this.scrollToBottom();
            },

            exitChat: function(){
                return Inertia.get(route('chatTalkers'))
            },
        },

        mounted() {
            Echo.private(`chat.channel.user.${this.user.id}`).listen('.SendMessage', async (e) => {
                console.log(e)
                // if(this.userActive && this.userActive.id === e.message.user_from) {

                //     // userActive (userLogged's partner) sending messages to userLogged

                //     if(this.user.isWithChatOpen == true){

                //         // userActive and userLogged at the same messageBox

                //         await this.messages.push(e.message)

                //         this.usersLoaded.data.filter((user) => {
                //             if(user.id == this.userActive.id) {
                //                 user.last_message = e.message.content
                //             } else if(user.id == this.user.id) {
                //                 user.last_message = e.message.content
                //             }
                //         })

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
            })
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
