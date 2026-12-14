<?php

namespace Proxmox\Api\Nodes\Node\Qemu\VmId;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class DbusVmstate
 * @package Proxmox\Api\Nodes\Node\Qemu\VmId
 */
class DbusVmstate extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'dbus-vmstate/');
    }

    /**
     * Control the dbus-vmstate helper for a given running VM.
     *
     * HTTP POST `/nodes/{node}/qemu/{vmid}/dbus-vmstate`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/qemu/{vmid}/dbus-vmstate
     * Permissions:
     * Check: `["perm", "/vms/{vmid}", ["VM.Migrate"]]`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `action` (string, required) enum `start`, `stop`
     *   Action to perform on the DBus VMState helper.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
