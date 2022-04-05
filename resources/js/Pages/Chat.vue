<template>
    <app-layout title="Conversas">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="px-2 mt-20 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <div class="grid grid-cols-1">
                                    <div v-if="usersLoaded.data.length > 0">
                                        <div id="searchDiv">
                                            <div class="mx-3 pt-3 sm:mx-3 md:mx-3 lg:mx-3 mb-3">
                                                <div class="w-full bg-white rounded-2xl shadow-md">
                                                    <!-- SEARCH PARTNERS FORM -->
                                                    <form class="p-2 text-md" v-on:submit.prevent="searchUser">
                                                        <p v-if="searchUserMessage.error" class="mb-3 my-auto text-center font-semibold rounded-full text-red-600"> {{ searchUserMessage.error }} </p>
                                                        <div class="mt-2 w-full inline-flex rounded-full mr-2">
                                                            <div class="bg-gray-200 rounded-l-full">
                                                                <div class="py-2 px-2">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="#6b7280">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                            <div class="w-full rounded-r-full bg-gray-200 flex items-center">
                                                                <input class="w-10/12 border-transparent focus:border-transparent focus:ring-0 rounded-r-full bg-gray-200" type="text" name="search_user" id="search_user" placeholder="Pesquisar conversas" required>
                                                                <button type="submit" class="w-2/12 h-full rounded-r-full hover:cursor-pointer">
                                                                    <svg class="stroke-cyan-500 w-6 h-6 float-right mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- PARTNERS FOUND CARD -->
                                        <div id="partnersFound">
                                            <p v-if="searchUserMessage.message" class="w-full mx-2 px-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                                {{ searchUserMessage.message }}
                                            </p>
                                            <div v-if="usersFound.length > 0">
                                                <div v-for="userFound in usersFound" :key="userFound.id" class="mx-3 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                                    <div @click="() => {loadMessages(userFound.id)}">
                                                        <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <img :src="userFound.profile_photo_url" :alt="userFound.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                    <div class="flex flex-col">
                                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                            {{ userFound.name }}
                                                                        </span>
                                                                        <span v-if="userFound.chat_notification && userFound.chat_notification == true" class="text-sm font-semibold text-gray-500 dark:text-white ml-2">
                                                                            {{ userFound.last_message }}
                                                                        </span>
                                                                        <span v-else class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            {{ userFound.last_message }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div v-if="userFound.chatNotificationCounter && userFound.chatNotificationCounter > 0" class="flex items-center justify-between">
                                                                <div class="flex items-center mx-2">
                                                                    <span class="rounded-full h-5 w-5 text-sm text-center font-semibold" style="background-color: #FF7247; color: white">{{ userFound.chatNotificationCounter }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="my-3 border">
                                            </div>
                                            <div v-else>
                                                <div class="mx-3 mb-4 hidden" id="notFoundMessage">
                                                    <div class="w-full">
                                                        <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700">
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                                    <div class="flex flex-col">
                                                                        <p class="font-bold text-md text-black dark:text-white ml-2">
                                                                            Time Suitless
                                                                        </p>
                                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            Assistente Virtual
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center">
                                                                <span class="p-2 mt-1 text-sm text-gray-500">Lamentamos... não encontramos ninguém. Digitou certo?</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr class="mt-5 border">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- PARTNERS OUT OF SEARCH CARD -->
                                        <div id="partners">
                                            <p class="w-full mx-3 px-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                                Suas conversas
                                            </p>
                                            <div v-for="user in usersLoaded.data" :key="user.id" class="mx-3 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                                <div @click="() => {loadMessages(user.id)}">
                                                    <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full hover:cursor-pointer hover:bg-gray-200">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center">
                                                                <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        {{ user.name }}
                                                                    </span>
                                                                    <span v-if="user.chat_notification && user.chat_notification == true" class="text-sm font-semibold text-black dark:text-white ml-2">
                                                                        {{ user.last_message }}
                                                                    </span>
                                                                    <span v-else class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ user.last_message }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div v-if="user.chatNotificationCounter && user.chatNotificationCounter > 0" class="flex items-center justify-between">
                                                                <div class="flex items-center mx-2">
                                                                    <span class="rounded-full h-5 w-5 text-sm text-center font-semibold" style="background-color: #FF7247; color: white">{{ user.chatNotificationCounter }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-if="usersLoaded.next_page_url != null" class="mx-2">
                                                <button @click="loadMoreUsers" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <div class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3">
                                            <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center">
                                                        <div class="flex flex-col">
                                                            <div class="ml-2">
                                                                <p class="text-md text-black dark:text-white">
                                                                    Você não tem nenhuma parceria :(
                                                                </p>
                                                                <hr class="my-2">
                                                                <p class="text-sm mt-3 text-gray-400">Entre em <jet-nav-link :href="route('find-partners')" style="color: #FF7247">encontrar parceiros</jet-nav-link>, procure por alguém, envie um pedido de parceria e acelera!</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <!-- Chat box -->
            <div class="mx-3 mt-3 flex flex-col" id="messageBox" style="display: none">
                <div v-if="this.userActive != null" class="w-full">
                    <div class="p-3 bg-white shadow-b-md z-0 rounded-t-2xl shadow-md border-b border-gray-100 w-full">
                        <button @click="exitChat()" class="bg-gray-200 mb-3 p-1 rounded-full flex items-center">
                            <div class="flex inline-flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                            </div>
                        </button>
                        <!-- <button @click="exitChat()" class="font-semibold mb-3 mt-2 ml-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </button> -->
                        <div class="flex items-center justify-between">
                            <jet-nav-link :href="route('get-userPage', this.userActive.name.replaceAll(' ', '_') + '_' + this.userActive.id)" target="_blank">
                                <div class="flex items-center">
                                    <img :src="this.userActive.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                    <div class="flex flex-col">
                                        <jet-nav-link :href="route('get-userPage', this.userActive.name.replaceAll(' ', '_') + '_' + this.userActive.id)" class="font-bold text-md text-black dark:text-white ml-2">
                                            {{ this.userActive.name }}
                                        </jet-nav-link> 
                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                            {{ this.userActive.bio }}
                                        </span>
                                    </div>
                                </div>
                            </jet-nav-link>
                            <div v-if="this.userActive.role != null">
                                <div class="flex items-center">
                                    <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                        {{ this.userActive.role }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="messages w-full shadow-md flex flex-col bg-white overflow-y-auto p-6 overflow-y-auto overflow-hidden">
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
                <div v-if="userActive" class="w-full border-t border-gray-100 bg-white p-3 rounded-b-2xl shadow-md">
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
    </app-layout>
</template>

<script>
    import { defineComponent } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import axios from 'axios'
    import moment from 'moment';
    import store from '../store';

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
            JetApplicationLogo
        },

        props: {
            users: Object,
            auth: Object,
        },

        data() {
            return {
                usersLoaded: this.users,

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
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                }
            },

            orderedByLastMessage: function(){
                return this.usersLoaded.data.sort((a,b) => Date.parse(b.last_message_created_at) - Date.parse(a.last_message_created_at))
            },

            searchUser: function(){
                this.usersFound = []
                var userName = document.getElementById('search_user').value
                userName = userName.trim()
                if(userName == ""){
                    this.searchUserMessage.error = "Você precisa digitar alguma coisa"
                } else {
                    userName = userName.replace(userName[0], userName[0].toUpperCase())
                    const user = this.usersLoaded.data.filter((user) => {
                        if(user.name.includes(userName)) {
                            this.usersFound.push(user)
                        }
                    })

                    if(this.usersFound.length < 1){
                        this.usersFound = []

                        setTimeout(() => {
                            if(document.getElementById('notFoundMessage').classList.contains('hidden')){
                                document.getElementById('notFoundMessage').classList.remove('hidden')
                            }
                        }, 1);
                    }

                    this.searchUserMessage.message = `Resultados contendo: "${userName}"`
                    this.searchUserMessage.error = ""
                    document.getElementById('search_user').value = ""
                }
            },

            loadMoreUsers: function(){
                if(this.usersLoaded.next_page_url !== null){
                    axios.get(this.usersLoaded.next_page_url).then(response => {
                        this.usersLoaded = {
                            ...response.data,
                            data: [...this.usersLoaded.data, ...response.data.data]
                        }

                        axios.get(route('api.getChatNotifications', this.$page.props.user.id)).then(response => {
                            if(response.data.chat_notification != null){
                                this.chat_notification = response.data.chat_notification

                                let counter = 1
                                this.usersLoaded.data.filter((user) => {
                                    this.chat_notification.forEach(notific => {
                                        if(user.id === notific.user_from ){
                                            user.chat_notification = true
                                            user.chatNotificationCounter = counter
                                            user.last_notification = notific.created_at
                                            counter++
                                        }
                                    })
                                    counter = 1
                                })
                            }
                        })

                        this.usersLoaded.data.forEach((user) => {
                            axios.get(route('api.getUserLastMessage', user.id)).then(response => {
                                if(response.data.last_message != null){
                                    if(response.data.last_message.content.length > 30){
                                        response.data.last_message.content = response.data.last_message.content.slice(0, 10) + "..."
                                    }

                                    if(response.data.last_message.user_from == user.id){
                                        user.last_message = response.data.last_message.content
                                    } else {
                                        user.last_message = "Você: " + response.data.last_message.content.slice(0, 10) + "..."
                                    }
                                } else {
                                    user.last_message = `Dê um oi para ${user.name}!`
                                }
                            })                
                        })
                    })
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
                this.user.isWithChatOpen = true

                document.getElementById('partners').style.display = 'none';
                document.getElementById('searchDiv').style.display = 'none';
                document.getElementById('partnersFound').style.display = 'none';
                document.getElementById('messageBox').style.display = '';

                // GET THE OTHER USER
                axios.get(route('api.showUsers', userId)).then(response => {
                    this.userActive = response.data.user;
                })

                // GET THE MESSAGES
                await axios.get(route('api.getMessages', userId)).then(response => {
                    this.messages = response.data.messages;
                })

                // FIND THE OTHER USER_TO INSIDE USER'S ARRAY
                const user = this.usersLoaded.data.filter((user) => {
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
                await axios.post(route('api.storeMessage'), {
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

                        this.usersLoaded.data.filter((user) => {
                            if(user.id == this.userActive.id) {
                                user.last_message = "Você: " + this.message
                            } else if(user.id == this.user.id) {
                                user.last_message = this.message
                            }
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
                    this.user.isWithChatOpen = false;
                    document.getElementById('partners').style.display = '';
                    document.getElementById('searchDiv').style.display = '';
                    document.getElementById('partnersFound').style.display = '';
                    document.getElementById('messageBox').style.display = 'none';
    
                    this.searchUserMessage.message = ""
                    this.searchUserMessage.error = ""
                    this.usersFound = []
                }
            }
        },

        mounted() {
            // if userLogged clicked on "send message" in UserProfile.vue -> generate a specific messageBox, passing the user_name as a parameter
            if(window.location.href.split('=')[1] != this.auth.user.name.split(' ')[0]){
                this.usersLoaded.data.filter((user) => {
                    if(user.name.split(' ')[0] === window.location.href.split('=')[1]){
                        this.loadMessages(user.id)
                    }
                })
            }

            axios.get(route('api.getChatNotifications', this.$page.props.user.id)).then(response => {
                if(response.data.chat_notification != null){
                    this.chat_notification = response.data.chat_notification

                    let counter = 1
                    this.usersLoaded.data.filter((user) => {
                        this.chat_notification.forEach(notific => {
                            if(user.id === notific.user_from ){
                                user.chat_notification = true
                                user.chatNotificationCounter = counter
                                user.last_notification = notific.created_at
                                counter++
                            }
                        })
                        counter = 1
                    })
                }
            })

            this.usersLoaded.data.forEach((user) => {
                axios.get(route('api.getUserLastMessage', user.id)).then(response => {
                    if(response.data.last_message != null){
                        if(response.data.last_message.content.length > 30){
                            response.data.last_message.content = response.data.last_message.content.slice(0, 10) + "..."
                        }

                        if(response.data.last_message.user_from == user.id){
                            user.last_message = response.data.last_message.content
                            user.last_message_created_at = response.data.last_message.created_at
                        } else {
                            user.last_message = "Você: " + response.data.last_message.content
                            user.last_message_created_at = response.data.last_message.created_at
                        }
                        
                        this.orderedByLastMessage()
                    } else {
                        user.last_message = `Dê um oi para ${user.name}!`
                    }
                })                
            })

            Echo.private(`user.${this.user.id}`).listen('.SendMessage', async (e) => {
                if(this.userActive && this.userActive.id === e.message.user_from) {

                    // userActive (userLogged's partner) sending messages to userLogged

                    if(this.user.isWithChatOpen == true){

                        // userActive and userLogged at the same messageBox

                        await this.messages.push(e.message)

                        this.usersLoaded.data.filter((user) => {
                            if(user.id == this.userActive.id) {
                                user.last_message = e.message.content
                                user.last_message.created_at = e.message.created_at
                            } else if(user.id == this.user.id) {
                                user.last_message = e.message.content
                                user.last_message.created_at = e.message.created_at
                            }
                        })

                        this.scrollToBottom()
                    } else {
                        const user = this.usersLoaded.data.filter((user) => {
                            if(user.id === e.message.user_from) {
                                return user;
                            }
                        })

                        if(e.message.content.length > 30){
                            e.message.content = e.message.content.splice(0, 30) + "..."
                        }

                        if(user) {
                            await axios.post(route('api.storeChatNotification'), {
                                'user_from': user[0].id,
                                'user_to': this.user.id,
                                'chat_message': e.message.content
                            }).then(response => {
                                user[0].last_notification = response.data.last_notification
                            });

                            user[0].last_message = e.message.content
                            user[0].last_message_created_at = e.message.created_at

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
                } else if(this.userActive && this.userActive.id === e.message.user_to) {

                    // userLogged sending messages to his/her partner

                    if(this.user.isWithChatOpen == true){

                        // userActive and userLogged at the same messageBox

                        await this.messages.push(e.message)

                        this.usersLoaded.data.filter((user) => {
                            if(user.id == this.userActive.id) {
                                user.last_message = e.message.content
                                user.last_message_created_at = e.message.created_at
                            } else if(user.id == this.user.id) {
                                user.last_message = e.message.content
                                user.last_message_created_at = e.message.created_at
                            }
                        })

                        this.scrollToBottom()
                        this.orderedByLastMessage()
                    } else {
                        const user = this.usersLoaded.data.filter((user) => {
                            if(user.id === e.message.user_from) {
                                user.last_message_created_at = e.message.created_at
                                return user;
                            }
                        })

                        if(e.message.content.length > 30){
                            e.message.content = e.message.content.splice(0, 30) + "..."
                        }

                        if(user) {
                            await axios.post(route('api.storeChatNotification'), {
                                'user_from': user[0].id,
                                'user_to': this.user.id,
                                'chat_message': e.message.content
                            }).then(response => {
                                user[0].last_notification = response.data.last_notification
                            });

                            user[0].last_message = e.message.content
                            user[0].last_message_created_at = e.message.created_at

                            user[0].chat_notification = true
                            if(user[0].chatNotificationCounter){
                                user[0].chatNotificationCounter += 1
                            } else {
                                user[0].chatNotificationCounter = 1
                            }

                            this.chat_notification.push({'user_from': user[0].id})

                        }

                        this.$page.props.user.chat_notifications = true
                        this.orderedByLastMessage()
                    }
                } else {
                    // a defferent partner sending messages to userLogged
                    const user = this.usersLoaded.data.filter((user) => {
                        if(user.id === e.message.user_from) {
                            return user;
                        }
                    })

                    if(e.message.content.length > 30){
                        e.message.content = e.message.content.splice(0, 30) + "..."
                    }

                    if(user) {
                        await axios.post(route('api.storeChatNotification'), {
                            'user_from': user[0].id,
                            'user_to': this.user.id,
                            'chat_message': e.message.content
                        }).then(response => {
                            user[0].last_notification = response.data.last_notification
                        });

                        user[0].last_message = e.message.content
                        user[0].last_message_created_at = e.message.created_at

                        user[0].chat_notification = true
                        if(user[0].chatNotificationCounter){
                            user[0].chatNotificationCounter += 1
                        } else {
                            user[0].chatNotificationCounter = 1
                        }

                        this.chat_notification.push({'user_from': user[0].id})
                    }

                    this.$page.props.user.chat_notifications = true
                    this.orderedByLastMessage()
                }
            })
        },
    })
</script>

<style>
.mainDiv{
    padding-top: 3rem;
    padding-bottom: 3rem;
}

.messages {
    min-height: 300vh;
}

@media screen and (min-height: 650px) {
    .messages {
        min-height: 50vh;
        max-height: 100vh;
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
