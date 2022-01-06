<template>
    <app-layout title="Conversas">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Suas conversas
            </h2>
        </template>

        <div class="mainDiv">
            <div v-if="noneUserMessage">
                <div class="max-w-7xl mx-auto">
                    <div class="mx-auto my-auto bg-white rounded-lg shadow-lg" id="searchDiv">
                        <div class="my-3 mx-auto text-center p-3 bg-white font-semibold text-lg">
                            <p>Você ainda não possui nenhuma parceria :(</p>
                            <br><br>
                            <a class="mx-auto bg-gray-100 hover:bg-gray-300 p-3 rounded-lg shadow-lg" :href="route('find-partners')">Encontrar parceiros</a>
                            <br><br>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else>
                <div class="max-w-7xl mx-auto">
                    <div class="mx-auto my-auto bg-white rounded-lg shadow-lg" id="searchDiv">
                        <form class="my-3 p-3 mx-1" v-on:submit.prevent="searchUser">
                            <span v-if="searchUserMessage.error" class="my-3 my-auto text-lg text-center font-semibold rounded-full text-red-600"> {{ searchUserMessage.error }} </span>
                            <div class="flex inline-block grid grid-cols-2">
                                <div class="border-b-2 mr-2 border-gray-200">
                                    <input class="w-full outline-none border-none rounded-lg bg-transparent focus:outline-none" type="text" name="search_user" id="search_user" placeholder="Nome">
                                </div>
                                <button class="bg-gray-200 rounded-lg shadow-lg hover:bg-gray-400 hover:text-white" type="submit"><p class="font-semibold">Procurar</p></button>
                            </div>
                        </form>
                    </div>
                    <!-- Users Found -->
                    <div id="chatUsersFound">
                        <span v-if="searchUserMessage.message" class="my-3 my-auto text-lg text-center font-semibold rounded-full"> {{ searchUserMessage.message }} </span>
                        <div v-if="usersFound.length > 0">
                            <div class="mb-5 mx-auto bg-white shadow-xl rounded-lg overflow-y-auto">
                                <ul>
                                    <li 
                                        v-for="userFound in usersFound" :key="userFound.id"
                                        @click="() => {loadMessages(userFound.id)}"
                                        class="flex p-6 text-lg text-gray-600 leading-7 font-semibold border-b border-gray-200 overflow-auto hover:bg-gray-200 hover:bg-opacity-50 hover:cursor-pointer">
                                        <img class="flex h-20 rounded-full object-cover" :src="userFound.profile_photo_url">
                                        <p class="flex my-auto ml-3 overflow-hidden" style="word-wrap: break-word">
                                            {{ userFound.name }}
                                            <span v-if="userFound.chatNotificationCounter" class="ml-2 px-2 my-auto text-sm text-center text-white newMessageAlert rounded-full"> {{ userFound.chatNotificationCounter }} </span>
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- List users -->
                    <div class="partners mx-auto bg-white shadow-xl rounded-lg overflow-y-auto" id="partners">
                        <ul>
                            <li 
                                v-for="user in users" :key="user.id"
                                @click="() => {loadMessages(user.id)}"
                                class="flex p-6 text-lg text-gray-600 leading-7 font-semibold border-b border-gray-200 overflow-auto hover:bg-gray-200 hover:bg-opacity-50 hover:cursor-pointer">
                                <img class="flex h-20 rounded-full object-cover" :src="user.profile_photo_url">
                                <p class="flex my-auto ml-3 overflow-hidden" style="word-wrap: break-word">
                                    {{ user.name }}
                                    <span v-if="user.chatNotificationCounter" class="ml-2 px-2 my-auto text-sm text-center text-white newMessageAlert rounded-full"> {{ user.chatNotificationCounter }} </span>
                                </p>
                            </li>
                        </ul>
                    </div>

                    <!-- Message box -->
                    <div class="w-full bg-white shadow-xl sm:rounded-lg flex flex-col justify-between" id="messageBox" style="display: none">
                        <button @click="exitChat()" class="font-semibold pl-3 pt-3">
                            <p class="float-left bg-gray-200 rounded shadow-lg p-2">Voltar</p>
                        </button>
                        <div class="w-6/12 mx-auto inline-flex flex flex-col">
                            <div v-if="this.userActive != null" class="p-2 w-full border-b-2">
                                <a :href="route('get-userPage', this.userActive.id)" target="_blank">
                                    <p class="text-center"><img class="h-10 mx-auto rounded-full object-cover" :src="this.userActive.profile_photo_url">{{ this.userActive.name }}</p>
                                </a>
                            </div>
                        </div>
                        <!-- Messages -->
                        <div class="messages w-full p-6 flex flex-col overflow-y-auto overflow-hidden">
                            <div 
                                v-for="message in messages" :key="message.id"
                                :class="(message.user_from == auth.user.id) ? 'text-right' : ''"
                                class="w-full mb-3 message">
                                <p 
                                    :class="(message.user_from == auth.user.id) ? 'messageFromMe' : 'messageToMe'"
                                    class="inline-block p-2 rounded-md overflow-hidden" style="max-width: 75%; word-wrap: break-word">
                                    {{ message.content }}
                                </p>
                                <span class="block mt-1 text-xs text-gray-400">{{ formatDate(message.created_at) }}</span>
                            </div>
                        </div>

                        <!-- Form -->
                        <div v-if="userActive" class="w-full bg-gray-200 bg-opacity-25 p-6 border-t border-gray-200">
                            <span class="mb-3 font-semibold">{{ error.message }}</span>
                            <form v-on:submit.prevent="sendMessage">
                                <div class="flex rounded-md overflow-hidden border border-gray-100">
                                    <input v-model="message" type="text" class="flex-1 px-4 py-2 text-sm border-gray-300 focus:outline-none rounded-l-md">
                                    <button type="submit" class="px-6 bg-indigo-500 hover:bg-indigo-600 text-white py-2">></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </app-layout>
</template>

<script>
    import { defineComponent } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import axios from 'axios'
    import moment from 'moment';
    import store from '../store';

    export default defineComponent({
        components: {
            AppLayout,
        },
        data() {
            return {
                users: [],

                noneUserMessage: "",

                messages: [],

                // THE USER THAT THIS->USER IS TALKING TO
                userActive: null,

                message: '',

                chat_notification: [],

                searchPartner: false,
                error: {
                    message: ""
                },

                searchUserMessage: {
                    message: "",
                    error: "",
                },

                usersFound: []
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
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY HH:mm");
                }
            },

            orderedByNotificDesc: function(){
                return this.users.sort(function (a, b) {
                    return new Date(b.last_notification) - new Date(a.last_notification);
                });
            },

            searchUser: function(){
                this.usersFound = []
                var userName = document.getElementById('search_user').value
                userName = userName.trim()
                if(userName == ""){
                    this.searchUserMessage.error = "Você precisa digitar alguma coisa"
                } else {
                    const user = this.users.filter((user) => {
                        if(user.name.includes(userName)) {
                            document.getElementById('search_user').value = ""
                            this.usersFound.push(user)
                        }
                    })
                    this.searchUserMessage.error = ""
                    this.searchUserMessage.message = `Encontrei essa parceria com: "${userName}"`
                }
            },

            scrollToBottom: function() {
                // FIND THE LAST MESSAGE AND SCROLL TO IT
                if(this.messages.length) {
                    document.querySelectorAll('.message:last-child')[0].scrollIntoView();
                }
            },

            loadMessages: async function(userId) {
                // THIS->USER JOINS THE CHAT
                this.user.isChatOpen = TextTrackCueList

                document.getElementById('header').style.display = 'none';
                document.getElementById('partners').style.display = 'none';
                document.getElementById('searchDiv').style.display = 'none';
                document.getElementById('chatUsersFound').style.display = 'none';
                document.getElementById('messageBox').style.display = '';

                // GET THE OTHER USER
                axios.get(`api/users/${userId}`).then(response => {
                    this.userActive = response.data.user;
                })

                // GET THE MESSAGES
                await axios.get(`api/messages/${userId}`).then(response => {
                    this.messages = response.data.messages;
                })

                // FIND THE OTHER USER INSIDE USER'S ARRAY
                const user = this.users.filter((user) => {
                    if(user.id === userId) {
                        return user;
                    }
                })

                // DESTROY THE NOTIFICATIONS SENT FROM THE OTHER USER
                if(user) {
                    this.chat_notification.forEach(notific => {
                        if (notific.user_from === user[0].id) {
                            axios.delete(route('api.destroyChatNotification', [user[0].id, this.user.id]))

                            this.chat_notification.splice(notific, user[0].chatNotificationCounter);
                        }
                    });

                    user[0].chat_notification = false
                    user[0].chatNotificationCounter = null

                    if(this.chat_notification.length <= 0){
                        this.$page.props.user.chat_notifications = false;
                    }
                }


                this.scrollToBottom();
            },
            
            sendMessage: async function() {
                await axios.post('api/messages/store', {
                    'content': this.message,
                    'user_to': this.userActive.id,
                }).then(response => {
                    if(response.data.error){
                        this.error.message = response.data.error
                    } else {
                        this.messages.push({
                            'user_from': this.user.id,
                            'user_to': this.userActive.id,
                            'content': this.message,
                            'created_at': new Date().toISOString(),
                            'updated_at': new Date().toISOString(),
                        })

                        this.message = '';
                    }
                });

                this.scrollToBottom();
            },

            exitChat: async function(){
                if(window.location.href != route('chat')){
                    window.location.href = route('chat')
                } else {
                    this.user.isChatOpen = false;
                    document.getElementById('header').style.display = '';
                    document.getElementById('partners').style.display = '';
                    document.getElementById('searchDiv').style.display = '';
                    document.getElementById('chatUsersFound').style.display = '';
                    document.getElementById('messageBox').style.display = 'none';
    
                    this.searchUserMessage.message = ""
                    this.searchUserMessage.error = ""
                    this.usersFound = []
                }
            }
        },

        mounted() {
            axios.get('api/users').then(response => {
                if(response.data.users != null){
                    this.users = response.data.users
                    this.chat_notification = response.data.chat_notification

                    if(window.location.href.split('=')[1] != this.auth.user.name.split(' ')[0]){
                        this.users.filter((user) => {
                            if(user.name.split(' ')[0] === window.location.href.split('=')[1]){
                                this.loadMessages(user.id)
                            }
                        })
                    }

                    let counter = 1;
                    this.users.filter((user) => {
                        this.chat_notification.forEach(notific => {
                            if(user.id === notific.user_from ){
                                user.chat_notification = true
                                user.chatNotificationCounter = counter;
                                user.last_notification = notific.created_at
                                counter++;
                            }
                        })
                        counter = 1
                    })

                    this.orderedByNotificDesc();

                } else {
                    this.noneUserMessage = response.data.message
                }
            })

            Echo.private(`user.${this.user.id}`).listen('.SendMessage', async (e) => {
                if(this.userActive && this.userActive.id === e.message.user_from) {
                    // userActive sending messages to this->user
                    // userActive and this->user in the same chatbox
                    if(this.user.isChatOpen == true){
                        await this.messages.push(e.message)
                        this.scrollToBottom()
                    } else {
                        const user = this.users.filter((user) => {
                            if(user.id === e.message.user_from) {
                                return user;
                            }
                        })

                        if(user) {
                            await axios.post(route('api.storeChatNotification'), {
                                'user_from': user[0].id,
                                'user_to': this.user.id,
                            }).then(response => {
                                user[0].last_notification = response.data.last_notification
                            });

                            user[0].chat_notification = true
                            if(user[0].chatNotificationCounter){
                                user[0].chatNotificationCounter += 1
                            } else {
                                user[0].chatNotificationCounter = 1
                            }

                            this.chat_notification.push({'user_from': user[0].id})

                        }
                        this.$page.props.user.chat_notifications = true
                    }
                } else {
                    // other user sending messages to this->user
                    const user = this.users.filter((user) => {
                        if(user.id === e.message.user_from) {
                            return user;
                        }
                    })

                    if(user) {
                        await axios.post(route('api.storeChatNotification'), {
                            'user_from': user[0].id,
                            'user_to': this.user.id,
                        }).then(response => {
                            user[0].last_notification = response.data.last_notification
                        });

                        user[0].chat_notification = true
                        if(user[0].chatNotificationCounter){
                            user[0].chatNotificationCounter += 1
                        } else {
                            user[0].chatNotificationCounter = 1
                        }

                        this.chat_notification.push({'user_from': user[0].id})
                    }

                    this.$page.props.user.chat_notifications = true
                }
                this.orderedByNotificDesc();
            })
        },

        props: {
            auth: Object,
        }
    })
</script>

<style>
.mainDiv{
    padding-top: 3rem;
    padding-bottom: 3rem;
}

.messages {
    min-height: 200vh;
}

@media screen and (min-height: 650px) {
    .messages {
        min-height: 50vh;
        max-height: 50vh;
    }
}

@media screen and (max-height: 650px) {
    .messages {
        min-height: 51vh;
        max-height: 51vh;
    }

    .mainDiv{
        padding-top: 0rem;
        padding-bottom: 0rem;
    }

    .partners{
        margin-bottom: 3rem;
    }
}

.newMessageAlert {
    background-color: #ff7247;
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
