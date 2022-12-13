<template>
    <!-- EXPERIENCES SECTION -->
    <div class="mb-2 mx-2 inline-block">
        <AddExperienceForm @experience-added="syncExpData($event)"/>

        <!-- EXPERIENCE SECTION -->
        <div v-if="userExperiencesLoaded" v-for="experience in userExperiencesLoaded" :key="experience.id" class="my-4">
            <div v-if="destroyExpActionResponse.message && destroyExpActionResponse.experience_id == experience.id"
                :id="`alert_destroy_exp_${experience.id}`"
                :class="'mb-4 rounded-2xl container ' + destroyExpActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p>
                    {{ destroyExpActionResponse.message }}
                </p>
                <button @click="closeDestroyExpAlert(experience.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                        <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                        </path>
                    </svg>
                </button>
            </div>
            <div :id="`experience_${experience.id}_card`" class="shadow-md rounded-2xl my-4 p-3 bg-white w-full">
                <div v-if="editExpActionResponse.message && editExpActionResponse.experience_id == experience.id"
                    :id="`alert_edit_exp_${experience.id}`"
                    :class="'mb-4 rounded-2xl container ' + editExpActionResponse.color + ' flex items-center text-white text-sm font-bold px-4 py-2 relative'"
                    role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p>
                        {{ editExpActionResponse.message }}
                    </p>
                    <button @click="closeEditExpAlert(experience.id)" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                            <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                            </path>
                        </svg>
                    </button>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <img :src="$page.props.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                        <div class="flex flex-col">
                            <span class="font-bold text-sm text-black ml-2">
                                {{ $page.props.user.name }}
                            </span>
                            <span v-if="experience.created_at == experience.updated_at" :id="`experience_${experience.id}_date`" class="text-sm text-gray-500 ml-2">
                                {{ formatDate(new Date().getTime(), new Date(experience.created_at).getTime()) }}
                            </span>
                            <span v-else :id="`experience_${experience.id}_date`" class="text-sm text-gray-500 ml-2">
                                {{ formatDate(new Date().getTime(), new Date(experience.created_at).getTime()) }} (Editado)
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
                                            Sua experiência
                                        </div>
                                        <div class="grid grid-cols-1 px-4 pb-3">
                                            <button @click="editExpCard(experience.id)" class="w-full pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-gray-200 border-none">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="mt-3 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                </svg>
                                                <p class="ml-2 my-2">Editar</p>
                                            </button>
                                            <div class="mt-3 rounded-2xl text-base border-none">
                                                <button @click="destroyExpCard(experience.id)" class="w-full p-2 pl-3 flex inline-flex rounded-2xl text-gray-600 text-base hover:bg-red-500 hover:text-white border-none">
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

                <div class="flex items-center justify-between space-x-12">
                    <div class="flex flex-col">
                        <span class="font-bold text-lg text-black ml-2">
                            {{ experience.experience }}
                        </span>
                        <span class="text-sm text-gray-500 ml-2">
                            {{ experience.locale }} - {{ experience.experience_date }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Edit Exp Card -->
            <div :id="`edit_experience_${experience.id}_card`" class="hidden shadow-md rounded-2xl my-4 p-3 bg-white w-full">
                <div class="flex justify-between">
                    <p class="text-gray-500 text-lg font-semibold">Editar Experiência</p>
                    <button @click="closeEditExpCard(experience.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="shadow-md rounded-2xl my-4 p-3 bg-gray-50 w-full">
                    <div class="w-full flex mb-6">
                        <div class="flex items-center">
                            <img :src="$page.props.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                            <div class="flex flex-col">
                                <span class="font-bold text-md text-black ml-2">
                                    {{ $page.props.user.name }}
                                </span>
                                <span v-if="experience.created_at == experience.updated_at" :id="`experience_${experience.id}_date`" class="text-sm text-gray-500 ml-2">
                                    {{ formatDate(new Date().getTime(), new Date(experience.created_at).getTime()) }}
                                </span>
                                <span v-else :id="`experience_${experience.id}_date`" class="text-sm text-gray-500 ml-2">
                                    {{ formatDate(new Date().getTime(), new Date(experience.created_at).getTime()) }} (Editado)
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="w-full">
                        <div class="flex flex-col">
                            <form v-on:submit.prevent="updateExp(experience.id)">
                                <div class="w-full">
                                    <label for="update_onde">Onde adiquiriu essa experiência?</label>
                                    <div >
                                        <jet-input-error :message="errorFormat(editExpForm.errors.onde)"  class="mt-2 font-semibold" />
                                    </div>
                                </div>
                                <div class="w-full pt-3 border-b-2">
                                    <input class="w-full bg-transparent border-transparent focus:border-transparent focus:ring-0 rounded border-none" type="text" name="update_onde" :id="`update_onde_${experience.id}`" placeholder="Ex.: Empresa X" maxlength="50" :value="experience.locale">
                                </div>
                                <div class="w-full pt-3">
                                    <label for="update_experiencia">Qual foi a experiência adquirida?</label>
                                    <jet-input-error :message="errorFormat(editExpForm.errors.experiencia)"  class="mt-2 font-semibold" />
                                </div>
                                <div class="w-full pt-3 border-b-2">
                                    <input class="w-full bg-transparent border-transparent focus:border-transparent focus:ring-0 rounded border-none" type="text" name="update_experiencia" :id="`update_experiencia_${experience.id}`" placeholder="Ex.: Programador Web" maxlength="100" :value="experience.experience">
                                </div>
                                <div class="w-full pt-3">
                                    <label for="update_quando">Quando foi?</label>
                                    <jet-input-error :message="errorFormat(editExpForm.errors.quando)"  class="mt-2 font-semibold" />
                                </div>
                                <div class="w-full pt-3 border-b-2">
                                    <input class="w-full bg-transparent border-transparent focus:border-transparent focus:ring-0 rounded border-none" type="text" name="update_quando" :id="`update_quando_${experience.id}`" placeholder="Ex.: Fev de 2020" maxlength="30" :value="experience.experience_date">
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

            <!-- Destroy Exp Card -->
            <div :id="`destroy_experience_${experience.id}_card`" class="hidden shadow-md rounded-2xl my-4 p-3 bg-white w-full">
                <div class="flex justify-between">
                    <p class="text-gray-500 text-lg font-semibold">Apagar Experiência</p>
                    <button @click="closeDestroyExpCard(experience.id)" class="bg-gray-200 rounded-full p-1 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="shadow-md rounded-2xl my-4 p-3 bg-gray-50 w-full">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <img :src="$page.props.user.profile_photo_url" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover  flex-shrink-0">
                            <div class="flex flex-col">
                                <span class="font-bold text-md text-black ml-2">
                                    {{ $page.props.user.name }}
                                </span>
                                <span v-if="experience.created_at == experience.updated_at" :id="`experience_${experience.id}_date`" class="text-sm text-gray-500 ml-2">
                                    {{ formatDate(new Date().getTime(), new Date(experience.created_at).getTime()) }}
                                </span>
                                <span v-else :id="`experience_${experience.id}_date`" class="text-sm text-gray-500 ml-2">
                                    {{ formatDate(new Date().getTime(), new Date(experience.created_at).getTime()) }} (Editado)
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mb-4 space-x-12">
                        <div class="flex flex-col">
                            <span class="font-bold text-lg text-black ml-2">
                                {{ experience.experience }}
                            </span>
                            <span class="text-sm text-gray-500 ml-2">
                                {{ experience.locale }} - {{ experience.experience_date }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center justify-end">
                        <jet-button @click="destroyExp(experience.id)" class="ml-4 shadow-md" onclick="disabled">
                            Apagar
                        </jet-button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import AddExperienceForm from './AddExperienceForm.vue'
    import JetButton from "@/Jetstream/Button"
    import JetInputError from "@/Jetstream/InputError"
    import JetDropdown from "@/Jetstream/Dropdown"
    import moment from 'moment'

    export default defineComponent ({
        components: {
            AddExperienceForm,
            JetButton,
            JetInputError,
            JetDropdown,
        },
        props: {
            userExperiences: {
                type: Object,
                required: true
            }
        },
        data(){
            return {
                userExperiencesLoaded: this.userExperiences,
                editExpForm: this.$inertia.form({
                    _method: 'PUT',
                    onde: '',
                    experiencia: '',
                    quando: '',
                    errors: []
                }),
                editExpActionResponse: {
                    experience_id: '',
                    message: '',
                    color: '',
                },
                destroyExpActionResponse: {
                    experience_id: '',
                    message: '',
                    color: '',
                },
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
            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },
            editExpCard(experienceId){
                document.getElementById(`experience_${experienceId}_card`).classList.value += " transform translate-x-full transition duration-300"

                setTimeout(() => {
                    document.getElementById(`experience_${experienceId}_card`).classList.value += " hidden"
                    document.getElementById(`edit_experience_${experienceId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mb-4"
                }, 300);
            },

            updateExp: function(expId){
                this.editExpForm.onde = document.getElementById('update_onde_' + expId).value
                this.editExpForm.experiencia = document.getElementById('update_experiencia_' + expId).value
                this.editExpForm.quando = document.getElementById('update_quando_' + expId).value

                axios.put(route('api.updateExp', expId), {
                    'onde': this.editExpForm.onde,
                    'experiencia': this.editExpForm.experiencia,
                    'quando': this.editExpForm.quando,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors){
                        this.editExpForm.errors = response.data.errors
                    } else {
                        document.getElementById('update_onde_' + expId).value = ''
                        document.getElementById('update_experiencia_' + expId).value = ''
                        document.getElementById('update_quando_' + expId).value = ''

                        this.userExperiences.filter(experience => {
                            if(experience.id == expId){
                                experience.locale = this.editExpForm.onde
                                experience.experience = this.editExpForm.experiencia
                                experience.experience_date = this.editExpForm.quando
                            }
                        })

                        this.editExpActionResponse.experience_id = expId
                        this.editExpActionResponse.message = response.data.message
                        this.editExpActionResponse.color = 'bg-green-400'
                        this.closeEditExpCard(expId)
                    }
                })
            },

            closeEditExpCard(experienceId){
                document.getElementById(`edit_experience_${experienceId}_card`).classList.value += " transform -translate-x-full transition duration-300"

                setTimeout(() => {
                    document.getElementById(`edit_experience_${experienceId}_card`).classList.value += " hidden"
                    document.getElementById(`experience_${experienceId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mb-4"
                }, 300);
            },

            closeEditExpAlert(experienceId){
                document.getElementById(`alert_edit_exp_${experienceId}`).classList.value += " transform -translate-y-full transition duration-300"

                setTimeout(() => {
                    this.editExpActionResponse.experience_id = null
                    this.editExpActionResponse.message = ''
                    this.editExpActionResponse.color = ''
                }, 150);
            },

            // Methods Related to "DESTROY EXPERIENCE"
            destroyExpCard(experienceId){
                document.getElementById(`experience_${experienceId}_card`).classList.value += " transform translate-x-full transition duration-300"

                setTimeout(() => {
                    document.getElementById(`experience_${experienceId}_card`).classList.value += " hidden"
                    document.getElementById(`destroy_experience_${experienceId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mb-4"
                }, 300);
            },

            destroyExp: function(experienceId) {
                axios.delete(route('api.destroyExp', experienceId), {
                    preserveScroll: true
                }).then(response => {
                    if(!response.data.errors){
                        this.destroyExpActionResponse.experience_id = experienceId
                        this.destroyExpActionResponse.message = response.data.message
                        this.destroyExpActionResponse.color = 'bg-green-400'

                        this.closeDestroyExpCard(experienceId, 'destroyExpMethod')
                    } else {
                        this.destroyExpActionResponse.experience_id = experienceId
                        this.destroyExpActionResponse.message = response.data.errors
                        this.destroyExpActionResponse.color = 'bg-red-400'

                        this.closeDestroyExpCard(experienceId, 'profile')
                    }
                })
            },

            closeDestroyExpCard(experienceId, origin = 'profile') {
                document.getElementById(`destroy_experience_${experienceId}_card`).classList.value += " transform -translate-x-full transition duration-300"

                setTimeout(() => {
                    document.getElementById(`destroy_experience_${experienceId}_card`).classList.value += " hidden"

                    if(origin == 'profile'){
                        document.getElementById(`experience_${experienceId}_card`).classList.value = "shadow-md rounded-2xl p-4 bg-white w-full mb-4"
                    }
                }, 300);
            },

            closeDestroyExpAlert(experienceId){
                document.getElementById(`alert_destroy_exp_${experienceId}`).classList.value += " transform -translate-y-full transition duration-300"

                setTimeout(() => {
                    this.destroyExpActionResponse.experience_id = ''
                    this.destroyExpActionResponse.message = ''
                    this.destroyExpActionResponse.color = ''
                }, 150);
            },

            syncExpData: function(event){
                switch (event.action) {
                    case 'show':
                        this.userExperiencesLoaded.unshift(event.data.experience)
                        break;
                    case 'replace':
                        console.log(event)
                        // let oldOccupation = this.userOccupationAreasLoaded.find(occupation_area => occupation_area.id == event.updated.occupation_area.id)
                        // let index = this.userOccupationAreasLoaded.indexOf(oldOccupation)

                        // this.userOccupationAreasLoaded[index] = event.updated.occupation_area
                        // this.occupationDetailsModal.content = event.updated.occupation_area
                        break;
                    case 'remove':
                        console.log(event)
                        // let occupation = this.userOccupationAreasLoaded.find(occupation_area => occupation_area.id == event.removed)
                        // let indexOccupation = this.userOccupationAreasLoaded.indexOf(occupation)

                        // this.userOccupationAreasLoaded.splice(indexOccupation, 1)
                        break;
                }
            }
        },
    })
</script>
