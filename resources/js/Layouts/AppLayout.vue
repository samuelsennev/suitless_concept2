<template>
    <div>
        <Head :title="title"/>

        <jet-banner />

        <div class="min-h-screen bg-gray-100">
            <nav class="border-b border-gray-300 shadow-sm w-full fixed z-20" style="background-color: #FF7247" id="navbar">
                <!-- Primary Navigation Menu -->
                <div class="max-w-screen lg:mx-20 px-2">
                    <div class="flex justify-between h-16">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="flex-shrink-0 flex items-center">
                                <Link :href="route('home')">
                                    <jet-application-mark class="block h-12 w-auto" />
                                </Link>
                            </div>
                        </div>

                        <form v-on:submit.prevent="navSearch()" class="w-8/12 lg:w-4/12 flex items-center text-md hover:cursor-pointer">
                            <div class="w-full inline-flex rounded-full">
                                <!-- <div class="bg-white rounded-l-full">
                                </div> -->
                                <div class="w-full rounded-full bg-white flex items-center">
                                    <div class="py-2 px-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="#6b7280">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <input class="w-full border-transparent focus:border-transparent focus:ring-0 rounded-full bg-white" type="text" v-model="searchForm.busca"  name="busca" id="busca" placeholder="Sua pesquisa" required>
                                    <button type="submit" class="w-2/12 h-full rounded-r-full hover:cursor-pointer">
                                        <svg class="w-6 h-6 float-right mr-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="flex items-center">
                            <!-- Teams Dropdown -->
                            <div class="relative">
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
                            <div class="relative">
                                <jet-dropdown width="48">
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
                                        <nav 
                                            class="absolute z-10 w-60 p-2 bg-white rounded-2xl shadow-xl overflow-y-scroll ring-1 ring-gray-100" 
                                            style="height: 500px; right: -7px; top: -1px">
                                            <div class="block px-4 py-2 text-xs text-gray-400">
                                                Notificações
                                            </div>
                                            <div class="block px-4 py-2 mb-2 text-gray-500">
                                                <div class="w-full grid grid-cols-3 flex items-center">
                                                    <div class="mx-auto">
                                                        <jet-nav-link :href="route('show-partners')" class="py-2 px-4 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                                            </svg>
                                                            <span v-if="$page.props.user.partner_notifications" class="ml-2 w-2 h-2 rounded-full" style="background-color: #FF7247"></span>
                                                        </jet-nav-link>
                                                    </div>
                                                    <div class="mx-auto">
                                                        <jet-nav-link :href="route('chat')" class="py-2 px-4 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                                                            </svg>
                                                            <span v-if="$page.props.user.chat_notifications" class="ml-2 w-2 h-2 bg-white rounded-full" style="background-color: #FF7247"></span>
                                                        </jet-nav-link>
                                                    </div>
                                                    <div class="mx-auto">
                                                        <jet-nav-link :href="route('chat')" class="py-2 px-4 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                                            </svg>
                                                            <span v-if="$page.props.user.feed_notifications" class="ml-2 w-2 h-2 bg-white rounded-full" style="background-color: #FF7247"> {{ $page.props.user.notificationCounter }} </span>
                                                        </jet-nav-link>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr class="bg-gray-100 mb-4">

                                            <div class="block px-4 py-2 text-xs text-gray-400">
                                                Páginas
                                            </div>

                                            <div class="grid grid-cols-1 px-4 pb-3">
                                                <jet-nav-link v-if="$page.props.user.isAdmin == 1" :href="route('admin.index')" :active="route().current('admin.index')" class="p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                    </svg>
                                                    <p class="ml-2 my-2">Admin</p>
                                                </jet-nav-link>
                                                <jet-nav-link :href="route('home')" :active="route().current('home')" class="mt-3 p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                                    </svg>
                                                    <p class="ml-2 my-2">Home</p>
                                                </jet-nav-link>
                                                <jet-nav-link :href="route('find-partners')" :active="route().current('find-partners')" class="mt-3 p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                    </svg>
                                                    <p class="ml-2 my-2">Encontrar</p>
                                                </jet-nav-link>
                                                <jet-nav-link :href="route('show-partners')" :active="route().current('show-partners')" class="mt-3 p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                    </svg>
                                                    <p class="ml-2 my-2">Minhas parcerias</p>
                                                </jet-nav-link>
                                                <jet-nav-link class="mt-3 p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                                    </svg>
                                                    <p class="ml-2 my-2">Fóruns (Soon)</p>
                                                </jet-nav-link>
                                                <jet-nav-link :href="route('get-suggestionsPage')" :active="route().current('get-suggestionsPage')" class="mt-3 p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                                    </svg>
                                                    <p class="ml-2 my-2">Sugestões</p>
                                                </jet-nav-link>
                                            </div>

                                            <hr class="bg-gray-100 mb-4">

                                            <!-- Account Management -->
                                            <div class="block px-4 py-2 text-xs text-gray-400">
                                                Administrar conta
                                            </div>
                                            
                                            <div class="grid grid-cols-1 px-4 pb-3">
                                                <jet-nav-link :href="route('my-profile')" :active="route().current('my-profile')" class="mt-3 p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                    </svg>
                                                    <p class="ml-2 my-2">Meu perfil</p>
                                                </jet-nav-link>

                                                <jet-nav-link :href="route('my-ideas')" :active="route().current('my-ideas')" class="mt-3 p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                                    </svg>
                                                    <p class="ml-2 my-2">Minhas Ideias</p>
                                                </jet-nav-link>

                                                <jet-nav-link :href="route('profile.show')" :active="route().current('profile.show')" class="mt-3 p-1 pl-3 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    <p class="ml-2 my-2">Configurações</p>
                                                </jet-nav-link>

                                                <jet-nav-link :href="route('api-tokens.index')" v-if="$page.props.jetstream.hasApiFeatures" :active="route().current('api-tokens.index')" class="mt-3 p-2 rounded-2xl text-base hover:bg-gray-200 border-none">
                                                    <p class="ml-2 my-2">API Tokens</p>
                                                </jet-nav-link>

                                                <!-- Authentication -->
                                                <form @submit.prevent="logout" class="mt-3 rounded-2xl text-base border-none">
                                                    <button type="submit" class="w-full p-2 pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-red-400 hover:text-white border-none">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                        </svg>
                                                        <p class="ml-2">Sair</p>
                                                    </button>
                                                </form>
                                            </div>
                                        </nav>
                                    </template>
                                </jet-dropdown>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            <header class="pt-16 bg-white shadow w-full" v-if="$slots.header" id="header">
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

                searchForm: this.$inertia.form({
                    busca: ''
                })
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

            navSearch: function(){
                this.searchForm.busca = document.getElementById('busca').value

                this.searchForm.get(route('find-partners', {'busca': this.searchForm.busca}), {
                    preserveScroll: true,
                    onSuccess: () => this.searchForm.reset(),
                });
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