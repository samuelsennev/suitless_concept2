<template>
    <app-layout :title="userFound.name">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 mt-20 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <!-- PARTNER FOUND CARD -->
                                <div id="partnersFound">
                                    <div class="shadow-md rounded-2xl mb-3 p-3 bg-white dark:bg-gray-700 mx-2">
                                        <!-- User primary info -->
                                        <div class="w-full">
                                            <div class="flex justify-between">
                                                <div class="w-full flex items-center">
                                                    <img :src="userFound.profile_photo_url" :alt="userFound.name" class="h-20 w-20 rounded-full inline-block object-cover flex-shrink-0">
                                                    <span v-if="isUserOnline()" class="w-5 h-5 rounded-full bg-green-400 absolute z-0 ml-14 mt-14 border-2 border-white"></span>
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-xl text-black dark:text-white ml-2">
                                                            {{ userFound.name }}
                                                        </span>
                                                        <div v-if="userFound.role != null">
                                                            <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                {{ userFound.role }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="w-full my-4 mx-2">
                                                <p class="text-base text-gray-500 dark:text-white ml-2">
                                                    {{ userFound.bio }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Partnership request button and message button section -->
                                        <div id="partnerstips">
                                            <div class="mt-2 flex items-center justify-between" id="partnership_actions">
                                                <div class="w-full flex items-center justify-between space-x-2">
                                                    <button :class="partnershipButton.classList" 
                                                        @click="dispatchPartnershipAction()" id="dispatch_button">
                                                        <p class="w-full text-center font-semibold text-base" id="dispatch_button_text">{{ partnershipButton.textContent }}</p>
                                                    </button>

                                                    <!-- Message Button -->
                                                    <button @click="showMessageCard()" class="p-2 bg-gray-200 hover:bg-gray-300 transition rounded-2xl flex items-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Message Card -->
                                    <div class="hidden transform opacity-0 duration-300 bg-white p-3 rounded-2xl shadow-md mx-2 space-y-2" id="message_card">
                                        <div class="w-full flex items-center justify-between">
                                            <p class="font-semibold text-gray-500 text-base">O que gostaria de fazer?</p>

                                            <button @click="hideMessageCard()" class="p-2 bg-gray-200 hover:bg-gray-300 transition rounded-full">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>

                                        <div v-if="alert.show" class="rounded-2xl" :class="alert.type == 'success' ? 'bg-green-500' : 'bg-red-500'" role="alert">
                                            <div class="container flex items-center text-white text-sm font-bold px-3 pt-3 relative">
                                                <p class="mx-2 text-base">{{ alert.title }}</p>
                                                <button @click="alert.show = false" class="absolute bottom-0 right-0 px-4 items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                        <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </div>
                                            <div class="w-full px-2">
                                                <p class="px-3 pt-3 text-white">{{ alert.message }}</p>
                                                <p class="w-full text-center px-3 pb-3 text-white">
                                                    <Link :href="route('web.chatRoom', alert.room_key)" class="w-full text-center text-md text-white underline" :target="'_blank'">Ir para a conversa</Link>
                                                </p>
                                            </div>
                                        </div>

                                        <button @click="newChatRoomWith(userFound.id)" class="w-full p-2 bg-gray-100 hover:bg-gray-200 transition rounded-2xl">
                                            <p class="font-">Criar uma nova conversa</p>
                                        </button>

                                        <button @click="showMyChatRoomList(userFound.id)" class="w-full p-2 bg-gray-100 hover:bg-gray-200 transition rounded-2xl">
                                            Adicionar {{ userFound.name.split(' ')[0] + ' ' + userFound.name.split(' ')[1] }} a uma conversa
                                        </button>

                                        <jet-dialog-modal :show="myChatRoomsListModal" @close="closeModal">
                                            <template #title>
                                                Em qual conversa gostaria de adicionar <strong>{{ userFound.name.split(' ')[0] + ' ' + userFound.name.split(' ')[1] }}</strong>?
                                            </template>

                                            <template #content>
                                                <div v-if="myChatRoomsList.length > 0">
                                                    <div v-for="chat_room in myChatRoomsList" :key="chat_room.key">
                                                        <div class="w-full text-md text-black mb-2">
                                                            <div @click="addUserOnChatRoomRequest.chat_room_key = chat_room.key"
                                                                class="p-3 rounded-2xl w-full hover:cursor-pointer transition"
                                                                :class="addUserOnChatRoomRequest.chat_room_key == chat_room.key ? 'bg-indigo-100 hover:bg-indigo-200 ' : 'bg-gray-100 hover:bg-gray-200 '">
                                                                <div class="flex items-center justify-between">
                                                                    <div class="flex items-center">
                                                                        <img :src="chat_room.profile_photo_url" class="h-12 w-12 rounded-xl mx-auto inline-block object-cover flex-shrink-0">
                                                                        <div class="flex flex-col">
                                                                            <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                                {{ chat_room.title }}
                                                                            </span>
                                                                            <span v-if="chat_room.last_message" :class="chat_room.notification_counter ? 'font-bold text-indigo-500' : 'text-gray-500'" class="text-sm ml-2">
                                                                                {{ 
                                                                                    chat_room.last_message.type == 1 || 
                                                                                    chat_room.last_message.type == 2 || 
                                                                                    chat_room.last_message.type == 3 || 
                                                                                    chat_room.last_message.type == 4 ? null : chat_room.last_message.user_from_data.name + ': '
                                                                                }}
                                                                                {{ chat_room.last_message.content }}
                                                                            </span>
                                                                            <span v-else class="text-sm text-gray-500 ml-2">
                                                                                Novo canal
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <div v-if="chat_room.notification_counter > 0" class="justify-end mr-1 relative items-center">
                                                                        <div class="absolute z-10 shadow-lg w-6 h-6 bg-red-500 rounded-full" style="bottom: 18px; left: -3px">
                                                                            <p class="w-full text-center text-white text-base font-semibold">{{ chat_room.notification_counter }}</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div v-else>
                                                    <div class="w-full text-md text-black mb-2">
                                                        <div class="p-3 rounded-2xl w-full">
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <p>Não encontrei nenhuma conversa em que você pudesse adicionar {{ userFound.name.split(' ')[0] }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>

                                            <template #footer>
                                                <div class="w-full flex items-center justify-between space-x-2">
                                                    <button class="w-full p-2 bg-gray-100 rounded-2xl" @click="closeModal">
                                                        <p class="font-semibold">Cancelar</p>
                                                    </button>

                                                    <button v-if="showAddUserSubmitButton" @click="addUserOnChatRoom()" class="w-full p-2 bg-indigo-500 rounded-2xl disabled" :class="{'opacity-25': addUserOnChatRoom.processing}" :disabled="addUserOnChatRoom.processing">
                                                        <p class="text-white font-semibold">Adicionar</p>
                                                    </button>
                                                </div>
                                            </template>
                                        </jet-dialog-modal>
                                    </div>
                                    
                                    <!-- Interested Areas -->
                                    <div class="w-full mt-3" id="interested_areas">
                                        <div class="flex flex-col">
                                            <div class="w-full">
                                                <p class="text-base font-semibold mx-2 text-gray-600">
                                                    Áreas de interesse
                                                </p>
                                            </div>
                                            <div v-if="userFound.occupation_areas.length > 0" class="grid grid-cols-3">
                                                <div 
                                                    v-for="occupation_area in userFound.occupation_areas" :key="occupation_area.id" 
                                                    class="p-3 my-2 mx-2 shadow-md rounded-2xl bg-white flex items-center">
                                                    <p class="w-full text-center text-base dark:text-white text-center font-semibold">{{ occupation_area.area }}</p>
                                                </div>
                                            </div>
                                            <div v-else class="w-full mt-2">
                                                <p class="w-full text-center text-gray-500">Ainda não adicionou</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Experiences -->
                                    <div id="experiences">
                                        <div class="w-full mt-3">
                                            <p class="text-base font-semibold mx-2 text-gray-600">
                                                Experiências
                                            </p>
                                        </div>
                                        <div v-if="userFound.experiences.length > 0">
                                            <div v-for="user_experience in userFound.experiences" :key="user_experience.id" class="shadow-md rounded-2xl my-2 p-3 bg-white mx-2">
                                                <!-- Experience Header -->
                                                <div class="flex items-center justify-between mb-4">
                                                    <div class="flex items-center">
                                                        <img :src="userFound.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                        <span v-if="isUserOnline()" class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                                                        <div class="flex flex-col">
                                                            <span class="font-bold text-sm text-black dark:text-white ml-2">
                                                                {{ userFound.name }}
                                                            </span>
                                                            <span v-if="user_experience.created_at == user_experience.updated_at" :id="`experience_${user_experience.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                {{ formatDate(new Date().getTime(), new Date(user_experience.created_at).getTime()) }}
                                                            </span>
                                                            <span v-else :id="`experience_${user_experience.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                {{ formatDate(new Date().getTime(), new Date(user_experience.created_at).getTime()) }} (Editado)
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Experience body -->
                                                <div class="flex items-center justify-between space-x-12">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-lg text-black dark:text-white ml-2">
                                                            {{ user_experience.experience }}
                                                        </span>
                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ user_experience.locale }} - {{ user_experience.experience_date }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-else class="w-full mt-2">
                                            <p class="w-full text-center text-gray-500">Ainda não adicionou</p>
                                        </div>
                                    </div>

                                    <!-- Certificates -->
                                    <div id="certificates">
                                        <div class="w-full mt-3">
                                            <p class="text-base font-semibold mx-2 text-gray-600">
                                                Certificados
                                            </p>
                                        </div>
                                        
                                        <div v-if="userFound.graduations.length > 0">
                                            <div v-for="user_graduation in userFound.graduations" :key="user_graduation.id" class="shadow-md rounded-2xl my-2 p-3 bg-white mx-2">
                                                <!-- Certificate Header -->
                                                <div class="flex items-center justify-between mb-4">
                                                    <div class="flex items-center">
                                                        <img :src="userFound.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                        <span v-if="isUserOnline()" class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                                                        <div class="flex flex-col">
                                                            <span class="font-bold text-sm text-black dark:text-white ml-2">
                                                                {{ userFound.name }}
                                                            </span>
                                                            <span v-if="user_graduation.created_at == user_graduation.updated_at" :id="`graduation_${user_graduation.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                {{ formatDate(new Date().getTime(), new Date(user_graduation.created_at).getTime()) }}
                                                            </span>
                                                            <span v-else :id="`graduation_${user_graduation.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                {{ formatDate(new Date().getTime(), new Date(user_graduation.created_at).getTime()) }} (Editado)
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Certificates body -->
                                                <div class="flex items-center justify-between space-x-12">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-lg text-black dark:text-white ml-2">
                                                            {{ user_graduation.course }}
                                                        </span>
                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ user_graduation.locale }} - {{ user_graduation.graduation_date }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-else class="w-full mt-2">
                                            <p class="w-full text-center text-gray-500">Ainda não adicionou</p>
                                        </div>
                                    </div>

                                    <hr class="border border-gray-100">

                                    <!-- IDEAS SECTION -->
                                    <div id="ideas">
                                        <div class="w-full mt-3">
                                            <p class="text-base font-semibold mx-2 text-gray-600">
                                                Ideias
                                            </p>
                                        </div>
                                        <!-- Ideas -->
                                        <div v-if="userIdeasLoaded.data.length > 0">
                                            <div v-for="idea in userIdeasLoaded.data" :key="idea.id" class="my-2 mx-2">
                                                <idea 
                                                    :ideaId="idea.id"
                                                    :title="idea.title"
                                                    :description="idea.description"
                                                    :joinRequestsCounter="idea.join_requests.length"
                                                    :joinRequests="idea.join_requests"
                                                    :createdAt="idea.created_at"
                                                    :updatedAt="idea.updated_at"
                                                    :authorId="userFound.id"
                                                    :authorName="userFound.name"
                                                    :authorProfilePhoto="userFound.profile_photo_url"
                                                    :authorLastSeen="userFound.last_seen"
                                                ></idea>
                                            </div>
                                            <div v-if="userIdeasLoaded.next_page_url != null" class="mx-2">
                                                <button @click="loadMoreRecords(1)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                            </div>
                                        </div>
                                        <div v-else class="w-full mt-2">
                                            <p class="w-full text-center text-gray-500">Ainda não adicionou</p>
                                        </div>

                                        <div class="w-full mt-6">
                                            <p class="text-base font-semibold mx-2 text-gray-600">
                                                Ideias que esse usuário tem interesse
                                            </p>
                                        </div>
                                        <!-- Ideas -->
                                        <div v-if="userJoinRequestsLoaded.data.length > 0">
                                            <div v-for="joinRequest in userJoinRequestsLoaded.data" :key="joinRequest.id" class="my-2 mx-2">
                                                <idea 
                                                    :ideaId="joinRequest.idea.id"
                                                    :title="joinRequest.idea.title"
                                                    :description="joinRequest.idea.description"
                                                    :joinRequestsCounter="joinRequest.idea.join_requests.length"
                                                    :joinRequests="joinRequest.idea.join_requests"
                                                    :createdAt="joinRequest.idea.created_at"
                                                    :updatedAt="joinRequest.idea.updated_at"
                                                    :authorId="joinRequest.idea.author.id"
                                                    :authorName="joinRequest.idea.author.name"
                                                    :authorProfilePhoto="joinRequest.idea.author.profile_photo_url"
                                                    :authorLastSeen="joinRequest.idea.author.last_seen"
                                                ></idea>
                                            </div>
                                            <div v-if="userJoinRequestsLoaded.next_page_url != null" class="mx-2">
                                                <button @click="loadMoreRecords(2)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                            </div>
                                        </div>
                                        <div v-else class="w-full mt-2">
                                            <p class="w-full text-center text-gray-500">Ainda não se interessou por nenhuma</p>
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
    import moment from 'moment';
    import JetButton from '@/Jetstream/Button.vue'
    import { Inertia } from '@inertiajs/inertia'
    import Idea from '@/Components/Ideas/IdeaCard.vue'
    import JetDialogModal from '@/Jetstream/DialogModal.vue'
    import { Link } from '@inertiajs/inertia-vue3'

    export default defineComponent({
        components: {
            AppLayout,
            JetButton,
            Idea,
            JetDialogModal,
            Link
        },

        data() {
            return {
                partnership: {
                    id: null,
                    status: null,
                    user_to: null,
                },

                partnershipButton: {
                    action: null,
                    classList: null,
                    textContent: null
                },

                partnershipResponseMessage: '',

                userIdeasLoaded: this.userIdeas,
                userJoinRequestsLoaded: this.userJoinRequests,

                // Section destinated for the "message" button (in this case, for second option of the "dropdown")
                myChatRoomsListModal: false,
                myChatRoomsList: [],
                get_my_chat_rooms_request: false, // to check if the request was already sent when accessing getMyChatRooms()

                addUserOnChatRoomRequest: this.$inertia.form({
                    _method: '_POST',
                    room_key: null,
                    user_id: this.userFound.id,
                    request_from: 'user-profile'
                }),

                showAddUserSubmitButton: false,

                alert: {
                    type: '',
                    title: '',
                    message: '',
                    show: false,
                }
            }
        },

        props: {
            userFound: Object,
            userIdeas: Object,
            userJoinRequests: Object,
        },

        methods: { 
            formatDate: function(current, previous){
                moment.locale('pt-br');

                moment(current, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                moment(previous, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");

                var msPerMinute = 60 * 1000 
                var msPerHour = msPerMinute * 60
                var msPerDay = msPerHour * 24
                var msPerMonth = msPerDay * 30
                var msPerYear = msPerDay * 365
                var elapsed = current - previous
                
                if(elapsed < msPerMinute){
                    if(Math.round(elapsed/1000) > 1){
                        return Math.round(elapsed/1000) + ' segundos atrás'
                    } else {
                        return 'Agora há pouco'
                    }
                } else if(elapsed < msPerHour){
                    if(Math.round(elapsed/msPerMinute) > 1){
                        return Math.round(elapsed/msPerMinute) + ' minutos atrás'
                    } else {
                        return Math.round(elapsed/msPerMinute) + ' minuto atrás'
                    }
                } else if(elapsed < msPerDay){
                    if(Math.round(elapsed/msPerHour) > 1){
                        return Math.round(elapsed/msPerHour) + ' horas atrás'
                    } else {
                        return Math.round(elapsed/msPerHour) + ' hora atrás'
                    }
                } else if(elapsed < msPerMonth){
                    if(Math.round(elapsed/msPerDay) > 1){
                        return Math.round(elapsed/msPerDay) + ' dias atrás'
                    } else {
                        return Math.round(elapsed/msPerDay) + ' dia atrás'
                    }
                } else if(elapsed < msPerYear){
                    if(Math.round(elapsed/msPerMonth) > 1){
                        return Math.round(elapsed/msPerMonth) + ' meses atrás'
                    } else {
                        return Math.round(elapsed/msPerMonth) + ' mês atrás'
                    }
                } else {
                    if(Math.round(elapsed/msPerYear) > 1){
                        return Math.round(elapsed/msPerYear) + ' anos atrás'
                    } else {
                        return Math.round(elapsed/msPerYear) + ' ano atrás'
                    }
                }
            },

            isUserOnline(){
                var now = new Date().getTime()
                var last_seen = new Date(this.userFound.last_seen).getTime()

                return now - last_seen <= (7 * 60) * 1000  ? true : false
            },

            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },

            renderPartnershipButtons(){
                if(this.partnership.id != null){
                    switch (this.partnership.status) {
                        case '0': {
                            this.partnershipButton.action = 1
                            this.partnershipButton.classList = 'w-full p-2 rounded-2xl inline-block transition bg-red-400 hover:bg-red-500 text-white'
                            this.partnershipButton.textContent = 'Desfazer parceria'
                            break
                        }

                        case '1': {
                            if(this.partnership.user_to == this.$page.props.user.id){
                                // button = '[accept invite] / [refuse invite]'
                                this.partnershipButton.action = 2
                                this.partnershipButton.classList = 'w-full p-2 rounded-2xl inline-block transition bg-green-400 hover:bg-green-500 text-white'
                                this.partnershipButton.textContent = 'Aceitar convite'
                                break
                            }

                            this.partnershipButton.action = 3
                            this.partnershipButton.classList = 'w-full p-2 rounded-2xl inline-block transition bg-gray-200 hover:bg-gray-100 text-gray-500'
                            this.partnershipButton.textContent = 'Cancelar convite'
                            break
                        }
                    }

                    return this.partnershipButton
                }

                this.partnershipButton.action = 0
                this.partnershipButton.classList = 'w-full p-2 rounded-2xl inline-block transition font-semibold bg-indigo-500 hover:bg-indigo-600 text-white'
                this.partnershipButton.textContent = 'Enviar convite de parceria'

                return this.partnershipButton.action
            },

            dispatchPartnershipAction(){
                switch (this.partnershipButton.action) {
                    case 0: {
                        Inertia.get(route('send-invite-page', this.userFound.name.replaceAll(' ', '_') + '_' + this.userFound.id))
                        break
                    }

                    case 1: {
                        axios.delete(route('api.destroyPartnership', this.userFound.id)).then(response => {
                            if(!response.data.error){
                                this.partnershipButton.action = 0
                                this.partnershipButton.classList = 'w-full p-2 rounded-2xl inline-block transition bg-indigo-500 hover:bg-indigo-600 text-white'
                                this.partnershipButton.textContent = 'Enviar convite de parceria'

                                return
                            }

                            this.partnershipResponseMessage = response.data.error
                        })
                        break
                    }

                    case 2: {
                        axios.put(route('api.updatePartnership', this.partnership.id)).then(response => {
                            if(!response.data.error){
                                this.partnershipButton.action = 1
                                this.partnershipButton.classList = 'w-full p-2 rounded-2xl inline-block transition bg-red-400 hover:bg-red-500 text-white'
                                this.partnershipButton.textContent = 'Desfazer parceria'

                                this.partnershipResponseMessage = response.data.success

                                axios.delete(route('api.destroyPartnerNotification', this.$page.props.user.id))

                                axios.post(route('api.storePartnerNotification'), {
                                    user_from: this.$page.props.user.id,
                                    user_to: this.userFound.id,
                                    content: `${this.userFound.name.split(' ')[0]} aceitou o seu convite de parceria`,
                                    partnership_id: this.partnership.id
                                })

                                return
                            }

                            this.partnershipResponseMessage = response.data.error
                        })
                        
                        break
                    }

                    case 3: {
                        axios.delete(route('api.destroyPartnership', this.userFound.id)).then(response => {
                            if(!response.data.error){
                                this.partnershipButton.action = 0
                                this.partnershipButton.classList = 'w-full p-2 rounded-2xl inline-block transition bg-indigo-500 hover:bg-indigo-600 text-white'
                                this.partnershipButton.textContent = 'Enviar convite de parceria'

                                return
                            }

                            this.partnershipResponseMessage = response.data.error
                        })
                        break
                    }
                }
            },

            showMessageCard(){
                let card = document.getElementById('message_card')

                card.classList.remove('hidden')

                setTimeout(() => {
                    card.classList.replace('opacity-0', 'opacity-100')
                }, 300)
            },

            hideMessageCard(){
                let card = document.getElementById('message_card')

                card.classList.replace('opacity-100', 'opacity-0')

                setTimeout(() => {
                    card.classList.add('hidden')
                }, 500)
            },

            newChatRoomWith(){
                axios.post(route('api.storeChatRoom'), {
                    room_title: `${this.$page.props.user.name.split(' ')[0]} e ${this.userFound.name.split(' ')[0]}`,
                    room_description: 'Conversa',
                    room_participants: [
                        {id: this.$page.props.user.id, name: this.$page.props.user.name},
                        {id: this.userFound.id, name: this.userFound.name},
                    ],
                    from: 'user-profile'
                }).then(response => {
                    this.closeModal()
                    this.addUserOnChatRoomRequest.reset()

                    this.alert.type = Object.keys(response.data.status)[0]
                    this.alert.title = response.data.status[this.alert.type].title
                    this.alert.message = response.data.status[this.alert.type].message
                    this.alert.room_key = response.data.room_key

                    this.alert.show = true
                })
            },

            showMyChatRoomList(){
                this.myChatRoomsListModal = true

                this.getChatRooms()
            },

            getChatRooms(){
                if(this.get_my_chat_rooms_request == false){
                    axios.get(route('api.getMyChatRoomList')).then(response => {
                        if(response.data.chat_rooms){
                            this.myChatRoomsList = response.data.chat_rooms
    
                            Object.values(this.myChatRoomsList).filter(chat_room => {
                                let isAlreadyMember = chat_room.allowed_users.find(user => user.id == this.userFound.id) ? true : false
                                
                                if(isAlreadyMember){
                                    this.removeChatRoomFromList(chat_room)
                                }
                            })
                        }

                        if(this.myChatRoomsList.length > 0){
                            this.showAddUserSubmitButton = true
                        }
                        
                        this.get_my_chat_rooms_request = true
                    })
                }

                return this.myChatRoomsList
            },

            removeChatRoomFromList(chat_room){
                let index = Object.values(this.myChatRoomsList).indexOf(chat_room)
                return this.myChatRoomsList.splice(index, 1)
            },

            selectChatRoom(chat_room_key){
                this.addUserOnChatRoomRequest.chat_room_key = chat_room_key
                // this.showAddUserSubmitButton = true
            },

            addUserOnChatRoom(){
                if(this.addUserOnChatRoomRequest.chat_room_key != null){
                    axios.post(route('api.chat.room.addParticipant', this.addUserOnChatRoomRequest.chat_room_key), {
                        user_id: this.addUserOnChatRoomRequest.user_id,
                        from: this.addUserOnChatRoomRequest.request_from
                    }).then(response => {
                        this.closeModal()

                        this.alert.type = Object.keys(response.data.status)[0]

                        if(this.alert.type == 'success'){
                            let chat_room = Object.values(this.myChatRoomsList).find(room => room.key == this.addUserOnChatRoomRequest.chat_room_key)
                            this.removeChatRoomFromList(chat_room)

                            if(this.myChatRoomsList.length <= 0) this.showAddUserSubmitButton = false
                        }

                        this.alert.title = response.data.status[this.alert.type].title
                        this.alert.message = response.data.status[this.alert.type].message
                        this.alert.room_key = response.data.room_key
                        this.alert.show = true

                        this.addUserOnChatRoomRequest.reset()
                    })
                } else {
                    this.closeModal()

                    this.alert.type = 'error'
                    this.alert.title = 'Ei...'
                    this.alert.message = 'Você precisa escolher uma conversa!'
                    this.alert.show = true

                    this.addUserOnChatRoomRequest.reset()
                }
            },

            closeModal() {
                this.myChatRoomsListModal = false
            },

            seeIdea(ideaId){
                Inertia.get(route('seeIdea', ideaId))
            },

            loadMoreRecords(dataType){
                // dataType = 1: Load more user ideas
                // dataType = 2: Load more user joinRequest's ideas
                if(dataType === 1){
                    axios.get(this.userIdeasLoaded.next_page_url + `&loadMore=${dataType}`).then(response => {
                        this.userIdeasLoaded = {
                            ...response.data,
                            data: [...this.userIdeasLoaded.data, ...response.data.data]
                        }
                    })
                } else if(dataType === 2) {
                    axios.get(this.userJoinRequestsLoaded.next_page_url + `&loadMore=${dataType}`).then(response => {
                        this.userJoinRequestsLoaded = {
                            ...response.data,
                            data: [...this.userJoinRequestsLoaded.data, ...response.data.data]
                        }
                    })
                }

                return
            },
        },

        mounted() {
            axios.post(route('api.getPartnership', this.userFound.id)).then(response => {
                if(response.data.partnership){
                    this.partnership.id = response.data.partnership.id
                    this.partnership.status = response.data.partnership.status
                    this.partnership.user_to = response.data.partnership.user_to

                    return this.renderPartnershipButtons()
                }

                this.partnership.status = 0
                this.partnership.user_to = this.userFound.id
                return this.renderPartnershipButtons()
            })
        }
    })
</script>