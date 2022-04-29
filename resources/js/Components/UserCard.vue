<template>
    <div class="shadow-md rounded-2xl p-4 bg-white dark:bg-gray-700 w-full mb-4">
        <!-- Card Header -->
        <div class="w-full flex items-center justify-between mb-3">
            <div class="flex items-center">
                <img :src="userProfilePhoto" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
                <span v-if="isUserOnline()" class="w-4 h-4 rounded-full bg-green-400 absolute z-10 ml-8 mt-9 border-2 border-white"></span>
                <div class="flex flex-col">
                    <jet-nav-link :href="route('get-userPage', userName.replaceAll(' ', '_') + '_' + userId)" class="font-bold text-md text-black dark:text-white ml-2">
                        {{ userName }}
                    </jet-nav-link> 
                    <span class="text-sm text-gray-500 dark:text-white ml-2">
                        {{ userBio }}
                    </span>
                </div>
            </div>
            <div v-if="userRole != null">
                <div class="flex items-center">
                    <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                        {{ userRole }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Card body -->
        <div class="w-full block hidden" :id="`user-${userId}-info`">
            <!-- USER INTENTION -->
            <div v-if="userIntention" class="mb-6">
                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                    Procurando: 
                </p>
                <span v-if="userIntention == 1" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Ideias de projeto</span>
                <span v-else-if="userIntention == 2" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Pessoas para o seu projeto</span>
                <span v-else-if="userIntention == 3" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">Ideias de projeto e Pessoas</span>
            </div>
            <div v-else class="mb-6">
                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                    Procurando:
                </p>
                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">(Não adicionou)</span>
            </div>

            <div class="my-2 border-b border-gray-100"></div>

            <!-- USER OCCUPATION AREAS -->
            <div v-if="userOccupationAreas.length > 0" class="mt-3">
                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                    Áreas de interesse
                </p>
                <span v-for="interest in userOccupationAreas" :key="interest.id" class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                    {{ interest.area }}
                </span>
            </div>
            <div v-else class="mt-3">
                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                    Áreas de interesse
                </p>
                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                    (Não adicionou)
                </span>
            </div>

            <div class="mt-6 mb-4 border-b border-gray-100"></div>

            <!-- USER EXPERIENCES -->
            <div v-if="userExperiences.length > 0" class="mt-3">
                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                    Experiências
                </p>
                <div v-for="experience in userExperiences" :key="experience.id" class="bg-gray-100 p-2 rounded-2xl shadow-md mx-2 mb-3">
                    <p class="text-gray-500 font-bold ml-2">{{ experience.experience }}</p>
                    <p class="text-gray-500 font-bold ml-2">{{ experience.locale }} - {{ experience.experience_date }}</p>
                </div>
            </div>
            <div v-else class="mt-3">
                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                    Experiências
                </p>
                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                    (Não adicionou)
                </span>
            </div>

            <div class="mt-6 mb-4 border-b border-gray-100"></div>

            <!-- USER GRADUATIONS -->
            <div v-if="userGraduations.length > 0" class="mt-3 pb-2">
                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                    Formações/Certificados
                </p>
                <div v-for="graduation in userGraduations" :key="graduation.id" class="bg-gray-100 p-2 rounded-2xl shadow-md mx-2">
                    <p class="text-gray-500 font-bold ml-2">{{ graduation.course }}</p>
                    <p class="text-gray-500 font-bold ml-2">{{ graduation.locale }} - {{ graduation.graduation_date }}</p>
                </div>
            </div>
            <div v-else class="mt-3 pb-2">
                <p class="break-all text-base text-gray-500 dark:text-white ml-2 mx-2 mb-2">
                    Formações/Certificados
                </p>
                <span class="bg-gray-100 text-gray-500 p-2 rounded-2xl shadow-md mx-2 font-bold">
                    (Não adicionou)
                </span>
            </div>
        </div>
        <button @click="seeUserInfo()" class="w-full bg-gray-100 rounded-2xl shadow-md mt-3">
            <div class="mx-auto flex inline-flex text-gray-500 font-semibold mt-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="ml-2" :id="`button-seeMore-info-user-${userId}`">Ver mais sobre {{ userName.split(" ")[0] }}</p>
            </div>
        </button>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import JetNavLink from '@/Jetstream/NavLink.vue'
    import moment from 'moment'

    export default defineComponent({
        components: {
            JetNavLink,
        },

        props: {
            userId: { type: Number },
            userName: { type: String },
            userProfilePhoto: { type: String },
            userBio: { type: String },
            userRole: { type: String },
            userIntention: { type: Number },
            lastSeen: { type: String },
            userOccupationAreas: { type: Object },
            userExperiences: { type: Object },
            userGraduations: { type: Object },
        },

        methods: {
            formatDate: function(current, previous){
                moment.locale('pt-br');

                moment(current, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                moment(previous, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");

                var msPerMinute = 60 * 1000 
                var msPerHour = msPerMinute * 60
                var msPerDay = msPerHour * 24
                var msPerMonth = msPerDay * 30
                var msPerYear = msPerDay * 365
                var elapsed = current - previous
                
                if(elapsed < msPerMinute){
                    if(Math.round(elapsed/1000) > 1){
                        return Math.round(elapsed/1000) + ' segundos atrás'
                    } else {
                        return 'Agora há pouco'
                    }
                } else if(elapsed < msPerHour){
                    if(Math.round(elapsed/msPerMinute) > 1){
                        return Math.round(elapsed/msPerMinute) + ' minutos atrás'
                    } else {
                        return Math.round(elapsed/msPerMinute) + ' minuto atrás'
                    }
                } else if(elapsed < msPerDay){
                    if(Math.round(elapsed/msPerHour) > 1){
                        return Math.round(elapsed/msPerHour) + ' horas atrás'
                    } else {
                        return Math.round(elapsed/msPerHour) + ' hora atrás'
                    }
                } else if(elapsed < msPerMonth){
                    if(Math.round(elapsed/msPerDay) > 1){
                        return Math.round(elapsed/msPerDay) + ' dias atrás'
                    } else {
                        return Math.round(elapsed/msPerDay) + ' dia atrás'
                    }
                } else if(elapsed < msPerYear){
                    if(Math.round(elapsed/msPerMonth) > 1){
                        return Math.round(elapsed/msPerMonth) + ' meses atrás'
                    } else {
                        return Math.round(elapsed/msPerMonth) + ' mês atrás'
                    }
                } else {
                    if(Math.round(elapsed/msPerYear) > 1){
                        return Math.round(elapsed/msPerYear) + ' anos atrás'
                    } else {
                        return Math.round(elapsed/msPerYear) + ' ano atrás'
                    }
                }
            },

            isUserOnline(){
                var now = new Date().getTime()
                var last_seen = new Date(this.lastSeen).getTime()

                return now - last_seen <= (7 * 60) * 1000  ? true : false
            },

            seeUserInfo(){
                if(document.getElementById(`user-${this.userId}-info`).classList.contains('hidden')){
                    document.getElementById(`user-${this.userId}-info`).classList.replace('hidden', 'showable');
                    document.getElementById(`button-seeMore-info-user-${this.userId}`).textContent = "Ver menos"
                } else {
                    document.getElementById(`user-${this.userId}-info`).classList.replace('showable', 'hidden');
                    document.getElementById(`button-seeMore-info-user-${this.userId}`).textContent = `Ver mais sobre ${this.userName.split(" ")[0]}`
                }
            },
        }
    })
</script>
