<?php

namespace Proxmox\Api\Nodes\Node\Sdn;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\Sdn\Fabrics\Fabric;

/**
 * Class Fabrics
 * @package Proxmox\Api\Nodes\Node\Sdn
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
     * Directory index for SDN fabric status.
     *
     * Path `/nodes/{node}/sdn/fabrics/{fabric}`
     *
     * @param string $fabric Path parameter `{fabric}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/fabrics/{fabric}
     * @return Fabric
     */
    public function fabric(string $fabric): Fabric
    {
        return new Fabric($this->getPve(), $this->getPathAdditional() . $fabric . '/');
    }

}
