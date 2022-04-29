<template>
    <app-layout title="Minhas ideias">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 mt-20 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">

                                <!-- New Idea -->
                                <div class="mx-2 shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700" id="addIdea">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="flex flex-col">
                                                <span class="font-bold text-md text-black dark:text-white ml-2">
                                                    Ja te disseram que ter ideias é de graça?
                                                </span>
                                                <span class="text-sm mt-2 text-gray-500 dark:text-white ml-2">
                                                    Pois é verdade! Não perde tempo não... As melhores ideias sempre começam com um: <strong>"Nossa... e se?"</strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mx-2">
                                    <div class="w-full hidden" id="addIdeaCard">
                                        <p class="mb-2 font-semibold text-gray-600">Somente 3 coisas.</p>
                                        
                                        <!-- Alert IdeaForm errors -->
                                        <div v-if="storeIdeaForm.errors.length > 0">
                                            <div id="store_idea_error_alert" class="mt-1 mb-3 rounded-2xl shadow-md container bg-red-500 text-white text-sm font-bold p-2 relative" role="alert">
                                                <div class="flex items-center justify-between">
                                                    <p class="px-1 text-lg">Ops...</p>
                                                    <button @click="closeErrorAlert()" class="w-full px-1">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-6 w-6 text-white float-right" viewBox="0 0 1792 1792">
                                                            <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </div>
                                                <p v-for="error in storeIdeaForm.errors" :key="error" class="px-2 mt-2"> - {{ error[0] }}</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-12">
                                            <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-4">
                                                <input type="text" class="w-full font-semibold text-base p-0 bg-transparent border-transparent 
                                                focus:border-transparent focus:ring-0"
                                                placeholder="Dê um nome para a sua Ideia" v-model="storeIdeaForm.idea_title">
                                                <textarea 
                                                    class="idea_description w-full h-auto resize-none font-semibold text-sm outline-none text-gray-600 mt-1 p-0 bg-transparent border-transparent 
                                                    focus:border-transparent focus:ring-0 overflow-y-hidden" 
                                                    placeholder="Como você explicaria essa ideia em poucas palavras?"
                                                    v-model="storeIdeaForm.idea_description" 
                                                    @input="resize($event)"
                                                    name="new_description"
                                                    id="new_description">
                                                </textarea>
                                            </div>
                                        </div>

                                        <div class="w-full flex items-center justify-between px-2 mt-4">
                                            <p class="my-auto font-semibold text-gray-600">Pública ou privada?</p>
                                            <div class="flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" 
                                                :class="
                                                    storeIdeaForm.isPrivate ? 
                                                        'text-gray-500 scale-75 transition duration-300' 
                                                    : 
                                                        'text-indigo-500'" 
                                                    class="h-6 w-6 text-base mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <section>
                                                    <div class="flex items-center bg-indigo-200 w-8 h-3 rounded-full" id="idea_showable_switch">
                                                        <div 
                                                        :class="
                                                            storeIdeaForm.isPrivate ? 
                                                                'float-right transform translate-x-full transition duration-300' 
                                                            : 
                                                                'float-left transform -translate-x transition duration-300'" 
                                                        class="w-4 border-2 border-indigo-500 h-4 bg-indigo-500 rounded-full" :data-showable="storeIdeaForm.isPrivate" @click="switchShowable()"></div>
                                                    </div>
                                                </section>
                                                <svg xmlns="http://www.w3.org/2000/svg" 
                                                :class="
                                                    storeIdeaForm.isPrivate ? 
                                                        'text-indigo-500' 
                                                    : 
                                                        'text-gray-500 scale-75 transition duration-300'" class="h-6 w-6 text-base mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-end mt-4">
                                        <jet-button @click="showAddCard" class="ml-4 shadow-md font-bold" id="addIdeaButton">
                                            Nossa... e se?
                                        </jet-button>
                                        <button @click="closeAddCard" class="hidden" id="cancelIdeaButton">
                                            Mais tarde eu faço isso
                                        </button>
                                        <jet-button @click="storeIdea" class="hidden" id="storeIdeaButton">
                                            É isso!
                                        </jet-button>
                                    </div>
                                </div>

                                <div class="mx-2 my-4 p-2 bg-white rounded-2xl shadow-md">
                                    <div class="w-full flex items-center justify-between">
                                        <button @click="showPublicIdeas()" 
                                            class="flex hover:bg-gray-200 rounded-l-2xl border-r p-2 w-full font-semibold" id="show_publics_button">
                                            <p class="w-full flex justify-center items-center text-center text-base text-gray-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Públicas
                                            </p>
                                        </button>
                                        <button @click="showPrivateIdeas()" 
                                            class="flex hover:bg-gray-200 p-2 w-full font-semibold" 
                                            id="show_privates_button">
                                            <p class="w-full flex justify-center items-center text-center text-base text-gray-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                </svg>
                                                Privadas
                                            </p>
                                        </button>
                                        <button @click="showIdeasImInterested()" 
                                            class="flex hover:bg-gray-200 rounded-r-2xl border-l p-2 w-full font-semibold" 
                                            id="show_interested_ideas_button">
                                            <p class="w-full flex justify-center items-center text-center text-base text-gray-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z" />
                                                </svg>
                                                Interessante
                                            </p>
                                        </button>
                                    </div>
                                </div>

                                <!-- My Public Ideas -->
                                <div class="grid grid-cols-1" id="my_public_ideas">
                                    <p class="w-full text-center font-semibold text-md text-gray-500 mb-3">Suas Ideias <strong>Públicas</strong></p>
                                    <div v-if="ideasLoaded.data.length > 0">
                                        <div v-for="idea in ideasLoaded.data" :key="idea.id" class="mx-2 mb-4" id="public_ideas_list">
                                            <!-- Alert "Destroy Idea" -->
                                            <div :id="`destroy_idea_${idea.id}_alert`" class="hidden mb-4 rounded-2xl container flex items-center text-white text-sm font-bold px-4 py-2 relative" role="alert">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <p :id="`destroy_idea_${idea.id}_alert_message`"></p>
                                                <button @click="closeDestroyAlert(idea.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                        <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </div>

                                            <!-- IDEAS -->
                                            <idea 
                                                :ideaId="idea.id"
                                                :title="idea.title"
                                                :description="idea.description"
                                                :joinRequestsCounter="idea.join_requests.length"
                                                :createdAt="idea.created_at"
                                                :updatedAt="idea.updated_at"
                                                :authorId="$page.props.user.id"
                                                :authorName="$page.props.user.name"
                                                :authorProfilePhoto="$page.props.user.profile_photo_url"
                                                :authorLastSeen="$page.props.user.last_seen"
                                                :origin="$page.props.user.intention"
                                            ></idea>
                                        </div>
                                        <div v-if="ideasLoaded.next_page_url != null" class="mx-2">
                                            <button @click="loadMoreRecords(1)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <div class="mx-2 shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                            Time Suitless
                                                        </span>
                                                        <span class="text-sm text-gray-500 text-center ml-2">
                                                            Já falei, não perde tempo não...
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- My Private Ideas -->
                                <div class="grid grid-cols-1 hidden" id="my_private_ideas">
                                    <p class="w-full text-center font-semibold text-md text-gray-500 mb-3">Suas Ideias <strong>Privadas</strong></p>
                                    <div v-if="privateIdeasLoaded.data.length > 0">
                                        <div v-for="idea in privateIdeasLoaded.data" :key="idea.id" class="mx-2 mb-4" id="private_ideas_list">
                                            <!-- Alert "Destroy Idea" -->
                                            <div :id="`destroy_idea_${idea.id}_alert`" class="hidden mb-4 rounded-2xl container flex items-center text-white text-sm font-bold px-4 py-2 relative" role="alert">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <p :id="`destroy_idea_${idea.id}_alert_message`"></p>
                                                <button @click="closeDestroyAlert(idea.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                        <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </div>

                                            <!-- IDEAS -->
                                            <idea 
                                                :ideaId="idea.id"
                                                :title="idea.title"
                                                :description="idea.description"
                                                :joinRequestsCounter="0"
                                                :createdAt="idea.created_at"
                                                :updatedAt="idea.updated_at"
                                                :authorId="$page.props.user.id"
                                                :authorName="$page.props.user.name"
                                                :authorProfilePhoto="$page.props.user.profile_photo_url"
                                                :authorLastSeen="$page.props.user.last_seen"
                                                :isIdeaPrivate="true"
                                                :origin="$page.props.user.intention"
                                            ></idea>
                                        </div>
                                        <div v-if="privateIdeasLoaded.next_page_url != null" class="mx-2">
                                            <button @click="loadMoreRecords(2)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <div class="mx-2 shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                            Time Suitless
                                                        </span>
                                                        <span class="text-sm text-gray-500 text-center ml-2">
                                                            Já falei, não perde tempo não...
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Ideas Im interested in -->
                                <div class="grid grid-cols-1 hidden" id="ideas_im_interested">
                                    <p class="w-full text-center font-semibold text-md text-gray-500 mb-3">Ideias que te interessaram ;)</p>
                                    <div v-if="joinRequests.data.length > 0">
                                        <div v-for="joinRequest in joinRequestsLoaded.data" :key="joinRequest.id" class="mx-2 mb-4">

                                            <!-- IDEAS I WANT TO WORK ON -->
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
                                        <div v-if="joinRequests.next_page_url != null" class="mx-2">
                                            <button @click="loadMoreRecords(2)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                        </div>
                                    </div>
                                    <div v-else class="mx-2">
                                        <suitless-message-card
                                            :message="'Nada aqui... dê uma olhada nas ideias que estão rolando la na página principal!'">
                                        </suitless-message-card>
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
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton.vue'
    import JetDropdown from '@/Jetstream/Dropdown.vue'
    import moment from 'moment'
    import { Inertia } from '@inertiajs/inertia'
    import Idea from '../../Components/IdeaCard.vue'
    import SuitlessMessageCard from '../../Components/SuitlessMessageCard.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetInputError,
            JetButton,
            JetNavLink,
            JetDropdown,
            JetSecondaryButton,
            Idea,
            SuitlessMessageCard,
        },

        props: {
            publicIdeas: Object,
            privateIdeas: Object,
            joinRequests: Object,
        }, 

        data() {
            return {
                ideasLoaded: this.publicIdeas,
                privateIdeasLoaded: this.privateIdeas,
                joinRequestsLoaded: this.joinRequests,

                storeIdeaForm: this.$inertia.form({
                    method: 'POST',
                    idea_title: '',
                    idea_description: '',
                    isPrivate: 0,
                    errors: {}
                }),

                storeIdeaResponse: {
                    errors: []
                },

                editIdeaResponse: {
                    message: {
                        idea_id: null,
                        content: '',
                        color: '',
                    },
                    errors: []
                },

                destroyIdeaResponse: {
                    message: {
                        idea_id: null,
                        content: '',
                        color: '',
                    },
                    errors: []
                }
            }
        },

        methods: {
            errorFormat: function(errors) {
                var error = []

                for (const message in errors) {
                    error.push(Object.values(errors[message]))
                }

                return error
            },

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

            resize(e){
                e.target.style.height = 'auto'
                e.target.style.height = `${e.target.scrollHeight}px`
            },

            // STORE IDEA SECTION
            showAddCard: function(){
                document.getElementById('addIdea').classList.value += " transform translate-x-full transition duration-300"
                
                var addIdeaButtonClassValue = document.getElementById('addIdeaButton').classList.value
                document.getElementById('addIdeaButton').classList.value += " hidden"
                document.getElementById('storeIdeaButton').classList.value = addIdeaButtonClassValue

                addIdeaButtonClassValue.split('bg-suitless-orange')
                document.getElementById('cancelIdeaButton').classList.value = (
                    addIdeaButtonClassValue[0] + " " + addIdeaButtonClassValue[2]
                ) + " bg-white py-1 px-4 text-gray-500 font-semibold rounded-lg shadow-md hover:bg-gray-300"
                
                setTimeout(() => {
                    document.getElementById('addIdea').classList.value += " hidden"
                    document.getElementById('addIdeaCard').classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full"
                }, 300);
            },

            closeAddCard: function() {
                this.storeIdeaResponse.errors = []
                document.getElementById('addIdeaCard').classList.value += " transform -translate-x-full transition duration-300"
                
                var addIdeaButtonClassValue = document.getElementById('storeIdeaButton').classList.value
                document.getElementById('addIdeaButton').classList.value = addIdeaButtonClassValue

                document.getElementById('storeIdeaButton').classList.value = "hidden"
                document.getElementById('cancelIdeaButton').classList.value = "hidden"
                
                setTimeout(() => {
                    document.getElementById('addIdeaCard').classList.value = "hidden"
                    document.getElementById('addIdea').classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full"
                }, 300);
            },

            switchShowable(){
                return this.storeIdeaForm.isPrivate = !this.storeIdeaForm.isPrivate
            },

            storeIdea: function(){
                if(this.storeIdeaForm.idea_title.trim() != null || this.storeIdeaForm.idea_description.trim() != ''){
                    axios.post(route('api.storeIdea'), {
                        title: this.storeIdeaForm.idea_title,
                        description: this.storeIdeaForm.idea_description,
                        showable: this.storeIdeaForm.isPrivate
                    }).then(response => {
                        if(!response.data.errors){
                            this.closeAddCard()
                            
                            if(this.storeIdeaForm.isPrivate == true){
                                return Inertia.get(route(route().current(), {'show-private-ideas': true}))
                            }

                            return Inertia.get(route(route().current()))
                        } else {
                            this.storeIdeaForm.errors = this.errorFormat(response.data.errors)
                        }
                    })
                } else {
                    this.storeIdeaResponse.errors = this.errorFormat([{idea: 'Sua ideia está incompleta.'}])
                }
            },

            closeDestroyAlert(ideaId){
                document.getElementById(`destroy_idea_${ideaId}_alert`).classList.value += 'transform -translate-y-full transition duration-300'
                
                setTimeout(() => {
                    document.getElementById(`destroy_idea_${ideaId}_alert`).classList.value = 'hidden mb-2 rounded-2xl container flex items-center text-white text-sm font-bold p-2 relative'
                    document.getElementById(`destroy_idea_${ideaId}_alert_message`).textContent = null
                }, 300);
            },

            loadMoreRecords(dataType){
                // dataType = 1: Load more public ideas
                // dataType = 2: Load more private ideas
                // dataType = 3: Load more ideas I'm intrested in
                if(dataType === 1){
                    axios.get(this.ideasLoaded.next_page_url + `&loadMore=${dataType}`).then(response => {
                        this.ideasLoaded = {
                            ...response.data,
                            data: [...this.ideasLoaded.data, ...response.data.data]
                        }
                    })
                } else if(dataType === 2) {
                    axios.get(this.privateIdeasLoaded.next_page_url + `&loadMore=${dataType}`).then(response => {
                        this.privateIdeasLoaded = {
                            ...response.data,
                            data: [...this.privateIdeasLoaded.data, ...response.data.data]
                        }
                    })
                } else {
                    axios.get(this.joinRequestsLoaded.next_page_url + `&loadMore=${dataType}`).then(response => {
                        this.joinRequestsLoaded = {
                            ...response.data,
                            data: [...this.joinRequestsLoaded.data, ...response.data.data]
                        }
                    })
                }
            },

            seeIdea(ideaId){
                Inertia.get(route('seeIdea', ideaId))
            },

            closeErrorAlert(){
                document.getElementById('store_idea_error_alert').classList.value += ' transform -translate-y-full transition duration-300'
                
                setTimeout(() => {
                    document.getElementById('store_idea_error_alert').classList.value = 'hidden my-3 rounded-2xl shadow-lg container flex items-center bg-red-500 text-white text-sm font-bold p-2 relative'
                    this.storeIdeaForm.errors = {}
                }, 150);
            },

            showPublicIdeas(){
                // Hide 'my_private_ideas' if its showing
                if(!document.getElementById('my_private_ideas').classList.contains('hidden')){
                    document.getElementById('my_private_ideas').classList.value += ' transform translate-x-full transition duration-300'

                    setTimeout(() => {
                        document.getElementById('my_private_ideas').classList.value = 'grid grid-cols-1 hidden'
                    }, 300)

                } else if(!document.getElementById('ideas_im_interested').classList.contains('hidden')){
                    // Hide 'ideas_im_interested' if its showing
                    document.getElementById('ideas_im_interested').classList.value += ' transform -translate-x-full transition duration-300'

                    setTimeout(() => {
                        document.getElementById('ideas_im_interested').classList.value = 'grid grid-cols-1 hidden'
                    }, 300)
                }

                // Show 'my_public_ideas' if its hidden
                if(document.getElementById('my_public_ideas').classList.contains('hidden')){
                    setTimeout(() => {
                        document.getElementById('my_public_ideas').classList.remove('hidden')
                    }, 300)
                }

                // Change the text color of the active button
                if(document.getElementById('show_privates_button').children[0].classList.contains('text-indigo-500')){
                    document.getElementById('show_privates_button').children[0].classList.replace('text-indigo-500', 'text-gray-500')
                    document.getElementById('show_privates_button').children[0].classList.remove('font-semibold')

                } else if(document.getElementById('show_interested_ideas_button').children[0].classList.contains('text-indigo-500')){
                    document.getElementById('show_interested_ideas_button').children[0].classList.replace('text-indigo-500', 'text-gray-500')
                    document.getElementById('show_interested_ideas_button').children[0].classList.remove('font-semibold')
                }

                document.getElementById('show_publics_button').children[0].classList.replace('text-gray-500', 'text-indigo-500')
                document.getElementById('show_publics_button').children[0].classList.add('font-semibold', 'text-lg')
            },

            showPrivateIdeas(){
                // Hide 'my_public_ideas' if its showing
                if(!document.getElementById('my_public_ideas').classList.contains('hidden')){
                    document.getElementById('my_public_ideas').classList.value += ' transform -translate-x-full transition duration-300'

                    setTimeout(() => {
                        document.getElementById('my_public_ideas').classList.value = 'grid grid-cols-1 hidden'
                    }, 300)

                } else if(!document.getElementById('ideas_im_interested').classList.contains('hidden')){
                    // Hide 'ideas_im_interested' if its showing
                    document.getElementById('ideas_im_interested').classList.value += ' transform translate-x-full transition duration-300'

                    setTimeout(() => {
                        document.getElementById('ideas_im_interested').classList.value = 'grid grid-cols-1 hidden'
                    }, 300)
                }

                // Show 'my_private_ideas' if its hidden
                if(document.getElementById('my_private_ideas').classList.contains('hidden')){
                    setTimeout(() => {
                        document.getElementById('my_private_ideas').classList.remove('hidden')
                    }, 300)
                }

                // Change the text color of the active button
                if(document.getElementById('show_publics_button').children[0].classList.contains('text-indigo-500')){
                    document.getElementById('show_publics_button').children[0].classList.replace('text-indigo-500', 'text-gray-500')
                    document.getElementById('show_publics_button').children[0].classList.remove('font-semibold')

                } else if(document.getElementById('show_interested_ideas_button').children[0].classList.contains('text-indigo-500')){
                    document.getElementById('show_interested_ideas_button').children[0].classList.replace('text-indigo-500', 'text-gray-500')
                    document.getElementById('show_interested_ideas_button').children[0].classList.remove('font-semibold')
                }

                document.getElementById('show_privates_button').children[0].classList.replace('text-gray-500', 'text-indigo-500')
                document.getElementById('show_privates_button').children[0].classList.add('font-semibold', 'text-lg')
            },

            showIdeasImInterested(){
                // Hide 'my_public_ideas' if its showing
                if(!document.getElementById('my_public_ideas').classList.contains('hidden')){
                    document.getElementById('my_public_ideas').classList.value += ' transform translate-x-full transition duration-300'

                    setTimeout(() => {
                        document.getElementById('my_public_ideas').classList.value = 'grid grid-cols-1 hidden'
                    }, 300)
                } else if(!document.getElementById('my_private_ideas').classList.contains('hidden')){
                    // Hide 'my_private_ideas' if its showing
                    document.getElementById('my_private_ideas').classList.value += ' transform -translate-x-full transition duration-300'

                    setTimeout(() => {
                        document.getElementById('my_private_ideas').classList.value = 'grid grid-cols-1 hidden'
                    }, 300)
                }

                // Show 'ideas_im_interested' if its hidden
                if(document.getElementById('ideas_im_interested').classList.contains('hidden')){
                    setTimeout(() => {
                        document.getElementById('ideas_im_interested').classList.remove('hidden')
                    }, 300)
                }

                // Change the text color of the active button
                if(document.getElementById('show_publics_button').children[0].classList.contains('text-indigo-500')){
                    document.getElementById('show_publics_button').children[0].classList.replace('text-indigo-500', 'text-gray-500')
                    document.getElementById('show_publics_button').children[0].classList.remove('font-semibold')
                
                } else if(document.getElementById('show_privates_button').children[0].classList.contains('text-indigo-500')){
                    document.getElementById('show_privates_button').children[0].classList.replace('text-indigo-500', 'text-gray-500')
                    document.getElementById('show_privates_button').children[0].classList.remove('font-semibold')
                }

                document.getElementById('show_interested_ideas_button').children[0].classList.replace('text-gray-500', 'text-indigo-500')
                document.getElementById('show_interested_ideas_button').children[0].classList.add('font-semibold', 'text-lg')
            }
        },

        mounted(){
            if(window.location.href.includes('show-private-ideas=1')){
                document.getElementById('show_privates_button').children[0].classList.replace('text-gray-500', 'text-indigo-500')
                document.getElementById('show_privates_button').children[0].classList.add('font-semibold', 'text-lg')

                document.getElementById('my_public_ideas').classList.add('hidden')
                document.getElementById('my_private_ideas').classList.remove('hidden')

            } else if(window.location.href.includes('show-interested-ideas=1')) {
                document.getElementById('show_interested_ideas_button').children[0].classList.replace('text-gray-500', 'text-indigo-500')
                document.getElementById('show_interested_ideas_button').children[0].classList.add('font-semibold', 'text-lg')

                document.getElementById('my_public_ideas').classList.add('hidden')
                document.getElementById('my_private_ideas').classList.add('hidden')
                document.getElementById('ideas_im_interested').classList.remove('hidden')

            } else {
                document.getElementById('show_publics_button').children[0].classList.replace('text-gray-500', 'text-indigo-500')
                document.getElementById('show_publics_button').children[0].classList.add('font-semibold', 'text-lg')
            }
        }
    })
</script>

<style>
    .idea_description{
        box-sizing: border-box;
    }
    
    input[type=checkbox], input[type=radio] {
        visibility: hidden;
    }

    .checkbox-showable {
        width: 30px;
        height: 15px;
        background: #555;
        margin: 20px 10px;
        position: relative;
        border-radius: 25px;
    }
    .checkbox-showable label {
        display: block;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        transition: all .3s ease;
        cursor: pointer;
        position: absolute;
        top: -2px;
        left: -3px;
        background: #ccc;
    }
    
    .checkbox-showable input[type=checkbox]:checked + label {
        left: 14px;
    }
</style>