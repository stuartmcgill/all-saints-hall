<script setup lang="ts">
import { ref } from 'vue';
import FullCalendar from '@fullcalendar/vue3';
import themePlugin from '@fullcalendar/vue3/themes/monarch';
import dayGridPlugin from '@fullcalendar/vue3/daygrid';
import timeGridPlugin from '@fullcalendar/vue3/timegrid';
import interactionPlugin from '@fullcalendar/vue3/interaction';
import '@fullcalendar/vue3/skeleton.css';
import '@fullcalendar/vue3/themes/monarch/theme.css';
import '@fullcalendar/vue3/themes/monarch/palettes/green.css';

const props = defineProps<{ rooms: { id: number; title: string; calendar_colour: string }[]; urls: Record<string, string> }>();

const query = new URLSearchParams(location.search);
const roomId = ref(Number(query.get('room')) || props.rooms[0]?.id);
const calendar = ref();

function selectRoom(id: number) {
    roomId.value = id;
    history.replaceState(null, '', `?room=${id}`);
    calendar.value.getApi().refetchEvents();
}

const options = {
    plugins: [themePlugin, dayGridPlugin, timeGridPlugin, interactionPlugin],
    initialView: 'timeGridWeek',
    headerToolbar: { left: 'prev,next', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
    slotMinTime: '07:00:00',
    slotMaxTime: '23:00:00',
    events: (info: any, success: any, failure: any) => {
        const q = new URLSearchParams({ room: String(roomId.value), start: info.startStr, end: info.endStr });
        fetch(`${props.urls.events}?${q}`, { headers: { Accept: 'application/json' } })
            .then((r) => (r.ok ? r.json() : Promise.reject(r)))
            .then(success, failure);
    },
    dateClick: (info: any) => {
        const q = new URLSearchParams({
            room: String(roomId.value),
            date: info.dateStr.slice(0, 10),
            start: info.dateStr.slice(11, 16) || '09:00', // month view has no time
        });
        location.href = `${props.urls.create}?${q}`;
    },
};
</script>

<template>
    <div role="group" aria-label="Room" class="rooms">
        <button v-for="room in rooms" :key="room.id" type="button"
            :aria-pressed="room.id === roomId" :style="{ backgroundColor: room.calendar_colour, opacity: room.id === roomId ? 1 : 0.55 }" @click="selectRoom(room.id)">{{ room.title }}</button>
    </div>
    <FullCalendar ref="calendar" :options="options" />
</template>

<style scoped>
.rooms { display: flex; flex-wrap: wrap; gap: 8px; margin: 20px 0; }
.rooms button { padding: 8px 16px; color: white; border: 1px solid #ccc; cursor: pointer; }
.rooms button[aria-pressed='true'] { border-color: #262626;  }
</style>
