<template>
    <app-layout title="Home">
        <div class="max-w-lg mx-auto">
            <main v-if="$page.props.user.isAdmin == 1" class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 mt-10 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col">
                                <div class="grid grid-cols-1 mt-8">
                                    <div class="flex flex-col flex-wrap sm:flex-row">
                                        <div class="w-full mt-3 mb-10">

                                            <!-- POST FOUND -->
                                            <div class="mb-4 mx-2">
                                                <div v-if="postFound">
                                                    <!-- Alert "Destroy Post" -->
                                                    <div v-if="destroyPostActionResponse.message && destroyPostActionResponse.post_id == postFound.id" 
                                                        :id="`alert_destroy_post_${postFound.id}`" 
                                                        :class="'mb-4 rounded-2xl container ' + destroyPostActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" role="alert">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <p>
                                                            {{ destroyPostActionResponse.message }}
                                                        </p>
                                                        <button @click="closeDestroyAlert(postFound.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                                <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </div>

                                                    <!-- Post -->
                                                    <div :id="`post_${postFound.id}_card`" class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                        <!-- Alert "Edit Post" -->
                                                        <div v-if="editPostActionResponse.message && editPostActionResponse.post_id == postFound.id" 
                                                            :id="`alert_edit_post_${postFound.id}`" 
                                                            :class="'mb-4 rounded-2xl container ' + editPostActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" 
                                                            role="alert">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            <p>
                                                                {{ editPostActionResponse.message }}
                                                            </p>
                                                            <button @click="closeEditAlert(postFound.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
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
                                                                                    <button @click="showEditPostCard(postFound.id)" class="w-full pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-gray-200 border-none">
                                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                                                        </svg>
                                                                                        <p class="ml-2 my-2">Editar</p>
                                                                                    </button>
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
                                                            <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2">
                                                                {{ postFound.content }}
                                                            </p>
                                                        </div>

                                                        <!-- Post Interactions Section -->
                                                        <div class="border-t border-gray-100 mt-4">
                                                            <div class="my-1 grid grid-cols-2 items-center">
                                                                <div class="mx-1">
                                                                    <button class="w-full p-2 text-gray-500 flex items-center border-none rounded-lg hover:bg-gray-100">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                                        </svg>
                                                                    </button>
                                                                </div>
                                                                <div class="mx-1">
                                                                    <button class="w-full p-2 text-gray-500 flex items-center border-none rounded-lg hover:bg-gray-100" style="transform:rotateY(180deg)">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                                                        </svg>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="border-b border-gray-100"></div>
                                                            <div :id="`post_${postFound.id}_comments`">
                                                                <div class="hidden w-full" :id="`post_${postFound.id}_show_all_comments`">
                                                                    <a :href="route('seePost', postFound.id)" class="mx-2 mt-1 p-2 hover:text-gray-500 hover:underline">Ver todos os comentarios</a>
                                                                </div>
                                                                <div v-for="comment in postFound.comments" :key="comment.id" class="p-1 mt-1">
                                                                    <div class="w-full flex inline-flex">
                                                                        <img :src="comment.user.profile_photo_url" class="h-8 w-8 mt-1 rounded-full object-cover flex-shrink-0" :alt="comment.user.name">
                                                                        <div class="w-full p-2 ml-1 rounded-2xl bg-gray-100">
                                                                            <div class="flex items-center justify-between">
                                                                                <p class="font-bold text-sm">{{ comment.user.name }}</p>
                                                                            </div>
                                                                            <p class="break-all w-full">{{ comment.content }}</p>
                                                                        </div>
                                                                        <div v-if="comment.user.id == $page.props.user.id" class="flex items-center">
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
                                                                                                Seu comentário
                                                                                            </div>
                                                                                            <div class="grid grid-cols-1 px-4 pb-3">
                                                                                                <button class="w-full pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-gray-200 border-none">
                                                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                                                                    </svg>
                                                                                                    <p class="ml-2 my-2">Editar</p>
                                                                                                </button>
                                                                                                <div class="mt-3 rounded-2xl text-base border-none">
                                                                                                    <button class="w-full p-2 pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-red-500 hover:text-white border-none">
                                                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                                                        </svg>
                                                                                                        <p class="ml-2">Apagar</p>
                                                                                                    </button>
                                                                                                </div>
                                                                                                <!-- <button @click="showEditPostCard(post.id)" class="w-full pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-gray-200 border-none">
                                                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                                                                    </svg>
                                                                                                    <p class="ml-2 my-2">Editar</p>
                                                                                                </button>
                                                                                                <div class="mt-3 rounded-2xl text-base border-none">
                                                                                                    <button @click="showDestroyPostCard(post.id)" class="w-full p-2 pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-red-500 hover:text-white border-none">
                                                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                                                        </svg>
                                                                                                        <p class="ml-2">Apagar</p>
                                                                                                    </button>
                                                                                                </div> -->
                                                                                            </div>
                                                                                        </div>
                                                                                    </template>
                                                                                </jet-dropdown>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="w-full flex items-center justify-end">
                                                                        <span class="text-gray-600 my-1 font-bold text-sm mr-3">Curtir</span>
                                                                        <span class="text-gray-600 my-1 font-bold text-sm mr-3">Responder</span>
                                                                        <span class="text-gray-400 my-1 text-sm">{{ formatDate(new Date().getTime(), new Date(comment.created_at).getTime()) }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="my-2 border-b border-gray-100"></div>
                                                            </div>
                                                            <div class="p-2 mt-1 w-full flex inline-flex items-center">
                                                                <img :src="$page.props.user.profile_photo_url" class="h-8 w-8 rounded-full object-cover flex-shrink-0" :alt="$page.props.user.name">
                                                                <div class="w-full rounded-2xl bg-gray-200 flex items-center ml-1">
                                                                    <input class="w-10/12 h-9 border-transparent focus:border-transparent focus:ring-0 rounded-full bg-gray-200" type="text" :name="`post_${postFound.id}_comment_input`" :id="`post_${postFound.id}_comment_input`" placeholder="Escreva alguma coisa..." required>
                                                                    <button @click="storeComment(postFound.id)" class="w-2/12 h-full rounded-r-full hover:cursor-pointer">
                                                                        <svg class="stroke-cyan-500 w-6 h-6 float-right mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                                        </svg>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Edit Post Card -->
                                                    <div :id="`edit_post_${postFound.id}_card`" class="hidden shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                        <div class="flex justify-between">
                                                            <p class="text-gray-500 text-lg font-semibold">Editar post</p>
                                                            <button @click="closeEditPost(postFound.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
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
                                                                        <span v-if="postFound.created_at == postFound.updated_at" :id="`post_${postFound.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            {{ formatDate(new Date().getTime(), new Date(postFound.created_at).getTime()) }}
                                                                        </span>
                                                                        <span v-else :id="`post_${postFound.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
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
                                                                        :name="`edit_post_${postFound.id}_content`" 
                                                                        :id="`edit_post_${postFound.id}_content`" 
                                                                        style="border: transparent"
                                                                        value="null">
                                                                        {{ postFound.content }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <jet-input-error :message="errorFormat(editPostForm.errors)" class="px-2 mb-2 font-semibold" />
                                                            <div class="mt-3 mb-1 border-t border-gray-200">
                                                                <div class="mt-2 grid grid-cols-2 items-center">
                                                                    <div class="mx-2">
                                                                        <div class="w-full border-none rounded-lg hover:bg-gray-100">
                                                                            <p class="text-center w-full">
                                                                                Curtir
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mx-2">
                                                                        <div class="w-full items-center border-none rounded-lg hover:bg-gray-100">
                                                                            <p class="text-center w-full">
                                                                                Compartilhar
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="p-2 mt-2 w-full bg-gray-100 rounded-full border">
                                                                    <p class="pl-3 text-gray-400">Faça um comentário</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center justify-end mt-4">
                                                            <jet-button @click="editPost(postFound.id)" class="ml-4 shadow-md" onclick="disabled">
                                                                Salvar
                                                            </jet-button>
                                                        </div>
                                                    </div>

                                                    <!-- Destroy Post Card -->
                                                    <div :id="`destroy_post_${postFound.id}_card`" class="hidden shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
                                                        <div class="flex justify-between">
                                                            <p class="text-gray-500 text-lg font-semibold">Apagar post</p>
                                                            <button @click="closeDestroyPostCard(postFound.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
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
                                                                        <span v-if="postFound.created_at == postFound.updated_at" :id="`post_${postFound.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
                                                                            {{ formatDate(new Date().getTime(), new Date(postFound.created_at).getTime()) }}
                                                                        </span>
                                                                        <span v-else :id="`post_${postFound.id}_date`" class="text-sm text-gray-500 dark:text-white ml-2">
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
                                                            
                                                            <div class="mt-3 mb-1 border-t border-gray-200">
                                                                <div class="mt-2 grid grid-cols-2 items-center">
                                                                    <div class="mx-2">
                                                                        <div class="w-full border-none rounded-lg hover:bg-gray-100">
                                                                            <p class="text-center w-full">
                                                                                Curtir
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mx-2">
                                                                        <div class="w-full items-center border-none rounded-lg hover:bg-gray-100">
                                                                            <p class="text-center w-full">
                                                                                Compartilhar
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="p-2 mt-2 w-full bg-gray-100 rounded-full border">
                                                                    <p class="pl-3 text-gray-400">Faça um comentário</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex items-center justify-end mt-4">
                                                            <jet-button @click="destroyPost(postFound.id)" class="ml-4 shadow-md" onclick="disabled">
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
                                                                Esse post não existe mais... não tem mais nada para fazer aqui hehe. Para voltar ao feed, <a :href="route('home')" class="underline hover:text-gray-300">clique aqui</a>!
                                                            </p>
                                                        </div>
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
                                                                Esse post não existe... <a :href="route('home')" class="underline hover:text-gray-300">Volte ao feed</a>!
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
            forums: Object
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

                splicedComments: {
                    post: {
                        post_id: '',
                        comments: []
                    }
                }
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

            // Edit Post Section
            showEditPostCard(postId){
                document.getElementById(`post_${postId}_card`).classList.value += " transform translate-x-full transition duration-300"
                
                setTimeout(() => {
                    document.getElementById(`post_${postId}_card`).classList.value += " hidden"
                    document.getElementById(`edit_post_${postId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4"
                }, 300);
            },

            editPost(postId) {
                this.editPostForm.conteudo_editado = document.getElementById(`edit_post_${postId}_content`).textContent

                if(this.editPostForm.conteudo_editado.trim() != ''){
                    axios.put(route('api.feed.editPost', postId), {
                        conteudo_editado: this.editPostForm.conteudo_editado
                    }).then(response => {
                        if(!response.data.errors){   
                            this.postFound.content = this.editPostForm.conteudo_editado
                            
                            if(document.getElementById(`post_${postId}_date`).textContent.split('(Editado)').length == 1){
                                document.getElementById(`post_${postId}_date`).textContent += " (Editado)"
                            }

                            this.editPostActionResponse.post_id = postId
                            this.editPostActionResponse.message = response.data.message
                            this.editPostActionResponse.color = 'bg-green-400'

                            this.editPostForm.errors = null
                            this.closeEditPost(postId)

                        } else {                            
                            this.editPostActionResponse.post_id = postId
                            this.editPostActionResponse.message = response.data.errors
                            this.editPostActionResponse.color = 'bg-red-400'
                        }
                    })
                } else {
                    this.editPostForm.errors = 'Você precisa escrever alguma coisa no postFound...'
                }
            },

            closeEditPost(postId) {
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

            destroyPost(postId) {
                axios.delete(route('api.feed.destroyPost', postId)).then(response => {
                    if(!response.data.errors){
                        this.closeDestroyPostCard(postId, 'destroyPostMethod')

                        this.destroyPostActionResponse.post_id = postId
                        this.destroyPostActionResponse.message = response.data.message
                        this.destroyPostActionResponse.color = 'bg-green-400'

                        document.getElementById('deleted_post_alert').classList.value = 'shadow-md rounded-2xl mb-4 p-4 bg-white dark:bg-gray-700'
                    } else {
                        this.destroyPostActionResponse.post_id = postId
                        this.destroyPostActionResponse.message = response.data.errors
                        this.destroyPostActionResponse.color = 'bg-red-400'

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

            // Comments Section
            storeComment(postId){
                axios.post(route('api.feed.storeComment', postId), {
                    content: document.getElementById(`post_${postId}_comment_input`).value
                }).then(response => {
                    document.getElementById(`post_${postId}_comment_input`).value = ''

                    if(response.data.comment){
                        this.postsLoaded.data.filter(post => {
                            if(postFound.id == postId){
                                if(postFound.comments.length + 1 <= 3){
                                    postFound.comments.push(response.data.comment)
                                } else {
                                    this.spliceComments(post)
                                    postFound.comments.splice(1, 1)
                                    postFound.comments.push(response.data.comment)
                                    document.getElementById(`post_${postId}_show_all_comments`).classList.value = "w-full"
                                }
                            }
                        })
                    }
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
    })
</script>
