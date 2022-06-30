<template>
    <!-- Search Form -->
    <div class="w-full bg-white rounded-2xl shadow-md my-3">
        <form v-on:submit.prevent="search()" class="p-2 text-md">
            <p v-if="searchForm.errors" class="my-auto text-center text-sm font-semibold rounded-full text-red-600"> {{ errorFormat(searchForm.errors) }} </p>
            <div class="mt-2 w-full inline-flex rounded-full mr-2">
                <div class="bg-gray-200 rounded-l-full">
                    <div class="py-2 px-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="#6b7280">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
                <div class="w-full rounded-r-full bg-gray-200 flex items-center">
                    <input 
                        class="w-10/12 border-transparent focus:border-transparent focus:ring-0 bg-gray-200" 
                        v-model="searchForm.search_content" 
                        type="text" name="search_partner" 
                        id="search_partner" 
                        placeholder="Sua Pesquisa">
                    <button type="submit" class="w-2/12 h-full rounded-r-full  hover:cursor-pointer">
                        <svg class="stroke-gray-500 w-6 h-6 float-right mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Section -->
    <div id="resultsFound">
        <div v-if="Object.entries(searchResults).length === 0">
            <div v-if="lastSearch" class="mb-3 mx-2">
                <p class="w-full text-gray-600 text-base">Última pesquisa: "{{ lastSearch }}"</p>
            </div>
            <suitless-message-card :message="'Pesquise por áreas de atuação, nome de alguém, ideias, qualquer coisa! :)'"></suitless-message-card>
        </div>
        <div v-else>
            <div v-if="searchUserResponse.message" class="w-full flex items-center justify-between mb-3">
                <p class="max-w-md flex items-center font-semibold text-md text-gray-500">
                    {{ searchUserResponse.message }}
                </p> 
                <button class="p-3 rounded-2xl shadow-md bg-white font-semibold text-base text-red-500" @click="resetSearch()">Limpar pesquisa</button>
            </div>

            <div v-if="content_type == 1 || content_type == 3">
                <p class="w-full text-center font-semibold text-md text-gray-500 mb-1">Pessoas encontradas</p>
                <div v-if="searchResults.users.data.length > 0">
                    <div v-if="isInChatRoom">
                        <div v-for="user in searchResults.users.data" :key="user.id" class="mb-2 bg-white p-3 rounded-2xl shadow-md">
                            <div class="w-full flex items-center justify-between">
                                <div class="flex items-center">
                                    <img :src="user.profile_photo_url" :alt="user.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                    <span v-if="isUserOnline(user.last_seen)" class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                                    <div class="flex flex-col">
                                        <Link 
                                        :href="route('get-userPage', user.name.replaceAll(' ', '_') + '_' + user.id)" 
                                        class="font-bold text-base text-black dark:text-white ml-2 hover:underline">
                                            {{ user.name }}
                                        </Link>
                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                            {{ user.role }}
                                        </span>
                                    </div>
                                </div>
                                <div v-if="isRoomParticipant(user.id)" class="flex items-center">
                                    <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                        Membro
                                    </span>
                                </div>
                                <div v-else>
                                    <button @click="addUserToChatRoom($page.props.roomFound.key, user)" class="bg-indigo-500 text-white p-2 rounded-2xl shadow-md mx-2 font-bold">
                                        Adicionar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else>
                        <div v-for="user in searchResults.users.data" :key="user.id" class="mb-4">
                            <user-card
                                :userId="user.id"
                                :userName="user.name"
                                :userProfilePhoto="user.profile_photo_url"
                                :lastSeen="user.last_seen"
                                :userBio="user.bio"
                                :userRole="user.role"
                                :userIntention="user.intention"
                                :userOccupationAreas="user.occupation_areas"
                                :userExperiences="user.experiences"
                                :userGraduations="user.graduations">
                            </user-card>
                        </div>
                    </div>
                    <div v-if="searchResults.users.next_page_url != null">
                        <button @click="loadMoreRecords(1)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                    </div>
                </div>
                <div v-else class="mb-4">
                    <suitless-message-card :message="'Nenhuma pessoa encontrada... :('"></suitless-message-card>
                </div>
            </div>

            <div v-if="content_type == 2 || content_type == 3">
                <p class="w-full text-center font-semibold text-md text-gray-500 mt-3 mb-1">Ideias encontradas</p>
                <div v-if="searchResults.ideas.data.length > 0">
                    <div  v-for="idea in searchResults.ideas.data" :key="idea.id" class="mb-4">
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
                        ></idea>
                    </div>

                    <div v-if="searchResults.ideas.next_page_url != null">
                        <button @click="loadMoreRecords(2)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                    </div>
                </div>
                <div v-else>
                    <suitless-message-card :message="'Nenhuma ideia encontrada... :('"></suitless-message-card>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import UserCard from '@/Components/UserCard.vue'
    import Idea from '@/Components/Ideas/IdeaCard.vue'
    import SuitlessMessageCard from './SuitlessMessageCard.vue'
    import { Link } from '@inertiajs/inertia-vue3'

    export default defineComponent({
        components: { 
            UserCard,
            Idea,
            SuitlessMessageCard,
            Link
        },

        props: {
            last_search: { type: String },
            content_type: { type: Number }, // [1] for only users / [2] for only ideas / [3] for both
            isInChatRoom: { type: Boolean },
            roomParticipants: { type: Object } // if the search component is in chatRoomInfo, collect room's participants
        },

        data() {
            return {
                searchForm: this.$inertia.form({
                    method: 'POST',
                    search_content: '',
                }),

                lastSearch: this.last_search,

                searchUserResponse: {
                    message: "",
                },

                searchResults: {},

                roomParticipantsLoaded: this.roomParticipants
            }
        },

        methods: {
            errorFormat: function(errors){
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },

            search(){
                if(this.searchForm.search_content.trim() != null || this.searchForm.search_content.trim() != ''){
                    this.searchForm.errors = null
                    axios.post(route('api.search'), {
                        busca: this.searchForm.search_content,
                        content_type: this.content_type
                    }).then(response => {
                        if(response.data.errors){
                            return this.searchForm.errors = response.data.errors
                        }

                        if(response.data.results.users.data.length > 0 || response.data.results.ideas.data.length > 0){
                            this.searchResults = response.data.results
                            this.searchForm.error = null

                            var search_content = this.searchForm.search_content
                            this.searchUserResponse.message = `Resultados com: "${search_content}"`

                            this.lastSearch = search_content
                            
                            this.searchForm.reset()
                            
                            return
                        } else {
                            this.searchUserResponse.message = `Não encontramos nada com: "${this.searchForm.search_content}" :(`
                            return this.searchResults = []
                        }
                    })
                } else {
                    this.searchForm.errors = 'Você precisa digitar alguma coisa...'
                }
            },

            isUserOnline(userLastSeen){
                var now = new Date().getTime()
                var last_seen = new Date(userLastSeen).getTime()

                return now - last_seen <= (7 * 60) * 1000 ? true : false
            },

            // If the search component is in chatRoomInfo or in newChatRoom
            isRoomParticipant(participantId){
                if(this.roomParticipantsLoaded && Object.values(this.roomParticipantsLoaded).find((user) => user.id == participantId)){
                    return true
                }

                return false
            },

            // If the search component is in chatRoomInfo or in newChatRoom
            addUserToChatRoom(roomKey, user){
                axios.post(route('api.chat.room.addParticipant', roomKey), {
                    user_id: user.id,
                    from: 'search-form',
                }).then(response => {
                    if(response.data.status == 'success'){
                        axios.post(route('api.storeChatNotification'), {
                            'user_from': this.$page.props.user.id,
                            'user_to': user.id,
                            'room_key': response.data.room_key,
                            'isFromAddUserMethod': true,
                            'content': `${user.name} foi adicionado(a)`
                        })

                        return this.roomParticipantsLoaded = response.data.allowed_users_updated
                    }
                })
            },

            loadMoreRecords(dataType){
                if(dataType == 1){
                    axios.post(this.searchResults.users.next_page_url, {'loadMoreUsers': true}).then(response => {
                        this.searchResults.users = {
                            ...response.data,
                            data:  [...this.searchResults.users.data, ...response.data.data]
                        }
                    })
                } else {
                    axios.post(this.searchResults.ideas.next_page_url, {'loadMoreIdeas': true}).then(response => {
                        this.searchResults.ideas = {
                            ...response.data,
                            data:  [...this.searchResults.ideas.data, ...response.data.data]
                        }
                    })
                }
            },

            resetSearch(){
                this.searchForm.reset()
                return this.searchResults = {}
            }
        }
    })
</script>