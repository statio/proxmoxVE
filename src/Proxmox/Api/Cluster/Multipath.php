<?php

namespace Proxmox\Api\Cluster;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Multipath\Overrides;
use Proxmox\Api\Cluster\Multipath\Wwid;

/**
 * Class Multipath
 * @package Proxmox\Api\Cluster
 */
class Multipath extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'multipath/');
    }

    /**
     * Read the verbatim multipath.conf override sections.
     *
     * Path `/cluster/multipath/overrides`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/multipath/overrides
     * @return Overrides
     */
    public function overrides(): Overrides
    {
        return new Overrides($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List the explicit multipath entries with their alias and per-LUN settings.
     *
     * Path `/cluster/multipath/wwid`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/multipath/wwid
     * @return Wwid
     */
    public function wwid(): Wwid
    {
        return new Wwid($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Directory index.
     *
     * HTTP GET `/cluster/multipath`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/multipath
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
