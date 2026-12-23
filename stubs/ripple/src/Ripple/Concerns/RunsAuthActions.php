<?php

namespace App\Ripple\Concerns;

use App\Auth\InvalidInput;
use Closure;
use Phaseolies\Http\Exceptions\HttpResponseException;

trait RunsAuthActions
{
    /**
     * Run an action, show its messages at the fields, and get whether it worked
     *
     * @param Closure(): void $action
     * @return bool
     */
    protected function attempt(Closure $action): bool
    {
        $this->resetValidation();

        try {
            $action();

            return true;
        } catch (InvalidInput $exception) {
            foreach ($exception->messages() as $field => $messages) {
                array_walk($messages, fn (string $message) => $this->addError($field, $message));
            }

            return false;
        }
    }

    /**
     * Send the visitor away while the page is being opened
     *
     * @param string $url
     * @return never
     * @throws HttpResponseException
     */
    protected function leave(string $url): never
    {
        $exception = new HttpResponseException();
        $exception->setResponse(redirect($url));

        throw $exception;
    }
}
