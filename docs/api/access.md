# access

Source: Proxmox VE API definition in `pve-docs` 9.3.1 `usr/share/pve-docs/api-viewer/apidoc.js`.

## `PUT /access/users/{userid}/unlock-tfa`

Unlock a user's TFA authentication.

- HTTP: `PUT`
- Path: `/access/users/{userid}/unlock-tfa`

### Permissions

Check: `["userid-group", ["User.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `boolean`

## `POST /access/vncticket`

verify VNC authentication ticket.

- HTTP: `POST`
- Path: `/access/vncticket`

### Permissions

You need to pass valid credientials.
User: `world`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `authid` (string, required) typetext `<string>`
  UserId or token
- `path` (string, required) typetext `<string>`
  Verify ticket, and check if user have access 'privs' on 'path'
- `port` (integer, optional) typetext `<integer>`
  Verify that the ticket is valid for this port.
- `privs` (string, required) format `pve-priv-list`; typetext `<string>`
  Verify ticket, and check if user have access 'privs' on 'path'
- `vncticket` (string, required) typetext `<string>`
  The VNC ticket.

### Return data

- type: `null`
