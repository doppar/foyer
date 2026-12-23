<div>
    <div class="fy-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Your account at a glance.</p>
        </div>
    </div>
    <div class="fy-stats">
        <a href="/security" class="fy-card fy-card--padded" ripple:navigate>
            <p class="fy-stat__label">Logged-in devices</p>
            <p class="fy-stat__value">[[ $devices['total'] ]]</p>
        </a>
        <a href="/security" class="fy-card fy-card--padded" ripple:navigate>
            <p class="fy-stat__label">Two-factor authentication</p>
            <p class="fy-stat__value">[[ $twoFactor ? 'On' : 'Off' ]]</p>
        </a>
        <a href="/security" class="fy-card fy-card--padded" ripple:navigate>
            <p class="fy-stat__label">Unused recovery codes</p>
            <p class="fy-stat__value">[[ $recoveryCodesLeft ]]</p>
        </a>
    </div>
    <section class="fy-card">
        <div class="fy-card__header">
            <div class="fy-card__title"><h2>Where you are logged in</h2></div>
            <p>Do you see a device you do not know? Log it out and change your password.</p>
        </div>
        <div class="fy-card__body">
            #foreach (array_slice($devices['items'], 0, 5) as $device)
                #include('foyer.partials.device', ['device' => $device])
            #endforeach
            <a href="/security" class="fy-button" ripple:navigate>[[! \App\Support\Icon::svg('shield-check') !]] Security settings</a>
        </div>
    </section>
</div>
