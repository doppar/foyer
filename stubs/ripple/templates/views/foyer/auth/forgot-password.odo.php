<div class="fy-auth__inner">
    #include('foyer.partials.logo')
    <h1>Forgot your password?</h1>
    <p class="fy-auth__intro">Enter your email address and we send you a link to choose a new one.</p>
    #if ($status !== '')
        <p class="fy-notice" role="status">[[ $status ]]</p>
    #endif
    <div class="fy-card fy-card--padded">
        <form class="fy-form" ripple:submit="send" novalidate>
            #include('foyer.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'inputmode' => 'email', 'autocomplete' => 'username', 'autofocus' => true, 'error' => $errors['email'][0] ?? null])
            <button type="submit" class="fy-button fy-button--primary fy-button--wide" ripple:loading.target>Send link</button>
        </form>
    </div>
    <div class="fy-auth__links">
        <a href="/login" class="fy-link" ripple:navigate>Back to log in</a>
    </div>
</div>
