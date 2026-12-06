<script setup>
import { computed } from 'vue';
import Menubar from 'openvue/menubar';

const props = defineProps({
    items: { type: Array, default: () => [] },
});

// Move the parent 'Rooms' to the top sub-item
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
</script>

<template>
    <Menubar :model="model" breakpoint="1024px" class="w-full" :pt="{ root: { class: 'lg:justify-center' } }">
        <template #start>
            <a href="/">
                <img src="/assets/images/simple-logo.png" alt="Site logo" width="20" height="20">
            </a>
        </template>
    </Menubar>
</template>
