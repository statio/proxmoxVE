<?php
/*
 * @copyright 2021 Daniel Engelschalk <hello@mrkampf.com>
 */

namespace Proxmox\Api\Nodes\Node\Storage\Storage;

use Proxmox\Api\Nodes\Node\Storage\Storage\FileRestore\Download;
use Proxmox\Api\Nodes\Node\Storage\Storage\FileRestore\Lists;
use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class FileRestore
 * @package Proxmox\Api\Nodes\Node\Storage\Storage
 */
class FileRestore extends PVEPathClassBase
{
    /**
     * Init constructor.
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'file-restore/');
    }

    /**
     * Extract a file or directory (as zip archive) from a PBS backup.
     *
     * Pass `volume` and base64 `filepath` in the download request parameters.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/storage/{storage}/file-restore/download
     * @return Download
     */
    public function download(): Download
    {
        return new Download($this->getPve(), $this->getPathAdditional());
    }

    /**
     * List files and directories for single file restore under the given path.
     *
     * Pass `volume` and base64 `filepath` (or "/") in the list request parameters.
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/storage/{storage}/file-restore/list
     * @return Lists
     */
    public function list(): Lists
    {
        return new Lists($this->getPve(), $this->getPathAdditional());
    }
}