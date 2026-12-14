<?php

namespace Proxmox\Api\Cluster\Metrics;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Export
 * @package Proxmox\Api\Cluster\Metrics
 */
class Export extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'export/');
    }

    /**
     * Retrieve metrics of the cluster.
     *
     * HTTP GET `/cluster/metrics/export`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/metrics/export
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `history` (boolean, optional) default `0`; typetext `<boolean>`
     *   Also return historic values. Returns full available metric history unless `start-
     *   time` is also set
     * - `local-only` (boolean, optional) default `0`; typetext `<boolean>`
     *   Only return metrics for the current node instead of the whole cluster
     * - `node-list` (string, optional) typetext `<string>`
     *   Only return metrics from nodes passed as comma-separated list
     * - `start-time` (integer, optional) default `0`; typetext `<integer>`
     *   Only include metrics with a timestamp > start-time.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `data` (array, required)
     *     Array of system metrics. Metrics are sorted by their timestamp.
     *     - type: `array`
     *       Array of system metrics. Metrics are sorted by their timestamp.
     *     - items:
     *       - type: `object`
     *       - properties:
     *         - `id` (string, required)
     *           Unique identifier for this metric object, for instance 'node/<nodename>' or
     *           'qemu/<vmid>'.
     *         - `metric` (string, required)
     *           Name of the metric.
     *         - `timestamp` (integer, required)
     *           Time at which this metric was observed
     *         - `type` (string, required) enum `gauge`, `counter`, `derive`
     *           Type of the metric.
     *         - `value` (number, required)
     *           Metric value.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
