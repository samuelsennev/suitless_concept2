<template>
    <app-layout title="Parcerias">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Suas Parcerias
            </h2>
        </template>

        <div class="py-12 mx-2">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl rounded-lg">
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
                    <div class="py-8">
                        <div class="bg-white rounded-lg shadow-lg">
                            <div class="p-6 sm:px-20" id="myPartners">
                                <div class="mt-8 text-2xl">
                                    Suas parcerias
                                </div>
                                <div v-if="partners.available">
                                    <!-- SEARCH PARTNERS FORM -->
                                    <form class="my-3 p-3 mx-1" v-on:submit.prevent="searchPartners">
                                        <span v-if="searchPartnerMessage.error" class="my-3 my-auto text-lg text-center font-semibold rounded-full text-red-600"> {{ searchPartnerMessage.error }} </span>
                                        <div class="flex inline-block grid grid-cols-2">
                                            <div class="border-b-2 mr-2 border-gray-200">
                                                <input class="w-full outline-none border-none rounded-lg bg-transparent focus:outline-none" type="text" name="search_partner" id="search_partner" placeholder="Nome">
                                            </div>
                                            <button class="bg-gray-200 rounded-lg shadow-lg hover:bg-gray-400 hover:text-white" type="submit"><p class="font-semibold">Procurar</p></button>
                                        </div>
                                    </form>

                                    <!-- PARTNERS FOUND -->
                                    <div id="partnersFound">
                                        <span v-if="searchPartnerMessage.message" class="my-3 my-auto text-lg text-center font-semibold rounded-full"> {{ searchPartnerMessage.message }} </span>
                                        <div v-if="partnersFound.length > 0">
                                            <div class="grid grid-cols-1 md:grid-cols-3">
                                                <div class="p-3" v-for="partner in partnersFound" :key="partner.id" >
                                                    <a :href="route('get-userPage', partner.id)" target="_blank" class="text-sm p-6 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-gray-50 rounded-lg shadow-lg text-center">
                                                        <img class="flex h-12 w-12 mx-auto rounded-full object-cover" :src="partner.profile_photo_url">
                                                        <p class="flex mx-auto" style="word-wrap: break-word">
                                                            {{ partner.name }}
                                                        </p>
                                                    </a>
                                                </div>
                                            </div>
                                            <hr class="my-3">
                                        </div>
                                    </div>

                                    <!-- PARTNERS OUT OF SEARCH RESULT -->
                                    <div class="grid grid-cols-1 md:grid-cols-3">
                                        <div class="p-3" v-for="partner in partners.available" :key="partner.id" >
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
                                        <div class="text-sm p-6 w-full my-auto inline-flex flex flex-col font-semibold text-base bg-gray-50 rounded-lg shadow-lg text-center">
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
                                    <!-- SEARCH PARTNERS FORM -->
                                    <form class="my-3 p-3 mx-1" v-on:submit.prevent="searchPendentInvites">
                                        <span v-if="searchPendentInvitesMessage.error" class="my-3 my-auto text-lg text-center font-semibold rounded-full text-red-600"> {{ searchPendentInvitesMessage.error }} </span>
                                        <div class="flex inline-block grid grid-cols-2">
                                            <div class="border-b-2 mr-2 border-gray-200">
                                                <input class="w-full outline-none border-none rounded-lg bg-transparent focus:outline-none" type="text" name="search_pendent_invites" id="search_pendent_invites" placeholder="Nome">
                                            </div>
                                            <button class="bg-gray-200 rounded-lg shadow-lg hover:bg-gray-400 hover:text-white" type="submit"><p class="font-semibold">Procurar</p></button>
                                        </div>
                                    </form>

                                    <!-- PENDENT INVITES FOUND -->
                                    <div id="partnersFound">
                                        <span v-if="searchPendentInvitesMessage.message" class="my-3 my-auto text-lg text-center font-semibold rounded-full"> {{ searchPendentInvitesMessage.message }} </span>
                                        <div class="grid grid-cols-1 md:grid-cols-3">
                                            <div class="p-3" v-for="partner in pendentInvitesFound" :key="partner.id" >
                                                <a :href="route('get-userPage', partner.id)" target="_blank" class="text-sm p-6 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-gray-50 rounded-lg shadow-lg text-center">
                                                    <img class="flex h-12 w-12 mx-auto rounded-full object-cover" :src="partner.profile_photo_url">
                                                    <p class="flex mx-auto" style="word-wrap: break-word">
                                                        {{ partner.name }}
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                        <hr class="my-3">
                                    </div>

                                    <!-- PENDENT INVITES OUT OF SEARCH RESULT -->
                                    <div class="grid grid-cols-1 md:grid-cols-3">
                                        <div v-if="invitesSent.length > 0">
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
                                    <!-- SEARCH RECEIVED INVITES FORM -->
                                    <form class="my-3 p-3 mx-1" v-on:submit.prevent="searchReceivedInvites">
                                        <span v-if="searchReceivedInvitesMessage.error" class="my-3 my-auto text-lg text-center font-semibold rounded-full text-red-600"> {{ searchReceivedInvitesMessage.error }} </span>
                                        <div class="flex inline-block grid grid-cols-2">
                                            <div class="border-b-2 mr-2 border-gray-200">
                                                <input class="w-full outline-none border-none rounded-lg bg-transparent focus:outline-none" type="text" name="search_received_invites" id="search_received_invites" placeholder="Nome">
                                            </div>
                                            <button class="bg-gray-200 rounded-lg shadow-lg hover:bg-gray-400 hover:text-white" type="submit"><p class="font-semibold">Procurar</p></button>
                                        </div>
                                    </form>

                                    <!-- RECEIVED INVITES FOUND -->
                                    <div id="partnersFound">
                                        <span v-if="searchReceivedInvitesMessage.message" class="my-3 my-auto text-lg text-center font-semibold rounded-full"> {{ searchReceivedInvitesMessage.message }} </span>
                                        <div v-if="receivedInvitesFound.length > 0">
                                            <div class="grid grid-cols-1 md:grid-cols-3">
                                                <div class="p-3" v-for="partner in receivedInvitesFound" :key="partner.id" >
                                                    <a :href="route('get-userPage', partner.id)" target="_blank" class="text-sm p-6 w-full my-auto inline-flex flex flex-col font-semibold text-lg bg-gray-50 rounded-lg shadow-lg text-center">
                                                        <img class="flex h-12 w-12 mx-auto rounded-full object-cover" :src="partner.profile_photo_url">
                                                        <p class="flex mx-auto" style="word-wrap: break-word">
                                                            {{ partner.name }}
                                                        </p>
                                                    </a>
                                                </div>
                                            </div>
                                            <hr class="my-3">
                                        </div>
                                    </div>

                                    <!-- RECEIVED INVITES OUT OF SEARCH RESULT -->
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

                searchPartnerMessage: {
                    message: "",
                    error: "",
                },

                searchPendentInvitesMessage: {
                    message: "",
                    error: "",
                },

                searchReceivedInvitesMessage: {
                    message: "",
                    error: "",
                },

                partnersFound: [],
                pendentInvitesFound: [],
                receivedInvitesFound: [],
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

            searchPartners: function(){
                this.partnersFound = []
                var userName = document.getElementById('search_partner').value
                userName = userName.trim()
                if(userName == ""){
                    this.searchPartnerMessage.error = "Você precisa digitar alguma coisa"
                } else {
                    const user = this.partners.available.filter((user) => {
                        if(user.name.includes(userName)) {
                            document.getElementById('search_partner').value = ""
                            this.partnersFound.push(user)

                            this.searchPartnerMessage.message = `Encontrei essas pessoas com: "${userName}"`
                        } else {
                            this.searchPartnerMessage.message = `Não encontrei ninguém com: "${userName}"`
                        }
                    })
                    this.searchPartnerMessage.error = ""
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

            searchPendentInvites: function(){
                this.pendentInvitesFound = []
                var userName = document.getElementById('search_pendent_invites').value
                userName = userName.trim()
                if(userName == ""){
                    this.searchPendentInvitesMessage.error = "Você precisa digitar alguma coisa"
                } else {
                    const user = this.invitesSent.invites.filter((user) => {
                        if(user.name.includes(userName)) {
                            document.getElementById('search_pendent_invites').value = ""
                            this.pendentInvitesFound.push(user)
                            this.searchPendentInvitesMessage.message = `Encontrei essas pessoas com: "${userName}"`
                        } else {
                            this.searchPendentInvitesMessage.message = `Não encontrei ninguém com: "${userName}"`
                        }
                    })
                    this.searchPendentInvitesMessage.error = ""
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
            },

            searchReceivedInvites: function(){
                this.receivedInvitesFound = []
                var userName = document.getElementById('search_received_invites').value
                userName = userName.trim()
                if(userName == ""){
                    this.searchReceivedInvitesMessage.error = "Você precisa digitar alguma coisa"
                } else {
                    const user = this.invitesReceived.invites.filter((user) => {
                        if(user.name.includes(userName)) {
                            document.getElementById('search_received_invites').value = ""
                            this.receivedInvitesFound.push(user)
                            this.searchReceivedInvitesMessage.message = `Encontrei essas pessoas com: "${userName}"`
                        } else {
                            this.searchReceivedInvitesMessage.message = `Não encontrei ninguém com: "${userName}"`
                        }
                    })
                    this.searchReceivedInvitesMessage.error = ""
                }
            },
        },

        mounted() {
            axios.get(route('api.getMyPartners')).then(response => {
                if(response.data.partners){
                    this.partners.available = response.data.partners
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