<template>
    <app-layout title="Admin">
        <div class="max-w-7xl mx-auto"> 
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 pt-3 mt-20 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="mb-1 mt-8">
                                <div class="w-full p-2 ml-2 mt-4 flex inline-flex items-center">
                                    <button @click="redirectBack()" class="bg-gray-200 p-1 rounded-full flex items-center">
                                        <div class="flex inline-flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                            </svg>
                                        </div>
                                        <span class="text-gray-500 font-semibold mx-2">Admin Home</span>
                                    </button>
                                </div>
                            </div>

                            <div class="mt-4 flex items-start justify-between">
                                <div class="flex flex-col w-full md:space-y-4">
                                    <div class="pb-24 px-4 md:px-6">
                                        <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
                                            Olá, {{ $page.props.user.name }}
                                        </h1>
                                        <h2 class="text-md mt-2 text-gray-400">
                                            Aqui está o painel atualizado da Suitless:
                                        </h2>

                                        <!-- Cards -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 my-4">
                                            <!-- Users -->
                                            <div class="w-full">
                                                <div class="shadow-md rounded-2xl px-4 py-6 w-full bg-white dark:bg-gray-700 relative">
                                                    <p class="text-sm w-max text-gray-700 dark:text-white font-semibold border-b border-gray-200">
                                                        Usuários
                                                    </p>
                                                    <div class="flex items-end space-x-2 my-6">
                                                        <p class="text-5xl text-black dark:text-white font-bold">
                                                            {{ $page.props.data.users.total }}
                                                        </p>
                                                        <!-- <span class="text-green-500 text-xl font-bold flex items-center">
                                                            <svg width="20" fill="currentColor" height="20" class="h-3" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                </path>
                                                            </svg>
                                                            22%
                                                        </span> -->
                                                    </div>
                                                    <div class="dark:text-white">
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Na fila de espera
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                {{ $page.props.data.users.withoutAccess }}
                                                                <!-- <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span> -->
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Com acesso
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                {{ $page.props.data.users.withAccess }}
                                                                <!-- <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span> -->
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Com ideias
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                {{ $page.props.data.users.withIdeas }}
                                                                <!-- <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span> -->
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Sem ideias
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                {{ $page.props.data.users.total - $page.props.data.users.withIdeas }}
                                                                <!-- <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span> -->
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Procurando ideias
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                {{ $page.props.data.users.lookingForIdeas }}
                                                                <!-- <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span> -->
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Procurando pessoas
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                {{ $page.props.data.users.lookingForPeople }}
                                                                <!-- <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span> -->
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center text-sm space-x-12 md:space-x-24 justify-between">
                                                            <p>
                                                                Procurando ideias e pessoas
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                {{ $page.props.data.users.lookingForBoth }}
                                                                <!-- <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span> -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Ideas Created -->
                                            <div class="w-full">
                                                <div class="shadow-md rounded-2xl px-4 py-6 w-full bg-white dark:bg-gray-700 relative">
                                                    <p class="text-sm w-max text-gray-700 dark:text-white font-semibold border-b border-gray-200">
                                                        Ideias Criadas
                                                    </p>
                                                    <div class="flex items-end space-x-2 my-6">
                                                        <p class="text-5xl text-black dark:text-white font-bold">
                                                            12
                                                        </p>
                                                        <span class="text-green-500 text-xl font-bold flex items-center">
                                                            <svg width="20" fill="currentColor" height="20" class="h-3" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                </path>
                                                            </svg>
                                                            22%
                                                        </span>
                                                    </div>
                                                    <div class="dark:text-white">
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Públicas
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                13
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    12%
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Privadas
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                45
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center text-sm space-x-12 md:space-x-24 justify-between">
                                                            <p>
                                                                Média de interessados/ideia
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                45
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Partnerships -->
                                            <div class="w-full">
                                                <div class="shadow-md rounded-2xl px-4 py-6 w-full bg-white dark:bg-gray-700 relative">
                                                    <p class="text-sm w-max text-gray-700 dark:text-white font-semibold border-b border-gray-200">
                                                        Parcerias Feitas
                                                    </p>
                                                    <div class="flex items-end space-x-2 my-6">
                                                        <p class="text-5xl text-black dark:text-white font-bold">
                                                            12
                                                        </p>
                                                        <span class="text-green-500 text-xl font-bold flex items-center">
                                                            <svg width="20" fill="currentColor" height="20" class="h-3" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                </path>
                                                            </svg>
                                                            22%
                                                        </span>
                                                    </div>
                                                    <div class="dark:text-white">
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Entre usuários sem ideias
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                13
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    12%
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Entre usuários com ideias
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                13
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    12%
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center text-sm space-x-12 md:space-x-24 justify-between">
                                                            <p>
                                                                Entre usuários com ideias e usuários sem ideias
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                45
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Most Visited Page -->
                                            <div class="w-full">
                                                <div class="shadow-md rounded-2xl px-4 py-6 w-full bg-white dark:bg-gray-700 relative">
                                                    <p class="text-sm w-max text-gray-700 dark:text-white font-semibold border-b border-gray-200">
                                                        Página mais visitada
                                                    </p>
                                                    <div class="flex items-end space-x-2 my-6">
                                                        <p class="text-3xl text-black dark:text-white font-bold">
                                                            Minhas Ideias
                                                        </p>
                                                        <span class="text-green-500 text-xl font-bold flex items-center">
                                                            <svg width="20" fill="currentColor" height="20" class="h-3" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                </path>
                                                            </svg>
                                                            22%
                                                        </span>
                                                    </div>
                                                    <div class="dark:text-white">
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Minhas Ideias
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                13
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    12%
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Home
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                45
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Meu Peril
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                45
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Perfil de um Usuário
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                45
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center mb-2 pb-2 text-sm space-x-12 md:space-x-24 justify-between border-b border-gray-200">
                                                            <p>
                                                                Ver Ideia
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                45
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center text-sm space-x-12 md:space-x-24 justify-between">
                                                            <p>
                                                                Chat
                                                            </p>
                                                            <div class="flex items-end text-xs">
                                                                45
                                                                <span class="flex items-center">
                                                                    <svg width="20" fill="currentColor" height="20" class="h-3 text-green-500" viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M1675 971q0 51-37 90l-75 75q-38 38-91 38-54 0-90-38l-294-293v704q0 52-37.5 84.5t-90.5 32.5h-128q-53 0-90.5-32.5t-37.5-84.5v-704l-294 293q-36 38-90 38t-90-38l-75-75q-38-38-38-90 0-53 38-91l651-651q35-37 90-37 54 0 91 37l651 651q37 39 37 91z">
                                                                        </path>
                                                                    </svg>
                                                                    41%
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import moment from 'moment';
    import { Inertia } from '@inertiajs/inertia';
    // import { VueFlow, Elements } from '@braks/vue-flow';

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
        },

        props: {
            data: Object,
        },

        methods: {
            redirectBack: function() {
                Inertia.get(route('admin.index'))
            },

            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - H:m:ss");
                }
            },
        },
    })
</script>
