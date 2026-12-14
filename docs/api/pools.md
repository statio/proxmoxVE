# pools

Source: Proxmox VE API definition in `pve-docs` 9.3.1 `usr/share/pve-docs/api-viewer/apidoc.js`.

## `DELETE /pools`

Delete pool.

- HTTP: `DELETE`
- Path: `/pools`

### Permissions

You can only delete empty pools (no members).
Check: `["perm", "/pool/{poolid}", ["Pool.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `poolid` (string, required) format `pve-poolid`; typetext `<string>`

### Return data

- type: `null`

## `PUT /pools`

Update pool.

- HTTP: `PUT`
- Path: `/pools`

### Permissions

You also need the right to modify permissions on any object you add/delete.
Check: `["perm", "/pool/{poolid}", ["Pool.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `allow-move` (boolean, optional) default `0`; typetext `<boolean>`
  Allow adding a guest even if already in another pool. The guest will be removed from
  its current pool and added to this one.
- `comment` (string, optional) typetext `<string>`
- `delete` (boolean, optional) default `0`; typetext `<boolean>`
  Remove the passed VMIDs, storage IDs and/or network resources instead of adding
  them.
- `network` (string, optional) format `pve-pool-network-list`; typetext `vnet/<zone>/<vnet>[/<tag>|/*]`
  List of network resources to add or remove from this pool. 'vnet/<zone>/<vnet>'
  allows network devices on the VNet without VLAN tag or trunks, a trailing '/<tag>'
  allows that VLAN tag, and '/*' allows the VNet with or without any VLAN tag. This
  only controls the network device configuration, a device without VLAN tag can still
  carry tagged guest traffic on a VLAN-aware VNet.
- `poolid` (string, required) format `pve-poolid`; typetext `<string>`
- `storage` (string, optional) format `pve-storage-id-list`; typetext `<string>`
  List of storage IDs to add or remove from this pool.
- `vms` (string, optional) format `pve-vmid-list`; typetext `<string>`
  List of guest VMIDs to add or remove from this pool.

### Return data

- type: `null`
