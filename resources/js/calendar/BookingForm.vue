<script setup lang="ts">
import { computed, reactive, ref, watch } from 'vue';

const props = defineProps<{ rooms: { id: number; title: string }[]; urls: Record<string, string>; csrf: string }>();
const query = new URLSearchParams(location.search);

const plusHour = (t: string) => {
    const h = Number(t.slice(0, 2)) + 1;
    return h > 23 ? '23:59' : `${String(h).padStart(2, '0')}${t.slice(2)}`;
};
const start = query.get('start') || '09:00';

const form = reactive({
    title: '', description: '',
    room_id: Number(query.get('room')) || props.rooms[0]?.id,
    date: query.get('date') || '',
    start, end: plusHour(start),
    repeat: 'no', until: '',
    book_kitchen: false,
});
const errors = ref<string[]>([]);
const saving = ref(false);
const kitchenFree = ref(false);
const isKitchen = computed(() => props.rooms.find((r) => r.id === form.room_id)?.title === 'Kitchen');

watch(() => form.start, (t) => t && (form.end = plusHour(t)));

let latest = 0;
watch(() => [form.date, form.start, form.end, form.repeat, form.until], async () => {
    const mine = ++latest;
    kitchenFree.value = false;
    const q = new URLSearchParams({ date: form.date, start: form.start, end: form.end, repeat: form.repeat, until: form.until });
    const res = await fetch(`${props.urls.kitchen}?${q}`, { headers: { Accept: 'application/json' } });
    const free = res.ok && (await res.json()).available;
    if (mine !== latest) return; // a newer check is running
    kitchenFree.value = free;
    if (!free) form.book_kitchen = false;
}, { immediate: true });

async function save() {
    saving.value = true;
    errors.value = [];
    try {
        const res = await fetch(props.urls.store, {
            method: 'POST',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': props.csrf },
            body: JSON.stringify(form),
        });
        const body = await res.json();
        if (res.ok) return void (location.href = body.redirect);
        errors.value = body.errors ? (Object.values(body.errors).flat() as string[]) : [body.message];
    } catch {
        errors.value = ['The booking could not be saved. Reload the page and try again.'];
    }
    saving.value = false;
}
</script>

<template>
    <form @submit.prevent="save">
        <h2>New reservation</h2>
        <ul v-if="errors.length" role="alert"><li v-for="e in errors" :key="e">{{ e }}</li></ul>
        <label>Title <input v-model="form.title" required maxlength="200"></label>
        <label>Description <textarea v-model="form.description"></textarea></label>
        <label>Room <select v-model="form.room_id">
            <option v-for="r in rooms" :key="r.id" :value="r.id">{{ r.title }}</option>
        </select></label>
        <label>Date <input v-model="form.date" type="date" required></label>
        <label>Start time <input v-model="form.start" type="time" required></label>
        <label>End time <input v-model="form.end" type="time" required></label>
        <label>Repeated <select v-model="form.repeat">
            <option value="no">No</option><option value="daily">Daily</option>
            <option value="weekly">Weekly</option><option value="monthly">Monthly</option>
        </select></label>
        <label v-if="form.repeat !== 'no'">Repeat until <input v-model="form.until" type="date" :min="form.date" required></label>
        <!-- disabled is used because HTML ignores readonly on checkboxes -->
        <label v-if="!isKitchen" class="check">
            <input v-model="form.book_kitchen" type="checkbox" :disabled="!kitchenFree">
            Also book the Kitchen
        </label>
        <p><button :disabled="saving">Save reservation</button> <a :href="`${urls.index}?room=${form.room_id}`">Cancel</a></p>
    </form>
</template>

<style scoped>
form { max-width: 480px; padding: 20px 0; }
label { display: grid; gap: 4px; margin: 12px 0; }
label.check { display: flex; gap: 8px; align-items: center; }
input:not([type='checkbox']), select, textarea { padding: 8px; border: 1px solid #ccc; font: inherit; }
button { padding: 8px 16px; background: #262626; color: #fff; border: 0; cursor: pointer; }
</style>
