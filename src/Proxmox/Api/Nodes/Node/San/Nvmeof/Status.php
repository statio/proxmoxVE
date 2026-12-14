<?php

namespace Proxmox\Api\Nodes\Node\San\Nvmeof;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Status
 * @package Proxmox\Api\Nodes\Node\San\Nvmeof
 */
class Status extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'status/');
    }

    /**
     * Report the NVMe host identity and nvme-cli availability.
     *
     * HTTP GET `/nodes/{node}/san/nvmeof/status`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/nvmeof/status
     * Permissions:
     * Check: `["or", ["perm", "/nodes/{node}", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `error` (string, optional)
     *     Why the host identity is unavailable.
     *   - `host-id` (string, optional)
     *     The persistent host UUID.
     *   - `host-nqn` (string, optional)
     *     The host NQN for target access control.
     *   - `supported` (boolean, required)
     *     Whether nvme-cli is installed.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
