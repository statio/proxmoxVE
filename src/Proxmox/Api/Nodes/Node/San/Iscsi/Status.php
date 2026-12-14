<?php

namespace Proxmox\Api\Nodes\Node\San\Iscsi;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Status
 * @package Proxmox\Api\Nodes\Node\San\Iscsi
 */
class Status extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'status/');
    }

    /**
     * Report the iSCSI initiator identity and availability.
     *
     * HTTP GET `/nodes/{node}/san/iscsi/status`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/iscsi/status
     * Permissions:
     * Check: `["or", ["perm", "/nodes/{node}", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `initiator-alias` (string, optional)
     *     The initiator alias.
     *   - `initiator-name` (string, optional)
     *     The initiator IQN.
     *   - `supported` (boolean, required)
     *     Whether open-iscsi is installed.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
