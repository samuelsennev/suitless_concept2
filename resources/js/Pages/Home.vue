<template>
    <app-layout title="Home">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 mt-20 pt-3 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-8 mx-2">
                                <new-idea-form @new-idea-added="requireReload"></new-idea-form>
                                <feed :content="'all-ideas'" :load_content="true" :reload_content="reload_feed_content" @reloaded="unrequireReload"
                                    :suitless_message="'Nenhuma ideia foi postada. Você tem coragem de puxar a fila e postar a sua?'"
                                ></feed>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </app-layout>
</template>

<script>
import { defineComponent } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import Feed from '@/Components/Lists/Feed.vue'
import NewIdeaForm from '@/Components/Ideas/StoreIdeasForm/Home/Form.vue'

export default defineComponent({
    components: {
        AppLayout,
        Feed,
        NewIdeaForm
    },

    data(){
        return {
            reload_feed_content: this.isReloadRequired(),
        }
    },

    methods:{
        requireReload: function() {
            return this.reload_feed_content = true;
        },

        unrequireReload: function() {
            return this.reload_feed_content = false;
        },

        isReloadRequired: function() {
            if(this.reload_feed_content == false) return;

            return this.reload_feed_content;
        },
    }
})
</script>
