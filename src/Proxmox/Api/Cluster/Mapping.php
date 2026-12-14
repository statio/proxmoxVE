<?php

namespace Proxmox\Api\Cluster;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Mapping\Dir;
use Proxmox\Api\Cluster\Mapping\Pci;
use Proxmox\Api\Cluster\Mapping\Usb;

/**
 * Class Mapping
 * @package Proxmox\Api\Cluster
 */
class Mapping extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'mapping/');
    }

    /**
     * List directory mapping
     *
     * Path `/cluster/mapping/dir`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/dir
     * @return Dir
     */
    public function dir(): Dir
    {
        return new Dir($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List PCI Hardware Mapping
     *
     * Path `/cluster/mapping/pci`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/pci
     * @return Pci
     */
    public function pci(): Pci
    {
        return new Pci($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List USB Hardware Mappings
     *
     * Path `/cluster/mapping/usb`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping/usb
     * @return Usb
     */
    public function usb(): Usb
    {
        return new Usb($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List resource types.
     *
     * HTTP GET `/cluster/mapping`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/mapping
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
