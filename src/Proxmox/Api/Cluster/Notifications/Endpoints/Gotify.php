<?php

namespace Proxmox\Api\Cluster\Notifications\Endpoints;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Notifications\Endpoints\Gotify\Name;

/**
 * Class Gotify
 * @package Proxmox\Api\Cluster\Notifications\Endpoints
 */
class Gotify extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'gotify/');
    }

    /**
     * Remove gotify endpoint
     *
     * Path `/cluster/notifications/endpoints/gotify/{name}`
     *
     * @param string $name Path parameter `{name}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/gotify/{name}
     * @return Name
     */
    public function name(string $name): Name
    {
        return new Name($this->getPve(), $this->getPathAdditional() . $name . '/');
    }

    /**
     * Returns a list of all gotify endpoints
     *
     * HTTP GET `/cluster/notifications/endpoints/gotify`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/gotify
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
     *     - `comment` (string, optional)
     *       Comment
     *     - `disable` (boolean, optional) default `0`
     *       Disable this target
     *     - `name` (string, required) format `pve-configid`
     *       The name of the endpoint.
     *     - `origin` (string, required) enum `user-created`, `builtin`, `modified-builtin`
     *       Show if this entry was created by a user or was built-in
     *     - `server` (string, required)
     *       Server URL
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Create a new gotify endpoint
     *
     * HTTP POST `/cluster/notifications/endpoints/gotify`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/gotify
     * Permissions:
     * Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `comment` (string, optional) typetext `<string>`
     *   Comment
     * - `disable` (boolean, optional) default `0`; typetext `<boolean>`
     *   Disable this target
     * - `name` (string, required) format `pve-configid`; typetext `<string>`
     *   The name of the endpoint.
     * - `server` (string, required) typetext `<string>`
     *   Server URL
     * - `token` (string, required) typetext `<string>`
     *   Secret token
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
