<template>
    <div class="flex items-center justify-between space-x-12">
        <div class="flex flex-col">
            <span class="font-bold text-lg text-black ml-2">
                {{ course }}
            </span>
            <span class="text-sm text-gray-500 ml-2">
                {{ locale }} - {{ graduationDate }}
            </span>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'

    export default defineComponent({
        props: {
            course: {
                type: String,
                required: true
            },
            locale: {
                type: String,
                required: true
            },
            graduationDate: {
                type: String,
                required: true
            },
        },
    })
</script>
