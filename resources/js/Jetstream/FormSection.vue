<template>
    <div class="md:grid md:grid-cols-3 md:gap-6">
        <jet-section-title>
            <template #title><slot name="title"></slot></template>
            <template #description><slot name="description"></slot></template>
        </jet-section-title>

        <div class="mt-5 md:mt-0 md:col-span-2">
            <form @submit.prevent="$emit('submitted')">
                <div class="px-4 mx-2 py-5 bg-white sm:p-6 shadow-md rounded-tl-2xl rounded-tr-2xl">
                    <div class="grid grid-cols-3 gap-6">
                        <slot name="form"></slot>
                    </div>
                </div>

                <div class="flex items-center mx-2 justify-end px-4 py-3 bg-gray-50 text-right sm:px-6 shadow-md rounded-bl-2xl rounded-br-2xl" v-if="hasActions">
                    <slot name="actions"></slot>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetSectionTitle from './SectionTitle.vue'

    export default defineComponent({
        emits: ['submitted'],

        components: {
            JetSectionTitle,
        },

        computed: {
            hasActions() {
                return !! this.$slots.actions
            }
        }
    })
</script>
