<template>
    <app-layout title="Admin">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Administração / Todos os usuários da fila de espera
            </h2>
        </template>

        <div class="max-w-md mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="mb-1">
                                <div class="w-full px-2 flex items-center font-semibold text-md text-gray-500">
                                    Usuários sem acesso à Suitless - ({{ userCounter }})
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
                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                            {{ user.name }}
                                                        </span>
                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ user.bio }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-2">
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
                                            <!-- <button @click="giveAccess(user.id)" class="w-full p-2 bg-gray-200 text-gray-500 rounded-2xl shadow-md">Liberar acesso</button> -->
                                            <form v-on:submit.prevent="giveAccess(user.id)" class="w-full">
                                                <button type="submit" class="w-full p-2 text-center bg-gray-200 text-gray-500 rounded-2xl shadow-md">Liberar acesso</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div v-if="usersLoaded.data.length < usersLoaded.total" class="mx-2 mt-2" id="loadMoreButton">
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
                usersLoaded: this.users,
                giveAccessForm: this.$inertia.form({})
            }
        },

        methods: {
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
