<template>
    <div class="shadow-md rounded-2xl p-3 bg-white hidden opacity-0 transition duration-500 ease-in-out" :id="id">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <jet-application-logo class="h-12 w-12 mx-auto inline-block object-cover flex-shrink-0"/>
                <div class="flex flex-col">
                    <p class="font-bold text-md text-black ml-2">
                        Time Suitless
                    </p>
                    <span class="text-sm text-gray-500 ml-2">
                        Assistente Virtual
                    </span>
                </div>
            </div>
        </div>
        <div class="flex items-center px-1 mt-3">
            <form class="w-full" v-on:submit.prevent="storeData" :id="formId">
                <div v-for="(value, index) in formStructure.labels" :key="index" class="mb-2">
                    <div class="w-full">
                        <label :for="index">{{ value }}</label>
                        <jet-input-error :message="errorFormat(form.errors[index])" class="mt-2 font-semibold" />
                    </div>

                    <div class="w-full bg-gray-200 rounded-2xl px-2 mt-2">
                        <input v-model="form[index]"
                            class="
                                w-full rounded p-1 border-none bg-transparent
                                focus:outline-none focus:ring-0 focus:border-none focus:shadow-none
                                text-gray-500"
                            :type="formStructure.inputs[index].type"
                            :name="formStructure.inputs[index].name"
                            :id="formStructure.inputs[index].id"
                            :placeholder="formStructure.inputs[index].placeholder"
                            :maxlength="formStructure.inputs[index].maxlength"
                            required
                        />
                    </div>
                </div>

                <!-- For addOccupationAreaForm only -->
                <div class="w-full mt-3 grid grid-cols-1 md:grid-cols-3 gap-2 hidden" id="areasTyped"></div>

                <jet-button type="submit" class="mt-3 shadow-md rounded-xl float-right">Enviar</jet-button>
            </form>
        </div>

        <div v-if="id == 'addOccupationAreaForm'">
            <div class="w-full mt-3 grid grid-cols-1 md:grid-cols-3 gap-2 hidden" id="areasTyped"></div>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue';
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo';
    import JetInputError from '@/Jetstream/InputError'
    import JetButton from '@/Jetstream/Button'

    export default defineComponent ({
        components: {
            JetApplicationLogo,
            JetInputError,
            JetButton,
        },
        emits: ['stored'],
        props: {
            formStructure: {
                type: Object,
                required: true,
            },
            id: {
                type: String,
                required: true,
            },
            formId: {
                type: String,
                required: true,
            },
            formType: {
                type: Number,
                required: true,
            },
            storeRoute: {
                type: String,
                required: true,
            },
            resetForm: {
                type: Boolean,
                required: true,
            },
        },
        data() {
            return {
                form: this.$inertia.form({
                    _method: 'POST',
                    ...this.formStructure.fields,
                    errors: [],
                }),
            }
        },
        emits: [
            'stored-occupation',
            'occupation-form-reseted',
            'stored-experience',
            'experience-form-reseted',
            'stored-graduation',
            'graduation-form-reseted'
        ],
        methods: {
            errorFormat: function(errors) {
                let error = ""
                for (const message in errors) {
                    error += errors[message];
                }

                return error
            },
            storeData: function(){
                switch (this.formType) {
                    case 1:
                        axios.post(route(this.storeRoute), {
                            'area': this.form.area,
                            preserveScroll: true
                        }).then(response => {
                            if(response.data.errors){
                                return this.form.errors = response.data.errors
                            }

                            this.form.reset()
                            this.cleanFormCard()

                            this.$emit('stored-occupation', {
                                action: 'stored',
                                data: response.data
                            })
                        })
                        break;
                    case 2:
                        axios.post(route(this.storeRoute), {
                            'onde': this.form.onde,
                            'experiencia': this.form.experiencia,
                            'quando': this.form.quando,
                            preserveScroll: true
                        }).then(response => {
                            if(response.data.errors){
                                return this.form.errors = response.data.errors
                            }

                            this.form.reset()
                            this.cleanFormCard()

                            this.$emit('stored-experience', {
                                action: 'stored',
                                data: response.data
                            })
                        })
                        break;
                    case 3:
                        axios.post(route(this.storeRoute), {
                            'formacao': this.form.formacao,
                            'instituicao': this.form.instituicao,
                            'data_da_formacao': this.form.data_da_formacao,
                            preserveScroll: true
                        }).then(response => {
                            if(response.data.errors){
                                return this.form.errors = response.data.errors
                            }

                            this.form.reset()
                            this.cleanFormCard()

                            this.$emit('stored-graduation', {
                                action: 'stored',
                                data: response.data
                            })
                        })
                        break;
                }
            },
            cleanFormCard(){
                if(this.formId == 'addOccupationAreaForm'){
                    let areasTyped = document.getElementById('areasTyped')
                    areasTyped.classList.add('hidden')
                    areasTyped.innerHTML = ''
                }
            }
        },
        mounted(){
            switch (this.formType) {
                case 1:
                    let areaInput = document.getElementById('area')
                    areaInput.addEventListener('input', (e) => {
                        let areasTyped = document.getElementById('areasTyped')
                        areasTyped.classList.remove('hidden')
                        areasTyped.innerHTML = ''

                        let areas = e.target.value.split(',')

                        // Remove blank spaces before and after the string
                        areas = areas.map((area) => area.trim())

                        areas.forEach((area) => {
                            if(area.length <= 0) return

                            areasTyped.innerHTML += `
                                <div class="w-full rounded-2xl bg-gray-200 p-2 px-3">
                                    <div class="w-full flex items-center justify-between">
                                        <p class="w-full text-sm text-gray-500 font-semibold" style="word-wrap: break-word; word-wrap: break-all;">${area}</p>
                                    </div>
                                </div>
                            `
                        })
                    })

                    this.$watch('resetForm', (value) => {
                        if(value){
                            this.form.reset()
                            this.form.errors = []
                            this.cleanFormCard()
                        }

                        this.$emit('occupation-form-reseted', {
                            action: 'reseted-form',
                            status: 'reseted'
                        })
                    })

                    break;
                case 2:
                    this.$watch('resetForm', (value) => {
                        if(value){
                            this.form.reset()
                            this.form.errors = []
                        }

                        this.$emit('experience-form-reseted', {
                            action: 'reseted-form',
                            status: 'reseted'
                        })
                    })
                    break;
            }
        },
    })
</script>
