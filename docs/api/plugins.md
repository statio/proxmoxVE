# plugins

Source: Proxmox VE API definition in `pve-docs` 9.3.1 `usr/share/pve-docs/api-viewer/apidoc.js`.

## `GET /plugins`

Directory index.

- HTTP: `GET`
- Path: `/plugins`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `subdir` (string, required)

## `GET /plugins/storage`

Directory index.

- HTTP: `GET`
- Path: `/plugins/storage`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `subdir` (string, required)

## `GET /plugins/storage/plugin`

List all available storage plugins and their metadata.

- HTTP: `GET`
- Path: `/plugins/storage/plugin`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

- `origin` (string, optional) enum `builtin`, `custom`
  Only list plugins of this origin.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `content` (object, required)
      The content types of the plugin.
      - type: `object`
        The content types of the plugin.
      - properties:
        - `default` (array, required)
          The content types enabled by default.
        - `supported` (array, required)
          The content types the plugin supports.
    - `display-name` (string, optional)
      The name of the storage type, if the plugin provides one.
    - `origin` (string, required) enum `builtin`, `custom`
      Whether the plugin is shipped with Proxmox VE ('builtin') or installed separately
      ('custom').
    - `schema` (object, required)
    - `type` (string, required) enum `btrfs`, `cephfs`, `cifs`, `dir`, `esxi`, `iscsi`, `iscsidirect`, `lvm`, `lvmthin`, `nfs`, `nvmeof`, `pbs`, `rbd`, `zfs`, `zfspool`
      The storage type of the plugin.

## `GET /plugins/storage/plugin/{type}`

Fetch metadata of a storage plugin.

- HTTP: `GET`
- Path: `/plugins/storage/plugin/{type}`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `content` (object, required)
    The content types of the plugin.
    - type: `object`
      The content types of the plugin.
    - properties:
      - `default` (array, required)
        The content types enabled by default.
        - type: `array`
        - items:
          - type: `string`
      - `supported` (array, required)
        The content types the plugin supports.
        - type: `array`
        - items:
          - type: `string`
  - `display-name` (string, optional)
    The name of the storage type, if the plugin provides one.
  - `origin` (string, required) enum `builtin`, `custom`
    Whether the plugin is shipped with Proxmox VE ('builtin') or installed separately
    ('custom').
  - `schema` (object, required)
  - `type` (string, required) enum `btrfs`, `cephfs`, `cifs`, `dir`, `esxi`, `iscsi`, `iscsidirect`, `lvm`, `lvmthin`, `nfs`, `nvmeof`, `pbs`, `rbd`, `zfs`, `zfspool`
    The storage type of the plugin.
