import type { ReactNode } from 'react';

type Props = { title: string; description?: string; badge?: ReactNode; children: ReactNode };

export default function Section({ title, description, badge, children }: Props) {
    return (
        <section className="fy-card">
            <div className="fy-card__header">
                <div className="fy-card__title">
                    <h2>{title}</h2>
                    {badge}
                </div>
                {description && <p>{description}</p>}
            </div>
            <div className="fy-card__body">{children}</div>
        </section>
    );
}
