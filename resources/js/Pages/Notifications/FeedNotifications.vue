<template>
    <app-layout title="Notificações">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-8 pt-3 pr-2 pl-2 mt-20 md:pt-0 md:pr-0 md:pl-0">
                            <div class="mt-12">
                                <div v-if="notifications.data.length > 0" id="notification_list">
                                    <div class="w-full mx-2 px-2 flex items-center mt-12">
                                        <p class="font-semibold text-md text-gray-500 mb-2">Suas Notificações</p>
                                    </div>
                                    <div class="w-full" v-for="notification in notifications.data" :key="notification.id">
                                        <jet-nav-link class="w-full border-none" @click="seeNotification(notification)" id="notification">
                                            <div v-if="notification.readed == 0" class="w-full bg-indigo-300 bg-opacity-25 hover:bg-gray-200 ml-1 mb-2 p-3 h-full rounded-2xl shadow-md inline-flex items-center">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center">
                                                        <img :src="notification.user_from.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                        <div class="flex flex-col">
                                                            <div class="w-full ml-1">
                                                                <p class="w-full font-semibold text-base md:text-lg text-black ml-1" id="notification_content">
                                                                    {{ notification.user_from.name }}
                                                                    <span class="text-gray-500 w-xs font-medium text-sm md:text-base" v-if="notification.type == '1'"> gostaria de participar da sua ideia.</span>
                                                                </p>
                                                            </div>
                                                            <span class="text-xs md:text-sm text-indigo-600 dark:text-white ml-2 font-bold">
                                                                {{ formatDate(new Date().getTime(), new Date(notification.created_at).getTime()) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-else class="w-full bg-white hover:bg-gray-200 ml-1 mb-2 p-3 h-full rounded-2xl shadow-md">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center">
                                                        <img :src="notification.user_from.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                        <div class="flex flex-col">
                                                            <div class="w-full ml-1">
                                                                <p class="w-full font-semibold text-base md:text-lg text-black ml-1" id="notification_content">
                                                                    {{ notification.user_from.name }}
                                                                    <span class="text-gray-500 w-xs font-medium text-sm md:text-base" v-if="notification.type == '1'"> gostaria de participar da sua ideia.</span>
                                                                </p>
                                                            </div>
                                                            <span class="text-xs md:text-sm text-gray-500 dark:text-white ml-2">
                                                                {{ formatDate(new Date().getTime(), new Date(notification.created_at).getTime()) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- <div class="grid grid-cols-1">
                                                    <div class="w-full inline-flex items-center">
                                                        <img class="h-12 w-12 my-auto mr-1 rounded-full object-cover flex-shrink-0" :src="notification.user_from.profile_photo_url">
                                                        <div class="w-full text-sm" style="word-wrap: break-word">
                                                            <p class="font-semibold text-base text-black px-1" id="notification_content">
                                                                {{ notification.user_from.name }}
                                                                <span class="text-gray-500 w-xs font-medium text-sm" v-if="notification.type == '1'"> gostaria de participar da sua ideia.</span>
                                                            </p>
                                                        </div>
                                                        <p class="w-full items-right text-gray-500 text-xs">
                                                            {{ formatDate(new Date().getTime(), new Date(notification.created_at).getTime()) }}
                                                        </p>
                                                    </div>
                                                </div> -->
                                            </div>
                                        </jet-nav-link>
                                    </div>
                                </div>
                                <div v-else>
                                    <p class="w-full text-center text-gray-400 text-lg">Nenhuma notificação por aqui...</p>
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
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import { Link } from '@inertiajs/inertia-vue3'
    import moment from 'moment'
    import { Inertia } from '@inertiajs/inertia'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetInputError,
            JetNavLink,
            JetButton,
            Link,
        },

        props: {
            notifications: Object, // paginated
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

            seeNotification(notification){
                axios.post(route('api.readNotification', notification.id)).then(response => {
                    if(response.data.notificationsLeft <= 0){
                        this.$page.props.user.feed_notifications = false
                    }
                })

                Inertia.get(route('seePost', notification.post_id))
            }
        },
    })
</script>