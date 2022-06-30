<template>
    <!-- Incomplete Idea Warning -->
    <div v-if="$page.props.ideaFound.author.id == $page.props.user.id && $page.props.ideaFound.is_incomplete">
        <div class="w-full rounded-2xl shadow-md my-3 bg-white p-3" id="incompleteIdeaWarning">
            <div class="w-full flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-yellow-500 font-semibold mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <p class="text-yellow-500 font-semibold text-lg">Ainda faltam algumas coisinhas...</p>
            </div>
            <p class="mt-3 px-1 text-gray-500">Se quiser, pode deixar assim, mas você sabe, né? As pessoas ficam mais animadas quando o "terreno já está preparado" antes delas chegarem. ;)</p>
            <div class="w-full flex justify-end mt-3">
                <button @click="showMissingInfoForm()" class="w-full p-2 hover:bg-indigo-100 rounded-2xl transition">
                    <p class="w-full text-indigo-500 text-lg font-semibold">Terminar</p>
                </button>
            </div>
        </div>

        <!-- Missing Info Form -->
        <missing-info-form></missing-info-form>
    </div>

    <!-- Idea's info section -->
    <div class="grid grid-cols-3 mb-4 gap-2">
        <div class="p-3 bg-white rounded-2xl shadow-md">
            <button @click="showInfoCard('info_type_1')" class="w-full mb-1 rounded-2xl p-2 hover:bg-gray-200 transition text-gray-500 font-semibold">
                <p class="w-full text-left">Problema</p>
            </button>
            <button @click="showInfoCard('info_type_2')" class="w-full mb-1 rounded-2xl p-2 hover:bg-gray-200 transition text-gray-500 font-semibold">
                <p class="w-full text-left">Solução</p>
            </button>
            <button @click="showInfoCard('info_type_3')" class="w-full mb-1 rounded-2xl p-2 hover:bg-gray-200 transition text-gray-500 font-semibold">
                <p class="w-full text-left">Mercado</p>
            </button>
            <button @click="showInfoCard('info_type_4')" class="w-full mb-1 rounded-2xl p-2 hover:bg-gray-200 transition text-gray-500 font-semibold">
                <p class="w-full text-left">Monetizar</p>
            </button>
            <button @click="showInfoCard('info_type_5')" class="w-full mb-1 rounded-2xl p-2 hover:bg-gray-200 transition text-gray-500 font-semibold">
                <p class="w-full text-left">Equipe</p>
            </button>
            <button @click="showInfoCard('info_type_6')" class="w-full mb-1 rounded-2xl p-2 hover:bg-gray-200 transition text-gray-500 font-semibold">
                <p class="w-full text-left">Interesse</p>
            </button>
        </div>

        <!-- Missing Infos -->
        <div class="col-span-2 p-3 bg-white rounded-2xl shadow-md" id="idea_info">
            <div id="info_type_1">
                <div id="info_type_1_content">
                    <div class="w-full flex items-center justify-between">
                        <p class="text-gray-500 font-semibold text-lg">
                            Problema
                        </p>
                        <!-- Show Edit Info Form -->
                        <button v-if="$page.props.ideaFound.user_id == $page.props.auth.user.id && $page.props.ideaFound.problem != null" 
                        @click="showEditInfoForm(1)" type="button" class="hover:bg-gray-200 transition rounded-full p-2 text-gray-500 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-500">{{ $page.props.ideaFound.problem == null ? '(Não adicionou)': $page.props.ideaFound.problem }}</p>
                </div>
                <div id="info_type_1_update_form" v-if="showEditForm[1]">
                    <div class="w-full flex items-center justify-between">
                        <p class="text-gray-500 font-semibold text-lg">
                            Editar Problema
                        </p>
                        <button @click="closeEditInfoCard(1)" type="button" class="hover:bg-gray-200 transition rounded-full p-2 text-gray-500 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Update Form -->
                    <update-missing-info-form
                        :field_description="'Descreva em 200 caracteres: qual é o problema que você está tentando resolver?'"
                        :field_value="$page.props.ideaFound.problem"
                        :field_name="'new_problem'"
                        :field_id="'new_problem'"
                        :field_type="'textarea'"
                        :field_placeholder="'Cuidado com a superficialidade hehe ;)'"
                        :info_type="1">
                    </update-missing-info-form>
                </div>
            </div>

            <div class="hidden" id="info_type_2">
                <div id="info_type_2_content">
                    <div class="w-full flex items-center justify-between">
                        <p class="text-gray-500 font-semibold text-lg">
                            Solução
                        </p>
                        <!-- Show Edit Info Form -->
                        <button v-if="$page.props.ideaFound.user_id == $page.props.auth.user.id && $page.props.ideaFound.solution != null" 
                        @click="showEditInfoForm(2)" type="button" class="hover:bg-gray-200 transition rounded-full p-2 text-gray-500 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-500">{{ $page.props.ideaFound.solution == null ? '(Não adicionou)': $page.props.ideaFound.solution }}</p>
                </div>
                <div id="info_type_2_update_form" v-if="showEditForm[2]">
                    <div class="w-full flex items-center justify-between">
                        <p class="text-gray-500 font-semibold text-lg">
                            Editar Solução
                        </p>
                        <button @click="closeEditInfoCard(2)" type="button" class="hover:bg-gray-200 transition rounded-full p-2 text-gray-500 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Update Form -->
                    <update-missing-info-form
                        :field_description="'Descreva em 200 caracteres: qual a sua solução para resolver o problema encontrado?'"
                        :field_value="$page.props.ideaFound.solution"
                        :field_name="'new_solution'"
                        :field_id="'new_solution'"
                        :field_type="'textarea'"
                        :field_placeholder="'Cuidado com a superficialidade hehe ;)'"
                        :info_type="2">
                    </update-missing-info-form>
                </div>
            </div>

            <div class="hidden" id="info_type_3">
                <div id="info_type_3_content">
                    <div class="w-full flex items-center justify-between">
                        <p class="text-gray-500 font-semibold text-lg">
                            Mercado
                        </p>
                        <!-- Show Edit Info Form -->
                        <button v-if="$page.props.ideaFound.user_id == $page.props.auth.user.id && $page.props.ideaFound.market != null" 
                        @click="showEditInfoForm(3)" type="button" class="hover:bg-gray-200 transition rounded-full p-2 text-gray-500 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-500">{{ $page.props.ideaFound.market == null ? '(Não adicionou)': $page.props.ideaFound.market }}</p>
                </div>
                <div id="info_type_3_update_form" v-if="showEditForm[3]">
                    <div class="w-full flex items-center justify-between">
                        <p class="text-gray-500 font-semibold text-lg">
                            Editar Mercado
                        </p>
                        <button @click="closeEditInfoCard(3)" type="button" class="hover:bg-gray-200 transition rounded-full p-2 text-gray-500 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Update Form -->
                    <update-missing-info-form
                        :field_description="'Descreva em 200 caracteres: qual o mercado do cenário onde o problema foi encontrado?'"
                        :field_value="$page.props.ideaFound.market"
                        :field_name="'new_market'"
                        :field_id="'new_market'"
                        :field_type="'textarea'"
                        :field_placeholder="'Cuidado com a superficialidade hehe ;)'"
                        :info_type="3">
                    </update-missing-info-form>
                </div>
            </div>

            <div class="hidden" id="info_type_4">
                <div id="info_type_4_content">
                    <div class="w-full flex items-center justify-between">
                        <p class="text-gray-500 font-semibold text-lg">
                            Monetização
                        </p>
                        <!-- Show Edit Info Form -->
                        <button v-if="$page.props.ideaFound.user_id == $page.props.auth.user.id && $page.props.ideaFound.monetizing != null" 
                        @click="showEditInfoForm(4)" type="button" class="hover:bg-gray-200 transition rounded-full p-2 text-gray-500 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-500">{{ $page.props.ideaFound.monetizing == null ? '(Não adicionou)': $page.props.ideaFound.monetizing }}</p>
                </div>
                <div id="info_type_4_update_form" v-if="showEditForm[4]">
                    <div class="w-full flex items-center justify-between">
                        <p class="text-gray-500 font-semibold text-lg">
                            Editar Monetização
                        </p>
                        <button @click="closeEditInfoCard(4)" type="button" class="hover:bg-gray-200 transition rounded-full p-2 text-gray-500 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Update Form -->
                    <update-missing-info-form
                        :field_description="'Descreva em 200 caracteres: qual o seu plano para monetizar essa solução?'"
                        :field_value="$page.props.ideaFound.monetizing"
                        :field_name="'new_monetizing'"
                        :field_id="'new_monetizing'"
                        :field_type="'textarea'"
                        :field_placeholder="'Cuidado com a superficialidade hehe ;)'"
                        :info_type="4">
                    </update-missing-info-form>
                </div>
            </div>

            <div class="hidden" id="info_type_5">
                <div id="info_type_5_content">
                    <div class="w-full flex items-center justify-between">
                        <p class="text-gray-500 font-semibold text-lg">
                            Equipe ideal
                        </p>
                        <button v-if="$page.props.ideaFound.user_id == $page.props.auth.user.id" 
                        @click="showEditInfoForm(5)"
                        type="button" 
                        class="hover:bg-gray-200 transition rounded-full p-2 text-gray-500 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-500 mb-1">Composta por pessoas dos setores:</p>
                    <div v-if="$page.props.ideaFound.dream_team != null" class="mt-2 overflow-y-auto scroll-smooth" style="word-wrap: break-all; max-height: 155px">
                        <div class="mb-2 bg-gray-100 p-1 rounded-xl mr-1 overflow-y-auto scroll-smooth" 
                        v-for="skill in $page.props.ideaFound.dream_team.split(', ')" :key="skill"
                        style="word-wrap: break-all; max-height: 220px">
                            <p class="w-full font-semibold text-center text-gray-500">{{ skill }}</p>
                        </div>
                    </div>
                    <div v-else>
                        <p class="text-gray-500">(Não adicionou)</p>
                    </div>
                </div>
                <div id="info_type_5_update_form" v-if="showEditForm[5]">
                    <div class="w-full flex items-center justify-between">
                        <p class="text-gray-500 font-semibold text-lg">
                            Editar Equipe ideal
                        </p>
                        <button @click="closeEditInfoCard(5)" type="button" class="hover:bg-gray-200 transition rounded-full p-2 text-gray-500 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Update Form -->
                    <update-missing-info-form
                        :field_description="'De quais habilidades você precisa nesse projeto? É só selecionar abaixo que nós fazemos o resto ;)'"
                        :field_value="getDreamTeamFormat()"
                        :field_name="'new_dream_team'"
                        :field_id="'new_dream_team'"
                        :field_placeholder="null"
                        :field_type="'set_of_buttons'"
                        :info_type="5">
                    </update-missing-info-form>
                </div>
            </div>

            <div class="hidden" id="info_type_6">
                <div v-if="alert.show" class="rounded-2xl" :class="alert.type == 'success' ? 'bg-green-500' : 'bg-red-500'" role="alert">
                    <div class="container flex items-center text-white text-sm font-bold px-3 pt-3 relative">
                        <p class="mx-2 text-base">{{ alert.title }}</p>
                        <button @click="alert.show = false" class="absolute bottom-0 right-0 px-4 items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                </path>
                            </svg>
                        </button>
                    </div>
                    <div class="w-full px-2">
                        <p class="px-3 pt-3 text-white">{{ alert.message }}</p>
                        <p class="w-full text-center px-3 pb-3 text-white">
                            <Link :href="route('web.chatRoom', alert.room_key)" class="w-full text-center text-md text-white underline" :target="'_blank'">Ir para a conversa</Link>
                        </p>
                    </div>
                </div>
                <p class="text-gray-500 text-lg font-semibold">Pessoas com Interesse</p>
                <div v-if="$page.props.usersAssigned.length > 0">
                    <div class="mt-2 mb-2 overflow-y-auto scroll-smooth" style="max-height: 220px">
                        <Link v-for="user in $page.props.usersAssigned" :key="user.id" 
                        :href="route('get-userPage', user.name.replaceAll(' ', '_') + '_' + user.id)" class="w-full mb-4">
                            <div class="w-full rounded-2xl bg-white rounded-2xl w-full hover:cursor-pointer hover:bg-gray-200 focus:bg-gray-200">
                                <div class="flex items-center justify-between">
                                    <div class="p-2 flex items-center">
                                        <img :src="user.profile_photo_url" :alt="user.name" class="h-10 w-10 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                        <div class="flex flex-col">
                                            <span class="font-bold text-md text-black dark:text-white ml-2">
                                                {{ user.name }}
                                            </span>
                                            <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                {{ user.role }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </Link>
                    </div>
                    <button @click="createAChatRoom()" type="button" class="w-full bg-gray-100 rounded-2xl hover:bg-gray-200 transition p-2">
                        <p class="w-full text-center font-semibold text-gray-500">Iniciar uma conversa</p>
                    </button>
                </div>
                <div v-else>
                    <p class="text-gray-500 text-md">Ninguém demonstrou interesse ainda...</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { defineComponent } from 'vue'
import AutoResizeTextarea from '@/Jetstream/AutoResizeTextarea.vue'
import { Link } from '@inertiajs/inertia-vue3'
import MissingInfoForm from './MissingInfoForm.vue'
import UpdateMissingInfoForm from './UpdateMissingInfoForm.vue'

export default defineComponent({
    components: {
        AutoResizeTextarea,
        MissingInfoForm,
        UpdateMissingInfoForm,
        Link,
    },

    data() {
        return {
            editInfoForm: this.$inertia.form({
                new_info: {
                    field_name: '',
                    field_value: ''
                }
            }),

            showEditForm: {
                1: false,
                2: false,
                3: false,
                4: false,
                5: false,
                6: false,
            },

            alert: {
                type: '',
                title: '',
                message: '',
                show: false,
            }
        }
    },

    expose: ['showEditForm'],

    methods: {
        showInfoCard(card){
            document.getElementById('idea_info').childNodes.forEach(element => {
                if(element.getAttribute('id') != card){
                    if(element.classList.value != 'hidden'){
                        element.classList.add('hidden')
                    }
                } else {
                    if(element.classList.value == 'hidden'){
                        element.classList.remove('hidden')
                    }
                }
            })
        },

        showMissingInfoForm(){
            let warning_card = document.getElementById('incompleteIdeaWarning')
            let missing_info_form = document.getElementById('missingInfoForm')

            warning_card.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

            setTimeout(() => {
                warning_card.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                warning_card.classList.add('hidden')

                missing_info_form.classList.remove('hidden')
            }, 300)
        },

        getDreamTeamFormat(){
            let dream_team_format = [
                {name: 'Executivo', selected: false},
                {name: 'Programação', selected: false},
                {name: 'Design', selected: false},
                {name: 'Produto', selected: false},
                {name: 'Marketing', selected: false},
                {name: 'Financeiro', selected: false},
                {name: 'Jurídico', selected: false},
                {name: 'Inovador', selected: false},
                {name: 'Empreendedor', selected: false},
            ]

            let idea_current_dream_team = this.$page.props.ideaFound.dream_team.split(', ')

            Object.values(dream_team_format).filter(skill => {
                if(idea_current_dream_team.includes(skill.name)){
                    skill.selected = true
                }
            })

            return dream_team_format         
        },

        showEditInfoForm(type){
            let info_content = document.getElementById(`info_type_${type}_content`)

            info_content.classList.add('transform', 'opacity-0', 'duration-300')

            setTimeout(() => {
                info_content.classList.remove('transform', 'opacity-0', 'duration-300')
                info_content.classList.add('hidden')

                this.showEditForm[type] = true
            }, 300)
        },

        closeEditInfoCard(type){
            let info_content = document.getElementById(`info_type_${type}_content`)
            let info_update_form = document.getElementById(`info_type_${type}_update_form`)

            info_update_form.classList.add('transform', 'opacity-0', 'duration-300')

            setTimeout(() => {
                info_update_form.classList.remove('transform', 'opacity-0', 'duration-300')
                this.showEditForm[type] = false

                info_content.classList.remove('hidden')
            }, 300)
        },

        createAChatRoom(){
            let usersAssigned = this.$page.props.usersAssigned
            usersAssigned.unshift(this.$page.props.user)

            axios.post(route('api.storeChatRoom'), {
                room_title: this.$page.props.ideaFound.title,
                room_description: this.$page.props.ideaFound.description,
                room_participants: usersAssigned,
                from: 'see-idea'
            }).then(response => {
                console.log(response.data)

                this.alert.type = Object.keys(response.data.status)[0]
                this.alert.title = response.data.status[this.alert.type].title
                this.alert.message = response.data.status[this.alert.type].message
                this.alert.room_key = response.data.room_key

                this.alert.show = true
            })
        },
    },
})
</script>