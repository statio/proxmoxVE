<?php

namespace Proxmox\Api\Cluster\Notifications\Endpoints;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Notifications\Endpoints\Sendmail\Name;

/**
 * Class Sendmail
 * @package Proxmox\Api\Cluster\Notifications\Endpoints
 */
class Sendmail extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'sendmail/');
    }

    /**
     * Remove sendmail endpoint
     *
     * Path `/cluster/notifications/endpoints/sendmail/{name}`
     *
     * @param string $name Path parameter `{name}`.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/sendmail/{name}
     * @return Name
     */
    public function name(string $name): Name
    {
        return new Name($this->getPve(), $this->getPathAdditional() . $name . '/');
    }

    /**
     * Returns a list of all sendmail endpoints
     *
     * HTTP GET `/cluster/notifications/endpoints/sendmail`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/sendmail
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
     *     - `author` (string, optional)
     *       Author of the mail
     *     - `comment` (string, optional)
     *       Comment
     *     - `disable` (boolean, optional) default `0`
     *       Disable this target
     *     - `from-address` (string, optional)
     *       `From` address for the mail
     *     - `mailto` (array, optional)
     *       List of email recipients
     *       - type: `array`
     *         List of email recipients
     *       - items:
     *         - type: `string`
     *     - `mailto-user` (array, optional)
     *       List of users
     *       - type: `array`
     *         List of users
     *       - items:
     *         - type: `string`
     *     - `name` (string, required) format `pve-configid`
     *       The name of the endpoint.
     *     - `origin` (string, required) enum `user-created`, `builtin`, `modified-builtin`
     *       Show if this entry was created by a user or was built-in
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Create a new sendmail endpoint
     *
     * HTTP POST `/cluster/notifications/endpoints/sendmail`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/sendmail
     * Permissions:
     * Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `author` (string, optional) typetext `<string>`
     *   Author of the mail
     * - `comment` (string, optional) typetext `<string>`
     *   Comment
     * - `disable` (boolean, optional) default `0`; typetext `<boolean>`
     *   Disable this target
     * - `from-address` (string, optional) typetext `<string>`
     *   `From` address for the mail
     * - `mailto` (array, optional) typetext `<array>`
     *   List of email recipients
     * - `mailto-user` (array, optional) typetext `<array>`
     *   List of users
     * - `name` (string, required) format `pve-configid`; typetext `<string>`
     *   The name of the endpoint.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function post(array $params = []): ?array
    {
        return $this->getPve()->getApi()->post($this->getPathAdditional(), $params);
    }

}
