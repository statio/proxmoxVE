<?php

namespace Proxmox\Api\Cluster\Ceph\HealthMute;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Code
 * @package Proxmox\Api\Cluster\Ceph\HealthMute
 */
class Code extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional);
    }

    /**
     * Mute or unmute a Ceph health check. A muted check no longer counts towards the cluster status, but stays visible and keeps being evaluated.
     *
     * HTTP PUT `/cluster/ceph/health-mute/{code}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ceph/health-mute/{code}
     * Permissions:
     * Check: `["perm", "/", ["Sys.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `sticky` (boolean, optional) default `0`; typetext `<boolean>`
     *   Keep the mute even when the check gets worse. Without this a mute clears itself as
     *   soon as the number of affected items grows, which brings the check back to
     *   attention. Only used when muting.
     * - `ttl` (string, optional) pattern `\d+[ \t]*(?:s|sec|seconds?|m|min|minutes?|h|hr|hours?|d|days?|w|wk|weeks?|mo|months?|y|yr|years?)(?:[ \t]*\d+[ \t]*(?:s|sec|seconds?|m|min|minutes?|h|hr|hours?|d|days?|w|wk|weeks?|mo|months?|y|yr|years?))*(?!\n)`
     *   How long the mute lasts, for example '2h', '3d' or '1w'. Without it the mute has no
     *   expiry. Only used when muting.
     * - `value` (boolean, required) typetext `<boolean>`
     *   Whether to mute (true) or unmute (false) the check.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
