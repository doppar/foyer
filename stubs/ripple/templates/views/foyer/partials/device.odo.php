<div class="fy-device">
    [[! \App\Support\Icon::svg($device['mobile'] ? 'device-mobile' : 'desktop', 22) !]]
    <div>
        <p class="fy-device__name">[[ $device['browser'] ]] on [[ $device['platform'] ]]</p>
        <p class="fy-device__meta">[[ $device['ip'] ]] · [[ $device['seen'] ]]</p>
    </div>
    #if ($device['current'])
        <span class="fy-badge fy-badge--success">This device</span>
    #endif
</div>
