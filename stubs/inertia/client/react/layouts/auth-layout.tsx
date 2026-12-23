import { usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import type { SharedProps } from '../support';

export default function AuthLayout({ children }: { children: ReactNode }) {
    const { site } = usePage<SharedProps>().props;

    return (
        <main className="fy-auth">
            <div className="fy-auth__inner">
                <a href="/" className="fy-auth__logo" aria-label={site.name}>
                    <span className="fy-logo" aria-hidden="true">
                        {site.name.charAt(0).toUpperCase()}
                    </span>
                </a>
                {children}
            </div>
        </main>
    );
}
