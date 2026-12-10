<script setup>
import PublicLayout from "../../Layouts/PublicLayout.vue";
defineProps({
    user: Object,
});
defineOptions({ layout: PublicLayout });
</script>

<template>
    <div>
        <h1>Ini halaman user</h1>
        <h2>anda adalah {{ user.name }} ({{ user.Age }})</h2>
    </div>
</template>
