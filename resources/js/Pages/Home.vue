<template>
    <app-layout title="Home">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 mt-20 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <div class="grid grid-cols-1 mx-2">
                                    <div class="w-full flex flex-row justify-between items-center">
                                        <p class="px-2 flex font-semibold text-md text-gray-500"> 
                                            <span v-if="$page.props.user.intention == 1" class="font-semibold ml-1">Ideias de Projeto</span>
                                            <span v-else-if="$page.props.user.intention == 2" class="font-semibold ml-1">Pessoas para o seu projeto</span>
                                            <span v-else-if="$page.props.user.intention == 3" class="font-semibold ml-1">Ideias e Pessoas</span>
                                        </p>
                                        <button @click="showEditIntentionForm" class="flex items-center bg-white rounded-2xl shadow-md p-2" id="showEditIntentionCard">Trocar</button>
                                    </div>

                                    <div class="hidden" id="editIntentionFormCard">
                                        <div class="flex items-center justify-between px-2 pt-2">
                                            <div class="flex items-center">
                                                <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                <div class="flex flex-col">
                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                        Time Suitless
                                                    </span>
                                                    <span class="text-gray-500 text-sm ml-2">
                                                        Assistente virtual
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="w-full p-2">
                                            <p class="text-lg mt-2 ml-2 font-semibold">
                                                Olá, {{ $page.props.user.name.split(" ")[0] }}!
                                            </p>
                                            <div class="text-gray-500">
                                                <div class="mt-2 p-2">
                                                    <p class="mb-2">O que procura aqui na Suitless?</p>
                                                    <select name="user_intention" id="user_intention" v-model="editIntentionForm.user_intention" class="w-full border-transparent focus:border-transparent focus:ring-0 rounded-2xl bg-gray-200">
                                                        <option value="1">Ideias de projetos</option>
                                                        <option value="2">Pessoas para o meu projeto</option>
                                                        <option value="3">Os dois</option>
                                                    </select>

                                                    <div class="mt-2">
                                                        <jet-input-error class="text-red-400 font-semibold text-sm" :message="errorFormat(editIntentionForm.user_intention.error)" />
                                                    </div>
                                                    
                                                    <div class="flex items-center justify-end mt-4">
                                                        <jet-button @click="updateIntention" class="shadow-md" :class="{ 'opacity-25': editIntentionForm.processing }" :disabled="editIntentionForm.processing">
                                                            Editar
                                                        </jet-button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div v-if="$page.props.user.intention == 1">
                                        <new-idea-form></new-idea-form>

                                        <div v-if="recordsLoaded.data.length > 0">
                                            <div v-for="idea in recordsLoaded.data" :key="idea.id" class="mt-4">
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
                                            <div v-if="recordsLoaded.next_page_url != null">
                                                <button @click="loadMoreRecords(1)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                            </div>
                                        </div>
                                        <div v-else>
                                            <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                <p class="text-base ml-2 font-semibold">
                                                    Parece que ninguém teve coragem de expor uma ideia...
                                                </p>
                                                <div class="text-gray-500">
                                                    <div class="mt-2 p-2">
                                                        <p class="mb-2">Sabe, {{ $page.props.user.name.split(" ")[0] }}... tem momentos na vida em que temos que dar um passo sozinho, para então, outras pessoas se sentirem motivadas e te seguirem.</p>
                                                    </div>
                                                    <div class="p-2">
                                                        <p class="mb-2">Poste uma ideia que você tenha! Não precisa ser uma que mude o mundo, pode ser uma pequena, mas poste. Talvez alguém com uma ideia brilhante esteja sem coragem, com medo de receber críticas, mas acabe postando por você ter "puxado a fila". ;)</p>
                                                    </div>
                                                    <div class="p-3 bg-gray-200 rounded-2xl w-full">
                                                        <p>
                                                            Você pode postar a sua ideia tanto pelo do campo ali em cima, quanto pela página: 
                                                            <jet-nav-link :href="route('my-ideas')" class="text-base font-semibold underline">
                                                                Minhas Ideias.
                                                            </jet-nav-link>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div v-else-if="$page.props.user.intention == 2">
                                        <div v-for="user in recordsLoaded.data" :key="user.id" class="mt-4">
                                            <user-card
                                                :userId="user.id"
                                                :userName="user.name"
                                                :userProfilePhoto="user.profile_photo_url"
                                                :userBio="user.bio"
                                                :userRole="user.role"
                                                :userIntention="user.intention"
                                                :lastSeen="user.last_seen"
                                                :userOccupationAreas="user.occupation_areas"
                                                :userExperiences="user.experiences"
                                                :userGraduations="user.graduations"
                                            ></user-card>
                                        </div>
                                        <div v-if="recordsLoaded.next_page_url != null">
                                            <button @click="loadMoreRecords(2)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                        </div>
                                    </div>

                                    <div v-else>
                                        <new-idea-form></new-idea-form>

                                        <!-- Records -->
                                        <div v-for="record in recordsLoaded.data" :key="record.id" class="mt-4">
                                            <!-- User's Card -->
                                            <!-- (Ideas doesn't have a name) -->
                                            <div v-if="record.name">
                                                <user-card
                                                    :userId="record.id"
                                                    :userName="record.name"
                                                    :userProfilePhoto="record.profile_photo_url"
                                                    :userBio="record.bio"
                                                    :userRole="record.role"
                                                    :userIntention="record.intention"
                                                    :lastSeen="record.last_seen"
                                                    :userOccupationAreas="record.occupation_areas"
                                                    :userExperiences="record.experiences"
                                                    :userGraduations="record.graduations">
                                                </user-card>
                                            </div>

                                            <!-- Idea's Card -->
                                            <div v-else>
                                                <!-- Alert "Destroy Idea" -->
                                                <div :id="`destroy_idea_${record.id}_alert`" class="hidden mb-4 rounded-2xl container flex items-center text-white text-sm font-bold px-4 py-2 relative" role="alert">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <p :id="`destroy_idea_${record.id}_alert_message`"></p>
                                                    <button @click="closeDestroyAlert(record.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                            <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </div>

                                                <idea 
                                                    :ideaId="record.id"
                                                    :title="record.title"
                                                    :description="record.description"
                                                    :joinRequestsCounter="record.join_requests.length"
                                                    :joinRequests="record.join_requests"
                                                    :createdAt="record.created_at"
                                                    :updatedAt="record.updated_at"
                                                    :authorId="record.author.id"
                                                    :authorName="record.author.name"
                                                    :authorProfilePhoto="record.author.profile_photo_url"
                                                    :authorLastSeen="record.author.last_seen"
                                                    :origin="3"
                                                ></idea>
                                            </div>
                                        </div>
                                        <div v-if="recordsLoaded.next_page_url != null">
                                            <button @click="loadMoreRecords(3)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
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
    import NewIdeaForm from '../Components/NewIdeaForm.vue'
    import Idea from '../Components/IdeaCard.vue'
    import UserCard from '../Components/UserCard.vue'
    import SearchForm from '../Components/SearchForm.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetButton,
            JetInputError,
            JetNavLink,
            JetDropdown,
            JetSecondaryButton,
            NewIdeaForm,
            Idea,
            UserCard,
            SearchForm
        },

        props: {
            records: Object,
        },

        data() {
            return {
                recordsLoaded: this.records,

                editIntentionForm: this.$inertia.form({
                    method: '_PUT',
                    user_intention: this.$page.props.user.intention,
                }),

                ideaForm: this.$inertia.form({
                    method: '_POST',
                    idea_title: '',
                    idea_description: '',
                    errors: '',
                }),
            }
        },

        methods: {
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

            showEditIntentionForm(){
                if(document.getElementById('editIntentionFormCard').classList.value == "hidden"){
                    document.getElementById('editIntentionFormCard').classList.value = "shadow-md rounded-2xl mt-4 p-2 bg-white dark:bg-gray-700"
                    document.getElementById('showEditIntentionCard').textContent = "Fechar"
                } else {
                    document.getElementById('editIntentionFormCard').classList.value = "hidden"
                    document.getElementById('showEditIntentionCard').textContent = "Trocar"
                }
            },

            updateIntention(){
                axios.put(route('api.update-intention', this.$page.props.user.id), {
                    user_intention: this.editIntentionForm.user_intention
                }).then(response => {
                    if(!response.data.errors){
                        this.editIntentionForm.reset()
                        document.getElementById('editIntentionFormCard').classList.value = "hidden" 

                        Inertia.get(route('home'))
                    } else {
                        this.editIntentionForm.error = response.data.error
                    }
                })
            },

            closeDestroyAlert(iedaId){
                document.getElementById(`destroy_idea_${iedaId}_alert`).classList.value += 'transform -translate-y-full transition duration-300'
                
                setTimeout(() => {
                    document.getElementById(`destroy_idea_${iedaId}_alert`).classList.value = 'hidden mb-2 rounded-2xl container flex items-center text-white text-sm font-bold p-2 relative'
                    document.getElementById(`destroy_idea_${iedaId}_alert_message`).textContent = null
                }, 300);
            },

            // Records Section
            loadMoreRecords(dataType){
                axios.get(this.recordsLoaded.next_page_url).then(response => {
                    // dataType = 1 OR 2: Type of records - not merged
                    // dataType = 3: Type of records - Data merged (1 + 2)
                    if(dataType === 3){
                        var records = []
                        var obj = response.data.data

                        Object.keys(obj).forEach(function(key) {
                            records.push(obj[key])
                        });

                        this.recordsLoaded = {
                            ...response.data,
                            data: [...this.recordsLoaded.data, ...records]
                        }
                    } else {
                        this.recordsLoaded = {
                            ...response.data,
                            data: [...this.recordsLoaded.data, ...response.data.data]
                        }
                    }
                })
            },
        },
    })
</script>
