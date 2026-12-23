<div class="fy-narrow">
    <div class="fy-heading">
        <div>
            <h1>Profile</h1>
            <p>Your name and login address.</p>
        </div>
    </div>
    <form class="fy-card" ripple:submit="save" novalidate>
        <div class="fy-card__header">
            <div class="fy-card__title"><h2>Your details</h2></div>
        </div>
        <div class="fy-card__body">
            #include('foyer.partials.field', ['name' => 'name', 'label' => 'Name', 'autocomplete' => 'name', 'error' => $errors['name'][0] ?? null])
            #include('foyer.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'inputmode' => 'email', 'autocomplete' => 'email', 'hint' => 'You log in with this address.', 'error' => $errors['email'][0] ?? null])
            <div data-shown-on-change="field-email" data-original="[[ $savedEmail ]]" hidden>
                #include('foyer.partials.field', ['name' => 'current_password', 'label' => 'Current password', 'type' => 'password', 'autocomplete' => 'current-password', 'hint' => 'Needed to change your email address.', 'error' => $errors['current_password'][0] ?? null])
            </div>
            <button type="submit" class="fy-button fy-button--primary" ripple:loading.target>Save changes</button>
        </div>
    </form>
</div>
