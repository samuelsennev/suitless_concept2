<template>
    <div class="w-full">
        <div class="flex items-center justify-between">
            <div class="w-full flex items-center justify-start">
                <p class="ml-2 text-base inline-block">
                    Áreas de interesse
                </p>
                <span class="ml-3 flex items-center text-sm text-gray-500">{{ occupationResponse.message }}</span>
            </div>
            <div class="flex flex-col">
                <button @click="occupationButtonAction" class="
                w-full bg-white rounded-2xl shadow-md p-2 px-4
                text-gray-500 font-bold text-sm text-center
                hover:bg-gray-300 hover:text-gray-700 transition duration-200">
                    <p>{{ openOccupationFormButtonText }}</p>
                </button>
            </div>
        </div>
    </div>

    <!-- Add Occupation Area Form -->
    <SuitlessFormCard
        @stored-occupation="dealWithOccupationEvent($event)"
        @occupation-form-reseted="dealWithOccupationEvent($event)"
        :id="'addOccupationArea'"
        :form-id="'addOccupationAreaForm'"
        :form-type="1"
        :store-route="'api.storeOccupation'"
        :form-structure="formStructure"
        :reset-form="shouldResetOccupationForm"
        class="hidden mt-2 opacity-0 transition duration-500 ease-in-out"
        ref="addOccupationAreaForm"
    />

    <!-- Modal -->
    <jet-dialog-modal :show="showOccupationConfirmActionModal" @close="hideOccupationModal">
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
            <jet-secondary-button class="mr-2" @click="hideOccupationModal">
                Cancelar
            </jet-secondary-button>

            <jet-button @click="hideOccupationModal(true)">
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
                occupationButtonAction: this.showOccupationFormCard,
                openOccupationFormButtonText: 'Adicionar',
                showOccupationConfirmActionModal: false,
                shouldResetOccupationForm: false,
                formStructure: {
                    labels: {
                        area: 'Quais são as suas áreas de interesse?'
                    },
                    inputs: {
                        area: {
                            type: 'text',
                            name: 'area',
                            id: 'area',
                            placeholder: 'Ex.: Tecnologia, Marketing, ...',
                            maxlength: 255,
                        }
                    },
                    formFields: {
                        area: ''
                    },
                },
                occupationResponse: {
                    message: ""
                },
            }
        },
        emits: ['occupation-added'],
        methods: {
            showOccupationFormCard(){
                let formCard = this.$refs['addOccupationAreaForm'].$el
                formCard.classList.remove('hidden')

                setTimeout(() => {
                    this.openOccupationFormButtonText = 'Fechar'
                    this.occupationButtonAction = this.hideOccupationFormCard

                    formCard.classList.replace('opacity-0', 'opacity-100')
                    formCard.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    })
                }, 200)
            },
            hideOccupationFormCard(){
                let formCard = document.getElementById('addOccupationArea')

                let dirtyForm = this.isOccupationFormDirty()
                if(dirtyForm){
                    this.showOccupationModal()
                } else {
                    formCard.classList.replace('opacity-100', 'opacity-0')

                    this.openOccupationFormButtonText = 'Adicionar'
                    this.occupationButtonAction = this.showOccupationFormCard

                    setTimeout(() => {
                        formCard.classList.add('hidden')
                    }, 200)
                }
            },
            isOccupationFormDirty(){
                let form = document.getElementById('addOccupationAreaForm')

                // get the form's inputs that were filled
                let inputs = form.querySelectorAll('input')
                let filledInputs = []

                inputs.forEach(input => {
                    if(input.value != ''){
                        filledInputs.push(input)
                    }
                })

                if(filledInputs.length > 0){
                    return true
                } else {
                    return false
                }
            },
            showOccupationModal(){
                return this.showOccupationConfirmActionModal = true
            },
            hideOccupationModal(withOccupationForm = false){
                if(withOccupationForm == true){
                    this.shouldResetOccupationForm = true
                }

                return this.showOccupationConfirmActionModal = false
            },
            dealWithOccupationEvent(event){
                switch (event.action) {
                    case 'reseted-form':
                        this.shouldResetOccupationForm = false

                        break;
                    case 'stored':
                        this.occupationResponse.message = event.data.message

                        setTimeout(() => {
                            this.occupationResponse.message = ""
                        }, 3000)

                        this.$emit('occupation-added', {
                            action: 'show',
                            data: event.data
                        })

                        break;
                }

                setTimeout(() => {
                    this.hideOccupationFormCard()
                }, 1)
            }
        },
    })
</script>
