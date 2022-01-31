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
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                <p class="ml-2 my-2">Meu perfil</p>
                                            </jet-nav-link>

                                            <jet-nav-link :href="route('profile.show')" :active="route().current('profile.show')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                <p class="ml-2 my-2">Configurações</p>
                                            </jet-nav-link>

                                            <jet-nav-link :href="route('api-tokens.index')" v-if="$page.props.jetstream.hasApiFeatures" :active="route().current('api-tokens.index')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <p class="ml-2 my-2">API Tokens</p>
                                            </jet-nav-link>

                                            <div class="my-3 border-t border-gray-100"></div>

                                            <!-- Authentication -->
                                            <form @submit.prevent="logout">
                                                <button type="submit" class="w-full flex inline-flex p-2 rounded-2xl text-gray-600 text-base hover:bg-red-400 hover:text-white border-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                    </svg>
                                                    <p class="ml-2">Sair</p>
                                                </button>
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
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                </svg>
                                                <p class="ml-2 my-2">Admin</p>
                                            </jet-nav-link>
                                            <jet-nav-link :href="route('home')" :active="route().current('home')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                                </svg>
                                                <p class="ml-2 my-2">Home</p>
                                            </jet-nav-link>
                                            <jet-nav-link :href="route('find-partners')" :active="route().current('find-partners')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                </svg>
                                                <p class="ml-2 my-2">Encontrar</p>
                                            </jet-nav-link>
                                            <jet-nav-link :href="route('show-partners')" :active="route().current('show-partners')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                </svg>
                                                <p class="ml-2 my-2">Parcerias</p>
                                                <span v-if="$page.props.user.partner_notifications" class="ml-2 w-2 h-2 rounded-full" style="background-color: #FF7247"></span>
                                            </jet-nav-link>
                                            <jet-nav-link :href="route('chat')" :active="route().current('chat')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                                                </svg>
                                                <p class="ml-2 my-2">Conversas</p>
                                                <span v-if="$page.props.user.chat_notifications" class="ml-2 w-2 h-2 bg-white rounded-full" style="background-color: #FF7247"></span>
                                            </jet-nav-link>
                                            <jet-nav-link :href="route('get-suggestionsPage')" :active="route().current('get-suggestionsPage')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                                </svg>
                                                <p class="ml-2 my-2">Sugestões</p>
                                            </jet-nav-link>
                                        </div>
                                    </template>
                                </jet-dropdown>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Menu -->
                    <!-- <div :class="{'block': showingNavigationDropdown, 'hidden': ! showingNavigationDropdown}">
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
                    </div> -->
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