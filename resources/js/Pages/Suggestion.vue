<template>
    <app-layout title="Sugestões">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Sugestões para melhorar a plataforma
            </h2>
        </template>

        <div class="py-12 mx-2">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl rounded-lg">
                    <div>
                        <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                            <div>
                                <jet-application-logo class="block h-12 w-auto" />
                            </div>

                            <div class="mt-8 text-2xl">
                                Olá!
                            </div>

                            <div class="mt-6 text-gray-500">
                                Nós da Suitless estamos trabalhando duro para fazer com que você consiga, com cada vez mais facilidade, realizar aquela parceria e mostrar o seu projeto para a humanidade!
                                <br><br>
                                Portanto, resolvemos disponibilizar essa área para que você compartilhe conosco o que gostaria que tivesse, que fosse melhorado, ou qualquer uma sugestão/crítica em nossa plataforma.
                                <br><br>
                                Sinta-se livre para dizer o que quiser!
                                <br><br>
                                Obs: Caso tenha muito a dizer, pode enviar mais de uma!
                                <hr class="my-3 h-2">
                                Caso queira nos contar como está sendo a sua experiência aqui na Suitless,  
                                <a class="font-semibold underline" :href="route('get-feedbackPage')" target="_blank">clique aqui!</a>
                            </div>
                        </div>

                        <div class="bg-gray-200 bg-opacity-25 grid grid-cols-1">
                            <span v-if="suggestionResponse.message" class="mx-auto my-3 p-3 bg-white rounded-lg shadow-lg text-lg">{{ suggestionResponse.message }}</span>
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="ml-4 text-lg text-gray-600 leading-7 font-semibold">Qual a sua sugestão/crítica?</div>
                                </div>
                                <form v-on:submit.prevent="sendSuggestion()">
                                    <div class="w-full p-3 my-3 bg-white rounded-lg shadow-lg">
                                        <input class="w-full border-none outline-none bg-transparent rounded-lg" type="text" max-length="100" name="suggestion" id="suggestion" placeholder="Digite aqui!">
                                        <jet-input-error :message="errorFormat(suggestionForm.errors.suggestion)" class="mt-2 font-semibold" />
                                        <button class="w-full mt-4 mb-2 p-3 rounded-lg shadow-lg bg-gray-100 hover:bg-gray-300 hover:text-white font-semibold text-lg" type="submit">Enviar</button>
                                    </div>
                                </form>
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
                        document.getElementById('suggestion').value = ''
                    } else {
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
