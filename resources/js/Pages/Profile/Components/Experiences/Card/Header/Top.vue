<template>
    <div class="flex items-center">
        <img :src="authorPhoto" alt="users" class="h-12 w-12 rounded-full mx-auto inline-block object-cover flex-shrink-0">
        <span v-if="isUserOnline()" class="w-4 h-4 rounded-full bg-green-400 absolute z-0 ml-8 mt-9 border-2 border-white"></span>
        <div class="flex flex-col ml-2">
            <span class="font-bold text-sm text-black">
                {{ authorName }}
            </span>
            <span class="text-sm text-gray-500">
                {{ formatDate() + " " + getEditedStamp() }}
            </span>
        </div>
    </div>
</template>

<script>
    import { defineComponent } from 'vue'
    import moment from 'moment'

    export default defineComponent({
        props: {
            authorName: {
                type: String,
                required: true
            },
            authorPhoto: {
                type: String,
                required: true
            },
            createdAt: {
                type: String,
                required: true
            },
            updatedAt: {
                type: String,
                required: true
            },
            lastSeen: {
                type: String,
                required: true
            }
        },
        methods: {
            isUserOnline(){
                var now = new Date().getTime()
                var last_seen = new Date(this.lastSeen).getTime()

                return now - last_seen <= (7 * 60) * 1000  ? true : false
            },
            formatDate: function() {
                let current = new Date().getTime()
                let previous = new Date(this.createdAt).getTime()

                moment.locale('pt-br');

                moment(current, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");
                moment(previous, 'YYYY-MM-DDTHH:mm:ss.SSSSZ').format("DD/MM/YYYY - HH:mm");

                var msPerMinute = 60 * 1000
                var msPerHour = msPerMinute * 60
                var msPerDay = msPerHour * 24
                var msPerMonth = msPerDay * 30
                var msPerYear = msPerDay * 365
                var elapsed = current - previous

                switch (true) {
                    case (elapsed < msPerMinute):
                        if(Math.round(elapsed/1000) > 1) return Math.round(elapsed/1000) + ' segundos atrás'
                        return 'Agora há pouco'
                    case (elapsed < msPerHour):
                        if(Math.round(elapsed/msPerMinute) > 1) return Math.round(elapsed/msPerMinute) + ' minutos atrás'
                        return Math.round(elapsed/msPerMinute) + ' minuto atrás'
                    case (elapsed < msPerDay):
                        if(Math.round(elapsed/msPerHour) > 1) return Math.round(elapsed/msPerHour) + ' horas atrás'
                        return Math.round(elapsed/msPerHour) + ' hora atrás'
                    case (elapsed < msPerMonth):
                        if(Math.round(elapsed/msPerDay) > 1) return Math.round(elapsed/msPerDay) + ' dias atrás'
                        return Math.round(elapsed/msPerDay) + ' dia atrás'
                    case (elapsed < msPerYear):
                        if(Math.round(elapsed/msPerMonth) > 1) return Math.round(elapsed/msPerMonth) + ' meses atrás'
                        return Math.round(elapsed/msPerMonth) + ' mês atrás'
                    default:
                        if(Math.round(elapsed/msPerYear) > 1) return Math.round(elapsed/msPerYear) + ' anos atrás'
                        return Math.round(elapsed/msPerYear) + ' ano atrás'
                }
            },
            getEditedStamp: function() {
                if(this.createdAt != this.updatedAt) return '(Editado)'
                return ''
            },
        }
    })
</script>
