<?php

namespace Proxmox\Api\Cluster\Qemu;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class CpuFlags
 * @package Proxmox\Api\Cluster\Qemu
 */
class CpuFlags extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'cpu-flags/');
    }

    /**
     * List of available CPU flags. Currently only implemented for x86_64, returns an empty list for aarch64.
     *
     * HTTP GET `/cluster/qemu/cpu-flags`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/qemu/cpu-flags
     * Permissions:
     * Check: `["or", ["perm", "/nodes", ["Sys.Audit"]], ["perm", "/mapping/cpu", ["Mapping.Audit", "Mapping.Use", "Mapping.Modify"], "any", 1]]`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `accel` (string, optional) default `"kvm"`; enum `kvm`, `tcg`
     *   Acceleration type to check node compatibility for.
     * - `arch` (string, optional) enum `x86_64`, `aarch64`
     *   Virtual processor architecture. Defaults to the host architecture.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `description` (string, optional)
     *       Description of the CPU flag.
     *     - `name` (string, required)
     *       Name of the CPU flag.
     *     - `supported-on` (array, optional)
     *       List of nodes supporting the flag with the selected acceleration type ("accel").
     *       - type: `array`
     *         List of nodes supporting the flag with the selected acceleration type ("accel").
     *       - items:
     *         - type: `string`
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
