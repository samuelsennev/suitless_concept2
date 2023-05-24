<template>
    <div class="flex items-center justify-between mb-4">
        <HeaderTop
            :authorPhoto="authorPhoto"
            :authorName="authorName"
            :createdAt="createdAt"
            :updatedAt="updatedAt"
            :lastSeen="$page.props.user.last_seen"
        />
        <div class="flex items-center">
            <div class="relative">
                <jet-dropdown width="48">
                    <template #trigger>
                        <button class="text-gray-200 hover:text-gray-500">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1088 1248v192q0 40-28 68t-68 28h-192q-40 0-68-28t-28-68v-192q0-40 28-68t68-28h192q40 0 68 28t28 68zm0-512v192q0 40-28 68t-68 28h-192q-40 0-68-28t-28-68v-192q0-40 28-68t68-28h192q40 0 68 28t28 68zm0-512v192q0 40-28 68t-68 28h-192q-40 0-68-28t-28-68v-192q0-40 28-68t68-28h192q40 0 68 28t28 68z">
                                </path>
                            </svg>
                        </button>
                    </template>

                    <template #content>
                        <div
                            class="absolute z-10 w-60 p-2 bg-white rounded-2xl shadow-md ring-1 ring-gray-100"
                            style="right: -7px; top: -1px">
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                Sua experiência
                            </div>
                            <div class="grid grid-cols-1 px-4 pb-3">
                                <button @click="$emit('edit')" class="w-full pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-gray-200 border-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                    <p class="ml-2 my-2">Editar</p>
                                </button>
                                <div class="mt-3 rounded-2xl text-base border-none">
                                    <button @click="$emit('destroy')" class="w-full p-2 pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-red-500 hover:text-white border-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <p class="ml-2">Apagar</p>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </jet-dropdown>
            </div>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetDropdown from '@/Jetstream/Dropdown'
    import HeaderTop from './Top.vue'

    export default defineComponent({
        components: {
            JetDropdown,
            HeaderTop
        },
        props: {
            authorPhoto: {
                type: String,
                required: true
            },
            authorName: {
                type: String,
                required: true
            },
            createdAt: {
                type: String,
                required: true
            },
            updatedAt: {
                type: String,
                required: true
            },
        },
        emits: ['edit', 'destroy'],
    })
</script>
