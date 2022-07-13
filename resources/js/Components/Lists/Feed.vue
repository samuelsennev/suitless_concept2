<template>
    <div v-if="feed_content.total > 0">
        <infinite-scroll :loadMore="loadMoreData">
            <idea-card v-for="idea in feed_content.data" 
                :idea="idea"
                :key="idea.id">
            </idea-card>
        </infinite-scroll>
    </div>

    <div v-else-if="loading">
        <div class="w-full animate-pulse bg-white shadow-md rounded-2xl p-4 mx-auto px-5 mb-4">
            <div class="flex space-x-4">
                <div class="rounded-full bg-slate-200 h-12 w-12"></div>
                <div class="flex-1 space-y-6 py-1">
                    <div class="space-y-1 mt-2">
                        <div class="h-2 bg-slate-200 rounded w-5/12 mb-2"></div>
                        <div class="h-2 bg-slate-200 rounded w-3/12"></div>
                    </div>
                </div>
            </div>
            <div class="my-5">
                <div class="h-14 bg-slate-200 rounded-2xl">
                    <div class="pt-4 m-5">
                        <div class="h-2 bg-slate-300 z-10 rounded w-5/12 mb-2"></div>
                        <div class="h-2 bg-slate-300 z-10 rounded w-3/12"></div>
                    </div>
                </div>
            </div>
            <hr class="my-3">
            <div class="mt-5">
                <div class="h-6 bg-slate-200 rounded-2xl"></div>
            </div>
        </div>
    </div>
    
    <div v-else>
        <suitless-message-card :message="suitless_message"></suitless-message-card>
    </div>
</template>

<script>
import { defineComponent } from "vue";
import IdeaCard from "../Ideas/IdeaCard.vue";
import { Link } from '@inertiajs/inertia-vue3'
import InfiniteScroll from "../Lists/InfiniteScroll.vue";
import axios from "axios";
import SuitlessMessageCard from "../SuitlessMessageCard.vue";

export default defineComponent({
    components: {
        IdeaCard,
        Link,
        InfiniteScroll,
        SuitlessMessageCard
    },

    emits: ['reloaded'],

    props: {
        content: { type: String },
        load_content: { type: Boolean },
        reload_content: { type: Boolean },
        suitless_message: { type: String }
    },

    data(){
        return {
            feed_content: this.content,
            loading: false,
            reloadContent: this.reload_content
        }
    },

    methods: {
        feedContent: async function(request){
            this.loading = true;

            switch (request) {
                case 'load': {
                    axios.get(route('api.getIdeas', this.content)).then(response => {
                        this.feed_content = response.data;
                        this.loading = false;
                    });

                    break;
                }

                case 'reload': {
                    axios.get(route('api.getIdeas', this.content), {reloadRequired: true}).then(response => {
                        this.feed_content = response.data;
                        this.loading = false;
                        this.reloadContent = false;
                        this.$emit('reloaded');
                    });
                    
                    // this.reloadContent = false;

                    break;
                }
            }
        },

        updateFeedContent: function(){
            return this.feedContent('reload');
        },

        async loadMoreData(){
            if(!this.feed_content.next_page_url){
                return Promise.resolve();
            }
            
            const response = await axios.get(this.feed_content.next_page_url);
            this.feed_content = {
                // replace the feed_content old "paginate body" for the new one
                ...response.data,

                // "keep the old data, just add the new ones at the end"
                data: [...this.feed_content.data, ...response.data.data]
            };
        }
    },

    mounted(){
        if(this.load_content){
            return this.feedContent('load');
        }
    },

    updated(){
        this.reloadContent = this.reload_content;
        
        if(this.reloadContent){
            console.log('reloading...')
            return this.updateFeedContent();
        }
    }
})
</script>