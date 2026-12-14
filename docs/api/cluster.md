# cluster

Source: Proxmox VE API definition in `pve-docs` 9.3.1 `usr/share/pve-docs/api-viewer/apidoc.js`.

## `GET /cluster/metrics/export`

Retrieve metrics of the cluster.

- HTTP: `GET`
- Path: `/cluster/metrics/export`

### Permissions

Check: `["perm", "/", ["Sys.Audit"]]`

API tokens allowed: `1`.

### Parameters

- `history` (boolean, optional) default `0`; typetext `<boolean>`
  Also return historic values. Returns full available metric history unless `start-
  time` is also set
- `local-only` (boolean, optional) default `0`; typetext `<boolean>`
  Only return metrics for the current node instead of the whole cluster
- `node-list` (string, optional) typetext `<string>`
  Only return metrics from nodes passed as comma-separated list
- `start-time` (integer, optional) default `0`; typetext `<integer>`
  Only include metrics with a timestamp > start-time.

### Return data

- type: `object`
- properties:
  - `data` (array, required)
    Array of system metrics. Metrics are sorted by their timestamp.
    - type: `array`
      Array of system metrics. Metrics are sorted by their timestamp.
    - items:
      - type: `object`
      - properties:
        - `id` (string, required)
          Unique identifier for this metric object, for instance 'node/<nodename>' or
          'qemu/<vmid>'.
        - `metric` (string, required)
          Name of the metric.
        - `timestamp` (integer, required)
          Time at which this metric was observed
        - `type` (string, required) enum `gauge`, `counter`, `derive`
          Type of the metric.
        - `value` (number, required)
          Metric value.

## `GET /cluster/notifications`

Index for notification-related API endpoints.

- HTTP: `GET`
- Path: `/cluster/notifications`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`

## `GET /cluster/notifications/matcher-fields`

Returns known notification metadata fields

- HTTP: `GET`
- Path: `/cluster/notifications/matcher-fields`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `name` (string, required)
      Name of the field.

## `GET /cluster/notifications/matcher-field-values`

Returns known notification metadata fields and their known values

- HTTP: `GET`
- Path: `/cluster/notifications/matcher-field-values`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `comment` (string, optional)
      Additional comment for this value.
    - `field` (string, required)
      Field this value belongs to.
    - `value` (string, required)
      Notification metadata value known by the system.

## `GET /cluster/notifications/endpoints`

Index for all available endpoint types.

- HTTP: `GET`
- Path: `/cluster/notifications/endpoints`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`

## `GET /cluster/notifications/endpoints/sendmail`

Returns a list of all sendmail endpoints

- HTTP: `GET`
- Path: `/cluster/notifications/endpoints/sendmail`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `author` (string, optional)
      Author of the mail
    - `comment` (string, optional)
      Comment
    - `disable` (boolean, optional) default `0`
      Disable this target
    - `from-address` (string, optional)
      `From` address for the mail
    - `mailto` (array, optional)
      List of email recipients
      - type: `array`
        List of email recipients
      - items:
        - type: `string`
    - `mailto-user` (array, optional)
      List of users
      - type: `array`
        List of users
      - items:
        - type: `string`
    - `name` (string, required) format `pve-configid`
      The name of the endpoint.
    - `origin` (string, required) enum `user-created`, `builtin`, `modified-builtin`
      Show if this entry was created by a user or was built-in

## `POST /cluster/notifications/endpoints/sendmail`

Create a new sendmail endpoint

- HTTP: `POST`
- Path: `/cluster/notifications/endpoints/sendmail`

### Permissions

Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `author` (string, optional) typetext `<string>`
  Author of the mail
- `comment` (string, optional) typetext `<string>`
  Comment
- `disable` (boolean, optional) default `0`; typetext `<boolean>`
  Disable this target
- `from-address` (string, optional) typetext `<string>`
  `From` address for the mail
- `mailto` (array, optional) typetext `<array>`
  List of email recipients
- `mailto-user` (array, optional) typetext `<array>`
  List of users
- `name` (string, required) format `pve-configid`; typetext `<string>`
  The name of the endpoint.

### Return data

- type: `null`

## `DELETE /cluster/notifications/endpoints/sendmail/{name}`

Remove sendmail endpoint

- HTTP: `DELETE`
- Path: `/cluster/notifications/endpoints/sendmail/{name}`

### Permissions

Check: `["perm", "/mapping/notifications", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/notifications/endpoints/sendmail/{name}`

Return a specific sendmail endpoint

- HTTP: `GET`
- Path: `/cluster/notifications/endpoints/sendmail/{name}`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `author` (string, optional)
    Author of the mail
  - `comment` (string, optional)
    Comment
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `disable` (boolean, optional) default `0`
    Disable this target
  - `from-address` (string, optional)
    `From` address for the mail
  - `mailto` (array, optional)
    List of email recipients
    - type: `array`
      List of email recipients
    - items:
      - type: `string`
  - `mailto-user` (array, optional)
    List of users
    - type: `array`
      List of users
    - items:
      - type: `string`
  - `name` (string, required) format `pve-configid`
    The name of the endpoint.

## `PUT /cluster/notifications/endpoints/sendmail/{name}`

Update existing sendmail endpoint

- HTTP: `PUT`
- Path: `/cluster/notifications/endpoints/sendmail/{name}`

### Permissions

Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `author` (string, optional) typetext `<string>`
  Author of the mail
- `comment` (string, optional) typetext `<string>`
  Comment
- `delete` (array, optional) typetext `<array>`
  A list of settings you want to delete.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `disable` (boolean, optional) default `0`; typetext `<boolean>`
  Disable this target
- `from-address` (string, optional) typetext `<string>`
  `From` address for the mail
- `mailto` (array, optional) typetext `<array>`
  List of email recipients
- `mailto-user` (array, optional) typetext `<array>`
  List of users

### Return data

- type: `null`

## `GET /cluster/notifications/endpoints/gotify`

Returns a list of all gotify endpoints

- HTTP: `GET`
- Path: `/cluster/notifications/endpoints/gotify`

### Permissions

Check: `["perm", "/mapping/notifications", ["Mapping.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `comment` (string, optional)
      Comment
    - `disable` (boolean, optional) default `0`
      Disable this target
    - `name` (string, required) format `pve-configid`
      The name of the endpoint.
    - `origin` (string, required) enum `user-created`, `builtin`, `modified-builtin`
      Show if this entry was created by a user or was built-in
    - `server` (string, required)
      Server URL

## `POST /cluster/notifications/endpoints/gotify`

Create a new gotify endpoint

- HTTP: `POST`
- Path: `/cluster/notifications/endpoints/gotify`

### Permissions

Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `comment` (string, optional) typetext `<string>`
  Comment
- `disable` (boolean, optional) default `0`; typetext `<boolean>`
  Disable this target
- `name` (string, required) format `pve-configid`; typetext `<string>`
  The name of the endpoint.
- `server` (string, required) typetext `<string>`
  Server URL
- `token` (string, required) typetext `<string>`
  Secret token

### Return data

- type: `null`

## `DELETE /cluster/notifications/endpoints/gotify/{name}`

Remove gotify endpoint

- HTTP: `DELETE`
- Path: `/cluster/notifications/endpoints/gotify/{name}`

### Permissions

Check: `["perm", "/mapping/notifications", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/notifications/endpoints/gotify/{name}`

Return a specific gotify endpoint

- HTTP: `GET`
- Path: `/cluster/notifications/endpoints/gotify/{name}`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `comment` (string, optional)
    Comment
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `disable` (boolean, optional) default `0`
    Disable this target
  - `name` (string, required) format `pve-configid`
    The name of the endpoint.
  - `server` (string, required)
    Server URL

## `PUT /cluster/notifications/endpoints/gotify/{name}`

Update existing gotify endpoint

- HTTP: `PUT`
- Path: `/cluster/notifications/endpoints/gotify/{name}`

### Permissions

Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `comment` (string, optional) typetext `<string>`
  Comment
- `delete` (array, optional) typetext `<array>`
  A list of settings you want to delete.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `disable` (boolean, optional) default `0`; typetext `<boolean>`
  Disable this target
- `server` (string, optional) typetext `<string>`
  Server URL
- `token` (string, optional) typetext `<string>`
  Secret token

### Return data

- type: `null`

## `GET /cluster/notifications/endpoints/smtp`

Returns a list of all smtp endpoints

- HTTP: `GET`
- Path: `/cluster/notifications/endpoints/smtp`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `author` (string, optional)
      Author of the mail. Defaults to 'Proxmox VE'.
    - `comment` (string, optional)
      Comment
    - `disable` (boolean, optional) default `0`
      Disable this target
    - `from-address` (string, required)
      `From` address for the mail
    - `mailto` (array, optional)
      List of email recipients
      - type: `array`
        List of email recipients
      - items:
        - type: `string`
    - `mailto-user` (array, optional)
      List of users
      - type: `array`
        List of users
      - items:
        - type: `string`
    - `mode` (string, optional) default `"tls"`; enum `insecure`, `starttls`, `tls`
      Determine which encryption method shall be used for the connection.
    - `name` (string, required) format `pve-configid`
      The name of the endpoint.
    - `origin` (string, required) enum `user-created`, `builtin`, `modified-builtin`
      Show if this entry was created by a user or was built-in
    - `port` (integer, optional)
      The port to be used. Defaults to 465 for TLS based connections, 587 for STARTTLS
      based connections and port 25 for insecure plain-text connections.
    - `server` (string, required)
      The address of the SMTP server.
    - `username` (string, optional)
      Username for SMTP authentication

## `POST /cluster/notifications/endpoints/smtp`

Create a new smtp endpoint

- HTTP: `POST`
- Path: `/cluster/notifications/endpoints/smtp`

### Permissions

Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `author` (string, optional) typetext `<string>`
  Author of the mail. Defaults to 'Proxmox VE'.
- `comment` (string, optional) typetext `<string>`
  Comment
- `disable` (boolean, optional) default `0`; typetext `<boolean>`
  Disable this target
- `from-address` (string, required) typetext `<string>`
  `From` address for the mail
- `mailto` (array, optional) typetext `<array>`
  List of email recipients
- `mailto-user` (array, optional) typetext `<array>`
  List of users
- `mode` (string, optional) default `"tls"`; enum `insecure`, `starttls`, `tls`
  Determine which encryption method shall be used for the connection.
- `name` (string, required) format `pve-configid`; typetext `<string>`
  The name of the endpoint.
- `password` (string, optional) typetext `<string>`
  Password for SMTP authentication
- `port` (integer, optional) typetext `<integer>`
  The port to be used. Defaults to 465 for TLS based connections, 587 for STARTTLS
  based connections and port 25 for insecure plain-text connections.
- `server` (string, required) typetext `<string>`
  The address of the SMTP server.
- `username` (string, optional) typetext `<string>`
  Username for SMTP authentication

### Return data

- type: `null`

## `DELETE /cluster/notifications/endpoints/smtp/{name}`

Remove smtp endpoint

- HTTP: `DELETE`
- Path: `/cluster/notifications/endpoints/smtp/{name}`

### Permissions

Check: `["perm", "/mapping/notifications", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/notifications/endpoints/smtp/{name}`

Return a specific smtp endpoint

- HTTP: `GET`
- Path: `/cluster/notifications/endpoints/smtp/{name}`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `author` (string, optional)
    Author of the mail. Defaults to 'Proxmox VE'.
  - `comment` (string, optional)
    Comment
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `disable` (boolean, optional) default `0`
    Disable this target
  - `from-address` (string, required)
    `From` address for the mail
  - `mailto` (array, optional)
    List of email recipients
    - type: `array`
      List of email recipients
    - items:
      - type: `string`
  - `mailto-user` (array, optional)
    List of users
    - type: `array`
      List of users
    - items:
      - type: `string`
  - `mode` (string, optional) default `"tls"`; enum `insecure`, `starttls`, `tls`
    Determine which encryption method shall be used for the connection.
  - `name` (string, required) format `pve-configid`
    The name of the endpoint.
  - `port` (integer, optional)
    The port to be used. Defaults to 465 for TLS based connections, 587 for STARTTLS
    based connections and port 25 for insecure plain-text connections.
  - `server` (string, required)
    The address of the SMTP server.
  - `username` (string, optional)
    Username for SMTP authentication

## `PUT /cluster/notifications/endpoints/smtp/{name}`

Update existing smtp endpoint

- HTTP: `PUT`
- Path: `/cluster/notifications/endpoints/smtp/{name}`

### Permissions

Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `author` (string, optional) typetext `<string>`
  Author of the mail. Defaults to 'Proxmox VE'.
- `comment` (string, optional) typetext `<string>`
  Comment
- `delete` (array, optional) typetext `<array>`
  A list of settings you want to delete.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `disable` (boolean, optional) default `0`; typetext `<boolean>`
  Disable this target
- `from-address` (string, optional) typetext `<string>`
  `From` address for the mail
- `mailto` (array, optional) typetext `<array>`
  List of email recipients
- `mailto-user` (array, optional) typetext `<array>`
  List of users
- `mode` (string, optional) default `"tls"`; enum `insecure`, `starttls`, `tls`
  Determine which encryption method shall be used for the connection.
- `password` (string, optional) typetext `<string>`
  Password for SMTP authentication
- `port` (integer, optional) typetext `<integer>`
  The port to be used. Defaults to 465 for TLS based connections, 587 for STARTTLS
  based connections and port 25 for insecure plain-text connections.
- `server` (string, optional) typetext `<string>`
  The address of the SMTP server.
- `username` (string, optional) typetext `<string>`
  Username for SMTP authentication

### Return data

- type: `null`

## `GET /cluster/notifications/endpoints/webhook`

Returns a list of all webhook endpoints

- HTTP: `GET`
- Path: `/cluster/notifications/endpoints/webhook`

### Permissions

Check: `["perm", "/mapping/notifications", ["Mapping.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `body` (string, optional)
      HTTP body, base64 encoded
    - `comment` (string, optional)
      Comment
    - `disable` (boolean, optional) default `0`
      Disable this target
    - `header` (array, optional)
      HTTP headers to set. These have to be formatted as a property string in the format
      name=<name>,value=<base64 of value>
      - type: `array`
        HTTP headers to set. These have to be formatted as a property string in the
        format name=<name>,value=<base64 of value>
      - items:
        - type: `string`
    - `method` (string, required) enum `post`, `put`, `get`
      HTTP method
    - `name` (string, required) format `pve-configid`
      The name of the endpoint.
    - `origin` (string, required) enum `user-created`, `builtin`, `modified-builtin`
      Show if this entry was created by a user or was built-in
    - `secret` (array, optional)
      Secrets to set. These have to be formatted as a property string in the format
      name=<name>,value=<base64 of value>
      - type: `array`
        Secrets to set. These have to be formatted as a property string in the format
        name=<name>,value=<base64 of value>
      - items:
        - type: `string`
    - `url` (string, required)
      Server URL

## `POST /cluster/notifications/endpoints/webhook`

Create a new webhook endpoint

- HTTP: `POST`
- Path: `/cluster/notifications/endpoints/webhook`

### Permissions

Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `body` (string, optional) typetext `<string>`
  HTTP body, base64 encoded
- `comment` (string, optional) typetext `<string>`
  Comment
- `disable` (boolean, optional) default `0`; typetext `<boolean>`
  Disable this target
- `header` (array, optional) typetext `<array>`
  HTTP headers to set. These have to be formatted as a property string in the format
  name=<name>,value=<base64 of value>
- `method` (string, required) enum `post`, `put`, `get`
  HTTP method
- `name` (string, required) format `pve-configid`; typetext `<string>`
  The name of the endpoint.
- `secret` (array, optional) typetext `<array>`
  Secrets to set. These have to be formatted as a property string in the format
  name=<name>,value=<base64 of value>
- `url` (string, required) typetext `<string>`
  Server URL

### Return data

- type: `null`

## `DELETE /cluster/notifications/endpoints/webhook/{name}`

Remove webhook endpoint

- HTTP: `DELETE`
- Path: `/cluster/notifications/endpoints/webhook/{name}`

### Permissions

Check: `["perm", "/mapping/notifications", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/notifications/endpoints/webhook/{name}`

Return a specific webhook endpoint

- HTTP: `GET`
- Path: `/cluster/notifications/endpoints/webhook/{name}`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `body` (string, optional)
    HTTP body, base64 encoded
  - `comment` (string, optional)
    Comment
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `disable` (boolean, optional) default `0`
    Disable this target
  - `header` (array, optional)
    HTTP headers to set. These have to be formatted as a property string in the format
    name=<name>,value=<base64 of value>
    - type: `array`
      HTTP headers to set. These have to be formatted as a property string in the
      format name=<name>,value=<base64 of value>
    - items:
      - type: `string`
  - `method` (string, required) enum `post`, `put`, `get`
    HTTP method
  - `name` (string, required) format `pve-configid`
    The name of the endpoint.
  - `secret` (array, optional)
    Secrets to set. These have to be formatted as a property string in the format
    name=<name>,value=<base64 of value>
    - type: `array`
      Secrets to set. These have to be formatted as a property string in the format
      name=<name>,value=<base64 of value>
    - items:
      - type: `string`
  - `url` (string, required)
    Server URL

## `PUT /cluster/notifications/endpoints/webhook/{name}`

Update existing webhook endpoint

- HTTP: `PUT`
- Path: `/cluster/notifications/endpoints/webhook/{name}`

### Permissions

Check: `["and", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["or", ["perm", "/", ["Sys.Audit", "Sys.Modify"]], ["perm", "/", ["Sys.AccessNetwork"]]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `body` (string, optional) typetext `<string>`
  HTTP body, base64 encoded
- `comment` (string, optional) typetext `<string>`
  Comment
- `delete` (array, optional) typetext `<array>`
  A list of settings you want to delete.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `disable` (boolean, optional) default `0`; typetext `<boolean>`
  Disable this target
- `header` (array, optional) typetext `<array>`
  HTTP headers to set. These have to be formatted as a property string in the format
  name=<name>,value=<base64 of value>
- `method` (string, optional) enum `post`, `put`, `get`
  HTTP method
- `secret` (array, optional) typetext `<array>`
  Secrets to set. These have to be formatted as a property string in the format
  name=<name>,value=<base64 of value>
- `url` (string, optional) typetext `<string>`
  Server URL

### Return data

- type: `null`

## `GET /cluster/notifications/targets`

Returns a list of all entities that can be used as notification targets.

- HTTP: `GET`
- Path: `/cluster/notifications/targets`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]], ["perm", "/mapping/notifications", ["Mapping.Use"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `comment` (string, optional)
      Comment
    - `disable` (boolean, optional) default `0`
      Show if this target is disabled
    - `name` (string, required) format `pve-configid`
      Name of the target.
    - `origin` (string, required) enum `user-created`, `builtin`, `modified-builtin`
      Show if this entry was created by a user or was built-in
    - `type` (string, required) enum `sendmail`, `gotify`, `smtp`, `webhook`
      Type of the target.

## `POST /cluster/notifications/targets/{name}/test`

Send a test notification to a provided target.

- HTTP: `POST`
- Path: `/cluster/notifications/targets/{name}/test`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]], ["perm", "/mapping/notifications", ["Mapping.Use"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/notifications/matchers`

Returns a list of all matchers

- HTTP: `GET`
- Path: `/cluster/notifications/matchers`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]], ["perm", "/mapping/notifications", ["Mapping.Use"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `comment` (string, optional)
      Comment
    - `disable` (boolean, optional) default `0`
      Disable this matcher
    - `expression` (string, optional)
      Match expression as inline JSON. This option is mutually exclusive with the
      following options: match-field, match-calendar, match-severity, invert-match and
      mode. All of these can be represented as (sub)-expressions of this expression
    - `invert-match` (boolean, optional)
      Invert match of the whole matcher
    - `match-calendar` (array, optional)
      Match notification timestamp
      - type: `array`
        Match notification timestamp
      - items:
        - type: `string`
    - `match-field` (array, optional)
      Metadata fields to match (regex or exact match). Must be in the form
      (regex|exact):<field>=<value>
      - type: `array`
        Metadata fields to match (regex or exact match). Must be in the form
        (regex|exact):<field>=<value>
      - items:
        - type: `string`
    - `match-severity` (array, optional)
      Notification severities to match
      - type: `array`
        Notification severities to match
      - items:
        - type: `string`
    - `mode` (string, optional) default `"all"`; enum `all`, `any`
      Choose between 'all' and 'any' for when multiple properties are specified
    - `name` (string, required) format `pve-configid`
      Name of the matcher.
    - `origin` (string, required) enum `user-created`, `builtin`, `modified-builtin`
      Show if this entry was created by a user or was built-in
    - `target` (array, optional)
      Targets to notify on match
      - type: `array`
        Targets to notify on match
      - items:
        - type: `string`

## `POST /cluster/notifications/matchers`

Create a new matcher

- HTTP: `POST`
- Path: `/cluster/notifications/matchers`

### Permissions

Check: `["perm", "/mapping/notifications", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `comment` (string, optional) typetext `<string>`
  Comment
- `disable` (boolean, optional) default `0`; typetext `<boolean>`
  Disable this matcher
- `expression` (string, optional) typetext `<string>`
  Match expression as inline JSON. This option is mutually exclusive with the
  following options: match-field, match-calendar, match-severity, invert-match and
  mode. All of these can be represented as (sub)-expressions of this expression
- `invert-match` (boolean, optional) typetext `<boolean>`
  Invert match of the whole matcher
- `match-calendar` (array, optional) typetext `<array>`
  Match notification timestamp
- `match-field` (array, optional) typetext `<array>`
  Metadata fields to match (regex or exact match). Must be in the form
  (regex|exact):<field>=<value>
- `match-severity` (array, optional) typetext `<array>`
  Notification severities to match
- `mode` (string, optional) default `"all"`; enum `all`, `any`
  Choose between 'all' and 'any' for when multiple properties are specified
- `name` (string, required) format `pve-configid`; typetext `<string>`
  Name of the matcher.
- `target` (array, optional) typetext `<array>`
  Targets to notify on match

### Return data

- type: `null`

## `DELETE /cluster/notifications/matchers/{name}`

Remove matcher

- HTTP: `DELETE`
- Path: `/cluster/notifications/matchers/{name}`

### Permissions

Check: `["perm", "/mapping/notifications", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/notifications/matchers/{name}`

Return a specific matcher

- HTTP: `GET`
- Path: `/cluster/notifications/matchers/{name}`

### Permissions

Check: `["or", ["perm", "/mapping/notifications", ["Mapping.Modify"]], ["perm", "/mapping/notifications", ["Mapping.Audit"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `migrate-to-expression` (boolean, optional) default `0`; typetext `<boolean>`
  Automatically translate existing 'match-*', 'invert-match' and 'mode' to an
  equivalent matching 'expression'.

### Return data

- type: `object`
- properties:
  - `comment` (string, optional)
    Comment
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `disable` (boolean, optional) default `0`
    Disable this matcher
  - `expression` (string, optional)
    Match expression as inline JSON. This option is mutually exclusive with the
    following options: match-field, match-calendar, match-severity, invert-match and
    mode. All of these can be represented as (sub)-expressions of this expression
  - `invert-match` (boolean, optional)
    Invert match of the whole matcher
  - `match-calendar` (array, optional)
    Match notification timestamp
    - type: `array`
      Match notification timestamp
    - items:
      - type: `string`
  - `match-field` (array, optional)
    Metadata fields to match (regex or exact match). Must be in the form
    (regex|exact):<field>=<value>
    - type: `array`
      Metadata fields to match (regex or exact match). Must be in the form
      (regex|exact):<field>=<value>
    - items:
      - type: `string`
  - `match-severity` (array, optional)
    Notification severities to match
    - type: `array`
      Notification severities to match
    - items:
      - type: `string`
  - `mode` (string, optional) default `"all"`; enum `all`, `any`
    Choose between 'all' and 'any' for when multiple properties are specified
  - `name` (string, required) format `pve-configid`
    Name of the matcher.
  - `target` (array, optional)
    Targets to notify on match
    - type: `array`
      Targets to notify on match
    - items:
      - type: `string`

## `PUT /cluster/notifications/matchers/{name}`

Update existing matcher

- HTTP: `PUT`
- Path: `/cluster/notifications/matchers/{name}`

### Permissions

Check: `["perm", "/mapping/notifications", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `comment` (string, optional) typetext `<string>`
  Comment
- `delete` (array, optional) typetext `<array>`
  A list of settings you want to delete.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `disable` (boolean, optional) default `0`; typetext `<boolean>`
  Disable this matcher
- `expression` (string, optional) typetext `<string>`
  Match expression as inline JSON. This option is mutually exclusive with the
  following options: match-field, match-calendar, match-severity, invert-match and
  mode. All of these can be represented as (sub)-expressions of this expression
- `invert-match` (boolean, optional) typetext `<boolean>`
  Invert match of the whole matcher
- `match-calendar` (array, optional) typetext `<array>`
  Match notification timestamp
- `match-field` (array, optional) typetext `<array>`
  Metadata fields to match (regex or exact match). Must be in the form
  (regex|exact):<field>=<value>
- `match-severity` (array, optional) typetext `<array>`
  Notification severities to match
- `mode` (string, optional) default `"all"`; enum `all`, `any`
  Choose between 'all' and 'any' for when multiple properties are specified
- `target` (array, optional) typetext `<array>`
  Targets to notify on match

### Return data

- type: `null`

## `GET /cluster/qemu`

Cluster-wide QEMU index

- HTTP: `GET`
- Path: `/cluster/qemu`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`

## `GET /cluster/qemu/cpu-flags`

List of available CPU flags. Currently only implemented for x86_64, returns an empty list for aarch64.

- HTTP: `GET`
- Path: `/cluster/qemu/cpu-flags`

### Permissions

Check: `["or", ["perm", "/nodes", ["Sys.Audit"]], ["perm", "/mapping/cpu", ["Mapping.Audit", "Mapping.Use", "Mapping.Modify"], "any", 1]]`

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
      List of nodes supporting the flag with the selected acceleration type ("accel").
      - type: `array`
        List of nodes supporting the flag with the selected acceleration type ("accel").
      - items:
        - type: `string`

## `GET /cluster/qemu/custom-cpu-models`

List all custom CPU model definitions visible to the user.

- HTTP: `GET`
- Path: `/cluster/qemu/custom-cpu-models`

### Permissions

Only lists entries where the user has 'Mapping.Modify', 'Mapping.Use' or 'Mapping.Audit'
permissions on '/mapping/cpu/<name>'.
User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `cputype` (string, optional) default `"kvm64"`
      Emulated CPU type. Can be default or custom name (custom model names must be
      prefixed with 'custom-').
    - `digest` (string, optional)
      Prevent changes if current configuration file has a different digest. This can be
      used to prevent concurrent modifications.
    - `flags` (string, optional) pattern `(?^u:(?^u:([+-])([a-zA-Z0-9\-_\.]+))(;(?^u:([+-])([a-zA-Z0-9\-_\.]+)))*)`
      List of additional CPU flags separated by ';'. Use '+FLAG' to enable, '-FLAG' to
      disable a flag. There is a special 'nested-virt' shorthand which controls nested
      virtualization for the current CPU ('svm' for AMD and 'vmx' for Intel). Custom CPU
      models can specify any flag supported by QEMU/KVM, VM-specific flags must be from
      the following set for security reasons: aes, amd-no-ssb, amd-ssbd, hv-evmcs, hv-
      tlbflush, ibpb, md-clear, nested-virt, pcid, pdpe1gb, spec-ctrl, ssbd, virt-ssbd
    - `guest-phys-bits` (integer, optional) minimum 32; maximum 64
      Number of physical address bits available to the guest.
    - `hidden` (boolean, optional) default `0`
      Do not identify as a KVM virtual machine. Only affects vCPUs with x86-64
      architecture.
    - `hv-vendor-id` (string, optional) pattern `(?^u:[a-zA-Z0-9]{1,12})`
      The Hyper-V vendor ID. Some drivers or programs inside Windows guests need a
      specific ID.
    - `level` (integer, optional) minimum 0; maximum 4294967295
      Maximum input value for the basic CPUID leaves the guest can query - that is the
      vendor (leaf 0), family/model/stepping and feature bits (leaf 1), cache and topology
      info (leaves 4 and B), and so on. Higher-numbered leaves are hidden. Setting '30' is
      a common workaround for Hyper-V boot failures on Windows guests running on recent
      Intel hosts. Only applies when the vCPU architecture is x86_64.
    - `phys-bits` (string, optional) format `pve-phys-bits`
      The physical memory address bits that are reported to the guest OS. Should be
      smaller or equal to the host's. Set to 'host' to use value from host CPU, but note
      that doing so will break live migration to CPUs with other values.
    - `reported-model` (string, optional) default `"kvm64"`; enum `486`, `a64fx`, `athlon`, `Broadwell`, `Broadwell-IBRS`, `Broadwell-noTSX`, `Broadwell-noTSX-IBRS`, `Cascadelake-Server`, `Cascadelake-Server-noTSX`, `Cascadelake-Server-v2`, `Cascadelake-Server-v4`, `Cascadelake-Server-v5`, `Cascadelake-Server-v6`, `Cascadelake-Server-v7`, `ClearwaterForest`, `ClearwaterForest-v2`, `ClearwaterForest-v3`, `ClearwaterForest-v4`, `Conroe`, `Cooperlake`, `Cooperlake-v2`, `core2duo`, `coreduo`, `cortex-a35`, `cortex-a53`, `cortex-a55`, `cortex-a57`, `cortex-a710`, `cortex-a72`, `cortex-a76`, `cortex-a78ae`, `DiamondRapids`, `DiamondRapids-v2`, `EPYC`, `EPYC-Genoa`, `EPYC-Genoa-v2`, `EPYC-Genoa-v3`, `EPYC-IBPB`, `EPYC-Milan`, `EPYC-Milan-v2`, `EPYC-Milan-v3`, `EPYC-Milan-v4`, `EPYC-Rome`, `EPYC-Rome-v2`, `EPYC-Rome-v3`, `EPYC-Rome-v4`, `EPYC-Rome-v5`, `EPYC-Turin`, `EPYC-Turin-v2`, `EPYC-v3`, `EPYC-v4`, `EPYC-v5`, `GraniteRapids`, `GraniteRapids-v2`, `GraniteRapids-v3`, `GraniteRapids-v4`, `GraniteRapids-v5`, `GraniteRapids-v6`, `GraniteRapids-v7`, `Haswell`, `Haswell-IBRS`, `Haswell-noTSX`, `Haswell-noTSX-IBRS`, `host`, `Icelake-Client`, `Icelake-Client-noTSX`, `Icelake-Server`, `Icelake-Server-noTSX`, `Icelake-Server-v3`, `Icelake-Server-v4`, `Icelake-Server-v5`, `Icelake-Server-v6`, `Icelake-Server-v7`, `Icelake-Server-v8`, `Icelake-Server-v9`, `IvyBridge`, `IvyBridge-IBRS`, `KnightsMill`, `kvm32`, `kvm64`, `max`, `Nehalem`, `Nehalem-IBRS`, `neoverse-n1`, `neoverse-n2`, `neoverse-v1`, `Opteron_G1`, `Opteron_G2`, `Opteron_G3`, `Opteron_G4`, `Opteron_G5`, `Penryn`, `pentium`, `pentium2`, `pentium3`, `phenom`, `qemu32`, `qemu64`, `SandyBridge`, `SandyBridge-IBRS`, `SapphireRapids`, `SapphireRapids-v2`, `SapphireRapids-v3`, `SapphireRapids-v4`, `SapphireRapids-v5`, `SapphireRapids-v6`, `SapphireRapids-v7`, `SapphireRapids-v8`, `SierraForest`, `SierraForest-v2`, `SierraForest-v3`, `SierraForest-v4`, `SierraForest-v5`, `SierraForest-v6`, `Skylake-Client`, `Skylake-Client-IBRS`, `Skylake-Client-noTSX-IBRS`, `Skylake-Client-v4`, `Skylake-Server`, `Skylake-Server-IBRS`, `Skylake-Server-noTSX-IBRS`, `Skylake-Server-v4`, `Skylake-Server-v5`, `Skylake-Server-v6`, `Westmere`, `Westmere-IBRS`
      CPU model and vendor to report to the guest. Must be a QEMU/KVM supported model.
      Only valid for custom CPU model definitions, default models will always report
      themselves to the guest OS.

## `POST /cluster/qemu/custom-cpu-models`

Add a custom CPU model definition.

- HTTP: `POST`
- Path: `/cluster/qemu/custom-cpu-models`

### Permissions

Check: `["perm", "/mapping/cpu", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `cputype` (string, required) format `pve-configid`; typetext `<string>`
  Name for the custom CPU model. The 'custom-' prefix is optional.
- `flags` (string, optional) pattern `(?^u:(?^u:([+-])([a-zA-Z0-9\-_\.]+))(;(?^u:([+-])([a-zA-Z0-9\-_\.]+)))*)`
  List of additional CPU flags separated by ';'. Use '+FLAG' to enable, '-FLAG' to
  disable a flag. There is a special 'nested-virt' shorthand which controls nested
  virtualization for the current CPU ('svm' for AMD and 'vmx' for Intel). Custom CPU
  models can specify any flag supported by QEMU/KVM, VM-specific flags must be from
  the following set for security reasons: aes, amd-no-ssb, amd-ssbd, hv-evmcs, hv-
  tlbflush, ibpb, md-clear, nested-virt, pcid, pdpe1gb, spec-ctrl, ssbd, virt-ssbd
- `guest-phys-bits` (integer, optional) typetext `<integer> (32 - 64)`; minimum 32; maximum 64
  Number of physical address bits available to the guest.
- `hidden` (boolean, optional) default `0`; typetext `<boolean>`
  Do not identify as a KVM virtual machine. Only affects vCPUs with x86-64
  architecture.
- `hv-vendor-id` (string, optional) pattern `(?^u:[a-zA-Z0-9]{1,12})`
  The Hyper-V vendor ID. Some drivers or programs inside Windows guests need a
  specific ID.
- `level` (integer, optional) typetext `<integer> (0 - 4294967295)`; minimum 0; maximum 4294967295
  Maximum input value for the basic CPUID leaves the guest can query - that is the
  vendor (leaf 0), family/model/stepping and feature bits (leaf 1), cache and topology
  info (leaves 4 and B), and so on. Higher-numbered leaves are hidden. Setting '30' is
  a common workaround for Hyper-V boot failures on Windows guests running on recent
  Intel hosts. Only applies when the vCPU architecture is x86_64.
- `phys-bits` (string, optional) format `pve-phys-bits`; typetext `<8-64|host>`
  The physical memory address bits that are reported to the guest OS. Should be
  smaller or equal to the host's. Set to 'host' to use value from host CPU, but note
  that doing so will break live migration to CPUs with other values.
- `reported-model` (string, required) default `"kvm64"`; enum `486`, `a64fx`, `athlon`, `Broadwell`, `Broadwell-IBRS`, `Broadwell-noTSX`, `Broadwell-noTSX-IBRS`, `Cascadelake-Server`, `Cascadelake-Server-noTSX`, `Cascadelake-Server-v2`, `Cascadelake-Server-v4`, `Cascadelake-Server-v5`, `Cascadelake-Server-v6`, `Cascadelake-Server-v7`, `ClearwaterForest`, `ClearwaterForest-v2`, `ClearwaterForest-v3`, `ClearwaterForest-v4`, `Conroe`, `Cooperlake`, `Cooperlake-v2`, `core2duo`, `coreduo`, `cortex-a35`, `cortex-a53`, `cortex-a55`, `cortex-a57`, `cortex-a710`, `cortex-a72`, `cortex-a76`, `cortex-a78ae`, `DiamondRapids`, `DiamondRapids-v2`, `EPYC`, `EPYC-Genoa`, `EPYC-Genoa-v2`, `EPYC-Genoa-v3`, `EPYC-IBPB`, `EPYC-Milan`, `EPYC-Milan-v2`, `EPYC-Milan-v3`, `EPYC-Milan-v4`, `EPYC-Rome`, `EPYC-Rome-v2`, `EPYC-Rome-v3`, `EPYC-Rome-v4`, `EPYC-Rome-v5`, `EPYC-Turin`, `EPYC-Turin-v2`, `EPYC-v3`, `EPYC-v4`, `EPYC-v5`, `GraniteRapids`, `GraniteRapids-v2`, `GraniteRapids-v3`, `GraniteRapids-v4`, `GraniteRapids-v5`, `GraniteRapids-v6`, `GraniteRapids-v7`, `Haswell`, `Haswell-IBRS`, `Haswell-noTSX`, `Haswell-noTSX-IBRS`, `host`, `Icelake-Client`, `Icelake-Client-noTSX`, `Icelake-Server`, `Icelake-Server-noTSX`, `Icelake-Server-v3`, `Icelake-Server-v4`, `Icelake-Server-v5`, `Icelake-Server-v6`, `Icelake-Server-v7`, `Icelake-Server-v8`, `Icelake-Server-v9`, `IvyBridge`, `IvyBridge-IBRS`, `KnightsMill`, `kvm32`, `kvm64`, `max`, `Nehalem`, `Nehalem-IBRS`, `neoverse-n1`, `neoverse-n2`, `neoverse-v1`, `Opteron_G1`, `Opteron_G2`, `Opteron_G3`, `Opteron_G4`, `Opteron_G5`, `Penryn`, `pentium`, `pentium2`, `pentium3`, `phenom`, `qemu32`, `qemu64`, `SandyBridge`, `SandyBridge-IBRS`, `SapphireRapids`, `SapphireRapids-v2`, `SapphireRapids-v3`, `SapphireRapids-v4`, `SapphireRapids-v5`, `SapphireRapids-v6`, `SapphireRapids-v7`, `SapphireRapids-v8`, `SierraForest`, `SierraForest-v2`, `SierraForest-v3`, `SierraForest-v4`, `SierraForest-v5`, `SierraForest-v6`, `Skylake-Client`, `Skylake-Client-IBRS`, `Skylake-Client-noTSX-IBRS`, `Skylake-Client-v4`, `Skylake-Server`, `Skylake-Server-IBRS`, `Skylake-Server-noTSX-IBRS`, `Skylake-Server-v4`, `Skylake-Server-v5`, `Skylake-Server-v6`, `Westmere`, `Westmere-IBRS`
  CPU model and vendor to report to the guest. Must be a QEMU/KVM supported model.
  Only valid for custom CPU model definitions, default models will always report
  themselves to the guest OS.

### Return data

- type: `null`

## `DELETE /cluster/qemu/custom-cpu-models/{cputype}`

Delete a custom CPU model definition.

- HTTP: `DELETE`
- Path: `/cluster/qemu/custom-cpu-models/{cputype}`

### Permissions

Check: `["perm", "/mapping/cpu/{cputype}", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/qemu/custom-cpu-models/{cputype}`

Retrieve details about a specific custom CPU model.

- HTTP: `GET`
- Path: `/cluster/qemu/custom-cpu-models/{cputype}`

### Permissions

Check: `["or", ["perm", "/mapping/cpu/{cputype}", ["Mapping.Audit"]], ["perm", "/mapping/cpu/{cputype}", ["Mapping.Use"]], ["perm", "/mapping/cpu/{cputype}", ["Mapping.Modify"]]]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `cputype` (string, optional) default `"kvm64"`
    Emulated CPU type. Can be default or custom name (custom model names must be
    prefixed with 'custom-').
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `flags` (string, optional) pattern `(?^u:(?^u:([+-])([a-zA-Z0-9\-_\.]+))(;(?^u:([+-])([a-zA-Z0-9\-_\.]+)))*)`
    List of additional CPU flags separated by ';'. Use '+FLAG' to enable, '-FLAG' to
    disable a flag. There is a special 'nested-virt' shorthand which controls nested
    virtualization for the current CPU ('svm' for AMD and 'vmx' for Intel). Custom CPU
    models can specify any flag supported by QEMU/KVM, VM-specific flags must be from
    the following set for security reasons: aes, amd-no-ssb, amd-ssbd, hv-evmcs, hv-
    tlbflush, ibpb, md-clear, nested-virt, pcid, pdpe1gb, spec-ctrl, ssbd, virt-ssbd
  - `guest-phys-bits` (integer, optional) minimum 32; maximum 64
    Number of physical address bits available to the guest.
  - `hidden` (boolean, optional) default `0`
    Do not identify as a KVM virtual machine. Only affects vCPUs with x86-64
    architecture.
  - `hv-vendor-id` (string, optional) pattern `(?^u:[a-zA-Z0-9]{1,12})`
    The Hyper-V vendor ID. Some drivers or programs inside Windows guests need a
    specific ID.
  - `level` (integer, optional) minimum 0; maximum 4294967295
    Maximum input value for the basic CPUID leaves the guest can query - that is the
    vendor (leaf 0), family/model/stepping and feature bits (leaf 1), cache and topology
    info (leaves 4 and B), and so on. Higher-numbered leaves are hidden. Setting '30' is
    a common workaround for Hyper-V boot failures on Windows guests running on recent
    Intel hosts. Only applies when the vCPU architecture is x86_64.
  - `phys-bits` (string, optional) format `pve-phys-bits`
    The physical memory address bits that are reported to the guest OS. Should be
    smaller or equal to the host's. Set to 'host' to use value from host CPU, but note
    that doing so will break live migration to CPUs with other values.
  - `reported-model` (string, optional) default `"kvm64"`; enum `486`, `a64fx`, `athlon`, `Broadwell`, `Broadwell-IBRS`, `Broadwell-noTSX`, `Broadwell-noTSX-IBRS`, `Cascadelake-Server`, `Cascadelake-Server-noTSX`, `Cascadelake-Server-v2`, `Cascadelake-Server-v4`, `Cascadelake-Server-v5`, `Cascadelake-Server-v6`, `Cascadelake-Server-v7`, `ClearwaterForest`, `ClearwaterForest-v2`, `ClearwaterForest-v3`, `ClearwaterForest-v4`, `Conroe`, `Cooperlake`, `Cooperlake-v2`, `core2duo`, `coreduo`, `cortex-a35`, `cortex-a53`, `cortex-a55`, `cortex-a57`, `cortex-a710`, `cortex-a72`, `cortex-a76`, `cortex-a78ae`, `DiamondRapids`, `DiamondRapids-v2`, `EPYC`, `EPYC-Genoa`, `EPYC-Genoa-v2`, `EPYC-Genoa-v3`, `EPYC-IBPB`, `EPYC-Milan`, `EPYC-Milan-v2`, `EPYC-Milan-v3`, `EPYC-Milan-v4`, `EPYC-Rome`, `EPYC-Rome-v2`, `EPYC-Rome-v3`, `EPYC-Rome-v4`, `EPYC-Rome-v5`, `EPYC-Turin`, `EPYC-Turin-v2`, `EPYC-v3`, `EPYC-v4`, `EPYC-v5`, `GraniteRapids`, `GraniteRapids-v2`, `GraniteRapids-v3`, `GraniteRapids-v4`, `GraniteRapids-v5`, `GraniteRapids-v6`, `GraniteRapids-v7`, `Haswell`, `Haswell-IBRS`, `Haswell-noTSX`, `Haswell-noTSX-IBRS`, `host`, `Icelake-Client`, `Icelake-Client-noTSX`, `Icelake-Server`, `Icelake-Server-noTSX`, `Icelake-Server-v3`, `Icelake-Server-v4`, `Icelake-Server-v5`, `Icelake-Server-v6`, `Icelake-Server-v7`, `Icelake-Server-v8`, `Icelake-Server-v9`, `IvyBridge`, `IvyBridge-IBRS`, `KnightsMill`, `kvm32`, `kvm64`, `max`, `Nehalem`, `Nehalem-IBRS`, `neoverse-n1`, `neoverse-n2`, `neoverse-v1`, `Opteron_G1`, `Opteron_G2`, `Opteron_G3`, `Opteron_G4`, `Opteron_G5`, `Penryn`, `pentium`, `pentium2`, `pentium3`, `phenom`, `qemu32`, `qemu64`, `SandyBridge`, `SandyBridge-IBRS`, `SapphireRapids`, `SapphireRapids-v2`, `SapphireRapids-v3`, `SapphireRapids-v4`, `SapphireRapids-v5`, `SapphireRapids-v6`, `SapphireRapids-v7`, `SapphireRapids-v8`, `SierraForest`, `SierraForest-v2`, `SierraForest-v3`, `SierraForest-v4`, `SierraForest-v5`, `SierraForest-v6`, `Skylake-Client`, `Skylake-Client-IBRS`, `Skylake-Client-noTSX-IBRS`, `Skylake-Client-v4`, `Skylake-Server`, `Skylake-Server-IBRS`, `Skylake-Server-noTSX-IBRS`, `Skylake-Server-v4`, `Skylake-Server-v5`, `Skylake-Server-v6`, `Westmere`, `Westmere-IBRS`
    CPU model and vendor to report to the guest. Must be a QEMU/KVM supported model.
    Only valid for custom CPU model definitions, default models will always report
    themselves to the guest OS.

## `PUT /cluster/qemu/custom-cpu-models/{cputype}`

Update a custom CPU model definition.

- HTTP: `PUT`
- Path: `/cluster/qemu/custom-cpu-models/{cputype}`

### Permissions

Check: `["perm", "/mapping/cpu/{cputype}", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
  A list of properties to delete.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `flags` (string, optional) pattern `(?^u:(?^u:([+-])([a-zA-Z0-9\-_\.]+))(;(?^u:([+-])([a-zA-Z0-9\-_\.]+)))*)`
  List of additional CPU flags separated by ';'. Use '+FLAG' to enable, '-FLAG' to
  disable a flag. There is a special 'nested-virt' shorthand which controls nested
  virtualization for the current CPU ('svm' for AMD and 'vmx' for Intel). Custom CPU
  models can specify any flag supported by QEMU/KVM, VM-specific flags must be from
  the following set for security reasons: aes, amd-no-ssb, amd-ssbd, hv-evmcs, hv-
  tlbflush, ibpb, md-clear, nested-virt, pcid, pdpe1gb, spec-ctrl, ssbd, virt-ssbd
- `guest-phys-bits` (integer, optional) typetext `<integer> (32 - 64)`; minimum 32; maximum 64
  Number of physical address bits available to the guest.
- `hidden` (boolean, optional) default `0`; typetext `<boolean>`
  Do not identify as a KVM virtual machine. Only affects vCPUs with x86-64
  architecture.
- `hv-vendor-id` (string, optional) pattern `(?^u:[a-zA-Z0-9]{1,12})`
  The Hyper-V vendor ID. Some drivers or programs inside Windows guests need a
  specific ID.
- `level` (integer, optional) typetext `<integer> (0 - 4294967295)`; minimum 0; maximum 4294967295
  Maximum input value for the basic CPUID leaves the guest can query - that is the
  vendor (leaf 0), family/model/stepping and feature bits (leaf 1), cache and topology
  info (leaves 4 and B), and so on. Higher-numbered leaves are hidden. Setting '30' is
  a common workaround for Hyper-V boot failures on Windows guests running on recent
  Intel hosts. Only applies when the vCPU architecture is x86_64.
- `phys-bits` (string, optional) format `pve-phys-bits`; typetext `<8-64|host>`
  The physical memory address bits that are reported to the guest OS. Should be
  smaller or equal to the host's. Set to 'host' to use value from host CPU, but note
  that doing so will break live migration to CPUs with other values.
- `reported-model` (string, optional) default `"kvm64"`; enum `486`, `a64fx`, `athlon`, `Broadwell`, `Broadwell-IBRS`, `Broadwell-noTSX`, `Broadwell-noTSX-IBRS`, `Cascadelake-Server`, `Cascadelake-Server-noTSX`, `Cascadelake-Server-v2`, `Cascadelake-Server-v4`, `Cascadelake-Server-v5`, `Cascadelake-Server-v6`, `Cascadelake-Server-v7`, `ClearwaterForest`, `ClearwaterForest-v2`, `ClearwaterForest-v3`, `ClearwaterForest-v4`, `Conroe`, `Cooperlake`, `Cooperlake-v2`, `core2duo`, `coreduo`, `cortex-a35`, `cortex-a53`, `cortex-a55`, `cortex-a57`, `cortex-a710`, `cortex-a72`, `cortex-a76`, `cortex-a78ae`, `DiamondRapids`, `DiamondRapids-v2`, `EPYC`, `EPYC-Genoa`, `EPYC-Genoa-v2`, `EPYC-Genoa-v3`, `EPYC-IBPB`, `EPYC-Milan`, `EPYC-Milan-v2`, `EPYC-Milan-v3`, `EPYC-Milan-v4`, `EPYC-Rome`, `EPYC-Rome-v2`, `EPYC-Rome-v3`, `EPYC-Rome-v4`, `EPYC-Rome-v5`, `EPYC-Turin`, `EPYC-Turin-v2`, `EPYC-v3`, `EPYC-v4`, `EPYC-v5`, `GraniteRapids`, `GraniteRapids-v2`, `GraniteRapids-v3`, `GraniteRapids-v4`, `GraniteRapids-v5`, `GraniteRapids-v6`, `GraniteRapids-v7`, `Haswell`, `Haswell-IBRS`, `Haswell-noTSX`, `Haswell-noTSX-IBRS`, `host`, `Icelake-Client`, `Icelake-Client-noTSX`, `Icelake-Server`, `Icelake-Server-noTSX`, `Icelake-Server-v3`, `Icelake-Server-v4`, `Icelake-Server-v5`, `Icelake-Server-v6`, `Icelake-Server-v7`, `Icelake-Server-v8`, `Icelake-Server-v9`, `IvyBridge`, `IvyBridge-IBRS`, `KnightsMill`, `kvm32`, `kvm64`, `max`, `Nehalem`, `Nehalem-IBRS`, `neoverse-n1`, `neoverse-n2`, `neoverse-v1`, `Opteron_G1`, `Opteron_G2`, `Opteron_G3`, `Opteron_G4`, `Opteron_G5`, `Penryn`, `pentium`, `pentium2`, `pentium3`, `phenom`, `qemu32`, `qemu64`, `SandyBridge`, `SandyBridge-IBRS`, `SapphireRapids`, `SapphireRapids-v2`, `SapphireRapids-v3`, `SapphireRapids-v4`, `SapphireRapids-v5`, `SapphireRapids-v6`, `SapphireRapids-v7`, `SapphireRapids-v8`, `SierraForest`, `SierraForest-v2`, `SierraForest-v3`, `SierraForest-v4`, `SierraForest-v5`, `SierraForest-v6`, `Skylake-Client`, `Skylake-Client-IBRS`, `Skylake-Client-noTSX-IBRS`, `Skylake-Client-v4`, `Skylake-Server`, `Skylake-Server-IBRS`, `Skylake-Server-noTSX-IBRS`, `Skylake-Server-v4`, `Skylake-Server-v5`, `Skylake-Server-v6`, `Westmere`, `Westmere-IBRS`
  CPU model and vendor to report to the guest. Must be a QEMU/KVM supported model.
  Only valid for custom CPU model definitions, default models will always report
  themselves to the guest OS.

### Return data

- type: `null`

## `GET /cluster/ha/rules`

Get HA rules.

- HTTP: `GET`
- Path: `/cluster/ha/rules`

### Permissions

Check: `["perm", "/", ["Sys.Audit"]]`

API tokens allowed: `1`.

### Parameters

- `resource` (string, optional) typetext `<string>`
  Limit the returned list to rules affecting the specified resource.
- `type` (string, optional) enum `node-affinity`, `resource-affinity`
  Limit the returned list to the specified rule type.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `rule` (string, required)

## `POST /cluster/ha/rules`

Create HA rule.

- HTTP: `POST`
- Path: `/cluster/ha/rules`

### Permissions

Check: `["perm", "/", ["Sys.Console"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

Parameter set `allOf[0]`:
- `rule` (string, required) format `pve-configid`; typetext `<string>`
  HA rule identifier.
Parameter set `allOf[1] / node-affinity`:
- `affinity` (string, optional) default `"positive"`; enum `positive`, `negative`
  Describes whether the HA resources are supposed to be placed on the given nodes
  ('positive'), or are supposed to be placed on any but the given nodes ('negative').
- `comment` (string, optional) typetext `<string>`
  HA rule description.
- `disable` (boolean, optional) typetext `<boolean>`
  Whether the HA rule is disabled.
- `nodes` (string, required) format `pve-ha-node-list`; typetext `<node>[:<pri>]{,<node>[:<pri>]}*`
  List of cluster node names with optional priority.
- `resources` (string, required) format `pve-ha-resource-id-list`; typetext `<type>:<name>{,<type>:<name>}*`
  List of HA resource IDs. This consists of a list of resource types followed by a
  resource specific name separated with a colon (example: vm:100,ct:101).
- `strict` (boolean, optional) default `0`; typetext `<boolean>`
  Describes whether the node affinity rule is strict or non-strict.
Parameter set `allOf[1] / resource-affinity`:
- `affinity` (string, required) enum `positive`, `negative`
  Describes whether the HA resources are supposed to be kept on the same node
  ('positive'), or are supposed to be kept on separate nodes ('negative').
- `comment` (string, optional) typetext `<string>`
  HA rule description.
- `disable` (boolean, optional) typetext `<boolean>`
  Whether the HA rule is disabled.
- `resources` (string, required) format `pve-ha-resource-id-list`; typetext `<type>:<name>{,<type>:<name>}*`
  List of HA resource IDs. This consists of a list of resource types followed by a
  resource specific name separated with a colon (example: vm:100,ct:101).

### Return data

- type: `null`

## `DELETE /cluster/ha/rules/{rule}`

Delete HA rule.

- HTTP: `DELETE`
- Path: `/cluster/ha/rules/{rule}`

### Permissions

Check: `["perm", "/", ["Sys.Console"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/ha/rules/{rule}`

Read HA rule.

- HTTP: `GET`
- Path: `/cluster/ha/rules/{rule}`

### Permissions

Check: `["perm", "/", ["Sys.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `rule` (string, required) format `pve-configid`
    HA rule identifier.
  - `type` (string, required) enum `node-affinity`, `resource-affinity`
    HA rule type.

## `PUT /cluster/ha/rules/{rule}`

Update HA rule.

- HTTP: `PUT`
- Path: `/cluster/ha/rules/{rule}`

### Permissions

Check: `["perm", "/", ["Sys.Console"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

Parameter set `allOf[0]`:
- `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
  A list of settings you want to delete.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
Parameter set `allOf[2] / node-affinity`:
- `affinity` (string, optional) default `"positive"`; enum `positive`, `negative`
  Describes whether the HA resources are supposed to be placed on the given nodes
  ('positive'), or are supposed to be placed on any but the given nodes ('negative').
- `comment` (string, optional) typetext `<string>`
  HA rule description.
- `disable` (boolean, optional) typetext `<boolean>`
  Whether the HA rule is disabled.
- `nodes` (string, optional) format `pve-ha-node-list`; typetext `<node>[:<pri>]{,<node>[:<pri>]}*`
  List of cluster node names with optional priority.
- `resources` (string, optional) format `pve-ha-resource-id-list`; typetext `<type>:<name>{,<type>:<name>}*`
  List of HA resource IDs. This consists of a list of resource types followed by a
  resource specific name separated with a colon (example: vm:100,ct:101).
- `strict` (boolean, optional) default `0`; typetext `<boolean>`
  Describes whether the node affinity rule is strict or non-strict.
Parameter set `allOf[2] / resource-affinity`:
- `affinity` (string, optional) enum `positive`, `negative`
  Describes whether the HA resources are supposed to be kept on the same node
  ('positive'), or are supposed to be kept on separate nodes ('negative').
- `comment` (string, optional) typetext `<string>`
  HA rule description.
- `disable` (boolean, optional) typetext `<boolean>`
  Whether the HA rule is disabled.
- `resources` (string, optional) format `pve-ha-resource-id-list`; typetext `<type>:<name>{,<type>:<name>}*`
  List of HA resource IDs. This consists of a list of resource types followed by a
  resource specific name separated with a colon (example: vm:100,ct:101).

### Return data

- type: `null`

## `POST /cluster/ha/status/disarm-ha`

Request disarming the HA stack, releasing all watchdogs cluster-wide.

- HTTP: `POST`
- Path: `/cluster/ha/status/disarm-ha`

### Permissions

Check: `["perm", "/", ["Sys.Console"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `resource-mode` (string, required) enum `freeze`, `ignore`
  Controls how HA managed resources are handled while disarmed. The current state of
  resources is not affected. 'freeze': new commands and state changes are not applied.
  'ignore': resources are removed from HA tracking and can be managed as if they were
  not HA managed.

### Return data

- type: `null`

## `POST /cluster/ha/status/arm-ha`

Request re-arming the HA stack after it was disarmed.

- HTTP: `POST`
- Path: `/cluster/ha/status/arm-ha`

### Permissions

Check: `["perm", "/", ["Sys.Console"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `null`

## `GET /cluster/acme/plugins`

ACME plugin index.

- HTTP: `GET`
- Path: `/cluster/acme/plugins`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `type` (string, optional) enum `dns`, `standalone`
  Only list ACME plugins of a specific type

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `api` (string, optional) enum `1984hosting`, `acmedns`, `acmeproxy`, `active24`, `ad`, `ali`, `alviy`, `anx`, `artfiles`, `arubabusiness`, `arvan`, `aurora`, `autodns`, `aws`, `azion`, `azure`, `baidu`, `beget`, `bh`, `bhosted`, `bookmyname`, `bunny`, `calrissia`, `cdmon`, `cf`, `clouddns`, `cloudns`, `cn`, `comlaude`, `conoha`, `constellix`, `cpanel`, `cpanel_uapi`, `creoline`, `curanet`, `cyon`, `czechia`, `da`, `ddnss`, `desec`, `df`, `dgon`, `dnsexit`, `dnshome`, `dnsimple`, `dnsmint`, `dnsservices`, `doapi`, `domeneshop`, `dp`, `dpi`, `dreamhost`, `duckdns`, `durabledns`, `dyn`, `dynu`, `dynv6`, `easydns`, `edgecenter`, `edgedns`, `efficientip`, `eurodns`, `euserv`, `exoscale`, `firestorm`, `fornex`, `freedns`, `freemyip`, `gandi_livedns`, `gcloud`, `gcore`, `gd`, `geoscaling`, `glesys`, `gname`, `googledomains`, `he`, `he_ddns`, `hestiacp`, `hetznercloud`, `hexonet`, `hostingde`, `hostinger`, `hostup`, `huaweicloud`, `hw`, `infoblox`, `infoblox_uddi`, `infomaniak`, `internetbs`, `inwx`, `ionos`, `ionos_cloud`, `ipprojects`, `ipv64`, `ispconfig`, `jd`, `joker`, `kappernet`, `kas`, `kinghost`, `knot`, `la`, `laodc`, `leaseweb`, `level27`, `lexicon`, `limacity`, `linode_v4`, `loopia`, `lua`, `maradns`, `me`, `mgwm`, `miab`, `mijnhost`, `misaka`, `muumuu`, `myapi`, `mydevil`, `mydnsjp`, `myloc`, `mythic_beasts`, `namecheap`, `namecom`, `namesilo`, `nanelo`, `nederhost`, `neodigit`, `netcup`, `netlify`, `nexdns`, `nic`, `njalla`, `nm`, `nsd`, `nsone`, `nsupdate`, `nw`, `oci`, `omglol`, `one`, `online`, `openprovider`, `openprovider_rest`, `openstack`, `opnsense`, `opteamax`, `optidata`, `opusdns`, `ovh`, `pdns`, `pleskxml`, `pointhq`, `porkbun`, `poweradmin`, `qc`, `rackcorp`, `rackspace`, `rage4`, `rcode0`, `regru`, `rltx`, `scaleway`, `schlundtech`, `selectel`, `selfhost`, `servercow`, `simply`, `sitehost`, `sotoon`, `spaceship`, `subreg`, `technitium`, `tele3`, `tencent`, `timeweb`, `transip`, `udr`, `ultra`, `unoeuro`, `variomedia`, `veesp`, `vercel`, `virakcloud`, `volcengine`, `vscale`, `vultr`, `websupport`, `wedos`, `west_cn`, `world4you`, `yandex360`, `yc`, `zilore`, `zone`, `zoneedit`, `zonomi`
      API plugin name
    - `data` (string, optional)
      DNS plugin data. (base64 encoded)
    - `digest` (string, optional)
      Prevent changes if current configuration file has a different digest. This can be
      used to prevent concurrent modifications.
    - `disable` (boolean, optional)
      Flag to disable the config.
    - `nodes` (string, optional) format `pve-node-list`
      List of cluster node names.
    - `plugin` (string, required) format `pve-configid`
      Unique identifier for ACME plugin instance.
    - `type` (string, required) enum `dns`, `standalone`
      ACME challenge type.
    - `validation-delay` (integer, optional) default `30`; minimum 0; maximum 172800
      Extra delay in seconds to wait before requesting validation. Allows to cope with a
      long TTL of DNS records.

## `POST /cluster/acme/plugins`

Add ACME plugin configuration.

- HTTP: `POST`
- Path: `/cluster/acme/plugins`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `api` (string, optional) enum `1984hosting`, `acmedns`, `acmeproxy`, `active24`, `ad`, `ali`, `alviy`, `anx`, `artfiles`, `arubabusiness`, `arvan`, `aurora`, `autodns`, `aws`, `azion`, `azure`, `baidu`, `beget`, `bh`, `bhosted`, `bookmyname`, `bunny`, `calrissia`, `cdmon`, `cf`, `clouddns`, `cloudns`, `cn`, `comlaude`, `conoha`, `constellix`, `cpanel`, `cpanel_uapi`, `creoline`, `curanet`, `cyon`, `czechia`, `da`, `ddnss`, `desec`, `df`, `dgon`, `dnsexit`, `dnshome`, `dnsimple`, `dnsmint`, `dnsservices`, `doapi`, `domeneshop`, `dp`, `dpi`, `dreamhost`, `duckdns`, `durabledns`, `dyn`, `dynu`, `dynv6`, `easydns`, `edgecenter`, `edgedns`, `efficientip`, `eurodns`, `euserv`, `exoscale`, `firestorm`, `fornex`, `freedns`, `freemyip`, `gandi_livedns`, `gcloud`, `gcore`, `gd`, `geoscaling`, `glesys`, `gname`, `googledomains`, `he`, `he_ddns`, `hestiacp`, `hetznercloud`, `hexonet`, `hostingde`, `hostinger`, `hostup`, `huaweicloud`, `hw`, `infoblox`, `infoblox_uddi`, `infomaniak`, `internetbs`, `inwx`, `ionos`, `ionos_cloud`, `ipprojects`, `ipv64`, `ispconfig`, `jd`, `joker`, `kappernet`, `kas`, `kinghost`, `knot`, `la`, `laodc`, `leaseweb`, `level27`, `lexicon`, `limacity`, `linode_v4`, `loopia`, `lua`, `maradns`, `me`, `mgwm`, `miab`, `mijnhost`, `misaka`, `muumuu`, `myapi`, `mydevil`, `mydnsjp`, `myloc`, `mythic_beasts`, `namecheap`, `namecom`, `namesilo`, `nanelo`, `nederhost`, `neodigit`, `netcup`, `netlify`, `nexdns`, `nic`, `njalla`, `nm`, `nsd`, `nsone`, `nsupdate`, `nw`, `oci`, `omglol`, `one`, `online`, `openprovider`, `openprovider_rest`, `openstack`, `opnsense`, `opteamax`, `optidata`, `opusdns`, `ovh`, `pdns`, `pleskxml`, `pointhq`, `porkbun`, `poweradmin`, `qc`, `rackcorp`, `rackspace`, `rage4`, `rcode0`, `regru`, `rltx`, `scaleway`, `schlundtech`, `selectel`, `selfhost`, `servercow`, `simply`, `sitehost`, `sotoon`, `spaceship`, `subreg`, `technitium`, `tele3`, `tencent`, `timeweb`, `transip`, `udr`, `ultra`, `unoeuro`, `variomedia`, `veesp`, `vercel`, `virakcloud`, `volcengine`, `vscale`, `vultr`, `websupport`, `wedos`, `west_cn`, `world4you`, `yandex360`, `yc`, `zilore`, `zone`, `zoneedit`, `zonomi`
  API plugin name
- `data` (string, optional) typetext `<string>`
  DNS plugin data. (base64 encoded)
- `disable` (boolean, optional) typetext `<boolean>`
  Flag to disable the config.
- `id` (string, required) format `pve-configid`; typetext `<string>`
  ACME Plugin ID name
- `nodes` (string, optional) format `pve-node-list`; typetext `<string>`
  List of cluster node names.
- `type` (string, required) enum `dns`, `standalone`
  ACME challenge type.
- `validation-delay` (integer, optional) default `30`; typetext `<integer> (0 - 172800)`; minimum 0; maximum 172800
  Extra delay in seconds to wait before requesting validation. Allows to cope with a
  long TTL of DNS records.

### Return data

- type: `null`

## `DELETE /cluster/acme/plugins/{id}`

Delete ACME plugin configuration.

- HTTP: `DELETE`
- Path: `/cluster/acme/plugins/{id}`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/acme/plugins/{id}`

Get ACME plugin configuration.

- HTTP: `GET`
- Path: `/cluster/acme/plugins/{id}`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `api` (string, optional) enum `1984hosting`, `acmedns`, `acmeproxy`, `active24`, `ad`, `ali`, `alviy`, `anx`, `artfiles`, `arubabusiness`, `arvan`, `aurora`, `autodns`, `aws`, `azion`, `azure`, `baidu`, `beget`, `bh`, `bhosted`, `bookmyname`, `bunny`, `calrissia`, `cdmon`, `cf`, `clouddns`, `cloudns`, `cn`, `comlaude`, `conoha`, `constellix`, `cpanel`, `cpanel_uapi`, `creoline`, `curanet`, `cyon`, `czechia`, `da`, `ddnss`, `desec`, `df`, `dgon`, `dnsexit`, `dnshome`, `dnsimple`, `dnsmint`, `dnsservices`, `doapi`, `domeneshop`, `dp`, `dpi`, `dreamhost`, `duckdns`, `durabledns`, `dyn`, `dynu`, `dynv6`, `easydns`, `edgecenter`, `edgedns`, `efficientip`, `eurodns`, `euserv`, `exoscale`, `firestorm`, `fornex`, `freedns`, `freemyip`, `gandi_livedns`, `gcloud`, `gcore`, `gd`, `geoscaling`, `glesys`, `gname`, `googledomains`, `he`, `he_ddns`, `hestiacp`, `hetznercloud`, `hexonet`, `hostingde`, `hostinger`, `hostup`, `huaweicloud`, `hw`, `infoblox`, `infoblox_uddi`, `infomaniak`, `internetbs`, `inwx`, `ionos`, `ionos_cloud`, `ipprojects`, `ipv64`, `ispconfig`, `jd`, `joker`, `kappernet`, `kas`, `kinghost`, `knot`, `la`, `laodc`, `leaseweb`, `level27`, `lexicon`, `limacity`, `linode_v4`, `loopia`, `lua`, `maradns`, `me`, `mgwm`, `miab`, `mijnhost`, `misaka`, `muumuu`, `myapi`, `mydevil`, `mydnsjp`, `myloc`, `mythic_beasts`, `namecheap`, `namecom`, `namesilo`, `nanelo`, `nederhost`, `neodigit`, `netcup`, `netlify`, `nexdns`, `nic`, `njalla`, `nm`, `nsd`, `nsone`, `nsupdate`, `nw`, `oci`, `omglol`, `one`, `online`, `openprovider`, `openprovider_rest`, `openstack`, `opnsense`, `opteamax`, `optidata`, `opusdns`, `ovh`, `pdns`, `pleskxml`, `pointhq`, `porkbun`, `poweradmin`, `qc`, `rackcorp`, `rackspace`, `rage4`, `rcode0`, `regru`, `rltx`, `scaleway`, `schlundtech`, `selectel`, `selfhost`, `servercow`, `simply`, `sitehost`, `sotoon`, `spaceship`, `subreg`, `technitium`, `tele3`, `tencent`, `timeweb`, `transip`, `udr`, `ultra`, `unoeuro`, `variomedia`, `veesp`, `vercel`, `virakcloud`, `volcengine`, `vscale`, `vultr`, `websupport`, `wedos`, `west_cn`, `world4you`, `yandex360`, `yc`, `zilore`, `zone`, `zoneedit`, `zonomi`
    API plugin name
  - `data` (string, optional)
    DNS plugin data. (base64 encoded)
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `disable` (boolean, optional)
    Flag to disable the config.
  - `nodes` (string, optional) format `pve-node-list`
    List of cluster node names.
  - `plugin` (string, required) format `pve-configid`
    Unique identifier for ACME plugin instance.
  - `type` (string, required) enum `dns`, `standalone`
    ACME challenge type.
  - `validation-delay` (integer, optional) default `30`; minimum 0; maximum 172800
    Extra delay in seconds to wait before requesting validation. Allows to cope with a
    long TTL of DNS records.

## `PUT /cluster/acme/plugins/{id}`

Update ACME plugin configuration.

- HTTP: `PUT`
- Path: `/cluster/acme/plugins/{id}`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `api` (string, optional) enum `1984hosting`, `acmedns`, `acmeproxy`, `active24`, `ad`, `ali`, `alviy`, `anx`, `artfiles`, `arubabusiness`, `arvan`, `aurora`, `autodns`, `aws`, `azion`, `azure`, `baidu`, `beget`, `bh`, `bhosted`, `bookmyname`, `bunny`, `calrissia`, `cdmon`, `cf`, `clouddns`, `cloudns`, `cn`, `comlaude`, `conoha`, `constellix`, `cpanel`, `cpanel_uapi`, `creoline`, `curanet`, `cyon`, `czechia`, `da`, `ddnss`, `desec`, `df`, `dgon`, `dnsexit`, `dnshome`, `dnsimple`, `dnsmint`, `dnsservices`, `doapi`, `domeneshop`, `dp`, `dpi`, `dreamhost`, `duckdns`, `durabledns`, `dyn`, `dynu`, `dynv6`, `easydns`, `edgecenter`, `edgedns`, `efficientip`, `eurodns`, `euserv`, `exoscale`, `firestorm`, `fornex`, `freedns`, `freemyip`, `gandi_livedns`, `gcloud`, `gcore`, `gd`, `geoscaling`, `glesys`, `gname`, `googledomains`, `he`, `he_ddns`, `hestiacp`, `hetznercloud`, `hexonet`, `hostingde`, `hostinger`, `hostup`, `huaweicloud`, `hw`, `infoblox`, `infoblox_uddi`, `infomaniak`, `internetbs`, `inwx`, `ionos`, `ionos_cloud`, `ipprojects`, `ipv64`, `ispconfig`, `jd`, `joker`, `kappernet`, `kas`, `kinghost`, `knot`, `la`, `laodc`, `leaseweb`, `level27`, `lexicon`, `limacity`, `linode_v4`, `loopia`, `lua`, `maradns`, `me`, `mgwm`, `miab`, `mijnhost`, `misaka`, `muumuu`, `myapi`, `mydevil`, `mydnsjp`, `myloc`, `mythic_beasts`, `namecheap`, `namecom`, `namesilo`, `nanelo`, `nederhost`, `neodigit`, `netcup`, `netlify`, `nexdns`, `nic`, `njalla`, `nm`, `nsd`, `nsone`, `nsupdate`, `nw`, `oci`, `omglol`, `one`, `online`, `openprovider`, `openprovider_rest`, `openstack`, `opnsense`, `opteamax`, `optidata`, `opusdns`, `ovh`, `pdns`, `pleskxml`, `pointhq`, `porkbun`, `poweradmin`, `qc`, `rackcorp`, `rackspace`, `rage4`, `rcode0`, `regru`, `rltx`, `scaleway`, `schlundtech`, `selectel`, `selfhost`, `servercow`, `simply`, `sitehost`, `sotoon`, `spaceship`, `subreg`, `technitium`, `tele3`, `tencent`, `timeweb`, `transip`, `udr`, `ultra`, `unoeuro`, `variomedia`, `veesp`, `vercel`, `virakcloud`, `volcengine`, `vscale`, `vultr`, `websupport`, `wedos`, `west_cn`, `world4you`, `yandex360`, `yc`, `zilore`, `zone`, `zoneedit`, `zonomi`
  API plugin name
- `data` (string, optional) typetext `<string>`
  DNS plugin data. (base64 encoded)
- `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
  A list of settings you want to delete.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `disable` (boolean, optional) typetext `<boolean>`
  Flag to disable the config.
- `nodes` (string, optional) format `pve-node-list`; typetext `<string>`
  List of cluster node names.
- `validation-delay` (integer, optional) default `30`; typetext `<integer> (0 - 172800)`; minimum 0; maximum 172800
  Extra delay in seconds to wait before requesting validation. Allows to cope with a
  long TTL of DNS records.

### Return data

- type: `null`

## `GET /cluster/acme/meta`

Retrieve ACME Directory Meta Information

- HTTP: `GET`
- Path: `/cluster/acme/meta`

### Permissions

Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`

API tokens allowed: `1`.

### Parameters

- `directory` (string, optional) default `"https://acme-v02.api.letsencrypt.org/directory"`; pattern `^https?://.*`
  URL of ACME CA directory endpoint.

### Return data

- type: `object`
- properties:
  - `caaIdentities` (array, optional)
    Hostnames referring to the ACME servers.
    - type: `array`
      Hostnames referring to the ACME servers.
    - items:
      - type: `string`
  - `externalAccountRequired` (boolean, optional)
    EAB Required
  - `termsOfService` (string, optional)
    ACME TermsOfService URL.
  - `website` (string, optional)
    URL to more information about the ACME server.

## `POST /cluster/ceph/restart-bulk`

Cluster-wide rolling restart of all Ceph daemons of the given type. For MON/MGR/MDS each daemon is restarted only after Ceph reports the previous one is back up and the next one is safe to stop. For OSDs the cluster path orchestrates the per-node endpoint at /nodes/{node}/ceph/restart-bulk on each node in turn, inheriting that endpoint's per-OSD 'noout' handling and resume support. The 'noout' flag itself is not exposed by this endpoint as it is OSD-specific (and for OSDs handled by the per-node sub-tasks).

- HTTP: `POST`
- Path: `/cluster/ceph/restart-bulk`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `dry-run` (boolean, optional) default `0`; typetext `<boolean>`
  Log the plan (which daemons would be restarted, in what order) without actually
  doing anything.
- `force` (boolean, optional) default `0`; typetext `<boolean>`
  Proceed past a HEALTH_WARN with non-benign checks like PG_DEGRADED, SLOW_OPS, or
  MON_DOWN. A blocking HEALTH_ERR is fatal regardless of this flag. Checks that ceph
  reports as muted, and checks known to be harmless for a rolling restart, never block
  and are named in the task log. The cluster-wide OSD map flags are only ever
  evaluated for an OSD restart, since they govern nothing a mon, mgr or mds restart
  touches. Likewise, a missing active manager (MGR_DOWN) only blocks an OSD restart,
  as only the OSD safety check needs a manager. The operator is responsible for
  confirming the cluster is stable enough to absorb a rolling restart.
- `only-outdated` (boolean, optional) default `0`; typetext `<boolean>`
  OSDs only: restart only OSDs whose running version differs from the locally-
  installed ceph-osd binary on their host. Forwarded to each per-node sub-task so the
  per-host installed version is used (a partial upgrade where one host is on a newer
  build is handled correctly).
- `service-type` (string, required) enum `mon`, `mgr`, `mds`, `osd`
  Ceph daemon type to restart cluster-wide.
- `timeout` (integer, optional) default `600`; typetext `<integer> (30 - 1800)`; minimum 30; maximum 1800
  Per-daemon timeout (in seconds) for the up-wait phase. Note: for daemons on remote
  nodes the same timeout also bounds the remote restart task, so the per-daemon budget
  can be up to 2x this value. Default sized for slow MDS journal replay or MON paxos
  settle on busy clusters; bump higher if the cluster routinely takes longer to
  stabilize after a daemon restart.

### Return data

- type: `string`

## `GET /cluster/ceph/health-mute`

Get the currently muted Ceph health checks.

- HTTP: `GET`
- Path: `/cluster/ceph/health-mute`

### Permissions

Check: `["perm", "/", ["Sys.Audit", "Datastore.Audit"], "any", 1]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `code` (string, required)
      The muted health check.
    - `sticky` (boolean, required)
      Whether the mute survives the check getting worse.
    - `summary` (string, optional)
      What the check reports.
    - `ttl` (string, optional)
      When the mute expires. Absent if it does not.

## `PUT /cluster/ceph/health-mute/{code}`

Mute or unmute a Ceph health check. A muted check no longer counts towards the cluster status, but stays visible and keeps being evaluated.

- HTTP: `PUT`
- Path: `/cluster/ceph/health-mute/{code}`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `sticky` (boolean, optional) default `0`; typetext `<boolean>`
  Keep the mute even when the check gets worse. Without this a mute clears itself as
  soon as the number of affected items grows, which brings the check back to
  attention. Only used when muting.
- `ttl` (string, optional) pattern `\d+[ \t]*(?:s|sec|seconds?|m|min|minutes?|h|hr|hours?|d|days?|w|wk|weeks?|mo|months?|y|yr|years?)(?:[ \t]*\d+[ \t]*(?:s|sec|seconds?|m|min|minutes?|h|hr|hours?|d|days?|w|wk|weeks?|mo|months?|y|yr|years?))*(?!\n)`
  How long the mute lasts, for example '2h', '3d' or '1w'. Without it the mute has no
  expiry. Only used when muting.
- `value` (boolean, required) typetext `<boolean>`
  Whether to mute (true) or unmute (false) the check.

### Return data

- type: `null`

## `GET /cluster/multipath`

Directory index.

- HTTP: `GET`
- Path: `/cluster/multipath`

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
    - `name` (string, required)

## `GET /cluster/multipath/overrides`

Read the verbatim multipath.conf override sections.

- HTTP: `GET`
- Path: `/cluster/multipath/overrides`

### Permissions

Check: `["perm", "/", ["Sys.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `object`
- properties:
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `overrides` (string, optional)
    Verbatim override sections.

## `PUT /cluster/multipath/overrides`

Set the verbatim multipath.conf sections for hardware-specific settings: 'devices', 'overrides', 'defaults', 'blacklist' and 'blacklist_exceptions' blocks, for example a 'devices' section with 'device' subsections.

- HTTP: `PUT`
- Path: `/cluster/multipath/overrides`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `overrides` (string, optional) typetext `<string>`
  Verbatim override sections. Omit to clear them.

### Return data

- type: `null`

## `GET /cluster/multipath/wwid`

List the explicit multipath entries with their alias and per-LUN settings.

- HTTP: `GET`
- Path: `/cluster/multipath/wwid`

### Permissions

Check: `["perm", "/", ["Sys.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `alias` (string, optional) pattern `[a-zA-Z0-9][a-zA-Z0-9._-]*`
      The name of the multipath map.
    - `no-path-retry` (string, optional) pattern `(?:queue|fail|[0-9]+)`
      The action or number of retries when all paths are down.
    - `nodes` (string, optional) format `pve-node-list`
      The nodes that should assemble the map, or all nodes when unset.
    - `paths-expected` (integer, optional) minimum 1
      The number of paths each node should have to the LUN. A node with fewer paths
      reports the LUN as degraded.
    - `wwid` (string, required)
      The LUN WWID.

## `POST /cluster/multipath/wwid`

Add an explicit multipath entry for a LUN, with an optional alias, node restriction, and per-LUN settings. For a LUN of an iSCSI storage with multipath enabled, an entry is only needed to set an alias or per-LUN settings. The entry keeps the LUN managed even if the storage's 'managed-multipath' option is disabled.

- HTTP: `POST`
- Path: `/cluster/multipath/wwid`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `alias` (string, optional) pattern `[a-zA-Z0-9][a-zA-Z0-9._-]*`
  The name of the multipath map.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `no-path-retry` (string, optional) pattern `(?:queue|fail|[0-9]+)`
  The action or number of retries when all paths are down.
- `nodes` (string, optional) format `pve-node-list`; typetext `<string>`
  The nodes that should assemble the map, or all nodes when unset.
- `paths-expected` (integer, optional) typetext `<integer> (1 - N)`; minimum 1
  The number of paths each node should have to the LUN. A node with fewer paths
  reports the LUN as degraded.
- `wwid` (string, required) pattern `(?!-|[0-9]+:-?[0-9])[a-zA-Z0-9._:-]+`
  The WWID of the LUN to manage via multipath.

### Return data

- type: `null`

## `DELETE /cluster/multipath/wwid/{wwid}`

Remove an explicit multipath entry without changing node allow-lists.

- HTTP: `DELETE`
- Path: `/cluster/multipath/wwid/{wwid}`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.

### Return data

- type: `null`

## `GET /cluster/multipath/wwid/{wwid}`

Read the explicit multipath entry of a WWID, with the digest of the configuration it was read from.

- HTTP: `GET`
- Path: `/cluster/multipath/wwid/{wwid}`

### Permissions

Check: `["perm", "/", ["Sys.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `alias` (string, optional) pattern `[a-zA-Z0-9][a-zA-Z0-9._-]*`
    The name of the multipath map.
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `no-path-retry` (string, optional) pattern `(?:queue|fail|[0-9]+)`
    The action or number of retries when all paths are down.
  - `nodes` (string, optional) format `pve-node-list`
    The nodes that should assemble the map, or all nodes when unset.
  - `paths-expected` (integer, optional) minimum 1
    The number of paths each node should have to the LUN. A node with fewer paths
    reports the LUN as degraded.
  - `wwid` (string, required)
    The LUN WWID.

## `PUT /cluster/multipath/wwid/{wwid}`

Update the alias, node restriction, and per-LUN settings of an explicit multipath entry.

- HTTP: `PUT`
- Path: `/cluster/multipath/wwid/{wwid}`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `alias` (string, optional) pattern `[a-zA-Z0-9][a-zA-Z0-9._-]*`
  The name of the multipath map.
- `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
  Comma-separated list of settings to unset.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `no-path-retry` (string, optional) pattern `(?:queue|fail|[0-9]+)`
  The action or number of retries when all paths are down.
- `nodes` (string, optional) format `pve-node-list`; typetext `<string>`
  The nodes that should assemble the map, or all nodes when unset.
- `paths-expected` (integer, optional) typetext `<integer> (1 - N)`; minimum 1
  The number of paths each node should have to the LUN. A node with fewer paths
  reports the LUN as degraded.

### Return data

- type: `null`

## `GET /cluster/san`

Directory index.

- HTTP: `GET`
- Path: `/cluster/san`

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
    - `name` (string, required)

## `GET /cluster/san/status`

Report the SAN status of the nodes, with their initiator names, and the multipath health of each LUN on each node, with as summary the worst known state among the nodes that should see or report the LUN. Nodes whose state is unknown are not counted.

- HTTP: `GET`
- Path: `/cluster/san/status`

### Permissions

Check: `["or", ["perm", "/", ["Sys.Audit"]], ["perm", "/storage", ["Datastore.Allocate"]]]`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `object`
- properties:
  - `luns` (array, required)
    One entry per LUN or NVMe namespace, identified by its WWID, with its path health on
    each node and the overall cluster state.
    - type: `array`
      One entry per LUN or NVMe namespace, identified by its WWID, with its path
      health on each node and the overall cluster state.
    - items:
      - type: `object`
      - properties:
        - `explicit` (boolean, required)
          An explicit entry exists.
        - `multipath-storage` (string, optional)
          The storage that requests the map of the LUN.
        - `name` (string, optional)
          The alias of the explicit entry, or else the name of the map on a node if it differs
          from the WWID.
        - `native` (boolean, optional)
          An NVMe namespace, which uses the native multipath of the kernel.
        - `nodes` (object, required)
          Path health keyed by node name.
        - `size` (integer, optional) minimum 0
          The size of the LUN in bytes, as a node reports it.
        - `state` (string, required) enum `optimal`, `degraded`, `failed`, `missing`, `unknown`
          The worst state of the LUN among its nodes, or 'unknown' if no node's state is
          known.
        - `used-by-storage` (string, optional)
          The storage that uses the LUN: as its base volume or through the volume group on it,
          or as an iSCSI or NVMe over Fabrics storage that serves the LUNs of its target or
          subsystem as images.
        - `wwid` (string, required)
          The LUN WWID.
  - `nodes` (object, required)
    The SAN status of each cluster node, keyed by node name.

## `GET /cluster/jobs`

Index for jobs related endpoints.

- HTTP: `GET`
- Path: `/cluster/jobs`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
Directory index.
- items:
  - type: `object`
  - properties:
    - `subdir` (string, required)
      API sub-directory endpoint

## `GET /cluster/jobs/realm-sync`

List configured realm-sync-jobs.

- HTTP: `GET`
- Path: `/cluster/jobs/realm-sync`

### Permissions

Check: `["perm", "/", ["Sys.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `comment` (string, optional)
      A comment for the job.
    - `enabled` (boolean, required)
      If the job is enabled or not.
    - `id` (string, required)
      The ID of the entry.
    - `last-run` (integer, optional)
      Last execution time of the job in seconds since the beginning of the UNIX epoch
    - `next-run` (integer, optional)
      Next planned execution time of the job in seconds since the beginning of the UNIX
      epoch.
    - `realm` (string, required) format `pve-realm`
      Authentication domain ID
    - `remove-vanished` (string, optional) default `"none"`; typetext `([acl];[properties];[entry])|none`; pattern `(?:(?:(?:acl|properties|entry);)*(?:acl|properties|entry))|none`
      A semicolon-separated list of things to remove when they or the user vanishes during
      a sync. The following values are possible: 'entry' removes the user/group when not
      returned from the sync. 'properties' removes the set properties on existing
      user/group that do not appear in the source (even custom ones). 'acl' removes acls
      when the user/group is not returned from the sync. Instead of a list it also can be
      'none' (the default).
    - `schedule` (string, required)
      The configured sync schedule.
    - `scope` (string, optional) enum `users`, `groups`, `both`
      Select what to sync.

## `DELETE /cluster/jobs/realm-sync/{id}`

Delete realm-sync job definition.

- HTTP: `DELETE`
- Path: `/cluster/jobs/realm-sync/{id}`

### Permissions

Check: `["perm", "/", ["Sys.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/jobs/realm-sync/{id}`

Read realm-sync job definition.

- HTTP: `GET`
- Path: `/cluster/jobs/realm-sync/{id}`

### Permissions

Check: `["perm", "/", ["Sys.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`

## `POST /cluster/jobs/realm-sync/{id}`

Create new realm-sync job.

- HTTP: `POST`
- Path: `/cluster/jobs/realm-sync/{id}`

### Permissions

'Realm.AllocateUser' on '/access/realm/<realm>' and 'User.Modify' permissions to
'/access/groups/'.
Check: `["and", ["perm", "/access/realm/{realm}", ["Realm.AllocateUser"]], ["perm", "/access/groups", ["User.Modify"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `comment` (string, optional) typetext `<string>`
  Description for the Job.
- `enable-new` (boolean, optional) default `"1"`; typetext `<boolean>`
  Enable newly synced users immediately.
- `enabled` (boolean, optional) default `1`; typetext `<boolean>`
  Determines if the job is enabled.
- `realm` (string, optional) format `pve-realm`; typetext `<string>`
  Authentication domain ID
- `remove-vanished` (string, optional) default `"none"`; typetext `([acl];[properties];[entry])|none`; pattern `(?:(?:(?:acl|properties|entry);)*(?:acl|properties|entry))|none`
  A semicolon-separated list of things to remove when they or the user vanishes during
  a sync. The following values are possible: 'entry' removes the user/group when not
  returned from the sync. 'properties' removes the set properties on existing
  user/group that do not appear in the source (even custom ones). 'acl' removes acls
  when the user/group is not returned from the sync. Instead of a list it also can be
  'none' (the default).
- `schedule` (string, required) format `pve-calendar-event`; typetext `<string>`
  Backup schedule. The format is a subset of `systemd` calendar events.
- `scope` (string, optional) enum `users`, `groups`, `both`
  Select what to sync.

### Return data

- type: `null`

## `PUT /cluster/jobs/realm-sync/{id}`

Update realm-sync job definition.

- HTTP: `PUT`
- Path: `/cluster/jobs/realm-sync/{id}`

### Permissions

'Realm.AllocateUser' on '/access/realm/<realm>' and 'User.Modify' permissions to
'/access/groups/'.
Check: `["and", ["perm", "/access/realm/{realm}", ["Realm.AllocateUser"]], ["perm", "/access/groups", ["User.Modify"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `comment` (string, optional) typetext `<string>`
  Description for the Job.
- `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
  A list of settings you want to delete.
- `enable-new` (boolean, optional) default `"1"`; typetext `<boolean>`
  Enable newly synced users immediately.
- `enabled` (boolean, optional) default `1`; typetext `<boolean>`
  Determines if the job is enabled.
- `remove-vanished` (string, optional) default `"none"`; typetext `([acl];[properties];[entry])|none`; pattern `(?:(?:(?:acl|properties|entry);)*(?:acl|properties|entry))|none`
  A semicolon-separated list of things to remove when they or the user vanishes during
  a sync. The following values are possible: 'entry' removes the user/group when not
  returned from the sync. 'properties' removes the set properties on existing
  user/group that do not appear in the source (even custom ones). 'acl' removes acls
  when the user/group is not returned from the sync. Instead of a list it also can be
  'none' (the default).
- `schedule` (string, required) format `pve-calendar-event`; typetext `<string>`
  Backup schedule. The format is a subset of `systemd` calendar events.
- `scope` (string, optional) enum `users`, `groups`, `both`
  Select what to sync.

### Return data

- type: `null`

## `GET /cluster/jobs/schedule-analyze`

Returns a list of future schedule runtimes.

- HTTP: `GET`
- Path: `/cluster/jobs/schedule-analyze`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

- `iterations` (integer, optional) default `10`; typetext `<integer> (1 - 100)`; minimum 1; maximum 100
  Number of event-iteration to simulate and return.
- `schedule` (string, required) format `pve-calendar-event`; typetext `<string>`
  Job schedule. The format is a subset of `systemd` calendar events.
- `starttime` (integer, optional) typetext `<integer>`
  UNIX timestamp to start the calculation from. Defaults to the current time.

### Return data

- type: `array`
An array of the next <iterations> events since <starttime>.
- items:
  - type: `object`
  - properties:
    - `timestamp` (integer, required)
      UNIX timestamp for the run.
    - `utc` (string, required)
      UTC timestamp for the run.

## `GET /cluster/mapping`

List resource types.

- HTTP: `GET`
- Path: `/cluster/mapping`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`

## `GET /cluster/mapping/dir`

List directory mapping

- HTTP: `GET`
- Path: `/cluster/mapping/dir`

### Permissions

Only lists entries where you have 'Mapping.Modify', 'Mapping.Use' or 'Mapping.Audit'
permissions on '/mapping/dir/<id>'.
User: `all`

API tokens allowed: `1`.

### Parameters

- `check-node` (string, optional) format `pve-node`; typetext `<string>`
  If given, checks the configurations on the given node for correctness, and adds
  relevant diagnostics for the directory to the response.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `checks` (array, optional)
      A list of checks, only present if 'check-node' is set.
      - type: `array`
        A list of checks, only present if 'check-node' is set.
      - items:
        - type: `object`
        - properties:
          - `message` (string, required)
            The message of the error
          - `severity` (string, required) enum `warning`, `error`
            The severity of the error
    - `description` (string, required)
      A description of the logical mapping.
    - `id` (string, required)
      The logical ID of the mapping.
    - `map` (array, required)
      The entries of the mapping.
      - type: `array`
        The entries of the mapping.
      - items:
        - type: `string`

## `POST /cluster/mapping/dir`

Create a new directory mapping.

- HTTP: `POST`
- Path: `/cluster/mapping/dir`

### Permissions

Check: `["perm", "/mapping/dir", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `description` (string, optional) typetext `<string>`
  Description of the directory mapping
- `id` (string, required) format `pve-configid`; typetext `<string>`
  The ID of the directory mapping
- `map` (array, required) typetext `<array>`
  A list of maps for the cluster nodes.

### Return data

- type: `null`

## `DELETE /cluster/mapping/dir/{id}`

Remove directory mapping.

- HTTP: `DELETE`
- Path: `/cluster/mapping/dir/{id}`

### Permissions

Check: `["perm", "/mapping/dir", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/mapping/dir/{id}`

Get directory mapping.

- HTTP: `GET`
- Path: `/cluster/mapping/dir/{id}`

### Permissions

Check: `["or", ["perm", "/mapping/dir/{id}", ["Mapping.Use"]], ["perm", "/mapping/dir/{id}", ["Mapping.Modify"]], ["perm", "/mapping/dir/{id}", ["Mapping.Audit"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`

## `PUT /cluster/mapping/dir/{id}`

Update a directory mapping.

- HTTP: `PUT`
- Path: `/cluster/mapping/dir/{id}`

### Permissions

Check: `["perm", "/mapping/dir/{id}", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
  A list of settings you want to delete.
- `description` (string, optional) typetext `<string>`
  Description of the directory mapping
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `map` (array, optional) typetext `<array>`
  A list of maps for the cluster nodes.

### Return data

- type: `null`

## `GET /cluster/mapping/pci`

List PCI Hardware Mapping

- HTTP: `GET`
- Path: `/cluster/mapping/pci`

### Permissions

Only lists entries where you have 'Mapping.Modify', 'Mapping.Use' or 'Mapping.Audit'
permissions on '/mapping/pci/<id>'.
User: `all`

API tokens allowed: `1`.

### Parameters

- `check-node` (string, optional) format `pve-node`; typetext `<string>`
  If given, checks the configurations on the given node for correctness, and adds
  relevant diagnostics for the devices to the response.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `checks` (array, optional)
      A list of checks, only present if 'check_node' is set.
      - type: `array`
        A list of checks, only present if 'check_node' is set.
      - items:
        - type: `object`
        - properties:
          - `message` (string, required)
            The message of the error
          - `severity` (string, required) enum `warning`, `error`
            The severity of the error
    - `description` (string, required)
      A description of the logical mapping.
    - `id` (string, required)
      The logical ID of the mapping.
    - `map` (array, required)
      The entries of the mapping.
      - type: `array`
        The entries of the mapping.
      - items:
        - type: `string`

## `POST /cluster/mapping/pci`

Create a new hardware mapping.

- HTTP: `POST`
- Path: `/cluster/mapping/pci`

### Permissions

Check: `["perm", "/mapping/pci", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `description` (string, optional) typetext `<string>`
  Description of the logical PCI device.
- `id` (string, required) format `pve-configid`; typetext `<string>`
  The ID of the logical PCI mapping.
- `live-migration-capable` (boolean, optional) default `0`; typetext `<boolean>`
  Marks the device(s) as being able to be live-migrated (Experimental). This needs
  hardware and driver support to work.
- `map` (array, required) typetext `<array>`
  A list of maps for the cluster nodes.
- `mdev` (boolean, optional) default `0`; typetext `<boolean>`
  Marks the device(s) as being capable of providing mediated devices.

### Return data

- type: `null`

## `DELETE /cluster/mapping/pci/{id}`

Remove Hardware Mapping.

- HTTP: `DELETE`
- Path: `/cluster/mapping/pci/{id}`

### Permissions

Check: `["perm", "/mapping/pci", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/mapping/pci/{id}`

Get PCI Mapping.

- HTTP: `GET`
- Path: `/cluster/mapping/pci/{id}`

### Permissions

Check: `["or", ["perm", "/mapping/pci/{id}", ["Mapping.Use"]], ["perm", "/mapping/pci/{id}", ["Mapping.Modify"]], ["perm", "/mapping/pci/{id}", ["Mapping.Audit"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`

## `PUT /cluster/mapping/pci/{id}`

Update a hardware mapping.

- HTTP: `PUT`
- Path: `/cluster/mapping/pci/{id}`

### Permissions

Check: `["perm", "/mapping/pci/{id}", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
  A list of settings you want to delete.
- `description` (string, optional) typetext `<string>`
  Description of the logical PCI device.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `live-migration-capable` (boolean, optional) default `0`; typetext `<boolean>`
  Marks the device(s) as being able to be live-migrated (Experimental). This needs
  hardware and driver support to work.
- `map` (array, optional) typetext `<array>`
  A list of maps for the cluster nodes.
- `mdev` (boolean, optional) default `0`; typetext `<boolean>`
  Marks the device(s) as being capable of providing mediated devices.

### Return data

- type: `null`

## `GET /cluster/mapping/usb`

List USB Hardware Mappings

- HTTP: `GET`
- Path: `/cluster/mapping/usb`

### Permissions

Only lists entries where you have 'Mapping.Modify', 'Mapping.Use' or 'Mapping.Audit'
permissions on '/mapping/usb/<id>'.
User: `all`

API tokens allowed: `1`.

### Parameters

- `check-node` (string, optional) format `pve-node`; typetext `<string>`
  If given, checks the configurations on the given node for correctness, and adds
  relevant errors to the devices.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `description` (string, required)
      A description of the logical mapping.
    - `error` (unspecified, required)
      A list of errors when 'check_node' is given.
        A list of errors when 'check_node' is given.
      - items:
        - type: `object`
        - properties:
          - `message` (string, required)
            The message of the error
          - `severity` (string, required)
            The severity of the error
    - `id` (string, required)
      The logical ID of the mapping.
    - `map` (array, required)
      The entries of the mapping.
      - type: `array`
        The entries of the mapping.
      - items:
        - type: `string`

## `POST /cluster/mapping/usb`

Create a new hardware mapping.

- HTTP: `POST`
- Path: `/cluster/mapping/usb`

### Permissions

Check: `["perm", "/mapping/usb", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `description` (string, optional) typetext `<string>`
  Description of the logical USB device.
- `id` (string, required) format `pve-configid`; typetext `<string>`
  The ID of the logical USB mapping.
- `map` (array, required) typetext `<array>`
  A list of maps for the cluster nodes.

### Return data

- type: `null`

## `DELETE /cluster/mapping/usb/{id}`

Remove Hardware Mapping.

- HTTP: `DELETE`
- Path: `/cluster/mapping/usb/{id}`

### Permissions

Check: `["perm", "/mapping/usb", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/mapping/usb/{id}`

Get USB Mapping.

- HTTP: `GET`
- Path: `/cluster/mapping/usb/{id}`

### Permissions

Check: `["or", ["perm", "/mapping/usb/{id}", ["Mapping.Audit"]], ["perm", "/mapping/usb/{id}", ["Mapping.Use"]], ["perm", "/mapping/usb/{id}", ["Mapping.Modify"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`

## `PUT /cluster/mapping/usb/{id}`

Update a hardware mapping.

- HTTP: `PUT`
- Path: `/cluster/mapping/usb/{id}`

### Permissions

Check: `["perm", "/mapping/usb/{id}", ["Mapping.Modify"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
  A list of settings you want to delete.
- `description` (string, optional) typetext `<string>`
  Description of the logical USB device.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `map` (array, required) typetext `<array>`
  A list of maps for the cluster nodes.

### Return data

- type: `null`

## `GET /cluster/bulk-action`

List resource types.

- HTTP: `GET`
- Path: `/cluster/bulk-action`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`

## `GET /cluster/bulk-action/guest`

Bulk action index.

- HTTP: `GET`
- Path: `/cluster/bulk-action/guest`

### Permissions

User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`

## `POST /cluster/bulk-action/guest/start`

Bulk start or resume all guests on the cluster.

- HTTP: `POST`
- Path: `/cluster/bulk-action/guest/start`

### Permissions

The 'VM.PowerMgmt' permission is required on '/' or on '/vms/<ID>' for each ID passed
via the 'vms' parameter.
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `max-workers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
  Defines the maximum number of tasks running concurrently.
- `maxworkers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
  Defines the maximum number of tasks running concurrently. Deprecated, use 'max-
  workers' instead.
- `timeout` (integer, optional) typetext `<integer>`
  Default start timeout in seconds. Only valid for VMs. (default depends on the guest
  configuration).
- `vms` (array, optional) typetext `<array>`
  Only consider guests from this list of VMIDs.

### Return data

- type: `string`
UPID of the worker

## `POST /cluster/bulk-action/guest/shutdown`

Bulk shutdown all guests on the cluster.

- HTTP: `POST`
- Path: `/cluster/bulk-action/guest/shutdown`

### Permissions

The 'VM.PowerMgmt' permission is required on '/' or on '/vms/<ID>' for each ID passed
via the 'vms' parameter.
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `force-stop` (boolean, optional) default `1`; typetext `<boolean>`
  Makes sure the Guest stops after the timeout.
- `max-workers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
  Defines the maximum number of tasks running concurrently.
- `maxworkers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
  Defines the maximum number of tasks running concurrently. Deprecated, use 'max-
  workers' instead.
- `timeout` (integer, optional) default `180`; typetext `<integer>`
  Default shutdown timeout in seconds if none is configured for the guest.
- `vms` (array, optional) typetext `<array>`
  Only consider guests from this list of VMIDs.

### Return data

- type: `string`
UPID of the worker

## `POST /cluster/bulk-action/guest/suspend`

Bulk suspend all guests on the cluster.

- HTTP: `POST`
- Path: `/cluster/bulk-action/guest/suspend`

### Permissions

The 'VM.PowerMgmt' permission is required on '/' or on '/vms/<ID>' for each ID passed
via the 'vms' parameter. Additionally, you need 'VM.Config.Disk' on the '/vms/{vmid}'
path and 'Datastore.AllocateSpace' for the configured state-storage(s)
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `max-workers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
  Defines the maximum number of tasks running concurrently.
- `maxworkers` (integer, optional) default `4`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
  Defines the maximum number of tasks running concurrently. Deprecated, use 'max-
  workers' instead.
- `statestorage` (string, optional) format `pve-storage-id`; typetext `<storage ID>`
  The storage for the VM state.
- `to-disk` (boolean, optional) default `0`; typetext `<boolean>`
  If set, suspends the guests to disk. Will be resumed on next start.
- `vms` (array, optional) typetext `<array>`
  Only consider guests from this list of VMIDs.

### Return data

- type: `string`
UPID of the worker

## `POST /cluster/bulk-action/guest/migrate`

Bulk migrate all guests on the cluster.

- HTTP: `POST`
- Path: `/cluster/bulk-action/guest/migrate`

### Permissions

The 'VM.Migrate' permission is required on '/' or on '/vms/<ID>' for each ID passed via
the 'vms' parameter.
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `max-workers` (integer, optional) default `1`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
  Defines the maximum number of tasks running concurrently.
- `maxworkers` (integer, optional) default `1`; typetext `<integer> (1 - 64)`; minimum 1; maximum 64
  Defines the maximum number of tasks running concurrently. Deprecated, use 'max-
  workers' instead.
- `online` (boolean, optional) typetext `<boolean>`
  Enable live migration for VMs and restart migration for CTs.
- `target` (string, required) format `pve-node`; typetext `<string>`
  Target node.
- `vms` (array, optional) typetext `<array>`
  Only consider guests from this list of VMIDs.
- `with-local-disks` (boolean, optional) typetext `<boolean>`
  Enable live storage migration for local disk

### Return data

- type: `string`
UPID of the worker

## `GET /cluster/sdn/vnets/{vnet}/firewall`

Directory index.

- HTTP: `GET`
- Path: `/cluster/sdn/vnets/{vnet}/firewall`

### Permissions

The API definition does not declare a permission check.

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`

## `GET /cluster/sdn/vnets/{vnet}/firewall/rules`

List rules.

- HTTP: `GET`
- Path: `/cluster/sdn/vnets/{vnet}/firewall/rules`

### Permissions

Needs SDN.Audit or SDN.Allocate permissions on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `action` (string, required)
      Rule action ('ACCEPT', 'DROP', 'REJECT') or security group name
    - `comment` (string, optional)
      Descriptive comment
    - `dest` (string, optional)
      Restrict packet destination address
    - `dport` (string, optional)
      Restrict TCP/UDP destination port
    - `enable` (integer, optional)
      Flag to enable/disable a rule
    - `icmp-type` (string, optional)
      Specify icmp-type. Only valid if proto equals 'icmp' or 'icmpv6'/'ipv6-icmp'
    - `iface` (string, optional)
      Network interface name. You have to use network configuration key names for VMs and
      containers
    - `ipversion` (integer, optional)
      IP version (4 or 6) - automatically determined from source/dest addresses
    - `log` (string, optional) enum `emerg`, `alert`, `crit`, `err`, `warning`, `notice`, `info`, `debug`, `nolog`
      Log level for firewall rule
    - `macro` (string, optional)
      Use predefined standard macro
    - `pos` (integer, required)
      Rule position in the ruleset
    - `proto` (string, optional)
      IP protocol. You can use protocol names ('tcp'/'udp') or simple numbers, as defined
      in '/etc/protocols'
    - `source` (string, optional)
      Restrict packet source address
    - `sport` (string, optional)
      Restrict TCP/UDP source port
    - `type` (string, required)
      Rule type

## `POST /cluster/sdn/vnets/{vnet}/firewall/rules`

Create new rule.

- HTTP: `POST`
- Path: `/cluster/sdn/vnets/{vnet}/firewall/rules`

### Permissions

Needs SDN.Allocate permissions on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `action` (string, required) pattern `[A-Za-z][A-Za-z0-9\-\_]+`
  Rule action ('ACCEPT', 'DROP', 'REJECT') or security group name.
- `comment` (string, optional) format `pve-fw-comment-spec`; typetext `<string>`
  Descriptive comment.
- `dest` (string, optional) format `pve-fw-addr-spec`; typetext `<string>`
  Restrict packet destination address. This can refer to a single IP address, an IP
  set ('+ipsetname') or an IP alias definition. You can also specify an address range
  like '20.34.101.207-201.3.9.99', or a list of IP addresses and networks (entries are
  separated by comma). Please do not mix IPv4 and IPv6 addresses inside such lists.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `dport` (string, optional) format `pve-fw-dport-spec`; typetext `<string>`
  Restrict TCP/UDP destination port. You can use service names or simple numbers
  (0-65535), as defined in '/etc/services'. Port ranges can be specified with
  '\d+:\d+', for example '80:85', and you can use comma separated list to match
  several ports or ranges.
- `enable` (integer, optional) typetext `<integer> (0 - N)`; minimum 0
  Flag to enable/disable a rule.
- `icmp-type` (string, optional) format `pve-fw-icmp-type-spec`; typetext `<string>`
  Specify icmp-type. Only valid if proto equals 'icmp' or 'icmpv6'/'ipv6-icmp'.
- `iface` (string, optional) format `pve-iface`; typetext `<string>`
  Network interface name. You have to use network configuration key names for VMs and
  containers ('net\d+'). Host related rules can use arbitrary strings.
- `log` (string, optional) enum `emerg`, `alert`, `crit`, `err`, `warning`, `notice`, `info`, `debug`, `nolog`
  Log level for firewall rule.
- `macro` (string, optional) typetext `<string>`
  Use predefined standard macro.
- `pos` (integer, optional) typetext `<integer> (0 - N)`; minimum 0
  Update rule at position <pos>.
- `proto` (string, optional) format `pve-fw-protocol-spec`; typetext `<string>`
  IP protocol. You can use protocol names ('tcp'/'udp') or simple numbers, as defined
  in '/etc/protocols'.
- `source` (string, optional) format `pve-fw-addr-spec`; typetext `<string>`
  Restrict packet source address. This can refer to a single IP address, an IP set
  ('+ipsetname') or an IP alias definition. You can also specify an address range like
  '20.34.101.207-201.3.9.99', or a list of IP addresses and networks (entries are
  separated by comma). Please do not mix IPv4 and IPv6 addresses inside such lists.
- `sport` (string, optional) format `pve-fw-sport-spec`; typetext `<string>`
  Restrict TCP/UDP source port. You can use service names or simple numbers (0-65535),
  as defined in '/etc/services'. Port ranges can be specified with '\d+:\d+', for
  example '80:85', and you can use comma separated list to match several ports or
  ranges.
- `type` (string, required) enum `in`, `out`, `forward`, `group`
  Rule type.

### Return data

- type: `null`

## `DELETE /cluster/sdn/vnets/{vnet}/firewall/rules/{pos}`

Delete rule.

- HTTP: `DELETE`
- Path: `/cluster/sdn/vnets/{vnet}/firewall/rules/{pos}`

### Permissions

Needs SDN.Allocate permissions on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.

### Return data

- type: `null`

## `GET /cluster/sdn/vnets/{vnet}/firewall/rules/{pos}`

Get single rule data.

- HTTP: `GET`
- Path: `/cluster/sdn/vnets/{vnet}/firewall/rules/{pos}`

### Permissions

Needs SDN.Audit or SDN.Allocate permissions on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `action` (string, required)
    Rule action ('ACCEPT', 'DROP', 'REJECT') or security group name
  - `comment` (string, optional)
    Descriptive comment
  - `dest` (string, optional)
    Restrict packet destination address
  - `dport` (string, optional)
    Restrict TCP/UDP destination port
  - `enable` (integer, optional)
    Flag to enable/disable a rule
  - `icmp-type` (string, optional)
    Specify icmp-type. Only valid if proto equals 'icmp' or 'icmpv6'/'ipv6-icmp'
  - `iface` (string, optional)
    Network interface name. You have to use network configuration key names for VMs and
    containers
  - `ipversion` (integer, optional)
    IP version (4 or 6) - automatically determined from source/dest addresses
  - `log` (string, optional) enum `emerg`, `alert`, `crit`, `err`, `warning`, `notice`, `info`, `debug`, `nolog`
    Log level for firewall rule
  - `macro` (string, optional)
    Use predefined standard macro
  - `pos` (integer, required)
    Rule position in the ruleset
  - `proto` (string, optional)
    IP protocol. You can use protocol names ('tcp'/'udp') or simple numbers, as defined
    in '/etc/protocols'
  - `source` (string, optional)
    Restrict packet source address
  - `sport` (string, optional)
    Restrict TCP/UDP source port
  - `type` (string, required)
    Rule type

## `PUT /cluster/sdn/vnets/{vnet}/firewall/rules/{pos}`

Modify rule data.

- HTTP: `PUT`
- Path: `/cluster/sdn/vnets/{vnet}/firewall/rules/{pos}`

### Permissions

Needs SDN.Allocate permissions on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `action` (string, optional) pattern `[A-Za-z][A-Za-z0-9\-\_]+`
  Rule action ('ACCEPT', 'DROP', 'REJECT') or security group name.
- `comment` (string, optional) format `pve-fw-comment-spec`; typetext `<string>`
  Descriptive comment.
- `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
  A list of settings you want to delete.
- `dest` (string, optional) format `pve-fw-addr-spec`; typetext `<string>`
  Restrict packet destination address. This can refer to a single IP address, an IP
  set ('+ipsetname') or an IP alias definition. You can also specify an address range
  like '20.34.101.207-201.3.9.99', or a list of IP addresses and networks (entries are
  separated by comma). Please do not mix IPv4 and IPv6 addresses inside such lists.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `dport` (string, optional) format `pve-fw-dport-spec`; typetext `<string>`
  Restrict TCP/UDP destination port. You can use service names or simple numbers
  (0-65535), as defined in '/etc/services'. Port ranges can be specified with
  '\d+:\d+', for example '80:85', and you can use comma separated list to match
  several ports or ranges.
- `enable` (integer, optional) typetext `<integer> (0 - N)`; minimum 0
  Flag to enable/disable a rule.
- `icmp-type` (string, optional) format `pve-fw-icmp-type-spec`; typetext `<string>`
  Specify icmp-type. Only valid if proto equals 'icmp' or 'icmpv6'/'ipv6-icmp'.
- `iface` (string, optional) format `pve-iface`; typetext `<string>`
  Network interface name. You have to use network configuration key names for VMs and
  containers ('net\d+'). Host related rules can use arbitrary strings.
- `log` (string, optional) enum `emerg`, `alert`, `crit`, `err`, `warning`, `notice`, `info`, `debug`, `nolog`
  Log level for firewall rule.
- `macro` (string, optional) typetext `<string>`
  Use predefined standard macro.
- `moveto` (integer, optional) typetext `<integer> (0 - N)`; minimum 0
  Move rule to new position <moveto>. Other arguments are ignored.
- `proto` (string, optional) format `pve-fw-protocol-spec`; typetext `<string>`
  IP protocol. You can use protocol names ('tcp'/'udp') or simple numbers, as defined
  in '/etc/protocols'.
- `source` (string, optional) format `pve-fw-addr-spec`; typetext `<string>`
  Restrict packet source address. This can refer to a single IP address, an IP set
  ('+ipsetname') or an IP alias definition. You can also specify an address range like
  '20.34.101.207-201.3.9.99', or a list of IP addresses and networks (entries are
  separated by comma). Please do not mix IPv4 and IPv6 addresses inside such lists.
- `sport` (string, optional) format `pve-fw-sport-spec`; typetext `<string>`
  Restrict TCP/UDP source port. You can use service names or simple numbers (0-65535),
  as defined in '/etc/services'. Port ranges can be specified with '\d+:\d+', for
  example '80:85', and you can use comma separated list to match several ports or
  ranges.
- `type` (string, optional) enum `in`, `out`, `forward`, `group`
  Rule type.

### Return data

- type: `null`

## `GET /cluster/sdn/vnets/{vnet}/firewall/options`

Get vnet firewall options.

- HTTP: `GET`
- Path: `/cluster/sdn/vnets/{vnet}/firewall/options`

### Permissions

Needs SDN.Audit or SDN.Allocate permissions on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `enable` (boolean, optional) default `0`
    Enable/disable firewall rules.
  - `log_level_forward` (string, optional) enum `emerg`, `alert`, `crit`, `err`, `warning`, `notice`, `info`, `debug`, `nolog`
    Log level for forwarded traffic.
  - `policy_forward` (string, optional) enum `ACCEPT`, `DROP`
    Forward policy.

## `PUT /cluster/sdn/vnets/{vnet}/firewall/options`

Set Firewall options.

- HTTP: `PUT`
- Path: `/cluster/sdn/vnets/{vnet}/firewall/options`

### Permissions

Needs SDN.Allocate permissions on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `delete` (string, optional) format `pve-configid-list`; typetext `<string>`
  A list of settings you want to delete.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `enable` (boolean, optional) default `0`; typetext `<boolean>`
  Enable/disable firewall rules.
- `log_level_forward` (string, optional) enum `emerg`, `alert`, `crit`, `err`, `warning`, `notice`, `info`, `debug`, `nolog`
  Log level for forwarded traffic.
- `policy_forward` (string, optional) enum `ACCEPT`, `DROP`
  Forward policy.

### Return data

- type: `null`

## `DELETE /cluster/sdn/vnets/{vnet}/ips`

Delete IP Mappings in a VNet

- HTTP: `DELETE`
- Path: `/cluster/sdn/vnets/{vnet}/ips`

### Permissions

Requires 'SDN.Allocate' on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `ip` (string, required) format `ip`; typetext `<string>`
  The IP address to delete
- `mac` (string, optional) format `mac-addr`; typetext `<XX:XX:XX:XX:XX:XX>`
  Unicast MAC address.
- `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
  DEPRECATED: value is ignored and parameter will be removed with PVE 10

### Return data

- type: `null`

## `POST /cluster/sdn/vnets/{vnet}/ips`

Create IP Mapping in a VNet

- HTTP: `POST`
- Path: `/cluster/sdn/vnets/{vnet}/ips`

### Permissions

Requires 'SDN.Allocate' on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `ip` (string, required) format `ip`; typetext `<string>`
  The IP address to associate with the given MAC address
- `mac` (string, optional) format `mac-addr`; typetext `<XX:XX:XX:XX:XX:XX>`
  Unicast MAC address.
- `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
  DEPRECATED: value is ignored and parameter will be removed with PVE 10

### Return data

- type: `null`

## `PUT /cluster/sdn/vnets/{vnet}/ips`

Update IP Mapping in a VNet

- HTTP: `PUT`
- Path: `/cluster/sdn/vnets/{vnet}/ips`

### Permissions

Requires 'SDN.Allocate' on '/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `ip` (string, required) format `ip`; typetext `<string>`
  The IP address to associate with the given MAC address
- `mac` (string, optional) format `mac-addr`; typetext `<XX:XX:XX:XX:XX:XX>`
  Unicast MAC address.
- `vmid` (integer, optional) format `pve-vmid`; typetext `<integer> (100 - 999999999)`; minimum 100; maximum 999999999
  The (unique) ID of the VM.
- `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
  DEPRECATED: value is ignored and parameter will be removed with PVE 10

### Return data

- type: `null`

## `GET /cluster/sdn/ipams/{ipam}/status`

List PVE IPAM Entries

- HTTP: `GET`
- Path: `/cluster/sdn/ipams/{ipam}/status`

### Permissions

Only list entries where you have 'SDN.Audit' or 'SDN.Allocate' permissions on
'/sdn/zones/<zone>/<vnet>'
User: `all`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`

## `GET /cluster/sdn/fabrics`

SDN Fabrics Index

- HTTP: `GET`
- Path: `/cluster/sdn/fabrics`

### Permissions

Check: `["perm", "/sdn/fabrics", ["SDN.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters in the API definition.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `subdir` (string, required)

## `GET /cluster/sdn/fabrics/fabric`

SDN Fabrics Index

- HTTP: `GET`
- Path: `/cluster/sdn/fabrics/fabric`

### Permissions

Only list entries where you have 'SDN.Audit' or 'SDN.Allocate' permissions on
'/sdn/fabrics/<fabric>'
User: `all`

API tokens allowed: `1`.

### Parameters

- `pending` (boolean, optional) typetext `<boolean>`
  Display pending config.
- `running` (boolean, optional) typetext `<boolean>`
  Display running config.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `area` (string, optional) format `pve-sdn-fabric-ospf-area`
      OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
    - `csnp_interval` (number, optional) minimum 1; maximum 600
      The csnp_interval property for Openfabric
    - `digest` (string, optional)
      Prevent changes if current configuration file has a different digest. This can be
      used to prevent concurrent modifications.
    - `hello_interval` (number, optional) minimum 1; maximum 600
      The hello_interval property for Openfabric
    - `id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
      Identifier for SDN fabrics
    - `ip6_prefix` (string, optional) format `CIDR`
      The IP prefix for Node IPs
    - `ip_prefix` (string, optional) format `CIDR`
      The IP prefix for Node IPs
    - `pending` (object, optional)
      Changes that are not applied yet, 'deleted' for removed values. A new entry has all
      its values here.
      - type: `object`
        Changes that are not applied yet, 'deleted' for removed values. A new entry has
        all its values here.
      - properties:
        - `area` (string, optional) format `pve-sdn-fabric-ospf-area`
          OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
        - `csnp_interval` (number, optional) minimum 1; maximum 600
          The csnp_interval property for Openfabric
        - `hello_interval` (number, optional) minimum 1; maximum 600
          The hello_interval property for Openfabric
        - `id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
          Identifier for SDN fabrics
        - `ip6_prefix` (string, optional) format `CIDR`
          The IP prefix for Node IPs
        - `ip_prefix` (string, optional) format `CIDR`
          The IP prefix for Node IPs
        - `persistent_keepalive` (number, optional) minimum 0; maximum 65535
          A seconds interval, between 1 and 65535 inclusive, of how often to send an
          authenticated empty packet to the peer for the purpose of keeping a stateful
          firewall or NAT mapping valid persistently. For example, if the interface very
          rarely sends traffic, but it might at anytime receive traffic from another node, and
          it is behind NAT, the interface might benefit from having a persistent keepalive
          interval of 25 seconds. If unset or set to 0, it is turned off
        - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
          Type of configuration entry in an SDN Fabric section config
        - `redistribute` (array, optional)
        - `route_filter` (string, optional) format `pve-sdn-prefix-list-id`
          A prefix list that should be used for filtering routes that are to be installed into
          the kernel routing table
        - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
          Simple zone whose VRF contains this fabric.
    - `persistent_keepalive` (number, optional) minimum 0; maximum 65535
      A seconds interval, between 1 and 65535 inclusive, of how often to send an
      authenticated empty packet to the peer for the purpose of keeping a stateful
      firewall or NAT mapping valid persistently. For example, if the interface very
      rarely sends traffic, but it might at anytime receive traffic from another node, and
      it is behind NAT, the interface might benefit from having a persistent keepalive
      interval of 25 seconds. If unset or set to 0, it is turned off
    - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
      Type of configuration entry in an SDN Fabric section config
    - `redistribute` (array, required)
    - `route_filter` (string, optional) format `pve-sdn-prefix-list-id`
      A prefix list that should be used for filtering routes that are to be installed into
      the kernel routing table
    - `state` (string, optional) enum `new`, `changed`, `deleted`
      State of the SDN configuration object.
    - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
      Simple zone whose VRF contains this fabric.

## `POST /cluster/sdn/fabrics/fabric`

Add a fabric

- HTTP: `POST`
- Path: `/cluster/sdn/fabrics/fabric`

### Permissions

Assigning a VRF zone additionally requires 'SDN.Use' or 'SDN.Allocate' on
'/sdn/zones/<zone>'.
Check: `["perm", "/sdn/fabrics", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `area` (string, optional) format `pve-sdn-fabric-ospf-area`; typetext `<string>`
  OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
- `csnp_interval` (number, optional) typetext `<number> (1 - 600)`; minimum 1; maximum 600
  The csnp_interval property for Openfabric
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `hello_interval` (number, optional) typetext `<number> (1 - 600)`; minimum 1; maximum 600
  The hello_interval property for Openfabric
- `id` (string, required) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
  Identifier for SDN fabrics
- `ip6_prefix` (string, optional) format `CIDR`; typetext `<string>`
  The IP prefix for Node IPs
- `ip_prefix` (string, optional) format `CIDR`; typetext `<string>`
  The IP prefix for Node IPs
- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration
- `persistent_keepalive` (number, optional) typetext `<number> (0 - 65535)`; minimum 0; maximum 65535
  A seconds interval, between 1 and 65535 inclusive, of how often to send an
  authenticated empty packet to the peer for the purpose of keeping a stateful
  firewall or NAT mapping valid persistently. For example, if the interface very
  rarely sends traffic, but it might at anytime receive traffic from another node, and
  it is behind NAT, the interface might benefit from having a persistent keepalive
  interval of 25 seconds. If unset or set to 0, it is turned off
- `protocol` (string, required) enum `openfabric`, `ospf`, `wireguard`, `bgp`
  Type of configuration entry in an SDN Fabric section config
- `redistribute` (array, required) typetext `<array>`
- `route_filter` (string, optional) format `pve-sdn-prefix-list-id`; typetext `<string>`
  A prefix list that should be used for filtering routes that are to be installed into
  the kernel routing table
- `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
  Simple zone whose VRF contains this fabric.

### Return data

- type: `null`

## `DELETE /cluster/sdn/fabrics/fabric/{id}`

Add a fabric

- HTTP: `DELETE`
- Path: `/cluster/sdn/fabrics/fabric/{id}`

### Permissions

Check: `["perm", "/sdn/fabrics/{id}", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/sdn/fabrics/fabric/{id}`

Update a fabric

- HTTP: `GET`
- Path: `/cluster/sdn/fabrics/fabric/{id}`

### Permissions

Check: `["perm", "/sdn/fabrics/{id}", ["SDN.Audit", "SDN.Allocate"], "any", 1]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `area` (string, optional) format `pve-sdn-fabric-ospf-area`
    OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
  - `csnp_interval` (number, optional) minimum 1; maximum 600
    The csnp_interval property for Openfabric
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `hello_interval` (number, optional) minimum 1; maximum 600
    The hello_interval property for Openfabric
  - `id` (string, required) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
    Identifier for SDN fabrics
  - `ip6_prefix` (string, optional) format `CIDR`
    The IP prefix for Node IPs
  - `ip_prefix` (string, optional) format `CIDR`
    The IP prefix for Node IPs
  - `lock-token` (string, optional)
    the token for unlocking the global SDN configuration
  - `persistent_keepalive` (number, optional) minimum 0; maximum 65535
    A seconds interval, between 1 and 65535 inclusive, of how often to send an
    authenticated empty packet to the peer for the purpose of keeping a stateful
    firewall or NAT mapping valid persistently. For example, if the interface very
    rarely sends traffic, but it might at anytime receive traffic from another node, and
    it is behind NAT, the interface might benefit from having a persistent keepalive
    interval of 25 seconds. If unset or set to 0, it is turned off
  - `protocol` (string, required) enum `openfabric`, `ospf`, `wireguard`, `bgp`
    Type of configuration entry in an SDN Fabric section config
  - `redistribute` (array, required)
  - `route_filter` (string, optional) format `pve-sdn-prefix-list-id`
    A prefix list that should be used for filtering routes that are to be installed into
    the kernel routing table
  - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
    Simple zone whose VRF contains this fabric.

## `PUT /cluster/sdn/fabrics/fabric/{id}`

Update a fabric

- HTTP: `PUT`
- Path: `/cluster/sdn/fabrics/fabric/{id}`

### Permissions

Check: `["perm", "/sdn/fabrics/{id}", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `area` (string, optional) format `pve-sdn-fabric-ospf-area`; typetext `<string>`
  OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
- `csnp_interval` (number, optional) typetext `<number> (1 - 600)`; minimum 1; maximum 600
  The csnp_interval property for Openfabric
- `delete` (array, required) typetext `<array>`
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `hello_interval` (number, optional) typetext `<number> (1 - 600)`; minimum 1; maximum 600
  The hello_interval property for Openfabric
- `ip6_prefix` (string, optional) format `CIDR`; typetext `<string>`
  The IP prefix for Node IPs
- `ip_prefix` (string, optional) format `CIDR`; typetext `<string>`
  The IP prefix for Node IPs
- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration
- `persistent_keepalive` (number, optional) typetext `<number> (0 - 65535)`; minimum 0; maximum 65535
  A seconds interval, between 1 and 65535 inclusive, of how often to send an
  authenticated empty packet to the peer for the purpose of keeping a stateful
  firewall or NAT mapping valid persistently. For example, if the interface very
  rarely sends traffic, but it might at anytime receive traffic from another node, and
  it is behind NAT, the interface might benefit from having a persistent keepalive
  interval of 25 seconds. If unset or set to 0, it is turned off
- `protocol` (string, required) enum `openfabric`, `ospf`, `wireguard`, `bgp`
  Type of configuration entry in an SDN Fabric section config
- `redistribute` (array, required) typetext `<array>`
- `route_filter` (string, optional) format `pve-sdn-prefix-list-id`; typetext `<string>`
  A prefix list that should be used for filtering routes that are to be installed into
  the kernel routing table
- `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
  Simple zone whose VRF contains this fabric.

### Return data

- type: `null`

## `GET /cluster/sdn/fabrics/node`

SDN Fabrics Index

- HTTP: `GET`
- Path: `/cluster/sdn/fabrics/node`

### Permissions

Only list nodes where you have 'SDN.Audit' or 'SDN.Allocate' permissions on
'/sdn/fabrics/<fabric>' and 'Sys.Audit' or 'Sys.Modify' on /nodes/<node_id>
User: `all`

API tokens allowed: `1`.

### Parameters

- `pending` (boolean, optional) typetext `<boolean>`
  Display pending config.
- `running` (boolean, optional) typetext `<boolean>`
  Display running config.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `allowed_ips` (array, optional)
      A list of IPs that are routable via this node in the WireGuard fabric.
      - type: `array`
        A list of IPs that are routable via this node in the WireGuard fabric.
      - items:
        - type: `string`
    - `digest` (string, optional)
      Prevent changes if current configuration file has a different digest. This can be
      used to prevent concurrent modifications.
    - `endpoint` (string, optional)
      The endpoint used for connecting to this node.
    - `fabric_id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
      Identifier for SDN fabrics
    - `interfaces` (array, required)
    - `ip` (string, optional) format `ipv4`
      IPv4 address for this node
    - `ip6` (string, optional) format `ipv6`
      IPv6 address for this node
    - `node_id` (string, optional) format `pve-node`
      Identifier for nodes in an SDN fabric
    - `peers` (array, optional)
      - type: `array`
      - items:
        - type: `string`
    - `pending` (object, optional)
      Changes that are not applied yet, 'deleted' for removed values. A new entry has all
      its values here.
      - type: `object`
        Changes that are not applied yet, 'deleted' for removed values. A new entry has
        all its values here.
      - properties:
        - `allowed_ips` (array, optional)
          A list of IPs that are routable via this node in the WireGuard fabric.
        - `endpoint` (string, optional)
          The endpoint used for connecting to this node.
        - `fabric_id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
          Identifier for SDN fabrics
        - `interfaces` (array, optional)
        - `ip` (string, optional) format `ipv4`
          IPv4 address for this node
        - `ip6` (string, optional) format `ipv6`
          IPv6 address for this node
        - `node_id` (string, optional) format `pve-node`
          Identifier for nodes in an SDN fabric
        - `peers` (array, optional)
        - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
          Type of configuration entry in an SDN Fabric section config
        - `public_key` (string, optional) format `pve-sdn-wireguard-key`
          The public key for the external node.
        - `role` (string, optional) enum `internal`, `external`
          The role of this node in the WireGuard fabric.
    - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
      Type of configuration entry in an SDN Fabric section config
    - `public_key` (string, optional) format `pve-sdn-wireguard-key`
      The public key for the external node.
    - `role` (string, optional) enum `internal`, `external`
      The role of this node in the WireGuard fabric.
    - `state` (string, optional) enum `new`, `changed`, `deleted`
      State of the SDN configuration object.

## `GET /cluster/sdn/fabrics/node/{fabric_id}`

SDN Fabrics Index

- HTTP: `GET`
- Path: `/cluster/sdn/fabrics/node/{fabric_id}`

### Permissions

Only returns nodes where you have 'Sys.Audit' or 'Sys.Modify' permissions.
Check: `["perm", "/sdn/fabrics/{fabric_id}", ["SDN.Audit"]]`

API tokens allowed: `1`.

### Parameters

- `pending` (boolean, optional) typetext `<boolean>`
  Display pending config.
- `running` (boolean, optional) typetext `<boolean>`
  Display running config.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `allowed_ips` (array, optional)
      A list of IPs that are routable via this node in the WireGuard fabric.
      - type: `array`
        A list of IPs that are routable via this node in the WireGuard fabric.
      - items:
        - type: `string`
    - `digest` (string, optional)
      Prevent changes if current configuration file has a different digest. This can be
      used to prevent concurrent modifications.
    - `endpoint` (string, optional)
      The endpoint used for connecting to this node.
    - `fabric_id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
      Identifier for SDN fabrics
    - `interfaces` (array, required)
    - `ip` (string, optional) format `ipv4`
      IPv4 address for this node
    - `ip6` (string, optional) format `ipv6`
      IPv6 address for this node
    - `node_id` (string, optional) format `pve-node`
      Identifier for nodes in an SDN fabric
    - `peers` (array, optional)
      - type: `array`
      - items:
        - type: `string`
    - `pending` (object, optional)
      Changes that are not applied yet, 'deleted' for removed values. A new entry has all
      its values here.
      - type: `object`
        Changes that are not applied yet, 'deleted' for removed values. A new entry has
        all its values here.
      - properties:
        - `allowed_ips` (array, optional)
          A list of IPs that are routable via this node in the WireGuard fabric.
        - `endpoint` (string, optional)
          The endpoint used for connecting to this node.
        - `fabric_id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
          Identifier for SDN fabrics
        - `interfaces` (array, optional)
        - `ip` (string, optional) format `ipv4`
          IPv4 address for this node
        - `ip6` (string, optional) format `ipv6`
          IPv6 address for this node
        - `node_id` (string, optional) format `pve-node`
          Identifier for nodes in an SDN fabric
        - `peers` (array, optional)
        - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
          Type of configuration entry in an SDN Fabric section config
        - `public_key` (string, optional) format `pve-sdn-wireguard-key`
          The public key for the external node.
        - `role` (string, optional) enum `internal`, `external`
          The role of this node in the WireGuard fabric.
    - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
      Type of configuration entry in an SDN Fabric section config
    - `public_key` (string, optional) format `pve-sdn-wireguard-key`
      The public key for the external node.
    - `role` (string, optional) enum `internal`, `external`
      The role of this node in the WireGuard fabric.
    - `state` (string, optional) enum `new`, `changed`, `deleted`
      State of the SDN configuration object.

## `POST /cluster/sdn/fabrics/node/{fabric_id}`

Add a node

- HTTP: `POST`
- Path: `/cluster/sdn/fabrics/node/{fabric_id}`

### Permissions

If the fabric uses a VRF zone, also requires 'SDN.Use' or 'SDN.Allocate' on
'/sdn/zones/<zone>'.
Check: `["and", ["perm", "/sdn/fabrics/{fabric_id}", ["SDN.Allocate"]], ["perm", "/nodes/{node_id}", ["Sys.Modify"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `allowed_ips` (array, optional) typetext `<array>`
  A list of IPs that are routable via this node in the WireGuard fabric.
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `endpoint` (string, optional) typetext `<string>`
  The endpoint used for connecting to this node.
- `interfaces` (array, required) typetext `<array>`
- `ip` (string, optional) format `ipv4`; typetext `<string>`
  IPv4 address for this node
- `ip6` (string, optional) format `ipv6`; typetext `<string>`
  IPv6 address for this node
- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration
- `node_id` (string, required) format `pve-node`; typetext `<string>`
  Identifier for nodes in an SDN fabric
- `peers` (array, optional) typetext `<array>`
- `protocol` (string, required) enum `openfabric`, `ospf`, `wireguard`, `bgp`
  Type of configuration entry in an SDN Fabric section config
- `public_key` (string, optional) format `pve-sdn-wireguard-key`; typetext `<string>`
  The public key for the external node.
- `role` (string, optional) enum `internal`, `external`
  The role of this node in the WireGuard fabric.

### Return data

- type: `null`

## `DELETE /cluster/sdn/fabrics/node/{fabric_id}/{node_id}`

Add a node

- HTTP: `DELETE`
- Path: `/cluster/sdn/fabrics/node/{fabric_id}/{node_id}`

### Permissions

Check: `["and", ["perm", "/sdn/fabrics/{fabric_id}", ["SDN.Allocate"]], ["perm", "/nodes/{node_id}", ["Sys.Modify"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `null`

## `GET /cluster/sdn/fabrics/node/{fabric_id}/{node_id}`

Get a node

- HTTP: `GET`
- Path: `/cluster/sdn/fabrics/node/{fabric_id}/{node_id}`

### Permissions

Check: `["and", ["perm", "/sdn/fabrics/{fabric_id}", ["SDN.Audit", "SDN.Allocate"], "any", 1], ["perm", "/nodes/{node_id}", ["Sys.Audit", "Sys.Modify"], "any", 1]]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- properties:
  - `allowed_ips` (array, optional)
    A list of IPs that are routable via this node in the WireGuard fabric.
    - type: `array`
      A list of IPs that are routable via this node in the WireGuard fabric.
    - items:
      - type: `string`
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `endpoint` (string, optional)
    The endpoint used for connecting to this node.
  - `fabric_id` (string, required) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
    Identifier for SDN fabrics
  - `interfaces` (array, required)
  - `ip` (string, optional) format `ipv4`
    IPv4 address for this node
  - `ip6` (string, optional) format `ipv6`
    IPv6 address for this node
  - `lock-token` (string, optional)
    the token for unlocking the global SDN configuration
  - `node_id` (string, required) format `pve-node`
    Identifier for nodes in an SDN fabric
  - `peers` (array, optional)
    - type: `array`
    - items:
      - type: `string`
  - `protocol` (string, required) enum `openfabric`, `ospf`, `wireguard`, `bgp`
    Type of configuration entry in an SDN Fabric section config
  - `public_key` (string, optional) format `pve-sdn-wireguard-key`
    The public key for the external node.
  - `role` (string, optional) enum `internal`, `external`
    The role of this node in the WireGuard fabric.

## `PUT /cluster/sdn/fabrics/node/{fabric_id}/{node_id}`

Update a node

- HTTP: `PUT`
- Path: `/cluster/sdn/fabrics/node/{fabric_id}/{node_id}`

### Permissions

Check: `["and", ["perm", "/sdn/fabrics/{fabric_id}", ["SDN.Allocate"]], ["perm", "/nodes/{node_id}", ["Sys.Modify"]]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `allowed_ips` (array, optional) typetext `<array>`
  A list of IPs that are routable via this node in the WireGuard fabric.
- `delete` (array, required) typetext `<array>`
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `endpoint` (string, optional) typetext `<string>`
  The endpoint used for connecting to this node.
- `interfaces` (array, required) typetext `<array>`
- `ip` (string, optional) format `ipv4`; typetext `<string>`
  IPv4 address for this node
- `ip6` (string, optional) format `ipv6`; typetext `<string>`
  IPv6 address for this node
- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration
- `peers` (array, optional) typetext `<array>`
- `protocol` (string, required) enum `openfabric`, `ospf`, `wireguard`, `bgp`
  Type of configuration entry in an SDN Fabric section config
- `public_key` (string, optional) format `pve-sdn-wireguard-key`; typetext `<string>`
  The public key for the external node.
- `role` (string, optional) enum `internal`, `external`
  The role of this node in the WireGuard fabric.

### Return data

- type: `null`

## `GET /cluster/sdn/fabrics/all`

SDN Fabrics Index

- HTTP: `GET`
- Path: `/cluster/sdn/fabrics/all`

### Permissions

Only list fabrics where you have 'SDN.Audit' or 'SDN.Allocate' permissions on
'/sdn/fabrics/<fabric>', only list nodes where you have 'Sys.Audit' or 'Sys.Modify' on
/nodes/<node_id>
User: `all`

API tokens allowed: `1`.

### Parameters

- `pending` (boolean, optional) typetext `<boolean>`
  Display pending config.
- `running` (boolean, optional) typetext `<boolean>`
  Display running config.

### Return data

- type: `object`
- properties:
  - `fabrics` (array, required)
    - type: `array`
    - items:
      - type: `object`
      - properties:
        - `area` (string, optional) format `pve-sdn-fabric-ospf-area`
          OSPF area. Either a IPv4 address or a 32-bit number. Gets validated in rust.
        - `csnp_interval` (number, optional) minimum 1; maximum 600
          The csnp_interval property for Openfabric
        - `digest` (string, optional)
          Prevent changes if current configuration file has a different digest. This can be
          used to prevent concurrent modifications.
        - `hello_interval` (number, optional) minimum 1; maximum 600
          The hello_interval property for Openfabric
        - `id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
          Identifier for SDN fabrics
        - `ip6_prefix` (string, optional) format `CIDR`
          The IP prefix for Node IPs
        - `ip_prefix` (string, optional) format `CIDR`
          The IP prefix for Node IPs
        - `pending` (object, optional)
          Changes that are not applied yet, 'deleted' for removed values. A new entry has all
          its values here.
        - `persistent_keepalive` (number, optional) minimum 0; maximum 65535
          A seconds interval, between 1 and 65535 inclusive, of how often to send an
          authenticated empty packet to the peer for the purpose of keeping a stateful
          firewall or NAT mapping valid persistently. For example, if the interface very
          rarely sends traffic, but it might at anytime receive traffic from another node, and
          it is behind NAT, the interface might benefit from having a persistent keepalive
          interval of 25 seconds. If unset or set to 0, it is turned off
        - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
          Type of configuration entry in an SDN Fabric section config
        - `redistribute` (array, required)
        - `route_filter` (string, optional) format `pve-sdn-prefix-list-id`
          A prefix list that should be used for filtering routes that are to be installed into
          the kernel routing table
        - `state` (string, optional) enum `new`, `changed`, `deleted`
          State of the SDN configuration object.
        - `zone` (string, optional) format `pve-sdn-zone-id`; pattern `[a-zA-Z][a-zA-Z0-9]*[a-zA-Z0-9]`
          Simple zone whose VRF contains this fabric.
  - `nodes` (array, required)
    - type: `array`
    - items:
      - type: `object`
      - properties:
        - `allowed_ips` (array, optional)
          A list of IPs that are routable via this node in the WireGuard fabric.
        - `digest` (string, optional)
          Prevent changes if current configuration file has a different digest. This can be
          used to prevent concurrent modifications.
        - `endpoint` (string, optional)
          The endpoint used for connecting to this node.
        - `fabric_id` (string, optional) format `pve-sdn-fabric-id`; pattern `[a-zA-Z0-9][a-zA-Z0-9-]{0,6}[a-zA-Z0-9]`
          Identifier for SDN fabrics
        - `interfaces` (array, required)
        - `ip` (string, optional) format `ipv4`
          IPv4 address for this node
        - `ip6` (string, optional) format `ipv6`
          IPv6 address for this node
        - `node_id` (string, optional) format `pve-node`
          Identifier for nodes in an SDN fabric
        - `peers` (array, optional)
        - `pending` (object, optional)
          Changes that are not applied yet, 'deleted' for removed values. A new entry has all
          its values here.
        - `protocol` (string, optional) enum `openfabric`, `ospf`, `wireguard`, `bgp`
          Type of configuration entry in an SDN Fabric section config
        - `public_key` (string, optional) format `pve-sdn-wireguard-key`
          The public key for the external node.
        - `role` (string, optional) enum `internal`, `external`
          The role of this node in the WireGuard fabric.
        - `state` (string, optional) enum `new`, `changed`, `deleted`
          State of the SDN configuration object.

## `GET /cluster/sdn/prefix-lists`

List Prefix Lists

- HTTP: `GET`
- Path: `/cluster/sdn/prefix-lists`

### Permissions

Only returns prefix list entries where you have 'SDN.Audit' or 'SDN.Allocate'
permissions.
User: `all`

API tokens allowed: `1`.

### Parameters

- `pending` (boolean, optional) typetext `<boolean>`
  Display pending config.
- `running` (boolean, optional) typetext `<boolean>`
  Display running config.
- `verbose` (boolean, optional) typetext `<boolean>`
  If 0, only returns id - otherwise returns all properties.

### Return data

- type: `array`
- items:
  - type: `object`

## `POST /cluster/sdn/prefix-lists`

Create Prefix List

- HTTP: `POST`
- Path: `/cluster/sdn/prefix-lists`

### Permissions

Check: `["perm", "/sdn/prefix-lists", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `entries` (array, optional) typetext `<array>`
- `id` (string, required) format `pve-sdn-prefix-list-id`; typetext `<string>`
  The SDN prefix list identifier
- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration

### Return data

- type: `null`

## `DELETE /cluster/sdn/prefix-lists/{id}`

Delete Prefix List

- HTTP: `DELETE`
- Path: `/cluster/sdn/prefix-lists/{id}`

### Permissions

Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration

### Return data

- type: `null`

## `GET /cluster/sdn/prefix-lists/{id}`

Get Prefix List

- HTTP: `GET`
- Path: `/cluster/sdn/prefix-lists/{id}`

### Permissions

Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`

## `PUT /cluster/sdn/prefix-lists/{id}`

Update Prefix List

- HTTP: `PUT`
- Path: `/cluster/sdn/prefix-lists/{id}`

### Permissions

Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `delete` (array, optional) typetext `<array>`
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `entries` (array, optional) typetext `<array>`
- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration

### Return data

- type: `null`

## `GET /cluster/sdn/prefix-lists/{id}/entries`

List Prefix List Entries

- HTTP: `GET`
- Path: `/cluster/sdn/prefix-lists/{id}/entries`

### Permissions

Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `array`
- items:
  - type: `object`

## `POST /cluster/sdn/prefix-lists/{id}/entries`

Create Prefix List Entry

- HTTP: `POST`
- Path: `/cluster/sdn/prefix-lists/{id}/entries`

### Permissions

Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `action` (string, required) enum `permit`, `deny`
- `ge` (integer, optional) typetext `<integer> (0 - 128)`; minimum 0; maximum 128
- `le` (integer, optional) typetext `<integer> (0 - 128)`; minimum 0; maximum 128
- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration
- `prefix` (string, required) format `FullRangeCIDR`; typetext `<string>`
- `seq` (integer, optional) typetext `<integer> (1 - 4294967295)`; minimum 1; maximum 4294967295

### Return data

- type: `null`

## `DELETE /cluster/sdn/prefix-lists/{id}/entries/{url_seq}`

Delete Prefix List Entry

- HTTP: `DELETE`
- Path: `/cluster/sdn/prefix-lists/{id}/entries/{url_seq}`

### Permissions

Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration

### Return data

- type: `null`

## `GET /cluster/sdn/prefix-lists/{id}/entries/{url_seq}`

Get Prefix List Entry

- HTTP: `GET`
- Path: `/cluster/sdn/prefix-lists/{id}/entries/{url_seq}`

### Permissions

Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Audit"]]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`

## `PUT /cluster/sdn/prefix-lists/{id}/entries/{url_seq}`

Update Prefix List Entry

- HTTP: `PUT`
- Path: `/cluster/sdn/prefix-lists/{id}/entries/{url_seq}`

### Permissions

Check: `["perm", "/sdn/prefix-lists/{id}", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `action` (string, optional) enum `permit`, `deny`
- `delete` (array, optional) typetext `<array>`
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `ge` (integer, optional) typetext `<integer> (0 - 128)`; minimum 0; maximum 128
- `le` (integer, optional) typetext `<integer> (0 - 128)`; minimum 0; maximum 128
- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration
- `prefix` (string, optional) format `FullRangeCIDR`; typetext `<string>`
- `seq` (integer, optional) typetext `<integer> (1 - 4294967295)`; minimum 1; maximum 4294967295

### Return data

- type: `null`

## `GET /cluster/sdn/route-maps`

List Route Maps

- HTTP: `GET`
- Path: `/cluster/sdn/route-maps`

### Permissions

Only returns route maps where you have 'SDN.Audit' or 'SDN.Allocate' permissions.
User: `all`

API tokens allowed: `1`.

### Parameters

- `running` (boolean, optional) typetext `<boolean>`
  Display running config.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `id` (string, required) format `pve-sdn-route-map-id`
      The SDN route map identifier

## `GET /cluster/sdn/route-maps/entries`

Lists all route map entries.

- HTTP: `GET`
- Path: `/cluster/sdn/route-maps/entries`

### Permissions

Only returns route map entries where you have 'SDN.Audit' or 'SDN.Allocate' permissions.
User: `all`

API tokens allowed: `1`.

### Parameters

- `pending` (boolean, optional) typetext `<boolean>`
  Display pending config.
- `running` (boolean, optional) typetext `<boolean>`
  Display running config.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `action` (string, required) enum `permit`, `deny`
      Matching policy of a route map entry.
    - `call` (string, optional) format `pve-sdn-route-map-id`
      The SDN route map identifier
    - `digest` (string, optional)
      Prevent changes if current configuration file has a different digest. This can be
      used to prevent concurrent modifications.
    - `exit-action` (string, optional)
    - `match` (array, optional)
      - type: `array`
      - items:
        - type: `string`
    - `order` (integer, required) minimum 0; maximum 65535
      The index of this route map entry
    - `route-map-id` (string, required) format `pve-sdn-route-map-id`
      The SDN route map identifier
    - `set` (array, optional)
      - type: `array`
      - items:
        - type: `string`

## `POST /cluster/sdn/route-maps/entries`

Create Route Map entry

- HTTP: `POST`
- Path: `/cluster/sdn/route-maps/entries`

### Permissions

Check: `["perm", "/sdn/route-maps", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `action` (string, required) enum `permit`, `deny`
  Matching policy of a route map entry.
- `call` (string, optional) format `pve-sdn-route-map-id`; typetext `<string>`
  The SDN route map identifier
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `exit-action` (string, optional) typetext `key=<on-match-goto|on-match-next|continue> [,value=<integer>]`
- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration
- `match` (array, optional) typetext `<array>`
- `order` (integer, required) typetext `<integer> (0 - 65535)`; minimum 0; maximum 65535
  The index of this route map entry
- `route-map-id` (string, required) format `pve-sdn-route-map-id`; typetext `<string>`
  The SDN route map identifier
- `set` (array, optional) typetext `<array>`

### Return data

- type: `null`

## `GET /cluster/sdn/route-maps/entries/{route-map-id}`

List all entries for a given Route Map

- HTTP: `GET`
- Path: `/cluster/sdn/route-maps/entries/{route-map-id}`

### Permissions

Check: `["perm", "/sdn/route-maps/{route-map-id}", ["SDN.Audit", "SDN.Allocate"], "any", 1]`

API tokens allowed: `1`.

### Parameters

- `pending` (boolean, optional) typetext `<boolean>`
  Display pending config.
- `running` (boolean, optional) typetext `<boolean>`
  Display running config.

### Return data

- type: `array`
- items:
  - type: `object`
  - properties:
    - `action` (string, required) enum `permit`, `deny`
      Matching policy of a route map entry.
    - `call` (string, optional) format `pve-sdn-route-map-id`
      The SDN route map identifier
    - `digest` (string, optional)
      Prevent changes if current configuration file has a different digest. This can be
      used to prevent concurrent modifications.
    - `exit-action` (string, optional)
    - `match` (array, optional)
      - type: `array`
      - items:
        - type: `string`
    - `order` (integer, required) minimum 0; maximum 65535
      The index of this route map entry
    - `route-map-id` (string, required) format `pve-sdn-route-map-id`
      The SDN route map identifier
    - `set` (array, optional)
      - type: `array`
      - items:
        - type: `string`

## `DELETE /cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}`

Delete Route Map Entry

- HTTP: `DELETE`
- Path: `/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}`

### Permissions

Check: `["perm", "/sdn/route-maps/{route-map-id}", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration

### Return data

- type: `null`

## `GET /cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}`

Get Route Map Entry

- HTTP: `GET`
- Path: `/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}`

### Permissions

Check: `["perm", "/sdn/route-maps/{route-map-id}", ["SDN.Audit", "SDN.Allocate"], "any", 1]`

API tokens allowed: `1`.

### Parameters

No request parameters beyond the path.

### Return data

- type: `object`
- properties:
  - `action` (string, required) enum `permit`, `deny`
    Matching policy of a route map entry.
  - `call` (string, optional) format `pve-sdn-route-map-id`
    The SDN route map identifier
  - `digest` (string, optional)
    Prevent changes if current configuration file has a different digest. This can be
    used to prevent concurrent modifications.
  - `exit-action` (string, optional)
  - `match` (array, optional)
    - type: `array`
    - items:
      - type: `string`
  - `order` (integer, required) minimum 0; maximum 65535
    The index of this route map entry
  - `route-map-id` (string, required) format `pve-sdn-route-map-id`
    The SDN route map identifier
  - `set` (array, optional)
    - type: `array`
    - items:
      - type: `string`

## `PUT /cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}`

Update Route Map Entry

- HTTP: `PUT`
- Path: `/cluster/sdn/route-maps/entries/{route-map-id}/entry/{order}`

### Permissions

Check: `["perm", "/sdn/route-maps/{route-map-id}", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `action` (string, optional) enum `permit`, `deny`
  Matching policy of a route map entry.
- `call` (string, optional) format `pve-sdn-route-map-id`; typetext `<string>`
  The SDN route map identifier
- `delete` (array, optional) typetext `<array>`
- `digest` (string, optional) typetext `<string>`
  Prevent changes if current configuration file has a different digest. This can be
  used to prevent concurrent modifications.
- `exit-action` (string, optional) typetext `key=<on-match-goto|on-match-next|continue> [,value=<integer>]`
- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration
- `match` (array, optional) typetext `<array>`
- `set` (array, optional) typetext `<array>`

### Return data

- type: `null`

## `DELETE /cluster/sdn/lock`

Release global lock for SDN configuration

- HTTP: `DELETE`
- Path: `/cluster/sdn/lock`

### Permissions

Check: `["perm", "/sdn", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `force` (boolean, optional) default `0`; typetext `<boolean>`
  if true, allow releasing lock without providing the token
- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration

### Return data

- type: `null`

## `POST /cluster/sdn/lock`

Acquire global lock for SDN configuration

- HTTP: `POST`
- Path: `/cluster/sdn/lock`

### Permissions

Check: `["perm", "/sdn", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `allow-pending` (boolean, optional) default `0`; typetext `<boolean>`
  if true, allow acquiring lock even though there are pending changes

### Return data

- type: `string`

## `POST /cluster/sdn/rollback`

Rollback pending changes to SDN configuration

- HTTP: `POST`
- Path: `/cluster/sdn/rollback`

### Permissions

Check: `["perm", "/sdn", ["SDN.Allocate"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `lock-token` (string, optional) typetext `<string>`
  the token for unlocking the global SDN configuration
- `release-lock` (boolean, optional) default `1`; typetext `<boolean>`
  When lock-token has been provided and configuration successfully rollbacked, release
  the lock automatically afterwards

### Return data

- type: `null`

## `GET /cluster/sdn/dry-run`

Dry-run the SDN apply action and return the difference between the current configuration and the pending configuration

- HTTP: `GET`
- Path: `/cluster/sdn/dry-run`

### Permissions

Check: `["perm", "/nodes/{node}", ["Sys.Audit"]]`

API tokens allowed: `1`.
Protected: `1`.

### Parameters

- `node` (string, required) format `pve-node`; typetext `<string>`
  The cluster node name.

### Return data

- type: `object`
- properties:
  - `frr-diff` (string, optional)
    The difference between the current and pending FRR configuration.
  - `interfaces-diff` (string, optional)
    The difference between the current and pending /etc/network/interfaces.d/sdn
    configuration.
