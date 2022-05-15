<template>
    <Head title="Cadastrar" />

    <jet-authentication-card>
        <template #logo>
            <jet-authentication-card-logo class="mt-8" />
        </template>

        <div id="forInvalidLinks"></div>

        <jet-validation-errors class="mb-4" />

        <form v-on:submit.prevent="submit" id="registerForm" class="mb-3">
            <div v-if="validLink != null">
                <p class="text-base">Você está usando o convite de:</p>
                <div class="flex bg-gray-100 rounded-lg p-3 mt-2 mb-4 shadow-lg lg:max-w-xl lg:mx-auto">
                    <img :src="validLink.user_from_profile_photo_url" :alt="validLink.user_from" class="h-12 w-12 my-auto rounded-full  object-cover flex-shrink-0">
                    <p class="text-base my-auto ml-3 overflow-hidden" style="word-wrap: break-word">
                        {{ validLink.user_from }}
                    </p>
                </div>
                <span class="block mt-1 text-xs text-gray-400">Link criado em: <strong>{{ formatDate(validLink.created_at) }}</strong></span>
                <span class="block mt-1 text-xs text-gray-400">Status: <strong>{{ validLink.status }}</strong></span>
                <hr class="my-5">
            </div>
            <div v-if="undefinedLinkMessage != ''" class="mt-1 mb-4 p-2 rounded-2xl shadow-md bg-gray-100">
                <p class="text-base font-semibold text-gray-500 text-center">{{ undefinedLinkMessage }}</p>
            </div>

            <div class="block m-auto">
                <div class="w-full my-3 h-2 bg-gray-200 rounded-full">
                    <div class="h-full text-center text-xs text-white bg-purple-500 rounded-full" 
                        :style="{'width': (current_card_index/6)*100 + '%'}"></div>
                </div>
            </div>

            <!-- NAME FIELD -->
            <div id="card_0">
                <jet-label for="nome" value="Nome" class="font-semibold"/>
                <p class="my-2 text-sm font-semibold" id="name_message" style="color: red; display: none"></p>
                <jet-input id="nome" type="text" class="mt-1 block w-full" v-model="form.nome.value" autofocus autocomplete="nome" placeholder="Não precisa ser o nome completo..."/>
            </div>

            <!-- EMAIL FIELD -->
            <div id="card_1" class="hidden">
                <jet-label for="email" value="Email" class="font-semibold"/>
                <p class="my-2 text-sm font-semibold" id="email_message" style="color: red; display: none"></p>
                <jet-input id="email" type="email" class="mt-1 block w-full" v-model="form.email.value" autocomplete="email" placeholder="Insira um email válido" />
            </div>

            <!-- BIO FIELD -->
            <div id="card_2" class="hidden">
                <jet-label for="bio" value="Biografia (Opcional)" class="font-semibold"/>
                <jet-input id="bio" type="text" class="mt-1 block w-full" v-model="form.bio.value" autocomplete="bio" placeholder="Pode ser qualquer coisa!" />
                <p class="w-full mt-1 text-gray-500 text-right text-xs font-semibold" id="bio_counter">*Máximo: 100 caracteres</p>
            </div>
            
            <!-- ROLE FIELD -->
            <div id="card_3" class="hidden">
                <jet-label for="atuacao" value="Com qual papel você mais se identifica?" class="font-semibold" />
                <div class="w-full">
                    <div class="shadow-md rounded-2xl mt-2 mb-3 p-2 bg-gray-100 dark:bg-gray-700 w-full">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex flex-col">
                                    <p class="text-sm text-black dark:text-white ml-2">
                                        Nesse campo você dirá com qual setor você mais se identifica dentro da área de startups/projetos. Podendo mudar quando quiser ;)
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <select name="atuacao" id="atuacao" class="w-full border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm">
                    <option value="Executivo" selected>Executivo</option>
                    <option value="Programação">Programação</option>
                    <option value="Design">Design</option>
                    <option value="Produto">Produto</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Financeiro">Financeiro</option>
                    <option value="Jurídico">Jurídico</option>
                    <option value="Inovador">Inovador</option>
                    <option value="Empreendedor">Empreendedor</option>
                </select>
            </div>
            
            <!-- PHONE FIELD -->
            <div id="card_4" class="hidden">
                <jet-label for="numero_celular" value="Seu celular - Apenas os números" class="font-semibold" />
                <p class="my-2 text-sm font-semibold" id="phone_message" style="color: red; display: none"></p>
                <div class="mt-1 flex inline-block">
                    <p class="p-3">+55</p>

                    <jet-input 
                        type="number" 
                        name="numero_celular" 
                        max="99999999999"
                        id="numero_celular" 
                        placeholder="Somente os números"
                        class="w-full"
                        v-model="form.numero_celular.value"
                    />
                </div>
                <p class="w-full mt-1 text-gray-500 text-right text-xs font-semibold" id="phone_mask"></p>
            </div>
            
            <!-- BIRTHDAY FIELD -->
            <div id="card_5" class="hidden">
                <jet-label for="data_nascimento" value="Data do seu nascimento" class="font-semibolf" />
                <p class="my-2 text-sm font-semibold" id="birthdate_message" style="color: red; display: none"></p>
                <jet-input type="date" name="data_nascimento" id="data_nascimento" min="1980-01-01" max="2010-01-01" class="w-full mt-1" v-model="form.data_nascimento.value"/>
            </div>
            
            <!-- PASSWORD FIELD -->
            <div id="card_6" class="hidden">
                <jet-label for="password" value="Senha" />
                <p class="my-2 text-sm font-semibold" id="password_message" style="color: red; display: none"></p>
                <jet-input id="password" type="password" class="mt-1 block w-full" v-model="form.password.value" autocomplete="new-password" />

                <!-- CONFIRM PASSWORD FIELD -->
                <div class="mt-4">
                    <jet-label for="password_confirmation" value="Confirme a Senha" />
                    <p class="my-2 text-sm font-semibold" id="confirm_password_message" style="color: red; display: none"></p>
                    <jet-input id="password_confirmation" type="password" class="mt-1 block w-full" v-model="form.password_confirmation.value" autocomplete="new-password" />
                </div>
            </div>            

            <!-- <div class="mt-4 bg-gray-100 rounded shadow-md p-3" v-if="$page.props.jetstream.hasTermsAndPrivacyPolicyFeature">
                <jet-label for="terms">
                    <div class="flex items-center">
                        <jet-checkbox name="terms" class="bg-transparent" id="terms" v-model:checked="form.terms" />

                        <div class="ml-2">
                            Eu concordo com os <a target="_blank" :href="route('terms.show')" class="underline text-sm text-gray-600 hover:text-gray-900">Termos de Serviço</a> e com a <a target="_blank" :href="route('policy.show')" class="underline text-sm text-gray-600 hover:text-gray-900">Política de Privacidade</a>
                        </div>
                    </div>
                </jet-label>
            </div> -->

            <div class="w-full flex items-center mt-4" :class="current_card_index > 0 ? 'justify-between' : 'justify-end'">
                <div v-if="show_previous_card_button" @click="previousCard()" class="hover:cursor-pointer hover:bg-gray-200 transition rounded-xl shadow-md p-2 px-3 bg-gray-100">
                    <p class="w-full text-center font-semibold text-gray-500 text-base">Voltar</p>
                </div>
                <div v-if="show_next_card_button" @click="nextCard()" class="hover:cursor-pointer hover:bg-indigo-600 transition rounded-xl shadow-md p-2 px-3 bg-indigo-500">
                    <p class="w-full text-center font-semibold text-white text-base">Próximo</p>
                </div>
                <!-- <div v-if="show_revision" @click="show_revision()" class="hover:cursor-pointer hover:bg-indigo-600 transition rounded-xl shadow-md p-2 px-3 bg-indigo-500">
                    <p class="w-full text-center font-semibold text-white text-base">Próximo</p>
                </div> -->
                <jet-button v-if="show_submit_button" class="ml-4 rounded-xl shadow-md" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    <p class="font-semibold text-sm">Cadastrar</p>
                </jet-button>
            </div>
        </form>

        <hr class="mt-6">

        <div class="w-full flex items-center mt-3">
            <Link :href="route('login')" class="w-full rounded-2xl p-2 hover:bg-gray-200 transition">
                <p class="w-full text-center text-gray-500 font-semibold text-base">Já tem uma conta?</p>
            </Link>
        </div>
    </jet-authentication-card>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetAuthenticationCard from '@/Jetstream/AuthenticationCard.vue'
    import JetAuthenticationCardLogo from '@/Jetstream/AuthenticationCardLogo.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import JetInput from '@/Jetstream/Input.vue'
    import JetCheckbox from '@/Jetstream/Checkbox.vue'
    import JetLabel from '@/Jetstream/Label.vue'
    import JetValidationErrors from '@/Jetstream/ValidationErrors.vue'
    import { Head, Link } from '@inertiajs/inertia-vue3';
    import moment from 'moment';

    export default defineComponent({
        components: {
            Head,
            JetAuthenticationCard,
            JetAuthenticationCardLogo,
            JetButton,
            JetInput,
            JetCheckbox,
            JetLabel,
            JetValidationErrors,
            Link,
        },

        data() {
            return {
                form: this.$inertia.form({
                    nome: {
                        value: '', 
                        isValid: false
                    },
                    
                    email: {
                        value: '', 
                        isValid: false
                    },

                    bio: {
                        value: '', 
                        isValid: true
                    },

                    atuacao: {
                        value: 'Executivo', 
                        isValid: true
                    },

                    numero_celular: {
                        value: '', 
                        isValid: false
                    },

                    data_nascimento: {
                        value: '', 
                        isValid: false
                    },

                    password: {
                        value: '', 
                        isValid: false
                    },

                    password_confirmation: {
                        value: '', 
                        isValid: false
                    },

                    // terms: false,
                    linkId: null
                }),
                
                show_submit_button: false,
                show_next_card_button: true,
                show_previous_card_button: false,

                current_card_index: 0,

                validLink: null,
                undefinedLinkMessage: '',
                submitEvent: 0
            }
        },

        methods: {
            hasLink() {
                var link = window.location.href

                axios.post(route('api.linkCheck'), {
                    link: link
                }).then(response => {
                    if(response.data.error){
                        document.getElementById('registerForm').remove()
                        document.getElementById('forInvalidLinks').innerHTML = `
                            <p class="text-base text-gray-600">${response.data.error}</p>
                            <br>
                            <p class="text-base text-gray-600">
                                Caso queira criar uma conta sem o convite, entrando na lista de espera até que chegue a sua vez para consiguir o acesso,
                                <a href="${route('register')}" style="color: #FF7247">clique aqui</a>!
                            </p> 
                            <hr class="my-5">
                            <p class="text-base text-gray-600">Atenciosamente,</p>
                            <p class="text-base text-gray-600">Time Suitless - <a href="https://instagram/suitless.com.br" style="color: #FF7247">@suitless.com.br</a>.</p>
                        `
                    } else if (response.data.link_data) {
                        this.validLink = response.data.link_data
                        this.submitEvent = 1
                    } else {
                        if(window.location.href.split("/register")[1] != ''){
                            this.undefinedLinkMessage = 'Esse link não existe ou já foi usado!'
                        } else {
                            this.undefinedLinkMessage = 'Cadastro sem link'
                        }
                    }
                })
            },

            formatDate(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY HH:mm");
                }
            },

            previousCard(){
                var current_card = document.getElementById(`card_${this.current_card_index}`)

                this.current_card_index -= 1

                if(this.current_card_index == 0){
                    this.show_next_card_button = true
                    this.show_previous_card_button = false
                } else {
                    this.show_previous_card_button = true
                }

                var previous_card = document.getElementById(`card_${this.current_card_index}`)

                current_card.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    current_card.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
                    current_card.classList.add('hidden')
                    
                    previous_card.classList.remove('hidden')
                }, 300)
            },

            nextCard(){
                var current_card = document.getElementById(`card_${this.current_card_index}`)

                current_card.childNodes.forEach(child => {
                    if(child.nodeName == 'INPUT' || child.nodeName == 'SELECT'){
                        if(this.form[child.getAttribute('id')].isValid){
                            this.current_card_index += 1

                            if(this.current_card_index == 6){
                                this.show_next_card_button = false
                                this.show_previous_card_button = true
                                this.show_submit_button = true
                            } else {
                                this.show_previous_card_button = true
                            }
                            
                            var next_card = document.getElementById(`card_${this.current_card_index}`)
                
                            current_card.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                            setTimeout(() => {
                                current_card.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                                current_card.classList.add('hidden')
                                
                                next_card.classList.remove('hidden')
                            }, 300)
                        }
                    } else {
                        child.childNodes.forEach(grandchild => {
                            if(grandchild.nodeName == 'INPUT'){
                                if(this.form[grandchild.getAttribute('id')].isValid){
                                    this.current_card_index += 1
                                    
                                    if(this.current_card_index == 6){
                                        this.show_next_card_button = false
                                        this.show_previous_card_button = true
                                        this.show_submit_button = true
                                    } else {
                                        this.show_previous_card_button = true
                                    }
                                    
                                    var next_card = document.getElementById(`card_${this.current_card_index}`)
                        
                                    current_card.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                                    setTimeout(() => {
                                        current_card.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                                        current_card.classList.add('hidden')
                                        
                                        next_card.classList.remove('hidden')
                                    }, 300)
                                }
                            }
                        })
                    }
                })
            },

            submit() {
                document.getElementById('nome').style.display = 'none'
                document.getElementById('email').style.display = 'none'
                document.getElementById('bio').style.display = 'none'
                document.getElementById('numero_celular').style.display = 'none'
                document.getElementById('data_nascimento').style.display = 'none'
                document.getElementById('password_message').style.display = 'none'
                document.getElementById('confirm_password_message').style.display = 'none'

                this.form.nome = this.form.nome.value
                this.form.email = this.form.email.value
                this.form.bio = this.form.bio.value
                this.form.atuacao = this.form.atuacao.value
                this.form.numero_celular = this.form.numero_celular.value
                this.form.data_nascimento = this.form.data_nascimento.value
                this.form.password = this.form.password.value
                this.form.password_confirmation = this.form.password_confirmation.value

                if(this.submitEvent == 1){
                    this.form.linkId = this.validLink.id

                    this.form.post(this.route('register.with-link'), {
                        onFinish: () => this.form.reset(),
                    })
                } else {
                    this.form.post(this.route('register.without-link'), {
                        onFinish: () => this.form.reset(),
                    })
                }
            },
        },

        mounted() {
            this.hasLink()
            var register_form = this.form

            // NAME LISTENER
            document.getElementById('nome').addEventListener("input", function() {
                if (this.value.length < 3) {
                    document.getElementById('name_message').style.display = ""
                    document.getElementById('name_message').style.color = "red"
                    document.getElementById('name_message').innerHTML = "O nome precisa ter pelo menos 3 letras..."

                    register_form.nome.isValid = false
                } else {
                    document.getElementById('name_message').style.display = ""
                    document.getElementById('name_message').style.color = "green"
                    document.getElementById('name_message').innerHTML = "Show!"
    
                    register_form.nome.isValid = true
                }

            }, false)

            // EMAIL LISTENER
            document.getElementById('email').addEventListener("input", function() {
                var input = this.value.toLowerCase()
                var regex = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/
                
                
                if(!input.match(regex)){
                    document.getElementById('email_message').style.display = ""
                    document.getElementById('email_message').style.color = "red"
                    document.getElementById('email_message').innerHTML = "O email precisa ser válido!"

                    register_form.email.isValid = false
                } else {
                    document.getElementById('email_message').style.display = ""
                    document.getElementById('email_message').style.color = "green"
                    document.getElementById('email_message').innerHTML = "Boa :)"

                    register_form.email.isValid = true
                }
            }, false)

            // BIO LISTENER
            document.getElementById('bio').addEventListener("input", function() {
                var counter = this.value.length
                document.getElementById('bio_counter').textContent = counter

                if (counter >= 0 && counter < 100) {
                    document.getElementById('bio_counter').style.display = ""
                    document.getElementById('bio_counter').style.color = "green"
                    register_form.bio.isValid = true 
                } else {
                    document.getElementById('bio_counter').style.display = ""
                    document.getElementById('bio_counter').style.color = "red"
                    register_form.bio.isValid = false
                }
            }, false)
            
            // PHONE LISTENER
            document.getElementById('numero_celular').addEventListener("input", function() {
                document.getElementById('phone_mask').textContent = `+55 (${this.value.slice(0, 2)}) ${this.value.slice(2, 7)}-${this.value.slice(7, 11)}`

                if (this.value.length == 11) {
                    register_form.numero_celular.isValid = true
                    
                    document.getElementById('phone_message').style.display = ""
                    document.getElementById('phone_message').style.color = "green"
                    document.getElementById('phone_message').innerHTML = "Número válido!"
                } else {
                    register_form.numero_celular.isValid = false
                    
                    document.getElementById('phone_message').style.display = ""
                    document.getElementById('phone_message').style.color = "red"
                    document.getElementById('phone_message').innerHTML = "Número inválido! Precisa ter 11 dígitos"
                }
            }, false)

            // BIRTHDATE LISTENER
            document.getElementById('data_nascimento').addEventListener("input", function() {
                var min_date = new Date('1980-01-01')
                var max_date = new Date('2010-01-01')
                var input = new Date(this.value)

                if(input.getTime() > min_date.getTime() && input.getTime() < max_date.getTime()){
                    register_form.data_nascimento.isValid = true

                    document.getElementById('birthdate_message').style.display = ""
                    document.getElementById('birthdate_message').style.color = "green"

                    var lived_years = parseInt(new Date().toLocaleString('pt-br').split('/')[2]) - parseInt(input.toLocaleDateString('pt-br').split('/')[2])

                    document.getElementById('birthdate_message').innerHTML = `${lived_years} esse ano, hein... rs`
                } else {
                    register_form.data_nascimento.isValid = false

                    document.getElementById('birthdate_message').style.display = ""
                    document.getElementById('birthdate_message').style.color = "red"
                    document.getElementById('birthdate_message').innerHTML = "Data do nascimento precisa estar entre 1970 e 2010!"
                }
            }, false)

            // PASSWORD LISTENER
            document.getElementById('password').addEventListener("input", function() {
                if (this.value.length < 8) {
                    register_form.password.isValid = false

                    document.getElementById('password_message').style.display = ""
                    document.getElementById('password_message').style.color = "red"
                    document.getElementById('password_message').innerHTML = "Essa senha é muito curta!"
                } else {
                    register_form.password.isValid = true

                    document.getElementById('password_message').style.display = ""
                    document.getElementById('password_message').style.color = "green"
                    document.getElementById('password_message').innerHTML = "Agora sim!"
                }
            }, false)

            // CONFIRM PASSWORD LISTENER
            document.getElementById('password_confirmation').addEventListener("input", function() {
                if (this.value != document.getElementById('password').value) {
                    register_form.password_confirmation.isValid = false
                    
                    document.getElementById('confirm_password_message').style.display = ""
                    document.getElementById('confirm_password_message').style.color = "red"
                    document.getElementById('confirm_password_message').innerHTML = "As senhas não são iguais..."
                } else {
                    register_form.password_confirmation.isValid = true

                    document.getElementById('confirm_password_message').style.display = ""
                    document.getElementById('confirm_password_message').style.color = "green"
                    document.getElementById('confirm_password_message').innerHTML = "Boa... agora são!"
                }
            }, false)
        }
    })
</script>
