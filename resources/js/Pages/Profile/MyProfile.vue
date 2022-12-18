<template>
    <app-layout title="Meu Perfil">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 mt-20 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <div class="shadow-md rounded-2xl mb-3 p-3 bg-white mx-2">
                                    <div class="w-full">
                                        <div class="flex items-center">
                                            <img :src="user.profile_photo_url" :alt="user.name" class="h-20 w-20 rounded-full inline-block object-cover flex-shrink-0">
                                            <div class="flex flex-col">
                                                <span class="font-bold text-xl text-black ml-2">
                                                    {{ user.name }}
                                                </span>
                                                <div v-if="user.role != null">
                                                    <span class="text-sm text-gray-500 ml-2">
                                                        {{ user.role }}(a)
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="w-full mt-4 mx-2">
                                            <p class="text-base text-gray-500 ml-2">
                                                {{ user.bio }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- <a href="#" v-scroll-to="'#element'">Scroll to #element</a> -->

                                <!-- OCCUPATION AREAS SECTION -->
                                <OccupationArea :user-occupation-areas="userOccupationAreas"/>
                                <hr class="border border-gray-100">

                                <!-- EXPERIENCES SECTION -->
                                <Experiences :user-experiences="userExperiences"/>
                                <hr class="border border-gray-100">

                                <!-- GRADUATIONS SECTION -->
                                <Graduations :user-graduations="userGraduations"/>

                                <!-- <div id="element">
                                    Hi. I'm #element.
                                </div> -->

                                <!-- IDEAS SECTION -->
                                <!-- <hr class="border border-gray-100">
                                <div class="w-full ml-4">
                                    <p class="text-base">
                                        Ideias
                                    </p>
                                </div>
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
                                            :authorId="$page.props.user.id"
                                            :authorName="$page.props.user.name"
                                            :authorProfilePhoto="$page.props.user.profile_photo_url"
                                            :authorLastSeen="$page.props.user.last_seen"
                                        ></idea>
                                    </div>
                                    <div v-if="userIdeasLoaded.next_page_url != null" class="mx-2">
                                        <button @click="goToMyIdeas()" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                    </div>
                                </div>
                                <div v-else class="w-full mt-2">
                                    <p class="w-full text-center text-gray-500">Ainda não adicionou</p>
                                </div> -->

                                <!-- Interested Ideas -->
                                <!-- <div class="w-full mt-6">
                                    <p class="text-base font-semibold mx-2 text-gray-600">
                                        Ideias que esse usuário tem interesse
                                    </p>
                                </div> -->

                                <!-- Ideas -->
                                <!-- <div v-if="userJoinRequestsLoaded.data.length > 0">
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
                                        <button @click="goToMyIdeas()" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                    </div>
                                </div>
                                <div v-else class="w-full mt-2">
                                    <p class="w-full text-center text-gray-500">Ainda não se interessou por nenhuma</p>
                                </div> -->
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
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetDropdown from '@/Jetstream/Dropdown.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import axios from 'axios';
    import { Inertia } from '@inertiajs/inertia'
    import Idea from '@/Components/Ideas/IdeaCard.vue'
    import OccupationArea from './Components/OccupationArea/Index.vue';
    import Experiences from './Components/Experiences/Index.vue';
    import Graduations from './Components/Graduations/Index.vue';

    export default defineComponent({
        components: {
            AppLayout,
            JetInputError,
            JetDropdown,
            JetButton,
            Idea,
            OccupationArea,
            Experiences,
            Graduations
        },
        data() {
            return {
                userIdeasLoaded: this.userIdeas,
                userJoinRequestsLoaded: this.userJoinRequests,
            }
        },
        props: {
            user: Object,
            userIdeas: Object,
            userJoinRequests: Object,
            userOccupationAreas: Object,
            userExperiences: Object,
            userGraduations: Object,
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
            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },

            closeEditAlert(graduationId){
                document.getElementById(`alert_edit_grad_${graduationId}`).classList.value += " transform -translate-y-full transition duration-300"

                setTimeout(() => {
                    this.editGradActionResponse.grduation_id = null
                    this.editGradActionResponse.message = ''
                    this.editGradActionResponse.color = ''
                }, 150);
            },

            // Methods Related to "DESTROY GRADUATION"
            destroyGradCard(graduationId){
                document.getElementById(`graduation_${graduationId}_card`).classList.value += " transform translate-x-full transition duration-300"

                setTimeout(() => {
                    document.getElementById(`graduation_${graduationId}_card`).classList.value += " hidden"
                    document.getElementById(`destroy_graduation_${graduationId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mb-4"
                }, 300);
            },

            destroyGrad: function(gradId) {
                axios.delete(route('api.destroyGrad', gradId), {
                    preserveScroll: true
                }).then(response => {
                    if(!response.data.errors){
                        this.closeDestroyGradCard(gradId, 'destroyGradMethod')

                        this.destroyGradActionResponse.graduation_id = gradId
                        this.destroyGradActionResponse.message = response.data.message
                        this.destroyGradActionResponse.color = 'bg-green-400'
                    } else {
                        this.destroyGradActionResponse.graduation_id = gradId
                        this.destroyGradActionResponse.message = response.data.errors
                        this.destroyGradActionResponse.color = 'bg-red-400'

                        this.closeDestroyGradCard(gradId, 'profile')
                    }
                })
            },

            closeDestroyGradCard(graduationId, origin = 'profile') {
                document.getElementById(`destroy_graduation_${graduationId}_card`).classList.value += " transform -translate-x-full transition duration-300"

                setTimeout(() => {
                    document.getElementById(`destroy_graduation_${graduationId}_card`).classList.value += " hidden"

                    if(origin == 'profile'){
                        document.getElementById(`graduation_${graduationId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mb-4"
                    }
                }, 300);
            },

            closeDestroyGradAlert(graduationId){
                document.getElementById(`alert_destroy_grad_${graduationId}`).classList.value += " transform -translate-y-full transition duration-300"

                setTimeout(() => {
                    this.destroyGradActionResponse.graduation_id = null
                    this.destroyGradActionResponse.message = ''
                    this.destroyGradActionResponse.color = ''
                }, 150);
            },

            goToMyIdeas(){
                return Inertia.get(route('my-ideas'))
            },

            seeIdea(ideaId){
                Inertia.get(route('seeIost', ideaId))
            }
        },
    })
</script>
