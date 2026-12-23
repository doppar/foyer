<dialog class="fy-modal" data-modal data-ripple-key="[[ $action ]]" aria-labelledby="modal-title" aria-describedby="modal-intro">
    <form class="fy-modal__card" id="modal-form" ripple:submit="[[ $action ]]" novalidate>
        <h2 id="modal-title" class="fy-modal__title">
            <span class="fy-modal__icon">[[! \App\Support\Icon::svg($icon, 20) !]]</span>
            [[ $title ]]
        </h2>
        <p id="modal-intro" class="fy-modal__intro">[[ $description ]]</p>
        #include('foyer.partials.field', ['name' => 'password', 'label' => 'Current password', 'type' => 'password', 'autocomplete' => 'current-password', 'autofocus' => true, 'error' => $error])
    </form>
    <div class="fy-modal__actions">
        <button type="button" class="fy-button fy-button--ghost" ripple:call="close" data-modal-close>Cancel</button>
        <button type="submit" form="modal-form" class="fy-button [[ ($destructive ?? false) ? 'fy-button--danger' : 'fy-button--primary' ]]" ripple:loading.target>[[ $submit ]]</button>
    </div>
</dialog>
