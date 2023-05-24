<template>
    <div>
        <slot></slot>
        <div v-if="loading" class="p-5 text-gray-600">
            <div class="w-full flex items-center justify-center">
                <svg class="h-8 w-8 mr-2" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="shape-rendering: auto;" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid">
                    <circle cx="50" cy="50" fill="none" stroke="#ff7247" stroke-width="10" r="35" stroke-dasharray="164.93361431346415 56.97787143782138">
                        <animateTransform attributeName="transform" type="rotate" repeatCount="indefinite" dur="1s" values="0 50 50;360 50 50" keyTimes="0;1"></animateTransform>
                    </circle>
                </svg>
            </div>
        </div>
    </div>
</template>

<script>
import { defineComponent } from "vue"
import { debounce } from 'lodash/function'

export default defineComponent({
    props: {
        content_type: { type: String },
        loadMore: { type: Function },
    },

    data() {
        return {
            loading: false
        }
    },

    mounted(){
        window.addEventListener('scroll', debounce((e) => {
            let pixels_from_bottom = document.documentElement.offsetHeight - document.documentElement.scrollTop

            if(pixels_from_bottom < 1000 && !this.loading){
                this.loading = true
                this.loadMore(this.content_type).finally(() => this.loading = false)
            }
        }, 100));
    },
})
</script>
