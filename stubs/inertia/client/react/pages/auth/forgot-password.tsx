import { Head, Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import Button from '../../components/button';
import Field from '../../components/field';

export default function ForgotPassword({ status }: { status: string | null }) {
    const form = useForm({ email: '' });

    const submit = (event: FormEvent) => {
        event.preventDefault();
        form.post('/forgot-password', { onSuccess: () => form.reset() });
    };

    return (
        <>
            <Head title="Forgot password" />
            <h1>Forgot your password?</h1>
            <p className="fy-auth__intro">Enter your email address and we send you a link to choose a new one.</p>
            {status && (
                <p className="fy-notice" role="status">
                    {status}
                </p>
            )}
            <div className="fy-card fy-card--padded">
                <form className="fy-form" onSubmit={submit} noValidate>
                    <Field label="Email" type="email" autoComplete="username" autoFocus value={form.data.email} error={form.errors.email} onChange={(value) => form.setData('email', value)} />
                    <Button type="submit" variant="primary" wide loading={form.processing}>
                        Send link
                    </Button>
                </form>
            </div>
            <div className="fy-auth__links">
                <Link href="/login" className="fy-link">
                    Back to log in
                </Link>
            </div>
        </>
    );
}
