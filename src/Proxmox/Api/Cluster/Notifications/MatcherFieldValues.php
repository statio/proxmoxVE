<?php

namespace Proxmox\Api\Cluster\Notifications;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class MatcherFieldValues
 * @package Proxmox\Api\Cluster\Notifications
 */
class MatcherFieldValues extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'matcher-field-values/');
    }

    /**
     * Returns known notification metadata fields and their known values
     *
     * HTTP GET `/cluster/notifications/matcher-field-values`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/matcher-field-values
     * Permissions:
     * Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `comment` (string, optional)
     *       Additional comment for this value.
     *     - `field` (string, required)
     *       Field this value belongs to.
     *     - `value` (string, required)
     *       Notification metadata value known by the system.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
