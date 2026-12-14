<?php

namespace Proxmox\Api\Cluster\Sdn\VNets\VNet;

use Proxmox\Helper\PVEPathClassBase;
use Proxmox\PVE;
use Proxmox\API;
use Proxmox\Api\Cluster\Sdn\VNets\VNet\Firewall\Rules;
use Proxmox\Api\Cluster\Sdn\VNets\VNet\Firewall\Options;

/**
 * Class Firewall
 * @package Proxmox\Api\Cluster\Sdn\VNets\VNet
 */
class Firewall extends PVEPathClassBase
{
    /**
     * @param PVE|API $pve
     * @param string $parentAdditional
     */
    public function __construct(PVE|API $pve, string $parentAdditional)
    {
        parent::__construct($pve, $parentAdditional . 'firewall/');
    }

    /**
     * List rules.
     *
     * Path `/cluster/sdn/vnets/{vnet}/firewall/rules`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets/{vnet}/firewall/rules
     * @return Rules
     */
    public function rules(): Rules
    {
        return new Rules($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Get vnet firewall options.
     *
     * Path `/cluster/sdn/vnets/{vnet}/firewall/options`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets/{vnet}/firewall/options
     * @return Options
     */
    public function options(): Options
    {
        return new Options($this->getPve(), $this->getPathAdditional());
    }

    /**
     * Directory index.
     *
     * HTTP GET `/cluster/sdn/vnets/{vnet}/firewall`
     *
     * @link https://pve.proxmox.com/pve-docs/api-viewer/#/cluster/sdn/vnets/{vnet}/firewall
     * Permissions:
     * The API definition does not declare a permission check.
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
