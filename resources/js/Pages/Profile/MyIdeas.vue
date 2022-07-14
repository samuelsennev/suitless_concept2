<template>
    <app-layout title="Minhas ideias">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 mt-20 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12 mx-2">

                                <new-idea-form
                                    @new-public-idea-added="requireReload('my-public-ideas')"
                                    @new-private-idea-added="requireReload('my-private-ideas')">
                                </new-idea-form>

                                <!-- Navigation Buttons -->
                                <div class="my-4 p-2 bg-white rounded-2xl shadow-md">
                                    <div class="w-full flex items-center justify-between">
                                        <button @click="showIdeas('my-public-ideas')"
                                            class="flex hover:bg-gray-200 rounded-l-2xl border-r p-2 w-full font-semibold" 
                                            id="show-my-public-ideas-button">
                                            <p class="w-full flex justify-center items-center text-center text-base text-gray-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                Públicas
                                            </p>
                                        </button>
                                        <button @click="showIdeas('my-private-ideas')"
                                            class="flex hover:bg-gray-200 p-2 w-full font-semibold"
                                            id="show-my-private-ideas-button">
                                            <p class="w-full flex justify-center items-center text-center text-base text-gray-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                </svg>
                                                Privadas
                                            </p>
                                        </button>
                                        <button @click="showIdeas('ideas-im-interested-in')"
                                            class="flex hover:bg-gray-200 rounded-r-2xl border-l p-2 w-full font-semibold"
                                            id="show-ideas-im-interested-in-button">
                                            <p class="w-full flex justify-center items-center text-center text-base text-gray-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z" />
                                                </svg>
                                                Interessante
                                            </p>
                                        </button>
                                    </div>
                                </div>

                                <!-- My Public Ideas -->
                                <div id="ideas">
                                    <div class="grid grid-cols-1" id="my-public-ideas">
                                        <p class="w-full text-center font-semibold text-md text-gray-500 mb-3">Suas Ideias <strong>Públicas</strong></p>
                                        <feed 
                                            :content="'my-public-ideas'" 
                                            :load_content="load_public_ideas" 
                                            :reload_content="reload_public_ideas"
                                            :suitless_message="'Publique uma ideia! Não precisa ser a nova internet, pode ser algo simples... o importante é compartilharmos novas ideias, afinal, são assim que as brilhantes surgem ;)'"
                                            @loaded="load_public_ideas = false"
                                            @reloaded="unrequireReload('my-public-ideas')"
                                        ></feed>
                                    </div>

                                    <!-- My Private Ideas -->
                                    <div class="grid grid-cols-1 hidden" id="my-private-ideas">
                                        <p class="w-full text-center font-semibold text-md text-gray-500 mb-3">Suas Ideias <strong>Privadas</strong></p>
                                        <feed 
                                            :content="'my-private-ideas'" 
                                            :load_content="load_private_ideas" 
                                            :reload_content="reload_private_ideas"
                                            :suitless_message="'Se estiver com receio de mostrar a sua ideia para o público, crie uma que só você terá acesso, mudando a privacidade dela quando quiser ;)'"
                                            @loaded="load_private_ideas = false"
                                            @reloaded="unrequireReload('my-private-ideas')"
                                        ></feed>
                                    </div>

                                    <!-- Ideas Im interested in -->
                                    <div class="grid grid-cols-1 hidden" id="ideas-im-interested-in">
                                        <p class="w-full text-center font-semibold text-md text-gray-500 mb-3">Ideias que te interessaram ;)</p>
                                        <feed 
                                            :content="'ideas-im-interested-in'" 
                                            :load_content="load_ideas_im_interested" 
                                            :reload_content="reload_ideas_im_interested"
                                            :suitless_message="'Nenhuma chamou a sua atenção? Impossível... você já viu todas?'"
                                            @loaded="load_ideas_im_interested = false"
                                            @reloaded="unrequireReload('ideas-im-interested-in')"
                                        ></feed>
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
    import { Link } from '@inertiajs/inertia-vue3'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton.vue'
    import JetDropdown from '@/Jetstream/Dropdown.vue'
    import moment from 'moment'
    import Idea from '@/Components/Ideas/IdeaCard.vue'
    import SuitlessMessageCard from '@/Components/SuitlessMessageCard.vue'
    import Feed from '@/Components/Lists/Feed.vue'
    import NewIdeaForm from '@/Components/Ideas/StoreIdeasForm/MyIdeas/Form.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetInputError,
            JetButton,
            Link,
            JetDropdown,
            JetSecondaryButton,
            Idea,
            SuitlessMessageCard,
            Feed,
            NewIdeaForm
        },

        data() {
            return {
                load_public_ideas: true,
                load_private_ideas: false,
                load_ideas_im_interested: false,

                reload_public_ideas: false,
                reload_private_ideas: false,
                reload_ideas_im_interested: false,

                current_idea_visible: 0, 
            }
        },

        methods: {
            errorFormat: function(errors) {
                var error = []

                for (const message in errors) {
                    error.push(Object.values(errors[message]))
                }

                return error
            },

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

            closeDestroyAlert(ideaId){
                var destroy_idea_alert = document.getElementById(`destroy_idea_${ideaId}_alert`)
                var destroy_idea_alert_message = document.getElementById(`destroy_idea_${ideaId}_alert_message`)

                destroy_idea_alert.classList.add('transform', '-translate-y-full', 'transition', 'duration-300')

                setTimeout(() => {
                    destroy_idea_alert.classList.add('hidden')
                    destroy_idea_alert_message.textContent = null
                }, 300);
            },

            /**
             * @param idea_type - Which ideas to show?
            */
            showIdeas(idea_type){
                var ideas = document.getElementById('ideas')
                var old_current_idea_visible = this.current_idea_visible
                
                for(var i = 0; i < ideas.childNodes.length; i++){
                    if(ideas.childNodes[i].nodeName == 'DIV'){
                        if(ideas.childNodes[i].id == idea_type){
                            this.current_idea_visible = i

                            if(!ideas.childNodes[i].classList.contains('hidden')){
                                return
                            }

                            var direction = this.current_idea_visible > old_current_idea_visible ? 'left' : 'right' 
                            this.slideAnimation(ideas.childNodes[old_current_idea_visible].id, ideas.childNodes[this.current_idea_visible].id, direction)
                        }
                    }
                }
            },

            slideAnimation(from, to, direction){
                direction == 'left' ? direction = '-translate-x-full' : direction = 'translate-x-full'
                
                document.getElementById(from).classList.add('transform', direction, 'transition', 'duration-300')
                document.getElementById(`show-${from}-button`).firstChild.classList.replace('text-indigo-500', 'text-gray-500')

                setTimeout(() => {
                    document.getElementById(from).classList.add('hidden')
                    document.getElementById(from).classList.remove('transform', direction, 'transition', 'duration-300')

                    document.getElementById(`show-${to}-button`).firstChild.classList.replace('text-gray-500', 'text-indigo-500')
                    document.getElementById(to).classList.remove('hidden')

                    switch(to){
                        case 'my-public-ideas':
                            this.load_public_ideas = true
                            break;
                        case 'my-private-ideas':
                            this.load_private_ideas = true;
                            break;
                        case 'ideas-im-interested-in':
                            this.load_ideas_im_interested = true;
                            break;
                    }
                }, 300)
            },

            requireReload(type){
                switch(type){
                    case 'my-public-ideas': {
                        this.reload_public_ideas = true;
                        
                        setTimeout(() => {
                            this.showIdeas(type);
                        }, 300);

                        break;
                    }

                    case 'my-private-ideas': {
                        this.reload_private_ideas = true;
                        
                        setTimeout(() => {
                            this.showIdeas(type);
                        }, 300);

                        break;
                    }

                    case 'ideas-im-interested-in': {
                        this.reload_ideas_im_interested = true;
                        
                        setTimeout(() => {
                            this.showIdeas(type);
                        }, 300);

                        break;
                    }
                }

                // return this.showIdeas(type)
            },

            isReloadRequired(type){
                if(type == 'my-public-ideas') return this.reload_public_ideas
                if(type == 'my-private-ideas') return this.reload_private_ideas
                if(type == 'ideas-im-interested-in') return this.reload_ideas_im_interested
            },

            unrequireReload(type){
                if(type == 'my-public-ideas') return this.reload_public_ideas = false
                if(type == 'my-private-ideas') return this.reload_private_ideas = false
                if(type == 'ideas-im-interested-in') return this.reload_ideas_im_interested = false
            },
        },

        // beforeUnmount(){
        //     this.unrequireReload('my-public-ideas')
        //     this.unrequireReload('my-private-ideas')
        //     this.unrequireReload('ideas-im-interested-in')
        // },

        mounted(){
            document.getElementById('show-my-public-ideas-button').firstChild.classList.replace('text-gray-500', 'text-indigo-500')
        },
    })
</script>

<style>
    .idea_description{
        box-sizing: border-box;
    }

    input[type=checkbox], input[type=radio] {
        visibility: hidden;
    }

    .checkbox-showable {
        width: 30px;
        height: 15px;
        background: #555;
        margin: 20px 10px;
        position: relative;
        border-radius: 25px;
    }
    .checkbox-showable label {
        display: block;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        transition: all .3s ease;
        cursor: pointer;
        position: absolute;
        top: -2px;
        left: -3px;
        background: #ccc;
    }

    .checkbox-showable input[type=checkbox]:checked + label {
        left: 14px;
    }
</style>
