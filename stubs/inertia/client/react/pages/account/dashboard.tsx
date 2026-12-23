import { Head, Link } from '@inertiajs/react';
import DeviceRow from '../../components/device-row';
import Icon from '../../components/icon';
import PageHeader from '../../components/page-header';
import Section from '../../components/section';
import type { Devices, TwoFactor } from '../../support';

export default function Dashboard({ twoFactor, devices }: { twoFactor: TwoFactor; devices: Devices }) {
    const stats = [
        ['Logged-in devices', devices.total],
        ['Two-factor authentication', twoFactor.enabled ? 'On' : 'Off'],
        ['Unused recovery codes', twoFactor.recoveryCodesLeft],
    ];

    return (
        <>
            <Head title="Dashboard" />
            <PageHeader title="Dashboard" description="Your account at a glance." />
            <div className="fy-stats">
                {stats.map(([label, value]) => (
                    <Link key={label} href="/security" className="fy-card fy-card--padded">
                        <p className="fy-stat__label">{label}</p>
                        <p className="fy-stat__value">{value}</p>
                    </Link>
                ))}
            </div>
            <Section title="Where you are logged in" description="Do you see a device you do not know? Log it out and change your password.">
                {devices.items.slice(0, 5).map((device, index) => (
                    <DeviceRow key={index} device={device} />
                ))}
                <Link href="/security" className="fy-button">
                    <Icon name="shield-check" /> Security settings
                </Link>
            </Section>
        </>
    );
}
