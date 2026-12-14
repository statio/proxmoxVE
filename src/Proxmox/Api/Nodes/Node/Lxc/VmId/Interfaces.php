<?php

namespace Proxmox\Api\Nodes\Node\Lxc\VmId;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Interfaces
 * @package Proxmox\Api\Nodes\Node\Lxc\VmId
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
     * Get IP addresses of the specified container interface.
     *
     * HTTP GET `/nodes/{node}/lxc/{vmid}/interfaces`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/lxc/{vmid}/interfaces
     * Permissions:
     * Check: `["perm", "/vms/{vmid}", ["VM.Audit"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `hardware-address` (string, required)
     *       The MAC address of the interface
     *     - `hwaddr` (string, required)
     *       The MAC address of the interface
     *     - `inet` (string, optional)
     *       The IPv4 address of the interface
     *     - `inet6` (string, optional)
     *       The IPv6 address of the interface
     *     - `ip-addresses` (array, required)
     *       The addresses of the interface
     *       - type: `array`
     *         The addresses of the interface
     *       - items:
     *         - type: `object`
     *         - properties:
     *           - `ip-address` (string, optional)
     *             IP-Address
     *           - `ip-address-type` (string, optional)
     *             IP-Family
     *           - `prefix` (integer, optional)
     *             IP-Prefix
     *     - `name` (string, required)
     *       The name of the interface
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
