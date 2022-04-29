<template>
    <app-layout title="Novo Canal">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:space-y-4">
                        <div class="mx-4 mt-20 md:pt-0 md:pr-0 md:pt-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <div class="grid grid-cols-1">
                                    <p class="w-full text-center text-gray-500 font-semibold text-xl mt-4" id="main_title">Novo Canal</p>

                                    <div class="w-full bg-white rounded-2xl shadow-md p-4 mt-2 mb-4" id="new_chat_room">
                                        <div class="flex items-center">
                                            <img src="../../../../public/images/default_no_gender.jpg" alt="users" 
                                                class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                            <div class="ml-2 w-full">
                                                <input type="text" placeholder="Título do canal" 
                                                    class="text-sm font-semibold 
                                                    rounded-2xl h-12 p-2 w-full border-transparent 
                                                    focus:border-transparent focus:ring-0 bg-gray-200">
                                            </div>
                                        </div>
                                        <div class="flex flex-col mt-3">
                                            <textarea 
                                                class="new_chat_description w-full 
                                                h-auto resize-none font-semibold text-sm 
                                                outline-none text-gray-500 mt-1 
                                                p-2 bg-gray-200 rounded-2xl border-transparent 
                                                focus:border-transparent focus:ring-0 
                                                overflow-y-hidden" 
                                                id="description"
                                                v-model="newChatRoomForm.room_description"
                                                @input="resize($event)"
                                                name="description"></textarea>
                                        </div>

                                        <!-- <hr class="my-4"> -->

                                        <p class="mt-4 w-full text-gray-500">Participantes:</p>
                                        <div class="grid grid-cols-1">
                                            <div v-for="user in newChatRoomForm.room_participants" :key="user.id" class="mx-2 mt-2 p-3 bg-gray-100 rounded-2xl">
                                                <div class="w-full flex items-center justify-between">
                                                    <div class="flex items-center">
                                                        <img :src="user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                        <span v-if="isUserOnline(user)" class="w-4 h-4 rounded-full bg-green-400 absolute z-10 ml-8 mt-9 border-2 border-white"></span>
                                                        <div class="flex flex-col">
                                                            <span class="text-base font-semibold ml-2">
                                                                {{ user.name }}
                                                            </span> 
                                                            <span class="text-sm text-gray-500 ml-2">
                                                                {{ user.bio }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div v-if="user.role != null">
                                                        <div class="flex items-center">
                                                            <span class="bg-white text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                {{ user.role }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mx-2">
                                            <button @click="showUsers()" class="w-full mt-4 p-2 hover:bg-gray-200 rounded-2xl">
                                                <p>Selecionar</p>
                                            </button>
                                        </div>

                                        <div 
                                            v-if="
                                                (newChatRoomForm.room_title != null || newChatRoomForm.room_title.trim() != '') 
                                                && 
                                                (newChatRoomForm.room_description != null || newChatRoomForm.room_description.trim() != '')
                                                &&
                                                newChatRoomForm.room_participants.length > 0
                                            ">
                                            <hr class="my-3">
                                            <button @click="storeRoom()" class="w-full p-2 bg-indigo-500 rounded-xl text-white hover:bg-indigo-400">Criar Canal</button>
                                        </div>
                                    </div>

                                    <!-- Select Chat Room Participants -->
                                    <div class="w-full bg-white rounded-2xl shadow-md p-4 mt-2 mb-4 hidden" id="new_chat_room_participants">
                                        <div class="w-full flex items-center justify-start mb-4">
                                            <button @click="back()" class="bg-gray-200 p-1 rounded-full">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 text-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- <form class="p-2 text-md" v-on:submit.prevent="searchUser">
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
                                        </form> -->

                                        <div v-for="user in usersLoaded.data" :key="user.id" @click="addUser(user)">
                                            <div :class="newChatRoomForm.room_participants.indexOf(user) > - 1 ? 
                                                'bg-indigo-200 hover:bg-indigo-100' 
                                                : 'bg-gray-100 hover:bg-gray-200'"
                                                class="flex items-center p-2 rounded-2xl shadow-xs mb-3 hover:cursor-pointer">
                                                <div class="w-full flex items-center justify-between">
                                                    <div class="flex items-center">
                                                        <img :src="user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                        <span v-if="isUserOnline(user)" class="w-4 h-4 rounded-full bg-green-400 absolute z-10 ml-8 mt-9 border-2 border-white"></span>
                                                        <div class="flex flex-col">
                                                            <span class="text-base font-semibold ml-2">
                                                                {{ user.name }}
                                                            </span> 
                                                            <span class="text-sm text-gray-500 ml-2">
                                                                {{ user.bio }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div v-if="user.role != null">
                                                        <div class="flex items-center">
                                                            <span class="bg-white text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                {{ user.role }}
                                                            </span>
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
    import moment from 'moment'
    import SuitlessMessageCard from '@/Components/SuitlessMessageCard.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
            JetApplicationLogo,
            SuitlessMessageCard
        },

        props: {
            users: Object
        },

        data() {
            return {
                usersLoaded: this.users,

                newChatRoomForm: this.$inertia.form({
                    room_title: '',
                    room_description: 'Descrição do Canal',
                    room_participants: []
                }),
            }
        },
        
        methods: {
            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                }
            },

            resize(e){
                e.target.style.height = 'auto'
                e.target.style.height = `${e.target.scrollHeight}px`
            },

            showUsers(){
                var new_chat_room_div = document.getElementById('new_chat_room')
                var main_title = document.getElementById('main_title')
                var new_chat_room_participants_div = document.getElementById('new_chat_room_participants')

                new_chat_room_div.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                main_title.textContent = 'Escolha quem participará desse canal'
                setTimeout(() => {
                    new_chat_room_div.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                    new_chat_room_div.classList.add('hidden')

                    new_chat_room_participants_div.classList.remove('hidden')
                }, 300)
            },

            back(){
                var new_chat_room_div = document.getElementById('new_chat_room')
                var main_title = document.getElementById('main_title')
                var new_chat_room_participants_div = document.getElementById('new_chat_room_participants')

                new_chat_room_participants_div.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

                main_title.textContent = 'Novo Canal'
                setTimeout(() => {
                    new_chat_room_participants_div.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
                    new_chat_room_participants_div.classList.add('hidden')

                    new_chat_room_div.classList.remove('hidden')
                }, 300)
            },

            isUserOnline(user){
                var now = new Date().getTime()
                var last_seen = new Date(user.last_seen).getTime()

                return now - last_seen <= (7 * 60) * 1000  ? true : false
            },

            addUser(user){
                var index = this.newChatRoomForm.room_participants.indexOf(user)
                
                if(index > - 1){
                    this.newChatRoomForm.room_participants.splice(index, 1)

                    console.log(this.newChatRoomForm.room_participants)
                    return
                }

                console.log(this.newChatRoomForm.room_participants)
                return this.newChatRoomForm.room_participants.push(user)
            },

            removeUser(user){
                var index = this.newChatRoomForm.room_participants.indexOf(user)
                
                if(index > - 1){
                    this.newChatRoomForm.room_participants.splice(index, 1)

                    console.log(this.newChatRoomForm.room_participants)
                    return
                }

                this.errorMessage = 'Esse usuário não existe...'
            }
        },
    })
</script>

<style>
    .new_chat_description{
        box-sizing: border-box;
    }
</style>