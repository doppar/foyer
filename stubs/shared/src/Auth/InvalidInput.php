<?php

namespace App\Auth;

use Phaseolies\Http\Exceptions\HttpResponseException;
use Phaseolies\Http\Response;

class InvalidInput extends HttpResponseException
{
    /**
     * Create a new InvalidInput instance
     *
     * @param array<string, string|array<int, string>> $messages
     */
    public function __construct(private readonly array $messages)
    {
        parent::__construct($messages, Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * Get the messages of each field
     *
     * @return array<string, array<int, string>>
     */
    public function messages(): array
    {
        return array_map(static fn (string|array $messages): array => array_values((array) $messages), $this->messages);
    }

    /**
     * Get the response that goes back to the form
     *
     * @return Response|null
     */
    public function getResponse(): ?Response
    {
        return $this->response ??= redirect()->back()->withErrors($this->messages());
    }

    /**
     * Determine if there is a response to send
     *
     * @return bool
     */
    public function hasResponse(): bool
    {
        return true;
    }
}
