<template>
    <button v-if="!alreadyRequested()" @click="joinRequest()"
        class="w-full p-2 text-white
        flex items-center justify-center
        border-none rounded-2xl
        bg-green-400 shadow-md hover:shadow-none
        hover:bg-green-500 transition duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="ml-2 text-white text-sm lg:text-base font-semibold md:text-base">Quero participar</span>
    </button>
    <button v-else @click="joinRequest()"
        class="w-full p-2 text-white
        flex items-center justify-center
        border-none rounded-2xl shadow-md
        bg-red-500 hover:bg-red-600 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 items-center" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="ml-2 text-white text-sm lg:text-base font-semibold md:text-base">Mudei de ideia</span>
    </button>
</template>

<script>
    import axios from 'axios';

    export default {
        props: {
            idea: {
                type: Object,
                required: true
            }
        },
        data() {
            return {
                requestSent: false
            }
        },
        emits: ['clicked'],
        methods: {
            alreadyRequested(){
                // return this.idea.join_requests.find(
                //     requested => requested.user_id == this.$page.props.user.id && requested.idea_id == this.idea.id
                // ) !== undefined ? this.requestSent = !this.requestSent : this.requestSent
                return this.requestSent
            },
            // Request the idea's user to join the idea
            joinRequest(){
                axios.post(route('api.feed.joinRequest', this.idea.id)).then(response => {
                    if(!response.data.cancelJoinRequest) {
                        this.notifyOwner()
                        this.requestSent = !this.requestSent
                        this.$emit('clicked', 'join')
                    } else {
                        this.cancelNotification()
                        this.requestSent = !this.requestSent
                        this.$emit('clicked', 'leave')
                    }

                    // if(response.data.joinRequest){
                    //     if(route().current() == 'seeIdea'){
                    //         this.usersInterested.push(this.$page.props.user)
                    //     }
                    // }
                })
            },
            notifyOwner(){
                axios.post(route('api.feed.storeJoinRequestNotification'), {
                    user_to: this.idea.author.id,
                    user_from: this.$page.props.user.id,
                    idea_id: this.idea.id
                })
            },
            cancelNotification(){
                axios.delete(route('api.feed.destroyJoinRequestNotification', this.idea.id)).then(response => {
                    console.log(response)
                })
            }
        },
    }
</script>
