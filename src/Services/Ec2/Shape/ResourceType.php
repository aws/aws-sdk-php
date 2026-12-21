<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class ResourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ResourceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function capacity_reservation(): self
    {
        return self::$known['capacity-reservation'] ??= new self('capacity-reservation');
    }

    public static function client_vpn_endpoint(): self
    {
        return self::$known['client-vpn-endpoint'] ??= new self('client-vpn-endpoint');
    }

    public static function customer_gateway(): self
    {
        return self::$known['customer-gateway'] ??= new self('customer-gateway');
    }

    public static function carrier_gateway(): self
    {
        return self::$known['carrier-gateway'] ??= new self('carrier-gateway');
    }

    public static function coip_pool(): self
    {
        return self::$known['coip-pool'] ??= new self('coip-pool');
    }

    public static function declarative_policies_report(): self
    {
        return self::$known['declarative-policies-report'] ??= new self('declarative-policies-report');
    }

    public static function dedicated_host(): self
    {
        return self::$known['dedicated-host'] ??= new self('dedicated-host');
    }

    public static function dhcp_options(): self
    {
        return self::$known['dhcp-options'] ??= new self('dhcp-options');
    }

    public static function egress_only_internet_gateway(): self
    {
        return self::$known['egress-only-internet-gateway'] ??= new self('egress-only-internet-gateway');
    }

    public static function elastic_ip(): self
    {
        return self::$known['elastic-ip'] ??= new self('elastic-ip');
    }

    public static function elastic_gpu(): self
    {
        return self::$known['elastic-gpu'] ??= new self('elastic-gpu');
    }

    public static function export_image_task(): self
    {
        return self::$known['export-image-task'] ??= new self('export-image-task');
    }

    public static function export_instance_task(): self
    {
        return self::$known['export-instance-task'] ??= new self('export-instance-task');
    }

    public static function fca_policy(): self
    {
        return self::$known['fca-policy'] ??= new self('fca-policy');
    }

    public static function fleet(): self
    {
        return self::$known['fleet'] ??= new self('fleet');
    }

    public static function fpga_image(): self
    {
        return self::$known['fpga-image'] ??= new self('fpga-image');
    }

    public static function host_reservation(): self
    {
        return self::$known['host-reservation'] ??= new self('host-reservation');
    }

    public static function image(): self
    {
        return self::$known['image'] ??= new self('image');
    }

    public static function image_usage_report(): self
    {
        return self::$known['image-usage-report'] ??= new self('image-usage-report');
    }

    public static function import_image_task(): self
    {
        return self::$known['import-image-task'] ??= new self('import-image-task');
    }

    public static function import_snapshot_task(): self
    {
        return self::$known['import-snapshot-task'] ??= new self('import-snapshot-task');
    }

    public static function instance(): self
    {
        return self::$known['instance'] ??= new self('instance');
    }

    public static function instance_event_window(): self
    {
        return self::$known['instance-event-window'] ??= new self('instance-event-window');
    }

    public static function internet_gateway(): self
    {
        return self::$known['internet-gateway'] ??= new self('internet-gateway');
    }

    public static function ipam(): self
    {
        return self::$known['ipam'] ??= new self('ipam');
    }

    public static function ipam_pool(): self
    {
        return self::$known['ipam-pool'] ??= new self('ipam-pool');
    }

    public static function ipam_scope(): self
    {
        return self::$known['ipam-scope'] ??= new self('ipam-scope');
    }

    public static function ipv4pool_ec2(): self
    {
        return self::$known['ipv4pool-ec2'] ??= new self('ipv4pool-ec2');
    }

    public static function ipv6pool_ec2(): self
    {
        return self::$known['ipv6pool-ec2'] ??= new self('ipv6pool-ec2');
    }

    public static function key_pair(): self
    {
        return self::$known['key-pair'] ??= new self('key-pair');
    }

    public static function launch_template(): self
    {
        return self::$known['launch-template'] ??= new self('launch-template');
    }

    public static function local_gateway(): self
    {
        return self::$known['local-gateway'] ??= new self('local-gateway');
    }

    public static function local_gateway_route_table(): self
    {
        return self::$known['local-gateway-route-table'] ??= new self('local-gateway-route-table');
    }

    public static function local_gateway_virtual_interface(): self
    {
        return self::$known['local-gateway-virtual-interface'] ??= new self('local-gateway-virtual-interface');
    }

    public static function local_gateway_virtual_interface_group(): self
    {
        return self::$known['local-gateway-virtual-interface-group'] ??= new self('local-gateway-virtual-interface-group');
    }

    public static function local_gateway_route_table_vpc_association(): self
    {
        return self::$known['local-gateway-route-table-vpc-association'] ??= new self('local-gateway-route-table-vpc-association');
    }

    public static function local_gateway_route_table_virtual_interface_group_association(): self
    {
        return self::$known['local-gateway-route-table-virtual-interface-group-association'] ??= new self('local-gateway-route-table-virtual-interface-group-association');
    }

    public static function natgateway(): self
    {
        return self::$known['natgateway'] ??= new self('natgateway');
    }

    public static function network_acl(): self
    {
        return self::$known['network-acl'] ??= new self('network-acl');
    }

    public static function network_interface(): self
    {
        return self::$known['network-interface'] ??= new self('network-interface');
    }

    public static function network_insights_analysis(): self
    {
        return self::$known['network-insights-analysis'] ??= new self('network-insights-analysis');
    }

    public static function network_insights_path(): self
    {
        return self::$known['network-insights-path'] ??= new self('network-insights-path');
    }

    public static function network_insights_access_scope(): self
    {
        return self::$known['network-insights-access-scope'] ??= new self('network-insights-access-scope');
    }

    public static function network_insights_access_scope_analysis(): self
    {
        return self::$known['network-insights-access-scope-analysis'] ??= new self('network-insights-access-scope-analysis');
    }

    public static function outpost_lag(): self
    {
        return self::$known['outpost-lag'] ??= new self('outpost-lag');
    }

    public static function placement_group(): self
    {
        return self::$known['placement-group'] ??= new self('placement-group');
    }

    public static function prefix_list(): self
    {
        return self::$known['prefix-list'] ??= new self('prefix-list');
    }

    public static function replace_root_volume_task(): self
    {
        return self::$known['replace-root-volume-task'] ??= new self('replace-root-volume-task');
    }

    public static function reserved_instances(): self
    {
        return self::$known['reserved-instances'] ??= new self('reserved-instances');
    }

    public static function route_table(): self
    {
        return self::$known['route-table'] ??= new self('route-table');
    }

    public static function security_group(): self
    {
        return self::$known['security-group'] ??= new self('security-group');
    }

    public static function security_group_rule(): self
    {
        return self::$known['security-group-rule'] ??= new self('security-group-rule');
    }

    public static function service_link_virtual_interface(): self
    {
        return self::$known['service-link-virtual-interface'] ??= new self('service-link-virtual-interface');
    }

    public static function snapshot(): self
    {
        return self::$known['snapshot'] ??= new self('snapshot');
    }

    public static function spot_fleet_request(): self
    {
        return self::$known['spot-fleet-request'] ??= new self('spot-fleet-request');
    }

    public static function spot_instances_request(): self
    {
        return self::$known['spot-instances-request'] ??= new self('spot-instances-request');
    }

    public static function subnet(): self
    {
        return self::$known['subnet'] ??= new self('subnet');
    }

    public static function subnet_cidr_reservation(): self
    {
        return self::$known['subnet-cidr-reservation'] ??= new self('subnet-cidr-reservation');
    }

    public static function traffic_mirror_filter(): self
    {
        return self::$known['traffic-mirror-filter'] ??= new self('traffic-mirror-filter');
    }

    public static function traffic_mirror_session(): self
    {
        return self::$known['traffic-mirror-session'] ??= new self('traffic-mirror-session');
    }

    public static function traffic_mirror_target(): self
    {
        return self::$known['traffic-mirror-target'] ??= new self('traffic-mirror-target');
    }

    public static function transit_gateway(): self
    {
        return self::$known['transit-gateway'] ??= new self('transit-gateway');
    }

    public static function transit_gateway_attachment(): self
    {
        return self::$known['transit-gateway-attachment'] ??= new self('transit-gateway-attachment');
    }

    public static function transit_gateway_connect_peer(): self
    {
        return self::$known['transit-gateway-connect-peer'] ??= new self('transit-gateway-connect-peer');
    }

    public static function transit_gateway_multicast_domain(): self
    {
        return self::$known['transit-gateway-multicast-domain'] ??= new self('transit-gateway-multicast-domain');
    }

    public static function transit_gateway_policy_table(): self
    {
        return self::$known['transit-gateway-policy-table'] ??= new self('transit-gateway-policy-table');
    }

    public static function transit_gateway_metering_policy(): self
    {
        return self::$known['transit-gateway-metering-policy'] ??= new self('transit-gateway-metering-policy');
    }

    public static function transit_gateway_route_table(): self
    {
        return self::$known['transit-gateway-route-table'] ??= new self('transit-gateway-route-table');
    }

    public static function transit_gateway_route_table_announcement(): self
    {
        return self::$known['transit-gateway-route-table-announcement'] ??= new self('transit-gateway-route-table-announcement');
    }

    public static function volume(): self
    {
        return self::$known['volume'] ??= new self('volume');
    }

    public static function vpc(): self
    {
        return self::$known['vpc'] ??= new self('vpc');
    }

    public static function vpc_endpoint(): self
    {
        return self::$known['vpc-endpoint'] ??= new self('vpc-endpoint');
    }

    public static function vpc_endpoint_connection(): self
    {
        return self::$known['vpc-endpoint-connection'] ??= new self('vpc-endpoint-connection');
    }

    public static function vpc_endpoint_service(): self
    {
        return self::$known['vpc-endpoint-service'] ??= new self('vpc-endpoint-service');
    }

    public static function vpc_endpoint_service_permission(): self
    {
        return self::$known['vpc-endpoint-service-permission'] ??= new self('vpc-endpoint-service-permission');
    }

    public static function vpc_peering_connection(): self
    {
        return self::$known['vpc-peering-connection'] ??= new self('vpc-peering-connection');
    }

    public static function vpn_connection(): self
    {
        return self::$known['vpn-connection'] ??= new self('vpn-connection');
    }

    public static function vpn_gateway(): self
    {
        return self::$known['vpn-gateway'] ??= new self('vpn-gateway');
    }

    public static function vpc_flow_log(): self
    {
        return self::$known['vpc-flow-log'] ??= new self('vpc-flow-log');
    }

    public static function capacity_reservation_fleet(): self
    {
        return self::$known['capacity-reservation-fleet'] ??= new self('capacity-reservation-fleet');
    }

    public static function traffic_mirror_filter_rule(): self
    {
        return self::$known['traffic-mirror-filter-rule'] ??= new self('traffic-mirror-filter-rule');
    }

    public static function vpc_endpoint_connection_device_type(): self
    {
        return self::$known['vpc-endpoint-connection-device-type'] ??= new self('vpc-endpoint-connection-device-type');
    }

    public static function verified_access_instance(): self
    {
        return self::$known['verified-access-instance'] ??= new self('verified-access-instance');
    }

    public static function verified_access_group(): self
    {
        return self::$known['verified-access-group'] ??= new self('verified-access-group');
    }

    public static function verified_access_endpoint(): self
    {
        return self::$known['verified-access-endpoint'] ??= new self('verified-access-endpoint');
    }

    public static function verified_access_policy(): self
    {
        return self::$known['verified-access-policy'] ??= new self('verified-access-policy');
    }

    public static function verified_access_trust_provider(): self
    {
        return self::$known['verified-access-trust-provider'] ??= new self('verified-access-trust-provider');
    }

    public static function vpn_connection_device_type(): self
    {
        return self::$known['vpn-connection-device-type'] ??= new self('vpn-connection-device-type');
    }

    public static function vpc_block_public_access_exclusion(): self
    {
        return self::$known['vpc-block-public-access-exclusion'] ??= new self('vpc-block-public-access-exclusion');
    }

    public static function vpc_encryption_control(): self
    {
        return self::$known['vpc-encryption-control'] ??= new self('vpc-encryption-control');
    }

    public static function route_server(): self
    {
        return self::$known['route-server'] ??= new self('route-server');
    }

    public static function route_server_endpoint(): self
    {
        return self::$known['route-server-endpoint'] ??= new self('route-server-endpoint');
    }

    public static function route_server_peer(): self
    {
        return self::$known['route-server-peer'] ??= new self('route-server-peer');
    }

    public static function ipam_resource_discovery(): self
    {
        return self::$known['ipam-resource-discovery'] ??= new self('ipam-resource-discovery');
    }

    public static function ipam_resource_discovery_association(): self
    {
        return self::$known['ipam-resource-discovery-association'] ??= new self('ipam-resource-discovery-association');
    }

    public static function instance_connect_endpoint(): self
    {
        return self::$known['instance-connect-endpoint'] ??= new self('instance-connect-endpoint');
    }

    public static function verified_access_endpoint_target(): self
    {
        return self::$known['verified-access-endpoint-target'] ??= new self('verified-access-endpoint-target');
    }

    public static function ipam_external_resource_verification_token(): self
    {
        return self::$known['ipam-external-resource-verification-token'] ??= new self('ipam-external-resource-verification-token');
    }

    public static function capacity_block(): self
    {
        return self::$known['capacity-block'] ??= new self('capacity-block');
    }

    public static function mac_modification_task(): self
    {
        return self::$known['mac-modification-task'] ??= new self('mac-modification-task');
    }

    public static function ipam_prefix_list_resolver(): self
    {
        return self::$known['ipam-prefix-list-resolver'] ??= new self('ipam-prefix-list-resolver');
    }

    public static function ipam_policy(): self
    {
        return self::$known['ipam-policy'] ??= new self('ipam-policy');
    }

    public static function ipam_prefix_list_resolver_target(): self
    {
        return self::$known['ipam-prefix-list-resolver-target'] ??= new self('ipam-prefix-list-resolver-target');
    }

    public static function ipam_internet_registry_association(): self
    {
        return self::$known['ipam-internet-registry-association'] ??= new self('ipam-internet-registry-association');
    }

    public static function secondary_interface(): self
    {
        return self::$known['secondary-interface'] ??= new self('secondary-interface');
    }

    public static function secondary_network(): self
    {
        return self::$known['secondary-network'] ??= new self('secondary-network');
    }

    public static function secondary_subnet(): self
    {
        return self::$known['secondary-subnet'] ??= new self('secondary-subnet');
    }

    public static function capacity_manager_data_export(): self
    {
        return self::$known['capacity-manager-data-export'] ??= new self('capacity-manager-data-export');
    }

    public static function vpn_concentrator(): self
    {
        return self::$known['vpn-concentrator'] ??= new self('vpn-concentrator');
    }

    public static function ipam_pool_allocation(): self
    {
        return self::$known['ipam-pool-allocation'] ??= new self('ipam-pool-allocation');
    }

    public static function capacity_reservation_cancellation_quote(): self
    {
        return self::$known['capacity-reservation-cancellation-quote'] ??= new self('capacity-reservation-cancellation-quote');
    }

    public static function application_status_check(): self
    {
        return self::$known['application-status-check'] ??= new self('application-status-check');
    }

    public static function capacity_reservation_modification_quote(): self
    {
        return self::$known['capacity-reservation-modification-quote'] ??= new self('capacity-reservation-modification-quote');
    }

    public static function secondary_network_acl(): self
    {
        return self::$known['secondary-network-acl'] ??= new self('secondary-network-acl');
    }

    public static function secondary_network_acl_association(): self
    {
        return self::$known['secondary-network-acl-association'] ??= new self('secondary-network-acl-association');
    }

    public static function metric_category(): self
    {
        return self::$known['metric-category'] ??= new self('metric-category');
    }

    public static function virtual_edge_network_gateway(): self
    {
        return self::$known['virtual-edge-network-gateway'] ??= new self('virtual-edge-network-gateway');
    }

    public static function virtual_edge_network_gateway_route_table(): self
    {
        return self::$known['virtual-edge-network-gateway-route-table'] ??= new self('virtual-edge-network-gateway-route-table');
    }

    public static function virtual_edge_network_gateway_route_table_association(): self
    {
        return self::$known['virtual-edge-network-gateway-route-table-association'] ??= new self('virtual-edge-network-gateway-route-table-association');
    }

    public static function virtual_edge_network_route_server_peer(): self
    {
        return self::$known['virtual-edge-network-route-server-peer'] ??= new self('virtual-edge-network-route-server-peer');
    }

    /**
     * Create an instance from a string value.
     *
     * Known values are cached as singletons.
     * Unknown values create a fresh instance
     * for forward-compatibility with newer service versions.
     *
     * @param string $value
     * @return self
     */
    public static function fromValue(string $value): self
    {
        return match ($value) {
            'capacity-reservation' => self::$known['capacity-reservation'] ??= new self('capacity-reservation'),
            'client-vpn-endpoint' => self::$known['client-vpn-endpoint'] ??= new self('client-vpn-endpoint'),
            'customer-gateway' => self::$known['customer-gateway'] ??= new self('customer-gateway'),
            'carrier-gateway' => self::$known['carrier-gateway'] ??= new self('carrier-gateway'),
            'coip-pool' => self::$known['coip-pool'] ??= new self('coip-pool'),
            'declarative-policies-report' => self::$known['declarative-policies-report'] ??= new self('declarative-policies-report'),
            'dedicated-host' => self::$known['dedicated-host'] ??= new self('dedicated-host'),
            'dhcp-options' => self::$known['dhcp-options'] ??= new self('dhcp-options'),
            'egress-only-internet-gateway' => self::$known['egress-only-internet-gateway'] ??= new self('egress-only-internet-gateway'),
            'elastic-ip' => self::$known['elastic-ip'] ??= new self('elastic-ip'),
            'elastic-gpu' => self::$known['elastic-gpu'] ??= new self('elastic-gpu'),
            'export-image-task' => self::$known['export-image-task'] ??= new self('export-image-task'),
            'export-instance-task' => self::$known['export-instance-task'] ??= new self('export-instance-task'),
            'fca-policy' => self::$known['fca-policy'] ??= new self('fca-policy'),
            'fleet' => self::$known['fleet'] ??= new self('fleet'),
            'fpga-image' => self::$known['fpga-image'] ??= new self('fpga-image'),
            'host-reservation' => self::$known['host-reservation'] ??= new self('host-reservation'),
            'image' => self::$known['image'] ??= new self('image'),
            'image-usage-report' => self::$known['image-usage-report'] ??= new self('image-usage-report'),
            'import-image-task' => self::$known['import-image-task'] ??= new self('import-image-task'),
            'import-snapshot-task' => self::$known['import-snapshot-task'] ??= new self('import-snapshot-task'),
            'instance' => self::$known['instance'] ??= new self('instance'),
            'instance-event-window' => self::$known['instance-event-window'] ??= new self('instance-event-window'),
            'internet-gateway' => self::$known['internet-gateway'] ??= new self('internet-gateway'),
            'ipam' => self::$known['ipam'] ??= new self('ipam'),
            'ipam-pool' => self::$known['ipam-pool'] ??= new self('ipam-pool'),
            'ipam-scope' => self::$known['ipam-scope'] ??= new self('ipam-scope'),
            'ipv4pool-ec2' => self::$known['ipv4pool-ec2'] ??= new self('ipv4pool-ec2'),
            'ipv6pool-ec2' => self::$known['ipv6pool-ec2'] ??= new self('ipv6pool-ec2'),
            'key-pair' => self::$known['key-pair'] ??= new self('key-pair'),
            'launch-template' => self::$known['launch-template'] ??= new self('launch-template'),
            'local-gateway' => self::$known['local-gateway'] ??= new self('local-gateway'),
            'local-gateway-route-table' => self::$known['local-gateway-route-table'] ??= new self('local-gateway-route-table'),
            'local-gateway-virtual-interface' => self::$known['local-gateway-virtual-interface'] ??= new self('local-gateway-virtual-interface'),
            'local-gateway-virtual-interface-group' => self::$known['local-gateway-virtual-interface-group'] ??= new self('local-gateway-virtual-interface-group'),
            'local-gateway-route-table-vpc-association' => self::$known['local-gateway-route-table-vpc-association'] ??= new self('local-gateway-route-table-vpc-association'),
            'local-gateway-route-table-virtual-interface-group-association' => self::$known['local-gateway-route-table-virtual-interface-group-association'] ??= new self('local-gateway-route-table-virtual-interface-group-association'),
            'natgateway' => self::$known['natgateway'] ??= new self('natgateway'),
            'network-acl' => self::$known['network-acl'] ??= new self('network-acl'),
            'network-interface' => self::$known['network-interface'] ??= new self('network-interface'),
            'network-insights-analysis' => self::$known['network-insights-analysis'] ??= new self('network-insights-analysis'),
            'network-insights-path' => self::$known['network-insights-path'] ??= new self('network-insights-path'),
            'network-insights-access-scope' => self::$known['network-insights-access-scope'] ??= new self('network-insights-access-scope'),
            'network-insights-access-scope-analysis' => self::$known['network-insights-access-scope-analysis'] ??= new self('network-insights-access-scope-analysis'),
            'outpost-lag' => self::$known['outpost-lag'] ??= new self('outpost-lag'),
            'placement-group' => self::$known['placement-group'] ??= new self('placement-group'),
            'prefix-list' => self::$known['prefix-list'] ??= new self('prefix-list'),
            'replace-root-volume-task' => self::$known['replace-root-volume-task'] ??= new self('replace-root-volume-task'),
            'reserved-instances' => self::$known['reserved-instances'] ??= new self('reserved-instances'),
            'route-table' => self::$known['route-table'] ??= new self('route-table'),
            'security-group' => self::$known['security-group'] ??= new self('security-group'),
            'security-group-rule' => self::$known['security-group-rule'] ??= new self('security-group-rule'),
            'service-link-virtual-interface' => self::$known['service-link-virtual-interface'] ??= new self('service-link-virtual-interface'),
            'snapshot' => self::$known['snapshot'] ??= new self('snapshot'),
            'spot-fleet-request' => self::$known['spot-fleet-request'] ??= new self('spot-fleet-request'),
            'spot-instances-request' => self::$known['spot-instances-request'] ??= new self('spot-instances-request'),
            'subnet' => self::$known['subnet'] ??= new self('subnet'),
            'subnet-cidr-reservation' => self::$known['subnet-cidr-reservation'] ??= new self('subnet-cidr-reservation'),
            'traffic-mirror-filter' => self::$known['traffic-mirror-filter'] ??= new self('traffic-mirror-filter'),
            'traffic-mirror-session' => self::$known['traffic-mirror-session'] ??= new self('traffic-mirror-session'),
            'traffic-mirror-target' => self::$known['traffic-mirror-target'] ??= new self('traffic-mirror-target'),
            'transit-gateway' => self::$known['transit-gateway'] ??= new self('transit-gateway'),
            'transit-gateway-attachment' => self::$known['transit-gateway-attachment'] ??= new self('transit-gateway-attachment'),
            'transit-gateway-connect-peer' => self::$known['transit-gateway-connect-peer'] ??= new self('transit-gateway-connect-peer'),
            'transit-gateway-multicast-domain' => self::$known['transit-gateway-multicast-domain'] ??= new self('transit-gateway-multicast-domain'),
            'transit-gateway-policy-table' => self::$known['transit-gateway-policy-table'] ??= new self('transit-gateway-policy-table'),
            'transit-gateway-metering-policy' => self::$known['transit-gateway-metering-policy'] ??= new self('transit-gateway-metering-policy'),
            'transit-gateway-route-table' => self::$known['transit-gateway-route-table'] ??= new self('transit-gateway-route-table'),
            'transit-gateway-route-table-announcement' => self::$known['transit-gateway-route-table-announcement'] ??= new self('transit-gateway-route-table-announcement'),
            'volume' => self::$known['volume'] ??= new self('volume'),
            'vpc' => self::$known['vpc'] ??= new self('vpc'),
            'vpc-endpoint' => self::$known['vpc-endpoint'] ??= new self('vpc-endpoint'),
            'vpc-endpoint-connection' => self::$known['vpc-endpoint-connection'] ??= new self('vpc-endpoint-connection'),
            'vpc-endpoint-service' => self::$known['vpc-endpoint-service'] ??= new self('vpc-endpoint-service'),
            'vpc-endpoint-service-permission' => self::$known['vpc-endpoint-service-permission'] ??= new self('vpc-endpoint-service-permission'),
            'vpc-peering-connection' => self::$known['vpc-peering-connection'] ??= new self('vpc-peering-connection'),
            'vpn-connection' => self::$known['vpn-connection'] ??= new self('vpn-connection'),
            'vpn-gateway' => self::$known['vpn-gateway'] ??= new self('vpn-gateway'),
            'vpc-flow-log' => self::$known['vpc-flow-log'] ??= new self('vpc-flow-log'),
            'capacity-reservation-fleet' => self::$known['capacity-reservation-fleet'] ??= new self('capacity-reservation-fleet'),
            'traffic-mirror-filter-rule' => self::$known['traffic-mirror-filter-rule'] ??= new self('traffic-mirror-filter-rule'),
            'vpc-endpoint-connection-device-type' => self::$known['vpc-endpoint-connection-device-type'] ??= new self('vpc-endpoint-connection-device-type'),
            'verified-access-instance' => self::$known['verified-access-instance'] ??= new self('verified-access-instance'),
            'verified-access-group' => self::$known['verified-access-group'] ??= new self('verified-access-group'),
            'verified-access-endpoint' => self::$known['verified-access-endpoint'] ??= new self('verified-access-endpoint'),
            'verified-access-policy' => self::$known['verified-access-policy'] ??= new self('verified-access-policy'),
            'verified-access-trust-provider' => self::$known['verified-access-trust-provider'] ??= new self('verified-access-trust-provider'),
            'vpn-connection-device-type' => self::$known['vpn-connection-device-type'] ??= new self('vpn-connection-device-type'),
            'vpc-block-public-access-exclusion' => self::$known['vpc-block-public-access-exclusion'] ??= new self('vpc-block-public-access-exclusion'),
            'vpc-encryption-control' => self::$known['vpc-encryption-control'] ??= new self('vpc-encryption-control'),
            'route-server' => self::$known['route-server'] ??= new self('route-server'),
            'route-server-endpoint' => self::$known['route-server-endpoint'] ??= new self('route-server-endpoint'),
            'route-server-peer' => self::$known['route-server-peer'] ??= new self('route-server-peer'),
            'ipam-resource-discovery' => self::$known['ipam-resource-discovery'] ??= new self('ipam-resource-discovery'),
            'ipam-resource-discovery-association' => self::$known['ipam-resource-discovery-association'] ??= new self('ipam-resource-discovery-association'),
            'instance-connect-endpoint' => self::$known['instance-connect-endpoint'] ??= new self('instance-connect-endpoint'),
            'verified-access-endpoint-target' => self::$known['verified-access-endpoint-target'] ??= new self('verified-access-endpoint-target'),
            'ipam-external-resource-verification-token' => self::$known['ipam-external-resource-verification-token'] ??= new self('ipam-external-resource-verification-token'),
            'capacity-block' => self::$known['capacity-block'] ??= new self('capacity-block'),
            'mac-modification-task' => self::$known['mac-modification-task'] ??= new self('mac-modification-task'),
            'ipam-prefix-list-resolver' => self::$known['ipam-prefix-list-resolver'] ??= new self('ipam-prefix-list-resolver'),
            'ipam-policy' => self::$known['ipam-policy'] ??= new self('ipam-policy'),
            'ipam-prefix-list-resolver-target' => self::$known['ipam-prefix-list-resolver-target'] ??= new self('ipam-prefix-list-resolver-target'),
            'ipam-internet-registry-association' => self::$known['ipam-internet-registry-association'] ??= new self('ipam-internet-registry-association'),
            'secondary-interface' => self::$known['secondary-interface'] ??= new self('secondary-interface'),
            'secondary-network' => self::$known['secondary-network'] ??= new self('secondary-network'),
            'secondary-subnet' => self::$known['secondary-subnet'] ??= new self('secondary-subnet'),
            'capacity-manager-data-export' => self::$known['capacity-manager-data-export'] ??= new self('capacity-manager-data-export'),
            'vpn-concentrator' => self::$known['vpn-concentrator'] ??= new self('vpn-concentrator'),
            'ipam-pool-allocation' => self::$known['ipam-pool-allocation'] ??= new self('ipam-pool-allocation'),
            'capacity-reservation-cancellation-quote' => self::$known['capacity-reservation-cancellation-quote'] ??= new self('capacity-reservation-cancellation-quote'),
            'application-status-check' => self::$known['application-status-check'] ??= new self('application-status-check'),
            'capacity-reservation-modification-quote' => self::$known['capacity-reservation-modification-quote'] ??= new self('capacity-reservation-modification-quote'),
            'secondary-network-acl' => self::$known['secondary-network-acl'] ??= new self('secondary-network-acl'),
            'secondary-network-acl-association' => self::$known['secondary-network-acl-association'] ??= new self('secondary-network-acl-association'),
            'metric-category' => self::$known['metric-category'] ??= new self('metric-category'),
            'virtual-edge-network-gateway' => self::$known['virtual-edge-network-gateway'] ??= new self('virtual-edge-network-gateway'),
            'virtual-edge-network-gateway-route-table' => self::$known['virtual-edge-network-gateway-route-table'] ??= new self('virtual-edge-network-gateway-route-table'),
            'virtual-edge-network-gateway-route-table-association' => self::$known['virtual-edge-network-gateway-route-table-association'] ??= new self('virtual-edge-network-gateway-route-table-association'),
            'virtual-edge-network-route-server-peer' => self::$known['virtual-edge-network-route-server-peer'] ??= new self('virtual-edge-network-route-server-peer'),
            default => new self($value),
        };
    }

    /**
     * Returns all known enum values.
     *
     * @return list<self>
     */
    public static function cases(): array
    {
        return [self::capacity_reservation(), self::client_vpn_endpoint(), self::customer_gateway(), self::carrier_gateway(), self::coip_pool(), self::declarative_policies_report(), self::dedicated_host(), self::dhcp_options(), self::egress_only_internet_gateway(), self::elastic_ip(), self::elastic_gpu(), self::export_image_task(), self::export_instance_task(), self::fca_policy(), self::fleet(), self::fpga_image(), self::host_reservation(), self::image(), self::image_usage_report(), self::import_image_task(), self::import_snapshot_task(), self::instance(), self::instance_event_window(), self::internet_gateway(), self::ipam(), self::ipam_pool(), self::ipam_scope(), self::ipv4pool_ec2(), self::ipv6pool_ec2(), self::key_pair(), self::launch_template(), self::local_gateway(), self::local_gateway_route_table(), self::local_gateway_virtual_interface(), self::local_gateway_virtual_interface_group(), self::local_gateway_route_table_vpc_association(), self::local_gateway_route_table_virtual_interface_group_association(), self::natgateway(), self::network_acl(), self::network_interface(), self::network_insights_analysis(), self::network_insights_path(), self::network_insights_access_scope(), self::network_insights_access_scope_analysis(), self::outpost_lag(), self::placement_group(), self::prefix_list(), self::replace_root_volume_task(), self::reserved_instances(), self::route_table(), self::security_group(), self::security_group_rule(), self::service_link_virtual_interface(), self::snapshot(), self::spot_fleet_request(), self::spot_instances_request(), self::subnet(), self::subnet_cidr_reservation(), self::traffic_mirror_filter(), self::traffic_mirror_session(), self::traffic_mirror_target(), self::transit_gateway(), self::transit_gateway_attachment(), self::transit_gateway_connect_peer(), self::transit_gateway_multicast_domain(), self::transit_gateway_policy_table(), self::transit_gateway_metering_policy(), self::transit_gateway_route_table(), self::transit_gateway_route_table_announcement(), self::volume(), self::vpc(), self::vpc_endpoint(), self::vpc_endpoint_connection(), self::vpc_endpoint_service(), self::vpc_endpoint_service_permission(), self::vpc_peering_connection(), self::vpn_connection(), self::vpn_gateway(), self::vpc_flow_log(), self::capacity_reservation_fleet(), self::traffic_mirror_filter_rule(), self::vpc_endpoint_connection_device_type(), self::verified_access_instance(), self::verified_access_group(), self::verified_access_endpoint(), self::verified_access_policy(), self::verified_access_trust_provider(), self::vpn_connection_device_type(), self::vpc_block_public_access_exclusion(), self::vpc_encryption_control(), self::route_server(), self::route_server_endpoint(), self::route_server_peer(), self::ipam_resource_discovery(), self::ipam_resource_discovery_association(), self::instance_connect_endpoint(), self::verified_access_endpoint_target(), self::ipam_external_resource_verification_token(), self::capacity_block(), self::mac_modification_task(), self::ipam_prefix_list_resolver(), self::ipam_policy(), self::ipam_prefix_list_resolver_target(), self::ipam_internet_registry_association(), self::secondary_interface(), self::secondary_network(), self::secondary_subnet(), self::capacity_manager_data_export(), self::vpn_concentrator(), self::ipam_pool_allocation(), self::capacity_reservation_cancellation_quote(), self::application_status_check(), self::capacity_reservation_modification_quote(), self::secondary_network_acl(), self::secondary_network_acl_association(), self::metric_category(), self::virtual_edge_network_gateway(), self::virtual_edge_network_gateway_route_table(), self::virtual_edge_network_gateway_route_table_association(), self::virtual_edge_network_route_server_peer()];
    }

    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::resourceType();
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeString(self::schema(), $this->value, $idx);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
