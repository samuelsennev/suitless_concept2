<template>
    <app-layout title="Encontrar">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex">
                <a :href="route('home')" class="hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg> 
                </a>
                /
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <p class="ml-2">Encontrar pessoas</p>
            </h2>
        </template>

        <div class="max-w-lg mx-auto mt-4">
            <main class="rounded-2xl overflow-hidden relative">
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
                                                    <jet-input-error :message="searchForm.errors.busca" class="pt-2 pl-3 font-semibold" />
                                                </div>
                                                <form class="p-2 text-md" v-on:submit.prevent="search()">
                                                    <div class="mt-2 w-full inline-flex rounded-full mr-2">
                                                        <div class="bg-gray-200 rounded-l-full">
                                                            <div class="py-2 px-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="#6b7280">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                                </svg>
                                                            </div>
                                                        </div>
                                                        <div class="w-full rounded-r-full bg-gray-200 flex items-center">
                                                            <input class="w-10/12 border-transparent focus:border-transparent focus:ring-0 rounded-r-full bg-gray-200" type="text" name="buscar_usuario" id="buscar_usuario" v-model="searchForm.busca" placeholder="Ex.: Marketing..." required>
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
                                    </div>

                                    <div v-if="(usersFound && experiencesFound && occupation_areasFound)" id="usersFound">
                                        <div class="mx-2 mb-4 sm:mx-3 md:mx-3 lg:mx-3">
                                            <div class="bg-white rounded-2xl shadow-md grid grid-cols-3">
                                                <button
                                                    @click="showUsersDiv()" 
                                                    class="py-3 text-center rounded-l-2xl hover:cursor-pointer hover:bg-gray-100 focus:border-b-2">
                                                    <p>Pessoas <span class="text-sm text-gray-500">({{ usersFound.total }})</span></p>
                                                </button>
                                                <button
                                                    @click="showExperiencesDiv()"
                                                    class="py-3 text-center hover:cursor-pointer hover:bg-gray-100 focus:border-b-2"> 
                                                    <p>Experiências <span class="text-sm text-gray-500">({{ experiencesFound.total }})</span></p>
                                                </button>
                                                <button
                                                    @click="showOccupationAreasDiv()"
                                                    class="py-3 text-center rounded-r-2xl hover:cursor-pointer hover:bg-gray-100 focus:border-b-2">
                                                    <p>Interesses <span class="text-sm text-gray-500">({{ occupation_areasFound.total }})</span></p>
                                                </button>
                                            </div>
                                        </div>

                                        <div id="users">
                                            <div v-if="usersFound.data.length > 0">
                                                <div v-for="user in usersFound.data" :key="user.id" class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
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
                                                                        <div class="p-2 bg-gray-200 rounded-xl shadow-md text-sm">
                                                                            {{ user.role }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div v-if="usersFound.data.length < usersFound.total" class="mx-2">
                                                    <button @click="loadMoreUsers" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                                </div>
                                            </div>
                                            <div v-else>
                                                <div class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3">
                                                    <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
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
                                            <div v-if="experiencesFound.data.length > 0">
                                                <div v-for="user in experiencesFound.data" :key="user.id" class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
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
                                                                        <div class="p-2 bg-gray-200 rounded-xl shadow-md text-sm">
                                                                            {{ user.role }}
                                                                        </div>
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
                                                <div v-if="experiencesFound.data.length < experiencesFound.total" class="mx-2">
                                                    <button @click="loadMoreUsers" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                                </div>
                                            </div>
                                            <div v-else>
                                                <div class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3">
                                                    <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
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
                                            <div v-if="occupation_areasFound.data.length > 0">
                                                <div v-for="user in occupation_areasFound.data" :key="user.id" class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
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
                                                                        <div class="p-2 bg-gray-200 rounded-xl shadow-md text-sm">
                                                                            {{ user.role }}
                                                                        </div>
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
                                                <div v-if="occupation_areasFound.data.length < occupation_areasFound.total" class="mx-2">
                                                    <button @click="loadMoreAreas" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                                </div>
                                            </div>
                                            <div v-else>
                                                <div class="mx-2 my-2 sm:mx-3 md:mx-3 lg:mx-3">
                                                    <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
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
                                            <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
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
                                                                <p class="text-sm mt-3 text-gray-400">É só gerar um convite dentro das <a :href="route('profile.show')" style="color: #FF7247">configurações do seu perfil</a> e convidar alguém...</p>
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

        props: {
            users: Object,
            experiences: Object,
            occupation_areas: Object
        }, 

        data() {
            return {
                searchForm: this.$inertia.form({
                    busca: '',
                }),

                usersFound: this.users,
                experiencesFound: this.experiences,
                occupation_areasFound: this.occupation_areas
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
                this.searchForm.busca = document.getElementById('buscar_usuario').value

                this.searchForm.get(route('find-partners', {'buscar_usuario': this.searchForm.busca}), {
                    preserveScroll: true,
                    onSuccess: () => this.searchForm.reset(),
                });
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
            },

            loadMoreUsers: function(){
                if(this.usersFound.next_page_url !== null){
                    axios.get(this.usersFound.next_page_url+'&busca=' + window.location.href.split('?busca=')[1] + '&users=true').then(response => {
                        this.usersFound = {
                            ...response.data,
                            data: [...this.usersFound.data, ...response.data.data]
                        }
                    })

                }
            },

            loadMoreExperiences: function(){
                if(this.experiencesFound.next_page_url !== null){
                    axios.get(this.experiencesFound.next_page_url+'&experiences=true').then(response => {
                        this.experiencesFound = {
                            ...response.data,
                            data: [...this.experiencesFound.data, ...response.data.data]
                        }
                    })
                }
            },

            loadMoreAreas: function(){
                if(this.occupation_areasFound.next_page_url !== null){
                    axios.get(this.occupation_areasFound.next_page_url+'&occupation_areas=true').then(response => {
                        this.occupation_areasFound = {
                            ...response.data,
                            data: [...this.occupation_areasFound.data, ...response.data.data]
                        }
                    })

                }
            }
        },

        mounted() {
            if(this.users != null){
                this.usersFound = this.users
            }

            if(this.experiences != null){
                this.experiencesFound = this.experiences
            }

            if(this.occupation_areas != null){
                this.occupation_areasFound = this.occupation_areas
            }   
        }
    })
</script>