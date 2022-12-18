<template>
    <!-- EXPERIENCES SECTION -->
    <div class="mb-2 mx-2 inline-block">
        <AddGraduationForm
            @graduation-added="syncExpData($event)"
        />

        <!-- EXPERIENCE SECTION -->
        <GradCard v-for="graduation in userGraduationsLoaded" :key="graduation.id" :graduation="graduation" />
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import AddGraduationForm from './AddGraduationForm.vue'
    import JetButton from "@/Jetstream/Button"
    import JetInputError from "@/Jetstream/InputError"
    import JetDropdown from "@/Jetstream/Dropdown"
    import GradCard from './Card/Index.vue'

    export default defineComponent ({
        components: {
            AddGraduationForm,
            JetButton,
            JetInputError,
            JetDropdown,
            GradCard
        },
        props: {
            userGraduations: {
                type: Object,
                required: true
            }
        },
        data(){
            return {
                userGraduationsLoaded: this.userGraduations,
            }
        },
        methods: {
            syncExpData: function(event){
                this.userGraduationsLoaded.unshift(event.data.graduation)
            }
        },
    })
</script>
