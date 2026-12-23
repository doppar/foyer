import { Head, router, useForm } from '@inertiajs/react';
import { useState, type FormEvent } from 'react';
import Button from '../../components/button';
import DeviceRow from '../../components/device-row';
import Field from '../../components/field';
import Icon from '../../components/icon';
import Modal from '../../components/modal';
import PageHeader from '../../components/page-header';
import PasswordModal from '../../components/password-modal';
import Section from '../../components/section';
import type { Devices, TwoFactor } from '../../support';

type Setup = { secret: string; qr: string };
type Props = { twoFactor: TwoFactor; setup: Setup | null; recoveryCodes: string[] | null; devices: Devices };

export default function Security({ twoFactor, setup, recoveryCodes, devices }: Props) {
    return (
        <div className="fy-narrow">
            <Head title="Security" />
            <PageHeader title="Security" description="Protect your login." />
            <div className="fy-stack">
                <TwoFactorSection {...twoFactor} />
                <PasswordSection />
                <DevicesSection devices={devices} />
            </div>
            {setup && <SetupModal {...setup} />}
            {recoveryCodes && <RecoveryCodesModal codes={recoveryCodes} />}
        </div>
    );
}

function TwoFactorSection({ enabled, recoveryCodesLeft }: TwoFactor) {
    const [asking, setAsking] = useState<'enable' | 'codes' | 'disable' | null>(null);
    const close = () => setAsking(null);

    return (
        <Section
            title="Two-factor authentication"
            badge={<span className={enabled ? 'fy-badge fy-badge--success' : 'fy-badge'}>{enabled ? 'On' : 'Off'}</span>}
            description="Ask for a code from an authenticator app each time you log in."
        >
            {enabled ? (
                <>
                    <p>
                        {recoveryCodesLeft === 0
                            ? 'You have no recovery codes left. Create new ones now.'
                            : `You have ${recoveryCodesLeft} unused recovery ${recoveryCodesLeft === 1 ? 'code' : 'codes'}.`}
                    </p>
                    <div className="fy-row">
                        <Button onClick={() => setAsking('codes')}>New recovery codes</Button>
                        <Button variant="remove" onClick={() => setAsking('disable')}>
                            Turn off
                        </Button>
                    </div>
                </>
            ) : (
                <Button variant="primary" onClick={() => setAsking('enable')}>
                    <Icon name="shield-check" /> Set up two-factor authentication
                </Button>
            )}

            {asking === 'enable' && (
                <PasswordModal
                    method="post"
                    url="/security/two-factor"
                    icon="shield-check"
                    title="Set up two-factor authentication"
                    description="You need an authenticator app on your phone, such as Google Authenticator, 1Password or Authy."
                    submitLabel="Continue"
                    onClose={close}
                />
            )}
            {asking === 'codes' && (
                <PasswordModal
                    method="post"
                    url="/security/recovery-codes"
                    icon="key"
                    title="New recovery codes"
                    description="This replaces your recovery codes. The old ones stop working."
                    submitLabel="Create codes"
                    onClose={close}
                />
            )}
            {asking === 'disable' && (
                <PasswordModal
                    method="delete"
                    url="/security/two-factor"
                    icon="shield-slash"
                    title="Turn off two-factor authentication"
                    description="Your password alone will be enough to log in."
                    submitLabel="Turn off"
                    destructive
                    onClose={close}
                />
            )}
        </Section>
    );
}

function SetupModal({ secret, qr }: Setup) {
    const form = useForm({ code: '' });

    return (
        <Modal
            icon="shield-check"
            title="Scan the QR code"
            description="Scan this with your authenticator app, then enter the 6-digit code it shows."
            submitLabel="Turn on"
            processing={form.processing}
            onSubmit={() => form.post('/security/two-factor/confirm', { preserveScroll: true, onError: () => form.reset() })}
            onClose={() => router.delete('/security/two-factor/setup', { preserveScroll: true })}
        >
            <div className="fy-qr">
                <img src={qr} alt="QR code for your authenticator app" width={176} height={176} />
                <div>
                    Can’t scan it? Enter this key in the app:
                    <code>{secret}</code>
                </div>
            </div>
            <Field
                label="Code"
                inputMode="numeric"
                autoComplete="one-time-code"
                placeholder="123456"
                value={form.data.code}
                error={form.errors.code}
                onChange={(value) => form.setData('code', value)}
            />
        </Modal>
    );
}

function RecoveryCodesModal({ codes }: { codes: string[] }) {
    return (
        <Modal
            icon="key"
            title="Save your recovery codes"
            description="Each code logs you in once if you lose your phone. Keep them somewhere safe: they are not shown again."
            submitLabel="Copy codes"
            dismissLabel="I saved them"
            onSubmit={() => window.dispatchEvent(new CustomEvent('copy-text', { detail: codes.join('\n') }))}
            onClose={() => router.delete('/security/recovery-codes', { preserveScroll: true })}
        >
            <ul className="fy-codes">
                {codes.map((code) => (
                    <li key={code}>{code}</li>
                ))}
            </ul>
        </Modal>
    );
}

function PasswordSection() {
    const form = useForm({ current_password: '', password: '', password_confirmation: '' });
    const { data, errors, setData } = form;

    const submit = (event: FormEvent) => {
        event.preventDefault();
        form.put('/security/password', { preserveScroll: true, onSuccess: () => form.reset() });
    };

    return (
        <form onSubmit={submit} noValidate>
            <Section title="Password" description="Changing it logs out your other devices.">
                <Field
                    label="Current password"
                    type="password"
                    autoComplete="current-password"
                    value={data.current_password}
                    error={errors.current_password}
                    onChange={(value) => setData('current_password', value)}
                />
                <Field
                    label="New password"
                    type="password"
                    autoComplete="new-password"
                    hint="At least 8 characters."
                    value={data.password}
                    error={errors.password}
                    onChange={(value) => setData('password', value)}
                />
                <Field
                    label="Repeat new password"
                    type="password"
                    autoComplete="new-password"
                    value={data.password_confirmation}
                    error={errors.password_confirmation}
                    onChange={(value) => setData('password_confirmation', value)}
                />
                <Button type="submit" loading={form.processing}>
                    Change password
                </Button>
            </Section>
        </form>
    );
}

function DevicesSection({ devices }: { devices: Devices }) {
    const [asking, setAsking] = useState(false);
    const hidden = devices.total - devices.items.length;

    return (
        <Section title="Devices" description="Lost a device, or logged in somewhere else? Log out everywhere except here.">
            {devices.items.map((device, index) => (
                <DeviceRow key={index} device={device} />
            ))}
            {hidden > 0 && <p className="fy-hint">And {hidden} more.</p>}
            <Button onClick={() => setAsking(true)}>
                <Icon name="sign-out" /> Log out other devices
            </Button>
            {asking && (
                <PasswordModal
                    method="delete"
                    url="/security/sessions"
                    icon="sign-out"
                    title="Log out other devices"
                    description="Every device except this one is logged out, including those with “Keep me logged in”."
                    submitLabel="Log out devices"
                    onClose={() => setAsking(false)}
                />
            )}
        </Section>
    );
}
