<template>
    <div v-if="show" :id="`destroy-graduation-${graduation.id}`" class="shadow-md rounded-2xl my-4 p-3 bg-white w-full">
        <div class="mx-3 my-3">
            <div class="flex justify-between">
                <p class="text-gray-500 text-lg font-semibold">Apagar {{ graduation.course }}</p>
                <button @click="closeDestroyGrad('cancel')" class="bg-gray-200 rounded-full p-1 text-gray-500">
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
                        :createdAt="graduation.created_at"
                        :updatedAt="graduation.updated_at"
                    />
                </div>
                <Body :course="graduation.course" :locale="graduation.locale" :graduation-date="graduation.graduation_date"/>
            </div>
            <div class="flex items-center justify-end">
                <jet-button @click="destroyGrad('destroy')" class="ml-4 shadow-md" onclick="disabled">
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
                deletedGradResponse: null
            }
        },
        emits: ['cancel', 'destroyed'],
        methods: {
            closeDestroyGrad(action) {
                let editGradCard = document.getElementById('destroy-graduation-' + this.graduation.id)
                editGradCard.classList.add('transform', '-translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    editGradCard.classList.add('hidden')
                    editGradCard.classList.remove('transform', '-translate-x-full', 'transition', 'duration-300')

                    if(action == 'destroy'){
                        this.$emit('destroyed', {
                            response: this.deletedGradResponse
                        })
                    } else {
                        this.$emit('cancel')
                    }
                }, 300);
            },
            destroyGrad(){
                axios.delete(route('api.destroyGrad', this.graduation.id), {
                    preserveScroll: true
                }).then(response => {
                    if(response.data.errors){
                        this.deletedGradResponse = response.data
                    } else {
                        this.deletedGradResponse = response.data
                        this.closeDestroyGrad('destroy')
                    }
                })
            }
        }
    })
</script>
