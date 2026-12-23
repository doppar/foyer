<div class="fy-auth__inner">
    #include('foyer.partials.logo')
    <h1>Enter your [[ $recovery ? 'recovery code' : 'login code' ]]</h1>
    <div class="fy-card fy-card--padded">
        <form class="fy-form" ripple:submit="login" novalidate>
            #if ($recovery)
                #include('foyer.partials.field', ['name' => 'code', 'label' => 'Recovery code', 'placeholder' => 'abcde-12345', 'autofocus' => true, 'hint' => 'Each recovery code works once.', 'error' => $errors['code'][0] ?? null])
            #else
                #include('foyer.partials.field', ['name' => 'code', 'label' => 'Code', 'inputmode' => 'numeric', 'autocomplete' => 'one-time-code', 'placeholder' => '123456', 'autofocus' => true, 'hint' => 'Open your authenticator app to see the 6-digit code.', 'error' => $errors['code'][0] ?? null])
            #endif
            <button type="submit" class="fy-button fy-button--primary fy-button--wide" ripple:loading.target>Log in</button>
            <button type="button" class="fy-button fy-button--ghost fy-button--wide" ripple:call="switchMethod">[[ $recovery ? 'Use your authenticator app' : 'Use a recovery code' ]]</button>
        </form>
    </div>
    <div class="fy-auth__links">
        <a href="/login" class="fy-link" ripple:navigate>Back to log in</a>
    </div>
</div>
