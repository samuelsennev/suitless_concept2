<template>
    <app-layout title="Nos Avalie">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex">
                <a :href="route('home')" class="hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg> 
                </a>
                /
                <a :href="route('get-suggestionsPage')" class="hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg> 
                </a>
                /
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <p class="ml-2">Você e a Suitless</p>
            </h2>
        </template>

        <div class="max-w-lg mx-auto mt-4">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col">
                                <div class="grid grid-cols-1">
                                    <div class="mx-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                        <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                            <div class="flex items-center justify-between p-3">
                                                <div class="flex items-center">
                                                    <jet-application-logo class="block h-12 w-auto" />
                                                    <div class="flex flex-col">
                                                        <p class="font-bold text-md text-black dark:text-white ml-2">
                                                            Time Suitless
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <div class="px-3 mb-2 text-sm sm:text-base md:text-base lg:text-base text-gray-500">
                                                        Gostaria de nos dizer como está sendo a sua experiência aqui dentro da plataforma?
                                                        <br><br>
                                                        Pode ser algo trivial para você, mas para nós é super importante! Não queremos te forçar. Se não estiver afim, não precisa fazer. Mas se fizer, por favor, seja sincero ;)
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mx-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                        <div class="flex items-center">
                                            <div class="ml-4 mb-2 text-lg text-gray-600 leading-7 font-semibold">Diga pra nós:</div>
                                        </div>
                                        <div class="shadow-md rounded-2xl p-2 bg-white dark:bg-gray-700 w-full">
                                            <div class="text-base text-gray-500">
                                                <form v-on:submit.prevent="sendFeedback()">
                                                    <div class="p-3">
                                                        <div class="flex items-center">
                                                            <div class="text-base text-gray-600 leading-7 font-semibold">Como está sendo a sua experiência aqui com a gente?</div>
                                                        </div>
                                                        <div class="w-full my-3">
                                                            <input class="w-full px-4 border-none outline-none bg-gray-200 rounded-lg" type="text" max-length="100" name="experience" id="experience" placeholder="Sua resposta">
                                                            <jet-input-error :message="errorFormat(feedbackForm.errors.experience)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="flex items-center">
                                                            <div class="text-base text-gray-600 leading-7 font-semibold">Como foi a sua experiência no ambiente "Encontrar"?</div>
                                                        </div>
                                                        <div class="w-full my-3">
                                                            <input class="w-full px-4 border-none outline-none bg-gray-200 rounded-lg" type="text" max-length="100" name="ambiente_encontrar" id="ambiente_encontrar" placeholder="Sua resposta">
                                                            <jet-input-error :message="errorFormat(feedbackForm.errors.ambiente_encontrar)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="flex items-center">
                                                            <div class="text-base text-gray-600 leading-7 font-semibold">Como foi a sua experiência no ambiente "Parcerias"?</div>
                                                        </div>
                                                        <div class="w-full my-3">
                                                            <input class="w-full px-4 border-none outline-none bg-gray-200 rounded-lg" type="text" max-length="100" name="ambiente_parcerias" id="ambiente_parcerias" placeholder="Sua resposta">
                                                            <jet-input-error :message="errorFormat(feedbackForm.errors.ambiente_parcerias)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="flex items-center">
                                                            <div class="text-base text-gray-600 leading-7 font-semibold">Encontrou quem estava procurando?</div>
                                                        </div>
                                                        <div class="w-full my-3">
                                                            <input class="w-full px-4 border-none outline-none bg-gray-200 rounded-lg" type="text" max-length="100" name="resultado" id="resultado" placeholder="Sua resposta">
                                                            <jet-input-error :message="errorFormat(feedbackForm.errors.resultado)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="flex items-center">
                                                            <div class="text-base text-gray-600 leading-7 font-semibold">Após realizar uma parceria, você entrou em contato com a pessoa? Se sim, foi pelo chat?</div>
                                                        </div>
                                                        <div class="w-full my-3">
                                                            <input class="w-full px-4 border-none outline-none bg-gray-200 rounded-lg" type="text" max-length="100" name="contato" id="contato" placeholder="Sua resposta">
                                                            <jet-input-error :message="errorFormat(feedbackForm.errors.contato)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="flex items-center">
                                                            <div class="text-base text-gray-600 leading-7 font-semibold">De 1 a 5, quanto você recomendaria a Suitless para algum amigo ou familiar?</div>
                                                        </div>
                                                        <div class="w-full my-3">
                                                            <select class="w-full px-4 border-none outline-none bg-gray-200 rounded-lg" id="nivel_recomendacao" name="nivel_recomendacao">
                                                                <option value="1" selected>1 - Nunca!</option>
                                                                <option value="2">2 - Improvável.</option>
                                                                <option value="3">3 - Talvez...</option>
                                                                <option value="4">4 - Provável.</option>
                                                                <option value="5">5 - O mundo precisa ver isso!</option>
                                                            </select>
                                                        </div>
                                                        <div class="flex items-center justify-end text-right">
                                                            <jet-action-message :on="feedbackResponse.message" class="mr-3">
                                                                Valeuuu... É realmente muito importante para nós!
                                                            </jet-action-message>

                                                            <jet-button :class="{ 'opacity-25': feedbackForm.processing }" class="my-2 shadow-md">
                                                                Enviar
                                                            </jet-button>
                                                        </div>
                                                    </div>
                                                </form>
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
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import JetActionMessage from '@/Jetstream/ActionMessage.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import JetInputError from '@/Jetstream/InputError.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetActionMessage,
            JetButton,
            JetInputError,
        },

        data() {
            return {
                feedbackForm: this.$inertia.form({
                    _method: 'POST',
                    experience: '',
                    ambiente_encontrar: '',
                    ambiente_parcerias: '',
                    resultado: '',
                    contato: '',
                    nivel_recomendacao: '',
                    errors: [],
                }),

                feedbackResponse: {
                    message: ""
                }
            }
        },

        methods: {
            sendFeedback: function(){
                this.feedbackForm.experience = document.getElementById('experience').value
                this.feedbackForm.ambiente_encontrar = document.getElementById('ambiente_encontrar').value
                this.feedbackForm.ambiente_parcerias = document.getElementById('ambiente_parcerias').value
                this.feedbackForm.resultado = document.getElementById('resultado').value
                this.feedbackForm.contato = document.getElementById('contato').value
                this.feedbackForm.nivel_recomendacao = document.getElementById('nivel_recomendacao').value

                axios.post(route('api.storeFeedback'), {
                    'experience': this.feedbackForm.experience,
                    'ambiente_encontrar': this.feedbackForm.ambiente_encontrar,
                    'ambiente_parcerias': this.feedbackForm.ambiente_parcerias,
                    'resultado': this.feedbackForm.resultado,
                    'contato': this.feedbackForm.contato,
                    'nivel_recomendacao': this.feedbackForm.nivel_recomendacao,
                }).then(response => {
                    if(response.data.errors){
                        this.feedbackForm.errors = response.data.errors
                    } else {
                        if(response.data.message != null || response.data.message != []){
                            document.getElementById('experience').value = ''
                            document.getElementById('ambiente_encontrar').value = ''
                            document.getElementById('ambiente_parcerias').value = ''
                            document.getElementById('resultado').value = ''
                            document.getElementById('contato').value = ''
                            document.getElementById('nivel_recomendacao').value = 1

                            this.feedbackResponse.message = response.data.message
                        }
                    }
                })
            },

            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },
        }
    })
</script>
