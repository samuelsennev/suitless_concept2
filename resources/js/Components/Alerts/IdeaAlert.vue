<template>
    <div v-if="idea_alert.show">
        <div class="mb-4 rounded-2xl container flex items-center text-white text-sm font-bold px-4 py-2 relative" 
            :class="idea_alert.type == 'success' ? 'bg-green-400' : 'bg-red-500'"
            :id="`idea_${idea_id}_destroyed_alert`"
            role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="mx-2">{{ idea_alert.message }}</p>
            <button @click="closeDestroyAlert" class="absolute top-0 bottom-0 right-0 px-4 items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="h-6 w-6 text-white items-center" viewBox="0 0 1792 1792">
                    <path d="M1490 1322q0 40-28 68l-136 136q-28 28-68 28t-68-28l-294-294-294 294q-28 28-68 28t-68-28l-136-136q-28-28-28-68t28-68l294-294-294-294q-28-28-28-68t28-68l136-136q28-28 68-28t68 28l294 294 294-294q28-28 68-28t68 28l136 136q28 28 28 68t-28 68l-294 294 294 294q28 28 28 68z">
                    </path>
                </svg>
            </button>
        </div>
    </div>
</template>

<script>
import { defineComponent } from 'vue'

export default defineComponent({
    props: {
        idea_id: { type: Number },
        alert: { type: Object },
    },

    data(){
        return {
            idea_alert: this.alert
        }
    },

    methods: {
        closeDestroyAlert: function(){
            var destroyed_alert = document.getElementById(`idea_${this.idea_id}_destroyed_alert`)

            destroyed_alert.classList.add('transform', '-translate-y-full', 'transition', 'duration-300')

            setTimeout(() => {
                destroyed_alert.classList.remove('transform', '-translate-y-full', 'transition', 'duration-300')
                this.idea_alert.show = false
            }, 300)
        }
    },
})
</script>
