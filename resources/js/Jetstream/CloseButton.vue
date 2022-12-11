<template>
    <button :type="type"
        class="inline-flex items-center p-2 bg-gray-100
        border border-transparent rounded-full font-semibold text-xs
        text-gray-500 hover:bg-red-500 hover:text-white
        active:bg-gray-900 focus:outline-none disabled:opacity-25 transition">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</template>

<script>
    import { defineComponent } from 'vue'

    export default defineComponent({
        props: {
            type: {
                type: String,
                default: 'submit',
            },
        }
    })
</script>
