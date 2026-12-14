<?php

namespace Proxmox\Api\Cluster\Sdn\VNets\VNet\Firewall;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Options
 * @package Proxmox\Api\Cluster\Sdn\VNets\VNet\Firewall
 */
class Options extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'options/');
    }

    /**
     * Get vnet firewall options.
     *
     * HTTP GET `/cluster/sdn/vnets/{vnet}/firewall/options`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets/{vnet}/firewall/options
     * Permissions:
     * Needs SDN.Audit or SDN.Allocate permissions on '/sdn/zones/<zone>/<vnet>'
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `enable` (boolean, optional) default `0`
     *     Enable/disable firewall rules.
     *   - `log_level_forward` (string, optional) enum `emerg`, `alert`, `crit`, `err`, `warning`, `notice`, `info`, `debug`, `nolog`
     *     Log level for forwarded traffic.
     *   - `policy_forward` (string, optional) enum `ACCEPT`, `DROP`
     *     Forward policy.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Set Firewall options.
     *
     * HTTP PUT `/cluster/sdn/vnets/{vnet}/firewall/options`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets/{vnet}/firewall/options
     * Permissions:
     * Needs SDN.Allocate permissions on '/sdn/zones/<zone>/<vnet>'
     * User: `all`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
     *   A list of settings you want to delete.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `enable` (boolean, optional) default `0`; typetext `<boolean>`
     *   Enable/disable firewall rules.
     * - `log_level_forward` (string, optional) enum `emerg`, `alert`, `crit`, `err`, `warning`, `notice`, `info`, `debug`, `nolog`
     *   Log level for forwarded traffic.
     * - `policy_forward` (string, optional) enum `ACCEPT`, `DROP`
     *   Forward policy.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
