<template>
    <app-layout title="Home">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 mt-20 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <div class="grid grid-cols-1 mx-2">
                                    <div class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <img :src="$page.props.user.profile_photo_url" alt="users" class="h-14 w-14 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                <span class="w-5 h-5 rounded-full bg-green-400 absolute z-20 ml-9 mt-10 border-2 border-white"></span>
                                                <div class="flex flex-col">
                                                    <div class="font-bold text-lg text-black dark:text-white ml-2">
                                                        {{ $page.props.user.name }}
                                                    </div>
                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                        {{ $page.props.user.bio }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <button @click="goToPage('my-profile')" class="w-full bg-gray-100 hover:bg-gray-200 transition rounded-2xl shadow-md mt-4 p-2">
                                            <p class="w-full text-center text-base text-gray-500 font-semibold">Meu perfil</p>
                                        </button>
                                    </div>

                                    <button v-if="$page.props.user.isAdmin" @click="goToPage('admin.index')" class="shadow-md rounded-2xl p-4 bg-white hover:bg-gray-200 dark:bg-gray-700 w-full mb-4 transition">
                                        <div class="flex items-center justify-between">
                                            <div class="w-full flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                                </svg>
                                                <div class="w-full flex items-center justify-between">
                                                    <div class="w-full text-left font-semibold text-lg text-gray-600 dark:text-white ml-2">
                                                        Admin
                                                    </div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-right" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    </button>

                                    <button @click="goToPage('show-partners')" class="shadow-md rounded-2xl p-4 bg-white hover:bg-gray-200 dark:bg-gray-700 w-full mb-4 transition">
                                        <div class="flex items-center justify-between">
                                            <div class="w-full flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                </svg>
                                                <div class="w-full flex items-center justify-between">
                                                    <div class="w-full text-left font-semibold text-lg text-gray-600 dark:text-white ml-2">
                                                        Seus Parceiros
                                                    </div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-right" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    </button>

                                    <button @click="goToPage('get-feedbackPage')" class="shadow-md rounded-2xl p-4 bg-white hover:bg-gray-200 dark:bg-gray-700 w-full mb-4 transition">
                                        <div class="flex items-center justify-between">
                                            <div class="w-full flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                                </svg>
                                                <div class="w-full flex items-center justify-between">
                                                    <div class="w-full text-left font-semibold text-lg text-gray-600 dark:text-white ml-2">
                                                        Feedbacks
                                                    </div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-right" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    </button>

                                    <button @click="goToPage('get-suggestionsPage')" class="shadow-md rounded-2xl p-4 bg-white hover:bg-gray-200 dark:bg-gray-700 w-full mb-4 transition">
                                        <div class="flex items-center justify-between">
                                            <div class="w-full flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                                </svg>
                                                <div class="w-full flex items-center justify-between">
                                                    <div class="w-full text-left font-semibold text-lg text-gray-600 dark:text-white ml-2">
                                                        Sugestões
                                                    </div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-right" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    </button>

                                    <button @click="goToPage('profile.show')" class="shadow-md rounded-2xl p-4 bg-white hover:bg-gray-200 dark:bg-gray-700 w-full mb-4 transition">
                                        <div class="flex items-center justify-between">
                                            <div class="w-full flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                <div class="w-full flex items-center justify-between">
                                                    <div class="w-full text-left font-semibold text-lg text-gray-600 dark:text-white ml-2">
                                                        Configurações
                                                    </div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-right" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    </button>

                                    <form @submit.prevent="logout()" class="rounded-2xl text-base border-none">
                                        <button type="submit" class="shadow-md rounded-2xl p-4 bg-white hover:bg-red-200 dark:bg-gray-700 w-full mb-4 transition">
                                            <div class="flex items-center justify-between">
                                                <div class="w-full flex items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                    </svg>
                                                    <div class="w-full flex items-center justify-between">
                                                        <div class="w-full text-left font-semibold text-lg text-red-500 ml-2">
                                                            Sair
                                                        </div>
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500 text-right" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                        </button>
                                    </form>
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
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import { Inertia } from '@inertiajs/inertia'

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
        },

        methods: {
            goToPage(routeName){
                return Inertia.get(route(routeName))
            },

            logout() {
                this.$inertia.post(route('logout'));
            },
        }
    })
</script>