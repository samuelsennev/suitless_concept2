<template>
    <div>
        <Head :title="title"/>

        <jet-banner />

        <div class="min-h-screen bg-gray-100">
            <nav class="border-b border-gray-100 relative" style="background-color: #FF7247" id="navbar">
                <!-- Primary Navigation Menu -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="flex-shrink-0 flex items-center">
                                <Link :href="route('home')">
                                    <jet-application-mark class="block h-12 w-auto" />
                                </Link>
                            </div>
                        </div>

                        <div class="flex items-center justify-end">
                            <!-- Teams Dropdown -->
                            <div class="ml-3 relative">
                                <jet-dropdown align="right" width="60" v-if="$page.props.jetstream.hasTeamFeatures">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:bg-gray-50 hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition">
                                                {{ $page.props.user.current_team.name }}

                                                <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <div class="w-60">
                                            <!-- Team Management -->
                                            <template v-if="$page.props.jetstream.hasTeamFeatures">
                                                <div class="block px-4 py-2 text-xs text-gray-400">
                                                    Manage Team
                                                </div>

                                                <!-- Team Settings -->
                                                <jet-dropdown-link :href="route('teams.show', $page.props.user.current_team)">
                                                    Team Settings
                                                </jet-dropdown-link>

                                                <jet-dropdown-link :href="route('teams.create')" v-if="$page.props.jetstream.canCreateTeams">
                                                    Create New Team
                                                </jet-dropdown-link>

                                                <div class="border-t border-gray-100"></div>

                                                <!-- Team Switcher -->
                                                <div class="block px-4 py-2 text-xs text-gray-400">
                                                    Switch Teams
                                                </div>

                                                <template v-for="team in $page.props.user.all_teams" :key="team.id">
                                                    <form @submit.prevent="switchToTeam(team)">
                                                        <jet-dropdown-link as="button">
                                                            <div class="flex items-center">
                                                                <svg v-if="team.id == $page.props.user.current_team_id" class="mr-2 h-5 w-5 text-green-400" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                                <div>{{ team.name }}</div>
                                                            </div>
                                                        </jet-dropdown-link>
                                                    </form>
                                                </template>
                                            </template>
                                        </div>
                                    </template>
                                </jet-dropdown>
                            </div>

                            <!-- Settings Dropdown -->
                            <div class="ml-3 relative">
                                <jet-dropdown align="right" width="48">
                                    <template #trigger>
                                        <button v-if="$page.props.jetstream.managesProfilePhotos" class="flex text-sm border-2 border-white rounded-full focus:outline-none focus:border-gray-300">
                                            <img class="h-12 w-12 rounded-full object-cover shrink-0" :src="$page.props.user.profile_photo_url" :alt="$page.props.user.name" />
                                        </button>

                                        <span v-else class="inline-flex rounded-md">
                                            <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                                                {{ $page.props.user.name }}

                                                <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <!-- Account Management -->
                                        <div class="block px-4 py-2 text-xs text-gray-400">
                                            Administrar conta
                                        </div>
                                        
                                        <div class="grid grid-cols-1 px-4 pb-3">
                                            <jet-nav-link :href="route('my-profile')" :active="route().current('my-profile')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <p class="ml-2 my-2">Meu perfil</p>
                                            </jet-nav-link>

                                            <jet-nav-link :href="route('profile.show')" :active="route().current('profile.show')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <p class="ml-2 my-2">Configurações</p>
                                            </jet-nav-link>

                                            <jet-nav-link :href="route('api-tokens.index')" v-if="$page.props.jetstream.hasApiFeatures" :active="route().current('api-tokens.index')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <p class="ml-2 my-2">API Tokens</p>
                                            </jet-nav-link>

                                            <div class="my-3 border-t border-gray-100"></div>

                                            <!-- Authentication -->
                                            <form @submit.prevent="logout">
                                                <jet-nav-link as="button" class="w-full p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                    <p class="ml-2 my-2">Sair</p>
                                                </jet-nav-link>
                                            </form>
                                        </div>
                                    </template>
                                </jet-dropdown>
                            </div>

                            <!-- Hamburger -->
                            <div class="ml-3 relative">
                                <!-- <button @click="showingNavigationDropdown = ! showingNavigationDropdown" class="h-12 w-12 inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-500 focus:outline-none focus:bg-gray-500 focus:text-gray-500 transition">
                                    <svg class="h-6 w-6" stroke="white" fill="none" viewBox="0 0 24 24">
                                        <path :class="{'hidden': showingNavigationDropdown, 'inline-flex': ! showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                        <path :class="{'hidden': ! showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button> -->

                                <jet-dropdown align="right" width="48">
                                    <template #trigger>
                                        <button class="h-12 w-12 inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-500 focus:outline-none focus:bg-gray-500 focus:text-gray-500 transition">
                                            <svg class="h-6 w-6" stroke="white" fill="none" viewBox="0 0 24 24">
                                                <path :class="{'hidden': showingNavigationDropdown, 'inline-flex': ! showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                                <path :class="{'hidden': ! showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </template>

                                    <template #content>
                                        <!-- Account Management -->
                                        <div class="block px-4 py-2 text-xs text-gray-400">
                                            Páginas
                                        </div>

                                        <div class="grid grid-cols-1 px-4 pb-3">
                                            <jet-nav-link v-if="$page.props.user.isAdmin == 1" :href="route('admin.index')" :active="route().current('admin.index')" class="p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <p class="ml-2 my-2">Admin</p>
                                            </jet-nav-link>
                                            <jet-nav-link :href="route('home')" :active="route().current('home')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <p class="ml-2 my-2">Home</p>
                                            </jet-nav-link>
                                            <jet-nav-link :href="route('find-partners')" :active="route().current('find-partners')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <p class="ml-2 my-2">Encontrar</p>
                                            </jet-nav-link>
                                            <jet-nav-link :href="route('show-partners')" :active="route().current('show-partners')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <p class="ml-2 my-2">Parcerias</p>
                                                <span v-if="$page.props.user.partner_notifications" class="ml-2 w-2 h-2 rounded-full" style="background-color: #FF7247"></span>
                                            </jet-nav-link>
                                            <jet-nav-link :href="route('chat')" :active="route().current('chat')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <p class="ml-2 my-2">Conversas</p>
                                                <span v-if="$page.props.user.chat_notifications" class="ml-2 w-2 h-2 bg-white rounded-full" style="background-color: #FF7247"></span>
                                            </jet-nav-link>
                                            <jet-nav-link :href="route('get-suggestionsPage')" :active="route().current('get-suggestionsPage')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <p class="ml-2 my-2">Sugestões</p>
                                            </jet-nav-link>
                                        </div>
                                    </template>
                                </jet-dropdown>
                            </div>
                        </div>
                    </div>
                    <!-- Navigation Menu -->
                    <div :class="{'block': showingNavigationDropdown, 'hidden': ! showingNavigationDropdown}">
                        <nav 
                            class="absolute z-10 -mt-px mr w-80 bg-white text-gray-500 rounded-l-2xl rounded-b-2xl shadow-lg p-3" style="right: 0">
                            <div class="pt-2 pb-3 space-y-1">
                                <div class="flex items-center">
                                    <span class="font-semibold text-lg text-black p-2">Páginas</span>
                                </div>
                                <div class="my-2 border-b border-gray-100"></div>
                                <div class="grid grid-cols-1">
                                    <jet-nav-link v-if="$page.props.user.isAdmin == 1" :href="route('admin.index')" :active="route().current('admin.index')" class="text-base">
                                        Admin
                                    </jet-nav-link>
                                    <jet-nav-link :href="route('home')" :active="route().current('home')" class="mt-2 text-base">
                                        Home
                                    </jet-nav-link>
                                    <jet-nav-link :href="route('find-partners')" :active="route().current('find-partners')" class="mt-2 text-base">
                                        Encontrar
                                    </jet-nav-link>
                                    <jet-nav-link :href="route('show-partners')" :active="route().current('show-partners')" class="mt-2 text-base">
                                        Parcerias
                                        <span v-if="$page.props.user.partner_notifications" class="ml-2 w-2 h-2 rounded-full" style="background-color: #FF7247"></span>
                                    </jet-nav-link>
                                    <jet-nav-link :href="route('chat')" :active="route().current('chat')" class="mt-2 text-base">
                                        Conversas
                                        <span v-if="$page.props.user.chat_notifications" class="ml-2 w-2 h-2 bg-white rounded-full" style="background-color: #FF7247"></span>
                                    </jet-nav-link>
                                    <jet-nav-link :href="route('get-suggestionsPage')" :active="route().current('get-suggestionsPage')" class="mt-2 text-base">
                                        Sugestões
                                    </jet-nav-link>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            <header class="bg-white shadow" v-if="$slots.header" id="header">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <slot name="header"></slot>
                </div>
            </header>

            <!-- Page Content -->
            <main>
                <slot></slot>
            </main>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetApplicationMark from '@/Jetstream/ApplicationMark.vue'
    import JetBanner from '@/Jetstream/Banner.vue'
    import JetDropdown from '@/Jetstream/Dropdown.vue'
    import JetDropdownLink from '@/Jetstream/DropdownLink.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetResponsiveNavLink from '@/Jetstream/ResponsiveNavLink.vue'
    import { Head, Link } from '@inertiajs/inertia-vue3';

    export default defineComponent({
        props: {
            title: String,
        },

        components: {
            Head,
            JetApplicationMark,
            JetBanner,
            JetDropdown,
            JetDropdownLink,
            JetNavLink,
            JetResponsiveNavLink,
            Link,
        },

        data() {
            return {
                showingNavigationDropdown: false,
            }
        },

        methods: {
            switchToTeam(team) {
                this.$inertia.put(route('current-team.update'), {
                    'team_id': team.id
                }, {
                    preserveState: false
                })
            },

            logout() {
                this.$inertia.post(route('logout'));
            },
        },

        mounted() {
            axios.get(route('api.getChatNotification', this.$page.props.user.id)).then(response => {
                if(response.data != ""){
                    this.$page.props.user.chat_notifications = true
                }
            })

            axios.get(route('api.getPartnerNotification', this.$page.props.user.id)).then(response => {
                if(response.data != ""){
                    this.$page.props.user.partner_notifications = true
                }
            })
        }
    })
</script>