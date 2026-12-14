<?php

namespace Proxmox\Api\Nodes\Node\Sdn\Fabrics;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\Sdn\Fabrics\Fabric\Routes;
use Proxmox\Api\Nodes\Node\Sdn\Fabrics\Fabric\Neighbors;
use Proxmox\Api\Nodes\Node\Sdn\Fabrics\Fabric\Interfaces;

/**
 * Class Fabric
 * @package Proxmox\Api\Nodes\Node\Sdn\Fabrics
 */
class Fabric extends PVEPathClassBase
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
     * Get all routes for a fabric.
     *
     * Path `/nodes/{node}/sdn/fabrics/{fabric}/routes`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/fabrics/{fabric}/routes
     * @return Routes
     */
    public function routes(): Routes
    {
        return new Routes($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get all neighbors for a fabric, empty if this node is not part of it.
     *
     * Path `/nodes/{node}/sdn/fabrics/{fabric}/neighbors`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/fabrics/{fabric}/neighbors
     * @return Neighbors
     */
    public function neighbors(): Neighbors
    {
        return new Neighbors($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get all interfaces for a fabric, empty if this node is not part of it.
     *
     * Path `/nodes/{node}/sdn/fabrics/{fabric}/interfaces`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/fabrics/{fabric}/interfaces
     * @return Interfaces
     */
    public function interfaces(): Interfaces
    {
        return new Interfaces($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Directory index for SDN fabric status.
     *
     * HTTP GET `/nodes/{node}/sdn/fabrics/{fabric}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/fabrics/{fabric}
     * Permissions:
     * Check: `["perm", "/sdn/fabrics/{fabric}", ["SDN.Audit"]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `subdir` (string, required)
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
