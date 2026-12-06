<script setup>
import Menubar from 'openvue/menubar';

defineProps({
    items: { type: Array, default: () => [] },
});
</script>

<template>
    <Menubar :model="items">
        <template #start>
            <img src="/assets/images/simple-logo.png" alt="Site logo" width="20" height="20">
        </template>
    </Menubar>
</template>
