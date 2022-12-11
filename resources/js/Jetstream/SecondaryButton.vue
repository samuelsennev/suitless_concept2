<template>
    <button :type="type"
        class="
            inline-flex items-center px-4 py-2 bg-gray-100
            rounded-md font-semibold text-xs text-gray-500
            uppercase tracking-widest shadow-sm hover:text-gray-900 hover:bg-gray-200
            focus:outline-none active:text-gray-800 active:bg-gray-50
            disabled:opacity-25 transition">
                <slot></slot>
    </button>
</template>

<script>
    import { defineComponent } from 'vue'

    export default defineComponent({
        props: {
            type: {
                type: String,
                default: 'button',
            },
        }
    })
</script>
