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
                                                <!-- <button class="w-9 h-9 p-2 hover:bg-gray-200 hover:rotate-90 transition rounded-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" viewBox="0 0 20 20" fill="currentColor">
                                                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                                                    </svg>
                                                </button> -->
                                            </div>
                                            <div class="w-full my-4 mx-2">
                                                <p class="text-base text-gray-500 dark:text-white ml-2">
                                                    "{{ userFound.bio }}" - {{ userFound.name }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Partnership request section -->
                                        <div id="partnerstips">
                                            <div class="mt-2 flex items-center justify-between" id="partnership_actions">
                                                <div class="w-full">
                                                    <button :class="partnershipButton.classList" 
                                                        @click="dispatchPartnershipAction()" id="dispatch_button">
                                                        <p class="w-full text-center font-semibold text-base" id="dispatch_button_text">{{ partnershipButton.textContent }}</p>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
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
                                                    class="p-3 my-2 mx-2 shadow-md rounded-2xl bg-white">
                                                    <p class="text-base dark:text-white text-center font-semibold">{{ occupation_area.area }}</p>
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
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import { Inertia } from '@inertiajs/inertia'
    import Idea from '@/Components/Ideas/IdeaCard.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
            JetButton,
            Idea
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
                this.partnershipButton.classList = 'w-full p-2 rounded-2xl inline-block transition bg-indigo-500 hover:bg-indigo-600 text-white'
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