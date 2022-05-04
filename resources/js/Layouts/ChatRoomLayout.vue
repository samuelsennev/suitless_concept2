<template>
    <slot></slot>
</template>

<script>
import { defineComponent } from 'vue'

export default defineComponent({
    props: {
        roomFound: Object,
    },

    mounted(){
        Echo.join(`chat.room.${this.roomFound.key}`)
    }
})
</script>