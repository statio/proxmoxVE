<?php

namespace Proxmox\Api\Cluster\Sdn\PrefixLists;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\PrefixLists\Id\Entries;

/**
 * Class Id
 * @package Proxmox\Api\Cluster\Sdn\PrefixLists
 */
class Id extends PVEPathClassBase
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
     * List Prefix List Entries
     *
     * Path `/cluster/sdn/prefix-lists/{id}/entries`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists/{id}/entries
     * @return Entries
     */
    public function entries(): Entries
    {
        return new Entries($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Delete Prefix List
     *
     * HTTP DELETE `/cluster/sdn/prefix-lists/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists/{id}
     * Permissions:
     * Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `lock-token` (string, optional) typetext `<string>`
     *   the token for unlocking the global SDN configuration
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function delete(array $params = []): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional(), $params);
    }

    /**
     * Get Prefix List
     *
     * HTTP GET `/cluster/sdn/prefix-lists/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists/{id}
     * Permissions:
     * Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Audit"]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Update Prefix List
     *
     * HTTP PUT `/cluster/sdn/prefix-lists/{id}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists/{id}
     * Permissions:
     * Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `delete` (array, optional) typetext `<array>`
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `entries` (array, optional) typetext `<array>`
     * - `lock-token` (string, optional) typetext `<string>`
     *   the token for unlocking the global SDN configuration
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
