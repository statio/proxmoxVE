<?php

namespace Proxmox\Api\Cluster;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\BulkAction\Guest;

/**
 * Class BulkAction
 * @package Proxmox\Api\Cluster
 */
class BulkAction extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'bulk-action/');
    }

    /**
     * Bulk action index.
     *
     * Path `/cluster/bulk-action/guest`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/bulk-action/guest
     * @return Guest
     */
    public function guest(): Guest
    {
        return new Guest($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List resource types.
     *
     * HTTP GET `/cluster/bulk-action`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/bulk-action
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
