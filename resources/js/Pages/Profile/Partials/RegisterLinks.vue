<template>
    <jet-form-section @submitted="generateLink">
        <template #title>
            Links de convite
        </template>

        <template #description>
            Esses links servem para você enviar aos seus amigos ou para quem desejar, fazendo com que eles evitem a fila de espera do cadastro.
            <br><br>
            <strong>OBS.:</strong> Você pode criar até 3 links. Após o uso, esses links serão destruídos.
        </template>

        <!-- Generate link form -->
        <template #form>
            <div class="col-span-6 sm:col-span-4">
                <div v-if="userLinks.generated" id="links-check">
                    <div v-for="link in userLinks.generated" :key="link.id" id="links">
                        <div class="w-full p-3 bg-gray-100 inline-block rounded-lg shadow-md mb-2">
                            <p class="inline-flex">{{ link.url }}</p>
                            <p class="inline-flex float-right">({{ link.status }})</p>
                        </div>
                    </div>
                </div>
                <div v-else-if="userLinks.message" class="p-3 bg-gray-100 rounded-lg shadow-md">
                    <p>{{ userLinks.message }}</p>
                </div>
                <hr class="my-5">
                <div v-if="numberOfAvailableLinks.length > 0">
                    <div class="grid grid-cols-2">
                        <jet-label name="link_label" class="text-base mt-2">Quantos links gostaria de gerar?</jet-label>
                        <select name="qtd_links" id="qtd_links" class="bg-gray-100 border-none rounded-lg shadow-lg">
                            <option v-for="(text, index) in numberOfAvailableLinks" :key="text" :value="index + 1">
                                {{ text }}
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </template>

        <template #actions>
            <div v-if="numberOfAvailableLinks.length > 0">
                <jet-action-message :on="form.recentlySuccessful" class="mr-3">
                    Pronto!
                </jet-action-message>

                <jet-button :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Criar
                </jet-button>
            </div>
            <div v-else>
                <p class="text-red-400 font-semibold text-base">Você já gerou a quantidade máxima de links!</p>
            </div>
        </template>
    </jet-form-section>
</template>

<script>
    import { defineComponent } from 'vue' 
    import JetButton from '@/Jetstream/Button.vue'
    import JetFormSection from '@/Jetstream/FormSection.vue'
    import JetInput from '@/Jetstream/Input.vue'
    import JetInputError from '@/Jetstream/InputError.vue'
    import JetLabel from '@/Jetstream/Label.vue'
    import JetCheckbox from '@/Jetstream/Checkbox.vue'
    import JetActionMessage from '@/Jetstream/ActionMessage.vue'
    import JetSecondaryButton from '@/Jetstream/SecondaryButton.vue'

    export default defineComponent({
        components: {
            JetActionMessage,
            JetButton,
            JetFormSection,
            JetInput,
            JetInputError,
            JetLabel,
            JetCheckbox,
            JetSecondaryButton,
        },

        props: ['user'],

        data() {
            return {
                userLinks: [],

                /* 
                - How many links the user can create;
                - This array will be used as a parameter to determine how many <option> tags will be shown to the user;
                - Check mounted function;
                **/
                numberOfAvailableLinks: ['Somente um', 'Dois links', 'Três links'],
                
                form: this.$inertia.form({
                    _method: 'POST',
                    qtd_links: ''
                }),
            }
        },

        methods: {
            generateLink: function() {
                this.form.qtd_links = document.getElementById('qtd_links').value

                axios.post(route('api.generateLink', this.$page.props.user.id), {
                    'qtd_links': this.form.qtd_links,
                    preserveScroll: true,
                }).then(response => {
                    /* 
                    - if response return ONLY ONE link:
                        - if is not set set the subarray "generated":
                            - put this link inside of an array and asign a subarray for this.userLinks, called "generated", for the links generated
                        - if is set:
                            - just push the response.data.links inside of it
                    - if response return MORE THAN ONE link:
                        - repeat the same code from the first if
                    **/
                    if(response.data.links.length == 1){
                        if(typeof this.userLinks.generated === 'undefined'){
                            this.userLinks.generated = response.data.links
                        } else {
                            console.log(this.userLinks.generated)
                            this.userLinks.generated.push(response.data.links[0])
                            console.log(this.userLinks.generated)
                        }
                    } else {
                        if(!this.userLinks.generated){
                            this.userLinks.generated = response.data.links
                        } else {
                            response.data.links.forEach(link => {
                                this.userLinks.generated.push(link)
                            });
                        }
                    }
                    
                    if(this.$page.props.user.id != 1){
                        for(let i = 0; i < this.form.qtd_links; i++){
                            this.numberOfAvailableLinks.pop()
                        }
                    }
                })
            },
        },

        mounted() {
            axios.get(route('api.getLinks')).then(response => {
                if(response.data.links){
                    this.userLinks.generated = response.data.links

                    if(this.$page.props.user.id != 1){
                        for (let i = 0; i < this.userLinks.generated.length; i++) {
                            this.numberOfAvailableLinks.pop()
                        }
                    }
                } else {
                    this.userLinks.message = response.data.message
                }
            })
        }
    })
</script>