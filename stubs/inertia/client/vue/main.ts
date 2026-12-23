import { createInertiaApp, router } from '@inertiajs/vue3';
import type { DefineComponent } from 'vue';
import AccountLayout from './layouts/AccountLayout.vue';
import AuthLayout from './layouts/AuthLayout.vue';
import { listen, pageTitle } from './support';
import './foyer.css';
import './shell.js';

const pages = import.meta.glob<{ default: DefineComponent }>('./pages/**/*.vue');

listen(router);

createInertiaApp({
    title: pageTitle,
    resolve: async (name) => (await pages[`./pages/${name}.vue`]()).default,
    layout: (name) => (name.startsWith('account/') ? AccountLayout : AuthLayout),
    progress: { color: '#0d6efd' },
});
