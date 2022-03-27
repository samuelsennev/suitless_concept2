<template>
    <app-layout title="Notificações">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 mt-20 md:pt-0 md:pr-0 md:pl-0">
                            <div class="mt-12">
                                <div v-if="notifications.data.length > 0" id="notification_list">
                                    <div class="w-full" v-for="notification in notifications.data" :key="notification.id">
                                        <jet-nav-link 
                                        class="w-full border-none" 
                                        :href="route('seePost', notification.post_id)" 
                                        @click="readNotification(notification.id)" 
                                        id="notification">
                                            <div class="w-full bg-white hover:bg-gray-200 ml-1 mb-2 p-2 h-full inline-flex items-center rounded-2xl shadow-md">
                                                <img class="h-12 w-12 my-auto mr-1 rounded-full object-cover flex-shrink-0" :src="notification.user_from.profile_photo_url">
                                                <div class="w-full text-sm" style="word-wrap: break-word">
                                                    <p class="font-semibold text-base text-black px-1" id="notification_content">
                                                        {{ notification.user_from.name }}
                                                        <span class="text-gray-500 w-xs font-medium text-sm" v-if="notification.type == '1'"> gostaria de participar da sua ideia.</span>
                                                    </p>
                                                </div>
                                                <span v-if="notification.readed == 0" class="w-2 h-2 my-auto pr-2 rounded-full" style="background-color: #FF7247"></span>
                                            </div>
                                        </jet-nav-link>
                                        <p class="px-2 w-full text-gray-500 text-sm text-right">
                                            {{ formatDate(new Date().getTime(), new Date(notification.created_at).getTime()) }}
                                        </p>

                                        <div class="my-2 border border-gray-200"></div>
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

            readNotification(notificationId){
                axios.post(route('api.readNotification', notificationId))
            }
        },
    })
</script>