<div class="fy-auth__inner">
    #include('foyer.partials.logo')
    <h1>Confirm your email address</h1>
    <p class="fy-auth__intro">We have sent a link to [[ $address ]]. Open it to continue.</p>
    #if ($status !== '')
        <p class="fy-notice" role="status">[[ $status ]]</p>
    #endif
    <div class="fy-card fy-card--padded">
        <form class="fy-form" ripple:submit="send">
            <button type="submit" class="fy-button fy-button--primary fy-button--wide" ripple:loading.target>Send the link again</button>
            #if (isset($errors['email'][0]))
                <p class="fy-error" role="alert">[[ $errors['email'][0] ]]</p>
            #endif
        </form>
    </div>
    <div class="fy-auth__links">
        <form method="POST" action="/logout">
            #csrf
            <button type="submit" class="fy-link">Log out</button>
        </form>
    </div>
</div>
