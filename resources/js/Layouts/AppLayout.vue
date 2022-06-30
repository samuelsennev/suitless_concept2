<template>
    <div>
        <Head :title="title"/>

        <jet-banner />

        <div class="min-h-screen bg-gray-100">
            <nav class="border-b border-gray-300 shadow-sm w-full fixed z-20" style="background-color: #FF7247" id="navbar">

                <!-- Notification Banner -->
                <div class="mx-3">
                    <div class="max-w-lg mx-auto relative">
                        <div @click="gotToNotificationDestination()"
                        class="w-full my-2 rounded-2xl shadow-sm absolute z-20 bg-gray-100 hover:cursor-pointer border border-gray-200 p-3" 
                        style="top: -100px;"
                        id="notification_banner">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <img class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0" id="notification_user_from_photo">
                                    <div class="flex flex-col">
                                        <div class="w-full ml-1">
                                            <p class="font-semibold text-base text-black mx-1" id="notification_content"></p>
                                        </div>
                                        <div class="w-full ml-1">
                                            <p class="hidden text-gray-500 text-sm mx-1" id="notification_content_assigned"></p>
                                        </div>
                                        <span class="text-xs md:text-sm text-indigo-600 dark:text-white ml-2 font-bold" id="notification_sent_at"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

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

                            <!-- Notification icons -->
                            <div class="w-full grid grid-cols-3 flex items-center" id="notification_icons">
                                <div class="mx-2 flex inline-flex shadow-md rounded-full">
                                    <jet-nav-link :href="route('show-received-invites')" class="w-10 py-2 rounded-full bg-white shadow-lg text-base focus:bg-gray-200 border-none">
                                        <div class="w-full flex inline-flex justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    </jet-nav-link>
                                    <div v-if="user.partnership_notifications > 0" class="fixed z-10 ml-7 shadow-lg w-5 h-5 bg-red-500 rounded-full"> 
                                        <p class="w-full text-center text-white text-sm font-semibold">{{ user.partnership_notifications }}</p> 
                                    </div>
                                </div>
                                <div class="mx-2 flex inline-flex shadow-md rounded-full">
                                    <jet-nav-link :href="route('web.chatRoomsPage')" class="w-10 py-2 rounded-full bg-white shadow-xl text-base focus:bg-gray-200 border-none">
                                        <div class="w-full flex inline-flex justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                                            </svg>
                                        </div>
                                    </jet-nav-link>
                                    <div v-if="user.chat_notifications > 0" class="fixed z-10 ml-7 shadow-xl w-5 h-5 bg-red-500 rounded-full"> 
                                        <p class="w-full text-center text-white text-sm font-semibold">{{ user.chat_notifications }}</p> 
                                    </div>
                                </div>
                                <div class="mx-2 flex inline-flex shadow-md rounded-full">
                                    <jet-nav-link :href="route('get-notificationsPage')" class="w-10 py-2 rounded-full bg-white shadow-xl text-base focus:bg-gray-200 border-none">
                                        <div class="w-full flex inline-flex justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                            </svg>
                                        </div>
                                    </jet-nav-link>
                                    <div v-if="user.feed_notifications > 0" class="fixed z-10 ml-7 shadow-lg w-5 h-5 bg-red-500 rounded-full"> 
                                        <p class="w-full text-center text-white text-sm font-semibold">{{ user.feed_notifications }}</p> 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            <header class="fixed z-10 pt-16 bg-white shadow-md w-full" id="header">
                <div class="w-full z-20 bg-white h-16 bottom-0 md:top-10 lg:top-10">
                    <div class="h-full grid grid-cols-4">
                        <jet-nav-link :href="route('home')" :active="route().current('home')" class="w-full text-base focus:bg-gray-200 border-none pt-1">
                            <div class="w-full items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </jet-nav-link>
                        <jet-nav-link :href="route('my-ideas')" :active="route().current('my-ideas')" class="w-full text-base focus:bg-gray-200 border-none pt-1">
                            <div class="w-full">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </div>
                        </jet-nav-link>
                        <jet-nav-link :href="route('searchPage')" :active="route().current('searchPage')" class="w-full text-base focus:bg-gray-200 border-none pt-1">
                            <div class="w-full items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </jet-nav-link>
                        <jet-nav-link :href="route('allPages')" :active="route().current('allPages')" class="w-full text-base focus:bg-gray-200 border-none pt-1">
                            <div class="w-full items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                </svg>
                            </div>
                        </jet-nav-link>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="opacity-0 scroll-smooth" id="page_body">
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
    import { Head, Link } from '@inertiajs/inertia-vue3'
    import store from '@/store'
    import { Inertia } from '@inertiajs/inertia'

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

            gotToNotificationDestination(){
                var notification_type = document.getElementById('notification_banner').getAttribute('data-type')

                switch (notification_type){
                    case '1':
                        Inertia.get(route('get-notificationsPage'))
                        break;
                    case '2':
                        var room_key = document.getElementById('notification_banner').getAttribute('room-key')
                        Inertia.get(route('web.chatRoom', room_key))
                        break;
                    case '3':
                        Inertia.get(route('show-received-invites'))
                        break;
                }
            },

            logout() {
                this.$inertia.post(route('logout'));
            },
        },

        computed: {
            user() {
                return store.state.user;
            }
        },

        mounted(){
            setTimeout(() => {
                document.getElementById('page_body').classList.add('transform', 'opacity-100', 'duration-500')
            }, 100)
        }
    })
</script>

<style>
/* width */
::-webkit-scrollbar {
  width: 9px;
}

/* Track */
::-webkit-scrollbar-track {
  background: #f1f1f1;
}

/* Handle */
::-webkit-scrollbar-thumb {
  background: #AAA;
  border-radius: 35px;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>