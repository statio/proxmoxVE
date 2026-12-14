<?php

namespace Proxmox\Api\Nodes\Node\Sdn;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\Sdn\Vnets\Vnet;

/**
 * Class Vnets
 * @package Proxmox\Api\Nodes\Node\Sdn
 */
class Vnets extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'vnets/');
    }

    /**
     * Open `/nodes/{node}/sdn/vnets/{vnet}`.
     *
     * Path `/nodes/{node}/sdn/vnets/{vnet}`
     *
     * @param string $vnet Path parameter `{vnet}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/vnets/{vnet}
     * @return Vnet
     */
    public function vnet(string $vnet): Vnet
    {
        return new Vnet($this->getPve(), $this->getPathAdditional() . $vnet . '/');
    }

}
