<?php

namespace Proxmox\Api\Nodes\Node\Ceph\Osd\OsdId;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Metadata
 * @package Proxmox\Api\Nodes\Node\Ceph\Osd\OsdId
 */
class Metadata extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'metadata/');
    }

    /**
     * Get OSD details
     *
     * HTTP GET `/nodes/{node}/ceph/osd/{osdid}/metadata`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/ceph/osd/{osdid}/metadata
     * Permissions:
     * Check: `["perm", "/", ["Sys.Audit"], "any", 1]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `object`
     * - properties:
     *   - `devices` (array, required)
     *     Array containing data about devices
     *     - type: `array`
     *       Array containing data about devices
     *     - items:
     *       - type: `object`
     *       - properties:
     *         - `dev_node` (string, required)
     *           Device node
     *         - `device` (string, required) enum `block`, `db`, `wal`
     *           Kind of OSD device
     *         - `physical_device` (string, required)
     *           Underlying physical device(s) used by this OSD device (comma- or space-joined when
     *           multiple).
     *         - `size` (integer, required)
     *           Size of the OSD device in bytes.
     *         - `support_discard` (boolean, required)
     *           Whether the underlying physical device supports discard/TRIM.
     *         - `type` (string, required)
     *           Type of device. For example, hdd or ssd
     *   - `osd` (object, required)
     *     General information about the OSD
     *     - type: `object`
     *       General information about the OSD
     *     - properties:
     *       - `back_addr` (string, required)
     *         Address and port used to talk to other OSDs.
     *       - `encrypted` (boolean, required)
     *         Whether the OSD is encrypted with LUKS via dm-crypt.
     *       - `front_addr` (string, required)
     *         Address and port used to talk to clients and monitors.
     *       - `hb_back_addr` (string, required)
     *         Heartbeat address and port for other OSDs.
     *       - `hb_front_addr` (string, required)
     *         Heartbeat address and port for clients and monitors.
     *       - `hostname` (string, required)
     *         Name of the host containing the OSD.
     *       - `id` (integer, required)
     *         ID of the OSD.
     *       - `mem_usage` (integer, required)
     *         Proportional set size (PSS) memory usage of the OSD daemon process in bytes; 0 when
     *         the process is not running.
     *       - `osd_data` (string, required)
     *         Path to the OSD's data directory.
     *       - `osd_objectstore` (string, required)
     *         The type of object store used.
     *       - `pid` (integer, optional)
     *         OSD process ID; absent if the systemd unit for this OSD is not currently running.
     *       - `version` (string, required)
     *         Ceph version of the OSD service.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
