<template>
    <Head title="Cadastrar" />

    <jet-authentication-card>
        <template #logo>
            <jet-authentication-card-logo />
        </template>

        <jet-validation-errors class="mb-4" />

        <form @submit.prevent="submit">

            <!-- NAME FIELD -->
            <div>
                <jet-label for="name" value="Nome" />
                <jet-input id="name" type="text" class="mt-1 block w-full" v-model="form.nome" required autofocus autocomplete="name" placeholder="Não precisa ser o nome completo..."/>
            </div>

            <!-- EMAIL FIELD -->
            <div class="mt-4">
                <jet-label for="email" value="Email" />
                <jet-input id="email" type="email" class="mt-1 block w-full" v-model="form.email" required autocomplete="email" placeholder="Insira um email válido"/>
            </div>

            <!-- BIO FIELD -->
            <div class="mt-4">
                <jet-label for="bio" value="Biografia" />
                <jet-input id="bio" type="text" class="mt-1 block w-full" v-model="form.bio" required autocomplete="bio" placeholder="Pode ser qualquer coisa!"/>
            </div>

            <!-- PHONE FIELD -->
            <div class="mt-4">
                <jet-label for="phone" value="Seu celular - Apenas os números" />
                <p class="my-2 text-sm font-semibold" id="phone_message" style="color: red; display: none"></p>
                <div class="flex inline-block">
                    <p class="p-3">+55</p>

                    <!-- PHONE AREA CODE -->
                    <jet-input 
                        id="phone_area_cod" 
                        type="number" 
                        class="mt-1 ml-2 w-4/12" 
                        oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" 
                        min="11"
                        maxlength="2" 
                        v-model="form.cod_area" 
                        placeholder="DDD"
                        required
                    />

                    <!-- PHONE NUMBER -->
                    <jet-input 
                        id="phone_number" 
                        type="number" 
                        class="mt-1 ml-2 block w-full" 
                        min="0"
                        maxlength="9" 
                        v-model="form.numero_celular" 
                        placeholder="Número"
                        required
                    />
                </div>
            </div>

            <!-- BIRTHDAY FIELD -->
            <div class="mt-4">
                <jet-label for="birthday" value="Data do seu nascimento" />
                <div class="grid grid-cols-3">
                    <!-- BIRTHDAY DAY -->
                    <div class="mr-2">
                        <jet-input 
                            id="birthday_day" 
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" 
                            type="number"
                            min="1"
                            max="31"
                            maxlength="2" 
                            class="mt-1 block w-full" v-model="form.dia_nascimento" 
                            placeholder="Dia" 
                            required
                        />
                        <p class="mt-2 text-sm font-semibold" id="birthday_day_message" style="color: red; display: none"></p>
                    </div>
                    
                    <!-- BIRTHDAY MONTH -->
                    <div class="mr-2">
                        <jet-input 
                            id="birthday_month" 
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" 
                            type="number"
                            min="1"
                            max="12"
                            maxlength="2" 
                            class="mt-1 block w-full" v-model="form.mes_nascimento" 
                            placeholder="Mês" 
                            required
                        />
                        <p class="mt-2 text-sm font-semibold" id="birthday_month_message" style="color: red; display: none"></p>
                    </div>
                    
                    <!-- BIRTHDAY YEAR -->
                    <div>
                        <jet-input 
                            id="birthday_year" 
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" 
                            type="number"
                            min="1920"
                            max="2010"
                            maxlength="4" 
                            class="mt-1 block w-full" v-model="form.ano_nascimento" 
                            placeholder="Ano" 
                            required
                        />
                        <p class="mt-2 text-sm font-semibold" id="birthday_year_message" style="color: red; display: none"></p>
                    </div>
                </div>
            </div>

            <!-- PASSWORD FIELD -->
            <div class="mt-4">
                <jet-label for="password" value="Senha" />
                <p class="my-2 text-sm font-semibold" id="password_message" style="color: red; display: none"></p>
                <jet-input id="password" type="password" class="mt-1 block w-full" v-model="form.password" required autocomplete="new-password" />
            </div>

            <!-- CONFIRM PASSWORD FIELD -->
            <div class="mt-4">
                <jet-label for="password_confirmation" value="Confirme a Senha" />
                <p class="my-2 text-sm font-semibold" id="confirm_password_message" style="color: red; display: none"></p>
                <jet-input id="password_confirmation" type="password" class="mt-1 block w-full" v-model="form.password_confirmation" required autocomplete="new-password" />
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

            <div class="flex items-center justify-end mt-4">
                <Link :href="route('login')" class="bg-gray-50 rounded-lg shadow-md p-2 text-sm text-gray-600 hover:bg-gray-100">
                    Já tem uma conta?
                </Link>
                <jet-button class="ml-4 shadow-md" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Cadastrar
                </jet-button>
            </div>
        </form>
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
                    nome: '',
                    email: '',
                    bio: '',
                    cod_area: '',
                    numero_celular: '',
                    dia_nascimento: '',
                    mes_nascimento: '',
                    ano_nascimento: '',
                    password: '',
                    password_confirmation: '',
                    // terms: false,
                }),
            }
        },

        methods: {
            submit() {
                this.form.post(this.route('register'), {
                    onFinish: () => this.form.reset('password', 'password_confirmation'),
                })

                document.getElementById('phone_message').innerHtml = ''
                document.getElementById('birthday_day_message').innerHtml = ''
                document.getElementById('birthday_month_message').innerHtml = ''
                document.getElementById('birthday_year_message').innerHtml = ''
                document.getElementById('password_message').innerHtml = ''
                document.getElementById('confirm_password_message').innerHtml = ''
            }
        },

        mounted() {
            // PHONE AREA CODE LISTENER
            document.getElementById('phone_area_cod').addEventListener("input", function() {
                if (this.value.length > 3) {
                    this.value = this.value.slice(0, 9)
                }

                var ddd_list = [
                    11, 12, 13, 14, 15, 16, 17, 18, 19, 21, 22, 24, 27, 28, 31, 32, 33, 34, 35, 37, 38, 41, 42, 43, 44, 45, 46, 47, 48, 49, 51,
                    53, 54, 55, 61, 62, 63, 64, 65, 66, 67, 68, 69, 71, 73, 74, 75, 77, 79, 81, 82, 83, 84, 85, 86, 87, 88, 89, 91, 92, 93, 94, 
                    95, 96, 97, 98, 99,
                ]

                if(!ddd_list.includes(parseInt(this.value))){
                    document.getElementById('phone_message').style.display = ""
                    document.getElementById('phone_message').style.color = "red"
                    document.getElementById('phone_message').innerHTML = "Precisa ser um DDD válido!"
                } else {
                    document.getElementById('phone_message').style.display = ""
                    document.getElementById('phone_message').style.color = "green"
                    document.getElementById('phone_message').innerHTML = "DDD válido!"
                }
            }, false)
            
            // PHONE LISTENER
            document.getElementById('phone_number').addEventListener("input", function() {
                if (this.value.length > 9) {
                    this.value = this.value.slice(0, 9)
                }

                if(!this.value.startsWith(9)){
                    document.getElementById('phone_message').style.display = ""
                    document.getElementById('phone_message').style.color = "red"
                    document.getElementById('phone_message').innerHTML = "Número inválido!"
                } else {
                    document.getElementById('phone_message').style.display = ""
                    document.getElementById('phone_message').style.color = "green"
                    document.getElementById('phone_message').innerHTML = "Número válido!"
                }
            }, false)

            // BIRTHDAY DAY LISTENER
            document.getElementById('birthday_day').addEventListener("input", function() {
                if (this.value.length > 2) {
                    this.value = this.value.slice(0, 9)
                }

                if (this.value === '' || this.value > 31 || parseInt(this.value.split(0)[1]) < 1 || (this.value.endsWith(0) && this.value.split(0)[0] === '')){
                    document.getElementById('birthday_day_message').style.display = ""
                    document.getElementById('birthday_day_message').style.color = "red"
                    document.getElementById('birthday_day_message').innerHTML = `Precisa estar entre 01 e 31!`
                } else {
                    document.getElementById('birthday_day_message').style.display = ""
                    document.getElementById('birthday_day_message').style.color = "green"
                    document.getElementById('birthday_day_message').innerHTML = "Dia válido!"
                }
            }, false)
            
            // BIRTHDAY MONTH LISTENER
            document.getElementById('birthday_month').addEventListener("input", function() {
                if (this.value.length > 2) {
                    this.value = this.value.slice(0, 9)
                }

                if (this.value === '' || this.value > 12 || parseInt(this.value.split(0)[1]) < 1 || (this.value.endsWith(0) && this.value.split(0)[0] === '')){
                    document.getElementById('birthday_month_message').style.display = ""
                    document.getElementById('birthday_month_message').style.color = "red"
                    document.getElementById('birthday_month_message').innerHTML = `Precisa estar entre 01 e 12!`
                } else {
                    document.getElementById('birthday_month_message').style.display = ""
                    document.getElementById('birthday_month_message').style.color = "green"
                    document.getElementById('birthday_month_message').innerHTML = "Mês válido!"
                }
            }, false)
            
            // BIRTHDAY YEAR LISTENER
            document.getElementById('birthday_year').addEventListener("input", function() {
                if (this.value.length > 4) {
                    this.value = this.value.slice(0, 9)
                }

                if (this.value > 2010 || this.value < 1920){
                    document.getElementById('birthday_year_message').style.display = ""
                    document.getElementById('birthday_year_message').style.color = "red"
                    document.getElementById('birthday_year_message').innerHTML = `Precisa estar entre 1920 e 2010!`
                } else {
                    document.getElementById('birthday_year_message').style.display = ""
                    document.getElementById('birthday_year_message').style.color = "green"
                    document.getElementById('birthday_year_message').innerHTML = "Ano válido!"
                }
            }, false);

            // PASSWORD LISTENER
            document.getElementById('password').addEventListener("input", function() {
                if (this.value.length < 8) {
                    document.getElementById('password_message').style.display = ""
                    document.getElementById('password_message').style.color = "red"
                    document.getElementById('password_message').innerHTML = "Essa senha é muito curta!"
                } else {
                    document.getElementById('password_message').style.display = ""
                    document.getElementById('password_message').style.color = "green"
                    document.getElementById('password_message').innerHTML = "Agora sim!"
                }
            }, false);

            // CONFIRM PASSWORD LISTENER
            document.getElementById('password_confirmation').addEventListener("input", function() {
                if (this.value != document.getElementById('password').value) {
                    document.getElementById('confirm_password_message').style.display = ""
                    document.getElementById('confirm_password_message').style.color = "red"
                    document.getElementById('confirm_password_message').innerHTML = "As senhas não são iguais..."
                } else {
                    document.getElementById('confirm_password_message').style.display = ""
                    document.getElementById('confirm_password_message').style.color = "green"
                    document.getElementById('confirm_password_message').innerHTML = "Boa... agora são!"
                }
            }, false);
        }
    })
</script>
