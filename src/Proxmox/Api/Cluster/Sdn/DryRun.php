<?php

namespace Proxmox\Api\Cluster\Sdn;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class DryRun
 * @package Proxmox\Api\Cluster\Sdn
 */
class DryRun extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'dry-run/');
    }

    /**
     * Dry-run the SDN apply action and return the difference between the current configuration and the pending configuration
     *
     * HTTP GET `/cluster/sdn/dry-run`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/dry-run
     * Permissions:
     * Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `node` (string, required) format `pve-node`; typetext `<string>`
     *   The cluster node name.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `frr-diff` (string, optional)
     *     The difference between the current and pending FRR configuration.
     *   - `interfaces-diff` (string, optional)
     *     The difference between the current and pending /etc/network/interfaces.d/sdn
     *     configuration.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
