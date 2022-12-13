<template>
    <jet-dialog-modal :show="occupationModalDetails.show" @close="hideOccupationModalDetails">
        <template #title>
            <div class="w-full flex items-center justify-between">
                <p class="text-xl font-bold text-gray-600">
                    {{ occupationModalDetails.content.area }}
                </p>
                <CloseButton @click="hideOccupationModalDetails"/>
            </div>
        </template>

        <template #content>
            <div class="mt-4">
                <p class="text-sm text-gray-600">
                    Você adicionou essa área {{ formatDate(new Date().getTime(), new Date(occupationModalDetails.content.created_at).getTime()) }}
                </p>
                <div class="w-full mt-5 flex items-center justify-between space-x-2">
                    <button @click="showEditOccupationModal()"
                        class="w-full px-3 py-1 rounded-2xl shadow-md bg-indigo-500 text-white hover:bg-indigo-700 transition duration-300">
                            Editar
                    </button>
                    <button @click="showDestroyOccupationModal()"
                        class="w-full px-3 py-1 rounded-2xl shadow-md bg-red-500 text-white hover:bg-red-700 transition duration-300">
                            Apagar
                    </button>
                </div>
            </div>
        </template>
    </jet-dialog-modal>

    <EditOccupationModal :data="editOccupationModal" @occupation-updated="syncOccupationData($event)"/>
    <DestroyOccupationModal :data="destroyOccupationModal" @occupation-destroyed="syncOccupationData($event)"/>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetDialogModal from '@/Jetstream/DialogModal'
    import EditOccupationModal from '../Modal/EditOccupationModal.vue'
    import DestroyOccupationModal from '../Modal/DestroyOccupationModal.vue'
    import CloseButton from '@/Jetstream/CloseButton'
    import moment from 'moment'

    export default defineComponent({
        components: {
            JetDialogModal,
            EditOccupationModal,
            DestroyOccupationModal,
            CloseButton,
        },
        props: {
            data: {
                type: Object,
                required: true
            }
        },
        emits: ['update-occupation', 'remove-destroyed-occupation'],
        data(){
            return {
                occupationModalDetails: this.data,
                editOccupationModal: {
                    show: false,
                    content: null,
                },
                destroyOccupationModal: {
                    show: false,
                    content: null,
                },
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
            hideOccupationModalDetails(){
                this.occupationModalDetails.show = false
                this.occupationModalDetails.content = null
            },
            showEditOccupationModal: function(){
                this.editOccupationModal.content = this.occupationModalDetails.content
                this.editOccupationModal.show = true
            },
            showDestroyOccupationModal: function(){
                this.destroyOccupationModal.content = this.occupationModalDetails.content
                this.destroyOccupationModal.show = true
            },
            syncOccupationData: function(event){
                switch(event.action){
                    case 'updated':
                        this.occupationModalDetails.show = false
                        this.occupationModalDetails.content = null

                        this.$emit('update-occupation', {
                            action: 'replace',
                            updated: event.updated,
                        })

                        break;
                    case 'deleted':
                        this.occupationModalDetails.show = false
                        this.occupationModalDetails.content = null

                        this.$emit('remove-destroyed-occupation', {
                            action: 'remove',
                            removed: event.deleted,
                            message: event.message
                        })

                        break;
                }
            },
        },
    })
</script>
