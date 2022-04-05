<template>
    <app-layout title="Home">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 mt-20 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <div class="grid grid-cols-1 mx-2">
                                    <div class="w-full flex flex-row justify-between items-center">
                                        <p class="px-2 flex font-semibold text-md text-gray-500"> 
                                            <span v-if="$page.props.user.intention == 1" class="font-semibold ml-1">Ideias de Projeto</span>
                                            <span v-else-if="$page.props.user.intention == 2" class="font-semibold ml-1">Pessoas para o seu projeto</span>
                                            <span v-else-if="$page.props.user.intention == 3" class="font-semibold ml-1">Ideias e Pessoas</span>
                                        </p>
                                        <button @click="showEditIntentionForm" class="flex items-center bg-white rounded-2xl shadow-md p-2" id="showEditIntentionCard">Trocar</button>
                                    </div>

                                    <div class="hidden" id="editIntentionFormCard">
                                        <div class="flex items-center justify-between px-2 pt-2">
                                            <div class="flex items-center">
                                                <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                <div class="flex flex-col">
                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                        Time Suitless
                                                    </span>
                                                    <span class="text-gray-500 text-sm ml-2">
                                                        Assistente virtual
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="w-full p-2">
                                            <p class="text-lg mt-2 ml-2 font-semibold">
                                                Olá, {{ $page.props.user.name.split(" ")[0] }}!
                                            </p>
                                            <div class="text-gray-500">
                                                <div class="mt-2 p-2">
                                                    <p class="mb-2">O que procura aqui na Suitless?</p>
                                                    <select name="user_intention" id="user_intention" v-model="editIntentionForm.user_intention" class="w-full border-transparent focus:border-transparent focus:ring-0 rounded-2xl bg-gray-200">
                                                        <option value="1">Ideias de projetos</option>
                                                        <option value="2">Pessoas para o meu projeto</option>
                                                        <option value="3">Os dois</option>
                                                    </select>

                                                    <div class="mt-2">
                                                        <jet-input-error class="text-red-400 font-semibold text-sm" :message="errorFormat(editIntentionForm.user_intention.error)" />
                                                    </div>
                                                    
                                                    <div class="flex items-center justify-end mt-4">
                                                        <jet-button @click="updateIntention" class="shadow-md" :class="{ 'opacity-25': editIntentionForm.processing }" :disabled="editIntentionForm.processing">
                                                            Editar
                                                        </jet-button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div v-if="$page.props.user.intention == 1">
                                        <!-- CREATE POST -->
                                        <div class="my-4">
                                            <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                <jet-input-error :message="errorFormat(postForm.errors)" class="px-2 mb-2 font-semibold" />
                                                <div class="w-full flex">
                                                    <div class="w-full flex items-center">
                                                        <img :src="$page.props.user.profile_photo_url" alt="users" class="h-10 w-10 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                        <div class="w-full mx-2 flex inline-flex">
                                                            <form v-on:submit.prevent="sendPost()" class="w-full rounded-2xl bg-gray-200 flex items-center p-2">
                                                                <span 
                                                                    contenteditable="true" 
                                                                    class="w-full pl-1 max-w-xs outline-none text-gray-600"
                                                                    name="post_content" 
                                                                    id="post_content" 
                                                                    style="border: transparent"
                                                                    value="null">
                                                                    Resuma a sua ideia...
                                                                </span>
                                                                <button class="w-2/12 h-full rounded-r-full hover:cursor-pointer">
                                                                    <svg class="stroke-cyan-500 w-6 h-6 float-right mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                    </svg>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="recordsLoaded.data.length > 0">
                                            <div v-for="post in recordsLoaded.data" :key="post.id" class="mt-4">
                                                <!-- Alert "Destroy Post" -->
                                                <div v-if="destroyPostActionResponse.message && destroyPostActionResponse.post_id == post.id" 
                                                    :id="`alert_destroy_post_${post.id}`" 
                                                    :class="'mb-4 rounded-2xl container ' + destroyPostActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" role="alert">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <p>
                                                        {{ destroyPostActionResponse.message }}
                                                    </p>
                                                    <button @click="closeDestroyAlert(post.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                            <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </div>

                                                <!-- Post -->
                                                <div :id="`post_${post.id}_card`" class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                    <!-- Alert "Edit Post" -->
                                                    <div v-if="editPostActionResponse.message && editPostActionResponse.post_id == post.id" 
                                                        :id="`alert_edit_post_${post.id}`" 
                                                        :class="'mb-4 rounded-2xl container ' + editPostActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" 
                                                        role="alert">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <p>
                                                            {{ editPostActionResponse.message }}
                                                        </p>
                                                        <button @click="closeEditAlert(post.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                                <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </div>

                                                    <!-- Post Header -->
                                                    <div v-if="post.idea_id != null" class="ml-2 mb-4 mx-2">
                                                        <p class="break-all text-base text-gray-500">
                                                            {{ post.user.name.split(' ')[0] }} acabou de ter uma nova ideia...
                                                        </p>
                                                        <span class="text-gray-400 text-xs">
                                                            Adicionada via <a :href="route('my-ideas')" class="hover:text-indigo-500"><u>minhas ideias</u></a>
                                                        </span>
                                                    </div>
                                                    <div class="flex items-center justify-between mb-4">
                                                        <div class="flex items-center">
                                                            <img :src="post.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                            <div class="flex flex-col">
                                                                <jet-nav-link :href="route('get-userPage', post.user.name.replaceAll(' ', '_') + '_' + post.user.id)" class="font-bold text-md text-black dark:text-white ml-2">
                                                                    {{ post.user.name }}
                                                                </jet-nav-link>
                                                                <span v-if="post.created_at == post.updated_at" :id="`post_${post.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                    {{ formatDate(new Date().getTime(), new Date(post.created_at).getTime()) }}
                                                                </span>
                                                                <span v-else :id="`post_${post.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                    {{ formatDate(new Date().getTime(), new Date(post.created_at).getTime()) }} (Editado)
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div v-if="post.user_id == $page.props.user.id" class="flex items-center">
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
                                                                                Seu post
                                                                            </div>
                                                                            <div class="grid grid-cols-1 px-4 pb-3">
                                                                                <div v-if="!post.idea">
                                                                                    <button @click="showEditPostCard(post.id)" class="w-full pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-gray-200 border-none">
                                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                                                        </svg>
                                                                                        <p class="ml-2 my-2">Editar</p>
                                                                                    </button>
                                                                                </div>
                                                                                <div class="mt-3 rounded-2xl text-base border-none">
                                                                                    <button @click="showDestroyPostCard(post.id)" class="w-full p-2 pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-red-500 hover:text-white border-none">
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
                                                    
                                                    <!-- Post body -->
                                                    <div class="flex items-center justify-between space-x-12">
                                                        <div v-if="post.idea" class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2">
                                                            <div class="flex inline-flex items-center">
                                                                <p class="font-bold text-lg ml-2">{{ post.idea.title }}</p>
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                            </div>
                                                            <p class="ml-2 text-sm">{{ post.idea.content }}</p>
                                                        </div>
                                                        <div v-else>
                                                            <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2">
                                                                {{ post.content }}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <!-- Join Requests -->
                                                    <div class="w-full mt-4 mb-2 flex inline-flex">
                                                        <div class="flex inline-flex items-center mx-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            <span class="h-3 w-3 ml-1 flex items-center text-base font-medium text-gray-400">{{ post.join_requests.length }}</span>
                                                        </div>
                                                    </div>

                                                    <!-- Post Interactions Section -->
                                                    <div class="border-t border-gray-100">
                                                        <div v-if="post.user_id != $page.props.user.id">
                                                            <div class="mt-3 grid grid-cols-2 items-center">
                                                                <div class="mx-1">
                                                                    <button 
                                                                        @click="joinRequest(post)" 
                                                                        class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-green-400"
                                                                        :id="`post_${post.id}_join_button`">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                        </svg>
                                                                        <span class="ml-2 text-white text-xs md:text-sm font-semibold md:text-base">Quero participar</span>
                                                                    </button>
                                                                </div>
                                                                <div class="mx-1">
                                                                    <button @click="seePost(post.id)" class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-gray-400">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                        </svg>
                                                                        <span class="ml-2 text-xs md:text-sm font-semibold md:text-base">Ver informações</span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div v-else>
                                                            <div class="mt-3 grid grid-cols-1 items-center">
                                                                <div class="mx-1">
                                                                    <button @click="seePost(post.id)" class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-gray-400">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                        </svg>
                                                                        <span class="ml-2 text-xs md:text-sm font-semibold md:text-base">Ver informações</span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Edit Post Card -->
                                                <div :id="`edit_post_${post.id}_card`" class="hidden shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                    <div class="flex justify-between">
                                                        <p class="text-gray-500 text-lg font-semibold">Editar post</p>
                                                        <button @click="closeEditPost(post.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                    <div class="shadow-md rounded-2xl p-4 bg-gray-50 w-full my-4">
                                                        <div class="flex items-center justify-between mb-6">
                                                            <div class="flex items-center">
                                                                <img :src="post.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        {{ post.user.name }}
                                                                    </span>
                                                                    <span v-if="post.created_at == post.updated_at" :id="`post_${post.id}_date`" class="text-sm text-gray-500 dark:text-white ml-3">
                                                                        {{ formatDate(new Date().getTime(), new Date(post.created_at).getTime()) }}
                                                                    </span>
                                                                    <span v-else :id="`post_${post.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ formatDate(new Date().getTime(), new Date(post.created_at).getTime()) }} (Editado)
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="flex items-center justify-between mb-4">
                                                            <div class="w-full rounded-2xl bg-gray-200 flex items-center p-2">
                                                                <span 
                                                                    contenteditable="true" 
                                                                    class="w-full pl-1 outline-none text-gray-600"
                                                                    :name="`edit_post_${post.id}_content`" 
                                                                    :id="`edit_post_${post.id}_content`" 
                                                                    style="border: transparent"
                                                                    value="null">
                                                                    {{ post.content }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <jet-input-error :message="errorFormat(editPostForm.errors)" class="px-2 mb-2 font-semibold" />
                                                        <div class="w-full mt-2 flex inline-flex">
                                                            <!-- JOIN REQUESTS -->
                                                            <div class="flex inline-flex items-center mx-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                                <span class="h-3 w-3 ml-1 flex items-center text-base font-medium text-gray-400">{{ post.join_requests.length }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center justify-end mt-4">
                                                        <jet-button @click="editPost(post.id)" class="ml-4 shadow-md" onclick="disabled">
                                                            Salvar
                                                        </jet-button>
                                                    </div>
                                                </div>

                                                <!-- Destroy Post Card -->
                                                <div :id="`destroy_post_${post.id}_card`" class="hidden shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                    <div class="flex justify-between">
                                                        <p class="text-gray-500 text-lg font-semibold">Apagar post</p>
                                                        <button @click="closeDestroyPostCard(post.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                    <div class="shadow-md rounded-2xl p-4 bg-gray-50 w-full my-4">
                                                        <div v-if="post.idea_id != null">
                                                            <p class="text-base text-gray-500 dark:text-white ml-2 mb-4 mx-2" style="word-wrap: break-word">
                                                                {{ post.user.name.split(' ')[0] }} acabou de ter uma nova ideia...
                                                            </p>
                                                        </div>
                                                        <div class="flex items-center justify-between mb-6">
                                                            <div class="flex items-center">
                                                                <img :src="post.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        {{ post.user.name }}
                                                                    </span>
                                                                    <span v-if="post.created_at == post.updated_at" :id="`post_${post.id}_date`" class="text-sm text-gray-500 dark:text-white ml-3">
                                                                        {{ formatDate(new Date().getTime(), new Date(post.created_at).getTime()) }}
                                                                    </span>
                                                                    <span v-else :id="`post_${post.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ formatDate(new Date().getTime(), new Date(post.created_at).getTime()) }} (Editado)
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="flex items-center justify-between space-x-12">
                                                            <div v-if="post.idea" class="w-full bg-white p-2 rounded-2xl shadow-md">
                                                                <div class="flex inline-flex items-center">
                                                                    <p class="font-bold text-lg ml-2">{{ post.idea.title }}</p>
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                    </svg>
                                                                </div>
                                                                <p class="ml-2 text-sm">{{ post.idea.content }}</p>
                                                            </div>
                                                            <div v-else>
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2">
                                                                    {{ post.content }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="w-full mt-2 flex inline-flex">
                                                            <!-- JOIN REQUESTS -->
                                                            <div class="flex inline-flex items-center mx-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                                <span class="h-3 w-3 ml-1 flex items-center text-base font-medium text-gray-400">{{ post.join_requests.length }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center justify-end mt-4">
                                                        <jet-button @click="destroyPost(post.id)" class="ml-4 shadow-md" onclick="disabled">
                                                            Apagar
                                                        </jet-button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-if="recordsLoaded.next_page_url != null">
                                                <button @click="loadMoreRecords(1)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                            </div>
                                        </div>
                                        <div v-else>
                                            <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                <p class="text-base ml-2 font-semibold">
                                                    Parece que ninguém teve coragem de expor uma ideia...
                                                </p>
                                                <div class="text-gray-500">
                                                    <div class="mt-2 p-2">
                                                        <p class="mb-2">Sabe, {{ $page.props.user.name.split(" ")[0] }}... tem momentos na vida em que temos que dar um passo sozinho, para então, outras pessoas se sentirem motivadas e te seguirem.</p>
                                                    </div>
                                                    <div class="p-2">
                                                        <p class="mb-2">Poste uma ideia que você tenha! Não precisa ser uma que mude o mundo, pode ser uma pequena, mas poste. Talvez alguém com uma ideia brilhante esteja sem coragem, com medo de receber críticas, mas acabe postando por você ter "puxado a fila". ;)</p>
                                                    </div>
                                                    <div class="p-3 bg-gray-200 rounded-2xl w-full">
                                                        <p>
                                                            Você pode postar a sua ideia tanto pelo do campo ali em cima, quanto pela página: 
                                                            <jet-nav-link :href="route('my-ideas')" class="text-base font-semibold underline">
                                                                Minhas Ideias.
                                                            </jet-nav-link>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else-if="$page.props.user.intention == 2">
                                        <div class="w-full bg-white p-4 rounded-2xl shadow-md mt-4">
                                            <p class="text-gray-500">Adicione no seu perfil as suas experiências e certificados!</p>
                                            <p class="text-gray-500 my-2">Assim, outras pessoas poderão te econtrar com mais facilidade ;)</p>
                                            <jet-nav-link :href="route('my-profile')" class="w-full items-center">
                                                <div class="w-full bg-gray-100 text-center rounded-2xl shadow-md p-2 hover:bg-gray-300 font-semibold">Adicionar</div>
                                            </jet-nav-link> 
                                        </div>

                                        <!-- Search User Form -->
                                        <div class="w-full bg-white rounded-2xl shadow-md my-3">
                                            <form v-on:submit.prevent="searchUser" class="p-2 text-md">
                                                <p v-if="searchUserForm.error" class="my-auto text-center text-sm font-semibold rounded-full text-red-600"> {{ errorFormat(searchUserForm.error) }} </p>
                                                <div class="mt-2 w-full inline-flex rounded-full mr-2">
                                                    <div class="bg-gray-200 rounded-l-full">
                                                        <div class="py-2 px-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="#6b7280">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="w-full rounded-r-full bg-gray-200 flex items-center">
                                                        <input class="w-10/12 border-transparent focus:border-transparent focus:ring-0 rounded-r-full bg-gray-200" v-model="searchUserForm.search_content" type="text" name="search_partner" id="search_partner" placeholder="Nome, Experiencias, ..." style="text-transform: capitalize">
                                                        <button type="submit" class="w-2/12 h-full rounded-r-full hover:cursor-pointer">
                                                            <svg class="stroke-cyan-500 w-6 h-6 float-right mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                        <!-- Users Found -->
                                        <div id="dataFound">
                                            <p v-if="searchUserResponse.message" class="w-full px-2 flex items-center font-semibold text-md text-gray-500 mb-1">
                                                {{ searchUserResponse.message }}
                                            </p>
                                            <div v-if="searchResults.users">
                                                <div v-for="user in searchResults.users.data" :key="user.id" class="mb-4">
                                                    <div class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                        <!-- Post Header -->
                                                        <div class="flex items-center justify-between mb-6">
                                                            <div class="flex items-center">
                                                                <img :src="user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                                <div class="flex flex-col">
                                                                    <jet-nav-link :href="route('get-userPage', user.name.replaceAll(' ', '_') + '_' + user.id)" class="font-bold text-md text-black dark:text-white ml-2">
                                                                        {{ user.name }}
                                                                    </jet-nav-link>
                                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ user.bio }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div v-if="user.role != null">
                                                                <div class="flex items-center">
                                                                    <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                        {{ user.role }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Post body -->
                                                        <div class="w-full block hidden" :id="`user-${user.id}-info`">
                                                            <!-- USER INTENTION -->
                                                            <div v-if="user.intention" class="mb-6">
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                    Procurando: 
                                                                </p>
                                                                <span v-if="user.intention == 1" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Ideias de projeto</span>
                                                                <span v-else-if="user.intention == 2" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Pessoas para o seu projeto</span>
                                                                <span v-else-if="user.intention == 3" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Ideias de projeto e Pessoas</span>
                                                            </div>
                                                            <div v-else class="mb-6">
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                    Procurando:
                                                                </p>
                                                                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">(Não adicionou)</span>
                                                            </div>

                                                            <div class="my-2 border-b border-gray-100"></div>

                                                            <div v-if="user.occupation_areas.length > 0" class="mt-3">
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                    Áreas de interesse
                                                                </p>
                                                                <span v-for="interest in user.occupation_areas" :key="interest.id" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                    {{ interest.area }}
                                                                </span>
                                                            </div>
                                                            <div v-else class="mt-3">
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                    Áreas de interesse
                                                                </p>
                                                                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                    (Não adicionou)
                                                                </span>
                                                            </div>

                                                            <div class="mt-6 mb-4 border-b border-gray-100"></div>

                                                            <!-- USER EXPERIENCES -->
                                                            <div v-if="user.experiences.length > 0" class="mt-3">
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                    Experiências
                                                                </p>
                                                                <div v-for="experience in user.experiences" :key="experience.id" class="bg-gray-100 p-2 rounded-2xl shadow-md mx-2 mb-3">
                                                                    <p class="text-gray-500 font-bold ml-2">{{ experience.experience }}</p>
                                                                    <p class="text-gray-500 font-bold ml-2">{{ experience.locale }} - {{ experience.experience_date }}</p>
                                                                </div>
                                                            </div>
                                                            <div v-else class="mt-3">
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                    Experiências
                                                                </p>
                                                                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                    (Não adicionou)
                                                                </span>
                                                            </div>

                                                            <div class="mt-6 mb-4 border-b border-gray-100"></div>

                                                            <!-- USER GRADUATIONS -->
                                                            <div v-if="user.graduations.length > 0" class="mt-3 pb-2">
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                    Formações/Certificados
                                                                </p>
                                                                <div v-for="graduation in user.graduations" :key="graduation.id" class="bg-gray-100 p-2 rounded-2xl shadow-md mx-2">
                                                                    <p class="text-gray-500 font-bold ml-2">{{ graduation.course }}</p>
                                                                    <p class="text-gray-500 font-bold ml-2">{{ graduation.locale }} - {{ graduation.graduation_date }}</p>
                                                                </div>
                                                            </div>
                                                            <div v-else class="mt-3 pb-2">
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                    Formações/Certificados
                                                                </p>
                                                                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                    (Não adicionou)
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <button @click="seeUserInfo(user.id, user.name)" class="w-full bg-gray-100 rounded-2xl shadow-md mt-3">
                                                            <div class="mx-auto flex inline-flex text-gray-500 font-semibold mt-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                                <p class="ml-2" :id="`button-text-user-${user.id}`">Ver mais sobre {{ user.name.split(" ")[0] }}</p>
                                                            </div>
                                                        </button>
                                                    </div>
                                                </div>
                                                <hr class="my-3 border">
                                            </div>
                                            <div v-else>
                                                <div class="mx-3 mb-4 hidden" id="notFoundMessage">
                                                    <div class="w-full">
                                                        <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700">
                                                            <div class="flex items-center justify-between">
                                                                <div class="flex items-center">
                                                                    <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                                    <div class="flex flex-col">
                                                                        <p class="font-bold text-md text-black dark:text-white ml-2">
                                                                            Time Suitless
                                                                        </p>
                                                                        <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            Assistente Virtual
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="flex items-center">
                                                                <span class="p-2 mt-1 text-sm text-gray-500">Lamentamos... não encontramos ninguém. Digitou certo?</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr class="mt-5 border">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Users out of Search -->
                                        <div v-for="user in recordsLoaded.data" :key="user.id" class="">
                                            <div class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                <!-- Post Header -->
                                                <div class="flex items-center justify-between mb-6">
                                                    <div class="flex items-center">
                                                        <img :src="user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                        <div class="flex flex-col">
                                                            <jet-nav-link :href="route('get-userPage', user.name.replaceAll(' ', '_') + '_' + user.id)" class="font-bold text-md text-black dark:text-white ml-2">
                                                                {{ user.name }}
                                                            </jet-nav-link> 
                                                            <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                {{ user.bio }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div v-if="user.role != null">
                                                        <div class="flex items-center">
                                                            <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                {{ user.role }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Post body -->
                                                <div class="w-full block hidden" :id="`user-${user.id}-info`">
                                                    <!-- USER INTENTION -->
                                                    <div v-if="user.intention" class="mb-6">
                                                        <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                            Procurando: 
                                                        </p>
                                                        <span v-if="user.intention == 1" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Ideias de projeto</span>
                                                        <span v-else-if="user.intention == 2" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Pessoas para o seu projeto</span>
                                                        <span v-else-if="user.intention == 3" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Ideias de projeto e Pessoas</span>
                                                    </div>
                                                    <div v-else class="mb-6">
                                                        <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                            Procurando:
                                                        </p>
                                                        <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">(Não adicionou)</span>
                                                    </div>

                                                    <div class="my-2 border-b border-gray-100"></div>

                                                    <div v-if="user.occupation_areas.length > 0" class="mt-3">
                                                        <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                            Áreas de interesse
                                                        </p>
                                                        <span v-for="interest in user.occupation_areas" :key="interest.id" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                            {{ interest.area }}
                                                        </span>
                                                    </div>
                                                    <div v-else class="mt-3">
                                                        <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                            Áreas de interesse
                                                        </p>
                                                        <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                            (Não adicionou)
                                                        </span>
                                                    </div>

                                                    <div class="mt-6 mb-4 border-b border-gray-100"></div>

                                                    <!-- USER EXPERIENCES -->
                                                    <div v-if="user.experiences.length > 0" class="mt-3">
                                                        <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                            Experiências
                                                        </p>
                                                        <div v-for="experience in user.experiences" :key="experience.id" class="bg-gray-100 p-2 rounded-2xl shadow-md mx-2 mb-3">
                                                            <p class="text-gray-500 font-bold ml-2">{{ experience.experience }}</p>
                                                            <p class="text-gray-500 font-bold ml-2">{{ experience.locale }} - {{ experience.experience_date }}</p>
                                                        </div>
                                                    </div>
                                                    <div v-else class="mt-3">
                                                        <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                            Experiências
                                                        </p>
                                                        <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                            (Não adicionou)
                                                        </span>
                                                    </div>

                                                    <div class="mt-6 mb-4 border-b border-gray-100"></div>

                                                    <!-- USER GRADUATIONS -->
                                                    <div v-if="user.graduations.length > 0" class="mt-3 pb-2">
                                                        <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                            Formações/Certificados
                                                        </p>
                                                        <div v-for="graduation in user.graduations" :key="graduation.id" class="bg-gray-100 p-2 rounded-2xl shadow-md mx-2">
                                                            <p class="text-gray-500 font-bold ml-2">{{ graduation.course }}</p>
                                                            <p class="text-gray-500 font-bold ml-2">{{ graduation.locale }} - {{ graduation.graduation_date }}</p>
                                                        </div>
                                                    </div>
                                                    <div v-else class="mt-3 pb-2">
                                                        <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                            Formações/Certificados
                                                        </p>
                                                        <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                            (Não adicionou)
                                                        </span>
                                                    </div>
                                                </div>
                                                <button @click="seeUserInfo(user.id, user.name)" class="w-full bg-gray-100 rounded-2xl shadow-md mt-3">
                                                    <div class="mx-auto flex inline-flex text-gray-500 font-semibold mt-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <p class="ml-2" :id="`button-text-user-${user.id}`">Ver mais sobre {{ user.name.split(" ")[0] }}</p>
                                                    </div>
                                                </button>
                                            </div>
                                        </div>
                                        <div v-if="recordsLoaded.next_page_url != null">
                                            <button @click="loadMoreRecords(2)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <!-- CREATE POST -->
                                        <div class="my-4">
                                            <div class="shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full">
                                                <jet-input-error :message="errorFormat(postForm.errors)" class="px-2 mb-2 font-semibold" />
                                                <div class="w-full flex">
                                                    <div class="w-full flex items-center">
                                                        <img :src="$page.props.user.profile_photo_url" alt="users" class="h-10 w-10 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                        <div class="w-full mx-2 flex inline-flex">
                                                            <form v-on:submit.prevent="sendPost()" class="w-full rounded-2xl bg-gray-200 flex items-center p-2">
                                                                <span 
                                                                    contenteditable="true" 
                                                                    class="w-full pl-1 max-w-xs outline-none text-gray-600"
                                                                    name="post_content" 
                                                                    id="post_content" 
                                                                    style="border: transparent"
                                                                    value="null">
                                                                    Resuma a sua ideia...
                                                                </span>
                                                                <button class="w-2/12 h-full rounded-r-full hover:cursor-pointer">
                                                                    <svg class="stroke-cyan-500 w-6 h-6 float-right mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                    </svg>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Records -->
                                        <div v-for="record in recordsLoaded.data" :key="record.id" class="mt-4">
                                            <div v-if="record.name">
                                                <div class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                    <!-- Post Header -->
                                                    <div class="flex items-center justify-between mb-6">
                                                        <div class="flex items-center">
                                                            <img :src="record.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                            <div class="flex flex-col">
                                                                <jet-nav-link :href="route('get-userPage', record.name.replaceAll(' ', '_') + '_' + record.id)" class="font-bold text-md text-black dark:text-white ml-2">
                                                                    {{ record.name }}
                                                                </jet-nav-link> 
                                                                <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                    {{ record.bio }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div v-if="record.role != null">
                                                            <div class="flex items-center">
                                                                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                    {{ record.role }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Post body -->
                                                    <div class="w-full block hidden" :id="`user-${record.id}-info`">
                                                        <!-- USER INTENTION -->
                                                        <div v-if="record.intention" class="mb-6">
                                                            <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                Procurando: 
                                                            </p>
                                                            <span v-if="record.intention == 1" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Ideias de projeto</span>
                                                            <span v-else-if="record.intention == 2" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Pessoas para o seu projeto</span>
                                                            <span v-else-if="record.intention == 3" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Ideias de projeto e Pessoas</span>
                                                        </div>
                                                        <div v-else class="mb-6">
                                                            <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                Procurando:
                                                            </p>
                                                            <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">(Não adicionou)</span>
                                                        </div>

                                                        <div class="my-2 border-b border-gray-100"></div>

                                                        <div v-if="record.occupation_areas.length > 0" class="mt-3">
                                                            <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                Áreas de interesse
                                                            </p>
                                                            <span v-for="interest in record.occupation_areas" :key="interest.id" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                {{ interest.area }}
                                                            </span>
                                                        </div>
                                                        <div v-else class="mt-3">
                                                            <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                Áreas de interesse
                                                            </p>
                                                            <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                (Não adicionou)
                                                            </span>
                                                        </div>

                                                        <div class="mt-6 mb-4 border-b border-gray-100"></div>

                                                        <!-- USER EXPERIENCES -->
                                                        <div v-if="record.experiences.length > 0" class="mt-3">
                                                            <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                Experiências
                                                            </p>
                                                            <div v-for="experience in record.experiences" :key="experience.id" class="bg-gray-100 p-2 rounded-2xl shadow-md mx-2 mb-3">
                                                                <p class="text-gray-500 font-bold ml-2">{{ experience.experience }}</p>
                                                                <p class="text-gray-500 font-bold ml-2">{{ experience.locale }} - {{ experience.experience_date }}</p>
                                                            </div>
                                                        </div>
                                                        <div v-else class="mt-3">
                                                            <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                Experiências
                                                            </p>
                                                            <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                (Não adicionou)
                                                            </span>
                                                        </div>

                                                        <div class="mt-6 mb-4 border-b border-gray-100"></div>

                                                        <!-- USER GRADUATIONS -->
                                                        <div v-if="record.graduations.length > 0" class="mt-3 pb-2">
                                                            <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                Formações/Certificados
                                                            </p>
                                                            <div v-for="graduation in record.graduations" :key="graduation.id" class="bg-gray-100 p-2 rounded-2xl shadow-md mx-2">
                                                                <p class="text-gray-500 font-bold ml-2">{{ graduation.course }}</p>
                                                                <p class="text-gray-500 font-bold ml-2">{{ graduation.locale }} - {{ graduation.graduation_date }}</p>
                                                            </div>
                                                        </div>
                                                        <div v-else class="mt-3 pb-2">
                                                            <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                                                                Formações/Certificados
                                                            </p>
                                                            <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                (Não adicionou)
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <button @click="seeUserInfo(record.id, record.name)" class="w-full bg-gray-100 rounded-2xl shadow-md mt-3">
                                                        <div class="mx-auto flex inline-flex text-gray-500 font-semibold mt-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            <p class="ml-2" :id="`button-text-user-${record.id}`">Ver mais sobre {{ record.name.split(" ")[0] }}</p>
                                                        </div>
                                                    </button>
                                                </div>
                                            </div>
                                            <div v-else>
                                                <!-- Alert "Destroy Post" -->
                                                <div v-if="destroyPostActionResponse.message && destroyPostActionResponse.post_id == record.id" 
                                                    :id="`alert_destroy_post_${record.id}`" 
                                                    :class="'mb-4 rounded-2xl container ' + destroyPostActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" role="alert">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <p>
                                                        {{ destroyPostActionResponse.message }}
                                                    </p>
                                                    <button @click="closeDestroyAlert(record.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                            <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </div>

                                                <!-- Post -->
                                                <div :id="`post_${record.id}_card`" class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                    <!-- Alert "Edit Post" -->
                                                    <div v-if="editPostActionResponse.message && editPostActionResponse.post_id == record.id" 
                                                        :id="`alert_edit_post_${record.id}`" 
                                                        :class="'mb-4 rounded-2xl container ' + editPostActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" 
                                                        role="alert">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <p>
                                                            {{ editPostActionResponse.message }}
                                                        </p>
                                                        <button @click="closeEditAlert(record.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                                <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </div>

                                                    <!-- Post Header -->
                                                    <div v-if="record.idea_id != null" class="ml-2 mb-4 mx-2">
                                                        <p class="break-all text-base text-gray-500">
                                                            {{ record.user.name.split(' ')[0] }} acabou de ter uma nova ideia...
                                                        </p>
                                                        <span class="text-gray-400 text-xs">
                                                            Adicionada via <a :href="route('my-ideas')" class="hover:text-indigo-500"><u>minhas ideias</u></a>
                                                        </span>
                                                    </div>
                                                    <div class="flex items-center justify-between mb-4">
                                                        <div class="flex items-center">
                                                            <img :src="record.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                            <div class="flex flex-col">
                                                                <jet-nav-link :href="route('get-userPage', record.user.name.replaceAll(' ', '_') + '_' + record.user.id)" class="font-bold text-md text-black dark:text-white ml-2">
                                                                    {{ record.user.name }}
                                                                </jet-nav-link>
                                                                <span v-if="record.created_at == record.updated_at" :id="`post_${record.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                    {{ formatDate(new Date().getTime(), new Date(record.created_at).getTime()) }}
                                                                </span>
                                                                <span v-else :id="`post_${record.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                    {{ formatDate(new Date().getTime(), new Date(record.created_at).getTime()) }} (Editado)
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div v-if="record.user_id == $page.props.user.id" class="flex items-center">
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
                                                                                Seu post
                                                                            </div>
                                                                            <div class="grid grid-cols-1 px-4 pb-3">
                                                                                <div v-if="!record.idea">
                                                                                    <button @click="showEditPostCard(record.id)" class="w-full pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-gray-200 border-none">
                                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                                                        </svg>
                                                                                        <p class="ml-2 my-2">Editar</p>
                                                                                    </button>
                                                                                </div>
                                                                                <div class="mt-3 rounded-2xl text-base border-none">
                                                                                    <button @click="showDestroyPostCard(record.id)" class="w-full p-2 pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-red-500 hover:text-white border-none">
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
                                                    
                                                    <!-- Post body -->
                                                    <div class="flex items-center justify-between space-x-12">
                                                        <div v-if="record.idea" class="w-full bg-gray-100 p-2 rounded-2xl shadow-md mb-2">
                                                            <div class="flex inline-flex items-center">
                                                                <p class="font-bold text-lg ml-2">{{ record.idea.title }}</p>
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                            </div>
                                                            <p class="ml-2 text-sm">{{ record.idea.content }}</p>
                                                        </div>
                                                        <div v-else>
                                                            <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2">
                                                                {{ record.content }}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <!-- Join Requests -->
                                                    <div class="w-full mt-4 mb-2 flex inline-flex">
                                                        <div class="flex inline-flex items-center mx-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            <span class="h-3 w-3 ml-1 flex items-center text-base font-medium text-gray-400">{{ record.join_requests.length }}</span>
                                                        </div>
                                                    </div>

                                                    <!-- Post Interactions Section -->
                                                    <div class="border-t border-gray-100">
                                                        <div v-if="record.user_id != $page.props.user.id">
                                                            <div class="mt-3 grid grid-cols-2 items-center">
                                                                <div class="mx-1">
                                                                    <button 
                                                                        @click="joinRequest(record)" 
                                                                        class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-green-400"
                                                                        :id="`post_${record.id}_join_button`">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                        </svg>
                                                                        <span class="ml-2 text-white text-xs sm:text-sm md:text-sm lg:text-base font-semibold md:text-base">Quero participar</span>
                                                                    </button>
                                                                </div>
                                                                <div class="mx-1">
                                                                    <button @click="seePost(record.id)" class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-gray-400">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                        </svg>
                                                                        <span class="ml-2 text-xs sm:text-sm md:text-sm lg:text-base font-semibold md:text-base">Ver informações</span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div v-else>
                                                            <div class="mt-3 grid grid-cols-1 items-center">
                                                                <div class="mx-1">
                                                                    <button @click="seePost(record.id)" class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-gray-400">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                        </svg>
                                                                        <span class="ml-2 text-xs sm:text-sm md:text-sm lg:text-base font-semibold md:text-base">Ver informações</span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Edit Post Card -->
                                                <div :id="`edit_post_${record.id}_card`" class="hidden shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                    <div class="flex justify-between">
                                                        <p class="text-gray-500 text-lg font-semibold">Editar post</p>
                                                        <button @click="closeEditPost(record.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>

                                                    <div class="shadow-md rounded-2xl p-4 bg-gray-50 w-full my-4">
                                                        <!-- Post Header -->
                                                        <div class="flex items-center justify-between mb-6">
                                                            <div class="flex items-center">
                                                                <img :src="record.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        {{ record.user.name }}
                                                                    </span>
                                                                    <span v-if="record.created_at == record.updated_at" :id="`post_${record.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ formatDate(new Date().getTime(), new Date(record.created_at).getTime()) }}
                                                                    </span>
                                                                    <span v-else :id="`post_${record.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ formatDate(new Date().getTime(), new Date(record.created_at).getTime()) }} (Editado)
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Post Body -->
                                                        <div class="flex items-center justify-between mb-4">
                                                            <div class="w-full rounded-2xl bg-gray-200 flex items-center p-2">
                                                                <span 
                                                                    contenteditable="true" 
                                                                    class="w-full pl-1 outline-none text-gray-600"
                                                                    :name="`edit_post_${record.id}_content`" 
                                                                    :id="`edit_post_${record.id}_content`" 
                                                                    style="border: transparent"
                                                                    value="null">
                                                                    {{ record.content }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <jet-input-error :message="errorFormat(editPostForm.errors)" class="px-2 mb-2 font-semibold" />

                                                        <!-- Join Requests -->
                                                        <div class="w-full mt-2 flex inline-flex">
                                                            <div class="flex inline-flex items-center mx-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                                <span class="h-3 w-3 ml-1 flex items-center text-base font-medium text-gray-400">{{ record.join_requests.length }}</span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="flex items-center justify-end mt-4">
                                                        <jet-button @click="editPost(record.id)" class="ml-4 shadow-md" onclick="disabled">
                                                            Salvar
                                                        </jet-button>
                                                    </div>
                                                </div>

                                                <!-- Destroy Post Card -->
                                                <div :id="`destroy_post_${record.id}_card`" class="hidden shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                    <div class="flex justify-between">
                                                        <p class="text-gray-500 text-lg font-semibold">Apagar post</p>
                                                        <button @click="closeDestroyPostCard(record.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                    <div class="shadow-md rounded-2xl p-4 bg-gray-50 w-full my-4">
                                                        <div v-if="record.idea_id != null">
                                                            <p class="text-base text-gray-500 dark:text-white ml-2 mb-4 mx-2" style="word-wrap: break-word">
                                                                {{ record.user.name.split(' ')[0] }} acabou de ter uma nova ideia...
                                                            </p>
                                                        </div>

                                                        <!-- Post Header -->
                                                        <div class="flex items-center justify-between mb-6">
                                                            <div class="flex items-center">
                                                                <img :src="record.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        {{ record.user.name }}
                                                                    </span>
                                                                    <span v-if="record.created_at == record.updated_at" :id="`post_${record.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ formatDate(new Date().getTime(), new Date(record.created_at).getTime()) }}
                                                                    </span>
                                                                    <span v-else :id="`post_${record.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ formatDate(new Date().getTime(), new Date(record.created_at).getTime()) }} (Editado)
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Post Body -->
                                                        <div class="flex items-center justify-between space-x-12">
                                                            <div v-if="record.idea" class="w-full bg-white p-2 rounded-2xl shadow-md">
                                                                <div class="flex inline-flex items-center">
                                                                    <p class="font-bold text-lg ml-2">{{ record.idea.title }}</p>
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                    </svg>
                                                                </div>
                                                                <p class="ml-2 text-sm">{{ record.idea.content }}</p>
                                                            </div>
                                                            <div v-else>
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2">
                                                                    {{ record.content }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Join Requests -->
                                                        <div class="w-full mt-2 flex inline-flex">
                                                            <div class="flex inline-flex items-center mx-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                                <span class="h-3 w-3 ml-1 flex items-center text-base font-medium text-gray-400">{{ record.join_requests.length }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center justify-end mt-4">
                                                        <jet-button @click="destroyPost(record.id)" class="ml-4 shadow-md" onclick="disabled">
                                                            Apagar
                                                        </jet-button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="recordsLoaded.next_page_url != null">
                                            <button @click="loadMoreRecords(3)" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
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
    import JetButton from '@/Jetstream/Button.vue'
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetDropdown from '@/Jetstream/Dropdown.vue'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton.vue'
    import moment from 'moment'
    import { Inertia } from '@inertiajs/inertia'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetButton,
            JetInputError,
            JetNavLink,
            JetDropdown,
            JetSecondaryButton
        },

        props: {
            records: Object,
        },

        data() {
            return {
                recordsLoaded: this.records,

                editIntentionForm: this.$inertia.form({
                    method: '_PUT',
                    user_intention: this.$page.props.user.intention,
                }),

                postForm: this.$inertia.form({
                    method: '_POST',
                    conteudo_post: '',
                    errors: '',
                }),

                editPostModal: false,

                editPostForm: this.$inertia.form({
                    method: '_PUT',
                    conteudo_editado: '',
                    errors: '',
                }),

                editPostActionResponse: {
                    post_id: null,
                    message: '',
                    color: ''
                },

                destroyPostActionResponse: {
                    post_id: null,
                    message: '',
                    color: ''
                },

                searchUserForm: this.$inertia.form({
                    method: '_POST',
                    search_content: ''
                }),

                searchUserResponse: {
                    message: "",
                },

                searchResults: {}
            }
        },

        methods: {
            formatDate: function(current, previous){
                moment.locale('pt-br');

                moment(current, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                moment(previous, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");

                var msPerMinute = 60 * 1000 
                var msPerHour = msPerMinute * 60
                var msPerDay = msPerHour * 24
                var msPerMonth = msPerDay * 30
                var msPerYear = msPerDay * 365
                var elapsed = current - previous
                
                if(elapsed < msPerMinute){
                    if(Math.round(elapsed/1000) > 1){
                        return Math.round(elapsed/1000) + ' segundos atrás'
                    } else {
                        return 'Agora há pouco'
                    }
                } else if(elapsed < msPerHour){
                    if(Math.round(elapsed/msPerMinute) > 1){
                        return Math.round(elapsed/msPerMinute) + ' minutos atrás'
                    } else {
                        return Math.round(elapsed/msPerMinute) + ' minuto atrás'
                    }
                } else if(elapsed < msPerDay){
                    if(Math.round(elapsed/msPerHour) > 1){
                        return Math.round(elapsed/msPerHour) + ' horas atrás'
                    } else {
                        return Math.round(elapsed/msPerHour) + ' hora atrás'
                    }
                } else if(elapsed < msPerMonth){
                    if(Math.round(elapsed/msPerDay) > 1){
                        return Math.round(elapsed/msPerDay) + ' dias atrás'
                    } else {
                        return Math.round(elapsed/msPerDay) + ' dia atrás'
                    }
                } else if(elapsed < msPerYear){
                    if(Math.round(elapsed/msPerMonth) > 1){
                        return Math.round(elapsed/msPerMonth) + ' meses atrás'
                    } else {
                        return Math.round(elapsed/msPerMonth) + ' mês atrás'
                    }
                } else {
                    if(Math.round(elapsed/msPerYear) > 1){
                        return Math.round(elapsed/msPerYear) + ' anos atrás'
                    } else {
                        return Math.round(elapsed/msPerYear) + ' ano atrás'
                    }
                }
            },

            submitForm: function(){
                if(this.storeIntentionForm.user_intention != '' && this.storeIntentionForm.found_us_from.trim() != ''){
                    axios.post(route('api.store-intention', this.$page.props.user.id), {
                        user_intention: this.storeIntentionForm.user_intention,
                        found_us_from: this.storeIntentionForm.found_us_from
                    }).then(response => {
                        if(!response.data.errors){
                            this.storeIntentionForm.reset()
                            Inertia.get(route('home'))
                        } else {
                            this.storeIntentionForm.error = response.data.error
                        }
                    })
                } else {
                    this.storeIntentionFormError = 'Todos os campos precisam ser preenchidos!'
                }
            },

            errorFormat: function(errors){
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },

            showEditIntentionForm(){
                if(document.getElementById('editIntentionFormCard').classList.value == "hidden"){
                    document.getElementById('editIntentionFormCard').classList.value = "shadow-md rounded-2xl mt-4 p-2 bg-white dark:bg-gray-700"
                    document.getElementById('showEditIntentionCard').textContent = "Fechar"
                } else {
                    document.getElementById('editIntentionFormCard').classList.value = "hidden"
                    document.getElementById('showEditIntentionCard').textContent = "Trocar"
                }
            },

            updateIntention(){
                axios.put(route('api.update-intention', this.$page.props.user.id), {
                    user_intention: this.editIntentionForm.user_intention
                }).then(response => {
                    if(!response.data.errors){
                        this.editIntentionForm.reset()
                        document.getElementById('editIntentionFormCard').classList.value = "hidden" 

                        Inertia.get(route('home'))
                    } else {
                        this.editIntentionForm.error = response.data.error
                    }
                })
            },

            // Intention = 1
            sendPost(){
                this.postForm.conteudo_post = document.getElementById('post_content').textContent

                if(this.postForm.conteudo_post.trim() != ''){
                    axios.post(route('api.feed.storePost'), {
                        conteudo_post: this.postForm.conteudo_post
                    }).then(response => {
                        if(!response.data.errors){
                            document.getElementById('post_content').textContent = 'Resuma a sua ideia...'
                            this.recordsLoaded.data.unshift(response.data.post)

                            this.postForm.errors = null
                        } else {
                            this.postForm.errors = response.data.errors
                        }
                    })
                } else {
                    this.postForm.errors = 'Você precisa escrever alguma coisa no post...'
                }
            },

            // Edit Post Section
            showEditPostCard(postId){
                document.getElementById(`post_${postId}_card`).classList.value += " transform translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`post_${postId}_card`).classList.value += " hidden"
                    document.getElementById(`edit_post_${postId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4"
                }, 300);
            },

            editPost(postId){
                this.editPostForm.conteudo_editado = document.getElementById(`edit_post_${postId}_content`).textContent

                if(this.editPostForm.conteudo_editado.trim() != ''){
                    axios.put(route('api.feed.editPost', postId), {
                        conteudo_editado: this.editPostForm.conteudo_editado
                    }).then(response => {
                        if(!response.data.errors){   
                            this.recordsLoaded.data.filter(post => {
                                if(post.id == postId){
                                    post.content = this.editPostForm.conteudo_editado

                                    if(document.getElementById(`post_${postId}_date`).textContent.split('(Editado)').length == 1){
                                        document.getElementById(`post_${postId}_date`).textContent += " (Editado)"
                                    }
                                }
                            })

                            this.editPostActionResponse.post_id = postId
                            this.editPostActionResponse.message = response.data.message
                            this.editPostActionResponse.color = 'bg-green-400'

                            this.editPostForm.errors = null
                            this.closeEditPost(postId)

                        } else {                            
                            this.editPostActionResponse.post_id = postId
                            this.editPostActionResponse.message = response.data.errors
                            this.editPostActionResponse.color = 'bg-red-500'
                        }
                    })
                } else {
                    this.editPostForm.errors = 'Você precisa escrever alguma coisa no post...'
                }
            },

            closeEditPost(postId){
                document.getElementById(`edit_post_${postId}_card`).classList.value += " transform -translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`edit_post_${postId}_card`).classList.value += " hidden"
                    document.getElementById(`post_${postId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4"
                }, 300);
            },

            closeEditAlert(postId){
                document.getElementById(`alert_edit_post_${postId}`).classList.value += " transform -translate-y-full transition duration-300"
                
                setTimeout(() => {
                    this.editPostActionResponse.post_id = null
                    this.editPostActionResponse.message = ''
                    this.editPostActionResponse.color = ''
                }, 150);

            },

            // Destroy Post Section
            showDestroyPostCard(postId){
                document.getElementById(`post_${postId}_card`).classList.value += " transform translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`post_${postId}_card`).classList.value += " hidden"
                    document.getElementById(`destroy_post_${postId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4"
                }, 300);
            },

            destroyPost(postId){
                axios.delete(route('api.feed.destroyPost', postId)).then(response => {
                    if(!response.data.errors){
                        this.closeDestroyPostCard(postId, 'destroyPostMethod')

                        this.destroyPostActionResponse.post_id = postId
                        this.destroyPostActionResponse.message = response.data.message
                        this.destroyPostActionResponse.color = 'bg-green-400'

                        this.recordsLoaded.data.filter(post => {
                            if(post.id == postId){
                                var index = this.recordsLoaded.data.indexOf(post)

                                if(index > -1){
                                    this.recordsLoaded.data.splice(index, 1)
                                }
                            }
                        })
                    } else {
                        this.destroyPostActionResponse.post_id = postId
                        this.destroyPostActionResponse.message = response.data.errors
                        this.destroyPostActionResponse.color = 'bg-red-500'

                        this.closeDestroyPostCard(postId, 'feed')
                    }
                })

                this.closeDestroyPostCard(postId, 'destroyPostMethod')
            },

            closeDestroyPostCard(postId, origin = 'feed') {
                document.getElementById(`destroy_post_${postId}_card`).classList.value += " transform -translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`destroy_post_${postId}_card`).classList.value += " hidden"
                    
                    if(origin == 'feed'){
                        document.getElementById(`post_${postId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4"
                    }
                }, 300);
            },

            closeDestroyAlert(postId){
                document.getElementById(`alert_destroy_post_${postId}`).classList.value += " transform -translate-y-full transition duration-300"
                
                setTimeout(() => {
                    this.destroyPostActionResponse.post_id = null
                    this.destroyPostActionResponse.message = ''
                    this.destroyPostActionResponse.color = ''
                }, 150);
            },

            // Request the idea's user to join in it
            joinRequest(post){
                var join_button_svg = document.getElementById(`post_${post.id}_join_button`)

                axios.post(route('api.feed.joinRequest', post.id)).then(response => {
                    if(response.data.joinRequest){
                        join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-red-500"
                        join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
                        join_button_svg.children[1].textContent = "Mudei de ideia"

                        post.join_requests.length += 1

                        if(post.user_id != this.$page.props.user.id){
                            axios.post(route('api.feed.storeJoinRequestNotification'), {
                                user_to: post.user_id,
                                user_from: this.$page.props.user.id,
                                post_id: post.id
                            })
                        }
                        
                    } else if(response.data.cancelJoinRequest){
                        join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-green-400"
                        join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                        join_button_svg.children[1].textContent = "Quero participar"

                        post.join_requests.length -= 1

                        axios.delete(route('api.feed.destroyJoinRequestNotification', this.$page.props.user.id))
                    }
                })
            },

            seePost(postId){
                Inertia.get(route('seePost', postId))
            },

            // Records Section
            loadMoreRecords(dataType){
                axios.get(this.recordsLoaded.next_page_url, {
                    'loadMore': dataType,
                }).then(response => {
                    // dataType = 1 OR 2: Data not merged
                    // dataType = 3: Data merged
                    if(dataType === 3){
                        var records = []
                        var obj = response.data.data

                        Object.keys(obj).forEach(function(key) {
                            records.push(obj[key])
                        });

                        this.recordsLoaded = {
                            ...response.data,
                            data: [...this.recordsLoaded.data, ...records]
                        }

                        setTimeout(() => {
                            this.recordsLoaded.data.filter(post => {
                                if(post.join_requests){
                                    post.join_requests.filter(join_request => {
                                        if(join_request.user_id == this.$page.props.user.id){
                                            var join_button_svg = document.getElementById(`post_${post.id}_join_button`)
                                            join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-lg bg-red-500"
                                            join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
                                            join_button_svg.children[1].textContent = "Mudei de ideia"
                                        }
                                    })
                                }
                            })
                        }, 1);
                    } else {
                        this.recordsLoaded = {
                            ...response.data,
                            data: [...this.recordsLoaded.data, ...response.data.data]
                        }
    
                        setTimeout(() => {
                            this.recordsLoaded.data.filter(post => {
                                if(post.join_requests){
                                    post.join_requests.filter(join_request => {
                                        if(join_request.user_id == this.$page.props.user.id){
                                            var join_button_svg = document.getElementById(`post_${post.id}_join_button`)
                                            join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-lg bg-red-500"
                                            join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
                                            join_button_svg.children[1].textContent = "Mudei de ideia"
                                        }
                                    })
                                }
                            })
                        }, 1);
                    }

                })
            },

            // Intention = 2
            searchUser(){
                if(this.searchUserForm.search_content != '' && this.searchUserForm.search_content.trim() != ''){
                    axios.post(route('api.searchUserFromFeed'), {
                        busca: this.searchUserForm.search_content
                    }).then(response => {
                        if(!response.data.errors){
                            this.searchResults = response.data.results
                            this.searchUserResponse.message = `Resultados com: "${this.searchUserForm.search_content}"`
                        } else {
                            this.searchUserForm.error = response.data.errors
                        }
                    })

                    setTimeout(() => {
                        this.searchUserForm.reset()
                    }, 200)
                } else {
                    this.searchUserForm.error = "Você precisa digitar alguma coisa..."
                }
            },

            seeUserInfo(userId, userName){
                if(document.getElementById(`user-${userId}-info`).classList.contains('hidden')){
                    document.getElementById(`user-${userId}-info`).classList.replace('hidden', 'showable');
                    document.getElementById(`button-text-user-${userId}`).textContent = "Ver menos"
                } else {
                    document.getElementById(`user-${userId}-info`).classList.replace('showable', 'hidden');
                    document.getElementById(`button-text-user-${userId}`).textContent = `Ver mais sobre ${userName.split(" ")[0]}`
                }
            },
        },

        mounted() {
            if(this.recordsLoaded){
                this.recordsLoaded.data.sort(function(a, b){return 0.5 - Math.random()});

                this.recordsLoaded.data.filter(post => {
                    if(post.join_requests){
                        post.join_requests.filter(join_request => {
                            if(join_request.user_id == this.$page.props.user.id){
                                var join_button_svg = document.getElementById(`post_${post.id}_join_button`)
                                join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-red-500"
                                join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
                                join_button_svg.children[1].textContent = "Mudei de ideia"
                            }
                        })
                    }
                })
            }
        }
    })
</script>
