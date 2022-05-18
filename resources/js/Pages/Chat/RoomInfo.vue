<template>
    <app-layout :title="roomFound.title">
        <div class="max-w-2xl min-h-screen mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="min-h-screen pt-14 md:pt-14 lg:pt-14 w-full pl-0 md:p-4 md:space-y-4">
                        <!-- Room Info -->
                        <div class="mt-20 pt-1 md:pt-4 lg:pt-4 mx-5 my-3">
                            <div v-if="this.roomFound" class="w-full">
                                <div v-if="deleteRoomError" class="w-full mb-3 p-3 bg-red-500 rounded-2xl shadow-md flex items-center justify-between" id="error_message_alert">
                                    <p class="w-full text-white font-semibold">{{ deleteRoomError }}</p>
                                    <button @click="closeErrorAlert()">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </div>
                                <div v-else-if="leaveRoomError" class="w-full mb-3 p-3 bg-red-500 rounded-2xl shadow-md flex items-center justify-between" id="error_message_alert">
                                    <p class="w-full text-white font-semibold">{{ leaveRoomError }}</p>
                                    <button @click="closeErrorAlert()">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </div>
                                <div class="p-3 mb-3 bg-white shadow-md rounded-2xl w-full" id="room_info_card">
                                    <div class="w-full flex items-center justify-between" id="interactions">
                                        <button @click="back()" class="bg-gray-200 mb-3 p-2 rounded-full flex items-center">
                                            <div class="flex inline-flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                                </svg>
                                            </div>
                                        </button>

                                        <div v-if="user.id == roomFound.user_host && roomFound.destroyed != 1" class="flex items-center justify-end">
                                            <button @click="showUpdateForm()" class="bg-gray-200 mb-3 mr-2 p-2 hover:bg-gray-300 rounded-full flex items-center">
                                                <div class="flex inline-flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                    </svg>
                                                </div>
                                            </button>
                                            <button 
                                                @click="showDestroyRoomMessage()" 
                                                class="bg-red-500 mb-3 p-2 hover:bg-red-600 rounded-full flex items-center">
                                                <div class="flex inline-flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </div>
                                            </button>
                                        </div>
                                        <div v-else class="flex items-center justify-end">
                                            <button 
                                                @click="showLeaveRoomMessage()" 
                                                class="bg-red-500 mb-3 p-2 hover:bg-red-600 rounded-full flex items-center">
                                                <div class="flex inline-flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                    </svg>
                                                </div>
                                            </button>
                                        </div>
                                    </div>

                                    <div v-if="destroy_room_confirmation" class="w-full flex items-center justify-between mb-3" id="destroy_room_message">
                                        <div class="w-full bg-gray-100 rounded-2xl p-2">
                                            <p class="p-2 mb-1 font-semibold text-gray-600">Ao excluir esse canal, as mensagens e notificações ficarão bloqueadas e serão excluídas assim que todos os participantes apagarem o canal também ou forem excluídos.</p>
                                            <p class="p-2 mb-1 font-semibold text-gray-600">Tem certeza que gostaria de apagar esse canal?</p>
                                            <div class="w-full mb-2 flex items-center justify-between">
                                                <button @click="closeDestroyRoomMessage()" class="w-full rounded-2xl bg-gray-200 hover:bg-gray-300 text-gray-500 hover:text-black transition p-2 mx-2 flex justify-end">
                                                    <p class="w-full text-center font-semibold">Cancelar</p>
                                                </button>
                                                <div class="border-l border-gray-200 mx-auto"></div>
                                                <button @click="destroyRoom()" class="w-full rounded-2xl bg-red-400 text-white hover:bg-red-500 hover:text-white transition p-2 mx-2 flex justify-end">
                                                    <p class="w-full text-center font-semibold">Sim!</p>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else-if="leave_room_confirmation" class="w-full flex items-center justify-between mb-3" id="destroy_room_message">
                                        <div class="w-full bg-gray-100 rounded-2xl p-2">
                                            <p class="p-2 mb-1 font-semibold text-gray-600">Ao deixar esse canal, você não terá mais acesso à ele. Não poderá mais enviar mensagens e nem receber notificações...</p>
                                            <p class="p-2 mb-1 font-semibold text-gray-600">Tem certeza que gostaria de sair?</p>
                                            <div class="w-full mb-2 flex items-center justify-between">
                                                <button @click="closeLeaveRoomMessage()" class="w-full rounded-2xl bg-gray-200 hover:bg-gray-300 text-gray-500 hover:text-black transition p-2 mx-2 flex justify-end">
                                                    <p class="w-full text-center font-semibold">Cancelar</p>
                                                </button>
                                                <div class="border-l border-gray-200 mx-auto"></div>
                                                <button @click="leaveRoomForever()" class="w-full rounded-2xl bg-red-400 text-white hover:bg-red-500 hover:text-white transition p-2 mx-2 flex justify-end">
                                                    <p class="w-full text-center font-semibold">Sim!</p>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="w-full mb-1" style="word-wrap: break-word" id="room_main_info">
                                        <img :src="roomFound.profile_photo_url" class="w-20 h-20 rounded-full mx-auto">
                                        <p class="w-full text-center text-lg font-bold mt-2">{{ roomFound.title }}</p>
                                        <p v-if="roomFound.destroyed != 0" class="text-center font-bold text-red-500 my-2">(Excluído)</p>
                                        <p class="w-full text-center text-gray-500 my-2">{{ roomFound.description }}</p>
                                        <p class="w-full text-center text-gray-500">Criado por: <strong>{{ roomFound.host.name }}</strong></p>
                                    </div>
                                </div>

                                <div v-if="show_update_room_form && user.id == roomFound.host.id" class="p-3 mb-3 bg-white shadow-md rounded-2xl w-full" id="update_room_card">
                                    <div class="flex items-center justify-end">
                                        <button @click="closeUpdateForm()" 
                                            class="bg-gray-200 mb-3 p-2 hover:bg-gray-300 rounded-full flex items-center">
                                            <div class="flex inline-flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </div>
                                        </button>
                                    </div>

                                    <!-- Room Update Form -->
                                    <form v-on:submit.prevent="updateRoom()" class="mx-2 mb-1" style="word-wrap: break-word" id="update_room_form">

                                        <div v-if="updateRoomForm.errors.length > 0">
                                            <div id="update_room_error_alert" class="mt-1 mb-3 rounded-2xl shadow-lg container bg-red-500 text-white text-sm font-bold p-2 relative" role="alert">
                                                <div class="flex items-center justify-between">
                                                    <p class="px-1 text-lg">Ops...</p>
                                                    <button @click="closeUpdateRoomErrorAlert()" class="w-full px-1">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-6 w-6 text-white float-right" viewBox="0 0 1792 1792">
                                                            <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </div>
                                                <p v-for="error in updateRoomForm.errors" :key="error" class="px-2 mt-2"> - {{ error[0] }}</p>
                                            </div>
                                        </div>

                                        <img :src="roomFound.profile_photo_url" class="w-20 h-20 rounded-full mx-auto mb-3">
                                        <div class="w-full" id="chat_room_title">
                                            <input 
                                                id="new_room_title"
                                                name="new_room_title"
                                                type="text" 
                                                placeholder="Título do canal" 
                                                v-model="updateRoomForm.room_title"
                                                class="text-sm font-semibold 
                                                rounded-2xl h-12 p-2 w-full border-transparent 
                                                focus:border-transparent focus:ring-0 bg-gray-200">
                                            <p class="w-full px-2 text-right mt-1 text-gray-500 font-bold text-xs" id="title_character_counter">*Máximo: 25 caracteres</p>
                                        </div>
                                        <div class="w-full mt-1">
                                            <textarea 
                                                class="chat_room_description w-full 
                                                resize-none font-semibold text-sm 
                                                outline-none text-gray-500 mt-1
                                                bg-gray-200 rounded-2xl border-transparent 
                                                focus:border-transparent focus:ring-0 
                                                overflow-y-hidden" 
                                                id="new_room_description"
                                                name="new_room_description"
                                                placeholder="Descrição do Canal"
                                                v-model="updateRoomForm.room_description"
                                                @input="resize($event)"></textarea>
                                            <p class="w-full px-2 text-right text-gray-500 font-bold text-xs" id="description_character_counter">*Máximo: 100 caracteres</p>
                                        </div>

                                        <div v-if="show_update_button">
                                            <hr class="my-3">
                                            <button type="submit" class="w-full p-2 bg-indigo-500 rounded-xl text-white hover:bg-indigo-400">Atualizar Canal</button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Room participants -->
                                <div class="w-full" id="room_participants">
                                    <div class="w-full flex items-center">
                                        <p class="w-full text-gray-500 text-lg font-semibold">Participantes</p>
                                        <button v-if="user.id == roomFound.host.id" @click="showAddUsersToChannel()" class="p-2 hover:bg-gray-300 rounded-full">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 font-light text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-1 mt-1">
                                        <div v-for="participant in roomFound.allowed_users" :key="participant.id"
                                        class="mb-2 bg-white p-3 rounded-2xl shadow-md">
                                            <div class="w-full flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <img :src="participant.profile_photo_url" :alt="participant.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                    <span v-if="isUserOnline(participant.last_seen)" class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                                                    <div class="flex flex-col">
                                                        <jet-nav-link 
                                                        :href="route('get-userPage', participant.name.replaceAll(' ', '_') + '_' + participant.id)" 
                                                        class="font-bold text-base text-black dark:text-white ml-2 hover:underline">
                                                            {{ participant.name }}
                                                        </jet-nav-link>
                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ participant.role }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div v-if="roomFound.host.id == $page.props.user.id && roomFound.destroyed != 1" class="flex items-center">
                                                    <div v-if="participant.id == roomFound.host.id" class="flex items-center">
                                                        <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                            Admin
                                                        </span>
                                                    </div>
                                                    <button v-else @click="removeParticipant(participant)" class="bg-red-400 hover:bg-red-500 p-2 rounded-2xl shadow-md mx-2">
                                                        <p class="text-white font-bold">Remover</p>
                                                    </button>
                                                </div>
                                                <div v-else>
                                                    <div v-if="participant.id == roomFound.host.id" class="flex items-center">
                                                        <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                            Admin
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="show_add_users_card" class="w-full" id="add_user_to_room">
                                    <div class="w-full flex items-center">
                                        <p class="w-full text-gray-500 text-lg font-semibold">Adicionar novos participantes</p>
                                        <button @click="closeAddUserToChannel()" class="p-2 hover:bg-gray-300 rounded-full">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-1">
                                        <search-form :content_type="1" :isInChatRoom="true" :roomParticipants="roomParticipants"></search-form>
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
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import axios from 'axios'
    import moment from 'moment';
    import store from '@/store';
    import { Inertia } from '@inertiajs/inertia'
    import SearchForm from '@/Components/SearchForm.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
            JetApplicationLogo,
            SearchForm
        },

        props: {
            roomFound: Object,
        },

        computed: {
            user() {
                return store.state.user;
            }
        },

        data(){
            return {
                roomParticipants: this.roomFound.allowed_users,
                users_in_this_channel: [],

                updateRoomForm: this.$inertia.form({
                    method: '_PUT',
                    room_title: this.roomFound.title,
                    room_description: this.roomFound.description,
                    errors: {}
                }),

                show_update_button: false,
                show_update_room_form: false,
                show_add_users_card: false,

                destroy_room_confirmation: false,
                deleteRoomError: null,

                leave_room_confirmation: false,
                leaveRoomError: null
            }
        },
        
        methods: {
            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                }
            },

            errorFormat: function(errors){
                var error = []

                for (const message in errors) {
                    error.push(Object.values(errors[message]))
                }

                return error
            },

            back: function(){
                return Inertia.get(route('web.chatRoom', this.roomFound.key))
            },

            isUserOnline(userLastSeen){
                var now = new Date().getTime()
                var last_seen = new Date(userLastSeen).getTime()

                return now - last_seen <= (7 * 60) * 1000 ? true : false
            },

            // Update Room Section
            showUpdateForm(){
                var room_main_info_div = document.getElementById('room_info_card')

                room_main_info_div.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    room_main_info_div.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                    room_main_info_div.classList.add('hidden')

                    this.show_update_room_form = true

                    setTimeout(() => {
                        // Form Listener
                        var title_text_counter = document.getElementById('title_character_counter')
                        var description_text_counter = document.getElementById('description_character_counter')
    
                        document.getElementById('update_room_form').addEventListener('input', (e) => {
                            var title_counter = document.getElementById('new_room_title').value.length
                            var description_counter = document.getElementById('new_room_description').value.length
    
                            if(e.target.getAttribute('id') == 'new_room_title'){
                                title_text_counter.textContent = `${title_counter}`
    
                                if(title_counter > 25){
                                    if(title_text_counter.classList.contains('text-gray-500')){
                                        title_text_counter.classList.replace('text-gray-500', 'text-red-400')
                                    }
                                } else if(title_counter <= 25 && title_counter > 0) {
                                    if(title_text_counter.classList.contains('text-red-400')){
                                        title_text_counter.classList.replace('text-red-400', 'text-gray-500')
                                    }
                                } else {
                                    if(title_text_counter.classList.contains('text-red-400')){
                                        title_text_counter.classList.replace('text-red-400', 'text-gray-500')
                                    }
    
                                    title_text_counter.textContent = '*Máximo: 25 caracteres.'
                                }
                            }
    
                            if(e.target.getAttribute('id') == 'new_room_description'){
                                description_text_counter.textContent = `${description_counter}`
    
                                if(description_counter > 25){
                                    if(description_text_counter.classList.contains('text-gray-500')){
                                        description_text_counter.classList.replace('text-gray-500', 'text-red-400')
                                    }
                                } else if(description_counter <= 25 && description_counter > 0) {
                                    if(description_text_counter.classList.contains('text-red-400')){
                                        description_text_counter.classList.replace('text-red-400', 'text-gray-500')
                                    }
                                } else {
                                    if(description_text_counter.classList.contains('text-red-400')){
                                        description_text_counter.classList.replace('text-red-400', 'text-gray-500')
                                    }
                                    description_text_counter.textContent = '*Máximo: 100 caracteres.'
                                }
                            }
    
                            if(
                                (title_counter > 0 && title_counter <= 25 && document.getElementById('new_room_title').value != this.roomFound.title) 
                                ||
                                (description_counter > 0 && description_counter <= 100 && document.getElementById('new_room_description').value != this.roomFound.description)
                            ){
                                this.show_update_button = true
                            } else {
                                this.show_update_button = false
                            }
                        })
                    }, 301)
                }, 300)
            },

            closeUpdateForm(){
                var update_room_card = document.getElementById('update_room_card')
                var room_main_info_div = document.getElementById('room_info_card')

                update_room_card.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {                    
                    update_room_card.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
                    room_main_info_div.classList.remove('hidden')

                    this.show_update_room_form = false
                }, 300)

                this.updateRoomForm.reset()
            },

            resize(e){
                e.target.style.height = 'auto'
                e.target.style.height = `${e.target.scrollHeight}px`
            },

            updateRoom(){
                axios.put(route('api.updateChatRoom', this.roomFound.key), {
                    title: this.updateRoomForm.room_title,
                    description: this.updateRoomForm.room_description,
                }).then(response => {
                    if(response.data.errors){
                        return this.updateRoomForm.errors = this.errorFormat(response.data.errors)
                    }

                    this.roomFound.title = response.data.room_updated.title
                    this.roomFound.description = response.data.room_updated.description

                    this.closeUpdateForm()
                })
            },

            showAddUsersToChannel(){
                var participants_div = document.getElementById('room_participants')

                participants_div.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    participants_div.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                    participants_div.classList.add('hidden')

                    this.show_add_users_card = true
                }, 300)
            },

            closeAddUserToChannel(){
                return Inertia.get(route(route().current(), this.roomFound.key))
            },

            removeParticipant(participant){
                axios.delete(route('api.removeParticipant', {roomKey: this.roomFound.key, userId: participant.id})).then(response => {
                    if(!response.data.errors){
                        var index = this.roomParticipants.indexOf(participant)

                        if(index > - 1){
                            this.roomParticipants.splice(index, 1)
                        }
                    }
                })
            },

            closeUpdateRoomErrorAlert(){
                var update_room_error_alert = document.getElementById('update_room_error_alert')
                update_room_error_alert.classList.add('transform', '-translate-y-full', 'transition', 'duration-300')

                setTimeout(() => {
                    update_room_error_alert.classList.remove('transform', '-translate-y-full', 'transition', 'duration-300')
                    this.updateRoomForm.errors = {}
                }, 300)
            },

            // Destroy Room Section
            showDestroyRoomMessage(){
                var interactions_div = document.getElementById('interactions')

                interactions_div.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    interactions_div.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                    interactions_div.classList.add('hidden')

                    this.destroy_room_confirmation = true
                }, 300)
            },

            destroyRoom(){
                axios.delete(route('api.destroyChatRoom', this.roomFound.key)).then(response => {
                    if(response.data.error){
                        return this.deleteRoomError = response.data.error
                    }

                    return Inertia.get(route('web.chatRoomsPage'))
                })
            },

            closeDestroyRoomMessage(){
                var interactions_div = document.getElementById('interactions')
                var destroy_room_message = document.getElementById('destroy_room_message')

                destroy_room_message.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    destroy_room_message.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
                    destroy_room_message.classList.add('hidden')
                    interactions_div.classList.remove('hidden')

                    this.destroy_room_confirmation = false
                }, 300)
            },

            closeErrorAlert(errorFrom){
                if(errorFrom == 'destroy'){
                    var error_message_alert = document.getElementById('error_message_alert')
                    error_message_alert.classList.add('transform', '-translate-y-full', 'transition', 'duration-300')
    
                    setTimeout(() => {
                        error_message_alert.classList.remove('transform', '-translate-y-full', 'transition', 'duration-300')
                        this.destroy_room_confirmation = null
                        
                        return
                    }, 300)
                }

                var error_message_alert = document.getElementById('error_message_alert')
                error_message_alert.classList.add('transform', '-translate-y-full', 'transition', 'duration-300')

                setTimeout(() => {
                    error_message_alert.classList.remove('transform', '-translate-y-full', 'transition', 'duration-300')
                    this.leave_room_confirmation = null
                    
                    return
                }, 300)
            },

            // Leave Room Section
            showLeaveRoomMessage(){
                var interactions_div = document.getElementById('interactions')

                interactions_div.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    interactions_div.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                    interactions_div.classList.add('hidden')

                    this.leave_room_confirmation = true
                }, 300)
            },

            leaveRoomForever(){
                axios.post(route('api.leaveRoomForever', this.roomFound.key)).then(response => {
                    if(response.data.error){
                        return this.leaveRoomError = response.data.error
                    }

                    return Inertia.get(route('web.chatRoomsPage'))
                })
            },

            closeLeaveRoomMessage(){
                var interactions_div = document.getElementById('interactions')
                var destroy_room_message = document.getElementById('destroy_room_message')

                destroy_room_message.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    destroy_room_message.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
                    destroy_room_message.classList.add('hidden')
                    interactions_div.classList.remove('hidden')

                    this.leave_room_confirmation = false
                }, 300)
            }
        },
    })
</script>

<style>

.bg-suitless-orange {
    background-color: #ff7247;
}

</style>