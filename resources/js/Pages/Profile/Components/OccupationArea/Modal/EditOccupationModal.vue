<template>
    <jet-dialog-modal :show="editOccupationModal.show" @close="hideEditOccupationModal">
        <template #title>
            <div class="w-full flex items-center justify-between">
                <p class="text-xl font-bold text-gray-600">
                    Editar área {{ editOccupationModal.content.area }}
                </p>
                <CloseButton @click="hideEditOccupationModal"/>
            </div>
        </template>

        <template #content>
            <div class="mt-4">
                <form v-on:submit.prevent="editOccupation()">
                    <div class="w-full flex flex-col px-2 rounded-full bg-gray-100">
                        <input
                            v-model="editOccupationAreaForm.area"
                            type="text"
                            id="area"
                            class="
                                w-full p-1 border-none bg-transparent
                                focus:outline-none focus:ring-0 focus:border-none focus:shadow-none
                                text-gray-500"
                            required
                        />
                    </div>
                    <jet-input-error
                        :message="editOccupationAreaForm.errors.message ?
                                errorFormat(editOccupationAreaForm.errors.message) : errorFormat(editOccupationAreaForm.errors.area)"
                    class="mt-2"/>
                    <div class="w-full mt-5 flex items-center justify-between space-x-2">
                        <button type="submit"
                            class="w-full px-3 py-1 rounded-2xl shadow-md bg-indigo-500 text-white hover:bg-indigo-700 transition duration-300">
                                Editar
                        </button>
                        <button @click="hideEditOccupationModal"
                            class="w-full px-3 py-1 rounded-2xl shadow-md bg-gray-500 text-white hover:bg-gray-700 transition duration-300">
                                Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </template>
    </jet-dialog-modal>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetDialogModal from '@/Jetstream/DialogModal'
    import CloseButton from '@/Jetstream/CloseButton'
    import JetInputError from '@/Jetstream/InputError'
    import moment from 'moment'

    export default defineComponent({
        components: {
            CloseButton,
            JetDialogModal,
            JetInputError
        },
        props: {
            data: {
                type: Object,
                required: true
            }
        },
        emits: ['occupation-updated'],
        data(){
            return {
                editOccupationModal: this.data,
                editOccupationAreaForm: this.$inertia.form({
                    _method: 'POST',
                    area: '',
                    errors: [],
                }),
            }
        },
        methods: {
            formatDate: function(current, previous) {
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
            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },
            editOccupation: function(){
                axios.put(route('api.updateOccupation', this.data.content.id), {
                    area: this.editOccupationAreaForm.area,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors) {
                        this.editOccupationAreaForm.errors = response.data.errors
                        return
                    }

                    this.$emit('occupation-updated', {
                        action: 'updated',
                        updated: response.data
                    })

                    this.editOccupationModal.show = false
                    this.editOccupationModal.content = null
                    this.editOccupationAreaForm.reset()
                })
            },
            hideEditOccupationModal(){
                this.editOccupationModal.show = false
                this.editOccupationModal.content = null
            },
        },
        watch: {
            editOccupationModal: {
                handler: function (val) {
                    if(val.show){
                        this.editOccupationAreaForm.area = val.content.area
                    }
                },
                deep: true
            }
        }
    })
</script>
