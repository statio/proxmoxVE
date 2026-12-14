<?php

namespace Proxmox\Api\Nodes\Node\Ceph\Cfg;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Raw
 * @package Proxmox\Api\Nodes\Node\Ceph\Cfg
 */
class Raw extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'raw/');
    }

    /**
     * Get the Ceph configuration file.
     *
     * HTTP GET `/nodes/{node}/ceph/cfg/raw`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/cfg/raw
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit", "Datastore.Audit"], "any", 1]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `string`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
