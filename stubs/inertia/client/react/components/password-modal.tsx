import { useForm } from '@inertiajs/react';
import Field from './field';
import Modal from './modal';

type Props = {
    method: 'post' | 'delete';
    url: string;
    icon: string;
    title: string;
    description: string;
    submitLabel: string;
    destructive?: boolean;
    onClose: () => void;
};

/** Asks for the current password before a sensitive change. */
export default function PasswordModal({ method, url, onClose, ...modal }: Props) {
    const form = useForm({ password: '' });

    const submit = () =>
        form.submit(method, url, {
            preserveScroll: true,
            onSuccess: onClose,
            onError: () => form.reset(),
        });

    return (
        <Modal {...modal} processing={form.processing} onSubmit={submit} onClose={onClose}>
            <Field
                label="Current password"
                type="password"
                autoComplete="current-password"
                value={form.data.password}
                error={form.errors.password}
                onChange={(value) => form.setData('password', value)}
            />
        </Modal>
    );
}
