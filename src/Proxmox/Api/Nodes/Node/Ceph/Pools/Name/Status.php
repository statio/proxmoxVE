<?php

namespace Proxmox\Api\Nodes\Node\Ceph\Pools\Name;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Status
 * @package Proxmox\Api\Nodes\Node\Ceph\Pools\Name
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
     * Show the current pool status.
     *
     * HTTP GET `/nodes/{node}/ceph/pool/{name}/status`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/pool/{name}/status
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit", "Datastore.Audit"], "any", 1]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `verbose` (boolean, optional) default `0`; typetext `<boolean>`
     *   If enabled, will display additional data(eg. statistics).
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `application` (string, optional) default `"rbd"`; enum `rbd`, `cephfs`, `rgw`
     *     The application of the pool.
     *   - `application_list` (array, optional)
     *     Names of applications currently associated with the pool.
     *     - type: `array`
     *       Names of applications currently associated with the pool.
     *     - items:
     *       - type: `string`
     *         Application name (e.g. 'rbd', 'cephfs', 'rgw').
     *   - `autoscale_status` (object, optional)
     *     Raw pg_autoscaler status object for this pool; shape varies between Ceph releases.
     *   - `crush_rule` (string, optional)
     *     The rule to use for mapping object placement in the cluster.
     *   - `fast_read` (boolean, required)
     *     Set if the pool uses fast-read for erasure-coded reads.
     *   - `hashpspool` (boolean, required)
     *     Set if the pool hashes pool id into its CRUSH placement-seed.
     *   - `id` (integer, required)
     *     Numeric pool id assigned by Ceph.
     *   - `min_size` (integer, optional) default `2`; minimum 1; maximum 7
     *     Minimum number of replicas per object
     *   - `name` (string, required) pattern `(?^:^[^:/\s]+$)`
     *     The name of the pool. It must be unique.
     *   - `nodeep-scrub` (boolean, required)
     *     Set if deep-scrubbing is disabled for this pool.
     *   - `nodelete` (boolean, required)
     *     Set if pool delete is blocked.
     *   - `nopgchange` (boolean, required)
     *     Set if changing the placement-group count is blocked.
     *   - `noscrub` (boolean, required)
     *     Set if scrubbing is disabled for this pool.
     *   - `nosizechange` (boolean, required)
     *     Set if changing the replication size is blocked.
     *   - `pg_autoscale_mode` (string, optional) default `"warn"`; enum `on`, `off`, `warn`
     *     The automatic PG scaling mode of the pool.
     *   - `pg_num` (integer, optional) default `128`; minimum 1; maximum 32768
     *     Number of placement groups.
     *   - `pg_num_min` (integer, optional) maximum 32768
     *     Minimal number of placement groups.
     *   - `pgp_num` (integer, required)
     *     Placement-group-for-placement count.
     *   - `size` (integer, optional) default `3`; minimum 1; maximum 7
     *     Number of replicas per object
     *   - `statistics` (object, optional)
     *     Optional pool usage and IO statistics (only present when verbose=1 is requested).
     *   - `target_size` (string, optional) pattern `^(\d+(\.\d+)?)([KMGT])?$`
     *     The estimated target size of the pool for the PG autoscaler.
     *   - `target_size_ratio` (number, optional)
     *     The estimated target ratio of the pool for the PG autoscaler.
     *   - `use_gmt_hitset` (boolean, required)
     *     Set if hitsets use GMT timestamps (for cache-tier pools).
     *   - `write_fadvise_dontneed` (boolean, required)
     *     Set if the pool sets the FADV_DONTNEED hint on writes.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
