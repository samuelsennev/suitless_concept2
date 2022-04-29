<template>
    <app-layout title="Conversas">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:space-y-4">
                        <div class="mx-2 mt-20 md:pt-0 md:pr-0 md:pt-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <div class="grid grid-cols-1">
                                    <!-- New Chat -->
                                    <div class="w-full flex items-center justify-end mt-3">
                                        <button @click="newChat()" class="mx-2 bg-white hover:bg-gray-200 p-2 px-3 rounded-full shadow-md">
                                            <div class="w-full flex items-center justify-between text-gray-500 font-semibold">
                                                Criar canal de conversa
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </div>
                                        </button>
                                    </div>

                                    <div v-if="chattersLoaded.data.length > 0">
                                        <div id="searchDiv">
                                            <div class="mx-2 pt-3 mb-3">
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

                                        <div v-if="$page.props.flash.message" 
                                        class="mx-2 mt-4 mb-3 p-2 bg-red-500 rounded-2xl flex items-center text-white text-sm font-bold relative" 
                                        id="user_not_found_alert"
                                        role="alert">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>

                                            <p>{{ $page.props.flash.message }}</p>

                                            <button @click="closeAlert()" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                    <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- PARTNERS FOUND CARD -->
                                        <div id="partnersFound mt-2">
                                            <div v-if="chattersFound.length > 0">
                                                <div class="w-full flex items-center justify-between">
                                                    <p v-if="searchUserMessage.message" class="w-full mx-2 px-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                                        {{ searchUserMessage.message }}
                                                    </p>
                                                    <button @click="resetSearch()" class="text-red-400 mx-2 px-2 mb-1 font-semibold text-base">Limpar</button>
                                                </div>
                                                <div v-for="chatterFound in chattersFound" :key="chatterFound.id" class="mx-2 mb-4">
                                                    <div @click="goToChatBox(chatterFound.name.replaceAll(' ', '_') + '_' + chatterFound.id)" class="w-full text-md text-black dark:text-white">
                                                        <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <img :src="chatterFound.profile_photo_url" :alt="chatterFound.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                    <div class="flex flex-col">
                                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                            {{ chatterFound.name }}
                                                                        </span>
                                                                        <span v-if="chatterFound.chat_notification && chatterFound.chat_notification == true" class="text-sm font-semibold text-gray-500 dark:text-white ml-2">
                                                                            {{ chatterFound.last_message }}
                                                                        </span>
                                                                        <span v-else class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            {{ chatterFound.last_message_sent_from == $page.props.user.id ? `Você: ${chatterFound.last_message}` : chatterFound.last_message }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div v-if="chatterFound.chatNotificationCounter && chatterFound.chatNotificationCounter > 0" class="flex items-center justify-between">
                                                                <div class="flex items-center mx-2">
                                                                    <span class="rounded-full h-5 w-5 text-sm text-center font-semibold" style="background-color: #FF7247; color: white">{{ userFound.chatNotificationCounter }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr class="mx-2 my-3 border">
                                            </div>
                                            <div v-else>
                                                <div class="mx-2 mb-4 hidden" id="notFoundMessage">
                                                    <div class="w-full">
                                                        <suitless-message-card 
                                                            :message="'Lamentamos... não encontramos ninguém. Digitou certo?'"></suitless-message-card>
                                                    </div>
                                                    <hr class="mt-5 border">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- PARTNERS OUT OF SEARCH CARD -->
                                        <div id="partners">
                                            <p class="w-full mx-2 px-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                                Suas conversas
                                            </p>
                                            <div v-for="chatter in chattersLoaded.data" :key="chatter.id" class="mx-2 mb-4">
                                                <div @click="goToChatBox(chatter.name.replaceAll(' ', '_') + '_' + chatter.id)" class="w-full text-md text-black dark:text-white">
                                                    <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full hover:cursor-pointer hover:bg-gray-200">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center">
                                                                <img :src="chatter.profile_photo_url" :alt="chatter.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        {{ chatter.name }}
                                                                    </span>
                                                                    <span v-if="chatter.chat_notification && chatter.chat_notification == true" class="text-sm font-semibold text-black dark:text-white ml-2">
                                                                        {{ chatter.last_message }}
                                                                    </span>
                                                                    <span v-else class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ chatter.last_message_sent_from == $page.props.user.id ? `Você: ${chatter.last_message}` : chatter.last_message }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div v-if="chatter.chatNotificationCounter && chatter.chatNotificationCounter > 0" class="flex items-center justify-between">
                                                                <div class="flex items-center mx-2">
                                                                    <span class="rounded-full h-5 w-5 text-sm text-center font-semibold" style="background-color: #FF7247; color: white">{{ chatter.chatNotificationCounter }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-if="chattersLoaded.next_page_url != null" class="mx-2 mb-4">
                                                <button @click="loadMoreUsers()" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <!-- New Chat -->
                                        <div class="w-full flex justify-end mb-1">
                                            <button class="mx-2 bg-white hover:bg-indigo-200 p-1 rounded-full border-2 border-indigo-300 shadow-md">
                                                <div class="w-full flex items-center text-indigo-400 font-semibold">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </div>
                                            </button>
                                        </div>
                                        <p class="w-full text-center text-gray-400 text-lg">Você ainda não tem nenhuma conversa...</p>
                                    </div>
                                </div>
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
    import JetNavLink from '@/Jetstream/Button.vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import moment from 'moment';
    import store from '@/store';
    import { Inertia } from '@inertiajs/inertia'
    import SuitlessMessageCard from '@/Components/SuitlessMessageCard.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
            JetApplicationLogo,
            SuitlessMessageCard
        },

   
        props: {
            chatters: Object,
            auth: Object,
        },

        data() {
            return {
                chattersLoaded: this.chatters,

                // noneUserMessage: "",
                
                error: {
                    message: ""
                },

                searchUserMessage: {
                    message: "",
                    error: "",
                },

                chattersFound: []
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

            searchUser: function(){
                this.chattersFound = []
                var userName = document.getElementById('search_user').value
                userName = userName.trim()
                if(userName == ""){
                    this.searchUserMessage.error = "Você precisa digitar alguma coisa"
                } else {
                    userName = userName.replace(userName[0], userName[0].toUpperCase())
                    
                    this.chattersLoaded.data.filter((chatter) => {
                        if(chatter.name.includes(userName)) {
                            console.log(chatter)
                            this.chattersFound.push(chatter)
                        }
                    })

                    if(this.chattersFound.length < 1){
                        this.chattersFound = []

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

            resetSearch(){
                return this.chattersFound = []
            },

            newChat(){
                return Inertia.get(route('web.newChatRoom'))
            },

            loadMoreUsers: function(){
                if(this.chattersLoaded.next_page_url !== null){
                    axios.get(this.chattersLoaded.next_page_url).then(response => {
                        this.chattersLoaded = {
                            ...response.data,
                            data: [...this.chattersLoaded.data, ...response.data.data]
                        }

                        // axios.get(route('api.getChatNotifications', this.$page.props.user.id)).then(response => {
                        //     if(response.data.chat_notification != null){
                        //         this.chat_notification = response.data.chat_notification

                        //         let counter = 1
                        //         this.chattersLoaded.data.filter((user) => {
                        //             this.chat_notification.forEach(notific => {
                        //                 if(user.id === notific.user_from ){
                        //                     user.chat_notification = true
                        //                     user.chatNotificationCounter = counter
                        //                     user.last_notification = notific.created_at
                        //                     counter++
                        //                 }
                        //             })
                        //             counter = 1
                        //         })
                        //     }
                        // })
                    })
                }
            },

            goToChatBox(userName){
                Inertia.get(route('chatTalkBox', userName))
            },

            closeAlert(){
                // document.getElementById('user_not_found_alert').classList.value += " transform -translate-y-full transition duration-300"
                
                // setTimeout(() => {
                //     this.$page.props.flash.message = null
                // }, 150);

            },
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
