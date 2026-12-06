import { createApp } from 'vue';
import PrimeVue from 'openvue/config';
import Aura from '@openvue/themes/aura';

export function createIsland(component, props = {}) {
    return createApp(component, props).use(PrimeVue, {
        theme: { preset: Aura },
    });
}
