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

                                <!-- OCCUPATION AREAS SECTION -->
                                <OccupationArea :user-occupation-areas="userOccupationAreas"/>
                                <hr class="border border-gray-100">

                                <!-- EXPERIENCES SECTION -->
                                <Experiences :user-experiences="userExperiences"/>
                                <hr class="border border-gray-100">

                                <!-- GRADUATIONS SECTION -->
                                <Graduations :user-graduations="userGraduations"/>
                                <hr class="border border-gray-100">

                                <!-- IDEAS SECTION -->
                                <!-- <UserIdeas :user-ideas="userIdeas"/> -->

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
    import { defineComponent } from 'vue';
    import AppLayout from '@/Layouts/AppLayout.vue';
    import JetInputError from '@/Jetstream/InputError.vue';
    import JetDropdown from '@/Jetstream/Dropdown.vue';
    import JetButton from '@/Jetstream/Button.vue';
    import { Inertia } from '@inertiajs/inertia';
    import UserIdeas from '@/Components/Ideas/Index.vue';
    import OccupationArea from './Components/OccupationArea/Index.vue';
    import Experiences from './Components/Experiences/Index.vue';
    import Graduations from './Components/Graduations/Index.vue';

    export default defineComponent({
        components: {
            AppLayout,
            JetInputError,
            JetDropdown,
            JetButton,
            UserIdeas,
            OccupationArea,
            Experiences,
            Graduations,
        },
        data() {
            return {
                // userIdeasLoaded: this.userIdeas,
                // userJoinRequestsLoaded: this.userJoinRequests,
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
            goToMyIdeas(){
                return Inertia.get(route('my-ideas'))
            },

            // seeIdea(ideaId){
            //     Inertia.get(route('seeIost', ideaId))
            // }
        },
    })
</script>
