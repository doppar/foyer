<div class="fy-auth__inner">
    #include('foyer.partials.logo')
    <h1>Log in to [[ config('app.name') ]]</h1>
    #if ($status !== '')
        <p class="fy-notice" role="status">[[ $status ]]</p>
    #endif
    <div class="fy-card fy-card--padded">
        <form class="fy-form" ripple:submit="login" novalidate>
            #include('foyer.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'inputmode' => 'email', 'autocomplete' => 'username', 'autofocus' => true, 'error' => $errors['email'][0] ?? null])
            #include('foyer.partials.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'current-password', 'error' => $errors['password'][0] ?? null])
            <label class="fy-checkbox">
                <input type="checkbox" ripple:bind="remember">
                <span>Keep me logged in</span>
            </label>
            <button type="submit" class="fy-button fy-button--primary fy-button--wide" ripple:loading.target>Log in</button>
        </form>
    </div>
    <div class="fy-auth__links">
        <a href="/forgot-password" class="fy-link" ripple:navigate>Forgot password?</a>
        #if (config('foyer.registration'))
            <a href="/register" class="fy-link" ripple:navigate>Create an account</a>
        #endif
    </div>
</div>
