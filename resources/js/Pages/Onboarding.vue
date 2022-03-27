<template>
    <app-layout title="Home">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 mt-20 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <div class="grid grid-cols-1 mx-2">
                                    <div class="shadow-md rounded-2xl mb-4 p-4 bg-white dark:bg-gray-700" id="intentionFormCard">
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="flex items-center">
                                                <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                <div class="flex flex-col">
                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                        Time Suitless
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- ONBOARDING PAGE 1 -->
                                        <div class="w-full p-2" id="page_1">
                                            <p class="text-lg ml-2 font-semibold">
                                                Olá, {{ $page.props.user.name.split(" ")[0] }}!
                                            </p>
                                            <div class="text-gray-500">
                                                <p class="ml-2 mt-2">Gostaria de dizer que estou muito feliz por ter se cadastrado!</p>
                                                <p class="ml-2 mt-2">Vamos conhecer, rapidinho, a Suitless?</p>
                                            </div>

                                            <button @click="onboardingNextPage(2)" class="w-full mt-3 p-2 bg-gray-100 hover:bg-gray-200 rounded-2xl font-semibold text-lg">Começar</button>
                                        </div>

                                        <!-- ONBOARDING PAGE 2 -->
                                        <div class="w-full p-2 hidden" id="page_2">
                                            <p class="text-lg ml-2 font-semibold text-center">
                                                Bom, vamos começar pela página principal!
                                            </p>
                                            <div class="text-gray-500">
                                                <p class="ml-2 mt-2 text-center">Essa página é representada pelo ícone:</p>
                                                <div class="my-3">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </div>
                                                <p class="ml-2 mt-2 text-center">É nessa página que as ideias/pessoas querendo participar, de projetos, de negócios, aparecerão e é aqui que a magia acontece...</p>
                                                <p class="ml-2 mt-2 text-center">Todas as ideias que um usuário adicionar como públicas (já explico) serão listadas nessa página e serão mostradas à todos os usuários da plataforma.</p>
                                                <p class="ml-2 mt-2 text-center">Cada ideia será acompanhada de 2 botões. Um para você dizer ao autor da ideia que você tem interesse de participar de um eventual projeto envolvendo essa ideia:</p>
                                                <div class="w-full my-3">
                                                    <button class="w-lg mx-auto p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-green-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <span class="ml-2 text-white text-xs font-semibold md:text-base">Quero participar</span>
                                                    </button>
                                                </div>
                                                <p class="ml-2 mt-2 text-center">E o outro é para você ver mais informações sobre essa ideia:</p>
                                                <div class="w-full my-3">
                                                    <button class="w-lg mx-auto p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-indigo-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <span class="ml-2 text-xs font-semibold md:text-base">Ver informações</span>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="w-full grid grid-cols-2 flex inline-flex">
                                                <button @click="onboardingPreviousPage(1)" id="onboarding_next_page_action" class="mt-3 p-2 mx-2 bg-gray-100 hover:bg-gray-200 rounded-2xl font-semibold text-lg">Voltar</button>
                                                <button @click="onboardingNextPage(3)" id="onboarding_next_page_action" class="mt-3 p-2 mx-2 bg-gray-100 hover:bg-gray-200 rounded-2xl font-semibold text-lg">Próximo</button>
                                            </div>
                                        </div>

                                        <!-- ONBOARDING PAGE 3 -->
                                        <div class="w-full p-2 hidden" id="page_3">
                                            <p class="text-lg ml-2 font-semibold text-center">
                                                A próxima página é a página das "Minhas Ideias"!
                                            </p>
                                            <div class="text-gray-500">
                                                <p class="ml-2 mt-2 text-center">Não menos importante que a anterior, essa página é representada pelo ícone:</p>
                                                <div class="my-3">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                                    </svg>
                                                </div>
                                                <p class="ml-2 mt-2 text-center">Nela, você irá adicionar todas as ideias que estiverem gritando dentro da sua cabeçinha.</p>
                                                <p class="ml-2 mt-2 text-center">"Bom, mas você não disse que todas as ideias adicionadas por um usuário serão listadas na página do globinho?"</p>
                                                <p class="ml-2 mt-2 text-center">Simmm! Exatamente, porém nem todas as ideias precisam ser listadas, não é?</p>
                                                <p class="ml-2 mt-2 text-center">Para que uma ideia seja listada na página do globinho, ela terá que ser adicionada como "Pública". Caso você queira que ela seja privada, ou seja, só você consegue vê-la, você seleciona a opção "Manter somente para mim":</p>
                                                <div class="w-full my-3">                                                        
                                                    <select name="idea_showable" id="idea_showable" class="w-full text-sm border-transparent focus:border-transparent focus:ring-0 bg-gray-200 rounded-md">
                                                        <option value="0">Pública</option>
                                                        <option value="1">Manter somente pra mim</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="w-full grid grid-cols-2 flex inline-flex">
                                                <button @click="onboardingPreviousPage(2)" id="onboarding_next_page_action" class="mt-3 p-2 mx-2 bg-gray-100 hover:bg-gray-200 rounded-2xl font-semibold text-lg">Voltar</button>
                                                <button @click="onboardingNextPage(4)" id="onboarding_next_page_action" class="mt-3 p-2 mx-2 bg-gray-100 hover:bg-gray-200 rounded-2xl font-semibold text-lg">Próximo</button>
                                            </div>
                                        </div>

                                        <!-- ONBOARDING PAGE 4 -->
                                        <div class="w-full p-2 hidden" id="page_4">
                                            <p class="text-lg ml-2 font-semibold text-center">
                                                Ahhh, essa página é perfeita!
                                            </p>
                                            <div class="text-gray-500">
                                                <p class="ml-2 mt-3 text-center">Meus amigos e minhas amigas, essa página aqui é da pessoa mais incrível desse mundo!</p>
                                                <p class="ml-2 mt-3 text-center">Já sabe de quem estou falando? Rs.</p>

                                                <jet-dropdown class="h-full my-8" width="48">
                                                    <template #trigger>
                                                        <button v-if="$page.props.jetstream.managesProfilePhotos" class="h-full flex mx-auto text-sm hover:bg-gray-200 focus:outline-none focus:border-gray-300">
                                                            <img class="h-10 w-10 mx-auto my-auto rounded-full object-cover shrink-0" :src="$page.props.user.profile_photo_url" :alt="$page.props.user.name" />
                                                        </button>

                                                        <span v-else class="inline-flex rounded-md">
                                                            <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                                                                {{ $page.props.user.name }}

                                                                <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                                </svg>
                                                            </button>
                                                        </span>
                                                    </template>

                                                    <template #content>
                                                        <nav 
                                                            class="absolute z-10 w-60 h-60 md:w-80 lg:w-80 p-2 mr-4 bg-white rounded-2xl shadow-xl overflow-y-scroll ring-1 ring-gray-100" 
                                                            style="right: -7px; top: -4px">
                                                            <div class="block px-4 py-2 text-xs text-gray-400">
                                                                Páginas
                                                            </div>

                                                            <div class="grid grid-cols-1 px-4 pb-3">
                                                                <jet-nav-link v-if="$page.props.user.isAdmin == 1" :href="route('admin.index')" :active="route().current('admin.index')" class="p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                                    </svg>
                                                                    <p class="ml-2 my-2">Admin</p>
                                                                </jet-nav-link>

                                                                <jet-nav-link :href="route('get-suggestionsPage')" :active="route().current('get-suggestionsPage')" class="mt-3 p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                                                    </svg>
                                                                    <p class="ml-2 my-2">Sugestões</p>
                                                                </jet-nav-link>
                                                            </div>

                                                            <hr class="bg-gray-100 mb-4">

                                                            <!-- Account Management -->
                                                            <div class="block px-4 py-2 text-xs text-gray-400">
                                                                Administrar conta
                                                            </div>
                                                            
                                                            <div class="grid grid-cols-1 px-4 pb-3">
                                                                <jet-nav-link :href="'#'" class="mt-3 p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                                    </svg>
                                                                    <p class="ml-2 my-2">Meu perfil</p>
                                                                </jet-nav-link>

                                                                <jet-nav-link :href="'#'" class="mt-3 p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                    </svg>
                                                                    <p class="ml-2 my-2">Configurações</p>
                                                                </jet-nav-link>

                                                                <jet-nav-link :href="'#'" v-if="$page.props.jetstream.hasApiFeatures" :active="route().current('api-tokens.index')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                                    <p class="ml-2 my-2">API Tokens</p>
                                                                </jet-nav-link>

                                                                <!-- Authentication -->
                                                                <div class="mt-3 rounded-2xl text-base border-none">
                                                                    <button class="w-full p-2 pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-red-400 hover:text-white border-none">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                                        </svg>
                                                                        <p class="ml-2">Sair</p>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </nav>
                                                    </template>
                                                </jet-dropdown>

                                                <p class="ml-2 mt-3 text-center">Clicando sobre a sua foto de perfil, um menuzinho de opções aparecerá. Nele, eu separei algumas páginas relacionadas ao seu perfil.</p>
                                                <p class="ml-2 mt-3 text-center">Cada botão desse menuzinho irá te redirecionar para a respectiva página.</p>
                                                <p class="ml-2 mt-5 text-center">Bom, acho que foi tudo hehe... o resto você descobre ;)</p>
                                            </div>
                                            <div class="w-full grid grid-cols-2 flex inline-flex mt-4">
                                                <button @click="onboardingPreviousPage(3)" id="onboarding_next_page_action" class="mt-3 p-2 mx-2 bg-gray-100 hover:bg-gray-200 rounded-2xl font-semibold text-lg">Voltar</button>
                                                <button @click="onboardingNextPage(5)" id="onboarding_next_page_action" class="mt-3 p-2 mx-2 bg-gray-100 hover:bg-gray-200 rounded-2xl font-semibold text-lg">Próximo</button>
                                            </div>
                                        </div>
                                        
                                        <!-- ONBOARDING PAGE 5 -->
                                        <div class="w-full p-2 hidden" id="page_5">
                                            <p class="text-lg ml-2 font-semibold text-center">
                                                Antes de te liberar, só mais duas coisinhas...
                                            </p>
                                            <div class="text-gray-500">
                                                <div class="mt-4 p-2">
                                                    <p class="mb-2">O que procura aqui na Suitless?</p>
                                                    <select name="user_intention" id="user_intention" v-model="storeIntentionForm.user_intention" class="w-full border-transparent focus:border-transparent focus:ring-0 rounded-2xl bg-gray-200">
                                                        <option value="1" selected>Ideias de projetos</option>
                                                        <option value="2">Pessoas para o meu projeto</option>
                                                        <option value="3">Os dois</option>
                                                    </select>

                                                    <div class="mt-2">
                                                        <jet-input-error class="text-red-400 font-semibold text-sm" :message="errorFormat(storeIntentionForm.user_intention.error)" />
                                                    </div>

                                                    <p class="my-2">Como ficou sabendo da gente?</p>
                                                    <input class="w-full border-transparent focus:border-transparent focus:ring-0 rounded-2xl bg-gray-200" type="text" name="found_us_from" id="found_us_from" v-model="storeIntentionForm.found_us_from" placeholder="Sua resposta" required>
                                                    
                                                    <div class="mt-2">
                                                        <jet-input-error class="text-red-400 font-semibold text-sm" :message="errorFormat(storeIntentionForm.found_us_from.error)" />
                                                    </div>

                                                    
                                                    <div class="flex items-center justify-end mt-4">
                                                        <jet-button @click="submitForm()" class="shadow-md" :class="{ 'opacity-25': storeIntentionForm.processing }" :disabled="storeIntentionForm.processing">
                                                            Enviar
                                                        </jet-button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </app-layout>
</template>

<script>
    import { defineComponent } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetDropdown from '@/Jetstream/Dropdown.vue'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton.vue'
    import { Inertia } from '@inertiajs/inertia'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetButton,
            JetInputError,
            JetNavLink,
            JetDropdown,
            JetSecondaryButton
        },

        data() {
            return {
                storeIntentionForm: this.$inertia.form({
                    method: '_POST',
                    user_intention: '1',
                    found_us_from: '',
                }),
            }
        },

        methods: {
            onboardingNextPage(page){
                if(document.getElementById(`page_${page}`).classList.contains('hidden')){
                    window.scrollTo({top: 0, behavior: 'smooth'})
                    document.getElementById(`page_${page - 1}`).classList.add('hidden')
                    document.getElementById(`page_${page}`).classList.remove('hidden')
                }
            },

            onboardingPreviousPage(page){
                if(document.getElementById(`page_${page}`).classList.contains('hidden')){
                    window.scrollTo({top: 0, behavior: 'smooth'})
                    document.getElementById(`page_${page + 1}`).classList.add('hidden')
                    document.getElementById(`page_${page}`).classList.remove('hidden')
                }
            },

            submitForm: function(){
                if(this.storeIntentionForm.user_intention != '' && this.storeIntentionForm.found_us_from.trim() != ''){
                    axios.post(route('api.store-intention', this.$page.props.user.id), {
                        user_intention: this.storeIntentionForm.user_intention,
                        found_us_from: this.storeIntentionForm.found_us_from
                    }).then(response => {
                        if(!response.data.errors){
                            this.storeIntentionForm.reset()
                            Inertia.get(route('home'))
                        } else {
                            this.storeIntentionForm.error = response.data.error
                        }
                    })
                } else {
                    this.storeIntentionFormError = 'Todos os campos precisam ser preenchidos!'
                }
            },

            errorFormat: function(errors){
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },
        },
    })
</script>