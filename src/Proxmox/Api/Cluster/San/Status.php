<?php

namespace Proxmox\Api\Cluster\San;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Status
 * @package Proxmox\Api\Cluster\San
 */
class Status extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'status/');
    }

    /**
     * Report the SAN status of the nodes, with their initiator names, and the multipath health of each LUN on each node, with as summary the worst known state among the nodes that should see or report the LUN. Nodes whose state is unknown are not counted.
     *
     * HTTP GET `/cluster/san/status`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/san/status
     * Permissions:
     * Check: `["or", ["perm", "/", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `luns` (array, required)
     *     One entry per LUN or NVMe namespace, identified by its WWID, with its path health on
     *     each node and the overall cluster state.
     *     - type: `array`
     *       One entry per LUN or NVMe namespace, identified by its WWID, with its path
     *       health on each node and the overall cluster state.
     *     - items:
     *       - type: `object`
     *       - properties:
     *         - `explicit` (boolean, required)
     *           An explicit entry exists.
     *         - `multipath-storage` (string, optional)
     *           The storage that requests the map of the LUN.
     *         - `name` (string, optional)
     *           The alias of the explicit entry, or else the name of the map on a node if it differs
     *           from the WWID.
     *         - `native` (boolean, optional)
     *           An NVMe namespace, which uses the native multipath of the kernel.
     *         - `nodes` (object, required)
     *           Path health keyed by node name.
     *         - `size` (integer, optional) minimum 0
     *           The size of the LUN in bytes, as a node reports it.
     *         - `state` (string, required) enum `optimal`, `degraded`, `failed`, `missing`, `unknown`
     *           The worst state of the LUN among its nodes, or 'unknown' if no node's state is
     *           known.
     *         - `used-by-storage` (string, optional)
     *           The storage that uses the LUN: as its base volume or through the volume group on it,
     *           or as an iSCSI or NVMe over Fabrics storage that serves the LUNs of its target or
     *           subsystem as images.
     *         - `wwid` (string, required)
     *           The LUN WWID.
     *   - `nodes` (object, required)
     *     The SAN status of each cluster node, keyed by node name.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
