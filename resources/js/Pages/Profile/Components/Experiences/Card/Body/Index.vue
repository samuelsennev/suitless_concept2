<template>
    <div class="flex items-center justify-between space-x-12">
        <div class="flex flex-col">
            <span class="font-bold text-lg text-black ml-2">
                {{ experience }}
            </span>
            <span class="text-sm text-gray-500 ml-2">
                {{ locale }} - {{ experienceDate }}
            </span>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'

    export default defineComponent({
        props: {
            experience: {
                type: String,
                required: true
            },
            locale: {
                type: String,
                required: true
            },
            experienceDate: {
                type: String,
                required: true
            },
        },
    })
</script>
