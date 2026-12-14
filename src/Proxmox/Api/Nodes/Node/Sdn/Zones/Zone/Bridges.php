<?php

namespace Proxmox\Api\Nodes\Node\Sdn\Zones\Zone;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Bridges
 * @package Proxmox\Api\Nodes\Node\Sdn\Zones\Zone
 */
class Bridges extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'bridges/');
    }

    /**
     * Get a list of all bridges (vnets) that are part of a zone, as well as the ports that are members of that bridge.
     *
     * HTTP GET `/nodes/{node}/sdn/zones/{zone}/bridges`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/zones/{zone}/bridges
     * Permissions:
     * Check: `["perm", "/sdn/zones/{zone}", ["SDN.Audit"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *     List of bridges contained in the SDN zone.
     *   - properties:
     *     - `name` (string, required)
     *       Name of the bridge.
     *     - `ports` (array, required)
     *       All ports that are members of the bridge
     *       - type: `array`
     *         All ports that are members of the bridge
     *       - items:
     *         - type: `object`
     *         - properties:
     *           - `index` (string, optional)
     *             The index of the guests network device that this interface belongs to.
     *           - `name` (string, required)
     *             The name of the bridge port.
     *           - `primary_vlan` (number, optional)
     *             The primary VLAN configured for the port of this bridge (= PVID). Only for VLAN-
     *             aware bridges.
     *           - `vlans` (array, optional)
     *             A list of VLANs and VLAN ranges that are allowed for this bridge port in addition to
     *             the primary VLAN. Only for VLAN-aware bridges.
     *           - `vmid` (number, optional)
     *             The ID of the guest that this interface belongs to.
     *     - `vlan_filtering` (string, required)
     *       Whether VLAN filtering is enabled for this bridge (= VLAN-aware).
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
