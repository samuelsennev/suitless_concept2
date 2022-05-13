<template>
    <app-layout title="Parcerias">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 mt-20 md:pt-0 md:pr-0 md:pl-0">
                            <div class="w-full mx-2 p-2 mt-12 flex inline-flex items-center">
                                <jet-nav-link :href="route('get-userPage', userFound.name.replaceAll(' ', '_') + '_' + userFound.id)" class="bg-gray-200 p-1 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                    </svg>
                                </jet-nav-link>
                            </div>
                            <div class="flex flex-col">
                                <div class="w-full mb-2 flex inline-flex items-center text-base font-semibold text-gray-600">
                                    <p class="pl-2 mx-2">
                                        Seu convite
                                    </p>
                                </div>

                                <!-- Send Invite Form -->
                                <form v-on:submit.prevent="sendInvite" class="shadow-md rounded-2xl mb-3 p-4 bg-white mx-2 items-center justify-between">
                                    <div class="w-full flex inline-flex text-gray-500 text-base font-light mb-2">
                                        <span class="items-center my-auto">De:</span>
                                        <div class="rounded-2xl w-full p-2 bg-gray-100 mx-2">
                                            <div class="w-full">
                                                <div class="flex items-center">
                                                    <img :src="$page.props.user.profile_photo_url" :alt="$page.props.user.name" class="h-8 w-8 rounded-full inline-block object-cover flex-shrink-0">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-sm text-black dark:text-white ml-2">
                                                            {{ $page.props.user.name }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-full flex inline-flex text-gray-500 text-base font-light">
                                        <span class="items-center my-auto">Para:</span>
                                        <div class="rounded-2xl w-full p-2 bg-gray-100 mx-2">
                                            <div class="w-full">
                                                <div class="flex items-center">
                                                    <img :src="userFound.profile_photo_url" :alt="userFound.name" class="h-8 w-8 rounded-full inline-block object-cover flex-shrink-0">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-sm text-black dark:text-white ml-2">
                                                            {{ userFound.name }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="my-5 border-b border-gray-100"></div>
                                    <div class="w-full flex inline-flex text-gray-500 text-base font-light">
                                        <span class="items-center my-auto">Assunto:</span>
                                        <p class="w-full pl-2 mx-2 text-gray-700 font-semibold">
                                            Convite de parceria
                                        </p>
                                    </div>
                                    <div class="my-5 border-b border-gray-100"></div>
                                    <div class="w-full mb-3 text-gray-500 text-base font-light">
                                        <span class="w-full items-center my-auto">Mensagem:</span>
                                        <jet-input-error :message="sendInviteForm.error" class="font-semibold" />
                                    </div>
                                    <div class="w-full mb-3 rounded-2xl bg-gray-100 p-2">
                                        <span 
                                            contenteditable="true" 
                                            class="w-full pl-1 max-w-xs outline-none text-gray-600"
                                            name="invite_message" 
                                            id="invite_message" 
                                            style="border: transparent"
                                            value="null">
                                            Olá, {{ userFound.name.split(" ")[0] }}! Gostaria de você no meu projeto.
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-end mt-4">
                                        <Link :href="route('get-userPage', userFound.name.replaceAll(' ', '_') + '_' + userFound.id)" class="bg-gray-50 rounded-lg shadow-md p-2 text-sm text-gray-600 hover:bg-gray-100">
                                            Cancelar
                                        </Link>
                                        <jet-button class="ml-4 shadow-md" :class="{ 'opacity-25': sendInviteForm.processing }" :disabled="sendInviteForm.processing">
                                            Enviar
                                        </jet-button>
                                    </div>
                                </form>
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
    import moment from 'moment';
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
            userFound: Object,
        },

        data() {
            return {
                sendInviteForm: this.$inertia.form({
                    invite_message: '',
                    error: ''
                })
            }
        },

        methods: {

            sendInvite: function(){
                this.sendInviteForm.invite_message = document.getElementById('invite_message').textContent

                if(this.sendInviteForm.invite_message.trim() == '' || this.sendInviteForm.invite_message.trim() == null){
                    this.sendInviteForm.error = 'Esse campo precisa ser preenchido'
                } else {
                    axios.post(route('api.sendInvite', this.userFound.id), {
                        invite_message: this.sendInviteForm.invite_message
                    }).then(response => {
                        if(!response.data.error){
                            this.sendInviteForm.reset()

                            axios.post(route('api.storePartnerNotification'), {
                                user_from: this.$page.props.user.id,
                                user_to: this.userFound.id,
                                content: `${this.$page.props.user.name.split(' ')[0]} te enviou um convite de parceria!`,
                            })

                            return Inertia.get(route('get-userPage', this.userFound.name.replaceAll(' ', '_') + '_' + this.userFound.id))
                        }

                        this.sendInviteForm.error = response.data.error
                    })
                }
            },

            mounted() {
                document.getElementById('invite_message').addEventListener("input", function() {
                    let invite_message_value = this.textContent.trim()
                    if (invite_message_value == '' || invite_message_value == null) {
                        document.getElementById('invite_message').style.display = ""
                        document.getElementById('invite_message').style.color = "red"
                        document.getElementById('invite_message').innerHTML = "Você precisa digitar algo..."
                    }
                }, false)
            }
        }
    })
</script>