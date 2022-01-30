<template>
    <app-layout title="Meu Perfil">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Mas que belo ser humano, fala sério :)
            </h2>
        </template>

        <div class="max-w-lg mx-auto mt-4">
            <main class="dark:bg-gray-800 rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col">
                                <div class="shadow-md rounded-2xl mb-3 p-3 bg-white dark:bg-gray-700 mx-2">
                                    <div class="w-full">
                                        <div class="flex items-center">
                                            <img :src="user.profile_photo_url" :alt="user.name" class="h-20 w-20 rounded-full inline-block object-cover flex-shrink-0">
                                            <div class="flex flex-col">
                                                <span class="font-bold text-xl text-black dark:text-white ml-2">
                                                    {{ user.name }}
                                                </span>
                                                <div v-if="user.role != null">
                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                        {{ user.role }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="w-full mt-4 mx-2">
                                            <p class="text-base text-gray-500 dark:text-white ml-2">
                                                "{{ user.bio }}" - {{ user.name }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- OCCUPATION AREAS -->
                                <div class="mt-3 mb-2 mx-2 inline-block">
                                    <div class="flex flex-col">
                                        <div class="w-full">
                                            <div class="flex items-center">
                                                <p class="ml-2 text-base dark:text-white inline-block">
                                                    Áreas de interesse
                                                </p>
                                                <div class="flex flex-col">
                                                    <div 
                                                        @click="addOccupationArea = !addOccupationArea"
                                                        class="inline-flex ml-3 bg-white rounded-full shadow-md hover:bg-gray-600 hover:text-white hover:cursor-pointer">
                                                        <p class="w-full font-bold text-xs p-1 mx-1 text-center" id="addText">
                                                            +
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Add Occupation Area Form -->
                                        <div :class="{'hidden': !addOccupationArea}" class="w-full mt-2 mb-3" id="addOccupationAreaForm">
                                            <div class="bg-white shadow-md flex p-6 px-auto overflow-hidden rounded-2xl">
                                                <div class="w-full">
                                                    <form v-on:submit.prevent="storeOccupationArea">
                                                        <div class="w-full">
                                                            <label for="área">Qual a área de atuação você tem interesse em atuar?</label>
                                                            <jet-input-error :message="errorFormat(occupationAreaForm.errors.área)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="w-full pt-3 border-b-2">
                                                            <input class="w-full rounded border-none" type="text" name="área" id="área" placeholder="Ex.: Tecnologia, Marketing, ..." maxlength="255">
                                                        </div>
                                                        <button class="w-full p-1 mt-3 rounded bg-gray-100 hover:bg-gray-300 hover:text-white font-semibold" type="submit">Enviar</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-3">
                                            <div 
                                                v-for="occupation_area in userOccupationAreas" :key="occupation_area.id" 
                                                class="p-2 my-2 mx-2 shadow-md rounded-2xl bg-white">
                                                <p class="text-base dark:text-white text-center font-semibold">{{ occupation_area.area }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="border border-gray-100">

                                <!-- EXPERIENCES -->
                                <div class="mt-3 mb-2 mx-2 inline-block">
                                    <div class="flex flex-col">
                                        <div class="w-full">
                                            <div class="flex items-center">
                                                <p class="ml-2 text-base dark:text-white inline-block">
                                                    Experiências
                                                </p>
                                                <div class="flex flex-col">
                                                    <div 
                                                        @click="addExp = !addExp"
                                                        class="inline-flex ml-3 bg-white rounded-full shadow-md hover:bg-gray-600 hover:text-white hover:cursor-pointer">
                                                        <p class="w-full font-bold text-xs p-1 mx-1 text-center" id="addText">
                                                            +
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <p v-if="expResponse.message" class="my-2 ml-2 font-semibold">{{ expResponse.message }}</p>
                                        </div>
                                        <!-- Add Exp Form -->
                                        <div :class="{'hidden': !addExp}" class="w-full mt-2 mb-3" id="addExpForm">
                                            <div class="bg-white rounded-2xl shadow-md flex p-6 px-auto overflow-hidden">
                                                <div class="w-full">
                                                    <form v-on:submit.prevent="storeExp">
                                                        <div class="w-full">
                                                            <label for="onde">Onde adiquiriu essa experiência?</label>
                                                            <jet-input-error :message="errorFormat(expForm.errors.onde)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="w-full pt-3 border-b-2">
                                                            <input class="w-full rounded border-none" type="text" name="onde" id="onde" placeholder="Ex.: Empresa X" maxlength="50">
                                                        </div>
                                                        <div class="w-full pt-3">
                                                            <label for="experiência">Qual foi a experiência adquirida?</label>
                                                            <jet-input-error :message="errorFormat(expForm.errors.experiência)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="w-full pt-3 border-b-2">
                                                            <input class="w-full rounded border-none" type="text" name="experiência" id="experiência" placeholder="Ex.: Experiência em Programação Web" maxlength="100">
                                                        </div>
                                                        <div class="w-full pt-3">
                                                            <label for="quando">Quando foi?</label>
                                                            <jet-input-error :message="errorFormat(expForm.errors.quando)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="w-full pt-3 border-b-2">
                                                            <input class="w-full rounded border-none" type="text" name="quando" id="quando" placeholder="Ex.: Fev de 2020" maxlength="30">
                                                        </div>
                                                        <button class="w-full p-1 mt-3 rounded bg-gray-100 hover:bg-gray-300 hover:text-white font-semibold" type="submit">Enviar</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div 
                                        v-for="experience in userExperiences" :key="experience.id"
                                        class="shadow-md rounded-2xl mt-2 p-3 bg-white dark:bg-gray-700 mx-2">
                                        <div class="w-full">
                                            <div class="flex items-center">
                                                <div class="flex flex-col">
                                                    <span class="font-bold text-lg text-black dark:text-white ml-2">
                                                        {{ experience.experience }}
                                                    </span>
                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                        {{ experience.locale }} - {{ experience.experience_date }}
                                                    </span>
                                                </div>
                                            </div>
                                            <!-- Edit Exp Form -->
                                            <div class="w-full mb-3" :id="`editExpForm_${experience.id}`" style="display: none">
                                                <div class="bg-white shadow-md rounded-2xl flex p-6 px-auto overflow-hidden">
                                                    <div class="w-full">
                                                        <form v-on:submit.prevent="updateExp(experience.id)">
                                                            <span class="hidden" id="expId">{{ experience.id }}</span>
                                                            <div class="w-full">
                                                                <label for="update_onde">Onde adiquiriu essa experiência?</label>
                                                                <div >
                                                                    <jet-input-error :message="editExpForm.forms[experience.id] ? errorFormat(editExpForm.forms[experience.id].errors.onde) : ''"  class="mt-2 font-semibold" />
                                                                </div>
                                                            </div>
                                                            <div class="w-full pt-3 border-b-2">
                                                                <input class="w-full rounded border-none" type="text" name="update_onde" :id="`update_onde_${experience.id}`" placeholder="Ex.: Empresa X" maxlength="50" :value="experience.locale">
                                                            </div>
                                                            <div class="w-full pt-3">
                                                                <label for="update_experiência">Qual foi a experiência adquirida?</label>
                                                                <jet-input-error :message="editExpForm.forms[experience.id]? errorFormat(editExpForm.forms[experience.id].errors.experiência) : ''"  class="mt-2 font-semibold" />
                                                            </div>
                                                            <div class="w-full pt-3 border-b-2">
                                                                <input class="w-full rounded border-none" type="text" name="update_experiência" :id="`update_experiência_${experience.id}`" placeholder="Ex.: Programador Web" maxlength="100" :value="experience.experience">
                                                            </div>
                                                            <div class="w-full pt-3">
                                                                <label for="update_quando">Quando foi?</label>
                                                                <jet-input-error :message="editExpForm.forms[experience.id]? errorFormat(editExpForm.forms[experience.id].errors.quando) : ''"  class="mt-2 font-semibold" />
                                                            </div>
                                                            <div class="w-full pt-3 border-b-2">
                                                                <input class="w-full rounded border-none" type="text" name="update_quando" :id="`update_quando_${experience.id}`" placeholder="Ex.: Fev de 2020" maxlength="30" :value="experience.experience_date">
                                                            </div>
                                                            <button class="w-full p-1 mt-3 rounded bg-gray-100 hover:bg-gray-300 hover:text-white font-semibold" type="submit">Enviar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="w-full flex mt-2">
                                                <!-- Edit button -->
                                                <div
                                                    @click="hideSeekEditExpForm(experience.id)"
                                                    class="w-6/12 p-2 inline-flex flex flex-col text-center text-white bg-gray-400 mr-3 shadow-lg hover:bg-gray-600 hover:bg-opacity-100 hover:text-white hover:cursor-pointer rounded-lg">
                                                    Editar
                                                </div>
                                                <!-- Destroy button -->
                                                <div
                                                    @click="destroyExp(experience.id)" 
                                                    class="w-6/12 p-2 inline-flex flex flex-col text-center text-white bg-red-500 shadow-lg hover:bg-red-600 hover:bg-opacity-100 hover:text-white hover:cursor-pointer rounded-lg">
                                                    Apagar
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <hr class="border border-gray-100">

                                <div class="mt-3 mb-2 mx-2 inline-block">
                                    <div class="flex flex-col">
                                        <div class="w-full">
                                            <div class="flex items-center">
                                                <p class="ml-2 text-base dark:text-white inline-block">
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
                                            <p v-if="gradResponse.message" class="my-2 ml-2 font-semibold">{{ gradResponse.message }}</p>
                                        </div>
                                        <!-- Add Grad Form -->
                                        <div :class="{'hidden': ! addGrad}" class="w-full mt-2 mb-3" id="addExpForm">
                                            <div class="bg-white rounded-2xl shadow-md flex p-6 px-auto overflow-hidden">
                                                <div class="w-full">
                                                    <form v-on:submit.prevent="storeGrad">
                                                        <div class="w-full">
                                                            <label for="instituição">Qual a instituição?</label>
                                                            <jet-input-error :message="errorFormat(gradForm.errors.instituição)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="w-full pt-3 border-b-2">
                                                            <input class="w-full rounded border-none" type="text" name="instituição" id="instituição" placeholder="Ex.: Empresa X" maxlength="50">
                                                        </div>
                                                        <div class="w-full pt-3">
                                                            <label for="formação">Qual é a formação?</label>
                                                            <jet-input-error :message="errorFormat(gradForm.errors.formação)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="w-full pt-3 border-b-2">
                                                            <input class="w-full rounded border-none" type="text" name="formação" id="formação" placeholder="Ex.: Formação/Certificado em Marketing" maxlength="100">
                                                        </div>
                                                        <div class="w-full pt-3">
                                                            <label for="data_da_formação">Quando se formou/formará?</label>
                                                            <jet-input-error :message="errorFormat(gradForm.errors.data_da_formação)" class="mt-2 font-semibold" />
                                                        </div>
                                                        <div class="w-full pt-3 border-b-2">
                                                            <input class="w-full rounded border-none" type="text" name="data_da_formação" id="data_da_formação" placeholder="Ex.: Fev de 2020" maxlength="30">
                                                        </div>
                                                        <button class="w-full p-1 mt-3 rounded bg-gray-100 hover:bg-gray-300 hover:text-white font-semibold" type="submit">Enviar</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div 
                                        v-for="graduation in userGraduations" :key="graduation.id"
                                        class="shadow-md rounded-2xl mt-2 p-3 bg-white dark:bg-gray-700 mx-2">
                                        <div class="w-full">
                                            <div class="flex items-center">
                                                <div class="flex flex-col">
                                                    <span class="font-bold text-base text-black dark:text-white ml-2">
                                                        {{ graduation.course }}
                                                    </span>
                                                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                                                        {{ graduation.locale }} - {{ graduation.graduation_date }}
                                                    </span>
                                                </div>
                                            </div>
                                            <!-- Edit Grad Form -->
                                            <div class="w-full mb-3" :id="`editGradForm_${graduation.id}`" style="display: none">
                                                <div class="bg-white shadow-md rounded-2xl flex p-6 px-auto overflow-hidden">
                                                    <div class="w-full">
                                                        <form v-on:submit.prevent="updateGrad(graduation.id)">
                                                            <span class="hidden" id="gradId">{{ graduation.id }}</span>
                                                            <div class="w-full">
                                                                <label for="update_instituição">Qual a instituição?</label>
                                                                <jet-input-error :message="editGradForm.forms[graduation.id]? errorFormat(editGradForm.forms[graduation.id].errors.instituição) : ''"  class="mt-2 font-semibold" />
                                                            </div>
                                                            <div class="w-full pt-3 border-b-2">
                                                                <input class="w-full rounded border-none" type="text" name="update_instituição" :id="`update_instituição_${graduation.id}`" placeholder="Ex.: Empresa X" :value="graduation.locale" maxlength="50">
                                                            </div>
                                                            <div class="w-full pt-3">
                                                                <label for="update_formação">Qual é a formação?</label>
                                                                <jet-input-error :message="editGradForm.forms[graduation.id]? errorFormat(editGradForm.forms[graduation.id].errors.formação) : ''"  class="mt-2 font-semibold" />
                                                            </div>
                                                            <div class="w-full pt-3 border-b-2">
                                                                <input class="w-full rounded border-none" type="text" name="update_formação" :id="`update_formação_${graduation.id}`" placeholder="Ex.: Programador Web" :value="graduation.course" maxlength="100">
                                                            </div>
                                                            <div class="w-full pt-3">
                                                                <label for="update_data_da_formação">Quando se formou/formará?</label>
                                                                <jet-input-error :message="editGradForm.forms[graduation.id]? errorFormat(editGradForm.forms[graduation.id].errors.data_da_formação) : ''"  class="mt-2 font-semibold" />
                                                            </div>
                                                            <div class="w-full pt-3 border-b-2">
                                                                <input class="w-full rounded border-none" type="text" name="update_data_da_formação" :id="`update_data_da_formação_${graduation.id}`" placeholder="Ex.: Fev de 2020" :value="graduation.graduation_date" maxlength="30">
                                                            </div>
                                                            <button class="w-full p-1 mt-3 rounded bg-gray-100 hover:bg-gray-300 hover:text-white font-semibold" type="submit">Enviar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="w-full flex mt-2">
                                                <!-- Edit button -->
                                                <div
                                                    @click="hideSeekEditGradForm(graduation.id)"
                                                    class="w-6/12 p-2 inline-flex flex flex-col text-center text-white bg-gray-400 mr-3 shadow-lg hover:bg-gray-600 hover:bg-opacity-100 hover:text-white hover:cursor-pointer rounded-lg">
                                                    Editar
                                                </div>
                                                <!-- Destroy button -->
                                                <div
                                                    @click="destroyGrad(graduation.id)" 
                                                    class="w-6/12 p-2 inline-flex flex flex-col text-center text-white bg-red-500 shadow-lg hover:bg-red-600 hover:bg-opacity-100 hover:text-white hover:cursor-pointer rounded-lg">
                                                    Apagar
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
    import moment from 'moment';
    import JetInputError from '@/Jetstream/InputError.vue'
    import axios from 'axios';

    export default defineComponent({
        components: {
            AppLayout,
            JetInputError,
        },
        data() {
            return {
                userOccupationAreas: [],
                addOccupationArea: false,

                userExperiences: [],
                addExp: false,

                userGraduations: [],
                addGrad: false,

                occupationResponse: {
                    message: ""
                },

                expResponse: {
                    message: ""
                },

                gradResponse: {
                    message: ""
                },

                occupationAreaForm: this.$inertia.form({
                    _method: 'POST',
                    área: '',
                    errors: [],
                }),

                expForm: this.$inertia.form({
                    _method: 'POST',
                    onde: '',
                    experiência: '',
                    quando: '',
                    errors: []
                }),

                editExpForm: this.$inertia.form({
                    _method: 'PUT',
                    forms: []
                }),

                gradForm: this.$inertia.form({
                    _method: 'POST',
                    instituição: '',
                    formação: '',
                    data_da_formação: '',
                    errors: []
                }),

                editGradForm: this.$inertia.form({
                    _method: 'PUT',
                    forms: []
                })
            }
        },
        props: {
            user: Object,
            userProfilePhoto: String,
        },
        methods: { 
            formatDate: function(value) {
                moment.locale('pt-br');
                if(value) {
                    return moment(value, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY HH:mm");
                }
            },

            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },

            scrollToItem: function(value){
                if(this.userOccupationAreas.length) {
                    document.querySelectorAll(`.${value}:last-child`)[0].scrollIntoView();
                }
            },

            storeOccupationArea: function(){
                this.occupationAreaForm.área = document.getElementById('área').value
                
                axios.post(route('api.storeOccupation'), {
                    'área': this.occupationAreaForm.área,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors){
                        this.occupationAreaForm.errors = response.data.errors
                    } else {
                        document.getElementById('área').value = ''
                        this.addOccupationArea = !this.addOccupationArea
                        this.userOccupationAreas.unshift(response.data.occupation)
                        this.occupationResponse.message = response.data.message
                    }
                })
            },

            destroyOccupation: function(value) {
                axios.delete(route('api.destroyOccupation', value), {
                    preserveScroll: true
                }).then(response => {
                    // Find the experience and remove from the array
                    for (var i = 0; i < this.userOccupationAreas.length; i++) {
                        if (this.userOccupationAreas[i].id === value) {
                            this.userOccupationAreas.splice(i,1);
                            break;
                        }
                    }

                    if(this.userOccupationAreas.length <= 0){
                        
                    }

                    this.occupationResponse.message = response.data.message
                })

                this.scrollToItem('userOccupationAreas')
            },

            storeExp: function() {
                this.expForm.onde = document.getElementById('onde').value
                this.expForm.experiência = document.getElementById('experiência').value
                this.expForm.quando = document.getElementById('quando').value

                axios.post(route('api.storeExp'), {
                    'onde': this.expForm.onde,
                    'experiência': this.expForm.experiência,
                    'quando': this.expForm.quando,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors){
                        this.expForm.errors = response.data.errors
                    } else {
                        document.getElementById('onde').value = ''
                        document.getElementById('experiência').value = ''
                        document.getElementById('quando').value = ''
                        this.addExp = !this.addExp
                        this.userExperiences.unshift(response.data.experience)
                        this.expResponse.message = response.data.message
                    }
                })
            },

            hideSeekEditExpForm: function(expId){
                let tag = document.getElementById(`editExpForm_${expId}`)

                if(tag.getAttribute('style') == 'display: none;'){
                    tag.setAttribute('style', 'display: true;')
                } else {
                    tag.setAttribute('style', 'display: none;')
                }
            },

            updateExp: function(expId){
                this.editExpForm.onde = document.getElementById('update_onde_'+expId).value
                this.editExpForm.experiência = document.getElementById('update_experiência_'+expId).value
                this.editExpForm.quando = document.getElementById('update_quando_'+expId).value

                axios.put(route('api.updateExp', expId), {
                    'onde': this.editExpForm.onde,
                    'experiência': this.editExpForm.experiência,
                    'quando': this.editExpForm.quando,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.form){
                        this.editExpForm.forms = response.data.form
                    } else {
                        document.getElementById('update_onde_'+expId).value = ''
                        document.getElementById('update_experiência_'+expId).value = ''
                        document.getElementById('update_quando_'+expId).value = ''

                        for (var i = 0; i < this.userExperiences.length; i++) {
                            if (this.userExperiences[i].id == expId) {
                                this.userExperiences[i].locale = response.data.locale
                                this.userExperiences[i].experience = response.data.experience
                                this.userExperiences[i].experience_date = response.data.experience_date
                                break
                            }
                        }
                        this.hideSeekEditExpForm(expId)
                        this.expResponse.message = response.data.message
                    }
                })
            },

            destroyExp: function(value) {
                axios.delete(route('api.destroyExp', value), {
                    preserveScroll: true
                }).then(response => {
                    // Find the experience and remove from the array
                    for (var i = 0; i < this.userExperiences.length; i++) {
                        if (this.userExperiences[i].id === value) {
                            this.userExperiences.splice(i,1);
                            break;
                        }
                    }

                    this.expResponse.message = response.data.message
                })
            },

            storeGrad: function() {
                this.gradForm.instituição = document.getElementById('instituição').value
                this.gradForm.formação = document.getElementById('formação').value
                this.gradForm.data_da_formação = document.getElementById('data_da_formação').value

                axios.post(route('api.storeGrad'), {
                    'instituição': this.gradForm.instituição,
                    'formação': this.gradForm.formação,
                    'data_da_formação': this.gradForm.data_da_formação,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors){
                        this.gradForm.errors = response.data.errors
                    } else {
                        document.getElementById('instituição').value = ''
                        document.getElementById('formação').value = ''
                        document.getElementById('data_da_formação').value = ''

                        this.addGrad = !this.addGrad
                        this.userGraduations.unshift(response.data.graduation)
                        this.gradResponse.message = response.data.message
                    }
                })
            },

            hideSeekEditGradForm: function(gradId){
                let tag = document.getElementById(`editGradForm_${gradId}`)

                if(tag.getAttribute('style') == 'display: none;'){
                    tag.setAttribute('style', 'display: true;')
                } else {
                    tag.setAttribute('style', 'display: none;')
                }
            },

            updateGrad: function(gradId) {
                this.editGradForm.instituição = document.getElementById('update_instituição_'+gradId).value
                this.editGradForm.formação = document.getElementById('update_formação_'+gradId).value
                this.editGradForm.data_da_formação = document.getElementById('update_data_da_formação_'+gradId).value

                axios.put(route('api.updateGrad', gradId), {
                    'instituição': this.editGradForm.instituição,
                    'formação': this.editGradForm.formação,
                    'data_da_formação': this.editGradForm.data_da_formação,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.form){
                        this.editGradForm.forms = response.data.form
                    } else {
                        document.getElementById('update_instituição_'+gradId).value = ''
                        document.getElementById('update_formação_'+gradId).value = ''
                        document.getElementById('update_data_da_formação_'+gradId).value = ''

                        for (var i = 0; i < this.userGraduations.length; i++) {
                            if (this.userGraduations[i].id == gradId) {
                                this.userGraduations[i].locale = response.data.locale
                                this.userGraduations[i].course = response.data.course
                                this.userGraduations[i].graduation_date = response.data.graduation_date
                                break
                            }
                        }
                        this.hideSeekEditGradForm(gradId)
                        this.gradResponse.message = response.data.message
                    }
                })
            },

            destroyGrad: function(value) {
                axios.delete(route('api.destroyGrad', value), {
                    preserveScroll: true
                }).then(response => {
                    // Find the experience and remove from the array
                    for (var i = 0; i < this.userGraduations.length; i++) {
                        if (this.userGraduations[i].id === value) {
                            this.userGraduations.splice(i,1);
                            break;
                        }
                    }

                    this.gradResponse.message = response.data.message
                })
            },
        },
        mounted() {
            axios.get(route('api.getOccupation')).then(response => {
                this.userOccupationAreas = response.data.userOccupationArea;
            })

            axios.get(route('api.getExp')).then(response => {
                this.userExperiences = response.data.userExperiences;
            })

            axios.get(route('api.getGrad')).then(response => {
                this.userGraduations = response.data.userGraduations;
            })
        }
    })
</script>