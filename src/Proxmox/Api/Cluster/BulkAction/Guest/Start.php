<?php

namespace Proxmox\Api\Cluster\BulkAction\Guest;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Start
 * @package Proxmox\Api\Cluster\BulkAction\Guest
 */
class Start extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'start/');
    }

    /**
     * Bulk start or resume all guests on the cluster.
     *
     * HTTP POST `/cluster/bulk-action/guest/start`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/bulk-action/guest/start
     * Permissions:
     * The 'VM.PowerMgmt' permission is required on '/' or on '/vms/<ID>' for each ID passed
     * via the 'vms' parameter.
     * User: `all`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `max-workers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
     *   Defines the maximum number of tasks running concurrently.
     * - `maxworkers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
     *   Defines the maximum number of tasks running concurrently. Deprecated, use 'max-
     *   workers' instead.
     * - `timeout` (integer, optional) typetext `<integer>`
     *   Default start timeout in seconds. Only valid for VMs. (default depends on the guest
     *   configuration).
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
