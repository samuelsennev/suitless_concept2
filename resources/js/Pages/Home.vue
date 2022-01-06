<template>
    <app-layout title="Home">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Home
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div>
                        <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                            <div>
                                <jet-application-logo class="block h-12 w-auto" />
                            </div>

                            <div class="mt-8 text-2xl">
                                Bem vindo à Suitless, {{ $page.props.user.name }}!! 
                            </div>

                            <div class="mt-6 text-gray-500">
                                Saiba, desde já, que estamos muito orgulhosos por você ter criado a sua conta :). 
                                Ainda estamos em fase BETA e gostaríamos muito que você nós ajudasse a melhorar essa plataforma, 
                                para que, cada vez mais, consigamos empurrar a humanidade para frente!
                                <br><br>
                                Sabemos que parcerias são essenciais para os nossos projetos. Há aquele ditado comum: "Para você encontrar o parceiro ideal para o seu projeto, você precisa frequentar lugares em que essas pessoas estão."
                                <br><br>
                                Bom, levando em consideração que tudo hoje se resume ao "online", a Suitless é o local onde as pessoas que você procura frequentam ;)! 
                            </div>
                        </div>

                        <div class="bg-gray-200 bg-opacity-25 grid grid-cols-1 md:grid-cols-2">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="ml-4 text-lg text-gray-600 leading-7 font-semibold">Faça Parcerias</div>
                                </div>

                                <div class="ml-12">
                                    <div class="mt-2 text-sm text-gray-500">
                                        Criei um ambiente exatamente para isso. Lá você poderá encontrar os usuários que atendam aos critérios da sua busca!
                                    </div>

                                    <a :href="route('find-partners')">
                                        <div class="mt-3 flex items-center text-sm font-semibold text-indigo-700">
                                            <div>Ir para a página</div>

                                            <div class="ml-1 text-indigo-500">
                                                <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>

                            <div class="p-6 border-t border-gray-200 md:border-t-0 md:border-l">
                                <div class="flex items-center">
                                    <div class="ml-4 text-lg text-gray-600 leading-7 font-semibold">Administre as suas parcerias</div>
                                </div>

                                <div class="ml-12">
                                    <div class="mt-2 text-sm text-gray-500">
                                        Separamos um local para você ver com quem se conectou, os convites enviados esperando uma confirmação e os convites que outros usuários te enviaram.
                                    </div>

                                    <a :href="route('show-partners')">
                                        <div class="mt-3 flex items-center text-sm font-semibold text-indigo-700">
                                            <div>Ir para a página</div>

                                            <div class="ml-1 text-indigo-500">
                                                <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>

                            <div class="p-6 border-t border-gray-200">
                                <div class="flex items-center">
                                    <div class="ml-4 text-lg text-gray-600 leading-7 font-semibold">Converse com as suas parcerias</div>
                                </div>

                                <div class="ml-12">
                                    <div class="mt-2 text-sm text-gray-500">
                                        Os usuários aceitando os seus convites de parcerias, ou você aceitando os deles, eles ficarão disponíveis na sessão de conversas. Vocês poderão utilizá-la para se conhecerem melhor, trocar ideias sobre o projeto e tudo mais!
                                    </div>

                                    <a :href="route('chat')">
                                        <div class="mt-3 flex items-center text-sm font-semibold text-indigo-700">
                                            <div>Ir para a página</div>

                                            <div class="ml-1 text-indigo-500">
                                                <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>

                            <div class="p-6 border-t border-gray-200 md:border-l">
                                <div class="flex items-center">
                                    <div class="ml-4 text-lg text-gray-600 leading-7 font-semibold">Alguns avisos</div>
                                </div>

                                <div class="ml-12">
                                    <div class="mt-2 text-sm text-gray-500">
                                        Nós, da Suitless nunca iremos solicitar a sua senha. Portanto, não confie em e-mails que estiverem a solicitando, serão golpes!
                                        <br><br>
                                        Como mencionamos, estamos em fase BETA, ou seja, pode acontecer alguns bugs imprevistos, basta atualizar a página (mas fique tranquilo(a), estamos trabalhando nisso)... Caso sinta que precise de ajuda em alguma coisa, nos mande uma mensagem no whatsapp (43) 98837-1337 ;)
                                    </div>
                                </div>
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

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
        },
    })
</script>
