<template>
    <app-layout title="Home">
        <div class="animation overflow-scroll-hidden" id="welcome" style="height: 10000px;">
            <div class="h-screen flex items-center justify-center" id="section-1">
                <div class="w-full text-center" id="welcome-text">
                    <p class="text-3xl" id="text-1">Olá, {{ $page.props.user.name.split(' ')[0] }}!</p>
                    <p class="mt-1 mx-2 text-base text-gray-500 transform opacity-0 duration-1000">Vamos fazer um tour rapidinho pela Suitless...</p>
                </div>
            </div>
            <div class="h-screen flex items-center justify-center text-3xl" id="section-2">
                <div class="w-full text-center">
                    <p class="text-3xl" id="text-1">Olá, {{ $page.props.user.name.split(' ')[0] }}!</p>
                    <p class="mt-1 mx-2 text-base text-gray-500 transform opacity-0 duration-1000">Vamos fazer um tour rapidinho pela Suitless...</p>
                </div>
            </div>
            <div class="h-screen flex items-center justify-center text-3xl" id="section-3">
                <div class="w-full text-center">
                    <p class="text-3xl" id="text-1">Olá, {{ $page.props.user.name.split(' ')[0] }}!</p>
                    <p class="mt-1 mx-2 text-base text-gray-500 transform opacity-0 duration-1000">Vamos fazer um tour rapidinho pela Suitless...</p>
                </div>
            </div>
        </div>
    </app-layout>
</template>

<script>
    import { defineComponent } from 'vue'
    import AppLayout from '@/Layouts/AppLayout.vue'
    import JetApplicationLogo from '@/Jetstream/ApplicationLogo.vue'
    import JetInputError from '@/Jetstream/InputError.vue'
    import { Link } from '@inertiajs/inertia-vue3'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton.vue'
    import { Inertia } from '@inertiajs/inertia'
    // import gsap from 'gsap/all'
    // import ScrollTrigger from 'gsap/ScrollTrigger'
    // import MotionPathPlugin from 'gsap/MotionPathPlugin'

    export default defineComponent({
        components: {
            AppLayout,
            JetApplicationLogo,
            JetInputError,
            Link,
            JetSecondaryButton
        },

        data() {
            return {
                storeIntentionForm: this.$inertia.form({
                    method: '_POST',
                    user_intention: '1',
                    found_us_from: '',
                }),

                movementCounter: 0
            }
        },

        methods: {
            scrollAnimation(){
                // gsap.registerPlugin(ScrollTrigger)

                // gsap.to('#welcome-text', {
                //     opacity: 0,
                //     // duration: 3,
                //     scrollTrigger: {
                //         trigger: '#welcome-text',
                //         start: 'center 45%',
                //         end: 'center 45%',
                //         markers: false,
                //         toggleActions: 'play none reverse none',

                //     }
                // })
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
        },

        mounted(){
            document.getElementById('header').classList.add('hidden')
            document.getElementById('notification_icons').classList.add('hidden')
            
            setTimeout(() => {
                document.getElementById('welcome-text').lastChild.classList.replace('opacity-0', 'opacity-100')
                this.scrollAnimation()
            }, 1000)

            // this.scrollAnimation()
        },
    })
</script>
























<!-- <div class="min-h-screen flex flex-col mx-2">
    <p class="w-full text-center text-3xl font-semibold my-auto">Olá, {{ $page.props.user.name.split(' ')[0] }}!</p>
</div>
<div class="shadow-md rounded-2xl mb-4 p-4 bg-white" id="intentionFormCard">
    <div class="w-full p-2">
        <p class="text-lg ml-2 font-semibold text-center">
            Antes de te liberar, só mais duas coisinhas...
        </p>
        <div class="text-gray-500">
            <div class="mt-4 p-2">
                <p class="mb-2">O que procura aqui na Suitless?</p>
                <select name="user_intention" id="user_intention" v-model="storeIntentionForm.user_intention" class="w-full border-transparent focus:border-transparent focus:ring-0 rounded-2xl bg-gray-200">
                    <option value="1" selected>Ideias de projetos</option>
                    <option value="2">Pessoas para o meu projeto</option>
                    <option value="3">Os dois</option>
                </select>

                <div class="mt-2">
                    <jet-input-error class="text-red-400 font-semibold text-sm" :message="errorFormat(storeIntentionForm.user_intention.error)" />
                </div>

                <p class="my-2">Como ficou sabendo da gente?</p>
                <input class="w-full border-transparent focus:border-transparent focus:ring-0 rounded-2xl bg-gray-200" type="text" name="found_us_from" id="found_us_from" v-model="storeIntentionForm.found_us_from" placeholder="Sua resposta" required>
                
                <div class="mt-2">
                    <jet-input-error class="text-red-400 font-semibold text-sm" :message="errorFormat(storeIntentionForm.found_us_from.error)" />
                </div>

                <div class="flex items-center justify-end mt-4">
                    <jet-button @click="submitForm()" class="shadow-md" :class="{ 'opacity-25': storeIntentionForm.processing }" :disabled="storeIntentionForm.processing">
                        Enviar
                    </jet-button>
                </div>
            </div>
        </div>
    </div>
</div> -->