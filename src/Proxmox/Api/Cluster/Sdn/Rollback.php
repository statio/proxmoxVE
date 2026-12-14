<?php

namespace Proxmox\Api\Cluster\Sdn;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Rollback
 * @package Proxmox\Api\Cluster\Sdn
 */
class Rollback extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'rollback/');
    }

    /**
     * Rollback pending changes to SDN configuration
     *
     * HTTP POST `/cluster/sdn/rollback`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/rollback
     * Permissions:
     * Check: `["perm", "/sdn", ["SDN.Allocate"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `lock-token` (string, optional) typetext `<string>`
     *   the token for unlocking the global SDN configuration
     * - `release-lock` (boolean, optional) default `1`; typetext `<boolean>`
     *   When lock-token has been provided and configuration successfully rollbacked, release
     *   the lock automatically afterwards
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
