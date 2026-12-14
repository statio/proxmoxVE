<?php

namespace Proxmox\Api\Cluster\Notifications;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class MatcherFields
 * @package Proxmox\Api\Cluster\Notifications
 */
class MatcherFields extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'matcher-fields/');
    }

    /**
     * Returns known notification metadata fields
     *
     * HTTP GET `/cluster/notifications/matcher-fields`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/matcher-fields
     * Permissions:
     * Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `name` (string, required)
     *       Name of the field.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
