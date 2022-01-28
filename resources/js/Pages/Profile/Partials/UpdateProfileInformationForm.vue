<template>
    <jet-form-section @submitted="updateProfileInformation">
        <template #title>
            Informações do perfil
        </template>

        <template #description>
            Atualize o perfil da sua conta, e a sua biografia!
        </template>

        <template #form>
            <!-- Profile Photo -->
            <div class="w-full col-span-6 sm:col-span-4 mx-auto bg-gray-50 rounded-2xl p-3 shadow-md">
                <!-- Profile Photo File Input -->
                <input type="file" class="hidden"
                            ref="photo"
                            @change="updatePhotoPreview">

                <jet-label for="photo" class="text-center" value="Foto de perfil"/>

                <!-- Current Profile Photo -->
                <div class="mt-2" v-show="! photoPreview">
                    <img :src="user.profile_photo_url" :alt="user.name" class="rounded-full h-20 w-20 object-cover mx-auto">
                </div>

                <!-- New Profile Photo Preview -->
                <div class="mt-2" v-show="photoPreview">
                    <span class="block rounded-full w-20 h-20 bg-cover bg-no-repeat bg-center mx-auto"
                          :style="'background-image: url(\'' + photoPreview + '\');'">
                    </span>
                </div>

                <div class="flex flex-cols justify-center">
                    <jet-secondary-button class="mt-2 mx-2" type="button" @click.prevent="selectNewPhoto">
                        Escolher
                    </jet-secondary-button>

                    <jet-secondary-button type="button mx-2" class="mt-2" @click.prevent="deletePhoto" v-if="user.profile_photo_path">
                        Apagar
                    </jet-secondary-button>
                </div>

                <jet-input-error :message="form.errors.photo" class="mt-2" />
            </div>

            <!-- Name -->
            <div class="col-span-6 sm:col-span-4">
                <jet-label for="name" value="Nome" />
                <jet-input id="name" type="text" class="mt-1 block w-full" v-model="form.name" autocomplete="name" />
                <jet-input-error :message="form.errors.name" class="mt-2" />
            </div>

            <!-- Email -->
            <div class="col-span-6 sm:col-span-4">
                <jet-label for="email" value="Email" />
                <jet-input id="email" type="email" class="mt-1 block w-full" v-model="form.email" autocomplete="email" />
            </div>

            <!-- Bio -->
            <div class="col-span-6 sm:col-span-4">
                <jet-label for="bio" value="Biografia" />
                <jet-input id="bio" type="text" class="mt-1 block w-full" v-model="form.bio" autocomplete="bio" />
                <jet-input-error :message="form.errors.bio" class="mt-2" />
            </div>

            <!-- ROLE FIELD -->
            <div class="col-span-6 sm:col-span-4">
                <jet-label for="atuacao" value="Com qual papel você mais se identifica?" />
                <select name="atuacao" v-model="form.role" id="atuacao" class="w-full mt-1 border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm" required>
                    <option v-for="value in form_option_tags_value" :key="value" name="atuacao_usuario" :value="value">{{ value }}</option>
                </select>
            </div>

            <!-- Phone -->
            <div class="col-span-6 sm:col-span-4">
                <jet-label for="phone" value="Seu celular - Apenas os números" />
                <p class="my-2 text-sm font-semibold" id="phone_message" style="color: red; display: none"></p>
                <jet-input-error :message="form.errors.cod_area" class="mt-2" />
                <jet-input-error :message="form.errors.numero_celular" class="mt-2" />
                <div class="flex inline-block">
                    <p class="p-3">+55</p>

                    <!-- PHONE AREA CODE -->
                    <jet-input 
                        id="phone_area_cod" 
                        type="number" 
                        class="mt-1 ml-2 w-4/12" 
                        min="11"
                        maxlength="2" 
                        v-model="form.cod_area" 
                        placeholder="DDD"
                        required
                    />

                    <!-- PHONE NUMBER -->
                    <jet-input 
                        id="phone_number" 
                        type="number" 
                        class="mt-1 ml-2 block w-full" 
                        min="0"
                        maxlength="9" 
                        v-model="form.numero_celular" 
                        placeholder="Número"
                        required
                    />
                </div>
                <jet-input-error :message="form.errors.phone" class="mt-2" />
            </div>

            <!-- Birthday -->
            <div class="col-span-6 sm:col-span-4">
                <jet-label for="birthday" value="Data do seu nascimento" />
                <div class="grid grid-cols-3">
                    <jet-input-error :message="form.errors.dia_nascimento" class="mt-2" />
                    <jet-input-error :message="form.errors.mes_nascimento" class="mt-2" />
                    <jet-input-error :message="form.errors.ano_nascimento" class="mt-2" />
                </div>
                <div class="grid grid-cols-3">
                    <!-- BIRTHDAY DAY -->
                    <div class="mr-2">
                        <jet-input 
                            id="birthday_day" 
                            type="number"
                            min="1"
                            max="31"
                            maxlength="2" 
                            class="mt-1 block w-full" 
                            v-model="form.dia_nascimento" 
                            placeholder="Dia" 
                            required
                        />
                        <p class="mt-2 text-sm font-semibold" id="birthday_day_message" style="color: red; display: none"></p>
                    </div>
                    
                    <!-- BIRTHDAY MONTH -->
                    <div class="mr-2">
                        <jet-input 
                            id="birthday_month" 
                            type="number"
                            min="1"
                            max="12"
                            maxlength="2" 
                            class="mt-1 block w-full" 
                            v-model="form.mes_nascimento" 
                            placeholder="Mês" 
                            required
                        />
                        <p class="mt-2 text-sm font-semibold" id="birthday_month_message" style="color: red; display: none"></p>
                    </div>
                    
                    <!-- BIRTHDAY YEAR -->
                    <div>
                        <jet-input 
                            id="birthday_year" 
                            type="number"
                            min="1920"
                            max="2010"
                            maxlength="4" 
                            class="mt-1 block w-full" 
                            v-model="form.ano_nascimento" 
                            placeholder="Ano" 
                            required
                        />
                        <p class="mt-2 text-sm font-semibold" id="birthday_year_message" style="color: red; display: none"></p>
                    </div>
                </div>
            </div>
        </template>

        <template #actions>
            <jet-action-message :on="form.recentlySuccessful" class="mr-3">
                Salvei!
            </jet-action-message>

            <jet-button :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                Salvar
            </jet-button>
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
            JetSecondaryButton,
        },

        props: ['user'],

        data() {
            return {
                form: this.$inertia.form({
                    _method: 'PUT',
                    name: this.user.name,
                    email: this.user.email,
                    bio: this.user.bio,
                    atuacao: this.user.role,
                    cod_area: this.user.phone.slice(0, 2),
                    numero_celular: this.user.phone.slice(2, (this.user.phone.length)),
                    dia_nascimento: this.user.birthday.split("-")[2],
                    mes_nascimento: this.user.birthday.split("-")[1],
                    ano_nascimento: this.user.birthday.split("-")[0],
                    photo: null,
                }),

                form_option_tags_value: [
                    'Executivo',
                    'Programação',
                    'Design',
                    'Produto',
                    'Marketing',
                    'Financeiro',
                    'Jurídico',
                    'Inovador',
                    'Empreendedor'
                ],

                photoPreview: null,
            }
        },

        methods: {
            updateProfileInformation() {
                if (this.$refs.photo) {
                    this.form.photo = this.$refs.photo.files[0]
                }

                this.form.atuacao = document.querySelector('#atuacao').value

                this.form.post(route('user-profile-information.update'), {
                    errorBag: 'updateProfileInformation',
                    preserveScroll: true,
                    onSuccess: () => (this.clearPhotoFileInput()),
                });
            },

            selectNewPhoto() {
                this.$refs.photo.click();
            },

            updatePhotoPreview() {
                const photo = this.$refs.photo.files[0];

                if (! photo) return;

                const reader = new FileReader();

                reader.onload = (e) => {
                    this.photoPreview = e.target.result;
                };

                reader.readAsDataURL(photo);
            },

            deletePhoto() {
                this.$inertia.delete(route('current-user-photo.destroy'), {
                    preserveScroll: true,
                    onSuccess: () => {
                        this.photoPreview = null;
                        this.clearPhotoFileInput();
                    },
                });
            },

            clearPhotoFileInput() {
                if (this.$refs.photo?.value) {
                    this.$refs.photo.value = null;
                }
            },
        },

        mounted() {
            document.getElementsByName('atuacao_usuario').forEach(option => {
                if(option._value == this.user.role){
                    option.selected = true
                    return
                }
            });

            // PHONE AREA CODE LISTENER
            document.getElementById('phone_area_cod').addEventListener("input", function() {
                if (this.value.length > 3) {
                    document.getElementById('phone_message').style.display = ""
                    document.getElementById('phone_message').style.color = "red"
                    document.getElementById('phone_message').innerHTML = "Precisa ser um DDD válido!"
                }

                var ddd_list = [
                    11, 12, 13, 14, 15, 16, 17, 18, 19, 21, 22, 24, 27, 28, 31, 32, 33, 34, 35, 37, 38, 41, 42, 43, 44, 45, 46, 47, 48, 49, 51,
                    53, 54, 55, 61, 62, 63, 64, 65, 66, 67, 68, 69, 71, 73, 74, 75, 77, 79, 81, 82, 83, 84, 85, 86, 87, 88, 89, 91, 92, 93, 94, 
                    95, 96, 97, 98, 99,
                ]

                if(!ddd_list.includes(parseInt(this.value))){
                    document.getElementById('phone_message').style.display = ""
                    document.getElementById('phone_message').style.color = "red"
                    document.getElementById('phone_message').innerHTML = "Precisa ser um DDD válido!"
                } else {
                    document.getElementById('phone_message').style.display = ""
                    document.getElementById('phone_message').style.color = "green"
                    document.getElementById('phone_message').innerHTML = "DDD válido!"
                }
            }, false)
            
            // PHONE LISTENER
            document.getElementById('phone_number').addEventListener("input", function() {
                if (this.value.length > 9) {
                    // this.value = this.value.slice(0, 9)
                    document.getElementById('phone_message').style.display = ""
                    document.getElementById('phone_message').style.color = "red"
                    document.getElementById('phone_message').innerHTML = "Número inválido! Precisa ter menos que 9 dígitos"
                } else {
                    document.getElementById('phone_message').style.display = ""
                    document.getElementById('phone_message').style.color = "green"
                    document.getElementById('phone_message').innerHTML = "Número válido!"
                }
            }, false)

            // BIRTHDAY DAY LISTENER
            document.getElementById('birthday_day').addEventListener("input", function() {
                if (this.value.length > 2) {
                    // this.value = this.value.slice(0, 9)
                    document.getElementById('birthday_day_message').style.display = ""
                    document.getElementById('birthday_day_message').style.color = "red"
                    document.getElementById('birthday_day_message').innerHTML = `Precisa estar entre 01 e 31!`
                }

                if (this.value === '' || this.value > 31 || parseInt(this.value.split(0)[1]) < 1 || (this.value.endsWith(0) && this.value.split(0)[0] === '')){
                    document.getElementById('birthday_day_message').style.display = ""
                    document.getElementById('birthday_day_message').style.color = "red"
                    document.getElementById('birthday_day_message').innerHTML = `Precisa estar entre 01 e 31!`
                } else {
                    document.getElementById('birthday_day_message').style.display = ""
                    document.getElementById('birthday_day_message').style.color = "green"
                    document.getElementById('birthday_day_message').innerHTML = "Dia válido!"
                }
            }, false)
            
            // BIRTHDAY MONTH LISTENER
            document.getElementById('birthday_month').addEventListener("input", function() {
                if (this.value.length > 2) {
                    document.getElementById('birthday_month_message').style.display = ""
                    document.getElementById('birthday_month_message').style.color = "red"
                    document.getElementById('birthday_month_message').innerHTML = `Precisa estar entre 01 e 12!`
                }

                if (this.value === '' || this.value > 12 || parseInt(this.value.split(0)[1]) < 1 || (this.value.endsWith(0) && this.value.split(0)[0] === '')){
                    document.getElementById('birthday_month_message').style.display = ""
                    document.getElementById('birthday_month_message').style.color = "red"
                    document.getElementById('birthday_month_message').innerHTML = `Precisa estar entre 01 e 12!`
                } else {
                    document.getElementById('birthday_month_message').style.display = ""
                    document.getElementById('birthday_month_message').style.color = "green"
                    document.getElementById('birthday_month_message').innerHTML = "Mês válido!"
                }
            }, false)
            
            // BIRTHDAY YEAR LISTENER
            document.getElementById('birthday_year').addEventListener("input", function() {
                if (this.value.length > 4) {
                    document.getElementById('birthday_year_message').style.display = ""
                    document.getElementById('birthday_year_message').style.color = "red"
                    document.getElementById('birthday_year_message').innerHTML = `Precisa estar entre 1920 e 2010!`
                }

                if (this.value > 2010 || this.value < 1920){
                    document.getElementById('birthday_year_message').style.display = ""
                    document.getElementById('birthday_year_message').style.color = "red"
                    document.getElementById('birthday_year_message').innerHTML = `Precisa estar entre 1920 e 2010!`
                } else {
                    document.getElementById('birthday_year_message').style.display = ""
                    document.getElementById('birthday_year_message').style.color = "green"
                    document.getElementById('birthday_year_message').innerHTML = "Ano válido!"
                }
            }, false);
        }
    })
</script>
