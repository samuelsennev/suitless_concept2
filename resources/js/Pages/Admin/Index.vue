<template>
    <app-layout title="Admin">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Administração
            </h2>
        </template>

        <div class="pt-4 mx-2">   
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">

                    <!-- CARDS -->
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="overflow-auto pb-24 pt-2 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="mb-4">
                                <div class="w-full px-2 py-1 flex items-center font-semibold text-md text-gray-500">
                                    Informações sobre a Suitless
                                </div>
                            </div>

                            <div class="flex flex-col flex-wrap sm:flex-row ">
                                <div class="w-full xl:w-1/3">

                                    <!-- ADD ADMIN -->
                                    <div class="mb-4" id="admin">
                                        <div class="shadow-lg rounded-2xl p-4 bg-white dark:bg-gray-700 w-full">
                                            <div class="mb-2">
                                                <div class="flex flex-col">
                                                    <div class="font-bold text-md text-black dark:text-white mt-3 ml-2">
                                                        Administradores:
                                                    </div>
                                                    <div class="p-3 w-full" v-for="admin in admins" :key="admin.id">
                                                        <div class="grid grid-cols-1">
                                                            <div class="w-full mt-2">
                                                                <a href="#" class="block relative">
                                                                    <img :alt="admin.name" :src="admin.profile_photo_url" class="mx-auto object-cover rounded-full h-10 w-10 "/>
                                                                </a>
                                                            </div>
                                                            <div class="w-full text-base">
                                                                <p class="mx-auto my-auto text-center">{{ admin.name }}</p>
                                                            </div>
                                                            <div v-if="admin.id != $page.props.user.id">
                                                                <div class="w-full text-base mt-1">
                                                                    <div 
                                                                        @click="removeAdmin(admin.id)" 
                                                                        class="text-center p-1">
                                                                        <div class="mx-auto">
                                                                            <p class="block relative p-1 bg-red-200 rounded-lg text-red-400 hover:cursor-pointer hover:bg-red-600 hover:text-white">Remover</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex flex-col mb-2">
                                                <span class="font-bold text-md text-black dark:text-white ml-2">
                                                    Adicionar administrador
                                                </span>
                                                <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                    Esse novo administrador conseguirá ver todas essas informações abaixo
                                                </span>
                                            </div>
                                            <div class="w-full">
                                                <button class="w-full p-2 mt-1 shadow-md rounded-2xl bg-gray-100 inline-block text-center font-semibold" @click="addAdmin">
                                                    Adicionar
                                                </button>
                                            </div>

                                            <div class="w-full mt-2">
                                                <jet-dialog-modal :show="showAddAdminModal" @close="cancelAddAdmin">
                                                    <template #title>
                                                        Adicionar Administrador
                                                    </template>

                                                    <template #content>
                                                        Preste atenção em quem está adicionando!

                                                        <div class="mt-4">
                                                            <jet-input type="email" class="mt-1 block w-full" placeholder="Email" ref="email" v-model="addAdminForm.email" required/>

                                                            <jet-input-error :message="addAdminForm.errors.email" class="mt-2" />
                                                        </div>
                                                    </template>

                                                    <template #footer>
                                                        <jet-secondary-button @click="cancelAddAdmin">
                                                            Cancelar
                                                        </jet-secondary-button>

                                                        <jet-button class="ml-2" @click="submitAddAdminForm" :class="{ 'opacity-25': addAdminForm.processing }" :disabled="addAdminForm.processing">
                                                            Adicionar
                                                        </jet-button>
                                                    </template>
                                                </jet-dialog-modal>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- USERS WITH LOGIN ACCESS CARD -->
                                    <div class="mb-4" id="usersWithAccessCard">
                                        <div class="shadow-lg rounded-2xl p-4 bg-white dark:bg-gray-700 w-full">
                                            <div class="flex items-center justify-between mb-6">
                                                <div class="flex items-center">
                                                    <img src="../../../../public/images/default_no_gender.jpg" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                            Usuários
                                                        </span>
                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                            Com acesso ao site
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="flex items-center justify-between mb-4 space-x-12">
                                                <span class="px-2 py-1 flex items-center font-semibold text-xs rounded-md text-gray-500 bg-gray-200">
                                                    MÍNIMO
                                                </span>
                                                <span class="px-2 py-1 flex items-center font-semibold text-xs rounded-md text-red-400 bg-red-200">
                                                    MÁXIMO
                                                </span>
                                            </div>
                                            <div v-if="usersAllowedToLogin.length > 0">
                                                <div class="block m-auto">
                                                    <div>
                                                        <span class="text-sm inline-block text-gray-500 dark:text-gray-100">
                                                            Total:
                                                            <span class="text-gray-700 dark:text-white font-bold">
                                                                {{ usersAllowedToLogin[0].counter }}
                                                            </span>
                                                            /50
                                                        </span>
                                                    </div>
                                                    <div class="w-full h-2 bg-gray-200 rounded-full">
                                                        <div class="h-full text-center text-xs text-white bg-purple-500 rounded-full" :style="{'width': (usersAllowedToLogin[0].counter/50)*100 + '%'}"></div>
                                                    </div>
                                                </div>
                                                <div class="flex mt-3">
                                                    <div v-for="userAllowed in usersAllowedToLogin" :key="userAllowed.id">
                                                        <a :href="route('get-userPage', userAllowed.id)" target="_blank">
                                                            <img class="inline-block h-10 w-10 rounded-full object-cover ring-2 ring-white" :src="userAllowed.profile_photo_url" :alt="userAllowed.name"/>
                                                        </a>
                                                        <a :href="route('get-userPage', userAllowed.id)" target="_blank">
                                                            <img class="inline-block h-10 w-10 rounded-full object-cover ring-2 ring-white" :src="userAllowed.profile_photo_url" :alt="userAllowed.name"/>
                                                        </a>
                                                    </div>
                                                </div>
                                                <a :href="route('admin.users.withAccess')" class="w-full p-3 my-2 shadow-lg rounded-2xl bg-gray-100 inline-block text-center font-semibold">Ver todos</a>
                                            </div>
                                            <div v-else>
                                                <div class="block m-auto">
                                                    <div>
                                                        <span class="text-sm inline-block text-gray-500 dark:text-gray-100">
                                                            Total:
                                                            <span class="text-gray-700 dark:text-white font-bold">
                                                                0
                                                            </span>
                                                            /50
                                                        </span>
                                                    </div>
                                                    <div class="w-full h-2 bg-gray-200 rounded-full">
                                                        <div class="w-0 h-full text-center text-xs text-white bg-purple-500 rounded-full"></div>
                                                    </div>
                                                    <span class="w-full px-2 py-1 mt-3 flex items-center rounded-md bg-gray-100">
                                                        <p class="text-gray-400 font-semibold text-base mx-auto">Nenhum usuário</p>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- USERS ON REGISTER QUEUE CARD -->
                                    <div class="mb-4" id="usersWithoutAccessCard">
                                        <div class="shadow-lg rounded-2xl p-4 bg-white dark:bg-gray-700 w-full">
                                            <div class="flex items-center justify-between mb-6">
                                                <div class="flex items-center">
                                                    <img src="../../../../public/images/default_no_gender.jpg" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                            Usuários
                                                        </span>
                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                            Na fila de espera
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-if="usersOnRegisterQueue.length > 0">
                                                <div class="flex items-center justify-between mb-4 space-x-12">
                                                    <span class="px-2 py-1 flex items-center font-semibold text-xs rounded-md text-gray-500 bg-gray-200">
                                                        MÍNIMO
                                                    </span>
                                                    <span class="px-2 py-1 flex items-center font-semibold text-xs rounded-md text-red-400 bg-red-200">
                                                        MÁXIMO
                                                    </span>
                                                </div>
                                                <div class="block m-auto">
                                                    <div>
                                                        <span class="text-sm inline-block text-gray-500 dark:text-gray-100">
                                                            Total:
                                                            <span class="text-gray-700 dark:text-white font-bold">
                                                                {{ usersOnRegisterQueue[0].counter }}
                                                            </span>
                                                            /50
                                                        </span>
                                                    </div>
                                                    <div class="w-full h-2 bg-gray-200 rounded-full">
                                                        <div class="h-full text-center text-xs text-white bg-purple-500 rounded-full" :style="{'width': (usersOnRegisterQueue[0].counter/50)*100 + '%'}"></div>
                                                    </div>
                                                </div>
                                                <div class="flex mt-3 -space-x-2">
                                                    <div v-for="userOnQueue in usersOnRegisterQueue" :key="userOnQueue.id" class="flex mt-3 -space-x-2">
                                                        <a :href="route('get-userPage', userOnQueue.id)" target="_blank">
                                                            <img class="inline-block h-10 w-10 rounded-full object-cover ring-2 ring-white" :src="userOnQueue.profile_photo_url" :alt="userOnQueue.name"/>
                                                        </a>
                                                    </div>
                                                </div>
                                                <a :href="route('admin.users.withoutAccess')" class="w-full p-3 my-2 shadow-lg rounded-2xl bg-gray-100 inline-block text-center font-semibold">Ver todos</a>
                                            </div>
                                            <div v-else>
                                                <div class="flex items-center justify-between mb-4 space-x-12">
                                                    <span class="px-2 py-1 flex items-center font-semibold text-xs rounded-md text-gray-500 bg-gray-200">
                                                        MÍNIMO
                                                    </span>
                                                    <span class="px-2 py-1 flex items-center font-semibold text-xs rounded-md text-red-400 bg-red-200">
                                                        MÁXIMO
                                                    </span>
                                                </div>
                                                <div class="block m-auto">
                                                    <div>
                                                        <span class="text-sm inline-block text-gray-500 dark:text-gray-100">
                                                            Total:
                                                            <span class="text-gray-700 dark:text-white font-bold">
                                                                0
                                                            </span>
                                                            /50
                                                        </span>
                                                    </div>
                                                    <div class="w-full h-2 bg-gray-200 rounded-full">
                                                        <div class="w-0 h-full text-center text-xs text-white bg-purple-500 rounded-full"></div>
                                                    </div>
                                                    <span class="w-full px-2 py-1 mt-3 flex items-center rounded-md bg-gray-100">
                                                        <p class="text-gray-400 font-semibold text-base mx-auto">Nenhum usuário</p>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-full xl:w-1/3">

                                    <!-- GENERAL SEARCHES CARD -->
                                    <div class="mb-4 mx-0 xl:mx-4" id="generalizedSearchCard">
                                        <div class="shadow-lg rounded-2xl p-4 bg-white dark:bg-gray-700 w-full">
                                            <div v-if="user_generalized_searches.length > 0">
                                                <p class="font-bold text-md p-4 text-black dark:text-white">
                                                    Pesquisas generalizadas feitas
                                                    <span class="text-sm text-gray-500 dark:text-gray-300 dark:text-white ml-2">
                                                        ({{ user_generalized_searches[0].counter }})
                                                    </span>
                                                </p>
                                                <ul>
                                                    <li 
                                                        v-for="generalized_search in user_generalized_searches" :key="generalized_search.id" 
                                                        class="text-gray-600 dark:text-gray-200 justify-between py-3 border-b-2 border-gray-100 dark:border-gray-800">
                                                        <div class="w-full">
                                                            <img 
                                                                :src="generalized_search.profile_photo_url" 
                                                                :alt="generalized_search.user_name" 
                                                                class="mx-auto h-10 w-10 rounded-full object-cover ring-2 ring-white">
                                                        </div>
                                                        <div class="w-full text-base">
                                                            <p class="mx-auto text-center"><strong>{{ generalized_search.user_name }}</strong></p>
                                                        </div>
                                                        <div class="w-full p-2 text-base">
                                                            <p class="mx-auto text-center" style="word-wrap: break-word;">
                                                                {{ generalized_search.content }}
                                                            </p>
                                                        </div>
                                                        <div class="w-full mt-2 text-base">
                                                            <p class="mx-auto text-center text-gray-400 dark:text-gray-300 text-sm">{{ formatDate(generalized_search.created_at) }}</p>
                                                        </div>
                                                    </li>
                                                </ul>

                                                <a :href="route('admin.users.generalized.searches')" class="w-full p-3 my-2 shadow-lg rounded-2xl bg-gray-100 inline-block text-center font-semibold">Ver todas</a>
                                            </div>
                                            <div v-else>
                                                <p class="font-bold text-md p-4 text-black dark:text-white">
                                                    Pesquisas generalizadas feitas
                                                    <span class="text-sm text-gray-500 dark:text-gray-300 dark:text-white ml-2">
                                                        (00)
                                                    </span>
                                                </p>
                                                <span class="w-full px-2 py-1 mt-3 flex items-center rounded-md bg-gray-100">
                                                    <p class="text-gray-400 font-semibold text-base mx-auto">Nenhuma pesquisa feita</p>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- PSERSONALIZED SEARCHES CARD -->
                                    <div class="mb-4 mx-0 xl:mx-4" id="personalizedSearchCard">
                                        <div class="shadow-lg rounded-2xl p-4 bg-white dark:bg-gray-700 w-full">
                                            <div v-if="user_personalized_searches.length > 0">
                                                <p class="font-bold text-md p-4 text-black dark:text-white">
                                                    Pesquisas personalizadas feitas
                                                    <span class="text-sm text-gray-500 dark:text-gray-300 dark:text-white ml-2">
                                                        ({{ user_personalized_searches[0].counter }})
                                                    </span>
                                                </p>
                                                <ul>
                                                    <li 
                                                        v-for="personalized_search in user_personalized_searches" :key="personalized_search.id"
                                                        class="text-gray-600 dark:text-gray-200 justify-between py-3 border-b-2 border-gray-100 dark:border-gray-800">
                                                        <div class="text-sm">
                                                            <div class="w-full">
                                                                <img 
                                                                    :src="personalized_search.profile_photo_url" 
                                                                    :alt="personalized_search.user_name" 
                                                                    class="mx-auto h-10 w-10 rounded-full object-cover ring-2 ring-white">
                                                            </div>
                                                            <div class="w-full text-base">
                                                                <p class="mx-auto text-center"><strong>{{ personalized_search.user_name }}</strong></p>
                                                            </div>
                                                            <div class="w-full p-2 text-base">
                                                                <p class="mx-auto text-center" style="word-wrap: break-word;">
                                                                    {{ personalized_search.occupation_area }} <br> 
                                                                    {{ personalized_search.experience }} <br>
                                                                    {{ personalized_search.graduation }}
                                                                </p>
                                                            </div>
                                                            <div class="w-full mt-2 text-base">
                                                                <p class="mx-auto text-center text-gray-400 dark:text-gray-300 text-sm">{{ formatDate(personalized_search.created_at) }}</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>

                                                <a :href="route('admin.users.personalized.searches')" class="w-full p-3 my-2 shadow-lg rounded-2xl bg-gray-100 inline-block text-center font-semibold">Ver todas</a>
                                            </div>
                                            <div v-else>
                                                <p class="font-bold text-md p-4 text-black dark:text-white">
                                                    Pesquisas personalizadas feitas
                                                    <span class="text-sm text-gray-500 dark:text-gray-300 dark:text-white ml-2">
                                                        (00)
                                                    </span>
                                                </p>
                                                <span class="w-full px-2 py-1 mt-3 flex items-center rounded-md bg-gray-100">
                                                    <p class="text-gray-400 font-semibold text-base mx-auto">Nenhuma pesquisa feita</p>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-full xl:w-1/3">

                                    <!-- FEEDBACKS CARD -->
                                    <div class="mb-4" id="feedbackCard">
                                        <div class="shadow-lg rounded-2xl p-4 bg-white dark:bg-gray-700 w-full">
                                            <p class="font-bold text-md text-black dark:text-white">
                                                Feedbacks
                                            </p>
                                            <div v-if="feedbacks.length > 0">
                                                <ul>
                                                    <li 
                                                        v-for="feedback in feedbacks" :key="feedback.id" 
                                                        class="text-gray-600 dark:text-gray-200 justify-between py-3 border-b-2 border-gray-100 dark:border-gray-800">
                                                        <div class="text-sm">
                                                            <div class="w-full">
                                                                <a href="#" class="block relative">
                                                                    <img :alt="feedback.user_name" :src="feedback.profile_photo_url" class="mx-auto object-cover rounded-full h-10 w-10 "/>
                                                                </a>
                                                            </div>
                                                            <div class="w-full text-base">
                                                                <p class="mx-auto text-center"><strong>{{ feedback.user_name }}</strong></p>
                                                            </div>
                                                            <div class="w-full p-2 text-base">
                                                                <p class="mx-auto text-center" style="word-wrap: break-word;">
                                                                    {{ feedback.experience }} <br> 
                                                                    {{ feedback.about_finder }} <br>
                                                                    ...
                                                                </p>
                                                            </div>
                                                            <div class="w-full mt-2 text-base">
                                                                <p class="mx-auto text-center text-gray-400 dark:text-gray-300 text-sm">{{ formatDate(feedback.created_at) }}</p>
                                                            </div>

                                                            <div class="w-full">
                                                                <button class="block relative mx-auto p-3 my-2 shadow-lg rounded-2xl bg-gray-100 text-center text-sm font-semibold" @click="seeFeedback">
                                                                    Ver Feedback Completo
                                                                </button>
                                                            </div>

                                                            <div class="w-full mt-2">
                                                                <jet-dialog-modal :show="seeFullFeedback" @close="closeModal">
                                                                    <template #title>
                                                                        <div class="w-full">
                                                                            <a href="#" class="block relative">
                                                                                <img :alt="feedback.user_name" :src="feedback.profile_photo_url" class="mx-auto object-cover rounded-full h-10 w-10 "/>
                                                                            </a>
                                                                        </div>
                                                                        <div class="w-full text-base">
                                                                            <p class="mx-auto text-center"><strong>{{ feedback.user_name }}</strong></p>
                                                                        </div>
                                                                    </template>

                                                                    <template #content>
                                                                        <div class="text-center bg-gray-200 rounded-2xl shadow-md p-2 my-3">
                                                                            <p>Experiência com o site: <br> {{ feedback.experience }}</p>
                                                                        </div>
                                                                        <div class="text-center bg-gray-200 rounded-2xl shadow-md p-2 my-3">
                                                                            <p>Encontrar os parceiros: <br> {{ feedback.about_finder }}</p>
                                                                        </div>
                                                                        <div class="text-center bg-gray-200 rounded-2xl shadow-md p-2 my-3">
                                                                            <p>Experiência no ambiente de parcerias: <br> {{ feedback.about_partners }}</p>
                                                                        </div>
                                                                        <div class="text-center bg-gray-200 rounded-2xl shadow-md p-2 my-3">
                                                                            <p>Encontrou quem estava procurando? <br> {{ feedback.finder_result }}</p>
                                                                        </div>
                                                                        <div class="text-center bg-gray-200 rounded-2xl shadow-md p-2 my-3">
                                                                            <p>Experiência com o chat: <br> {{ feedback.about_chat }}</p>
                                                                        </div>
                                                                        <div class="text-center bg-gray-200 rounded-2xl shadow-md p-2 my-3">
                                                                            <p>Quanto o usuário recomendaria a Suitless? (1 - Nunca / 5 - Muito) <br> {{ feedback.recommendation }}</p>
                                                                        </div>
                                                                    </template>

                                                                    <template #footer>
                                                                        <button @click="closeModal">
                                                                            Fechar
                                                                        </button>
                                                                    </template>
                                                                </jet-dialog-modal>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                                
                                                <a :href="route('admin.users.feedbacks')" class="w-full p-3 my-2 shadow-lg rounded-2xl bg-gray-100 inline-block text-center font-semibold">Ver todos</a>
                                            </div>
                                            <div v-else>
                                                <span class="w-full px-2 py-1 mt-3 flex items-center rounded-md bg-gray-100">
                                                    <p class="text-gray-400 font-semibold text-base mx-auto">Nenhum feedback</p>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SUGGESTIONS CARD -->
                                    <div class="mb-4" id="suggestionCard">
                                        <div class="shadow-lg rounded-2xl p-4 bg-white dark:bg-gray-700 w-full">
                                            <p class="font-bold text-md text-black dark:text-white">
                                                Sugestões
                                            </p>
                                            <div v-if="suggestions.length > 0">
                                                <ul>
                                                    <li 
                                                        v-for="suggestion in suggestions" :key="suggestion.id" 
                                                        class="text-gray-600 dark:text-gray-200 justify-between py-3 border-b-2 border-gray-100 dark:border-gray-800">
                                                        <div class="text-sm">
                                                            <div class="w-full">
                                                                <a href="#" class="block relative">
                                                                    <img :alt="suggestion.user_name" :src="suggestion.profile_photo_url" class="mx-auto object-cover rounded-full h-10 w-10 "/>
                                                                </a>
                                                            </div>
                                                            <div class="w-full text-base">
                                                                <p class="mx-auto text-center"><strong>{{ suggestion.user_name }}</strong></p>
                                                            </div>
                                                            <div class="w-full p-2 text-base">
                                                                <p class="mx-auto text-center" style="word-wrap: break-word;">
                                                                    {{ suggestion.content }}
                                                                </p>
                                                            </div>
                                                            <div class="w-full mt-2 text-base">
                                                                <p class="mx-auto text-center text-gray-400 dark:text-gray-300 text-sm">{{ formatDate(suggestion.created_at) }}</p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                                
                                                <a :href="route('admin.users.suggestions')" class="w-full p-3 my-2 shadow-lg rounded-2xl bg-gray-100 inline-block text-center font-semibold">Ver todos</a>
                                            </div>
                                            <div v-else>
                                                <span class="w-full px-2 py-1 mt-3 flex items-center rounded-md bg-gray-100">
                                                    <p class="text-gray-400 font-semibold text-base mx-auto">Nenhuma Sugestão</p>
                                                </span>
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
    import JetDialogModal from '@/Jetstream/DialogModal.vue'
    import JetInput from '@/Jetstream/Input.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton.vue'
    import moment from 'moment';

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetDialogModal,
            JetInput,
            JetInputError,
            JetSecondaryButton,
            JetButton,
        },

        props: {
            usersAllowedToLogin: Object,
            usersOnRegisterQueue: Object,
            user_generalized_searches: Object,
            user_personalized_searches: Object,
            feedbacks: Object,
            suggestions: Object,
        },

        data() {
            return {
                admins: [],
                seeFullFeedback: false,
                showAddAdminModal: false,

                addAdminForm: this.$inertia.form({
                    email: '',
                }),

                removeAdminResponse: '',
            }
        },

        methods: {
            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY HH:mm");
                }
            },

            addAdmin() {
                this.showAddAdminModal = true;
            },

            submitAddAdminForm() {
                this.addAdminForm.post(route('admin.add'), {
                    method: '_POST',
                    preserveScroll: true,
                    onSuccess: () => this.closeModal(),
                    onSuccess: () => this.showAddAdminModal = false, 
                    onError: () => this.$refs.email.focus(),
                    onFinish: () => this.addAdminForm.reset(),
                })
            },

            removeAdmin(value) {
                axios.delete(route('admin.remove', value)).then(response => {
                    this.removeAdminResponse = response.data.message
                })
            },

            cancelAddAdmin() {
                this.showAddAdminModal = false
            },

            seeFeedback() {
                this.seeFullFeedback = true;
            },

            closeModal() {
                this.seeFullFeedback = false
            },
        },

        mounted() {
            axios.get(route('admin.get')).then(response => {
                this.admins = response.data.admins
            })
        }
    })
</script>
