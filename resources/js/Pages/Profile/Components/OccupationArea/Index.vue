<template>
    <div class="mt-3 mb-2 mx-2 inline-block">
        <div class="flex flex-col">
            <AddOccupationForm @occupation-added="syncOccupationData($event)"/>

            <!-- Occupation areas -->
            <div class="grid grid-cols-3 mt-2 flex items-stretch gap-2">
                <button @click="showOccupationDetailsModal(occupation_area)" v-for="occupation_area in userOccupationAreasLoaded" :key="occupation_area.id"
                    class="p-2 shadow-md rounded-2xl bg-white">
                    <div class="w-full flex items-center">
                        <p class="w-full text-base text-center font-semibold">{{ occupation_area.area }}</p>
                    </div>
                </button>

                <!-- Occupation's details Modal -->
                <DetailsModal
                    :data="occupationDetailsModal"
                    @update-occupation="syncOccupationData($event)"
                    @remove-destroyed-occupation="syncOccupationData($event)"
                />
            </div>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetInputError from '@/Jetstream/InputError'
    import AddOccupationForm from './AddOccupationForm.vue'
    import JetButton from '@/Jetstream/Button'
    import DetailsModal from './Modal/DetailsModal.vue'

    export default defineComponent({
        components: {
            JetInputError,
            AddOccupationForm,
            JetButton,
            DetailsModal,
        },
        props: {
            userOccupationAreas: {
                type: Object,
                required: true
            }
        },
        data() {
            return {
                userOccupationAreasLoaded: this.userOccupationAreas,
                occupationDetailsModal: {
                    show: false,
                    content: null
                },
            }
        },
        methods: {
            showOccupationDetailsModal(area){
                this.occupationDetailsModal.show = true
                this.occupationDetailsModal.content = area
            },
            syncOccupationData(event){
                switch (event.action) {
                    case 'show':
                        event.data.occupations.forEach(occupation => {
                            this.userOccupationAreasLoaded.push(occupation)
                        })

                        break;
                    case 'replace':
                        let oldOccupation = this.userOccupationAreasLoaded.find(occupation_area => occupation_area.id == event.updated.occupation_area.id)
                        let index = this.userOccupationAreasLoaded.indexOf(oldOccupation)

                        this.userOccupationAreasLoaded[index] = event.updated.occupation_area
                        this.occupationDetailsModal.content = event.updated.occupation_area
                        break;
                    case 'remove':
                        let occupation = this.userOccupationAreasLoaded.find(occupation_area => occupation_area.id == event.removed)
                        let indexOccupation = this.userOccupationAreasLoaded.indexOf(occupation)

                        this.userOccupationAreasLoaded.splice(indexOccupation, 1)
                        break;
                }
            }
        },
        beforeUpdate() {
            this.userOccupationAreasLoaded = this.userOccupationAreas
        },
        updated() {
            this.userOccupationAreasLoaded = this.userOccupationAreas
        }
    })
</script>
