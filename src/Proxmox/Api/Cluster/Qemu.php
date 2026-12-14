<?php

namespace Proxmox\Api\Cluster;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Qemu\CpuFlags;
use Proxmox\Api\Cluster\Qemu\CustomCpuModels;

/**
 * Class Qemu
 * @package Proxmox\Api\Cluster
 */
class Qemu extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'qemu/');
    }

    /**
     * List of available CPU flags. Currently only implemented for x86_64, returns an empty list for aarch64.
     *
     * Path `/cluster/qemu/cpu-flags`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/qemu/cpu-flags
     * @return CpuFlags
     */
    public function cpuFlags(): CpuFlags
    {
        return new CpuFlags($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List all custom CPU model definitions visible to the user.
     *
     * Path `/cluster/qemu/custom-cpu-models`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/qemu/custom-cpu-models
     * @return CustomCpuModels
     */
    public function customCpuModels(): CustomCpuModels
    {
        return new CustomCpuModels($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Cluster-wide QEMU index
     *
     * HTTP GET `/cluster/qemu`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/qemu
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
