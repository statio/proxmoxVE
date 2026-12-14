<?php
/*
 * @copyright 2021 Daniel Engelschalk <hello@mrkampf.com>
 */

namespace Proxmox\Api\Nodes\Node;

use Proxmox\Api\Nodes\Node\Apt\Changelog;
use Proxmox\Api\Nodes\Node\Apt\Repositories;
use Proxmox\Api\Nodes\Node\Apt\Update;
use Proxmox\Api\Nodes\Node\Apt\Versions;
use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\Apt\UpdateChangelogs;
use Proxmox\Api\Nodes\Node\Apt\History;
use Proxmox\Api\Nodes\Node\Apt\Termlog;
use Proxmox\Api\Nodes\Node\Apt\InstalledChangelog;
use Proxmox\Api\Nodes\Node\Apt\TransactionChangelogs;

/**
 * Class Apt
 * @package Proxmox\Api\Nodes\Node
 */
class Apt extends PVEPathClassBase
{
    /**
     * Apt constructor.
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'apt/');
    }

    /**
     * Get package changelogs.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/changelog
     * @return Changelog
     */
    public function changelog(): Changelog
    {
        return new Changelog($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get APT repository information.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/repositories
     * @return Repositories
     */
    public function repositories(): Repositories
    {
        return new Repositories($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List available updates.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/update
     * @return Update
     */
    public function update(): Update
    {
        return new Update($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get package information for important Proxmox packages.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/versions
     * @return Versions
     */
    public function versions(): Versions
    {
        return new Versions($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Directory index for apt (Advanced Package Tool).
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt
     * @param array $params
     * @return array|null
     */
    public function get(array $params = []): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional(), $params);
    }


    /**
     * Get the changelog entries for pending updates, grouped by source package.
     *
     * Path `/nodes/{node}/apt/update-changelogs`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/update-changelogs
     * @return UpdateChangelogs
     */
    public function updateChangelogs(): UpdateChangelogs
    {
        return new UpdateChangelogs($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List past APT transactions and their package changes, newest first.
     *
     * Path `/nodes/{node}/apt/history`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/history
     * @return History
     */
    public function history(): History
    {
        return new History($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get the terminal output of a past APT transaction.
     *
     * Path `/nodes/{node}/apt/termlog`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/termlog
     * @return Termlog
     */
    public function termlog(): Termlog
    {
        return new Termlog($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get the Debian changelog that an installed package ships, optionally limited to a version range.
     *
     * Path `/nodes/{node}/apt/installed-changelog`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/installed-changelog
     * @return InstalledChangelog
     */
    public function installedChangelog(): InstalledChangelog
    {
        return new InstalledChangelog($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get the changelog entries for the package changes of a past APT transaction, from the changelogs of the installed packages.
     *
     * Path `/nodes/{node}/apt/transaction-changelogs`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/apt/transaction-changelogs
     * @return TransactionChangelogs
     */
    public function transactionChangelogs(): TransactionChangelogs
    {
        return new TransactionChangelogs($this->getPve(), $this->getPathAdditional());
    }

}