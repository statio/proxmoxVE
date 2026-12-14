<?php

namespace Proxmox\Api\Nodes\Node\Ceph;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\Ceph\Cfg\Raw;
use Proxmox\Api\Nodes\Node\Ceph\Cfg\Db;
use Proxmox\Api\Nodes\Node\Ceph\Cfg\Value;

/**
 * Class Cfg
 * @package Proxmox\Api\Nodes\Node\Ceph
 */
class Cfg extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'cfg/');
    }

    /**
     * Get the Ceph configuration file.
     *
     * Path `/nodes/{node}/ceph/cfg/raw`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/cfg/raw
     * @return Raw
     */
    public function raw(): Raw
    {
        return new Raw($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get the Ceph configuration database.
     *
     * Path `/nodes/{node}/ceph/cfg/db`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/cfg/db
     * @return Db
     */
    public function db(): Db
    {
        return new Db($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get configured values from either ceph.conf or the mon config DB. Underscores in section and key names are normalised to hyphens in the response, regardless of how they're written in the source.
     *
     * Path `/nodes/{node}/ceph/cfg/value`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/cfg/value
     * @return Value
     */
    public function value(): Value
    {
        return new Value($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Directory index.
     *
     * HTTP GET `/nodes/{node}/ceph/cfg`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/cfg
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
