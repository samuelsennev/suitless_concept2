<template>
    <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                <div class="flex flex-col">
                    <p class="font-bold text-md text-black dark:text-white ml-2">
                        Time Suitless
                    </p>
                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                        Assistente Virtual
                    </span>
                </div>
            </div>
        </div>
        <div class="flex items-center">
            <span class="mt-4 px-1 text-base text-gray-500">{{ message }}</span>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'

    export default defineComponent({
        components: {
            JetApplicationLogo
        },

        props: {
            message: { type: String }
        }
    })
</script>