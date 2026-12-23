import { createInertiaApp, router, type ResolvedComponent } from '@inertiajs/svelte';
import AccountLayout from './layouts/AccountLayout.svelte';
import AuthLayout from './layouts/AuthLayout.svelte';
import { listen } from './support';
import './foyer.css';
import './shell.js';

const pages = import.meta.glob<ResolvedComponent>('./pages/**/*.svelte');

listen(router);

createInertiaApp({
    resolve: (name) => pages[`./pages/${name}.svelte`](),
    layout: (name) => (name.startsWith('account/') ? AccountLayout : AuthLayout),
    progress: { color: '#0d6efd' },
});
