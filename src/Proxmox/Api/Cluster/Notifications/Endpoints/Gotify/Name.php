<?php

namespace Proxmox\Api\Cluster\Notifications\Endpoints\Gotify;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Name
 * @package Proxmox\Api\Cluster\Notifications\Endpoints\Gotify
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
     * Remove gotify endpoint
     *
     * HTTP DELETE `/cluster/notifications/endpoints/gotify/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/gotify/{name}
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
     * Return a specific gotify endpoint
     *
     * HTTP GET `/cluster/notifications/endpoints/gotify/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/gotify/{name}
     * Permissions:
     * Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `comment` (string, optional)
     *     Comment
     *   - `digest` (string, optional)
     *     Prevent changes if current configuration file has a different digest. This can be
     *     used to prevent concurrent modifications.
     *   - `disable` (boolean, optional) default `0`
     *     Disable this target
     *   - `name` (string, required) format `pve-configid`
     *     The name of the endpoint.
     *   - `server` (string, required)
     *     Server URL
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Update existing gotify endpoint
     *
     * HTTP PUT `/cluster/notifications/endpoints/gotify/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/gotify/{name}
     * Permissions:
     * Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `comment` (string, optional) typetext `<string>`
     *   Comment
     * - `delete` (array, optional) typetext `<array>`
     *   A list of settings you want to delete.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `disable` (boolean, optional) default `0`; typetext `<boolean>`
     *   Disable this target
     * - `server` (string, optional) typetext `<string>`
     *   Server URL
     * - `token` (string, optional) typetext `<string>`
     *   Secret token
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
