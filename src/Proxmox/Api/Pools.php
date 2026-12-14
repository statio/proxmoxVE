<?php
/*
 * @copyright 2021 Daniel Engelschalk <hello@mrkampf.com>
 */

namespace Proxmox\Api;

use Proxmox\API;
use Proxmox\Api\Pools\PoolId;
use Proxmox\Helper\Interfaces\PVEPathEndpointInterface;
use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;

/**
 * Class Pools
 * @package Proxmox\Api
 */
class Pools extends PVEPathClassBase implements PVEPathEndpointInterface
{

    /**
     * Pools constructor.
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'pools/');
    }

    /**
     * Get pool configuration.
     * @url https://pve.proxmox.com/pve-docs/api-viewer/index.html#/pools/{poolid}
     * @param string $poolId
     * @return PoolId
     */
    public function poolId(string $poolId): PoolId
    {
        return new PoolId($this->getPve(), $this->getPathAdditional() . $poolId . '/');
    }

    /**
     * Pool index.
     * @url https://pve.proxmox.com/pve-docs/api-viewer/index.html#/pools
     * @param array $params
     * @return array|null
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

    /**
     * Create new pool.
     * @url https://pve.proxmox.com/pve-docs/api-viewer/index.html#/pools
     * @param array $params
     * @return array|null
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

    /**
     * Delete pool.
     *
     * HTTP DELETE `/pools`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/pools
     * Permissions:
     * You can only delete empty pools (no members).
     * Check: `["perm", "/pool/{poolid}", ["Pool.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `poolid` (string, required) format `pve-poolid`; typetext `<string>`
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function delete(array $params = []): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional(), $params);
    }

    /**
     * Update pool.
     *
     * HTTP PUT `/pools`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/pools
     * Permissions:
     * You also need the right to modify permissions on any object you add/delete.
     * Check: `["perm", "/pool/{poolid}", ["Pool.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `allow-move` (boolean, optional) default `0`; typetext `<boolean>`
     *   Allow adding a guest even if already in another pool. The guest will be removed from
     *   its current pool and added to this one.
     * - `comment` (string, optional) typetext `<string>`
     * - `delete` (boolean, optional) default `0`; typetext `<boolean>`
     *   Remove the passed VMIDs, storage IDs and/or network resources instead of adding
     *   them.
     * - `network` (string, optional) format `pve-pool-network-list`; typetext `vnet/<zone>/<vnet>[/<tag>|/*]`
     *   List of network resources to add or remove from this pool. 'vnet/<zone>/<vnet>'
     *   allows network devices on the VNet without VLAN tag or trunks, a trailing '/<tag>'
     *   allows that VLAN tag, and '/*' allows the VNet with or without any VLAN tag. This
     *   only controls the network device configuration, a device without VLAN tag can still
     *   carry tagged guest traffic on a VLAN-aware VNet.
     * - `poolid` (string, required) format `pve-poolid`; typetext `<string>`
     * - `storage` (string, optional) format `pve-storage-id-list`; typetext `<string>`
     *   List of storage IDs to add or remove from this pool.
     * - `vms` (string, optional) format `pve-vmid-list`; typetext `<string>`
     *   List of guest VMIDs to add or remove from this pool.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}