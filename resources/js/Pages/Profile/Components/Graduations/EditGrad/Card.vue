<template>
    <div
        :id="'edit-graduation-' + graduation.id"
        class="shadow-md rounded-2xl my-4 p-3 bg-white w-full"
        :class="{'hidden': !show}"
    >
        <div class="flex justify-between mx-3">
            <p class="text-gray-500 text-lg font-semibold">{{ graduation.course }}</p>
            <button @click="closeEditGrad('cancel')" class="bg-gray-200 rounded-full p-1 text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="my-1 pt-3 px-3 w-full">
            <form v-on:submit.prevent="updateGrad()">
                <div class="w-full">
                    <label for="update_formacao">Qual foi a formação obtida?</label>
                    <jet-input-error :message="errorFormat(editGradForm.errors.course)"  class="mt-2 font-semibold" />
                </div>
                <div class="w-full bg-gray-200 rounded-2xl px-2 mt-2">
                    <input
                        class="w-full rounded p-1 border-none bg-transparent
                        focus:outline-none focus:ring-0 focus:border-none focus:shadow-none
                        text-gray-500"
                        type="text"
                        name="update_formacao"
                        placeholder="Ex.: Marketing Digital"
                        maxlength="100"
                        v-model="editGradForm.course"
                    >
                </div>
                <div class="w-full pt-3">
                    <label for="update_instituicao">Onde adquiriu essa formação?</label>
                    <div >
                        <jet-input-error :message="errorFormat(editGradForm.errors.locale)"  class="mt-2 font-semibold" />
                    </div>
                </div>
                <div class="w-full bg-gray-200 rounded-2xl px-2 mt-2">
                    <input
                        class="w-full rounded p-1 border-none bg-transparent
                        focus:outline-none focus:ring-0 focus:border-none focus:shadow-none
                        text-gray-500"
                        type="text"
                        name="update_instituicao"
                        placeholder="Ex.: Curso X"
                        maxlength="50"
                        v-model="editGradForm.locale"
                    >
                </div>
                <div class="w-full pt-3">
                    <label for="update_data_da_formacao">Quando concluiu essa formação?</label>
                    <jet-input-error :message="errorFormat(editGradForm.errors.graduation_date)"  class="mt-2 font-semibold" />
                </div>
                <div class="w-full bg-gray-200 rounded-2xl px-2 mt-2">
                    <input
                        class="w-full rounded p-1 border-none bg-transparent
                        focus:outline-none focus:ring-0 focus:border-none focus:shadow-none
                        text-gray-500"
                        type="text"
                        name="update_data_da_formacao"
                        placeholder="Ex.: Fev de 2020"
                        maxlength="30"
                        v-model="editGradForm.graduation_date"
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
            graduation: {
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
                updatedGraduation: this.graduation,
                editGradForm: this.$inertia.form({
                    course: this.graduation.course,
                    locale: this.graduation.locale,
                    graduation_date: this.graduation.graduation_date,
                    errors: []
                }),
                updatedGradResponse: null
            }
        },
        emits: ['cancel', 'updated'],
        methods: {
            closeEditGrad(action) {
                let editGradCard = document.getElementById('edit-graduation-' + this.graduation.id)
                editGradCard.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    editGradCard.classList.add('hidden')
                    editGradCard.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')

                    if(action == 'update'){
                        this.$emit('updated', {
                            response: this.updatedGradResponse
                        })
                    } else {
                        this.$emit('cancel')
                    }
                }, 300);
            },
            updateGrad(){
                axios.put(route('api.updateGrad', this.graduation.id), {
                    'formacao': this.editGradForm.course,
                    'instituicao': this.editGradForm.locale,
                    'data_da_formacao': this.editGradForm.graduation_date,
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors){
                        this.editGradForm.errors = response.data.errors
                    } else {
                        this.editGradForm.reset()

                        this.updatedGraduation = response.data.updatedGraduation
                        this.editGradForm.course = this.updatedGraduation.course
                        this.editGradForm.locale = this.updatedGraduation.locale
                        this.editGradForm.graduation_date = this.updatedGraduation.graduation_date
                        this.updatedGradResponse = response.data

                        this.closeEditGrad('update')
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
