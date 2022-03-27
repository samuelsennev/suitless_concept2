<template>
    <app-layout title="Home">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mt-12 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col">
                                <div class="grid grid-cols-1 mt-12">
                                    <div class="w-full mx-2 p-2 mt-12 flex inline-flex items-center">
                                        <button @click="redirectBack()" class="bg-gray-200 p-1 rounded-full">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="flex flex-col flex-wrap sm:flex-row">
                                        <div class="w-full mt-3 mt-4">
                                            <!-- POST FOUND -->
                                            <div class="mb-4 mx-2">
                                                <div v-if="postFound">
                                                    <!-- Alert "Destroy Post" -->
                                                    <div v-if="destroyPostActionResponse.message && destroyPostActionResponse.post_id == postFound.id" 
                                                        :id="`alert_destroy_post`" 
                                                        :class="'mb-4 rounded-2xl container ' + destroyPostActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" role="alert">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <p>
                                                            {{ destroyPostActionResponse.message }}
                                                        </p>
                                                        <button @click="closeDestroyAlert()" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                                <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </div>

                                                    <!-- Post -->
                                                    <div :id="`post_card`" class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                        <!-- Alert "Edit Post" -->
                                                        <div v-if="editPostActionResponse.message && editPostActionResponse.post_id == postFound.id" 
                                                            :id="`alert_edit_post`" 
                                                            :class="'mb-4 rounded-2xl container ' + editPostActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" 
                                                            role="alert">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            <p>
                                                                {{ editPostActionResponse.message }}
                                                            </p>
                                                            <button @click="closeEditAlert()" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                                    <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                                    </path>
                                                                </svg>
                                                            </button>
                                                        </div>

                                                        <!-- Post Header -->
                                                        <div class="flex items-center justify-between mb-6">
                                                            <div class="flex items-center">
                                                                <img :src="postFound.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        {{ postFound.user.name }}
                                                                    </span>
                                                                    <span v-if="postFound.created_at == postFound.updated_at" :id="`post_${postFound.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ formatDate(new Date().getTime(), new Date(postFound.created_at).getTime()) }}
                                                                    </span>
                                                                    <span v-else :id="`post_${postFound.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                        {{ formatDate(new Date().getTime(), new Date(postFound.created_at).getTime()) }} (Editado)
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div v-if="postFound.user_id == $page.props.user.id" class="flex items-center">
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
                                                                                    <div v-if="!postFound.idea">
                                                                                        <button @click="showEditPostCard(postFound.id)" class="w-full pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-gray-200 border-none">
                                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="mt-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                                                            </svg>
                                                                                            <p class="ml-2 my-2">Editar</p>
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="mt-3 rounded-2xl text-base border-none">
                                                                                        <button @click="showDestroyPostCard(postFound.id)" class="w-full p-2 pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-red-500 hover:text-white border-none">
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
                                                            <div v-if="postFound.idea" class="w-full bg-gray-100 p-2 rounded-2xl shadow-md">
                                                                <div class="flex inline-flex items-center">
                                                                    <p class="font-bold text-lg ml-2">{{ postFound.idea.title }}</p>
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 text-base ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                    </svg>
                                                                </div>
                                                                <p class="ml-2 text-sm">{{ postFound.idea.content }}</p>
                                                            </div>
                                                            <div v-else>
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2">
                                                                    {{ postFound.content }}
                                                                </p>
                                                            </div>
                                                        </div>

                                                        <!-- Join requests -->
                                                        <div class="w-full mt-4 mb-2 flex inline-flex">
                                                            <div class="flex inline-flex items-center mx-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                                <span class="h-3 w-3 mt-1 ml-1 flex items-center text-base font-medium text-gray-400">{{ postFound.join_requests.length }}</span>
                                                            </div>
                                                        </div>

                                                        <!-- Post Interactions Section -->
                                                        <div v-if="postFound.user_id != $page.props.user.id">
                                                            <div class="border-t border-gray-100 mt-4"> 
                                                                <div class="mt-3 grid grid-cols-1 items-center">
                                                                    <div class="mx-1">
                                                                        <button 
                                                                            @click="joinRequest()" 
                                                                            class="w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-green-400"
                                                                            :id="`post_join_button`">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                            </svg>
                                                                            <span class="ml-2 text-white text-xs font-semibold md:text-base">Quero participar</span>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Edit Post Card -->
                                                    <div :id="`edit_post_card`" class="hidden shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                        <div class="flex justify-between">
                                                            <p class="text-gray-500 text-lg font-semibold">Editar post</p>
                                                            <button @click="closeEditPost()" class="bg-gray-200 rounded-full p-1 text-gray-500">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                        <div class="shadow-md rounded-2xl p-4 bg-gray-50 w-full my-4">
                                                            <div class="flex items-center justify-between mb-6">
                                                                <div class="flex items-center">
                                                                    <img :src="postFound.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                    <div class="flex flex-col">
                                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                            {{ postFound.user.name }}
                                                                        </span>
                                                                        <span v-if="postFound.created_at == postFound.updated_at" :id="`post_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            {{ formatDate(new Date().getTime(), new Date(postFound.created_at).getTime()) }}
                                                                        </span>
                                                                        <span v-else :id="`post_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            {{ formatDate(new Date().getTime(), new Date(postFound.created_at).getTime()) }} (Editado)
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="flex items-center justify-between mb-4">
                                                                <div class="w-full rounded-2xl bg-gray-200 flex items-center p-2">
                                                                    <span 
                                                                        contenteditable="true" 
                                                                        class="w-full pl-1 outline-none text-gray-600"
                                                                        :name="`edit_post_content`" 
                                                                        :id="`edit_post_content`" 
                                                                        style="border: transparent"
                                                                        value="null">
                                                                        {{ postFound.content }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <jet-input-error :message="errorFormat(editPostForm.errors)" class="px-2 mb-2 font-semibold" />
                                                            <div class="w-full grid grid-cols-3 mt-5 mb-1 flex inline-flex">
                                                                <!-- JOIN REQUESTS -->
                                                                <div class="flex inline-flex items-center mx-auto">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-400 fill-current" viewBox="0 0 24 24" stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                                    </svg>
                                                                    <span class="h-3 w-3 mt-1 ml-1 flex items-center text-base font-medium text-gray-400">{{ postFound.join_requests.length }}</span>
                                                                </div>

                                                                <!-- SHARES -->
                                                                <div class="flex inline-flex items-center mx-auto">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="transform:rotate(90deg)">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                                                    </svg>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center justify-end mt-4">
                                                            <jet-button @click="editPost()" class="ml-4 shadow-md" onclick="disabled">
                                                                Salvar
                                                            </jet-button>
                                                        </div>
                                                    </div>

                                                    <!-- Destroy Post Card -->
                                                    <div :id="`destroy_post_card`" class="hidden shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                        <div class="flex justify-between">
                                                            <p class="text-gray-500 text-lg font-semibold">Apagar post</p>
                                                            <button @click="closeDestroyPostCard()" class="bg-gray-200 rounded-full p-1 text-gray-500">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                        <div class="shadow-md rounded-2xl p-4 bg-gray-50 w-full my-4">
                                                            <div class="flex items-center justify-between mb-6">
                                                                <div class="flex items-center">
                                                                    <img :src="postFound.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                                    <div class="flex flex-col">
                                                                        <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                            {{ postFound.user.name }}
                                                                        </span>
                                                                        <span v-if="postFound.created_at == postFound.updated_at" :id="`post_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            {{ formatDate(new Date().getTime(), new Date(postFound.created_at).getTime()) }}
                                                                        </span>
                                                                        <span v-else :id="`post_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            {{ formatDate(new Date().getTime(), new Date(postFound.created_at).getTime()) }} (Editado)
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="flex items-center justify-between mb-4 space-x-12">
                                                                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2">
                                                                    {{ postFound.content }}
                                                                </p>
                                                            </div>
                                                            
                                                            <div class="w-full grid grid-cols-3 mt-5 mb-1 flex inline-flex">
                                                                <!-- JOIN REQUESTS -->
                                                                <div class="flex inline-flex items-center mx-auto">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                    </svg>
                                                                    <span class="h-3 w-3 mt-1 ml-1 flex items-center text-base font-medium text-gray-400">{{ postFound.join_requests.length }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center justify-end mt-4">
                                                            <jet-button @click="destroyPost()" class="ml-4 shadow-md" onclick="disabled">
                                                                Apagar
                                                            </jet-button>
                                                        </div>
                                                    </div>

                                                    <!-- POST DELETED ALERT CARD -->
                                                    <div class="hidden" id="deleted_post_alert">
                                                        <div class="flex items-center justify-between mb-4">
                                                            <div class="flex items-center">
                                                                <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        Time Suitless
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="w-full">
                                                            <p class="text-base px-2">
                                                                Esse post não existe mais... não tem mais nada para fazer aqui hehe. Para voltar ao feed, <jet-nav-link :href="route('home')" class="underline hover:text-gray-300">clique aqui</jet-nav-link> !
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <!-- Users assigned in this idea -->
                                                    <div v-if="postFound.join_requests.length > 0">
                                                        <div class="p-2">
                                                            <p class="text-gray-500 font-semibold text-md">Usuários que gostariam de participar</p>
                                                        </div>
                                                        <jet-nav-link 
                                                        v-for="join_request in postFound.join_requests" 
                                                        :key="join_request.id" 
                                                        :href="route('get-userPage', join_request.user.name.replaceAll(' ', '_'))" 
                                                        class="w-full">
                                                            <div class="w-full shadow-md rounded-2xl p-3 bg-white dark:bg-gray-700 w-full hover:cursor-pointer hover:bg-gray-200 hover:">
                                                                <div class="flex items-center justify-between">
                                                                    <div class="flex items-center">
                                                                        <img :src="join_request.user.profile_photo_url" :alt="join_request.user.name" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                                        <div class="flex flex-col">
                                                                            <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                                {{ join_request.user.name }}
                                                                            </span>
                                                                            <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                                                {{ join_request.user.bio }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex items-center">
                                                                        <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                                                                            {{ join_request.user.role }}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </jet-nav-link>     
                                                        </div>
                                                    <div v-else>
                                                        <p class="text-gray-500 font-semibold text-md">Nenhum mostrou interesse ainda...</p>
                                                    </div>
                                                </div>
                                                <div v-else>
                                                    <div class="shadow-md rounded-2xl mb-4 p-4 bg-white dark:bg-gray-700">
                                                        <div class="flex items-center justify-between mb-4">
                                                            <div class="flex items-center">
                                                                <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                                                                <div class="flex flex-col">
                                                                    <span class="font-bold text-md text-black dark:text-white ml-2">
                                                                        Time Suitless
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="w-full">
                                                            <p class="text-base px-2">
                                                                Ops, esse post não está mais disponível... <jet-button @click="goToHome()" class="underline hover:text-gray-300">Volte ao feed</jet-button> !
                                                            </p>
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
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import JetDropdown from '@/Jetstream/Dropdown.vue'
    import JetDialogModal from '@/Jetstream/DialogModal.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton.vue'
    import moment from 'moment';
    import { Inertia } from '@inertiajs/inertia'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetNavLink,
            JetDropdown,
            JetInputError,
            JetDialogModal,
            JetButton,
            JetSecondaryButton,
            name: 'modal',
        },

        props: {
            postFound: Object,
            // forums: Object
        },

        data() {
            return {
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

                postsLoaded: this.posts,
            }
        },

        methods: {
            formatDate: function(current, previous) {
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

            redirectBack(){
                var previousPage = window.history.back();
                Inertia.get(previousPage)
            },

            // Edit Post Section
            showEditPostCard(){
                document.getElementById(`post_card`).classList.value += " transform translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`post_card`).classList.value += " hidden"
                    document.getElementById(`edit_post_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4"
                }, 300);
            },

            editPost() {
                this.editPostForm.conteudo_editado = document.getElementById(`edit_post_content`).textContent

                if(this.editPostForm.conteudo_editado.trim() != ''){
                    axios.put(route('api.feed.editPost', this.postFound.id), {
                        conteudo_editado: this.editPostForm.conteudo_editado
                    }).then(response => {
                        if(!response.data.errors){   
                            this.postFound.content = this.editPostForm.conteudo_editado
                            
                            if(document.getElementById(`post_date`).textContent.split('(Editado)').length == 1){
                                document.getElementById(`post_date`).textContent += " (Editado)"
                            }

                            this.editPostActionResponse.post_id = this.postFound.id
                            this.editPostActionResponse.message = response.data.message
                            this.editPostActionResponse.color = 'bg-green-400'

                            this.editPostForm.errors = null
                            this.closeEditPost()

                        } else {                            
                            this.editPostActionResponse.post_id = this.postFound.id
                            this.editPostActionResponse.message = response.data.errors
                            this.editPostActionResponse.color = 'bg-red-400'
                        }
                    })
                } else {
                    this.editPostForm.errors = 'Você precisa escrever alguma coisa no postFound...'
                }
            },

            closeEditPost() {
                document.getElementById(`edit_post_card`).classList.value += " transform -translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`edit_post_card`).classList.value += " hidden"
                    document.getElementById(`post_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4"
                }, 300);
            },

            closeEditAlert(){
                document.getElementById(`alert_edit_post`).classList.value += " transform -translate-y-full transition duration-300"
                
                setTimeout(() => {
                    this.editPostActionResponse.post_id = null
                    this.editPostActionResponse.message = ''
                    this.editPostActionResponse.color = ''
                }, 150);

            },

            // Destroy Post Section
            showDestroyPostCard(){
                document.getElementById(`post_card`).classList.value += " transform translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`post_card`).classList.value += " hidden"
                    document.getElementById(`destroy_post_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4"
                }, 300);
            },

            destroyPost() {
                axios.delete(route('api.feed.destroyPost', this.postFound.id)).then(response => {
                    if(!response.data.errors){
                        this.closeDestroyPostCard('destroyPostMethod')

                        this.destroyPostActionResponse.post_id = this.postFound.id
                        this.destroyPostActionResponse.message = response.data.message
                        this.destroyPostActionResponse.color = 'bg-green-400'

                        document.getElementById('deleted_post_alert').classList.value = 'shadow-md rounded-2xl mb-4 p-4 bg-white dark:bg-gray-700'
                    } else {
                        this.destroyPostActionResponse.post_id = this.postFound.id
                        this.destroyPostActionResponse.message = response.data.errors
                        this.destroyPostActionResponse.color = 'bg-red-400'

                        this.closeDestroyPostCard('feed')
                    }
                })

                this.closeDestroyPostCard('destroyPostMethod')
            },

            closeDestroyPostCard(origin = 'feed') {
                document.getElementById(`destroy_post_card`).classList.value += " transform -translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`destroy_post_card`).classList.value += " hidden"
                    
                    if(origin == 'feed'){
                        document.getElementById(`post_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4"
                    }
                }, 300);
            },

            closeDestroyAlert(){
                document.getElementById(`alert_destroy_post`).classList.value += " transform -translate-y-full transition duration-300"
                
                setTimeout(() => {
                    this.destroyPostActionResponse.post_id = null
                    this.destroyPostActionResponse.message = ''
                    this.destroyPostActionResponse.color = ''
                }, 150);
            },

            // Request the idea's user to join in it
            joinRequest(){
                var join_button_svg = document.getElementById(`post_join_button`)

                axios.post(route('api.feed.joinRequest', this.postFound.id)).then(response => {
                    if(response.data.joinRequest){
                        join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-red-500"
                        join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
                        join_button_svg.children[1].textContent = "Mudei de ideia"

                        axios.post(route('api.feed.storeJoinRequestNotification'), {
                            user_to: this.postFound.user_id,
                            user_from: this.$page.props.user.id,
                            post_id: this.postFound.id
                        })

                    } else{
                        join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-green-400"
                        join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                        join_button_svg.children[1].textContent = "Quero participar"

                        axios.delete(route('api.feed.destroyJoinRequestNotification', this.$page.props.user.id))
                    }

                    Inertia.reload()
                })
            },

            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },
        },

        mounted() {
            if(this.postFound.join_requests.length > 0){
                this.postFound.join_requests.filter(join_request => {
                    if(join_request.user_id == this.$page.props.user.id){
                        var join_button_svg = document.getElementById(`post_join_button`)
                        join_button_svg.classList.value = "w-full p-2 text-white flex items-center justify-center border-none rounded-2xl shadow-md bg-red-500"
                        join_button_svg.children[0].children[0].attributes.getNamedItem('d').value = "M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
                        join_button_svg.children[1].textContent = "Mudei de ideia"
                    }
                })
            }
        }
    })
</script>
