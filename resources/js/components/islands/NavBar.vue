<script setup>
import Menubar from 'openvue/menubar';

defineProps({
    items: { type: Array, default: () => [] },
});
</script>

<template>
    <Menubar :model="items" breakpoint="1024px" class="w-full"  :pt="{ root: { class: 'lg:justify-center' } }">
        <template #start>
            <a href="/">
                <img src="/assets/images/simple-logo.png" alt="Site logo" width="20" height="20">
            </a>
        </template>
    </Menubar>
</template>
