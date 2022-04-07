<template>
    <app-layout title="Admin">
        <div class="max-w-7xl mx-auto"> 
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 pt-3 mt-20 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="mb-1 mt-8">
                                <div class="w-full p-2 mt-4 flex inline-flex items-center">
                                    <button @click="redirectBack()" class="bg-gray-200 p-1 rounded-full flex items-center">
                                        <div class="flex inline-flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                            </svg>
                                        </div>
                                        <span class="text-gray-500 font-semibold mx-2">Admin Home</span>
                                    </button>
                                </div>
                            </div>

                            <div class="w-full px-2 flex items-center font-semibold text-md text-gray-500">
                                Feedbacks - ({{ feedbackCounter }})
                            </div>

                            <div class="flex flex-col mb-10">
                                <div class="grid grid-cols-1 mb-3">
                                    <!-- USERS CARD -->
                                    <div v-for="user in usersLoaded.data" :key="user.id" class="my-2 mx-2 sm:mx-3 md:mx-3 lg:mx-3">
                                        <div class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full">
                                            <div class="flex items-center justify-between mb-6">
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
                                            </div>
                                            
                                            <div class="mb-4">
                                                <p class="px-2 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Experiência: {{ user.feedback_experience }}
                                                </p>
                                                <hr class="my-1">
                                                <p class="px-2 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Sobre as pesquisas: {{ user.feedback_about_finder }}
                                                </p>
                                                <hr class="my-1">
                                                <p class="px-2 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Sobre a administração das parcerias: {{ user.feedback_about_partners }}
                                                </p>
                                                <hr class="my-1">
                                                <p class="px-2 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Sobre o resultado das pesquisas: {{ user.feedback_finder_result }}
                                                </p>
                                                <hr class="my-1">
                                                <p class="px-2 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Sobre o chat: {{ user.feedback_about_chat }}
                                                </p>
                                                <hr class="my-1">
                                                <p class="px-2 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Recomendação (1 - Nunca / 5 - Muito): {{ user.feedback_recomendation }}
                                                </p>
                                            </div>
                                            <span class=" text-sm text-gray-500 dark:text-white ml-2">
                                                {{ formatDate(user.feedback_date) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div v-if="usersLoaded.next_page_url" class="mx-2">
                                        <button @click="loadMorePartners" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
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
    import moment from 'moment';
    import { Inertia } from '@inertiajs/inertia';

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
        },

        props: {
            users: Object, // paginated
            feedbackCounter: Number
        },

        data() {
            return {
                usersLoaded: this.users
            }
        },

        methods: {
            redirectBack: function() {
                Inertia.get(route('admin.index'))
            },

            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - H:m:ss");
                }
            },

            loadMoreUsers: function(){
                if(this.usersLoaded.next_page_url !== null){
                    axios.get(this.usersLoaded.next_page_url).then(response => {
                        this.usersLoaded = {
                            ...response.data,
                            data: [...this.usersLoaded.data, ...response.data.data]
                        }
                    })
                }
            }
        },
    })
</script>
