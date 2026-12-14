<?php

namespace Proxmox\Api\Cluster\Sdn\PrefixLists\Id\Entries;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class UrlSeq
 * @package Proxmox\Api\Cluster\Sdn\PrefixLists\Id\Entries
 */
class UrlSeq extends PVEPathClassBase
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
     * Delete Prefix List Entry
     *
     * HTTP DELETE `/cluster/sdn/prefix-lists/{id}/entries/{url_seq}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists/{id}/entries/{url_seq}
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
     * Get Prefix List Entry
     *
     * HTTP GET `/cluster/sdn/prefix-lists/{id}/entries/{url_seq}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists/{id}/entries/{url_seq}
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
     * Update Prefix List Entry
     *
     * HTTP PUT `/cluster/sdn/prefix-lists/{id}/entries/{url_seq}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists/{id}/entries/{url_seq}
     * Permissions:
     * Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `action` (string, optional) enum `permit`, `deny`
     * - `delete` (array, optional) typetext `<array>`
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `ge` (integer, optional) typetext `<integer> (0 - 128)`; minimum 0; maximum 128
     * - `le` (integer, optional) typetext `<integer> (0 - 128)`; minimum 0; maximum 128
     * - `lock-token` (string, optional) typetext `<string>`
     *   the token for unlocking the global SDN configuration
     * - `prefix` (string, optional) format `FullRangeCIDR`; typetext `<string>`
     * - `seq` (integer, optional) typetext `<integer> (1 - 4294967295)`; minimum 1; maximum 4294967295
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
