<template>
    <app-layout title="Meu Perfil">
        <div class="max-w-lg mx-auto">
            <main class="rounded-2xl overflow-hidden relative">
                <div class="flex items-start justify-between">
                    <div class="flex flex-col w-full pl-0 md:p-4 md:space-y-4">
                        <div class="pb-3 mb-6 pt-3 mt-20 pr-2 pl-2 md:pt-0 md:pr-0 md:pl-0">
                            <div class="flex flex-col mt-12">
                                Todas as experiências de {{ $page.props.user.name }}
                            </div>
                            <infinite-scroll :content_type="'experiences'" :loadMore="loadMoreData">
                                <ExpCard v-for="experience in recordsLoaded.data" :key="experience.id" :experience="experience"/>
                            </infinite-scroll>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </app-layout>
</template>

<script>
    import { defineComponent } from 'vue';
    import AppLayout from '@/Layouts/AppLayout.vue';
    import InfiniteScroll from "@/Components/Lists/InfiniteScroll.vue";
    import ExpCard from "@/Pages/Profile/Components/Experiences/Card/Index.vue";

    export default defineComponent({
        components: {
            AppLayout,
            InfiniteScroll,
            ExpCard,
        },
        props: {
            records: {
                type: Object,
                required: true
            },
        },
        data() {
            return {
                recordsLoaded: this.records,
                loading: false,
            }
        },
        methods: {
            async loadMoreData(){
                if(this.loading) return;
                if(!this.recordsLoaded.next_page_url) return Promise.resolve();

                const response = await axios.get(this.recordsLoaded.next_page_url)
                console.log(response)

                // update the recordsLoaded with the new data, keeping the old ones (with [Symbol.iterator]() method)
                this.recordsLoaded = {
                    ...response.data,
                    data: [...this.recordsLoaded.data, ...response.data.data]
                };
            }
        },
        mounted(){
            console.log(this.recordsLoaded);
            console.log(ExpCard)
        }
    })
</script>
