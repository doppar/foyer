import { Head, Link, useForm, usePage } from '@inertiajs/react';
import type { FormEvent } from 'react';
import Button from '../../components/button';
import Field from '../../components/field';
import type { SharedProps } from '../../support';

export default function Login({ status }: { status: string | null }) {
    const { site } = usePage<SharedProps>().props;
    const form = useForm({ email: '', password: '', remember: false });

    const submit = (event: FormEvent) => {
        event.preventDefault();
        form.post('/login', { onFinish: () => form.reset('password') });
    };

    return (
        <>
            <Head title="Log in" />
            <h1>Log in to {site.name}</h1>
            {status && (
                <p className="fy-notice" role="status">
                    {status}
                </p>
            )}
            <div className="fy-card fy-card--padded">
                <form className="fy-form" onSubmit={submit} noValidate>
                    <Field label="Email" type="email" autoComplete="username" autoFocus value={form.data.email} error={form.errors.email} onChange={(value) => form.setData('email', value)} />
                    <Field
                        label="Password"
                        type="password"
                        autoComplete="current-password"
                        value={form.data.password}
                        error={form.errors.password}
                        onChange={(value) => form.setData('password', value)}
                    />
                    <label className="fy-checkbox">
                        <input type="checkbox" checked={form.data.remember} onChange={(event) => form.setData('remember', event.target.checked)} />
                        <span>Keep me logged in</span>
                    </label>
                    <Button type="submit" variant="primary" wide loading={form.processing}>
                        Log in
                    </Button>
                </form>
            </div>
            <div className="fy-auth__links">
                <Link href="/forgot-password" className="fy-link">
                    Forgot password?
                </Link>
                {site.registration && (
                    <Link href="/register" className="fy-link">
                        Create an account
                    </Link>
                )}
            </div>
        </>
    );
}
