<template>
    <div class="mt-3 mb-2 mx-2 inline-block">
        <div class="flex flex-col">
            <AddOccupationForm @stored="userOccupationAreas.push($event)"/>

            <!-- Occupation areas -->
            <div class="grid grid-cols-3 flex items-stretch gap-2">
                <button @click="showOccupationDetailsModal(occupation_area)" v-for="occupation_area in userOccupationAreas" :key="occupation_area.id"
                    class="p-2 my-2 shadow-md rounded-2xl bg-white">
                    <div class="w-full flex items-center">
                        <p class="w-full text-base text-center font-semibold">{{ occupation_area.area }}</p>
                    </div>
                </button>

                <!-- Occupation's details Modal -->
                <jet-dialog-modal :show="occupationDetailsModal.show" @close="hideOccupationDetailsModal">
                    <template #title>
                        <div class="w-full flex items-center justify-between">
                            <p class="text-xl font-bold text-gray-600">
                                {{ occupationDetailsModal.content.area }}
                            </p>
                            <CloseButton @click="hideOccupationDetailsModal"/>
                        </div>
                    </template>

                    <template #content>
                        <div class="mt-4">
                            <p class="text-sm text-gray-600">
                                Você adicionou essa área {{ formatDate(new Date().getTime(), new Date(occupationDetailsModal.content.created_at).getTime()) }}
                            </p>
                            <p class="text-sm text-gray-600">
                                *Ultima edição feita {{ formatDate(new Date().getTime(), new Date(occupationDetailsModal.content.updated_at).getTime()) }}
                            </p>
                            <div class="w-full mt-5 flex items-center justify-between space-x-2">
                                <button @click="showEditOccupationModal(occupationDetailsModal.content)"
                                    class="w-full px-3 py-1 rounded-2xl shadow-md bg-indigo-500 text-white hover:bg-indigo-700 transition duration-300">
                                        Editar
                                </button>
                                <button @click="showDestroyOccupationModal(occupationDetailsModal.content)"
                                    class="w-full px-3 py-1 rounded-2xl shadow-md bg-red-500 text-white hover:bg-red-700 transition duration-300">
                                        Apagar
                                </button>
                            </div>
                        </div>
                    </template>
                </jet-dialog-modal>

                <!-- Edit Occupation's details Modal -->
                <jet-dialog-modal :show="editOccupationModal.show" @close="hideEditOccupationModal">
                    <template #title>
                        <div class="w-full flex items-center justify-between">
                            <p class="text-xl font-bold text-gray-600">
                                Editar área {{ occupationDetailsModal.content.area }}
                            </p>
                            <CloseButton @click="hideEditOccupationModal"/>
                        </div>
                    </template>

                    <template #content>
                        <div class="mt-4">
                            <form v-on:submit.prevent="editOccupation(occupationDetailsModal.content.id)">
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

                <!-- Destroy Occupation Modal -->
                <jet-dialog-modal :show="destroyOccupationModal.show" @close="hideDestroyOccupationModal">
                    <template #title>
                        <div class="w-full flex items-center justify-between">
                            <p class="text-xl font-bold text-gray-600">
                                Tem certeza que deseja apagar {{ occupationDetailsModal.content.area }}?
                            </p>
                            <CloseButton @click="hideDestroyAreaModal"/>
                        </div>
                    </template>

                    <template #content>
                        <div class="mt-4">
                            <p class="text-sm text-gray-600">
                                Uma vez apagada, você não poderá recuperar essa área.
                            </p>
                            <div class="w-full mt-5 flex items-center justify-between space-x-2">
                                <button @click="destroyOccupation(occupationDetailsModal.content.id)"
                                    class="w-full px-3 py-1 rounded-2xl shadow-md bg-red-500 text-white hover:bg-red-700 transition duration-300">
                                        Apagar
                                </button>
                                <button @click="hideDestroyAreaModal"
                                    class="w-full px-3 py-1 rounded-2xl shadow-md bg-gray-500 text-white hover:bg-gray-700 transition duration-300">
                                        Cancelar
                                </button>
                            </div>
                        </div>
                    </template>
                </jet-dialog-modal>
            </div>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetInputError from '@/Jetstream/InputError'
    import AddOccupationForm from './AddOccupationForm.vue'
    import JetButton from '@/Jetstream/Button'
    import JetDialogModal from '@/Jetstream/DialogModal'
    import CloseButton from '@/Jetstream/CloseButton'
    import moment from 'moment'

    export default defineComponent({
        components: {
            JetInputError,
            AddOccupationForm,
            JetButton,
            JetDialogModal,
            CloseButton
        },
        data() {
            return {
                userOccupationAreas: [],
                occupationDetailsModal: {
                    show: false,
                    content: null
                },
                editOccupationModal: {
                    show: false,
                    content: null
                },
                editOccupationAreaForm: this.$inertia.form({
                    _method: 'POST',
                    area: null,
                    errors: [],
                }),
                destroyOccupationModal: {
                    show: false,
                    content: null
                }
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
            showOccupationDetailsModal(area){
                this.occupationDetailsModal.show = true
                this.occupationDetailsModal.content = area
            },
            hideOccupationDetailsModal(){
                this.occupationDetailsModal.show = false
                this.occupationDetailsModal.content = null
            },
            showEditOccupationModal: function(data){
                this.editOccupationModal.show = true
                this.editOccupationModal.content = data
                this.editOccupationAreaForm.area = data.area
            },
            editOccupation: function(occupation_id){
                axios.put(route('api.updateOccupation', occupation_id), {
                    area: this.editOccupationAreaForm.area,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors) {
                        this.editOccupationAreaForm.errors = response.data.errors
                        return
                    }

                    for (var i = 0; i < this.userOccupationAreas.length; i++) {
                        if (this.userOccupationAreas[i].id === occupation_id) {
                            this.userOccupationAreas[i].area = response.data.area
                            this.userOccupationAreas[i].updated_at = response.data.updated_at
                        }
                    }

                    this.editOccupationModal.show = false
                    this.editOccupationModal.content = null
                    this.editOccupationAreaForm.reset()
                })
            },
            hideEditOccupationModal(){
                this.editOccupationModal.show = false
                this.editOccupationModal.content = null
            },
            showDestroyOccupationModal: function(area){
                this.destroyOccupationModal.show = true
                this.destroyOccupationModal.content = area
            },
            hideDestroyOccupationModal(){
                this.destroyOccupationModal.show = false
                this.destroyOccupationModal.content = null
            },
            destroyOccupation: function(area_id) {
                axios.delete(route('api.destroyOccupation', area_id), {
                    preserveScroll: true
                }).then(response => {
                    this.occupationDetailsModal.show = false
                    this.destroyOccupationModal.show = false
                    for (var i = 0; i < this.userOccupationAreas.length; i++) {
                        if (this.userOccupationAreas[i].id === area_id) {
                            this.userOccupationAreas.splice(i,1);
                            break;
                        }
                    }
                })
            },
        },
        mounted(){
            axios.get(route('api.getOccupation'), {
                preserveScroll: true
            }).then(response => {
                this.userOccupationAreas = response.data.userOccupationAreas
            })
        }
    })
</script>
