<template>
    <!-- Edit Post Card -->
    <div class="hidden shadow-md rounded-2xl p-4 bg-white w-full mb-4">
        <div class="flex justify-between">
            <p class="text-gray-500 text-lg font-semibold">Editar post</p>
            <button @click="closeEditIdea()" class="bg-gray-200 rounded-full p-1 text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form v-on:submit.prevent="editIdea(origin)" :id="`edit_idea_${ideaId}_form`">
            <div class="p-4 w-full">
                <div class="flex items-center justify-between mb-4">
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
                <p class="font-semibold text-sm text-gray-500 mb-2 ml-2">Clique no texto que deseja editar ;)</p>
                <div class="flex items-center space-x-12">
                    <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-4">
                        <div class="w-full flex items-center">
                            <input type="text" class="w-11/12 font-semibold text-lg p-0 bg-transparent border-transparent 
                            focus:border-transparent focus:ring-0"
                            placeholder="Dê um nome para a sua Ideia" v-model="editIdeaForm.title" :id="`idea_${ideaId}_new_title`">
                            <div v-if="!editIdeaForm.isPrivate">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div v-else>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                        </div>
                        <textarea 
                            class="new_idea_description w-full h-auto resize-none font-semibold text-sm outline-none text-gray-600 mt-1 p-0 bg-transparent border-transparent 
                            focus:border-transparent focus:ring-0 overflow-y-hidden" 
                            v-model="editIdeaForm.description" 
                            :id="`idea_${ideaId}_new_description`"
                            @input="resize($event)"
                            name="new_description">
                        </textarea>
                    </div>
                </div>

                <div class="w-full flex items-center justify-between px-2 mt-4">
                    <p class="my-auto font-semibold text-gray-600">Pública ou privada?</p>
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" 
                        :class="
                            editIdeaForm.isPrivate ? 
                                'text-gray-500 scale-75 transition duration-300' 
                            : 
                                'text-indigo-500'" 
                            class="h-6 w-6 text-base mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <section>
                            <div class="flex items-center bg-indigo-200 w-8 h-3 rounded-full" :id="`idea_${ideaId}_showable_switch`">
                                <div 
                                :class="
                                    editIdeaForm.isPrivate ? 
                                        'float-right transform translate-x-full transition duration-300' 
                                    : 
                                        'float-left transform -translate-x transition duration-300'" 
                                class="w-4 border-2 border-indigo-500 h-4 bg-indigo-500 rounded-full" :data-showable="editIdeaForm.isPrivate" @click="switchShowable()"></div>
                            </div>
                        </section>
                        <svg xmlns="http://www.w3.org/2000/svg" 
                        :class="
                            editIdeaForm.isPrivate ? 
                                'text-indigo-500' 
                            : 
                                'text-gray-500 scale-75 transition duration-300'" class="h-6 w-6 text-base mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                </div>
                
                <jet-input-error :message="errorFormat(editIdeaForm.errors)" class="px-2 mb-2 font-semibold" />
                
                <!-- Join Requests -->
                <div class="w-full mt-2 flex inline-flex">
                    <div class="w-full mt-4 mb-2 flex inline-flex">
                        <div class="flex inline-flex items-center mx-2">
                            <span class="flex items-center text-sm text-gray-600">Pessoas interessadas:</span>
                            <span class="h-3 w-3 ml-1 flex items-center text-sm text-gray-600" v-if="joinRequestsCounter && joinRequestsCounter > 0">{{ joinRequestsCounter }}</span>
                            <span class="h-3 w-3 ml-1 flex items-center text-sm text-gray-600" v-else>0</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end">
                <jet-button type="submit" :id="`edit_idea_${ideaId}_submit_button`" disabled>
                    Salvar
                </jet-button>
            </div>
        </form>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import moment from 'moment'
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import { Inertia } from '@inertiajs/inertia'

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
                editIdeaForm: this.$inertia.form({
                    method: '_PUT',
                    title: this.title,
                    description: this.description,
                    isPrivate: this.isIdeaPrivate == true ? true : false,
                    errors: null
                }),

                editIdeaActionResponse: {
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

            resize(e){
                e.target.style.height = 'auto'
                e.target.style.height = `${e.target.scrollHeight}px`
            },

            switchShowable(){
                return this.editIdeaForm.isPrivate = !this.editIdeaForm.isPrivate
            },

            /**
             * @param ideaFrom - Post is coming from what intention's feed? 1 or 3? 
             * Because it is displaying the same posts for both Intentions 1 and 3 (looking for projects and looking for projetcs and other users) in the same template, 
            the edit action is sending axios request for both posts
            */
            editIdea(ideaFrom){
                if(ideaFrom === this.$page.props.user.intention){
                    if(this.editIdeaForm.title == this.postTitle && this.editIdeaForm.description == this.postDescription){
                        return this.closeEditIdea()
                    }

                    if(this.editIdeaForm.title.trim() != '' && this.editIdeaForm.description.trim() != ''){
                        axios.put(route('api.updateIdea', this.ideaId), {
                            title: this.editIdeaForm.title,
                            description: this.editIdeaForm.description,
                            isPrivate: this.editIdeaForm.isPrivate,
                        }).then(response => {
                            if(!response.data.errors){
                                // Change the title and the description from the original post to the new ones
                                document.getElementById(`idea_${this.ideaId}_title`).textContent = this.editIdeaForm.title
                                document.getElementById(`idea_${this.ideaId}_description`).textContent = this.editIdeaForm.description

                                // Show the success alert
                                if(document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.contains('bg-red-500')){
                                    document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.replace('bg-red-500', 'bg-green-400')
                                } else if(!document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.contains('bg-green-400')) {
                                    document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.add('bg-green-400')
                                }
                                
                                document.getElementById(`edit_idea_${this.ideaId}_alert_message`).textContent = response.data.message
                                
                                if(document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.contains('hidden')){
                                    document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.remove('hidden')
                                }

                                this.editIdeaForm.errors = null
                                this.closeEditIdea()

                                if(this.editIdeaForm.isPrivate != this.isIdeaPrivate){
                                    setTimeout(() => {
                                        document.getElementById(`idea_${this.ideaId}_card`).classList.value += ' transform opacity-0 duration-1000'

                                        setTimeout(() => {
                                            if(route().current() == 'my-ideas'){
                                                if(this.editIdeaForm.isPrivate){
                                                    return Inertia.get(route( route().current(), {'show-private-ideas': true} ))
                                                }

                                                this.editIdeaForm.reset()
                                                return Inertia.get(route( route().current() ))
                                            } else {
                                                if(this.editIdeaForm.isPrivate){
                                                    document.getElementById(`idea_${this.ideaId}_card`).remove()
                                                }
                                            }
                                        }, 1050)
                                    }, 700)
                                }

                            } else {
                                // Show the error alert
                                if(document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.contains('bg-green-400')){
                                    document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.replace('bg-green-400', 'bg-red-500')
                                } else if(!document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.contains('bg-red-500')) {
                                    document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.add('bg-red-500')
                                }

                                document.getElementById(`edit_idea_${this.ideaId}_alert_message`).textContent = response.data.errors
                                
                                if(document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.contains('hidden')){
                                    document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.remove('hidden')
                                }
                            }
                        })
                    } else {
                        // Show the error alert
                        if(document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.contains('bg-green-400')){
                            document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.replace('bg-green-400', 'bg-red-500')
                        } else if(!document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.contains('bg-red-500')) {
                            document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.add('bg-red-500')
                        }

                        document.getElementById(`edit_idea_${this.ideaId}_alert_message`).textContent = 'Seu post está incompleto...'
                        
                        if(document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.contains('hidden')){
                            document.getElementById(`edit_idea_${this.ideaId}_alert`).classList.remove('hidden')
                        }
                    }
                }

                return
            },

            closeEditIdea(){                
                document.getElementById(`edit_idea_${this.ideaId}_card`).classList.value += " transform -translate-x-full transition duration-300"

                setTimeout(() => {
                    document.getElementById(`edit_idea_${this.ideaId}_card`).classList.value += " hidden"
                    document.getElementById(`idea_${this.ideaId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mb-4"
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

        mounted(){
            var old_title = this.editIdeaForm.title
            var old_description = this.editIdeaForm.description
            var old_showable_status = Boolean(this.editIdeaForm.isPrivate)

            var submit_button = document.getElementById(`edit_idea_${this.ideaId}_submit_button`)

            document.getElementById(`idea_${this.ideaId}_showable_switch`).addEventListener("click", function() {
                submit_button.removeAttribute('disabled')

                if(this.children[0].getAttribute('data-showable') === `${old_showable_status}`){
                    submit_button.setAttribute('disabled', true)
                }
            })


            document.getElementById(`edit_idea_${this.ideaId}_form`).addEventListener("input", function() {
                this.querySelector('button').removeAttribute('disabled')
                
                if(this.querySelector('input').value == old_title && this.querySelector('textarea').value == old_description){
                    this.querySelector('button').setAttribute('disabled', true)
                }
            }, false)
        }
    })
</script>

<style>
    .new_idea_description{
        box-sizing: border-box;
    }

    .idea_description{
        box-sizing: border-box;
    }
</style>