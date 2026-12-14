<?php

namespace Proxmox\Api\Cluster;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Notifications\MatcherFields;
use Proxmox\Api\Cluster\Notifications\MatcherFieldValues;
use Proxmox\Api\Cluster\Notifications\Endpoints;
use Proxmox\Api\Cluster\Notifications\Targets;
use Proxmox\Api\Cluster\Notifications\Matchers;

/**
 * Class Notifications
 * @package Proxmox\Api\Cluster
 */
class Notifications extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'notifications/');
    }

    /**
     * Returns known notification metadata fields
     *
     * Path `/cluster/notifications/matcher-fields`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/matcher-fields
     * @return MatcherFields
     */
    public function matcherFields(): MatcherFields
    {
        return new MatcherFields($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Returns known notification metadata fields and their known values
     *
     * Path `/cluster/notifications/matcher-field-values`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/matcher-field-values
     * @return MatcherFieldValues
     */
    public function matcherFieldValues(): MatcherFieldValues
    {
        return new MatcherFieldValues($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Index for all available endpoint types.
     *
     * Path `/cluster/notifications/endpoints`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints
     * @return Endpoints
     */
    public function endpoints(): Endpoints
    {
        return new Endpoints($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Returns a list of all entities that can be used as notification targets.
     *
     * Path `/cluster/notifications/targets`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/targets
     * @return Targets
     */
    public function targets(): Targets
    {
        return new Targets($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Returns a list of all matchers
     *
     * Path `/cluster/notifications/matchers`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/matchers
     * @return Matchers
     */
    public function matchers(): Matchers
    {
        return new Matchers($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Index for notification-related API endpoints.
     *
     * HTTP GET `/cluster/notifications`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
