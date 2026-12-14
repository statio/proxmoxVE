<?php
/*
 * @copyright 2021 Daniel Engelschalk <hello@mrkampf.com>
 */

namespace Proxmox\Api\Nodes\Node;

use Proxmox\Api\Nodes\Node\Sdn\Zones;
use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\Sdn\Fabrics;
use Proxmox\Api\Nodes\Node\Sdn\Vnets;

/**
 * Class Sdn
 * @package Proxmox\Api\Nodes\Node
 */
class Sdn extends PVEPathClassBase
{
    /**
     * Apt constructor.
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'sdn/');
    }

    /**
     * Get status for all zones.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/zones
     * @return Zones
     */
    public function zones(): Zones
    {
        return new Zones($this->getPve(), $this->getPathAdditional());
    }

    /**
     * SDN index.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn
     * @param array $params
     * @return array|null
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

    /**
     * Open `/nodes/{node}/sdn/fabrics`.
     *
     * Path `/nodes/{node}/sdn/fabrics`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/fabrics
     * @return Fabrics
     */
    public function fabrics(): Fabrics
    {
        return new Fabrics($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Open `/nodes/{node}/sdn/vnets`.
     *
     * Path `/nodes/{node}/sdn/vnets`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/vnets
     * @return Vnets
     */
    public function vnets(): Vnets
    {
        return new Vnets($this->getPve(), $this->getPathAdditional());
    }

}