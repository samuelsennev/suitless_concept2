<template>
    <app-layout title="Nos Avalie">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Você e a Suitless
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
                                Oi rs!
                            </div>

                            <div class="mt-6 text-gray-500">
                                Gostaria de nos dizer como está sendo a sua experiência aqui dentro da plataforma?
                                <br><br>
                                Pode ser algo trivial para você, mas para nós é super importante! Não queremos te forçar. Se não estiver afim, não precisa fazer. Mas se fizer, por favor, seja sincero ;)
                                <br><br>
                                Atenciosamente,
                                <br>
                                <p class="font-semibold" style="color: #FF7247">Time Suitless.</p> 
                            </div>
                        </div>

                        <div class="bg-gray-200 bg-opacity-25 grid grid-cols-1">
                            <span v-if="feedbackResponse.message" class="mx-auto my-3 p-3 bg-white rounded-lg shadow-lg text-lg text-grenn-400">{{ feedbackResponse.message }}</span>
                            <form v-on:submit.prevent="sendFeedback()">
                                <div class="p-6">
                                    <div class="flex items-center">
                                        <div class="ml-4 text-lg text-gray-600 leading-7 font-semibold">Como está sendo a sua experiência aqui com a gente?</div>
                                    </div>
                                    <div class="w-full p-3 my-3 bg-white rounded-lg shadow-lg">
                                        <input class="w-full border-none outline-none bg-transparent rounded-lg" type="text" max-length="100" name="experience" id="experience" placeholder="Sua resposta">
                                        <jet-input-error :message="errorFormat(feedbackForm.errors.experience)" class="mt-2 font-semibold" />
                                    </div>
                                    <div class="flex items-center">
                                        <div class="ml-4 text-lg text-gray-600 leading-7 font-semibold">Como foi a sua experiência no ambiente "Encontrar"?</div>
                                    </div>
                                    <div class="w-full p-3 my-3 bg-white rounded-lg shadow-lg">
                                        <input class="w-full border-none outline-none bg-transparent rounded-lg" type="text" max-length="100" name="ambiente_encontrar" id="ambiente_encontrar" placeholder="Sua resposta">
                                        <jet-input-error :message="errorFormat(feedbackForm.errors.ambiente_encontrar)" class="mt-2 font-semibold" />
                                    </div>
                                    <div class="flex items-center">
                                        <div class="ml-4 text-lg text-gray-600 leading-7 font-semibold">Como foi a sua experiência no ambiente "Parcerias"?</div>
                                    </div>
                                    <div class="w-full p-3 my-3 bg-white rounded-lg shadow-lg">
                                        <input class="w-full border-none outline-none bg-transparent rounded-lg" type="text" max-length="100" name="ambiente_parcerias" id="ambiente_parcerias" placeholder="Sua resposta">
                                        <jet-input-error :message="errorFormat(feedbackForm.errors.ambiente_parcerias)" class="mt-2 font-semibold" />
                                    </div>
                                    <div class="flex items-center">
                                        <div class="ml-4 text-lg text-gray-600 leading-7 font-semibold">Encontrou quem estava procurando?</div>
                                    </div>
                                    <div class="w-full p-3 my-3 bg-white rounded-lg shadow-lg">
                                        <input class="w-full border-none outline-none bg-transparent rounded-lg" type="text" max-length="100" name="resultado" id="resultado" placeholder="Sua resposta">
                                        <jet-input-error :message="errorFormat(feedbackForm.errors.resultado)" class="mt-2 font-semibold" />
                                    </div>
                                    <div class="flex items-center">
                                        <div class="ml-4 text-lg text-gray-600 leading-7 font-semibold">Após realizar uma parceria, você entrou em contato com a pessoa? Se sim, foi pelo chat?</div>
                                    </div>
                                    <div class="w-full p-3 my-3 bg-white rounded-lg shadow-lg">
                                        <input class="w-full border-none outline-none bg-transparent rounded-lg" type="text" max-length="100" name="contato" id="contato" placeholder="Sua resposta">
                                        <jet-input-error :message="errorFormat(feedbackForm.errors.contato)" class="mt-2 font-semibold" />
                                    </div>
                                    <div class="flex items-center">
                                        <div class="ml-4 text-lg text-gray-600 leading-7 font-semibold">De 1 a 5, quanto você recomendaria a Suitless para algum amigo ou familiar?</div>
                                    </div>
                                    <div class="w-full p-3 my-3 bg-white rounded-lg shadow-lg">
                                        <select class="w-full border-none outline-none bg-transparent rounded-lg" id="nivel_recomendacao" name="nivel_recomendacao">
                                            <option value="1" selected>1 - Nunca!</option>
                                            <option value="2">2 - Improvável.</option>
                                            <option value="3">3 - Talvez...</option>
                                            <option value="4">4 - Provável.</option>
                                            <option value="5">5 - O mundo precisa ver isso!</option>
                                        </select>
                                    </div>
                                    <button class="w-full mt-4 mb-2 p-3 rounded-lg shadow-lg bg-gray-200 hover:bg-gray-300 hover:text-white font-semibold text-lg" type="submit">Enviar</button>
                                </div>
                            </form>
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
                    message: "",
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
                        document.getElementById('experience').value = ''
                        document.getElementById('ambiente_encontrar').value = ''
                        document.getElementById('ambiente_parcerias').value = ''
                        document.getElementById('resultado').value = ''
                        document.getElementById('contato').value = ''
                        document.getElementById('nivel_recomendacao').value = 1

                        this.feedbackResponse.message = response.data.error_message

                        document.documentElement.scrollTop
                    } else {
                        if(response.data.message != null || response.data.message != []){
                            document.getElementById('experience').value = ''
                            document.getElementById('ambiente_encontrar').value = ''
                            document.getElementById('ambiente_parcerias').value = ''
                            document.getElementById('resultado').value = ''
                            document.getElementById('contato').value = ''
                            document.getElementById('nivel_recomendacao').value = 1

                            this.feedbackResponse.message = response.data.success_message

                            document.getElementById("navbar").scrollIntoView()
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
