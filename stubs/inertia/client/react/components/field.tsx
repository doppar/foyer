import { useId, type ComponentProps } from 'react';

type Props = Omit<ComponentProps<'input'>, 'onChange'> & {
    label: string;
    value: string;
    hint?: string;
    error?: string;
    onChange: (value: string) => void;
};

export default function Field({ label, hint, error, onChange, ...input }: Props) {
    const id = useId();
    const text = error ?? hint;

    return (
        <div className="fy-field">
            <label htmlFor={id}>{label}</label>
            <input
                id={id}
                className="fy-input"
                aria-invalid={error !== undefined}
                aria-describedby={`${id}-text`}
                onChange={(event) => onChange(event.target.value)}
                {...input}
            />
            <p id={`${id}-text`} className={error ? 'fy-error' : 'fy-hint'} hidden={!text}>
                {text}
            </p>
        </div>
    );
}
