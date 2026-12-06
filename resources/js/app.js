// import './bootstrap'
//import 'flowbite'

import { createIsland } from './createIsland';

const islands = import.meta.glob('./components/islands/*.vue');

document.querySelectorAll('[data-island]').forEach(async (el) => {
    const load = islands[`./components/islands/${el.dataset.island}.vue`];
    if (!load) return;

    const { default: component } = await load();
    const props = JSON.parse(el.dataset.props ?? '{}');

    createIsland(component, props).mount(el);
});
