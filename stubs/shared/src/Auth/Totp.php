<?php

namespace App\Auth;

use OTPHP\TOTP as Generator;
use ParagonIE\ConstantTime\Base32;
use Phaseolies\Support\Facades\Auth;

class Totp
{
    private const PERIOD = 30;

    /**
     * Create a secret for an authenticator app
     *
     * @return string
     */
    public static function secret(): string
    {
        return Base32::encodeUpper(random_bytes(20));
    }

    /**
     * Get the time step a code belongs to, or null when it is wrong
     *
     * @param string $secret
     * @param string $code
     * @param int|null $time
     * @return int|null
     */
    public static function step(string $secret, string $code, ?int $time = null): ?int
    {
        $code = (string) preg_replace('/\s+/', '', $code);
        $now = intdiv($time ?? time(), self::PERIOD);

        foreach ([$now, $now - 1, $now + 1] as $step) {
            if (hash_equals(self::at($secret, $step), $code)) {
                return $step;
            }
        }

        return null;
    }

    /**
     * Get the code of a time step
     *
     * @param string $secret
     * @param int $step
     * @return string
     */
    public static function at(string $secret, int $step): string
    {
        return Generator::createFromSecret($secret)->at($step * self::PERIOD);
    }

    /**
     * Get the QR code for an authenticator app as an image address
     *
     * @param string $secret
     * @param string $email
     * @return string
     */
    public static function qrCode(string $secret, string $email): string
    {
        $totp = Generator::createFromSecret($secret);

        $totp->setLabel(str_replace(':', '', $email));
        $totp->setIssuer(str_replace(':', '', (string) config('app.name')));

        $image = Auth::generateTwoFactorQrCode($totp->getProvisioningUri());

        return str_starts_with($image, 'data:') ? $image : 'data:image/svg+xml;base64,' . base64_encode($image);
    }
}
