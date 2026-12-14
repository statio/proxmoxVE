<?php

namespace Proxmox\Api\Nodes\Node\Sdn\Vnets;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\Sdn\Vnets\Vnet\MacVrf;

/**
 * Class Vnet
 * @package Proxmox\Api\Nodes\Node\Sdn\Vnets
 */
class Vnet extends PVEPathClassBase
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
     * Get the MAC VRF for a VNet in an EVPN zone.
     *
     * Path `/nodes/{node}/sdn/vnets/{vnet}/mac-vrf`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/vnets/{vnet}/mac-vrf
     * @return MacVrf
     */
    public function macVrf(): MacVrf
    {
        return new MacVrf($this->getPve(), $this->getPathAdditional());
    }

    /**
     * GET
     *
     * HTTP GET `/nodes/{node}/sdn/vnets/{vnet}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/sdn/vnets/{vnet}
     * Permissions:
     * Require 'SDN.Audit' permissions on '/sdn/zones/<zone>/<vnet>'
     * User: `all`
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
