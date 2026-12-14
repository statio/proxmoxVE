<?php

namespace Proxmox\Api\Cluster\Sdn;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Lock
 * @package Proxmox\Api\Cluster\Sdn
 */
class Lock extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'lock/');
    }

    /**
     * Release global lock for SDN configuration
     *
     * HTTP DELETE `/cluster/sdn/lock`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/lock
     * Permissions:
     * Check: `["perm", "/sdn", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `force` (boolean, optional) default `0`; typetext `<boolean>`
     *   if true, allow releasing lock without providing the token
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
     * Acquire global lock for SDN configuration
     *
     * HTTP POST `/cluster/sdn/lock`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/lock
     * Permissions:
     * Check: `["perm", "/sdn", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `allow-pending` (boolean, optional) default `0`; typetext `<boolean>`
     *   if true, allow acquiring lock even though there are pending changes
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
