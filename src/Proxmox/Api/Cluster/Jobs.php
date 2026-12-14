<?php

namespace Proxmox\Api\Cluster;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Jobs\RealmSync;
use Proxmox\Api\Cluster\Jobs\ScheduleAnalyze;

/**
 * Class Jobs
 * @package Proxmox\Api\Cluster
 */
class Jobs extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'jobs/');
    }

    /**
     * List configured realm-sync-jobs.
     *
     * Path `/cluster/jobs/realm-sync`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/jobs/realm-sync
     * @return RealmSync
     */
    public function realmSync(): RealmSync
    {
        return new RealmSync($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Returns a list of future schedule runtimes.
     *
     * Path `/cluster/jobs/schedule-analyze`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/jobs/schedule-analyze
     * @return ScheduleAnalyze
     */
    public function scheduleAnalyze(): ScheduleAnalyze
    {
        return new ScheduleAnalyze($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Index for jobs related endpoints.
     *
     * HTTP GET `/cluster/jobs`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/jobs
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * Directory index.
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `subdir` (string, required)
     *       API sub-directory endpoint
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
