<template>
    <!-- CREATE IDEA -->
    <div class="my-4">
        <div class="rounded-2xl shadow-md p-4 bg-white w-full" id="openFormCard">
            <div class="flex items-center justify-between">
                <p class="font-semibold text-gray-500">Teve uma ideia?</p>
                <button @click="showStoreIdeaForm()" class="shadow-md inline-flex items-center px-4 py-2 bg-suitless-orange 
                border border-transparent rounded-xl font-semibold text-xs 
                text-white uppercase tracking-widest focus:bg-gray-100 focus:text-gray-600">
                    Tive
                </button>
            </div>
        </div>

        <!-- Store Idea Form -->
        <div class="hidden" id="store_idea_form">
            <div class="w-full flex items-center justify-between">
                <p class="text-gray-500 text-base font-semibold mb-3">Nova Ideia</p>
                <button @click="closeStoreIdeaForm()" class="bg-gray-200 rounded-full p-1 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Alert IdeaForm errors -->
            <div v-if="newIdeaForm.errors.length > 0">
                <div id="store_idea_error_alert" class="mt-1 mb-3 rounded-2xl shadow-lg container bg-red-500 text-white text-sm font-bold p-2 relative" role="alert">
                    <!-- <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg> -->
                    <div class="flex items-center justify-between">
                        <p class="px-1 text-lg">Ops...</p>
                        <button @click="closeErrorAlert()" class="w-full px-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="h-6 w-6 text-white float-right" viewBox="0 0 1792 1792">
                                <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                </path>
                            </svg>
                        </button>
                    </div>
                    <p v-for="error in newIdeaForm.errors" :key="error" class="px-2 mt-2"> - {{ error[0] }}</p>
                </div>
            </div>

            <div class="w-full flex items-center">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center">
                        <img :src="$page.props.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                        <div class="flex flex-col">
                            <jet-nav-link class="font-bold text-md text-black dark:text-white ml-2">
                                {{ $page.props.user.name }}
                            </jet-nav-link>
                            <span class="text-sm text-gray-500 dark:text-white ml-2">
                                Nova Ideia
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full flex mt-2">
                <div class="w-full flex inline-flex">
                    <form v-on:submit.prevent="storeIdea()" class="w-full items-center">
                        <div class="flex items-center space-x-12">
                            <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-4">
                                <div class="w-full flex items-center">
                                    <input type="text" class="w-11/12 font-semibold text-lg p-0 bg-transparent border-transparent 
                                    focus:border-transparent focus:ring-0"
                                    placeholder="Dê um nome para a sua Ideia" v-model="newIdeaForm.title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <textarea 
                                    class="idea_description w-full h-auto resize-none font-semibold text-sm outline-none text-gray-600 mt-1 p-0 bg-transparent border-transparent 
                                    focus:border-transparent focus:ring-0 overflow-y-hidden" 
                                    placeholder="Como você explicaria essa ideia em poucas palavras?"
                                    v-model="newIdeaForm.description" 
                                    @input="resize($event)"
                                    name="new_description"
                                    id="new_description">
                                </textarea>
                            </div>
                        </div>
                        <jet-button class="mt-1 float-right rounded-xl hover:cursor-pointer flex items-center" id="store_idea_button">
                            <p class="mx-auto">Postar</p>
                        </jet-button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- New Idea card -->
    <div v-if="newIdeas.length > 0" class="mt-4">
        <div v-for="idea in newIdeas" :key="idea.id">
            <!-- Alert "Destroy Idea" -->
            <div :id="`destroy_idea_${idea.id}_alert`" class="hidden mb-4 rounded-2xl container flex items-center text-white text-sm font-bold px-4 py-2 relative" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p :id="`destroy_idea_${idea.id}_alert_message`"></p>
                <button @click="closeDestroyAlert(idea.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                        <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                        </path>
                    </svg>
                </button>
            </div>

            <idea 
                :ideaId="idea.id"
                :title="idea.title"
                :description="idea.description"
                :joinRequestsCounter="idea.join_requests.length"
                :joinRequests="idea.join_requests"
                :createdAt="idea.created_at"
                :updatedAt="idea.updated_at"
                :authorId="idea.author.id"
                :authorName="idea.author.name"
                :authorProfilePhoto="idea.author.profile_photo_url"
                :authorLastSeen="idea.author.last_seen"
                :origin="1"
            ></idea>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetButton from '@/Jetstream/Button.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import Idea from './IdeaCard.vue'

    export default defineComponent({
        props: {
            ideaForm: { type: Boolean },
        },

        components: {
            JetButton,
            JetNavLink,
            Idea
        },

        data() {
            return {
                newIdeaForm: this.$inertia.form({
                    method: 'POST',
                    title: '',
                    description: '',
                    errors: {}
                }),

                newIdeas: [],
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

            showStoreIdeaForm(){
                var storeIdeaForm = document.getElementById('store_idea_form')
                var openFormCard = document.getElementById('openFormCard')

                openFormCard.classList.value += " transform translate-x-full transition duration-300"

                setTimeout(() => {
                    openFormCard.classList.value = "hidden"
                    storeIdeaForm.classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mt-4"
                }, 300);
            },

            resize(e){
                e.target.style.height = 'auto'
                e.target.style.height = `${e.target.scrollHeight}px`
            },

            closeStoreIdeaForm(){
                this.newIdeaForm.reset()

                var storeIdeaForm = document.getElementById('store_idea_form')
                var openFormCard = document.getElementById('openFormCard')

                storeIdeaForm.classList.value += " transform -translate-x-full transition duration-300"

                setTimeout(() => {
                    openFormCard.classList.value = "rounded-2xl shadow-md p-4 bg-white w-full"
                    storeIdeaForm.classList.value = "hidden"
                }, 300);
            },

            // Intention = 1
            storeIdea(){
                if(this.newIdeaForm.title.trim() != '' && this.newIdeaForm.description.trim() != ''){
                    axios.post(route('api.storeIdea'), {
                        title: this.newIdeaForm.title,
                        description: this.newIdeaForm.description,
                        showable: 0
                    }).then(response => {
                        if(!response.data.errors){
                            this.newIdeaForm.reset()

                            this.newIdeas.unshift(response.data.idea)

                            this.newIdeaForm.errors = {}
                            this.closeStoreIdeaForm()
                        } else {
                            this.newIdeaForm.errors = this.errorFormat(response.data.errors)
                        }
                    })
                } else {
                    document.getElementById('store_idea_button').classList.add('disabled')
                    this.newIdeaForm.errors = this.errorFormat([{idea: 'Sua ideia está incompleta.'}])
                }
            },

            closeErrorAlert(){
                document.getElementById('store_idea_error_alert').classList.value += ' transform -translate-y-full transition duration-300'
                
                setTimeout(() => {
                    document.getElementById('store_idea_error_alert').classList.value = 'hidden my-3 rounded-2xl shadow-lg container flex items-center bg-red-500 text-white text-sm font-bold p-2 relative'
                    this.newIdeaForm.errors = {}
                    document.getElementById('store_idea_button').removeAttribute('disabled')
                }, 150);
            },
        },
    })
</script>

<style>
    .idea_description{
        box-sizing: border-box;
    }
</style>