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

                                    <div v-if="roomsLoaded.data.length > 0">
                                        <div id="rooms">
                                            <p class="w-full mx-2 px-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                                Seus Canais de Conversa
                                            </p>
                                            <div v-for="room in roomsLoaded.data" :key="room.key" class="mx-2 mb-4">
                                                <div @click="goToRoomPage(room.key)" class="w-full text-md text-black dark:text-white">
                                                    <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full hover:cursor-pointer hover:bg-gray-200">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center">
                                                                <img :src="room.image" :alt="room.title" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        {{ room.title }}
                                                                    </span>
                                                                    <span class="text-sm text-gray-500 ml-2">
                                                                        Fulano: [última mensagem]
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-if="roomsLoaded.next_page_url != null" class="mx-2 mb-4">
                                                <button @click="loadMoreUsers()" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <p class="w-full mt-3 text-center text-gray-400 text-lg">Você ainda não tem nenhuma conversa...</p>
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
            rooms: Object,
            auth: Object,
        },

        data() {
            return {
                roomsLoaded: this.rooms,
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

            newChat(){
                return Inertia.get(route('web.newChatRoom'))
            },

            // loadMoreUsers: function(){
            //     if(this.chattersLoaded.next_page_url !== null){
            //         axios.get(this.chattersLoaded.next_page_url).then(response => {
            //             this.chattersLoaded = {
            //                 ...response.data,
            //                 data: [...this.chattersLoaded.data, ...response.data.data]
            //             }

            //             // axios.get(route('api.getChatNotifications', this.$page.props.user.id)).then(response => {
            //             //     if(response.data.chat_notification != null){
            //             //         this.chat_notification = response.data.chat_notification

            //             //         let counter = 1
            //             //         this.chattersLoaded.data.filter((user) => {
            //             //             this.chat_notification.forEach(notific => {
            //             //                 if(user.id === notific.user_from ){
            //             //                     user.chat_notification = true
            //             //                     user.chatNotificationCounter = counter
            //             //                     user.last_notification = notific.created_at
            //             //                     counter++
            //             //                 }
            //             //             })
            //             //             counter = 1
            //             //         })
            //             //     }
            //             // })
            //         })
            //     }
            // },

            goToRoomPage(roomKey){
                return Inertia.get(route('web.chatRoom', roomKey))
            },
        },

        beforeMount(){
            console.log(this.rooms)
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
