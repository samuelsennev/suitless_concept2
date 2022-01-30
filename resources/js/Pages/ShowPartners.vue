<template>
    <app-layout title="Parcerias">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Suas Parcerias
            </h2>
        </template>

        <div class="max-w-lg mx-auto mt-4">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col">
                                <div class="grid grid-cols-1">
                                    <div class="mx-2 sm:mx-3 md:mx-3 lg:mx-3 mb-6">
                                        <div class="w-full bg-white rounded-2xl shadow-md">
                                            <!-- SEARCH PARTNERS FORM -->
                                            <form class="p-2 text-md" v-on:submit.prevent="searchPartners">
                                                <p v-if="searchPartnerMessage.error" class="mb-3 my-auto text-center font-semibold rounded-full text-red-600"> {{ searchPartnerMessage.error }} </p>
                                                <div class="mt-2 w-full inline-flex rounded-full mr-2">
                                                    <div class="bg-gray-200 rounded-l-full">
                                                        <div class="py-2 px-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="#6b7280">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="w-full">
                                                        <input class="w-full border-none focus:outline-none rounded-r-full bg-gray-200" type="text" name="search_partner" id="search_partner" placeholder="Nome">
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
                                            <div v-for="partner in partnersFound" :key="partner.id" class="mx-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                                <a :href="route('get-userPage', partner.name.replaceAll(' ', '_'))" target="_blank">
                                                    <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full hover:cursor-pointer hover:bg-gray-200">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center">
                                                                <img :src="partner.profile_photo_url" :alt="partner.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        {{ partner.name }}
                                                                    </span>
                                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ partner.bio }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div v-if="partner.role != null">
                                                                <div class="flex items-center">
                                                                    <div class="p-2 bg-gray-200 rounded-xl shadow-md text-sm sm:text-base md:text-base lg:text-base">
                                                                        {{ partner.role }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p class="text-xs mt-3 text-gray-500 dark:text-white ml-2">
                                                            Parceiros desde: {{ formatDate(partner.partners_since) }}
                                                        </p>
                                                    </div>
                                                </a>
                                            </div>
                                            <hr class="my-3 border">
                                        </div>
                                    </div>

                                    <!-- PARTNERS CARD -->
                                    <div v-for="partner in partnersLoaded.data" :key="partner.id" class="mx-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                        <a :href="route('get-userPage', partner.name.replaceAll(' ', '_'))" target="_blank">
                                            <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full hover:cursor-pointer hover:bg-gray-200">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center">
                                                        <img :src="partner.profile_photo_url" :alt="partner.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                        <div class="flex flex-col">
                                                            <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                {{ partner.name }}
                                                            </span>
                                                            <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                {{ partner.bio }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div v-if="partner.role != null">
                                                        <div class="flex items-center">
                                                            <div class="p-2 bg-gray-200 rounded-xl shadow-md text-sm sm:text-base md:text-base lg:text-base">
                                                                {{ partner.role }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="text-xs mt-3 text-gray-500 dark:text-white ml-2">
                                                    Parceiros desde: {{ formatDate(partner.partners_since) }}
                                                </p>
                                            </div>
                                        </a>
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
    import { debounce } from 'lodash/function';

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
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

            searchPartners: function(){
                this.partnersFound = []
                var userName = document.getElementById('search_partner').value
                userName = userName.trim()
                if(userName == ""){
                    this.searchPartnerMessage.error = "Você precisa digitar alguma coisa"
                } else {
                    const user = this.partnersLoaded.data.filter((user) => {
                        if(user.name.includes(userName)) {
                            document.getElementById('search_partner').value = ""
                            this.partnersFound.push(user)

                            this.searchPartnerMessage.message = `Encontrei essas pessoas com: "${userName}"`
                        } else {
                            this.searchPartnerMessage.message = `Não encontrei ninguém com: "${userName}"`
                        }
                    })
                    this.searchPartnerMessage.error = ""
                }
            },
        },

        mounted() {
            // INFINITE SCROLL
            window.addEventListener('scroll', debounce((e) => {
                let pixelsFromBottom = document.documentElement.offsetHeight - document.documentElement.scrollTop - window.innerHeight

                if(pixelsFromBottom == 10){
                    if(this.partnersLoaded.next_page_url !== null){
                        axios.get(this.partnersLoaded.next_page_url).then(response => {
                            this.partnersLoaded = {
                                ...response.data,
                                data: [...this.partnersLoaded.data, ...response.data.data]
                            }
                        })
                    } else {
                        window.removeEventListener('scroll', this.partnersLoaded)
                    }
                }
            }), 100)
        }
    })
</script>