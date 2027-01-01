<script setup lang="ts">
import FullCalendar from "@fullcalendar/vue3";
import themePlugin from "@fullcalendar/vue3/themes/monarch"; // YOUR THEME
import dayGridPlugin from "@fullcalendar/vue3/daygrid";
import interactionPlugin from "@fullcalendar/vue3/interaction";

// stylesheets
import '@fullcalendar/vue3/skeleton.css'; // ALWAYS NEED SKELETON
import '@fullcalendar/vue3/themes/monarch/theme.css'; // YOUR THEME
import '@fullcalendar/vue3/themes/monarch/palettes/purple.css'; // YOUR THEME'S PALETTE

const props = defineProps<{
    roomId: string
}>()

const calendarOptions = {
    plugins: [themePlugin, dayGridPlugin, interactionPlugin],
    initialView: "dayGridMonth",
}

</script>

<template>
    <FullCalendar :options="calendarOptions" />
</template>
