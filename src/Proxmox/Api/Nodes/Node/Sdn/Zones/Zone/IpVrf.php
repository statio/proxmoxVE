<?php

namespace Proxmox\Api\Nodes\Node\Sdn\Zones\Zone;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class IpVrf
 * @package Proxmox\Api\Nodes\Node\Sdn\Zones\Zone
 */
class IpVrf extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'ip-vrf/');
    }

    /**
     * Get the IP VRF of an EVPN zone.
     *
     * HTTP GET `/nodes/{node}/sdn/zones/{zone}/ip-vrf`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/zones/{zone}/ip-vrf
     * Permissions:
     * Check: `["perm", "/sdn/zones/{zone}", ["SDN.Audit"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * All entries in the VRF table of zone {zone} of the node.This does not include
     * /32 routes for guests on this host,since they are handled via the respective
     * vnet bridge directly.
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `ip` (string, required) format `CIDR`
     *       The CIDR of the route table entry.
     *     - `metric` (integer, required)
     *       This route's metric.
     *     - `nexthops` (array, required)
     *       A list of nexthops for the route table entry.
     *       - type: `array`
     *         A list of nexthops for the route table entry.
     *       - items:
     *         - type: `string`
     *     - `protocol` (string, required)
     *       The protocol where this route was learned from (e.g. BGP).
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
