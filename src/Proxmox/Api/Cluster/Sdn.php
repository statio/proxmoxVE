<?php
/*
 * @copyright 2021 Daniel Engelschalk <hello@mrkampf.com>
 */

namespace Proxmox\Api\Cluster;

use Proxmox\Api\Cluster\Sdn\Controllers;
use Proxmox\Api\Cluster\Sdn\Dns;
use Proxmox\Api\Cluster\Sdn\Ipams;
use Proxmox\Api\Cluster\Sdn\VNets;
use Proxmox\Api\Cluster\Sdn\Zones;
use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\Fabrics;
use Proxmox\Api\Cluster\Sdn\PrefixLists;
use Proxmox\Api\Cluster\Sdn\RouteMaps;
use Proxmox\Api\Cluster\Sdn\Lock;
use Proxmox\Api\Cluster\Sdn\Rollback;
use Proxmox\Api\Cluster\Sdn\DryRun;

/**
 * Class Sdn
 * @package Proxmox\Api\Cluster
 */
class Sdn extends PVEPathClassBase
{
    /**
     * Sdn constructor.
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'sdn/');
    }

    /**
     * SDN controllers index.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/controllers
     * @return Controllers
     */
    public function controllers(): Controllers
    {
        return new Controllers($this->getPve(), $this->getPathAdditional());
    }

    /**
     * SDN dns index.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/dns/{dns}
     * @return Dns
     */
    public function dns(): Dns
    {
        return new Dns($this->getPve(), $this->getPathAdditional());
    }

    /**
     * SDN ipams index.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/ipams
     * @return Ipams
     */
    public function ipams(): Ipams
    {
        return new Ipams($this->getPve(), $this->getPathAdditional());
    }

    /**
     * SDN vnets index.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets
     * @return VNets
     */
    public function vNets(): VNets
    {
        return new VNets($this->getPve(), $this->getPathAdditional());
    }

    /**
     * SDN zones index.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/zones
     * @return Zones
     */
    public function zones(): Zones
    {
        return new Zones($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Directory index.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn
     * @param array $params
     * @return array|null
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

    /**
     * Apply sdn controller changes && reload.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn
     * @param array $params
     * @return array|null
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }


    /**
     * SDN Fabrics Index
     *
     * Path `/cluster/sdn/fabrics`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/fabrics
     * @return Fabrics
     */
    public function fabrics(): Fabrics
    {
        return new Fabrics($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List Prefix Lists
     *
     * Path `/cluster/sdn/prefix-lists`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/prefix-lists
     * @return PrefixLists
     */
    public function prefixLists(): PrefixLists
    {
        return new PrefixLists($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List Route Maps
     *
     * Path `/cluster/sdn/route-maps`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/route-maps
     * @return RouteMaps
     */
    public function routeMaps(): RouteMaps
    {
        return new RouteMaps($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Release global lock for SDN configuration
     *
     * Path `/cluster/sdn/lock`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/lock
     * @return Lock
     */
    public function lock(): Lock
    {
        return new Lock($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Rollback pending changes to SDN configuration
     *
     * Path `/cluster/sdn/rollback`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/rollback
     * @return Rollback
     */
    public function rollback(): Rollback
    {
        return new Rollback($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Dry-run the SDN apply action and return the difference between the current configuration and the pending configuration
     *
     * Path `/cluster/sdn/dry-run`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/dry-run
     * @return DryRun
     */
    public function dryRun(): DryRun
    {
        return new DryRun($this->getPve(), $this->getPathAdditional());
    }

}