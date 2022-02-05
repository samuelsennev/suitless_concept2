<template>
    <app-layout title="Sugestões">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex">
                <a :href="route('home')" class="hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg> 
                </a>
                /
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <p class="ml-2">Sugestões para a plataforma</p>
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
                                                    <div class="px-3 mb-3 text-sm sm:text-base md:text-base lg:text-base text-gray-500">
                                                        <p class="my-1">
                                                            Nós da Suitless estamos trabalhando duro para fazer com que você consiga, com cada vez mais facilidade, realizar aquela parceria e mostrar o seu projeto para a humanidade!
                                                        </p>
                                                        <p class="my-3">
                                                            Portanto, resolvemos disponibilizar essa área para que você compartilhe conosco o que gostaria que tivesse, que fosse melhorado, ou qualquer uma sugestão/crítica em nossa plataforma.
                                                        </p>
                                                        <p class="my-3">
                                                            Sinta-se livre para dizer o que quiser!
                                                        </p>
                                                        <p class="my-3">
                                                            Obs: Caso tenha muito a dizer, pode enviar mais de uma!
                                                        </p>
                                                        <hr class="my-2">
                                                        <span class="my-3">
                                                            Caso queira nos contar como está sendo a sua experiência aqui na Suitless, <a class="font-semibold underline" :href="route('get-feedbackPage')" target="_blank">clique aqui!</a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mx-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                        <div class="flex items-center">
                                            <div class="ml-4 mb-2 text-lg text-gray-600 leading-7 font-semibold">Qual a sua sugestão/crítica?</div>
                                        </div>
                                        <div class="shadow-md rounded-2xl p-2 bg-white dark:bg-gray-700 w-full">
                                            <div class="text-base mt-3 text-gray-500">
                                                <form v-on:submit.prevent="sendSuggestion()">
                                                    <div class="w-full px-3">
                                                        <input class="w-full border-none outline-none bg-gray-200 rounded-lg" type="text" max-length="100" name="suggestion" id="suggestion" placeholder="Digite aqui!">
                                                        <jet-input-error :message="errorFormat(suggestionForm.errors.suggestion)" class="mt-2 font-semibold" />
                                                        
                                                        <div class="flex items-center justify-end text-right">
                                                            <jet-action-message :on="suggestionResponse.message" class="mr-3">
                                                                Você é incrível!
                                                            </jet-action-message>

                                                            <jet-button class="my-2 shadow-md" :class="{ 'opacity-25': suggestionForm.processing }" >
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
                suggestionForm: this.$inertia.form({
                    _method: 'POST',
                    suggestion: '',
                    errors: "",
                }),

                suggestionResponse: {
                    message: "",
                }
            }
        },

        methods: {
            sendSuggestion: function(){
                this.suggestionForm.suggestion = document.getElementById('suggestion').value

                axios.post(route('api.storeSuggestion'), {
                    'suggestion': this.suggestionForm.suggestion
                }).then(response => {
                    if(response.data.errors){
                        this.suggestionForm.errors = response.data.errors
                    } else {
                        this.suggestionForm.reset();
                        if(response.data.message != null || response.data.message != []){
                            document.getElementById('suggestion').value = ''

                            this.suggestionResponse.message = response.data.message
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
