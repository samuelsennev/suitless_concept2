<template>
    <app-layout title="Admin">
        <div class="max-w-md mx-auto">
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
                                Usuários sem acesso à Suitless - ({{ userCounter }})
                            </div>

                            <div class="flex flex-col mb-10">
                                <div class="grid grid-cols-1 mb-8">
                                    <!-- USERS CARD -->
                                    <div v-for="user in usersLoaded.data" :key="user.id" class="my-2 mx-2 sm:mx-3 md:mx-3 lg:mx-3">
                                        <div class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full">
                                            <div class="flex items-center justify-between mb-6">
                                                <div class="flex items-center">
                                                    <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                    <div class="flex flex-col">
                                                        <jet-nav-link  :href="route('get-userPage', user.name.replaceAll(' ', '_') + '_' + user.id)" class="font-bold text-md text-black dark:text-white ml-2">
                                                            {{ user.name }}
                                                        </jet-nav-link>
                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ user.bio }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="flex items-center">
                                                    <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                        {{ user.role }}
                                                    </span>
                                                </div>
                                            </div>
                                            
                                            <!-- User Intention -->
                                            <div class="mb-4">
                                                <p class="px-2 py-1 mb-1 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Intenção:
                                                </p>
                                                <span class="bg-gray-100 text-gray-500 p-2 text-base rounded-2xl shadow-md font-bold">Usuário ainda sem acesso</span>
                                            </div>
                                            
                                            <!-- User Email -->
                                            <div class="mb-4">
                                                <p class="px-2 py-1 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Email:
                                                </p>
                                                <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md text-gray-500 font-bold">
                                                    <div class="w-full flex inline-flex items-center justify-between">
                                                        <span>{{ user.email }}</span>
                                                        <a href="" target="_blank" class="rounded-full bg-indigo-400">
                                                            <img class="px-2 py-1" src="../../../../public/images/email.png" alt="">
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- User Phone -->
                                            <div class="mb-4">
                                                <p class="px-2 py-1 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Celular:
                                                </p>
                                                <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md text-gray-500 font-bold">
                                                    <div class="w-full flex inline-flex items-center justify-between">
                                                        <span>+55{{ user.phone }}</span>
                                                        <a :href="`https://api.whatsapp.com/send?phone=+55` + user.phone + `&text=Olá,%20` + user.name + `!%20Vim%20pela%20Suitless.`" target="_blank" class="rounded-full bg-green-400">
                                                            <img class="px-2 py-1" src="../../../../public/images/whatsapp.png" alt="">
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- User Birthdate -->
                                            <div class="mb-4">
                                                <p class="px-2 py-1 mb-1 flex items-center font-semibold text-sm rounded-md text-gray-500">
                                                    Aniversário:
                                                </p>
                                                <span class="bg-gray-100 text-gray-500 p-2 text-base rounded-2xl shadow-md font-bold">{{ formatDate(user.birthday) }}</span>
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
                                            <div class="mt-4">
                                                <form v-on:submit.prevent="giveAccess(user.id)" class="w-full">
                                                    <button type="submit" class="w-full p-2 text-center bg-gray-200 text-gray-500 rounded-2xl shadow-md">Liberar acesso</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="usersLoaded.next_page_url" class="mx-2 mt-2" id="loadMoreButton">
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
    import { Inertia } from '@inertiajs/inertia';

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
                usersLoaded: this.users,
                giveAccessForm: this.$inertia.form({})
            }
        },

        methods: {
            redirectBack: function() {
                Inertia.get(route('admin.index'))
            },

            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY");
                }
            },

            giveAccess: function(userId){
                this.giveAccessForm.post(route('admin.users.giveAccess', userId), {
                    onFinish: () => {
                        this.usersLoaded.data.filter(user => {
                            if(user.id == userId){
                                this.usersLoaded.data.shift(user)
                            }
                        })

                        if(this.userCounter <= 5){
                            document.getElementById("loadMoreButton").remove();
                        }
                    }
                })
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
