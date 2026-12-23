import type { Device } from '../support';
import Icon from './icon';

export default function DeviceRow({ device }: { device: Device }) {
    return (
        <div className="fy-device">
            <Icon name={device.mobile ? 'device-mobile' : 'desktop'} size={22} />
            <div>
                <p className="fy-device__name">
                    {device.browser} on {device.platform}
                </p>
                <p className="fy-device__meta">
                    {device.ip} · {device.seen}
                </p>
            </div>
            {device.current && <span className="fy-badge fy-badge--success">This device</span>}
        </div>
    );
}
