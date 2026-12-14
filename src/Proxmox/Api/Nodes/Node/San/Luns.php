<?php

namespace Proxmox\Api\Nodes\Node\San;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;

/**
 * Class Luns
 * @package Proxmox\Api\Nodes\Node\San
 */
class Luns extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'luns/');
    }

    /**
     * List the SAN LUNs of the node with their paths and cached usage.
     *
     * HTTP GET `/nodes/{node}/san/luns`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/nodes/{node}/san/luns
     * Permissions:
     * Check: `["or", ["perm", "/nodes/{node}", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`
     * API tokens allowed: `1`
     * Protected: `1`
     * The API definition declares no parameters beyond the path.
     * @return array|null Decoded JSON data, or null on failure when throw-on-error is off.
     * Return data:
     * - type: `array`
     * - items:
     *   - type: `object`
     *   - properties:
     *     - `by-id` (string, optional)
     *       A path under /dev/disk/by-id that encodes the device's identity and has been
     *       verified to resolve to this device. Absent when no such link could be verified.
     *     - `detail` (string, optional)
     *       The cached signature or usage when usage is 'other'.
     *     - `devpath` (string, required)
     *       The device path.
     *     - `iscsi-lun` (integer, optional)
     *       The number of the LUN on that target.
     *     - `iscsi-target` (string, optional)
     *       An iSCSI target through which this node reaches the LUN; one of them if there are
     *       several.
     *     - `model` (string, optional)
     *     - `multipath` (string, required) enum `none`, `pending`, `storage`, `manual`, `unmanaged`, `native`
     *       How the node manages multipath for the LUN: 'manual' for a map with an explicit
     *       entry, 'storage' for the map of an iSCSI storage with the 'managed-multipath'
     *       option, 'unmanaged' for any other map, 'pending' while a map that an entry, a
     *       storage or the allow-list of the node requests does not exist yet, 'none' without a
     *       map or request, 'native' for the kernel-native multipath of an NVMe namespace.
     *     - `multipath-storage` (string, optional)
     *       The multipath-enabled storage the LUN belongs to, whether or not it also has an
     *       explicit multipath entry.
     *     - `name` (string, optional)
     *       The map alias, when different from its WWID.
     *     - `nvme-nsid` (integer, optional)
     *       The namespace ID within the NVMe subsystem.
     *     - `nvme-subsystem` (string, optional)
     *       The NVMe subsystem NQN.
     *     - `path-list` (array, optional)
     *       The member paths of the device with their state.
     *       - type: `array`
     *         The member paths of the device with their state.
     *       - items:
     *         - type: `object`
     *         - properties:
     *           - `address` (string, optional)
     *             The address of the NVMe controller the path uses, or the portal of the iSCSI session
     *             of the path.
     *           - `ana-state` (string, optional)
     *             The Asymmetric Namespace Access state of the namespace on this path, for example
     *             optimized or inaccessible.
     *           - `checker-state` (string, optional)
     *             The state reported by the multipathd path checker, for example ready, ghost or
     *             faulty.
     *           - `device` (string, required)
     *             The path block device, or the NVMe controller device the path uses.
     *           - `host-wwpn` (string, optional)
     *             The WWPN of the host (initiator) port of Fibre Channel attached paths.
     *           - `state` (string, required)
     *             The device mapper state of the path (for example active or failed), the state of the
     *             NVMe controller (for example live or connecting), or for a LUN without a map the
     *             kernel state of the device (for example running or transport-offline).
     *           - `target-wwpn` (string, optional)
     *             The WWPN of the target port of Fibre Channel attached paths.
     *     - `paths-active` (integer, optional)
     *       The number of active paths whose checker state is ready, ghost, or not reported.
     *       Native NVMe paths count when their controller is live and their ANA state is
     *       optimized, non-optimized, or not reported. A device of a LUN without a map counts
     *       while the kernel reports it as running.
     *     - `paths-expected` (integer, optional)
     *       The number of paths the LUN should have on this node: the highest of the count of
     *       its multipath entry and, for each managed iSCSI storage of the LUN, the number of
     *       its portals. For a namespace of an NVMe over Fabrics storage, the number of its
     *       portals. Absent if no count is known.
     *     - `paths-total` (integer, optional)
     *       The number of paths of a multipath mapped device or of an NVMe namespace attached
     *       through multiple controllers, or the number of SCSI devices of a LUN without a map.
     *     - `serial` (string, optional)
     *     - `size` (integer, optional)
     *       The device size in bytes.
     *     - `state` (string, optional) enum `optimal`, `degraded`, `failed`
     *       The health of the LUN from the state of its paths, when that is known. Absent while
     *       a requested multipath map is missing.
     *     - `transport` (string, optional)
     *       The device transport, for example 'sata', 'sas', 'usb', 'fc', 'iscsi', 'nvme',
     *       'nvme-fc', or 'nvme-tcp'.
     *     - `usage` (string, required) enum `unused`, `lvm`, `other`
     *       The usage indicated by cached device metadata.
     *     - `used-by-guest` (integer, optional)
     *       The ID of the virtual machine that this process belongs to. Only returned with the
     *       VM.Audit privilege on it.
     *     - `used-by-process` (string, optional)
     *       A process of the node that has the LUN, one of its paths or a partition open for
     *       writing, as PID followed by the command name in parentheses. A guest shows up like
     *       this if it has the LUN as disk by its device path or from a third-party storage
     *       plugin.
     *     - `used-by-storage` (string, optional)
     *       The storage that uses the LUN: as its base volume or through the volume group on it,
     *       or as an iSCSI or NVMe over Fabrics storage that serves the LUNs of its target or
     *       subsystem as images.
     *     - `vendor` (string, optional)
     *     - `vgname` (string, optional)
     *       The name of the LVM volume group the device belongs to.
     *     - `wwid` (string, required)
     *       The LUN WWID.
     */
    public function get(): ?array
    {
        return $this->getPve()->getApi()->get($this->getPathAdditional());
    }

}
