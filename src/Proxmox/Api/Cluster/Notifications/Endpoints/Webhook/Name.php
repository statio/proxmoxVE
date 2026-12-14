<?php

namespace Proxmox\Api\Cluster\Notifications\Endpoints\Webhook;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Name
 * @package Proxmox\Api\Cluster\Notifications\Endpoints\Webhook
 */
class Name extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional);
    }

    /**
     * Remove webhook endpoint
     *
     * HTTP DELETE `/cluster/notifications/endpoints/webhook/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/webhook/{name}
     * Permissions:
     * Check: `["perm", "/mapping/notifications", ["Mapping.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function delete(): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional());
    }

    /**
     * Return a specific webhook endpoint
     *
     * HTTP GET `/cluster/notifications/endpoints/webhook/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/webhook/{name}
     * Permissions:
     * Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `body` (string, optional)
     *     HTTP body, base64 encoded
     *   - `comment` (string, optional)
     *     Comment
     *   - `digest` (string, optional)
     *     Prevent changes if current configuration file has a different digest. This can be
     *     used to prevent concurrent modifications.
     *   - `disable` (boolean, optional) default `0`
     *     Disable this target
     *   - `header` (array, optional)
     *     HTTP headers to set. These have to be formatted as a property string in the format
     *     name=<name>,value=<base64 of value>
     *     - type: `array`
     *       HTTP headers to set. These have to be formatted as a property string in the
     *       format name=<name>,value=<base64 of value>
     *     - items:
     *       - type: `string`
     *   - `method` (string, required) enum `post`, `put`, `get`
     *     HTTP method
     *   - `name` (string, required) format `pve-configid`
     *     The name of the endpoint.
     *   - `secret` (array, optional)
     *     Secrets to set. These have to be formatted as a property string in the format
     *     name=<name>,value=<base64 of value>
     *     - type: `array`
     *       Secrets to set. These have to be formatted as a property string in the format
     *       name=<name>,value=<base64 of value>
     *     - items:
     *       - type: `string`
     *   - `url` (string, required)
     *     Server URL
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Update existing webhook endpoint
     *
     * HTTP PUT `/cluster/notifications/endpoints/webhook/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/webhook/{name}
     * Permissions:
     * Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `body` (string, optional) typetext `<string>`
     *   HTTP body, base64 encoded
     * - `comment` (string, optional) typetext `<string>`
     *   Comment
     * - `delete` (array, optional) typetext `<array>`
     *   A list of settings you want to delete.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `disable` (boolean, optional) default `0`; typetext `<boolean>`
     *   Disable this target
     * - `header` (array, optional) typetext `<array>`
     *   HTTP headers to set. These have to be formatted as a property string in the format
     *   name=<name>,value=<base64 of value>
     * - `method` (string, optional) enum `post`, `put`, `get`
     *   HTTP method
     * - `secret` (array, optional) typetext `<array>`
     *   Secrets to set. These have to be formatted as a property string in the format
     *   name=<name>,value=<base64 of value>
     * - `url` (string, optional) typetext `<string>`
     *   Server URL
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
