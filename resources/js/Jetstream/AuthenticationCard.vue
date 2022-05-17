<template>
    <div class="min-h-screen flex flex-col justify-center items-center pt-6 bg-gray-100">
        <div class="opacity-0" id="logo">
            <slot name="logo"/>
        </div>

        <div class="opacity-0 w-full sm:max-w-sm mt-6" id="auth_card">
            <div class="mx-4 px-6 py-4 bg-white shadow-md overflow-hidden rounded-2xl">
                <slot />
            </div>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'

    export default defineComponent({
        beforeUnmount(){
            document.getElementById('logo').classList.remove('transform', 'opacity-100', 'duration-1000')
            document.getElementById('auth_card').classList.remove('transform', 'opacity-100', 'duration-1000')
        },

        mounted(){
            setTimeout(() => {
                document.getElementById('logo').classList.add('transform', 'opacity-100', 'duration-1000')
            }, 500)

            setTimeout(() => {
                document.getElementById('auth_card').classList.add('transform', 'opacity-100', 'duration-1000')
            }, 1500)
        }
    })
</script>
