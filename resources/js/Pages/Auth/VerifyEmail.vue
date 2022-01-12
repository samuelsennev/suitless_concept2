<template>
    <Head title="Verifique seu email" />

    <jet-authentication-card>
        <template #logo>
            <jet-authentication-card-logo />
        </template>

        <div class="mb-4 text-sm text-gray-600">
            BOA!! Antes de acessar a sua conta, enviamos um link no email que você nos forneceu. Para ativar a sua conta, basta clicá-lo!
            <br><br>
            Caso não tenha aparecido, verifique se não entrou na sessão de <strong style="color: #FF7247">SPAM</strong> ou <strong style="color: #FF7247">LIXO ELETRÔNICO</strong>. Se não tiver em nenhum dos dois, envie outro!
        </div>

        <div class="mb-4 font-medium text-sm text-green-600 font-semibold" v-if="verificationLinkSent" >
            Um novo link de verificação foi enviado no email fornecido durante o cadastro.
        </div>

        <form @submit.prevent="submit">
            <div class="mt-4 flex items-center justify-between">
                <jet-button :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Reenviar email de verificação
                </jet-button>

                <Link :href="route('logout')" method="post" as="button" class="underline text-sm text-gray-600 hover:text-gray-900">Sair</Link>
            </div>
        </form>
    </jet-authentication-card>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetAuthenticationCard from '@/Jetstream/AuthenticationCard.vue'
    import JetAuthenticationCardLogo from '@/Jetstream/AuthenticationCardLogo.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import { Head, Link } from '@inertiajs/inertia-vue3';

    export default defineComponent({
        components: {
            Head,
            JetAuthenticationCard,
            JetAuthenticationCardLogo,
            JetButton,
            Link,
        },

        props: {
            status: String
        },

        data() {
            return {
                form: this.$inertia.form()
            }
        },

        methods: {
            submit() {
                this.form.post(this.route('verification.send'))
            },
        },

        computed: {
            verificationLinkSent() {
                return this.status === 'verification-link-sent';
            }
        }
    })
</script>
