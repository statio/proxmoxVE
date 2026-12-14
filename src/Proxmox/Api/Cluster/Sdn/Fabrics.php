<?php

namespace Proxmox\Api\Cluster\Sdn;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\Fabrics\Fabric;
use Proxmox\Api\Cluster\Sdn\Fabrics\Node;
use Proxmox\Api\Cluster\Sdn\Fabrics\All;

/**
 * Class Fabrics
 * @package Proxmox\Api\Cluster\Sdn
 */
class Fabrics extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'fabrics/');
    }

    /**
     * SDN Fabrics Index
     *
     * Path `/cluster/sdn/fabrics/fabric`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/fabric
     * @return Fabric
     */
    public function fabric(): Fabric
    {
        return new Fabric($this->getPve(), $this->getPathAdditional());
    }

    /**
     * SDN Fabrics Index
     *
     * Path `/cluster/sdn/fabrics/node`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/node
     * @return Node
     */
    public function node(): Node
    {
        return new Node($this->getPve(), $this->getPathAdditional());
    }

    /**
     * SDN Fabrics Index
     *
     * Path `/cluster/sdn/fabrics/all`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics/all
     * @return All
     */
    public function all(): All
    {
        return new All($this->getPve(), $this->getPathAdditional());
    }

    /**
     * SDN Fabrics Index
     *
     * HTTP GET `/cluster/sdn/fabrics`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics
     * Permissions:
     * Check: `["perm", "/sdn/fabrics", ["SDN.Audit"]]`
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
