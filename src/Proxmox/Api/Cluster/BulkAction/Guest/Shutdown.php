<?php

namespace Proxmox\Api\Cluster\BulkAction\Guest;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Shutdown
 * @package Proxmox\Api\Cluster\BulkAction\Guest
 */
class Shutdown extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'shutdown/');
    }

    /**
     * Bulk shutdown all guests on the cluster.
     *
     * HTTP POST `/cluster/bulk-action/guest/shutdown`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/bulk-action/guest/shutdown
     * Permissions:
     * The 'VM.PowerMgmt' permission is required on '/' or on '/vms/<ID>' for each ID passed
     * via the 'vms' parameter.
     * User: `all`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `force-stop` (boolean, optional) default `1`; typetext `<boolean>`
     *   Makes sure the Guest stops after the timeout.
     * - `max-workers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
     *   Defines the maximum number of tasks running concurrently.
     * - `maxworkers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
     *   Defines the maximum number of tasks running concurrently. Deprecated, use 'max-
     *   workers' instead.
     * - `timeout` (integer, optional) default `180`; typetext `<integer>`
     *   Default shutdown timeout in seconds if none is configured for the guest.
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
