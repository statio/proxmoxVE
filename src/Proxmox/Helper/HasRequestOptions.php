<?php

namespace Proxmox\Helper;

trait HasRequestOptions
{
    /** @var array<string, mixed> */
    private array $requestOptions = [];

    /** @return array<string, mixed> */
    public function getRequestOptions(): array
    {
        return $this->requestOptions;
    }

    /**
     * Replace the Guzzle request options used by every subsequent API call.
     * @param array<string, mixed> $requestOptions
     * @throws \InvalidArgumentException For client configuration or API payload options.
     */
    public function setRequestOptions(array $requestOptions): void
    {
        $reserved = array_intersect(array_keys($requestOptions), [
            'handler', 'base_uri', 'auth', 'headers', 'cookies',
            'query', 'json', 'body', 'form_params', 'multipart',
        ]);
        if ($reserved !== []) {
            throw new \InvalidArgumentException('Request options cannot override client or endpoint options: ' . implode(', ', $reserved));
        }

        $this->requestOptions = $requestOptions;
    }

    /**
     * Explicit options override legacy transport defaults; endpoint options
     * retain control of authentication, headers and request parameters.
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     */
    public function buildRequestOptions(array $options): array
    {
        $defaults = ['verify' => false, 'debug' => null];
        if (!array_key_exists('debug', $this->requestOptions) && $this->getDebug()) {
            $defaults['debug'] = fopen('php://stderr', 'w');
        }

        return array_replace($defaults, $this->requestOptions, $options);
    }
}
