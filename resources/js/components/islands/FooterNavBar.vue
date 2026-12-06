<script setup>
import Menubar from 'openvue/menubar';

defineProps({
    items: { type: Array, default: () => [] },
});

const pt = {
    root: {
        class: [
            'lg:justify-center',
            '!bg-transparent !border-0',
            '!text-white',
        ],
    },
    // Top-level list
    rootList: { class: '!bg-transparent' },

    // Each item row (text + hover background)
    itemContent: {
        class: '!text-white hover:!bg-white/10',
    },
    itemLink: { class: '!text-white' },
    itemLabel: { class: '!text-white' },
    itemIcon: { class: '!text-white/70' },
    submenuIcon: { class: '!text-white/70' },

    // Dropdown submenus
    submenu: {
        class: '!bg-neutral-900 !border !border-white/10 !text-white',
    },

    // Mobile hamburger button
    button: {
        class: '!text-white hover:!bg-white/10',
    },
};
</script>

<template>
    <Menubar :model="items" breakpoint="1024px" class="w-full" :pt="pt" />
</template>
