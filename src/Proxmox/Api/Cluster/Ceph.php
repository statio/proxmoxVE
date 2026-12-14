<?php
/*
 * @copyright 2021 Daniel Engelschalk <hello@mrkampf.com>
 */

namespace Proxmox\Api\Cluster;

use Proxmox\Api\Cluster\Ceph\Flags;
use Proxmox\Api\Cluster\Ceph\MetaData;
use Proxmox\Api\Cluster\Ceph\Status;
use Proxmox\Helper\Interfaces\PVEPathEndpointInterface;
use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Ceph\RestartBulk;
use Proxmox\Api\Cluster\Ceph\HealthMute;

/**
 * Class Ceph
 * @package Proxmox\Api\Cluster
 */
class Ceph extends PVEPathClassBase implements PVEPathEndpointInterface
{
    /**
     * Ceph constructor.
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'ceph/');
    }

    /**
     * Get the status of all ceph flags.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/index.html#/cluster/ceph/flags
     * @return Flags
     */
    public function flags(): Flags
    {
        return new Flags($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get ceph metadata.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/index.html#/cluster/ceph/metadata
     * @return MetaData
     */
    public function metaData(): MetaData
    {
        return new MetaData($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get ceph status.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/index.html#/cluster/ceph/status
     * @return Status
     */
    public function status(): Status
    {
        return new Status($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Cluster ceph index.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/index.html#/cluster/ceph
     * @param array $params
     * @return array|null
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }


    /**
     * Cluster-wide rolling restart of all Ceph daemons of the given type. For MON/MGR/MDS each daemon is restarted only after Ceph reports the previous one is back up and the next one is safe to stop. For OSDs the cluster path orchestrates the per-node endpoint at /nodes/{node}/ceph/restart-bulk on each node in turn, inheriting that endpoint's per-OSD 'noout' handling and resume support. The 'noout' flag itself is not exposed by this endpoint as it is OSD-specific (and for OSDs handled by the per-node sub-tasks).
     *
     * Path `/cluster/ceph/restart-bulk`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ceph/restart-bulk
     * @return RestartBulk
     */
    public function restartBulk(): RestartBulk
    {
        return new RestartBulk($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get the currently muted Ceph health checks.
     *
     * Path `/cluster/ceph/health-mute`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ceph/health-mute
     * @return HealthMute
     */
    public function healthMute(): HealthMute
    {
        return new HealthMute($this->getPve(), $this->getPathAdditional());
    }

}