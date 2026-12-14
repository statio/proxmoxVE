<?php

namespace Proxmox\Api\Cluster\BulkAction\Guest;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Suspend
 * @package Proxmox\Api\Cluster\BulkAction\Guest
 */
class Suspend extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'suspend/');
    }

    /**
     * Bulk suspend all guests on the cluster.
     *
     * HTTP POST `/cluster/bulk-action/guest/suspend`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/bulk-action/guest/suspend
     * Permissions:
     * The 'VM.PowerMgmt' permission is required on '/' or on '/vms/<ID>' for each ID passed
     * via the 'vms' parameter. Additionally, you need 'VM.Config.Disk' on the '/vms/{vmid}'
     * path and 'Datastore.AllocateSpace' for the configured state-storage(s)
     * User: `all`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `max-workers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
     *   Defines the maximum number of tasks running concurrently.
     * - `maxworkers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
     *   Defines the maximum number of tasks running concurrently. Deprecated, use 'max-
     *   workers' instead.
     * - `statestorage` (string, optional) format `pve-storage-id`; typetext `<storage ID>`
     *   The storage for the VM state.
     * - `to-disk` (boolean, optional) default `0`; typetext `<boolean>`
     *   If set, suspends the guests to disk. Will be resumed on next start.
     * - `vms` (array, optional) typetext `<array>`
     *   Only consider guests from this list of VMIDs.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     * UPID of the worker
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
