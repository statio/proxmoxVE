<?php

namespace Proxmox\Api\Nodes\Node\Ceph;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Releases
 * @package Proxmox\Api\Nodes\Node\Ceph
 */
class Releases extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'releases/');
    }

    /**
     * List all known Ceph releases, marking which ones can be installed on this node.
     *
     * HTTP GET `/nodes/{node}/ceph/releases`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/releases
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit", "Datastore.Audit"], "any", 1]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `available` (boolean, required)
     *       Whether this release can be installed on this node, that is, it has packages for the
     *       node's architecture and current Proxmox VE release.
     *     - `is-default` (boolean, required)
     *       Whether this release gets installed on this node if none is chosen, that is, the
     *       newest release running on other cluster nodes, or else the default for new
     *       installations.
     *     - `release` (string, required)
     *       The Ceph release code name, for example 'squid'.
     *     - `unsupported` (boolean, required)
     *       Whether this release is not (yet) supported for production use.
     *     - `version` (string, required)
     *       The Ceph release major version, for example '19.2'.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
