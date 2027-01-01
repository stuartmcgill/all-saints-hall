import { createApp } from 'vue';
import Calendar from './Calendar.vue';
import BookingForm from './BookingForm.vue';

// Wait until Twill's own Vue 2 app has rendered the page
window.addEventListener('load', () => {
    const el = document.getElementById('reservation-app')!;
    const props = JSON.parse(el.dataset.props!);
    createApp(props.page === 'create' ? BookingForm : Calendar, props).mount(el);
});
