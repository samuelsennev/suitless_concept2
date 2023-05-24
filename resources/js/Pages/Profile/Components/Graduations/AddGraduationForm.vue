<template>
    <div class="w-full">
        <div class="flex items-center justify-between">
            <div class="w-full flex items-center justify-start">
                <p class="ml-2 text-base inline-block">
                    Formações
                </p>
                <span class="ml-3 text-sm text-gray-500">{{ graduationResponse.message }}</span>
            </div>
            <div class="flex flex-col">
                <button @click="openGradFormCard" class="
                w-full bg-white rounded-2xl shadow-md p-2 px-4
                text-gray-500 font-bold text-sm text-center
                hover:bg-gray-300 hover:text-gray-700 transition duration-200">
                    <p>{{ openGradFormButtonText }}</p>
                </button>
            </div>
        </div>
    </div>

    <!-- Add Experience Form -->
    <SuitlessFormCard
        @stored-graduation="dealWithGradEvent($event)"
        @graduation-form-reseted="dealWithGradEvent($event)"
        :id="'addGraduation'"
        :form-id="'addGraduationForm'"
        :form-type="3"
        :store-route="'api.storeGrad'"
        :form-structure="formStructure"
        :reset-form="shouldResetGradForm"
        class="hidden mt-2 opacity-0 transition duration-500 ease-in-out"
        ref="addGraduationForm"
    />

    <!-- Modal -->
    <jet-dialog-modal :show="showGradConfirmActionModal" @close="hideGradModal">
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
            <jet-secondary-button class="mr-2" @click="hideGradModal">
                Cancelar
            </jet-secondary-button>

            <jet-button @click="hideGradModal(true)">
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
                openGradFormCard: this.showGradFormCard,
                openGradFormButtonText: 'Adicionar',
                showGradConfirmActionModal: false,
                shouldResetGradForm: false,
                formStructure: {
                    labels: {
                        formacao: 'Qual foi a formação obtida?',
                        instituicao: 'Onde adquiriu essa formação?',
                        data_da_formacao: 'Quando concluiu essa formação?'
                    },
                    inputs: {
                        formacao: {
                            type: 'text',
                            name: 'formacao',
                            id: 'formacao',
                            placeholder: 'Ex.: Marketing Digital',
                            maxlength: 100,
                        },
                        instituicao: {
                            type: 'text',
                            name: 'instituicao',
                            id: 'instituicao',
                            placeholder: 'Ex.: Curso X',
                            maxlength: 50,
                        },
                        data_da_formacao: {
                            type: 'text',
                            name: 'data_da_formacao',
                            id: 'data_da_formacao',
                            placeholder: 'Ex.: Fev. de 2020',
                            maxlength: 30,
                        }
                    },
                    fields: {
                        formacao: '',
                        instituicao: '',
                        data_da_formacao: ''
                    }
                },
                graduationResponse: {
                    message: ""
                },
            }
        },
        emits: ['graduation-added'],
        methods: {
            showGradFormCard(){
                let gradFormCard = this.$refs['addGraduationForm'].$el
                gradFormCard.classList.remove('hidden')

                setTimeout(() => {
                    this.openGradFormButtonText = 'Fechar'
                    this.openGradFormCard = this.hideGradFormCard

                    gradFormCard.classList.replace('opacity-0', 'opacity-100')
                    gradFormCard.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    })
                }, 200)
            },
            hideGradFormCard(){
                let gradFormCard = document.getElementById('addGraduation')

                let dirtyGradForm = this.isGradFormDirty()
                if(dirtyGradForm){
                    this.showGradModal()
                } else {
                    gradFormCard.classList.replace('opacity-100', 'opacity-0')

                    this.openGradFormButtonText = 'Adicionar'
                    this.openGradFormCard = this.showGradFormCard

                    setTimeout(() => {
                        gradFormCard.classList.add('hidden')
                    }, 200)
                }
            },
            isGradFormDirty(){
                let gradForm = document.getElementById('addGraduationForm')

                // get the form's inputs that were filled
                let gradInputs = gradForm.querySelectorAll('input')
                let gradFilledInputs = []

                gradInputs.forEach(input => {
                    if(input.value != ''){
                        gradFilledInputs.push(input)
                    }
                })

                if(gradFilledInputs.length > 0){
                    return true
                } else {
                    return false
                }
            },
            showGradModal(){
                return this.showGradConfirmActionModal = true
            },
            hideGradModal(withGradForm = false){
                if(withGradForm == true){
                    this.shouldResetGradForm = true
                }

                return this.showGradConfirmActionModal = false
            },
            dealWithGradEvent(event){
                switch (event.action) {
                    case 'reseted-form':
                        this.shouldResetGradForm = false

                        break;
                    case 'stored':
                        this.graduationResponse.message = event.data.message

                        setTimeout(() => {
                            this.graduationResponse.message = ""
                        }, 3000)

                        this.$emit('graduation-added', {
                            action: 'show',
                            data: event.data
                        })

                        break;
                }

                setTimeout(() => {
                    this.hideGradFormCard()
                }, 10)
            }
        },
    })
</script>
