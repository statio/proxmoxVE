<?php

namespace Proxmox\Api\Nodes\Node\Sdn\Vnets\Vnet;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class MacVrf
 * @package Proxmox\Api\Nodes\Node\Sdn\Vnets\Vnet
 */
class MacVrf extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'mac-vrf/');
    }

    /**
     * Get the MAC VRF for a VNet in an EVPN zone.
     *
     * HTTP GET `/nodes/{node}/sdn/vnets/{vnet}/mac-vrf`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/vnets/{vnet}/mac-vrf
     * Permissions:
     * Require 'SDN.Audit' permissions on '/sdn/zones/<zone>/<vnet>'
     * User: `all`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * All routes from the MAC VRF that this node self-originates or has learned via
     * BGP.
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `ip` (string, required) format `ip`
     *       The IP address of the MAC VRF entry.
     *     - `mac` (string, required) format `mac-addr`
     *       The MAC address of the MAC VRF entry.
     *     - `nexthop` (string, required) format `ip`
     *       The IP address of the nexthop.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
