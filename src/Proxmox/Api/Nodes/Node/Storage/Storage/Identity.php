<?php

namespace Proxmox\Api\Nodes\Node\Storage\Storage;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Identity
 * @package Proxmox\Api\Nodes\Node\Storage\Storage
 */
class Identity extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'identity/');
    }

    /**
     * Return identity information for this storage instance.
     *
     * HTTP GET `/nodes/{node}/storage/{storage}/identity`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/storage/{storage}/identity
     * Permissions:
     * Check: `["perm", "/storage/{storage}", ["Datastore.Audit", "Datastore.AllocateSpace"], "any", 1]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `id` (string, required)
     *     Unique identifier for this storage instance. The exact format and semantics depend
     *     on the storage plugin type.
     *   - `type` (string, required) enum `btrfs`, `cephfs`, `cifs`, `dir`, `esxi`, `iscsi`, `iscsidirect`, `lvm`, `lvmthin`, `nfs`, `nvmeof`, `pbs`, `rbd`, `zfs`, `zfspool`
     *     The type of the storage.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
