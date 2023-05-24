<template>
    <!-- EXPERIENCES SECTION -->
    <div class="mb-2 mx-2 inline-block">
        <AddExperienceForm
            @experience-added="syncExpData($event)"
        />

        <!-- EXPERIENCE SECTION -->
        <ExpCard v-for="experience in userExperiencesLoaded.data" :key="experience.id" :experience="experience" />

        <div v-if="userExperiencesLoaded.next_page_url" class="w-full mb-1">
            <Link
                :href="route('all-my-records', 'experiencias')"
                class="w-full bg-gray-200 hover:bg-gray-300 py-2 px-4 rounded-2xl inline-flex items-center transition duration-300">
                <p class="w-full text-gray-800 font-semibold text-center">Ver todas</p>
            </Link>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import AddExperienceForm from './AddExperienceForm.vue'
    import JetInputError from "@/Jetstream/InputError"
    import JetDropdown from "@/Jetstream/Dropdown"
    import ExpCard from './Card/Index.vue'
    import { Link } from '@inertiajs/inertia-vue3'

    export default defineComponent ({
        components: {
            AddExperienceForm,
            JetInputError,
            JetDropdown,
            ExpCard,
            Link,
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
                this.userExperiencesLoaded.data.unshift(event.data.experience)
            },
        },
    })
</script>
