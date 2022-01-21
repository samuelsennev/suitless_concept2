<template>
    <app-layout title="Admin">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Administração / Todos os usuários sem accesso ao site (fila de espera)
            </h2>
        </template>

        <div class="py-12 mx-2">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl rounded-lg">
                    <div>
                        <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                            <div>
                                <jet-application-logo class="block h-12 w-auto" />
                            </div>

                            <div class="mt-8 text-2xl">
                                Administrativo
                            </div>

                            <div class="mt-3 grid grid-cols-3">
                                
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </app-layout>
</template>

<script>
    import { defineComponent } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
        },
    })
</script>
