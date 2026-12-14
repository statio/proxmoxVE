<?php

namespace Proxmox\Api\Nodes\Node\Ceph;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class RestartBulk
 * @package Proxmox\Api\Nodes\Node\Ceph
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
     * Rolling restart of all Ceph OSDs on this node. Each OSD is restarted only after Ceph reports the previous one is back up and the next one is safe to stop. For non-OSD Ceph daemons, use the cluster-wide endpoint at /cluster/ceph/restart-bulk. The 'noout' flag is applied only to the OSDs targeted by this run, so unrelated OSDs on other nodes that fail during the restart window still get out-marked normally. Aborting the resulting task (for example via 'pvesh task stop') triggers a SIGTERM handler that unsets the per-OSD 'noout' if this endpoint set it. Per-daemon progress is checkpointed in Ceph's config-key store ('pve/ceph-bulk-restart/node/<node>'), so an aborted run can be resumed by re-issuing this endpoint with 'resume=1'.
     *
     * HTTP POST `/nodes/{node}/ceph/restart-bulk`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/restart-bulk
     * Permissions:
     * Check: `["perm", "/", ["Sys.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `dry-run` (boolean, optional) default `0`; typetext `<boolean>`
     *   Log the plan (which OSDs would be restarted, in what order) without actually doing
     *   anything.
     * - `force` (boolean, optional) default `0`; typetext `<boolean>`
     *   Proceed past a HEALTH_WARN with non-benign checks like PG_DEGRADED, SLOW_OPS, or
     *   MON_DOWN. A blocking HEALTH_ERR is fatal regardless of this flag. Checks that ceph
     *   reports as muted, and checks known to be harmless for a rolling restart, never block
     *   and are named in the task log. The cluster-wide OSD map flags are only ever
     *   evaluated for an OSD restart, since they govern nothing a mon, mgr or mds restart
     *   touches. The operator is responsible for confirming the cluster is stable enough to
     *   absorb a rolling restart.
     * - `only-outdated` (boolean, optional) default `0`; typetext `<boolean>`
     *   Restart only OSDs whose running version differs from the locally-installed ceph-osd
     *   binary. Useful for post-upgrade rolling restarts that should touch only daemons that
     *   need it. Refuses if the local binary version cannot be determined. Ignored on resume
     *   (the saved plan is used as-is).
     * - `resume` (boolean, optional) default `0`; typetext `<boolean>`
     *   Resume an aborted bulk-restart from the checkpoint stored in Ceph's config-key
     *   store. The plan and noout decision from the prior run are honored; 'set-noout' is
     *   ignored. When false (default), the endpoint refuses to start if a checkpoint exists
     *   for this node, to avoid silently overwriting in-progress work.
     * - `service-type` (string, required) enum `osd`
     *   Ceph daemon type to restart. Only OSDs can be rolling-restarted on a per-node basis.
     * - `set-noout` (boolean, optional) default `1`; typetext `<boolean>`
     *   Set the 'noout' flag on each OSD targeted by this run for the duration of the
     *   rolling restart, and unset it on completion. Per-OSD rather than cluster-wide so
     *   that unrelated OSDs failing on other nodes still trigger backfill normally.
     * - `timeout` (integer, optional) default `600`; typetext `<integer> (30 - 1800)`; minimum 30; maximum 1800
     *   Per-OSD timeout (in seconds). Bounds both the wait for a restarted OSD to come back
     *   up and the wait for recovery to quiesce enough that Ceph reports the next OSD safe
     *   to stop. Default sized for busy clusters where multi-TB OSDs with many PGs can need
     *   several minutes to clear peering after a restart; bump higher for very large or
     *   heavily-loaded OSDs.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
