<template>
    <!-- Deleted experience alert -->
    <Alert
        :show="deletedExpAlert.show"
        :type="deletedExpAlert.type"
        :message="deletedExpAlert.message"
        :ref="`deleted-exp-${experience.id}-alert`"
        class="mt-4"
        @close="closeDeletedExpAlert()"
    />

    <!-- Main content -->
    <div :id="'experience-' + experienceLoaded.id" class="shadow-md rounded-2xl my-4 p-3 bg-white w-full">
        <!-- Updated Exp alert -->
        <Alert
            :show="updatedExpAlert.show"
            :type="updatedExpAlert.type"
            :message="updatedExpAlert.message"
            :ref="`updated-exp-${experienceLoaded.id}-alert`"
            @close="closeUpdatedExpAlert()"
        />

        <CardHeader
            @edit="openEditExpCard()"
            @destroy="openDestroyExpModal()"
            :authorPhoto="$page.props.user.profile_photo_url"
            :authorName="$page.props.user.name"
            :createdAt="experienceLoaded.created_at"
            :updatedAt="experienceLoaded.updated_at"
        />

        <CardBody :experience="experienceLoaded.experience" :locale="experienceLoaded.locale" :experienceDate="experienceLoaded.experience_date"/>
    </div>

    <!-- Update Exp Card -->
    <EditExpCard
        @cancel="dealWithResponse(null, 'edit-card')"
        @updated="dealWithResponse($event, 'edit-card')"
        :show="editExp.show"
        :experience="experienceLoaded"
        :ref="'editExpCard-' + experienceLoaded.id"
    />

    <!-- Delete Exp Card -->
    <DeleteExpCard
        @cancel="dealWithResponse(null, 'delete-card')"
        @destroyed="dealWithResponse($event, 'delete-card')"
        :show="destroyExp.show"
        :experience="experienceLoaded"
        :ref="'deleteExpCard-' + experienceLoaded.id"
    />
</template>

<script>
    import { defineComponent } from 'vue';
    import JetDropdown from '@/Jetstream/Dropdown';
    import CardHeader from './Header/Index.vue';
    import CardBody from './Body/Index.vue';
    import EditExpCard from '../EditExp/Card.vue';
    import DeleteExpCard from '../DeleteExp/Card.vue';
    import Alert from '../Alert.vue';

    export default defineComponent({
        components: {
            JetDropdown,
            CardHeader,
            CardBody,
            EditExpCard,
            DeleteExpCard,
            Alert
        },
        props: {
            experience: {
                type: Object,
                required: true
            }
        },
        data() {
            return {
                editExp: {
                    show: false
                },
                destroyExp: {
                    show: false
                },
                experienceLoaded: this.experience,
                updatedExpAlert: {
                    show: false,
                    type: '',
                    message: '',
                },
                deletedExperience: null,
                deletedExpAlert: {
                    show: false,
                    type: '',
                    message: '',
                },
            }
        },
        methods: {
            slideRightAnimation() {
                let expCard = document.getElementById('experience-' + this.experience.id)
                expCard.classList.add('transform', 'translate-x-full', 'transition', 'duration-300')

                setTimeout(() => {
                    expCard.classList.add('hidden')
                    expCard.classList.remove('transform', 'translate-x-full', 'transition', 'duration-300')
                }, 300);
            },
            openEditExpCard() {
                this.slideRightAnimation()

                setTimeout(() => {
                    this.editExp.show = true

                    setTimeout(() => {
                        this.$refs[
                            'editExpCard-' + this.experience.id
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
                        this.editExp.show = false

                        if(event !== null){
                            this.experienceLoaded = event.response.updatedExperience

                            this.updatedExpAlert.message = event.response.message
                            this.updatedExpAlert.type = event.response.type
                            this.updatedExpAlert.show = true
                        }

                        let expCard = document.getElementById('experience-' + this.experience.id)
                        expCard.classList.remove('hidden')

                        break;
                    case 'delete-card':
                        this.destroyExp.show = false

                        if(event !== null){
                            this.deletedExperience = event.response.deletedExperience
                            document.getElementById('experience-' + this.deletedExperience).remove()

                            this.deletedExpAlert.show = true
                            this.deletedExpAlert.type = event.response.type
                            this.deletedExpAlert.message = event.response.message
                        }
                        break;
                }
            },
            closeUpdatedExpAlert(){
                let alert = this.$refs[`updated-exp-${this.experienceLoaded.id}-alert`].$el
                alert.classList.add('transform', '-translate-y-full', 'transition', 'duration-300')

                setTimeout(() => {
                    alert.classList.remove('transform', '-translate-y-full', 'transition', 'duration-300')
                    this.updatedExpAlert.show = false
                }, 300);
            },
            openDestroyExpModal() {
                this.slideRightAnimation()

                setTimeout(() => {
                    this.destroyExp.show = true

                    setTimeout(() => {
                        this.$refs[
                            'deleteExpCard-' + this.experience.id
                        ].$el.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        })
                    }, 1)
                }, 300);
            },
            closeDeletedExpAlert(){
                let alert = this.$refs[`deleted-exp-${this.experienceLoaded.id}-alert`].$el
                alert.classList.add('transform', '-translate-y-full', 'transition', 'duration-300')

                setTimeout(() => {
                    alert.classList.remove('transform', '-translate-y-full', 'transition', 'duration-300')
                    this.deletedExpAlert.show = false
                }, 300);
            }
        }
    })
</script>
