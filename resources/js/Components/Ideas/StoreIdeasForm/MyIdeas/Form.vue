<template>
    <div class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700" id="add_idea_message_card">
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

    <!-- Add Idea Form -->
    <div class="hidden shadow-md rounded-2xl p-4 bg-white w-full" id="add_idea_form">
        <p class="mb-2 font-semibold text-gray-600">Somente 3 coisas.</p>

        <div v-if="newIdeaForm.errors.length > 0">
            <div id="store_idea_error_alert" class="mt-1 mb-3 rounded-2xl shadow-md container bg-red-500 text-white text-sm font-bold p-2 relative" role="alert">
                <div class="flex items-center justify-between">
                    <p class="px-1 text-lg">Ops...</p>
                    <button @click="closeErrorAlert" class="w-full px-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-6 w-6 text-white float-right" viewBox="0 0 1792 1792">
                            <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                            </path>
                        </svg>
                    </button>
                </div>
                <p v-for="error in newIdeaForm.errors" :key="error" class="px-2 mt-2"> - {{ error[0] }}</p>
            </div>
        </div>

        <div class="flex items-center space-x-12">
            <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-4">
                <input type="text" class="w-full font-semibold text-base p-0 bg-transparent border-transparent
                focus:border-transparent focus:ring-0"
                placeholder="Dê um nome para a sua Ideia" v-model="newIdeaForm.title">
                <auto-resize-textarea
                    v-model="newIdeaForm.description"
                    :placeholder="'Como você explicaria essa ideia em poucas palavras?'"
                    :name="'description'"
                    :id="'description'">
                </auto-resize-textarea>
            </div>
        </div>

        <div class="w-full flex items-center justify-between px-2 mt-4">
            <p class="my-auto font-semibold text-gray-600">Pública ou privada?</p>
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    :class="newIdeaForm.isPrivate ? 'text-gray-500 scale-75 transition duration-300' : 'text-indigo-500 scale-100 transition duration-300'"
                    class="h-6 w-6 text-base mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <section>
                    <div class="flex items-center bg-indigo-200 w-8 h-3 rounded-full" id="idea_showable_switch">
                        <div 
                            :class="newIdeaForm.isPrivate ? 'float-right transform translate-x-full transition duration-300' : 'float-left transform -translate-x transition duration-300'"
                            class="w-4 border-2 border-indigo-500 h-4 bg-indigo-500 rounded-full hover:cursor-pointer" 
                            :data-showable="newIdeaForm.isPrivate" 
                            @click="switchShowable">
                        </div>
                    </div>
                </section>
                <svg xmlns="http://www.w3.org/2000/svg"
                    :class="newIdeaForm.isPrivate ? 'text-indigo-500 scale-100 transition duration-300' : 'text-gray-500 scale-75 transition duration-300'" 
                    class="h-6 w-6 text-base mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end mt-4">
        <jet-button @click="showAddCard" class="ml-4 shadow-md font-bold" id="open_add_idea_form_button">
            Nossa... e se?
        </jet-button>
        <button @click="closeAddCard" class="hidden bg-white py-1 px-4 text-gray-500 font-semibold rounded-lg shadow-md hover:bg-gray-300 transition" id="close_add_idea_form_button">
            Mais tarde eu faço isso
        </button>
        <jet-button @click="storeIdea" class="hidden ml-4 shadow-md font-bold" id="store_idea_button">
            É isso!
        </jet-button>
    </div>
</template>

<script>
    import { defineComponent } from "vue";
    import JetButton from '@/Jetstream/Button.vue'
    import AutoResizeTextarea from "@/Jetstream/AutoResizeTextarea.vue"

    export default defineComponent({
        components: {
            JetButton,
            AutoResizeTextarea
        },

        emits: ['new-public-idea-added', 'new-private-idea-added'],

        data() {
            return {
                newIdeaForm: this.$inertia.form({
                    method: 'POST',
                    title: '',
                    description: '',
                    isPrivate: false,
                    errors: {}
                }),
            }
        },

        methods: {
            errorFormat: function(errors){
                var error = []

                for (const message in errors) {
                    error.push(Object.values(errors[message]))
                }

                return error
            },

            showAddCard: function(){
                var add_idea_message_card = document.getElementById('add_idea_message_card')
                var add_idea_form = document.getElementById('add_idea_form')
                var open_add_idea_form_button = document.getElementById('open_add_idea_form_button')
                var close_add_idea_form_button = document.getElementById('close_add_idea_form_button')
                var store_idea_button = document.getElementById('store_idea_button')

                add_idea_message_card.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    //hide the message card and remove slide animation
                    add_idea_message_card.classList.add('hidden')
                    add_idea_message_card.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')

                    //show the add_idea_form
                    add_idea_form.classList.remove('hidden')

                    //replace the card buttons for the form ones
                    open_add_idea_form_button.classList.add('hidden')
                    close_add_idea_form_button.classList.remove('hidden')
                    store_idea_button.classList.remove('hidden')
                }, 300);
            },

            switchShowable: function(){
                return this.newIdeaForm.isPrivate = !this.newIdeaForm.isPrivate
            },

            closeErrorAlert: function(){
                var store_idea_error_alert = document.getElementById('store_idea_error_alert') 
                store_idea_error_alert.classList.add('transform', '-translate-y-full', 'transition', 'duration-300')

                setTimeout(() => {
                    store_idea_error_alert.classList.add('hidden')
                    store_idea_error_alert.classList.remove('transform', '-translate-y-full', 'transition', 'duration-300')
                    this.newIdeaForm.errors = {}
                }, 150);
            },

            closeAddCard: function() {
                this.newIdeaForm.reset()

                var add_idea_message_card = document.getElementById('add_idea_message_card')
                var add_idea_form = document.getElementById('add_idea_form')
                var open_add_idea_form_button = document.getElementById('open_add_idea_form_button')
                var close_add_idea_form_button = document.getElementById('close_add_idea_form_button')
                var store_idea_button = document.getElementById('store_idea_button')

                add_idea_form.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    //hide the add_idea_form and remove slide animations
                    add_idea_form.classList.add('hidden')
                    add_idea_form.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')

                    //show the message card
                    add_idea_message_card.classList.remove('hidden')

                    //replace the form buttons for the card one
                    open_add_idea_form_button.classList.remove('hidden')
                    close_add_idea_form_button.classList.add('hidden')
                    store_idea_button.classList.add('hidden')
                }, 300);
            },

            storeIdea: function(){
                if(this.newIdeaForm.title.trim() != '' && this.newIdeaForm.description.trim() != ''){
                    axios.post(route('api.storeIdea'), {
                        title: this.newIdeaForm.title,
                        description: this.newIdeaForm.description,
                        showable: this.newIdeaForm.isPrivate == true ? 1 : 0
                    }).then(response => {
                        if(response.data.idea){
                            this.newIdeaForm.isPrivate == true ? this.$emit('new-private-idea-added') : this.$emit('new-public-idea-added')
                            return this.closeAddCard()
                        }
                        
                        return this.newIdeaForm.errors = this.errorFormat(response.data.errors)
                    })
                } else {
                    document.getElementById('store_idea_button').classList.add('disabled')
                    this.newIdeaForm.errors = this.errorFormat([{idea: 'Sua ideia está incompleta.'}])
                }
            },
        }
    })
</script>