<script setup lang="ts">
import FullCalendar from "@fullcalendar/vue3";
import themePlugin from "@fullcalendar/vue3/themes/monarch"; // YOUR THEME
import dayGridPlugin from "@fullcalendar/vue3/daygrid";
import timeGridPlugin from "@fullcalendar/vue3/timegrid";
import interactionPlugin from "@fullcalendar/vue3/interaction";

import '@fullcalendar/vue3/skeleton.css';
import '@fullcalendar/vue3/themes/monarch/theme.css';
import '@fullcalendar/vue3/themes/monarch/palettes/green.css';

const props = defineProps<{
    roomId: string
}>()

const calendarOptions = {
    plugins: [themePlugin, dayGridPlugin, timeGridPlugin, interactionPlugin],
    initialView: 'dayGridMonth',
    headerToolbar: {
        left: 'prev,next',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    slotMinTime: '07:00:00',
    slotMaxTime: '23:00:00',
    events: [
        { title: "event 1", date: "2027-01-01", color: "red"},
        { title: "event 2", date: "2027-01-01",  start: "2027-01-01T11:00:00", end: "2027-01-01T11:30:00" },
        { title: "weekly", daysOfWeek: [5], startTime: "09:00", duration: "01:30" }
    ],
}
</script>

<template>
    <FullCalendar :options="calendarOptions" />
</template>
