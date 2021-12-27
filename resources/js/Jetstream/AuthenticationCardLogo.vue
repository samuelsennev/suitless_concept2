<template>
    <Link :href="route('welcome')">
        <img src="../../../public/images/suitless_logo_orange_96x96.png" alt="Suitless logo" class="h-30 w-30">
    </Link>
</template>

<script>
    import { defineComponent } from 'vue'
    import { Link } from '@inertiajs/inertia-vue3';

    export default defineComponent({
        components: {
            Link,
        },
    })
</script>
