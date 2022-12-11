<template>
    <div class="shadow-md rounded-2xl p-3 bg-white hidden opacity-0 transition duration-500 ease-in-out" id="addOccupationAreaForm">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                <div class="flex flex-col">
                    <p class="font-bold text-md text-black ml-2">
                        Time Suitless
                    </p>
                    <span class="text-sm text-gray-500 ml-2">
                        Assistente Virtual
                    </span>
                </div>
            </div>
        </div>
        <div class="flex items-center px-1 mt-3">
            <slot />
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue';
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo';

    export default defineComponent ({
        components: {
            JetApplicationLogo,
        },
    })
</script>
