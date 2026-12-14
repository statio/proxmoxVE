<?php

namespace Proxmox\Api\Nodes\Node\Apt;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class InstalledChangelog
 * @package Proxmox\Api\Nodes\Node\Apt
 */
class InstalledChangelog extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'installed-changelog/');
    }

    /**
     * Get the Debian changelog that an installed package ships, optionally limited to a version range.
     *
     * HTTP GET `/nodes/{node}/apt/installed-changelog`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/installed-changelog
     * Permissions:
     * Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `name` (string, required) typetext `<package>`; pattern `(?^:[a-z0-9][-+.a-z0-9]+)`
     *   Name of the installed package.
     * - `since-version` (string, optional) typetext `<string>`
     *   Only list the entries of versions later than this one.
     * - `to-version` (string, optional) typetext `<string>`
     *   Only list the entries of versions up to including this one, or only the newest entry
     *   if the changelog does not list this version.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * The changelog entries, usually newest first.
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `changes` (string, required)
     *       The changes as written in the changelog, usually as an indented list.
     *     - `date` (string, optional)
     *       Date of the entry as written in the changelog.
     *     - `distributions` (string, required)
     *       Distributions the version was uploaded to, separated by spaces.
     *     - `maintainer` (string, optional)
     *       Name and email address of the author of the entry.
     *     - `package` (string, required)
     *       Name of the source package.
     *     - `urgency` (string, optional)
     *       Urgency of the upload.
     *     - `version` (string, required)
     *       Version of the source package.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
