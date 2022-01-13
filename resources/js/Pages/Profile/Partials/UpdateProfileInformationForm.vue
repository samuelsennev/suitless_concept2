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
            <div class="col-span-6 sm:col-span-4 mx-auto bg-gray-50 rounded-lg p-3 shadow-lg">
                <!-- Profile Photo File Input -->
                <input type="file" class="hidden"
                            ref="photo"
                            @change="updatePhotoPreview">

                <jet-label for="photo" value="Foto de perfil"/>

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

                <jet-secondary-button class="mt-2 mr-2" type="button" @click.prevent="selectNewPhoto">
                    Escolher
                </jet-secondary-button>

                <jet-secondary-button type="button" class="mt-2" @click.prevent="deletePhoto" v-if="user.profile_photo_path">
                    Apagar
                </jet-secondary-button>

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
                        oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" 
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
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" 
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
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" 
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
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" 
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
                    cod_area: this.user.phone.slice(0, 2),
                    numero_celular: this.user.phone.slice(2, (this.user.phone.length)),
                    dia_nascimento: this.user.birthday.split("-")[2],
                    mes_nascimento: this.user.birthday.split("-")[1],
                    ano_nascimento: this.user.birthday.split("-")[0],
                    photo: null,
                }),

                photoPreview: null,
            }
        },

        methods: {
            updateProfileInformation() {
                if (this.$refs.photo) {
                    this.form.photo = this.$refs.photo.files[0]
                }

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
    })
</script>
