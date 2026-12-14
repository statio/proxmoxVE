<?php

namespace Proxmox\Api\Nodes\Node\Capabilities\Qemu;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Migration
 * @package Proxmox\Api\Nodes\Node\Capabilities\Qemu
 */
class Migration extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'migration/');
    }

    /**
     * Get node-specific QEMU migration capabilities of the node. Requires the 'Sys.Audit' permission on '/nodes/<node>'.
     *
     * HTTP GET `/nodes/{node}/capabilities/qemu/migration`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/capabilities/qemu/migration
     * Permissions:
     * Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `has-dbus-vmstate` (boolean, required)
     *     Whether the host supports live-migrating additional VM state via the dbus-vmstate
     *     helper.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
