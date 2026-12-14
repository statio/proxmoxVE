<?php

namespace Proxmox\Api\Cluster\Notifications\Targets\Name;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Test
 * @package Proxmox\Api\Cluster\Notifications\Targets\Name
 */
class Test extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'test/');
    }

    /**
     * Send a test notification to a provided target.
     *
     * HTTP POST `/cluster/notifications/targets/{name}/test`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/targets/{name}/test
     * Permissions:
     * Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]], ["perm", "/mapping/notifications", ["Mapping.Use"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional());
    }

}
