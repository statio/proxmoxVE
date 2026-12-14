<?php

namespace Proxmox\Api\Cluster;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\San\Status;

/**
 * Class San
 * @package Proxmox\Api\Cluster
 */
class San extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'san/');
    }

    /**
     * Report the SAN status of the nodes, with their initiator names, and the multipath health of each LUN on each node, with as summary the worst known state among the nodes that should see or report the LUN. Nodes whose state is unknown are not counted.
     *
     * Path `/cluster/san/status`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/san/status
     * @return Status
     */
    public function status(): Status
    {
        return new Status($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Directory index.
     *
     * HTTP GET `/cluster/san`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/san
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `name` (string, required)
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
