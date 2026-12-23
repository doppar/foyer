<div class="fy-narrow">
    <div class="fy-heading">
        <div>
            <h1>Security</h1>
            <p>Protect your login.</p>
        </div>
    </div>
    <div class="fy-stack">
        <section class="fy-card">
            <div class="fy-card__header">
                <div class="fy-card__title">
                    <h2>Two-factor authentication</h2>
                    <span class="fy-badge [[ $enabled ? 'fy-badge--success' : '' ]]">[[ $enabled ? 'On' : 'Off' ]]</span>
                </div>
                <p>Ask for a code from an authenticator app each time you log in.</p>
            </div>
            #if ($enabled)
                <div class="fy-card__body" data-ripple-key="on">
                    #if ($recoveryCodesLeft === 0)
                        <p>You have no recovery codes left. Create new ones now.</p>
                    #else
                        <p>You have [[ $recoveryCodesLeft ]] unused recovery [[ $recoveryCodesLeft === 1 ? 'code' : 'codes' ]].</p>
                    #endif
                    <div class="fy-row">
                        <button type="button" class="fy-button" ripple:call="open('codes')">New recovery codes</button>
                        <button type="button" class="fy-button fy-button--remove" ripple:call="open('disable')">Turn off</button>
                    </div>
                </div>
            #else
                <div class="fy-card__body" data-ripple-key="off">
                    <button type="button" class="fy-button fy-button--primary" ripple:call="open('enable')">[[! \App\Support\Icon::svg('shield-check') !]] Set up two-factor authentication</button>
                </div>
            #endif
        </section>

        <form class="fy-card" ripple:submit="changePassword" novalidate>
            <div class="fy-card__header">
                <div class="fy-card__title"><h2>Password</h2></div>
                <p>Changing it logs out your other devices.</p>
            </div>
            <div class="fy-card__body">
                #include('foyer.partials.field', ['name' => 'current_password', 'label' => 'Current password', 'type' => 'password', 'autocomplete' => 'current-password', 'error' => $errors['current_password'][0] ?? null])
                #include('foyer.partials.field', ['name' => 'new_password', 'label' => 'New password', 'type' => 'password', 'autocomplete' => 'new-password', 'hint' => 'At least 8 characters.', 'error' => $modal === '' ? ($errors['password'][0] ?? null) : null])
                #include('foyer.partials.field', ['name' => 'new_password_confirmation', 'label' => 'Repeat new password', 'type' => 'password', 'autocomplete' => 'new-password', 'error' => $errors['password_confirmation'][0] ?? null])
                <button type="submit" class="fy-button" ripple:loading.target>Change password</button>
            </div>
        </form>

        <section class="fy-card">
            <div class="fy-card__header">
                <div class="fy-card__title"><h2>Devices</h2></div>
                <p>Lost a device, or logged in somewhere else? Log out everywhere except here.</p>
            </div>
            <div class="fy-card__body">
                #foreach ($devices['items'] as $device)
                    #include('foyer.partials.device', ['device' => $device])
                #endforeach
                #if ($devices['total'] > count($devices['items']))
                    <p class="fy-hint">And [[ $devices['total'] - count($devices['items']) ]] more.</p>
                #endif
                <button type="button" class="fy-button" ripple:call="open('devices')">[[! \App\Support\Icon::svg('sign-out') !]] Log out other devices</button>
            </div>
        </section>
    </div>

    #if ($modal === 'enable')
        #include('foyer.partials.password-modal', ['action' => 'enable', 'icon' => 'shield-check', 'title' => 'Set up two-factor authentication', 'description' => 'You need an authenticator app on your phone, such as Google Authenticator, 1Password or Authy.', 'submit' => 'Continue', 'error' => $errors['password'][0] ?? null])
    #elseif ($modal === 'codes')
        #include('foyer.partials.password-modal', ['action' => 'replaceCodes', 'icon' => 'key', 'title' => 'New recovery codes', 'description' => 'This replaces your recovery codes. The old ones stop working.', 'submit' => 'Create codes', 'error' => $errors['password'][0] ?? null])
    #elseif ($modal === 'disable')
        #include('foyer.partials.password-modal', ['action' => 'disable', 'icon' => 'shield-slash', 'title' => 'Turn off two-factor authentication', 'description' => 'Your password alone will be enough to log in.', 'submit' => 'Turn off', 'destructive' => true, 'error' => $errors['password'][0] ?? null])
    #elseif ($modal === 'devices')
        #include('foyer.partials.password-modal', ['action' => 'logoutOthers', 'icon' => 'sign-out', 'title' => 'Log out other devices', 'description' => 'Every device except this one is logged out, including those with “Keep me logged in”.', 'submit' => 'Log out devices', 'error' => $errors['password'][0] ?? null])
    #elseif ($modal === 'setup')
        <dialog class="fy-modal" data-modal data-ripple-key="setup" aria-labelledby="modal-title" aria-describedby="modal-intro">
            <form class="fy-modal__card" id="modal-form" ripple:submit="confirm" novalidate>
                <h2 id="modal-title" class="fy-modal__title">
                    <span class="fy-modal__icon">[[! \App\Support\Icon::svg('shield-check', 20) !]]</span>
                    Scan the QR code
                </h2>
                <p id="modal-intro" class="fy-modal__intro">Scan this with your authenticator app, then enter the 6-digit code it shows.</p>
                <div class="fy-stack">
                    <div class="fy-qr">
                        <img src="[[ $qr ]]" alt="QR code for your authenticator app" width="176" height="176">
                        <div>
                            Can’t scan it? Enter this key in the app:
                            <code>[[ $secret ]]</code>
                        </div>
                    </div>
                    #include('foyer.partials.field', ['name' => 'code', 'label' => 'Code', 'inputmode' => 'numeric', 'autocomplete' => 'one-time-code', 'placeholder' => '123456', 'autofocus' => true, 'error' => $errors['code'][0] ?? null])
                </div>
            </form>
            <div class="fy-modal__actions">
                <button type="button" class="fy-button fy-button--ghost" ripple:call="close" data-modal-close>Cancel</button>
                <button type="submit" form="modal-form" class="fy-button fy-button--primary" ripple:loading.target>Turn on</button>
            </div>
        </dialog>
    #elseif ($modal === 'saved')
        <dialog class="fy-modal" data-modal data-ripple-key="saved" aria-labelledby="modal-title" aria-describedby="modal-intro">
            <div class="fy-modal__card">
                <h2 id="modal-title" class="fy-modal__title">
                    <span class="fy-modal__icon">[[! \App\Support\Icon::svg('key', 20) !]]</span>
                    Save your recovery codes
                </h2>
                <p id="modal-intro" class="fy-modal__intro">Each code logs you in once if you lose your phone. Keep them somewhere safe: they are not shown again.</p>
                <ul class="fy-codes">
                    #foreach ($recoveryCodes as $recoveryCode)
                        <li>[[ $recoveryCode ]]</li>
                    #endforeach
                </ul>
            </div>
            <div class="fy-modal__actions">
                <button type="button" class="fy-button fy-button--ghost" ripple:call="close" data-modal-close>I saved them</button>
                <button type="button" class="fy-button fy-button--primary" data-copy="[[ implode("\n", $recoveryCodes) ]]">Copy codes</button>
            </div>
        </dialog>
    #endif
</div>
