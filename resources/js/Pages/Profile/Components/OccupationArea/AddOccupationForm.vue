<template>
    <div class="w-full">
        <div class="flex items-center justify-between">
            <div class="w-full flex items-center justify-start">
                <p class="ml-2 text-base inline-block">
                    Áreas de interesse
                </p>
                <span class="ml-3 text-sm text-gray-500">{{ occupationResponse.message }}</span>
            </div>
            <div class="flex flex-col">
                <button @click="buttonAction" class="
                w-full bg-white rounded-2xl shadow-md p-2 px-4
                text-gray-500 font-bold text-sm text-center
                hover:bg-gray-300 hover:text-gray-700 transition duration-200">
                    <p>{{ openFormButtonText }}</p>
                </button>
            </div>
        </div>
    </div>

    <!-- Add Occupation Area Form -->
    <SuitlessFormCard class="hidden mt-2 opacity-0 transition duration-500 ease-in-out" id="addOccupationAreaForm">
        <form class="w-full" v-on:submit.prevent="storeOccupationArea">
            <div class="w-full">
                <label for="area">Quais são as suas áreas de interesse?</label>
                <jet-input-error :message="errorFormat(occupationAreaForm.errors.area)" class="mt-2 font-semibold" />
            </div>

            <div class="w-full bg-gray-200 rounded-2xl px-2 mt-2">
                <input v-model="occupationAreaForm.area"
                    class="
                        w-full rounded p-1 border-none bg-transparent
                        focus:outline-none focus:ring-0 focus:border-none focus:shadow-none
                        text-gray-500"
                    type="text"
                    name="area"
                    id="area"
                    placeholder="Ex.: Tecnologia, Marketing, ..."
                    maxlength="255"
                    required
                />
            </div>

            <div class="w-full mt-3 grid grid-cols-1 md:grid-cols-3 gap-2 hidden" id="areasTyped"></div>

            <jet-button type="submit" class="mt-3 shadow-md rounded-xl float-right">Enviar</jet-button>
        </form>
    </SuitlessFormCard>

    <!-- Modal -->
    <jet-dialog-modal :show="showConfirmActionModal" @close="hideModal">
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
            <jet-secondary-button class="mr-2" @click="hideModal">
                Cancelar
            </jet-secondary-button>

            <jet-button @click="hideModal(true)">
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
                buttonAction: this.showForm,
                openFormButtonText: 'Adicionar',
                showConfirmActionModal: false,
                occupationAreaForm: this.$inertia.form({
                    _method: 'POST',
                    area: '',
                    errors: [],
                }),
                occupationResponse: {
                    message: ""
                },
            }
        },
        emits: ['stored'],
        methods: {
            showForm(){
                let form = document.getElementById('addOccupationAreaForm')
                form.classList.remove('hidden')

                setTimeout(() => {
                    this.openFormButtonText = 'Fechar'
                    this.buttonAction = this.hideForm
                    form.classList.replace('opacity-0', 'opacity-100')
                }, 200)
            },
            hideForm(){
                let form = document.getElementById('addOccupationAreaForm')

                if(this.occupationAreaForm.area.trim().length > 0){
                    this.showModal()
                } else {
                    form.classList.replace('opacity-100', 'opacity-0')

                    this.openFormButtonText = 'Adicionar'
                    this.buttonAction = this.showForm

                    setTimeout(() => {
                        form.classList.add('hidden')
                    }, 200)
                }
            },
            showModal(){
                return this.showConfirmActionModal = true
            },
            hideModal(withForm = false){
                if(withForm){
                    this.occupationAreaForm.reset()
                    console.log(this.occupationAreaForm)
                    this.hideForm()
                }
                return this.showConfirmActionModal = false
            },
            storeOccupationArea: function(){
                this.occupationAreaForm.area = document.getElementById('area').value

                axios.post(route('api.storeOccupation'), {
                    'area': this.occupationAreaForm.area,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors){
                        this.occupationAreaForm.errors = response.data.errors
                    } else {
                        this.occupationAreaForm.reset()
                        this.hideForm()
                        this.occupationResponse.message = response.data.message
                        this.$emit('stored', this.occupationResponse)
                    }
                })
            },
            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },
        },
        mounted(){
            let areaInput = document.getElementById('area')
            areaInput.addEventListener('input', (e) => {
                let areasTyped = document.getElementById('areasTyped')
                areasTyped.classList.remove('hidden')
                areasTyped.innerHTML = ''

                let areas = e.target.value.split(',')

                // Remove blank spaces before and after the string
                areas = areas.map((area) => area.trim())

                areas.forEach((area) => {
                    areasTyped.innerHTML += `
                        <div class="w-full rounded-2xl bg-gray-200 p-2 px-3">
                            <div class="w-full flex items-center justify-between">
                                <p class="w-full text-sm text-gray-500 font-semibold" style="word-wrap: break-word; word-wrap: break-all;">${area}</p>
                            </div>
                        </div>
                    `
                })
            })
        }
    })
</script>
