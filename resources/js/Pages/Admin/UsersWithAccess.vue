<template>
    <app-layout title="Admin">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex">
                <a :href="route('admin.index')" class="hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg> 
                </a>
                /
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
            </h2>
        </template>

        <div class="max-w-md mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="mb-1">
                                <div class="w-full px-2 flex items-center font-semibold text-md text-gray-500">
                                    Usuários com acesso à Suitless - ({{ userCounter }})
                                </div>
                            </div>

                            <div class="flex flex-col">
                                <div class="grid grid-cols-1">
                                    <!-- USERS CARD -->
                                    <div v-for="user in usersLoaded.data" :key="user.id" class="my-2 mx-2 sm:mx-3 md:mx-3 lg:mx-3">
                                        <div class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full">
                                            <div class="flex items-center justify-between mb-6">
                                                <div class="flex items-center">
                                                    <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                    <div class="flex flex-col">
                                                        <a :href="route('get-userPage', user.name.replaceAll(' ', '_'))" class="font-bold text-md text-black dark:text-white ml-2">
                                                            {{ user.name }}
                                                        </a>
                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ user.bio }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-4">
                                                <p class="px-2 py-1 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Área de atuação: <br> {{ user.role }}
                                                </p>
                                                <p class="px-2 py-1 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Email: <br> {{ user.email }}
                                                </p>
                                                <p class="px-2 py-1 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Celular: <br> +55 {{ user.phone }}
                                                </p>
                                                <p class="px-2 py-1 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Aniversário: <br> {{ formatDate(user.birthday) }}
                                                </p>
                                            </div>

                                            <div class="block m-auto" id="userLinks">
                                                <div>
                                                    <span class="text-sm inline-block text-gray-500 dark:text-gray-100">
                                                        Links gerados:
                                                        <span class="text-gray-700 dark:text-white font-bold">
                                                            {{ user.friends_links.length }}
                                                        </span>
                                                        /3
                                                    </span>
                                                </div>
                                                <div class="w-full h-2 bg-gray-200 rounded-full">
                                                    <div class="h-full text-center text-xs text-white bg-purple-500 rounded-full" :style="{'width': (user.friends_links.length/3)*100 + '%'}"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="usersLoaded.data.length < usersLoaded.total" class="mx-2 mt-2">
                                        <button @click="loadMoreUsers" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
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

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
        },

        props: {
            users: Object, // paginated
            userCounter: Number
        },

        data() {
            return {
                usersLoaded: this.users
            }
        },

        methods: {
            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY");
                }
            },

            loadMoreUsers: function(){
                if(this.usersLoaded.next_page_url != null){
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
