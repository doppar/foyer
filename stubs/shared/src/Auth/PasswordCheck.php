<?php

namespace App\Auth;

use App\Models\User;
use Phaseolies\Support\Facades\Hash;

class PasswordCheck
{
    /**
     * Ask for the current password before a sensitive change
     *
     * @param User $user
     * @param mixed $password
     * @param string $field
     * @return string
     * @throws InvalidInput
     */
    public static function confirm(User $user, mixed $password, string $field = 'password'): string
    {
        $password = Input::validate([$field => $password], [$field => 'required|string|max:255'])[$field];

        $throttle = new Throttle('confirm:' . $user->id, $field);
        $throttle->ensureAllowed();

        if (!Hash::check($password, $user->password)) {
            $throttle->fail('The password is not correct.');
        }

        $throttle->clear();

        return $password;
    }
}
