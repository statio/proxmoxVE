<?php

namespace Proxmox\Api\Cluster\BulkAction;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\BulkAction\Guest\Start;
use Proxmox\Api\Cluster\BulkAction\Guest\Shutdown;
use Proxmox\Api\Cluster\BulkAction\Guest\Suspend;
use Proxmox\Api\Cluster\BulkAction\Guest\Migrate;

/**
 * Class Guest
 * @package Proxmox\Api\Cluster\BulkAction
 */
class Guest extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'guest/');
    }

    /**
     * Bulk start or resume all guests on the cluster.
     *
     * Path `/cluster/bulk-action/guest/start`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/bulk-action/guest/start
     * @return Start
     */
    public function start(): Start
    {
        return new Start($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Bulk shutdown all guests on the cluster.
     *
     * Path `/cluster/bulk-action/guest/shutdown`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/bulk-action/guest/shutdown
     * @return Shutdown
     */
    public function shutdown(): Shutdown
    {
        return new Shutdown($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Bulk suspend all guests on the cluster.
     *
     * Path `/cluster/bulk-action/guest/suspend`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/bulk-action/guest/suspend
     * @return Suspend
     */
    public function suspend(): Suspend
    {
        return new Suspend($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Bulk migrate all guests on the cluster.
     *
     * Path `/cluster/bulk-action/guest/migrate`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/bulk-action/guest/migrate
     * @return Migrate
     */
    public function migrate(): Migrate
    {
        return new Migrate($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Bulk action index.
     *
     * HTTP GET `/cluster/bulk-action/guest`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/bulk-action/guest
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
