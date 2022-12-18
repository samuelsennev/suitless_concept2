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
            }
        },
        methods: {
            syncExpData: function(event){
                this.userExperiencesLoaded.unshift(event.data.experience)
            }
        },
    })
</script>
