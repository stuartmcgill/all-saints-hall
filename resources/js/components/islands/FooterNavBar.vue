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
                { label: `All ${item.label.toLowerCase()}`, url },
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

    // Desktop: transparent bar. Mobile: solid panel that opens ABOVE the button.
    rootList: {
        class: [
            'lg:!bg-transparent',
            'max-lg:!bg-neutral-900 max-lg:!border max-lg:!border-white/10',
            'max-lg:!top-auto max-lg:!bottom-full max-lg:mb-2',
        ],
    },

    item: { class: 'lg:relative' },

    // Explicit styling for every state so nothing falls back to the pale default
    itemContent: ({ context }) => ({
        class: [
            '!text-white hover:!bg-white/15',
            context.active || context.focused ? '!bg-white/20' : '!bg-transparent',
        ],
    }),
    itemLink: { class: '!text-white' },
    itemLabel: { class: '!text-white' },
    itemIcon: { class: '!text-white/70' },
    submenuIcon: { class: '!text-white/70' },

    // Desktop dropdown: opens above the parent. On mobile it stays inline inside the panel.
    submenu: {
        class: [
            'lg:top-auto lg:bottom-full lg:mb-1',
            'lg:!bg-neutral-900 lg:!border lg:!border-white/10',
            'max-lg:!bg-transparent',
            '!text-white',
        ],
    },

    button: { class: '!text-white hover:!bg-white/10' },
};
</script>

<template>
    <Menubar :model="model" breakpoint="1024px" class="w-full" :pt="pt" />
</template>
