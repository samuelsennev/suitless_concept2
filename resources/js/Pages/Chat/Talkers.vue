<template>
    <app-layout title="Conversas">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:space-y-4">
                        <div class="px-1 mt-20 md:pt-0 md:pr-0 md:pt-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <div class="grid grid-cols-1">
                                    <div v-if="chattersLoaded.data.length > 0">
                                        <div id="searchDiv">
                                            <div class="mx-3 pt-3 mb-3">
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
                                        class="mx-3 mt-4 mb-3 p-2 bg-red-500 rounded-2xl flex items-center text-white text-sm font-bold relative" 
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
                                        <div id="partnersFound">
                                            <p v-if="searchUserMessage.message" class="w-full mx-2 px-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                                {{ searchUserMessage.message }}
                                            </p>
                                            <div v-if="usersFound.length > 0">
                                                <div v-for="userFound in usersFound" :key="userFound.id" class="mx-3 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                                    <div @click="goToChatBox(user.name.replaceAll(' ', '_') + '_' + user.id)" class="w-full text-md text-black dark:text-white">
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
                                                <hr class="mx-3 my-3 border">
                                            </div>
                                            <div v-else>
                                                <div class="mx-3 mb-4 hidden" id="notFoundMessage">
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
                                            <p class="w-full mx-3 px-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                                Suas conversas
                                            </p>
                                            <div v-for="chatter in chattersLoaded.data" :key="chatter.id" class="mx-3 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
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
                                            <div v-if="chattersLoaded.next_page_url != null" class="mx-2">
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
        </div>
    </app-layout>
</template>

<script>
    import { defineComponent } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import JetNavLink from '@/Jetstream/Button.vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import moment from 'moment';
    import store from '../../store';
    import { Inertia } from '@inertiajs/inertia'
    import SuitlessMessageCard from '../../Components/SuitlessMessageCard.vue'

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

            searchUser: function(){
                // this.usersFound = []
                // var userName = document.getElementById('search_user').value
                // userName = userName.trim()
                // if(userName == ""){
                //     this.searchUserMessage.error = "Você precisa digitar alguma coisa"
                // } else {
                //     userName = userName.replace(userName[0], userName[0].toUpperCase())
                //     const user = this.chattersLoaded.data.filter((user) => {
                //         if(user.name.includes(userName)) {
                //             this.usersFound.push(user)
                //         }
                //     })

                //     if(this.usersFound.length < 1){
                //         this.usersFound = []

                //         setTimeout(() => {
                //             if(document.getElementById('notFoundMessage').classList.contains('hidden')){
                //                 document.getElementById('notFoundMessage').classList.remove('hidden')
                //             }
                //         }, 1);
                //     }

                //     this.searchUserMessage.message = `Resultados contendo: "${userName}"`
                //     this.searchUserMessage.error = ""
                //     document.getElementById('search_user').value = ""
                // }
            },

            loadMoreUsers: function(){
                // if(this.chattersLoaded.next_page_url !== null){
                //     axios.get(this.chattersLoaded.next_page_url).then(response => {
                //         this.chattersLoaded = {
                //             ...response.data,
                //             data: [...this.chattersLoaded.data, ...response.data.data]
                //         }

                //         axios.get(route('api.getChatNotifications', this.$page.props.user.id)).then(response => {
                //             if(response.data.chat_notification != null){
                //                 this.chat_notification = response.data.chat_notification

                //                 let counter = 1
                //                 this.chattersLoaded.data.filter((user) => {
                //                     this.chat_notification.forEach(notific => {
                //                         if(user.id === notific.user_from ){
                //                             user.chat_notification = true
                //                             user.chatNotificationCounter = counter
                //                             user.last_notification = notific.created_at
                //                             counter++
                //                         }
                //                     })
                //                     counter = 1
                //                 })
                //             }
                //         })

                //         this.chattersLoaded.data.forEach((user) => {
                //             axios.get(route('api.getUserLastMessage', user.id)).then(response => {
                //                 if(response.data.last_message != null){
                //                     if(response.data.last_message.content.length > 30){
                //                         response.data.last_message.content = response.data.last_message.content.slice(0, 10) + "..."
                //                     }

                //                     if(response.data.last_message.user_from == user.id){
                //                         user.last_message = response.data.last_message.content
                //                     } else {
                //                         user.last_message = "Você: " + response.data.last_message.content.slice(0, 10) + "..."
                //                     }
                //                 } else {
                //                     user.last_message = `Dê um oi para ${user.name}!`
                //                 }
                //             })                
                //         })
                //     })
                // }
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
