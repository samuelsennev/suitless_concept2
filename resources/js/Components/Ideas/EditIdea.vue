<template>
    <!-- Edited Idea Alert -->
    <idea-alert :idea_id="idea.id" :alert="edit_alert"></idea-alert>

    <!-- Edit Idea Card -->
    <div :id="`edit_idea_${idea.id}_card`" class="hidden shadow-md rounded-2xl p-4 bg-white w-full mb-4">
        <!-- Header -->
        <div class="flex justify-between">
            <p class="text-gray-500 text-lg font-semibold">Editar ideia</p>
            <button @click="closeEditIdea()" class="bg-gray-200 rounded-full p-1 text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Body -->
        <form v-on:submit.prevent="editIdea()" :id="`edit_idea_${idea.id}_form`">
            <!-- Idea's Cloned Card -->
            <div class="p-4 w-full">

                <!-- Idea's Cloned Header -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <img :src="idea.author.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                        <span v-if="isUserOnline()" class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
                        <div class="flex flex-col">
                            <span class="font-bold text-md text-black dark:text-white ml-2">
                                {{ idea.author.name }}
                            </span>
                            <span v-if="idea.created_at == idea.updated_at" :id="`idea_${idea.id}_date`" class="text-sm text-gray-500 dark:text-white ml-3">
                                {{ formatDate(new Date().getTime(), new Date(idea.created_at).getTime()) }}
                            </span>
                            <span v-else :id="`idea_${idea.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                {{ formatDate(new Date().getTime(), new Date(idea.created_at).getTime()) }} (Editado)
                            </span>
                        </div>
                    </div>
                </div>

                <p class="font-semibold text-sm text-gray-500 mb-2 ml-2">Clique no texto que deseja editar ;)</p>
                
                <!-- Idea's Cloned Body -->
                <div class="flex items-center space-x-12">
                    <div class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2 px-4">
                        <div class="w-full flex items-center">
                            <input type="text" class="w-11/12 font-semibold text-lg p-0 bg-transparent border-transparent
                            focus:border-transparent focus:ring-0"
                            placeholder="Dê um nome para a sua Ideia" v-model="editIdeaForm.title" :id="`idea_${idea.id}_new_title`">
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
                            class="new_idea_description w-full resize-none font-semibold text-sm outline-none text-gray-600 mt-1 p-0 bg-transparent border-transparent
                            focus:border-transparent focus:ring-0 overflow-y-hidden"
                            v-model="editIdeaForm.description"
                            @input="resize($event)"
                            :id="`idea_${idea.id}_new_description`"
                            maxlength="200"
                            name="new_description">
                        </textarea>
                        <p class="description_counter w-full text-right font-semibold text-gray-500 text-sm">{{ editIdeaForm.description.length }}/200</p>
                    </div>
                </div>

                <!-- Idea's Shoable Switcher -->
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
                            <div class="flex items-center bg-indigo-200 w-8 h-3 rounded-full" :id="`idea_${idea.id}_showable_switch`">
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

                <!-- Idea's Join Requests Cloned Section -->
                <div class="w-full mt-2 flex inline-flex">
                    <div class="w-full mt-4 mb-2 flex inline-flex">
                        <div class="flex inline-flex items-center mx-2">
                            <span class="flex items-center text-sm text-gray-600">Pessoas interessadas:</span>
                            <span class="h-3 w-3 ml-1 flex items-center text-sm text-gray-600">{{ idea.join_requests.length > 0 ? idea.join_requests.length : 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end">
                <jet-button type="submit" :id="`edit_idea_${idea.id}_submit_button`" disabled>
                    Salvar
                </jet-button>
            </div>
        </form>
    </div>
</template>

<script>
    import { defineComponent, inject } from 'vue'
    import moment from 'moment'
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import IdeaAlert from '@/Components/Alerts/IdeaAlert.vue'
    import { App } from '@inertiajs/inertia-vue3'

    export default defineComponent({
        components: {
            JetInputError,
            JetButton,
            IdeaAlert,
        },

        props: {
            idea: { type: Object },
        },

        data(){
            return {
                editIdeaForm: this.$inertia.form({
                    method: '_PUT',
                    title: this.idea.title,
                    description: this.idea.description,
                    isPrivate: this.idea.showable == true ? 1 : 0,
                    errors: null
                }),

                edit_alert: {
                    message: null,
                    type: null,
                    show: false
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
                var last_seen = new Date(this.idea.author.last_seen).getTime()

                return now - last_seen <= (7 * 60) * 1000  ? true : false
            },

            resize(e){
                e.target.style.height = 'auto'
                e.target.style.height = `${e.target.scrollHeight}px`
            },

            switchShowable(){
                return this.editIdeaForm.isPrivate = !this.editIdeaForm.isPrivate
            },

            editIdea(){
                if(this.editIdeaForm.isPrivate == this.idea.showable && (this.editIdeaForm.title == this.idea.title && this.editIdeaForm.description == this.idea.description)){
                    // Close EditCard if nothing changed
                    return this.closeEditIdea()
                }

                if(this.editIdeaForm.title.trim() != '' && this.editIdeaForm.description.trim() != ''){

                    axios.put(route('api.updateIdea', this.idea.id), {
                        title: this.editIdeaForm.title,
                        description: this.editIdeaForm.description,
                        isPrivate: this.editIdeaForm.isPrivate,

                    }).then(response => {
                        if(!response.data.errors){
                            this.closeEditIdea()

                            // If idea's showable status changed
                            if(this.editIdeaForm.isPrivate != this.idea.showable){
                                var idea_card = document.getElementById(`idea_${this.idea.id}_card`) 
                                idea_card.classList.add('transform', 'opacity-0', 'duration-500')
                                
                                return setTimeout(() => {
                                    idea_card.classList.add('hidden')
                                    idea_card.classList.remove('transform', 'opacity-0', 'duration-500')

                                    // if the idea is now public, remove it from private's list and insert it into public's
                                    if(response.data.idea.showable == 0){
                                        console.log(this.public_ideas)
                                        return setTimeout(() => {this.show_ideas('my-public-ideas')}, 10)
                                    }

                                    // // if the idea is now private, remove it from public's list and insert it into private's
                                    // let idea = Object.values(this.public_ideas.data).find(idea => idea.id == response.data.idea.id)
                                    // let index = this.public_ideas.data.indexOf(idea)

                                    // if(index > -1){
                                    //     this.public_ideas.data.splice(index, 1)
                                        
                                    //     this.private_ideas.data.unshift(response.data.idea)
                                    //     return setTimeout(() => {this.show_ideas('my-private-ideas')}, 10)
                                    // }
                                }, 500)
                            }

                            // Change the title and the description from the original idea to the new ones
                            document.getElementById(`idea_${this.idea.id}_title_tag`).textContent = this.editIdeaForm.title
                            document.getElementById(`idea_${this.idea.id}_description_tag`).textContent = this.editIdeaForm.description

                            // Show the success alert
                            this.edit_alert.message = response.data.message
                            this.edit_alert.type = 'success'
                            this.edit_alert.show = true

                            this.editIdeaForm.errors = null
                        } else {
                            // Show the error alert
                            this.edit_alert.message = this.errorFormat(response.data.errors)
                            this.edit_alert.type = 'error'
                            this.edit_alert.show = true
                        }
                    })

                    return
                }

                // Show the error alert
                this.edit_alert.message = 'Sua ideia está incompleta...'
                this.edit_alert.type = 'error'
                this.edit_alert.show = true

                return this.edit_alert
            },

            closeEditIdea(){
                var idea_card = document.getElementById(`idea_${this.idea.id}_card`)
                var edit_idea_card = document.getElementById(`edit_idea_${this.idea.id}_card`)

                edit_idea_card.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    edit_idea_card.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                    edit_idea_card.classList.add('hidden')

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

        mounted(){
            var old_title = this.editIdeaForm.title
            var old_description = this.editIdeaForm.description
            var old_showable_status = Boolean(this.editIdeaForm.isPrivate)

            var submit_button = document.getElementById(`edit_idea_${this.idea.id}_submit_button`)

            document.getElementById(`idea_${this.idea.id}_showable_switch`).addEventListener("click", function() {
                submit_button.removeAttribute('disabled')

                if(this.children[0].getAttribute('data-showable') === `${old_showable_status}`){
                    submit_button.setAttribute('disabled', true)
                }
            })

            document.getElementById(`edit_idea_${this.idea.id}_form`).addEventListener("input", function() {
                var counter = this.querySelector('textarea').value.length
                
                var description_counter = this.getElementsByClassName('description_counter')[0]
                description_counter.textContent = counter + '/200'

                if(counter > 200){
                    description_counter.classList.replace('text-gray-500', 'text-red-500')
                } else {
                    if(description_counter.classList.contains('text-red-500')){
                        description_counter.classList.replace('text-red-500', 'text-gray-500')
                    }
                }

                this.querySelector('button').removeAttribute('disabled')

                if(this.querySelector('input').value == old_title && this.querySelector('textarea').value == old_description){
                    this.querySelector('button').setAttribute('disabled', true)
                }
            }, false)
        }
    })
</script>

<style>
.new_idea_description {
    box-sizing: border-box;
    min-height: 6em;
}
</style>
