<template>
    <!-- Destroy Idea Card -->
    <div :id="`destroy_idea_${ideaId}_card`" class="hidden shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
        <div class="flex justify-between">
            <p class="text-gray-500 text-lg font-semibold">Apagar ideia</p>
            <button @click="closeDestroyIdeaCard()" class="bg-gray-200 rounded-full p-1 text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-4 w-full">
            <!-- Idea Header -->
            <div class="flex items-center justify-between my-4">
                <div class="flex items-center">
                    <img :src="authorProfilePhoto" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                    <span v-if="isUserOnline()" class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                    <div class="flex flex-col">
                        <span class="font-bold text-md text-black dark:text-white ml-2">
                            {{ authorName }}
                        </span>
                        <span v-if="createdAt == updatedAt" :id="`idea_${ideaId}_date`" class="text-sm text-gray-500 dark:text-white ml-3">
                            {{ formatDate(new Date().getTime(), new Date(createdAt).getTime()) }}
                        </span>
                        <span v-else :id="`idea_${ideaId}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                            {{ formatDate(new Date().getTime(), new Date(createdAt).getTime()) }} (Editado)
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Idea body -->
            <div class="flex items-center justify-between space-x-12">
                <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-2">
                    <div class="flex inline-flex items-center">
                        <p class="font-bold text-lg ml-2" v-if="title" :id="`idea_${ideaId}_title`">{{ title }}</p>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <p class="text-sm ml-2" style="word-wrap: break-word;" v-if="description" :id="`idea_${ideaId}_description`">{{ description }}</p>
                </div>
            </div>

            <!-- Join Requests -->
            <div class="w-full mt-4 mb-2 flex inline-flex">
                <div class="flex inline-flex items-center mx-2">
                    <span class="flex items-center text-sm text-gray-600">Pessoas interessadas:</span>
                    <span class="h-3 w-3 ml-1 flex items-center text-sm text-gray-600" v-if="joinRequestsCounter && joinRequestsCounter > 0">{{ joinRequestsCounter }}</span>
                    <span class="h-3 w-3 ml-1 flex items-center text-sm text-gray-600" v-else>0</span>
                </div>
            </div>
        </div>
        
        <div class="flex items-center justify-end mt-4">
            <jet-button @click="destroyIdea(origin)" class="ml-4 shadow-md" onclick="disabled">
                Apagar
            </jet-button>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import moment from 'moment'
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetButton from '@/Jetstream/Button.vue'

    export default defineComponent({
        components: {
            JetInputError,
            JetButton
        },

        props: {
            ideaId: { type: Number },
            title: { type: String },
            description: { type: String },
            joinRequestsCounter: { type: Number },
            authorName: { type: String },
            authorProfilePhoto: { type: String },
            authorLastSeen: { type: String },
            createdAt: { type: String },
            updatedAt: { type: String },
            origin: { type: Number },
            isIdeaPrivate: { type: Boolean }
        },

        data(){
            return {
                destroyIdeaActionResponse: {
                    message: '',
                    color: ''
                },
            }
        },

        methods: {
            formatDate: function(current, previous){
                moment.locale('pt-br');

                moment(current, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                moment(previous, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");

                var msPerMinute = 60 * 1000 
                var msPerHour = msPerMinute * 60
                var msPerDay = msPerHour * 24
                var msPerMonth = msPerDay * 30
                var msPerYear = msPerDay * 365
                var elapsed = current - previous
                
                if(elapsed < msPerMinute){
                    if(Math.round(elapsed/1000) > 1){
                        return Math.round(elapsed/1000) + ' segundos atrás'
                    } else {
                        return 'Agora há pouco'
                    }
                } else if(elapsed < msPerHour){
                    if(Math.round(elapsed/msPerMinute) > 1){
                        return Math.round(elapsed/msPerMinute) + ' minutos atrás'
                    } else {
                        return Math.round(elapsed/msPerMinute) + ' minuto atrás'
                    }
                } else if(elapsed < msPerDay){
                    if(Math.round(elapsed/msPerHour) > 1){
                        return Math.round(elapsed/msPerHour) + ' horas atrás'
                    } else {
                        return Math.round(elapsed/msPerHour) + ' hora atrás'
                    }
                } else if(elapsed < msPerMonth){
                    if(Math.round(elapsed/msPerDay) > 1){
                        return Math.round(elapsed/msPerDay) + ' dias atrás'
                    } else {
                        return Math.round(elapsed/msPerDay) + ' dia atrás'
                    }
                } else if(elapsed < msPerYear){
                    if(Math.round(elapsed/msPerMonth) > 1){
                        return Math.round(elapsed/msPerMonth) + ' meses atrás'
                    } else {
                        return Math.round(elapsed/msPerMonth) + ' mês atrás'
                    }
                } else {
                    if(Math.round(elapsed/msPerYear) > 1){
                        return Math.round(elapsed/msPerYear) + ' anos atrás'
                    } else {
                        return Math.round(elapsed/msPerYear) + ' ano atrás'
                    }
                }
            },

            isUserOnline(){
                var now = new Date().getTime()
                var last_seen = new Date(this.authorLastSeen).getTime()

                return now - last_seen <= (7 * 60) * 1000  ? true : false
            },

            /**
             * @param origin - Idea is coming from what intention's feed? 1 or 3? 
             * Because it is displaying the same ideas for both Intentions 1 and 3 (looking for projects and looking for projetcs and other users) in the same template, 
            the edit action is sending axios request for both ideas
            */
            destroyIdea(origin){
                var idea_card_root = document.getElementById(`idea_${this.ideaId}_card_root`)
                var idea_card = document.getElementById(`idea_${this.ideaId}_card`)
                var destroy_idea_alert = document.getElementById(`destroy_idea_${this.ideaId}_alert`)
                var destroy_idea_alert_message = document.getElementById(`destroy_idea_${this.ideaId}_alert_message`)

                if(origin === this.$page.props.user.intention){
                    axios.delete(route('api.destroyIdea', this.ideaId)).then(response => {
                        if(!response.data.errors){
                            this.closeDestroyIdeaCard()

                            // Show the success alert
                            if(destroy_idea_alert.classList.contains('bg-red-500')){
                                destroy_idea_alert.classList.replace('bg-red-500', 'bg-green-400')
                            } else if(!destroy_idea_alert.classList.contains('bg-green-400')) {
                                destroy_idea_alert.classList.add('bg-green-400')
                            }
                            
                            destroy_idea_alert_message.textContent = response.data.message
                            
                            if(destroy_idea_alert.classList.contains('hidden')){
                                destroy_idea_alert.classList.remove('hidden')
                            }

                            setTimeout(() => {
                                idea_card.classList.add('transform', 'opacity-0', 'duration-1000')

                                setTimeout(() => {
                                    idea_card_root.remove()
                                }, 1001)
                            }, 500)
                        } else {
                            this.destroyIdeaActionResponse.message = response.data.errors
                            this.destroyIdeaActionResponse.color = 'bg-red-500'

                            this.closeDestroyIdeaCard(ideaId)
                        }
                    })
                }

                return
            }, 

            closeDestroyIdeaCard() {
                var idea_card = document.getElementById(`idea_${this.ideaId}_card`)
                var destroy_idea_card = document.getElementById(`destroy_idea_${this.ideaId}_card`)
                destroy_idea_card.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')
                
                setTimeout(() => {
                    destroy_idea_card.classList.add('hidden')
                    destroy_idea_card.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')

                    idea_card.classList.remove('hidden')
                }, 300);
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
