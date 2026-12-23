#php
    $id = 'field-' . str_replace('_', '-', $name);
    $message = $error ?? null;
    $help = $hint ?? null;
#endphp
<div class="fy-field">
    <label for="[[ $id ]]">[[ $label ]]</label>
    <input
        id="[[ $id ]]"
        type="[[ $type ?? 'text' ]]"
        class="fy-input"
        ripple:bind="[[ $name ]]"
        autocomplete="[[ $autocomplete ?? 'off' ]]"
        inputmode="[[ $inputmode ?? 'text' ]]"
        placeholder="[[ $placeholder ?? '' ]]"
        aria-invalid="[[ $message === null ? 'false' : 'true' ]]"
        aria-describedby="[[ $id ]]-text"
        [[! ($autofocus ?? false) ? 'autofocus' : '' !]]
    >
    <p id="[[ $id ]]-text" class="[[ $message === null ? 'fy-hint' : 'fy-error' ]]" [[! $message === null && $help === null ? 'hidden' : '' !]]>[[ $message ?? $help ?? '' ]]</p>
</div>
