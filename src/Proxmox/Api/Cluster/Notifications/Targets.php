<?php

namespace Proxmox\Api\Cluster\Notifications;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Notifications\Targets\Name;

/**
 * Class Targets
 * @package Proxmox\Api\Cluster\Notifications
 */
class Targets extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'targets/');
    }

    /**
     * Open `/cluster/notifications/targets/{name}`.
     *
     * Path `/cluster/notifications/targets/{name}`
     *
     * @param string $name Path parameter `{name}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/targets/{name}
     * @return Name
     */
    public function name(string $name): Name
    {
        return new Name($this->getPve(), $this->getPathAdditional() . $name . '/');
    }

    /**
     * Returns a list of all entities that can be used as notification targets.
     *
     * HTTP GET `/cluster/notifications/targets`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/targets
     * Permissions:
     * Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]], ["perm", "/mapping/notifications", ["Mapping.Use"]]]`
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
     *       Comment
     *     - `disable` (boolean, optional) default `0`
     *       Show if this target is disabled
     *     - `name` (string, required) format `pve-configid`
     *       Name of the target.
     *     - `origin` (string, required) enum `user-created`, `builtin`, `modified-builtin`
     *       Show if this entry was created by a user or was built-in
     *     - `type` (string, required) enum `sendmail`, `gotify`, `smtp`, `webhook`
     *       Type of the target.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
