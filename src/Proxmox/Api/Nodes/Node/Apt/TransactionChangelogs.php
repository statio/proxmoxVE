<?php

namespace Proxmox\Api\Nodes\Node\Apt;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class TransactionChangelogs
 * @package Proxmox\Api\Nodes\Node\Apt
 */
class TransactionChangelogs extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'transaction-changelogs/');
    }

    /**
     * Get the changelog entries for the package changes of a past APT transaction, from the changelogs of the installed packages.
     *
     * HTTP GET `/nodes/{node}/apt/transaction-changelogs`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/transaction-changelogs
     * Permissions:
     * Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `start-index` (integer, optional) default `0`; typetext `<integer> (0 - 4294967295)`; minimum 0; maximum 4294967295
     *   Start index of the transaction, as listed in the APT history.
     * - `start-time` (integer, required) typetext `<integer>`
     *   Start time of the transaction, as listed in the APT history.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * The changelog entries, grouped by source package, upgrades first, then
     * downgrades, installs and other changes, each sorted by name.
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `entries` (array, required)
     *       The entries of the versions that upgrades and downgrades changed between, for other
     *       changes only the newest one up to the new version, usually newest first.
     *       - type: `array`
     *         The entries of the versions that upgrades and downgrades changed between, for
     *         other changes only the newest one up to the new version, usually newest first.
     *       - items:
     *         - type: `object`
     *         - properties:
     *           - `changes` (string, required)
     *             The changes as written in the changelog, usually as an indented list.
     *           - `date` (string, optional)
     *             Date of the entry as written in the changelog.
     *           - `distributions` (string, required)
     *             Distributions the version was uploaded to, separated by spaces.
     *           - `maintainer` (string, optional)
     *             Name and email address of the author of the entry.
     *           - `package` (string, required)
     *             Name of the source package.
     *           - `urgency` (string, optional)
     *             Urgency of the upload.
     *           - `version` (string, required)
     *             Version of the source package.
     *     - `error` (string, optional)
     *       Why the changelog could not be read.
     *     - `packages` (array, required)
     *       The changes to binary packages of the source package that show these entries.
     *       - type: `array`
     *         The changes to binary packages of the source package that show these entries.
     *       - items:
     *         - type: `object`
     *         - properties:
     *           - `action` (string, required) enum `install`, `reinstall`, `upgrade`, `downgrade`, `remove`, `purge`, `disappear`
     *             What the transaction did to the package.
     *           - `arch` (string, optional)
     *             Package architecture.
     *           - `automatic` (boolean, optional) default `0`
     *             Whether APT marked the newly installed package as installed automatically.
     *           - `new-version` (string, optional)
     *             Version installed by the transaction.
     *           - `old-version` (string, optional)
     *             Version installed before the transaction.
     *           - `package` (string, required)
     *             Package name.
     *     - `source` (string, optional)
     *       Name of the source package as its changelog lists it, or as APT names it for a
     *       changelog that could not be downloaded. Missing if no changelog is installed for the
     *       packages, or the source package is not known.
     *     - `unlisted-version` (boolean, optional) default `0`
     *       The changelog does not list the version the entries go up to, as for signed kernels,
     *       so the entries are only its newest one, which can belong to a later version.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
