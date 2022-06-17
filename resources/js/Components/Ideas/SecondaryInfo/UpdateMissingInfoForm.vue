<template>
    <idea-alert :idea_id="$page.props.ideaFound.id" :alert="edit_alert"></idea-alert>

    <form v-on:submit.prevent="updateInfo()" id="updateInfoForm">
        <div class="w-full">
            <p class="w-full mt-1 text-gray-500 text-sm">{{ field_description }}</p>
        </div>
        <div v-if="field_type == 'textarea'">
            <auto-resize-textarea 
                v-model="editInfoForm.value"
                :placeholder="field_placeholder"
                :name="field_name"
                :id="field_id"
            ></auto-resize-textarea>
        </div>
        <div v-else class="mt-2 overflow-y-auto scroll-smooth" style="word-wrap: break-all; max-height: 155px">
            <button type="button" class="w-full mb-2 p-1 rounded-xl transition" id="skill_list"
            :class="skill.selected == true ? 'bg-indigo-500 hover:bg-indigo-400 transition text-white shadow-md' : 'bg-gray-100 hover:bg-gray-200 transition text-gray-500'"
            v-for="skill in editInfoForm.value" :key="skill" @click="addOrRemoveSkill(skill)">
                <p class="w-full font-semibold text-center">{{ skill.name }}</p>
            </button>
        </div>

        <div class="w-full flex items-center justify-end">
            <button id="update_missing_info_submit_button" 
            class="
            mt-2 transform hidden duration-100 rounded-2xl bg-indigo-100 
            hover:bg-indigo-200 transition 
            p-2 text-indigo-500 font-semibold 
            text-center" 
            type="submit">
                Salvar
            </button>
        </div>
    </form>
</template>

<script>
import { defineComponent } from "vue"
import AutoResizeTextarea from "@/Jetstream/AutoResizeTextarea.vue"
import IdeaAlert from "../../Alerts/IdeaAlert.vue"

export default defineComponent({
    components: {
        AutoResizeTextarea,
        IdeaAlert
    },

    props: {
        field_description: String,
        field_value: String | Object,
        field_placeholder: String,
        field_name: String,
        field_id: String,
        field_type: String,
        info_type: Number,
    },

    data(){
        return {
            editInfoForm: this.$inertia.form({
                name: this.field_name,
                value: this.field_value,
            }),

            edit_alert: {
                type: null,
                message: null,
                show: null,
            }
        }
    },

    methods: {
        addOrRemoveSkill(skill){
            let submitButton = document.getElementById('update_missing_info_submit_button')
            
            Object.values(this.editInfoForm.value).filter(item => {
                if(item == skill){
                    item.selected = !item.selected
                }
            })

            setTimeout(() => {
                if(this.editInfoForm.isDirty){
                    submitButton.classList.remove('hidden')
                } else {
                    submitButton.classList.add('hidden')
                }
            }, 1)
        },


        hideForm(){
            let info_content = document.getElementById(`info_type_${this.info_type}_content`)
            let info_update_form = document.getElementById(`info_type_${this.info_type}_update_form`)

            info_update_form.classList.add('transform', 'opacity-0', 'duration-300')

            setTimeout(() => {
                info_update_form.classList.remove('transform', 'opacity-0', 'duration-300')
                this.$parent.$data.showEditForm[this.info_type] = false

                info_content.classList.remove('hidden')
            }, 300)
        },

        updateInfo(){
            if(typeof this.editInfoForm.value === 'object'){
                let obj = Object.values(this.editInfoForm.value).filter(item => {
                    if(item.selected === true){
                        return item.name
                    }
                })

                let formated_value = []
                obj.forEach(item => {
                    formated_value.push(item.name)
                })

                this.editInfoForm.value = formated_value.join(', ')
            }

            axios.put(route('api.updateIdea', this.$page.props.ideaFound.id), {
                field_name: this.editInfoForm.name, 
                field_value: this.editInfoForm.value,
                from: 'updateMissingInfo'
            }).then(response => {
                if(response == 'error'){
                    this.edit_alert.type = 'error'
                    this.edit_alert.message = response.data.error
                    this.edit_alert.show = true

                    return
                }
                
                this.editInfoForm.reset()
                this.hideForm()

                //replace the old value for the new one
                this.$page.props.ideaFound[response.data.data.field] != 'dream_team' ?
                    this.$page.props.ideaFound[response.data.data.field] = response.data.data.new_value
                :
                    console.log(this.$page.props.ideaFound[response.data.data.field], response.data.data.new_value)

                axios.post(route('api.storeSuggestedIdeaNotific', this.$page.props.ideaFound.id))
                return
            })
        },
    },
})
</script>