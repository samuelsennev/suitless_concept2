<template>
    <app-layout title="Encontrar">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Encontrar pessoas
            </h2>
        </template>

        <div class="py-12 mx-2">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl rounded-lg" id="mainContent">
                    <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                        <div>
                            <jet-application-logo class="block h-12 w-auto" />
                        </div>

                        <div class="mt-8 text-2xl">
                            Olá, {{getFirstName(this.$page.props.user.name)}}! <br><br> Como você gostaria fazer a pesquisa?
                        </div>

                        <div class="mt-6 text-gray-500">
                            Você pode optar por pesquisar de maneira mais generalizada, ou você pode pesquisar de uma maneira mais precisa! ;)
                        </div>
                    </div>

                    <div class="bg-gray-200 bg-opacity-25 grid grid-cols-1 md:grid-cols-2">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div class="ml-12 text-lg text-gray-600 leading-7 font-semibold">Pesquisa Generalizada</div>
                            </div>

                            <div class="ml-12">
                                <div class="mt-2 text-sm text-gray-500">
                                    Aqui você poderá pesquisar por alguém usando qualquer palavra. Pode ser por áreas de atuações, experiências, formações/graduações, nome de usuário... tudo!
                                </div>
                            </div>

                            <div class="w-10/12 mt-3 bg-white mx-auto p-3 shadow-lg rounded-lg hover:bg-gray-400 hover:text-white">
                                <a href="#" @click="genericSearchDiv()" class="text-center">
                                    <div class="flex items-center font-semibold">
                                        <div class="mx-auto">Pesquisar</div>

                                        <div class="ml-1">
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        
                        <div class="p-6 border-t border-gray-200 md:border-t-0 md:border-l sm:border-t sm:border-l">
                            <div class="flex items-center">
                                <div class="ml-12 text-lg text-gray-600 leading-7 font-semibold"><a href="#">Pesquisa Personalizada</a></div>
                            </div>

                            <div class="ml-12">
                                <div class="mt-2 text-sm text-gray-500">
                                    Caso você queira fazer uma pesquisa um pouco mais precisa, de acordo com o seu contexto, você pode também, e é tão simples quanto a generalizada!
                                </div>
                            </div>
                            <div class="w-10/12 mt-3 bg-white mx-auto p-3 shadow-lg rounded-lg hover:bg-gray-400 hover:text-white">
                                <a href="#" @click="customSearchDiv()" class="text-center">
                                    <div class="flex items-center font-semibold">
                                        <div class="mx-auto">Pesquisar</div>

                                        <div class="ml-1">
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Generic Search -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg" id="genericSearchDiv" style="display:none">
                    <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                        <button @click="backToMainContent()" class="font-semibold">
                            <p class="bg-gray-200 rounded shadow-lg p-2">Voltar</p>
                        </button>

                        <div class="mt-8 text-2xl">
                            Perfeito!
                        </div>

                        <div class="mt-6 text-gray-500">
                            Como eu disse, pode ser qualquer coisa, o nome de algum usuário, alguma experiência... é só digitar alguma palavra abaixo e pronto!
                        </div>

                        <div class="bg-gray-100 rounded-lg shadow-lg p-5 my-3">
                            <form v-on:submit.prevent="genericSearch()">
                                <div class="w-full mx-auto">
                                    <label for="busca">Por o quê gostaria de procurar?</label>
                                    <jet-input-error :message="errorFormat(genericSearchAreaForm.errors.busca)" class="mt-2 font-semibold" />
                                </div>
                                <div class="w-full my-3 mx-auto border-b-2 border-gray-200">
                                    <input type="text" name="busca" id="busca" max-length="40" placeholder="Ex.: Desenvolvimento WEB" class="w-full bg-transparent border-none focus:outline-none rounded-lg">
                                </div>
                                <button type="submit" class="w-full text-center items-right ml-auto bg-white rounded-lg shadow-lg p-3 hover:bg-gray-300 hover:text-white font-semibold">
                                    <div class="flex items-center font-semibold">
                                        <div class="mx-auto">Pesquisar</div>
                                    </div>
                                </button>
                            </form>
                        </div>

                        <div class="mt-8">
                            <span class="my-3 text-xl">{{ genericSearchAreaResponse.message }}</span>

                            <div v-for="user in genericResults.results" :key="user.id">
                                <a :href="route('get-userPage', user.id)" target="_blank" class="flex bg-gray-100 rounded-lg p-3 my-3 shadow-lg lg:max-w-xl lg:mx-auto hover:bg-gray-200">
                                    <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 lg:h-20 lg:w-20 my-auto rounded-full flex-shrink-0">
                                    <p class="text-lg my-auto ml-2 lg:text-xl lg:ml-5  overflow-hidden" style="word-wrap: break-word">
                                        {{ user.name }}
                                        <br>
                                        <span class="text-sm text-gray-500">{{ user.bio }}</span>
                                    </p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Custom Search -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg" id="customSearchDiv" style="display:none">
                    <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                        <button @click="backToMainContent()" class="font-semibold">
                            <p class="bg-gray-200 rounded shadow-lg p-2">Voltar</p>
                        </button>

                        <div class="mt-8 text-2xl">
                            Boa!
                        </div>

                        <div class="mt-6 text-gray-500">
                            Bom, abaixo deixei alguns campos para te situar melhor nessa pesquisa...
                        </div>

                        <div class="bg-gray-100 rounded-lg shadow-lg p-5 my-3">
                            <form v-on:submit.prevent="customSearch()">
                                <div class="w-full mx-auto">
                                    <label for="atuação">Alguma área de atuação em específco?</label>
                                    <jet-input-error :message="errorFormat(customSearchAreaForm.errors.atuação)" class="mt-2 font-semibold" />
                                </div>
                                <div class="w-full my-3 mx-auto border-b-2 border-gray-200">
                                    <input type="text" name="atuação" id="atuação" max-length="40" placeholder="Ex.: Desenvolvimento WEB" class="w-full bg-transparent border-none focus:outline-none rounded-lg">
                                </div>
                                <div class="w-full mx-auto">
                                    <label for="experiência">Alguma experiência em específco?</label>
                                    <jet-input-error :message="errorFormat(customSearchAreaForm.errors.experiência)" class="mt-2 font-semibold" />
                                </div>
                                <div class="w-full my-3 mx-auto border-b-2 border-gray-200">
                                    <input type="text" name="experiência" id="experiência" max-length="40" placeholder="Ex.: Experiência em Vendas" class="w-full bg-transparent border-none focus:outline-none rounded-lg">
                                </div>
                                <div class="w-full mx-auto">
                                    <label for="certificado">Alguma formação/certificado em específco?</label>
                                    <jet-input-error :message="errorFormat(customSearchAreaForm.errors.certificado)" class="mt-2 font-semibold" />
                                </div>
                                <div class="w-full my-3 mx-auto border-b-2 border-gray-200">
                                    <input type="text" name="certificado" id="certificado" max-length="40" placeholder="Ex.: Certificado em Marketing..." class="w-full bg-transparent border-none focus:outline-none rounded-lg">
                                </div>
                                <button type="submit" class="w-full text-center items-right ml-auto bg-white rounded-lg shadow-lg p-3 hover:bg-gray-300 hover:text-white font-semibold">
                                    <div class="flex items-center font-semibold">
                                        <div class="mx-auto">Pesquisar</div>
                                    </div>
                                </button>
                            </form>
                        </div>
                        <div class="mt-8">
                            <span class="my-3 text-xl">{{ customSearchAreaResponse.message }}</span>

                            <div v-for="user in customResults.results" :key="user.id">
                                <a :href="route('get-userPage', user.id)" target="_blank" class="flex bg-gray-100 rounded-lg p-3 my-3 shadow-lg lg:max-w-xl lg:mx-auto hover:bg-gray-200">
                                    <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 lg:h-20 lg:w-20 my-auto rounded-full flex-shrink-0">
                                    <p class="text-lg my-auto ml-2 lg:text-xl lg:ml-5  overflow-hidden" style="word-wrap: break-word">
                                        {{ user.name }}
                                        <br>
                                        <span class="text-sm text-gray-500">{{ user.bio }}</span>
                                    </p>
                                </a>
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

        mounted() {
            // window.addEventListener('scroll', (e) => {
            //     let pixelsFromBottom = document.documentElement.offsetHeight - document.documentElement.scrollTop - window.innerHeight;
                
            //     // if(pixelsFromBottom < 200){
            //     //     this.$inertia.get(this.)
            //     // }
            // });
        },

        data() {
            return {
                genericResults: {},
                customResults: {},

                genericSearchAreaResponse: {
                    message: ""
                },

                genericSearchAreaForm: this.$inertia.form({
                    _method: 'POST',
                    busca: '',
                    errors: [],
                }),

                customSearchAreaResponse: {
                    message: ""
                },

                customSearchAreaForm: this.$inertia.form({
                    _method: 'POST',
                    busca: '',
                    errors: [],
                }),
            }
        },

        methods: {
            getFirstName: function(value){
                return value.split('|')[0]
            },

            backToMainContent: function(){
                document.getElementById('mainContent').style.display = ''
                document.getElementById('genericSearchDiv').style.display = 'none'
                document.getElementById('customSearchDiv').style.display = 'none'
            },

            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },

            genericSearchDiv: function(){
                document.getElementById('mainContent').style.display = 'none'
                document.getElementById('genericSearchDiv').style.display = ''
            },

            genericSearch: function() {
                this.genericSearchAreaForm.busca = document.getElementById('busca').value

                axios.post(route('api.getGenericResults'), {
                    'busca': this.genericSearchAreaForm.busca
                }).then(response => {

                    if(response.data.errors){
                        this.genericSearchAreaForm.errors = response.data.errors
                        document.getElementById('busca').value = ''
                    } else {
                        if(response.data.results != null || response.data.results != []){
                            document.getElementById('busca').value = ''

                            this.genericSearchAreaResponse.message = response.data.message
                            this.genericResults.results = response.data.results
                        } else {
                            this.genericSearchAreaResponse.message = response.data.message
                        }
                    }
                })
            },

            customSearchDiv: function(){
                document.getElementById('mainContent').style.display = 'none'
                document.getElementById('customSearchDiv').style.display = ''
            },

            customSearch: function(){
                this.customSearchAreaForm.atuação = document.getElementById('atuação').value
                this.customSearchAreaForm.experiência = document.getElementById('experiência').value
                this.customSearchAreaForm.certificado = document.getElementById('certificado').value

                axios.post(route('api.getCustomResults'), {
                    'atuação': this.customSearchAreaForm.atuação,
                    'experiência': this.customSearchAreaForm.experiência,
                    'certificado': this.customSearchAreaForm.certificado
                }).then(response => {
                    if(response.data.errors){
                        this.customSearchAreaForm.errors = response.data.errors
                        document.getElementById('atuação').value = ''
                        document.getElementById('experiência').value = ''
                        document.getElementById('certificado').value = ''
                    } else {
                        if(response.data.results != null || response.data.results != []){
                            document.getElementById('atuação').value = ''
                            document.getElementById('experiência').value = ''
                            document.getElementById('certificado').value = ''

                            this.customSearchAreaResponse.message = response.data.message
                            this.customResults.results = response.data.results
                        } else {
                            this.customSearchAreaResponse.message = response.data.message
                        }
                    }
                })
            }
        }
    })
</script>