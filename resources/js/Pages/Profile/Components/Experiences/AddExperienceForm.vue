<template>
    <div class="w-full">
        <div class="flex items-center justify-between">
            <div class="w-full flex items-center justify-start">
                <p class="ml-2 text-base inline-block">
                    Experiências
                </p>
                <span class="ml-3 text-sm text-gray-500">{{ experienceResponse.message }}</span>
            </div>
            <div class="flex flex-col">
                <button @click="openExpFormCard" class="
                w-full bg-white rounded-2xl shadow-md p-2 px-4
                text-gray-500 font-bold text-sm text-center
                hover:bg-gray-300 hover:text-gray-700 transition duration-200">
                    <p>{{ openExpFormButtonText }}</p>
                </button>
            </div>
        </div>
    </div>

    <!-- Add Experience Form -->
    <SuitlessFormCard
        @stored-experience="dealWithExpEvent($event)"
        @experience-form-reseted="dealWithExpEvent($event)"
        :id="'addExperience'"
        :form-id="'addExperienceForm'"
        :form-type="2"
        :store-route="'api.storeExp'"
        :form-structure="formStructure"
        :reset-form="shouldResetExpForm"
        class="hidden mt-2 opacity-0 transition duration-500 ease-in-out"
        ref="addExperienceForm"
    />

    <!-- Modal -->
    <jet-dialog-modal :show="showExpConfirmActionModal" @close="hideExpModal">
        <template #title>
            Tem certeza que deseja fechar?
        </template>

        <template #content>
            <div class="mt-4">
                <p class="text-sm text-gray-600">
                    Você tem certeza que deseja fechar o formulário? As informações que você digitou não serão salvas.
                </p>
            </div>
        </template>

        <template #footer>
            <jet-secondary-button class="mr-2" @click="hideExpModal">
                Cancelar
            </jet-secondary-button>

            <jet-button @click="hideExpModal(true)">
                Fechar
            </jet-button>
        </template>
    </jet-dialog-modal>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetInputError from '@/Jetstream/InputError'
    import SuitlessFormCard from '../SuitlessFormCard.vue'
    import JetButton from '@/Jetstream/Button'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton'
    import JetDialogModal from '@/Jetstream/DialogModal'

    export default defineComponent({
        components: {
            JetInputError,
            SuitlessFormCard,
            JetButton,
            JetSecondaryButton,
            JetDialogModal,
        },
        data() {
            return {
                openExpFormCard: this.showExpFormCard,
                openExpFormButtonText: 'Adicionar',
                showExpConfirmActionModal: false,
                shouldResetExpForm: false,
                formStructure: {
                    labels: {
                        onde: 'Onde adiquiriu essa experiência?',
                        experiencia: 'Qual foi a experiência adquirida?',
                        quando: 'Quando adiquiriu essa experiência?'
                    },
                    inputs: {
                        onde: {
                            type: 'text',
                            name: 'onde',
                            id: 'onde',
                            placeholder: 'Ex.: Empresa X',
                            maxlength: 255,
                        },
                        experiencia: {
                            type: 'text',
                            name: 'experiencia',
                            id: 'experiencia',
                            placeholder: 'Ex.: Experiência em Programação Web',
                            maxlength: 255,
                        },
                        quando: {
                            type: 'text',
                            name: 'quando',
                            id: 'quando',
                            placeholder: 'Ex.: Fev de 2020 - Atualmente',
                            maxlength: 255,
                        }
                    },
                    formFields: {
                        onde: '',
                        experiencia: '',
                        quando: ''
                    }
                },
                experienceResponse: {
                    message: ""
                },
            }
        },
        emits: ['experience-added'],
        methods: {
            showExpFormCard(){
                let expFormCard = this.$refs['addExperienceForm'].$el
                expFormCard.classList.remove('hidden')

                setTimeout(() => {
                    this.openExpFormButtonText = 'Fechar'
                    this.openExpFormCard = this.hideExpFormCard

                    expFormCard.classList.replace('opacity-0', 'opacity-100')
                    expFormCard.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    })
                }, 200)
            },
            hideExpFormCard(){
                let expFormCard = document.getElementById('addExperience')

                let dirtyExpForm = this.isExpFormDirty()
                if(dirtyExpForm){
                    this.showExpModal()
                } else {
                    expFormCard.classList.replace('opacity-100', 'opacity-0')

                    this.openExpFormButtonText = 'Adicionar'
                    this.openExpFormCard = this.showExpFormCard

                    setTimeout(() => {
                        expFormCard.classList.add('hidden')
                    }, 200)
                }
            },
            isExpFormDirty(){
                let expForm = document.getElementById('addExperienceForm')

                // get the form's inputs that were filled
                let expInputs = expForm.querySelectorAll('input')
                let expFilledInputs = []

                expInputs.forEach(input => {
                    if(input.value != ''){
                        expFilledInputs.push(input)
                    }
                })

                if(expFilledInputs.length > 0){
                    return true
                } else {
                    return false
                }
            },
            showExpModal(){
                return this.showExpConfirmActionModal = true
            },
            hideExpModal(withExpForm = false){
                if(withExpForm == true){
                    this.shouldResetExpForm = true
                }

                return this.showExpConfirmActionModal = false
            },
            dealWithExpEvent(event){
                switch (event.action) {
                    case 'reseted-form':
                        this.shouldResetExpForm = false

                        break;
                    case 'stored':
                        this.experienceResponse.message = event.data.message

                        setTimeout(() => {
                            this.experienceResponse.message = ""
                        }, 3000)

                        this.$emit('experience-added', {
                            action: 'show',
                            data: event.data
                        })

                        break;
                }

                setTimeout(() => {
                    this.hideExpFormCard()
                }, 10)
            }
        },
    })
</script>
