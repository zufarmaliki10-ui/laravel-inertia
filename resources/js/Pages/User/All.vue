<script setup>
defineProps({
    user: String,
});
</script>

<template>
    <div>
        <h1>Ini halaman user</h1>
        <h2>anda adalah {{ user }}</h2>
    </div>
</template>
