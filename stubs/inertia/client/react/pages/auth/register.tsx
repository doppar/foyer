import { Head, Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import Button from '../../components/button';
import Field from '../../components/field';

export default function Register() {
    const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });
    const { data, errors, setData } = form;

    const submit = (event: FormEvent) => {
        event.preventDefault();
        form.post('/register');
    };

    return (
        <>
            <Head title="Create an account" />
            <h1>Create an account</h1>
            <div className="fy-card fy-card--padded">
                <form className="fy-form" onSubmit={submit} noValidate>
                    <Field label="Name" autoComplete="name" autoFocus value={data.name} error={errors.name} onChange={(value) => setData('name', value)} />
                    <Field label="Email" type="email" autoComplete="username" value={data.email} error={errors.email} onChange={(value) => setData('email', value)} />
                    <Field
                        label="Password"
                        type="password"
                        autoComplete="new-password"
                        hint="At least 8 characters."
                        value={data.password}
                        error={errors.password}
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
                        Create account
                    </Button>
                </form>
            </div>
            <div className="fy-auth__links">
                <Link href="/login" className="fy-link">
                    Log in instead
                </Link>
            </div>
        </>
    );
}
