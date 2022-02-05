<template>
    <button :type="type" 
        class="inline-flex items-center px-4 py-2 bg-suitless-orange 
        border border-transparent rounded-lg font-semibold text-xs 
        text-white uppercase tracking-widest hover:bg-gray-100 
        hover:text-gray-500 active:bg-gray-900 focus:outline-none 
        focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
        <slot></slot>
    </button>
</template>

<style>
.bg-suitless-orange {
    background-color: #FF7247;
}
.bg-suitless-heavy-orange {
    background-color: #ff6131;
}
.text-suitless-orange {
    color: #FF7247
}
</style>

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
