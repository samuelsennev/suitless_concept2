<template>
    <Head title="Entrar" />

    <jet-authentication-card>
        <template #logo>
            <jet-authentication-card-logo/>
        </template>

        <jet-validation-errors class="mb-4" />

        <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
            {{ status }}
        </div>

        <form @submit.prevent="submit">
            <div>
                <jet-label for="email" value="Email" class="font-semibold" />
                <jet-input id="email" type="email" class="mt-1 block w-full" v-model="form.email" required autofocus />
            </div>

            <div class="mt-4">
                <jet-label for="password" value="Senha" class="font-semibold" />
                <jet-input id="password" type="password" class="mt-1 block w-full" v-model="form.password" required autocomplete="current-password" />
            </div>

            <div class="block mt-4">
                <label class="flex items-center">
                    <jet-checkbox name="remember" v-model:checked="form.remember" />
                    <span class="ml-2 text-sm text-gray-600">Manter conectado</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                <Link :href="route('register')" class="bg-gray-50 rounded-lg shadow-md p-2 px-3 font-semibold text-sm text-gray-500 hover:bg-gray-200 transition">
                    Criar conta
                </Link>

                <jet-button class="ml-4 shadow-md" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Entrar
                </jet-button>
            </div>

            <hr class="mt-4 mb-3">

            <div class="w-full flex items-center justify-center">
                <Link v-if="canResetPassword" :href="route('password.request')" class="w-full rounded-2xl p-2 hover:bg-gray-200 transition">
                    <p class="w-full font-semibold text-gray-500 text-center">Puts, esqueci minha senha...</p>
                </Link>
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

        props: {
            canResetPassword: Boolean,
            status: String
        },

        data() {
            return {
                form: this.$inertia.form({
                    email: '',
                    password: '',
                    remember: false
                })
            }
        },

        methods: {
            submit() {
                this.form.transform(data => ({
                    ... data,
                    remember: this.form.remember ? 'on' : ''
                })).post(this.route('login'), {
                    onFinish: () => this.form.reset('password'),
                })
            }
        }
    })
</script>
