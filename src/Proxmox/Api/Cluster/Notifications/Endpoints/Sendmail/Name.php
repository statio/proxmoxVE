<?php

namespace Proxmox\Api\Cluster\Notifications\Endpoints\Sendmail;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Name
 * @package Proxmox\Api\Cluster\Notifications\Endpoints\Sendmail
 */
class Name extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional);
    }

    /**
     * Remove sendmail endpoint
     *
     * HTTP DELETE `/cluster/notifications/endpoints/sendmail/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/sendmail/{name}
     * Permissions:
     * Check: `["perm", "/mapping/notifications", ["Mapping.Modify"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function delete(): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional());
    }

    /**
     * Return a specific sendmail endpoint
     *
     * HTTP GET `/cluster/notifications/endpoints/sendmail/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/sendmail/{name}
     * Permissions:
     * Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `author` (string, optional)
     *     Author of the mail
     *   - `comment` (string, optional)
     *     Comment
     *   - `digest` (string, optional)
     *     Prevent changes if current configuration file has a different digest. This can be
     *     used to prevent concurrent modifications.
     *   - `disable` (boolean, optional) default `0`
     *     Disable this target
     *   - `from-address` (string, optional)
     *     `From` address for the mail
     *   - `mailto` (array, optional)
     *     List of email recipients
     *     - type: `array`
     *       List of email recipients
     *     - items:
     *       - type: `string`
     *   - `mailto-user` (array, optional)
     *     List of users
     *     - type: `array`
     *       List of users
     *     - items:
     *       - type: `string`
     *   - `name` (string, required) format `pve-configid`
     *     The name of the endpoint.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Update existing sendmail endpoint
     *
     * HTTP PUT `/cluster/notifications/endpoints/sendmail/{name}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/sendmail/{name}
     * Permissions:
     * Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `author` (string, optional) typetext `<string>`
     *   Author of the mail
     * - `comment` (string, optional) typetext `<string>`
     *   Comment
     * - `delete` (array, optional) typetext `<array>`
     *   A list of settings you want to delete.
     * - `digest` (string, optional) typetext `<string>`
     *   Prevent changes if current configuration file has a different digest. This can be
     *   used to prevent concurrent modifications.
     * - `disable` (boolean, optional) default `0`; typetext `<boolean>`
     *   Disable this target
     * - `from-address` (string, optional) typetext `<string>`
     *   `From` address for the mail
     * - `mailto` (array, optional) typetext `<array>`
     *   List of email recipients
     * - `mailto-user` (array, optional) typetext `<array>`
     *   List of users
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `null`
     */
    public function put(array $params = []): ?array
    {
        return $this->getPve()->getApi()->put($this->getPathAdditional(), $params);
    }

}
