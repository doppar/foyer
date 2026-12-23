import { iconPath } from '../support';

export default function Icon({ name, size = 16 }: { name: string; size?: number }) {
    return (
        <svg width={size} height={size} viewBox="0 0 256 256" aria-hidden="true">
            <path d={iconPath(name)} />
        </svg>
    );
}
