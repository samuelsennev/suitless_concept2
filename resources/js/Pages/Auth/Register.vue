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
                <jet-input id="name" type="text" class="mt-1 block w-full" v-model="form.name" required autofocus autocomplete="name" placeholder="Não precisa ser o nome completo..."/>
            </div>

            <!-- EMAIL FIELD -->
            <div class="mt-4">
                <jet-label for="email" value="Email" />
                <jet-input id="email" type="email" class="mt-1 block w-full" v-model="form.email" required placeholder="Insira um email válido"/>
            </div>

            <!-- BIO FIELD -->
            <div class="mt-4">
                <jet-label for="bio" value="Biografia" />
                <jet-input id="bio" type="text" class="mt-1 block w-full" v-model="form.bio" required placeholder="Pode ser qualquer coisa!"/>
            </div>

            <!-- PHONE FIELD -->
            <div class="mt-4">
                <jet-label for="phone" value="Seu celular - Apenas os números" />
                <div class="flex inline-block">
                    <p class="p-3">+55</p>

                    <!-- PHONE PREFIX -->
                    <jet-input 
                        id="phone_prefix" 
                        type="number" 
                        class="mt-1 ml-2 w-4/12" 
                        oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                        maxlength="3" 
                        v-model="form.phone_prefix" 
                        placeholder="DDD"
                        required
                    />

                    <!-- PHONE NUMBER -->
                    <jet-input 
                        id="phone" 
                        type="number" 
                        class="mt-1 ml-2 block w-full" 
                        oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                        maxlength="9" 
                        v-model="form.phone" 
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
                            maxlength="2" 
                            class="mt-1 block w-full" v-model="form.birthday_day" 
                            placeholder="Dia" 
                            required
                        />
                    </div>
                    
                    <!-- BIRTHDAY MONTH -->
                    <div class="mr-2">
                        <jet-input 
                            id="birthday_month" 
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" 
                            type="number"
                            maxlength="2" 
                            class="mt-1 block w-full" v-model="form.birthday_month" 
                            placeholder="Mês" 
                            required
                        />
                    </div>
                    
                    <!-- BIRTHDAY YEAR -->
                    <jet-input 
                        id="birthday_year" 
                        oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" 
                        type="number"
                        maxlength="4" 
                        class="mt-1 block w-full" v-model="form.birthday_year" 
                        placeholder="Ano" 
                        required
                    />
                </div>
            </div>

            <!-- PASSWORD FIELD -->
            <div class="mt-4">
                <jet-label for="password" value="Senha" />
                <jet-input id="password" type="password" class="mt-1 block w-full" v-model="form.password" required autocomplete="new-password" />
            </div>

            <!-- CONFIRM PASSWORD FIELD -->
            <div class="mt-4">
                <jet-label for="password_confirmation" value="Confirme a Senha" />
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
                    name: '',
                    email: '',
                    bio: '',
                    phone_prefix: '',
                    phone: '',
                    birthday_day: '',
                    birthday_month: '',
                    birthday_year: '',
                    password: '',
                    password_confirmation: '',
                    // terms: false,
                })
            }
        },

        methods: {
            submit() {
                this.form.post(this.route('register'), {
                    onFinish: () => this.form.reset('password', 'password_confirmation'),
                })
            }
        }
    })
</script>
