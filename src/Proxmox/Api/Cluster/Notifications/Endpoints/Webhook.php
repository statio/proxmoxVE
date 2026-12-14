<?php

namespace Proxmox\Api\Cluster\Notifications\Endpoints;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Notifications\Endpoints\Webhook\Name;

/**
 * Class Webhook
 * @package Proxmox\Api\Cluster\Notifications\Endpoints
 */
class Webhook extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'webhook/');
    }

    /**
     * Remove webhook endpoint
     *
     * Path `/cluster/notifications/endpoints/webhook/{name}`
     *
     * @param string $name Path parameter `{name}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/webhook/{name}
     * @return Name
     */
    public function name(string $name): Name
    {
        return new Name($this->getPve(), $this->getPathAdditional() . $name . '/');
    }

    /**
     * Returns a list of all webhook endpoints
     *
     * HTTP GET `/cluster/notifications/endpoints/webhook`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/webhook
     * Permissions:
     * Check: `["perm", "/mapping/notifications", ["Mapping.Audit"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `body` (string, optional)
     *       HTTP body, base64 encoded
     *     - `comment` (string, optional)
     *       Comment
     *     - `disable` (boolean, optional) default `0`
     *       Disable this target
     *     - `header` (array, optional)
     *       HTTP headers to set. These have to be formatted as a property string in the format
     *       name=<name>,value=<base64 of value>
     *       - type: `array`
     *         HTTP headers to set. These have to be formatted as a property string in the
     *         format name=<name>,value=<base64 of value>
     *       - items:
     *         - type: `string`
     *     - `method` (string, required) enum `post`, `put`, `get`
     *       HTTP method
     *     - `name` (string, required) format `pve-configid`
     *       The name of the endpoint.
     *     - `origin` (string, required) enum `user-created`, `builtin`, `modified-builtin`
     *       Show if this entry was created by a user or was built-in
     *     - `secret` (array, optional)
     *       Secrets to set. These have to be formatted as a property string in the format
     *       name=<name>,value=<base64 of value>
     *       - type: `array`
     *         Secrets to set. These have to be formatted as a property string in the format
     *         name=<name>,value=<base64 of value>
     *       - items:
     *         - type: `string`
     *     - `url` (string, required)
     *       Server URL
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Create a new webhook endpoint
     *
     * HTTP POST `/cluster/notifications/endpoints/webhook`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/webhook
     * Permissions:
     * Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `body` (string, optional) typetext `<string>`
     *   HTTP body, base64 encoded
     * - `comment` (string, optional) typetext `<string>`
     *   Comment
     * - `disable` (boolean, optional) default `0`; typetext `<boolean>`
     *   Disable this target
     * - `header` (array, optional) typetext `<array>`
     *   HTTP headers to set. These have to be formatted as a property string in the format
     *   name=<name>,value=<base64 of value>
     * - `method` (string, required) enum `post`, `put`, `get`
     *   HTTP method
     * - `name` (string, required) format `pve-configid`; typetext `<string>`
     *   The name of the endpoint.
     * - `secret` (array, optional) typetext `<array>`
     *   Secrets to set. These have to be formatted as a property string in the format
     *   name=<name>,value=<base64 of value>
     * - `url` (string, required) typetext `<string>`
     *   Server URL
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
