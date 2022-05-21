<template>
    <app-layout :title="ideaFound.title">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mt-12 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col">
                                <div class="grid grid-cols-1 mt-12">
                                    <div class="w-full p-2 mt-8 flex inline-flex items-center">
                                        <button @click="redirectBack()" class="bg-gray-200 p-1 rounded-full flex items-center">
                                            <div class="flex inline-flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                                </svg>
                                            </div>
                                        </button>
                                    </div>
                                    <div class="flex flex-col flex-wrap sm:flex-row">
                                        <div class="w-full mt-2">

                                            <!-- Idea FOUND -->
                                            <div class="mb-4 mx-2">
                                                <div v-if="ideaFound">
                                                    <!-- Alert "Destroy Idea" -->
                                                    <div v-if="destroyIdeaActionResponse.message && destroyIdeaActionResponse.idea_id == ideaFound.id" 
                                                        :id="`alert_destroy_idea`" 
                                                        :class="'mb-4 rounded-2xl container ' + destroyIdeaActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" role="alert">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <p>
                                                            {{ destroyIdeaActionResponse.message }}
                                                        </p>
                                                        <button @click="closeDestroyAlert()" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                                <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </div>

                                                    <!-- Idea -->
                                                    <idea
                                                        :authorId="ideaFound.author.id"
                                                        :authorName="ideaFound.author.name"
                                                        :authorProfilePhoto="ideaFound.author.profile_photo_url"
                                                        :createdAt="ideaFound.created_at"
                                                        :updatedAt="ideaFound.updated_at"
                                                        :isIdeaPrivate="ideaFound.showable === 0 ? false : true"
                                                        :ideaId="ideaFound.id"
                                                        :title="ideaFound.title"
                                                        :description="ideaFound.description"
                                                        :joinRequests="ideaFound.join_requests"
                                                        :joinRequestsCounter="ideaFound.join_requests.length"
                                                        :origin="$page.props.user.intention"
                                                        :usersAssigned="usersAssigned">
                                                    </idea>

                                                    <!-- DELETED ALERT CARD -->
                                                    <div class="hidden" id="deleted_idea_alert">
                                                        <suitless-message-card :message="'Essa ideia não existe mais...'"></suitless-message-card>
                                                    </div>
                                                </div>
                                                <div v-else>
                                                    <div class="shadow-md rounded-2xl mb-4 p-4 bg-white dark:bg-gray-700">
                                                        <div class="flex items-center justify-between mb-4">
                                                            <div class="flex items-center">
                                                                <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        Time Suitless
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="w-full">
                                                            <p class="text-base px-2">
                                                                Ops, esse post não está mais disponível... <jet-nav-link @click="goToHome()" class="text-base hover:text-gray-300">Volte ao feed</jet-nav-link> !
                                                            </p>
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
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetDropdown from '@/Jetstream/Dropdown.vue'
    import moment from 'moment';
    import { Inertia } from '@inertiajs/inertia'
    import Idea from '@/Components/Ideas/IdeaCard.vue'
    import SuitlessMessageCard from '@/Components/SuitlessMessageCard.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetNavLink,
            JetDropdown,
            Idea,
            SuitlessMessageCard,
        },

        props: {
            ideaFound: Object,
            usersAssigned: Object,
            previousRoute: String,
        },

        data() {
            return {
                editIdeaForm: this.$inertia.form({
                    method: '_PUT',
                    conteudo_editado: '',
                    errors: '',
                }),

                editIdeaActionResponse: {
                    idea_id: null,
                    message: '',
                    color: ''
                },

                destroyIdeaActionResponse: {
                    idea_id: null,
                    message: '',
                    color: ''
                },
            }
        },

        methods: {
            formatDate: function(current, previous) {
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

            redirectBack(){
                if(this.previousRoute == 'get-userPage'){
                    Inertia.get(route(this.previousRoute, this.ideaFound.author.name.replaceAll(' ', '_') + '_' + this.ideaFound.user_id))
                } else {
                    Inertia.get(route(this.previousRoute))
                }
            },

            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },
        },

        mounted() {
            if(this.ideaFound && this.ideaFound.join_requests.length > 0){
                this.ideaFound.join_requests.filter(join_request => {
                    if(join_request.user_id == this.$page.props.user.id){
                        var join_button_svg = document.getElementById(`idea_${this.ideaFound.id}_join_button`)
                        join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-red-500"
                        join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
                        join_button_svg.children[1].textContent = "Mudei de ideia"
                    }
                })
            }
        }
    })
</script>
