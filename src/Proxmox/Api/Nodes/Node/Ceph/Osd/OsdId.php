<?php
/*
 * @copyright 2021 Daniel Engelschalk <hello@mrkampf.com>
 */

namespace Proxmox\Api\Nodes\Node\Ceph\Osd;

use Proxmox\Api\Nodes\Node\Ceph\Osd\OsdId\In;
use Proxmox\Api\Nodes\Node\Ceph\Osd\OsdId\Out;
use Proxmox\Api\Nodes\Node\Ceph\Osd\OsdId\Scrub;
use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Nodes\Node\Ceph\Osd\OsdId\Metadata;
use Proxmox\Api\Nodes\Node\Ceph\Osd\OsdId\LvInfo;

/**
 * Class OsdId
 * @package Proxmox\Api\Nodes\Node\Ceph\Osd
 */
class OsdId extends PVEPathClassBase
{

    /**
     * @param PVE $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional);
    }

    /**
     * ceph osd in
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/osd/{osdid}/in
     * @return In
     */
    public function in(): In
    {
        return new In($this->getPve(), $this->getPathAdditional());
    }

    /**
     * ceph osd out
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/osd/{osdid}/out
     * @return Out
     */
    public function out(): Out
    {
        return new Out($this->getPve(), $this->getPathAdditional());
    }

    /**
     * ceph osd scrub
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/osd/{osdid}/scrub
     * @return Scrub
     */
    public function scrub(): Scrub
    {
        return new Scrub($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Destroy OSD
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/osd/{osdid}
     * @return array|null
     */
    public function delete(): ?array
    {
        return $this->getPve()->getApi()->delete($this->getPathAdditional());
    }


    /**
     * OSD index.
     *
     * HTTP GET `/nodes/{node}/ceph/osd/{osdid}`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/osd/{osdid}
     * Permissions:
     * User: `all`
     * API tokens allowed: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

    /**
     * Get OSD details
     *
     * Path `/nodes/{node}/ceph/osd/{osdid}/metadata`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/osd/{osdid}/metadata
     * @return Metadata
     */
    public function metadata(): Metadata
    {
        return new Metadata($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get OSD volume details
     *
     * Path `/nodes/{node}/ceph/osd/{osdid}/lv-info`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/osd/{osdid}/lv-info
     * @return LvInfo
     */
    public function lvInfo(): LvInfo
    {
        return new LvInfo($this->getPve(), $this->getPathAdditional());
    }

}