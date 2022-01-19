<template>
    <Head title="Verifique seu email" />

    <jet-authentication-card>
        <template #logo>
            <jet-authentication-card-logo />
        </template>

        <div class="mb-4 text-sm text-gray-600">
            <p class="font-semibold text-base">Ficamos muito felizes por ter se cadastrado, {{ auth.user.name }}!</p>
            <p class="mt-3">Como você criou a sua conta sem um convite, você entrou na fila de espera.</p>
            <p class="mt-3">Estamos liberando gradativamente as pessoas que criaram suas contas sem um convite.</p>
            <hr class="my-5">
            <p class="mt-3 font-semibold text-base text-center">Status da fila de espera</p>
            <p class="mt-3">Pessoas na fila: <strong>{{ queueStatus }}</strong></p>
            <p class="mt-3">Sua posição: <strong>{{ queuePosition }}</strong></p>
        </div>
    </jet-authentication-card>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetAuthenticationCard from '@/Jetstream/AuthenticationCard.vue'
    import JetAuthenticationCardLogo from '@/Jetstream/AuthenticationCardLogo.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import { Head } from '@inertiajs/inertia-vue3';

    export default defineComponent({
        components: {
            Head,
            JetAuthenticationCard,
            JetAuthenticationCardLogo,
            JetButton,
        },

        data() {
            return {
                
            }
        },

        methods: {

        },

        computed: {

        },

        props: {
            auth: Object,
            queueStatus: Number,
            queuePosition: Number,
        }
    })
</script>
