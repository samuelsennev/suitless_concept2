<template>
    <div v-if="show" :id="`destroy-experience-${experience.id}`" class="shadow-md rounded-2xl my-4 p-3 bg-white w-full">
        <div class="mx-3 my-3">
            <div class="flex justify-between">
                <p class="text-gray-500 text-lg font-semibold">Apagar {{ experience.experience }}</p>
                <button @click="closeDestroyExp('cancel')" class="bg-gray-200 rounded-full p-1 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="shadow-md rounded-2xl my-4 p-3 bg-gray-50 w-full">
                <div class="flex items-center justify-between mb-4">
                    <HeaderTop
                        :authorPhoto="$page.props.user.profile_photo_url"
                        :authorName="$page.props.user.name"
                        :createdAt="experience.created_at"
                        :updatedAt="experience.updated_at"
                    />
                </div>
                <Body :experience="experience.experience" :locale="experience.locale" :experienceDate="experience.experience_date"/>
            </div>
            <div class="flex items-center justify-end">
                <jet-button @click="destroyExp('destroy')" class="ml-4 shadow-md" onclick="disabled">
                    Apagar
                </jet-button>
            </div>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue';
    import HeaderTop from "../Card/Header/Top.vue";
    import Body from "../Card/Body/Index.vue";
    import JetButton from "@/Jetstream/Button.vue";

    export default defineComponent({
        components: {
            HeaderTop,
            Body,
            JetButton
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
                deletedExpResponse: null
            }
        },
        emits: ['cancel', 'destroyed'],
        methods: {
            closeDestroyExp(action) {
                let editExpCard = document.getElementById('destroy-experience-' + this.experience.id)
                editExpCard.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    editExpCard.classList.add('hidden')
                    editExpCard.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')

                    if(action == 'destroy'){
                        this.$emit('destroyed', {
                            response: this.deletedExpResponse
                        })
                    } else {
                        this.$emit('cancel')
                    }
                }, 300);
            },
            destroyExp(){
                axios.delete(route('api.destroyExp', this.experience.id), {
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors){
                        this.editExpForm.errors = response.data.errors
                    } else {
                        this.deletedExpResponse = response.data
                        this.closeDestroyExp('destroy')
                    }
                })
            }
        }
    })
</script>
