<template>
    <app-layout title="Meu Perfil">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 mt-20 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                <div class="shadow-md rounded-2xl mb-3 p-3 bg-white mx-2">
                                    <div class="w-full">
                                        <div class="flex items-center">
                                            <img :src="user.profile_photo_url" :alt="user.name" class="h-20 w-20 rounded-full inline-block object-cover flex-shrink-0">
                                            <div class="flex flex-col">
                                                <span class="font-bold text-xl text-black ml-2">
                                                    {{ user.name }}
                                                </span>
                                                <div v-if="user.role != null">
                                                    <span class="text-sm text-gray-500 ml-2">
                                                        {{ user.role }}(a)
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="w-full mt-4 mx-2">
                                            <p class="text-base text-gray-500 ml-2">
                                                {{ user.bio }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- <a href="#" v-scroll-to="'#element'">Scroll to #element</a> -->

                                <!-- OCCUPATION AREAS SECTION -->
                                <OccupationArea :user-occupation-areas="userOccupationAreas"/>
                                <hr class="border border-gray-100">

                                <!-- EXPERIENCES SECTION -->
                                <Experiences :user-experiences="userExperiences"/>
                                <hr class="border border-gray-100">

                                <!-- GRADUATIONS SECTION -->
                                <div class="mb-2 mx-2 inline-block">
                                    <div class="flex flex-col">
                                        <div class="w-full">
                                            <div class="flex items-center">
                                                <p class="ml-2 text-base inline-block">
                                                    Certificados
                                                </p>
                                                <div class="flex flex-col">
                                                    <div
                                                        @click="addGrad = !addGrad"
                                                        class="inline-flex ml-3 bg-white rounded-full shadow-md hover:bg-gray-600 hover:text-white hover:cursor-pointer">
                                                        <p class="w-full font-bold text-xs p-1 mx-1 text-center" id="addText">
                                                            +
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Add Grad Form -->
                                        <div :class="{'hidden': ! addGrad}" class="w-full mt-2 mb-3" id="addExpForm">
                                            <div class="bg-white rounded-2xl shadow-md flex p-6 px-auto overflow-hidden">
                                                <div class="w-full">
                                                    <form v-on:submit.prevent="storeGrad">
                                                        <div class="w-full">
                                                            <label for="instituicao">Qual a instituição?</label>
                                                            <jet-input-error :message="errorFormat(gradForm.errors.instituicao)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="w-full pt-3 border-b-2">
                                                            <input class="w-full rounded border-none" type="text" name="instituicao" id="instituicao" placeholder="Ex.: Empresa X" maxlength="50">
                                                        </div>
                                                        <div class="w-full pt-3">
                                                            <label for="formacao">Qual é a formação?</label>
                                                            <jet-input-error :message="errorFormat(gradForm.errors.formacao)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="w-full pt-3 border-b-2">
                                                            <input class="w-full rounded border-none" type="text" name="formacao" id="formacao" placeholder="Ex.: Formação/Certificado em Marketing" maxlength="100">
                                                        </div>
                                                        <div class="w-full pt-3">
                                                            <label for="data_da_formacao">Quando se formou/formará?</label>
                                                            <jet-input-error :message="errorFormat(gradForm.errors.data_da_formacao)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="w-full pt-3 border-b-2">
                                                            <input class="w-full rounded border-none" type="text" name="data_da_formacao" id="data_da_formacao" placeholder="Ex.: Fev de 2020" maxlength="30">
                                                        </div>
                                                        <button class="w-full p-1 mt-3 rounded bg-gray-100 hover:bg-gray-300 hover:text-white font-semibold" type="submit">Enviar</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Graduations -->
                                    <div v-for="graduation in userGraduations" :key="graduation.id" class="my-4">
                                        <!-- Alert "Destroy Graduation" -->
                                        <div v-if="destroyGradActionResponse.message && destroyGradActionResponse.graduation_id == graduation.id"
                                            :id="`alert_destroy_grad_${graduation.id}`"
                                            :class="'mb-4 rounded-2xl container ' + destroyGradActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" role="alert">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <p>
                                                {{ destroyGradActionResponse.message }}
                                            </p>
                                            <button @click="closeDestroyGradAlert(graduation.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                    <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Graduation -->
                                        <div :id="`graduation_${graduation.id}_card`" class="shadow-md rounded-2xl my-4 p-3 bg-white w-full">
                                            <!-- Alert "Edit Graduation" -->
                                            <div v-if="editGradActionResponse.message && editGradActionResponse.graduation_id == graduation.id"
                                                :id="`alert_edit_grad_${graduation.id}`"
                                                :class="'mb-4 rounded-2xl container ' + editGradActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'"
                                                role="alert">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <p>
                                                    {{ editGradActionResponse.message }}
                                                </p>
                                                <button @click="closeEditAlert(graduation.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                                                        <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </div>

                                            <!-- Graduation Header -->
                                            <div class="flex items-center justify-between mb-2">
                                                <div class="flex items-center">
                                                    <img :src="user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-md text-black ml-2">
                                                            {{ user.name }}
                                                        </span>
                                                        <span v-if="graduation.created_at == graduation.updated_at" :id="`graduation_${graduation.id}_date`" class="text-sm text-gray-500 ml-2">
                                                            {{ formatDate(new Date().getTime(), new Date(graduation.created_at).getTime()) }}
                                                        </span>
                                                        <span v-else :id="`graduation_${graduation.id}_date`" class="text-sm text-gray-500 ml-2">
                                                            {{ formatDate(new Date().getTime(), new Date(graduation.created_at).getTime()) }} (Editado)
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="flex items-center">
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
                                                                        Seu certificado
                                                                    </div>
                                                                    <div class="grid grid-cols-1 px-4 pb-3">
                                                                        <button @click="editGradCard(graduation.id)" class="w-full pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-gray-200 border-none">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="mt-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                                            </svg>
                                                                            <p class="ml-2 my-2">Editar</p>
                                                                        </button>
                                                                        <div class="mt-3 rounded-2xl text-base border-none">
                                                                            <button @click="destroyGradCard(graduation.id)" class="w-full p-2 pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-red-500 hover:text-white border-none">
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

                                            <!-- Graduation body -->
                                            <div class="flex items-center justify-between space-x-12">
                                                <div class="flex flex-col">
                                                    <span class="font-bold text-lg text-black ml-2">
                                                        {{ graduation.course }}
                                                    </span>
                                                    <span class="text-sm text-gray-500 ml-2">
                                                        {{ graduation.locale }} - {{ graduation.graduation_date }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Edit Grad Card -->
                                        <div :id="`edit_graduation_${graduation.id}_card`" class="hidden shadow-md rounded-2xl my-4 p-3 bg-white w-full">
                                            <div class="flex justify-between">
                                                <p class="text-gray-500 text-lg font-semibold">Editar Certificado</p>
                                                <button @click="closeEditGradCard(graduation.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <!-- Graduation Header -->
                                            <div class="shadow-md rounded-2xl my-4 p-3 bg-gray-50 w-full">
                                                <div class="w-full flex mb-6">
                                                    <div class="flex items-center">
                                                        <img :src="user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                        <div class="flex flex-col">
                                                            <span class="font-bold text-md text-black ml-2">
                                                                {{ user.name }}
                                                            </span>
                                                            <span v-if="graduation.created_at == graduation.updated_at" :id="`graduation_${graduation.id}_date`" class="text-sm text-gray-500 ml-2">
                                                                {{ formatDate(new Date().getTime(), new Date(graduation.created_at).getTime()) }}
                                                            </span>
                                                            <span v-else :id="`graduation_${graduation.id}_date`" class="text-sm text-gray-500 ml-2">
                                                                {{ formatDate(new Date().getTime(), new Date(graduation.created_at).getTime()) }} (Editado)
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Graduation body -->
                                                <div class="w-full">
                                                    <div class="flex flex-col">
                                                        <form v-on:submit.prevent="updateGrad(graduation.id)">
                                                            <div class="w-full">
                                                                <label for="update_instituicao">Qual é a instituição?</label>
                                                                <div >
                                                                    <jet-input-error :message="errorFormat(editGradForm.errors.instituicao)"  class="mt-2 font-semibold" />
                                                                </div>
                                                            </div>
                                                            <div class="w-full pt-3 border-b-2">
                                                                <input class="w-full bg-transparent border-transparent focus:border-transparent focus:ring-0 rounded border-none" type="text" name="update_instituicao" :id="`update_instituicao_${graduation.id}`" placeholder="Ex.: Empresa X" maxlength="50" :value="graduation.locale">
                                                            </div>
                                                            <div class="w-full pt-3">
                                                                <label for="update_formacao">Qual é a formação?</label>
                                                                <jet-input-error :message="errorFormat(editGradForm.errors.formacao)"  class="mt-2 font-semibold" />
                                                            </div>
                                                            <div class="w-full pt-3 border-b-2">
                                                                <input class="w-full bg-transparent border-transparent focus:border-transparent focus:ring-0 rounded border-none" type="text" name="update_formacao" :id="`update_formacao_${graduation.id}`" placeholder="Ex.: Programador Web" maxlength="100" :value="graduation.course">
                                                            </div>
                                                            <div class="w-full pt-3">
                                                                <label for="update_data_da_formacao">Quando se formou/formará?</label>
                                                                <jet-input-error :message="errorFormat(editGradForm.errors.data_da_formacao)"  class="mt-2 font-semibold" />
                                                            </div>
                                                            <div class="w-full pt-3 border-b-2">
                                                                <input class="w-full bg-transparent border-transparent focus:border-transparent focus:ring-0 rounded border-none" type="text" name="update_data_da_formacao" :id="`update_data_da_formacao_${graduation.id}`" placeholder="Ex.: Fev de 2020" maxlength="30" :value="graduation.graduation_date">
                                                            </div>
                                                            <div class="flex items-center justify-end mt-8">
                                                                <jet-button class="ml-4 shadow-md" onclick="disabled">
                                                                    Editar
                                                                </jet-button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Destroy Grad Card -->
                                        <div :id="`destroy_graduation_${graduation.id}_card`" class="hidden shadow-md rounded-2xl my-4 p-3 bg-white w-full">
                                            <div class="flex justify-between">
                                                <p class="text-gray-500 text-lg font-semibold">Apagar Certificado</p>
                                                <button @click="closeDestroyGradCard(graduation.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <!-- Graduation Header -->
                                            <div class="shadow-md rounded-2xl my-4 p-3 bg-gray-50 w-full">
                                                <div class="w-full flex mb-6">
                                                    <div class="flex items-center">
                                                        <img :src="user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                                                        <div class="flex flex-col">
                                                            <span class="font-bold text-md text-black ml-2">
                                                                {{ user.name }}
                                                            </span>
                                                            <span v-if="graduation.created_at == graduation.updated_at" :id="`graduation_${graduation.id}_date`" class="text-sm text-gray-500 ml-2">
                                                                {{ formatDate(new Date().getTime(), new Date(graduation.created_at).getTime()) }}
                                                            </span>
                                                            <span v-else :id="`graduation_${graduation.id}_date`" class="text-sm text-gray-500 ml-2">
                                                                {{ formatDate(new Date().getTime(), new Date(graduation.created_at).getTime()) }} (Editado)
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Graduation body -->
                                                <div class="flex items-center justify-between mb-4 space-x-12">
                                                    <div class="flex flex-col">
                                                        <span class="font-bold text-base text-black ml-2">
                                                            {{ graduation.course }}
                                                        </span>
                                                        <span class="text-sm text-gray-500 ml-2">
                                                            {{ graduation.locale }} - {{ graduation.graduation_date }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="flex items-center justify-end">
                                                    <jet-button @click="destroyGrad(graduation.id)" class="ml-4 shadow-md" onclick="disabled">
                                                        Apagar
                                                    </jet-button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- <div id="element">
                                    Hi. I'm #element.
                                </div> -->

                                <!-- IDEAS SECTION -->
                                <!-- <hr class="border border-gray-100">
                                <div class="w-full ml-4">
                                    <p class="text-base">
                                        Ideias
                                    </p>
                                </div>
                                <div v-if="userIdeasLoaded.data.length > 0">
                                    <div v-for="idea in userIdeasLoaded.data" :key="idea.id" class="my-2 mx-2">
                                        <idea
                                            :ideaId="idea.id"
                                            :title="idea.title"
                                            :description="idea.description"
                                            :joinRequestsCounter="idea.join_requests.length"
                                            :joinRequests="idea.join_requests"
                                            :createdAt="idea.created_at"
                                            :updatedAt="idea.updated_at"
                                            :authorId="$page.props.user.id"
                                            :authorName="$page.props.user.name"
                                            :authorProfilePhoto="$page.props.user.profile_photo_url"
                                            :authorLastSeen="$page.props.user.last_seen"
                                        ></idea>
                                    </div>
                                    <div v-if="userIdeasLoaded.next_page_url != null" class="mx-2">
                                        <button @click="goToMyIdeas()" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                    </div>
                                </div>
                                <div v-else class="w-full mt-2">
                                    <p class="w-full text-center text-gray-500">Ainda não adicionou</p>
                                </div> -->

                                <!-- Interested Ideas -->
                                <!-- <div class="w-full mt-6">
                                    <p class="text-base font-semibold mx-2 text-gray-600">
                                        Ideias que esse usuário tem interesse
                                    </p>
                                </div> -->

                                <!-- Ideas -->
                                <!-- <div v-if="userJoinRequestsLoaded.data.length > 0">
                                    <div v-for="joinRequest in userJoinRequestsLoaded.data" :key="joinRequest.id" class="my-2 mx-2">
                                        <idea
                                            :ideaId="joinRequest.idea.id"
                                            :title="joinRequest.idea.title"
                                            :description="joinRequest.idea.description"
                                            :joinRequestsCounter="joinRequest.idea.join_requests.length"
                                            :joinRequests="joinRequest.idea.join_requests"
                                            :createdAt="joinRequest.idea.created_at"
                                            :updatedAt="joinRequest.idea.updated_at"
                                            :authorId="joinRequest.idea.author.id"
                                            :authorName="joinRequest.idea.author.name"
                                            :authorProfilePhoto="joinRequest.idea.author.profile_photo_url"
                                            :authorLastSeen="joinRequest.idea.author.last_seen"
                                        ></idea>
                                    </div>
                                    <div v-if="userJoinRequestsLoaded.next_page_url != null" class="mx-2">
                                        <button @click="goToMyIdeas()" class="w-full p-2 bg-white text-gray-500 rounded-2xl shadow-md">Carregar mais</button>
                                    </div>
                                </div>
                                <div v-else class="w-full mt-2">
                                    <p class="w-full text-center text-gray-500">Ainda não se interessou por nenhuma</p>
                                </div> -->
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
    import moment from 'moment';
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetDropdown from '@/Jetstream/Dropdown.vue'
    import JetButton from '@/Jetstream/Button.vue'
    import axios from 'axios';
    import { Inertia } from '@inertiajs/inertia'
    import Idea from '@/Components/Ideas/IdeaCard.vue'
    import OccupationArea from './Components/OccupationArea/Index.vue';
    import Experiences from './Components/Experiences/Index.vue';

    export default defineComponent({
        components: {
            AppLayout,
            JetInputError,
            JetDropdown,
            JetButton,
            Idea,
            OccupationArea,
            Experiences
        },
        data() {
            return {
                userIdeasLoaded: this.userIdeas,
                userJoinRequestsLoaded: this.userJoinRequests,

                // userGraduations: [],
                addGrad: false,

                // GRADUATION SECTION
                gradForm: this.$inertia.form({
                    _method: 'POST',
                    instituicao: '',
                    formacao: '',
                    data_da_formacao: '',
                    errors: []
                }),

                editGradForm: this.$inertia.form({
                    _method: 'PUT',
                    instituicao: '',
                    formacao: '',
                    data_da_formacao: '',
                    errors: []
                }),

                editGradActionResponse: {
                    graduation_id: '',
                    message: '',
                    color: '',
                },

                destroyGradActionResponse: {
                    graduation_id: '',
                    message: '',
                    color: '',
                },
            }
        },
        props: {
            user: Object,
            userIdeas: Object,
            userJoinRequests: Object,
            userOccupationAreas: Object,
            userExperiences: Object,
            userGraduations: Object,
            // userProfilePhoto: String,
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

            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },

            // GRADUATION SECTION
            storeGrad: function() {
                this.gradForm.instituicao = document.getElementById('instituicao').value
                this.gradForm.formacao = document.getElementById('formacao').value
                this.gradForm.data_da_formacao = document.getElementById('data_da_formacao').value

                axios.post(route('api.storeGrad'), {
                    'instituicao': this.gradForm.instituicao,
                    'formacao': this.gradForm.formacao,
                    'data_da_formacao': this.gradForm.data_da_formacao,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors){
                        this.gradForm.errors = response.data.errors
                    } else {
                        document.getElementById('instituicao').value = ''
                        document.getElementById('formacao').value = ''
                        document.getElementById('data_da_formacao').value = ''

                        this.addGrad = !this.addGrad
                        this.userGraduations.unshift(response.data.graduation)
                        this.editGradActionResponse.message = response.data.message
                    }
                })
            },

            // Methods Related to "EDIT GRADUATION"
            editGradCard(graduationId){
                document.getElementById(`graduation_${graduationId}_card`).classList.value += " transform translate-x-full transition duration-300"

                setTimeout(() => {
                    document.getElementById(`graduation_${graduationId}_card`).classList.value += " hidden"
                    document.getElementById(`edit_graduation_${graduationId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mb-4"
                }, 300);
            },

            closeEditGradCard(graduationId){
                document.getElementById(`edit_graduation_${graduationId}_card`).classList.value += " transform -translate-x-full transition duration-300"

                setTimeout(() => {
                    document.getElementById(`edit_graduation_${graduationId}_card`).classList.value += " hidden"
                    document.getElementById(`graduation_${graduationId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mb-4"
                }, 300);
            },

            updateGrad: function(gradId) {
                this.editGradForm.instituicao = document.getElementById('update_instituicao_' + gradId).value
                this.editGradForm.formacao = document.getElementById('update_formacao_' + gradId).value
                this.editGradForm.data_da_formacao = document.getElementById('update_data_da_formacao_' + gradId).value

                axios.put(route('api.updateGrad', gradId), {
                    'instituicao': this.editGradForm.instituicao,
                    'formacao': this.editGradForm.formacao,
                    'data_da_formacao': this.editGradForm.data_da_formacao,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors){
                        this.editGradForm.errors = response.data.errors
                    } else {
                        document.getElementById('update_instituicao_' + gradId).value = ''
                        document.getElementById('update_formacao_' + gradId).value = ''
                        document.getElementById('update_data_da_formacao_'+ gradId).value = ''

                        this.userGraduations.filter(graduation => {
                            if(graduation.id == gradId){
                                graduation.locale = this.editGradForm.instituicao
                                graduation.course = this.editGradForm.formacao
                                graduation.graduation_date = this.editGradForm.data_da_formacao
                            }
                        })

                        this.editGradActionResponse.graduation_id = gradId
                        this.editGradActionResponse.message = response.data.message
                        this.editGradActionResponse.color = 'bg-green-400'
                        this.closeEditGradCard(gradId)
                    }
                })
            },

            closeEditAlert(graduationId){
                document.getElementById(`alert_edit_grad_${graduationId}`).classList.value += " transform -translate-y-full transition duration-300"

                setTimeout(() => {
                    this.editGradActionResponse.grduation_id = null
                    this.editGradActionResponse.message = ''
                    this.editGradActionResponse.color = ''
                }, 150);
            },

            // Methods Related to "DESTROY GRADUATION"
            destroyGradCard(graduationId){
                document.getElementById(`graduation_${graduationId}_card`).classList.value += " transform translate-x-full transition duration-300"

                setTimeout(() => {
                    document.getElementById(`graduation_${graduationId}_card`).classList.value += " hidden"
                    document.getElementById(`destroy_graduation_${graduationId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mb-4"
                }, 300);
            },

            destroyGrad: function(gradId) {
                axios.delete(route('api.destroyGrad', gradId), {
                    preserveScroll: true
                }).then(response => {
                    if(!response.data.errors){
                        this.closeDestroyGradCard(gradId, 'destroyGradMethod')

                        this.destroyGradActionResponse.graduation_id = gradId
                        this.destroyGradActionResponse.message = response.data.message
                        this.destroyGradActionResponse.color = 'bg-green-400'
                    } else {
                        this.destroyGradActionResponse.graduation_id = gradId
                        this.destroyGradActionResponse.message = response.data.errors
                        this.destroyGradActionResponse.color = 'bg-red-400'

                        this.closeDestroyGradCard(gradId, 'profile')
                    }
                })
            },

            closeDestroyGradCard(graduationId, origin = 'profile') {
                document.getElementById(`destroy_graduation_${graduationId}_card`).classList.value += " transform -translate-x-full transition duration-300"

                setTimeout(() => {
                    document.getElementById(`destroy_graduation_${graduationId}_card`).classList.value += " hidden"

                    if(origin == 'profile'){
                        document.getElementById(`graduation_${graduationId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mb-4"
                    }
                }, 300);
            },

            closeDestroyGradAlert(graduationId){
                document.getElementById(`alert_destroy_grad_${graduationId}`).classList.value += " transform -translate-y-full transition duration-300"

                setTimeout(() => {
                    this.destroyGradActionResponse.graduation_id = null
                    this.destroyGradActionResponse.message = ''
                    this.destroyGradActionResponse.color = ''
                }, 150);
            },

            goToMyIdeas(){
                return Inertia.get(route('my-ideas'))
            },

            seeIdea(ideaId){
                Inertia.get(route('seeIost', ideaId))
            }
        },

        mounted() {
            // axios.get(route('api.getGrad')).then(response => {
            //     this.userGraduations = response.data.userGraduations;
            // })
        }
    })
</script>
