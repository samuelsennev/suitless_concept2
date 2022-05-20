<template>
    <!-- Idea Card -->
    <div :id="`idea_${ideaId}_card`" class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
        <!-- Alert "Edit Idea" -->
        <div :id="`edit_idea_${ideaId}_alert`" class="hidden mb-2 rounded-2xl container flex items-center text-white text-sm font-bold p-2 relative" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p :id="`edit_idea_${ideaId}_alert_message`"></p>
            <button @click="closeEditAlert()" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                    <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                    </path>
                </svg>
            </button>
        </div>

        <div class="w-full flex items-center justify-between mb-4">
            <div class="flex items-center">
                <img :src="authorProfilePhoto" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                <span v-if="isUserOnline()" class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                <div class="flex flex-col">
                    <jet-nav-link :href="route('get-userPage', authorName.replaceAll(' ', '_') + '_' + authorId)" class="font-bold text-base text-black dark:text-white ml-2">
                        {{ authorName }}
                    </jet-nav-link>
                    <span v-if="createdAt == updatedAt" :id="`idea_${ideaId}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                        {{ formatDate(new Date().getTime(), new Date(createdAt).getTime()) }}
                    </span>
                    <span v-else :id="`idea_${ideaId}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                        {{ formatDate(new Date().getTime(), new Date(createdAt).getTime()) }} (Editado)
                    </span>
                </div>
            </div>

            <div v-if="authorId == $page.props.user.id" class="flex items-center">
                <div class="relative">
                    <jet-dropdown width="48">
                        <template #trigger>
                            <button class="text-gray-200 hover:text-gray-500">
                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1088 1248v192q0 40-28 68t-68 28h-192q-40 0-68-28t-28-68v-192q0-40 28-68t68-28h192q40 0 68 28t28 68zm0-512v192q0 40-28 68t-68 28h-192q-40 0-68-28t-28-68v-192q0-40 28-68t68-28h192q40 0 68 28t28 68zm0-512v192q0 40-28 68t-68 28h-192q-40 0-68-28t-28-68v-192q0-40 28-68t68-28h192q40 0 68 28t28 68z">
                                    </path>
                                </svg>
                            </button>
                        </template>

                        <template #content>
                            <div 
                                class="absolute z-10 w-60 p-2 bg-white rounded-2xl shadow-md ring-1 ring-gray-100" 
                                style="right: -7px; top: -1px">
                                <div class="block px-4 py-2 text-xs text-gray-400">
                                    Sua ideia
                                </div>
                                <div class="grid grid-cols-1 px-4 pb-3">
                                    <button @click="showEditIdeaCard()" class="w-full pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-gray-200 border-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        <p class="ml-2 my-2">Editar</p>
                                    </button>
                                    <div class="mt-3 rounded-2xl text-base border-none">
                                        <button @click="showDestroyIdeaCard()" class="w-full p-2 pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-red-500 hover:text-white border-none">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="mt-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <p class="ml-2">Apagar</p>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </jet-dropdown>
                </div>
            </div>
        </div>
        
        <!-- Idea body -->
        <div class="flex items-center justify-between space-x-12">
            <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-2">
                <div class="flex inline-flex items-center">
                    <p class="font-bold text-lg ml-2" v-if="title" :id="`idea_${ideaId}_title`">{{ title }}</p>
                    <div v-if="!isIdeaPrivate">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div v-else>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                </div>
                <p class="text-sm ml-2" style="word-wrap: break-word;" v-if="description" :id="`idea_${ideaId}_description`">{{ description }}</p>
            </div>
        </div>

        <!-- Join Requests -->
        <div v-if="join_request_counter != null" class="w-full mt-4 flex inline-flex">
            <div class="flex inline-flex items-center mx-2">
                <span class="flex items-center text-sm text-gray-600">Pessoas interessadas:</span>
                <span class="h-3 w-3 ml-1 flex items-center text-sm text-gray-600">{{ join_request_counter > 0 ? join_request_counter : 0 }}</span>
            </div>
        </div>

        <!-- Idea Interactions Section -->
        <div v-if="!isIdeaPrivate">
            <div v-if="route().current() != 'seeIdea'">
                <div class="mt-4 border-b border-gray-200"></div>
                <div v-if="authorId != $page.props.user.id">
                    <div class="mt-3 grid grid-cols-2 items-center">
                        <div class="mx-1">
                            <button 
                                @click="joinRequest()"
                                class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-green-400"
                                :id="`idea_${ideaId}_join_button`">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="ml-2 text-white text-sm lg:text-base font-semibold md:text-base">Quero participar</span>
                            </button>
                        </div>
                        <div class="mx-1">
                            <button @click="seeIdea()" class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="ml-2 text-sm lg:text-base font-semibold  md:text-base">Ver informações</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div v-else>
                    <div class="mt-3 grid grid-cols-1 items-center">
                        <button @click="seeIdea()" class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="ml-2 text-sm lg:text-base font-semibold md:text-base">Ver informações</span>
                        </button>
                    </div>
                </div>
            </div>

            <div v-else>
                <div v-if="authorId != $page.props.user.id">
                    <div class="mt-3 w-full items-center">
                        <div class="mx-1">
                            <button 
                                @click="joinRequest()"
                                class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-green-400"
                                :id="`idea_${ideaId}_join_button`">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="ml-2 text-white text-sm lg:text-base font-semibold md:text-base">Quero participar</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div v-if="route().current() == 'seeIdea'">
        <div v-if="usersInterested.length > 0">
            <p class="text-gray-500 font-semibold text-md text-center my-3">Usuários que gostariam de participar</p>

            <jet-nav-link v-for="user in usersInterested" :key="user.id" 
            :href="route('get-userPage', user.name.replaceAll(' ', '_') + '_' + user.id)" class="w-full">
                <div class="w-full shadow-md rounded-2xl p-3 bg-white rounded-2xl p-3 w-full hover:cursor-pointer hover:bg-gray-200 focus:bg-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                            <div class="flex flex-col">
                                <span class="font-bold text-md text-black dark:text-white ml-2">
                                    {{ user.name }}
                                </span>
                                <span class="text-sm text-gray-500 dark:text-white ml-2">
                                    {{ user.bio }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                {{ user.role }}
                            </span>
                        </div>
                    </div>
                </div>
            </jet-nav-link>     
            </div>
        <div v-else>
            <p class="text-gray-500 font-semibold text-md mt-3">Nenhum mostrou interesse ainda...</p>
        </div>
    </div>

    <!-- Edit Idea Card -->
    <edit-idea :id="`edit_idea_${ideaId}_card`"
        :ideaId="ideaId"
        :title="title"
        :description="description"
        :joinRequestsCounter="joinRequestsCounter"
        :authorName="authorName"
        :authorProfilePhoto="authorProfilePhoto"
        :authorLastSeen="authorLastSeen"
        :createdAt="createdAt"
        :updatedAt="updatedAt"
        :origin="origin"
        :isIdeaPrivate="isIdeaPrivate"
    ></edit-idea>

    <!-- Destroy Idea Card -->
    <destroy-idea
        :ideaId="ideaId"
        :title="title"
        :description="description"
        :joinRequestsCounter="joinRequestsCounter"
        :authorName="authorName"
        :authorProfilePhoto="authorProfilePhoto"
        :authorLastSeen="authorLastSeen"
        :createdAt="createdAt"
        :updatedAt="updatedAt"
        :origin="origin"
        :isIdeaPrivate="isIdeaPrivate"
    ></destroy-idea>
</template>

<script>
    import { defineComponent } from 'vue'
    import moment from 'moment'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetDropdown from '@/Jetstream/Dropdown.vue'
    import EditIdea from './EditIdea.vue'
    import { Inertia } from '@inertiajs/inertia'
    import DestroyIdea from './DestroyIdea.vue'

    export default defineComponent({
        components: {
            JetNavLink,
            JetDropdown,
            EditIdea,
            DestroyIdea
        },

        props: {
            cardId: { type: String },
            ideaId: { type: Number },
            title: { type: String },
            description: { type: String },
            joinRequestsCounter: { type: Number },
            joinRequests: { type: Object },
            authorId: { type: Number },
            authorName: { type: String },
            authorProfilePhoto: { type: String },
            authorLastSeen: { type: String },
            createdAt: { type: String },
            updatedAt: { type: String },
            origin: { type: Number },
            isIdeaPrivate: { type: Boolean },
            usersAssigned: { type: Object }
        },

        data(){
            return {
                join_request_counter: this.joinRequestsCounter,
                usersInterested: this.usersAssigned
            }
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
                var last_seen = new Date(this.authorLastSeen).getTime()

                return now - last_seen <= (7 * 60) * 1000  ? true : false
            },

            showEditIdeaCard(){
                document.getElementById(`idea_${this.ideaId}_card`).classList.value += ' transform translate-x-full transition duration-300'
                
                setTimeout(() => {
                    document.getElementById(`idea_${this.ideaId}_card`).classList.value += ' hidden'
                    document.getElementById(`edit_idea_${this.ideaId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4"
                }, 300);
            },

            closeEditAlert(){
                document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.value += ' transform -translate-y-full transition duration-300'
                
                setTimeout(() => {
                    document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.value = 'hidden mb-2 rounded-2xl container flex items-center text-white text-sm font-bold p-2 relative'
                    document.getElementById(`edit_idea_${this.ideaId}_alert_message`).textContent = null
                }, 150);
            },

            showDestroyIdeaCard(){
                var idea_card = document.getElementById(`idea_${this.ideaId}_card`)
                var destroy_idea_card = document.getElementById(`destroy_idea_${this.ideaId}_card`)

                idea_card.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')
                
                setTimeout(() => {
                    idea_card.classList.add('hidden')
                    idea_card.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
                    
                    destroy_idea_card.classList.remove('hidden')
                }, 300);
            },

            // Request the idea's user to join in it
            joinRequest(){
                var join_button_svg = document.getElementById(`idea_${this.ideaId}_join_button`)

                axios.post(route('api.feed.joinRequest', this.ideaId)).then(response => {
                    if(response.data.joinRequest){
                        if(this.authorId != this.$page.props.user.id){
                            axios.post(route('api.feed.storeJoinRequestNotification'), {
                                user_to: this.authorId,
                                user_from: this.$page.props.user.id,
                                idea_id: this.ideaId
                            })
                        }
    
                        join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-red-500"
                        join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
                        join_button_svg.children[1].textContent = "Mudei de ideia"

                        this.join_request_counter += 1

                        if(route().current() == 'seeIdea'){
                            this.usersInterested.push(this.$page.props.user)
                        }
                        
                    } else if(response.data.cancelJoinRequest){
                        join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-green-400"
                        join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                        join_button_svg.children[1].textContent = "Quero participar"

                        this.join_request_counter -= 1

                        axios.delete(route('api.feed.destroyJoinRequestNotification', this.$page.props.user.id))

                        if(route().current() == 'seeIdea'){
                            var index = Object.values(this.usersInterested).indexOf(this.$page.props.user)

                            if(index > - 1){
                                this.usersInterested.splice(index, 1)
                            }
                        }

                        if(route().current() == 'my-ideas'){
                            document.getElementById(`idea_${this.ideaId}_card`).classList.value += ' transform opacity-0 duration-500'
                            
                            setTimeout(() => {
                                document.getElementById(`idea_${this.ideaId}_card`).remove()

                                return Inertia.get(route(route().current(), {'show-interested-ideas': true}))
                            }, 500)
                        }
                    }
                })
            },

            seeIdea(){
                return Inertia.get(route('seeIdea', this.ideaId))
            },
        },

        mounted(){
            if(this.joinRequests){
                this.joinRequests.find(join_request => {
                    if(join_request.user_id === this.$page.props.user.id){
                        var join_button_svg = document.getElementById(`idea_${this.ideaId}_join_button`)
                        join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-red-500"
                        join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
                        join_button_svg.children[1].textContent = "Mudei de ideia"
                    }
                })
            }
        }
    })
</script>
