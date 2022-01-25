<template>
    <app-layout title="Encontrar">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Encontrar pessoas
            </h2>
        </template>

        <div class="max-w-lg mx-auto mt-4">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col">
                                <div class="grid grid-cols-1">
                                    <div class="mx-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                        <div class="w-full">
                                            <div class="w-full bg-white rounded-2xl shadow-md">
                                                <!-- SEARCH PARTNERS FORM -->
                                                <div class="w-full mx-auto">
                                                    <jet-input-error :message="errorFormat(searchForm.errors.busca)" class="pt-2 pl-3 font-semibold" />
                                                </div>
                                                <form class="p-2 text-md" v-on:submit.prevent="search()">
                                                    <div class="mt-1 w-full inline-flex border-2 rounded-full mr-2 border-gray-200">
                                                        <div class="bg-gray-200 rounded-l-full">
                                                            <div class="py-2 px-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="#6b7280">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                                </svg>
                                                            </div>
                                                        </div>
                                                        <div class="w-full">
                                                            <input class="w-full border-none focus:outline-none rounded-r-full bg-gray-200" type="text" name="busca" id="busca" placeholder="Sua Pesquisa">
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- USERS FOUND CARD -->
                                    <div id="usersFound">
                                        <p v-if="searchResponse.message" class="w-full mx-auto px-3 mb-2 flex items-center font-semibold text-md text-gray-500" style="word-wrap: break-word">
                                            {{ searchResponse.message }}
                                        </p>
                                        <div v-if="searchResults.subAreas">
                                            <div class="mx-2 mb-4 sm:mx-3 md:mx-3 lg:mx-3">
                                                <div class="bg-white rounded-2xl shadow-md grid grid-cols-3">
                                                    <button
                                                        @click="showUsersDiv()" 
                                                        class="py-3 text-center rounded-l-2xl hover:cursor-pointer hover:bg-gray-100 focus:border-b-2">
                                                        <p>Pessoas <span class="text-sm text-gray-500">({{ searchResults.subAreas.users.data.length }})</span></p>
                                                    </button>
                                                    <button
                                                        @click="showExperiencesDiv()"
                                                        class="py-3 text-center hover:cursor-pointer hover:bg-gray-100 focus:border-b-2"> 
                                                        <p>Experiências <span class="text-sm text-gray-500">({{ searchResults.subAreas.experiences.data.length }})</span></p>
                                                    </button>
                                                    <button
                                                        @click="showOccupationAreasDiv()"
                                                        class="py-3 text-center rounded-r-2xl hover:cursor-pointer hover:bg-gray-100 focus:border-b-2">
                                                        <p>Interesses <span class="text-sm text-gray-500">({{ searchResults.subAreas.occupation_areas.data.length }})</span></p>
                                                    </button>
                                                </div>
                                            </div>

                                            <div id="users">
                                                <div v-if="searchResults.subAreas.users.data.length > 0">
                                                    <div v-for="user in searchResults.subAreas.users.data" :key="user.id" class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3">
                                                        <a :href="route('get-userPage', user.id)" target="_blank">
                                                            <div class="shadow-lg rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                                <div class="flex items-center justify-between">
                                                                    <div class="flex items-center">
                                                                        <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 rounded-full mx-auto inline-block">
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
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div v-else>
                                                    <div class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3">
                                                        <div class="shadow-lg rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <div class="flex flex-col">
                                                                        <p class="text-md text-black dark:text-white ml-2">
                                                                            Nenhum usuário encontrado :(
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="experiences" style="display: none;">
                                                <div v-if="searchResults.subAreas.experiences.data.length > 0">
                                                    <div v-for="user in searchResults.subAreas.experiences.data" :key="user.id" class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3">
                                                        <a :href="route('get-userPage', user.id)" target="_blank">
                                                            <div class="shadow-lg rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                                <div class="flex items-center justify-between">
                                                                    <div class="flex items-center">
                                                                        <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 rounded-full mx-auto inline-block">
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
                                                                <div class="mt-2 p-2 bg-gray-100 rounded-2xl shadow-md items-center justify-between space-x-12">
                                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        Esse usuário tem experiência em: <strong>{{ user.experience }}</strong>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div v-else>
                                                    <div class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3">
                                                        <div class="shadow-lg rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <div class="flex flex-col">
                                                                        <span class="text-md text-black dark:text-white ml-2">
                                                                            Nenhuma experiência encontrada :(
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="occupation_areas" style="display: none;">
                                                <div v-if="searchResults.subAreas.occupation_areas.data.length > 0">
                                                    <div v-for="user in searchResults.subAreas.occupation_areas.data" :key="user.id" class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3">
                                                        <a :href="route('get-userPage', user.id)" target="_blank">
                                                            <div class="shadow-lg rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                                <div class="flex items-center justify-between">
                                                                    <div class="flex items-center">
                                                                        <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 rounded-full mx-auto inline-block">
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
                                                                <div class="mt-2 p-2 bg-gray-100 rounded-2xl shadow-md items-center justify-between space-x-12">
                                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        Esse usuário tem interesse em: <strong>{{ user.area }}</strong>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div v-else>
                                                    <div class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3">
                                                        <div class="shadow-lg rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <div class="flex flex-col">
                                                                        <span class="text-md text-black dark:text-white ml-2">
                                                                            Nenhum interesse encontrado :(
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-else>
                                            <div class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3">
                                                <div class="shadow-lg rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            <div class="flex flex-col">
                                                                <div class="ml-2">
                                                                    <p class="text-md text-black dark:text-white">
                                                                        Pesquise por qualquer coisa!
                                                                    </p>
                                                                    <hr class="my-2">
                                                                    <p class="text-sm mt-3 text-gray-400">Mostre a Suitless para as pessoas :)</p>
                                                                    <p class="text-sm mt-3 text-gray-400">Encontrar alguém para o seu projeto ficará mais fácil e você não se frustrará com os resultados, além de estar ajudando outras pessoas que estão no mesmo barco.</p>
                                                                    <p class="text-sm mt-3 text-gray-400">É só gerar um convite dentro das <a :href="route('my-profile')" style="color: #FF7247">configurações do seu perfil</a> e convidar alguém...</p>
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

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetInputError,
        },

        data() {
            return {
                searchForm: this.$inertia.form({
                    _method: 'POST',
                    busca: '',
                }),

                searchResponse: {
                    message: ""
                },

                searchResults: {},
            }
        },

        methods: {
            getFirstName: function(value){
                return value.split('|')[0]
            },

            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },

            search: function(){
                this.searchForm.busca = document.getElementById('busca').value

                axios.post(route('api.getGenericResults'), {
                    'busca': this.searchForm.busca
                }).then(response => {
                    
                    if(response.data.errors){
                        this.searchForm.errors = response.data.errors
                    } else {
                        if(response.data.subAreas != null || response.data.subAreas != {}){
                            this.searchResults.subAreas = {
                                users: response.data.results.users,
                                experiences: response.data.results.experiences,
                                occupation_areas: response.data.results.occupation_areas
                            }
                        } else {
                            this.searchResponse.message = response.data.message
                        }
                    }
                })
            },

            showUsersDiv: function(){
                document.getElementById('users').style.display = ''
                document.getElementById('experiences').style.display = 'none'
                document.getElementById('occupation_areas').style.display = 'none'
            },

            showExperiencesDiv: function(){
                document.getElementById('users').style.display = 'none'
                document.getElementById('experiences').style.display = ''
                document.getElementById('occupation_areas').style.display = 'none'
            },

            showOccupationAreasDiv: function(){
                document.getElementById('users').style.display = 'none'
                document.getElementById('experiences').style.display = 'none'
                document.getElementById('occupation_areas').style.display = ''
            }
        },
    })
</script>