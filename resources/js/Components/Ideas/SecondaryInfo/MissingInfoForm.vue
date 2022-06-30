<template>
    <form v-on:submit.prevent="storeMissingInfo()" class="hidden w-full rounded-2xl shadow-md my-3 bg-white p-3" id="missingInfoForm">
        <div class="w-full flex items-center justify-end">
            <button type="button" @click="closeMissingInfoForm()" class="rounded-full bg-gray-200 hover:bg-gray-300 transition p-1 text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Prolem Section -->
        <div class="w-full" id="missingInfo1">
            <p class="w-full text-gray-500 font-semibold text-lg">Problema</p>
            <p class="w-full mt-1 text-gray-500 text-sm">Descreva, em 200 caracteres: qual é o <strong>problema</strong> que você está tentando resolver?</p>
            <auto-resize-textarea 
                v-model="missingInfoForm.problem"
                :placeholder="'Cuidado com a superficialidade hehe ;)'"
                :name="'problem'"
                :id="'problem'"
            ></auto-resize-textarea>
        </div>

        <!-- Solution Section -->
        <div class="w-full hidden" id="missingInfo2">
            <p class="w-full text-gray-500 font-semibold text-lg">Solução</p>
            <p class="w-full mt-1 text-gray-500 text-sm">Nesse campo você dirá qual solução você encontrou pra resolver o problema!</p>
            <auto-resize-textarea 
                v-model="missingInfoForm.solution"
                :placeholder="'Qual é?'"
                :name="'solution'"
                :id="'solution'"
            ></auto-resize-textarea>
        </div>

        <!-- Market Section -->
        <div class="w-full hidden" id="missingInfo3">
            <p class="w-full text-gray-500 font-semibold text-lg">Mercado</p>
            <p class="w-full mt-1 text-gray-500 text-sm">
                Resuma o <button type="button" @click="showMarketDefinition()"><u>mercado*</u></button> que envolve esse problema?
            </p>
            <div class="my-2 p-2 bg-gray-100 rounded-2xl shadow-md transform opacity-0 duration-500 hidden" id="market_definition">
                <div class="w-full flex items-center justify-between">
                    <button @click="closeMarketDefinition()" type="button" class="bg-gray-300 rounded-full p-1 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <p class="w-full mt-1 text-gray-500 text-sm">Mercado é o conjunto de compradores reais e potenciais de um 
                    determinado produto e/ou serviço. Dizemos reais aos compradores que vão algum lugar - loja, site, ... - para comprar um determinado produto 
                    e/ou serviço e os potenciais são os possíveis clientes, eles não vão para comprar, mas o fato de estar num determinado ambiente pode se 
                    tornar um cliente. No caso de uma ideia, o mercado dá-se pela quantidade de pessoas que participam financeiramente no contexto em que 
                    essa ideia está inserida.
                </p>
            </div>
            <auto-resize-textarea 
                v-model="missingInfoForm.market"
                :placeholder="'Fala pra gente :)'"
                :name="'market'"
                :id="'market'"
            ></auto-resize-textarea>
        </div>

        <!-- Monetizing Section -->
        <div class="w-full hidden" id="missingInfo4">
            <p class="w-full text-gray-500 font-semibold text-lg">Monetização</p>
            <p class="w-full mt-1 text-gray-500 text-sm">Como pensa em monetizar o seu projeto?</p>
            <auto-resize-textarea 
                v-model="missingInfoForm.monetizing"
                :placeholder="'Não tem problema se ainda não souber... não são todos os projetos que aceitam um modelo de monetização logo no início!'"
                :name="'monetizing'"
                :id="'monetizing'"
            ></auto-resize-textarea>
        </div>

        <!-- Dream Team Section -->
        <div class="w-full hidden" id="missingInfo5">
            <p class="w-full text-gray-500 font-semibold text-lg">Time</p>
            <p class="w-full mt-1 text-gray-500 text-sm">De quais habilidades você precisa nesse projeto? É só selecionar abaixo que nós fazemos o resto ;)</p>
            <div class="mt-2 grid grid-cols-2 flex inline-flex">
                <button type="button" v-for="skill in missingInfoForm.dream_team" :key="skill" @click="skill.selected = !skill.selected" 
                    class="m-1 rounded-2xl p-2" 
                    :class="skill.selected == true ? 'bg-indigo-500 hover:bg-indigo-400 transition text-white shadow-md' : 'bg-gray-100 hover:bg-gray-200 transition text-gray-500'">
                    <p class="w-full font-semibold text-center">{{ skill.name }}</p>
                </button>
            </div>
        </div>

        <div class="w-full mt-4 items-center justify-center">
            <div class="flex justify-between">
                <button v-if="show_previous_card_button" @click="previousCard()" type="button" class="w-full rounded-2xl p-2 hover:bg-gray-200 transition">
                    <p class="text-gray-600 font-semibold">Anterior</p>
                </button>
                <button v-if="show_next_card_button" @click="nextCard()" type="button" class="w-full rounded-2xl p-2 hover:bg-indigo-200 transition">
                    <p class="text-indigo-600 font-semibold">Próximo</p>
                </button>
                <button v-if="show_submit_form_button" type="submit" id="submit_button" class="w-full rounded-2xl text-green-400 p-2 hover:bg-green-400 hover:text-white transition"
                :class="{ 'opacity-25': missingInfoForm.processing }" :disabled="missingInfoForm.processing">
                    <p class="font-semibold">Salvar</p>
                </button>
            </div>
        </div>
    </form>
</template>

<script>
import { defineComponent } from "vue"
import AutoResizeTextarea from "@/Jetstream/AutoResizeTextarea.vue"
import { Inertia } from "@inertiajs/inertia"

export default defineComponent({
    components: {
        AutoResizeTextarea
    },

    data(){
        return {
            missingInfoForm: this.$inertia.form({
                problem: null,
                solution: null,
                market: null,
                monetizing: null,
                dream_team: [
                    {name: 'Executivo', selected: false},
                    {name: 'Programação', selected: false},
                    {name: 'Design', selected: false},
                    {name: 'Produto', selected: false},
                    {name: 'Marketing', selected: false},
                    {name: 'Financeiro', selected: false},
                    {name: 'Jurídico', selected: false},
                    {name: 'Inovador', selected: false},
                    {name: 'Empreendedor', selected: false},
                ],
                from: 'addMissingInfo'
            }),

            // the first card to display
            default_missing_info_card_index: 1,

            // the current card showing
            current_missing_info_card_index: 1,

            show_previous_card_button: false,
            show_next_card_button: true,
            show_submit_form_button: false,
        }
    },

    methods: {
        previousCard(){
            if(this.current_missing_info_card_index - 1 == 0){
                return this.closeMissingInfoForm()
            }

            let current_missing_info_card = document.getElementById(`missingInfo${this.current_missing_info_card_index}`)

            // previous card
            this.current_missing_info_card_index -= 1
            let previous_missing_info_card = document.getElementById(`missingInfo${this.current_missing_info_card_index}`)

            current_missing_info_card.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')
            
            setTimeout(() => {
                current_missing_info_card.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
                current_missing_info_card.classList.add('hidden')

                previous_missing_info_card.classList.remove('hidden')

                if(this.current_missing_info_card_index == 1){
                    this.show_previous_card_button = false,
                    this.show_next_card_button = true
                    this.show_submit_form_button = false
                } else {
                    this.show_previous_card_button = true
                    this.show_next_card_button = true
                    this.show_submit_form_button = false
                }
            }, 300)
        },

        nextCard(){
            let current_missing_info_card = document.getElementById(`missingInfo${this.current_missing_info_card_index}`)

            // next card
            this.current_missing_info_card_index += 1
            let next_missing_info_card = document.getElementById(`missingInfo${this.current_missing_info_card_index}`)

            current_missing_info_card.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

            setTimeout(() => {
                current_missing_info_card.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')
                current_missing_info_card.classList.add('hidden')

                next_missing_info_card.classList.remove('hidden')

                if(this.current_missing_info_card_index == 5){
                    this.show_previous_card_button = true
                    this.show_next_card_button = false
                    this.show_submit_form_button = true
                } else {
                    this.show_previous_card_button = true
                    this.show_next_card_button = true
                    this.show_submit_form_button = false
                }
            }, 300)
        },

        closeMissingInfoForm(){
            let warning_card = document.getElementById('incompleteIdeaWarning')
            let missing_info_form = document.getElementById('missingInfoForm')

            missing_info_form.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

            setTimeout(() => {
                missing_info_form.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
                missing_info_form.classList.add('hidden')

                warning_card.classList.remove('hidden')

                this.show_previous_card_button = false
                this.show_next_card_button = true
                this.show_submit_form_button = false
            }, 300)
        },

        showMarketDefinition(){
            let market_definition = document.getElementById('market_definition')

            market_definition.classList.remove('hidden')
            
            setTimeout(() => {
                market_definition.classList.replace('opacity-0', 'opacity-100')
            }, 1)
        },

        closeMarketDefinition(){
            let market_definition = document.getElementById('market_definition')

            market_definition.classList.replace('opacity-100', 'opacity-0')

            setTimeout(() => {
                market_definition.classList.add('hidden')
            }, 500)
        },

        storeMissingInfo(){
            this.show_submit_form_button = false

            axios.put(route('api.updateIdea', this.$page.props.ideaFound.id), {
                problem: this.missingInfoForm.problem,
                solution: this.missingInfoForm.solution,
                market: this.missingInfoForm.market,
                monetizing: this.missingInfoForm.monetizing,
                dream_team: this.missingInfoForm.dream_team,
                from: this.missingInfoForm.from,
            }).then(response => {
                if(response.data.success){
                    this.missingInfoForm.reset()
                    this.closeMissingInfoForm()

                    setTimeout(() => {
                        Inertia.reload()
                    }, 300)
                }
            })
        }
    },
})
</script>