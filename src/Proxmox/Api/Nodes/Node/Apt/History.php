<?php

namespace Proxmox\Api\Nodes\Node\Apt;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class History
 * @package Proxmox\Api\Nodes\Node\Apt
 */
class History extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'history/');
    }

    /**
     * List past APT transactions and their package changes, newest first.
     *
     * HTTP GET `/nodes/{node}/apt/history`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/history
     * Permissions:
     * Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * @param array $params Request parameters. Path parameters come from the method chain.
     * - `limit` (integer, optional) typetext `<integer> (1 - N)`; minimum 1
     *   List at most this many transactions.
     * - `package` (string, optional) typetext `<package>`; pattern `(?^:[a-z0-9][-+.a-z0-9]+)`
     *   Only list transactions that changed this package.
     * - `since` (integer, optional) typetext `<integer>`
     *   Only list transactions that started at or after this Unix epoch.
     * - `until` (integer, optional) typetext `<integer>`
     *   Only list transactions that started at or before this Unix epoch.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `command-line` (string, optional)
     *       Command line of the APT invocation.
     *     - `comment` (string, optional)
     *       Comment set through the 'APT::History::Comment' option.
     *     - `end-time` (integer, optional)
     *       End time as Unix epoch, missing if the transaction is still running or got
     *       interrupted.
     *     - `error` (string, optional)
     *       Error reported for the transaction, usually by dpkg.
     *     - `packages` (array, required)
     *       Changed packages, in the order APT logged them.
     *       - type: `array`
     *         Changed packages, in the order APT logged them.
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
     *     - `requested-by` (string, optional)
     *       User who requested the transaction through sudo, pkexec or PackageKit.
     *     - `requested-by-uid` (integer, optional)
     *       UID of the user who requested the transaction.
     *     - `running` (boolean, optional)
     *       Whether a transaction without end time is still running, or else got interrupted.
     *       Only the newest transaction can still be running. Missing if that could not be
     *       checked.
     *     - `start-index` (integer, optional) default `0`; minimum 0
     *       Number of earlier transactions with the same start time in the same log file.
     *       Together with the start time, this identifies the transaction.
     *     - `start-time` (integer, required)
     *       Start time as Unix epoch.
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }

}
