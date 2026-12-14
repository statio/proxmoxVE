<?php

namespace Proxmox\Api\Cluster\Sdn\VNets\VNet;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Ips
 * @package Proxmox\Api\Cluster\Sdn\VNets\VNet
 */
class Ips extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'ips/');
    }

    /**
     * Delete IP Mappings in a VNet
     *
     * HTTP DELETE `/cluster/sdn/vnets/{vnet}/ips`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets/{vnet}/ips
     * Permissions:
     * Requires 'SDN.Allocate' on '/sdn/zones/<zone>/<vnet>'
     * User: `all`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `ip` (string, required) format `ip`; typetext `<string>`
     *   The IP address to delete
     * - `mac` (string, optional) format `mac-addr`; typetext `<XX:XX:XX:XX:XX:XX>`
     *   Unicast MAC address.
     * - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
     *   DEPRECATED: value is ignored and parameter will be removed with PVE 10
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function delete(array $params = []): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional(), $params);
    }

    /**
     * Create IP Mapping in a VNet
     *
     * HTTP POST `/cluster/sdn/vnets/{vnet}/ips`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets/{vnet}/ips
     * Permissions:
     * Requires 'SDN.Allocate' on '/sdn/zones/<zone>/<vnet>'
     * User: `all`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `ip` (string, required) format `ip`; typetext `<string>`
     *   The IP address to associate with the given MAC address
     * - `mac` (string, optional) format `mac-addr`; typetext `<XX:XX:XX:XX:XX:XX>`
     *   Unicast MAC address.
     * - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
     *   DEPRECATED: value is ignored and parameter will be removed with PVE 10
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

    /**
     * Update IP Mapping in a VNet
     *
     * HTTP PUT `/cluster/sdn/vnets/{vnet}/ips`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets/{vnet}/ips
     * Permissions:
     * Requires 'SDN.Allocate' on '/sdn/zones/<zone>/<vnet>'
     * User: `all`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `ip` (string, required) format `ip`; typetext `<string>`
     *   The IP address to associate with the given MAC address
     * - `mac` (string, optional) format `mac-addr`; typetext `<XX:XX:XX:XX:XX:XX>`
     *   Unicast MAC address.
     * - `vmid` (integer, optional) format `pve-vmid`; typetext `<integer> (100 - 999999999)`; minimum 100; maximum 999999999
     *   The (unique) ID of the VM.
     * - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
     *   DEPRECATED: value is ignored and parameter will be removed with PVE 10
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
