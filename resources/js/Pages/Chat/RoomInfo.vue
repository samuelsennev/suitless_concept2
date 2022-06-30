<template>
    <app-layout :title="roomFound.title">
        <div class="max-w-2xl min-h-screen mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="min-h-screen pt-14 md:pt-14 lg:pt-14 w-full pl-0 md:p-4 md:space-y-4">

                        <!-- CONTENT START -->
                        <div class="mt-20 pt-1 md:pt-4 lg:pt-4 mx-5 my-3">
                            <div v-if="this.roomFound" class="w-full">
                                <!-- ROOM'S ERROR MESSAGES START -->
                                <div v-if="leaveRoomError" class="w-full mb-3 p-3 bg-red-500 rounded-2xl shadow-md flex items-center justify-between" id="error_message_alert">
                                    <p class="w-full text-white font-semibold">{{ leaveRoomError }}</p>
                                    <button @click="closeErrorAlert()">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </div>
                                <!-- ROOM'S ERROR MESSAGES END -->

                                <!-- ROOM'S INFO CARD START -->
                                <div class="p-3 mb-3 bg-white shadow-md rounded-2xl w-full" id="room_info_card">
                                    <div class="w-full flex items-center justify-between" id="interactions">
                                        <button @click="back()" class="bg-gray-200 mb-3 p-2 rounded-full flex items-center hover:bg-gray-300 transition">
                                            <div class="flex inline-flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                                </svg>
                                            </div>
                                        </button>

                                        <div class="w-full flex items-center justify-end">
                                            <div v-if="user.id == roomFound.user_host" class="flex items-center justify-end mr-2">
                                                <button @click="showUpdateForm()" class="bg-gray-200 mb-3 p-2 hover:bg-gray-300 rounded-full flex items-center transition">
                                                    <div class="flex inline-flex items-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                        </svg>
                                                    </div>
                                                </button>
                                            </div>
                                            <button 
                                                @click="showLeaveRoomMessage()" 
                                                class="bg-red-500 mb-3 p-2 hover:bg-red-600 rounded-full flex items-center transition">
                                                <div class="flex inline-flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                    </svg>
                                                </div>
                                            </button>
                                        </div>
                                    </div>

                                    <div v-if="leave_room_confirmation" class="w-full flex items-center justify-between mb-3" id="destroy_room_message">
                                        <div class="w-full bg-gray-100 rounded-2xl p-2">
                                            <p class="p-2 mb-1 font-semibold text-gray-600">
                                                Ao deixar esse canal, você não terá mais acesso à ele. 
                                                Não poderá mais enviar mensagens, receber notificações e nem acessar o conteúdo dele...
                                            </p>
                                            <p class="p-2 mb-1 font-semibold text-gray-600">Tem certeza que gostaria de sair?</p>
                                            <div class="w-full mb-2 flex items-center justify-between">
                                                <button @click="closeLeaveRoomMessage()" class="w-full rounded-2xl bg-gray-200 hover:bg-gray-300 text-gray-500 hover:text-black transition p-2 mx-2 flex justify-end">
                                                    <p class="w-full text-center font-semibold">Cancelar</p>
                                                </button>
                                                <div class="border-l border-gray-200 mx-auto"></div>
                                                <button @click="leaveRoom()" class="w-full rounded-2xl bg-red-400 text-white hover:bg-red-500 hover:text-white transition p-2 mx-2 flex justify-end">
                                                    <p class="w-full text-center font-semibold">Sim!</p>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="w-full mb-1" style="word-wrap: break-word" id="room_main_info">
                                        <img :src="roomFound.profile_photo_url" class="w-20 h-20 rounded-xl mx-auto object-cover flex-shrink-0">
                                        <p class="w-full text-center text-lg font-bold mt-2">{{ roomFound.title }}</p>
                                        <p v-if="roomFound.destroyed != 0" class="text-center font-bold text-red-500 my-2">(Excluído)</p>
                                        <p class="w-full text-center text-gray-500 my-2">{{ roomFound.description }}</p>
                                        <p class="w-full text-center text-gray-500">Criado por: 
                                            <Link 
                                                :href="route('get-userPage', roomFound.founder.name.replaceAll(' ', '_') + '_' + roomFound.founder.id)" 
                                                class="font-bold text-base text-black dark:text-white ml-2 hover:underline transition">
                                                    {{ roomFound.founder.name }}
                                            </Link>
                                        </p>
                                    </div>
                                </div>
                                <!-- ROOM'S INFO CARD END -->

                                <!-- ROOM'S UPDATE INFO CARD START -->
                                <div v-if="show_update_room_form && user.id == roomFound.user_host" class="p-3 mb-3 bg-white shadow-md rounded-2xl w-full" id="update_room_card">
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

                                        <div class="w-full">
                                            <!-- Profile Photo -->
                                            <div class="w-full col-span-6 sm:col-span-4 mx-auto mb-3">
                                                <!-- Profile Photo File Input -->
                                                <input type="file" class="hidden" ref="room_photo" name="new_room_photo" id="new_room_photo" accept="image/jpg, image/jpeg, image/png" @change="updatePhotoPreview">

                                                <!-- Current Profile Photo -->
                                                <div class="mt-2" v-show="! photoPreview">
                                                    <img :src="roomFound.profile_photo_url" class="rounded-2xl h-20 w-20 object-cover mx-auto object-cover flex-shrink-0">
                                                </div>

                                                <!-- New Profile Photo Preview -->
                                                <div class="mt-2" v-show="photoPreview">
                                                    <span class="block rounded-2xl w-20 h-20 bg-cover bg-no-repeat bg-center mx-auto"
                                                        :style="'background-image: url(\'' + photoPreview + '\');'">
                                                    </span>
                                                </div>

                                                <div class="flex flex-cols justify-center">
                                                    <button class="mt-2 mx-2 p-2 hover:shadow-md hover:bg-gray-100 rounded-xl transition" type="button" @click.prevent="selectNewPhoto">
                                                        Escolher
                                                    </button>

                                                    <button type="button mx-2" 
                                                    class="mt-2 px-3 py-2 hover:shadow-md hover:bg-red-500 hover:text-white rounded-xl transition" 
                                                    @click.prevent="deletePhoto" v-if="$refs.room_photo?.value">
                                                        Apagar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- <img :src="roomFound.profile_photo_url" class="w-20 h-20 rounded-2xl mx-auto mb-3"> -->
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

                                        <div v-if="show_update_button" class="mt-3">
                                            <button type="submit" class="w-full p-2 bg-indigo-500 rounded-xl text-white font-semibold hover:bg-indigo-400 transition">Atualizar Canal</button>
                                        </div>
                                    </form>
                                </div>
                                <!-- ROOM'S UPDATE INFO CARD END -->

                                <!-- ROOM'S PARTICIPANTS START -->
                                <div class="w-full" id="room_participants">
                                    <div class="w-full flex items-center">
                                        <p class="w-full text-gray-500 text-lg font-semibold">Participantes</p>
                                        <button v-if="user.id == roomFound.user_host" @click="showAddUsersToChannel()" class="p-2 hover:bg-gray-300 rounded-full">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 font-light text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-1 mt-1">
                                        <div v-for="allowed_user in roomFound.allowed_users" :key="allowed_user.id"
                                        class="mb-2 bg-white p-3 rounded-2xl shadow-md">
                                            <div class="w-full flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <img :src="allowed_user.profile_photo_url" :alt="allowed_user.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                    <span v-if="isUserOnline(allowed_user.last_seen)" class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                                                    <div class="flex flex-col">
                                                        <Link 
                                                        :href="route('get-userPage', allowed_user.name.replaceAll(' ', '_') + '_' + allowed_user.id)" 
                                                        class="font-bold text-base text-black dark:text-white ml-2 hover:underline">
                                                            {{ allowed_user.name }}
                                                        </Link>
                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ allowed_user.role }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div v-if="allowed_user.room_role == 'admin'">
                                                    <div class="flex items-center">
                                                        <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                            Admin
                                                        </span>
                                                    </div>
                                                </div>
                                                <div v-else-if="user.id == roomFound.host.id">
                                                    <button v-if="allowed_user.room_role != 'admin'" @click="removeParticipant(allowed_user)" class="bg-red-400 hover:bg-red-500 transition p-2 rounded-2xl shadow-md mx-2">
                                                        <p class="text-white font-bold">Remover</p>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- ROOM'S PARTICIPANTS END -->

                                <!-- ROOM'S ADD PARTICIPANTS START -->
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
                                <!-- ROOM'S ADD PARTICIPANT END -->
                            </div>
                        </div>
                        <!-- CONTENT END -->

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
    import store from '@/store';
    import { Inertia } from '@inertiajs/inertia'
    import SearchForm from '@/Components/SearchForm.vue'

    export default defineComponent({
        components: {
            AppLayout,
            Link,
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
                    // _method: '_PUT',
                    room_title: this.roomFound.title,
                    room_description: this.roomFound.description,
                    room_photo: this.roomFound.profile_photo_path,
                    errors: []
                }),

                photoPreview: null,

                show_update_button: false,
                show_update_room_form: false,
                show_add_users_card: false,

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

            // for editRoom feature
            selectNewPhoto() {
                this.$refs.room_photo.click();
            },

            updatePhotoPreview() {
                const room_photo = this.$refs.room_photo.files[0];

                if (! room_photo) return;

                const reader = new FileReader();

                reader.onload = (e) => {
                    this.photoPreview = e.target.result;
                };

                reader.readAsDataURL(room_photo);

                this.show_update_button = true
            },

            deletePhoto() {
                this.photoPreview = null
                this.clearPhotoFileInput()

                this.$inertia.delete(route('current-user-photo.destroy'), {
                    preserveScroll: true,
                    onSuccess: () => {
                        this.photoPreview = null;
                        this.clearPhotoFileInput();
                    },
                });
            },

            clearPhotoFileInput() {
                if (this.$refs.room_photo?.value) {
                    this.$refs.room_photo.value = null;
                }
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
                if (this.$refs.room_photo) {
                    this.updateRoomForm.room_photo = this.$refs.room_photo.files[0]
                }

                this.updateRoomForm.post(route('api.updateChatRoom', this.roomFound.key), {
                    onFinish: () => {
                        this.show_store_button = false;
                        this.clearPhotoFileInput();
                        this.updateRoomForm.reset();

                        this.closeUpdateForm();
                    },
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
                axios.delete(route('api.removeParticipant', {room_key: this.roomFound.key, user_id: participant.id})).then(response => {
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

            leaveRoom(){
                axios.post(route('api.leaveRoom', this.roomFound.key)).then(response => {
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