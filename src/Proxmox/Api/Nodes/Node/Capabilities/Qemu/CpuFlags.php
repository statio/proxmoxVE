<?php

namespace Proxmox\Api\Nodes\Node\Capabilities\Qemu;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class CpuFlags
 * @package Proxmox\Api\Nodes\Node\Capabilities\Qemu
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
     * List of available VM-specific CPU flags. Returns an empty list for 'aarch64' as no VM-specific flags are defined for it yet.
     *
     * HTTP GET `/nodes/{node}/capabilities/qemu/cpu-flags`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/capabilities/qemu/cpu-flags
     * Permissions:
     * User: `all`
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
     *       List of nodes supporting the CPU flag with the selected acceleration type ("accel").
     *       - type: `array`
     *         List of nodes supporting the CPU flag with the selected acceleration type
     *         ("accel").
     *       - items:
     *         - type: `string`
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
