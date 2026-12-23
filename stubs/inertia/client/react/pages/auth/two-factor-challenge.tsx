import { Head, Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import Button from '../../components/button';
import Field from '../../components/field';

export default function TwoFactorChallenge() {
    const form = useForm({ code: '', recovery: false });
    const { recovery } = form.data;

    const submit = (event: FormEvent) => {
        event.preventDefault();
        form.post('/login/two-factor', { onError: () => form.reset('code') });
    };

    const switchMethod = () => {
        form.setData({ code: '', recovery: !recovery });
        form.clearErrors();
    };

    return (
        <>
            <Head title="Two-factor authentication" />
            <h1>Enter your {recovery ? 'recovery code' : 'login code'}</h1>
            <div className="fy-card fy-card--padded">
                <form className="fy-form" onSubmit={submit} noValidate>
                    <Field
                        key={String(recovery)}
                        label={recovery ? 'Recovery code' : 'Code'}
                        hint={recovery ? 'Each recovery code works once.' : 'Open your authenticator app to see the 6-digit code.'}
                        inputMode={recovery ? 'text' : 'numeric'}
                        autoComplete={recovery ? 'off' : 'one-time-code'}
                        placeholder={recovery ? 'abcde-12345' : '123456'}
                        autoFocus
                        value={form.data.code}
                        error={form.errors.code}
                        onChange={(value) => form.setData('code', value)}
                    />
                    <Button type="submit" variant="primary" wide loading={form.processing}>
                        Log in
                    </Button>
                    <Button variant="ghost" wide onClick={switchMethod}>
                        {recovery ? 'Use your authenticator app' : 'Use a recovery code'}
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
