<script setup>
import Menubar from 'openvue/menubar';

defineProps({
    items: { type: Array, default: () => [] },
});
</script>

<template>
    <Menubar :model="items" />
</template>
