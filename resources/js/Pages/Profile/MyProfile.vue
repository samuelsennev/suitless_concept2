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
                                <hr class="border border-gray-100"/>

                                <!-- EXPERIENCES SECTION -->
                                <Experiences :user-experiences="userExperiences"/>
                                <hr class="border border-gray-100"/>

                                <!-- GRADUATIONS SECTION -->
                                <Graduations :user-graduations="userGraduations"/>
                                <hr class="border border-gray-100"/>

                                <!-- IDEAS SECTION -->
                                <Ideas :ideas="userIdeas"/>
                                <hr class="border border-gray-100"/>

                                <!-- Interested Ideas -->
                                <InterestedIdeas :ideas="userJoinRequests"/>
                                <hr class="border border-gray-100"/>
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
    import Ideas from './Components/Ideas/Index.vue';
    import InterestedIdeas from './Components/InterestedIdeas/Index.vue'
    import OccupationArea from './Components/OccupationArea/Index.vue';
    import Experiences from './Components/Experiences/Index.vue';
    import Graduations from './Components/Graduations/Index.vue';

    export default defineComponent({
        components: {
            AppLayout,
            JetInputError,
            JetDropdown,
            JetButton,
            OccupationArea,
            Experiences,
            Graduations,
            Ideas,
            InterestedIdeas,
        },
        props: {
            user: Object,
            userIdeas: Object,
            userJoinRequests: Object,
            userOccupationAreas: Object,
            userExperiences: Object,
            userGraduations: Object,
        },
        data() {
            return {
                userJoinRequestsLoaded: this.userJoinRequests,
            }
        },
        methods: {
            seeAll(content){
                console.log("seeAll: " + content)
            },
            goToMyIdeas(){
                return Inertia.get(route('my-ideas'))
            },
        },
    })
</script>
