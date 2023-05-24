<template>
    <div class="mb-2 mx-2 inline-block">
        <div class="flex flex-col">
            <div class="w-full">
                <div class="flex items-center justify-between">
                    <div class="w-full flex items-center justify-start">
                        <p class="ml-2 text-base inline-block">
                            Ideias que esse usuário tem interesse
                        </p>
                    </div>
                </div>
            </div>
            <div class="my-4">
                <IdeaCard v-for="idea in ideasLoaded.data" :key="idea.id" :idea="idea"/>
            </div>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetInputError from '@/Jetstream/InputError'
    import JetButton from '@/Jetstream/Button'
    import IdeaCard from '@/Components/Ideas/Index'

    export default defineComponent({
        components: {
            JetInputError,
            JetButton,
            IdeaCard,
        },
        props: {
            ideas: {
                type: Object,
                required: true
            }
        },
        data() {
            return {
                ideasLoaded: this.ideas,
            }
        },
    })
</script>
