import { Head, Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import Button from '../../components/button';
import Field from '../../components/field';

export default function ResetPassword({ token, email }: { token: string; email: string }) {
    const form = useForm({ token, email, password: '', password_confirmation: '' });
    const { data, errors, setData } = form;

    const submit = (event: FormEvent) => {
        event.preventDefault();
        form.post('/reset-password', { onFinish: () => form.reset('password', 'password_confirmation') });
    };

    return (
        <>
            <Head title="Choose a password" />
            <h1>Choose a new password</h1>
            <p className="fy-auth__intro">For {email}. You are logged out on all devices.</p>
            <div className="fy-card fy-card--padded">
                <form className="fy-form" onSubmit={submit} noValidate>
                    {/* Lets password managers save the right account. */}
                    <input type="email" value={email} autoComplete="username" readOnly hidden />
                    <Field
                        label="Password"
                        type="password"
                        autoComplete="new-password"
                        autoFocus
                        hint="At least 8 characters."
                        value={data.password}
                        error={errors.password ?? errors.email}
                        onChange={(value) => setData('password', value)}
                    />
                    <Field
                        label="Repeat the password"
                        type="password"
                        autoComplete="new-password"
                        value={data.password_confirmation}
                        error={errors.password_confirmation}
                        onChange={(value) => setData('password_confirmation', value)}
                    />
                    <Button type="submit" variant="primary" wide loading={form.processing}>
                        Save password
                    </Button>
                </form>
            </div>
            <div className="fy-auth__links">
                <Link href="/forgot-password" className="fy-link">
                    Ask for a new link
                </Link>
            </div>
        </>
    );
}
