<template>
    <app-layout :title="userFound.name">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 mt-20 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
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
                                                    <jet-nav-link :href="route('send-invite-page', userFound.name.replaceAll(' ', '_'))" class="w-full rounded-2xl">
                                                        <div class="w-full rounded-2xl text-sm shadow-md bg-gray-200 hover:bg-gray-300 hover:text-white">
                                                            <p 
                                                                class="p-2 mx-auto w-full my-auto inline-flex flex flex-col font-semibold text-sm text-center" 
                                                                style="word-wrap: break-word;">
                                                                Enviar Convite
                                                            </p>
                                                        </div>
                                                    </jet-nav-link>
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
                                                    <jet-nav-link class="mx-2 rounded-2xl shadow-md bg-gray-200 hover:bg-gray-300 hover:text-white" v-if="partnership == true" :href="route('chat', {chat_with: userFound.name.split(' ')[0]})">
                                                        <div class="text-sm">
                                                            <p 
                                                                class="p-2 mx-auto w-full my-auto inline-flex flex flex-col font-semibold text-sm text-center" 
                                                                style="word-wrap: break-word">
                                                                Enviar Mensagem
                                                            </p>
                                                        </div>
                                                    </jet-nav-link>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3 mx-2 inline-block">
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
                                        <div class="w-full mt-3 ml-4">
                                            <p class="text-base dark:text-white">
                                                Experiências
                                            </p>
                                        </div>
                                        <div v-for="user_experience in userFound.experiences" :key="user_experience.id" class="shadow-md rounded-2xl my-2 p-3 bg-white dark:bg-gray-700 mx-3">
                                            <!-- Experience Header -->
                                            <div class="flex items-center justify-between mb-4">
                                                <div class="flex items-center">
                                                    <img :src="userFound.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                            {{ userFound.name }}
                                                        </span>
                                                        <span v-if="user_experience.created_at == user_experience.updated_at" :id="`experience_${user_experience.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ formatDate(new Date().getTime(), new Date(user_experience.created_at).getTime()) }}
                                                        </span>
                                                        <span v-else :id="`experience_${user_experience.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ formatDate(new Date().getTime(), new Date(user_experience.created_at).getTime()) }} (Editado)
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Experience body -->
                                            <div class="flex items-center justify-between space-x-12">
                                                <div class="flex flex-col">
                                                    <span class="font-bold text-lg text-black dark:text-white ml-2">
                                                        {{ user_experience.experience }}
                                                    </span>
                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                        {{ user_experience.locale }} - {{ user_experience.experience_date }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="border border-gray-100">
                                        <div class="w-full mt-3 ml-4">
                                            <p class="text-base dark:text-white">
                                                Certificados
                                            </p>
                                        </div>
                                        <div v-for="user_graduation in userFound.graduations" :key="user_graduation.id" class="shadow-md rounded-2xl my-2 p-3 bg-white dark:bg-gray-700 mx-3">
                                            <!-- Graduation Header -->
                                            <div class="flex items-center justify-between mb-4">
                                                <div class="flex items-center">
                                                    <img :src="userFound.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                            {{ userFound.name }}
                                                        </span>
                                                        <span v-if="user_graduation.created_at == user_graduation.updated_at" :id="`graduation_${user_graduation.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ formatDate(new Date().getTime(), new Date(user_graduation.created_at).getTime()) }}
                                                        </span>
                                                        <span v-else :id="`graduation_${user_graduation.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ formatDate(new Date().getTime(), new Date(user_graduation.created_at).getTime()) }} (Editado)
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Graduation body -->
                                            <div class="flex items-center justify-between space-x-12">
                                                <div class="flex flex-col">
                                                    <span class="font-bold text-lg text-black dark:text-white ml-2">
                                                        {{ user_graduation.course }}
                                                    </span>
                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                        {{ user_graduation.locale }} - {{ user_graduation.graduation_date }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- IDEAS SECTION -->
                                        <hr class="border border-gray-100">
                                        <div class="w-full mt-3 ml-4">
                                            <p class="text-base dark:text-white">
                                                Ideias
                                            </p>
                                        </div>
                                        <!-- Ideas -->
                                        <div v-for="user_idea in userFound.ideas" :key="user_idea.id" class="shadow-md rounded-2xl my-2 p-3 bg-white dark:bg-gray-700 mx-3">
                                            <!-- Ideas Header -->
                                            <div class="flex items-center justify-between mb-4">
                                                <div class="flex items-center">
                                                    <img :src="userFound.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                            {{ userFound.name }}
                                                        </span>
                                                        <span v-if="user_idea.created_at == user_idea.updated_at" :id="`user_idea_${user_idea.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ formatDate(new Date().getTime(), new Date(idea.created_at).getTime()) }}
                                                        </span>
                                                        <span v-else :id="`user_idea_${user_idea.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                            {{ formatDate(new Date().getTime(), new Date(user_idea.created_at).getTime()) }} (Editado)
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Idea body -->
                                            <div class="flex items-center justify-between space-x-12">
                                                <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md">
                                                    <div class="flex inline-flex items-center">
                                                        <p class="font-bold text-lg ml-2">{{ user_idea.title }}</p>
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </div>
                                                    <p class="ml-2 text-sm">{{ user_idea.content }}</p>
                                                </div>
                                            </div>

                                            <!-- Join requests -->
                                            <div class="w-full mt-4 mb-2 flex inline-flex">
                                                <div class="flex inline-flex items-center mx-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <span class="h-3 w-3 mt-1 ml-1 flex items-center text-base font-medium text-gray-400">{{ user_idea.post.join_requests.length }}</span>
                                                </div>
                                            </div>

                                            <div class="border-t border-gray-100 mt-2"> 
                                                <div class="mt-3 grid grid-cols-1 items-center">
                                                    <div class="mx-1">
                                                        <button @click="seePost(user_idea.post.id)" class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-indigo-500">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            <span class="ml-2 text-xs font-semibold md:text-sm">Ver informações</span>
                                                        </button>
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
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import { Inertia } from '@inertiajs/inertia';

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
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
            },

            seePost(postId){
                Inertia.get(route('seePost', postId))
            },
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