<template>
    <Head title="Sobre" />

    <div class="relative flex items-top justify-center min-h-screen bg-gray-100 dark:bg-gray-900 sm:items-center sm:pt-0" style="background-color: rgba(243, 244, 246, var(--tw-bg-opacity))">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="flex mx-auto pt-8 sm:justify-start sm:pt-0">
                <div class="w-full pt-4">
                    <jet-application-logo class="block h-30 w-auto mx-auto" />
                    <div class="text-center my-3 font-semibold text-2xl" style="color: #FF7247">Suitless</div>
                    <h1 class="text-center text-gray-300 font-semibold text-sm mr-1">(BETA)</h1>
                </div>
            </div>
            <h1 class="text-center my-3 text-base text-gray-600">Somente 3 coisas.</h1>
            <div class="mt-3 mx-2 bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-lg">
                <div class="grid grid-cols-1">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="w-full text-lg leading-7 font-semibold">
                                <p class="text-center text-gray-900 dark:text-white">Networking</p>
                            </div>
                        </div>

                        <div>
                            <div class="mt-2 text-gray-600 dark:text-gray-400 text-sm">
                                <p class="text-center">
                                    Conecte-se com pessoas sedentas por inovação espalhadas pelo Brasil inteiro. 
                                    Crie parcerias e com os seus projetos, deixe a sua marca nesse mundo.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-center">
                            <div class="w-full text-lg leading-7 font-semibold">
                                <p class="text-center text-gray-900 dark:text-white">Discussão de ideias</p>
                            </div>
                        </div>

                        <div>
                            <div class="mt-2 text-gray-600 dark:text-gray-400 text-sm">
                                <p class="text-center">
                                    O único ativo que ninguém consegue nos tirar, o conhecimento. 
                                    Obtido através da troca de informações, debates e discussões. 
                                    Dentro da Suitless todos tem algo a agregar, as piores ideias são aquelas que guardamos para nós.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-center">
                            <div class="w-full text-lg leading-7 font-semibold">
                                <p class="text-center text-gray-900 dark:text-white">Mão na massa</p>
                            </div>
                        </div>

                        <div>
                            <div class="mt-2 text-gray-600 dark:text-gray-400 text-sm">
                                <p class="text-center">
                                    Trocas de informações e parcerias feitas? Ao contrário do conhecimento, o tempo é algo que podemos perder. 
                                    Portanto, não pense muito. Junte as informações adquiridas com o seu time e acelera.
                                </p>
                                <div class="flex mt-8 w-full">
                                    <div class="text-center text-sm text-gray-500 mx-auto">
                                        <div class="flex items-center">
                                            <a href="https://instagram.com/suitless.com.br" target="_blank">
                                                <p class="underline font-semibold text-lg" style="color: #FF7247">@suitlessbr</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="canLogin" class="w-full text-center mx-auto mt-6 mb-12">
                <div class="grid grid-cols-1">
                    <Link v-if="$page.props.user" :href="route('home')" class="w-8/12 mx-auto bg-white rounded-lg shadow-md p-2 text-xl text-center text-gray-700 hover:bg-gray-100">
                        Acessar
                    </Link>

                    <template v-else>
                        <div class="grid grid-cols-2">
                            <Link :href="route('login')" class="w-8/12 mx-auto bg-white rounded-lg shadow-md p-2 text-xl text-center text-gray-700 hover:bg-gray-100">
                                Entrar
                            </Link>

                            <Link v-if="canRegister" :href="route('register')" class="w-8/12 mx-auto bg-white rounded-lg shadow-md p-2 text-xl text-center text-gray-700 hover:bg-gray-100">
                                Criar conta
                            </Link>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
    .bg-gray-100 {
        background-color: #f7fafc;
        background-color: rgba(247, 250, 252, var(--tw-bg-opacity));
    }

    .border-gray-200 {
        border-color: #edf2f7;
        border-color: rgba(237, 242, 247, var(--tw-border-opacity));
    }

    .text-gray-400 {
        color: #cbd5e0;
        color: rgba(203, 213, 224, var(--tw-text-opacity));
    }

    .text-gray-500 {
        color: #a0aec0;
        color: rgba(160, 174, 192, var(--tw-text-opacity));
    }

    .text-gray-600 {
        color: #718096;
        color: rgba(113, 128, 150, var(--tw-text-opacity));
    }

    .text-gray-700 {
        color: #4a5568;
        color: rgba(74, 85, 104, var(--tw-text-opacity));
    }

    .text-gray-900 {
        color: #1a202c;
        color: rgba(26, 32, 44, var(--tw-text-opacity));
    }

    @media (prefers-color-scheme: dark) {
        .dark\:bg-gray-800 {
            background-color: #2d3748;
            background-color: rgba(45, 55, 72, var(--tw-bg-opacity));
        }

        .dark\:bg-gray-900 {
            background-color: #1a202c;
            background-color: rgba(26, 32, 44, var(--tw-bg-opacity));
        }

        .dark\:border-gray-700 {
            border-color: #4a5568;
            border-color: rgba(74, 85, 104, var(--tw-border-opacity));
        }

        .dark\:text-white {
            color: #fff;
            color: rgba(255, 255, 255, var(--tw-text-opacity));
        }

        .dark\:text-gray-400 {
            color: #cbd5e0;
            color: rgba(203, 213, 224, var(--tw-text-opacity));
        }
    }
</style>

<script>
    import { defineComponent } from 'vue'
    import { Head, Link } from '@inertiajs/inertia-vue3';
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'

    export default defineComponent({
        components: {
            Head,
            Link,
            JetApplicationLogo,
        },

        props: {
            canLogin: Boolean,
            canRegister: Boolean,
            laravelVersion: String,
            phpVersion: String,
        }
    })
</script>
