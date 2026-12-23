import { Head, useForm, usePage } from '@inertiajs/react';
import type { FormEvent } from 'react';
import Button from '../../components/button';
import Field from '../../components/field';
import PageHeader from '../../components/page-header';
import Section from '../../components/section';
import type { SharedProps } from '../../support';

export default function Profile() {
    const user = usePage<SharedProps>().props.auth.user!;
    const form = useForm({ name: user.name, email: user.email, current_password: '' });
    const { data, errors, setData } = form;

    const submit = (event: FormEvent) => {
        event.preventDefault();
        form.put('/profile', {
            preserveScroll: true,
            onSuccess: (page) => setData({ ...(page.props as unknown as SharedProps).auth.user!, current_password: '' }),
            onError: () => form.reset('current_password'),
        });
    };

    return (
        <div className="fy-narrow">
            <Head title="Profile" />
            <PageHeader title="Profile" description="Your name and login address." />
            <form onSubmit={submit} noValidate>
                <Section title="Your details">
                    <Field label="Name" autoComplete="name" value={data.name} error={errors.name} onChange={(value) => setData('name', value)} />
                    <Field
                        label="Email"
                        type="email"
                        autoComplete="email"
                        hint="You log in with this address."
                        value={data.email}
                        error={errors.email}
                        onChange={(value) => setData('email', value)}
                    />
                    {data.email.trim().toLowerCase() !== user.email && (
                        <Field
                            label="Current password"
                            type="password"
                            autoComplete="current-password"
                            hint="Needed to change your email address."
                            value={data.current_password}
                            error={errors.current_password}
                            onChange={(value) => setData('current_password', value)}
                        />
                    )}
                    <Button type="submit" variant="primary" loading={form.processing}>
                        Save changes
                    </Button>
                </Section>
            </form>
        </div>
    );
}
