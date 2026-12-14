<?php

namespace Proxmox\Api\Nodes\Node\Disks\Lvm;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Name
 * @package Proxmox\Api\Nodes\Node\Disks\Lvm
 */
class Name extends PVEPathClassBase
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
     * Remove an LVM Volume Group. Refused if a shared storage is configured with a volume group of that name.
     *
     * HTTP DELETE `/nodes/{node}/disks/lvm/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/disks/lvm/{name}
     * Permissions:
     * Requires additionally 'Datastore.Allocate' on /storage when setting 'cleanup-config'
     * Check: `["perm", "/", ["Sys.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `cleanup-config` (boolean, optional) default `0`; typetext `<boolean>`
     *   Marks associated storage(s) as not available on this node anymore or removes them
     *   from the configuration (if configured for this node only).
     * - `cleanup-disks` (boolean, optional) default `0`; typetext `<boolean>`
     *   Also wipe disks so they can be repurposed afterwards.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     */
    public function delete(array $params = []): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional(), $params);
    }

}
