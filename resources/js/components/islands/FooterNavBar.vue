<script setup>
import { computed } from 'vue';
import Menubar from 'openvue/menubar';

const props = defineProps({
    items: { type: Array, default: () => [] },
});

// Move the parent link (e.g. 'Rooms') into the first sub-item
const model = computed(() =>
    props.items.map((item) => {
        if (!item.items?.length) {
            return item;
        }

        const { url, ...parent } = item;

        return {
            ...parent,
            items: [
                { label: `All ${item.label.toLowerCase()}`, url, icon: 'oi oi-list' },
                ...item.items,
            ],
        };
    })
);

const pt = {
    root: {
        class: [
            'relative',
            'lg:justify-center',
            '!bg-transparent !border-0',
            '!text-white',
        ],
    },

    rootList: {
        class: [
            'lg:!bg-transparent',
            'max-lg:!bg-primary-950 max-lg:!border max-lg:!border-primary-800',
            'max-lg:!top-auto max-lg:!bottom-full max-lg:mb-2',
        ],
    },

    item: { class: 'lg:relative' },

    itemContent: ({ context }) => ({
        class: [
            '!text-white hover:!bg-primary-900',
            context.active || context.focused ? '!bg-primary-800' : '!bg-transparent',
        ],
    }),
    itemLink: { class: '!text-white' },
    itemLabel: { class: '!text-white' },
    itemIcon: { class: '!text-primary-300' },
    submenuIcon: { class: '!text-primary-300' },

    submenu: {
        class: [
            'lg:top-auto lg:bottom-full lg:mb-1',
            'lg:!bg-primary-950 lg:!border lg:!border-primary-800',
            'max-lg:!bg-transparent max-lg:!w-full max-lg:!static',
            '!text-white',
        ],
    },

    button: { class: '!text-white hover:!bg-primary-900' },
};
</script>

<template>
    <Menubar :model="model" breakpoint="1024px" class="w-full" :pt="pt" />
</template>
