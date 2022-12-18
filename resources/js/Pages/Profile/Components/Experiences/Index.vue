<template>
    <!-- EXPERIENCES SECTION -->
    <div class="mb-2 mx-2 inline-block">
        <AddExperienceForm
            @experience-added="syncExpData($event)"
        />

        <!-- EXPERIENCE SECTION -->
        <ExpCard v-for="experience in userExperiencesLoaded" :key="experience.id" :experience="experience" />
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import AddExperienceForm from './AddExperienceForm.vue'
    import JetButton from "@/Jetstream/Button"
    import JetInputError from "@/Jetstream/InputError"
    import JetDropdown from "@/Jetstream/Dropdown"
    import ExpCard from './Card/Index.vue'

    export default defineComponent ({
        components: {
            AddExperienceForm,
            JetButton,
            JetInputError,
            JetDropdown,
            ExpCard
        },
        props: {
            userExperiences: {
                type: Object,
                required: true
            }
        },
        data(){
            return {
                userExperiencesLoaded: this.userExperiences,
                editExpForm: this.$inertia.form({
                    _method: 'PUT',
                    onde: '',
                    experiencia: '',
                    quando: '',
                    errors: []
                }),
                editExpActionResponse: {
                    experience_id: '',
                    message: '',
                    color: '',
                },
                destroyExpActionResponse: {
                    experience_id: '',
                    message: '',
                    color: '',
                },
            }
        },
        methods: {
            syncExpData: function(event){
                switch (event.action) {
                    case 'show':
                        this.userExperiencesLoaded.unshift(event.data.experience)
                        break;
                    case 'replace':
                        console.log(event)
                        // let oldOccupation = this.userOccupationAreasLoaded.find(occupation_area => occupation_area.id == event.updated.occupation_area.id)
                        // let index = this.userOccupationAreasLoaded.indexOf(oldOccupation)

                        // this.userOccupationAreasLoaded[index] = event.updated.occupation_area
                        // this.occupationDetailsModal.content = event.updated.occupation_area
                        break;
                    case 'remove':
                        console.log(event)
                        // let occupation = this.userOccupationAreasLoaded.find(occupation_area => occupation_area.id == event.removed)
                        // let indexOccupation = this.userOccupationAreasLoaded.indexOf(occupation)

                        // this.userOccupationAreasLoaded.splice(indexOccupation, 1)
                        break;
                }
            }
        },
    })
</script>
