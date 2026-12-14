# nodes

Source: Proxmox VE API definition in `pve-docs` 9.3.1 `usr/share/pve-docs/api-viewer/apidoc.js`.

## `GET /nodes/{node}/qemu/{vmid}/agent/get-cpustats`

Execute get-cpustats.

- HTTP: `GET`
- Path: `/nodes/{node}/qemu/{vmid}/agent/get-cpustats`

### Permissions

Check: `["perm", "/vms/{vmid}", ["VM.GuestAgent.Audit", "VM.GuestAgent.Unrestricted"], "any", 1]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
Returns an object with a single `result` property.

## `GET /nodes/{node}/qemu/{vmid}/agent/get-disks`

Execute get-disks.

- HTTP: `GET`
- Path: `/nodes/{node}/qemu/{vmid}/agent/get-disks`

### Permissions

Check: `["perm", "/vms/{vmid}", ["VM.GuestAgent.Audit", "VM.GuestAgent.Unrestricted"], "any", 1]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
Returns an object with a single `result` property.

## `GET /nodes/{node}/qemu/{vmid}/agent/get-diskstats`

Execute get-diskstats.

- HTTP: `GET`
- Path: `/nodes/{node}/qemu/{vmid}/agent/get-diskstats`

### Permissions

Check: `["perm", "/vms/{vmid}", ["VM.GuestAgent.Audit", "VM.GuestAgent.Unrestricted"], "any", 1]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
Returns an object with a single `result` property.

## `GET /nodes/{node}/qemu/{vmid}/agent/get-load`

Execute get-load.

- HTTP: `GET`
- Path: `/nodes/{node}/qemu/{vmid}/agent/get-load`

### Permissions

Check: `["perm", "/vms/{vmid}", ["VM.GuestAgent.Audit", "VM.GuestAgent.Unrestricted"], "any", 1]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
Returns an object with a single `result` property.

## `POST /nodes/{node}/qemu/{vmid}/remote_migrate`

Migrate virtual machine to a remote cluster. Creates a new migration task. EXPERIMENTAL feature!

- HTTP: `POST`
- Path: `/nodes/{node}/qemu/{vmid}/remote_migrate`

### Permissions

'VM.Migrate', 'VM.Audit', and 'VM.Config.Disk' on '/vms/{vmid}'. If using 'delete',
additionally 'VM.Allocate' on '/vms/{vmid}'. If 'cicustom' or 'cipassword' is set,
additionally 'VM.Config.Cloudinit' on '/vms/{vmid}'.
Check: `["perm", "/vms/{vmid}", ["VM.Audit", "VM.Config.Disk", "VM.Migrate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `allow-new-uid` (boolean, optional) default `0`; typetext `<boolean>`
  Allow the migration if another guest in the target cluster already has the uid of
  this guest. The migrated guest then gets a new uid.
- `bwlimit` (integer, optional) default `"migrate limit from datacenter or storage config"`; typetext `<integer> (0 - N)`; minimum 0
  Override I/O bandwidth limit (in KiB/s).
- `delete` (boolean, optional) default `0`; typetext `<boolean>`
  Delete the original VM and related data after successful migration. By default the
  original VM is kept on the source cluster in a stopped state.
- `online` (boolean, optional) typetext `<boolean>`
  Use online/live migration if VM is running. Ignored if VM is stopped.
- `target-bridge` (string, required) format `bridge-pair-list`; typetext `<string>`
  Mapping from source to target bridges. Providing only a single bridge ID maps all
  source bridges to that bridge. Providing the special value '1' will map each source
  bridge to itself.
- `target-endpoint` (string, required) format `proxmox-remote`; typetext `apitoken=<PVEAPIToken=user@realm!token=SECRET> ,host=<ADDRESS> [,fingerprint=<FINGERPRINT>] [,port=<PORT>]`
  Remote target endpoint
- `target-storage` (string, required) format `storage-pair-list`; typetext `<string>`
  Mapping from source to target storages. Providing only a single storage ID maps all
  source storages to that storage. Providing the special value '1' will map each
  source storage to itself.
- `target-vmid` (integer, optional) format `pve-vmid`; typetext `<integer> (100 - 999999999)`; minimum 100; maximum 999999999
  The (unique) ID of the VM.

### Return data

- type: `string`
the task ID.

## `POST /nodes/{node}/qemu/{vmid}/mtunnel`

Migration tunnel endpoint - only for internal use by VM migration.

- HTTP: `POST`
- Path: `/nodes/{node}/qemu/{vmid}/mtunnel`

### Permissions

You need 'VM.Allocate' permissions on '/vms/{vmid}' and Sys.Incoming on '/'. Further
permission checks happen during the actual migration.
Check: `["and", ["perm", "/vms/{vmid}", ["VM.Allocate"]], ["perm", "/", ["Sys.Incoming"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `bridges` (string, optional) format `pve-bridge-id-list`; typetext `<string>`
  List of network bridges to check availability. Will be checked again for actually
  used bridges during migration.
- `storages` (string, optional) format `pve-storage-id-list`; typetext `<string>`
  List of storages to check permission and availability. Will be checked again for all
  actually used storages during migration.

### Return data

- properties:
  - `socket` (string, required)
  - `ticket` (string, required)
  - `upid` (string, required)

## `GET /nodes/{node}/qemu/{vmid}/mtunnelwebsocket`

Migration tunnel endpoint for websocket upgrade - only for internal use by VM migration.

- HTTP: `GET`
- Path: `/nodes/{node}/qemu/{vmid}/mtunnelwebsocket`

### Permissions

You need to pass a ticket valid for the selected socket. Tickets can be created via the
mtunnel API call, which will check permissions accordingly.
User: `all`

API tokens allowed: `1`.

### Parameters

- `socket` (string, required) typetext `<string>`
  unix socket to forward to
- `ticket` (string, required) typetext `<string>`
  ticket return by initial 'mtunnel' API call, or retrieved via 'ticket' tunnel
  command

### Return data

- type: `object`
- properties:
  - `port` (string, optional)
  - `socket` (string, optional)

## `POST /nodes/{node}/qemu/{vmid}/dbus-vmstate`

Control the dbus-vmstate helper for a given running VM.

- HTTP: `POST`
- Path: `/nodes/{node}/qemu/{vmid}/dbus-vmstate`

### Permissions

Check: `["perm", "/vms/{vmid}", ["VM.Migrate"]]`

API tokens allowed: `1`.

### Parameters

- `action` (string, required) enum `start`, `stop`
  Action to perform on the DBus VMState helper.

### Return data

- type: `null`

## `POST /nodes/{node}/lxc/{vmid}/remote_migrate`

Migrate the container to another cluster. Creates a new migration task. EXPERIMENTAL feature!

- HTTP: `POST`
- Path: `/nodes/{node}/lxc/{vmid}/remote_migrate`

### Permissions

'VM.Migrate', 'VM.Audit', and 'VM.Config.Disk' on '/vms/{vmid}'. If using 'delete',
additionally 'VM.Allocate' on '/vms/{vmid}'.
Check: `["perm", "/vms/{vmid}", ["VM.Audit", "VM.Config.Disk", "VM.Migrate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `allow-new-uid` (boolean, optional) default `0`; typetext `<boolean>`
  Allow the migration if another guest in the target cluster already has the uid of
  this guest. The migrated guest then gets a new uid.
- `bwlimit` (number, optional) default `"migrate limit from datacenter or storage config"`; typetext `<number> (0 - N)`; minimum 0
  Override I/O bandwidth limit (in KiB/s).
- `delete` (boolean, optional) default `0`; typetext `<boolean>`
  Delete the original CT and related data after successful migration. By default the
  original CT is kept on the source cluster in a stopped state.
- `online` (boolean, optional) typetext `<boolean>`
  Use online/live migration.
- `restart` (boolean, optional) typetext `<boolean>`
  Use restart migration
- `target-bridge` (string, required) format `bridge-pair-list`; typetext `<string>`
  Mapping from source to target bridges. Providing only a single bridge ID maps all
  source bridges to that bridge. Providing the special value '1' will map each source
  bridge to itself.
- `target-endpoint` (string, required) format `proxmox-remote`; typetext `apitoken=<PVEAPIToken=user@realm!token=SECRET> ,host=<ADDRESS> [,fingerprint=<FINGERPRINT>] [,port=<PORT>]`
  Remote target endpoint
- `target-storage` (string, required) format `storage-pair-list`; typetext `<string>`
  Mapping from source to target storages. Providing only a single storage ID maps all
  source storages to that storage. Providing the special value '1' will map each
  source storage to itself.
- `target-vmid` (integer, optional) format `pve-vmid`; typetext `<integer> (100 - 999999999)`; minimum 100; maximum 999999999
  The (unique) ID of the VM.
- `timeout` (integer, optional) default `180`; typetext `<integer>`
  Timeout in seconds for shutdown for restart migration

### Return data

- type: `string`
the task ID.

## `GET /nodes/{node}/lxc/{vmid}/migrate`

Get preconditions for migration.

- HTTP: `GET`
- Path: `/nodes/{node}/lxc/{vmid}/migrate`

### Permissions

Check: `["perm", "/vms/{vmid}", ["VM.Migrate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `target` (string, optional) format `pve-node`; typetext `<string>`
  Target node.

### Return data

- type: `object`
- properties:
  - `allowed-nodes` (array, optional)
    List of nodes allowed for migration.
    - type: `array`
      List of nodes allowed for migration.
    - items:
      - type: `string`
        An allowed node
  - `dependent-ha-resources` (array, optional)
    HA resources, which will be migrated to the same target node as the VM, because
    these are in positive affinity with the VM.
    - type: `array`
      HA resources, which will be migrated to the same target node as the VM, because
      these are in positive affinity with the VM.
    - items:
      - type: `string`
        The '<ty>:<id>' resource IDs of a HA resource with a positive affinity rule to
        this CT.
  - `not-allowed-nodes` (object, optional)
    Not allowed nodes, keyed by node name, with the reasons.
  - `running` (boolean, required)
    Determines if the container is running.

## `GET /nodes/{node}/lxc/{vmid}/interfaces`

Get IP addresses of the specified container interface.

- HTTP: `GET`
- Path: `/nodes/{node}/lxc/{vmid}/interfaces`

### Permissions

Check: `["perm", "/vms/{vmid}", ["VM.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `hardware-address` (string, required)
      The MAC address of the interface
    - `hwaddr` (string, required)
      The MAC address of the interface
    - `inet` (string, optional)
      The IPv4 address of the interface
    - `inet6` (string, optional)
      The IPv6 address of the interface
    - `ip-addresses` (array, required)
      The addresses of the interface
      - type: `array`
        The addresses of the interface
      - items:
        - type: `object`
        - properties:
          - `ip-address` (string, optional)
            IP-Address
          - `ip-address-type` (string, optional)
            IP-Family
          - `prefix` (integer, optional)
            IP-Prefix
    - `name` (string, required)
      The name of the interface

## `POST /nodes/{node}/lxc/{vmid}/mtunnel`

Migration tunnel endpoint - only for internal use by CT migration.

- HTTP: `POST`
- Path: `/nodes/{node}/lxc/{vmid}/mtunnel`

### Permissions

You need 'VM.Allocate' permissions on '/vms/{vmid}' and Sys.Incoming on '/'. Further
permission checks happen during the actual migration.
Check: `["and", ["perm", "/vms/{vmid}", ["VM.Allocate"]], ["perm", "/", ["Sys.Incoming"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `bridges` (string, optional) format `pve-bridge-id-list`; typetext `<string>`
  List of network bridges to check availability. Will be checked again for actually
  used bridges during migration.
- `storages` (string, optional) format `pve-storage-id-list`; typetext `<string>`
  List of storages to check permission and availability. Will be checked again for all
  actually used storages during migration.

### Return data

- properties:
  - `socket` (string, required)
  - `ticket` (string, required)
  - `upid` (string, required)

## `GET /nodes/{node}/lxc/{vmid}/mtunnelwebsocket`

Migration tunnel endpoint for websocket upgrade - only for internal use by VM migration.

- HTTP: `GET`
- Path: `/nodes/{node}/lxc/{vmid}/mtunnelwebsocket`

### Permissions

You need to pass a ticket valid for the selected socket. Tickets can be created via the
mtunnel API call, which will check permissions accordingly.
User: `all`

API tokens allowed: `1`.

### Parameters

- `socket` (string, required) typetext `<string>`
  unix socket to forward to
- `ticket` (string, required) typetext `<string>`
  ticket return by initial 'mtunnel' API call, or retrieved via 'ticket' tunnel
  command

### Return data

- type: `object`
- properties:
  - `port` (string, optional)
  - `socket` (string, optional)

## `GET /nodes/{node}/ceph/cfg`

Directory index.

- HTTP: `GET`
- Path: `/nodes/{node}/ceph/cfg`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`

## `GET /nodes/{node}/ceph/cfg/raw`

Get the Ceph configuration file.

- HTTP: `GET`
- Path: `/nodes/{node}/ceph/cfg/raw`

### Permissions

Check: `["perm", "/", ["Sys.Audit", "Datastore.Audit"], "any", 1]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `string`

## `GET /nodes/{node}/ceph/cfg/db`

Get the Ceph configuration database.

- HTTP: `GET`
- Path: `/nodes/{node}/ceph/cfg/db`

### Permissions

Check: `["perm", "/", ["Sys.Audit", "Datastore.Audit"], "any", 1]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `can_update_at_runtime` (boolean, required)
      Set if the value can be changed at runtime without restarting the affected daemons.
      Emitted as the integer 1/0 to match the existing PVE wire convention.
    - `level` (string, required) enum `basic`, `advanced`, `dev`
      Config level the entry is exposed at: 'basic' for operator-visible settings,
      'advanced' for tuning parameters, 'dev' for developer-only knobs.
    - `mask` (string, required)
      Match expression restricting the entry's scope; empty when the entry has no mask.
      Examples: 'host:foo', 'class:ssd'.
    - `name` (string, required)
      Config key name.
    - `section` (string, required)
      Ceph config section the entry applies to: 'global', a daemon type ('mon', 'osd',
      'mgr', 'mds', 'client'), or a specific daemon (e.g. 'osd.0', 'mon.<name>').
    - `value` (string, required)
      Configured value for the key (always serialised as a string by Ceph, regardless of
      the option's underlying type).

## `GET /nodes/{node}/ceph/cfg/value`

Get configured values from either ceph.conf or the mon config DB. Underscores in section and key names are normalised to hyphens in the response, regardless of how they're written in the source.

- HTTP: `GET`
- Path: `/nodes/{node}/ceph/cfg/value`

### Permissions

Check: `["perm", "/", ["Sys.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `config-keys` (string, required) typetext `<section>:<config key>[;|,| <section>:<config key>]`; pattern `(?^:^(?:(?^i:[0-9a-z\-_\.]+:[0-9a-zA-Z\-_]+))(?:[;, ](?^i:[0-9a-z\-_\.]+:[0-9a-zA-Z\-_]+))*$)`
  List of <section>:<config key> items separated by semicolon, comma or space.

### Return data

- type: `object`
Two-level map of {section} -> {key} -> value. Underscores in section and key
names are normalised to hyphens.

## `GET /nodes/{node}/ceph/osd/{osdid}`

OSD index.

- HTTP: `GET`
- Path: `/nodes/{node}/ceph/osd/{osdid}`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`

## `GET /nodes/{node}/ceph/osd/{osdid}/metadata`

Get OSD details

- HTTP: `GET`
- Path: `/nodes/{node}/ceph/osd/{osdid}/metadata`

### Permissions

Check: `["perm", "/", ["Sys.Audit"], "any", 1]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `devices` (array, required)
    Array containing data about devices
    - type: `array`
      Array containing data about devices
    - items:
      - type: `object`
      - properties:
        - `dev_node` (string, required)
          Device node
        - `device` (string, required) enum `block`, `db`, `wal`
          Kind of OSD device
        - `physical_device` (string, required)
          Underlying physical device(s) used by this OSD device (comma- or space-joined when
          multiple).
        - `size` (integer, required)
          Size of the OSD device in bytes.
        - `support_discard` (boolean, required)
          Whether the underlying physical device supports discard/TRIM.
        - `type` (string, required)
          Type of device. For example, hdd or ssd
  - `osd` (object, required)
    General information about the OSD
    - type: `object`
      General information about the OSD
    - properties:
      - `back_addr` (string, required)
        Address and port used to talk to other OSDs.
      - `encrypted` (boolean, required)
        Whether the OSD is encrypted with LUKS via dm-crypt.
      - `front_addr` (string, required)
        Address and port used to talk to clients and monitors.
      - `hb_back_addr` (string, required)
        Heartbeat address and port for other OSDs.
      - `hb_front_addr` (string, required)
        Heartbeat address and port for clients and monitors.
      - `hostname` (string, required)
        Name of the host containing the OSD.
      - `id` (integer, required)
        ID of the OSD.
      - `mem_usage` (integer, required)
        Proportional set size (PSS) memory usage of the OSD daemon process in bytes; 0 when
        the process is not running.
      - `osd_data` (string, required)
        Path to the OSD's data directory.
      - `osd_objectstore` (string, required)
        The type of object store used.
      - `pid` (integer, optional)
        OSD process ID; absent if the systemd unit for this OSD is not currently running.
      - `version` (string, required)
        Ceph version of the OSD service.

## `GET /nodes/{node}/ceph/osd/{osdid}/lv-info`

Get OSD volume details

- HTTP: `GET`
- Path: `/nodes/{node}/ceph/osd/{osdid}/lv-info`

### Permissions

Check: `["perm", "/", ["Sys.Audit"], "any", 1]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `type` (string, optional) default `"block"`; enum `block`, `db`, `wal`
  OSD device type

### Return data

- type: `object`
- properties:
  - `creation_time` (string, required)
    Creation time as reported by `lvs`.
  - `lv_name` (string, required)
    Name of the logical volume (LV).
  - `lv_path` (string, required)
    Path to the logical volume (LV).
  - `lv_size` (integer, required)
    Size of the logical volume (LV).
  - `lv_uuid` (string, required)
    UUID of the logical volume (LV).
  - `vg_name` (string, required)
    Name of the volume group (VG).

## `DELETE /nodes/{node}/ceph/fs/{name}`

Destroy a Ceph filesystem. Refuses if any PVE storage entry of type 'cephfs' still references the filesystem and is not disabled. Optionally also removes the storage entries and/or the underlying metadata and data pools.

- HTTP: `DELETE`
- Path: `/nodes/{node}/ceph/fs/{name}`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `remove-pools` (boolean, optional) default `0`; typetext `<boolean>`
  Remove the metadata and data pools used by this filesystem.
- `remove-storages` (boolean, optional) default `0`; typetext `<boolean>`
  Remove pveceph-managed storages configured for this filesystem.

### Return data

- type: `string`

## `GET /nodes/{node}/ceph/pool/{name}/status`

Show the current pool status.

- HTTP: `GET`
- Path: `/nodes/{node}/ceph/pool/{name}/status`

### Permissions

Check: `["perm", "/", ["Sys.Audit", "Datastore.Audit"], "any", 1]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `verbose` (boolean, optional) default `0`; typetext `<boolean>`
  If enabled, will display additional data(eg. statistics).

### Return data

- type: `object`
- properties:
  - `application` (string, optional) default `"rbd"`; enum `rbd`, `cephfs`, `rgw`
    The application of the pool.
  - `application_list` (array, optional)
    Names of applications currently associated with the pool.
    - type: `array`
      Names of applications currently associated with the pool.
    - items:
      - type: `string`
        Application name (e.g. 'rbd', 'cephfs', 'rgw').
  - `autoscale_status` (object, optional)
    Raw pg_autoscaler status object for this pool; shape varies between Ceph releases.
  - `crush_rule` (string, optional)
    The rule to use for mapping object placement in the cluster.
  - `fast_read` (boolean, required)
    Set if the pool uses fast-read for erasure-coded reads.
  - `hashpspool` (boolean, required)
    Set if the pool hashes pool id into its CRUSH placement-seed.
  - `id` (integer, required)
    Numeric pool id assigned by Ceph.
  - `min_size` (integer, optional) default `2`; minimum 1; maximum 7
    Minimum number of replicas per object
  - `name` (string, required) pattern `(?^:^[^:/\s]+$)`
    The name of the pool. It must be unique.
  - `nodeep-scrub` (boolean, required)
    Set if deep-scrubbing is disabled for this pool.
  - `nodelete` (boolean, required)
    Set if pool delete is blocked.
  - `nopgchange` (boolean, required)
    Set if changing the placement-group count is blocked.
  - `noscrub` (boolean, required)
    Set if scrubbing is disabled for this pool.
  - `nosizechange` (boolean, required)
    Set if changing the replication size is blocked.
  - `pg_autoscale_mode` (string, optional) default `"warn"`; enum `on`, `off`, `warn`
    The automatic PG scaling mode of the pool.
  - `pg_num` (integer, optional) default `128`; minimum 1; maximum 32768
    Number of placement groups.
  - `pg_num_min` (integer, optional) maximum 32768
    Minimal number of placement groups.
  - `pgp_num` (integer, required)
    Placement-group-for-placement count.
  - `size` (integer, optional) default `3`; minimum 1; maximum 7
    Number of replicas per object
  - `statistics` (object, optional)
    Optional pool usage and IO statistics (only present when verbose=1 is requested).
  - `target_size` (string, optional) pattern `^(\d+(\.\d+)?)([KMGT])?$`
    The estimated target size of the pool for the PG autoscaler.
  - `target_size_ratio` (number, optional)
    The estimated target ratio of the pool for the PG autoscaler.
  - `use_gmt_hitset` (boolean, required)
    Set if hitsets use GMT timestamps (for cache-tier pools).
  - `write_fadvise_dontneed` (boolean, required)
    Set if the pool sets the FADV_DONTNEED hint on writes.

## `GET /nodes/{node}/ceph/releases`

List all known Ceph releases, marking which ones can be installed on this node.

- HTTP: `GET`
- Path: `/nodes/{node}/ceph/releases`

### Permissions

Check: `["perm", "/", ["Sys.Audit", "Datastore.Audit"], "any", 1]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `available` (boolean, required)
      Whether this release can be installed on this node, that is, it has packages for the
      node's architecture and current Proxmox VE release.
    - `is-default` (boolean, required)
      Whether this release gets installed on this node if none is chosen, that is, the
      newest release running on other cluster nodes, or else the default for new
      installations.
    - `release` (string, required)
      The Ceph release code name, for example 'squid'.
    - `unsupported` (boolean, required)
      Whether this release is not (yet) supported for production use.
    - `version` (string, required)
      The Ceph release major version, for example '19.2'.

## `POST /nodes/{node}/ceph/restart-bulk`

Rolling restart of all Ceph OSDs on this node. Each OSD is restarted only after Ceph reports the previous one is back up and the next one is safe to stop. For non-OSD Ceph daemons, use the cluster-wide endpoint at /cluster/ceph/restart-bulk. The 'noout' flag is applied only to the OSDs targeted by this run, so unrelated OSDs on other nodes that fail during the restart window still get out-marked normally. Aborting the resulting task (for example via 'pvesh task stop') triggers a SIGTERM handler that unsets the per-OSD 'noout' if this endpoint set it. Per-daemon progress is checkpointed in Ceph's config-key store ('pve/ceph-bulk-restart/node/<node>'), so an aborted run can be resumed by re-issuing this endpoint with 'resume=1'.

- HTTP: `POST`
- Path: `/nodes/{node}/ceph/restart-bulk`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `dry-run` (boolean, optional) default `0`; typetext `<boolean>`
  Log the plan (which OSDs would be restarted, in what order) without actually doing
  anything.
- `force` (boolean, optional) default `0`; typetext `<boolean>`
  Proceed past a HEALTH_WARN with non-benign checks like PG_DEGRADED, SLOW_OPS, or
  MON_DOWN. A blocking HEALTH_ERR is fatal regardless of this flag. Checks that ceph
  reports as muted, and checks known to be harmless for a rolling restart, never block
  and are named in the task log. The cluster-wide OSD map flags are only ever
  evaluated for an OSD restart, since they govern nothing a mon, mgr or mds restart
  touches. The operator is responsible for confirming the cluster is stable enough to
  absorb a rolling restart.
- `only-outdated` (boolean, optional) default `0`; typetext `<boolean>`
  Restart only OSDs whose running version differs from the locally-installed ceph-osd
  binary. Useful for post-upgrade rolling restarts that should touch only daemons that
  need it. Refuses if the local binary version cannot be determined. Ignored on resume
  (the saved plan is used as-is).
- `resume` (boolean, optional) default `0`; typetext `<boolean>`
  Resume an aborted bulk-restart from the checkpoint stored in Ceph's config-key
  store. The plan and noout decision from the prior run are honored; 'set-noout' is
  ignored. When false (default), the endpoint refuses to start if a checkpoint exists
  for this node, to avoid silently overwriting in-progress work.
- `service-type` (string, required) enum `osd`
  Ceph daemon type to restart. Only OSDs can be rolling-restarted on a per-node basis.
- `set-noout` (boolean, optional) default `1`; typetext `<boolean>`
  Set the 'noout' flag on each OSD targeted by this run for the duration of the
  rolling restart, and unset it on completion. Per-OSD rather than cluster-wide so
  that unrelated OSDs failing on other nodes still trigger backfill normally.
- `timeout` (integer, optional) default `600`; typetext `<integer> (30 - 1800)`; minimum 30; maximum 1800
  Per-OSD timeout (in seconds). Bounds both the wait for a restarted OSD to come back
  up and the wait for recovery to quiesce enough that Ceph reports the next OSD safe
  to stop. Default sized for busy clusters where multi-TB OSDs with many PGs can need
  several minutes to clear peering after a restart; bump higher for very large or
  heavily-loaded OSDs.

### Return data

- type: `string`

## `GET /nodes/{node}/ceph/cmd-safety`

Heuristical check if it is safe to perform an action.

- HTTP: `GET`
- Path: `/nodes/{node}/ceph/cmd-safety`

### Permissions

Check: `["perm", "/", ["Sys.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `action` (string, required) enum `stop`, `destroy`
  Action to check
- `id` (string, required) typetext `<string>`
  ID of the service
- `service` (string, required) enum `osd`, `mon`, `mds`
  Service type

### Return data

- type: `object`
- properties:
  - `safe` (boolean, required)
    True if Ceph reports the requested action is safe.
  - `status` (string, optional)
    Human-readable status message from Ceph (typically the reason an action is not
    safe); absent when Ceph returned no message.

## `GET /nodes/{node}/scan/nvmeof`

List the NVMe over TCP subsystems offered to this node by a discovery controller.

- HTTP: `GET`
- Path: `/nodes/{node}/scan/nvmeof`

### Permissions

Check: `["perm", "/storage", ["Datastore.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `portal` (string, required) format `pve-storage-nvme-portal`; typetext `<string>`
  IPv4 or bracketed IPv6 discovery address with an optional port. Without a port, try
  8009 then 4420.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `portals` (string, required)
      The discovered TCP portals, comma separated.
    - `subsysnqn` (string, required)
      The subsystem NQN.

## `GET /nodes/{node}/san`

Directory index.

- HTTP: `GET`
- Path: `/nodes/{node}/san`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `name` (string, required)

## `GET /nodes/{node}/san/iscsi`

Node iSCSI index.

- HTTP: `GET`
- Path: `/nodes/{node}/san/iscsi`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `name` (string, required)

## `GET /nodes/{node}/san/iscsi/status`

Report the iSCSI initiator identity and availability.

- HTTP: `GET`
- Path: `/nodes/{node}/san/iscsi/status`

### Permissions

Check: `["or", ["perm", "/nodes/{node}", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `initiator-alias` (string, optional)
    The initiator alias.
  - `initiator-name` (string, optional)
    The initiator IQN.
  - `supported` (boolean, required)
    Whether open-iscsi is installed.

## `GET /nodes/{node}/san/iscsi/target`

List iSCSI targets and their sessions and devices.

- HTTP: `GET`
- Path: `/nodes/{node}/san/iscsi/target`

### Permissions

Check: `["or", ["perm", "/nodes/{node}", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `devices` (array, required)
      The block devices of the session.
      - type: `array`
        The block devices of the session.
      - items:
        - type: `object`
        - properties:
          - `devpath` (string, required)
            The block device path.
          - `lun` (integer, required)
            The LUN number.
    - `kernel-state` (string, optional)
      The kernel session state.
    - `portal` (string, required)
      The portal address and port.
    - `session-id` (integer, optional)
      The kernel session ID.
    - `state` (string, required) enum `logged-in`, `recovering`, `failed`, `not-connected`, `unknown`
      The connection state.
    - `target` (string, required)
      The target IQN.
    - `used-by-storage` (string, optional)
      An iSCSI storage using the target.

## `GET /nodes/{node}/san/nvmeof`

Node NVMe over Fabrics index.

- HTTP: `GET`
- Path: `/nodes/{node}/san/nvmeof`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `name` (string, required)

## `GET /nodes/{node}/san/nvmeof/status`

Report the NVMe host identity and nvme-cli availability.

- HTTP: `GET`
- Path: `/nodes/{node}/san/nvmeof/status`

### Permissions

Check: `["or", ["perm", "/nodes/{node}", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `error` (string, optional)
    Why the host identity is unavailable.
  - `host-id` (string, optional)
    The persistent host UUID.
  - `host-nqn` (string, optional)
    The host NQN for target access control.
  - `supported` (boolean, required)
    Whether nvme-cli is installed.

## `GET /nodes/{node}/san/nvmeof/controller`

List connected NVMe over Fabrics controllers and their states.

- HTTP: `GET`
- Path: `/nodes/{node}/san/nvmeof/controller`

### Permissions

Check: `["or", ["perm", "/nodes/{node}", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `controller` (string, required) pattern `nvme[0-9]+`
      The fabrics controller name, for example nvme3.
    - `namespaces` (integer, required)
      The number of namespaces of the subsystem, counted by the devices that native NVMe
      multipath creates for them.
    - `portal` (string, required)
      The controller address and port, if applicable.
    - `state` (string, required)
      The controller state, such as live or connecting.
    - `subsysnqn` (string, required)
      The subsystem NQN.
    - `transport` (string, required)
      The controller transport.
    - `used-by-storage` (string, optional)
      An NVMe over Fabrics storage using the subsystem.

## `DELETE /nodes/{node}/san/nvmeof/controller/{controller}`

Disconnect one fabrics controller. Refuse when a namespace in use has no other usable path. A storage still listing the portal reconnects it on activation.

- HTTP: `DELETE`
- Path: `/nodes/{node}/san/nvmeof/controller/{controller}`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `portal` (string, optional) typetext `<string>`
  Refuse unless the controller still has this portal.
- `subsysnqn` (string, optional) typetext `<string>`
  Refuse unless the controller still has this subsystem NQN.

### Return data

- type: `string`
The task identifier.

## `GET /nodes/{node}/san/luns`

List the SAN LUNs of the node with their paths and cached usage.

- HTTP: `GET`
- Path: `/nodes/{node}/san/luns`

### Permissions

Check: `["or", ["perm", "/nodes/{node}", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `by-id` (string, optional)
      A path under /dev/disk/by-id that encodes the device's identity and has been
      verified to resolve to this device. Absent when no such link could be verified.
    - `detail` (string, optional)
      The cached signature or usage when usage is 'other'.
    - `devpath` (string, required)
      The device path.
    - `iscsi-lun` (integer, optional)
      The number of the LUN on that target.
    - `iscsi-target` (string, optional)
      An iSCSI target through which this node reaches the LUN; one of them if there are
      several.
    - `model` (string, optional)
    - `multipath` (string, required) enum `none`, `pending`, `storage`, `manual`, `unmanaged`, `native`
      How the node manages multipath for the LUN: 'manual' for a map with an explicit
      entry, 'storage' for the map of an iSCSI storage with the 'managed-multipath'
      option, 'unmanaged' for any other map, 'pending' while a map that an entry, a
      storage or the allow-list of the node requests does not exist yet, 'none' without a
      map or request, 'native' for the kernel-native multipath of an NVMe namespace.
    - `multipath-storage` (string, optional)
      The multipath-enabled storage the LUN belongs to, whether or not it also has an
      explicit multipath entry.
    - `name` (string, optional)
      The map alias, when different from its WWID.
    - `nvme-nsid` (integer, optional)
      The namespace ID within the NVMe subsystem.
    - `nvme-subsystem` (string, optional)
      The NVMe subsystem NQN.
    - `path-list` (array, optional)
      The member paths of the device with their state.
      - type: `array`
        The member paths of the device with their state.
      - items:
        - type: `object`
        - properties:
          - `address` (string, optional)
            The address of the NVMe controller the path uses, or the portal of the iSCSI session
            of the path.
          - `ana-state` (string, optional)
            The Asymmetric Namespace Access state of the namespace on this path, for example
            optimized or inaccessible.
          - `checker-state` (string, optional)
            The state reported by the multipathd path checker, for example ready, ghost or
            faulty.
          - `device` (string, required)
            The path block device, or the NVMe controller device the path uses.
          - `host-wwpn` (string, optional)
            The WWPN of the host (initiator) port of Fibre Channel attached paths.
          - `state` (string, required)
            The device mapper state of the path (for example active or failed), the state of the
            NVMe controller (for example live or connecting), or for a LUN without a map the
            kernel state of the device (for example running or transport-offline).
          - `target-wwpn` (string, optional)
            The WWPN of the target port of Fibre Channel attached paths.
    - `paths-active` (integer, optional)
      The number of active paths whose checker state is ready, ghost, or not reported.
      Native NVMe paths count when their controller is live and their ANA state is
      optimized, non-optimized, or not reported. A device of a LUN without a map counts
      while the kernel reports it as running.
    - `paths-expected` (integer, optional)
      The number of paths the LUN should have on this node: the highest of the count of
      its multipath entry and, for each managed iSCSI storage of the LUN, the number of
      its portals. For a namespace of an NVMe over Fabrics storage, the number of its
      portals. Absent if no count is known.
    - `paths-total` (integer, optional)
      The number of paths of a multipath mapped device or of an NVMe namespace attached
      through multiple controllers, or the number of SCSI devices of a LUN without a map.
    - `serial` (string, optional)
    - `size` (integer, optional)
      The device size in bytes.
    - `state` (string, optional) enum `optimal`, `degraded`, `failed`
      The health of the LUN from the state of its paths, when that is known. Absent while
      a requested multipath map is missing.
    - `transport` (string, optional)
      The device transport, for example 'sata', 'sas', 'usb', 'fc', 'iscsi', 'nvme',
      'nvme-fc', or 'nvme-tcp'.
    - `usage` (string, required) enum `unused`, `lvm`, `other`
      The usage indicated by cached device metadata.
    - `used-by-guest` (integer, optional)
      The ID of the virtual machine that this process belongs to. Only returned with the
      VM.Audit privilege on it.
    - `used-by-process` (string, optional)
      A process of the node that has the LUN, one of its paths or a partition open for
      writing, as PID followed by the command name in parentheses. A guest shows up like
      this if it has the LUN as disk by its device path or from a third-party storage
      plugin.
    - `used-by-storage` (string, optional)
      The storage that uses the LUN: as its base volume or through the volume group on it,
      or as an iSCSI or NVMe over Fabrics storage that serves the LUNs of its target or
      subsystem as images.
    - `vendor` (string, optional)
    - `vgname` (string, optional)
      The name of the LVM volume group the device belongs to.
    - `wwid` (string, required)
      The LUN WWID.

## `GET /nodes/{node}/capabilities/qemu/cpu-flags`

List of available VM-specific CPU flags. Returns an empty list for 'aarch64' as no VM-specific flags are defined for it yet.

- HTTP: `GET`
- Path: `/nodes/{node}/capabilities/qemu/cpu-flags`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

- `accel` (string, optional) default `"kvm"`; enum `kvm`, `tcg`
  Acceleration type to check node compatibility for.
- `arch` (string, optional) enum `x86_64`, `aarch64`
  Virtual processor architecture. Defaults to the host architecture.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `description` (string, optional)
      Description of the CPU flag.
    - `name` (string, required)
      Name of the CPU flag.
    - `supported-on` (array, optional)
      List of nodes supporting the CPU flag with the selected acceleration type ("accel").
      - type: `array`
        List of nodes supporting the CPU flag with the selected acceleration type
        ("accel").
      - items:
        - type: `string`

## `GET /nodes/{node}/capabilities/qemu/migration`

Get node-specific QEMU migration capabilities of the node. Requires the 'Sys.Audit' permission on '/nodes/<node>'.

- HTTP: `GET`
- Path: `/nodes/{node}/capabilities/qemu/migration`

### Permissions

Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `has-dbus-vmstate` (boolean, required)
    Whether the host supports live-migrating additional VM state via the dbus-vmstate
    helper.

## `POST /nodes/{node}/storage/{storage}/oci-registry-pull`

Pull an OCI image from a registry.

- HTTP: `POST`
- Path: `/nodes/{node}/storage/{storage}/oci-registry-pull`

### Permissions

Check: `["and", ["perm", "/storage/{storage}", ["Datastore.AllocateTemplate"]], ["perm", "/nodes/{node}", ["Sys.AccessNetwork"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `filename` (string, optional) typetext `<string>`
  Custom destination file name of the OCI image. Caution: This will be normalized!
- `reference` (string, required) pattern `^(?:(?:[a-zA-Z\d]|[a-zA-Z\d][a-zA-Z\d-]*[a-zA-Z\d])(?:\.(?:[a-zA-Z\d]|[a-zA-Z\d][a-zA-Z\d-]*[a-zA-Z\d]))*(?::\d+)?/)?[a-z\d]+(?:(?:[._]|__|[-]*)[a-z\d]+)*(?:/[a-z\d]+(?:(?:[._]|__|[-]*)[a-z\d]+)*)*:\w[\w.-]{0,127}$`
  The reference to the OCI image to download.

### Return data

- type: `string`

## `GET /nodes/{node}/storage/{storage}/import-metadata`

Get the base parameters for creating a guest which imports data from a foreign importable guest, like an ESXi VM

- HTTP: `GET`
- Path: `/nodes/{node}/storage/{storage}/import-metadata`

### Permissions

You need read access for the volume.
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `volume` (string, required) typetext `<string>`
  Volume identifier for the guest archive/entry.

### Return data

- type: `object`
Information about how to import a guest.
- properties:
  - `create-args` (object, required)
    Parameters which can be used in a call to create a VM or container.
  - `disks` (object, optional)
    Recognised disk volumes as `$bus$id` => `$storeid:$path` map.
  - `net` (object, optional)
    Recognised network interfaces as `net$id` => { ...params } object.
  - `source` (string, required) enum `esxi`
    The type of the import-source of this guest volume.
  - `type` (string, required) enum `vm`
    The type of guest this is going to produce.
  - `warnings` (array, optional)
    List of known issues that can affect the import of a guest. Note that lack of
    warning does not imply that there cannot be any problems.
    - type: `array`
      List of known issues that can affect the import of a guest. Note that lack of
      warning does not imply that there cannot be any problems.
    - items:
      - type: `object`
      - properties:
        - `key` (string, optional)
          Related subject (config) key of warning.
        - `type` (string, required) enum `cdrom-image-ignored`, `efi-state-lost`, `guest-is-running`, `nvme-unsupported`, `ova-needs-extracting`, `ovmf-with-lsi-unsupported`, `serial-port-socket-only`
          What this warning is about.
        - `value` (string, optional)
          Related subject (config) value of warning.

## `GET /nodes/{node}/storage/{storage}/identity`

Return identity information for this storage instance.

- HTTP: `GET`
- Path: `/nodes/{node}/storage/{storage}/identity`

### Permissions

Check: `["perm", "/storage/{storage}", ["Datastore.Audit", "Datastore.AllocateSpace"], "any", 1]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `id` (string, required)
    Unique identifier for this storage instance. The exact format and semantics depend
    on the storage plugin type.
  - `type` (string, required) enum `btrfs`, `cephfs`, `cifs`, `dir`, `esxi`, `iscsi`, `iscsidirect`, `lvm`, `lvmthin`, `nfs`, `nvmeof`, `pbs`, `rbd`, `zfs`, `zfspool`
    The type of the storage.

## `DELETE /nodes/{node}/disks/lvm/{name}`

Remove an LVM Volume Group. Refused if a shared storage is configured with a volume group of that name.

- HTTP: `DELETE`
- Path: `/nodes/{node}/disks/lvm/{name}`

### Permissions

Requires additionally 'Datastore.Allocate' on /storage when setting 'cleanup-config'
Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `cleanup-config` (boolean, optional) default `0`; typetext `<boolean>`
  Marks associated storage(s) as not available on this node anymore or removes them
  from the configuration (if configured for this node only).
- `cleanup-disks` (boolean, optional) default `0`; typetext `<boolean>`
  Also wipe disks so they can be repurposed afterwards.

### Return data

- type: `string`

## `DELETE /nodes/{node}/disks/lvmthin/{name}`

Remove an LVM thin pool.

- HTTP: `DELETE`
- Path: `/nodes/{node}/disks/lvmthin/{name}`

### Permissions

Requires additionally 'Datastore.Allocate' on /storage when setting 'cleanup-config'
Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `cleanup-config` (boolean, optional) default `0`; typetext `<boolean>`
  Marks associated storage(s) as not available on this node anymore or removes them
  from the configuration (if configured for this node only).
- `cleanup-disks` (boolean, optional) default `0`; typetext `<boolean>`
  Also wipe disks so they can be repurposed afterwards.
- `volume-group` (string, required) format `pve-storage-id`; typetext `<storage ID>`
  The storage identifier.

### Return data

- type: `string`

## `DELETE /nodes/{node}/disks/directory/{name}`

Unmounts the storage and removes the mount unit.

- HTTP: `DELETE`
- Path: `/nodes/{node}/disks/directory/{name}`

### Permissions

Requires additionally 'Datastore.Allocate' on /storage when setting 'cleanup-config'
Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `cleanup-config` (boolean, optional) default `0`; typetext `<boolean>`
  Marks associated storage(s) as not available on this node anymore or removes them
  from the configuration (if configured for this node only).
- `cleanup-disks` (boolean, optional) default `0`; typetext `<boolean>`
  Also wipe disk so it can be repurposed afterwards.

### Return data

- type: `string`

## `DELETE /nodes/{node}/disks/zfs/{name}`

Destroy a ZFS pool.

- HTTP: `DELETE`
- Path: `/nodes/{node}/disks/zfs/{name}`

### Permissions

Requires additionally 'Datastore.Allocate' on /storage when setting 'cleanup-config'
Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `cleanup-config` (boolean, optional) default `0`; typetext `<boolean>`
  Marks associated storage(s) as not available on this node anymore or removes them
  from the configuration (if configured for this node only).
- `cleanup-disks` (boolean, optional) default `0`; typetext `<boolean>`
  Also wipe disks so they can be repurposed afterwards.

### Return data

- type: `string`

## `GET /nodes/{node}/apt/update-changelogs`

Get the changelog entries for pending updates, grouped by source package.

- HTTP: `GET`
- Path: `/nodes/{node}/apt/update-changelogs`

### Permissions

Check: `["perm", "/nodes/{node}", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
The changelog entries, grouped by source package, upgrades first, then
downgrades, installs and other changes, each sorted by name.
- items:
  - type: `object`
  - properties:
    - `entries` (array, required)
      The entries of the versions that upgrades and downgrades changed between, for other
      changes only the newest one up to the new version, usually newest first.
      - type: `array`
        The entries of the versions that upgrades and downgrades changed between, for
        other changes only the newest one up to the new version, usually newest first.
      - items:
        - type: `object`
        - properties:
          - `changes` (string, required)
            The changes as written in the changelog, usually as an indented list.
          - `date` (string, optional)
            Date of the entry as written in the changelog.
          - `distributions` (string, required)
            Distributions the version was uploaded to, separated by spaces.
          - `maintainer` (string, optional)
            Name and email address of the author of the entry.
          - `package` (string, required)
            Name of the source package.
          - `urgency` (string, optional)
            Urgency of the upload.
          - `version` (string, required)
            Version of the source package.
    - `error` (string, optional)
      Why the changelog could not be read.
    - `packages` (array, required)
      The changes to binary packages of the source package that show these entries.
      - type: `array`
        The changes to binary packages of the source package that show these entries.
      - items:
        - type: `object`
        - properties:
          - `action` (string, required) enum `install`, `reinstall`, `upgrade`, `downgrade`, `remove`, `purge`, `disappear`
            What the transaction did to the package.
          - `arch` (string, optional)
            Package architecture.
          - `automatic` (boolean, optional) default `0`
            Whether APT marked the newly installed package as installed automatically.
          - `new-version` (string, optional)
            Version installed by the transaction.
          - `old-version` (string, optional)
            Version installed before the transaction.
          - `package` (string, required)
            Package name.
    - `source` (string, optional)
      Name of the source package as its changelog lists it, or as APT names it for a
      changelog that could not be downloaded. Missing if no changelog is installed for the
      packages, or the source package is not known.
    - `unlisted-version` (boolean, optional) default `0`
      The changelog does not list the version the entries go up to, as for signed kernels,
      so the entries are only its newest one, which can belong to a later version.

## `GET /nodes/{node}/apt/history`

List past APT transactions and their package changes, newest first.

- HTTP: `GET`
- Path: `/nodes/{node}/apt/history`

### Permissions

Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `limit` (integer, optional) typetext `<integer> (1 - N)`; minimum 1
  List at most this many transactions.
- `package` (string, optional) typetext `<package>`; pattern `(?^:[a-z0-9][-+.a-z0-9]+)`
  Only list transactions that changed this package.
- `since` (integer, optional) typetext `<integer>`
  Only list transactions that started at or after this Unix epoch.
- `until` (integer, optional) typetext `<integer>`
  Only list transactions that started at or before this Unix epoch.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `command-line` (string, optional)
      Command line of the APT invocation.
    - `comment` (string, optional)
      Comment set through the 'APT::History::Comment' option.
    - `end-time` (integer, optional)
      End time as Unix epoch, missing if the transaction is still running or got
      interrupted.
    - `error` (string, optional)
      Error reported for the transaction, usually by dpkg.
    - `packages` (array, required)
      Changed packages, in the order APT logged them.
      - type: `array`
        Changed packages, in the order APT logged them.
      - items:
        - type: `object`
        - properties:
          - `action` (string, required) enum `install`, `reinstall`, `upgrade`, `downgrade`, `remove`, `purge`, `disappear`
            What the transaction did to the package.
          - `arch` (string, optional)
            Package architecture.
          - `automatic` (boolean, optional) default `0`
            Whether APT marked the newly installed package as installed automatically.
          - `new-version` (string, optional)
            Version installed by the transaction.
          - `old-version` (string, optional)
            Version installed before the transaction.
          - `package` (string, required)
            Package name.
    - `requested-by` (string, optional)
      User who requested the transaction through sudo, pkexec or PackageKit.
    - `requested-by-uid` (integer, optional)
      UID of the user who requested the transaction.
    - `running` (boolean, optional)
      Whether a transaction without end time is still running, or else got interrupted.
      Only the newest transaction can still be running. Missing if that could not be
      checked.
    - `start-index` (integer, optional) default `0`; minimum 0
      Number of earlier transactions with the same start time in the same log file.
      Together with the start time, this identifies the transaction.
    - `start-time` (integer, required)
      Start time as Unix epoch.

## `GET /nodes/{node}/apt/termlog`

Get the terminal output of a past APT transaction.

- HTTP: `GET`
- Path: `/nodes/{node}/apt/termlog`

### Permissions

Check: `["perm", "/nodes/{node}", ["Sys.Syslog"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `format` (string, optional) default `"plain"`; enum `plain`, `styled`
  Format of the output, 'styled' keeps bold, dim and the basic foreground colors as
  SGR escape sequences, each setting the complete style and none spanning a line
  break.
- `start-index` (integer, optional) default `0`; typetext `<integer> (0 - 4294967295)`; minimum 0; maximum 4294967295
  Start index of the transaction, as listed in the APT history.
- `start-time` (integer, required) typetext `<integer>`
  Start time of the transaction, as listed in the APT history.

### Return data

- type: `string`
The terminal output.

## `GET /nodes/{node}/apt/installed-changelog`

Get the Debian changelog that an installed package ships, optionally limited to a version range.

- HTTP: `GET`
- Path: `/nodes/{node}/apt/installed-changelog`

### Permissions

Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`

API tokens allowed: `1`.

### Parameters

- `name` (string, required) typetext `<package>`; pattern `(?^:[a-z0-9][-+.a-z0-9]+)`
  Name of the installed package.
- `since-version` (string, optional) typetext `<string>`
  Only list the entries of versions later than this one.
- `to-version` (string, optional) typetext `<string>`
  Only list the entries of versions up to including this one, or only the newest entry
  if the changelog does not list this version.

### Return data

- type: `array`
The changelog entries, usually newest first.
- items:
  - type: `object`
  - properties:
    - `changes` (string, required)
      The changes as written in the changelog, usually as an indented list.
    - `date` (string, optional)
      Date of the entry as written in the changelog.
    - `distributions` (string, required)
      Distributions the version was uploaded to, separated by spaces.
    - `maintainer` (string, optional)
      Name and email address of the author of the entry.
    - `package` (string, required)
      Name of the source package.
    - `urgency` (string, optional)
      Urgency of the upload.
    - `version` (string, required)
      Version of the source package.

## `GET /nodes/{node}/apt/transaction-changelogs`

Get the changelog entries for the package changes of a past APT transaction, from the changelogs of the installed packages.

- HTTP: `GET`
- Path: `/nodes/{node}/apt/transaction-changelogs`

### Permissions

Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `start-index` (integer, optional) default `0`; typetext `<integer> (0 - 4294967295)`; minimum 0; maximum 4294967295
  Start index of the transaction, as listed in the APT history.
- `start-time` (integer, required) typetext `<integer>`
  Start time of the transaction, as listed in the APT history.

### Return data

- type: `array`
The changelog entries, grouped by source package, upgrades first, then
downgrades, installs and other changes, each sorted by name.
- items:
  - type: `object`
  - properties:
    - `entries` (array, required)
      The entries of the versions that upgrades and downgrades changed between, for other
      changes only the newest one up to the new version, usually newest first.
      - type: `array`
        The entries of the versions that upgrades and downgrades changed between, for
        other changes only the newest one up to the new version, usually newest first.
      - items:
        - type: `object`
        - properties:
          - `changes` (string, required)
            The changes as written in the changelog, usually as an indented list.
          - `date` (string, optional)
            Date of the entry as written in the changelog.
          - `distributions` (string, required)
            Distributions the version was uploaded to, separated by spaces.
          - `maintainer` (string, optional)
            Name and email address of the author of the entry.
          - `package` (string, required)
            Name of the source package.
          - `urgency` (string, optional)
            Urgency of the upload.
          - `version` (string, required)
            Version of the source package.
    - `error` (string, optional)
      Why the changelog could not be read.
    - `packages` (array, required)
      The changes to binary packages of the source package that show these entries.
      - type: `array`
        The changes to binary packages of the source package that show these entries.
      - items:
        - type: `object`
        - properties:
          - `action` (string, required) enum `install`, `reinstall`, `upgrade`, `downgrade`, `remove`, `purge`, `disappear`
            What the transaction did to the package.
          - `arch` (string, optional)
            Package architecture.
          - `automatic` (boolean, optional) default `0`
            Whether APT marked the newly installed package as installed automatically.
          - `new-version` (string, optional)
            Version installed by the transaction.
          - `old-version` (string, optional)
            Version installed before the transaction.
          - `package` (string, required)
            Package name.
    - `source` (string, optional)
      Name of the source package as its changelog lists it, or as APT names it for a
      changelog that could not be downloaded. Missing if no changelog is installed for the
      packages, or the source package is not known.
    - `unlisted-version` (boolean, optional) default `0`
      The changelog does not list the version the entries go up to, as for signed kernels,
      so the entries are only its newest one, which can belong to a later version.

## `GET /nodes/{node}/sdn/fabrics/{fabric}`

Directory index for SDN fabric status.

- HTTP: `GET`
- Path: `/nodes/{node}/sdn/fabrics/{fabric}`

### Permissions

Check: `["perm", "/sdn/fabrics/{fabric}", ["SDN.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `subdir` (string, required)

## `GET /nodes/{node}/sdn/fabrics/{fabric}/routes`

Get all routes for a fabric.

- HTTP: `GET`
- Path: `/nodes/{node}/sdn/fabrics/{fabric}/routes`

### Permissions

Check: `["perm", "/sdn/fabrics/{fabric}", ["SDN.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `route` (string, required)
      The CIDR block for this routing table entry.
    - `via` (array, required)
      A list of nexthops for that route.
      - type: `array`
        A list of nexthops for that route.
      - items:
        - type: `string`

## `GET /nodes/{node}/sdn/fabrics/{fabric}/neighbors`

Get all neighbors for a fabric, empty if this node is not part of it.

- HTTP: `GET`
- Path: `/nodes/{node}/sdn/fabrics/{fabric}/neighbors`

### Permissions

Check: `["perm", "/sdn/fabrics/{fabric}", ["SDN.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `allowed-ips` (string, optional)
      The allowed IPs for this neighbor, omitted if there are none (WireGuard only)
    - `bytes-rx` (number, optional)
      The number of bytes received from this neighbor (WireGuard only)
    - `bytes-tx` (number, optional)
      The number of bytes transmitted to this neighbor (WireGuard only)
    - `interface` (string, optional)
      The name of the interface that uses this neighbor as a peer (WireGuard only)
    - `latest-handshake` (number, optional)
      UNIX Timestamp of the last successful handshake, omitted if no handshake happened
      yet (WireGuard only)
    - `name` (string, optional)
      The name for this neighbor in the WireGuard fabric. Omitted for peers that are not
      part of the fabric configuration. (WireGuard only)
    - `neighbor` (string, optional)
      The IP or hostname of the neighbor. For WireGuard, the endpoint currently used,
      including the port. Omitted for WireGuard peers without a known endpoint.
    - `persistent-keepalive` (number, optional)
      The currently used persistent keepalive interval for this neighbor in seconds,
      omitted if disabled (WireGuard only)
    - `public-key` (string, optional)
      The public key used for this neighbor (WireGuard only)
    - `status` (string, required)
      The status of the neighbor. As returned by FRR for OSPF, Openfabric and BGP. For
      WireGuard, derived from the latest handshake: 'active' if the peer has a recent
      session, 'down' if it is unreachable despite persistent keepalive, 'idle' otherwise.
    - `uptime` (string, optional)
      The uptime of this neighbor, as returned by FRR, e.g. 8h24m12s (OSPF, Openfabric,
      BGP only)

## `GET /nodes/{node}/sdn/fabrics/{fabric}/interfaces`

Get all interfaces for a fabric, empty if this node is not part of it.

- HTTP: `GET`
- Path: `/nodes/{node}/sdn/fabrics/{fabric}/interfaces`

### Permissions

Check: `["perm", "/sdn/fabrics/{fabric}", ["SDN.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `listen-port` (number, optional)
      The listen port of the interface, omitted if WireGuard does not report the interface
      (WireGuard only).
    - `name` (string, required)
      The name of the network interface.
    - `public-key` (string, optional)
      The public key of the interface, omitted if WireGuard does not report one (WireGuard
      only).
    - `state` (string, required)
      The current state of the interface.
    - `type` (string, optional)
      The type of this interface in the fabric (e.g. Point-to-Point, Broadcast, ..).
      Omitted for WireGuard if the interface is missing or is not a WireGuard interface.

## `GET /nodes/{node}/sdn/zones/{zone}/bridges`

Get a list of all bridges (vnets) that are part of a zone, as well as the ports that are members of that bridge.

- HTTP: `GET`
- Path: `/nodes/{node}/sdn/zones/{zone}/bridges`

### Permissions

Check: `["perm", "/sdn/zones/{zone}", ["SDN.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
    List of bridges contained in the SDN zone.
  - properties:
    - `name` (string, required)
      Name of the bridge.
    - `ports` (array, required)
      All ports that are members of the bridge
      - type: `array`
        All ports that are members of the bridge
      - items:
        - type: `object`
        - properties:
          - `index` (string, optional)
            The index of the guests network device that this interface belongs to.
          - `name` (string, required)
            The name of the bridge port.
          - `primary_vlan` (number, optional)
            The primary VLAN configured for the port of this bridge (= PVID). Only for VLAN-
            aware bridges.
          - `vlans` (array, optional)
            A list of VLANs and VLAN ranges that are allowed for this bridge port in addition to
            the primary VLAN. Only for VLAN-aware bridges.
          - `vmid` (number, optional)
            The ID of the guest that this interface belongs to.
    - `vlan_filtering` (string, required)
      Whether VLAN filtering is enabled for this bridge (= VLAN-aware).

## `GET /nodes/{node}/sdn/zones/{zone}/ip-vrf`

Get the IP VRF of an EVPN zone.

- HTTP: `GET`
- Path: `/nodes/{node}/sdn/zones/{zone}/ip-vrf`

### Permissions

Check: `["perm", "/sdn/zones/{zone}", ["SDN.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
All entries in the VRF table of zone {zone} of the node.This does not include
/32 routes for guests on this host,since they are handled via the respective
vnet bridge directly.
- items:
  - type: `object`
  - properties:
    - `ip` (string, required) format `CIDR`
      The CIDR of the route table entry.
    - `metric` (integer, required)
      This route's metric.
    - `nexthops` (array, required)
      A list of nexthops for the route table entry.
      - type: `array`
        A list of nexthops for the route table entry.
      - items:
        - type: `string`
    - `protocol` (string, required)
      The protocol where this route was learned from (e.g. BGP).

## `GET /nodes/{node}/sdn/vnets/{vnet}`



- HTTP: `GET`
- Path: `/nodes/{node}/sdn/vnets/{vnet}`

### Permissions

Require 'SDN.Audit' permissions on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `subdir` (string, required)

## `GET /nodes/{node}/sdn/vnets/{vnet}/mac-vrf`

Get the MAC VRF for a VNet in an EVPN zone.

- HTTP: `GET`
- Path: `/nodes/{node}/sdn/vnets/{vnet}/mac-vrf`

### Permissions

Require 'SDN.Audit' permissions on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
All routes from the MAC VRF that this node self-originates or has learned via
BGP.
- items:
  - type: `object`
  - properties:
    - `ip` (string, required) format `ip`
      The IP address of the MAC VRF entry.
    - `mac` (string, required) format `mac-addr`
      The MAC address of the MAC VRF entry.
    - `nexthop` (string, required) format `ip`
      The IP address of the nexthop.

## `GET /nodes/{node}/access-log`

Read a page of the API access log of pveproxy and spiceproxy, including its rotated copies, newest requests first. A page ends once enough requests matched or after reading 512 MiB of log data, also without any match, and the next page continues at its 'next-cursor'. The values of query parameters are redacted for all but root@pam.

- HTTP: `GET`
- Path: `/nodes/{node}/access-log`

### Permissions

Check: `["perm", "/nodes/{node}", ["Sys.Syslog"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `after` (string, optional) pattern `[A-Za-z0-9._-]+`
  Only the requests logged after this position, the 'head-cursor' of an earlier page,
  to follow the log. Cannot be combined with 'cursor'.
- `auth-id` (string, optional) typetext `<string>`
  Only requests whose user or API token contains this text, ignoring case, so a user
  also matches its own API tokens.
- `auth-id-exact` (boolean, optional) typetext `<boolean>`
  Whether 'auth-id' only matches itself as a whole, so a user does not match its API
  tokens, and '-' matches requests without any.
- `client` (string, optional) format `ip`; typetext `<string>`
  Only requests from this client address.
- `cursor` (string, optional) pattern `[A-Za-z0-9._-]+`
  Continue with the requests logged before this position, the 'next-cursor' of the
  previous page.
- `limit` (integer, optional) default `500`; typetext `<integer> (1 - 1000)`; minimum 1; maximum 1000
  The maximum number of requests to return.
- `max-status` (integer, optional) typetext `<integer> (100 - 999)`; minimum 100; maximum 999
  Only responses with a known HTTP status code of at most this value.
- `method` (string, optional) typetext `<string>`
  Only requests with this HTTP method.
- `min-status` (integer, optional) typetext `<integer> (100 - 999)`; minimum 100; maximum 999
  Only responses with a known HTTP status code of at least this value.
- `path` (string, optional) typetext `<string>`
  Only requests whose path contains this text.
- `path-group` (string, optional) typetext `<string>`
  Only requests whose path falls into this group, as the statistics list them.
- `search` (string, optional) typetext `<string>`
  Only requests whose client address, user or path contains this text, ignoring case.
- `since` (integer, optional) typetext `<integer> (0 - 253402300799)`; minimum 0; maximum 253402300799
  Only requests logged at or after this UNIX epoch.
- `until` (integer, optional) typetext `<integer> (0 - 253402300799)`; minimum 0; maximum 253402300799
  Only requests logged at or before this UNIX epoch.

### Return data

- type: `object`
- properties:
  - `complete` (boolean, required)
    Whether this page and the ones before it covered the whole log, without any gap.
    With 'after', whether this page holds all requests logged since.
  - `dated-copies` (array, optional)
    Rotated copies named by date, as logrotate's 'dateext' names them, which are not
    read but can hold older requests. Only on the last page.
    - type: `array`
      Rotated copies named by date, as logrotate's 'dateext' names them, which are not
      read but can hold older requests. Only on the last page.
    - items:
      - type: `string`
  - `entries` (array, required)
    The matching requests, from the end of the log and its newest rotated copy on, in
    reverse order of logging. Their times need not decrease strictly, as requests can
    get logged late and rotated copies can overlap.
    - type: `array`
      The matching requests, from the end of the log and its newest rotated copy on,
      in reverse order of logging. Their times need not decrease strictly, as requests
      can get logged late and rotated copies can overlap.
    - items:
      - type: `object`
      - properties:
        - `auth-id` (string, optional)
          The authenticated user or API token.
        - `client` (string, optional) format `ip`
          The client address.
        - `http-version` (string, optional)
          The HTTP version, omitted if the request was not read or its attribution is
          ambiguous.
        - `method` (string, optional)
          The HTTP method, with special characters escaped as \xHH since pve-http-server
          6.0.6. Omitted if the request was not read or its attribution is ambiguous.
        - `request-line` (string, optional)
          The raw request region of the log line, if it contains more than method, URI and
          HTTP version, like text around the request before pve-http-server 6.0.6, or another
          record after a cut line. Only returned to root@pam, as it includes query parameter
          values.
        - `size` (integer, optional)
          The size of the response body in bytes, omitted when not logged or when the outcome
          is ambiguous.
        - `status` (integer, optional)
          The HTTP status code, omitted when the log line leaves the outcome ambiguous.
        - `time` (integer, required)
          When the request was logged, as UNIX epoch.
        - `uri` (string, optional)
          The request target as logged, normally percent-encoded, as sent by the client before
          pve-http-server 6.0.6. Omitted if the request was not read or its attribution is
          ambiguous.
        - `utc-offset` (integer, required)
          The offset of the node's local time to UTC, in seconds.
  - `gaps` (array, required)
    The parts of the log this page skipped, as they could not be read.
    - type: `array`
      The parts of the log this page skipped, as they could not be read.
    - items:
      - type: `object`
      - properties:
        - `end` (integer, optional)
          Where the skipped part ends, missing if at the end of a compressed copy.
        - `file` (string, required)
          The name of the file.
        - `reason` (string, required) enum `too-large`, `damaged`
          Why the part was skipped: reaching it needs decompressing more of a compressed copy
          than one page reads, or the copy is damaged.
        - `start` (integer, required)
          Where the skipped part starts, as offset in the uncompressed data.
  - `head-cursor` (string, optional)
    Where the log ended when this page started, to get the requests logged since with
    'after'. Missing on pages continuing at a cursor, and if the log has no complete
    line yet or ends in an unfinished overlong one.
  - `invalid-lines` (integer, required)
    The number of lines this page looked at that failed to parse.
  - `next-cursor` (string, optional)
    Where the next page continues, missing if no older requests are left to look at.
  - `searched-back-to` (integer, optional)
    The time of the oldest request this page looked at, matching or not, as UNIX epoch.
    Requests are not strictly ordered in the log, so older ones can still follow.

## `GET /nodes/{node}/access-log/stats`

Count the requests of the API access log of pveproxy and spiceproxy, including its rotated copies, in a time range, which defaults to the last day. As the log is not ordered by time, the counting reads through the files like a page of the access log does, as much as one page at most, and tells which parts of the files it covered.

- HTTP: `GET`
- Path: `/nodes/{node}/access-log/stats`

### Permissions

Check: `["perm", "/nodes/{node}", ["Sys.Syslog"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `auth-id` (string, optional) typetext `<string>`
  Only requests whose user or API token contains this text, ignoring case, so a user
  also matches its own API tokens.
- `auth-id-exact` (boolean, optional) typetext `<boolean>`
  Whether 'auth-id' only matches itself as a whole, so a user does not match its API
  tokens, and '-' matches requests without any.
- `bucket` (integer, optional) typetext `<integer> (1 - 9223372036854775807)`; minimum 1; maximum 9223372036854775807
  The length of a histogram bucket in seconds, chosen for at most 300 buckets if not
  set.
- `client` (string, optional) format `ip`; typetext `<string>`
  Only requests from this client address.
- `max-status` (integer, optional) typetext `<integer> (100 - 999)`; minimum 100; maximum 999
  Only responses with a known HTTP status code of at most this value.
- `method` (string, optional) typetext `<string>`
  Only requests with this HTTP method.
- `min-status` (integer, optional) typetext `<integer> (100 - 999)`; minimum 100; maximum 999
  Only responses with a known HTTP status code of at least this value.
- `path` (string, optional) typetext `<string>`
  Only requests whose path contains this text.
- `path-group` (string, optional) typetext `<string>`
  Only requests whose path falls into this group, as the statistics list them.
- `search` (string, optional) typetext `<string>`
  Only requests whose client address, user or path contains this text, ignoring case.
- `since` (integer, optional) typetext `<integer> (0 - 253402300799)`; minimum 0; maximum 253402300799
  Only requests logged at or after this UNIX epoch.
- `top` (integer, optional) default `10`; typetext `<integer> (1 - 100)`; minimum 1; maximum 100
  The number of values with the most requests to list.
- `until` (integer, optional) typetext `<integer> (0 - 253402300799)`; minimum 0; maximum 253402300799
  Only requests logged at or before this UNIX epoch.

### Return data

- type: `object`
- properties:
  - `auth-ids` (object, required)
    The users and API tokens with the most requests.
    - type: `object`
      The users and API tokens with the most requests.
    - properties:
      - `others` (object, required)
        The requests of all other values.
        - type: `object`
        - properties:
          - `client-errors` (integer, required)
            The number of requests with a known client-error status, 400 to 499.
          - `requests` (integer, required)
            The number of requests.
          - `server-errors` (integer, required)
            The number of requests with a known server-error status, 500 or more.
          - `unauthenticated` (integer, required)
            The number of requests without an authenticated user.
      - `rows` (array, required)
        The values with the most requests, most first.
        - type: `array`
        - items:
          - type: `object`
          - properties:
            - `client-errors` (integer, required)
              The number of requests with a known client-error status, 400 to 499.
            - `key` (string, optional)
              The value, missing for requests without one.
            - `last` (integer, required)
              When the newest of the requests got logged, as UNIX epoch.
            - `requests` (integer, required)
              The number of requests.
            - `server-errors` (integer, required)
              The number of requests with a known server-error status, 500 or more.
            - `unauthenticated` (integer, required)
              The number of requests without an authenticated user.
      - `tracked` (integer, required)
        The number of values counted separately.
      - `truncated` (boolean, required)
        Whether there were more values than get counted separately, so further ones only
        count as others, and the rows need not be the values with the most requests of all.
  - `clients` (object, required)
    The client addresses with the most requests.
    - type: `object`
      The client addresses with the most requests.
    - properties:
      - `others` (object, required)
        The requests of all other values.
        - type: `object`
        - properties:
          - `client-errors` (integer, required)
            The number of requests with a known client-error status, 400 to 499.
          - `requests` (integer, required)
            The number of requests.
          - `server-errors` (integer, required)
            The number of requests with a known server-error status, 500 or more.
          - `unauthenticated` (integer, required)
            The number of requests without an authenticated user.
      - `rows` (array, required)
        The values with the most requests, most first.
        - type: `array`
        - items:
          - type: `object`
          - properties:
            - `client-errors` (integer, required)
              The number of requests with a known client-error status, 400 to 499.
            - `key` (string, optional)
              The value, missing for requests without one.
            - `last` (integer, required)
              When the newest of the requests got logged, as UNIX epoch.
            - `requests` (integer, required)
              The number of requests.
            - `server-errors` (integer, required)
              The number of requests with a known server-error status, 500 or more.
            - `unauthenticated` (integer, required)
              The number of requests without an authenticated user.
      - `tracked` (integer, required)
        The number of values counted separately.
      - `truncated` (boolean, required)
        Whether there were more values than get counted separately, so further ones only
        count as others, and the rows need not be the values with the most requests of all.
  - `complete` (boolean, required)
    Whether all lines of all files got counted. Otherwise, the counts are only those of
    the covered parts.
  - `covered` (array, required)
    The parts of the files that got counted, newest first.
    - type: `array`
      The parts of the files that got counted, newest first.
    - items:
      - type: `object`
      - properties:
        - `end` (integer, required)
          Where the part ends, as offset in the uncompressed data.
        - `file` (string, required)
          The name of the file.
        - `start` (integer, required)
          Where the part starts, as offset in the uncompressed data.
  - `dated-copies` (array, optional)
    Rotated copies named by date, as logrotate's 'dateext' names them, which are not
    counted but can hold requests of the time range.
    - type: `array`
      Rotated copies named by date, as logrotate's 'dateext' names them, which are not
      counted but can hold requests of the time range.
    - items:
      - type: `string`
  - `gaps` (array, required)
    The damaged compressed copy the counting stopped at.
    - type: `array`
      The damaged compressed copy the counting stopped at.
    - items:
      - type: `object`
      - properties:
        - `end` (integer, optional)
          Where the skipped part ends, missing if at the end of a compressed copy.
        - `file` (string, required)
          The name of the file.
        - `reason` (string, required) enum `too-large`, `damaged`
          Why the part was skipped: reaching it needs decompressing more of a compressed copy
          than one page reads, or the copy is damaged.
        - `start` (integer, required)
          Where the skipped part starts, as offset in the uncompressed data.
  - `histogram` (object, required)
    The matching requests over the time range.
    - type: `object`
      The matching requests over the time range.
    - properties:
      - `bucket` (integer, required)
        The length of a bucket in seconds.
      - `counts` (array, required)
        The requests of each bucket.
        - type: `array`
        - items:
          - type: `object`
          - properties:
            - `client-errors` (integer, required)
              The number of requests with a known client-error status, 400 to 499.
            - `requests` (integer, required)
              The number of requests.
            - `server-errors` (integer, required)
              The number of requests with a known server-error status, 500 or more.
            - `unauthenticated` (integer, required)
              The number of requests without an authenticated user.
      - `start` (integer, required)
        The start of the first bucket, as UNIX epoch.
  - `invalid-lines` (integer, required)
    The number of lines that failed to parse, of the ones parsed completely. Lines whose
    first fields already rule them out do not get parsed further.
  - `path-groups` (object, required)
    The path groups with the most requests, which replace the parts of API paths naming
    objects, like IDs, with placeholders.
    - type: `object`
      The path groups with the most requests, which replace the parts of API paths
      naming objects, like IDs, with placeholders.
    - properties:
      - `others` (object, required)
        The requests of all other values.
        - type: `object`
        - properties:
          - `client-errors` (integer, required)
            The number of requests with a known client-error status, 400 to 499.
          - `requests` (integer, required)
            The number of requests.
          - `server-errors` (integer, required)
            The number of requests with a known server-error status, 500 or more.
          - `unauthenticated` (integer, required)
            The number of requests without an authenticated user.
      - `rows` (array, required)
        The values with the most requests, most first.
        - type: `array`
        - items:
          - type: `object`
          - properties:
            - `client-errors` (integer, required)
              The number of requests with a known client-error status, 400 to 499.
            - `key` (string, optional)
              The value, missing for requests without one.
            - `last` (integer, required)
              When the newest of the requests got logged, as UNIX epoch.
            - `requests` (integer, required)
              The number of requests.
            - `server-errors` (integer, required)
              The number of requests with a known server-error status, 500 or more.
            - `unauthenticated` (integer, required)
              The number of requests without an authenticated user.
      - `tracked` (integer, required)
        The number of values counted separately.
      - `truncated` (boolean, required)
        Whether there were more values than get counted separately, so further ones only
        count as others, and the rows need not be the values with the most requests of all.
  - `searched-back-to` (integer, optional)
    The time of the oldest request looked at, matching or not, as UNIX epoch. Requests
    are not strictly ordered in the log, so this does not bound the covered time.
  - `since` (integer, required)
    The start of the time range, as UNIX epoch.
  - `statuses` (object, required)
    The status codes with the most requests. A missing key denotes an unknown status.
    Error counts include only requests with a known status.
    - type: `object`
      The status codes with the most requests. A missing key denotes an unknown
      status. Error counts include only requests with a known status.
    - properties:
      - `others` (object, required)
        The requests of all other values.
        - type: `object`
        - properties:
          - `client-errors` (integer, required)
            The number of requests with a known client-error status, 400 to 499.
          - `requests` (integer, required)
            The number of requests.
          - `server-errors` (integer, required)
            The number of requests with a known server-error status, 500 or more.
          - `unauthenticated` (integer, required)
            The number of requests without an authenticated user.
      - `rows` (array, required)
        The values with the most requests, most first.
        - type: `array`
        - items:
          - type: `object`
          - properties:
            - `client-errors` (integer, required)
              The number of requests with a known client-error status, 400 to 499.
            - `key` (string, optional)
              The value, missing for requests without one.
            - `last` (integer, required)
              When the newest of the requests got logged, as UNIX epoch.
            - `requests` (integer, required)
              The number of requests.
            - `server-errors` (integer, required)
              The number of requests with a known server-error status, 500 or more.
            - `unauthenticated` (integer, required)
              The number of requests without an authenticated user.
      - `tracked` (integer, required)
        The number of values counted separately.
      - `truncated` (boolean, required)
        Whether there were more values than get counted separately, so further ones only
        count as others, and the rows need not be the values with the most requests of all.
  - `stopped` (string, optional) enum `read-budget`, `parse-budget`, `damaged`
    Why the counting stopped before the oldest file ended.
  - `total` (object, required)
    The counts of all matching requests.
    - type: `object`
      The counts of all matching requests.
    - properties:
      - `client-errors` (integer, required)
        The number of requests with a known client-error status, 400 to 499.
      - `requests` (integer, required)
        The number of requests.
      - `server-errors` (integer, required)
        The number of requests with a known server-error status, 500 or more.
      - `unauthenticated` (integer, required)
        The number of requests without an authenticated user.
  - `until` (integer, required)
    The end of the time range, as UNIX epoch.

## `GET /nodes/{node}/query-oci-repo-tags`

List all tags for an OCI repository reference.

- HTTP: `GET`
- Path: `/nodes/{node}/query-oci-repo-tags`

### Permissions

Check: `["perm", "/nodes/{node}", ["Sys.AccessNetwork"]]`

API tokens allowed: `1`.

### Parameters

- `reference` (string, required) pattern `^(?:(?:[a-zA-Z\d]|[a-zA-Z\d][a-zA-Z\d-]*[a-zA-Z\d])(?:\.(?:[a-zA-Z\d]|[a-zA-Z\d][a-zA-Z\d-]*[a-zA-Z\d]))*(?::\d+)?/)?[a-z\d]+(?:(?:[._]|__|[-]*)[a-z\d]+)*(?:/[a-z\d]+(?:(?:[._]|__|[-]*)[a-z\d]+)*)*$`
  The reference to the repository to query tags from.

### Return data

- type: `array`
- items:
  - type: `string`

## `GET /nodes/{node}/query-url-metadata`

Query metadata of an URL: file size, file name and mime type.

- HTTP: `GET`
- Path: `/nodes/{node}/query-url-metadata`

### Permissions

Check: `["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/nodes/{node}", ["Sys.AccessNetwork"]]]`

API tokens allowed: `1`.

### Parameters

- `url` (string, required) pattern `https?://.*`
  The URL to query the metadata from.
- `verify-certificates` (boolean, optional) default `1`; typetext `<boolean>`
  If false, no SSL/TLS certificates will be verified.

### Return data

- type: `object`
- properties:
  - `filename` (string, optional)
  - `mimetype` (string, optional)
  - `size` (integer, optional)

## `POST /nodes/{node}/suspendall`

Suspend all VMs.

- HTTP: `POST`
- Path: `/nodes/{node}/suspendall`

### Permissions

The 'VM.PowerMgmt' permission is required on '/' or on '/vms/<ID>' for each ID passed
via the 'vms' parameter. Additionally, you need 'VM.Config.Disk' on the '/vms/{vmid}'
path and 'Datastore.AllocateSpace' for the configured state-storage(s)
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `max-workers` (integer, optional) typetext `<integer> (1 - 64)`; minimum 1; maximum 64
  Maximal number of parallel migration job. If not set, uses'max_workers' from
  datacenter.cfg, and if that's not set the available'
  .' CPU threads, clamped to a maximum of 8, are used.
- `vms` (string, optional) format `pve-vmid-list`; typetext `<string>`
  Only consider Guests with these IDs.

### Return data

- type: `string`

## `PUT /nodes/{node}/maintenance`

Enable or disable maintenance mode for the node. Currently, this only requests the HA node maintenance mode.

- HTTP: `PUT`
- Path: `/nodes/{node}/maintenance`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `maintenance-mode` (string, required) enum `enable`, `disable`
  Specifies whether the maintenance mode for the specified node should be enabled or
  disabled.

### Return data

- type: `null`
