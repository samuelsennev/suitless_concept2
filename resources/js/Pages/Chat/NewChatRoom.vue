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
                                    <form @submit.prevent="storeRoom()" class="w-full bg-white rounded-2xl shadow-md p-4 mt-2 mb-4" id="new_chat_room">
                                        <div class="w-full">
                                            <!-- Profile Photo -->
                                            <div class="w-full col-span-6 sm:col-span-4 mx-auto mb-3">
                                                <!-- Profile Photo File Input -->
                                                <input type="file" class="hidden" ref="photo" @change="updatePhotoPreview">

                                                <!-- Current Profile Photo -->
                                                <div class="mt-2" v-show="! photoPreview">
                                                    <img :src="`/images/default_chat_room_image.jpg`" class="rounded-2xl h-20 w-20 object-cover mx-auto object-cover flex-shrink-0">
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
                                                    @click.prevent="deletePhoto" v-if="$refs.photo?.value">
                                                        Apagar
                                                    </button>
                                                </div>

                                                <jet-input-error :message="newChatRoomForm.errors.photo" class="mt-2" />
                                            </div>
                                        </div>
                                        <div class="w-full" id="chat_room_title">
                                            <input 
                                                id="room_title"
                                                name="room_title"
                                                type="text" 
                                                placeholder="Título do canal" 
                                                v-model="newChatRoomForm.room_title"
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
                                                id="room_description"
                                                name="room_description"
                                                placeholder="Descrição do Canal"
                                                v-model="newChatRoomForm.room_description"
                                                @input="resize($event)"></textarea>
                                            <p class="w-full px-2 text-right text-gray-500 font-bold text-xs" id="description_character_counter">*Máximo: 100 caracteres</p>
                                        </div>

                                        <p class="mt-4 w-full text-gray-500">Participantes:</p>
                                        <div class="grid grid-cols-1">
                                            <div v-if="newChatRoomForm.room_participants.length > 0">
                                                <div v-for="user in participants()" :key="user.id" 
                                                class="w-full flex items-center justify-between">
                                                    <div class="w-full mt-2 p-3 bg-gray-100 rounded-2xl flex items-center justify-between">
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
                                                    <button @click="removeUser(user.id)">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-2 h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div v-else class="ml-2">
                                                <p class="w-full mt-3 text-sm text-gray-400">Apenas você</p>
                                            </div>
                                        </div>
                                        <div class="mx-2">
                                            <div @click="showUsers()" class="w-full mt-4 p-2 hover:bg-gray-200 hover:cursor-pointer rounded-2xl">
                                                <p class="w-full text-center font-semibold text-indigo-500">Selecionar Participantes</p>
                                            </div>
                                        </div>

                                        <div v-if="show_store_button">
                                            <hr class="my-3">
                                            <button type="submit" class="w-full p-2 bg-indigo-500 rounded-xl text-white hover:bg-indigo-400">Criar Canal</button>
                                        </div>
                                    </form>

                                    <!-- Select Chat Room Participants -->
                                    <div class="hidden w-full bg-white rounded-2xl shadow-md p-4 mt-2 mb-4" id="new_chat_room_participants">
                                        <div class="w-full flex items-center justify-start mb-4">
                                            <button @click="back()" class="bg-gray-200 p-1 rounded-full">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 text-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                                </svg>
                                            </button>
                                        </div>

                                        <form class="mb-2 text-md" v-on:submit.prevent="searchUser()">
                                            <p v-if="searchUserForm.error" class="mb-3 my-auto text-center font-semibold rounded-full text-red-600"> {{ searchUserForm.error }} </p>
                                            <div class="mt-2 w-full inline-flex rounded-full mr-2">
                                                <div class="bg-gray-200 rounded-l-full">
                                                    <div class="py-2 px-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="#6b7280">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="w-full rounded-r-full bg-gray-200 flex items-center">
                                                    <input class="w-10/12 border-transparent focus:border-transparent focus:ring-0 rounded-r-full bg-gray-200" type="text" name="search_user" id="search_user" v-model="searchUserForm.search_content" placeholder="Pesquisar conversas" required>
                                                    <button type="submit" class="w-2/12 h-full rounded-r-full hover:cursor-pointer">
                                                        <svg class="stroke-cyan-500 w-6 h-6 float-right mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>

                                        <div v-if="resultsFound.data">
                                            <button v-for="user in resultsFound.data" :key="user" @click="addUser(user.id)" class="w-full text-left">
                                                <div :class="newChatRoomForm.room_participants.indexOf(user.id) > - 1 ? 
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
                                                                <span class="bg-white text-sm text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                    {{ user.role }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </button>
                                            <div v-if="resultsFound.next_page_url != null">
                                                <button @click="loadMoreRecords()" class="w-full mt-1 p-2 font-semibold text-gray-500 rounded-2xl hover:bg-gray-200">Carregar mais</button>
                                            </div>
                                        </div>
                                        <div v-else>
                                            <p class="w-full text-center font-semibold text-gray-500">{{searchMessage}}</p>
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
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetFormSection from '@/Jetstream/FormSection.vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import moment from 'moment'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton.vue'
    import SuitlessMessageCard from '@/Components/SuitlessMessageCard.vue'
    import { useForm } from '@inertiajs/inertia-vue3'

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
            JetApplicationLogo,
            JetSecondaryButton,
            SuitlessMessageCard,
            JetFormSection,
            JetInputError,
        },

        data() {
            return {
                show_store_button: false,

                newChatRoomForm: useForm({
                    room_title: '',
                    room_description: '',
                    room_participants: [],
                    room_photo: this.$refs.photo?.files[0],
                    errors: []
                }),

                searchUserForm: this.$inertia.form({
                    method: '_POST',
                    search_content: ''
                }),

                resultsFound: [],
                searchMessage: 'Quem você gostaria de adicionar ao canal?',

                photoPreview: null,
            }
        },
        
        methods: {
            selectNewPhoto() {
                this.$refs.photo.click();
            },

            updatePhotoPreview() {
                const photo = this.$refs.photo.files[0];

                if (! photo) return;

                const reader = new FileReader();

                reader.onload = (e) => {
                    this.photoPreview = e.target.result;
                };

                reader.readAsDataURL(photo);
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
                if (this.$refs.photo?.value) {
                    this.$refs.photo.value = null;
                }
            },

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
                var participants_div = document.getElementById('new_chat_room_participants')

                new_chat_room_div.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                main_title.textContent = 'Escolha quem participará desse canal'
                setTimeout(() => {
                    new_chat_room_div.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                    new_chat_room_div.classList.add('hidden')
                    
                    participants_div.classList.remove('hidden')
                }, 300)
            },

            back(){
                var new_chat_room_div = document.getElementById('new_chat_room')
                var main_title = document.getElementById('main_title')
                var participants_div = document.getElementById('new_chat_room_participants')

                participants_div.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

                main_title.textContent = 'Novo Canal'
                setTimeout(() => {
                    participants_div.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
                    participants_div.classList.add('hidden')
                    
                    new_chat_room_div.classList.remove('hidden')
                }, 300)
            },

            isUserOnline(user){
                var now = new Date().getTime()
                var last_seen = new Date(user.last_seen).getTime()

                return now - last_seen <= (7 * 60) * 1000  ? true : false
            },

            searchUser(){
                axios.post(route('api.search'), {
                    busca: this.searchUserForm.search_content,
                    content_type: 1
                }).then(response => {
                    if(response.data.results.users.data.length > 0){
                        this.searchUserForm.reset()
                        return this.resultsFound = response.data.results.users
                    }

                    this.searchMessage = `Não encontramos ninguém com: "${this.searchUserForm.search_content}"`
                    this.searchUserForm.reset()
                    return this.searchMessage
                })
            },

            loadMoreRecords(){
                axios.post(this.resultsFound.next_page_url, {'loadMoreUsers': true}).then(response => {
                    this.resultsFound = {
                        ...response.data,
                        data:  [...this.resultsFound.data, ...response.data.data]
                    }
                })
            },

            addUser(userId){
                var index = this.newChatRoomForm.room_participants.indexOf(userId)
                
                if(index > - 1){
                    this.newChatRoomForm.room_participants.splice(index, 1)

                    return
                }

                return this.newChatRoomForm.room_participants.push(userId)
            },

            removeUser(userId){
                var index = this.newChatRoomForm.room_participants.indexOf(userId)
                
                if(index > - 1){
                    this.newChatRoomForm.room_participants.splice(index, 1)

                    return
                }

                this.newChatRoomForm.error = 'Esse usuário não está na lista de participantes...'
            },

            participants(){
                if(this.resultsFound.length > 0){
                    var chat_room_participants = []
                    Object.values(this.newChatRoomForm.room_participants).forEach(participant_id => {
                        chat_room_participants.push(this.resultsFound.data.find(user => user.id == participant_id))
                    })
    
                    return chat_room_participants
                }

                return
            },

            storeRoom(){
                const photo = this.$refs.photo.files[0]
                this.newChatRoomForm.room_photo = photo

                var participants = []
                participants.push(this.$page.props.user.id)

                Object.values(this.newChatRoomForm.room_participants).forEach(participant_id => {
                    participants.push(participant_id)
                })

                this.newChatRoomForm.room_participants = participants

                this.newChatRoomForm.post(route('api.storeChatRoom'), {
                    onFinish: () => {
                        this.show_store_button = false;
                        this.clearPhotoFileInput();
                        this.newChatRoomForm.reset();
                    },
                })

                // .then(response => {
                //     if(response.data.errors){
                //         this.show_store_button = true
                //         return this.newChatRoomForm.errors = response.data.errors
                //     }

                //     var index = participants.indexOf(this.$page.props.user.id)

                //     if(index > - 1){
                //         participants.splice(index, 1)
                //     }

                //     axios.post(route('api.storeChatNotification'), {
                //         'user_from': this.$page.props.user.id,
                //         'user_to': participants,
                //         'room_key': response.data.chatRoomKey,
                //         'content': `${this.$page.props.user.name} acabou de adicionar você à um canal`,
                //         'storeChatRoomMethod': true
                //     })

                //     return Inertia.get(route('web.chatRoom', response.data.chatRoomKey))
                // })
            }
        },

        mounted(){
            // Form Listener
            document.getElementById('room_title').addEventListener('input', (e) => {
                var title_counter = document.getElementById('room_title').value.length
                var title_text_counter = document.getElementById('title_character_counter')

                // just to activate the submit button
                var description_counter = document.getElementById('room_description').value.length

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

                if((title_counter > 0 && title_counter <= 25) && (description_counter > 0 && description_counter <= 100)){
                    this.show_store_button = true
                } else {
                    this.show_store_button = false
                }
            })

            document.getElementById('room_description').addEventListener('input', (e) => {
                var description_counter = document.getElementById('room_description').value.length
                var description_text_counter = document.getElementById('description_character_counter')

                // just to activate the submit button
                var title_counter = document.getElementById('room_title').value.length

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

                if((title_counter > 0 && title_counter <= 25) && (description_counter > 0 && description_counter <= 100)){
                    this.show_store_button = true
                } else {
                    this.show_store_button = false
                }
            })

            //     if(e.target.getAttribute('id') == 'room_description'){
            //         
            //     }

            //     
            // })
        }
    })
</script>

<style>
    .chat_room_description{
        box-sizing: border-box;
        min-height: 60px;
    }
</style>