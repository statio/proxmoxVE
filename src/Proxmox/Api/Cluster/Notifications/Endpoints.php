<?php

namespace Proxmox\Api\Cluster\Notifications;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Notifications\Endpoints\Sendmail;
use Proxmox\Api\Cluster\Notifications\Endpoints\Gotify;
use Proxmox\Api\Cluster\Notifications\Endpoints\Smtp;
use Proxmox\Api\Cluster\Notifications\Endpoints\Webhook;

/**
 * Class Endpoints
 * @package Proxmox\Api\Cluster\Notifications
 */
class Endpoints extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'endpoints/');
    }

    /**
     * Returns a list of all sendmail endpoints
     *
     * Path `/cluster/notifications/endpoints/sendmail`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/sendmail
     * @return Sendmail
     */
    public function sendmail(): Sendmail
    {
        return new Sendmail($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Returns a list of all gotify endpoints
     *
     * Path `/cluster/notifications/endpoints/gotify`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/gotify
     * @return Gotify
     */
    public function gotify(): Gotify
    {
        return new Gotify($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Returns a list of all smtp endpoints
     *
     * Path `/cluster/notifications/endpoints/smtp`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/smtp
     * @return Smtp
     */
    public function smtp(): Smtp
    {
        return new Smtp($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Returns a list of all webhook endpoints
     *
     * Path `/cluster/notifications/endpoints/webhook`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints/webhook
     * @return Webhook
     */
    public function webhook(): Webhook
    {
        return new Webhook($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Index for all available endpoint types.
     *
     * HTTP GET `/cluster/notifications/endpoints`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/notifications/endpoints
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

}
