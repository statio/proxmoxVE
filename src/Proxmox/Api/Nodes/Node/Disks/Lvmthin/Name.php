<?php

namespace Proxmox\Api\Nodes\Node\Disks\Lvmthin;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Name
 * @package Proxmox\Api\Nodes\Node\Disks\Lvmthin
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
     * Remove an LVM thin pool.
     *
     * HTTP DELETE `/nodes/{node}/disks/lvmthin/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/disks/lvmthin/{name}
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
     * - `volume-group` (string, required) format `pve-storage-id`; typetext `<storage ID>`
     *   The storage identifier.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     */
    public function delete(array $params = []): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional(), $params);
    }

}
