import { Head, Link, useForm, usePage } from '@inertiajs/react';
import type { FormEvent } from 'react';
import Button from '../../components/button';
import type { SharedProps } from '../../support';

export default function VerifyEmail({ status }: { status: string | null }) {
    const { auth } = usePage<SharedProps>().props;
    const form = useForm({ email: '' });

    const submit = (event: FormEvent) => {
        event.preventDefault();
        form.post('/verify-email');
    };

    return (
        <>
            <Head title="Confirm your email address" />
            <h1>Confirm your email address</h1>
            <p className="fy-auth__intro">We have sent a link to {auth.user?.email}. Open it to continue.</p>
            {status && (
                <p className="fy-notice" role="status">
                    {status}
                </p>
            )}
            <div className="fy-card fy-card--padded">
                <form className="fy-form" onSubmit={submit}>
                    <Button type="submit" variant="primary" wide loading={form.processing}>
                        Send the link again
                    </Button>
                    {form.errors.email && (
                        <p className="fy-error" role="alert">
                            {form.errors.email}
                        </p>
                    )}
                </form>
            </div>
            <div className="fy-auth__links">
                <Link href="/logout" method="post" as="button" type="button" className="fy-link">
                    Log out
                </Link>
            </div>
        </>
    );
}
