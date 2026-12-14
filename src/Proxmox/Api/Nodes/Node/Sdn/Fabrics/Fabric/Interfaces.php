<?php

namespace Proxmox\Api\Nodes\Node\Sdn\Fabrics\Fabric;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Interfaces
 * @package Proxmox\Api\Nodes\Node\Sdn\Fabrics\Fabric
 */
class Interfaces extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'interfaces/');
    }

    /**
     * Get all interfaces for a fabric, empty if this node is not part of it.
     *
     * HTTP GET `/nodes/{node}/sdn/fabrics/{fabric}/interfaces`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/fabrics/{fabric}/interfaces
     * Permissions:
     * Check: `["perm", "/sdn/fabrics/{fabric}", ["SDN.Audit"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `listen-port` (number, optional)
     *       The listen port of the interface, omitted if WireGuard does not report the interface
     *       (WireGuard only).
     *     - `name` (string, required)
     *       The name of the network interface.
     *     - `public-key` (string, optional)
     *       The public key of the interface, omitted if WireGuard does not report one (WireGuard
     *       only).
     *     - `state` (string, required)
     *       The current state of the interface.
     *     - `type` (string, optional)
     *       The type of this interface in the fabric (e.g. Point-to-Point, Broadcast, ..).
     *       Omitted for WireGuard if the interface is missing or is not a WireGuard interface.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
