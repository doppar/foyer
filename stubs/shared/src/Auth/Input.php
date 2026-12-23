<?php

namespace App\Auth;

use Phaseolies\Support\Validation\Sanitizer;

class Input
{
    /**
     * Get the fields that have rules, or refuse the input
     *
     * @param array<string, mixed> $input
     * @param array<string, string> $rules
     * @return array<string, mixed>
     * @throws InvalidInput
     */
    public static function validate(array $input, array $rules): array
    {
        if (is_string($input['email'] ?? null)) {
            $input['email'] = trim($input['email']);
        }

        $sanitizer = new Sanitizer($input, $rules);

        if (!$sanitizer->validate()) {
            throw new InvalidInput($sanitizer->errors()['errors'] ?? []);
        }

        return array_intersect_key($input, $rules);
    }
}
