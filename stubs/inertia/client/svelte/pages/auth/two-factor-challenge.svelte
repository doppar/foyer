<script lang="ts">
    import { Link, useForm } from '@inertiajs/svelte';
    import Button from '../../components/Button.svelte';
    import Field from '../../components/Field.svelte';
    import Title from '../../components/Title.svelte';

    const form = useForm({ code: '', recovery: false });

    function submit(event: SubmitEvent) {
        event.preventDefault();
        form.post('/login/two-factor', {
            onError: () => {
                form.reset('code');
            },
        });
    }

    function switchMethod() {
        form.code = '';
        form.recovery = !form.recovery;
        form.clearErrors();
    }
</script>

<Title title="Two-factor authentication" />
<h1>Enter your {form.recovery ? 'recovery code' : 'login code'}</h1>
<div class="fy-card fy-card--padded">
    <form class="fy-form" novalidate onsubmit={submit}>
        {#key form.recovery}
            <Field
                label={form.recovery ? 'Recovery code' : 'Code'}
                hint={form.recovery ? 'Each recovery code works once.' : 'Open your authenticator app to see the 6-digit code.'}
                inputmode={form.recovery ? 'text' : 'numeric'}
                autocomplete={form.recovery ? 'off' : 'one-time-code'}
                placeholder={form.recovery ? 'abcde-12345' : '123456'}
                autofocus
                bind:value={form.code}
                error={form.errors.code}
            />
        {/key}
        <Button type="submit" variant="primary" wide loading={form.processing}>Log in</Button>
        <Button variant="ghost" wide onclick={switchMethod}>{form.recovery ? 'Use your authenticator app' : 'Use a recovery code'}</Button>
    </form>
</div>
<div class="fy-auth__links">
    <Link href="/login" class="fy-link">Back to log in</Link>
</div>
