<template>
    <app-layout title="Conversas">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Suas conversas
            </h2>
        </template>

        <div class="mainDiv">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="flex">
                    <!-- List users -->
                    <div class="partners w-8/12 mx-auto bg-white shadow-xl sm:rounded-lg overflow-y-auto" id="partners">
                        <ul>
                            <li 
                                v-for="user in users" :key="user.id"
                                @click="() => {loadMessages(user.id)}"
                                :class="(userActive && userActive.id == user.id) ? 'bg-gray-200 bg-opacity-50' : ''"
                                class="p-6 text-lg text-gray-600 leading-7 font-semibold border-b border-gray-200 overflow-auto hover:bg-gray-200 hover:bg-opacity-50 hover:cursor-pointer">
                                <img class="h-20 mx-auto rounded-full object-cover" :src="user.profile_photo_url">
                                <p class="text-center sm:font-sm overflow-hidden" style="word-wrap: break-word">
                                    {{ user.name }}
                                    <span v-if="user.notification" class="ml-2 w-2 h-2 newMessageAlert rounded-full"></span>
                                </p>
                            </li>
                        </ul>
                    </div>

                    <!-- Message box -->
                    <div class="w-full bg-white shadow-xl sm:rounded-lg flex flex-col justify-between" id="messageBox" style="display: none">
                        <button @click="backToPartners()" class="font-semibold pl-3 pt-3">
                            <p class="float-left bg-gray-200 rounded shadow-lg p-2">Voltar</p>
                        </button>
                        <div class="w-6/12 mx-auto inline-flex flex flex-col">
                            <div v-if="this.userActive != null" class="p-2 w-full border-b-2">
                                <p class="text-center"><img class="h-10 mx-auto rounded-full object-cover" :src="this.userActive.profile_photo_url">{{ this.userActive.name }}</p>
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
                            <form v-on:submit.prevent="sendMessage">
                                <div class="flex rounded-md overflow-hidden border border-gray-100">
                                    <input v-model="message" type="text" class="flex-1 px-4 py-2 text-sm border-gray-300 focus:outline-none">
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
                messages: [],
                userActive: null,
                message: '',
                notification: false,
                searchPartner: false,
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

            scrollToBottom: function() {
                if(this.messages.length) {
                    document.querySelectorAll('.message:last-child')[0].scrollIntoView();
                }
            },

            backToPartners: function(){
                document.getElementById('partners').style.display = '';
                document.getElementById('messageBox').style.display = 'none';
            },

            loadMessages: async function(userId) {
                document.getElementById('partners').style.display = 'none';
                document.getElementById('messageBox').style.display = '';

                axios.get(`api/users/${userId}`).then(response => {
                    this.userActive = response.data.user;
                })

                await axios.get(`api/messages/${userId}`).then(response => {
                    this.messages = response.data.messages;
                })

                const user = this.users.filter((user) => {
                    if(user.id === userId) {
                        return user;
                    }
                })

                if(user) {
                    user[0].notification = false
                }

                this.scrollToBottom();
            },
            
            sendMessage: async function() {
                await axios.post('api/messages/store', {
                    'content': this.message,
                    'user_to': this.userActive.id,
                }).then(response => {
                    this.messages.push({
                        'user_from': this.user.id,
                        'user_to': this.userActive.id,
                        'content': this.message,
                        'created_at': new Date().toISOString(),
                        'updated_at': new Date().toISOString(),
                    })

                    this.message = '';
                });

                await axios.post('api/notification/store', {
                    'user_to': this.userActive.id,
                    'content': `${this.user.name} enviou uma mensagem para você`,
                });

                this.scrollToBottom();
            },
        },

        mounted() {
            axios.get('api/users').then(response => {
                this.users = response.data.users;
            })

            Echo.private(`user.${this.user.id}`).listen('.SendMessage', async (e) => {
                if(this.userActive && this.userActive.id === e.message.user_from) {
                    await this.messages.push(e.message)
                    this.scrollToBottom()
                } else {
                    const user = this.users.filter((user) => {
                        if(user.id === e.message.user_from) {
                            return user;
                        }
                    })
                    if(user) {
                        user[0].notification = true
                    }
                }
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
        margin-top: 3rem;
        margin-bottom: 3rem;
    }
}

.newMessageAlert {
    background: #ff7247;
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
