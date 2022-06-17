<template>
    <div class="p-2 mt-2 bg-gray-100 rounded-2xl">
        <textarea 
            class="w-full h-auto resize-none font-semibold text-sm outline-none 
            text-gray-600 mt-1 p-0 bg-gray-100 border-transparent 
            focus:border-transparent focus:ring-0 overflow-y-hidden" 
            :value="modelValue"
            @input="resize($event)"
            :placeholder="placeholder"
            :name="name"
            :id="`textarea_${id}`">
        </textarea>
        
        <div class="flex items-center justify-end">
            <p class="font-semibold text-sm" :id="`textarea_${id}_counter`">{{textarea_counter}}</p>
        </div>
    </div>
</template>

<script>
import { defineComponent } from 'vue';

export default defineComponent({
    props: ['modelValue', 'placeholder', 'name', 'id'],
    emits: ['update:modelValue'],

    data() {
        return {
            textarea_counter: 0
        }
    },

    methods: {
        resize(e){
            e.target.style.height = 'auto'
            e.target.style.height = `${e.target.scrollHeight}px`

            this.$emit('update:modelValue', e.target.value)
        },
    },

    mounted(){
        let tag_id = this.id
        let tag_value = this.modelValue
        let submit_button = document.getElementById('update_missing_info_submit_button')

        this.textarea_counter = document.getElementById(`textarea_${this.id}`).value.length
        let counter = this.textarea_counter
        
        document.getElementById(`textarea_${tag_id}`).addEventListener("input", function() {
            counter = this.value.length
            document.getElementById(`textarea_${tag_id}_counter`).textContent = counter

            if (counter >= 0 && counter < 200) {
                document.getElementById(`textarea_${tag_id}_counter`).style.color = "green"
            } else {
                document.getElementById(`textarea_${tag_id}_counter`).style.color = "red"
            }

            if(submit_button && this.value != tag_value){
                submit_button.classList.replace('hidden', 'opacity-100')
            } else {
                submit_button.classList.replace('opacity-100', 'hidden')
            }
        }, false)
    }
})
</script>

<style>
    textarea {
        box-sizing: border-box;
    }
</style>