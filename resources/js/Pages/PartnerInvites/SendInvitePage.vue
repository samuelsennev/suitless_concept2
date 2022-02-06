<template>
    <app-layout title="Parcerias">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex">
                <a :href="route('home')" class="hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg> 
                </a>
                /
                <a :href="route('get-userPage', userFound.name.replaceAll(' ', '_'))" class="hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </a>
                /
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <p class="ml-2">Convite para {{ userFound.name }}</p>
            </h2>
        </template>

        <div class="max-w-lg mx-auto mt-4">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="w-full mx-2 p-2 flex inline-flex items-center">
                            <a :href="route('get-userPage', userFound.name.replaceAll(' ', '_'))" class="bg-gray-200 p-2 rounded-2xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                            </a>
                        </div>
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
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
                                        <Link :href="route('get-userPage', userFound.name.replaceAll(' ', '_'))" class="bg-gray-50 rounded-lg shadow-md p-2 text-sm text-gray-600 hover:bg-gray-100">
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
    import JetButton from '@/Jetstream/Button.vue'
    import { Link } from '@inertiajs/inertia-vue3'
    import moment from 'moment';

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetInputError,
            JetButton,
            Link,
        },

        props: {
            userFound: Object, // paginated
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
                    this.sendInviteForm.post(this.route('sendInvite', this.userFound.id), {
                        onFinish: () => this.sendInviteForm.reset(),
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