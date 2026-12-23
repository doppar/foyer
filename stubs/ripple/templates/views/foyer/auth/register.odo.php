<div class="fy-auth__inner">
    #include('foyer.partials.logo')
    <h1>Create an account</h1>
    <div class="fy-card fy-card--padded">
        <form class="fy-form" ripple:submit="register" novalidate>
            #include('foyer.partials.field', ['name' => 'name', 'label' => 'Name', 'autocomplete' => 'name', 'autofocus' => true, 'error' => $errors['name'][0] ?? null])
            #include('foyer.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'inputmode' => 'email', 'autocomplete' => 'username', 'error' => $errors['email'][0] ?? null])
            #include('foyer.partials.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'autocomplete' => 'new-password', 'hint' => 'At least 8 characters.', 'error' => $errors['password'][0] ?? null])
            #include('foyer.partials.field', ['name' => 'password_confirmation', 'label' => 'Repeat the password', 'type' => 'password', 'autocomplete' => 'new-password', 'error' => $errors['password_confirmation'][0] ?? null])
            <button type="submit" class="fy-button fy-button--primary fy-button--wide" ripple:loading.target>Create account</button>
        </form>
    </div>
    <div class="fy-auth__links">
        <a href="/login" class="fy-link" ripple:navigate>Log in instead</a>
    </div>
</div>
