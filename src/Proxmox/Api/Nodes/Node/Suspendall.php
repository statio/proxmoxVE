<?php

namespace Proxmox\Api\Nodes\Node;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Suspendall
 * @package Proxmox\Api\Nodes\Node
 */
class Suspendall extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'suspendall/');
    }

    /**
     * Suspend all VMs.
     *
     * HTTP POST `/nodes/{node}/suspendall`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/suspendall
     * Permissions:
     * The 'VM.PowerMgmt' permission is required on '/' or on '/vms/<ID>' for each ID passed
     * via the 'vms' parameter. Additionally, you need 'VM.Config.Disk' on the '/vms/{vmid}'
     * path and 'Datastore.AllocateSpace' for the configured state-storage(s)
     * User: `all`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `max-workers` (integer, optional) typetext `<integer> (1 - 64)`; minimum 1; maximum 64
     *   Maximal number of parallel migration job. If not set, uses'max_workers' from
     *   datacenter.cfg, and if that's not set the available'
     *   .' CPU threads, clamped to a maximum of 8, are used.
     * - `vms` (string, optional) format `pve-vmid-list`; typetext `<string>`
     *   Only consider Guests with these IDs.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
