import { createInertiaApp, router } from '@inertiajs/react';
import AccountLayout from './layouts/account-layout';
import AuthLayout from './layouts/auth-layout';
import { listen, pageTitle } from './support';
import './foyer.css';
import './shell.js';

const pages = import.meta.glob<{ default: never }>('./pages/**/*.tsx');

listen(router);

createInertiaApp({
    title: pageTitle,
    resolve: async (name) => (await pages[`./pages/${name}.tsx`]()).default,
    layout: (name) => (name.startsWith('account/') ? AccountLayout : AuthLayout),
    progress: { color: '#0d6efd' },
});
