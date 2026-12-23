<script setup lang="ts">
import { computed, ref } from 'vue';
import Button from './Button.vue';
import Icon from './Icon.vue';
import PasswordModal from './PasswordModal.vue';
import Section from './Section.vue';

const props = defineProps<{ enabled: boolean; recoveryCodesLeft: number }>();

const asking = ref<'enable' | 'codes' | 'disable' | null>(null);
const close = () => (asking.value = null);

const codesLeft = computed(() =>
    props.recoveryCodesLeft === 0
        ? 'You have no recovery codes left. Create new ones now.'
        : `You have ${props.recoveryCodesLeft} unused recovery ${props.recoveryCodesLeft === 1 ? 'code' : 'codes'}.`,
);
</script>

<template>
    <Section title="Two-factor authentication" description="Ask for a code from an authenticator app each time you log in.">
        <template #badge>
            <span :class="['fy-badge', { 'fy-badge--success': enabled }]">{{ enabled ? 'On' : 'Off' }}</span>
        </template>

        <template v-if="enabled">
            <p>{{ codesLeft }}</p>
            <div class="fy-row">
                <Button @click="asking = 'codes'">New recovery codes</Button>
                <Button variant="remove" @click="asking = 'disable'">Turn off</Button>
            </div>
        </template>
        <Button v-else variant="primary" @click="asking = 'enable'"><Icon name="shield-check" /> Set up two-factor authentication</Button>

        <PasswordModal
            v-if="asking === 'enable'"
            method="post"
            url="/security/two-factor"
            icon="shield-check"
            title="Set up two-factor authentication"
            description="You need an authenticator app on your phone, such as Google Authenticator, 1Password or Authy."
            submit-label="Continue"
            @close="close"
        />
        <PasswordModal
            v-if="asking === 'codes'"
            method="post"
            url="/security/recovery-codes"
            icon="key"
            title="New recovery codes"
            description="This replaces your recovery codes. The old ones stop working."
            submit-label="Create codes"
            @close="close"
        />
        <PasswordModal
            v-if="asking === 'disable'"
            method="delete"
            url="/security/two-factor"
            icon="shield-slash"
            title="Turn off two-factor authentication"
            description="Your password alone will be enough to log in."
            submit-label="Turn off"
            destructive
            @close="close"
        />
    </Section>
</template>
