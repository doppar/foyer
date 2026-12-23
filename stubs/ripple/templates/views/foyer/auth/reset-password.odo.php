<div class="fy-auth__inner">
    #include('foyer.partials.logo')
    <h1>Choose a new password</h1>
    <p class="fy-auth__intro">For [[ $email ]]. You are logged out on all devices.</p>
    <div class="fy-card fy-card--padded">
        <form class="fy-form" ripple:submit="save" novalidate>
            <input type="email" value="[[ $email ]]" autocomplete="username" readonly hidden>
            #include('foyer.partials.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'new-password', 'autofocus' => true, 'hint' => 'At least 8 characters.', 'error' => $errors['password'][0] ?? $errors['email'][0] ?? null])
            #include('foyer.partials.field', ['name' => 'password_confirmation', 'label' => 'Repeat the password', 'type' => 'password', 'autocomplete' => 'new-password', 'error' => $errors['password_confirmation'][0] ?? null])
            <button type="submit" class="fy-button fy-button--primary fy-button--wide" ripple:loading.target>Save password</button>
        </form>
    </div>
    <div class="fy-auth__links">
        <a href="/forgot-password" class="fy-link" ripple:navigate>Ask for a new link</a>
    </div>
</div>
