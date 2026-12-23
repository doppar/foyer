<script lang="ts">
    import Button from './Button.svelte';
    import Icon from './Icon.svelte';
    import PasswordModal from './PasswordModal.svelte';
    import Section from './Section.svelte';

    let { enabled, recoveryCodesLeft }: { enabled: boolean; recoveryCodesLeft: number } = $props();

    let asking = $state<'enable' | 'codes' | 'disable' | null>(null);
    const close = () => (asking = null);
</script>

{#snippet badge()}
    <span class={['fy-badge', enabled && 'fy-badge--success']}>{enabled ? 'On' : 'Off'}</span>
{/snippet}

<Section title="Two-factor authentication" description="Ask for a code from an authenticator app each time you log in." {badge}>
    {#if enabled}
        <p>
            {recoveryCodesLeft === 0
                ? 'You have no recovery codes left. Create new ones now.'
                : `You have ${recoveryCodesLeft} unused recovery ${recoveryCodesLeft === 1 ? 'code' : 'codes'}.`}
        </p>
        <div class="fy-row">
            <Button onclick={() => (asking = 'codes')}>New recovery codes</Button>
            <Button variant="remove" onclick={() => (asking = 'disable')}>Turn off</Button>
        </div>
    {:else}
        <Button variant="primary" onclick={() => (asking = 'enable')}><Icon name="shield-check" /> Set up two-factor authentication</Button>
    {/if}

    {#if asking === 'enable'}
        <PasswordModal
            method="post"
            url="/security/two-factor"
            icon="shield-check"
            title="Set up two-factor authentication"
            description="You need an authenticator app on your phone, such as Google Authenticator, 1Password or Authy."
            submitLabel="Continue"
            onclose={close}
        />
    {:else if asking === 'codes'}
        <PasswordModal
            method="post"
            url="/security/recovery-codes"
            icon="key"
            title="New recovery codes"
            description="This replaces your recovery codes. The old ones stop working."
            submitLabel="Create codes"
            onclose={close}
        />
    {:else if asking === 'disable'}
        <PasswordModal
            method="delete"
            url="/security/two-factor"
            icon="shield-slash"
            title="Turn off two-factor authentication"
            description="Your password alone will be enough to log in."
            submitLabel="Turn off"
            destructive
            onclose={close}
        />
    {/if}
</Section>
