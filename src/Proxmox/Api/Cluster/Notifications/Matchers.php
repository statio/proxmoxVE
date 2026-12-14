<?php

namespace Proxmox\Api\Cluster\Notifications;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Notifications\Matchers\Name;

/**
 * Class Matchers
 * @package Proxmox\Api\Cluster\Notifications
 */
class Matchers extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'matchers/');
    }

    /**
     * Remove matcher
     *
     * Path `/cluster/notifications/matchers/{name}`
     *
     * @param string $name Path parameter `{name}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/matchers/{name}
     * @return Name
     */
    public function name(string $name): Name
    {
        return new Name($this->getPve(), $this->getPathAdditional() . $name . '/');
    }

    /**
     * Returns a list of all matchers
     *
     * HTTP GET `/cluster/notifications/matchers`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/matchers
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
     *       Disable this matcher
     *     - `expression` (string, optional)
     *       Match expression as inline JSON. This option is mutually exclusive with the
     *       following options: match-field, match-calendar, match-severity, invert-match and
     *       mode. All of these can be represented as (sub)-expressions of this expression
     *     - `invert-match` (boolean, optional)
     *       Invert match of the whole matcher
     *     - `match-calendar` (array, optional)
     *       Match notification timestamp
     *       - type: `array`
     *         Match notification timestamp
     *       - items:
     *         - type: `string`
     *     - `match-field` (array, optional)
     *       Metadata fields to match (regex or exact match). Must be in the form
     *       (regex|exact):<field>=<value>
     *       - type: `array`
     *         Metadata fields to match (regex or exact match). Must be in the form
     *         (regex|exact):<field>=<value>
     *       - items:
     *         - type: `string`
     *     - `match-severity` (array, optional)
     *       Notification severities to match
     *       - type: `array`
     *         Notification severities to match
     *       - items:
     *         - type: `string`
     *     - `mode` (string, optional) default `"all"`; enum `all`, `any`
     *       Choose between 'all' and 'any' for when multiple properties are specified
     *     - `name` (string, required) format `pve-configid`
     *       Name of the matcher.
     *     - `origin` (string, required) enum `user-created`, `builtin`, `modified-builtin`
     *       Show if this entry was created by a user or was built-in
     *     - `target` (array, optional)
     *       Targets to notify on match
     *       - type: `array`
     *         Targets to notify on match
     *       - items:
     *         - type: `string`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Create a new matcher
     *
     * HTTP POST `/cluster/notifications/matchers`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/matchers
     * Permissions:
     * Check: `["perm", "/mapping/notifications", ["Mapping.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `comment` (string, optional) typetext `<string>`
     *   Comment
     * - `disable` (boolean, optional) default `0`; typetext `<boolean>`
     *   Disable this matcher
     * - `expression` (string, optional) typetext `<string>`
     *   Match expression as inline JSON. This option is mutually exclusive with the
     *   following options: match-field, match-calendar, match-severity, invert-match and
     *   mode. All of these can be represented as (sub)-expressions of this expression
     * - `invert-match` (boolean, optional) typetext `<boolean>`
     *   Invert match of the whole matcher
     * - `match-calendar` (array, optional) typetext `<array>`
     *   Match notification timestamp
     * - `match-field` (array, optional) typetext `<array>`
     *   Metadata fields to match (regex or exact match). Must be in the form
     *   (regex|exact):<field>=<value>
     * - `match-severity` (array, optional) typetext `<array>`
     *   Notification severities to match
     * - `mode` (string, optional) default `"all"`; enum `all`, `any`
     *   Choose between 'all' and 'any' for when multiple properties are specified
     * - `name` (string, required) format `pve-configid`; typetext `<string>`
     *   Name of the matcher.
     * - `target` (array, optional) typetext `<array>`
     *   Targets to notify on match
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
