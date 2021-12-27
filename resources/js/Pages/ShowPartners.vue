<template>
    <app-layout title="Parcerias">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Suas Parcerias
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 sm:px-20 bg-white">
                        <div>
                            <jet-application-logo class="block h-12 w-auto" />
                        </div>

                        <div class="mt-8 text-2xl">
                            Ambiente das parcerias
                        </div>

                        <div class="mt-6 text-gray-500">
                            Aqui é onde você terá o controle dos seus parceiros, dos convites enviados por você, assim como os convites enviados à você!
                        </div>
                    </div>
                </div>
            </div>
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="overflow-hidden">
                    <div class="grid grid-cols-3 mt-8">
                        <div
                            @click="myPartners()" 
                            class="p-3 bg-white mx-auto my-auto border-r rounded-lg shadow-lg hover:cursor-pointer hover:bg-gray-400 hover:text-white">
                            <div class="flex items-center text-center">
                                <div class="mx-auto text-lg leading-7 font-semibold">Minhas Parcerias</div>
                            </div>
                        </div>

                        <div 
                            @click="sentInvites()"
                            class="p-3 md:mt-0 bg-white mx-auto border-r my-auto rounded-lg shadow-lg hover:cursor-pointer hover:bg-gray-400 hover:text-white">
                            <div class="flex items-center text-center">
                                <div class="mx-auto text-lg leading-7 font-semibold">Convites Enviados</div>
                            </div>
                        </div>

                        <div 
                            @click="receivedInvites()"
                            class="p-3 md:mt-0 bg-white mx-auto my-auto rounded-lg shadow-lg hover:cursor-pointer hover:bg-gray-400 hover:text-white">
                            <div class="flex items-center text-center">
                                <div
                                    :style="($page.props.user.partner_notifications) ? 'color: #FF7247' : ''"
                                    class="mx-auto text-lg leading-7 font-semibold">
                                    Convites Recebidos
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="py-8 px-3">
                        <div class="bg-white rounded-lg shadow-lg">
                            <div class="p-6 sm:px-20" id="myPartners" style="display: none">
                                <div class="mt-8 text-2xl">
                                    Suas parcerias
                                </div>
                                <div v-if="partners">
                                    <div class="grid grid-cols-1 md:grid-cols-3">
                                        <div class="p-3" v-for="partner in partners" :key="partner.id" >
                                            <a :href="route('get-userPage', partner.id)" target="_blank" class="text-sm p-6 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-gray-50 rounded-lg shadow-lg text-center">
                                                <img class="flex h-12 w-12 mx-auto rounded-full object-cover" :src="partner.profile_photo_url">
                                                <p class="flex mx-auto" style="word-wrap: break-word">
                                                    {{ partner.name }}
                                                </p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="partners.message">
                                    <div class="p-3">
                                        <div class="text-sm p-6 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-gray-50 rounded-lg shadow-lg text-center">
                                            <p class="flex mx-auto" style="word-wrap: break-word">
                                                {{ partners.message }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 sm:px-20" id="sentInvites" style="display: none">
                                <div class="mt-8 text-2xl">
                                    Convites enviados
                                </div>
                                <div v-if="invitesSent.invites">
                                    <div class="grid grid-cols-1 md:grid-cols-3">
                                        <div class="p-3" v-for="partner_sent in invitesSent.invites" :key="partner_sent.id">
                                            <a :href="route('get-userPage', partner_sent.id)" target="_blank" class="text-sm p-6 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-gray-50 rounded-lg shadow-lg text-center">
                                                <img class="flex h-12 w-12 mx-auto rounded-full object-cover" :src="partner_sent.profile_photo_url">
                                                <p class="flex mx-auto" style="word-wrap: break-word">
                                                    {{ partner_sent.name }}
                                                </p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="invitesSent.message">
                                    <div class="p-3">
                                        <div class="text-sm p-6 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-gray-50 rounded-lg shadow-lg text-center">
                                            <p class="flex mx-auto" style="word-wrap: break-word">
                                                {{ invitesSent.message }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 sm:px-20" id="receivedInvites" style="display: none">
                                <div class="mt-8 text-2xl">
                                    Convites recebidos
                                </div>
                                <div v-if="invitesReceived.invites">
                                    <div class="grid grid-cols-1 md:grid-cols-3">
                                        <div class="p-3" v-for="partner_received in invitesReceived.invites" :key="partner_received.id">
                                            <a :href="route('get-userPage', partner_received.id)" target="_blank" class="text-sm p-6 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-gray-50 rounded-lg shadow-lg text-center">
                                                <img class="flex h-12 w-12 mx-auto rounded-full object-cover" :src="partner_received.profile_photo_url">
                                                <p class="flex mx-auto" style="word-wrap: break-word">
                                                    {{ partner_received.name }}
                                                </p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="invitesReceived.message">
                                    <div class="p-3">
                                        <div class="text-sm p-6 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-gray-50 rounded-lg shadow-lg text-center">
                                            <p class="flex mx-auto" style="word-wrap: break-word">
                                                {{ invitesReceived.message }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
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
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import JetInputError from '@/Jetstream/InputError.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetInputError
        },

        data() {
            return {
                partners: {},
                invitesSent: {},
                invitesReceived: {},
            }
        },

        methods: {
            myPartners: function (){
                if(document.getElementById('myPartners').style.display == 'none'){
                    document.getElementById('myPartners').style.display = ''
                    document.getElementById('sentInvites').style.display = 'none'
                    document.getElementById('receivedInvites').style.display = 'none'

                } else {
                    document.getElementById('myPartners').style.display = 'none'
                }
            },

            sentInvites: function (){
                if(document.getElementById('sentInvites').style.display == 'none'){
                    document.getElementById('sentInvites').style.display = ''
                    document.getElementById('myPartners').style.display = 'none'
                    document.getElementById('receivedInvites').style.display = 'none'
                } else {
                    document.getElementById('sentInvites').style.display = 'none'
                }
            },

            receivedInvites: function (){
                if(document.getElementById('receivedInvites').style.display == 'none'){
                    document.getElementById('receivedInvites').style.display = ''
                    document.getElementById('sentInvites').style.display = 'none'
                    document.getElementById('myPartners').style.display = 'none'

                    axios.delete(route('api.destroyPartnerNotification', this.$page.props.user.id)).then(() => {
                        this.$page.props.user.partner_notifications = false;
                    })
                } else {
                    document.getElementById('receivedInvites').style.display = 'none'
                }
            }
        },

        mounted() {
            axios.get(route('api.getMyPartners')).then(response => {
                if(response.data.partners){
                    this.partners = response.data.partners
                }

                if(response.data.message){
                    this.partners.message = response.data.message
                }
            })

            axios.get(route('api.getInvitesSent')).then(response => {
                if(response.data.invites){
                    this.invitesSent.invites = response.data.invites
                }

                if(response.data.message){
                    this.invitesSent.message = response.data.message
                }
            })

            axios.get(route('api.getInvitesReceived')).then(response => {
                if(response.data.invites){
                    this.invitesReceived.invites = response.data.invites
                }

                if(response.data.message){
                    this.invitesReceived.message = response.data.message
                }
            })

        }
    })
</script>