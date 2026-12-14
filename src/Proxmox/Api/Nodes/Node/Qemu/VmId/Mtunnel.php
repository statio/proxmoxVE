<?php

namespace Proxmox\Api\Nodes\Node\Qemu\VmId;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Mtunnel
 * @package Proxmox\Api\Nodes\Node\Qemu\VmId
 */
class Mtunnel extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'mtunnel/');
    }

    /**
     * Migration tunnel endpoint - only for internal use by VM migration.
     *
     * HTTP POST `/nodes/{node}/qemu/{vmid}/mtunnel`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/qemu/{vmid}/mtunnel
     * Permissions:
     * You need 'VM.Allocate' permissions on '/vms/{vmid}' and Sys.Incoming on '/'. Further
     * permission checks happen during the actual migration.
     * Check: `["and", ["perm", "/vms/{vmid}", ["VM.Allocate"]], ["perm", "/", ["Sys.Incoming"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `bridges` (string, optional) format `pve-bridge-id-list`; typetext `<string>`
     *   List of network bridges to check availability. Will be checked again for actually
     *   used bridges during migration.
     * - `storages` (string, optional) format `pve-storage-id-list`; typetext `<string>`
     *   List of storages to check permission and availability. Will be checked again for all
     *   actually used storages during migration.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - properties:
     *   - `socket` (string, required)
     *   - `ticket` (string, required)
     *   - `upid` (string, required)
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
