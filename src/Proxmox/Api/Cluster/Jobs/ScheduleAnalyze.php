<?php

namespace Proxmox\Api\Cluster\Jobs;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class ScheduleAnalyze
 * @package Proxmox\Api\Cluster\Jobs
 */
class ScheduleAnalyze extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'schedule-analyze/');
    }

    /**
     * Returns a list of future schedule runtimes.
     *
     * HTTP GET `/cluster/jobs/schedule-analyze`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/jobs/schedule-analyze
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `iterations` (integer, optional) default `10`; typetext `<integer> (1 - 100)`; minimum 1; maximum 100
     *   Number of event-iteration to simulate and return.
     * - `schedule` (string, required) format `pve-calendar-event`; typetext `<string>`
     *   Job schedule. The format is a subset of `systemd` calendar events.
     * - `starttime` (integer, optional) typetext `<integer>`
     *   UNIX timestamp to start the calculation from. Defaults to the current time.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * An array of the next <iterations> events since <starttime>.
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `timestamp` (integer, required)
     *       UNIX timestamp for the run.
     *     - `utc` (string, required)
     *       UTC timestamp for the run.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
