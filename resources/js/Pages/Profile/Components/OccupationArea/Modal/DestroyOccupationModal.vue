<template>
    <jet-dialog-modal :show="destroyOccupationModal.show" @close="hideDestroyOccupationModal">
        <template #title>
            <div class="w-full flex items-center justify-between">
                <p class="text-xl font-bold text-gray-600">
                    Tem certeza que deseja apagar {{ destroyOccupationModal.content.area }}?
                </p>
                <CloseButton @click="hideDestroyOccupationModal"/>
            </div>
        </template>

        <template #content>
            <div class="mt-4">
                <p class="text-sm text-gray-600">
                    Uma vez apagada, você não poderá recuperar essa área.
                </p>
                <div class="w-full mt-5 flex items-center justify-between space-x-2">
                    <button @click="destroyOccupation()"
                        class="w-full px-3 py-1 rounded-2xl shadow-md bg-red-500 text-white hover:bg-red-700 transition duration-300">
                            Apagar
                    </button>
                    <button @click="hideDestroyOccupationModal"
                        class="w-full px-3 py-1 rounded-2xl shadow-md bg-gray-500 text-white hover:bg-gray-700 transition duration-300">
                            Cancelar
                    </button>
                </div>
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
        emits: ['occupation-destroyed'],
        data(){
            return {
                destroyOccupationModal: this.data,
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
            destroyOccupation: function() {
                axios.delete(route('api.destroyOccupation', this.destroyOccupationModal.content.id), {
                    preserveScroll: true
                }).then(response => {
                    this.$emit('occupation-destroyed', {
                        action: 'deleted',
                        deleted: this.destroyOccupationModal.content.id,
                        message: response.data.message
                    })

                    this.destroyOccupationModal.show = false
                    this.destroyOccupationModal.content = null
                })
            },
            hideDestroyOccupationModal(){
                this.destroyOccupationModal.show = false
                this.destroyOccupationModal.content = null
            },
        },
    })
</script>
