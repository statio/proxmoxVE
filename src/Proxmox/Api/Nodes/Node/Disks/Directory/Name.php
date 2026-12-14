<?php

namespace Proxmox\Api\Nodes\Node\Disks\Directory;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Name
 * @package Proxmox\Api\Nodes\Node\Disks\Directory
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
     * Unmounts the storage and removes the mount unit.
     *
     * HTTP DELETE `/nodes/{node}/disks/directory/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/disks/directory/{name}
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
     *   Also wipe disk so it can be repurposed afterwards.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     */
    public function delete(array $params = []): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional(), $params);
    }

}
