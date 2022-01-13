<template>
    <app-layout title="My Profile">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Perfil de {{ userFound.name }}
            </h2>
        </template>
        <div class="py-12 mx-2">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-xl flex rounded">
                    <div class="w-full text-center">
                        <div class="w-full flex flex-col p-6">
                            <img :src="userFound.profile_photo_url" :alt="userFound.name" class="rounded-full h-40 w-40 mx-auto">
                        </div>

                        <div class="w-full flex flex-col pb-6 mx-auto">
                            <h1 class="font-semibold text-4xl">{{ userFound.name }}</h1>
                            <span class="block mt-3 text-base text-gray-400">{{ userFound.bio }}</span>
                        </div>
                    </div>
                </div>
                <div v-if="partnershipResponseMessage.message">
                    <div class="pt-3">
                        <div class="text-sm p-6 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-gray-50 rounded-lg shadow-lg text-center">
                            <p class="flex mx-auto" style="word-wrap: break-word">
                                {{ partnershipResponseMessage.message }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 mt-3">
                    <button v-if="receivedInvite == true" @click="acceptPartnership(partnershipId)">
                        <div class="p-3">
                            <div class="text-sm">
                                <p 
                                    class="p-3 w-full my-auto inline-flex flex flex-col font-semibold text-lg rounded-lg shadow-lg text-center hover:bg-gray-300 hover:text-white" 
                                    style="word-wrap: break-word; background-color: #ff7247; color: white">
                                    Aceitar Convite
                                </p>
                            </div>
                        </div>
                    </button>
                    <button v-if="sentInvite == true" @click="destroyPartnership(partnershipId)">
                        <div class="p-3">
                            <div class="text-sm">
                                <p 
                                    class="p-3 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-gray-400 text-gray-100 rounded-lg shadow-lg text-center hover:bg-gray-300 hover:text-white" 
                                    style="word-wrap: break-word;">
                                    Cancelar Convite
                                </p>
                            </div>
                        </div>
                    </button>
                    <button v-if="partnership == true" @click="destroyPartnership(partnershipId)">
                        <div class="p-3">
                            <div class="text-sm">
                                <p 
                                    class="p-3 w-full my-auto inline-flex flex flex-col font-semibold text-lg rounded-lg shadow-lg text-center bg-red-500 hover:bg-red-400 hover:text-white" 
                                    style="word-wrap: break-word; color: white">
                                    Desfazer Parceria
                                </p>
                            </div>
                        </div>
                    </button>
                    <button v-if="partnership == null" @click="sendInvite(userFound.id)">
                        <div class="p-3">
                            <div class="text-sm">
                                <p 
                                    class="p-3 w-full my-auto inline-flex flex flex-col font-semibold text-lg rounded-lg shadow-lg text-center bg-white hover:bg-gray-200" 
                                    style="word-wrap: break-word;">
                                    Enviar Convite
                                </p>
                            </div>
                        </div>
                    </button>
                    <a v-if="partnership == true" :href="route('chat', {chat_with: userFound.name.split(' ')[0]})">
                        <div class="p-3">
                            <div class="text-sm">
                                <p 
                                    class="p-3 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-white rounded-lg shadow-lg text-center hover:bg-gray-300 hover:text-white" 
                                    style="word-wrap: break-word">
                                    Enviar Mensagem
                                </p>
                            </div>
                        </div>
                    </a>
                    <div v-else class="p-3">
                        <div class="text-sm">
                            <p 
                                class="p-3 w-full my-auto inline-flex flex flex-col font-semibold text-sm bg-gray-200 rounded-lg shadow-lg text-center" 
                                style="word-wrap: break-word">
                                Inicie uma parceria com esse usuário para poder mandar uma mensagem
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="w-10/12 inline-flex flex flex-col">
                    <p class="font-semibold text-base m-2 mt-5">Áreas que de interesse</p>
                </div>
                <hr class="my-3">
                <!-- Occupation areas -->
                <div v-if="userFoundOccupationAreas" class="grid grid-cols-2 md:grid-cols-4">
                    <div class="p-3" v-for="area in userFoundOccupationAreas" :key="area.id" >
                        <div class="text-sm">
                            <p class="userOccupationAreas p-3 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-white rounded-lg shadow-lg text-center" style="word-wrap: break-word">
                                {{ area.area }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="w-10/12 inline-flex flex flex-col">
                    <p class="font-semibold text-base m-2 mt-5">Experiências</p>
                </div>
                <hr class="my-3">
                <!-- Experiences -->
                <div v-if="userFoundExperiences" class="grid grid-cols-2 md:grid-cols-4">
                    <div class="p-3" v-for="experience in userFoundExperiences" :key="experience.id">
                        <div class="text-sm p-3 bg-white rounded-lg shadow-lg" style="word-wrap: break-word">
                            <div class="w-full p-1 overflow-hidden">
                                <p class="font-semibold text-lg">{{ experience.experience }}</p>
                            </div>
                            <div class="w-full p-1 text-gray-500">
                                <p class="font-medium text-sm">{{ experience.locale }} <br> {{ experience.experience_date }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-10/12 inline-flex flex flex-col">
                    <p class="font-semibold text-base m-2 mt-5">Formações/Certificados</p>
                </div>
                <hr class="my-3">
                <!-- Graduations -->
                <div v-if="userFoundGraduations" class="grid grid-cols-2 md:grid-cols-4">
                    <div class="p-3" v-for="graduation in userFoundGraduations" :key="graduation.id">
                        <div class="text-sm p-3 bg-white rounded-lg shadow-lg" style="word-wrap: break-word">
                            <div class="w-full p-1 overflow-hidden">
                                <p class="font-semibold text-lg">{{ graduation.course }}</p>
                            </div>
                            <div class="w-full p-1 text-gray-500">
                                <p class="font-medium text-sm">{{ graduation.locale }} <br> {{ graduation.graduation_date }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </app-layout>
</template>

<script>
    import { defineComponent } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import moment from 'moment';
    // import JetInputError from '@/Jetstream/InputError.vue'
    // import axios from 'axios';

    export default defineComponent({
        components: {
            AppLayout,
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

            sendInvite: function(userId){
                axios.post(route('api.sendInvite', userId)).then(response => {
                    if(response.data.success){
                        this.partnership = false
                        this.sentInvite = true
                        this.receivedInvite = false
                        this.partnershipId = response.data.success.partnershipId

                        this.partnershipResponseMessage.message = response.data.success.message
                    }

                    if(response.data.error){
                        this.partnershipResponseMessage.message = response.data.error.message
                    }
                })
            },

            acceptPartnership: function (partnershipId){
                axios.post(route('api.updatePartnership', partnershipId)).then(response => {
                    if(response.data.success){
                        this.partnership = true
                        this.sentInvite = false
                        this.receivedInvite = false

                        this.partnershipResponseMessage.message = response.data.success.message
                    }

                    if(response.data.error){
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
                    }

                    if(response.data.error){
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
                }

                if(response.data.unknownPartnership){
                    this.partnership = null;
                }
            })
        }
    })
</script>