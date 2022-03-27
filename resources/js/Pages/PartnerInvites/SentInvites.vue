<template>
    <app-layout title="Parcerias">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 mt-20 md:pt-0 md:pr-0 md:pl-0">
                            <div class="w-full mx-2 p-2 mt-12 flex inline-flex items-center">
                                <jet-nav-link :href="route('show-partners')" class="bg-gray-200 pb-1 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                    </svg>
                                </jet-nav-link>
                            </div>
                            <div class="flex flex-col">
                                <div class="grid grid-cols-1">
                                    <div v-if="sent_invites.data.length > 0">
                                        <!-- PARTNERS CARD -->
                                        <div v-for="user in loaded_sent_invites.data" :key="user.id" class="mx-2 mb-4">
                                            <jet-nav-link :href="route('get-userPage', user.name.replaceAll(' ', '_'))" target="_blank" class="w-full">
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
                                                    <p class="text-xs mt-3 text-gray-500 dark:text-white ml-2">
                                                        Data do convite: {{ formatDate(user.sent_at) }}
                                                    </p>
                                                </div>
                                            </jet-nav-link>
                                        </div>
                                        <div v-if="loaded_sent_invites.next_page_url != null" class="mx-2">
                                            <button @click="loadMoreSentInvites" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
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
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetInputError from '@/Jetstream/InputError.vue'
    import moment from 'moment';

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetNavLink,
            JetInputError
        },

        props: {
            sent_invites: Object, // paginated
        },

        data() {
            return {
                loaded_sent_invites: this.sent_invites,

                searchPartnerReceivedInvitesMessage: {
                    message: "",
                    error: "",
                },

                sent_invites_found: [],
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
                this.sent_invites_found = []
                var userName = document.getElementById('search_user').value
                userName = userName.trim()
                if(userName == ""){
                    this.searchPartnerReceivedInvitesMessage.error = "Você precisa digitar alguma coisa"
                } else {
                    const user = this.loaded_sent_invites.data.filter((user) => {
                        if(user.name.includes(userName)) {
                            document.getElementById('search_user').value = ""
                            this.sent_invites_found.push(user)

                            this.searchPartnerReceivedInvitesMessage.message = `Encontrei essas pessoas com: "${userName}"`
                        } else {
                            this.searchPartnerReceivedInvitesMessage.message = `Não encontrei ninguém com: "${userName}"`
                        }
                    })
                    this.searchPartnerReceivedInvitesMessage.error = ""
                }
            },

            loadMoreSentInvites: function(){
                if(this.loaded_sent_invites.next_page_url !== null){
                    axios.get(this.loaded_sent_invites.next_page_url).then(response => {
                        this.loaded_sent_invites = {
                            ...response.data,
                            data: [...this.loaded_sent_invites.data, ...response.data.data]
                        }
                    })
                }
            }
        },
    })
</script>