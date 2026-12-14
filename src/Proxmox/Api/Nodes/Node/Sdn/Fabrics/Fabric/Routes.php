<?php

namespace Proxmox\Api\Nodes\Node\Sdn\Fabrics\Fabric;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Routes
 * @package Proxmox\Api\Nodes\Node\Sdn\Fabrics\Fabric
 */
class Routes extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'routes/');
    }

    /**
     * Get all routes for a fabric.
     *
     * HTTP GET `/nodes/{node}/sdn/fabrics/{fabric}/routes`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/fabrics/{fabric}/routes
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
     *     - `route` (string, required)
     *       The CIDR block for this routing table entry.
     *     - `via` (array, required)
     *       A list of nexthops for that route.
     *       - type: `array`
     *         A list of nexthops for that route.
     *       - items:
     *         - type: `string`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
