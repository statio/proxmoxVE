<?php

namespace Proxmox\Api\Cluster\Ceph;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Ceph\HealthMute\Code;

/**
 * Class HealthMute
 * @package Proxmox\Api\Cluster\Ceph
 */
class HealthMute extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'health-mute/');
    }

    /**
     * Mute or unmute a Ceph health check. A muted check no longer counts towards the cluster status, but stays visible and keeps being evaluated.
     *
     * Path `/cluster/ceph/health-mute/{code}`
     *
     * @param string $code Path parameter `{code}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ceph/health-mute/{code}
     * @return Code
     */
    public function code(string $code): Code
    {
        return new Code($this->getPve(), $this->getPathAdditional() . $code . '/');
    }

    /**
     * Get the currently muted Ceph health checks.
     *
     * HTTP GET `/cluster/ceph/health-mute`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ceph/health-mute
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit", "Datastore.Audit"], "any", 1]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `code` (string, required)
     *       The muted health check.
     *     - `sticky` (boolean, required)
     *       Whether the mute survives the check getting worse.
     *     - `summary` (string, optional)
     *       What the check reports.
     *     - `ttl` (string, optional)
     *       When the mute expires. Absent if it does not.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
