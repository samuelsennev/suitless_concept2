<template>
    <div v-if="feed_content.total > 0">
        <infinite-scroll :content_type="content" :loadMore="loadMoreData">
            <!-- <idea-card v-for="idea in feed_content.data"
                :idea="idea"
                :key="idea.id"
                @idea_destroyed="feedContent('reload')">
            </idea-card> -->
            <div v-for="idea in feed_content.data" class="p-4 bg-white shadow-md rounded-2xl mb-4">
                {{ idea }}
            </div>
        </infinite-scroll>
    </div>

    <div v-else-if="loading">
        <loading-card></loading-card>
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
import LoadingCard from "../LoadingCard.vue";

export default defineComponent({
    components: {
        IdeaCard,
        Link,
        InfiniteScroll,
        SuitlessMessageCard,
        LoadingCard
    },

    emits: ['loaded', 'reloaded'],

    props: {
        content: { type: String },
        load_content: { type: Boolean },
        reload_content: { type: Boolean },
        suitless_message: { type: String }
    },

    data(){
        return {
            feed_content: [],
            loadContent: this.load_content,
            reloadContent: this.reload_content,
            loading: false,
        }
    },

    methods: {
        feedContent: async function(request){
            this.loading = true;

            switch (request) {
                case 'load': {
                    if(this.feed_content.data) break;

                    axios.get(route('api.getIdeas', this.content)).then(response => {
                        this.feed_content = response.data;
                        this.loading = false;
                        this.loadContent = false;
                        this.$emit('loaded');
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

                    break;
                }
            }
        },

        async loadMoreData(){
            if(this.loading) return;
            if(!this.feed_content.next_page_url) return Promise.resolve();

            const response = await axios.get(this.feed_content.next_page_url)

            this.feed_content = {
                // replace the feed_content old "paginate body" for the new one
                ...response.data,

                // "keep the old data, just add the new ones at the end"
                data: [...this.feed_content.data, ...response.data.data]
            };
        }
    },

    beforeMount(){
        this.loadContent = this.load_content
        if(this.load_content){
            this.feedContent('load')
        }
    },

    beforeUnmount(){
        this.feed_content = []
        this.loadContent = false
        this.reloadContent = false
        this.loading = false
    },

    beforeUpdate(){
        // from 'my-ideas' showIdeas() button. (initially, the private-ideas's feed_content is empty, but the feed component already loaded for it, so...)
        if(!this.feed_content.data){
            if(!this.feed_content.data) return this.feedContent('load');
        }
    },

    updated(){
        this.reloadContent = this.reload_content;
        if(this.reloadContent) return this.feedContent('reload');
    }
})
</script>
