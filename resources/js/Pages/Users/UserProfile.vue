<template>
    <app-layout :title="userFound.name">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex">
                <a :href="route('home')" class="hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg> 
                </a>
                /
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <p class="ml-2">Perfil de {{ userFound.name }}</p>
            </h2>
        </template>

        <div class="max-w-lg mx-auto mt-4">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col">
                                <!-- PARTNER FOUND CARD -->
                                <div id="partnersFound">
                                    <div v-if="userFound">
                                        <div class="shadow-md rounded-2xl mb-3 p-3 bg-white dark:bg-gray-700 mx-2">
                                            <div class="w-full">
                                                <div class="flex items-center">
                                                    <img :src="userFound.profile_photo_url" :alt="userFound.name" class="h-20 w-20 rounded-full inline-block object-cover flex-shrink-0">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-xl text-black dark:text-white ml-2">
                                                            {{ userFound.name }}
                                                        </span>
                                                        <div v-if="userFound.role != null">
                                                            <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                {{ userFound.role }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="w-full my-4 mx-2">
                                                    <p class="text-base text-gray-500 dark:text-white ml-2">
                                                        "{{ userFound.bio }}" - {{ userFound.name }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div v-if="partnershipResponseMessage.message">
                                                <div class="mx-3">
                                                    <div class="text-sm p-3 mb-3 w-full my-auto inline-flex flex flex-col font-semibold text-sm bg-gray-100 rounded-lg shadow-lg text-center">
                                                        <p class="flex mx-auto" style="word-wrap: break-word">
                                                            {{ partnershipResponseMessage.message }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="my-2 flex flex-center justify-between">
                                                <div v-if="partnership == null" class="w-full">
                                                    <a :href="route('send-invite-page', userFound.name.replaceAll(' ', '_'))" class="w-full rounded-2xl">
                                                        <div class="w-full rounded-2xl text-sm shadow-md bg-gray-200 hover:bg-gray-300 hover:text-white">
                                                            <p 
                                                                class="p-2 mx-auto w-full my-auto inline-flex flex flex-col font-semibold text-sm text-center" 
                                                                style="word-wrap: break-word;">
                                                                Enviar Convite
                                                            </p>
                                                        </div>
                                                    </a>
                                                </div>

                                                <div v-else-if="sentInvite == true && partnership != true" class="w-full">
                                                    <button class="w-full rounded-2xl shadow-md bg-gray-400 hover:bg-gray-300 hover:text-white" @click="destroyPartnership(partnershipId)">
                                                        <div class="text-sm">
                                                            <p 
                                                                class="p-2 mx-auto w-full my-auto inline-flex flex flex-col font-semibold text-sm  text-gray-100 text-center" 
                                                                style="word-wrap: break-word;">
                                                                Cancelar Convite
                                                            </p>
                                                        </div>
                                                    </button>
                                                </div>

                                                <div v-else-if="receivedInvite == true && partnership != true" class="w-full">
                                                    <jet-button @click="acceptPartnership(partnershipId)" class="w-full rounded-2xl mt-2 shadow-md">
                                                        <p class="w-full text-center">Aceitar Convite</p>
                                                    </jet-button>
                                                </div>

                                                <div v-else-if="receivedInvite != null && partnership != true" class="w-full">
                                                    <button class="w-full rounded-2xl shadow-md bg-gray-400 hover:bg-gray-300 hover:text-white" v-if="sentInvite == true" @click="cancelPartnershipInvite(partnershipId)">
                                                        <div class="text-sm">
                                                            <p 
                                                                class="p-2 mx-auto w-full my-auto inline-flex flex flex-col font-semibold text-sm  text-gray-100 text-center" 
                                                                style="word-wrap: break-word;">
                                                                Cancelar Convite
                                                            </p>
                                                        </div>
                                                    </button>
                                                </div>


                                                <div v-else class="w-full grid grid-cols-2">
                                                    <button class="mx-2 rounded-2xl shadow-md bg-red-500 hover:bg-red-400 hover:text-white" v-if="partnership == true" @click="destroyPartnership(partnershipId)">
                                                        <div class="text-sm">
                                                            <p 
                                                                class="p-2 mx-auto w-full my-auto inline-flex flex flex-col font-semibold text-sm text-center" 
                                                                style="word-wrap: break-word; color: white">
                                                                Desfazer Parceria
                                                            </p>
                                                        </div>
                                                    </button>
                                                    <a class="mx-2 rounded-2xl shadow-md bg-gray-200 hover:bg-gray-300 hover:text-white" v-if="partnership == true" :href="route('chat', {chat_with: userFound.name.split(' ')[0]})">
                                                        <div class="text-sm">
                                                            <p 
                                                                class="p-2 mx-auto w-full my-auto inline-flex flex flex-col font-semibold text-sm text-center" 
                                                                style="word-wrap: break-word">
                                                                Enviar Mensagem
                                                            </p>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3 mb-2 mx-2 inline-block">
                                            <div class="flex flex-col">
                                                <div class="w-full ml-2">
                                                    <p class="text-base dark:text-white">
                                                        Áreas de interesse
                                                    </p>
                                                </div>
                                                <div class="grid grid-cols-3">
                                                    <div 
                                                        v-for="occupation_area in userFound.occupation_areas" :key="occupation_area.id" 
                                                        class="p-3 my-2 mx-2 shadow-md rounded-2xl bg-white">
                                                        <p class="text-base dark:text-white text-center font-semibold">{{ occupation_area.area }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="border border-gray-100">
                                        <div class="w-full ml-4">
                                            <p class="text-base dark:text-white">
                                                Experiências
                                            </p>
                                        </div>
                                        <div 
                                            v-for="user_experience in userFound.experiences" :key="user_experience.id"
                                            class="shadow-md rounded-2xl my-2 p-3 bg-white dark:bg-gray-700 mx-3">
                                            <div class="w-full">
                                                <div class="flex items-center">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-base text-black dark:text-white ml-2">
                                                            {{ user_experience.experience }}
                                                        </span>
                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ user_experience.locale }} - {{ user_experience.experience_date }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="border border-gray-100">
                                        <div class="w-full mt-3 ml-4">
                                            <p class="text-base dark:text-white">
                                                Certificados
                                            </p>
                                        </div>
                                        <div 
                                            v-for="user_graduation in userFound.graduations" :key="user_graduation.id" 
                                            class="shadow-md rounded-2xl my-2 p-3 bg-white dark:bg-gray-700 mx-3">
                                            <div class="w-full">
                                                <div class="flex items-center">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-base text-black dark:text-white ml-2">
                                                            {{ user_graduation.course }}
                                                        </span>
                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ user_graduation.locale }} - {{ user_graduation.graduation_date }}
                                                        </span>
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
    import moment from 'moment';
    import JetButton from '@/Jetstream/Button.vue'
    // import JetInputError from '@/Jetstream/InputError.vue'
    // import axios from 'axios';

    export default defineComponent({
        components: {
            AppLayout,
            JetButton,
        },

        data() {
            return {
                receivedInvite: false,
                sentInvite: false,
                partnership: false,
                partnershipId: '',

                partnershipResponseMessage: []
            }
        },

        props: {
            user: Object, // User Logged
            userFound: Object,
            userFoundOccupationAreas: Object,
            userFoundExperiences: Object,
            userFoundGraduations: Object,
        },

        methods: { 
            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY HH:mm");
                }
            },

            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },

            acceptPartnership: function (partnershipId){
                axios.post(route('api.updatePartnership', partnershipId)).then(response => {
                    if(response.data.success){
                        this.partnership = true
                        this.sentInvite = false
                        this.receivedInvite = false

                        this.partnershipResponseMessage.message = response.data.success.message

                        axios.post(route('api.storePartnerNotification'), {
                            user_from: this.user.id,
                            user_to: this.userFound.id,
                            content: `${this.userFound.name.split(' ')[0]} aceitou o seu convite de parceria`,
                            partnership_id: partnershipId
                        })
                    } else if(response.data.error){
                        this.partnershipResponseMessage.message = response.data.error.message
                    }
                })
            },

            cancelPartnershipInvite: function(partnershipId){
                axios.post(route('api.destroyPartnership', partnershipId)).then(response => {
                    if(response.data.success){
                        this.partnership = null
                        this.sentInvite = false
                        this.receivedInvite = false

                        axios.post(route('api.destroyPartnerNotification', this.userFound.id), {
                            action: 'cancelNotification',
                            notification_content: 'partner request'
                        })

                        this.partnershipResponseMessage.message = response.data.success.message
                    } else if(response.data.error){
                        this.partnershipResponseMessage.message = response.data.error.message
                    }
                })
                
            },

            destroyPartnership: function (partnershipId){
                axios.post(route('api.destroyPartnership', partnershipId)).then(response => {
                    if(response.data.success){
                        this.partnership = null
                        this.sentInvite = false
                        this.receivedInvite = false

                        this.partnershipResponseMessage.message = response.data.success.message
                    } else if(response.data.error){
                        this.partnershipResponseMessage.message = response.data.error.message
                    }
                })
            }
        },
        mounted() {
            axios.post(route('api.getPartnership', this.userFound.id)).then(response => {
                if(response.data.message){
                    if(response.data.message.status == 0){
                        this.receivedInvite = false;
                        this.sentInvite = false;
                        this.partnership = true;
                        this.partnershipId = response.data.message.id
                    } else {
                        if(response.data.message.user_from == this.userFound.id){
                            this.receivedInvite = true;
                            this.sentInvite = false;
                            this.partnership = false;
                            this.partnershipId = response.data.message.id
                        } else if(response.data.message.user_to == this.userFound.id){
                            this.receivedInvite = false;
                            this.sentInvite = true;
                            this.partnership = false;
                            this.partnershipId = response.data.message.id
                        }
                    }
                } else if(response.data.unknownPartnership){
                    this.partnership = null;
                }
            })
        }
    })
</script>