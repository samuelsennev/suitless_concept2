<template>
    <Head title="Verifique seu email" />

    <jet-authentication-card>
        <template #logo>
            <jet-authentication-card-logo />
        </template>

        <div class="mb-4 text-sm text-gray-600">
            <p class="font-semibold text-base">Boa!!!</p>
            <p class="mt-3">Antes de acessar a sua conta, enviamos um link no email que você nos forneceu. Para ativar a sua conta, basta clicá-lo!</p>
            <p class="mt-3">
                Caso não tenha aparecido, 
                verifique se não entrou na sessão de <strong style="color: #FF7247">SPAM</strong> ou <strong style="color: #FF7247">LIXO ELETRÔNICO</strong>. 
            </p>
            <p class="mt-3">Se não tiver em nenhum dos dois, envie outro!</p>
        </div>

        <div class="my-4 font-medium text-sm text-green-600 font-semibold" v-if="verificationLinkSent" >
            Um novo link de verificação foi enviado no email fornecido durante o cadastro.
        </div>

        <form @submit.prevent="submit">
            <div class="mt-4 flex items-center justify-between">
                <Link :href="route('logout')" method="post" as="button" class="underline text-sm text-gray-600 hover:text-gray-900">Sair</Link>
                <jet-button :class="{ 'opacity-25': form.processing }" class="shadow-lg rounded-lg" :disabled="form.processing">
                    Reenviar verificação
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
    import { Head, Link } from '@inertiajs/inertia-vue3';
    import ActionSection from '../../Jetstream/ActionSection.vue';

    export default defineComponent({
        components: {
            Head,
            JetAuthenticationCard,
            JetAuthenticationCardLogo,
            JetButton,
            Link,
            ActionSection,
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
