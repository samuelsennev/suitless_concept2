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
                                        <div class="shadow-lg rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <!-- SEARCH PARTNERS FORM -->
                                                    <form class="p-2 mx-1 text-md" v-on:submit.prevent="searchPartners">
                                                        <p v-if="searchPartnerMessage.error" class="mb-3 my-auto text-center font-semibold rounded-full text-red-600"> {{ searchPartnerMessage.error }} </p>
                                                        <div class="flex inline-block grid grid-cols-2">
                                                            <div class="border-b-2 mr-2 border-gray-200">
                                                                <input class="w-full outline-none border-none rounded-lg bg-transparent focus:outline-none" type="text" name="search_partner" id="search_partner" placeholder="Nome">
                                                            </div>
                                                            <button class="bg-gray-200 rounded-lg shadow-lg hover:bg-gray-400 hover:text-white" type="submit">
                                                                <p class="font-semibold">Procurar</p>
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- PARTNERS FOUND CARD -->
                                    <div id="partnersFound">
                                        <p v-if="searchPartnerMessage.message" class="w-full px-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                            {{ searchPartnerMessage.message }}
                                        </p>
                                        <div v-if="partnersFound.length > 0">
                                            <div v-for="partner in partnersFound" :key="partner.id" class="mx-2 sm:mx-3 md:mx-3 lg:mx-3">
                                                <a :href="route('get-userPage', partner.id)" target="_blank">
                                                    <div class="shadow-lg rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center">
                                                                <img :src="partner.profile_photo_url" :alt="partner.name" class="h-12 w-12 rounded-full mx-auto inline-block">
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        {{ partner.name }}
                                                                    </span>
                                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ partner.bio }}
                                                                    </span>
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
                                        <a :href="route('get-userPage', partner.id)" target="_blank">
                                            <div class="shadow-lg rounded-2xl p-3 bg-white dark:bg-gray-700 w-full hover:bg-gray-50">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center">
                                                        <img :src="partner.profile_photo_url" :alt="partner.name" class="h-12 w-12 rounded-full mx-auto inline-block">
                                                        <div class="flex flex-col">
                                                            <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                {{ partner.name }}
                                                            </span>
                                                            <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                {{ partner.bio }}
                                                            </span>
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

                if(pixelsFromBottom < 1){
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