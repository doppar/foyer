import type { ComponentProps } from 'react';

type Props = ComponentProps<'button'> & {
    variant?: 'primary' | 'danger' | 'ghost' | 'remove';
    wide?: boolean;
    loading?: boolean;
};

export default function Button({ variant, wide, loading = false, type = 'button', disabled, ...props }: Props) {
    const classes = ['fy-button', variant && `fy-button--${variant}`, wide && 'fy-button--wide'];

    return <button type={type} className={classes.filter(Boolean).join(' ')} disabled={disabled || loading} data-loading={loading || undefined} {...props} />;
}
