# PVE 9.3 API gap for this client

This is a gap list only. It does not add client methods.

The tree at this commit is the statio fork of the MrKampf Proxmox VE PHP client. The Composer package is still `mrkampf/proxmox-ve` 0.5.3, and `composer.json` still points issues and source at `https://github.com/MrKampf/proxmoxVE`. Path classes carry a 2021 copyright to Daniel Engelschalk. The large path-class update landed on 11 October 2022, after PVE 7.2 (4 May 2022) and before PVE 7.3 (22 November 2022). Later commits on this fork add logging, opt-in errors, request options, a QEMU reset call, and a migrate-path rename. They do not regenerate the API tree.

The client exposes six roots from both `Proxmox\API` and `Proxmox\PVE`: `/access`, `/cluster`, `/nodes`, `/pools`, `/storage`, and `/version`. Each path segment is a class. HTTP verbs are `get`, `post`, `put`, and `delete`, each taking an untyped `array $params` and returning `?array`. A new endpoint needs a new class and verb method. A new parameter on an endpoint the class already calls does not, because the array is forwarded as-is.

Counted by HTTP method plus path, with `{placeholders}` treated as equal:

| Published API viewer | Methods | Methods this tree can call |
| --- | ---: | ---: |
| pve-docs 7.2-5 | 528 | 495 |
| pve-docs 7.4-2 | 540 | 495 |
| pve-docs 8.4.2 (last 8.x viewer) | 605 | 487 |
| pve-docs 9.0.9 (last 9.0 viewer) | 646 | 486 |
| pve-docs 9.1.5 | 667 | 486 |
| pve-docs 9.2.23 and 9.3.1 | 716 | 486 |

So 230 of the 716 PVE 9.3 methods have no matching call. 112 of those 230 are absent from the PVE 8.4 viewer. The other 118 were already published by 8.4.2. Of those 118, 33 are in the 7.2-5 viewer, 12 first appear in the 7.4-2 viewer, and 73 first appear in the 8.4.2 viewer.

## Sources and limits

Method and path facts below come from `usr/share/pve-docs/api-viewer/apidoc.js` (`const apiSchema`) inside these packages on `download.proxmox.com`:

- `pve-docs` 7.2-5 and 7.4-2 (bullseye, `pve-no-subscription`)
- `pve-docs` 8.4.2 (bookworm), the last 8.x documentation package. The bookworm index still lists `pve-manager` through 8.4.21. Those later manager builds were not unpacked. An endpoint added only there, without a docs rebuild, is not in this diff.
- `pve-docs` 9.0.4 and 9.0.9, 9.1.5, 9.2.23, and 9.3.1 (trixie)

`apidoc.js` in `pve-docs` 9.2.23 and `pve-docs` 9.3.1 is the same file (SHA-256 `172b34839ab65da9e57df6f7738f6cb0aae44f4ebaff683cd987348708304ea2`). The 9.3.1 viewer adds no path, method, parameter name, permission block, or description that 9.2.23 does not already have. Behavior described in the 9.3 release notes is cited from the roadmap, and marked when the viewer does not show a separate 9.3 schema change.

Release notes are the [Proxmox VE roadmap](https://pve.proxmox.com/wiki/Roadmap) as fetched for this pass. Dates used below are the ones that page gives: 8.4 on 9 April 2025, 9.0 on 5 August 2025, 9.1 on 19 November 2025, 9.2 on 21 May 2026, 9.3 on 25 November 2026. The stability rules are the [Proxmox VE API](https://pve.proxmox.com/wiki/Proxmox_VE_API) page: within a major version, Proxmox treats a removed path, a moved path, a removed parameter, or a non-null return type change as breaking. Adding a path, a parameter, or a return property is not.

"First published" below means the last `pve-docs` package of that minor (9.0.9, not the earlier 9.0.4). 9.0.4 has 617 methods; 9.0.9 has 646. HA rules, bulk guest actions, and the OCI pull endpoint are in 9.0.9 and absent from 9.0.4.

Some viewer descriptions are reused across methods on the same node (several fabric index nodes all say "SDN Fabrics Index", and the fabric DELETE description says "Add a fabric"). Those strings are quoted from the viewer as published.

Anything not in these packages or the roadmap is marked unconfirmed.

## Highest-impact gaps for a cluster moving from 8.x to 9.3

These are the changes that affect an existing caller, or that a 9.3 cluster uses and this client cannot reach. Section [New endpoints since PVE 8.4](#new-endpoints-since-pve-84) lists every new method. Section [Already missing on PVE 8.4](#already-missing-on-pve-84) lists the older holes, which still matter on 9.3.

1. **Guest agent privileges changed in 9.0.** The 9.0 known issues say the `VM.Monitor` privilege is dropped. In the 8.4.2 viewer, guest-agent calls such as `GET /nodes/{node}/qemu/{vmid}/agent/exec-status` and `POST .../agent/exec` require `VM.Monitor` on `/vms/{vmid}`. In the 9.0.9 viewer those same calls require `VM.GuestAgent.*` privileges (`VM.GuestAgent.Unrestricted`, `Audit`, `FileRead`, `FileWrite`, `FileSystemMgmt`, or `VM.PowerMgmt`, depending on the command). The QEMU monitor (`POST .../qemu/{vmid}/monitor`) moves from `VM.Monitor` to `Sys.Audit` or `Sys.Modify`. `GET /access/roles/{roleid}` no longer returns `VM.Monitor` and does return the `VM.GuestAgent.*` set. The client methods are unchanged; tokens and custom roles that only had `VM.Monitor` fail after the upgrade. The 9.0 notes say `pve8to9` detects affected roles.

2. **Replication permission changed.** The 9.0 known issues say creating, editing, removing, and scheduling replication jobs requires `VM.Replicate` on `/vms/<vmid>`. The 9.0.4 viewer still documents `Datastore.Allocate` on `/storage` for `POST /cluster/replication`. The 9.1.5 viewer documents `VM.Replicate`. `VM.Replicate` is also a new property of the role read in 9.1.5. The client already wraps the replication paths, except `POST /nodes/{node}/replication/{id}/schedule_now`, which it sends to `.../log` (see [Wiring](#wiring-the-tree-already-has-but-the-url-or-verb-is-wrong)).

3. **GlusterFS is gone in 9.0.** The 9.0 known issues say support is dropped. `GET /nodes/{node}/scan/glusterfs` is in the 7.2, 7.4, and 8.4 viewers and absent from 9.0.4 onward. The client still has `nodes()->node($n)->scan()->glusterfs()`. The storage type enum loses `glusterfs` by 9.0.9. The 9.2.23 storage create/update schema is a per-type `oneOf` and has no glusterfs branch. `nvmeof` is added. Gluster-only parameters (`volume`, `transport`, `server2`) leave with that type.

4. **`maxfiles` leaves the backup API.** The 9.0 known issues say `maxfiles` was removed after being deprecated since PVE 7. The 8.4.2 and 9.0.9 and 9.1.5 viewers still list `maxfiles` on `POST /nodes/{node}/vzdump`. The 9.2.23 viewer does not. `notification-policy` and `notification-target` are already absent from that vzdump POST in 9.0.9; 8.4.2 marks them deprecated. The same three names leave `POST`/`PUT /cluster/backup` and the `GET /nodes/{node}/vzdump/defaults` return value by 9.2.23. Callers should send `prune-backups`. The client forwards whatever array it is given, so it does not need a new method, and it will happily send the removed keys.

5. **Guest identity, in the 9.2.23 viewer and described in the 9.3 notes.** `uid` is a return property on guest configuration, `GET .../status/current`, and `GET /cluster/resources`: "Random identifier of the guest, kept across restores and migrations and independent of the VMID." `GET /cluster/status` gains `cluster-id`. Restore accepts `allow-identity-mismatch` (default 0). Migrate accepts `skip-config-check` (default 0) and can return `guest-identity-unsupported`. The 9.3 roadmap (25 November 2026) says existing guests receive a `uid` the first time a 9.3 node writes their configuration, and that `force` alone does not allow restoring one guest over another. The client has no typed field for `uid`; callers read it from the existing config, status, and resources payloads.

6. **HA rules, SAN, and notifications are unreachable.** The client has HA groups, status, and resources. It has no `/cluster/ha/rules`, no `arm-ha` / `disarm-ha`, and no `PUT /nodes/{node}/maintenance`. It has no `/cluster/san`, `/cluster/multipath`, or `/nodes/{node}/san`. It has no `/cluster/notifications` (present since 8.4) and no `/cluster/mapping` for PCI, USB, and directory mappings (present since 8.4). It has no `/plugins` root, which the 9.2.23 viewer adds for storage-plugin metadata. A 9.3 cluster that uses the SAN view, notification matchers, or resource mappings cannot be driven through this tree.

7. **Privileged container create.** The 9.0 known issues say creating a privileged container now requires `Sys.Modify`. The 9.3 viewer description on `POST /nodes/{node}/lxc` includes that check. The client method is unchanged.

8. **Remote migration needs more privileges.** In 8.4.2, `POST .../qemu/{vmid}/remote_migrate` and the LXC equivalent require `VM.Migrate`. In 9.3.1 they require `VM.Migrate`, `VM.Audit`, and `VM.Config.Disk`, plus `VM.Allocate` when `delete` is set. The client does not wrap `remote_migrate` at all (it has been in the viewer since 7.2-5).

## How a new path should be added

Match the current tree: one class per segment, a camelCase method for the segment (`bulk-action` becomes `bulkAction()`, class `BulkAction`; `schedule_now` becomes `scheduleNow()`), a string argument for each `{param}`, and `get` / `post` / `put` / `delete` on the class that owns that URL. Both `API` and `PVE` need a new root method when the path is a new top-level (`plugins()`).

Index nodes that only list children still need a class even when the viewer gives them no HTTP method of their own.

## New endpoints since PVE 8.4

112 methods, 0 of them in `pve-docs` 8.4.2, all of them in `pve-docs` 9.3.1. None are unique to 9.3.1 versus 9.2.23. The client has no class that calls any of these URLs.

### Cluster and node SDN

Fabrics, the SDN lock, and rollback are in the 9.0.9 viewer. Prefix lists, route maps, and the dry run are in the 9.1.5 viewer. The client `Cluster\Sdn` class has controllers, DNS, IPAMs, vnets, and zones. It needs `fabrics()`, `lock()`, `rollback()`, `dryRun()`, `prefixLists()`, and `routeMaps()`, and the node `Sdn` class needs fabric, vnet, bridge, and VRF status.

| First in | Methods | Path | Viewer description |
| --- | --- | --- | --- |
| 9.0.9 | GET | `/cluster/sdn/fabrics` | SDN Fabrics Index |
| 9.0.9 | GET | `/cluster/sdn/fabrics/all` | SDN Fabrics Index |
| 9.0.9 | GET, POST | `/cluster/sdn/fabrics/fabric` | SDN Fabrics Index |
| 9.0.9 | DELETE, GET, PUT | `/cluster/sdn/fabrics/fabric/{id}` | Add a fabric |
| 9.0.9 | GET | `/cluster/sdn/fabrics/node` | SDN Fabrics Index |
| 9.0.9 | GET, POST | `/cluster/sdn/fabrics/node/{fabric_id}` | SDN Fabrics Index |
| 9.0.9 | DELETE, GET, PUT | `/cluster/sdn/fabrics/node/{fabric_id}/{node_id}` | Add a node |
| 9.0.9 | DELETE, POST | `/cluster/sdn/lock` | Release global lock for SDN configuration |
| 9.0.9 | POST | `/cluster/sdn/rollback` | Rollback pending changes to SDN configuration |
| 9.0.9 | GET | `/nodes/{node}/sdn/fabrics/{fabric}` | Directory index for SDN fabric status |
| 9.0.9 | GET | `/nodes/{node}/sdn/fabrics/{fabric}/interfaces` | Interfaces for a fabric; empty if this node is not part of it |
| 9.0.9 | GET | `/nodes/{node}/sdn/fabrics/{fabric}/neighbors` | Neighbors for a fabric; empty if this node is not part of it |
| 9.0.9 | GET | `/nodes/{node}/sdn/fabrics/{fabric}/routes` | Routes for a fabric |
| 9.0.9 | GET | `/nodes/{node}/sdn/vnets/{vnet}` | (viewer description empty) |
| 9.0.9 | GET | `/nodes/{node}/sdn/vnets/{vnet}/mac-vrf` | MAC VRF for a VNet in an EVPN zone |
| 9.0.9 | GET | `/nodes/{node}/sdn/zones/{zone}/bridges` | Bridges (vnets) in a zone and their member ports |
| 9.0.9 | GET | `/nodes/{node}/sdn/zones/{zone}/ip-vrf` | IP VRF of an EVPN zone |
| 9.1.5 | GET | `/cluster/sdn/dry-run` | Difference between current and pending SDN configuration |
| 9.1.5 | GET, POST | `/cluster/sdn/prefix-lists` | List prefix lists |
| 9.1.5 | DELETE, GET, PUT | `/cluster/sdn/prefix-lists/{id}` | Delete prefix list |
| 9.1.5 | GET, POST | `/cluster/sdn/prefix-lists/{id}/entries` | List prefix list entries |
| 9.1.5 | DELETE, GET, PUT | `/cluster/sdn/prefix-lists/{id}/entries/{url_seq}` | Delete prefix list entry |
| 9.1.5 | GET | `/cluster/sdn/route-maps` | List route maps |
| 9.1.5 | GET, POST | `/cluster/sdn/route-maps/entries` | Lists all route map entries |
| 9.1.5 | GET | `/cluster/sdn/route-maps/entries/{route-map-id}` | Entries for one route map |
| 9.1.5 | DELETE, GET, PUT | `/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}` | Delete route map entry |

The 9.2 roadmap describes WireGuard and BGP fabrics, route redistribution, and IPv6 underlay. Those show up in the schema as the prefix-list and route-map paths above, plus parameters on fabric and zone writes. This pass did not enumerate every new optional fabric parameter. The 9.3 roadmap says simple zones can use a dedicated VRF and custom static routes, and that WireGuard fabrics report interface and peer status. Static-route writes add a `Sys.Modify` requirement on the zone's nodes; that text is on the zone POST, PUT, and DELETE permission blocks in the 9.3.1 viewer. No separate 9.3-only path exists for it.

### HA

The client already wraps `/cluster/ha/groups`, `/cluster/ha/resources`, and `/cluster/ha/status`. Groups are still in the 9.3.1 viewer. Rules are additional.

| First in | Methods | Path | Viewer description |
| --- | --- | --- | --- |
| 9.0.9 | GET, POST | `/cluster/ha/rules` | Get HA rules |
| 9.0.9 | DELETE, GET, PUT | `/cluster/ha/rules/{rule}` | Delete HA rule |
| 9.1.5 | POST | `/cluster/ha/status/arm-ha` | Re-arm the HA stack after it was disarmed |
| 9.1.5 | POST | `/cluster/ha/status/disarm-ha` | Disarm the HA stack and release watchdogs cluster-wide |
| 9.2.23 | PUT | `/nodes/{node}/maintenance` | Enable or disable node maintenance mode. Currently this only requests HA node maintenance mode |

The 9.0 notes call rules the affinity mechanism (node affinity and resource affinity). The 9.2 notes describe `disarm-ha` and `arm-ha` for cluster-wide maintenance without fencing. The 9.3 notes say the same maintenance mode is editable in the UI. The API path for the node flag is the PUT above.

### SAN, multipath, and NVMe-oF

All of these are first in the 9.2.23 viewer. The 9.3 notes describe them as the guided shared-LVM and multipath setup. The client has iSCSI and LVM scan helpers from the 7.2 era and no SAN tree. `POST /storage` gains an `nvmeof` type; `portals` and `subsysnqn` are required on that branch only.

| Methods | Path | Viewer description |
| --- | --- | --- |
| GET | `/cluster/san` | Directory index |
| GET | `/cluster/san/status` | Per-node initiator names and multipath health of each LUN |
| GET | `/cluster/multipath` | Directory index |
| GET, PUT | `/cluster/multipath/overrides` | Verbatim `multipath.conf` override sections |
| GET, POST | `/cluster/multipath/wwid` | Explicit multipath entries, alias, and per-LUN settings |
| DELETE, GET, PUT | `/cluster/multipath/wwid/{wwid}` | Remove an explicit multipath entry |
| GET | `/nodes/{node}/san` | Directory index |
| GET | `/nodes/{node}/san/iscsi` | Node iSCSI index |
| GET | `/nodes/{node}/san/iscsi/status` | iSCSI initiator identity and availability |
| GET | `/nodes/{node}/san/iscsi/target` | iSCSI targets, sessions, and devices |
| GET | `/nodes/{node}/san/luns` | SAN LUNs with paths and cached usage |
| GET | `/nodes/{node}/san/nvmeof` | Node NVMe-oF index |
| GET | `/nodes/{node}/san/nvmeof/status` | NVMe host identity and `nvme-cli` availability |
| GET | `/nodes/{node}/san/nvmeof/controller` | Connected NVMe-oF controllers |
| DELETE | `/nodes/{node}/san/nvmeof/controller/{controller}` | Disconnect one controller when another usable path remains |
| GET | `/nodes/{node}/scan/nvmeof` | NVMe/TCP subsystems offered to this node by a discovery controller |

### QEMU, LXC, bulk guest actions, OCI

| First in | Methods | Path | Viewer description |
| --- | --- | --- | --- |
| 9.0.9 | GET | `/cluster/bulk-action` | List resource types |
| 9.0.9 | GET | `/cluster/bulk-action/guest` | Bulk action index |
| 9.0.9 | POST | `/cluster/bulk-action/guest/start` | Bulk start or resume guests |
| 9.0.9 | POST | `/cluster/bulk-action/guest/shutdown` | Bulk shutdown guests |
| 9.0.9 | POST | `/cluster/bulk-action/guest/suspend` | Bulk suspend guests |
| 9.0.9 | POST | `/cluster/bulk-action/guest/migrate` | Bulk migrate guests |
| 9.0.9 | GET | `/nodes/{node}/lxc/{vmid}/migrate` | Preconditions for migration |
| 9.0.9 | GET | `/nodes/{node}/capabilities/qemu/cpu-flags` | VM-specific CPU flags; empty list on aarch64 |
| 9.0.9 | GET | `/nodes/{node}/capabilities/qemu/migration` | Node QEMU migration capabilities. Requires `Sys.Audit` on `/nodes/<node>` |
| 9.0.9 | POST | `/nodes/{node}/qemu/{vmid}/dbus-vmstate` | Control the dbus-vmstate helper for a running VM |
| 9.0.9 | GET | `/nodes/{node}/query-oci-repo-tags` | Tags for an OCI repository reference |
| 9.0.9 | POST | `/nodes/{node}/storage/{storage}/oci-registry-pull` | Pull an OCI image from a registry |
| 9.1.5 | GET | `/nodes/{node}/storage/{storage}/identity` | Identity of this storage instance |
| 9.2.23 | GET | `/cluster/qemu` | Cluster-wide QEMU index |
| 9.2.23 | GET | `/cluster/qemu/cpu-flags` | CPU flags; implemented for x86_64, empty on aarch64 |
| 9.2.23 | GET, POST | `/cluster/qemu/custom-cpu-models` | Custom CPU models visible to the user |
| 9.2.23 | DELETE, GET, PUT | `/cluster/qemu/custom-cpu-models/{cputype}` | Delete a custom CPU model |
| 9.2.23 | GET | `/nodes/{node}/qemu/{vmid}/agent/get-cpustats` | Guest agent `get-cpustats` |
| 9.2.23 | GET | `/nodes/{node}/qemu/{vmid}/agent/get-disks` | Guest agent `get-disks` |
| 9.2.23 | GET | `/nodes/{node}/qemu/{vmid}/agent/get-diskstats` | Guest agent `get-diskstats` |
| 9.2.23 | GET | `/nodes/{node}/qemu/{vmid}/agent/get-load` | Guest agent `get-load` |

The client already wraps the older guest-agent commands (`exec`, `file-read`, `get-osinfo`, and the rest of that 7.2 set). The four `get-*` commands above are new siblings and need the same style of class under `Qemu\VmId\Agent`. Custom CPU models are a new `cluster()->qemu()` tree. The 9.2 notes also say the CPU-flag list is per node; that is `.../capabilities/qemu/cpu-flags`.

`snapshot-as-volume-chain` is a storage property in the 9.2.23 viewer (default 0) and absent from 8.4.2. The 9.0 notes introduce it as a technology preview on thick LVM. The 9.3 notes say it is production-ready on thick LVM. The client posts it through the existing storage create/update methods; it does not need a new path.

### Ceph

| First in | Methods | Path | Viewer description |
| --- | --- | --- | --- |
| 9.2.23 | GET | `/cluster/ceph/health-mute` | Currently muted Ceph health checks |
| 9.2.23 | PUT | `/cluster/ceph/health-mute/{code}` | Mute or unmute a check. A muted check stays visible and stops affecting cluster status |
| 9.2.23 | POST | `/cluster/ceph/restart-bulk` | Cluster-wide rolling restart of daemons of a given type |
| 9.2.23 | POST | `/nodes/{node}/ceph/restart-bulk` | Rolling OSD restart on this node |
| 9.2.23 | DELETE | `/nodes/{node}/ceph/fs/{name}` | Destroy a CephFS. Refuses while a non-disabled `cephfs` storage still references it |
| 9.2.23 | GET | `/nodes/{node}/ceph/releases` | Known Ceph releases and which ones this node can install |

The 9.3 notes add Ceph Umbrella 21.2 as a technology preview beside Tentacle 20.2.5. The viewer has no separate Umbrella path beyond `.../ceph/releases`.

### Node logs, APT history, access log, plugins, VNC ticket

| First in | Methods | Path | Viewer description |
| --- | --- | --- | --- |
| 9.0.9 | POST | `/access/vncticket` | Verify a VNC authentication ticket |
| 9.2.23 | GET | `/nodes/{node}/access-log` | Page of the `pveproxy` and `spiceproxy` API access log, including rotated copies |
| 9.2.23 | GET | `/nodes/{node}/access-log/stats` | Counts for that log over a time range, defaulting to the last day |
| 9.2.23 | GET | `/nodes/{node}/apt/history` | Past APT transactions, newest first |
| 9.2.23 | GET | `/nodes/{node}/apt/installed-changelog` | Debian changelog shipped by an installed package |
| 9.2.23 | GET | `/nodes/{node}/apt/termlog` | Terminal output of a past APT transaction |
| 9.2.23 | GET | `/nodes/{node}/apt/transaction-changelogs` | Changelog entries for the package changes in a past transaction |
| 9.2.23 | GET | `/nodes/{node}/apt/update-changelogs` | Changelog entries for pending updates, grouped by source package |
| 9.2.23 | GET | `/plugins` | Directory index |
| 9.2.23 | GET | `/plugins/storage` | Directory index |
| 9.2.23 | GET | `/plugins/storage/plugin` | Storage plugins and their metadata |
| 9.2.23 | GET | `/plugins/storage/plugin/{type}` | Metadata for one storage plugin |

`/plugins` is a new root, alongside `access()` and `cluster()`. The 9.3 notes say third-party storage plugins can be added and edited in the UI. The viewer exposes plugin metadata, not a new create-storage path; create remains `POST /storage`, now branched per type.

## Already missing on PVE 8.4

These 118 methods are in the 8.4.2 viewer (many since 7.2-5) and still in the 9.3.1 viewer, and no call in this tree hits that URL. A 9.3 client that only adds the section above is still short of the 8.x API. Rows marked **miswired** have a class that was meant for that endpoint; the URL or verb it builds is different. See [Wiring](#wiring-the-tree-already-has-but-the-url-or-verb-is-wrong).

### Notifications (all in 8.4.2)

No notification class exists. The 9.3 notes add nested matcher rules and a "match if only one sub-rule matches" type. That is a change to matcher configuration on the endpoints below, which this client cannot call. The 9.2.23 and 9.3.1 viewers are identical, so the nested-rule shape is not a further schema delta inside 9.3.1.

| Methods | Path |
| --- | --- |
| GET | `/cluster/notifications` |
| GET | `/cluster/notifications/endpoints` |
| GET, POST | `/cluster/notifications/endpoints/gotify` |
| DELETE, GET, PUT | `/cluster/notifications/endpoints/gotify/{name}` |
| GET, POST | `/cluster/notifications/endpoints/sendmail` |
| DELETE, GET, PUT | `/cluster/notifications/endpoints/sendmail/{name}` |
| GET, POST | `/cluster/notifications/endpoints/smtp` |
| DELETE, GET, PUT | `/cluster/notifications/endpoints/smtp/{name}` |
| GET, POST | `/cluster/notifications/endpoints/webhook` |
| DELETE, GET, PUT | `/cluster/notifications/endpoints/webhook/{name}` |
| GET | `/cluster/notifications/matcher-fields` |
| GET | `/cluster/notifications/matcher-field-values` |
| GET, POST | `/cluster/notifications/matchers` |
| DELETE, GET, PUT | `/cluster/notifications/matchers/{name}` |
| GET | `/cluster/notifications/targets` |
| POST | `/cluster/notifications/targets/{name}/test` |

### Resource mappings (all in 8.4.2)

PCI, USB, and directory mappings. The 9.3 viewer filters custom CPU models and mediated PCI devices by `Mapping.Audit`, `Mapping.Use`, or `Mapping.Modify` on `/mapping/pci/<id>` or `/mapping/cpu/<name>`. `Sys.Audit` on `/nodes` still sees every custom CPU model.

| Methods | Path |
| --- | --- |
| GET | `/cluster/mapping` |
| GET, POST | `/cluster/mapping/pci` |
| DELETE, GET, PUT | `/cluster/mapping/pci/{id}` |
| GET, POST | `/cluster/mapping/usb` |
| DELETE, GET, PUT | `/cluster/mapping/usb/{id}` |
| GET, POST | `/cluster/mapping/dir` |
| DELETE, GET, PUT | `/cluster/mapping/dir/{id}` |

### Ceph configuration and pools

`/nodes/{node}/ceph/pools` (plural) exists in the 7.2-5 and 7.4-2 viewers and not in 8.4.2. The 8.4 path is `/nodes/{node}/ceph/pool` (singular). The client still builds the plural path, so pool list, create, read, update, and delete do not reach 8.x or 9.3. Config reads moved from `/nodes/{node}/ceph/config` and `.../configdb` (7.2 and 7.4 only) to the `cfg` paths below.

| Since | Methods | Path | Notes |
| --- | --- | --- | --- |
| 7.4 | GET, POST | `/nodes/{node}/ceph/pool` | **miswired** (client calls `.../ceph/pools`) |
| 7.4 | DELETE, GET, PUT | `/nodes/{node}/ceph/pool/{name}` | **miswired** |
| 7.4 | GET | `/nodes/{node}/ceph/pool/{name}/status` | no class |
| 7.4 | GET | `/nodes/{node}/ceph/cfg` | replaces `.../ceph/config` |
| 7.4 | GET | `/nodes/{node}/ceph/cfg/db` | replaces `.../ceph/configdb` |
| 7.4 | GET | `/nodes/{node}/ceph/cfg/raw` | raw `ceph.conf` |
| 8.4 | GET | `/nodes/{node}/ceph/cfg/value` | one value from `ceph.conf` or the mon config DB |
| 7.2 | GET | `/nodes/{node}/ceph/cmd-safety` | no class |
| 7.4 | GET | `/nodes/{node}/ceph/osd/{osdid}` | index only; in/out/scrub exist |
| 7.4 | GET | `/nodes/{node}/ceph/osd/{osdid}/lv-info` | no class |
| 7.4 | GET | `/nodes/{node}/ceph/osd/{osdid}/metadata` | no class |
| 7.2 | GET, PUT | `/cluster/ceph/flags` | **miswired** (extra id segment) |
| 7.2 | GET, PUT | `/cluster/ceph/flags/{flag}` | **miswired** |

### SDN firewall, IPAM status, and zone content

The client can configure vnets, subnets, zones, controllers, DNS, and IPAMs. It does not wrap vnet firewall or IP mappings. `nodes()->node($n)->sdn()->zones()->zone($z)` is typed as the cluster zone class, which has no `content()` method. The node class `Nodes\Node\Sdn\Zones\Zone` exists and is never constructed, so `GET .../sdn/zones/{zone}/content` is unreachable. Node zone GET itself does match, because the cluster zone class does not append another segment. Node zone PUT and DELETE do not exist in the 9.3 viewer; calling them hits a URL the node does not publish.

| Since | Methods | Path |
| --- | --- | --- |
| 8.4 | GET | `/cluster/sdn/ipams/{ipam}/status` |
| 8.4 | GET | `/cluster/sdn/vnets/{vnet}/firewall` |
| 8.4 | GET, PUT | `/cluster/sdn/vnets/{vnet}/firewall/options` |
| 8.4 | GET, POST | `/cluster/sdn/vnets/{vnet}/firewall/rules` |
| 8.4 | DELETE, GET, PUT | `/cluster/sdn/vnets/{vnet}/firewall/rules/{pos}` |
| 8.4 | DELETE, POST, PUT | `/cluster/sdn/vnets/{vnet}/ips` |
| 7.2 | GET | `/nodes/{node}/sdn/zones/{zone}/content` (**miswired**) |

### Jobs, ACME plugins, metrics export

| Since | Methods | Path |
| --- | --- | --- |
| 7.2 | GET | `/cluster/jobs` |
| 7.2 | GET | `/cluster/jobs/schedule-analyze` |
| 8.4 | GET | `/cluster/jobs/realm-sync` |
| 8.4 | DELETE, GET, POST, PUT | `/cluster/jobs/realm-sync/{id}` |
| 7.2 | GET, POST | `/cluster/acme/plugins` |
| 7.2 | DELETE, GET, PUT | `/cluster/acme/plugins/{id}` |
| 8.4 | GET | `/cluster/acme/meta` |
| 8.4 | GET | `/cluster/metrics/export` |

`GET /cluster/metrics/export` drops the `protected` flag between 8.4.2 and 9.3.1. The client has the metrics server CRUD and not this export.

The ACME plugin `api` enum in 9.3.1 no longer lists `hetzner` or `linode` and adds a long set of DNS providers, including `hetznercloud`. That is a parameter enum change on `POST /cluster/acme/plugins` and `PUT /cluster/acme/plugins/{id}`, which the client also does not wrap.

### QEMU and LXC calls present since 7.2

| Since | Methods | Path | Notes |
| --- | --- | --- | --- |
| 7.2 | POST | `/nodes/{node}/qemu/{vmid}/remote_migrate` | no class. Privilege set widened by 9.3.1 |
| 7.2 | POST | `/nodes/{node}/lxc/{vmid}/remote_migrate` | no class |
| 7.2 | POST | `/nodes/{node}/qemu/{vmid}/mtunnel` | migration tunnel, internal |
| 7.2 | GET | `/nodes/{node}/qemu/{vmid}/mtunnelwebsocket` | internal |
| 7.2 | POST | `/nodes/{node}/lxc/{vmid}/mtunnel` | internal |
| 7.2 | GET | `/nodes/{node}/lxc/{vmid}/mtunnelwebsocket` | internal |
| 7.2 | POST | `/nodes/{node}/qemu/{vmid}/spiceproxy` | **miswired** (`spiceProxy`) |
| 7.2 | POST | `/nodes/{node}/lxc/{vmid}/spiceproxy` | **miswired** |
| 8.4 | GET | `/nodes/{node}/lxc/{vmid}/interfaces` | addresses on one interface |
| 7.2 | POST | `/nodes/{node}/replication/{id}/schedule_now` | **miswired** (posts to `.../log`) |

### Disks, storage, backup, access, pools

| Since | Methods | Path | Notes |
| --- | --- | --- | --- |
| 7.2 | DELETE | `/nodes/{node}/disks/directory/{name}` | create exists; delete does not |
| 7.2 | DELETE | `/nodes/{node}/disks/lvm/{name}` | same |
| 7.2 | DELETE | `/nodes/{node}/disks/lvmthin/{name}` | same |
| 7.2 | DELETE | `/nodes/{node}/disks/zfs/{name}` | same |
| 7.2 | GET | `/nodes/{node}/storage/{storage}/file-restore/list` | **miswired** |
| 7.2 | GET | `/nodes/{node}/storage/{storage}/file-restore/download` | **miswired** |
| 8.4 | GET | `/nodes/{node}/storage/{storage}/import-metadata` | ESXi and similar import parameters |
| 7.2 | GET | `/nodes/{node}/vzdump/extractconfig` | **miswired** (`extraconfig`) |
| 7.2 | GET | `/access/permissions` | **miswired** (`permission`) |
| 8.4 | PUT | `/access/users/{userid}/unlock-tfa` | no class |
| 8.4 | DELETE, PUT | `/pools` | id-scoped pool methods exist; these two are on the collection |
| 7.2 | GET | `/nodes/{node}/services/{service}/state` | **miswired** (client POSTs) |
| 7.2 | GET | `/nodes/{node}/query-url-metadata` | no class |
| 8.4 | POST | `/nodes/{node}/suspendall` | `startall` and `stopall` exist |
| 7.2 | POST | `/nodes/{node}/execute` | client also sends GET and PUT, which the viewer does not list |

## Removals and deprecations

Confirmed absent from the 9.0.9 viewer onward, present in 8.4.2:

- `GET /nodes/{node}/scan/glusterfs`
- storage type `glusterfs`, and the gluster-only parameters `volume`, `transport`, and `server2`

Confirmed absent from the 8.4.2 viewer onward, still called by this tree (they exist in 7.2-5 and 7.4-2):

- `/nodes/{node}/ceph/pools` and `/nodes/{node}/ceph/pools/{name}` (the replacement is `/ceph/pool`)
- `GET /nodes/{node}/ceph/config` and `GET /nodes/{node}/ceph/configdb` (the replacement is `/ceph/cfg/raw` and `/ceph/cfg/db`)
- `POST /access/tfa`

`maxfiles`, `notification-policy`, and `notification-target` are removed as parameters of vzdump and cluster backup jobs by the 9.2.23 viewer, and they disappear from the `GET /nodes/{node}/vzdump/defaults` return. The 9.0 release notes already tell operators to stop using `maxfiles`. The 7.x roadmap had deprecated it in favor of prune settings.

HA groups are still in the 9.3.1 viewer. This pass did not find a viewer description that marks them removed.

The 9.3 roadmap says a consent text set through the API or CLI must be base64-encoded, that an unencoded value is ignored, and that a warning is logged when the datacenter configuration is read. The web UI encodes it. The 9.2.23 and 9.3.1 viewers are byte-identical, so this encoding rule is not visible as a schema change between those two files. Callers that PUT `/cluster/options` should follow the roadmap note. The exact option key was not re-derived beyond that note.

## Behavior, parameters, permissions, and return data

The client does not encode parameter schemas. These changes do not add classes. They change what a call that already exists is allowed to send, what privilege it needs, or what comes back.

Compared on methods that exist in both 8.4.2 and 9.3.1, after expanding `allOf` / `oneOf` so per-storage parameters are not mistaken for deletions:

**Parameters that are actually gone**

- `maxfiles`, `notification-policy`, `notification-target` on `POST /cluster/backup`, `PUT /cluster/backup/{id}`, and `POST /nodes/{node}/vzdump`. The 8.4.2 descriptions already say `maxfiles` is deprecated in favor of `prune-backups`, and that the notification keys are deprecated.

**Parameters that became required only for one storage type**

- `POST /storage` for `type=nvmeof` requires `portals` and `subsysnqn`. Other storage types do not gain those as required fields. `POST /storage` and `PUT /storage/{storage}` changed shape from one flat property list (`additionalProperties: 0`) to `allOf` plus a `oneOf` branch per type (`btrfs`, `cephfs`, `cifs`, `dir`, `esxi`, `iscsi`, `iscsidirect`, `lvm`, `lvmthin`, `nfs`, `nvmeof`, `pbs`, `rbd`, `zfs`, `zfspool`). The HTTP call is still a flat form. The client can keep posting an array.

**Defaults that changed**

- `ostype` on `POST /nodes/{node}/qemu`, `POST .../qemu/{vmid}/config`, and `PUT .../qemu/{vmid}/config` defaults to `other` in the 9.3.1 viewer. The 8.4.2 viewer lists no default.
- `PUT /nodes/{node}/firewall/options`: `enable` defaults to 1, `ndp` defaults to 1 (8.4.2 had `ndp` default 0 and no `enable` default). The same `ndp` default moves to 1 on the QEMU and LXC firewall option PUT. `PUT /cluster/firewall/options` sets `enable` default 0.
- `vxlan-port` on SDN zone create and update defaults to 4789.
- `POST /nodes/{node}/ceph/pool` `add_storages` default text changes from `0; for erasure coded pools: 1` to `0`.

**Permission blocks that changed**, on endpoints the client already calls. Descriptions that only clarify an unchanged check are included when the check path or the privilege list changed.

- Every guest-agent command listed under [Highest-impact](#highest-impact-gaps-for-a-cluster-moving-from-8x-to-93) item 1, plus `fsfreeze-*`, `fstrim`, `ping`, `set-user-password`, `shutdown`, `suspend-*`, `get-fsinfo`, `get-host-name`, `get-time`, `get-timezone`, `get-users`, `get-vcpus`, `get-memory-blocks`, `get-memory-block-info`, `network-get-interfaces`, and `info`.
- `POST .../qemu/{vmid}/monitor`, as in item 1. The 9.3.1 description splits read-only HMP commands from commands that need `Sys.Modify`.
- Replication create, update, delete, and `schedule_now`, as in item 2.
- Certificate ACME and custom certificate DELETE, POST, and PUT move from `Sys.Modify` on `/nodes/{node}` to `Sys.Modify` on `/nodes/{node}/certificates`.
- `GET /nodes/{node}/apt/update` accepts `Sys.Audit` or `Sys.Modify` (8.4.2 required `Sys.Modify`).
- `GET /nodes/{node}/vzdump/extractconfig` accepts `Datastore.Allocate` on the backup storage, or both `VM.Backup` on the guest and `Datastore.AllocateSpace` on the storage. 8.4.2 required the guest permission and `Datastore.AllocateSpace`.
- `GET /nodes/{node}/storage/{storage}/prunebackups` is described as `Datastore.Allocate` on the storage, or `Datastore.AllocateSpace` plus `VM.Backup` when a VMID is passed.
- `GET /cluster/log` says the user needs `Sys.Syslog` on `/` to receive all log lines.
- `GET /nodes/{node}/capabilities/qemu/cpu` filters custom models by mapping privileges, with `Sys.Audit` on `/nodes` still seeing all of them.
- `GET /nodes/{node}/hardware/pci/{pci-id-or-mapping}/mdev` allows `Mapping.Use`, `Mapping.Modify`, or `Mapping.Audit` on `/mapping/pci/<id>` for a mapping id.
- Token create and update descriptions say that a token for another user, or a token without privilege separation, also needs `Realm.AllocateUser` and `Permissions.Modify`. The check expression itself is still "self, or `User.Modify`".
- Zone create, update, and delete add `Sys.Modify` on each node when static routes are involved.
- `GET /access/domains/{realm}` says the OpenID client key and the Yubico API key are returned only to `Realm.Allocate`.
- `GET .../cloudinit/dump` says that without `VM.Config.Cloudinit` the password is masked and meta data is withheld when a password is set.

About 139 optional parameters were added on shared endpoints (76 under `/cluster`, 45 under `/nodes`, 12 under `/storage`, 4 under `/access`, 2 under `/pools`). Adding an optional parameter is not a breaking change under Proxmox's own rule, and this client already accepts it in `$params`. They are not listed name by name. Separately, 79 shared parameters changed `format`, 53 changed `pattern`, and a smaller set changed `minimum` or `maximum`. Those can reject a string the 8.4 API accepted. Two that show up on data this client already reads: network interface `comments`, `comments6`, and `ovs_options` gain a pattern that rejects `<%` and `${`, and replication job ids gain format `pve-replication-job-id`.

**Return data**

- `uid` on guest config, `status/current`, and `/cluster/resources`, and `cluster-id` on `/cluster/status`, as in the identity item above. Absent from the 8.4.2 and 9.1.5 viewers, present in 9.2.23.
- `GET /access/roles/{roleid}` drops `VM.Monitor` and adds `VM.GuestAgent.*` by 9.0.9, and adds `VM.Replicate` by 9.1.5.
- `GET /nodes/{node}/ceph/mon` changes `direxists` from string to boolean, `host` from boolean to string, and `service` from integer to boolean.
- `GET /nodes/{node}/qemu/{vmid}/migrate` drops `not_allowed_nodes.unavailable_storages`.
- `GET /nodes/{node}/vzdump/defaults` drops `maxfiles`, `notification-policy`, and `notification-target`.
- `GET /storage` type enum drops `glusterfs` and adds `nvmeof`.
- `POST /cluster/ha/resources/{sid}/migrate` and `.../relocate` change their return type from null to object.
- Many GET payloads only add properties. Proxmox does not treat that as breaking. This client returns the JSON array either way.

The 9.3 roadmap says status endpoints now always return `cpus` as a number (issue 8162). `GET .../qemu/{vmid}/status/current` already types `cpus` as `number` in the 8.4.2 viewer. This pass did not find a `cpus` type flip on that method between 8.4.2 and 9.3.1. Whether other status payloads changed at runtime is unconfirmed in the schema diff.

`GET /cluster/metrics/export` is not wrapped. Its `protected` flag goes from 1 to unset.

## Wiring the tree already has, but the URL or verb is wrong

These classes are reachable from `access()`, `cluster()`, or `nodes()`. The path string they concatenate is not the published path, or the verb is not the published verb. Placeholder names in the client (`$tokenId` used as a backup id, for example) still line up with `{id}` and are not listed.

| Client builds | Published path and verb | Where |
| --- | --- | --- |
| `GET /access/permission` | `GET /access/permissions` | `Access\Permission` appends `permission/` |
| `GET` and `PUT /cluster/ceph/{id}/flags` and `.../flags/{flag}` | `GET` and `PUT /cluster/ceph/flags` and `.../flags/{flag}` | `Cluster\Ceph::flags()` inserts an extra segment |
| `GET .../file-restore/{id}/list` and `.../{id}/download` | `GET .../file-restore/list` and `.../file-restore/download` | `FileRestore::list()` and `download()` insert an extra segment. The archive path is a parameter, not a path segment |
| `GET .../vzdump/extraconfig` | `GET .../vzdump/extractconfig` | `Vzdump\Extraconfig` |
| `POST .../spiceProxy` | `POST .../spiceproxy` | QEMU and LXC `SpiceProxy` append `spiceProxy/` |
| `POST .../replication/{id}/log` via `scheduleNow()` | `POST .../replication/{id}/schedule_now` | `ScheduleNow` appends `log/`. `log()` also appends `log/`, so the GET log call is the one that matches |
| `POST .../services/{service}/state` | `GET .../services/{service}/state` | `Services\Service\State::post` |
| `POST .../qemu/{vmid}/cloudinit` | `GET` and `PUT` only | `CloudInit` also implements `get` and `put`, which match |
| `DELETE /nodes/{node}/tasks` | `DELETE /nodes/{node}/tasks/{upid}` | `Tasks::delete` targets the collection. Per-task delete on `UpId` matches |
| `GET` and `PUT /nodes/{node}/execute` | `POST /nodes/{node}/execute` only | the POST method matches |
| `PUT` and `DELETE /nodes/{node}/sdn/zones/{zone}` | `GET` only on that path | `zones()->zone()` returns the cluster zone class, which implements PUT and DELETE for `/cluster/sdn/zones/{zone}` |

`Nodes\Node\Qemu\VmId\Firewall\Rules\Pos` and the LXC copy are never constructed. QEMU and LXC rule `pos()` both instantiate `Nodes\Node\Firewall\Rules\Pos`, which does not append a further segment, so the guest rule URL still matches. `Nodes\Node\Sdn\Zones\Zone` and its `Content` child are never constructed.

## Unconfirmed

- Endpoints added in `pve-manager` 8.4.3 through 8.4.21 after `pve-docs` 8.4.2 was built. The bookworm package index lists those manager versions. Their API Perl was not compared.
- Any runtime behavior in PVE 9.3 that the roadmap describes and that is not a path, parameter, permission, or return-field difference between the 8.4.2 and 9.3.1 viewers. The consent-text base64 rule is in that category: the roadmap states it, and the 9.3.1 viewer file is identical to 9.2.23, so the schema diff cannot show a 9.3-only edit.
- Whether `cpus` changed type on a status endpoint other than `GET .../qemu/{vmid}/status/current`, which was already `number` in 8.4.2.
- Nested notification matcher grammar beyond the existence of `/cluster/notifications/matchers`. The 9.3 notes describe nesting. The viewer file did not change between 9.2.23 and 9.3.1.
- Point-release API additions inside 9.0 after 9.0.9, inside 9.1 after 9.1.5, or inside 9.2 after 9.2.23, if a later `pve-manager` build shipped them without a newer `pve-docs` package. The trixie index used here stops at `pve-docs` 9.3.1 and `pve-manager` 9.3.1.
