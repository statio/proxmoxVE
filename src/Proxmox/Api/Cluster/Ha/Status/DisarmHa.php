<?php

namespace Proxmox\Api\Cluster\Ha\Status;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class DisarmHa
 * @package Proxmox\Api\Cluster\Ha\Status
 */
class DisarmHa extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'disarm-ha/');
    }

    /**
     * Request disarming the HA stack, releasing all watchdogs cluster-wide.
     *
     * HTTP POST `/cluster/ha/status/disarm-ha`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/ha/status/disarm-ha
     * Permissions:
     * Check: `["perm", "/", ["Sys.Console"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `resource-mode` (string, required) enum `freeze`, `ignore`
     *   Controls how HA managed resources are handled while disarmed. The current state of
     *   resources is not affected. 'freeze': new commands and state changes are not applied.
     *   'ignore': resources are removed from HA tracking and can be managed as if they were
     *   not HA managed.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
