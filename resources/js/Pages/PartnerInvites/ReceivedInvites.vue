<template>
    <app-layout title="Parcerias">
        <template #header>
            <h2 class="font-semibold text-lg text-gray-800 leading-tight flex">
                <a :href="route('home')" class="hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg> 
                </a>
                /
                <a :href="route('show-partners')" class="hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </a>
                /
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                </svg>
                <p class="ml-2">Convites Recebidos</p>
            </h2>
        </template> 

        <div class="max-w-lg mx-auto mt-4">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="w-full mx-2 p-2 flex inline-flex items-center">
                            <a :href="route('show-partners')" class="bg-gray-200 p-2 rounded-2xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                            </a>
                        </div>
                        <div class="pb-3 mb-6 pt-2 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col">
                                <div class="grid grid-cols-1">
                                    <div v-if="received_invites.data.length > 0">
                                        <div class="mx-2 sm:mx-3 md:mx-3 lg:mx-3 mb-6">
                                            <div class="w-full bg-white rounded-2xl shadow-md">
                                                <!-- SEARCH PARTNERS FORM -->
                                                <form class="p-2 text-md" v-on:submit.prevent="searchPartnerInvites">
                                                    <p v-if="searchPartnerReceivedInvitesMessage.error" class="mb-3 my-auto text-center font-semibold rounded-full text-red-600"> {{ searchPartnerReceivedInvitesMessage.error }} </p>
                                                    <div class="mt-2 w-full inline-flex rounded-full mr-2">
                                                        <div class="bg-gray-200 rounded-l-full">
                                                            <div class="py-2 px-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="#6b7280">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                                </svg>
                                                            </div>
                                                        </div>
                                                        <div class="w-full rounded-r-full bg-gray-200 flex items-center">
                                                            <input class="w-10/12 border-transparent focus:border-transparent focus:ring-0 rounded-r-full bg-gray-200" type="text" name="search_user" id="search_user" placeholder="Nome">
                                                            <button type="submit" class="w-2/12 h-full rounded-r-full hover:cursor-pointer">
                                                                <svg class="stroke-cyan-500 w-6 h-6 float-right mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- PARTNERS FOUND CARD -->
                                        <div id="partnersFound">
                                            <p v-if="searchPartnerReceivedInvitesMessage.message" class="w-full px-2 mx-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                                {{ searchPartnerReceivedInvitesMessage.message }}
                                            </p>
                                            <div v-if="received_invites_found.length > 0">
                                                <div v-for="user in received_invites_found" :key="user.id" class="mx-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                                    <a :href="route('get-userPage', user.name.replaceAll(' ', '_'))" target="_blank">
                                                        <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full hover:cursor-pointer hover:bg-gray-200">
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                    <div class="flex flex-col">
                                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                            {{ user.name }}
                                                                        </span>
                                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            {{ user.bio }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <div v-if="user.role != null">
                                                                    <div class="flex items-center">
                                                                        <div class="p-2 bg-gray-200 rounded-xl shadow-md text-sm sm:text-base md:text-base lg:text-base">
                                                                            {{ user.role }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <div class="flex flex-col">
                                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                            {{ user.invite_message }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="text-xs mt-3 text-gray-500 dark:text-white ml-2">
                                                                Data do convite: {{ formatDate(user.received_at) }}
                                                            </p>
                                                        </div>
                                                    </a>
                                                </div>
                                                <hr class="my-3 border">
                                            </div>
                                        </div>

                                        <!-- PARTNERS CARD -->
                                        <div v-for="user in loaded_received_invites.data" :key="user.id" class="mx-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                            <a :href="route('get-userPage', user.name.replaceAll(' ', '_'))" target="_blank">
                                                <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full hover:cursor-pointer hover:bg-gray-200">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                            <div class="flex flex-col">
                                                                <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                    {{ user.name }}
                                                                </span>
                                                                <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                    {{ user.bio }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div v-if="user.role != null">
                                                            <div class="flex items-center">
                                                                <div class="p-2 bg-gray-200 rounded-xl shadow-md text-sm sm:text-base md:text-base lg:text-base">
                                                                    {{ user.role }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="w-full flex items-center justify-between my-5">
                                                        <div class="flex items-center">
                                                            <div class="flex flex-col mx-2">
                                                                <span class="w-full text-md text-gray-500">
                                                                    {{ user.invite_message }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <p class="text-xs mt-3 text-gray-500 dark:text-white ml-2">
                                                        Data do convite: {{ formatDate(user.received_at) }}
                                                    </p>
                                                </div>
                                            </a>
                                        </div>
                                        <div v-if="loaded_received_invites.data.length < loaded_received_invites.total" class="mx-2">
                                            <button @click="loadMoreReceivedInvites" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <div class="mx-2 shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700">
                                            <div class="flex items-center justify-between mb-6">
                                                <div class="flex items-center">
                                                    <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                            Time Suitless
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="flex items-center justify-between mb-4 mx-auto">
                                                <span class="text-base text-gray-500 text-center">
                                                    Não consegui encontrar nenhum convite :(
                                                </span>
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
    import JetInputError from '@/Jetstream/InputError.vue'
    import moment from 'moment';

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetInputError
        },

        props: {
            received_invites: Object, // paginated
        },

        data() {
            return {
                loaded_received_invites: this.received_invites,

                searchPartnerReceivedInvitesMessage: {
                    message: "",
                    error: "",
                },

                received_invites_found: [],
            }
        },

        methods: {
            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY");
                }
            },

            searchPartners: function(){
                this.received_invites_found = []
                var userName = document.getElementById('search_user').value
                userName = userName.trim()
                if(userName == ""){
                    this.searchPartnerReceivedInvitesMessage.error = "Você precisa digitar alguma coisa"
                } else {
                    const user = this.loaded_received_invites.data.filter((user) => {
                        if(user.name.includes(userName)) {
                            document.getElementById('search_user').value = ""
                            this.received_invites_found.push(user)

                            this.searchPartnerReceivedInvitesMessage.message = `Encontrei essas pessoas com: "${userName}"`
                        } else {
                            this.searchPartnerReceivedInvitesMessage.message = `Não encontrei ninguém com: "${userName}"`
                        }
                    })
                    this.searchPartnerReceivedInvitesMessage.error = ""
                }
            },

            loadMoreReceivedInvites: function(){
                if(this.loaded_received_invites.next_page_url !== null){
                    axios.get(this.loaded_received_invites.next_page_url).then(response => {
                        this.loaded_received_invites = {
                            ...response.data,
                            data: [...this.loaded_received_invites.data, ...response.data.data]
                        }
                    })
                }
            }
        },
    })
</script>