<?php

namespace Proxmox\Api\Cluster\Ceph;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class RestartBulk
 * @package Proxmox\Api\Cluster\Ceph
 */
class RestartBulk extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'restart-bulk/');
    }

    /**
     * Cluster-wide rolling restart of all Ceph daemons of the given type. For MON/MGR/MDS each daemon is restarted only after Ceph reports the previous one is back up and the next one is safe to stop. For OSDs the cluster path orchestrates the per-node endpoint at /nodes/{node}/ceph/restart-bulk on each node in turn, inheriting that endpoint's per-OSD 'noout' handling and resume support. The 'noout' flag itself is not exposed by this endpoint as it is OSD-specific (and for OSDs handled by the per-node sub-tasks).
     *
     * HTTP POST `/cluster/ceph/restart-bulk`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ceph/restart-bulk
     * Permissions:
     * Check: `["perm", "/", ["Sys.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `dry-run` (boolean, optional) default `0`; typetext `<boolean>`
     *   Log the plan (which daemons would be restarted, in what order) without actually
     *   doing anything.
     * - `force` (boolean, optional) default `0`; typetext `<boolean>`
     *   Proceed past a HEALTH_WARN with non-benign checks like PG_DEGRADED, SLOW_OPS, or
     *   MON_DOWN. A blocking HEALTH_ERR is fatal regardless of this flag. Checks that ceph
     *   reports as muted, and checks known to be harmless for a rolling restart, never block
     *   and are named in the task log. The cluster-wide OSD map flags are only ever
     *   evaluated for an OSD restart, since they govern nothing a mon, mgr or mds restart
     *   touches. Likewise, a missing active manager (MGR_DOWN) only blocks an OSD restart,
     *   as only the OSD safety check needs a manager. The operator is responsible for
     *   confirming the cluster is stable enough to absorb a rolling restart.
     * - `only-outdated` (boolean, optional) default `0`; typetext `<boolean>`
     *   OSDs only: restart only OSDs whose running version differs from the locally-
     *   installed ceph-osd binary on their host. Forwarded to each per-node sub-task so the
     *   per-host installed version is used (a partial upgrade where one host is on a newer
     *   build is handled correctly).
     * - `service-type` (string, required) enum `mon`, `mgr`, `mds`, `osd`
     *   Ceph daemon type to restart cluster-wide.
     * - `timeout` (integer, optional) default `600`; typetext `<integer> (30 - 1800)`; minimum 30; maximum 1800
     *   Per-daemon timeout (in seconds) for the up-wait phase. Note: for daemons on remote
     *   nodes the same timeout also bounds the remote restart task, so the per-daemon budget
     *   can be up to 2x this value. Default sized for slow MDS journal replay or MON paxos
     *   settle on busy clusters; bump higher if the cluster routinely takes longer to
     *   stabilize after a daemon restart.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
