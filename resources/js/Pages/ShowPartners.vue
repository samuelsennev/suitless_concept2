<template>
    <app-layout title="Parcerias">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 mt-20 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <p class="w-full px-2 mx-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                    Convites
                                </p>
                                <div class="grid grid-cols-2">
                                    <!-- Received Invites -->
                                    <div class="mx-2 sm:mx-2 md:mx-3 lg:mx-3 mb-5">
                                        <jet-nav-link :href="route('show-received-invites')" class="w-full inline-flex bg-white rounded-2xl shadow-md">
                                            <div class="p-2 w-full flex items-center justify-between">
                                                <p class="mx-2 text-base">Recebidos</p>
                                                <span v-if="$page.props.user.partner_notifications" class="mr-2 w-2 h-2 rounded-full" style="background-color: #FF7247"></span>
                                            </div>
                                        </jet-nav-link>
                                    </div>

                                    <!-- Sent Invites -->
                                    <div class="mx-2 sm:mx-2 md:mx-3 lg:mx-3 mb-5">
                                        <jet-nav-link :href="route('show-sent-invites')" class="w-full inline-flex bg-white rounded-2xl shadow-md">
                                            <div class="p-2 w-full">
                                                <p class="mx-2 text-base">Enviados</p>
                                            </div>
                                        </jet-nav-link>
                                    </div>
                                </div>

                                <p class="w-full px-2 mx-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                    Seus Parceiros
                                </p>
                                <div v-if="partnersLoaded.data.length > 0">
                                    <div class="grid grid-cols-1 mb-6">
                                        <div class="mx-2 sm:mx-3 md:mx-3 lg:mx-3 mb-3">
                                            <div class="w-full bg-white rounded-2xl shadow-md">
                                                <!-- SEARCH PARTNERS FORM -->
                                                <form class="p-2 text-md" v-on:submit.prevent="searchPartners">
                                                    <p v-if="searchPartnerMessage.error" class="my-auto text-center text-sm font-semibold rounded-full text-red-600"> {{ searchPartnerMessage.error }} </p>
                                                    <div class="mt-2 w-full inline-flex rounded-full mr-2">
                                                        <div class="bg-gray-200 rounded-l-full">
                                                            <div class="py-2 px-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="#6b7280">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                                </svg>
                                                            </div>
                                                        </div>
                                                        <div class="w-full rounded-r-full bg-gray-200 flex items-center">
                                                            <input class="w-10/12 border-transparent focus:border-transparent focus:ring-0 rounded-r-full bg-gray-200" type="text" name="search_partner" id="search_partner" placeholder="Nome" style="text-transform: capitalize">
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
                                            <p v-if="searchPartnerMessage.message" class="w-full px-2 mx-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                                {{ searchPartnerMessage.message }}
                                            </p>
                                            <div v-if="partnersFound.length > 0">
                                                <div v-for="partner in partnersFound" :key="partner.id" class="mx-1 mb-4">
                                                    <jet-nav-link :href="route('get-userPage', partner.name.replaceAll(' ', '_'))" class="w-full" target="_blank">
                                                        <div class="w-full shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 hover:cursor-pointer hover:bg-gray-200">
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <img :src="partner.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                                    <div class="flex flex-col">
                                                                        <jet-nav-link :href="route('get-userPage', partner.name.replaceAll(' ', '_'))" class="font-bold text-md text-black dark:text-white ml-1">
                                                                            {{ partner.name }}
                                                                        </jet-nav-link> 
                                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            {{ partner.bio }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <div v-if="partner.role != null">
                                                                    <div class="flex items-center">
                                                                        <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                            {{ partner.role }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="text-xs mt-3 text-gray-500 dark:text-white ml-2">
                                                                Parceiros desde: {{ formatDate(partner.partners_since) }}
                                                            </p>
                                                        </div>
                                                    </jet-nav-link> 
                                                </div>
                                                <hr class="mx-2 my-3 border">
                                            </div>
                                            <div v-else>
                                                <div class="mx-2 mb-4 hidden" id="notFoundMessage">
                                                    <div class="w-full">
                                                        <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700">
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                                    <div class="flex flex-col">
                                                                        <p class="font-bold text-md text-black dark:text-white ml-2">
                                                                            Time Suitless
                                                                        </p>
                                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            Assistente Virtual
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center">
                                                                <span class="p-2 mt-1 text-sm text-gray-500">Lamentamos... não encontramos ninguém. Digitou certo?</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr class="mt-5 border">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- PARTNERS CARD -->
                                        <div v-for="partner in partnersLoaded.data" :key="partner.id" class="mx-2 mb-4">
                                            <jet-nav-link :href="route('get-userPage', partner.name.replaceAll(' ', '_'))" class="w-full" target="_blank">
                                                <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full hover:cursor-pointer hover:bg-gray-200">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            <img :src="partner.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                            <div class="flex flex-col">
                                                                <jet-nav-link :href="route('get-userPage', partner.name.replaceAll(' ', '_'))" class="font-bold text-md text-black dark:text-white ml-1">
                                                                    {{ partner.name }}
                                                                </jet-nav-link> 
                                                                <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                    {{ partner.bio }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div v-if="partner.role != null">
                                                            <div class="flex items-center">
                                                                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                    {{ partner.role }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <p class="text-xs mt-3 text-gray-500 dark:text-white ml-2">
                                                        Parceiros desde: {{ formatDate(partner.partners_since) }}
                                                    </p>
                                                </div>
                                            </jet-nav-link> 
                                        </div>
                                        <div v-if="partnersLoaded.next_page_url != null" class="mx-2">
                                            <button @click="loadMorePartners" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                        </div>
                                    </div>
                                </div>
                                <div v-else>
                                    <div class="mx-1 shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700">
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
                                                Você ainda não tem nenhuma parceria :(
                                            </span>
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
            partners: Object, // paginated
        },

        data() {
            return {
                partnersLoaded: this.partners,

                searchPartnerMessage: {
                    message: "",
                    error: "",
                },

                partnersFound: [],
            }
        },

        methods: {
            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY");
                }
            },

            loadMorePartners: function(){
                if(this.partnersLoaded.next_page_url !== null){
                    axios.get(this.partnersLoaded.next_page_url).then(response => {
                        this.partnersLoaded = {
                            ...response.data,
                            data: [...this.partnersLoaded.data, ...response.data.data]
                        }
                    })
                }
            },

            searchPartners: function(){
                this.partnersFound = []
                var userName = document.getElementById('search_partner').value
                userName = userName.trim()
                if(userName == ""){
                    this.searchPartnerMessage.error = "Você precisa digitar alguma coisa"
                    this.searchPartnerMessage.message = ''
                } else {
                    userName = userName.replace(userName[0], userName[0].toUpperCase())
                    console.log([userName, document.getElementById('search_partner').value])
                    const user = this.partnersLoaded.data.filter((user) => {
                        if(user.name.includes(userName)) {
                            // document.getElementById('search_partner').value = ""
                            // this.partnersFound.push(user)
                            console.log(user)
                        } else {
                            console.log(`Não achei ninguém com: ${userName}`)
                            this.partnersFound = []

                            // setTimeout(() => {
                            //     if(document.getElementById('notFoundMessage').classList.contains('hidden')){
                            //         document.getElementById('notFoundMessage').classList.remove('hidden')
                            //     }
                            // }, 1);
                        }

                        this.searchPartnerMessage.message = `Resultados contendo: "${userName}"`
                    })
                    this.searchPartnerMessage.error = ""
                }
            },
        },
    })
</script>