<template>
    <button :type="type"
        class="inline-flex items-center px-4 py-2 bg-suitless-orange
        border border-transparent rounded-lg font-semibold text-xs
        text-white uppercase tracking-widest hover:bg-suitless-orange-light
        active:bg-gray-900 focus:outline-none disabled:opacity-25 transition">
        <slot></slot>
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
