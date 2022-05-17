<template>
    <app-layout title="Convites Recebidos">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 mt-20 pt-2 pr-2 pl-2 mt-20 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <div class="grid grid-cols-1">
                                    <div v-if="received_invites.data.length > 0">
                                        <!-- PARTNERS CARD -->
                                        <p class="w-full px-2 mx-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                            Convites recebidos
                                        </p>
                                        <div v-for="user_from in loaded_received_invites.data" :key="user_from.id" class="mx-2 mb-4">
                                            <jet-nav-link :href="route('get-userPage', user_from.name.replaceAll(' ', '_') + '_' + user_from.id)" target="_blank" class="w-full">
                                                <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full hover:cursor-pointer hover:bg-gray-200">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            <img :src="user_from.profile_photo_url" :alt="user_from.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                            <div class="flex flex-col">
                                                                <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                    {{ user_from.name }}
                                                                </span>
                                                                <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                    {{ user_from.bio }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div v-if="user_from.role != null">
                                                            <div class="flex items-center">
                                                                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                    {{ user_from.role }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="w-full mt-4 p-2 px-4 bg-gray-100 rounded-2xl">
                                                        <p class="w-full text-base text-black">
                                                            {{ user_from.invite_message }}
                                                        </p>
                                                    </div>
                                                    <p class="w-full text-right text-sm mt-3 text-gray-500">
                                                        {{ formatDate(new Date().getTime(), new Date(user_from.sent_at).getTime()) }}
                                                    </p>
                                                </div>
                                            </jet-nav-link>
                                        </div>
                                        <div v-if="loaded_received_invites.next_page_url != null" class="mx-2">
                                            <button @click="loadMoreReceivedInvites" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <div class="mb-4 mx-auto">
                                            <p class="w-full text-center text-gray-400 text-lg">
                                                Você ainda não tem novos convites de parceria :(
                                            </p>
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
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import JetInputError from '@/Jetstream/InputError.vue'
    import moment from 'moment';
    import store from '@/store'

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
            JetApplicationLogo,
            JetInputError
        },

        props: {
            received_invites: Object, // paginated
        },

        data() {
            return {
                loaded_received_invites: this.received_invites,
            }
        },

        computed: {
            user() {
                return store.state.user;
            }
        },

        methods: {
            formatDate: function(current, previous){
                moment.locale('pt-br');

                moment(current, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                moment(previous, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");

                var msPerMinute = 60 * 1000 
                var msPerHour = msPerMinute * 60
                var msPerDay = msPerHour * 24
                var msPerMonth = msPerDay * 30
                var msPerYear = msPerDay * 365
                var elapsed = current - previous
                
                if(elapsed < msPerMinute){
                    if(Math.round(elapsed/1000) > 1){
                        return Math.round(elapsed/1000) + ' segundos atrás'
                    } else {
                        return 'Agora há pouco'
                    }
                } else if(elapsed < msPerHour){
                    if(Math.round(elapsed/msPerMinute) > 1){
                        return Math.round(elapsed/msPerMinute) + ' minutos atrás'
                    } else {
                        return Math.round(elapsed/msPerMinute) + ' minuto atrás'
                    }
                } else if(elapsed < msPerDay){
                    if(Math.round(elapsed/msPerHour) > 1){
                        return Math.round(elapsed/msPerHour) + ' horas atrás'
                    } else {
                        return Math.round(elapsed/msPerHour) + ' hora atrás'
                    }
                } else if(elapsed < msPerMonth){
                    if(Math.round(elapsed/msPerDay) > 1){
                        return Math.round(elapsed/msPerDay) + ' dias atrás'
                    } else {
                        return Math.round(elapsed/msPerDay) + ' dia atrás'
                    }
                } else if(elapsed < msPerYear){
                    if(Math.round(elapsed/msPerMonth) > 1){
                        return Math.round(elapsed/msPerMonth) + ' meses atrás'
                    } else {
                        return Math.round(elapsed/msPerMonth) + ' mês atrás'
                    }
                } else {
                    if(Math.round(elapsed/msPerYear) > 1){
                        return Math.round(elapsed/msPerYear) + ' anos atrás'
                    } else {
                        return Math.round(elapsed/msPerYear) + ' ano atrás'
                    }
                }
            },

            loadMoreReceivedInvites: function(){
                if(this.loaded_received_invites.next_page_url !== null){
                    axios.get(this.loaded_received_invites.next_page_url).then(response => {
                        this.loaded_received_invites = {
                            ...response.data,
                            data: [...this.loaded_received_invites.data, ...response.data.data]
                        }
                    })
                }
            },
        },

        mounted(){
            this.user.partnership_notifications = null
        }
    })
</script>