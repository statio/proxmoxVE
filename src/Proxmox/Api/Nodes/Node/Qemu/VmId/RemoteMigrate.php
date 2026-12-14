<?php

namespace Proxmox\Api\Nodes\Node\Qemu\VmId;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class RemoteMigrate
 * @package Proxmox\Api\Nodes\Node\Qemu\VmId
 */
class RemoteMigrate extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'remote_migrate/');
    }

    /**
     * Migrate virtual machine to a remote cluster. Creates a new migration task. EXPERIMENTAL feature!
     *
     * HTTP POST `/nodes/{node}/qemu/{vmid}/remote_migrate`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/qemu/{vmid}/remote_migrate
     * Permissions:
     * 'VM.Migrate', 'VM.Audit', and 'VM.Config.Disk' on '/vms/{vmid}'. If using 'delete',
     * additionally 'VM.Allocate' on '/vms/{vmid}'. If 'cicustom' or 'cipassword' is set,
     * additionally 'VM.Config.Cloudinit' on '/vms/{vmid}'.
     * Check: `["perm", "/vms/{vmid}", ["VM.Audit", "VM.Config.Disk", "VM.Migrate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `allow-new-uid` (boolean, optional) default `0`; typetext `<boolean>`
     *   Allow the migration if another guest in the target cluster already has the uid of
     *   this guest. The migrated guest then gets a new uid.
     * - `bwlimit` (integer, optional) default `"migrate limit from datacenter or storage config"`; typetext `<integer> (0 - N)`; minimum 0
     *   Override I/O bandwidth limit (in KiB/s).
     * - `delete` (boolean, optional) default `0`; typetext `<boolean>`
     *   Delete the original VM and related data after successful migration. By default the
     *   original VM is kept on the source cluster in a stopped state.
     * - `online` (boolean, optional) typetext `<boolean>`
     *   Use online/live migration if VM is running. Ignored if VM is stopped.
     * - `target-bridge` (string, required) format `bridge-pair-list`; typetext `<string>`
     *   Mapping from source to target bridges. Providing only a single bridge ID maps all
     *   source bridges to that bridge. Providing the special value '1' will map each source
     *   bridge to itself.
     * - `target-endpoint` (string, required) format `proxmox-remote`; typetext `apitoken=<PVEAPIToken=user@realm!token=SECRET> ,host=<ADDRESS> [,fingerprint=<FINGERPRINT>] [,port=<PORT>]`
     *   Remote target endpoint
     * - `target-storage` (string, required) format `storage-pair-list`; typetext `<string>`
     *   Mapping from source to target storages. Providing only a single storage ID maps all
     *   source storages to that storage. Providing the special value '1' will map each
     *   source storage to itself.
     * - `target-vmid` (integer, optional) format `pve-vmid`; typetext `<integer> (100 - 999999999)`; minimum 100; maximum 999999999
     *   The (unique) ID of the VM.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     * the task ID.
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
