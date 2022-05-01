<template>
    <app-layout :title="roomFound.title">
        <div class="max-w-2xl min-h-screen mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="min-h-screen pt-14 md:pt-14 lg:pt-14 w-full pl-0 md:p-4 md:space-y-4">
                        <!-- Room Info -->
                        <div class="mt-20 pt-1 md:pt-4 lg:pt-4 mx-3 my-3">
                            <div v-if="this.roomFound" class="w-full">
                                <div class="p-3 bg-white shadow-md rounded-t-2xl border-b border-gray-100 w-full">
                                    <button @click="back()" class="bg-gray-200 mb-3 p-1 rounded-full flex items-center">
                                        <div class="flex inline-flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                            </svg>
                                        </div>
                                    </button>

                                    <div class="w-full">
                                        <img :src="roomFound.image" :alt="roomFound.title" class="w-20 h-20 mx-auto">
                                        <p class="w-full text-center text-lg font-bold my-2">{{ roomFound.title }}</p>
                                        <p class="w-full text-center text-gray-500">{{ roomFound.description }}</p>
                                    </div>

                                    <hr class="my-3">

                                    <div class="w-full">
                                        <p class="w-full text-gray-500">Participantes</p>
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
    import axios from 'axios'
    import moment from 'moment';
    import store from '@/store';
    import { Inertia } from '@inertiajs/inertia'

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
            JetApplicationLogo
        },

        props: {
            roomFound: Object,
        },

        computed: {
            user() {
                return store.state.user;
            }
        },
        
        methods: {
            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                }
            },

            back: function(){
                return Inertia.get(route('web.chatRoom', this.roomFound.key))
            },
        },
    })
</script>
