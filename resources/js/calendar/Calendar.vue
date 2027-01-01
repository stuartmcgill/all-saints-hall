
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

const props = defineProps<{
    rooms: { id: number; title: string; calendar_colour: string }[];
    urls: Record<string, string>;
}>();

const query = new URLSearchParams(location.search);
const roomParam = query.get('room');

const roomId = ref<number | null>(
    roomParam === 'all'
        ? null
        : (Number(roomParam) || props.rooms[0]?.id || null)
);

const calendar = ref<InstanceType<typeof FullCalendar> | null>(null);

function selectRoom(id: number | null) {
    roomId.value = id;

    const url = new URL(location.href);

    if (id === null) {
        url.searchParams.set('room', 'all');
    } else {
        url.searchParams.set('room', String(id));
    }

    history.replaceState(null, '', url);
    calendar.value?.getApi().refetchEvents();
}

const options = {
    plugins: [themePlugin, dayGridPlugin, timeGridPlugin, interactionPlugin],
    initialView: 'timeGridWeek',
    headerToolbar: {
        left: 'prev,next',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay',
    },
    slotMinTime: '07:00:00',
    slotMaxTime: '23:00:00',

    events: (info: any, success: any, failure: any) => {
        const q = new URLSearchParams({
            start: info.startStr,
            end: info.endStr,
        });

        if (roomId.value !== null) {
            q.set('room', String(roomId.value));
        }

        fetch(`${props.urls.events}?${q}`, {
            headers: { Accept: 'application/json' },
        })
            .then((r) => (r.ok ? r.json() : Promise.reject(r)))
            .then(success, failure);
    },

    dateClick: (info: any) => {
        // A room must be selected before creating a reservation.
        if (roomId.value === null) {
            return;
        }

        const start = new Date(info.date);

        // Month view clicks have no time, so default to 09:00.
        if (info.allDay) {
            start.setHours(9, 0, 0, 0);
        }

        // Default duration: one hour.
        const end = new Date(start);
        end.setHours(end.getHours() + 1);

        // Format using local calendar time, not UTC.
        const formatDateTime = (date: Date) => {
            const pad = (value: number) => String(value).padStart(2, '0');

            return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:00`;
        };

        const q = new URLSearchParams({
            room_id: String(roomId.value),
            starts_at: formatDateTime(start),
            ends_at: formatDateTime(end),
        });

        location.href = `${props.urls.create}?${q}`;
    },
};
</script>

<template>
    <div role="group" aria-label="Room" class="rooms">
        <button
            v-for="room in rooms"
            :key="room.id"
            type="button"
            :aria-pressed="room.id === roomId"
            :class="{ selected: room.id === roomId }"
            @click="selectRoom(room.id)"
        >
            <span
                class="room-colour"
                :style="{ backgroundColor: room.calendar_colour }"
            />
            <span>{{ room.title }}</span>
            <span v-if="room.id === roomId" class="room-check">✓</span>
        </button>
        <button
            type="button"
            :aria-pressed="roomId === null"
            :class="{ selected: roomId === null }"
            @click="selectRoom(null)"
        >
            <span class="room-colour all-colour" />
            <span>All</span>
            <span v-if="roomId === null" class="room-check">✓</span>
        </button>
    </div>

    <FullCalendar ref="calendar" :options="options" />
</template>

<style scoped>
.rooms {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 20px 0;
}

.rooms button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    border: 2px solid #d1d5db;
    border-radius: 8px;
    background: #fff;
    color: #374151;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
}

.rooms button.selected {
    border-color: #1f2937;
    background: #1f2937;
    color: #fff;
    box-shadow: 0 0 0 2px #1f2937;
}

.room-colour {
    width: 13px;
    height: 13px;
    flex-shrink: 0;
    border-radius: 4px;
    box-shadow: inset 0 0 0 1px rgb(0 0 0 / 15%);
}

.all-colour {
    background: linear-gradient(135deg, #64748b 50%, #cbd5e1 50%);
}

.room-check {
    margin-left: 4px;
    font-size: 20px;
    line-height: 1;
    font-weight: 800;
}

.rooms button:focus-visible {
    outline: 3px solid #64748b;
    outline-offset: 3px;
}
</style>
