<template>
    <div
        :id="'edit-experience-' + experience.id"
        class="shadow-md rounded-2xl my-4 p-3 bg-white w-full"
        :class="{'hidden': !show}"
    >
        <div class="flex justify-between mx-3">
            <p class="text-gray-500 text-lg font-semibold">{{ experience.experience }}</p>
            <button @click="closeEditExp('cancel')" class="bg-gray-200 rounded-full p-1 text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="my-1 pt-3 px-3 w-full">
            <form v-on:submit.prevent="updateExp()">
                <div class="w-full">
                    <label for="update_experience">Qual foi a experiência adquirida?</label>
                    <jet-input-error :message="errorFormat(editExpForm.errors.experience)"  class="mt-2 font-semibold" />
                </div>
                <div class="w-full bg-gray-200 rounded-2xl px-2 mt-2">
                    <input
                        class="w-full rounded p-1 border-none bg-transparent
                        focus:outline-none focus:ring-0 focus:border-none focus:shadow-none
                        text-gray-500"
                        type="text"
                        name="update_experience"
                        placeholder="Ex.: Programador Web"
                        maxlength="100"
                        v-model="editExpForm.experience"
                    >
                </div>
                <div class="w-full pt-3">
                    <label for="update_locale">Onde adiquiriu essa experiência?</label>
                    <div >
                        <jet-input-error :message="errorFormat(editExpForm.errors.locale)"  class="mt-2 font-semibold" />
                    </div>
                </div>
                <div class="w-full bg-gray-200 rounded-2xl px-2 mt-2">
                    <input
                        class="w-full rounded p-1 border-none bg-transparent
                        focus:outline-none focus:ring-0 focus:border-none focus:shadow-none
                        text-gray-500"
                        type="text"
                        name="update_locale"
                        placeholder="Ex.: Empresa X"
                        maxlength="50"
                        v-model="editExpForm.locale"
                    >
                </div>
                <div class="w-full pt-3">
                    <label for="experience_date">Quando foi?</label>
                    <jet-input-error :message="errorFormat(editExpForm.errors.experience_date)"  class="mt-2 font-semibold" />
                </div>
                <div class="w-full bg-gray-200 rounded-2xl px-2 mt-2">
                    <input
                        class="w-full rounded p-1 border-none bg-transparent
                        focus:outline-none focus:ring-0 focus:border-none focus:shadow-none
                        text-gray-500"
                        type="text"
                        name="experience_date"
                        placeholder="Ex.: Fev de 2020"
                        maxlength="30"
                        v-model="editExpForm.experience_date"
                    >
                </div>
                <div class="flex items-center justify-end mt-6">
                    <jet-button class="ml-4 shadow-md" onclick="disabled">
                        Editar
                    </jet-button>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import HeaderTop from '../Card/Header/Top.vue'
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetButton from '@/Jetstream/Button.vue'

    export default defineComponent({
        components: {
            HeaderTop,
            JetInputError,
            JetButton,
        },
        props: {
            experience: {
                type: Object,
                required: true
            },
            show: {
                type: Boolean,
                required: true
            }
        },
        data() {
            return {
                experienceUpdated: this.experience,
                editExpForm: this.$inertia.form({
                    locale: this.experience.locale,
                    experience: this.experience.experience,
                    experience_date: this.experience.experience_date,
                    errors: []
                }),
                updatedExpResponse: null
            }
        },
        emits: ['cancel', 'updated'],
        methods: {
            closeEditExp(action) {
                let editExpCard = document.getElementById('edit-experience-' + this.experience.id)
                editExpCard.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    editExpCard.classList.add('hidden')
                    editExpCard.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')

                    if(action == 'update'){
                        this.$emit('updated', {
                            response: this.updatedExpResponse
                        })
                    } else {
                        this.$emit('cancel')
                    }
                }, 300);
            },
            updateExp(){
                axios.put(route('api.updateExp', this.experience.id), {
                    'locale': this.editExpForm.locale,
                    'experience': this.editExpForm.experience,
                    'experience_date': this.editExpForm.experience_date,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors){
                        this.editExpForm.errors = response.data.errors
                    } else {
                        this.editExpForm.reset()

                        this.experienceUpdated = response.data.experienceUpdated
                        this.editExpForm.locale = this.experienceUpdated.locale
                        this.editExpForm.experience = this.experienceUpdated.experience
                        this.editExpForm.experience_date = this.experienceUpdated.experience_date
                        this.updatedExpResponse = response.data

                        this.closeEditExp('update')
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
