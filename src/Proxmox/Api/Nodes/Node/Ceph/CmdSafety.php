<?php

namespace Proxmox\Api\Nodes\Node\Ceph;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class CmdSafety
 * @package Proxmox\Api\Nodes\Node\Ceph
 */
class CmdSafety extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'cmd-safety/');
    }

    /**
     * Heuristical check if it is safe to perform an action.
     *
     * HTTP GET `/nodes/{node}/ceph/cmd-safety`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/cmd-safety
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `action` (string, required) enum `stop`, `destroy`
     *   Action to check
     * - `id` (string, required) typetext `<string>`
     *   ID of the service
     * - `service` (string, required) enum `osd`, `mon`, `mds`
     *   Service type
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `safe` (boolean, required)
     *     True if Ceph reports the requested action is safe.
     *   - `status` (string, optional)
     *     Human-readable status message from Ceph (typically the reason an action is not
     *     safe); absent when Ceph returned no message.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
