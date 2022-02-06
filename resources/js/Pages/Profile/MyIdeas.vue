<template>
    <app-layout title="Encontrar">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex">
                <a :href="route('home')" class="hover:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg> 
                </a>
                /
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
                <p class="ml-2">Minhas Ideias</p>
            </h2>
        </template>

        <div class="max-w-lg mx-auto mt-4">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col">
                                <div class="mx-2 shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700" id="addIdea">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="flex flex-col">
                                                <span class="font-bold text-md text-black dark:text-white ml-2">
                                                    Ja te disseram que ter ideias é de graça?
                                                </span>
                                                <span class="text-sm mt-2 text-gray-500 dark:text-white ml-2">
                                                    Pois é verdade! Não perde tempo não... As melhores ideias sempre começam com um: <strong>"Nossa... e se?"</strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="hidden" id="addIdeaCard">
                                    <p class="pl-2 mb-2">Somente 3 coisas.</p>
                                    <div class="flex items-center">
                                        <div class="w-full">
                                            <jet-input-error v-if="storeIdeaResponse.errors.title" :message="errorFormat(storeIdeaResponse.errors.title)" class="font-semibold"></jet-input-error>
                                            <input type="text" name="idea_title" id="idea_title" class="w-full mb-2 text-sm border-transparent focus:border-transparent focus:ring-0 bg-gray-200 rounded-md" placeholder="Dê um título à sua ideia" required>
                                            
                                            <jet-input-error v-if="storeIdeaResponse.errors.content" :message="errorFormat(storeIdeaResponse.errors.content)" class="mt-2 font-semibold"></jet-input-error>
                                            <input type="text" name="idea_content" id="idea_content" class="w-full mb-2 text-sm border-transparent focus:border-transparent focus:ring-0 bg-gray-200 rounded-md" placeholder="Como você explicaria essa ideia para alguém?" required>
                                            
                                            <jet-input-error v-if="storeIdeaResponse.errors.showable" :message="errorFormat(storeIdeaResponse.errors.showable)" class="mt-2 font-semibold"></jet-input-error>
                                            <select name="idea_showable" id="idea_showable" class="w-full text-sm border-transparent focus:border-transparent focus:ring-0 bg-gray-200 rounded-md">
                                                <option value="0">Pública</option>
                                                <option value="1">Manter somente pra mim</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-end mt-4 mx-2">
                                    <jet-button @click="showAddCard" class="ml-4 shadow-md font-bold" id="addIdeaButton">
                                        Nossa... e se?
                                    </jet-button>
                                    <button @click="closeAddCard" class="hidden" id="cancelIdeaButton">
                                        Mais tarde eu faço isso
                                    </button>
                                    <jet-button @click="storeIdea" class="hidden" id="storeIdeaButton">
                                        É isso!
                                    </jet-button>
                                </div>
                                <div class="grid grid-cols-1">
                                    <p class="mt-2 ml-4 w-full px-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                        Ideias
                                    </p>
                                    <div v-if="ideasLoaded.data.length > 0">
                                        <div v-for="idea in ideasLoaded.data" :key="idea.id" class="my-2 sm:mx-3 md:mx-3 lg:mx-3 mb-4">
                                            <!-- Alert "Destroy Idea" -->
                                            <div v-if="destroyIdeaResponse.message && destroyIdeaResponse.message.idea_id == idea.id" 
                                                :id="`alert_destroy_idea_${idea.id}`" 
                                                :class="'mb-4 rounded-2xl container ' + destroyIdeaResponse.message.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" role="alert">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <p>
                                                    {{ destroyIdeaResponse.message.content }}
                                                </p>
                                            </div>

                                            <!-- IDEAS -->
                                            <div class="shadow-md rounded-2xl p-3 bg-white w-full" :id="`ideaCard_${idea.id}`">
                                                <!-- Alert "Edit Idea" -->
                                                <div v-if="editIdeaResponse.message && editIdeaResponse.message.idea_id == idea.id" 
                                                    :id="`alert_edit_idea_${idea.id}`" 
                                                    :class="'mb-4 rounded-2xl container ' + editIdeaResponse.message.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" 
                                                    role="alert">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <p>
                                                        {{ editIdeaResponse.message.content }}
                                                    </p>
                                                    <button @click="closeEditAlert(idea.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                            <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </div>
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center">
                                                        <div class="flex flex-col">
                                                            <span class="font-bold max-w-xs break-all text-md flex items-center text-black dark:text-white ml-2">
                                                                {{ idea.title }}
                                                            </span>
                                                            <span class="text-sm max-w-xs break-all text-gray-500 dark:text-white ml-3">
                                                                {{ idea.content }}
                                                            </span>
                                                            <span class="text-sm max-w-xs break-all ml-3 flex items-center text-gray-500 dark:text-white">
                                                                Visibilidade: 
                                                                <div v-if="idea.showable == 0" class="flex items-center">
                                                                    <div class="p-1 text-sm flex items-center">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                        </svg>                                                                        
                                                                    </div>
                                                                </div>
                                                                <div v-else class="flex items-center">
                                                                    <div class="p-1 text-sm flex items-center">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                                        </svg>
                                                                    </div>
                                                                </div>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <button @click="showEditCard(idea.id)" class="bg-gray-100 p-2 rounded-md mx-2">Editar</button>
                                                        <button @click="showDestroyCard(idea.id)" class="bg-red-500 p-2 rounded-md text-white">Apagar</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- EDIT IDEA SECTION -->
                                            <div class="hidden" :id="`editIdeaCard_${idea.id}`">
                                                <div class="pl-2 mb-2 flex items-center justify-between">
                                                    <p class="text-gray-500 text-lg font-semibold">Editar Ideia</p>
                                                    <button @click="closeEditCard(idea.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>
                                                <div class="flex items-center">
                                                    <div class="w-full">
                                                        <jet-input-error v-if="editIdeaResponse.errors.title" :message="errorFormat(editIdeaResponse.errors.title)" class="font-semibold"></jet-input-error>
                                                        <input 
                                                            type="text" 
                                                            :name="`update_idea_${idea.id}_title`" 
                                                            :id="`update_idea_${idea.id}_title`" 
                                                            class="w-full mb-2 text-sm border-transparent focus:border-transparent focus:ring-0 bg-gray-200 rounded-md" 
                                                            placeholder="Dê um título à sua ideia" 
                                                            :value="idea.title"
                                                            required>
                                                        
                                                        <jet-input-error v-if="editIdeaResponse.errors.content" :message="errorFormat(editIdeaResponse.errors.content)" class="font-semibold"></jet-input-error>
                                                        <input 
                                                            type="text" 
                                                            :name="`update_idea_${idea.id}_content`" 
                                                            :id="`update_idea_${idea.id}_content`" 
                                                            class="w-full mb-2 text-sm border-transparent focus:border-transparent focus:ring-0 bg-gray-200 rounded-md" 
                                                            placeholder="Como você explicaria essa ideia para alguém?" 
                                                            :value="idea.content"
                                                            required>
                                                        
                                                        <jet-input-error v-if="editIdeaResponse.errors.showable" :message="errorFormat(editIdeaResponse.errors.showable)" class="font-semibold"></jet-input-error>
                                                        <select :name="`update_idea_${idea.id}_showable`" :id="`update_idea_${idea.id}_showable`" class="w-full text-sm border-transparent focus:border-transparent focus:ring-0 bg-gray-200 rounded-md">
                                                            <option v-if="idea.showable == 0" :value="idea.showable">Pública</option>
                                                            <option v-else-if="idea.showable == 1" :value="idea.showable">Manter só pra mim</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mt-2 flex items-center justify-end">
                                                    <jet-secondary-button @click="closeEditCard(idea.id)" class="border-none bg-gray-100 mx-2">
                                                        Cancelar
                                                    </jet-secondary-button>
                                                    <jet-button @click="updateIdea(idea.id)">
                                                        Editar
                                                    </jet-button>
                                                </div>
                                            </div>

                                            <!-- DESTROY IDEA SECTION -->
                                            <div class="hidden" :id="`destroyIdeaCard_${idea.id}`">
                                                <div class="pl-2 mb-2 flex items-center justify-between">
                                                    <p class="text-gray-500 text-lg font-semibold">Apagar Ideia</p>
                                                    <button @click="closeDestroyCard(idea.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>
                                                <div class="shadow-md rounded-2xl p-3 bg-gray-100 w-full">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center">
                                                            <div class="flex flex-col">
                                                                <span class="font-bold max-w-xs break-all text-md flex items-center text-black dark:text-white ml-2">
                                                                    {{ idea.title }}
                                                                </span>
                                                                <span class="text-sm max-w-xs break-all text-gray-500 dark:text-white ml-3">
                                                                    {{ idea.content }}
                                                                </span>
                                                                <span class="text-sm max-w-xs break-all ml-3 flex items-center text-gray-500 dark:text-white">
                                                                    Visibilidade: 
                                                                    <div v-if="idea.showable == 0" class="flex items-center">
                                                                        <div class="p-1 text-sm flex items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                            </svg>                                                                        
                                                                        </div>
                                                                    </div>
                                                                    <div v-else class="flex items-center">
                                                                        <div class="p-1 text-sm flex items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                                            </svg>
                                                                        </div>
                                                                    </div>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-3 flex items-center justify-end">
                                                    <jet-secondary-button @click="closeDestroyCard(idea.id)" class="border-none bg-gray-100 mx-2">
                                                        Cancelar
                                                    </jet-secondary-button>
                                                    <jet-button @click="destroyIdea(idea.id)">
                                                        Apagar
                                                    </jet-button>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="ideasLoaded.next_page_url != null" class="mx-2">
                                            <button @click="loadMoreIdeas" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <div class="mx-2 shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                            Time Suitless
                                                        </span>
                                                        <span class="text-sm text-gray-500 text-center ml-2">
                                                            Já falei, não perde tempo não...
                                                        </span>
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
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetInputError,
            JetButton,
            JetSecondaryButton
        },

        props: {
            ideas: Object,
        }, 

        data() {
            return {
                ideasLoaded: this.ideas,

                storeIdeaResponse: {
                    errors: []
                },

                editIdeaResponse: {
                    message: {
                        idea_id: null,
                        content: '',
                        color: '',
                    },
                    errors: []
                },

                destroyIdeaResponse: {
                    message: {
                        idea_id: null,
                        content: '',
                        color: '',
                    },
                    errors: []
                }
            }
        },

        methods: {
            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },

            // STORE IDEA SECTION
            showAddCard: function(){
                document.getElementById('addIdea').classList.value += " transform translate-x-full transition duration-300"
                
                var addIdeaButtonClassValue = document.getElementById('addIdeaButton').classList.value
                document.getElementById('addIdeaButton').classList.value += " hidden"
                document.getElementById('storeIdeaButton').classList.value = addIdeaButtonClassValue

                addIdeaButtonClassValue.split('bg-suitless-orange')
                document.getElementById('cancelIdeaButton').classList.value = (
                    addIdeaButtonClassValue[0] + " " + addIdeaButtonClassValue[2]
                ) + " bg-gray-50 py-1 px-4 text-gray-500 font-semibold rounded-md shadow-md hover:bg-gray-300"
                
                setTimeout(() => {
                    document.getElementById('addIdea').classList.value += " hidden"
                    document.getElementById('addIdeaCard').classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full"
                }, 300);
            },

            closeAddCard: function() {
                this.storeIdeaResponse.errors = []
                document.getElementById('addIdeaCard').classList.value += " transform -translate-x-full transition duration-300"
                
                var addIdeaButtonClassValue = document.getElementById('storeIdeaButton').classList.value
                document.getElementById('addIdeaButton').classList.value = addIdeaButtonClassValue

                document.getElementById('storeIdeaButton').classList.value = "hidden"
                document.getElementById('cancelIdeaButton').classList.value = "hidden"
                
                setTimeout(() => {
                    document.getElementById('addIdeaCard').classList.value = "hidden"
                    document.getElementById('addIdea').classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full"
                }, 300);
            },

            storeIdea: function(){
                axios.post(route('api.storeIdea'), {
                    title: document.getElementById('idea_title').value,
                    content: document.getElementById('idea_content').value,
                    showable: document.getElementById('idea_showable').value
                }).then(response => {
                    if(!response.data.errors){
                        document.getElementById('idea_title').value = ''
                        document.getElementById('idea_content').value = ''
                        document.getElementById('idea_showable').value = '0'
    
                        this.closeAddCard()
                        this.ideasLoaded.data.unshift(response.data.idea)
                    } else {
                        this.storeIdeaResponse.errors = response.data.errors
                    }
                })
            },

            // EDIT IDEA SECTION
            showEditCard: function(ideaId){
                document.getElementById(`ideaCard_${ideaId}`).classList.value += " transform translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`ideaCard_${ideaId}`).classList.value += " hidden"
                    document.getElementById(`editIdeaCard_${ideaId}`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full"
                }, 300);
            },

            updateIdea: function(ideaId){
                axios.put(route('api.updateIdea', ideaId), {
                    title: document.getElementById(`update_idea_${ideaId}_title`).value,
                    content: document.getElementById(`update_idea_${ideaId}_content`).value,
                    showable: document.getElementById(`update_idea_${ideaId}_showable`).value
                }).then(response => {
                    if(!response.data.errors){
                        this.ideasLoaded.data.filter(idea => {
                            if(idea.id == ideaId){
                                idea.title = document.getElementById(`update_idea_${ideaId}_title`).value
                                idea.content = document.getElementById(`update_idea_${ideaId}_content`).value
                                idea.showable = document.getElementById(`update_idea_${ideaId}_showable`).value
                            }
                        })

                        document.getElementById(`update_idea_${ideaId}_title`).value = ''
                        document.getElementById(`update_idea_${ideaId}_content`).value = ''
                        document.getElementById(`update_idea_${ideaId}_showable`).value = '0'

                        this.editIdeaResponse.message.idea_id = ideaId
                        this.editIdeaResponse.message.content = response.data.message
                        this.editIdeaResponse.message.color = 'bg-green-400'

                        this.closeEditCard(ideaId)
                    } else {
                        this.editIdeaResponse.errors = response.data.errors
                    }
                })
            },

            closeEditCard: function(ideaId){
                this.editIdeaResponse.errors = []
                document.getElementById(`editIdeaCard_${ideaId}`).classList.value += " transform -translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`editIdeaCard_${ideaId}`).classList.value += " hidden"
                    document.getElementById(`ideaCard_${ideaId}`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full"
                }, 300);
            },

            closeEditAlert(ideaId){
                document.getElementById(`alert_edit_idea_${ideaId}`).classList.value += " transform -translate-y-full transition duration-300"
                
                setTimeout(() => {
                    this.editIdeaResponse.message.idea_id = null
                    this.editIdeaResponse.message.content = ''
                    this.editIdeaResponse.message.color = ''
                }, 150);

            },

            // DESTROY IDEA SECTION
            showDestroyCard: function(ideaId){
                document.getElementById(`ideaCard_${ideaId}`).classList.value += " transform translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`ideaCard_${ideaId}`).classList.value += " hidden"
                    document.getElementById(`destroyIdeaCard_${ideaId}`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full"
                }, 300);
            },

            destroyIdea: function(ideaId){
                axios.delete(route('api.destroyIdea', ideaId)).then(response => {
                    if(!response.data.errors){
                        
                        this.destroyIdeaResponse.message.idea_id = ideaId
                        this.destroyIdeaResponse.message.content = response.data.message
                        this.destroyIdeaResponse.message.color = 'bg-green-400'

                        this.closeDestroyCard(ideaId, 'destroyIdeaMethod')
                    } else {
                        this.destroyIdeaResponse.message.idea_id = postId
                        this.destroyIdeaResponse.message.content = response.data.errors
                        this.destroyIdeaResponse.message.color = 'bg-red-400'

                        this.closeDestroyCard(ideaId, 'ideas_list')
                    }
                })
            },

            closeDestroyCard: function(ideaId, origin = 'ideas_list'){
                document.getElementById(`destroyIdeaCard_${ideaId}`).classList.value += " transform -translate-x-full transition duration-300"
                
                if(origin == 'ideas_list'){
                    setTimeout(() => {
                        document.getElementById(`destroyIdeaCard_${ideaId}`).classList.value += " hidden"
                        document.getElementById(`ideaCard_${ideaId}`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full"
                    }, 300);
                } else {
                    setTimeout(() => {
                        document.getElementById(`destroyIdeaCard_${ideaId}`).classList.value += " hidden"
                    }, 300)
                    
                    setTimeout(() => {
                        this.ideasLoaded.data.filter(idea => {
                            if(idea.id == ideaId){
                                this.ideasLoaded.data.splice(idea, 1)
                            }
                        })
                    }, 2000)
                }
            },

            closeDestroyAlert(ideaId){
                document.getElementById(`alert_destroy_idea_${ideaId}`).classList.value += " transform -translate-y-full transition duration-300"
                
                setTimeout(() => {
                    this.destroyIdeaResponse.message.idea_id = null
                    this.destroyIdeaResponse.message.content = ''
                    this.destroyIdeaResponse.message.color = ''
                }, 2000);

            },

            loadMoreIdeas: function(){
                alert('carregar mais ideias')
            },
        },
    })
</script>