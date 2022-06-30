<template>
    <Head title="Sobre" />

    <div class="relative flex items-top justify-center min-h-screen bg-gray-100 sm:items-center sm:pt-0" style="background-color: rgba(243, 244, 246, var(--tw-bg-opacity))">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="flex mx-auto pt-8 sm:justify-start sm:pt-0">
                <div class="w-full pt-4">
                    <jet-application-logo class="block opacity-0 h-30 w-auto mx-auto" id="logo" />
                    <p class="opacity-0 text-center my-3 font-semibold text-2xl" style="color: #FF7247" id="logo_name">
                        Suitless
                    </p>
                    <h1 class="w-full opacity-0 text-center text-gray-300 font-semibold text-sm mr-1" id="platform_version">(BETA)</h1>
                    <h1 class="opacity-0 text-center my-3 text-base text-gray-600" id="subtitle">Somente 3 coisas.</h1>
                </div>
            </div>
            <div class="w-full mt-3 overflow-hidden">
                <div class="mx-4">

                    <!-- Networking Card -->
                    <div class="opacity-0 p-4 mb-4 bg-white shadow-md rounded-2xl" id="networking_card">
                        <div class="flex items-center">
                            <div class="w-full text-lg leading-7 font-semibold">
                                <p class="text-center text-gray-900">Networking</p>
                            </div>
                        </div>

                        <div>
                            <div class="mt-2 text-gray-600 text-sm">
                                <p class="text-center">
                                    Conecte-se com pessoas sedentas por inovação espalhadas pelo Brasil inteiro. 
                                    Crie parcerias e com os seus projetos, deixe a sua marca nesse mundo.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Discussion Card -->
                    <div class="opacity-0 p-4 mb-4 bg-white shadow-md rounded-2xl" id="discussion_card">
                        <div class="flex items-center">
                            <div class="w-full text-lg leading-7 font-semibold">
                                <p class="text-center text-gray-900">Discussão de ideias</p>
                            </div>
                        </div>

                        <div>
                            <div class="mt-2 text-gray-600 text-sm">
                                <p class="text-center">
                                    O único ativo que ninguém consegue nos tirar, o conhecimento. 
                                    Obtido através da troca de informações, debates e discussões. 
                                    Dentro da Suitless todos tem algo a agregar, as piores ideias são aquelas que guardamos para nós.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Hands on Card -->
                    <div class="opacity-0 p-4 mb-4 bg-white shadow-md rounded-2xl" id="hands_on_card">
                        <div class="flex items-center">
                            <div class="w-full text-lg leading-7 font-semibold">
                                <p class="text-center text-gray-900">Mão na massa</p>
                            </div>
                        </div>

                        <div>
                            <div class="mt-2 text-gray-600 text-sm">
                                <p class="text-center">
                                    Trocas de informações e parcerias feitas? Ao contrário do conhecimento, o tempo é algo que podemos perder. 
                                    Portanto, não pense muito. Junte as informações adquiridas com o seu time e acelera.
                                </p>
                                <div class="flex mt-8 w-full">
                                    <div class="text-center text-sm text-gray-500 mx-auto">
                                        <div class="flex items-center">
                                            <a href="https://instagram.com/suitless.com.br" target="_blank">
                                                <p class="underline font-semibold text-lg" style="color: #FF7247">@suitless.com.br</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="canLogin" class="opacity-0 w-full text-center mb-12" id="access_buttons">
                <div class="mx-3 grid grid-cols-1">
                    <Link v-if="$page.props.user" :href="route('home')" class="w-full bg-suitless-orange rounded-lg shadow-md p-2 text-xl text-center text-gray-700 hover:bg-gray-100">
                        Acessar
                    </Link>

                    <template v-else>
                        <div class="w-full flex items-center justify-between">
                            <Link v-if="canRegister" :href="route('register')" class="w-8/12 mr-1 bg-gray-200 rounded-2xl p-2 hover:shadow-md transition">
                                <p class="text-lg font-semibold text-center text-gray-600">Criar conta</p>
                            </Link>
                            <Link :href="route('login')" class="w-8/12 ml-1 bg-suitless-orange rounded-2xl p-2 hover:shadow-md transition">
                                <p class="text-lg font-semibold text-center text-white">Entrar</p>
                            </Link>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>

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
        },

        beforeUnmount(){
            document.getElementById('logo').classList.remove('transform', 'opacity-100', 'duration-1000')
            document.getElementById('logo_name').classList.remove('transform', 'opacity-100', 'duration-1000')
            document.getElementById('platform_version').classList.remove('transform', 'opacity-100', 'duration-1000')
            document.getElementById('subtitle').classList.remove('transform', 'opacity-100', 'duration-1000')
            document.getElementById('networking_card').classList.remove('transform', 'opacity-100', 'duration-1000')
            document.getElementById('discussion_card').classList.remove('transform', 'opacity-100', 'duration-1000')
            document.getElementById('hands_on_card').classList.remove('transform', 'opacity-100', 'duration-1000')
            document.getElementById('access_buttons').classList.remove('transform', 'opacity-100', 'duration-1000')
        },

        mounted(){
            setTimeout(() => {
                document.getElementById('logo').classList.add('transform', 'opacity-100', 'duration-1000')
            }, 500)

            setTimeout(() => {
                document.getElementById('logo_name').classList.add('transform', 'opacity-100', 'duration-1000')
            }, 1500)

            setTimeout(() => {
                document.getElementById('platform_version').classList.add('transform', 'opacity-100', 'duration-1000')
            }, 2500)

            setTimeout(() => {
                document.getElementById('subtitle').classList.add('transform', 'opacity-100', 'duration-1000')
            }, 3500)

            setTimeout(() => {
                document.getElementById('networking_card').classList.add('transform', 'opacity-100', 'duration-1000')
            }, 4500)

            setTimeout(() => {
                document.getElementById('discussion_card').classList.add('transform', 'opacity-100', 'duration-1000')
            }, 5500)
            
            setTimeout(() => {
                document.getElementById('hands_on_card').classList.add('transform', 'opacity-100', 'duration-1000')
            }, 6500)

            setTimeout(() => {{
                document.getElementById('access_buttons').classList.add('transform', 'opacity-100', 'duration-1000')
            }}, 7500)
        }
    })
</script>

<style scoped>
    .bg-suitless-orange {
        background-color: #FF7247
    }
    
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

