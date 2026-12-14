<?php

namespace Proxmox\Api\Access\Users\UserId;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class UnlockTfa
 * @package Proxmox\Api\Access\Users\UserId
 */
class UnlockTfa extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'unlock-tfa/');
    }

    /**
     * Unlock a user's TFA authentication.
     *
     * HTTP PUT `/access/users/{userid}/unlock-tfa`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/access/users/{userid}/unlock-tfa
     * Permissions:
     * Check: `["userid-group", ["User.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `boolean`
     */
    public function put(): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional());
    }

}
