<template>
    <app-layout title="Pesquisar">
        <div class="max-w-lg mx-auto">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 mt-20 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-9 mx-2">
                                <div v-if="this.$page.props.user.experiences == [] && this.$page.props.user.occupation_areas == []" 
                                class="w-full bg-white p-4 rounded-2xl shadow-md mt-4">
                                    <p class="text-gray-500">Adicione no seu perfil as suas experiências e certificados!</p>
                                    <p class="text-gray-500 my-2">Assim, outras pessoas poderão te econtrar com mais facilidade ;)</p>
                                    <jet-nav-link :href="route('my-profile')" class="w-full items-center">
                                        <div class="w-full bg-gray-100 text-center rounded-2xl shadow-md p-2 hover:bg-gray-300 font-semibold">Adicionar</div>
                                    </jet-nav-link> 
                                </div>
                                <!-- Search Form -->
                                <search-form :last_search="last_search"></search-form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </app-layout>
</template>

<script>
    import { defineComponent } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import SuitlessMessageCard from '../Components/SuitlessMessageCard.vue'
    import UserCard from '../Components/UserCard.vue'
    import SearchForm from '../Components/SearchForm.vue'

    export default defineComponent({
        components: {
            AppLayout,
            JetNavLink,
            SuitlessMessageCard,
            UserCard,
            SearchForm,
        },

        props: {
            last_search: Object
        },
    })
</script>