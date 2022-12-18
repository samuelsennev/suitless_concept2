<template>
    <!-- Deleted experience alert -->
    <Alert
        :show="deletedGradAlert.show"
        :type="deletedGradAlert.type"
        :message="deletedGradAlert.message"
        :ref="`deleted-grad-${graduation.id}-alert`"
        class="mt-4"
        @close="closeDeletedExpAlert()"
    />

    <!-- Main content -->
    <div :id="'graduation-' + graduationLoaded.id" class="shadow-md rounded-2xl my-4 p-3 bg-white w-full">
        <!-- Updated Exp alert -->
        <Alert
            :show="updatedGradAlert.show"
            :type="updatedGradAlert.type"
            :message="updatedGradAlert.message"
            :ref="`updated-grad-${graduationLoaded.id}-alert`"
            @close="closeUpdatedGradAlert()"
        />

        <CardHeader
            @edit="openEditGradCard()"
            @destroy="openDestroyGradModal()"
            :authorPhoto="$page.props.user.profile_photo_url"
            :authorName="$page.props.user.name"
            :createdAt="graduationLoaded.created_at"
            :updatedAt="graduationLoaded.updated_at"
        />

        <CardBody :course="graduationLoaded.course" :locale="graduationLoaded.locale" :graduation-date="graduationLoaded.graduation_date"/>
    </div>

    <!-- Update Grad Card -->
    <EditGradCard
        @cancel="dealWithResponse(null, 'edit-card')"
        @updated="dealWithResponse($event, 'edit-card')"
        :show="editGrad.show"
        :graduation="graduationLoaded"
        :ref="'editGradCard-' + graduationLoaded.id"
    />

    <!-- Delete Exp Card -->
    <DeleteGradCard
        @cancel="dealWithResponse(null, 'delete-card')"
        @destroyed="dealWithResponse($event, 'delete-card')"
        :show="destroyGrad.show"
        :graduation="graduationLoaded"
        :ref="'deleteGradCard-' + graduationLoaded.id"
    />
</template>

<script>
    import { defineComponent } from 'vue';
    import JetDropdown from '@/Jetstream/Dropdown';
    import CardHeader from './Header/Index.vue';
    import CardBody from './Body/Index.vue';
    import EditGradCard from '../EditGrad/Card.vue';
    import DeleteGradCard from '../DeleteExp/Card.vue';
    import Alert from '../Alert.vue';

    export default defineComponent({
        components: {
            JetDropdown,
            CardHeader,
            CardBody,
            EditGradCard,
            DeleteGradCard,
            Alert
        },
        props: {
            graduation: {
                type: Object,
                required: true
            }
        },
        data() {
            return {
                editGrad: {
                    show: false
                },
                destroyGrad: {
                    show: false
                },
                graduationLoaded: this.graduation,
                updatedGradAlert: {
                    show: false,
                    type: '',
                    message: '',
                },
                deletedGraduation: null,
                deletedGradAlert: {
                    show: false,
                    type: '',
                    message: '',
                },
            }
        },
        methods: {
            slideRightAnimation() {
                let gradCard = document.getElementById('graduation-' + this.graduation.id)
                gradCard.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    gradCard.classList.add('hidden')
                    gradCard.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
                }, 300);
            },
            openEditGradCard() {
                this.slideRightAnimation()

                setTimeout(() => {
                    this.editGrad.show = true

                    setTimeout(() => {
                        this.$refs[
                            'editGradCard-' + this.graduation.id
                        ].$el.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        })
                    }, 1)
                }, 300);
            },
            dealWithResponse(event = null, eventFrom = null){
                switch (eventFrom) {
                    case 'edit-card':
                        this.editGrad.show = false

                        if(event !== null){
                            this.graduationLoaded = event.response.updatedGraduation

                            this.updatedGradAlert.message = event.response.message
                            this.updatedGradAlert.type = event.response.type
                            this.updatedGradAlert.show = true
                        }

                        let gradCard = document.getElementById('graduation-' + this.graduation.id)
                        gradCard.classList.remove('hidden')

                        break;
                    case 'delete-card':
                        this.destroyGrad.show = false

                        if(event !== null){
                            this.deletedGraduation = event.response.deletedGraduation
                            document.getElementById('graduation-' + this.deletedGraduation).remove()

                            this.deletedGradAlert.show = true
                            this.deletedGradAlert.type = event.response.type
                            this.deletedGradAlert.message = event.response.message
                        }
                        break;
                }
            },
            closeUpdatedGradAlert(){
                let alert = this.$refs[`updated-grad-${this.graduationLoaded.id}-alert`].$el
                alert.classList.add('transform', '-translate-y-full', 'transition', 'duration-300')

                setTimeout(() => {
                    alert.classList.remove('transform', '-translate-y-full', 'transition', 'duration-300')
                    this.updatedGradAlert.show = false
                }, 300);
            },
            openDestroyGradModal() {
                this.slideRightAnimation()

                setTimeout(() => {
                    this.destroyGrad.show = true

                    setTimeout(() => {
                        this.$refs[
                            'deleteGradCard-' + this.graduation.id
                        ].$el.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        })
                    }, 1)
                }, 300);
            },
            closeDeletedExpAlert(){
                let alert = this.$refs[`deleted-grad-${this.graduationLoaded.id}-alert`].$el
                alert.classList.add('transform', '-translate-y-full', 'transition', 'duration-300')

                setTimeout(() => {
                    alert.classList.remove('transform', '-translate-y-full', 'transition', 'duration-300')
                    this.deletedGradAlert.show = false
                }, 300);
            }
        },
    })
</script>
