import { useId, useLayoutEffect, useRef, type FormEvent, type ReactNode } from 'react';
import Button from './button';
import Icon from './icon';

type Props = {
    icon: string;
    title: string;
    description: string;
    submitLabel: string;
    dismissLabel?: string;
    destructive?: boolean;
    processing?: boolean;
    onSubmit: () => void;
    onClose: () => void;
    children: ReactNode;
};

/** A window over the page, open for as long as it is rendered. */
export default function Modal({ icon, title, description, submitLabel, dismissLabel = 'Cancel', destructive, processing, onSubmit, onClose, children }: Props) {
    const dialog = useRef<HTMLDialogElement>(null);
    const id = useId();

    useLayoutEffect(() => {
        const element = dialog.current;
        element?.showModal();

        return () => element?.close();
    }, []);

    const submit = (event: FormEvent) => {
        event.preventDefault();
        onSubmit();
    };

    return (
        <dialog
            ref={dialog}
            className="fy-modal"
            aria-labelledby={`${id}-title`}
            aria-describedby={`${id}-intro`}
            onCancel={(event) => {
                event.preventDefault();
                if (!processing) onClose();
            }}
        >
            <form id={id} className="fy-modal__card" onSubmit={submit} noValidate>
                <h2 id={`${id}-title`} className="fy-modal__title">
                    <span className="fy-modal__icon">
                        <Icon name={icon} size={20} />
                    </span>
                    {title}
                </h2>
                <p id={`${id}-intro`} className="fy-modal__intro">
                    {description}
                </p>
                <div className="fy-stack">{children}</div>
            </form>
            <div className="fy-modal__actions">
                <Button variant="ghost" onClick={onClose} disabled={processing}>
                    {dismissLabel}
                </Button>
                <Button type="submit" form={id} variant={destructive ? 'danger' : 'primary'} loading={processing}>
                    {submitLabel}
                </Button>
            </div>
        </dialog>
    );
}
