<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2;

use Aws\Core\Client\AbstractAwsClient;
use Aws\Core\Client\AbstractAwsClientConfig;
use Aws\Services\Ec2\Input\AcceptAddressTransferRequest;
use Aws\Services\Ec2\Input\AcceptCapacityReservationBillingOwnershipRequest;
use Aws\Services\Ec2\Input\AcceptReservedInstancesExchangeQuoteRequest;
use Aws\Services\Ec2\Input\AcceptTransitGatewayClientVpnAttachmentRequest;
use Aws\Services\Ec2\Input\AcceptTransitGatewayMulticastDomainAssociationsRequest;
use Aws\Services\Ec2\Input\AcceptTransitGatewayPeeringAttachmentRequest;
use Aws\Services\Ec2\Input\AcceptTransitGatewayVpcAttachmentRequest;
use Aws\Services\Ec2\Input\AcceptVpcEndpointConnectionsRequest;
use Aws\Services\Ec2\Input\AcceptVpcPeeringConnectionRequest;
use Aws\Services\Ec2\Input\AdvertiseByoipCidrRequest;
use Aws\Services\Ec2\Input\AllocateAddressRequest;
use Aws\Services\Ec2\Input\AllocateHostsRequest;
use Aws\Services\Ec2\Input\AllocateIpamPoolCidrRequest;
use Aws\Services\Ec2\Input\ApplySecurityGroupsToClientVpnTargetNetworkRequest;
use Aws\Services\Ec2\Input\AssignIpv6AddressesRequest;
use Aws\Services\Ec2\Input\AssignPrivateIpAddressesRequest;
use Aws\Services\Ec2\Input\AssignPrivateNatGatewayAddressRequest;
use Aws\Services\Ec2\Input\AssociateAddressRequest;
use Aws\Services\Ec2\Input\AssociateApplicationStatusCheckRequest;
use Aws\Services\Ec2\Input\AssociateCapacityReservationBillingOwnerRequest;
use Aws\Services\Ec2\Input\AssociateClientVpnTargetNetworkRequest;
use Aws\Services\Ec2\Input\AssociateDhcpOptionsRequest;
use Aws\Services\Ec2\Input\AssociateEnclaveCertificateIamRoleRequest;
use Aws\Services\Ec2\Input\AssociateIamInstanceProfileRequest;
use Aws\Services\Ec2\Input\AssociateInstanceEventWindowRequest;
use Aws\Services\Ec2\Input\AssociateIpamByoasnRequest;
use Aws\Services\Ec2\Input\AssociateIpamResourceDiscoveryRequest;
use Aws\Services\Ec2\Input\AssociateKmsKeyIdRequest;
use Aws\Services\Ec2\Input\AssociateNatGatewayAddressRequest;
use Aws\Services\Ec2\Input\AssociateNetworkingFlexCostAllocationPolicyRequest;
use Aws\Services\Ec2\Input\AssociateRouteServerRequest;
use Aws\Services\Ec2\Input\AssociateRouteTableRequest;
use Aws\Services\Ec2\Input\AssociateSecurityGroupVpcRequest;
use Aws\Services\Ec2\Input\AssociateSubnetCidrBlockRequest;
use Aws\Services\Ec2\Input\AssociateTransitGatewayMulticastDomainRequest;
use Aws\Services\Ec2\Input\AssociateTransitGatewayPolicyTableRequest;
use Aws\Services\Ec2\Input\AssociateTransitGatewayRouteTableRequest;
use Aws\Services\Ec2\Input\AssociateTrunkInterfaceRequest;
use Aws\Services\Ec2\Input\AssociateVpcCidrBlockRequest;
use Aws\Services\Ec2\Input\AttachClassicLinkVpcRequest;
use Aws\Services\Ec2\Input\AttachImageWatermarkRequest;
use Aws\Services\Ec2\Input\AttachInternetGatewayRequest;
use Aws\Services\Ec2\Input\AttachNetworkInterfaceRequest;
use Aws\Services\Ec2\Input\AttachVerifiedAccessTrustProviderRequest;
use Aws\Services\Ec2\Input\AttachVolumeRequest;
use Aws\Services\Ec2\Input\AttachVpnGatewayRequest;
use Aws\Services\Ec2\Input\AuthorizeClientVpnIngressRequest;
use Aws\Services\Ec2\Input\AuthorizeSecurityGroupEgressRequest;
use Aws\Services\Ec2\Input\AuthorizeSecurityGroupIngressRequest;
use Aws\Services\Ec2\Input\BatchModifyIpamRoutingPolicyRegistrationsRequest;
use Aws\Services\Ec2\Input\BundleInstanceRequest;
use Aws\Services\Ec2\Input\CancelBundleTaskRequest;
use Aws\Services\Ec2\Input\CancelCapacityReservationFleetsRequest;
use Aws\Services\Ec2\Input\CancelCapacityReservationRequest;
use Aws\Services\Ec2\Input\CancelConversionRequest;
use Aws\Services\Ec2\Input\CancelDeclarativePoliciesReportRequest;
use Aws\Services\Ec2\Input\CancelExportTaskRequest;
use Aws\Services\Ec2\Input\CancelImageLaunchPermissionRequest;
use Aws\Services\Ec2\Input\CancelImportTaskRequest;
use Aws\Services\Ec2\Input\CancelReservedInstancesListingRequest;
use Aws\Services\Ec2\Input\CancelSpotFleetRequestsRequest;
use Aws\Services\Ec2\Input\CancelSpotInstanceRequestsRequest;
use Aws\Services\Ec2\Input\ConfirmProductInstanceRequest;
use Aws\Services\Ec2\Input\CopyFpgaImageRequest;
use Aws\Services\Ec2\Input\CopyImageRequest;
use Aws\Services\Ec2\Input\CopySnapshotRequest;
use Aws\Services\Ec2\Input\CopyVolumesRequest;
use Aws\Services\Ec2\Input\CreateApplicationStatusCheckRequest;
use Aws\Services\Ec2\Input\CreateCapacityManagerDataExportRequest;
use Aws\Services\Ec2\Input\CreateCapacityReservationBySplittingRequest;
use Aws\Services\Ec2\Input\CreateCapacityReservationCancellationQuoteRequest;
use Aws\Services\Ec2\Input\CreateCapacityReservationDateChangeQuoteRequest;
use Aws\Services\Ec2\Input\CreateCapacityReservationFleetRequest;
use Aws\Services\Ec2\Input\CreateCapacityReservationRequest;
use Aws\Services\Ec2\Input\CreateCarrierGatewayRequest;
use Aws\Services\Ec2\Input\CreateClientVpnEndpointRequest;
use Aws\Services\Ec2\Input\CreateClientVpnRouteRequest;
use Aws\Services\Ec2\Input\CreateCoipCidrRequest;
use Aws\Services\Ec2\Input\CreateCoipPoolRequest;
use Aws\Services\Ec2\Input\CreateCustomerGatewayRequest;
use Aws\Services\Ec2\Input\CreateDefaultSubnetRequest;
use Aws\Services\Ec2\Input\CreateDefaultVpcRequest;
use Aws\Services\Ec2\Input\CreateDelegateMacVolumeOwnershipTaskRequest;
use Aws\Services\Ec2\Input\CreateDhcpOptionsRequest;
use Aws\Services\Ec2\Input\CreateEgressOnlyInternetGatewayRequest;
use Aws\Services\Ec2\Input\CreateFleetRequest;
use Aws\Services\Ec2\Input\CreateFlowLogsRequest;
use Aws\Services\Ec2\Input\CreateFpgaImageRequest;
use Aws\Services\Ec2\Input\CreateImageRequest;
use Aws\Services\Ec2\Input\CreateImageUsageReportRequest;
use Aws\Services\Ec2\Input\CreateInstanceConnectEndpointRequest;
use Aws\Services\Ec2\Input\CreateInstanceEventWindowRequest;
use Aws\Services\Ec2\Input\CreateInstanceExportTaskRequest;
use Aws\Services\Ec2\Input\CreateInternetGatewayRequest;
use Aws\Services\Ec2\Input\CreateInterruptibleCapacityReservationAllocationRequest;
use Aws\Services\Ec2\Input\CreateIpamExternalResourceVerificationTokenRequest;
use Aws\Services\Ec2\Input\CreateIpamInternetRegistryAssociationRequest;
use Aws\Services\Ec2\Input\CreateIpamPolicyRequest;
use Aws\Services\Ec2\Input\CreateIpamPoolRequest;
use Aws\Services\Ec2\Input\CreateIpamPrefixListResolverRequest;
use Aws\Services\Ec2\Input\CreateIpamPrefixListResolverTargetRequest;
use Aws\Services\Ec2\Input\CreateIpamRequest;
use Aws\Services\Ec2\Input\CreateIpamResourceDiscoveryRequest;
use Aws\Services\Ec2\Input\CreateIpamRoutingPolicyRegistrationRequest;
use Aws\Services\Ec2\Input\CreateIpamScopeRequest;
use Aws\Services\Ec2\Input\CreateKeyPairRequest;
use Aws\Services\Ec2\Input\CreateLaunchTemplateRequest;
use Aws\Services\Ec2\Input\CreateLaunchTemplateVersionRequest;
use Aws\Services\Ec2\Input\CreateLocalGatewayRouteRequest;
use Aws\Services\Ec2\Input\CreateLocalGatewayRouteTableRequest;
use Aws\Services\Ec2\Input\CreateLocalGatewayRouteTableVirtualInterfaceGroupAssociationRequest;
use Aws\Services\Ec2\Input\CreateLocalGatewayRouteTableVpcAssociationRequest;
use Aws\Services\Ec2\Input\CreateLocalGatewayVirtualInterfaceGroupRequest;
use Aws\Services\Ec2\Input\CreateLocalGatewayVirtualInterfaceRequest;
use Aws\Services\Ec2\Input\CreateMacSystemIntegrityProtectionModificationTaskRequest;
use Aws\Services\Ec2\Input\CreateManagedPrefixListRequest;
use Aws\Services\Ec2\Input\CreateMetricCategoryRequest;
use Aws\Services\Ec2\Input\CreateNatGatewayRequest;
use Aws\Services\Ec2\Input\CreateNetworkAclEntryRequest;
use Aws\Services\Ec2\Input\CreateNetworkAclRequest;
use Aws\Services\Ec2\Input\CreateNetworkInsightsAccessScopeRequest;
use Aws\Services\Ec2\Input\CreateNetworkInsightsPathRequest;
use Aws\Services\Ec2\Input\CreateNetworkInterfacePermissionRequest;
use Aws\Services\Ec2\Input\CreateNetworkInterfaceRequest;
use Aws\Services\Ec2\Input\CreateNetworkingFlexCostAllocationPolicyRequest;
use Aws\Services\Ec2\Input\CreatePlacementGroupRequest;
use Aws\Services\Ec2\Input\CreatePublicIpv4PoolRequest;
use Aws\Services\Ec2\Input\CreateReplaceRootVolumeTaskRequest;
use Aws\Services\Ec2\Input\CreateReservedInstancesListingRequest;
use Aws\Services\Ec2\Input\CreateRestoreImageTaskRequest;
use Aws\Services\Ec2\Input\CreateRouteRequest;
use Aws\Services\Ec2\Input\CreateRouteServerEndpointRequest;
use Aws\Services\Ec2\Input\CreateRouteServerPeerRequest;
use Aws\Services\Ec2\Input\CreateRouteServerRequest;
use Aws\Services\Ec2\Input\CreateRouteTableRequest;
use Aws\Services\Ec2\Input\CreateSecondaryNetworkRequest;
use Aws\Services\Ec2\Input\CreateSecondarySubnetRequest;
use Aws\Services\Ec2\Input\CreateSecurityGroupRequest;
use Aws\Services\Ec2\Input\CreateSnapshotRequest;
use Aws\Services\Ec2\Input\CreateSnapshotsRequest;
use Aws\Services\Ec2\Input\CreateSpotDatafeedSubscriptionRequest;
use Aws\Services\Ec2\Input\CreateStoreImageTaskRequest;
use Aws\Services\Ec2\Input\CreateSubnetCidrReservationRequest;
use Aws\Services\Ec2\Input\CreateSubnetRequest;
use Aws\Services\Ec2\Input\CreateTagsRequest;
use Aws\Services\Ec2\Input\CreateTrafficMirrorFilterRequest;
use Aws\Services\Ec2\Input\CreateTrafficMirrorFilterRuleRequest;
use Aws\Services\Ec2\Input\CreateTrafficMirrorSessionRequest;
use Aws\Services\Ec2\Input\CreateTrafficMirrorTargetRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayConnectPeerRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayConnectRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayMeteringPolicyEntryRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayMeteringPolicyRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayMulticastDomainRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayNetworkFunctionAttachmentRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayPeeringAttachmentRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayPolicyTableEntryRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayPolicyTableRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayPrefixListReferenceRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayRouteRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayRouteTableAnnouncementRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayRouteTableRequest;
use Aws\Services\Ec2\Input\CreateTransitGatewayVpcAttachmentRequest;
use Aws\Services\Ec2\Input\CreateVerifiedAccessEndpointRequest;
use Aws\Services\Ec2\Input\CreateVerifiedAccessGroupRequest;
use Aws\Services\Ec2\Input\CreateVerifiedAccessInstanceRequest;
use Aws\Services\Ec2\Input\CreateVerifiedAccessTrustProviderRequest;
use Aws\Services\Ec2\Input\CreateVolumeRequest;
use Aws\Services\Ec2\Input\CreateVpcBlockPublicAccessExclusionRequest;
use Aws\Services\Ec2\Input\CreateVpcEncryptionControlRequest;
use Aws\Services\Ec2\Input\CreateVpcEndpointConnectionNotificationRequest;
use Aws\Services\Ec2\Input\CreateVpcEndpointRequest;
use Aws\Services\Ec2\Input\CreateVpcEndpointServiceConfigurationRequest;
use Aws\Services\Ec2\Input\CreateVpcPeeringConnectionRequest;
use Aws\Services\Ec2\Input\CreateVpcRequest;
use Aws\Services\Ec2\Input\CreateVpnConcentratorRequest;
use Aws\Services\Ec2\Input\CreateVpnConnectionRequest;
use Aws\Services\Ec2\Input\CreateVpnConnectionRouteRequest;
use Aws\Services\Ec2\Input\CreateVpnGatewayRequest;
use Aws\Services\Ec2\Input\DeleteApplicationStatusCheckRequest;
use Aws\Services\Ec2\Input\DeleteCapacityManagerDataExportRequest;
use Aws\Services\Ec2\Input\DeleteCarrierGatewayRequest;
use Aws\Services\Ec2\Input\DeleteClientVpnEndpointAuthorizationPolicyRequest;
use Aws\Services\Ec2\Input\DeleteClientVpnEndpointRequest;
use Aws\Services\Ec2\Input\DeleteClientVpnRouteRequest;
use Aws\Services\Ec2\Input\DeleteCoipCidrRequest;
use Aws\Services\Ec2\Input\DeleteCoipPoolRequest;
use Aws\Services\Ec2\Input\DeleteCustomerGatewayRequest;
use Aws\Services\Ec2\Input\DeleteDhcpOptionsRequest;
use Aws\Services\Ec2\Input\DeleteEgressOnlyInternetGatewayRequest;
use Aws\Services\Ec2\Input\DeleteFleetsRequest;
use Aws\Services\Ec2\Input\DeleteFlowLogsRequest;
use Aws\Services\Ec2\Input\DeleteFpgaImageRequest;
use Aws\Services\Ec2\Input\DeleteImageUsageReportRequest;
use Aws\Services\Ec2\Input\DeleteInstanceConnectEndpointRequest;
use Aws\Services\Ec2\Input\DeleteInstanceEventWindowRequest;
use Aws\Services\Ec2\Input\DeleteInternetGatewayRequest;
use Aws\Services\Ec2\Input\DeleteIpamExternalResourceVerificationTokenRequest;
use Aws\Services\Ec2\Input\DeleteIpamInternetRegistryAssociationRequest;
use Aws\Services\Ec2\Input\DeleteIpamPolicyRequest;
use Aws\Services\Ec2\Input\DeleteIpamPoolRequest;
use Aws\Services\Ec2\Input\DeleteIpamPrefixListResolverRequest;
use Aws\Services\Ec2\Input\DeleteIpamPrefixListResolverTargetRequest;
use Aws\Services\Ec2\Input\DeleteIpamRequest;
use Aws\Services\Ec2\Input\DeleteIpamResourceDiscoveryRequest;
use Aws\Services\Ec2\Input\DeleteIpamRoutingPolicyRegistrationRequest;
use Aws\Services\Ec2\Input\DeleteIpamScopeRequest;
use Aws\Services\Ec2\Input\DeleteKeyPairRequest;
use Aws\Services\Ec2\Input\DeleteLaunchTemplateRequest;
use Aws\Services\Ec2\Input\DeleteLaunchTemplateVersionsRequest;
use Aws\Services\Ec2\Input\DeleteLocalGatewayRouteRequest;
use Aws\Services\Ec2\Input\DeleteLocalGatewayRouteTableRequest;
use Aws\Services\Ec2\Input\DeleteLocalGatewayRouteTableVirtualInterfaceGroupAssociationRequest;
use Aws\Services\Ec2\Input\DeleteLocalGatewayRouteTableVpcAssociationRequest;
use Aws\Services\Ec2\Input\DeleteLocalGatewayVirtualInterfaceGroupRequest;
use Aws\Services\Ec2\Input\DeleteLocalGatewayVirtualInterfaceRequest;
use Aws\Services\Ec2\Input\DeleteManagedPrefixListRequest;
use Aws\Services\Ec2\Input\DeleteMetricCategoryRequest;
use Aws\Services\Ec2\Input\DeleteNatGatewayRequest;
use Aws\Services\Ec2\Input\DeleteNetworkAclEntryRequest;
use Aws\Services\Ec2\Input\DeleteNetworkAclRequest;
use Aws\Services\Ec2\Input\DeleteNetworkInsightsAccessScopeAnalysisRequest;
use Aws\Services\Ec2\Input\DeleteNetworkInsightsAccessScopeRequest;
use Aws\Services\Ec2\Input\DeleteNetworkInsightsAnalysisRequest;
use Aws\Services\Ec2\Input\DeleteNetworkInsightsPathRequest;
use Aws\Services\Ec2\Input\DeleteNetworkInterfacePermissionRequest;
use Aws\Services\Ec2\Input\DeleteNetworkInterfaceRequest;
use Aws\Services\Ec2\Input\DeleteNetworkingFlexCostAllocationPoliciesRequest;
use Aws\Services\Ec2\Input\DeletePlacementGroupRequest;
use Aws\Services\Ec2\Input\DeletePublicIpv4PoolRequest;
use Aws\Services\Ec2\Input\DeleteQueuedReservedInstancesRequest;
use Aws\Services\Ec2\Input\DeleteRouteRequest;
use Aws\Services\Ec2\Input\DeleteRouteServerEndpointRequest;
use Aws\Services\Ec2\Input\DeleteRouteServerPeerRequest;
use Aws\Services\Ec2\Input\DeleteRouteServerRequest;
use Aws\Services\Ec2\Input\DeleteRouteTableRequest;
use Aws\Services\Ec2\Input\DeleteSecondaryNetworkRequest;
use Aws\Services\Ec2\Input\DeleteSecondarySubnetRequest;
use Aws\Services\Ec2\Input\DeleteSecurityGroupRequest;
use Aws\Services\Ec2\Input\DeleteSnapshotRequest;
use Aws\Services\Ec2\Input\DeleteSpotDatafeedSubscriptionRequest;
use Aws\Services\Ec2\Input\DeleteSubnetCidrReservationRequest;
use Aws\Services\Ec2\Input\DeleteSubnetRequest;
use Aws\Services\Ec2\Input\DeleteTagsRequest;
use Aws\Services\Ec2\Input\DeleteTrafficMirrorFilterRequest;
use Aws\Services\Ec2\Input\DeleteTrafficMirrorFilterRuleRequest;
use Aws\Services\Ec2\Input\DeleteTrafficMirrorSessionRequest;
use Aws\Services\Ec2\Input\DeleteTrafficMirrorTargetRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayClientVpnAttachmentRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayConnectPeerRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayConnectRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayMeteringPolicyEntryRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayMeteringPolicyRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayMulticastDomainRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayNetworkFunctionAttachmentRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayPeeringAttachmentRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayPolicyTableEntryRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayPolicyTableRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayPrefixListReferenceRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayRouteRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayRouteTableAnnouncementRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayRouteTableRequest;
use Aws\Services\Ec2\Input\DeleteTransitGatewayVpcAttachmentRequest;
use Aws\Services\Ec2\Input\DeleteVerifiedAccessEndpointRequest;
use Aws\Services\Ec2\Input\DeleteVerifiedAccessGroupRequest;
use Aws\Services\Ec2\Input\DeleteVerifiedAccessInstanceRequest;
use Aws\Services\Ec2\Input\DeleteVerifiedAccessTrustProviderRequest;
use Aws\Services\Ec2\Input\DeleteVolumeRequest;
use Aws\Services\Ec2\Input\DeleteVpcBlockPublicAccessExclusionRequest;
use Aws\Services\Ec2\Input\DeleteVpcEncryptionControlRequest;
use Aws\Services\Ec2\Input\DeleteVpcEndpointConnectionNotificationsRequest;
use Aws\Services\Ec2\Input\DeleteVpcEndpointServiceConfigurationsRequest;
use Aws\Services\Ec2\Input\DeleteVpcEndpointsRequest;
use Aws\Services\Ec2\Input\DeleteVpcPeeringConnectionRequest;
use Aws\Services\Ec2\Input\DeleteVpcRequest;
use Aws\Services\Ec2\Input\DeleteVpnConcentratorRequest;
use Aws\Services\Ec2\Input\DeleteVpnConnectionRequest;
use Aws\Services\Ec2\Input\DeleteVpnConnectionRouteRequest;
use Aws\Services\Ec2\Input\DeleteVpnGatewayRequest;
use Aws\Services\Ec2\Input\DeprovisionByoipCidrRequest;
use Aws\Services\Ec2\Input\DeprovisionIpamByoasnRequest;
use Aws\Services\Ec2\Input\DeprovisionIpamPoolCidrRequest;
use Aws\Services\Ec2\Input\DeprovisionPublicIpv4PoolCidrRequest;
use Aws\Services\Ec2\Input\DeregisterImageRequest;
use Aws\Services\Ec2\Input\DeregisterInstanceEventNotificationAttributesRequest;
use Aws\Services\Ec2\Input\DeregisterTransitGatewayMulticastGroupMembersRequest;
use Aws\Services\Ec2\Input\DeregisterTransitGatewayMulticastGroupSourcesRequest;
use Aws\Services\Ec2\Input\DescribeAccountAttributesRequest;
use Aws\Services\Ec2\Input\DescribeAccountVpcEncryptionControlRequest;
use Aws\Services\Ec2\Input\DescribeAddressTransfersRequest;
use Aws\Services\Ec2\Input\DescribeAddressesAttributeRequest;
use Aws\Services\Ec2\Input\DescribeAddressesRequest;
use Aws\Services\Ec2\Input\DescribeAggregateIdFormatRequest;
use Aws\Services\Ec2\Input\DescribeApplicationStatusCheckAssociationsRequest;
use Aws\Services\Ec2\Input\DescribeApplicationStatusChecksRequest;
use Aws\Services\Ec2\Input\DescribeApplicationStatusRequest;
use Aws\Services\Ec2\Input\DescribeAvailabilityZonesRequest;
use Aws\Services\Ec2\Input\DescribeAwsNetworkPerformanceMetricSubscriptionsRequest;
use Aws\Services\Ec2\Input\DescribeBundleTasksRequest;
use Aws\Services\Ec2\Input\DescribeByoipCidrsRequest;
use Aws\Services\Ec2\Input\DescribeCapacityBlockExtensionHistoryRequest;
use Aws\Services\Ec2\Input\DescribeCapacityBlockExtensionOfferingsRequest;
use Aws\Services\Ec2\Input\DescribeCapacityBlockOfferingsRequest;
use Aws\Services\Ec2\Input\DescribeCapacityBlockStatusRequest;
use Aws\Services\Ec2\Input\DescribeCapacityBlocksRequest;
use Aws\Services\Ec2\Input\DescribeCapacityManagerDataExportsRequest;
use Aws\Services\Ec2\Input\DescribeCapacityReservationBillingRequestsRequest;
use Aws\Services\Ec2\Input\DescribeCapacityReservationCancellationQuotesRequest;
use Aws\Services\Ec2\Input\DescribeCapacityReservationDateChangeQuotesRequest;
use Aws\Services\Ec2\Input\DescribeCapacityReservationFleetsRequest;
use Aws\Services\Ec2\Input\DescribeCapacityReservationTopologyRequest;
use Aws\Services\Ec2\Input\DescribeCapacityReservationsRequest;
use Aws\Services\Ec2\Input\DescribeCarrierGatewaysRequest;
use Aws\Services\Ec2\Input\DescribeClassicLinkInstancesRequest;
use Aws\Services\Ec2\Input\DescribeClientVpnAuthorizationRulesRequest;
use Aws\Services\Ec2\Input\DescribeClientVpnConnectionsRequest;
use Aws\Services\Ec2\Input\DescribeClientVpnEndpointsRequest;
use Aws\Services\Ec2\Input\DescribeClientVpnRoutesRequest;
use Aws\Services\Ec2\Input\DescribeClientVpnTargetNetworksRequest;
use Aws\Services\Ec2\Input\DescribeCoipPoolsRequest;
use Aws\Services\Ec2\Input\DescribeConversionTasksRequest;
use Aws\Services\Ec2\Input\DescribeCustomerGatewaysRequest;
use Aws\Services\Ec2\Input\DescribeDeclarativePoliciesReportsRequest;
use Aws\Services\Ec2\Input\DescribeDhcpOptionsRequest;
use Aws\Services\Ec2\Input\DescribeEgressOnlyInternetGatewaysRequest;
use Aws\Services\Ec2\Input\DescribeElasticGpusRequest;
use Aws\Services\Ec2\Input\DescribeExportImageTasksRequest;
use Aws\Services\Ec2\Input\DescribeExportTasksRequest;
use Aws\Services\Ec2\Input\DescribeFastLaunchImagesRequest;
use Aws\Services\Ec2\Input\DescribeFastSnapshotRestoresRequest;
use Aws\Services\Ec2\Input\DescribeFleetHistoryRequest;
use Aws\Services\Ec2\Input\DescribeFleetInstancesRequest;
use Aws\Services\Ec2\Input\DescribeFleetsRequest;
use Aws\Services\Ec2\Input\DescribeFlowLogsRequest;
use Aws\Services\Ec2\Input\DescribeFpgaImageAttributeRequest;
use Aws\Services\Ec2\Input\DescribeFpgaImagesRequest;
use Aws\Services\Ec2\Input\DescribeHostReservationOfferingsRequest;
use Aws\Services\Ec2\Input\DescribeHostReservationsRequest;
use Aws\Services\Ec2\Input\DescribeHostsRequest;
use Aws\Services\Ec2\Input\DescribeIamInstanceProfileAssociationsRequest;
use Aws\Services\Ec2\Input\DescribeIdFormatRequest;
use Aws\Services\Ec2\Input\DescribeIdentityIdFormatRequest;
use Aws\Services\Ec2\Input\DescribeImageAttributeRequest;
use Aws\Services\Ec2\Input\DescribeImageReferencesRequest;
use Aws\Services\Ec2\Input\DescribeImageUsageReportEntriesRequest;
use Aws\Services\Ec2\Input\DescribeImageUsageReportsRequest;
use Aws\Services\Ec2\Input\DescribeImagesRequest;
use Aws\Services\Ec2\Input\DescribeImportImageTasksRequest;
use Aws\Services\Ec2\Input\DescribeImportSnapshotTasksRequest;
use Aws\Services\Ec2\Input\DescribeInstanceAttributeRequest;
use Aws\Services\Ec2\Input\DescribeInstanceConnectEndpointsRequest;
use Aws\Services\Ec2\Input\DescribeInstanceCreditSpecificationsRequest;
use Aws\Services\Ec2\Input\DescribeInstanceEventNotificationAttributesRequest;
use Aws\Services\Ec2\Input\DescribeInstanceEventWindowsRequest;
use Aws\Services\Ec2\Input\DescribeInstanceImageMetadataRequest;
use Aws\Services\Ec2\Input\DescribeInstanceSqlHaHistoryStatesRequest;
use Aws\Services\Ec2\Input\DescribeInstanceSqlHaStatesRequest;
use Aws\Services\Ec2\Input\DescribeInstanceStatusRequest;
use Aws\Services\Ec2\Input\DescribeInstanceTopologyRequest;
use Aws\Services\Ec2\Input\DescribeInstanceTypeOfferingsRequest;
use Aws\Services\Ec2\Input\DescribeInstanceTypesRequest;
use Aws\Services\Ec2\Input\DescribeInstancesRequest;
use Aws\Services\Ec2\Input\DescribeInternetGatewaysRequest;
use Aws\Services\Ec2\Input\DescribeIpamByoasnRequest;
use Aws\Services\Ec2\Input\DescribeIpamExternalResourceVerificationTokensRequest;
use Aws\Services\Ec2\Input\DescribeIpamInternetRegistryAssociationsRequest;
use Aws\Services\Ec2\Input\DescribeIpamPoliciesRequest;
use Aws\Services\Ec2\Input\DescribeIpamPoolAllocationsRequest;
use Aws\Services\Ec2\Input\DescribeIpamPoolsRequest;
use Aws\Services\Ec2\Input\DescribeIpamPrefixListResolverTargetsRequest;
use Aws\Services\Ec2\Input\DescribeIpamPrefixListResolversRequest;
use Aws\Services\Ec2\Input\DescribeIpamResourceDiscoveriesRequest;
use Aws\Services\Ec2\Input\DescribeIpamResourceDiscoveryAssociationsRequest;
use Aws\Services\Ec2\Input\DescribeIpamScopesRequest;
use Aws\Services\Ec2\Input\DescribeIpamsRequest;
use Aws\Services\Ec2\Input\DescribeIpv6PoolsRequest;
use Aws\Services\Ec2\Input\DescribeKeyPairsRequest;
use Aws\Services\Ec2\Input\DescribeLaunchTemplateVersionsRequest;
use Aws\Services\Ec2\Input\DescribeLaunchTemplatesRequest;
use Aws\Services\Ec2\Input\DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsRequest;
use Aws\Services\Ec2\Input\DescribeLocalGatewayRouteTableVpcAssociationsRequest;
use Aws\Services\Ec2\Input\DescribeLocalGatewayRouteTablesRequest;
use Aws\Services\Ec2\Input\DescribeLocalGatewayVirtualInterfaceGroupsRequest;
use Aws\Services\Ec2\Input\DescribeLocalGatewayVirtualInterfacesRequest;
use Aws\Services\Ec2\Input\DescribeLocalGatewaysRequest;
use Aws\Services\Ec2\Input\DescribeLockedSnapshotsRequest;
use Aws\Services\Ec2\Input\DescribeMacHostsRequest;
use Aws\Services\Ec2\Input\DescribeMacModificationTasksRequest;
use Aws\Services\Ec2\Input\DescribeManagedPrefixListsRequest;
use Aws\Services\Ec2\Input\DescribeMetricCategoriesRequest;
use Aws\Services\Ec2\Input\DescribeMovingAddressesRequest;
use Aws\Services\Ec2\Input\DescribeNatGatewaysRequest;
use Aws\Services\Ec2\Input\DescribeNetworkAclsRequest;
use Aws\Services\Ec2\Input\DescribeNetworkInsightsAccessScopeAnalysesRequest;
use Aws\Services\Ec2\Input\DescribeNetworkInsightsAccessScopesRequest;
use Aws\Services\Ec2\Input\DescribeNetworkInsightsAnalysesRequest;
use Aws\Services\Ec2\Input\DescribeNetworkInsightsPathsRequest;
use Aws\Services\Ec2\Input\DescribeNetworkInterfaceAttributeRequest;
use Aws\Services\Ec2\Input\DescribeNetworkInterfacePermissionsRequest;
use Aws\Services\Ec2\Input\DescribeNetworkInterfacesRequest;
use Aws\Services\Ec2\Input\DescribeNetworkingFlexCostAllocationPoliciesRequest;
use Aws\Services\Ec2\Input\DescribeNetworkingFlexCostAllocationPolicyAssociationsRequest;
use Aws\Services\Ec2\Input\DescribeOutpostLagsRequest;
use Aws\Services\Ec2\Input\DescribePlacementGroupsRequest;
use Aws\Services\Ec2\Input\DescribePrefixListsRequest;
use Aws\Services\Ec2\Input\DescribePrincipalIdFormatRequest;
use Aws\Services\Ec2\Input\DescribePublicIpv4PoolsRequest;
use Aws\Services\Ec2\Input\DescribeRegionsRequest;
use Aws\Services\Ec2\Input\DescribeReplaceRootVolumeTasksRequest;
use Aws\Services\Ec2\Input\DescribeReservedInstancesListingsRequest;
use Aws\Services\Ec2\Input\DescribeReservedInstancesModificationsRequest;
use Aws\Services\Ec2\Input\DescribeReservedInstancesOfferingsRequest;
use Aws\Services\Ec2\Input\DescribeReservedInstancesRequest;
use Aws\Services\Ec2\Input\DescribeRouteServerEndpointsRequest;
use Aws\Services\Ec2\Input\DescribeRouteServerPeersRequest;
use Aws\Services\Ec2\Input\DescribeRouteServersRequest;
use Aws\Services\Ec2\Input\DescribeRouteTablesRequest;
use Aws\Services\Ec2\Input\DescribeScheduledInstanceAvailabilityRequest;
use Aws\Services\Ec2\Input\DescribeScheduledInstancesRequest;
use Aws\Services\Ec2\Input\DescribeSecondaryInterfacesRequest;
use Aws\Services\Ec2\Input\DescribeSecondaryNetworksRequest;
use Aws\Services\Ec2\Input\DescribeSecondarySubnetsRequest;
use Aws\Services\Ec2\Input\DescribeSecurityGroupReferencesRequest;
use Aws\Services\Ec2\Input\DescribeSecurityGroupRulesRequest;
use Aws\Services\Ec2\Input\DescribeSecurityGroupVpcAssociationsRequest;
use Aws\Services\Ec2\Input\DescribeSecurityGroupsRequest;
use Aws\Services\Ec2\Input\DescribeServiceLinkVirtualInterfacesRequest;
use Aws\Services\Ec2\Input\DescribeSnapshotAttributeRequest;
use Aws\Services\Ec2\Input\DescribeSnapshotTierStatusRequest;
use Aws\Services\Ec2\Input\DescribeSnapshotsRequest;
use Aws\Services\Ec2\Input\DescribeSpotDatafeedSubscriptionRequest;
use Aws\Services\Ec2\Input\DescribeSpotFleetInstancesRequest;
use Aws\Services\Ec2\Input\DescribeSpotFleetRequestHistoryRequest;
use Aws\Services\Ec2\Input\DescribeSpotFleetRequestsRequest;
use Aws\Services\Ec2\Input\DescribeSpotInstanceRequestsRequest;
use Aws\Services\Ec2\Input\DescribeSpotPriceHistoryRequest;
use Aws\Services\Ec2\Input\DescribeStaleSecurityGroupsRequest;
use Aws\Services\Ec2\Input\DescribeStoreImageTasksRequest;
use Aws\Services\Ec2\Input\DescribeSubnetsRequest;
use Aws\Services\Ec2\Input\DescribeTagsRequest;
use Aws\Services\Ec2\Input\DescribeTrafficMirrorFilterRulesRequest;
use Aws\Services\Ec2\Input\DescribeTrafficMirrorFiltersRequest;
use Aws\Services\Ec2\Input\DescribeTrafficMirrorSessionsRequest;
use Aws\Services\Ec2\Input\DescribeTrafficMirrorTargetsRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewayAttachmentsRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewayConnectPeersRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewayConnectsRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewayMeteringPoliciesRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewayMulticastDomainsRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewayNetworkFunctionAttachmentsRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewayPeeringAttachmentsRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewayPolicyTablesRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewayRouteTableAnnouncementsRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewayRouteTablesRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewayVpcAttachmentsRequest;
use Aws\Services\Ec2\Input\DescribeTransitGatewaysRequest;
use Aws\Services\Ec2\Input\DescribeTrunkInterfaceAssociationsRequest;
use Aws\Services\Ec2\Input\DescribeVerifiedAccessEndpointsRequest;
use Aws\Services\Ec2\Input\DescribeVerifiedAccessGroupsRequest;
use Aws\Services\Ec2\Input\DescribeVerifiedAccessInstanceLoggingConfigurationsRequest;
use Aws\Services\Ec2\Input\DescribeVerifiedAccessInstancesRequest;
use Aws\Services\Ec2\Input\DescribeVerifiedAccessTrustProvidersRequest;
use Aws\Services\Ec2\Input\DescribeVolumeAttributeRequest;
use Aws\Services\Ec2\Input\DescribeVolumeStatusRequest;
use Aws\Services\Ec2\Input\DescribeVolumesModificationsRequest;
use Aws\Services\Ec2\Input\DescribeVolumesRequest;
use Aws\Services\Ec2\Input\DescribeVpcAttributeRequest;
use Aws\Services\Ec2\Input\DescribeVpcBlockPublicAccessExclusionsRequest;
use Aws\Services\Ec2\Input\DescribeVpcBlockPublicAccessOptionsRequest;
use Aws\Services\Ec2\Input\DescribeVpcClassicLinkDnsSupportRequest;
use Aws\Services\Ec2\Input\DescribeVpcClassicLinkRequest;
use Aws\Services\Ec2\Input\DescribeVpcEncryptionControlsRequest;
use Aws\Services\Ec2\Input\DescribeVpcEndpointAssociationsRequest;
use Aws\Services\Ec2\Input\DescribeVpcEndpointConnectionNotificationsRequest;
use Aws\Services\Ec2\Input\DescribeVpcEndpointConnectionsRequest;
use Aws\Services\Ec2\Input\DescribeVpcEndpointServiceConfigurationsRequest;
use Aws\Services\Ec2\Input\DescribeVpcEndpointServicePermissionsRequest;
use Aws\Services\Ec2\Input\DescribeVpcEndpointServicesRequest;
use Aws\Services\Ec2\Input\DescribeVpcEndpointsRequest;
use Aws\Services\Ec2\Input\DescribeVpcPeeringConnectionsRequest;
use Aws\Services\Ec2\Input\DescribeVpcsRequest;
use Aws\Services\Ec2\Input\DescribeVpnConcentratorsRequest;
use Aws\Services\Ec2\Input\DescribeVpnConnectionsRequest;
use Aws\Services\Ec2\Input\DescribeVpnGatewaysRequest;
use Aws\Services\Ec2\Input\DetachClassicLinkVpcRequest;
use Aws\Services\Ec2\Input\DetachImageWatermarkRequest;
use Aws\Services\Ec2\Input\DetachInternetGatewayRequest;
use Aws\Services\Ec2\Input\DetachNetworkInterfaceRequest;
use Aws\Services\Ec2\Input\DetachVerifiedAccessTrustProviderRequest;
use Aws\Services\Ec2\Input\DetachVolumeRequest;
use Aws\Services\Ec2\Input\DetachVpnGatewayRequest;
use Aws\Services\Ec2\Input\DisableAddressTransferRequest;
use Aws\Services\Ec2\Input\DisableAllowedImagesSettingsRequest;
use Aws\Services\Ec2\Input\DisableApplicationStatusCheckSuppressionRequest;
use Aws\Services\Ec2\Input\DisableAwsNetworkPerformanceMetricSubscriptionRequest;
use Aws\Services\Ec2\Input\DisableCapacityManagerRequest;
use Aws\Services\Ec2\Input\DisableEbsEncryptionByDefaultRequest;
use Aws\Services\Ec2\Input\DisableFastLaunchRequest;
use Aws\Services\Ec2\Input\DisableFastSnapshotRestoresRequest;
use Aws\Services\Ec2\Input\DisableImageBlockPublicAccessRequest;
use Aws\Services\Ec2\Input\DisableImageDeprecationRequest;
use Aws\Services\Ec2\Input\DisableImageDeregistrationProtectionRequest;
use Aws\Services\Ec2\Input\DisableImageRequest;
use Aws\Services\Ec2\Input\DisableInstanceSqlHaStandbyDetectionsRequest;
use Aws\Services\Ec2\Input\DisableIpamOrganizationAdminAccountRequest;
use Aws\Services\Ec2\Input\DisableIpamPolicyRequest;
use Aws\Services\Ec2\Input\DisableRouteServerPropagationRequest;
use Aws\Services\Ec2\Input\DisableSerialConsoleAccessRequest;
use Aws\Services\Ec2\Input\DisableSnapshotBlockPublicAccessRequest;
use Aws\Services\Ec2\Input\DisableTransitGatewayRouteTablePropagationRequest;
use Aws\Services\Ec2\Input\DisableVgwRoutePropagationRequest;
use Aws\Services\Ec2\Input\DisableVpcClassicLinkDnsSupportRequest;
use Aws\Services\Ec2\Input\DisableVpcClassicLinkRequest;
use Aws\Services\Ec2\Input\DisassociateAddressRequest;
use Aws\Services\Ec2\Input\DisassociateApplicationStatusCheckRequest;
use Aws\Services\Ec2\Input\DisassociateCapacityReservationBillingOwnerRequest;
use Aws\Services\Ec2\Input\DisassociateClientVpnTargetNetworkRequest;
use Aws\Services\Ec2\Input\DisassociateEnclaveCertificateIamRoleRequest;
use Aws\Services\Ec2\Input\DisassociateIamInstanceProfileRequest;
use Aws\Services\Ec2\Input\DisassociateInstanceEventWindowRequest;
use Aws\Services\Ec2\Input\DisassociateIpamByoasnRequest;
use Aws\Services\Ec2\Input\DisassociateIpamResourceDiscoveryRequest;
use Aws\Services\Ec2\Input\DisassociateKmsKeyIdRequest;
use Aws\Services\Ec2\Input\DisassociateNatGatewayAddressRequest;
use Aws\Services\Ec2\Input\DisassociateNetworkingFlexCostAllocationPolicyRequest;
use Aws\Services\Ec2\Input\DisassociateRouteServerRequest;
use Aws\Services\Ec2\Input\DisassociateRouteTableRequest;
use Aws\Services\Ec2\Input\DisassociateSecurityGroupVpcRequest;
use Aws\Services\Ec2\Input\DisassociateSubnetCidrBlockRequest;
use Aws\Services\Ec2\Input\DisassociateTransitGatewayMulticastDomainRequest;
use Aws\Services\Ec2\Input\DisassociateTransitGatewayPolicyTableRequest;
use Aws\Services\Ec2\Input\DisassociateTransitGatewayRouteTableRequest;
use Aws\Services\Ec2\Input\DisassociateTrunkInterfaceRequest;
use Aws\Services\Ec2\Input\DisassociateVpcCidrBlockRequest;
use Aws\Services\Ec2\Input\EnableAddressTransferRequest;
use Aws\Services\Ec2\Input\EnableAllowedImagesSettingsRequest;
use Aws\Services\Ec2\Input\EnableApplicationStatusCheckSuppressionRequest;
use Aws\Services\Ec2\Input\EnableAwsNetworkPerformanceMetricSubscriptionRequest;
use Aws\Services\Ec2\Input\EnableCapacityManagerRequest;
use Aws\Services\Ec2\Input\EnableEbsEncryptionByDefaultRequest;
use Aws\Services\Ec2\Input\EnableFastLaunchRequest;
use Aws\Services\Ec2\Input\EnableFastSnapshotRestoresRequest;
use Aws\Services\Ec2\Input\EnableImageBlockPublicAccessRequest;
use Aws\Services\Ec2\Input\EnableImageDeprecationRequest;
use Aws\Services\Ec2\Input\EnableImageDeregistrationProtectionRequest;
use Aws\Services\Ec2\Input\EnableImageRequest;
use Aws\Services\Ec2\Input\EnableInstanceSqlHaStandbyDetectionsRequest;
use Aws\Services\Ec2\Input\EnableIpamInternetRegistryAssociationRequest;
use Aws\Services\Ec2\Input\EnableIpamOrganizationAdminAccountRequest;
use Aws\Services\Ec2\Input\EnableIpamPolicyRequest;
use Aws\Services\Ec2\Input\EnableReachabilityAnalyzerOrganizationSharingRequest;
use Aws\Services\Ec2\Input\EnableRouteServerPropagationRequest;
use Aws\Services\Ec2\Input\EnableSerialConsoleAccessRequest;
use Aws\Services\Ec2\Input\EnableSnapshotBlockPublicAccessRequest;
use Aws\Services\Ec2\Input\EnableTransitGatewayRouteTablePropagationRequest;
use Aws\Services\Ec2\Input\EnableVgwRoutePropagationRequest;
use Aws\Services\Ec2\Input\EnableVolumeIORequest;
use Aws\Services\Ec2\Input\EnableVpcClassicLinkDnsSupportRequest;
use Aws\Services\Ec2\Input\EnableVpcClassicLinkRequest;
use Aws\Services\Ec2\Input\ExportClientVpnClientCertificateRevocationListRequest;
use Aws\Services\Ec2\Input\ExportClientVpnClientConfigurationRequest;
use Aws\Services\Ec2\Input\ExportImageRequest;
use Aws\Services\Ec2\Input\ExportTransitGatewayRoutesRequest;
use Aws\Services\Ec2\Input\ExportVerifiedAccessInstanceClientConfigurationRequest;
use Aws\Services\Ec2\Input\GetActiveVpnTunnelStatusRequest;
use Aws\Services\Ec2\Input\GetAllowedImagesSettingsRequest;
use Aws\Services\Ec2\Input\GetAssociatedEnclaveCertificateIamRolesRequest;
use Aws\Services\Ec2\Input\GetAssociatedIpv6PoolCidrsRequest;
use Aws\Services\Ec2\Input\GetAwsNetworkPerformanceDataRequest;
use Aws\Services\Ec2\Input\GetCapacityManagerAttributesRequest;
use Aws\Services\Ec2\Input\GetCapacityManagerMetricDataRequest;
use Aws\Services\Ec2\Input\GetCapacityManagerMetricDimensionsRequest;
use Aws\Services\Ec2\Input\GetCapacityManagerMonitoredTagKeysRequest;
use Aws\Services\Ec2\Input\GetCapacityManagerSupportabilityScoresRequest;
use Aws\Services\Ec2\Input\GetCapacityReservationUsageRequest;
use Aws\Services\Ec2\Input\GetClientVpnEndpointAuthorizationPolicyRequest;
use Aws\Services\Ec2\Input\GetCoipPoolUsageRequest;
use Aws\Services\Ec2\Input\GetConsoleOutputRequest;
use Aws\Services\Ec2\Input\GetConsoleScreenshotRequest;
use Aws\Services\Ec2\Input\GetDeclarativePoliciesReportSummaryRequest;
use Aws\Services\Ec2\Input\GetDefaultCreditSpecificationRequest;
use Aws\Services\Ec2\Input\GetEbsDefaultKmsKeyIdRequest;
use Aws\Services\Ec2\Input\GetEbsEncryptionByDefaultRequest;
use Aws\Services\Ec2\Input\GetEnabledIpamPolicyRequest;
use Aws\Services\Ec2\Input\GetFlowLogsIntegrationTemplateRequest;
use Aws\Services\Ec2\Input\GetGroupsForCapacityReservationRequest;
use Aws\Services\Ec2\Input\GetHostReservationPurchasePreviewRequest;
use Aws\Services\Ec2\Input\GetImageAncestryRequest;
use Aws\Services\Ec2\Input\GetImageBlockPublicAccessStateRequest;
use Aws\Services\Ec2\Input\GetImageFindingsRequest;
use Aws\Services\Ec2\Input\GetInstanceMetadataDefaultsRequest;
use Aws\Services\Ec2\Input\GetInstanceTpmEkPubRequest;
use Aws\Services\Ec2\Input\GetInstanceTypesFromInstanceRequirementsRequest;
use Aws\Services\Ec2\Input\GetInstanceUefiDataRequest;
use Aws\Services\Ec2\Input\GetIpamAddressHistoryRequest;
use Aws\Services\Ec2\Input\GetIpamDiscoveredAccountsRequest;
use Aws\Services\Ec2\Input\GetIpamDiscoveredPublicAddressesRequest;
use Aws\Services\Ec2\Input\GetIpamDiscoveredResourceCidrsRequest;
use Aws\Services\Ec2\Input\GetIpamDiscoveredRoutesRequest;
use Aws\Services\Ec2\Input\GetIpamInternetRegistryAssociationAsnsRequest;
use Aws\Services\Ec2\Input\GetIpamInternetRegistryAssociationCidrsRequest;
use Aws\Services\Ec2\Input\GetIpamPolicyAllocationRulesRequest;
use Aws\Services\Ec2\Input\GetIpamPolicyOrganizationTargetsRequest;
use Aws\Services\Ec2\Input\GetIpamPoolAllocationsRequest;
use Aws\Services\Ec2\Input\GetIpamPoolCidrsRequest;
use Aws\Services\Ec2\Input\GetIpamPrefixListResolverRulesRequest;
use Aws\Services\Ec2\Input\GetIpamPrefixListResolverVersionEntriesRequest;
use Aws\Services\Ec2\Input\GetIpamPrefixListResolverVersionsRequest;
use Aws\Services\Ec2\Input\GetIpamResourceCidrsRequest;
use Aws\Services\Ec2\Input\GetIpamRouteOriginAuthorizationsRequest;
use Aws\Services\Ec2\Input\GetIpamRouteProtectionFindingsRequest;
use Aws\Services\Ec2\Input\GetIpamRoutingPolicyRegistrationDeltasRequest;
use Aws\Services\Ec2\Input\GetIpamRoutingPolicyRegistrationsRequest;
use Aws\Services\Ec2\Input\GetLaunchTemplateDataRequest;
use Aws\Services\Ec2\Input\GetManagedPrefixListAssociationsRequest;
use Aws\Services\Ec2\Input\GetManagedPrefixListEntriesRequest;
use Aws\Services\Ec2\Input\GetManagedResourceVisibilityRequest;
use Aws\Services\Ec2\Input\GetNetworkInsightsAccessScopeAnalysisFindingsRequest;
use Aws\Services\Ec2\Input\GetNetworkInsightsAccessScopeContentRequest;
use Aws\Services\Ec2\Input\GetNetworkingFlexCostAllocationPolicyVersionsRequest;
use Aws\Services\Ec2\Input\GetPasswordDataRequest;
use Aws\Services\Ec2\Input\GetReservedInstancesExchangeQuoteRequest;
use Aws\Services\Ec2\Input\GetRouteServerAssociationsRequest;
use Aws\Services\Ec2\Input\GetRouteServerPropagationsRequest;
use Aws\Services\Ec2\Input\GetRouteServerRoutingDatabaseRequest;
use Aws\Services\Ec2\Input\GetSecurityGroupsForVpcRequest;
use Aws\Services\Ec2\Input\GetSerialConsoleAccessStatusRequest;
use Aws\Services\Ec2\Input\GetSnapshotBlockPublicAccessStateRequest;
use Aws\Services\Ec2\Input\GetSpotPlacementScoresRequest;
use Aws\Services\Ec2\Input\GetSubnetCidrReservationsRequest;
use Aws\Services\Ec2\Input\GetTransitGatewayAttachmentNatConfigurationRequest;
use Aws\Services\Ec2\Input\GetTransitGatewayAttachmentPropagationsRequest;
use Aws\Services\Ec2\Input\GetTransitGatewayMeteringPolicyEntriesRequest;
use Aws\Services\Ec2\Input\GetTransitGatewayMulticastDomainAssociationsRequest;
use Aws\Services\Ec2\Input\GetTransitGatewayPolicyTableAssociationsRequest;
use Aws\Services\Ec2\Input\GetTransitGatewayPolicyTableEntriesRequest;
use Aws\Services\Ec2\Input\GetTransitGatewayPrefixListReferencesRequest;
use Aws\Services\Ec2\Input\GetTransitGatewayRouteTableAssociationsRequest;
use Aws\Services\Ec2\Input\GetTransitGatewayRouteTablePropagationsRequest;
use Aws\Services\Ec2\Input\GetVerifiedAccessEndpointPolicyRequest;
use Aws\Services\Ec2\Input\GetVerifiedAccessEndpointTargetsRequest;
use Aws\Services\Ec2\Input\GetVerifiedAccessGroupPolicyRequest;
use Aws\Services\Ec2\Input\GetVpcResourcesBlockingEncryptionEnforcementRequest;
use Aws\Services\Ec2\Input\GetVpnConnectionDeviceSampleConfigurationRequest;
use Aws\Services\Ec2\Input\GetVpnConnectionDeviceTypesRequest;
use Aws\Services\Ec2\Input\GetVpnTunnelReplacementStatusRequest;
use Aws\Services\Ec2\Input\ImportClientVpnClientCertificateRevocationListRequest;
use Aws\Services\Ec2\Input\ImportImageRequest;
use Aws\Services\Ec2\Input\ImportInstanceRequest;
use Aws\Services\Ec2\Input\ImportKeyPairRequest;
use Aws\Services\Ec2\Input\ImportSnapshotRequest;
use Aws\Services\Ec2\Input\ImportVolumeRequest;
use Aws\Services\Ec2\Input\ListImagesInRecycleBinRequest;
use Aws\Services\Ec2\Input\ListSnapshotsInRecycleBinRequest;
use Aws\Services\Ec2\Input\ListVolumesInRecycleBinRequest;
use Aws\Services\Ec2\Input\LockSnapshotRequest;
use Aws\Services\Ec2\Input\ModifyAccountVpcEncryptionControlRequest;
use Aws\Services\Ec2\Input\ModifyAddressAttributeRequest;
use Aws\Services\Ec2\Input\ModifyApplicationStatusCheckRequest;
use Aws\Services\Ec2\Input\ModifyAvailabilityZoneGroupRequest;
use Aws\Services\Ec2\Input\ModifyCapacityReservationFleetRequest;
use Aws\Services\Ec2\Input\ModifyCapacityReservationRequest;
use Aws\Services\Ec2\Input\ModifyClientVpnEndpointAuthorizationPolicyRequest;
use Aws\Services\Ec2\Input\ModifyClientVpnEndpointRequest;
use Aws\Services\Ec2\Input\ModifyDefaultCreditSpecificationRequest;
use Aws\Services\Ec2\Input\ModifyEbsDefaultKmsKeyIdRequest;
use Aws\Services\Ec2\Input\ModifyFleetRequest;
use Aws\Services\Ec2\Input\ModifyFpgaImageAttributeRequest;
use Aws\Services\Ec2\Input\ModifyHostsRequest;
use Aws\Services\Ec2\Input\ModifyIdFormatRequest;
use Aws\Services\Ec2\Input\ModifyIdentityIdFormatRequest;
use Aws\Services\Ec2\Input\ModifyImageAttributeRequest;
use Aws\Services\Ec2\Input\ModifyInstanceAttributeRequest;
use Aws\Services\Ec2\Input\ModifyInstanceCapacityReservationAttributesRequest;
use Aws\Services\Ec2\Input\ModifyInstanceConnectEndpointRequest;
use Aws\Services\Ec2\Input\ModifyInstanceCpuOptionsRequest;
use Aws\Services\Ec2\Input\ModifyInstanceCreditSpecificationRequest;
use Aws\Services\Ec2\Input\ModifyInstanceEventStartTimeRequest;
use Aws\Services\Ec2\Input\ModifyInstanceEventWindowRequest;
use Aws\Services\Ec2\Input\ModifyInstanceMaintenanceOptionsRequest;
use Aws\Services\Ec2\Input\ModifyInstanceMetadataDefaultsRequest;
use Aws\Services\Ec2\Input\ModifyInstanceMetadataOptionsRequest;
use Aws\Services\Ec2\Input\ModifyInstanceNetworkPerformanceRequest;
use Aws\Services\Ec2\Input\ModifyInstancePlacementRequest;
use Aws\Services\Ec2\Input\ModifyIpamPolicyAllocationRulesRequest;
use Aws\Services\Ec2\Input\ModifyIpamPoolAllocationRequest;
use Aws\Services\Ec2\Input\ModifyIpamPoolRequest;
use Aws\Services\Ec2\Input\ModifyIpamPrefixListResolverRequest;
use Aws\Services\Ec2\Input\ModifyIpamPrefixListResolverTargetRequest;
use Aws\Services\Ec2\Input\ModifyIpamRequest;
use Aws\Services\Ec2\Input\ModifyIpamResourceCidrRequest;
use Aws\Services\Ec2\Input\ModifyIpamResourceDiscoveryRequest;
use Aws\Services\Ec2\Input\ModifyIpamRoutingPolicyRegistrationRequest;
use Aws\Services\Ec2\Input\ModifyIpamScopeRequest;
use Aws\Services\Ec2\Input\ModifyLaunchTemplateRequest;
use Aws\Services\Ec2\Input\ModifyLocalGatewayRouteRequest;
use Aws\Services\Ec2\Input\ModifyManagedPrefixListRequest;
use Aws\Services\Ec2\Input\ModifyManagedResourceVisibilityRequest;
use Aws\Services\Ec2\Input\ModifyMetricCategoryRequest;
use Aws\Services\Ec2\Input\ModifyNetworkInterfaceAttributeRequest;
use Aws\Services\Ec2\Input\ModifyNetworkingFlexCostAllocationPolicyRequest;
use Aws\Services\Ec2\Input\ModifyPrivateDnsNameOptionsRequest;
use Aws\Services\Ec2\Input\ModifyPublicIpDnsNameOptionsRequest;
use Aws\Services\Ec2\Input\ModifyReservedInstancesRequest;
use Aws\Services\Ec2\Input\ModifyRouteServerRequest;
use Aws\Services\Ec2\Input\ModifySecurityGroupRulesRequest;
use Aws\Services\Ec2\Input\ModifySnapshotAttributeRequest;
use Aws\Services\Ec2\Input\ModifySnapshotTierRequest;
use Aws\Services\Ec2\Input\ModifySpotFleetRequestRequest;
use Aws\Services\Ec2\Input\ModifySubnetAttributeRequest;
use Aws\Services\Ec2\Input\ModifyTrafficMirrorFilterNetworkServicesRequest;
use Aws\Services\Ec2\Input\ModifyTrafficMirrorFilterRuleRequest;
use Aws\Services\Ec2\Input\ModifyTrafficMirrorSessionRequest;
use Aws\Services\Ec2\Input\ModifyTransitGatewayAttachmentNatConfigurationRequest;
use Aws\Services\Ec2\Input\ModifyTransitGatewayMeteringPolicyRequest;
use Aws\Services\Ec2\Input\ModifyTransitGatewayNetworkFunctionAttachmentRequest;
use Aws\Services\Ec2\Input\ModifyTransitGatewayPeeringAttachmentRequest;
use Aws\Services\Ec2\Input\ModifyTransitGatewayPolicyTableEntryRequest;
use Aws\Services\Ec2\Input\ModifyTransitGatewayPrefixListReferenceRequest;
use Aws\Services\Ec2\Input\ModifyTransitGatewayRequest;
use Aws\Services\Ec2\Input\ModifyTransitGatewayVpcAttachmentRequest;
use Aws\Services\Ec2\Input\ModifyVerifiedAccessEndpointPolicyRequest;
use Aws\Services\Ec2\Input\ModifyVerifiedAccessEndpointRequest;
use Aws\Services\Ec2\Input\ModifyVerifiedAccessGroupPolicyRequest;
use Aws\Services\Ec2\Input\ModifyVerifiedAccessGroupRequest;
use Aws\Services\Ec2\Input\ModifyVerifiedAccessInstanceLoggingConfigurationRequest;
use Aws\Services\Ec2\Input\ModifyVerifiedAccessInstanceRequest;
use Aws\Services\Ec2\Input\ModifyVerifiedAccessTrustProviderRequest;
use Aws\Services\Ec2\Input\ModifyVolumeAttributeRequest;
use Aws\Services\Ec2\Input\ModifyVolumeRequest;
use Aws\Services\Ec2\Input\ModifyVpcAttributeRequest;
use Aws\Services\Ec2\Input\ModifyVpcBlockPublicAccessExclusionRequest;
use Aws\Services\Ec2\Input\ModifyVpcBlockPublicAccessOptionsRequest;
use Aws\Services\Ec2\Input\ModifyVpcEncryptionControlRequest;
use Aws\Services\Ec2\Input\ModifyVpcEndpointConnectionNotificationRequest;
use Aws\Services\Ec2\Input\ModifyVpcEndpointPayerResponsibilityRequest;
use Aws\Services\Ec2\Input\ModifyVpcEndpointRequest;
use Aws\Services\Ec2\Input\ModifyVpcEndpointServiceConfigurationRequest;
use Aws\Services\Ec2\Input\ModifyVpcEndpointServicePayerResponsibilityRequest;
use Aws\Services\Ec2\Input\ModifyVpcEndpointServicePermissionsRequest;
use Aws\Services\Ec2\Input\ModifyVpcPeeringConnectionOptionsRequest;
use Aws\Services\Ec2\Input\ModifyVpcTenancyRequest;
use Aws\Services\Ec2\Input\ModifyVpnConnectionOptionsRequest;
use Aws\Services\Ec2\Input\ModifyVpnConnectionRequest;
use Aws\Services\Ec2\Input\ModifyVpnTunnelCertificateRequest;
use Aws\Services\Ec2\Input\ModifyVpnTunnelOptionsRequest;
use Aws\Services\Ec2\Input\MonitorInstancesRequest;
use Aws\Services\Ec2\Input\MoveAddressToVpcRequest;
use Aws\Services\Ec2\Input\MoveByoipCidrToIpamRequest;
use Aws\Services\Ec2\Input\MoveCapacityReservationInstancesRequest;
use Aws\Services\Ec2\Input\ProvisionByoipCidrRequest;
use Aws\Services\Ec2\Input\ProvisionIpamByoasnRequest;
use Aws\Services\Ec2\Input\ProvisionIpamPoolCidrRequest;
use Aws\Services\Ec2\Input\ProvisionPublicIpv4PoolCidrRequest;
use Aws\Services\Ec2\Input\PurchaseCapacityBlockExtensionRequest;
use Aws\Services\Ec2\Input\PurchaseCapacityBlockRequest;
use Aws\Services\Ec2\Input\PurchaseHostReservationRequest;
use Aws\Services\Ec2\Input\PurchaseReservedInstancesOfferingRequest;
use Aws\Services\Ec2\Input\PurchaseScheduledInstancesRequest;
use Aws\Services\Ec2\Input\RebootInstancesRequest;
use Aws\Services\Ec2\Input\RegisterImageRequest;
use Aws\Services\Ec2\Input\RegisterInstanceEventNotificationAttributesRequest;
use Aws\Services\Ec2\Input\RegisterTransitGatewayMulticastGroupMembersRequest;
use Aws\Services\Ec2\Input\RegisterTransitGatewayMulticastGroupSourcesRequest;
use Aws\Services\Ec2\Input\RejectCapacityReservationBillingOwnershipRequest;
use Aws\Services\Ec2\Input\RejectTransitGatewayClientVpnAttachmentRequest;
use Aws\Services\Ec2\Input\RejectTransitGatewayMulticastDomainAssociationsRequest;
use Aws\Services\Ec2\Input\RejectTransitGatewayPeeringAttachmentRequest;
use Aws\Services\Ec2\Input\RejectTransitGatewayVpcAttachmentRequest;
use Aws\Services\Ec2\Input\RejectVpcEndpointConnectionsRequest;
use Aws\Services\Ec2\Input\RejectVpcPeeringConnectionRequest;
use Aws\Services\Ec2\Input\ReleaseAddressRequest;
use Aws\Services\Ec2\Input\ReleaseHostsRequest;
use Aws\Services\Ec2\Input\ReleaseIpamPoolAllocationRequest;
use Aws\Services\Ec2\Input\ReplaceIamInstanceProfileAssociationRequest;
use Aws\Services\Ec2\Input\ReplaceImageCriteriaInAllowedImagesSettingsRequest;
use Aws\Services\Ec2\Input\ReplaceImageInstanceTypeSpecificationRequest;
use Aws\Services\Ec2\Input\ReplaceNetworkAclAssociationRequest;
use Aws\Services\Ec2\Input\ReplaceNetworkAclEntryRequest;
use Aws\Services\Ec2\Input\ReplaceRouteRequest;
use Aws\Services\Ec2\Input\ReplaceRouteTableAssociationRequest;
use Aws\Services\Ec2\Input\ReplaceTransitGatewayRouteRequest;
use Aws\Services\Ec2\Input\ReplaceVpnTunnelRequest;
use Aws\Services\Ec2\Input\ReportInstanceStatusRequest;
use Aws\Services\Ec2\Input\RequestSpotFleetRequest;
use Aws\Services\Ec2\Input\RequestSpotInstancesRequest;
use Aws\Services\Ec2\Input\ResetAddressAttributeRequest;
use Aws\Services\Ec2\Input\ResetEbsDefaultKmsKeyIdRequest;
use Aws\Services\Ec2\Input\ResetFpgaImageAttributeRequest;
use Aws\Services\Ec2\Input\ResetImageAttributeRequest;
use Aws\Services\Ec2\Input\ResetInstanceAttributeRequest;
use Aws\Services\Ec2\Input\ResetNetworkInterfaceAttributeRequest;
use Aws\Services\Ec2\Input\ResetSnapshotAttributeRequest;
use Aws\Services\Ec2\Input\RestoreAddressToClassicRequest;
use Aws\Services\Ec2\Input\RestoreImageFromRecycleBinRequest;
use Aws\Services\Ec2\Input\RestoreManagedPrefixListVersionRequest;
use Aws\Services\Ec2\Input\RestoreSnapshotFromRecycleBinRequest;
use Aws\Services\Ec2\Input\RestoreSnapshotTierRequest;
use Aws\Services\Ec2\Input\RestoreVolumeFromRecycleBinRequest;
use Aws\Services\Ec2\Input\RevokeClientVpnIngressRequest;
use Aws\Services\Ec2\Input\RevokeSecurityGroupEgressRequest;
use Aws\Services\Ec2\Input\RevokeSecurityGroupIngressRequest;
use Aws\Services\Ec2\Input\RunInstancesRequest;
use Aws\Services\Ec2\Input\RunScheduledInstancesRequest;
use Aws\Services\Ec2\Input\SearchLocalGatewayRoutesRequest;
use Aws\Services\Ec2\Input\SearchTransitGatewayMulticastGroupsRequest;
use Aws\Services\Ec2\Input\SearchTransitGatewayRoutesRequest;
use Aws\Services\Ec2\Input\SendDiagnosticInterruptRequest;
use Aws\Services\Ec2\Input\StartDeclarativePoliciesReportRequest;
use Aws\Services\Ec2\Input\StartInstancesRequest;
use Aws\Services\Ec2\Input\StartNetworkInsightsAccessScopeAnalysisRequest;
use Aws\Services\Ec2\Input\StartNetworkInsightsAnalysisRequest;
use Aws\Services\Ec2\Input\StartVpcEndpointServicePrivateDnsVerificationRequest;
use Aws\Services\Ec2\Input\StopInstancesRequest;
use Aws\Services\Ec2\Input\TerminateClientVpnConnectionsRequest;
use Aws\Services\Ec2\Input\TerminateInstancesRequest;
use Aws\Services\Ec2\Input\UnassignIpv6AddressesRequest;
use Aws\Services\Ec2\Input\UnassignPrivateIpAddressesRequest;
use Aws\Services\Ec2\Input\UnassignPrivateNatGatewayAddressRequest;
use Aws\Services\Ec2\Input\UnlockSnapshotRequest;
use Aws\Services\Ec2\Input\UnmonitorInstancesRequest;
use Aws\Services\Ec2\Input\UpdateCapacityManagerMonitoredTagKeysRequest;
use Aws\Services\Ec2\Input\UpdateCapacityManagerOrganizationsAccessRequest;
use Aws\Services\Ec2\Input\UpdateInterruptibleCapacityReservationAllocationRequest;
use Aws\Services\Ec2\Input\UpdateSecurityGroupRuleDescriptionsEgressRequest;
use Aws\Services\Ec2\Input\UpdateSecurityGroupRuleDescriptionsIngressRequest;
use Aws\Services\Ec2\Input\ValidateSecurityGroupQuotasForInterfaceRequest;
use Aws\Services\Ec2\Input\WithdrawByoipCidrRequest;
use Aws\Services\Ec2\Operation\AcceptAddressTransferOperation;
use Aws\Services\Ec2\Operation\AcceptCapacityReservationBillingOwnershipOperation;
use Aws\Services\Ec2\Operation\AcceptReservedInstancesExchangeQuoteOperation;
use Aws\Services\Ec2\Operation\AcceptTransitGatewayClientVpnAttachmentOperation;
use Aws\Services\Ec2\Operation\AcceptTransitGatewayMulticastDomainAssociationsOperation;
use Aws\Services\Ec2\Operation\AcceptTransitGatewayPeeringAttachmentOperation;
use Aws\Services\Ec2\Operation\AcceptTransitGatewayVpcAttachmentOperation;
use Aws\Services\Ec2\Operation\AcceptVpcEndpointConnectionsOperation;
use Aws\Services\Ec2\Operation\AcceptVpcPeeringConnectionOperation;
use Aws\Services\Ec2\Operation\AdvertiseByoipCidrOperation;
use Aws\Services\Ec2\Operation\AllocateAddressOperation;
use Aws\Services\Ec2\Operation\AllocateHostsOperation;
use Aws\Services\Ec2\Operation\AllocateIpamPoolCidrOperation;
use Aws\Services\Ec2\Operation\ApplySecurityGroupsToClientVpnTargetNetworkOperation;
use Aws\Services\Ec2\Operation\AssignIpv6AddressesOperation;
use Aws\Services\Ec2\Operation\AssignPrivateIpAddressesOperation;
use Aws\Services\Ec2\Operation\AssignPrivateNatGatewayAddressOperation;
use Aws\Services\Ec2\Operation\AssociateAddressOperation;
use Aws\Services\Ec2\Operation\AssociateApplicationStatusCheckOperation;
use Aws\Services\Ec2\Operation\AssociateCapacityReservationBillingOwnerOperation;
use Aws\Services\Ec2\Operation\AssociateClientVpnTargetNetworkOperation;
use Aws\Services\Ec2\Operation\AssociateDhcpOptionsOperation;
use Aws\Services\Ec2\Operation\AssociateEnclaveCertificateIamRoleOperation;
use Aws\Services\Ec2\Operation\AssociateIamInstanceProfileOperation;
use Aws\Services\Ec2\Operation\AssociateInstanceEventWindowOperation;
use Aws\Services\Ec2\Operation\AssociateIpamByoasnOperation;
use Aws\Services\Ec2\Operation\AssociateIpamResourceDiscoveryOperation;
use Aws\Services\Ec2\Operation\AssociateKmsKeyIdOperation;
use Aws\Services\Ec2\Operation\AssociateNatGatewayAddressOperation;
use Aws\Services\Ec2\Operation\AssociateNetworkingFlexCostAllocationPolicyOperation;
use Aws\Services\Ec2\Operation\AssociateRouteServerOperation;
use Aws\Services\Ec2\Operation\AssociateRouteTableOperation;
use Aws\Services\Ec2\Operation\AssociateSecurityGroupVpcOperation;
use Aws\Services\Ec2\Operation\AssociateSubnetCidrBlockOperation;
use Aws\Services\Ec2\Operation\AssociateTransitGatewayMulticastDomainOperation;
use Aws\Services\Ec2\Operation\AssociateTransitGatewayPolicyTableOperation;
use Aws\Services\Ec2\Operation\AssociateTransitGatewayRouteTableOperation;
use Aws\Services\Ec2\Operation\AssociateTrunkInterfaceOperation;
use Aws\Services\Ec2\Operation\AssociateVpcCidrBlockOperation;
use Aws\Services\Ec2\Operation\AttachClassicLinkVpcOperation;
use Aws\Services\Ec2\Operation\AttachImageWatermarkOperation;
use Aws\Services\Ec2\Operation\AttachInternetGatewayOperation;
use Aws\Services\Ec2\Operation\AttachNetworkInterfaceOperation;
use Aws\Services\Ec2\Operation\AttachVerifiedAccessTrustProviderOperation;
use Aws\Services\Ec2\Operation\AttachVolumeOperation;
use Aws\Services\Ec2\Operation\AttachVpnGatewayOperation;
use Aws\Services\Ec2\Operation\AuthorizeClientVpnIngressOperation;
use Aws\Services\Ec2\Operation\AuthorizeSecurityGroupEgressOperation;
use Aws\Services\Ec2\Operation\AuthorizeSecurityGroupIngressOperation;
use Aws\Services\Ec2\Operation\BatchModifyIpamRoutingPolicyRegistrationsOperation;
use Aws\Services\Ec2\Operation\BundleInstanceOperation;
use Aws\Services\Ec2\Operation\CancelBundleTaskOperation;
use Aws\Services\Ec2\Operation\CancelCapacityReservationFleetsOperation;
use Aws\Services\Ec2\Operation\CancelCapacityReservationOperation;
use Aws\Services\Ec2\Operation\CancelConversionTaskOperation;
use Aws\Services\Ec2\Operation\CancelDeclarativePoliciesReportOperation;
use Aws\Services\Ec2\Operation\CancelExportTaskOperation;
use Aws\Services\Ec2\Operation\CancelImageLaunchPermissionOperation;
use Aws\Services\Ec2\Operation\CancelImportTaskOperation;
use Aws\Services\Ec2\Operation\CancelReservedInstancesListingOperation;
use Aws\Services\Ec2\Operation\CancelSpotFleetRequestsOperation;
use Aws\Services\Ec2\Operation\CancelSpotInstanceRequestsOperation;
use Aws\Services\Ec2\Operation\ConfirmProductInstanceOperation;
use Aws\Services\Ec2\Operation\CopyFpgaImageOperation;
use Aws\Services\Ec2\Operation\CopyImageOperation;
use Aws\Services\Ec2\Operation\CopySnapshotOperation;
use Aws\Services\Ec2\Operation\CopyVolumesOperation;
use Aws\Services\Ec2\Operation\CreateApplicationStatusCheckOperation;
use Aws\Services\Ec2\Operation\CreateCapacityManagerDataExportOperation;
use Aws\Services\Ec2\Operation\CreateCapacityReservationBySplittingOperation;
use Aws\Services\Ec2\Operation\CreateCapacityReservationCancellationQuoteOperation;
use Aws\Services\Ec2\Operation\CreateCapacityReservationDateChangeQuoteOperation;
use Aws\Services\Ec2\Operation\CreateCapacityReservationFleetOperation;
use Aws\Services\Ec2\Operation\CreateCapacityReservationOperation;
use Aws\Services\Ec2\Operation\CreateCarrierGatewayOperation;
use Aws\Services\Ec2\Operation\CreateClientVpnEndpointOperation;
use Aws\Services\Ec2\Operation\CreateClientVpnRouteOperation;
use Aws\Services\Ec2\Operation\CreateCoipCidrOperation;
use Aws\Services\Ec2\Operation\CreateCoipPoolOperation;
use Aws\Services\Ec2\Operation\CreateCustomerGatewayOperation;
use Aws\Services\Ec2\Operation\CreateDefaultSubnetOperation;
use Aws\Services\Ec2\Operation\CreateDefaultVpcOperation;
use Aws\Services\Ec2\Operation\CreateDelegateMacVolumeOwnershipTaskOperation;
use Aws\Services\Ec2\Operation\CreateDhcpOptionsOperation;
use Aws\Services\Ec2\Operation\CreateEgressOnlyInternetGatewayOperation;
use Aws\Services\Ec2\Operation\CreateFleetOperation;
use Aws\Services\Ec2\Operation\CreateFlowLogsOperation;
use Aws\Services\Ec2\Operation\CreateFpgaImageOperation;
use Aws\Services\Ec2\Operation\CreateImageOperation;
use Aws\Services\Ec2\Operation\CreateImageUsageReportOperation;
use Aws\Services\Ec2\Operation\CreateInstanceConnectEndpointOperation;
use Aws\Services\Ec2\Operation\CreateInstanceEventWindowOperation;
use Aws\Services\Ec2\Operation\CreateInstanceExportTaskOperation;
use Aws\Services\Ec2\Operation\CreateInternetGatewayOperation;
use Aws\Services\Ec2\Operation\CreateInterruptibleCapacityReservationAllocationOperation;
use Aws\Services\Ec2\Operation\CreateIpamExternalResourceVerificationTokenOperation;
use Aws\Services\Ec2\Operation\CreateIpamInternetRegistryAssociationOperation;
use Aws\Services\Ec2\Operation\CreateIpamOperation;
use Aws\Services\Ec2\Operation\CreateIpamPolicyOperation;
use Aws\Services\Ec2\Operation\CreateIpamPoolOperation;
use Aws\Services\Ec2\Operation\CreateIpamPrefixListResolverOperation;
use Aws\Services\Ec2\Operation\CreateIpamPrefixListResolverTargetOperation;
use Aws\Services\Ec2\Operation\CreateIpamResourceDiscoveryOperation;
use Aws\Services\Ec2\Operation\CreateIpamRoutingPolicyRegistrationOperation;
use Aws\Services\Ec2\Operation\CreateIpamScopeOperation;
use Aws\Services\Ec2\Operation\CreateKeyPairOperation;
use Aws\Services\Ec2\Operation\CreateLaunchTemplateOperation;
use Aws\Services\Ec2\Operation\CreateLaunchTemplateVersionOperation;
use Aws\Services\Ec2\Operation\CreateLocalGatewayRouteOperation;
use Aws\Services\Ec2\Operation\CreateLocalGatewayRouteTableOperation;
use Aws\Services\Ec2\Operation\CreateLocalGatewayRouteTableVirtualInterfaceGroupAssociationOperation;
use Aws\Services\Ec2\Operation\CreateLocalGatewayRouteTableVpcAssociationOperation;
use Aws\Services\Ec2\Operation\CreateLocalGatewayVirtualInterfaceGroupOperation;
use Aws\Services\Ec2\Operation\CreateLocalGatewayVirtualInterfaceOperation;
use Aws\Services\Ec2\Operation\CreateMacSystemIntegrityProtectionModificationTaskOperation;
use Aws\Services\Ec2\Operation\CreateManagedPrefixListOperation;
use Aws\Services\Ec2\Operation\CreateMetricCategoryOperation;
use Aws\Services\Ec2\Operation\CreateNatGatewayOperation;
use Aws\Services\Ec2\Operation\CreateNetworkAclEntryOperation;
use Aws\Services\Ec2\Operation\CreateNetworkAclOperation;
use Aws\Services\Ec2\Operation\CreateNetworkInsightsAccessScopeOperation;
use Aws\Services\Ec2\Operation\CreateNetworkInsightsPathOperation;
use Aws\Services\Ec2\Operation\CreateNetworkInterfaceOperation;
use Aws\Services\Ec2\Operation\CreateNetworkInterfacePermissionOperation;
use Aws\Services\Ec2\Operation\CreateNetworkingFlexCostAllocationPolicyOperation;
use Aws\Services\Ec2\Operation\CreatePlacementGroupOperation;
use Aws\Services\Ec2\Operation\CreatePublicIpv4PoolOperation;
use Aws\Services\Ec2\Operation\CreateReplaceRootVolumeTaskOperation;
use Aws\Services\Ec2\Operation\CreateReservedInstancesListingOperation;
use Aws\Services\Ec2\Operation\CreateRestoreImageTaskOperation;
use Aws\Services\Ec2\Operation\CreateRouteOperation;
use Aws\Services\Ec2\Operation\CreateRouteServerEndpointOperation;
use Aws\Services\Ec2\Operation\CreateRouteServerOperation;
use Aws\Services\Ec2\Operation\CreateRouteServerPeerOperation;
use Aws\Services\Ec2\Operation\CreateRouteTableOperation;
use Aws\Services\Ec2\Operation\CreateSecondaryNetworkOperation;
use Aws\Services\Ec2\Operation\CreateSecondarySubnetOperation;
use Aws\Services\Ec2\Operation\CreateSecurityGroupOperation;
use Aws\Services\Ec2\Operation\CreateSnapshotOperation;
use Aws\Services\Ec2\Operation\CreateSnapshotsOperation;
use Aws\Services\Ec2\Operation\CreateSpotDatafeedSubscriptionOperation;
use Aws\Services\Ec2\Operation\CreateStoreImageTaskOperation;
use Aws\Services\Ec2\Operation\CreateSubnetCidrReservationOperation;
use Aws\Services\Ec2\Operation\CreateSubnetOperation;
use Aws\Services\Ec2\Operation\CreateTagsOperation;
use Aws\Services\Ec2\Operation\CreateTrafficMirrorFilterOperation;
use Aws\Services\Ec2\Operation\CreateTrafficMirrorFilterRuleOperation;
use Aws\Services\Ec2\Operation\CreateTrafficMirrorSessionOperation;
use Aws\Services\Ec2\Operation\CreateTrafficMirrorTargetOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayConnectOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayConnectPeerOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayMeteringPolicyEntryOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayMeteringPolicyOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayMulticastDomainOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayNetworkFunctionAttachmentOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayPeeringAttachmentOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayPolicyTableEntryOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayPolicyTableOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayPrefixListReferenceOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayRouteOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayRouteTableAnnouncementOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayRouteTableOperation;
use Aws\Services\Ec2\Operation\CreateTransitGatewayVpcAttachmentOperation;
use Aws\Services\Ec2\Operation\CreateVerifiedAccessEndpointOperation;
use Aws\Services\Ec2\Operation\CreateVerifiedAccessGroupOperation;
use Aws\Services\Ec2\Operation\CreateVerifiedAccessInstanceOperation;
use Aws\Services\Ec2\Operation\CreateVerifiedAccessTrustProviderOperation;
use Aws\Services\Ec2\Operation\CreateVolumeOperation;
use Aws\Services\Ec2\Operation\CreateVpcBlockPublicAccessExclusionOperation;
use Aws\Services\Ec2\Operation\CreateVpcEncryptionControlOperation;
use Aws\Services\Ec2\Operation\CreateVpcEndpointConnectionNotificationOperation;
use Aws\Services\Ec2\Operation\CreateVpcEndpointOperation;
use Aws\Services\Ec2\Operation\CreateVpcEndpointServiceConfigurationOperation;
use Aws\Services\Ec2\Operation\CreateVpcOperation;
use Aws\Services\Ec2\Operation\CreateVpcPeeringConnectionOperation;
use Aws\Services\Ec2\Operation\CreateVpnConcentratorOperation;
use Aws\Services\Ec2\Operation\CreateVpnConnectionOperation;
use Aws\Services\Ec2\Operation\CreateVpnConnectionRouteOperation;
use Aws\Services\Ec2\Operation\CreateVpnGatewayOperation;
use Aws\Services\Ec2\Operation\DeleteApplicationStatusCheckOperation;
use Aws\Services\Ec2\Operation\DeleteCapacityManagerDataExportOperation;
use Aws\Services\Ec2\Operation\DeleteCarrierGatewayOperation;
use Aws\Services\Ec2\Operation\DeleteClientVpnEndpointAuthorizationPolicyOperation;
use Aws\Services\Ec2\Operation\DeleteClientVpnEndpointOperation;
use Aws\Services\Ec2\Operation\DeleteClientVpnRouteOperation;
use Aws\Services\Ec2\Operation\DeleteCoipCidrOperation;
use Aws\Services\Ec2\Operation\DeleteCoipPoolOperation;
use Aws\Services\Ec2\Operation\DeleteCustomerGatewayOperation;
use Aws\Services\Ec2\Operation\DeleteDhcpOptionsOperation;
use Aws\Services\Ec2\Operation\DeleteEgressOnlyInternetGatewayOperation;
use Aws\Services\Ec2\Operation\DeleteFleetsOperation;
use Aws\Services\Ec2\Operation\DeleteFlowLogsOperation;
use Aws\Services\Ec2\Operation\DeleteFpgaImageOperation;
use Aws\Services\Ec2\Operation\DeleteImageUsageReportOperation;
use Aws\Services\Ec2\Operation\DeleteInstanceConnectEndpointOperation;
use Aws\Services\Ec2\Operation\DeleteInstanceEventWindowOperation;
use Aws\Services\Ec2\Operation\DeleteInternetGatewayOperation;
use Aws\Services\Ec2\Operation\DeleteIpamExternalResourceVerificationTokenOperation;
use Aws\Services\Ec2\Operation\DeleteIpamInternetRegistryAssociationOperation;
use Aws\Services\Ec2\Operation\DeleteIpamOperation;
use Aws\Services\Ec2\Operation\DeleteIpamPolicyOperation;
use Aws\Services\Ec2\Operation\DeleteIpamPoolOperation;
use Aws\Services\Ec2\Operation\DeleteIpamPrefixListResolverOperation;
use Aws\Services\Ec2\Operation\DeleteIpamPrefixListResolverTargetOperation;
use Aws\Services\Ec2\Operation\DeleteIpamResourceDiscoveryOperation;
use Aws\Services\Ec2\Operation\DeleteIpamRoutingPolicyRegistrationOperation;
use Aws\Services\Ec2\Operation\DeleteIpamScopeOperation;
use Aws\Services\Ec2\Operation\DeleteKeyPairOperation;
use Aws\Services\Ec2\Operation\DeleteLaunchTemplateOperation;
use Aws\Services\Ec2\Operation\DeleteLaunchTemplateVersionsOperation;
use Aws\Services\Ec2\Operation\DeleteLocalGatewayRouteOperation;
use Aws\Services\Ec2\Operation\DeleteLocalGatewayRouteTableOperation;
use Aws\Services\Ec2\Operation\DeleteLocalGatewayRouteTableVirtualInterfaceGroupAssociationOperation;
use Aws\Services\Ec2\Operation\DeleteLocalGatewayRouteTableVpcAssociationOperation;
use Aws\Services\Ec2\Operation\DeleteLocalGatewayVirtualInterfaceGroupOperation;
use Aws\Services\Ec2\Operation\DeleteLocalGatewayVirtualInterfaceOperation;
use Aws\Services\Ec2\Operation\DeleteManagedPrefixListOperation;
use Aws\Services\Ec2\Operation\DeleteMetricCategoryOperation;
use Aws\Services\Ec2\Operation\DeleteNatGatewayOperation;
use Aws\Services\Ec2\Operation\DeleteNetworkAclEntryOperation;
use Aws\Services\Ec2\Operation\DeleteNetworkAclOperation;
use Aws\Services\Ec2\Operation\DeleteNetworkInsightsAccessScopeAnalysisOperation;
use Aws\Services\Ec2\Operation\DeleteNetworkInsightsAccessScopeOperation;
use Aws\Services\Ec2\Operation\DeleteNetworkInsightsAnalysisOperation;
use Aws\Services\Ec2\Operation\DeleteNetworkInsightsPathOperation;
use Aws\Services\Ec2\Operation\DeleteNetworkInterfaceOperation;
use Aws\Services\Ec2\Operation\DeleteNetworkInterfacePermissionOperation;
use Aws\Services\Ec2\Operation\DeleteNetworkingFlexCostAllocationPoliciesOperation;
use Aws\Services\Ec2\Operation\DeletePlacementGroupOperation;
use Aws\Services\Ec2\Operation\DeletePublicIpv4PoolOperation;
use Aws\Services\Ec2\Operation\DeleteQueuedReservedInstancesOperation;
use Aws\Services\Ec2\Operation\DeleteRouteOperation;
use Aws\Services\Ec2\Operation\DeleteRouteServerEndpointOperation;
use Aws\Services\Ec2\Operation\DeleteRouteServerOperation;
use Aws\Services\Ec2\Operation\DeleteRouteServerPeerOperation;
use Aws\Services\Ec2\Operation\DeleteRouteTableOperation;
use Aws\Services\Ec2\Operation\DeleteSecondaryNetworkOperation;
use Aws\Services\Ec2\Operation\DeleteSecondarySubnetOperation;
use Aws\Services\Ec2\Operation\DeleteSecurityGroupOperation;
use Aws\Services\Ec2\Operation\DeleteSnapshotOperation;
use Aws\Services\Ec2\Operation\DeleteSpotDatafeedSubscriptionOperation;
use Aws\Services\Ec2\Operation\DeleteSubnetCidrReservationOperation;
use Aws\Services\Ec2\Operation\DeleteSubnetOperation;
use Aws\Services\Ec2\Operation\DeleteTagsOperation;
use Aws\Services\Ec2\Operation\DeleteTrafficMirrorFilterOperation;
use Aws\Services\Ec2\Operation\DeleteTrafficMirrorFilterRuleOperation;
use Aws\Services\Ec2\Operation\DeleteTrafficMirrorSessionOperation;
use Aws\Services\Ec2\Operation\DeleteTrafficMirrorTargetOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayClientVpnAttachmentOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayConnectOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayConnectPeerOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayMeteringPolicyEntryOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayMeteringPolicyOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayMulticastDomainOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayNetworkFunctionAttachmentOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayPeeringAttachmentOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayPolicyTableEntryOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayPolicyTableOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayPrefixListReferenceOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayRouteOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayRouteTableAnnouncementOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayRouteTableOperation;
use Aws\Services\Ec2\Operation\DeleteTransitGatewayVpcAttachmentOperation;
use Aws\Services\Ec2\Operation\DeleteVerifiedAccessEndpointOperation;
use Aws\Services\Ec2\Operation\DeleteVerifiedAccessGroupOperation;
use Aws\Services\Ec2\Operation\DeleteVerifiedAccessInstanceOperation;
use Aws\Services\Ec2\Operation\DeleteVerifiedAccessTrustProviderOperation;
use Aws\Services\Ec2\Operation\DeleteVolumeOperation;
use Aws\Services\Ec2\Operation\DeleteVpcBlockPublicAccessExclusionOperation;
use Aws\Services\Ec2\Operation\DeleteVpcEncryptionControlOperation;
use Aws\Services\Ec2\Operation\DeleteVpcEndpointConnectionNotificationsOperation;
use Aws\Services\Ec2\Operation\DeleteVpcEndpointServiceConfigurationsOperation;
use Aws\Services\Ec2\Operation\DeleteVpcEndpointsOperation;
use Aws\Services\Ec2\Operation\DeleteVpcOperation;
use Aws\Services\Ec2\Operation\DeleteVpcPeeringConnectionOperation;
use Aws\Services\Ec2\Operation\DeleteVpnConcentratorOperation;
use Aws\Services\Ec2\Operation\DeleteVpnConnectionOperation;
use Aws\Services\Ec2\Operation\DeleteVpnConnectionRouteOperation;
use Aws\Services\Ec2\Operation\DeleteVpnGatewayOperation;
use Aws\Services\Ec2\Operation\DeprovisionByoipCidrOperation;
use Aws\Services\Ec2\Operation\DeprovisionIpamByoasnOperation;
use Aws\Services\Ec2\Operation\DeprovisionIpamPoolCidrOperation;
use Aws\Services\Ec2\Operation\DeprovisionPublicIpv4PoolCidrOperation;
use Aws\Services\Ec2\Operation\DeregisterImageOperation;
use Aws\Services\Ec2\Operation\DeregisterInstanceEventNotificationAttributesOperation;
use Aws\Services\Ec2\Operation\DeregisterTransitGatewayMulticastGroupMembersOperation;
use Aws\Services\Ec2\Operation\DeregisterTransitGatewayMulticastGroupSourcesOperation;
use Aws\Services\Ec2\Operation\DescribeAccountAttributesOperation;
use Aws\Services\Ec2\Operation\DescribeAccountVpcEncryptionControlOperation;
use Aws\Services\Ec2\Operation\DescribeAddressTransfersOperation;
use Aws\Services\Ec2\Operation\DescribeAddressesAttributeOperation;
use Aws\Services\Ec2\Operation\DescribeAddressesOperation;
use Aws\Services\Ec2\Operation\DescribeAggregateIdFormatOperation;
use Aws\Services\Ec2\Operation\DescribeApplicationStatusCheckAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeApplicationStatusChecksOperation;
use Aws\Services\Ec2\Operation\DescribeApplicationStatusOperation;
use Aws\Services\Ec2\Operation\DescribeAvailabilityZonesOperation;
use Aws\Services\Ec2\Operation\DescribeAwsNetworkPerformanceMetricSubscriptionsOperation;
use Aws\Services\Ec2\Operation\DescribeBundleTasksOperation;
use Aws\Services\Ec2\Operation\DescribeByoipCidrsOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityBlockExtensionHistoryOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityBlockExtensionOfferingsOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityBlockOfferingsOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityBlockStatusOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityBlocksOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityManagerDataExportsOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityReservationBillingRequestsOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityReservationCancellationQuotesOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityReservationDateChangeQuotesOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityReservationFleetsOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityReservationTopologyOperation;
use Aws\Services\Ec2\Operation\DescribeCapacityReservationsOperation;
use Aws\Services\Ec2\Operation\DescribeCarrierGatewaysOperation;
use Aws\Services\Ec2\Operation\DescribeClassicLinkInstancesOperation;
use Aws\Services\Ec2\Operation\DescribeClientVpnAuthorizationRulesOperation;
use Aws\Services\Ec2\Operation\DescribeClientVpnConnectionsOperation;
use Aws\Services\Ec2\Operation\DescribeClientVpnEndpointsOperation;
use Aws\Services\Ec2\Operation\DescribeClientVpnRoutesOperation;
use Aws\Services\Ec2\Operation\DescribeClientVpnTargetNetworksOperation;
use Aws\Services\Ec2\Operation\DescribeCoipPoolsOperation;
use Aws\Services\Ec2\Operation\DescribeConversionTasksOperation;
use Aws\Services\Ec2\Operation\DescribeCustomerGatewaysOperation;
use Aws\Services\Ec2\Operation\DescribeDeclarativePoliciesReportsOperation;
use Aws\Services\Ec2\Operation\DescribeDhcpOptionsOperation;
use Aws\Services\Ec2\Operation\DescribeEgressOnlyInternetGatewaysOperation;
use Aws\Services\Ec2\Operation\DescribeElasticGpusOperation;
use Aws\Services\Ec2\Operation\DescribeExportImageTasksOperation;
use Aws\Services\Ec2\Operation\DescribeExportTasksOperation;
use Aws\Services\Ec2\Operation\DescribeFastLaunchImagesOperation;
use Aws\Services\Ec2\Operation\DescribeFastSnapshotRestoresOperation;
use Aws\Services\Ec2\Operation\DescribeFleetHistoryOperation;
use Aws\Services\Ec2\Operation\DescribeFleetInstancesOperation;
use Aws\Services\Ec2\Operation\DescribeFleetsOperation;
use Aws\Services\Ec2\Operation\DescribeFlowLogsOperation;
use Aws\Services\Ec2\Operation\DescribeFpgaImageAttributeOperation;
use Aws\Services\Ec2\Operation\DescribeFpgaImagesOperation;
use Aws\Services\Ec2\Operation\DescribeHostReservationOfferingsOperation;
use Aws\Services\Ec2\Operation\DescribeHostReservationsOperation;
use Aws\Services\Ec2\Operation\DescribeHostsOperation;
use Aws\Services\Ec2\Operation\DescribeIamInstanceProfileAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeIdFormatOperation;
use Aws\Services\Ec2\Operation\DescribeIdentityIdFormatOperation;
use Aws\Services\Ec2\Operation\DescribeImageAttributeOperation;
use Aws\Services\Ec2\Operation\DescribeImageReferencesOperation;
use Aws\Services\Ec2\Operation\DescribeImageUsageReportEntriesOperation;
use Aws\Services\Ec2\Operation\DescribeImageUsageReportsOperation;
use Aws\Services\Ec2\Operation\DescribeImagesOperation;
use Aws\Services\Ec2\Operation\DescribeImportImageTasksOperation;
use Aws\Services\Ec2\Operation\DescribeImportSnapshotTasksOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceAttributeOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceConnectEndpointsOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceCreditSpecificationsOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceEventNotificationAttributesOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceEventWindowsOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceImageMetadataOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceSqlHaHistoryStatesOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceSqlHaStatesOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceStatusOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceTopologyOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceTypeOfferingsOperation;
use Aws\Services\Ec2\Operation\DescribeInstanceTypesOperation;
use Aws\Services\Ec2\Operation\DescribeInstancesOperation;
use Aws\Services\Ec2\Operation\DescribeInternetGatewaysOperation;
use Aws\Services\Ec2\Operation\DescribeIpamByoasnOperation;
use Aws\Services\Ec2\Operation\DescribeIpamExternalResourceVerificationTokensOperation;
use Aws\Services\Ec2\Operation\DescribeIpamInternetRegistryAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeIpamPoliciesOperation;
use Aws\Services\Ec2\Operation\DescribeIpamPoolAllocationsOperation;
use Aws\Services\Ec2\Operation\DescribeIpamPoolsOperation;
use Aws\Services\Ec2\Operation\DescribeIpamPrefixListResolverTargetsOperation;
use Aws\Services\Ec2\Operation\DescribeIpamPrefixListResolversOperation;
use Aws\Services\Ec2\Operation\DescribeIpamResourceDiscoveriesOperation;
use Aws\Services\Ec2\Operation\DescribeIpamResourceDiscoveryAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeIpamScopesOperation;
use Aws\Services\Ec2\Operation\DescribeIpamsOperation;
use Aws\Services\Ec2\Operation\DescribeIpv6PoolsOperation;
use Aws\Services\Ec2\Operation\DescribeKeyPairsOperation;
use Aws\Services\Ec2\Operation\DescribeLaunchTemplateVersionsOperation;
use Aws\Services\Ec2\Operation\DescribeLaunchTemplatesOperation;
use Aws\Services\Ec2\Operation\DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeLocalGatewayRouteTableVpcAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeLocalGatewayRouteTablesOperation;
use Aws\Services\Ec2\Operation\DescribeLocalGatewayVirtualInterfaceGroupsOperation;
use Aws\Services\Ec2\Operation\DescribeLocalGatewayVirtualInterfacesOperation;
use Aws\Services\Ec2\Operation\DescribeLocalGatewaysOperation;
use Aws\Services\Ec2\Operation\DescribeLockedSnapshotsOperation;
use Aws\Services\Ec2\Operation\DescribeMacHostsOperation;
use Aws\Services\Ec2\Operation\DescribeMacModificationTasksOperation;
use Aws\Services\Ec2\Operation\DescribeManagedPrefixListsOperation;
use Aws\Services\Ec2\Operation\DescribeMetricCategoriesOperation;
use Aws\Services\Ec2\Operation\DescribeMovingAddressesOperation;
use Aws\Services\Ec2\Operation\DescribeNatGatewaysOperation;
use Aws\Services\Ec2\Operation\DescribeNetworkAclsOperation;
use Aws\Services\Ec2\Operation\DescribeNetworkInsightsAccessScopeAnalysesOperation;
use Aws\Services\Ec2\Operation\DescribeNetworkInsightsAccessScopesOperation;
use Aws\Services\Ec2\Operation\DescribeNetworkInsightsAnalysesOperation;
use Aws\Services\Ec2\Operation\DescribeNetworkInsightsPathsOperation;
use Aws\Services\Ec2\Operation\DescribeNetworkInterfaceAttributeOperation;
use Aws\Services\Ec2\Operation\DescribeNetworkInterfacePermissionsOperation;
use Aws\Services\Ec2\Operation\DescribeNetworkInterfacesOperation;
use Aws\Services\Ec2\Operation\DescribeNetworkingFlexCostAllocationPoliciesOperation;
use Aws\Services\Ec2\Operation\DescribeNetworkingFlexCostAllocationPolicyAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeOutpostLagsOperation;
use Aws\Services\Ec2\Operation\DescribePlacementGroupsOperation;
use Aws\Services\Ec2\Operation\DescribePrefixListsOperation;
use Aws\Services\Ec2\Operation\DescribePrincipalIdFormatOperation;
use Aws\Services\Ec2\Operation\DescribePublicIpv4PoolsOperation;
use Aws\Services\Ec2\Operation\DescribeRegionsOperation;
use Aws\Services\Ec2\Operation\DescribeReplaceRootVolumeTasksOperation;
use Aws\Services\Ec2\Operation\DescribeReservedInstancesListingsOperation;
use Aws\Services\Ec2\Operation\DescribeReservedInstancesModificationsOperation;
use Aws\Services\Ec2\Operation\DescribeReservedInstancesOfferingsOperation;
use Aws\Services\Ec2\Operation\DescribeReservedInstancesOperation;
use Aws\Services\Ec2\Operation\DescribeRouteServerEndpointsOperation;
use Aws\Services\Ec2\Operation\DescribeRouteServerPeersOperation;
use Aws\Services\Ec2\Operation\DescribeRouteServersOperation;
use Aws\Services\Ec2\Operation\DescribeRouteTablesOperation;
use Aws\Services\Ec2\Operation\DescribeScheduledInstanceAvailabilityOperation;
use Aws\Services\Ec2\Operation\DescribeScheduledInstancesOperation;
use Aws\Services\Ec2\Operation\DescribeSecondaryInterfacesOperation;
use Aws\Services\Ec2\Operation\DescribeSecondaryNetworksOperation;
use Aws\Services\Ec2\Operation\DescribeSecondarySubnetsOperation;
use Aws\Services\Ec2\Operation\DescribeSecurityGroupReferencesOperation;
use Aws\Services\Ec2\Operation\DescribeSecurityGroupRulesOperation;
use Aws\Services\Ec2\Operation\DescribeSecurityGroupVpcAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeSecurityGroupsOperation;
use Aws\Services\Ec2\Operation\DescribeServiceLinkVirtualInterfacesOperation;
use Aws\Services\Ec2\Operation\DescribeSnapshotAttributeOperation;
use Aws\Services\Ec2\Operation\DescribeSnapshotTierStatusOperation;
use Aws\Services\Ec2\Operation\DescribeSnapshotsOperation;
use Aws\Services\Ec2\Operation\DescribeSpotDatafeedSubscriptionOperation;
use Aws\Services\Ec2\Operation\DescribeSpotFleetInstancesOperation;
use Aws\Services\Ec2\Operation\DescribeSpotFleetRequestHistoryOperation;
use Aws\Services\Ec2\Operation\DescribeSpotFleetRequestsOperation;
use Aws\Services\Ec2\Operation\DescribeSpotInstanceRequestsOperation;
use Aws\Services\Ec2\Operation\DescribeSpotPriceHistoryOperation;
use Aws\Services\Ec2\Operation\DescribeStaleSecurityGroupsOperation;
use Aws\Services\Ec2\Operation\DescribeStoreImageTasksOperation;
use Aws\Services\Ec2\Operation\DescribeSubnetsOperation;
use Aws\Services\Ec2\Operation\DescribeTagsOperation;
use Aws\Services\Ec2\Operation\DescribeTrafficMirrorFilterRulesOperation;
use Aws\Services\Ec2\Operation\DescribeTrafficMirrorFiltersOperation;
use Aws\Services\Ec2\Operation\DescribeTrafficMirrorSessionsOperation;
use Aws\Services\Ec2\Operation\DescribeTrafficMirrorTargetsOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewayAttachmentsOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewayConnectPeersOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewayConnectsOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewayMeteringPoliciesOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewayMulticastDomainsOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewayNetworkFunctionAttachmentsOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewayPeeringAttachmentsOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewayPolicyTablesOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewayRouteTableAnnouncementsOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewayRouteTablesOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewayVpcAttachmentsOperation;
use Aws\Services\Ec2\Operation\DescribeTransitGatewaysOperation;
use Aws\Services\Ec2\Operation\DescribeTrunkInterfaceAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeVerifiedAccessEndpointsOperation;
use Aws\Services\Ec2\Operation\DescribeVerifiedAccessGroupsOperation;
use Aws\Services\Ec2\Operation\DescribeVerifiedAccessInstanceLoggingConfigurationsOperation;
use Aws\Services\Ec2\Operation\DescribeVerifiedAccessInstancesOperation;
use Aws\Services\Ec2\Operation\DescribeVerifiedAccessTrustProvidersOperation;
use Aws\Services\Ec2\Operation\DescribeVolumeAttributeOperation;
use Aws\Services\Ec2\Operation\DescribeVolumeStatusOperation;
use Aws\Services\Ec2\Operation\DescribeVolumesModificationsOperation;
use Aws\Services\Ec2\Operation\DescribeVolumesOperation;
use Aws\Services\Ec2\Operation\DescribeVpcAttributeOperation;
use Aws\Services\Ec2\Operation\DescribeVpcBlockPublicAccessExclusionsOperation;
use Aws\Services\Ec2\Operation\DescribeVpcBlockPublicAccessOptionsOperation;
use Aws\Services\Ec2\Operation\DescribeVpcClassicLinkDnsSupportOperation;
use Aws\Services\Ec2\Operation\DescribeVpcClassicLinkOperation;
use Aws\Services\Ec2\Operation\DescribeVpcEncryptionControlsOperation;
use Aws\Services\Ec2\Operation\DescribeVpcEndpointAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeVpcEndpointConnectionNotificationsOperation;
use Aws\Services\Ec2\Operation\DescribeVpcEndpointConnectionsOperation;
use Aws\Services\Ec2\Operation\DescribeVpcEndpointServiceConfigurationsOperation;
use Aws\Services\Ec2\Operation\DescribeVpcEndpointServicePermissionsOperation;
use Aws\Services\Ec2\Operation\DescribeVpcEndpointServicesOperation;
use Aws\Services\Ec2\Operation\DescribeVpcEndpointsOperation;
use Aws\Services\Ec2\Operation\DescribeVpcPeeringConnectionsOperation;
use Aws\Services\Ec2\Operation\DescribeVpcsOperation;
use Aws\Services\Ec2\Operation\DescribeVpnConcentratorsOperation;
use Aws\Services\Ec2\Operation\DescribeVpnConnectionsOperation;
use Aws\Services\Ec2\Operation\DescribeVpnGatewaysOperation;
use Aws\Services\Ec2\Operation\DetachClassicLinkVpcOperation;
use Aws\Services\Ec2\Operation\DetachImageWatermarkOperation;
use Aws\Services\Ec2\Operation\DetachInternetGatewayOperation;
use Aws\Services\Ec2\Operation\DetachNetworkInterfaceOperation;
use Aws\Services\Ec2\Operation\DetachVerifiedAccessTrustProviderOperation;
use Aws\Services\Ec2\Operation\DetachVolumeOperation;
use Aws\Services\Ec2\Operation\DetachVpnGatewayOperation;
use Aws\Services\Ec2\Operation\DisableAddressTransferOperation;
use Aws\Services\Ec2\Operation\DisableAllowedImagesSettingsOperation;
use Aws\Services\Ec2\Operation\DisableApplicationStatusCheckSuppressionOperation;
use Aws\Services\Ec2\Operation\DisableAwsNetworkPerformanceMetricSubscriptionOperation;
use Aws\Services\Ec2\Operation\DisableCapacityManagerOperation;
use Aws\Services\Ec2\Operation\DisableEbsEncryptionByDefaultOperation;
use Aws\Services\Ec2\Operation\DisableFastLaunchOperation;
use Aws\Services\Ec2\Operation\DisableFastSnapshotRestoresOperation;
use Aws\Services\Ec2\Operation\DisableImageBlockPublicAccessOperation;
use Aws\Services\Ec2\Operation\DisableImageDeprecationOperation;
use Aws\Services\Ec2\Operation\DisableImageDeregistrationProtectionOperation;
use Aws\Services\Ec2\Operation\DisableImageOperation;
use Aws\Services\Ec2\Operation\DisableInstanceSqlHaStandbyDetectionsOperation;
use Aws\Services\Ec2\Operation\DisableIpamOrganizationAdminAccountOperation;
use Aws\Services\Ec2\Operation\DisableIpamPolicyOperation;
use Aws\Services\Ec2\Operation\DisableRouteServerPropagationOperation;
use Aws\Services\Ec2\Operation\DisableSerialConsoleAccessOperation;
use Aws\Services\Ec2\Operation\DisableSnapshotBlockPublicAccessOperation;
use Aws\Services\Ec2\Operation\DisableTransitGatewayRouteTablePropagationOperation;
use Aws\Services\Ec2\Operation\DisableVgwRoutePropagationOperation;
use Aws\Services\Ec2\Operation\DisableVpcClassicLinkDnsSupportOperation;
use Aws\Services\Ec2\Operation\DisableVpcClassicLinkOperation;
use Aws\Services\Ec2\Operation\DisassociateAddressOperation;
use Aws\Services\Ec2\Operation\DisassociateApplicationStatusCheckOperation;
use Aws\Services\Ec2\Operation\DisassociateCapacityReservationBillingOwnerOperation;
use Aws\Services\Ec2\Operation\DisassociateClientVpnTargetNetworkOperation;
use Aws\Services\Ec2\Operation\DisassociateEnclaveCertificateIamRoleOperation;
use Aws\Services\Ec2\Operation\DisassociateIamInstanceProfileOperation;
use Aws\Services\Ec2\Operation\DisassociateInstanceEventWindowOperation;
use Aws\Services\Ec2\Operation\DisassociateIpamByoasnOperation;
use Aws\Services\Ec2\Operation\DisassociateIpamResourceDiscoveryOperation;
use Aws\Services\Ec2\Operation\DisassociateKmsKeyIdOperation;
use Aws\Services\Ec2\Operation\DisassociateNatGatewayAddressOperation;
use Aws\Services\Ec2\Operation\DisassociateNetworkingFlexCostAllocationPolicyOperation;
use Aws\Services\Ec2\Operation\DisassociateRouteServerOperation;
use Aws\Services\Ec2\Operation\DisassociateRouteTableOperation;
use Aws\Services\Ec2\Operation\DisassociateSecurityGroupVpcOperation;
use Aws\Services\Ec2\Operation\DisassociateSubnetCidrBlockOperation;
use Aws\Services\Ec2\Operation\DisassociateTransitGatewayMulticastDomainOperation;
use Aws\Services\Ec2\Operation\DisassociateTransitGatewayPolicyTableOperation;
use Aws\Services\Ec2\Operation\DisassociateTransitGatewayRouteTableOperation;
use Aws\Services\Ec2\Operation\DisassociateTrunkInterfaceOperation;
use Aws\Services\Ec2\Operation\DisassociateVpcCidrBlockOperation;
use Aws\Services\Ec2\Operation\EnableAddressTransferOperation;
use Aws\Services\Ec2\Operation\EnableAllowedImagesSettingsOperation;
use Aws\Services\Ec2\Operation\EnableApplicationStatusCheckSuppressionOperation;
use Aws\Services\Ec2\Operation\EnableAwsNetworkPerformanceMetricSubscriptionOperation;
use Aws\Services\Ec2\Operation\EnableCapacityManagerOperation;
use Aws\Services\Ec2\Operation\EnableEbsEncryptionByDefaultOperation;
use Aws\Services\Ec2\Operation\EnableFastLaunchOperation;
use Aws\Services\Ec2\Operation\EnableFastSnapshotRestoresOperation;
use Aws\Services\Ec2\Operation\EnableImageBlockPublicAccessOperation;
use Aws\Services\Ec2\Operation\EnableImageDeprecationOperation;
use Aws\Services\Ec2\Operation\EnableImageDeregistrationProtectionOperation;
use Aws\Services\Ec2\Operation\EnableImageOperation;
use Aws\Services\Ec2\Operation\EnableInstanceSqlHaStandbyDetectionsOperation;
use Aws\Services\Ec2\Operation\EnableIpamInternetRegistryAssociationOperation;
use Aws\Services\Ec2\Operation\EnableIpamOrganizationAdminAccountOperation;
use Aws\Services\Ec2\Operation\EnableIpamPolicyOperation;
use Aws\Services\Ec2\Operation\EnableReachabilityAnalyzerOrganizationSharingOperation;
use Aws\Services\Ec2\Operation\EnableRouteServerPropagationOperation;
use Aws\Services\Ec2\Operation\EnableSerialConsoleAccessOperation;
use Aws\Services\Ec2\Operation\EnableSnapshotBlockPublicAccessOperation;
use Aws\Services\Ec2\Operation\EnableTransitGatewayRouteTablePropagationOperation;
use Aws\Services\Ec2\Operation\EnableVgwRoutePropagationOperation;
use Aws\Services\Ec2\Operation\EnableVolumeIOOperation;
use Aws\Services\Ec2\Operation\EnableVpcClassicLinkDnsSupportOperation;
use Aws\Services\Ec2\Operation\EnableVpcClassicLinkOperation;
use Aws\Services\Ec2\Operation\ExportClientVpnClientCertificateRevocationListOperation;
use Aws\Services\Ec2\Operation\ExportClientVpnClientConfigurationOperation;
use Aws\Services\Ec2\Operation\ExportImageOperation;
use Aws\Services\Ec2\Operation\ExportTransitGatewayRoutesOperation;
use Aws\Services\Ec2\Operation\ExportVerifiedAccessInstanceClientConfigurationOperation;
use Aws\Services\Ec2\Operation\GetActiveVpnTunnelStatusOperation;
use Aws\Services\Ec2\Operation\GetAllowedImagesSettingsOperation;
use Aws\Services\Ec2\Operation\GetAssociatedEnclaveCertificateIamRolesOperation;
use Aws\Services\Ec2\Operation\GetAssociatedIpv6PoolCidrsOperation;
use Aws\Services\Ec2\Operation\GetAwsNetworkPerformanceDataOperation;
use Aws\Services\Ec2\Operation\GetCapacityManagerAttributesOperation;
use Aws\Services\Ec2\Operation\GetCapacityManagerMetricDataOperation;
use Aws\Services\Ec2\Operation\GetCapacityManagerMetricDimensionsOperation;
use Aws\Services\Ec2\Operation\GetCapacityManagerMonitoredTagKeysOperation;
use Aws\Services\Ec2\Operation\GetCapacityManagerSupportabilityScoresOperation;
use Aws\Services\Ec2\Operation\GetCapacityReservationUsageOperation;
use Aws\Services\Ec2\Operation\GetClientVpnEndpointAuthorizationPolicyOperation;
use Aws\Services\Ec2\Operation\GetCoipPoolUsageOperation;
use Aws\Services\Ec2\Operation\GetConsoleOutputOperation;
use Aws\Services\Ec2\Operation\GetConsoleScreenshotOperation;
use Aws\Services\Ec2\Operation\GetDeclarativePoliciesReportSummaryOperation;
use Aws\Services\Ec2\Operation\GetDefaultCreditSpecificationOperation;
use Aws\Services\Ec2\Operation\GetEbsDefaultKmsKeyIdOperation;
use Aws\Services\Ec2\Operation\GetEbsEncryptionByDefaultOperation;
use Aws\Services\Ec2\Operation\GetEnabledIpamPolicyOperation;
use Aws\Services\Ec2\Operation\GetFlowLogsIntegrationTemplateOperation;
use Aws\Services\Ec2\Operation\GetGroupsForCapacityReservationOperation;
use Aws\Services\Ec2\Operation\GetHostReservationPurchasePreviewOperation;
use Aws\Services\Ec2\Operation\GetImageAncestryOperation;
use Aws\Services\Ec2\Operation\GetImageBlockPublicAccessStateOperation;
use Aws\Services\Ec2\Operation\GetImageFindingsOperation;
use Aws\Services\Ec2\Operation\GetInstanceMetadataDefaultsOperation;
use Aws\Services\Ec2\Operation\GetInstanceTpmEkPubOperation;
use Aws\Services\Ec2\Operation\GetInstanceTypesFromInstanceRequirementsOperation;
use Aws\Services\Ec2\Operation\GetInstanceUefiDataOperation;
use Aws\Services\Ec2\Operation\GetIpamAddressHistoryOperation;
use Aws\Services\Ec2\Operation\GetIpamDiscoveredAccountsOperation;
use Aws\Services\Ec2\Operation\GetIpamDiscoveredPublicAddressesOperation;
use Aws\Services\Ec2\Operation\GetIpamDiscoveredResourceCidrsOperation;
use Aws\Services\Ec2\Operation\GetIpamDiscoveredRoutesOperation;
use Aws\Services\Ec2\Operation\GetIpamInternetRegistryAssociationAsnsOperation;
use Aws\Services\Ec2\Operation\GetIpamInternetRegistryAssociationCidrsOperation;
use Aws\Services\Ec2\Operation\GetIpamPolicyAllocationRulesOperation;
use Aws\Services\Ec2\Operation\GetIpamPolicyOrganizationTargetsOperation;
use Aws\Services\Ec2\Operation\GetIpamPoolAllocationsOperation;
use Aws\Services\Ec2\Operation\GetIpamPoolCidrsOperation;
use Aws\Services\Ec2\Operation\GetIpamPrefixListResolverRulesOperation;
use Aws\Services\Ec2\Operation\GetIpamPrefixListResolverVersionEntriesOperation;
use Aws\Services\Ec2\Operation\GetIpamPrefixListResolverVersionsOperation;
use Aws\Services\Ec2\Operation\GetIpamResourceCidrsOperation;
use Aws\Services\Ec2\Operation\GetIpamRouteOriginAuthorizationsOperation;
use Aws\Services\Ec2\Operation\GetIpamRouteProtectionFindingsOperation;
use Aws\Services\Ec2\Operation\GetIpamRoutingPolicyRegistrationDeltasOperation;
use Aws\Services\Ec2\Operation\GetIpamRoutingPolicyRegistrationsOperation;
use Aws\Services\Ec2\Operation\GetLaunchTemplateDataOperation;
use Aws\Services\Ec2\Operation\GetManagedPrefixListAssociationsOperation;
use Aws\Services\Ec2\Operation\GetManagedPrefixListEntriesOperation;
use Aws\Services\Ec2\Operation\GetManagedResourceVisibilityOperation;
use Aws\Services\Ec2\Operation\GetNetworkInsightsAccessScopeAnalysisFindingsOperation;
use Aws\Services\Ec2\Operation\GetNetworkInsightsAccessScopeContentOperation;
use Aws\Services\Ec2\Operation\GetNetworkingFlexCostAllocationPolicyVersionsOperation;
use Aws\Services\Ec2\Operation\GetPasswordDataOperation;
use Aws\Services\Ec2\Operation\GetReservedInstancesExchangeQuoteOperation;
use Aws\Services\Ec2\Operation\GetRouteServerAssociationsOperation;
use Aws\Services\Ec2\Operation\GetRouteServerPropagationsOperation;
use Aws\Services\Ec2\Operation\GetRouteServerRoutingDatabaseOperation;
use Aws\Services\Ec2\Operation\GetSecurityGroupsForVpcOperation;
use Aws\Services\Ec2\Operation\GetSerialConsoleAccessStatusOperation;
use Aws\Services\Ec2\Operation\GetSnapshotBlockPublicAccessStateOperation;
use Aws\Services\Ec2\Operation\GetSpotPlacementScoresOperation;
use Aws\Services\Ec2\Operation\GetSubnetCidrReservationsOperation;
use Aws\Services\Ec2\Operation\GetTransitGatewayAttachmentNatConfigurationOperation;
use Aws\Services\Ec2\Operation\GetTransitGatewayAttachmentPropagationsOperation;
use Aws\Services\Ec2\Operation\GetTransitGatewayMeteringPolicyEntriesOperation;
use Aws\Services\Ec2\Operation\GetTransitGatewayMulticastDomainAssociationsOperation;
use Aws\Services\Ec2\Operation\GetTransitGatewayPolicyTableAssociationsOperation;
use Aws\Services\Ec2\Operation\GetTransitGatewayPolicyTableEntriesOperation;
use Aws\Services\Ec2\Operation\GetTransitGatewayPrefixListReferencesOperation;
use Aws\Services\Ec2\Operation\GetTransitGatewayRouteTableAssociationsOperation;
use Aws\Services\Ec2\Operation\GetTransitGatewayRouteTablePropagationsOperation;
use Aws\Services\Ec2\Operation\GetVerifiedAccessEndpointPolicyOperation;
use Aws\Services\Ec2\Operation\GetVerifiedAccessEndpointTargetsOperation;
use Aws\Services\Ec2\Operation\GetVerifiedAccessGroupPolicyOperation;
use Aws\Services\Ec2\Operation\GetVpcResourcesBlockingEncryptionEnforcementOperation;
use Aws\Services\Ec2\Operation\GetVpnConnectionDeviceSampleConfigurationOperation;
use Aws\Services\Ec2\Operation\GetVpnConnectionDeviceTypesOperation;
use Aws\Services\Ec2\Operation\GetVpnTunnelReplacementStatusOperation;
use Aws\Services\Ec2\Operation\ImportClientVpnClientCertificateRevocationListOperation;
use Aws\Services\Ec2\Operation\ImportImageOperation;
use Aws\Services\Ec2\Operation\ImportInstanceOperation;
use Aws\Services\Ec2\Operation\ImportKeyPairOperation;
use Aws\Services\Ec2\Operation\ImportSnapshotOperation;
use Aws\Services\Ec2\Operation\ImportVolumeOperation;
use Aws\Services\Ec2\Operation\ListImagesInRecycleBinOperation;
use Aws\Services\Ec2\Operation\ListSnapshotsInRecycleBinOperation;
use Aws\Services\Ec2\Operation\ListVolumesInRecycleBinOperation;
use Aws\Services\Ec2\Operation\LockSnapshotOperation;
use Aws\Services\Ec2\Operation\ModifyAccountVpcEncryptionControlOperation;
use Aws\Services\Ec2\Operation\ModifyAddressAttributeOperation;
use Aws\Services\Ec2\Operation\ModifyApplicationStatusCheckOperation;
use Aws\Services\Ec2\Operation\ModifyAvailabilityZoneGroupOperation;
use Aws\Services\Ec2\Operation\ModifyCapacityReservationFleetOperation;
use Aws\Services\Ec2\Operation\ModifyCapacityReservationOperation;
use Aws\Services\Ec2\Operation\ModifyClientVpnEndpointAuthorizationPolicyOperation;
use Aws\Services\Ec2\Operation\ModifyClientVpnEndpointOperation;
use Aws\Services\Ec2\Operation\ModifyDefaultCreditSpecificationOperation;
use Aws\Services\Ec2\Operation\ModifyEbsDefaultKmsKeyIdOperation;
use Aws\Services\Ec2\Operation\ModifyFleetOperation;
use Aws\Services\Ec2\Operation\ModifyFpgaImageAttributeOperation;
use Aws\Services\Ec2\Operation\ModifyHostsOperation;
use Aws\Services\Ec2\Operation\ModifyIdFormatOperation;
use Aws\Services\Ec2\Operation\ModifyIdentityIdFormatOperation;
use Aws\Services\Ec2\Operation\ModifyImageAttributeOperation;
use Aws\Services\Ec2\Operation\ModifyInstanceAttributeOperation;
use Aws\Services\Ec2\Operation\ModifyInstanceCapacityReservationAttributesOperation;
use Aws\Services\Ec2\Operation\ModifyInstanceConnectEndpointOperation;
use Aws\Services\Ec2\Operation\ModifyInstanceCpuOptionsOperation;
use Aws\Services\Ec2\Operation\ModifyInstanceCreditSpecificationOperation;
use Aws\Services\Ec2\Operation\ModifyInstanceEventStartTimeOperation;
use Aws\Services\Ec2\Operation\ModifyInstanceEventWindowOperation;
use Aws\Services\Ec2\Operation\ModifyInstanceMaintenanceOptionsOperation;
use Aws\Services\Ec2\Operation\ModifyInstanceMetadataDefaultsOperation;
use Aws\Services\Ec2\Operation\ModifyInstanceMetadataOptionsOperation;
use Aws\Services\Ec2\Operation\ModifyInstanceNetworkPerformanceOptionsOperation;
use Aws\Services\Ec2\Operation\ModifyInstancePlacementOperation;
use Aws\Services\Ec2\Operation\ModifyIpamOperation;
use Aws\Services\Ec2\Operation\ModifyIpamPolicyAllocationRulesOperation;
use Aws\Services\Ec2\Operation\ModifyIpamPoolAllocationOperation;
use Aws\Services\Ec2\Operation\ModifyIpamPoolOperation;
use Aws\Services\Ec2\Operation\ModifyIpamPrefixListResolverOperation;
use Aws\Services\Ec2\Operation\ModifyIpamPrefixListResolverTargetOperation;
use Aws\Services\Ec2\Operation\ModifyIpamResourceCidrOperation;
use Aws\Services\Ec2\Operation\ModifyIpamResourceDiscoveryOperation;
use Aws\Services\Ec2\Operation\ModifyIpamRoutingPolicyRegistrationOperation;
use Aws\Services\Ec2\Operation\ModifyIpamScopeOperation;
use Aws\Services\Ec2\Operation\ModifyLaunchTemplateOperation;
use Aws\Services\Ec2\Operation\ModifyLocalGatewayRouteOperation;
use Aws\Services\Ec2\Operation\ModifyManagedPrefixListOperation;
use Aws\Services\Ec2\Operation\ModifyManagedResourceVisibilityOperation;
use Aws\Services\Ec2\Operation\ModifyMetricCategoryOperation;
use Aws\Services\Ec2\Operation\ModifyNetworkInterfaceAttributeOperation;
use Aws\Services\Ec2\Operation\ModifyNetworkingFlexCostAllocationPolicyOperation;
use Aws\Services\Ec2\Operation\ModifyPrivateDnsNameOptionsOperation;
use Aws\Services\Ec2\Operation\ModifyPublicIpDnsNameOptionsOperation;
use Aws\Services\Ec2\Operation\ModifyReservedInstancesOperation;
use Aws\Services\Ec2\Operation\ModifyRouteServerOperation;
use Aws\Services\Ec2\Operation\ModifySecurityGroupRulesOperation;
use Aws\Services\Ec2\Operation\ModifySnapshotAttributeOperation;
use Aws\Services\Ec2\Operation\ModifySnapshotTierOperation;
use Aws\Services\Ec2\Operation\ModifySpotFleetRequestOperation;
use Aws\Services\Ec2\Operation\ModifySubnetAttributeOperation;
use Aws\Services\Ec2\Operation\ModifyTrafficMirrorFilterNetworkServicesOperation;
use Aws\Services\Ec2\Operation\ModifyTrafficMirrorFilterRuleOperation;
use Aws\Services\Ec2\Operation\ModifyTrafficMirrorSessionOperation;
use Aws\Services\Ec2\Operation\ModifyTransitGatewayAttachmentNatConfigurationOperation;
use Aws\Services\Ec2\Operation\ModifyTransitGatewayMeteringPolicyOperation;
use Aws\Services\Ec2\Operation\ModifyTransitGatewayNetworkFunctionAttachmentOperation;
use Aws\Services\Ec2\Operation\ModifyTransitGatewayOperation;
use Aws\Services\Ec2\Operation\ModifyTransitGatewayPeeringAttachmentOperation;
use Aws\Services\Ec2\Operation\ModifyTransitGatewayPolicyTableEntryOperation;
use Aws\Services\Ec2\Operation\ModifyTransitGatewayPrefixListReferenceOperation;
use Aws\Services\Ec2\Operation\ModifyTransitGatewayVpcAttachmentOperation;
use Aws\Services\Ec2\Operation\ModifyVerifiedAccessEndpointOperation;
use Aws\Services\Ec2\Operation\ModifyVerifiedAccessEndpointPolicyOperation;
use Aws\Services\Ec2\Operation\ModifyVerifiedAccessGroupOperation;
use Aws\Services\Ec2\Operation\ModifyVerifiedAccessGroupPolicyOperation;
use Aws\Services\Ec2\Operation\ModifyVerifiedAccessInstanceLoggingConfigurationOperation;
use Aws\Services\Ec2\Operation\ModifyVerifiedAccessInstanceOperation;
use Aws\Services\Ec2\Operation\ModifyVerifiedAccessTrustProviderOperation;
use Aws\Services\Ec2\Operation\ModifyVolumeAttributeOperation;
use Aws\Services\Ec2\Operation\ModifyVolumeOperation;
use Aws\Services\Ec2\Operation\ModifyVpcAttributeOperation;
use Aws\Services\Ec2\Operation\ModifyVpcBlockPublicAccessExclusionOperation;
use Aws\Services\Ec2\Operation\ModifyVpcBlockPublicAccessOptionsOperation;
use Aws\Services\Ec2\Operation\ModifyVpcEncryptionControlOperation;
use Aws\Services\Ec2\Operation\ModifyVpcEndpointConnectionNotificationOperation;
use Aws\Services\Ec2\Operation\ModifyVpcEndpointOperation;
use Aws\Services\Ec2\Operation\ModifyVpcEndpointPayerResponsibilityOperation;
use Aws\Services\Ec2\Operation\ModifyVpcEndpointServiceConfigurationOperation;
use Aws\Services\Ec2\Operation\ModifyVpcEndpointServicePayerResponsibilityOperation;
use Aws\Services\Ec2\Operation\ModifyVpcEndpointServicePermissionsOperation;
use Aws\Services\Ec2\Operation\ModifyVpcPeeringConnectionOptionsOperation;
use Aws\Services\Ec2\Operation\ModifyVpcTenancyOperation;
use Aws\Services\Ec2\Operation\ModifyVpnConnectionOperation;
use Aws\Services\Ec2\Operation\ModifyVpnConnectionOptionsOperation;
use Aws\Services\Ec2\Operation\ModifyVpnTunnelCertificateOperation;
use Aws\Services\Ec2\Operation\ModifyVpnTunnelOptionsOperation;
use Aws\Services\Ec2\Operation\MonitorInstancesOperation;
use Aws\Services\Ec2\Operation\MoveAddressToVpcOperation;
use Aws\Services\Ec2\Operation\MoveByoipCidrToIpamOperation;
use Aws\Services\Ec2\Operation\MoveCapacityReservationInstancesOperation;
use Aws\Services\Ec2\Operation\ProvisionByoipCidrOperation;
use Aws\Services\Ec2\Operation\ProvisionIpamByoasnOperation;
use Aws\Services\Ec2\Operation\ProvisionIpamPoolCidrOperation;
use Aws\Services\Ec2\Operation\ProvisionPublicIpv4PoolCidrOperation;
use Aws\Services\Ec2\Operation\PurchaseCapacityBlockExtensionOperation;
use Aws\Services\Ec2\Operation\PurchaseCapacityBlockOperation;
use Aws\Services\Ec2\Operation\PurchaseHostReservationOperation;
use Aws\Services\Ec2\Operation\PurchaseReservedInstancesOfferingOperation;
use Aws\Services\Ec2\Operation\PurchaseScheduledInstancesOperation;
use Aws\Services\Ec2\Operation\RebootInstancesOperation;
use Aws\Services\Ec2\Operation\RegisterImageOperation;
use Aws\Services\Ec2\Operation\RegisterInstanceEventNotificationAttributesOperation;
use Aws\Services\Ec2\Operation\RegisterTransitGatewayMulticastGroupMembersOperation;
use Aws\Services\Ec2\Operation\RegisterTransitGatewayMulticastGroupSourcesOperation;
use Aws\Services\Ec2\Operation\RejectCapacityReservationBillingOwnershipOperation;
use Aws\Services\Ec2\Operation\RejectTransitGatewayClientVpnAttachmentOperation;
use Aws\Services\Ec2\Operation\RejectTransitGatewayMulticastDomainAssociationsOperation;
use Aws\Services\Ec2\Operation\RejectTransitGatewayPeeringAttachmentOperation;
use Aws\Services\Ec2\Operation\RejectTransitGatewayVpcAttachmentOperation;
use Aws\Services\Ec2\Operation\RejectVpcEndpointConnectionsOperation;
use Aws\Services\Ec2\Operation\RejectVpcPeeringConnectionOperation;
use Aws\Services\Ec2\Operation\ReleaseAddressOperation;
use Aws\Services\Ec2\Operation\ReleaseHostsOperation;
use Aws\Services\Ec2\Operation\ReleaseIpamPoolAllocationOperation;
use Aws\Services\Ec2\Operation\ReplaceIamInstanceProfileAssociationOperation;
use Aws\Services\Ec2\Operation\ReplaceImageCriteriaInAllowedImagesSettingsOperation;
use Aws\Services\Ec2\Operation\ReplaceImageInstanceTypeSpecificationOperation;
use Aws\Services\Ec2\Operation\ReplaceNetworkAclAssociationOperation;
use Aws\Services\Ec2\Operation\ReplaceNetworkAclEntryOperation;
use Aws\Services\Ec2\Operation\ReplaceRouteOperation;
use Aws\Services\Ec2\Operation\ReplaceRouteTableAssociationOperation;
use Aws\Services\Ec2\Operation\ReplaceTransitGatewayRouteOperation;
use Aws\Services\Ec2\Operation\ReplaceVpnTunnelOperation;
use Aws\Services\Ec2\Operation\ReportInstanceStatusOperation;
use Aws\Services\Ec2\Operation\RequestSpotFleetOperation;
use Aws\Services\Ec2\Operation\RequestSpotInstancesOperation;
use Aws\Services\Ec2\Operation\ResetAddressAttributeOperation;
use Aws\Services\Ec2\Operation\ResetEbsDefaultKmsKeyIdOperation;
use Aws\Services\Ec2\Operation\ResetFpgaImageAttributeOperation;
use Aws\Services\Ec2\Operation\ResetImageAttributeOperation;
use Aws\Services\Ec2\Operation\ResetInstanceAttributeOperation;
use Aws\Services\Ec2\Operation\ResetNetworkInterfaceAttributeOperation;
use Aws\Services\Ec2\Operation\ResetSnapshotAttributeOperation;
use Aws\Services\Ec2\Operation\RestoreAddressToClassicOperation;
use Aws\Services\Ec2\Operation\RestoreImageFromRecycleBinOperation;
use Aws\Services\Ec2\Operation\RestoreManagedPrefixListVersionOperation;
use Aws\Services\Ec2\Operation\RestoreSnapshotFromRecycleBinOperation;
use Aws\Services\Ec2\Operation\RestoreSnapshotTierOperation;
use Aws\Services\Ec2\Operation\RestoreVolumeFromRecycleBinOperation;
use Aws\Services\Ec2\Operation\RevokeClientVpnIngressOperation;
use Aws\Services\Ec2\Operation\RevokeSecurityGroupEgressOperation;
use Aws\Services\Ec2\Operation\RevokeSecurityGroupIngressOperation;
use Aws\Services\Ec2\Operation\RunInstancesOperation;
use Aws\Services\Ec2\Operation\RunScheduledInstancesOperation;
use Aws\Services\Ec2\Operation\SearchLocalGatewayRoutesOperation;
use Aws\Services\Ec2\Operation\SearchTransitGatewayMulticastGroupsOperation;
use Aws\Services\Ec2\Operation\SearchTransitGatewayRoutesOperation;
use Aws\Services\Ec2\Operation\SendDiagnosticInterruptOperation;
use Aws\Services\Ec2\Operation\StartDeclarativePoliciesReportOperation;
use Aws\Services\Ec2\Operation\StartInstancesOperation;
use Aws\Services\Ec2\Operation\StartNetworkInsightsAccessScopeAnalysisOperation;
use Aws\Services\Ec2\Operation\StartNetworkInsightsAnalysisOperation;
use Aws\Services\Ec2\Operation\StartVpcEndpointServicePrivateDnsVerificationOperation;
use Aws\Services\Ec2\Operation\StopInstancesOperation;
use Aws\Services\Ec2\Operation\TerminateClientVpnConnectionsOperation;
use Aws\Services\Ec2\Operation\TerminateInstancesOperation;
use Aws\Services\Ec2\Operation\UnassignIpv6AddressesOperation;
use Aws\Services\Ec2\Operation\UnassignPrivateIpAddressesOperation;
use Aws\Services\Ec2\Operation\UnassignPrivateNatGatewayAddressOperation;
use Aws\Services\Ec2\Operation\UnlockSnapshotOperation;
use Aws\Services\Ec2\Operation\UnmonitorInstancesOperation;
use Aws\Services\Ec2\Operation\UpdateCapacityManagerMonitoredTagKeysOperation;
use Aws\Services\Ec2\Operation\UpdateCapacityManagerOrganizationsAccessOperation;
use Aws\Services\Ec2\Operation\UpdateInterruptibleCapacityReservationAllocationOperation;
use Aws\Services\Ec2\Operation\UpdateSecurityGroupRuleDescriptionsEgressOperation;
use Aws\Services\Ec2\Operation\UpdateSecurityGroupRuleDescriptionsIngressOperation;
use Aws\Services\Ec2\Operation\ValidateSecurityGroupQuotasForInterfaceOperation;
use Aws\Services\Ec2\Operation\WithdrawByoipCidrOperation;
use Aws\Services\Ec2\Output\AcceptAddressTransferResult;
use Aws\Services\Ec2\Output\AcceptCapacityReservationBillingOwnershipResult;
use Aws\Services\Ec2\Output\AcceptReservedInstancesExchangeQuoteResult;
use Aws\Services\Ec2\Output\AcceptTransitGatewayClientVpnAttachmentResult;
use Aws\Services\Ec2\Output\AcceptTransitGatewayMulticastDomainAssociationsResult;
use Aws\Services\Ec2\Output\AcceptTransitGatewayPeeringAttachmentResult;
use Aws\Services\Ec2\Output\AcceptTransitGatewayVpcAttachmentResult;
use Aws\Services\Ec2\Output\AcceptVpcEndpointConnectionsResult;
use Aws\Services\Ec2\Output\AcceptVpcPeeringConnectionResult;
use Aws\Services\Ec2\Output\AdvertiseByoipCidrResult;
use Aws\Services\Ec2\Output\AllocateAddressResult;
use Aws\Services\Ec2\Output\AllocateHostsResult;
use Aws\Services\Ec2\Output\AllocateIpamPoolCidrResult;
use Aws\Services\Ec2\Output\ApplySecurityGroupsToClientVpnTargetNetworkResult;
use Aws\Services\Ec2\Output\AssignIpv6AddressesResult;
use Aws\Services\Ec2\Output\AssignPrivateIpAddressesResult;
use Aws\Services\Ec2\Output\AssignPrivateNatGatewayAddressResult;
use Aws\Services\Ec2\Output\AssociateAddressResult;
use Aws\Services\Ec2\Output\AssociateApplicationStatusCheckResult;
use Aws\Services\Ec2\Output\AssociateCapacityReservationBillingOwnerResult;
use Aws\Services\Ec2\Output\AssociateClientVpnTargetNetworkResult;
use Aws\Services\Ec2\Output\AssociateEnclaveCertificateIamRoleResult;
use Aws\Services\Ec2\Output\AssociateIamInstanceProfileResult;
use Aws\Services\Ec2\Output\AssociateInstanceEventWindowResult;
use Aws\Services\Ec2\Output\AssociateIpamByoasnResult;
use Aws\Services\Ec2\Output\AssociateIpamResourceDiscoveryResult;
use Aws\Services\Ec2\Output\AssociateKmsKeyIdResult;
use Aws\Services\Ec2\Output\AssociateNatGatewayAddressResult;
use Aws\Services\Ec2\Output\AssociateNetworkingFlexCostAllocationPolicyResult;
use Aws\Services\Ec2\Output\AssociateRouteServerResult;
use Aws\Services\Ec2\Output\AssociateRouteTableResult;
use Aws\Services\Ec2\Output\AssociateSecurityGroupVpcResult;
use Aws\Services\Ec2\Output\AssociateSubnetCidrBlockResult;
use Aws\Services\Ec2\Output\AssociateTransitGatewayMulticastDomainResult;
use Aws\Services\Ec2\Output\AssociateTransitGatewayPolicyTableResult;
use Aws\Services\Ec2\Output\AssociateTransitGatewayRouteTableResult;
use Aws\Services\Ec2\Output\AssociateTrunkInterfaceResult;
use Aws\Services\Ec2\Output\AssociateVpcCidrBlockResult;
use Aws\Services\Ec2\Output\AttachClassicLinkVpcResult;
use Aws\Services\Ec2\Output\AttachImageWatermarkResult;
use Aws\Services\Ec2\Output\AttachNetworkInterfaceResult;
use Aws\Services\Ec2\Output\AttachVerifiedAccessTrustProviderResult;
use Aws\Services\Ec2\Output\AttachVpnGatewayResult;
use Aws\Services\Ec2\Output\AuthorizeClientVpnIngressResult;
use Aws\Services\Ec2\Output\AuthorizeSecurityGroupEgressResult;
use Aws\Services\Ec2\Output\AuthorizeSecurityGroupIngressResult;
use Aws\Services\Ec2\Output\BatchModifyIpamRoutingPolicyRegistrationsResult;
use Aws\Services\Ec2\Output\BundleInstanceResult;
use Aws\Services\Ec2\Output\CancelBundleTaskResult;
use Aws\Services\Ec2\Output\CancelCapacityReservationFleetsResult;
use Aws\Services\Ec2\Output\CancelCapacityReservationResult;
use Aws\Services\Ec2\Output\CancelDeclarativePoliciesReportResult;
use Aws\Services\Ec2\Output\CancelImageLaunchPermissionResult;
use Aws\Services\Ec2\Output\CancelImportTaskResult;
use Aws\Services\Ec2\Output\CancelReservedInstancesListingResult;
use Aws\Services\Ec2\Output\CancelSpotFleetRequestsResponse;
use Aws\Services\Ec2\Output\CancelSpotInstanceRequestsResult;
use Aws\Services\Ec2\Output\ConfirmProductInstanceResult;
use Aws\Services\Ec2\Output\CopyFpgaImageResult;
use Aws\Services\Ec2\Output\CopyImageResult;
use Aws\Services\Ec2\Output\CopySnapshotResult;
use Aws\Services\Ec2\Output\CopyVolumesResult;
use Aws\Services\Ec2\Output\CreateApplicationStatusCheckResult;
use Aws\Services\Ec2\Output\CreateCapacityManagerDataExportResult;
use Aws\Services\Ec2\Output\CreateCapacityReservationBySplittingResult;
use Aws\Services\Ec2\Output\CreateCapacityReservationCancellationQuoteResult;
use Aws\Services\Ec2\Output\CreateCapacityReservationDateChangeQuoteResult;
use Aws\Services\Ec2\Output\CreateCapacityReservationFleetResult;
use Aws\Services\Ec2\Output\CreateCapacityReservationResult;
use Aws\Services\Ec2\Output\CreateCarrierGatewayResult;
use Aws\Services\Ec2\Output\CreateClientVpnEndpointResult;
use Aws\Services\Ec2\Output\CreateClientVpnRouteResult;
use Aws\Services\Ec2\Output\CreateCoipCidrResult;
use Aws\Services\Ec2\Output\CreateCoipPoolResult;
use Aws\Services\Ec2\Output\CreateCustomerGatewayResult;
use Aws\Services\Ec2\Output\CreateDefaultSubnetResult;
use Aws\Services\Ec2\Output\CreateDefaultVpcResult;
use Aws\Services\Ec2\Output\CreateDelegateMacVolumeOwnershipTaskResult;
use Aws\Services\Ec2\Output\CreateDhcpOptionsResult;
use Aws\Services\Ec2\Output\CreateEgressOnlyInternetGatewayResult;
use Aws\Services\Ec2\Output\CreateFleetResult;
use Aws\Services\Ec2\Output\CreateFlowLogsResult;
use Aws\Services\Ec2\Output\CreateFpgaImageResult;
use Aws\Services\Ec2\Output\CreateImageResult;
use Aws\Services\Ec2\Output\CreateImageUsageReportResult;
use Aws\Services\Ec2\Output\CreateInstanceConnectEndpointResult;
use Aws\Services\Ec2\Output\CreateInstanceEventWindowResult;
use Aws\Services\Ec2\Output\CreateInstanceExportTaskResult;
use Aws\Services\Ec2\Output\CreateInternetGatewayResult;
use Aws\Services\Ec2\Output\CreateInterruptibleCapacityReservationAllocationResult;
use Aws\Services\Ec2\Output\CreateIpamExternalResourceVerificationTokenResult;
use Aws\Services\Ec2\Output\CreateIpamInternetRegistryAssociationResult;
use Aws\Services\Ec2\Output\CreateIpamPolicyResult;
use Aws\Services\Ec2\Output\CreateIpamPoolResult;
use Aws\Services\Ec2\Output\CreateIpamPrefixListResolverResult;
use Aws\Services\Ec2\Output\CreateIpamPrefixListResolverTargetResult;
use Aws\Services\Ec2\Output\CreateIpamResourceDiscoveryResult;
use Aws\Services\Ec2\Output\CreateIpamResult;
use Aws\Services\Ec2\Output\CreateIpamRoutingPolicyRegistrationResult;
use Aws\Services\Ec2\Output\CreateIpamScopeResult;
use Aws\Services\Ec2\Output\CreateLaunchTemplateResult;
use Aws\Services\Ec2\Output\CreateLaunchTemplateVersionResult;
use Aws\Services\Ec2\Output\CreateLocalGatewayRouteResult;
use Aws\Services\Ec2\Output\CreateLocalGatewayRouteTableResult;
use Aws\Services\Ec2\Output\CreateLocalGatewayRouteTableVirtualInterfaceGroupAssociationResult;
use Aws\Services\Ec2\Output\CreateLocalGatewayRouteTableVpcAssociationResult;
use Aws\Services\Ec2\Output\CreateLocalGatewayVirtualInterfaceGroupResult;
use Aws\Services\Ec2\Output\CreateLocalGatewayVirtualInterfaceResult;
use Aws\Services\Ec2\Output\CreateMacSystemIntegrityProtectionModificationTaskResult;
use Aws\Services\Ec2\Output\CreateManagedPrefixListResult;
use Aws\Services\Ec2\Output\CreateMetricCategoryResult;
use Aws\Services\Ec2\Output\CreateNatGatewayResult;
use Aws\Services\Ec2\Output\CreateNetworkAclResult;
use Aws\Services\Ec2\Output\CreateNetworkInsightsAccessScopeResult;
use Aws\Services\Ec2\Output\CreateNetworkInsightsPathResult;
use Aws\Services\Ec2\Output\CreateNetworkInterfacePermissionResult;
use Aws\Services\Ec2\Output\CreateNetworkInterfaceResult;
use Aws\Services\Ec2\Output\CreateNetworkingFlexCostAllocationPolicyResult;
use Aws\Services\Ec2\Output\CreatePlacementGroupResult;
use Aws\Services\Ec2\Output\CreatePublicIpv4PoolResult;
use Aws\Services\Ec2\Output\CreateReplaceRootVolumeTaskResult;
use Aws\Services\Ec2\Output\CreateReservedInstancesListingResult;
use Aws\Services\Ec2\Output\CreateRestoreImageTaskResult;
use Aws\Services\Ec2\Output\CreateRouteResult;
use Aws\Services\Ec2\Output\CreateRouteServerEndpointResult;
use Aws\Services\Ec2\Output\CreateRouteServerPeerResult;
use Aws\Services\Ec2\Output\CreateRouteServerResult;
use Aws\Services\Ec2\Output\CreateRouteTableResult;
use Aws\Services\Ec2\Output\CreateSecondaryNetworkResult;
use Aws\Services\Ec2\Output\CreateSecondarySubnetResult;
use Aws\Services\Ec2\Output\CreateSecurityGroupResult;
use Aws\Services\Ec2\Output\CreateSnapshotsResult;
use Aws\Services\Ec2\Output\CreateSpotDatafeedSubscriptionResult;
use Aws\Services\Ec2\Output\CreateStoreImageTaskResult;
use Aws\Services\Ec2\Output\CreateSubnetCidrReservationResult;
use Aws\Services\Ec2\Output\CreateSubnetResult;
use Aws\Services\Ec2\Output\CreateTrafficMirrorFilterResult;
use Aws\Services\Ec2\Output\CreateTrafficMirrorFilterRuleResult;
use Aws\Services\Ec2\Output\CreateTrafficMirrorSessionResult;
use Aws\Services\Ec2\Output\CreateTrafficMirrorTargetResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayConnectPeerResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayConnectResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayMeteringPolicyEntryResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayMeteringPolicyResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayMulticastDomainResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayNetworkFunctionAttachmentResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayPeeringAttachmentResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayPolicyTableEntryResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayPolicyTableResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayPrefixListReferenceResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayRouteResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayRouteTableAnnouncementResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayRouteTableResult;
use Aws\Services\Ec2\Output\CreateTransitGatewayVpcAttachmentResult;
use Aws\Services\Ec2\Output\CreateVerifiedAccessEndpointResult;
use Aws\Services\Ec2\Output\CreateVerifiedAccessGroupResult;
use Aws\Services\Ec2\Output\CreateVerifiedAccessInstanceResult;
use Aws\Services\Ec2\Output\CreateVerifiedAccessTrustProviderResult;
use Aws\Services\Ec2\Output\CreateVpcBlockPublicAccessExclusionResult;
use Aws\Services\Ec2\Output\CreateVpcEncryptionControlResult;
use Aws\Services\Ec2\Output\CreateVpcEndpointConnectionNotificationResult;
use Aws\Services\Ec2\Output\CreateVpcEndpointResult;
use Aws\Services\Ec2\Output\CreateVpcEndpointServiceConfigurationResult;
use Aws\Services\Ec2\Output\CreateVpcPeeringConnectionResult;
use Aws\Services\Ec2\Output\CreateVpcResult;
use Aws\Services\Ec2\Output\CreateVpnConcentratorResult;
use Aws\Services\Ec2\Output\CreateVpnConnectionResult;
use Aws\Services\Ec2\Output\CreateVpnGatewayResult;
use Aws\Services\Ec2\Output\DeleteApplicationStatusCheckResult;
use Aws\Services\Ec2\Output\DeleteCapacityManagerDataExportResult;
use Aws\Services\Ec2\Output\DeleteCarrierGatewayResult;
use Aws\Services\Ec2\Output\DeleteClientVpnEndpointAuthorizationPolicyResult;
use Aws\Services\Ec2\Output\DeleteClientVpnEndpointResult;
use Aws\Services\Ec2\Output\DeleteClientVpnRouteResult;
use Aws\Services\Ec2\Output\DeleteCoipCidrResult;
use Aws\Services\Ec2\Output\DeleteCoipPoolResult;
use Aws\Services\Ec2\Output\DeleteEgressOnlyInternetGatewayResult;
use Aws\Services\Ec2\Output\DeleteFleetsResult;
use Aws\Services\Ec2\Output\DeleteFlowLogsResult;
use Aws\Services\Ec2\Output\DeleteFpgaImageResult;
use Aws\Services\Ec2\Output\DeleteImageUsageReportResult;
use Aws\Services\Ec2\Output\DeleteInstanceConnectEndpointResult;
use Aws\Services\Ec2\Output\DeleteInstanceEventWindowResult;
use Aws\Services\Ec2\Output\DeleteIpamExternalResourceVerificationTokenResult;
use Aws\Services\Ec2\Output\DeleteIpamInternetRegistryAssociationResult;
use Aws\Services\Ec2\Output\DeleteIpamPolicyResult;
use Aws\Services\Ec2\Output\DeleteIpamPoolResult;
use Aws\Services\Ec2\Output\DeleteIpamPrefixListResolverResult;
use Aws\Services\Ec2\Output\DeleteIpamPrefixListResolverTargetResult;
use Aws\Services\Ec2\Output\DeleteIpamResourceDiscoveryResult;
use Aws\Services\Ec2\Output\DeleteIpamResult;
use Aws\Services\Ec2\Output\DeleteIpamRoutingPolicyRegistrationResult;
use Aws\Services\Ec2\Output\DeleteIpamScopeResult;
use Aws\Services\Ec2\Output\DeleteKeyPairResult;
use Aws\Services\Ec2\Output\DeleteLaunchTemplateResult;
use Aws\Services\Ec2\Output\DeleteLaunchTemplateVersionsResult;
use Aws\Services\Ec2\Output\DeleteLocalGatewayRouteResult;
use Aws\Services\Ec2\Output\DeleteLocalGatewayRouteTableResult;
use Aws\Services\Ec2\Output\DeleteLocalGatewayRouteTableVirtualInterfaceGroupAssociationResult;
use Aws\Services\Ec2\Output\DeleteLocalGatewayRouteTableVpcAssociationResult;
use Aws\Services\Ec2\Output\DeleteLocalGatewayVirtualInterfaceGroupResult;
use Aws\Services\Ec2\Output\DeleteLocalGatewayVirtualInterfaceResult;
use Aws\Services\Ec2\Output\DeleteManagedPrefixListResult;
use Aws\Services\Ec2\Output\DeleteMetricCategoryResult;
use Aws\Services\Ec2\Output\DeleteNatGatewayResult;
use Aws\Services\Ec2\Output\DeleteNetworkInsightsAccessScopeAnalysisResult;
use Aws\Services\Ec2\Output\DeleteNetworkInsightsAccessScopeResult;
use Aws\Services\Ec2\Output\DeleteNetworkInsightsAnalysisResult;
use Aws\Services\Ec2\Output\DeleteNetworkInsightsPathResult;
use Aws\Services\Ec2\Output\DeleteNetworkInterfacePermissionResult;
use Aws\Services\Ec2\Output\DeleteNetworkingFlexCostAllocationPoliciesResult;
use Aws\Services\Ec2\Output\DeletePublicIpv4PoolResult;
use Aws\Services\Ec2\Output\DeleteQueuedReservedInstancesResult;
use Aws\Services\Ec2\Output\DeleteRouteServerEndpointResult;
use Aws\Services\Ec2\Output\DeleteRouteServerPeerResult;
use Aws\Services\Ec2\Output\DeleteRouteServerResult;
use Aws\Services\Ec2\Output\DeleteSecondaryNetworkResult;
use Aws\Services\Ec2\Output\DeleteSecondarySubnetResult;
use Aws\Services\Ec2\Output\DeleteSecurityGroupResult;
use Aws\Services\Ec2\Output\DeleteSubnetCidrReservationResult;
use Aws\Services\Ec2\Output\DeleteTrafficMirrorFilterResult;
use Aws\Services\Ec2\Output\DeleteTrafficMirrorFilterRuleResult;
use Aws\Services\Ec2\Output\DeleteTrafficMirrorSessionResult;
use Aws\Services\Ec2\Output\DeleteTrafficMirrorTargetResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayClientVpnAttachmentResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayConnectPeerResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayConnectResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayMeteringPolicyEntryResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayMeteringPolicyResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayMulticastDomainResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayNetworkFunctionAttachmentResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayPeeringAttachmentResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayPolicyTableEntryResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayPolicyTableResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayPrefixListReferenceResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayRouteResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayRouteTableAnnouncementResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayRouteTableResult;
use Aws\Services\Ec2\Output\DeleteTransitGatewayVpcAttachmentResult;
use Aws\Services\Ec2\Output\DeleteVerifiedAccessEndpointResult;
use Aws\Services\Ec2\Output\DeleteVerifiedAccessGroupResult;
use Aws\Services\Ec2\Output\DeleteVerifiedAccessInstanceResult;
use Aws\Services\Ec2\Output\DeleteVerifiedAccessTrustProviderResult;
use Aws\Services\Ec2\Output\DeleteVpcBlockPublicAccessExclusionResult;
use Aws\Services\Ec2\Output\DeleteVpcEncryptionControlResult;
use Aws\Services\Ec2\Output\DeleteVpcEndpointConnectionNotificationsResult;
use Aws\Services\Ec2\Output\DeleteVpcEndpointServiceConfigurationsResult;
use Aws\Services\Ec2\Output\DeleteVpcEndpointsResult;
use Aws\Services\Ec2\Output\DeleteVpcPeeringConnectionResult;
use Aws\Services\Ec2\Output\DeleteVpnConcentratorResult;
use Aws\Services\Ec2\Output\DeprovisionByoipCidrResult;
use Aws\Services\Ec2\Output\DeprovisionIpamByoasnResult;
use Aws\Services\Ec2\Output\DeprovisionIpamPoolCidrResult;
use Aws\Services\Ec2\Output\DeprovisionPublicIpv4PoolCidrResult;
use Aws\Services\Ec2\Output\DeregisterImageResult;
use Aws\Services\Ec2\Output\DeregisterInstanceEventNotificationAttributesResult;
use Aws\Services\Ec2\Output\DeregisterTransitGatewayMulticastGroupMembersResult;
use Aws\Services\Ec2\Output\DeregisterTransitGatewayMulticastGroupSourcesResult;
use Aws\Services\Ec2\Output\DescribeAccountAttributesResult;
use Aws\Services\Ec2\Output\DescribeAccountVpcEncryptionControlResult;
use Aws\Services\Ec2\Output\DescribeAddressTransfersResult;
use Aws\Services\Ec2\Output\DescribeAddressesAttributeResult;
use Aws\Services\Ec2\Output\DescribeAddressesResult;
use Aws\Services\Ec2\Output\DescribeAggregateIdFormatResult;
use Aws\Services\Ec2\Output\DescribeApplicationStatusCheckAssociationsResult;
use Aws\Services\Ec2\Output\DescribeApplicationStatusChecksResult;
use Aws\Services\Ec2\Output\DescribeApplicationStatusResult;
use Aws\Services\Ec2\Output\DescribeAvailabilityZonesResult;
use Aws\Services\Ec2\Output\DescribeAwsNetworkPerformanceMetricSubscriptionsResult;
use Aws\Services\Ec2\Output\DescribeBundleTasksResult;
use Aws\Services\Ec2\Output\DescribeByoipCidrsResult;
use Aws\Services\Ec2\Output\DescribeCapacityBlockExtensionHistoryResult;
use Aws\Services\Ec2\Output\DescribeCapacityBlockExtensionOfferingsResult;
use Aws\Services\Ec2\Output\DescribeCapacityBlockOfferingsResult;
use Aws\Services\Ec2\Output\DescribeCapacityBlockStatusResult;
use Aws\Services\Ec2\Output\DescribeCapacityBlocksResult;
use Aws\Services\Ec2\Output\DescribeCapacityManagerDataExportsResult;
use Aws\Services\Ec2\Output\DescribeCapacityReservationBillingRequestsResult;
use Aws\Services\Ec2\Output\DescribeCapacityReservationCancellationQuotesResult;
use Aws\Services\Ec2\Output\DescribeCapacityReservationDateChangeQuotesResult;
use Aws\Services\Ec2\Output\DescribeCapacityReservationFleetsResult;
use Aws\Services\Ec2\Output\DescribeCapacityReservationTopologyResult;
use Aws\Services\Ec2\Output\DescribeCapacityReservationsResult;
use Aws\Services\Ec2\Output\DescribeCarrierGatewaysResult;
use Aws\Services\Ec2\Output\DescribeClassicLinkInstancesResult;
use Aws\Services\Ec2\Output\DescribeClientVpnAuthorizationRulesResult;
use Aws\Services\Ec2\Output\DescribeClientVpnConnectionsResult;
use Aws\Services\Ec2\Output\DescribeClientVpnEndpointsResult;
use Aws\Services\Ec2\Output\DescribeClientVpnRoutesResult;
use Aws\Services\Ec2\Output\DescribeClientVpnTargetNetworksResult;
use Aws\Services\Ec2\Output\DescribeCoipPoolsResult;
use Aws\Services\Ec2\Output\DescribeConversionTasksResult;
use Aws\Services\Ec2\Output\DescribeCustomerGatewaysResult;
use Aws\Services\Ec2\Output\DescribeDeclarativePoliciesReportsResult;
use Aws\Services\Ec2\Output\DescribeDhcpOptionsResult;
use Aws\Services\Ec2\Output\DescribeEgressOnlyInternetGatewaysResult;
use Aws\Services\Ec2\Output\DescribeElasticGpusResult;
use Aws\Services\Ec2\Output\DescribeExportImageTasksResult;
use Aws\Services\Ec2\Output\DescribeExportTasksResult;
use Aws\Services\Ec2\Output\DescribeFastLaunchImagesResult;
use Aws\Services\Ec2\Output\DescribeFastSnapshotRestoresResult;
use Aws\Services\Ec2\Output\DescribeFleetHistoryResult;
use Aws\Services\Ec2\Output\DescribeFleetInstancesResult;
use Aws\Services\Ec2\Output\DescribeFleetsResult;
use Aws\Services\Ec2\Output\DescribeFlowLogsResult;
use Aws\Services\Ec2\Output\DescribeFpgaImageAttributeResult;
use Aws\Services\Ec2\Output\DescribeFpgaImagesResult;
use Aws\Services\Ec2\Output\DescribeHostReservationOfferingsResult;
use Aws\Services\Ec2\Output\DescribeHostReservationsResult;
use Aws\Services\Ec2\Output\DescribeHostsResult;
use Aws\Services\Ec2\Output\DescribeIamInstanceProfileAssociationsResult;
use Aws\Services\Ec2\Output\DescribeIdFormatResult;
use Aws\Services\Ec2\Output\DescribeIdentityIdFormatResult;
use Aws\Services\Ec2\Output\DescribeImageReferencesResult;
use Aws\Services\Ec2\Output\DescribeImageUsageReportEntriesResult;
use Aws\Services\Ec2\Output\DescribeImageUsageReportsResult;
use Aws\Services\Ec2\Output\DescribeImagesResult;
use Aws\Services\Ec2\Output\DescribeImportImageTasksResult;
use Aws\Services\Ec2\Output\DescribeImportSnapshotTasksResult;
use Aws\Services\Ec2\Output\DescribeInstanceConnectEndpointsResult;
use Aws\Services\Ec2\Output\DescribeInstanceCreditSpecificationsResult;
use Aws\Services\Ec2\Output\DescribeInstanceEventNotificationAttributesResult;
use Aws\Services\Ec2\Output\DescribeInstanceEventWindowsResult;
use Aws\Services\Ec2\Output\DescribeInstanceImageMetadataResult;
use Aws\Services\Ec2\Output\DescribeInstanceSqlHaHistoryStatesResult;
use Aws\Services\Ec2\Output\DescribeInstanceSqlHaStatesResult;
use Aws\Services\Ec2\Output\DescribeInstanceStatusResult;
use Aws\Services\Ec2\Output\DescribeInstanceTopologyResult;
use Aws\Services\Ec2\Output\DescribeInstanceTypeOfferingsResult;
use Aws\Services\Ec2\Output\DescribeInstanceTypesResult;
use Aws\Services\Ec2\Output\DescribeInstancesResult;
use Aws\Services\Ec2\Output\DescribeInternetGatewaysResult;
use Aws\Services\Ec2\Output\DescribeIpamByoasnResult;
use Aws\Services\Ec2\Output\DescribeIpamExternalResourceVerificationTokensResult;
use Aws\Services\Ec2\Output\DescribeIpamInternetRegistryAssociationsResult;
use Aws\Services\Ec2\Output\DescribeIpamPoliciesResult;
use Aws\Services\Ec2\Output\DescribeIpamPoolAllocationsResult;
use Aws\Services\Ec2\Output\DescribeIpamPoolsResult;
use Aws\Services\Ec2\Output\DescribeIpamPrefixListResolverTargetsResult;
use Aws\Services\Ec2\Output\DescribeIpamPrefixListResolversResult;
use Aws\Services\Ec2\Output\DescribeIpamResourceDiscoveriesResult;
use Aws\Services\Ec2\Output\DescribeIpamResourceDiscoveryAssociationsResult;
use Aws\Services\Ec2\Output\DescribeIpamScopesResult;
use Aws\Services\Ec2\Output\DescribeIpamsResult;
use Aws\Services\Ec2\Output\DescribeIpv6PoolsResult;
use Aws\Services\Ec2\Output\DescribeKeyPairsResult;
use Aws\Services\Ec2\Output\DescribeLaunchTemplateVersionsResult;
use Aws\Services\Ec2\Output\DescribeLaunchTemplatesResult;
use Aws\Services\Ec2\Output\DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsResult;
use Aws\Services\Ec2\Output\DescribeLocalGatewayRouteTableVpcAssociationsResult;
use Aws\Services\Ec2\Output\DescribeLocalGatewayRouteTablesResult;
use Aws\Services\Ec2\Output\DescribeLocalGatewayVirtualInterfaceGroupsResult;
use Aws\Services\Ec2\Output\DescribeLocalGatewayVirtualInterfacesResult;
use Aws\Services\Ec2\Output\DescribeLocalGatewaysResult;
use Aws\Services\Ec2\Output\DescribeLockedSnapshotsResult;
use Aws\Services\Ec2\Output\DescribeMacHostsResult;
use Aws\Services\Ec2\Output\DescribeMacModificationTasksResult;
use Aws\Services\Ec2\Output\DescribeManagedPrefixListsResult;
use Aws\Services\Ec2\Output\DescribeMetricCategoriesResult;
use Aws\Services\Ec2\Output\DescribeMovingAddressesResult;
use Aws\Services\Ec2\Output\DescribeNatGatewaysResult;
use Aws\Services\Ec2\Output\DescribeNetworkAclsResult;
use Aws\Services\Ec2\Output\DescribeNetworkInsightsAccessScopeAnalysesResult;
use Aws\Services\Ec2\Output\DescribeNetworkInsightsAccessScopesResult;
use Aws\Services\Ec2\Output\DescribeNetworkInsightsAnalysesResult;
use Aws\Services\Ec2\Output\DescribeNetworkInsightsPathsResult;
use Aws\Services\Ec2\Output\DescribeNetworkInterfaceAttributeResult;
use Aws\Services\Ec2\Output\DescribeNetworkInterfacePermissionsResult;
use Aws\Services\Ec2\Output\DescribeNetworkInterfacesResult;
use Aws\Services\Ec2\Output\DescribeNetworkingFlexCostAllocationPoliciesResult;
use Aws\Services\Ec2\Output\DescribeNetworkingFlexCostAllocationPolicyAssociationsResult;
use Aws\Services\Ec2\Output\DescribeOutpostLagsResult;
use Aws\Services\Ec2\Output\DescribePlacementGroupsResult;
use Aws\Services\Ec2\Output\DescribePrefixListsResult;
use Aws\Services\Ec2\Output\DescribePrincipalIdFormatResult;
use Aws\Services\Ec2\Output\DescribePublicIpv4PoolsResult;
use Aws\Services\Ec2\Output\DescribeRegionsResult;
use Aws\Services\Ec2\Output\DescribeReplaceRootVolumeTasksResult;
use Aws\Services\Ec2\Output\DescribeReservedInstancesListingsResult;
use Aws\Services\Ec2\Output\DescribeReservedInstancesModificationsResult;
use Aws\Services\Ec2\Output\DescribeReservedInstancesOfferingsResult;
use Aws\Services\Ec2\Output\DescribeReservedInstancesResult;
use Aws\Services\Ec2\Output\DescribeRouteServerEndpointsResult;
use Aws\Services\Ec2\Output\DescribeRouteServerPeersResult;
use Aws\Services\Ec2\Output\DescribeRouteServersResult;
use Aws\Services\Ec2\Output\DescribeRouteTablesResult;
use Aws\Services\Ec2\Output\DescribeScheduledInstanceAvailabilityResult;
use Aws\Services\Ec2\Output\DescribeScheduledInstancesResult;
use Aws\Services\Ec2\Output\DescribeSecondaryInterfacesResult;
use Aws\Services\Ec2\Output\DescribeSecondaryNetworksResult;
use Aws\Services\Ec2\Output\DescribeSecondarySubnetsResult;
use Aws\Services\Ec2\Output\DescribeSecurityGroupReferencesResult;
use Aws\Services\Ec2\Output\DescribeSecurityGroupRulesResult;
use Aws\Services\Ec2\Output\DescribeSecurityGroupVpcAssociationsResult;
use Aws\Services\Ec2\Output\DescribeSecurityGroupsResult;
use Aws\Services\Ec2\Output\DescribeServiceLinkVirtualInterfacesResult;
use Aws\Services\Ec2\Output\DescribeSnapshotAttributeResult;
use Aws\Services\Ec2\Output\DescribeSnapshotTierStatusResult;
use Aws\Services\Ec2\Output\DescribeSnapshotsResult;
use Aws\Services\Ec2\Output\DescribeSpotDatafeedSubscriptionResult;
use Aws\Services\Ec2\Output\DescribeSpotFleetInstancesResponse;
use Aws\Services\Ec2\Output\DescribeSpotFleetRequestHistoryResponse;
use Aws\Services\Ec2\Output\DescribeSpotFleetRequestsResponse;
use Aws\Services\Ec2\Output\DescribeSpotInstanceRequestsResult;
use Aws\Services\Ec2\Output\DescribeSpotPriceHistoryResult;
use Aws\Services\Ec2\Output\DescribeStaleSecurityGroupsResult;
use Aws\Services\Ec2\Output\DescribeStoreImageTasksResult;
use Aws\Services\Ec2\Output\DescribeSubnetsResult;
use Aws\Services\Ec2\Output\DescribeTagsResult;
use Aws\Services\Ec2\Output\DescribeTrafficMirrorFilterRulesResult;
use Aws\Services\Ec2\Output\DescribeTrafficMirrorFiltersResult;
use Aws\Services\Ec2\Output\DescribeTrafficMirrorSessionsResult;
use Aws\Services\Ec2\Output\DescribeTrafficMirrorTargetsResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewayAttachmentsResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewayConnectPeersResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewayConnectsResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewayMeteringPoliciesResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewayMulticastDomainsResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewayNetworkFunctionAttachmentsResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewayPeeringAttachmentsResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewayPolicyTablesResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewayRouteTableAnnouncementsResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewayRouteTablesResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewayVpcAttachmentsResult;
use Aws\Services\Ec2\Output\DescribeTransitGatewaysResult;
use Aws\Services\Ec2\Output\DescribeTrunkInterfaceAssociationsResult;
use Aws\Services\Ec2\Output\DescribeVerifiedAccessEndpointsResult;
use Aws\Services\Ec2\Output\DescribeVerifiedAccessGroupsResult;
use Aws\Services\Ec2\Output\DescribeVerifiedAccessInstanceLoggingConfigurationsResult;
use Aws\Services\Ec2\Output\DescribeVerifiedAccessInstancesResult;
use Aws\Services\Ec2\Output\DescribeVerifiedAccessTrustProvidersResult;
use Aws\Services\Ec2\Output\DescribeVolumeAttributeResult;
use Aws\Services\Ec2\Output\DescribeVolumeStatusResult;
use Aws\Services\Ec2\Output\DescribeVolumesModificationsResult;
use Aws\Services\Ec2\Output\DescribeVolumesResult;
use Aws\Services\Ec2\Output\DescribeVpcAttributeResult;
use Aws\Services\Ec2\Output\DescribeVpcBlockPublicAccessExclusionsResult;
use Aws\Services\Ec2\Output\DescribeVpcBlockPublicAccessOptionsResult;
use Aws\Services\Ec2\Output\DescribeVpcClassicLinkDnsSupportResult;
use Aws\Services\Ec2\Output\DescribeVpcClassicLinkResult;
use Aws\Services\Ec2\Output\DescribeVpcEncryptionControlsResult;
use Aws\Services\Ec2\Output\DescribeVpcEndpointAssociationsResult;
use Aws\Services\Ec2\Output\DescribeVpcEndpointConnectionNotificationsResult;
use Aws\Services\Ec2\Output\DescribeVpcEndpointConnectionsResult;
use Aws\Services\Ec2\Output\DescribeVpcEndpointServiceConfigurationsResult;
use Aws\Services\Ec2\Output\DescribeVpcEndpointServicePermissionsResult;
use Aws\Services\Ec2\Output\DescribeVpcEndpointServicesResult;
use Aws\Services\Ec2\Output\DescribeVpcEndpointsResult;
use Aws\Services\Ec2\Output\DescribeVpcPeeringConnectionsResult;
use Aws\Services\Ec2\Output\DescribeVpcsResult;
use Aws\Services\Ec2\Output\DescribeVpnConcentratorsResult;
use Aws\Services\Ec2\Output\DescribeVpnConnectionsResult;
use Aws\Services\Ec2\Output\DescribeVpnGatewaysResult;
use Aws\Services\Ec2\Output\DetachClassicLinkVpcResult;
use Aws\Services\Ec2\Output\DetachImageWatermarkResult;
use Aws\Services\Ec2\Output\DetachVerifiedAccessTrustProviderResult;
use Aws\Services\Ec2\Output\DisableAddressTransferResult;
use Aws\Services\Ec2\Output\DisableAllowedImagesSettingsResult;
use Aws\Services\Ec2\Output\DisableApplicationStatusCheckSuppressionResult;
use Aws\Services\Ec2\Output\DisableAwsNetworkPerformanceMetricSubscriptionResult;
use Aws\Services\Ec2\Output\DisableCapacityManagerResult;
use Aws\Services\Ec2\Output\DisableEbsEncryptionByDefaultResult;
use Aws\Services\Ec2\Output\DisableFastLaunchResult;
use Aws\Services\Ec2\Output\DisableFastSnapshotRestoresResult;
use Aws\Services\Ec2\Output\DisableImageBlockPublicAccessResult;
use Aws\Services\Ec2\Output\DisableImageDeprecationResult;
use Aws\Services\Ec2\Output\DisableImageDeregistrationProtectionResult;
use Aws\Services\Ec2\Output\DisableImageResult;
use Aws\Services\Ec2\Output\DisableInstanceSqlHaStandbyDetectionsResult;
use Aws\Services\Ec2\Output\DisableIpamOrganizationAdminAccountResult;
use Aws\Services\Ec2\Output\DisableIpamPolicyResult;
use Aws\Services\Ec2\Output\DisableRouteServerPropagationResult;
use Aws\Services\Ec2\Output\DisableSerialConsoleAccessResult;
use Aws\Services\Ec2\Output\DisableSnapshotBlockPublicAccessResult;
use Aws\Services\Ec2\Output\DisableTransitGatewayRouteTablePropagationResult;
use Aws\Services\Ec2\Output\DisableVpcClassicLinkDnsSupportResult;
use Aws\Services\Ec2\Output\DisableVpcClassicLinkResult;
use Aws\Services\Ec2\Output\DisassociateApplicationStatusCheckResult;
use Aws\Services\Ec2\Output\DisassociateCapacityReservationBillingOwnerResult;
use Aws\Services\Ec2\Output\DisassociateClientVpnTargetNetworkResult;
use Aws\Services\Ec2\Output\DisassociateEnclaveCertificateIamRoleResult;
use Aws\Services\Ec2\Output\DisassociateIamInstanceProfileResult;
use Aws\Services\Ec2\Output\DisassociateInstanceEventWindowResult;
use Aws\Services\Ec2\Output\DisassociateIpamByoasnResult;
use Aws\Services\Ec2\Output\DisassociateIpamResourceDiscoveryResult;
use Aws\Services\Ec2\Output\DisassociateKmsKeyIdResult;
use Aws\Services\Ec2\Output\DisassociateNatGatewayAddressResult;
use Aws\Services\Ec2\Output\DisassociateNetworkingFlexCostAllocationPolicyResult;
use Aws\Services\Ec2\Output\DisassociateRouteServerResult;
use Aws\Services\Ec2\Output\DisassociateSecurityGroupVpcResult;
use Aws\Services\Ec2\Output\DisassociateSubnetCidrBlockResult;
use Aws\Services\Ec2\Output\DisassociateTransitGatewayMulticastDomainResult;
use Aws\Services\Ec2\Output\DisassociateTransitGatewayPolicyTableResult;
use Aws\Services\Ec2\Output\DisassociateTransitGatewayRouteTableResult;
use Aws\Services\Ec2\Output\DisassociateTrunkInterfaceResult;
use Aws\Services\Ec2\Output\DisassociateVpcCidrBlockResult;
use Aws\Services\Ec2\Output\EnableAddressTransferResult;
use Aws\Services\Ec2\Output\EnableAllowedImagesSettingsResult;
use Aws\Services\Ec2\Output\EnableApplicationStatusCheckSuppressionResult;
use Aws\Services\Ec2\Output\EnableAwsNetworkPerformanceMetricSubscriptionResult;
use Aws\Services\Ec2\Output\EnableCapacityManagerResult;
use Aws\Services\Ec2\Output\EnableEbsEncryptionByDefaultResult;
use Aws\Services\Ec2\Output\EnableFastLaunchResult;
use Aws\Services\Ec2\Output\EnableFastSnapshotRestoresResult;
use Aws\Services\Ec2\Output\EnableImageBlockPublicAccessResult;
use Aws\Services\Ec2\Output\EnableImageDeprecationResult;
use Aws\Services\Ec2\Output\EnableImageDeregistrationProtectionResult;
use Aws\Services\Ec2\Output\EnableImageResult;
use Aws\Services\Ec2\Output\EnableInstanceSqlHaStandbyDetectionsResult;
use Aws\Services\Ec2\Output\EnableIpamInternetRegistryAssociationResult;
use Aws\Services\Ec2\Output\EnableIpamOrganizationAdminAccountResult;
use Aws\Services\Ec2\Output\EnableIpamPolicyResult;
use Aws\Services\Ec2\Output\EnableReachabilityAnalyzerOrganizationSharingResult;
use Aws\Services\Ec2\Output\EnableRouteServerPropagationResult;
use Aws\Services\Ec2\Output\EnableSerialConsoleAccessResult;
use Aws\Services\Ec2\Output\EnableSnapshotBlockPublicAccessResult;
use Aws\Services\Ec2\Output\EnableTransitGatewayRouteTablePropagationResult;
use Aws\Services\Ec2\Output\EnableVpcClassicLinkDnsSupportResult;
use Aws\Services\Ec2\Output\EnableVpcClassicLinkResult;
use Aws\Services\Ec2\Output\ExportClientVpnClientCertificateRevocationListResult;
use Aws\Services\Ec2\Output\ExportClientVpnClientConfigurationResult;
use Aws\Services\Ec2\Output\ExportImageResult;
use Aws\Services\Ec2\Output\ExportTransitGatewayRoutesResult;
use Aws\Services\Ec2\Output\ExportVerifiedAccessInstanceClientConfigurationResult;
use Aws\Services\Ec2\Output\GetActiveVpnTunnelStatusResult;
use Aws\Services\Ec2\Output\GetAllowedImagesSettingsResult;
use Aws\Services\Ec2\Output\GetAssociatedEnclaveCertificateIamRolesResult;
use Aws\Services\Ec2\Output\GetAssociatedIpv6PoolCidrsResult;
use Aws\Services\Ec2\Output\GetAwsNetworkPerformanceDataResult;
use Aws\Services\Ec2\Output\GetCapacityManagerAttributesResult;
use Aws\Services\Ec2\Output\GetCapacityManagerMetricDataResult;
use Aws\Services\Ec2\Output\GetCapacityManagerMetricDimensionsResult;
use Aws\Services\Ec2\Output\GetCapacityManagerMonitoredTagKeysResult;
use Aws\Services\Ec2\Output\GetCapacityManagerSupportabilityScoresResult;
use Aws\Services\Ec2\Output\GetCapacityReservationUsageResult;
use Aws\Services\Ec2\Output\GetClientVpnEndpointAuthorizationPolicyResult;
use Aws\Services\Ec2\Output\GetCoipPoolUsageResult;
use Aws\Services\Ec2\Output\GetConsoleOutputResult;
use Aws\Services\Ec2\Output\GetConsoleScreenshotResult;
use Aws\Services\Ec2\Output\GetDeclarativePoliciesReportSummaryResult;
use Aws\Services\Ec2\Output\GetDefaultCreditSpecificationResult;
use Aws\Services\Ec2\Output\GetEbsDefaultKmsKeyIdResult;
use Aws\Services\Ec2\Output\GetEbsEncryptionByDefaultResult;
use Aws\Services\Ec2\Output\GetEnabledIpamPolicyResult;
use Aws\Services\Ec2\Output\GetFlowLogsIntegrationTemplateResult;
use Aws\Services\Ec2\Output\GetGroupsForCapacityReservationResult;
use Aws\Services\Ec2\Output\GetHostReservationPurchasePreviewResult;
use Aws\Services\Ec2\Output\GetImageAncestryResult;
use Aws\Services\Ec2\Output\GetImageBlockPublicAccessStateResult;
use Aws\Services\Ec2\Output\GetImageFindingsResult;
use Aws\Services\Ec2\Output\GetInstanceMetadataDefaultsResult;
use Aws\Services\Ec2\Output\GetInstanceTpmEkPubResult;
use Aws\Services\Ec2\Output\GetInstanceTypesFromInstanceRequirementsResult;
use Aws\Services\Ec2\Output\GetInstanceUefiDataResult;
use Aws\Services\Ec2\Output\GetIpamAddressHistoryResult;
use Aws\Services\Ec2\Output\GetIpamDiscoveredAccountsResult;
use Aws\Services\Ec2\Output\GetIpamDiscoveredPublicAddressesResult;
use Aws\Services\Ec2\Output\GetIpamDiscoveredResourceCidrsResult;
use Aws\Services\Ec2\Output\GetIpamDiscoveredRoutesResult;
use Aws\Services\Ec2\Output\GetIpamInternetRegistryAssociationAsnsResult;
use Aws\Services\Ec2\Output\GetIpamInternetRegistryAssociationCidrsResult;
use Aws\Services\Ec2\Output\GetIpamPolicyAllocationRulesResult;
use Aws\Services\Ec2\Output\GetIpamPolicyOrganizationTargetsResult;
use Aws\Services\Ec2\Output\GetIpamPoolAllocationsResult;
use Aws\Services\Ec2\Output\GetIpamPoolCidrsResult;
use Aws\Services\Ec2\Output\GetIpamPrefixListResolverRulesResult;
use Aws\Services\Ec2\Output\GetIpamPrefixListResolverVersionEntriesResult;
use Aws\Services\Ec2\Output\GetIpamPrefixListResolverVersionsResult;
use Aws\Services\Ec2\Output\GetIpamResourceCidrsResult;
use Aws\Services\Ec2\Output\GetIpamRouteOriginAuthorizationsResult;
use Aws\Services\Ec2\Output\GetIpamRouteProtectionFindingsResult;
use Aws\Services\Ec2\Output\GetIpamRoutingPolicyRegistrationDeltasResult;
use Aws\Services\Ec2\Output\GetIpamRoutingPolicyRegistrationsResult;
use Aws\Services\Ec2\Output\GetLaunchTemplateDataResult;
use Aws\Services\Ec2\Output\GetManagedPrefixListAssociationsResult;
use Aws\Services\Ec2\Output\GetManagedPrefixListEntriesResult;
use Aws\Services\Ec2\Output\GetManagedResourceVisibilityResult;
use Aws\Services\Ec2\Output\GetNetworkInsightsAccessScopeAnalysisFindingsResult;
use Aws\Services\Ec2\Output\GetNetworkInsightsAccessScopeContentResult;
use Aws\Services\Ec2\Output\GetNetworkingFlexCostAllocationPolicyVersionsResult;
use Aws\Services\Ec2\Output\GetPasswordDataResult;
use Aws\Services\Ec2\Output\GetReservedInstancesExchangeQuoteResult;
use Aws\Services\Ec2\Output\GetRouteServerAssociationsResult;
use Aws\Services\Ec2\Output\GetRouteServerPropagationsResult;
use Aws\Services\Ec2\Output\GetRouteServerRoutingDatabaseResult;
use Aws\Services\Ec2\Output\GetSecurityGroupsForVpcResult;
use Aws\Services\Ec2\Output\GetSerialConsoleAccessStatusResult;
use Aws\Services\Ec2\Output\GetSnapshotBlockPublicAccessStateResult;
use Aws\Services\Ec2\Output\GetSpotPlacementScoresResult;
use Aws\Services\Ec2\Output\GetSubnetCidrReservationsResult;
use Aws\Services\Ec2\Output\GetTransitGatewayAttachmentNatConfigurationResult;
use Aws\Services\Ec2\Output\GetTransitGatewayAttachmentPropagationsResult;
use Aws\Services\Ec2\Output\GetTransitGatewayMeteringPolicyEntriesResult;
use Aws\Services\Ec2\Output\GetTransitGatewayMulticastDomainAssociationsResult;
use Aws\Services\Ec2\Output\GetTransitGatewayPolicyTableAssociationsResult;
use Aws\Services\Ec2\Output\GetTransitGatewayPolicyTableEntriesResult;
use Aws\Services\Ec2\Output\GetTransitGatewayPrefixListReferencesResult;
use Aws\Services\Ec2\Output\GetTransitGatewayRouteTableAssociationsResult;
use Aws\Services\Ec2\Output\GetTransitGatewayRouteTablePropagationsResult;
use Aws\Services\Ec2\Output\GetVerifiedAccessEndpointPolicyResult;
use Aws\Services\Ec2\Output\GetVerifiedAccessEndpointTargetsResult;
use Aws\Services\Ec2\Output\GetVerifiedAccessGroupPolicyResult;
use Aws\Services\Ec2\Output\GetVpcResourcesBlockingEncryptionEnforcementResult;
use Aws\Services\Ec2\Output\GetVpnConnectionDeviceSampleConfigurationResult;
use Aws\Services\Ec2\Output\GetVpnConnectionDeviceTypesResult;
use Aws\Services\Ec2\Output\GetVpnTunnelReplacementStatusResult;
use Aws\Services\Ec2\Output\ImageAttribute;
use Aws\Services\Ec2\Output\ImportClientVpnClientCertificateRevocationListResult;
use Aws\Services\Ec2\Output\ImportImageResult;
use Aws\Services\Ec2\Output\ImportInstanceResult;
use Aws\Services\Ec2\Output\ImportKeyPairResult;
use Aws\Services\Ec2\Output\ImportSnapshotResult;
use Aws\Services\Ec2\Output\ImportVolumeResult;
use Aws\Services\Ec2\Output\InstanceAttribute;
use Aws\Services\Ec2\Output\KeyPair;
use Aws\Services\Ec2\Output\ListImagesInRecycleBinResult;
use Aws\Services\Ec2\Output\ListSnapshotsInRecycleBinResult;
use Aws\Services\Ec2\Output\ListVolumesInRecycleBinResult;
use Aws\Services\Ec2\Output\LockSnapshotResult;
use Aws\Services\Ec2\Output\ModifyAccountVpcEncryptionControlResult;
use Aws\Services\Ec2\Output\ModifyAddressAttributeResult;
use Aws\Services\Ec2\Output\ModifyApplicationStatusCheckResult;
use Aws\Services\Ec2\Output\ModifyAvailabilityZoneGroupResult;
use Aws\Services\Ec2\Output\ModifyCapacityReservationFleetResult;
use Aws\Services\Ec2\Output\ModifyCapacityReservationResult;
use Aws\Services\Ec2\Output\ModifyClientVpnEndpointAuthorizationPolicyResult;
use Aws\Services\Ec2\Output\ModifyClientVpnEndpointResult;
use Aws\Services\Ec2\Output\ModifyDefaultCreditSpecificationResult;
use Aws\Services\Ec2\Output\ModifyEbsDefaultKmsKeyIdResult;
use Aws\Services\Ec2\Output\ModifyFleetResult;
use Aws\Services\Ec2\Output\ModifyFpgaImageAttributeResult;
use Aws\Services\Ec2\Output\ModifyHostsResult;
use Aws\Services\Ec2\Output\ModifyInstanceCapacityReservationAttributesResult;
use Aws\Services\Ec2\Output\ModifyInstanceConnectEndpointResult;
use Aws\Services\Ec2\Output\ModifyInstanceCpuOptionsResult;
use Aws\Services\Ec2\Output\ModifyInstanceCreditSpecificationResult;
use Aws\Services\Ec2\Output\ModifyInstanceEventStartTimeResult;
use Aws\Services\Ec2\Output\ModifyInstanceEventWindowResult;
use Aws\Services\Ec2\Output\ModifyInstanceMaintenanceOptionsResult;
use Aws\Services\Ec2\Output\ModifyInstanceMetadataDefaultsResult;
use Aws\Services\Ec2\Output\ModifyInstanceMetadataOptionsResult;
use Aws\Services\Ec2\Output\ModifyInstanceNetworkPerformanceResult;
use Aws\Services\Ec2\Output\ModifyInstancePlacementResult;
use Aws\Services\Ec2\Output\ModifyIpamPolicyAllocationRulesResult;
use Aws\Services\Ec2\Output\ModifyIpamPoolAllocationResult;
use Aws\Services\Ec2\Output\ModifyIpamPoolResult;
use Aws\Services\Ec2\Output\ModifyIpamPrefixListResolverResult;
use Aws\Services\Ec2\Output\ModifyIpamPrefixListResolverTargetResult;
use Aws\Services\Ec2\Output\ModifyIpamResourceCidrResult;
use Aws\Services\Ec2\Output\ModifyIpamResourceDiscoveryResult;
use Aws\Services\Ec2\Output\ModifyIpamResult;
use Aws\Services\Ec2\Output\ModifyIpamRoutingPolicyRegistrationResult;
use Aws\Services\Ec2\Output\ModifyIpamScopeResult;
use Aws\Services\Ec2\Output\ModifyLaunchTemplateResult;
use Aws\Services\Ec2\Output\ModifyLocalGatewayRouteResult;
use Aws\Services\Ec2\Output\ModifyManagedPrefixListResult;
use Aws\Services\Ec2\Output\ModifyManagedResourceVisibilityResult;
use Aws\Services\Ec2\Output\ModifyMetricCategoryResult;
use Aws\Services\Ec2\Output\ModifyNetworkingFlexCostAllocationPolicyResult;
use Aws\Services\Ec2\Output\ModifyPrivateDnsNameOptionsResult;
use Aws\Services\Ec2\Output\ModifyPublicIpDnsNameOptionsResult;
use Aws\Services\Ec2\Output\ModifyReservedInstancesResult;
use Aws\Services\Ec2\Output\ModifyRouteServerResult;
use Aws\Services\Ec2\Output\ModifySecurityGroupRulesResult;
use Aws\Services\Ec2\Output\ModifySnapshotTierResult;
use Aws\Services\Ec2\Output\ModifySpotFleetRequestResponse;
use Aws\Services\Ec2\Output\ModifyTrafficMirrorFilterNetworkServicesResult;
use Aws\Services\Ec2\Output\ModifyTrafficMirrorFilterRuleResult;
use Aws\Services\Ec2\Output\ModifyTrafficMirrorSessionResult;
use Aws\Services\Ec2\Output\ModifyTransitGatewayAttachmentNatConfigurationResult;
use Aws\Services\Ec2\Output\ModifyTransitGatewayMeteringPolicyResult;
use Aws\Services\Ec2\Output\ModifyTransitGatewayNetworkFunctionAttachmentResult;
use Aws\Services\Ec2\Output\ModifyTransitGatewayPeeringAttachmentResult;
use Aws\Services\Ec2\Output\ModifyTransitGatewayPolicyTableEntryResult;
use Aws\Services\Ec2\Output\ModifyTransitGatewayPrefixListReferenceResult;
use Aws\Services\Ec2\Output\ModifyTransitGatewayResult;
use Aws\Services\Ec2\Output\ModifyTransitGatewayVpcAttachmentResult;
use Aws\Services\Ec2\Output\ModifyVerifiedAccessEndpointPolicyResult;
use Aws\Services\Ec2\Output\ModifyVerifiedAccessEndpointResult;
use Aws\Services\Ec2\Output\ModifyVerifiedAccessGroupPolicyResult;
use Aws\Services\Ec2\Output\ModifyVerifiedAccessGroupResult;
use Aws\Services\Ec2\Output\ModifyVerifiedAccessInstanceLoggingConfigurationResult;
use Aws\Services\Ec2\Output\ModifyVerifiedAccessInstanceResult;
use Aws\Services\Ec2\Output\ModifyVerifiedAccessTrustProviderResult;
use Aws\Services\Ec2\Output\ModifyVolumeResult;
use Aws\Services\Ec2\Output\ModifyVpcBlockPublicAccessExclusionResult;
use Aws\Services\Ec2\Output\ModifyVpcBlockPublicAccessOptionsResult;
use Aws\Services\Ec2\Output\ModifyVpcEncryptionControlResult;
use Aws\Services\Ec2\Output\ModifyVpcEndpointConnectionNotificationResult;
use Aws\Services\Ec2\Output\ModifyVpcEndpointPayerResponsibilityResult;
use Aws\Services\Ec2\Output\ModifyVpcEndpointResult;
use Aws\Services\Ec2\Output\ModifyVpcEndpointServiceConfigurationResult;
use Aws\Services\Ec2\Output\ModifyVpcEndpointServicePayerResponsibilityResult;
use Aws\Services\Ec2\Output\ModifyVpcEndpointServicePermissionsResult;
use Aws\Services\Ec2\Output\ModifyVpcPeeringConnectionOptionsResult;
use Aws\Services\Ec2\Output\ModifyVpcTenancyResult;
use Aws\Services\Ec2\Output\ModifyVpnConnectionOptionsResult;
use Aws\Services\Ec2\Output\ModifyVpnConnectionResult;
use Aws\Services\Ec2\Output\ModifyVpnTunnelCertificateResult;
use Aws\Services\Ec2\Output\ModifyVpnTunnelOptionsResult;
use Aws\Services\Ec2\Output\MonitorInstancesResult;
use Aws\Services\Ec2\Output\MoveAddressToVpcResult;
use Aws\Services\Ec2\Output\MoveByoipCidrToIpamResult;
use Aws\Services\Ec2\Output\MoveCapacityReservationInstancesResult;
use Aws\Services\Ec2\Output\ProvisionByoipCidrResult;
use Aws\Services\Ec2\Output\ProvisionIpamByoasnResult;
use Aws\Services\Ec2\Output\ProvisionIpamPoolCidrResult;
use Aws\Services\Ec2\Output\ProvisionPublicIpv4PoolCidrResult;
use Aws\Services\Ec2\Output\PurchaseCapacityBlockExtensionResult;
use Aws\Services\Ec2\Output\PurchaseCapacityBlockResult;
use Aws\Services\Ec2\Output\PurchaseHostReservationResult;
use Aws\Services\Ec2\Output\PurchaseReservedInstancesOfferingResult;
use Aws\Services\Ec2\Output\PurchaseScheduledInstancesResult;
use Aws\Services\Ec2\Output\RegisterImageResult;
use Aws\Services\Ec2\Output\RegisterInstanceEventNotificationAttributesResult;
use Aws\Services\Ec2\Output\RegisterTransitGatewayMulticastGroupMembersResult;
use Aws\Services\Ec2\Output\RegisterTransitGatewayMulticastGroupSourcesResult;
use Aws\Services\Ec2\Output\RejectCapacityReservationBillingOwnershipResult;
use Aws\Services\Ec2\Output\RejectTransitGatewayClientVpnAttachmentResult;
use Aws\Services\Ec2\Output\RejectTransitGatewayMulticastDomainAssociationsResult;
use Aws\Services\Ec2\Output\RejectTransitGatewayPeeringAttachmentResult;
use Aws\Services\Ec2\Output\RejectTransitGatewayVpcAttachmentResult;
use Aws\Services\Ec2\Output\RejectVpcEndpointConnectionsResult;
use Aws\Services\Ec2\Output\RejectVpcPeeringConnectionResult;
use Aws\Services\Ec2\Output\ReleaseHostsResult;
use Aws\Services\Ec2\Output\ReleaseIpamPoolAllocationResult;
use Aws\Services\Ec2\Output\ReplaceIamInstanceProfileAssociationResult;
use Aws\Services\Ec2\Output\ReplaceImageCriteriaInAllowedImagesSettingsResult;
use Aws\Services\Ec2\Output\ReplaceImageInstanceTypeSpecificationResult;
use Aws\Services\Ec2\Output\ReplaceNetworkAclAssociationResult;
use Aws\Services\Ec2\Output\ReplaceRouteTableAssociationResult;
use Aws\Services\Ec2\Output\ReplaceTransitGatewayRouteResult;
use Aws\Services\Ec2\Output\ReplaceVpnTunnelResult;
use Aws\Services\Ec2\Output\RequestSpotFleetResponse;
use Aws\Services\Ec2\Output\RequestSpotInstancesResult;
use Aws\Services\Ec2\Output\Reservation;
use Aws\Services\Ec2\Output\ResetAddressAttributeResult;
use Aws\Services\Ec2\Output\ResetEbsDefaultKmsKeyIdResult;
use Aws\Services\Ec2\Output\ResetFpgaImageAttributeResult;
use Aws\Services\Ec2\Output\RestoreAddressToClassicResult;
use Aws\Services\Ec2\Output\RestoreImageFromRecycleBinResult;
use Aws\Services\Ec2\Output\RestoreManagedPrefixListVersionResult;
use Aws\Services\Ec2\Output\RestoreSnapshotFromRecycleBinResult;
use Aws\Services\Ec2\Output\RestoreSnapshotTierResult;
use Aws\Services\Ec2\Output\RestoreVolumeFromRecycleBinResult;
use Aws\Services\Ec2\Output\RevokeClientVpnIngressResult;
use Aws\Services\Ec2\Output\RevokeSecurityGroupEgressResult;
use Aws\Services\Ec2\Output\RevokeSecurityGroupIngressResult;
use Aws\Services\Ec2\Output\RunScheduledInstancesResult;
use Aws\Services\Ec2\Output\SearchLocalGatewayRoutesResult;
use Aws\Services\Ec2\Output\SearchTransitGatewayMulticastGroupsResult;
use Aws\Services\Ec2\Output\SearchTransitGatewayRoutesResult;
use Aws\Services\Ec2\Output\Snapshot;
use Aws\Services\Ec2\Output\StartDeclarativePoliciesReportResult;
use Aws\Services\Ec2\Output\StartInstancesResult;
use Aws\Services\Ec2\Output\StartNetworkInsightsAccessScopeAnalysisResult;
use Aws\Services\Ec2\Output\StartNetworkInsightsAnalysisResult;
use Aws\Services\Ec2\Output\StartVpcEndpointServicePrivateDnsVerificationResult;
use Aws\Services\Ec2\Output\StopInstancesResult;
use Aws\Services\Ec2\Output\TerminateClientVpnConnectionsResult;
use Aws\Services\Ec2\Output\TerminateInstancesResult;
use Aws\Services\Ec2\Output\UnassignIpv6AddressesResult;
use Aws\Services\Ec2\Output\UnassignPrivateNatGatewayAddressResult;
use Aws\Services\Ec2\Output\UnlockSnapshotResult;
use Aws\Services\Ec2\Output\UnmonitorInstancesResult;
use Aws\Services\Ec2\Output\UpdateCapacityManagerMonitoredTagKeysResult;
use Aws\Services\Ec2\Output\UpdateCapacityManagerOrganizationsAccessResult;
use Aws\Services\Ec2\Output\UpdateInterruptibleCapacityReservationAllocationResult;
use Aws\Services\Ec2\Output\UpdateSecurityGroupRuleDescriptionsEgressResult;
use Aws\Services\Ec2\Output\UpdateSecurityGroupRuleDescriptionsIngressResult;
use Aws\Services\Ec2\Output\ValidateSecurityGroupQuotasForInterfaceResult;
use Aws\Services\Ec2\Output\Volume;
use Aws\Services\Ec2\Output\VolumeAttachment;
use Aws\Services\Ec2\Output\WithdrawByoipCidrResult;
use Aws\Services\Ec2\Shape\Unit;
use Smithy\Client\Pagination\Paginator;
use Smithy\Client\Plugin\PluginCollection;
use Smithy\Client\RequestOverrideConfig;
use Smithy\Client\Waiter\WaiterConfig;
use Smithy\Client\Waiter\WaiterFailureException;
use Smithy\Client\Waiter\WaiterResult;

/**
 * Client for the Ec2 service.
 *
 * Emitted by ClientGenerator. Every operation method is a thin
 * typed wrapper around AbstractAwsClient::executeOperation().
 * the pipeline, retry loop, endpoint resolver, signer, and
 * transport all live on the base class.
 *
 * Amazon Elastic Compute Cloud This is the Amazon EC2 API Reference. It provides descriptions, API request parameters,
 * and the XML response for each of the Amazon EC2 Query API actions. Note that the Amazon EC2 API includes actions for
 * Amazon EC2 plus additional services, such as Amazon EBS and Amazon VPC. Learn more To learn about using the Query
 * API, see Using the API for Amazon EC2. To learn about the permissions required to call an Amazon EC2 API action, see
 * Actions, resources, and condition keys for Amazon EC2. To get the list of API actions by service and resource, see
 * Actions by service. To get the alphabetical list of API actions, see . To get descriptions of the API error codes,
 * see Error codes for the Amazon EC2 API. Alternatively, use one of the following methods to access the Amazon EC2 API,
 * instead of using the Query API directly: Amazon Web Services CLI Command Reference - ec2 commands CloudFormation -
 * Amazon EC2 resource type reference Amazon Web Services Tools for PowerShell Cmdlet Reference - Amazon EC2 cmdlets
 * Amazon Web Services SDKs
 */
final class Ec2Client extends AbstractAwsClient implements Ec2ClientInterface
{
    public function __construct(
        AbstractAwsClientConfig $config,
        PluginCollection $plugins = new PluginCollection()
    )
    {
        parent::__construct(
            $config->withService(Ec2Service::instance()),
            $plugins
        );
    }

    /**
     * Accepts an Elastic IP address transfer. For more information, see Accept a transferred Elastic IP address in the
     * Amazon VPC User Guide.
     */
    public function acceptAddressTransfer(
        AcceptAddressTransferRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AcceptAddressTransferResult
    {
        /** @var AcceptAddressTransferResult */
        return $this->executeOperation(
            AcceptAddressTransferOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Accepts a request to assign billing of the available capacity of a shared Capacity Reservation to your account. For
     * more information, see Billing assignment for shared Amazon EC2 Capacity Reservations.
     */
    public function acceptCapacityReservationBillingOwnership(
        AcceptCapacityReservationBillingOwnershipRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AcceptCapacityReservationBillingOwnershipResult
    {
        /** @var AcceptCapacityReservationBillingOwnershipResult */
        return $this->executeOperation(
            AcceptCapacityReservationBillingOwnershipOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Accepts the Convertible Reserved Instance exchange quote described in the GetReservedInstancesExchangeQuote call.
     */
    public function acceptReservedInstancesExchangeQuote(
        AcceptReservedInstancesExchangeQuoteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AcceptReservedInstancesExchangeQuoteResult
    {
        /** @var AcceptReservedInstancesExchangeQuoteResult */
        return $this->executeOperation(
            AcceptReservedInstancesExchangeQuoteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Accepts a Transit Gateway attachment request for a Client VPN endpoint. The Transit Gateway owner must accept the
     * attachment request before the Client VPN endpoint can route traffic through the Transit Gateway.
     */
    public function acceptTransitGatewayClientVpnAttachment(
        AcceptTransitGatewayClientVpnAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AcceptTransitGatewayClientVpnAttachmentResult
    {
        /** @var AcceptTransitGatewayClientVpnAttachmentResult */
        return $this->executeOperation(
            AcceptTransitGatewayClientVpnAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Accepts a request to associate subnets with a transit gateway multicast domain.
     */
    public function acceptTransitGatewayMulticastDomainAssociations(
        ?AcceptTransitGatewayMulticastDomainAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): AcceptTransitGatewayMulticastDomainAssociationsResult
    {
        /** @var AcceptTransitGatewayMulticastDomainAssociationsResult */
        return $this->executeOperation(
            AcceptTransitGatewayMulticastDomainAssociationsOperation::instance(),
            $input ?? new AcceptTransitGatewayMulticastDomainAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Accepts a transit gateway peering attachment request. The peering attachment must be in the pendingAcceptance state.
     */
    public function acceptTransitGatewayPeeringAttachment(
        AcceptTransitGatewayPeeringAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AcceptTransitGatewayPeeringAttachmentResult
    {
        /** @var AcceptTransitGatewayPeeringAttachmentResult */
        return $this->executeOperation(
            AcceptTransitGatewayPeeringAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Accepts a request to attach a VPC to a transit gateway. The VPC attachment must be in the pendingAcceptance state.
     * Use DescribeTransitGatewayVpcAttachments to view your pending VPC attachment requests. Use
     * RejectTransitGatewayVpcAttachment to reject a VPC attachment request.
     */
    public function acceptTransitGatewayVpcAttachment(
        AcceptTransitGatewayVpcAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AcceptTransitGatewayVpcAttachmentResult
    {
        /** @var AcceptTransitGatewayVpcAttachmentResult */
        return $this->executeOperation(
            AcceptTransitGatewayVpcAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Accepts connection requests to your VPC endpoint service.
     */
    public function acceptVpcEndpointConnections(
        AcceptVpcEndpointConnectionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AcceptVpcEndpointConnectionsResult
    {
        /** @var AcceptVpcEndpointConnectionsResult */
        return $this->executeOperation(
            AcceptVpcEndpointConnectionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Accept a VPC peering connection request. To accept a request, the VPC peering connection must be in the
     * pending-acceptance state, and you must be the owner of the peer VPC. Use DescribeVpcPeeringConnections to view your
     * outstanding VPC peering connection requests. For an inter-Region VPC peering connection request, you must accept the
     * VPC peering connection in the Region of the accepter VPC. If the requester allows multipath resilience, accepting the
     * request also allows multipath resilience for the accepter VPC, and the multipathResilienceStatus of the VPC peering
     * connection becomes enabled. Additional charges apply. For more information, see Amazon VPC pricing. To stop allowing
     * multipath resilience for the accepter VPC, use ModifyVpcPeeringConnectionOptions and set AllowMultipathResilience to
     * false.
     */
    public function acceptVpcPeeringConnection(
        AcceptVpcPeeringConnectionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AcceptVpcPeeringConnectionResult
    {
        /** @var AcceptVpcPeeringConnectionResult */
        return $this->executeOperation(
            AcceptVpcPeeringConnectionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Advertises an IPv4 or IPv6 address range that is provisioned for use with your Amazon Web Services resources through
     * bring your own IP addresses (BYOIP). You can perform this operation at most once every 10 seconds, even if you
     * specify different address ranges each time. We recommend that you stop advertising the BYOIP CIDR from other
     * locations when you advertise it from Amazon Web Services. To minimize down time, you can configure your Amazon Web
     * Services resources to use an address from a BYOIP CIDR before it is advertised, and then simultaneously stop
     * advertising it from the current location and start advertising it through Amazon Web Services. It can take a few
     * minutes before traffic to the specified addresses starts routing to Amazon Web Services because of BGP propagation
     * delays.
     */
    public function advertiseByoipCidr(
        AdvertiseByoipCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AdvertiseByoipCidrResult
    {
        /** @var AdvertiseByoipCidrResult */
        return $this->executeOperation(
            AdvertiseByoipCidrOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Allocates an Elastic IP address to your Amazon Web Services account. After you allocate the Elastic IP address you
     * can associate it with an instance or network interface. After you release an Elastic IP address, it is released to
     * the IP address pool and can be allocated to a different Amazon Web Services account. You can allocate an Elastic IP
     * address from one of the following address pools: Amazon's pool of IPv4 addresses Public IPv4 address range that you
     * own and bring to your Amazon Web Services account using Bring Your Own IP Addresses (BYOIP) An IPv4 IPAM pool with an
     * Amazon-provided or BYOIP public IPv4 address range IPv4 addresses from your on-premises network made available for
     * use with an Outpost using a customer-owned IP address pool (CoIP pool) For more information, see Elastic IP Addresses
     * in the Amazon EC2 User Guide. If you release an Elastic IP address, you might be able to recover it. You cannot
     * recover an Elastic IP address that you released after it is allocated to another Amazon Web Services account. To
     * attempt to recover an Elastic IP address that you released, specify it in this operation. You can allocate a carrier
     * IP address which is a public IP address from a telecommunication carrier, to a network interface which resides in a
     * subnet in a Wavelength Zone (for example an EC2 instance).
     */
    public function allocateAddress(
        ?AllocateAddressRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): AllocateAddressResult
    {
        /** @var AllocateAddressResult */
        return $this->executeOperation(
            AllocateAddressOperation::instance(),
            $input ?? new AllocateAddressRequest(),
            $overrides
        );
    }

    /**
     * Allocates a Dedicated Host to your account. At a minimum, specify the supported instance type or instance family, the
     * Availability Zone in which to allocate the host, and the number of hosts to allocate.
     */
    public function allocateHosts(
        ?AllocateHostsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): AllocateHostsResult
    {
        /** @var AllocateHostsResult */
        return $this->executeOperation(
            AllocateHostsOperation::instance(),
            $input ?? new AllocateHostsRequest(),
            $overrides
        );
    }

    /**
     * Allocate a CIDR from an IPAM pool. The Region you use should be the IPAM pool locale. The locale is the Amazon Web
     * Services Region where this IPAM pool is available for allocations. In IPAM, an allocation is a CIDR assignment from
     * an IPAM pool to another IPAM pool or to a resource. For more information, see Allocate CIDRs in the Amazon VPC IPAM
     * User Guide. This action creates an allocation with strong consistency. The returned CIDR will not overlap with any
     * other allocations from the same pool.
     */
    public function allocateIpamPoolCidr(
        AllocateIpamPoolCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AllocateIpamPoolCidrResult
    {
        /** @var AllocateIpamPoolCidrResult */
        return $this->executeOperation(
            AllocateIpamPoolCidrOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Applies a security group to the association between the target network and the Client VPN endpoint. This action
     * replaces the existing security groups with the specified security groups.
     */
    public function applySecurityGroupsToClientVpnTargetNetwork(
        ApplySecurityGroupsToClientVpnTargetNetworkRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ApplySecurityGroupsToClientVpnTargetNetworkResult
    {
        /** @var ApplySecurityGroupsToClientVpnTargetNetworkResult */
        return $this->executeOperation(
            ApplySecurityGroupsToClientVpnTargetNetworkOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Assigns the specified IPv6 addresses to the specified network interface. You can specify specific IPv6 addresses, or
     * you can specify the number of IPv6 addresses to be automatically assigned from the subnet's IPv6 CIDR block range.
     * You can assign as many IPv6 addresses to a network interface as you can assign private IPv4 addresses, and the limit
     * varies by instance type. You must specify either the IPv6 addresses or the IPv6 address count in the request. You can
     * optionally use Prefix Delegation on the network interface. You must specify either the IPV6 Prefix Delegation
     * prefixes, or the IPv6 Prefix Delegation count. For information, see Assigning prefixes to network interfaces in the
     * Amazon EC2 User Guide.
     */
    public function assignIpv6Addresses(
        AssignIpv6AddressesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssignIpv6AddressesResult
    {
        /** @var AssignIpv6AddressesResult */
        return $this->executeOperation(
            AssignIpv6AddressesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Assigns the specified secondary private IP addresses to the specified network interface. You can specify specific
     * secondary IP addresses, or you can specify the number of secondary IP addresses to be automatically assigned from the
     * subnet's CIDR block range. The number of secondary IP addresses that you can assign to an instance varies by instance
     * type. For more information about Elastic IP addresses, see Elastic IP Addresses in the Amazon EC2 User Guide. When
     * you move a secondary private IP address to another network interface, any Elastic IP address that is associated with
     * the IP address is also moved. Remapping an IP address is an asynchronous operation. When you move an IP address from
     * one network interface to another, check network/interfaces/macs/mac/local-ipv4s in the instance metadata to confirm
     * that the remapping is complete. You must specify either the IP addresses or the IP address count in the request. You
     * can optionally use Prefix Delegation on the network interface. You must specify either the IPv4 Prefix Delegation
     * prefixes, or the IPv4 Prefix Delegation count. For information, see Assigning prefixes to network interfaces in the
     * Amazon EC2 User Guide.
     */
    public function assignPrivateIpAddresses(
        AssignPrivateIpAddressesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssignPrivateIpAddressesResult
    {
        /** @var AssignPrivateIpAddressesResult */
        return $this->executeOperation(
            AssignPrivateIpAddressesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Assigns private IPv4 addresses to a private NAT gateway. For more information, see Work with NAT gateways in the
     * Amazon VPC User Guide.
     */
    public function assignPrivateNatGatewayAddress(
        AssignPrivateNatGatewayAddressRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssignPrivateNatGatewayAddressResult
    {
        /** @var AssignPrivateNatGatewayAddressResult */
        return $this->executeOperation(
            AssignPrivateNatGatewayAddressOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates an Elastic IP address, or carrier IP address (for instances that are in subnets in Wavelength Zones) with
     * an instance or a network interface. Before you can use an Elastic IP address, you must allocate it to your account.
     * If the Elastic IP address is already associated with a different instance, it is disassociated from that instance and
     * associated with the specified instance. If you associate an Elastic IP address with an instance that has an existing
     * Elastic IP address, the existing address is disassociated from the instance, but remains allocated to your account.
     * [Subnets in Wavelength Zones] You can associate an IP address from the telecommunication carrier to the instance or
     * network interface. You cannot associate an Elastic IP address with an interface in a different network border group.
     * This is an idempotent operation. If you perform the operation more than once, Amazon EC2 doesn't return an error, and
     * you may be charged for each time the Elastic IP address is remapped to the same instance. For more information, see
     * the Elastic IP Addresses section of Amazon EC2 Pricing.
     */
    public function associateAddress(
        ?AssociateAddressRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): AssociateAddressResult
    {
        /** @var AssociateAddressResult */
        return $this->executeOperation(
            AssociateAddressOperation::instance(),
            $input ?? new AssociateAddressRequest(),
            $overrides
        );
    }

    /**
     * Associates an application status check with instances or tags. Once you create an association, health monitoring
     * automatically begins for the specified instances or for instances that match the specified tags. The following rules
     * apply: You must specify either TargetTagAssociations or InstanceIds, but not both. Specifying both results in an
     * InvalidParameterCombination error. You must own the application status check. The check must already exist in your
     * account. You must not leave tag keys blank. You can create a maximum of 50 tag associations for each application
     * status check. You can use DisassociateApplicationStatusCheck to remove associations. You can associate tags so that
     * the application status check automatically monitors all current and future instances that have the specified tags.
     */
    public function associateApplicationStatusCheck(
        AssociateApplicationStatusCheckRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateApplicationStatusCheckResult
    {
        /** @var AssociateApplicationStatusCheckResult */
        return $this->executeOperation(
            AssociateApplicationStatusCheckOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Initiates a request to assign billing of the unused capacity of a shared Capacity Reservation to a consumer account
     * that is consolidated under the same Amazon Web Services organizations payer account. For more information, see
     * Billing assignment for shared Amazon EC2 Capacity Reservations.
     */
    public function associateCapacityReservationBillingOwner(
        AssociateCapacityReservationBillingOwnerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateCapacityReservationBillingOwnerResult
    {
        /** @var AssociateCapacityReservationBillingOwnerResult */
        return $this->executeOperation(
            AssociateCapacityReservationBillingOwnerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates a target network with a Client VPN endpoint. A target network is a subnet in a VPC. You can associate
     * multiple subnets from the same VPC with a Client VPN endpoint. You can associate only one subnet in each Availability
     * Zone. We recommend that you associate at least two subnets to provide Availability Zone redundancy. If you specified
     * a VPC when you created the Client VPN endpoint or if you have previous subnet associations, the specified subnet must
     * be in the same VPC. To specify a subnet that's in a different VPC, you must first modify the Client VPN endpoint
     * (ModifyClientVpnEndpoint) and change the VPC that's associated with it.
     */
    public function associateClientVpnTargetNetwork(
        AssociateClientVpnTargetNetworkRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateClientVpnTargetNetworkResult
    {
        /** @var AssociateClientVpnTargetNetworkResult */
        return $this->executeOperation(
            AssociateClientVpnTargetNetworkOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates a set of DHCP options (that you've previously created) with the specified VPC, or associates no DHCP
     * options with the VPC. After you associate the options with the VPC, any existing instances and all new instances that
     * you launch in that VPC use the options. You don't need to restart or relaunch the instances. They automatically pick
     * up the changes within a few hours, depending on how frequently the instance renews its DHCP lease. You can explicitly
     * renew the lease using the operating system on the instance. For more information, see DHCP option sets in the Amazon
     * VPC User Guide.
     */
    public function associateDhcpOptions(
        AssociateDhcpOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            AssociateDhcpOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates an Identity and Access Management (IAM) role with an Certificate Manager (ACM) certificate. This enables
     * the certificate to be used by the ACM for Nitro Enclaves application inside an enclave. For more information, see
     * Certificate Manager for Nitro Enclaves in the Amazon Web Services Nitro Enclaves User Guide. When the IAM role is
     * associated with the ACM certificate, the certificate, certificate chain, and encrypted private key are placed in an
     * Amazon S3 location that only the associated IAM role can access. The private key of the certificate is encrypted with
     * an Amazon Web Services managed key that has an attached attestation-based key policy. To enable the IAM role to
     * access the Amazon S3 object, you must grant it permission to call s3:GetObject on the Amazon S3 bucket returned by
     * the command. To enable the IAM role to access the KMS key, you must grant it permission to call kms:Decrypt on the
     * KMS key returned by the command. For more information, see Grant the role permission to access the certificate and
     * encryption key in the Amazon Web Services Nitro Enclaves User Guide.
     */
    public function associateEnclaveCertificateIamRole(
        AssociateEnclaveCertificateIamRoleRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateEnclaveCertificateIamRoleResult
    {
        /** @var AssociateEnclaveCertificateIamRoleResult */
        return $this->executeOperation(
            AssociateEnclaveCertificateIamRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates an IAM instance profile with a running or stopped instance. You cannot associate more than one IAM
     * instance profile with an instance.
     */
    public function associateIamInstanceProfile(
        AssociateIamInstanceProfileRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateIamInstanceProfileResult
    {
        /** @var AssociateIamInstanceProfileResult */
        return $this->executeOperation(
            AssociateIamInstanceProfileOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates one or more targets with an event window. Only one type of target (instance IDs, Dedicated Host IDs, or
     * tags) can be specified with an event window. For more information, see Define event windows for scheduled events in
     * the Amazon EC2 User Guide.
     */
    public function associateInstanceEventWindow(
        AssociateInstanceEventWindowRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateInstanceEventWindowResult
    {
        /** @var AssociateInstanceEventWindowResult */
        return $this->executeOperation(
            AssociateInstanceEventWindowOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates your Autonomous System Number (ASN) with a BYOIP CIDR that you own in the same Amazon Web Services Region.
     * For more information, see Tutorial: Bring your ASN to IPAM in the Amazon VPC IPAM guide. After the association
     * succeeds, the ASN is eligible for advertisement. You can view the association with DescribeByoipCidrs. You can
     * advertise the CIDR with AdvertiseByoipCidr.
     */
    public function associateIpamByoasn(
        AssociateIpamByoasnRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateIpamByoasnResult
    {
        /** @var AssociateIpamByoasnResult */
        return $this->executeOperation(
            AssociateIpamByoasnOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates an IPAM resource discovery with an Amazon VPC IPAM. A resource discovery is an IPAM component that enables
     * IPAM to manage and monitor resources that belong to the owning account.
     */
    public function associateIpamResourceDiscovery(
        AssociateIpamResourceDiscoveryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateIpamResourceDiscoveryResult
    {
        /** @var AssociateIpamResourceDiscoveryResult */
        return $this->executeOperation(
            AssociateIpamResourceDiscoveryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates an additional KMS key with an encrypted Amazon EBS snapshot. With the associated key, you have a second,
     * independent way to access the snapshot's data, in addition to the key the snapshot is already encrypted under.
     * Associating a key doesn't re-encrypt the snapshot or grant access to its original key. For more information, see
     * Associated KMS keys in the Amazon EBS User Guide.
     */
    public function associateKmsKeyId(
        AssociateKmsKeyIdRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateKmsKeyIdResult
    {
        /** @var AssociateKmsKeyIdResult */
        return $this->executeOperation(
            AssociateKmsKeyIdOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates Elastic IP addresses (EIPs) and private IPv4 addresses with a public NAT gateway. For more information,
     * see Work with NAT gateways in the Amazon VPC User Guide. By default, you can associate up to 2 Elastic IP addresses
     * per public NAT gateway. You can increase the limit by requesting a quota adjustment. For more information, see
     * Elastic IP address quotas in the Amazon VPC User Guide. When you associate an EIP or secondary EIPs with a public NAT
     * gateway, the network border group of the EIPs must match the network border group of the Availability Zone (AZ) that
     * the public NAT gateway is in. If it's not the same, the EIP will fail to associate. You can see the network border
     * group for the subnet's AZ by viewing the details of the subnet. Similarly, you can view the network border group of
     * an EIP by viewing the details of the EIP address. For more information about network border groups and EIPs, see
     * Allocate an Elastic IP address in the Amazon VPC User Guide.
     */
    public function associateNatGatewayAddress(
        AssociateNatGatewayAddressRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateNatGatewayAddressResult
    {
        /** @var AssociateNatGatewayAddressResult */
        return $this->executeOperation(
            AssociateNatGatewayAddressOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates a flex cost allocation policy with one or more network resources. You can associate the policy directly
     * with specific resources by resource ID, or you can associate it with a scope of resources in an account, Amazon VPC,
     * or subnet. The following limits apply: A request can associate up to 20 resources. A policy can have up to 100 active
     * associations. A network resource can have only one active association, across all policies. If a resource is already
     * associated, the response includes it in the failures with the code ResourceAlreadyAssociated.
     */
    public function associateNetworkingFlexCostAllocationPolicy(
        AssociateNetworkingFlexCostAllocationPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateNetworkingFlexCostAllocationPolicyResult
    {
        /** @var AssociateNetworkingFlexCostAllocationPolicyResult */
        return $this->executeOperation(
            AssociateNetworkingFlexCostAllocationPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates a route server with a VPC to enable dynamic route updates. A route server association is the connection
     * established between a route server and a VPC. For more information see Dynamic routing in your VPC with VPC Route
     * Server in the Amazon VPC User Guide.
     */
    public function associateRouteServer(
        AssociateRouteServerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateRouteServerResult
    {
        /** @var AssociateRouteServerResult */
        return $this->executeOperation(
            AssociateRouteServerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates a subnet in your VPC or an internet gateway or virtual private gateway attached to your VPC with a route
     * table in your VPC. This association causes traffic from the subnet or gateway to be routed according to the routes in
     * the route table. The action returns an association ID, which you need in order to disassociate the route table later.
     * A route table can be associated with multiple subnets. For more information, see Route tables in the Amazon VPC User
     * Guide.
     */
    public function associateRouteTable(
        AssociateRouteTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateRouteTableResult
    {
        /** @var AssociateRouteTableResult */
        return $this->executeOperation(
            AssociateRouteTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates a security group with another VPC in the same Region. This enables you to use the same security group with
     * network interfaces and instances in the specified VPC. The VPC you want to associate the security group with must be
     * in the same Region. You can associate the security group with another VPC if your account owns the VPC or if the VPC
     * was shared with you. You must own the security group. You cannot use this feature with default security groups. You
     * cannot use this feature with the default VPC.
     */
    public function associateSecurityGroupVpc(
        AssociateSecurityGroupVpcRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateSecurityGroupVpcResult
    {
        /** @var AssociateSecurityGroupVpcResult */
        return $this->executeOperation(
            AssociateSecurityGroupVpcOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates a CIDR block with your subnet. You can only associate a single IPv6 CIDR block with your subnet.
     */
    public function associateSubnetCidrBlock(
        AssociateSubnetCidrBlockRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateSubnetCidrBlockResult
    {
        /** @var AssociateSubnetCidrBlockResult */
        return $this->executeOperation(
            AssociateSubnetCidrBlockOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates the specified subnets and transit gateway attachments with the specified transit gateway multicast domain.
     * The transit gateway attachment must be in the available state before you can add a resource. Use
     * DescribeTransitGatewayAttachments to see the state of the attachment.
     */
    public function associateTransitGatewayMulticastDomain(
        AssociateTransitGatewayMulticastDomainRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateTransitGatewayMulticastDomainResult
    {
        /** @var AssociateTransitGatewayMulticastDomainResult */
        return $this->executeOperation(
            AssociateTransitGatewayMulticastDomainOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates the specified transit gateway attachment with a transit gateway policy table.
     */
    public function associateTransitGatewayPolicyTable(
        AssociateTransitGatewayPolicyTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateTransitGatewayPolicyTableResult
    {
        /** @var AssociateTransitGatewayPolicyTableResult */
        return $this->executeOperation(
            AssociateTransitGatewayPolicyTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates the specified attachment with the specified transit gateway route table. You can associate only one route
     * table with an attachment.
     */
    public function associateTransitGatewayRouteTable(
        AssociateTransitGatewayRouteTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateTransitGatewayRouteTableResult
    {
        /** @var AssociateTransitGatewayRouteTableResult */
        return $this->executeOperation(
            AssociateTransitGatewayRouteTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates a branch network interface with a trunk network interface. Before you create the association, use
     * CreateNetworkInterface command and set the interface type to trunk. You must also create a network interface for each
     * branch network interface that you want to associate with the trunk network interface.
     */
    public function associateTrunkInterface(
        AssociateTrunkInterfaceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateTrunkInterfaceResult
    {
        /** @var AssociateTrunkInterfaceResult */
        return $this->executeOperation(
            AssociateTrunkInterfaceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates a CIDR block with your VPC. You can associate a secondary IPv4 CIDR block, an Amazon-provided IPv6 CIDR
     * block, or an IPv6 CIDR block from an IPv6 address pool that you provisioned through bring your own IP addresses
     * (BYOIP). You must specify one of the following in the request: an IPv4 CIDR block, an IPv6 pool, or an
     * Amazon-provided IPv6 CIDR block. For more information about associating CIDR blocks with your VPC and applicable
     * restrictions, see IP addressing for your VPCs and subnets in the Amazon VPC User Guide.
     */
    public function associateVpcCidrBlock(
        AssociateVpcCidrBlockRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateVpcCidrBlockResult
    {
        /** @var AssociateVpcCidrBlockResult */
        return $this->executeOperation(
            AssociateVpcCidrBlockOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * This action is deprecated. Links an EC2-Classic instance to a ClassicLink-enabled VPC through one or more of the VPC
     * security groups. You cannot link an EC2-Classic instance to more than one VPC at a time. You can only link an
     * instance that's in the running state. An instance is automatically unlinked from a VPC when it's stopped - you can
     * link it to the VPC again when you restart it. After you've linked an instance, you cannot change the VPC security
     * groups that are associated with it. To change the security groups, you must first unlink the instance, and then link
     * it again. Linking your instance to a VPC is sometimes referred to as attaching your instance.
     */
    public function attachClassicLinkVpc(
        AttachClassicLinkVpcRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AttachClassicLinkVpcResult
    {
        /** @var AttachClassicLinkVpcResult */
        return $this->executeOperation(
            AttachClassicLinkVpcOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches a watermark to a non-public AMI. The watermark is a structured identifier that automatically propagates to
     * all derivative images created through CreateImage, and CopyImage. Only the AMI owner can attach watermarks.
     * Watermarks cannot be added to public AMIs.
     */
    public function attachImageWatermark(
        AttachImageWatermarkRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AttachImageWatermarkResult
    {
        /** @var AttachImageWatermarkResult */
        return $this->executeOperation(
            AttachImageWatermarkOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches an internet gateway or a virtual private gateway to a VPC, enabling connectivity between the internet and
     * the VPC. For more information, see Internet gateways in the Amazon VPC User Guide.
     */
    public function attachInternetGateway(
        AttachInternetGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            AttachInternetGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches a network interface to an instance.
     */
    public function attachNetworkInterface(
        AttachNetworkInterfaceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AttachNetworkInterfaceResult
    {
        /** @var AttachNetworkInterfaceResult */
        return $this->executeOperation(
            AttachNetworkInterfaceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches the specified Amazon Web Services Verified Access trust provider to the specified Amazon Web Services
     * Verified Access instance.
     */
    public function attachVerifiedAccessTrustProvider(
        AttachVerifiedAccessTrustProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AttachVerifiedAccessTrustProviderResult
    {
        /** @var AttachVerifiedAccessTrustProviderResult */
        return $this->executeOperation(
            AttachVerifiedAccessTrustProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches an Amazon EBS volume to a running or stopped instance, and exposes it to the instance with the specified
     * device name. The maximum number of Amazon EBS volumes that you can attach to an instance depends on the instance
     * type. If you exceed the volume attachment limit for an instance type, the attachment request fails with the
     * AttachmentLimitExceeded error. For more information, see Instance volume limits. After you attach an EBS volume, you
     * must make it available for use. For more information, see Make an EBS volume available for use. If a volume has an
     * Amazon Web Services Marketplace product code: The volume can be attached only to a stopped instance. Amazon Web
     * Services Marketplace product codes are copied from the volume to the instance. You must be subscribed to the product.
     * The instance type and operating system of the instance must support the product. For example, you can't detach a
     * volume from a Windows instance and attach it to a Linux instance. For more information, see Attach an Amazon EBS
     * volume to an instance in the Amazon EBS User Guide.
     */
    public function attachVolume(AttachVolumeRequest $input, ?RequestOverrideConfig $overrides = null): VolumeAttachment
    {
        /** @var VolumeAttachment */
        return $this->executeOperation(
            AttachVolumeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches an available virtual private gateway to a VPC. You can attach one virtual private gateway to one VPC at a
     * time. For more information, see Amazon Web Services Site-to-Site VPN in the Amazon Web Services Site-to-Site VPN User
     * Guide.
     */
    public function attachVpnGateway(
        AttachVpnGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AttachVpnGatewayResult
    {
        /** @var AttachVpnGatewayResult */
        return $this->executeOperation(
            AttachVpnGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds an ingress authorization rule to a Client VPN endpoint. Ingress authorization rules act as firewall rules that
     * grant access to networks. You must configure ingress authorization rules to enable clients to access resources in
     * Amazon Web Services or on-premises networks.
     */
    public function authorizeClientVpnIngress(
        AuthorizeClientVpnIngressRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AuthorizeClientVpnIngressResult
    {
        /** @var AuthorizeClientVpnIngressResult */
        return $this->executeOperation(
            AuthorizeClientVpnIngressOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds the specified outbound (egress) rules to a security group. An outbound rule permits instances to send traffic to
     * the specified IPv4 or IPv6 address ranges, the IP address ranges specified by a prefix list, or the instances that
     * are associated with a source security group. For more information, see Security group rules. You must specify exactly
     * one of the following destinations: an IPv4 or IPv6 address range, a prefix list, or a security group. You must
     * specify a protocol for each rule (for example, TCP). If the protocol is TCP or UDP, you must also specify a port or
     * port range. If the protocol is ICMP or ICMPv6, you must also specify the ICMP type and code. Rule changes are
     * propagated to instances associated with the security group as quickly as possible. However, a small delay might
     * occur. For examples of rules that you can add to security groups for specific access scenarios, see Security group
     * rules for different use cases in the Amazon EC2 User Guide. For information about security group quotas, see Amazon
     * VPC quotas in the Amazon VPC User Guide.
     */
    public function authorizeSecurityGroupEgress(
        AuthorizeSecurityGroupEgressRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AuthorizeSecurityGroupEgressResult
    {
        /** @var AuthorizeSecurityGroupEgressResult */
        return $this->executeOperation(
            AuthorizeSecurityGroupEgressOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds the specified inbound (ingress) rules to a security group. An inbound rule permits instances to receive traffic
     * from the specified IPv4 or IPv6 address range, the IP address ranges that are specified by a prefix list, or the
     * instances that are associated with a destination security group. For more information, see Security group rules. You
     * must specify exactly one of the following sources: an IPv4 or IPv6 address range, a prefix list, or a security group.
     * You must specify a protocol for each rule (for example, TCP). If the protocol is TCP or UDP, you must also specify a
     * port or port range. If the protocol is ICMP or ICMPv6, you must also specify the ICMP/ICMPv6 type and code. Rule
     * changes are propagated to instances associated with the security group as quickly as possible. However, a small delay
     * might occur. For examples of rules that you can add to security groups for specific access scenarios, see Security
     * group rules for different use cases in the Amazon EC2 User Guide. For more information about security group quotas,
     * see Amazon VPC quotas in the Amazon VPC User Guide.
     */
    public function authorizeSecurityGroupIngress(
        ?AuthorizeSecurityGroupIngressRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): AuthorizeSecurityGroupIngressResult
    {
        /** @var AuthorizeSecurityGroupIngressResult */
        return $this->executeOperation(
            AuthorizeSecurityGroupIngressOperation::instance(),
            $input ?? new AuthorizeSecurityGroupIngressRequest(),
            $overrides
        );
    }

    /**
     * Modifies multiple routing policy registrations in a single operation. You can create, update, or delete Route Origin
     * Authorizations (ROAs) in batch.
     */
    public function batchModifyIpamRoutingPolicyRegistrations(
        BatchModifyIpamRoutingPolicyRegistrationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): BatchModifyIpamRoutingPolicyRegistrationsResult
    {
        /** @var BatchModifyIpamRoutingPolicyRegistrationsResult */
        return $this->executeOperation(
            BatchModifyIpamRoutingPolicyRegistrationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Bundles an Amazon instance store-backed Windows instance. During bundling, only the root device volume (C:\) is
     * bundled. Data on other instance store volumes is not preserved. BundleInstance is no longer supported. To create an
     * AMI, use CreateImage instead. For more information about creating an Amazon EBS-backed AMI, see Create an Amazon
     * EBS-backed AMI in the Amazon EC2 User Guide.
     */
    public function bundleInstance(
        BundleInstanceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): BundleInstanceResult
    {
        /** @var BundleInstanceResult */
        return $this->executeOperation(
            BundleInstanceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Cancels a bundling operation for an instance store-backed Windows instance. CancelBundleTask is no longer supported
     * because BundleInstance, the operation it cancels, is no longer supported.
     */
    public function cancelBundleTask(
        CancelBundleTaskRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CancelBundleTaskResult
    {
        /** @var CancelBundleTaskResult */
        return $this->executeOperation(
            CancelBundleTaskOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Cancels the specified Capacity Reservation, releases the reserved capacity, and changes the Capacity Reservation's
     * state to cancelled. You can cancel a Capacity Reservation that is in the following states: assessing scheduled —
     * requires a cancellation quote. Use CreateCapacityReservationCancellationQuote to generate a quote, then pass the
     * quote ID with ApplyCancellationCharges set to commitment-wind-down. The cancellation charge depends on how close the
     * reservation is to its start date. active and there is no commitment duration or the commitment duration has elapsed.
     * active during the commitment duration — requires a cancellation quote. Use
     * CreateCapacityReservationCancellationQuote to generate a quote, then pass the quote ID with ApplyCancellationCharges
     * set to commitment-wind-down. The Capacity Reservation transitions to cancelling while charges are applied. delayed
     * — the commitment duration is waived, so no cancellation charge applies. You can't modify or cancel a Capacity
     * Block. For more information, see Capacity Blocks for ML. Instances running in the reserved capacity continue running
     * until you stop them. Stopped instances that target the Capacity Reservation can no longer launch. Modify these
     * instances to either target a different Capacity Reservation, launch On-Demand Instance capacity, or run in any open
     * Capacity Reservation that has matching attributes and sufficient capacity.
     */
    public function cancelCapacityReservation(
        CancelCapacityReservationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CancelCapacityReservationResult
    {
        /** @var CancelCapacityReservationResult */
        return $this->executeOperation(
            CancelCapacityReservationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Cancels one or more Capacity Reservation Fleets. When you cancel a Capacity Reservation Fleet, the following happens:
     * The Capacity Reservation Fleet's status changes to cancelled. The individual Capacity Reservations in the Fleet are
     * cancelled. Instances running in the Capacity Reservations at the time of cancelling the Fleet continue to run in
     * shared capacity. The Fleet stops creating new Capacity Reservations.
     */
    public function cancelCapacityReservationFleets(
        CancelCapacityReservationFleetsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CancelCapacityReservationFleetsResult
    {
        /** @var CancelCapacityReservationFleetsResult */
        return $this->executeOperation(
            CancelCapacityReservationFleetsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Cancels an active conversion task. The task can be the import of an instance or volume. The action removes all
     * artifacts of the conversion, including a partially uploaded volume or instance. If the conversion is complete or is
     * in the process of transferring the final disk image, the command fails and returns an exception.
     */
    public function cancelConversionTask(CancelConversionRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            CancelConversionTaskOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Cancels the generation of an account status report. You can only cancel a report while it has the running status.
     * Reports with other statuses (complete, cancelled, or error) can't be canceled. For more information, see Generating
     * the account status report for declarative policies in the Amazon Web Services Organizations User Guide.
     */
    public function cancelDeclarativePoliciesReport(
        CancelDeclarativePoliciesReportRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CancelDeclarativePoliciesReportResult
    {
        /** @var CancelDeclarativePoliciesReportResult */
        return $this->executeOperation(
            CancelDeclarativePoliciesReportOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Cancels an active export task. The request removes all artifacts of the export, including any partially-created
     * Amazon S3 objects. If the export task is complete or is in the process of transferring the final disk image, the
     * command fails and returns an error.
     */
    public function cancelExportTask(CancelExportTaskRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            CancelExportTaskOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes your Amazon Web Services account from the launch permissions for the specified AMI. For more information, see
     * Cancel having an AMI shared with your Amazon Web Services account in the Amazon EC2 User Guide.
     */
    public function cancelImageLaunchPermission(
        CancelImageLaunchPermissionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CancelImageLaunchPermissionResult
    {
        /** @var CancelImageLaunchPermissionResult */
        return $this->executeOperation(
            CancelImageLaunchPermissionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Cancels an in-process import virtual machine or import snapshot task.
     */
    public function cancelImportTask(
        ?CancelImportTaskRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CancelImportTaskResult
    {
        /** @var CancelImportTaskResult */
        return $this->executeOperation(
            CancelImportTaskOperation::instance(),
            $input ?? new CancelImportTaskRequest(),
            $overrides
        );
    }

    /**
     * Cancels the specified Reserved Instance listing in the Reserved Instance Marketplace. For more information, see Sell
     * in the Reserved Instance Marketplace in the Amazon EC2 User Guide.
     */
    public function cancelReservedInstancesListing(
        CancelReservedInstancesListingRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CancelReservedInstancesListingResult
    {
        /** @var CancelReservedInstancesListingResult */
        return $this->executeOperation(
            CancelReservedInstancesListingOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Cancels the specified Spot Fleet requests. After you cancel a Spot Fleet request, the Spot Fleet launches no new
     * instances. You must also specify whether a canceled Spot Fleet request should terminate its instances. If you choose
     * to terminate the instances, the Spot Fleet request enters the cancelled_terminating state. Otherwise, the Spot Fleet
     * request enters the cancelled_running state and the instances continue to run until they are interrupted or you
     * terminate them manually. Terminating an instance is permanent and irreversible. After you terminate an instance, you
     * can no longer connect to it, and it can't be recovered. All attached Amazon EBS volumes that are configured to be
     * deleted on termination are also permanently deleted and can't be recovered. All data stored on instance store volumes
     * is permanently lost. For more information, see How instance termination works. Before you terminate an instance,
     * ensure that you have backed up all data that you need to retain after the termination to persistent storage.
     * Restrictions You can delete up to 100 fleets in a single request. If you exceed the specified number, no fleets are
     * deleted.
     */
    public function cancelSpotFleetRequests(
        CancelSpotFleetRequestsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CancelSpotFleetRequestsResponse
    {
        /** @var CancelSpotFleetRequestsResponse */
        return $this->executeOperation(
            CancelSpotFleetRequestsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Cancels one or more Spot Instance requests. Canceling a Spot Instance request does not terminate running Spot
     * Instances associated with the request.
     */
    public function cancelSpotInstanceRequests(
        CancelSpotInstanceRequestsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CancelSpotInstanceRequestsResult
    {
        /** @var CancelSpotInstanceRequestsResult */
        return $this->executeOperation(
            CancelSpotInstanceRequestsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Determines whether a product code is associated with an instance. This action can only be used by the owner of the
     * product code. It is useful when a product code owner must verify whether another user's instance is eligible for
     * support.
     */
    public function confirmProductInstance(
        ConfirmProductInstanceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ConfirmProductInstanceResult
    {
        /** @var ConfirmProductInstanceResult */
        return $this->executeOperation(
            ConfirmProductInstanceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Copies the specified Amazon FPGA Image (AFI) to the current Region.
     */
    public function copyFpgaImage(
        CopyFpgaImageRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CopyFpgaImageResult
    {
        /** @var CopyFpgaImageResult */
        return $this->executeOperation(
            CopyFpgaImageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Initiates an AMI copy operation. You must specify the source AMI ID and both the source and destination locations.
     * The copy operation must be initiated in the destination Region. CopyImage supports the following source to
     * destination copies: Region to Region Region to Outpost Parent Region to Local Zone Local Zone to parent Region
     * Between Local Zones with the same parent Region (only supported for certain Local Zones) CopyImage does not support
     * the following source to destination copies: Local Zone to non-parent Regions Between Local Zones with different
     * parent Regions Local Zone to Outpost Outpost to Local Zone Outpost to Region Between Outposts Within same Outpost
     * Cross-partition copies (use CreateStoreImageTask instead) Destination specification Region to Region: The destination
     * Region is the Region in which you initiate the copy operation. Region to Outpost: Specify the destination using the
     * DestinationOutpostArn parameter (the ARN of the Outpost) Region to Local Zone, and Local Zone to Local Zone copies:
     * Specify the destination using the DestinationAvailabilityZone parameter (the name of the destination Local Zone) or
     * DestinationAvailabilityZoneId parameter (the ID of the destination Local Zone). Snapshot encryption Region to
     * Outpost: Backing snapshots copied to an Outpost are encrypted by default using the default encryption key for the
     * Region or the key that you specify. Outposts do not support unencrypted snapshots. Region to Local Zone, and Local
     * Zone to Local Zone: Not all Local Zones require encrypted snapshots. In Local Zones that require encrypted snapshots,
     * backing snapshots are automatically encrypted during copy. In Local Zones where encryption is not required, snapshots
     * retain their original encryption state (encrypted or unencrypted) by default. For more information, including the
     * required permissions for copying an AMI, see Copy an Amazon EC2 AMI in the Amazon EC2 User Guide.
     */
    public function copyImage(CopyImageRequest $input, ?RequestOverrideConfig $overrides = null): CopyImageResult
    {
        /** @var CopyImageResult */
        return $this->executeOperation(
            CopyImageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an exact copy of an Amazon EBS snapshot. The location of the source snapshot determines whether you can copy
     * it or not, and the allowed destinations for the snapshot copy. If the source snapshot is in a Region, you can copy it
     * within that Region, to another Region, to an Outpost associated with that Region, or to a Local Zone in that Region.
     * If the source snapshot is in a Local Zone, you can copy it within that Local Zone, to another Local Zone in the same
     * zone group, or to the parent Region of the Local Zone. If the source snapshot is on an Outpost, you can't copy it.
     * When copying snapshots to a Region, the encryption outcome for the snapshot copy depends on the Amazon EBS encryption
     * by default setting for the destination Region, the encryption status of the source snapshot, and the encryption
     * parameters you specify in the request. For more information, see Encryption and snapshot copying. Snapshots copied to
     * an Outpost must be encrypted. Unencrypted snapshots are not supported on Outposts. For more information, Amazon EBS
     * local snapshots on Outposts. Snapshots copies have an arbitrary source volume ID. Do not use this volume ID for any
     * purpose. For more information, see Copy an Amazon EBS snapshot in the Amazon EBS User Guide.
     */
    public function copySnapshot(
        CopySnapshotRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CopySnapshotResult
    {
        /** @var CopySnapshotResult */
        return $this->executeOperation(
            CopySnapshotOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a crash-consistent, point-in-time copy of an existing Amazon EBS volume within the same Availability Zone.
     * The volume copy can be attached to an Amazon EC2 instance once it reaches the available state. For more information,
     * see Copy an Amazon EBS volume.
     */
    public function copyVolumes(CopyVolumesRequest $input, ?RequestOverrideConfig $overrides = null): CopyVolumesResult
    {
        /** @var CopyVolumesResult */
        return $this->executeOperation(
            CopyVolumesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an application status check for monitoring the health of applications running on your instances. You can
     * configure the protocol, port, path, and thresholds for the health check. The following rules apply: You can create a
     * maximum of 50 application status checks for each account. You must associate the check with instances or tags using
     * AssociateApplicationStatusCheck before health checks start. You must set the Timeout value to less than the Interval
     * value. You must start the Path with a forward slash (/). Default: /. You can specify Aggregation as included or
     * excluded. If you do not specify a value, it defaults to included, which means the check contributes to the
     * instance-level application status. You can use the following default values: Interval is 60 seconds, Timeout is 6
     * seconds, FailureThreshold is 2, SuccessThreshold is 2, StatusCodeMatcher is 200, InitializationGracePeriodSeconds is
     * 300 seconds. You can tag the application status check during creation. For more information, see Tag your Amazon EC2
     * resources.
     */
    public function createApplicationStatusCheck(
        CreateApplicationStatusCheckRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateApplicationStatusCheckResult
    {
        /** @var CreateApplicationStatusCheckResult */
        return $this->executeOperation(
            CreateApplicationStatusCheckOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new data export configuration for EC2 Capacity Manager. This allows you to automatically export capacity
     * usage data to an S3 bucket on a scheduled basis. The exported data includes metrics for On-Demand, Spot, and Capacity
     * Reservations usage across your organization.
     */
    public function createCapacityManagerDataExport(
        CreateCapacityManagerDataExportRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCapacityManagerDataExportResult
    {
        /** @var CreateCapacityManagerDataExportResult */
        return $this->executeOperation(
            CreateCapacityManagerDataExportOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new Capacity Reservation with the specified attributes. Capacity Reservations enable you to reserve
     * capacity for your Amazon EC2 instances in a specific Availability Zone for any duration. You can create a Capacity
     * Reservation at any time, and you can choose when it starts. You can create a Capacity Reservation for immediate use
     * or you can request a Capacity Reservation for a future date. For more information, see Reserve compute capacity with
     * On-Demand Capacity Reservations in the Amazon EC2 User Guide. Your request to create a Capacity Reservation could
     * fail if: Amazon EC2 does not have sufficient capacity. In this case, try again at a later time, try in a different
     * Availability Zone, or request a smaller Capacity Reservation. If your workload is flexible across instance types and
     * sizes, try with different instance attributes. The requested quantity exceeds your On-Demand Instance quota. In this
     * case, increase your On-Demand Instance quota for the requested instance type and try again. For more information, see
     * Amazon EC2 Service Quotas in the Amazon EC2 User Guide.
     */
    public function createCapacityReservation(
        CreateCapacityReservationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCapacityReservationResult
    {
        /** @var CreateCapacityReservationResult */
        return $this->executeOperation(
            CreateCapacityReservationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a new Capacity Reservation by splitting the capacity of the source Capacity Reservation. The new Capacity
     * Reservation will have the same attributes as the source Capacity Reservation except for tags. The source Capacity
     * Reservation must be active and owned by your Amazon Web Services account.
     */
    public function createCapacityReservationBySplitting(
        CreateCapacityReservationBySplittingRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCapacityReservationBySplittingResult
    {
        /** @var CreateCapacityReservationBySplittingResult */
        return $this->executeOperation(
            CreateCapacityReservationBySplittingOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Generates a cancellation quote for a future-dated Capacity Reservation that is within its commitment duration. The
     * quote includes the cancellation terms and a quote ID that you can pass to the CancelCapacityReservation action.
     * Cancellation quotes are valid for 24 hours.
     */
    public function createCapacityReservationCancellationQuote(
        CreateCapacityReservationCancellationQuoteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCapacityReservationCancellationQuoteResult
    {
        /** @var CreateCapacityReservationCancellationQuoteResult */
        return $this->executeOperation(
            CreateCapacityReservationCancellationQuoteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Generates a quote for changing the start date of a future-dated Capacity Reservation that has not yet been delivered.
     * The quote includes the new start date, the resulting commitment end date, and a quote ID. Pass the quote ID to
     * ModifyCapacityReservation to apply the change. The cumulative pushout across all changes is limited to 30 days from
     * the Capacity Reservation's original start date. Quotes are valid for 24 hours, and always expire at least one hour
     * before the start date.
     */
    public function createCapacityReservationDateChangeQuote(
        CreateCapacityReservationDateChangeQuoteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCapacityReservationDateChangeQuoteResult
    {
        /** @var CreateCapacityReservationDateChangeQuoteResult */
        return $this->executeOperation(
            CreateCapacityReservationDateChangeQuoteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a Capacity Reservation Fleet. For more information, see Create a Capacity Reservation Fleet in the Amazon EC2
     * User Guide.
     */
    public function createCapacityReservationFleet(
        CreateCapacityReservationFleetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCapacityReservationFleetResult
    {
        /** @var CreateCapacityReservationFleetResult */
        return $this->executeOperation(
            CreateCapacityReservationFleetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a carrier gateway. For more information about carrier gateways, see Carrier gateways in the Amazon Web
     * Services Wavelength Developer Guide.
     */
    public function createCarrierGateway(
        CreateCarrierGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCarrierGatewayResult
    {
        /** @var CreateCarrierGatewayResult */
        return $this->executeOperation(
            CreateCarrierGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a Client VPN endpoint. A Client VPN endpoint is the resource you create and configure to enable and manage
     * client VPN sessions. It is the destination endpoint at which all client VPN sessions are terminated.
     */
    public function createClientVpnEndpoint(
        CreateClientVpnEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateClientVpnEndpointResult
    {
        /** @var CreateClientVpnEndpointResult */
        return $this->executeOperation(
            CreateClientVpnEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds a route to a network to a Client VPN endpoint. Each Client VPN endpoint has a route table that describes the
     * available destination network routes. Each route in the route table specifies the path for traﬃc to speciﬁc
     * resources or networks.
     */
    public function createClientVpnRoute(
        CreateClientVpnRouteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateClientVpnRouteResult
    {
        /** @var CreateClientVpnRouteResult */
        return $this->executeOperation(
            CreateClientVpnRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a range of customer-owned IP addresses.
     */
    public function createCoipCidr(
        CreateCoipCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCoipCidrResult
    {
        /** @var CreateCoipCidrResult */
        return $this->executeOperation(
            CreateCoipCidrOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a pool of customer-owned IP (CoIP) addresses.
     */
    public function createCoipPool(
        CreateCoipPoolRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCoipPoolResult
    {
        /** @var CreateCoipPoolResult */
        return $this->executeOperation(
            CreateCoipPoolOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Provides information to Amazon Web Services about your customer gateway device. The customer gateway device is the
     * appliance at your end of the VPN connection. You must provide the IP address of the customer gateway device’s
     * external interface. The IP address must be static and can be behind a device performing network address translation
     * (NAT). For devices that use Border Gateway Protocol (BGP), you can also provide the device's BGP Autonomous System
     * Number (ASN). You can use an existing ASN assigned to your network. If you don't have an ASN already, you can use a
     * private ASN. For more information, see Customer gateway options for your Site-to-Site VPN connection in the Amazon
     * Web Services Site-to-Site VPN User Guide. To create more than one customer gateway with the same VPN type, IP
     * address, and BGP ASN, specify a unique device name for each customer gateway. An identical request returns
     * information about the existing customer gateway; it doesn't create a new customer gateway.
     */
    public function createCustomerGateway(
        CreateCustomerGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCustomerGatewayResult
    {
        /** @var CreateCustomerGatewayResult */
        return $this->executeOperation(
            CreateCustomerGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a default subnet with a size /20 IPv4 CIDR block in the specified Availability Zone in your default VPC. You
     * can have only one default subnet per Availability Zone. For more information, see Create a default subnet in the
     * Amazon VPC User Guide.
     */
    public function createDefaultSubnet(
        ?CreateDefaultSubnetRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateDefaultSubnetResult
    {
        /** @var CreateDefaultSubnetResult */
        return $this->executeOperation(
            CreateDefaultSubnetOperation::instance(),
            $input ?? new CreateDefaultSubnetRequest(),
            $overrides
        );
    }

    /**
     * Creates a default VPC with a size /16 IPv4 CIDR block and a default subnet in each Availability Zone. For more
     * information about the components of a default VPC, see Default VPCs in the Amazon VPC User Guide. You cannot specify
     * the components of the default VPC yourself. If you deleted your previous default VPC, you can create a default VPC.
     * You cannot have more than one default VPC per Region.
     */
    public function createDefaultVpc(
        ?CreateDefaultVpcRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateDefaultVpcResult
    {
        /** @var CreateDefaultVpcResult */
        return $this->executeOperation(
            CreateDefaultVpcOperation::instance(),
            $input ?? new CreateDefaultVpcRequest(),
            $overrides
        );
    }

    /**
     * Delegates ownership of the Amazon EBS root volume for an Apple silicon Mac instance to an administrative user.
     */
    public function createDelegateMacVolumeOwnershipTask(
        CreateDelegateMacVolumeOwnershipTaskRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateDelegateMacVolumeOwnershipTaskResult
    {
        /** @var CreateDelegateMacVolumeOwnershipTaskResult */
        return $this->executeOperation(
            CreateDelegateMacVolumeOwnershipTaskOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a custom set of DHCP options. After you create a DHCP option set, you associate it with a VPC. After you
     * associate a DHCP option set with a VPC, all existing and newly launched instances in the VPC use this set of DHCP
     * options. The following are the individual DHCP options you can specify. For more information, see DHCP option sets in
     * the Amazon VPC User Guide. domain-name - If you're using AmazonProvidedDNS in us-east-1, specify ec2.internal. If
     * you're using AmazonProvidedDNS in any other Region, specify region.compute.internal. Otherwise, specify a custom
     * domain name. This value is used to complete unqualified DNS hostnames. Some Linux operating systems accept multiple
     * domain names separated by spaces. However, Windows and other Linux operating systems treat the value as a single
     * domain, which results in unexpected behavior. If your DHCP option set is associated with a VPC that has instances
     * running operating systems that treat the value as a single domain, specify only one domain name. domain-name-servers
     * - The IP addresses of up to four DNS servers, or AmazonProvidedDNS. To specify multiple domain name servers in a
     * single parameter, separate the IP addresses using commas. To have your instances receive custom DNS hostnames as
     * specified in domain-name, you must specify a custom DNS server. ntp-servers - The IP addresses of up to eight Network
     * Time Protocol (NTP) servers (four IPv4 addresses and four IPv6 addresses). netbios-name-servers - The IP addresses of
     * up to four NetBIOS name servers. netbios-node-type - The NetBIOS node type (1, 2, 4, or 8). We recommend that you
     * specify 2. Broadcast and multicast are not supported. For more information about NetBIOS node types, see RFC 2132.
     * ipv6-address-preferred-lease-time - A value (in seconds, minutes, hours, or years) for how frequently a running
     * instance with an IPv6 assigned to it goes through DHCPv6 lease renewal. Acceptable values are between 140 and
     * 2147483647 seconds (approximately 68 years). If no value is entered, the default lease time is 140 seconds. If you
     * use long-term addressing for EC2 instances, you can increase the lease time and avoid frequent lease renewal
     * requests. Lease renewal typically occurs when half of the lease time has elapsed.
     */
    public function createDhcpOptions(
        CreateDhcpOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateDhcpOptionsResult
    {
        /** @var CreateDhcpOptionsResult */
        return $this->executeOperation(
            CreateDhcpOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * [IPv6 only] Creates an egress-only internet gateway for your VPC. An egress-only internet gateway is used to enable
     * outbound communication over IPv6 from instances in your VPC to the internet, and prevents hosts outside of your VPC
     * from initiating an IPv6 connection with your instance.
     */
    public function createEgressOnlyInternetGateway(
        CreateEgressOnlyInternetGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateEgressOnlyInternetGatewayResult
    {
        /** @var CreateEgressOnlyInternetGatewayResult */
        return $this->executeOperation(
            CreateEgressOnlyInternetGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an EC2 Fleet that contains the configuration information for On-Demand Instances and Spot Instances.
     * Instances are launched immediately if there is available capacity. A single EC2 Fleet can include multiple launch
     * specifications that vary by instance type, AMI, Availability Zone, or subnet. For more information, see EC2 Fleet in
     * the Amazon EC2 User Guide.
     */
    public function createFleet(CreateFleetRequest $input, ?RequestOverrideConfig $overrides = null): CreateFleetResult
    {
        /** @var CreateFleetResult */
        return $this->executeOperation(
            CreateFleetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates one or more flow logs to capture information about IP traffic for a specific network interface, subnet, or
     * VPC. Flow log data for a monitored network interface is recorded as flow log records, which are log events consisting
     * of fields that describe the traffic flow. For more information, see Flow log records in the Amazon VPC User Guide.
     * When publishing to CloudWatch Logs, flow log records are published to a log group, and each network interface has a
     * unique log stream in the log group. When publishing to Amazon S3, flow log records for all of the monitored network
     * interfaces are published to a single log file object that is stored in the specified bucket. For more information,
     * see VPC Flow Logs in the Amazon VPC User Guide.
     */
    public function createFlowLogs(
        CreateFlowLogsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateFlowLogsResult
    {
        /** @var CreateFlowLogsResult */
        return $this->executeOperation(
            CreateFlowLogsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an Amazon FPGA Image (AFI) from the specified design checkpoint (DCP). The create operation is asynchronous.
     * To verify that the AFI was successfully created and is ready for use, check the output logs. An AFI contains the FPGA
     * bitstream that is ready to download to an FPGA. You can securely deploy an AFI on multiple FPGA-accelerated
     * instances. For more information, see the Amazon Web Services FPGA Hardware Development Kit.
     */
    public function createFpgaImage(
        CreateFpgaImageRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateFpgaImageResult
    {
        /** @var CreateFpgaImageResult */
        return $this->executeOperation(
            CreateFpgaImageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an Amazon EBS-backed AMI from an Amazon EBS-backed instance that is either running or stopped. If you
     * customized your instance with instance store volumes or Amazon EBS volumes in addition to the root device volume, the
     * new AMI contains block device mapping information for those volumes. When you launch an instance from this new AMI,
     * the instance automatically launches with those additional volumes. The location of the source instance determines
     * where you can create the snapshots of the AMI: If the source instance is in a Region, you must create the snapshots
     * in the same Region as the instance. If the source instance is in a Local Zone, you can create the snapshots in the
     * same Local Zone or in its parent Region. If the source instance is on an Outpost that supports local snapshots, you
     * can create the snapshots on the same Outpost or in the parent Region of that Outpost. In this case, you must use the
     * SnapshotLocation parameter to specify where to create the snapshots. For more information, see Create an Amazon
     * EBS-backed AMI in the Amazon Elastic Compute Cloud User Guide.
     */
    public function createImage(CreateImageRequest $input, ?RequestOverrideConfig $overrides = null): CreateImageResult
    {
        /** @var CreateImageResult */
        return $this->executeOperation(
            CreateImageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a report that shows how your image is used across other Amazon Web Services accounts. The report provides
     * visibility into which accounts are using the specified image, and how many resources (EC2 instances, EC2 launch
     * templates, Image Builder image recipes, or Image Builder container recipes) are referencing it. For more information,
     * see View your AMI usage in the Amazon EC2 User Guide.
     */
    public function createImageUsageReport(
        CreateImageUsageReportRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateImageUsageReportResult
    {
        /** @var CreateImageUsageReportResult */
        return $this->executeOperation(
            CreateImageUsageReportOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an EC2 Instance Connect Endpoint. An EC2 Instance Connect Endpoint allows you to connect to an instance,
     * without requiring the instance to have a public IPv4 or public IPv6 address. For more information, see Connect to
     * your instances using EC2 Instance Connect Endpoint in the Amazon EC2 User Guide.
     */
    public function createInstanceConnectEndpoint(
        CreateInstanceConnectEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateInstanceConnectEndpointResult
    {
        /** @var CreateInstanceConnectEndpointResult */
        return $this->executeOperation(
            CreateInstanceConnectEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an event window in which scheduled events for the associated Amazon EC2 instances can run. You can define
     * either a set of time ranges or a cron expression when creating the event window, but not both. All event window times
     * are in UTC. You can create up to 200 event windows per Amazon Web Services Region. When you create the event window,
     * targets (instance IDs, Dedicated Host IDs, or tags) are not yet associated with it. To ensure that the event window
     * can be used, you must associate one or more targets with it by using the AssociateInstanceEventWindow API. Event
     * windows are applicable only for scheduled events that stop, reboot, or terminate instances. Event windows are not
     * applicable for: Expedited scheduled events and network maintenance events. Unscheduled maintenance such as
     * AutoRecovery and unplanned reboots. For more information, see Define event windows for scheduled events in the Amazon
     * EC2 User Guide.
     */
    public function createInstanceEventWindow(
        ?CreateInstanceEventWindowRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateInstanceEventWindowResult
    {
        /** @var CreateInstanceEventWindowResult */
        return $this->executeOperation(
            CreateInstanceEventWindowOperation::instance(),
            $input ?? new CreateInstanceEventWindowRequest(),
            $overrides
        );
    }

    /**
     * Exports a running or stopped instance to an Amazon S3 bucket. For information about the prerequisites for your Amazon
     * S3 bucket, supported operating systems, image formats, and known limitations for the types of instances you can
     * export, see Exporting an instance as a VM Using VM Import/Export in the VM Import/Export User Guide.
     */
    public function createInstanceExportTask(
        CreateInstanceExportTaskRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateInstanceExportTaskResult
    {
        /** @var CreateInstanceExportTaskResult */
        return $this->executeOperation(
            CreateInstanceExportTaskOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an internet gateway for use with a VPC. After creating the internet gateway, you attach it to a VPC using
     * AttachInternetGateway. For more information, see Internet gateways in the Amazon VPC User Guide.
     */
    public function createInternetGateway(
        ?CreateInternetGatewayRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateInternetGatewayResult
    {
        /** @var CreateInternetGatewayResult */
        return $this->executeOperation(
            CreateInternetGatewayOperation::instance(),
            $input ?? new CreateInternetGatewayRequest(),
            $overrides
        );
    }

    /**
     * Creates an interruptible Capacity Reservation by specifying the number of unused instances you want to allocate from
     * your source reservation. This helps you make unused capacity available for other workloads within your account while
     * maintaining control to reclaim it.
     */
    public function createInterruptibleCapacityReservationAllocation(
        CreateInterruptibleCapacityReservationAllocationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateInterruptibleCapacityReservationAllocationResult
    {
        /** @var CreateInterruptibleCapacityReservationAllocationResult */
        return $this->executeOperation(
            CreateInterruptibleCapacityReservationAllocationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create an IPAM. Amazon VPC IP Address Manager (IPAM) is a VPC feature that you can use to automate your IP address
     * management workflows including assigning, tracking, troubleshooting, and auditing IP addresses across Amazon Web
     * Services Regions and accounts throughout your Amazon Web Services Organization. For more information, see Create an
     * IPAM in the Amazon VPC IPAM User Guide.
     */
    public function createIpam(
        ?CreateIpamRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateIpamResult
    {
        /** @var CreateIpamResult */
        return $this->executeOperation(
            CreateIpamOperation::instance(),
            $input ?? new CreateIpamRequest(),
            $overrides
        );
    }

    /**
     * Create a verification token. A verification token is an Amazon Web Services-generated random value that you can use
     * to prove ownership of an external resource. For example, you can use a verification token to validate that you
     * control a public IP address range when you bring an IP address range to Amazon Web Services (BYOIP).
     */
    public function createIpamExternalResourceVerificationToken(
        CreateIpamExternalResourceVerificationTokenRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateIpamExternalResourceVerificationTokenResult
    {
        /** @var CreateIpamExternalResourceVerificationTokenResult */
        return $this->executeOperation(
            CreateIpamExternalResourceVerificationTokenOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an association between an IPAM and a Regional Internet Registry (RIR) for Resource Public Key Infrastructure
     * (RPKI) management. You can use this association to create Route Origin Authorizations (ROAs) for IP address prefixes
     * registered with the internet registry. Your IPAM must be in the Advanced tier to use this feature.
     */
    public function createIpamInternetRegistryAssociation(
        CreateIpamInternetRegistryAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateIpamInternetRegistryAssociationResult
    {
        /** @var CreateIpamInternetRegistryAssociationResult */
        return $this->executeOperation(
            CreateIpamInternetRegistryAssociationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an IPAM policy. An IPAM policy is a set of rules that define how public IPv4 addresses from IPAM pools are
     * allocated to Amazon Web Services resources. Each rule maps an Amazon Web Services service to IPAM pools that the
     * service will use to get IP addresses. A single policy can have multiple rules and be applied to multiple Amazon Web
     * Services Regions. If the IPAM pool run out of addresses then the services fallback to Amazon-provided IP addresses. A
     * policy can be applied to an individual Amazon Web Services account or an entity within Amazon Web Services
     * Organizations. For more information, see Define public IPv4 allocation strategy with IPAM policies in the Amazon VPC
     * IPAM User Guide.
     */
    public function createIpamPolicy(
        CreateIpamPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateIpamPolicyResult
    {
        /** @var CreateIpamPolicyResult */
        return $this->executeOperation(
            CreateIpamPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create an IP address pool for Amazon VPC IP Address Manager (IPAM). In IPAM, a pool is a collection of contiguous IP
     * addresses CIDRs. Pools enable you to organize your IP addresses according to your routing and security needs. For
     * example, if you have separate routing and security needs for development and production applications, you can create
     * a pool for each. For more information, see Create a top-level pool in the Amazon VPC IPAM User Guide.
     */
    public function createIpamPool(
        CreateIpamPoolRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateIpamPoolResult
    {
        /** @var CreateIpamPoolResult */
        return $this->executeOperation(
            CreateIpamPoolOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an IPAM prefix list resolver. An IPAM prefix list resolver is a component that manages the synchronization
     * between IPAM's CIDR selection rules and customer-managed prefix lists. It automates connectivity configurations by
     * selecting CIDRs from IPAM's database based on your business logic and synchronizing them with prefix lists used in
     * resources such as VPC route tables and security groups. For more information about IPAM prefix list resolver, see
     * Automate prefix list updates with IPAM in the Amazon VPC IPAM User Guide.
     */
    public function createIpamPrefixListResolver(
        CreateIpamPrefixListResolverRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateIpamPrefixListResolverResult
    {
        /** @var CreateIpamPrefixListResolverResult */
        return $this->executeOperation(
            CreateIpamPrefixListResolverOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an IPAM prefix list resolver target. An IPAM prefix list resolver target is an association between a specific
     * customer-managed prefix list and an IPAM prefix list resolver. The target enables the resolver to synchronize CIDRs
     * selected by its rules into the specified prefix list, which can then be referenced in Amazon Web Services resources.
     * For more information about IPAM prefix list resolver, see Automate prefix list updates with IPAM in the Amazon VPC
     * IPAM User Guide.
     */
    public function createIpamPrefixListResolverTarget(
        CreateIpamPrefixListResolverTargetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateIpamPrefixListResolverTargetResult
    {
        /** @var CreateIpamPrefixListResolverTargetResult */
        return $this->executeOperation(
            CreateIpamPrefixListResolverTargetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an IPAM resource discovery. A resource discovery is an IPAM component that enables IPAM to manage and monitor
     * resources that belong to the owning account.
     */
    public function createIpamResourceDiscovery(
        ?CreateIpamResourceDiscoveryRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateIpamResourceDiscoveryResult
    {
        /** @var CreateIpamResourceDiscoveryResult */
        return $this->executeOperation(
            CreateIpamResourceDiscoveryOperation::instance(),
            $input ?? new CreateIpamResourceDiscoveryRequest(),
            $overrides
        );
    }

    /**
     * Creates a routing policy registration and publishes Route Origin Authorizations (ROAs) to the RPKI for the specified
     * CIDR prefix and ASNs.
     */
    public function createIpamRoutingPolicyRegistration(
        CreateIpamRoutingPolicyRegistrationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateIpamRoutingPolicyRegistrationResult
    {
        /** @var CreateIpamRoutingPolicyRegistrationResult */
        return $this->executeOperation(
            CreateIpamRoutingPolicyRegistrationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create an IPAM scope. In IPAM, a scope is the highest-level container within IPAM. An IPAM contains two default
     * scopes. Each scope represents the IP space for a single network. The private scope is intended for all private IP
     * address space. The public scope is intended for all public IP address space. Scopes enable you to reuse IP addresses
     * across multiple unconnected networks without causing IP address overlap or conflict. For more information, see Add a
     * scope in the Amazon VPC IPAM User Guide.
     */
    public function createIpamScope(
        CreateIpamScopeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateIpamScopeResult
    {
        /** @var CreateIpamScopeResult */
        return $this->executeOperation(
            CreateIpamScopeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an ED25519 or 2048-bit RSA key pair with the specified name and in the specified format. Amazon EC2 stores
     * the public key and displays the private key for you to save to a file. The private key is returned as an unencrypted
     * PEM encoded PKCS#1 private key or an unencrypted PPK formatted private key for use with PuTTY. If a key with the
     * specified name already exists, Amazon EC2 returns an error. The key pair returned to you is available only in the
     * Amazon Web Services Region in which you create it. If you prefer, you can create your own key pair using a
     * third-party tool and upload it to any Region using ImportKeyPair. You can have up to 5,000 key pairs per Amazon Web
     * Services Region. For more information, see Amazon EC2 key pairs in the Amazon EC2 User Guide.
     */
    public function createKeyPair(CreateKeyPairRequest $input, ?RequestOverrideConfig $overrides = null): KeyPair
    {
        /** @var KeyPair */
        return $this->executeOperation(
            CreateKeyPairOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a launch template. A launch template contains the parameters to launch an instance. When you launch an
     * instance using RunInstances, you can specify a launch template instead of providing the launch parameters in the
     * request. For more information, see Store instance launch parameters in Amazon EC2 launch templates in the Amazon EC2
     * User Guide. To clone an existing launch template as the basis for a new launch template, use the Amazon EC2 console.
     * The API, SDKs, and CLI do not support cloning a template. For more information, see Create a launch template from an
     * existing launch template in the Amazon EC2 User Guide.
     */
    public function createLaunchTemplate(
        CreateLaunchTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateLaunchTemplateResult
    {
        /** @var CreateLaunchTemplateResult */
        return $this->executeOperation(
            CreateLaunchTemplateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new version of a launch template. You must specify an existing launch template, either by name or ID. You
     * can determine whether the new version inherits parameters from a source version, and add or overwrite parameters as
     * needed. Launch template versions are numbered in the order in which they are created. You can't specify, change, or
     * replace the numbering of launch template versions. Launch templates are immutable; after you create a launch
     * template, you can't modify it. Instead, you can create a new version of the launch template that includes the changes
     * that you require. For more information, see Modify a launch template (manage launch template versions) in the Amazon
     * EC2 User Guide.
     */
    public function createLaunchTemplateVersion(
        CreateLaunchTemplateVersionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateLaunchTemplateVersionResult
    {
        /** @var CreateLaunchTemplateVersionResult */
        return $this->executeOperation(
            CreateLaunchTemplateVersionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a static route for the specified local gateway route table. You must specify one of the following targets:
     * LocalGatewayVirtualInterfaceGroupId NetworkInterfaceId
     */
    public function createLocalGatewayRoute(
        CreateLocalGatewayRouteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateLocalGatewayRouteResult
    {
        /** @var CreateLocalGatewayRouteResult */
        return $this->executeOperation(
            CreateLocalGatewayRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a local gateway route table.
     */
    public function createLocalGatewayRouteTable(
        CreateLocalGatewayRouteTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateLocalGatewayRouteTableResult
    {
        /** @var CreateLocalGatewayRouteTableResult */
        return $this->executeOperation(
            CreateLocalGatewayRouteTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a local gateway route table virtual interface group association.
     */
    public function createLocalGatewayRouteTableVirtualInterfaceGroupAssociation(
        CreateLocalGatewayRouteTableVirtualInterfaceGroupAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateLocalGatewayRouteTableVirtualInterfaceGroupAssociationResult
    {
        /** @var CreateLocalGatewayRouteTableVirtualInterfaceGroupAssociationResult */
        return $this->executeOperation(
            CreateLocalGatewayRouteTableVirtualInterfaceGroupAssociationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates the specified VPC with the specified local gateway route table.
     */
    public function createLocalGatewayRouteTableVpcAssociation(
        CreateLocalGatewayRouteTableVpcAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateLocalGatewayRouteTableVpcAssociationResult
    {
        /** @var CreateLocalGatewayRouteTableVpcAssociationResult */
        return $this->executeOperation(
            CreateLocalGatewayRouteTableVpcAssociationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a virtual interface for a local gateway.
     */
    public function createLocalGatewayVirtualInterface(
        CreateLocalGatewayVirtualInterfaceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateLocalGatewayVirtualInterfaceResult
    {
        /** @var CreateLocalGatewayVirtualInterfaceResult */
        return $this->executeOperation(
            CreateLocalGatewayVirtualInterfaceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a local gateway virtual interface group.
     */
    public function createLocalGatewayVirtualInterfaceGroup(
        CreateLocalGatewayVirtualInterfaceGroupRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateLocalGatewayVirtualInterfaceGroupResult
    {
        /** @var CreateLocalGatewayVirtualInterfaceGroupResult */
        return $this->executeOperation(
            CreateLocalGatewayVirtualInterfaceGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a System Integrity Protection (SIP) modification task to configure the SIP settings for an x86 Mac instance
     * or Apple silicon Mac instance. For more information, see Configure SIP for Amazon EC2 instances in the Amazon EC2
     * User Guide. When you configure the SIP settings for your instance, you can either enable or disable all SIP settings,
     * or you can specify a custom SIP configuration that selectively enables or disables specific SIP settings. If you
     * implement a custom configuration, connect to the instance and verify the settings to ensure that your requirements
     * are properly implemented and functioning as intended. SIP configurations might change with macOS updates. We
     * recommend that you review custom SIP settings after any macOS version upgrade to ensure continued compatibility and
     * proper functionality of your security configurations. To enable or disable all SIP settings, use the
     * MacSystemIntegrityProtectionStatus parameter only. For example, to enable all SIP settings, specify the following:
     * MacSystemIntegrityProtectionStatus=enabled To specify a custom configuration that selectively enables or disables
     * specific SIP settings, use the MacSystemIntegrityProtectionStatus parameter to enable or disable all SIP settings,
     * and then use the MacSystemIntegrityProtectionConfiguration parameter to specify exceptions. In this case, the
     * exceptions you specify for MacSystemIntegrityProtectionConfiguration override the value you specify for
     * MacSystemIntegrityProtectionStatus. For example, to enable all SIP settings, except NvramProtections, specify the
     * following: MacSystemIntegrityProtectionStatus=enabled MacSystemIntegrityProtectionConfigurationRequest
     * "NvramProtections=disabled"
     */
    public function createMacSystemIntegrityProtectionModificationTask(
        CreateMacSystemIntegrityProtectionModificationTaskRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateMacSystemIntegrityProtectionModificationTaskResult
    {
        /** @var CreateMacSystemIntegrityProtectionModificationTaskResult */
        return $this->executeOperation(
            CreateMacSystemIntegrityProtectionModificationTaskOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a managed prefix list. You can specify entries for the prefix list. Each entry consists of a CIDR block and
     * an optional description.
     */
    public function createManagedPrefixList(
        CreateManagedPrefixListRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateManagedPrefixListResult
    {
        /** @var CreateManagedPrefixListResult */
        return $this->executeOperation(
            CreateManagedPrefixListOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a metric category. A metric category is a set of additional metrics that you can associate with an instance
     * that has detailed monitoring enabled. For more information, see Use metric categories for additional metrics in the
     * Amazon EC2 User Guide.
     */
    public function createMetricCategory(
        CreateMetricCategoryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateMetricCategoryResult
    {
        /** @var CreateMetricCategoryResult */
        return $this->executeOperation(
            CreateMetricCategoryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a NAT gateway in the specified subnet. This action creates a network interface in the specified subnet with a
     * private IP address from the IP address range of the subnet. You can create either a public NAT gateway or a private
     * NAT gateway. With a public NAT gateway, internet-bound traffic from a private subnet can be routed to the NAT
     * gateway, so that instances in a private subnet can connect to the internet. With a private NAT gateway, private
     * communication is routed across VPCs and on-premises networks through a transit gateway or virtual private gateway.
     * Common use cases include running large workloads behind a small pool of allowlisted IPv4 addresses, preserving
     * private IPv4 addresses, and communicating between overlapping networks. For more information, see NAT gateways in the
     * Amazon VPC User Guide. When you create a public NAT gateway and assign it an EIP or secondary EIPs, the network
     * border group of the EIPs must match the network border group of the Availability Zone (AZ) that the public NAT
     * gateway is in. If it's not the same, the NAT gateway will fail to launch. You can see the network border group for
     * the subnet's AZ by viewing the details of the subnet. Similarly, you can view the network border group of an EIP by
     * viewing the details of the EIP address. For more information about network border groups and EIPs, see Allocate an
     * Elastic IP address in the Amazon VPC User Guide.
     */
    public function createNatGateway(
        ?CreateNatGatewayRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateNatGatewayResult
    {
        /** @var CreateNatGatewayResult */
        return $this->executeOperation(
            CreateNatGatewayOperation::instance(),
            $input ?? new CreateNatGatewayRequest(),
            $overrides
        );
    }

    /**
     * Creates a network ACL in a VPC. Network ACLs provide an optional layer of security (in addition to security groups)
     * for the instances in your VPC. For more information, see Network ACLs in the Amazon VPC User Guide.
     */
    public function createNetworkAcl(
        CreateNetworkAclRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateNetworkAclResult
    {
        /** @var CreateNetworkAclResult */
        return $this->executeOperation(
            CreateNetworkAclOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an entry (a rule) in a network ACL with the specified rule number. Each network ACL has a set of numbered
     * ingress rules and a separate set of numbered egress rules. When determining whether a packet should be allowed in or
     * out of a subnet associated with the ACL, we process the entries in the ACL according to the rule numbers, in
     * ascending order. Each network ACL has a set of ingress rules and a separate set of egress rules. We recommend that
     * you leave room between the rule numbers (for example, 100, 110, 120, ...), and not number them one right after the
     * other (for example, 101, 102, 103, ...). This makes it easier to add a rule between existing ones without having to
     * renumber the rules. After you add an entry, you can't modify it; you must either replace it, or create an entry and
     * delete the old one. For more information about network ACLs, see Network ACLs in the Amazon VPC User Guide.
     */
    public function createNetworkAclEntry(
        CreateNetworkAclEntryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            CreateNetworkAclEntryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a Network Access Scope. Amazon Web Services Network Access Analyzer enables cloud networking and cloud
     * operations teams to verify that their networks on Amazon Web Services conform to their network security and
     * governance objectives. For more information, see the Amazon Web Services Network Access Analyzer Guide.
     */
    public function createNetworkInsightsAccessScope(
        CreateNetworkInsightsAccessScopeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateNetworkInsightsAccessScopeResult
    {
        /** @var CreateNetworkInsightsAccessScopeResult */
        return $this->executeOperation(
            CreateNetworkInsightsAccessScopeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a path to analyze for reachability. Reachability Analyzer enables you to analyze and debug network
     * reachability between two resources in your virtual private cloud (VPC). For more information, see the Reachability
     * Analyzer Guide.
     */
    public function createNetworkInsightsPath(
        CreateNetworkInsightsPathRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateNetworkInsightsPathResult
    {
        /** @var CreateNetworkInsightsPathResult */
        return $this->executeOperation(
            CreateNetworkInsightsPathOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a network interface in the specified subnet. The number of IP addresses you can assign to a network interface
     * varies by instance type. For more information about network interfaces, see Elastic network interfaces in the Amazon
     * EC2 User Guide.
     */
    public function createNetworkInterface(
        CreateNetworkInterfaceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateNetworkInterfaceResult
    {
        /** @var CreateNetworkInterfaceResult */
        return $this->executeOperation(
            CreateNetworkInterfaceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Grants an Amazon Web Services-authorized account permission to attach the specified network interface to an instance
     * in their account. You can grant permission to a single Amazon Web Services account only, and only one account at a
     * time.
     */
    public function createNetworkInterfacePermission(
        CreateNetworkInterfacePermissionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateNetworkInterfacePermissionResult
    {
        /** @var CreateNetworkInterfacePermissionResult */
        return $this->executeOperation(
            CreateNetworkInterfacePermissionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a flex cost allocation policy for Networking Flexible Cost Allocation (FCA), a feature of Amazon Virtual
     * Private Cloud (Amazon VPC). The policy allocates the charges of a shared networking resource at the reporting
     * granularity that you specify. You can create a policy for one of the following resource types: NAT gateways, Amazon
     * VPC peering connections, or EC2 instances. Policies can allocate data transfer charges for all three types, and data
     * processing charges for NAT gateways. You can have up to 100 policies per account in each Amazon Web Services Region,
     * plus one additional policy per network resource type created by a declarative policy, for a maximum of 103 policies
     * in an Amazon Web Services Region.
     */
    public function createNetworkingFlexCostAllocationPolicy(
        CreateNetworkingFlexCostAllocationPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateNetworkingFlexCostAllocationPolicyResult
    {
        /** @var CreateNetworkingFlexCostAllocationPolicyResult */
        return $this->executeOperation(
            CreateNetworkingFlexCostAllocationPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a placement group in which to launch instances. The strategy of the placement group determines how the
     * instances are organized within the group. A cluster placement group is a logical grouping of instances within a
     * single Availability Zone that benefit from low network latency, high network throughput. A spread placement group
     * places instances on distinct hardware. A partition placement group places groups of instances in different
     * partitions, where instances in one partition do not share the same hardware with instances in another partition. A
     * precision-time placement group places instances on supported hardware with direct access to high-precision time
     * sources in Amazon Web Services infrastructure. For more information, see Placement groups in the Amazon EC2 User
     * Guide.
     */
    public function createPlacementGroup(
        ?CreatePlacementGroupRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreatePlacementGroupResult
    {
        /** @var CreatePlacementGroupResult */
        return $this->executeOperation(
            CreatePlacementGroupOperation::instance(),
            $input ?? new CreatePlacementGroupRequest(),
            $overrides
        );
    }

    /**
     * Creates a public IPv4 address pool. A public IPv4 pool is an EC2 IP address pool required for the public IPv4 CIDRs
     * that you own and bring to Amazon Web Services to manage with IPAM. IPv6 addresses you bring to Amazon Web Services,
     * however, use IPAM pools only. To monitor the status of pool creation, use DescribePublicIpv4Pools.
     */
    public function createPublicIpv4Pool(
        ?CreatePublicIpv4PoolRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreatePublicIpv4PoolResult
    {
        /** @var CreatePublicIpv4PoolResult */
        return $this->executeOperation(
            CreatePublicIpv4PoolOperation::instance(),
            $input ?? new CreatePublicIpv4PoolRequest(),
            $overrides
        );
    }

    /**
     * Replaces the EBS-backed root volume for a running instance with a new volume that is restored to the original root
     * volume's launch state, that is restored to a specific snapshot taken from the original root volume, that is restored
     * from an AMI that has the same key characteristics as that of the instance, or that is replaced by a specified volume.
     * For more information, see Replace a root volume in the Amazon EC2 User Guide.
     */
    public function createReplaceRootVolumeTask(
        CreateReplaceRootVolumeTaskRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateReplaceRootVolumeTaskResult
    {
        /** @var CreateReplaceRootVolumeTaskResult */
        return $this->executeOperation(
            CreateReplaceRootVolumeTaskOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a listing for Amazon EC2 Standard Reserved Instances to be sold in the Reserved Instance Marketplace. You can
     * submit one Standard Reserved Instance listing at a time. To get a list of your Standard Reserved Instances, you can
     * use the DescribeReservedInstances operation. Only Standard Reserved Instances can be sold in the Reserved Instance
     * Marketplace. Convertible Reserved Instances cannot be sold. The Reserved Instance Marketplace matches sellers who
     * want to resell Standard Reserved Instance capacity that they no longer need with buyers who want to purchase
     * additional capacity. Reserved Instances bought and sold through the Reserved Instance Marketplace work like any other
     * Reserved Instances. To sell your Standard Reserved Instances, you must first register as a seller in the Reserved
     * Instance Marketplace. After completing the registration process, you can create a Reserved Instance Marketplace
     * listing of some or all of your Standard Reserved Instances, and specify the upfront price to receive for them. Your
     * Standard Reserved Instance listings then become available for purchase. To view the details of your Standard Reserved
     * Instance listing, you can use the DescribeReservedInstancesListings operation. For more information, see Sell in the
     * Reserved Instance Marketplace in the Amazon EC2 User Guide.
     */
    public function createReservedInstancesListing(
        CreateReservedInstancesListingRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateReservedInstancesListingResult
    {
        /** @var CreateReservedInstancesListingResult */
        return $this->executeOperation(
            CreateReservedInstancesListingOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Starts a task that restores an AMI from an Amazon S3 object that was previously created by using
     * CreateStoreImageTask. To use this API, you must have the required permissions. For more information, see Permissions
     * for storing and restoring AMIs using S3 in the Amazon EC2 User Guide. For more information, see Store and restore an
     * AMI using S3 in the Amazon EC2 User Guide.
     */
    public function createRestoreImageTask(
        CreateRestoreImageTaskRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateRestoreImageTaskResult
    {
        /** @var CreateRestoreImageTaskResult */
        return $this->executeOperation(
            CreateRestoreImageTaskOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a route in a route table within a VPC. You must specify either a destination CIDR block or a prefix list ID.
     * You must also specify exactly one of the resources from the parameter list. When determining how to route traffic, we
     * use the route with the most specific match. For example, traffic is destined for the IPv4 address 192.0.2.3, and the
     * route table includes the following two IPv4 routes: 192.0.2.0/24 (goes to some target A) 192.0.2.0/28 (goes to some
     * target B) Both routes apply to the traffic destined for 192.0.2.3. However, the second route in the list covers a
     * smaller number of IP addresses and is therefore more specific, so we use that route to determine where to target the
     * traffic. For more information about route tables, see Route tables in the Amazon VPC User Guide.
     */
    public function createRoute(CreateRouteRequest $input, ?RequestOverrideConfig $overrides = null): CreateRouteResult
    {
        /** @var CreateRouteResult */
        return $this->executeOperation(
            CreateRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new route server to manage dynamic routing in a VPC. Amazon VPC Route Server simplifies routing for traffic
     * between workloads that are deployed within a VPC and its internet gateways. With this feature, VPC Route Server
     * dynamically updates VPC and internet gateway route tables with your preferred IPv4 or IPv6 routes to achieve routing
     * fault tolerance for those workloads. This enables you to automatically reroute traffic within a VPC, which increases
     * the manageability of VPC routing and interoperability with third-party workloads. Route server supports the follow
     * route table types: VPC route tables not associated with subnets Subnet route tables Internet gateway route tables
     * Route server does not support route tables associated with virtual private gateways. To propagate routes into a
     * transit gateway route table, use Transit Gateway Connect. For more information see Dynamic routing in your VPC with
     * VPC Route Server in the Amazon VPC User Guide.
     */
    public function createRouteServer(
        CreateRouteServerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateRouteServerResult
    {
        /** @var CreateRouteServerResult */
        return $this->executeOperation(
            CreateRouteServerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new endpoint for a route server in a specified subnet. A route server endpoint is an Amazon Web
     * Services-managed component inside a subnet that facilitates BGP (Border Gateway Protocol) connections between your
     * route server and your BGP peers. For more information see Dynamic routing in your VPC with VPC Route Server in the
     * Amazon VPC User Guide.
     */
    public function createRouteServerEndpoint(
        CreateRouteServerEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateRouteServerEndpointResult
    {
        /** @var CreateRouteServerEndpointResult */
        return $this->executeOperation(
            CreateRouteServerEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new BGP peer for a specified route server endpoint. A route server peer is a session between a route server
     * endpoint and the device deployed in Amazon Web Services (such as a firewall appliance or other network security
     * function running on an EC2 instance). The device must meet these requirements: Have an elastic network interface in
     * the VPC Support BGP (Border Gateway Protocol) Can initiate BGP sessions For more information see Dynamic routing in
     * your VPC with VPC Route Server in the Amazon VPC User Guide.
     */
    public function createRouteServerPeer(
        CreateRouteServerPeerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateRouteServerPeerResult
    {
        /** @var CreateRouteServerPeerResult */
        return $this->executeOperation(
            CreateRouteServerPeerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a route table for the specified VPC. After you create a route table, you can add routes and associate the
     * table with a subnet. For more information, see Route tables in the Amazon VPC User Guide.
     */
    public function createRouteTable(
        CreateRouteTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateRouteTableResult
    {
        /** @var CreateRouteTableResult */
        return $this->executeOperation(
            CreateRouteTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a secondary network. The allowed size for a secondary network CIDR block is between /28 netmask (16 IP
     * addresses) and /12 netmask (1,048,576 IP addresses).
     */
    public function createSecondaryNetwork(
        CreateSecondaryNetworkRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateSecondaryNetworkResult
    {
        /** @var CreateSecondaryNetworkResult */
        return $this->executeOperation(
            CreateSecondaryNetworkOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a secondary subnet in a secondary network. A secondary subnet CIDR block must not overlap with the CIDR block
     * of an existing secondary subnet in the secondary network. After you create a secondary subnet, you can't change its
     * CIDR block. The allowed size for a secondary subnet CIDR block is between /28 netmask (16 IP addresses) and /12
     * netmask (1,048,576 IP addresses). Amazon reserves the first four IP addresses and the last IP address in each
     * secondary subnet for internal use.
     */
    public function createSecondarySubnet(
        CreateSecondarySubnetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateSecondarySubnetResult
    {
        /** @var CreateSecondarySubnetResult */
        return $this->executeOperation(
            CreateSecondarySubnetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a security group. A security group acts as a virtual firewall for your instance to control inbound and
     * outbound traffic. For more information, see Amazon EC2 security groups in the Amazon EC2 User Guide and Security
     * groups for your VPC in the Amazon VPC User Guide. When you create a security group, you specify a friendly name of
     * your choice. You can't have two security groups for the same VPC with the same name. You have a default security
     * group for use in your VPC. If you don't specify a security group when you launch an instance, the instance is
     * launched into the appropriate default security group. A default security group includes a default rule that grants
     * instances unrestricted network access to each other. You can add or remove rules from your security groups using
     * AuthorizeSecurityGroupIngress, AuthorizeSecurityGroupEgress, RevokeSecurityGroupIngress, and
     * RevokeSecurityGroupEgress. For more information about VPC security group limits, see Amazon VPC Limits.
     */
    public function createSecurityGroup(
        CreateSecurityGroupRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateSecurityGroupResult
    {
        /** @var CreateSecurityGroupResult */
        return $this->executeOperation(
            CreateSecurityGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a snapshot of an EBS volume and stores it in Amazon S3. You can use snapshots for backups, to make copies of
     * EBS volumes, and to save data before shutting down an instance. The location of the source EBS volume determines
     * where you can create the snapshot. If the source volume is in a Region, you must create the snapshot in the same
     * Region as the volume. If the source volume is in a Local Zone, you can create the snapshot in the same Local Zone or
     * in its parent Amazon Web Services Region. If the source volume is on an Outpost, you can create the snapshot on the
     * same Outpost or in its parent Amazon Web Services Region. When a snapshot is created, any Amazon Web Services
     * Marketplace product codes that are associated with the source volume are propagated to the snapshot. You can take a
     * snapshot of an attached volume that is in use. However, snapshots only capture data that has been written to your
     * Amazon EBS volume at the time the snapshot command is issued; this might exclude any data that has been cached by any
     * applications or the operating system. If you can pause any file systems on the volume long enough to take a snapshot,
     * your snapshot should be complete. However, if you cannot pause all file writes to the volume, you should unmount the
     * volume from within the instance, issue the snapshot command, and then remount the volume to ensure a consistent and
     * complete snapshot. You may remount and use your volume while the snapshot status is pending. When you create a
     * snapshot for an EBS volume that serves as a root device, we recommend that you stop the instance before taking the
     * snapshot. Snapshots that are taken from encrypted volumes are automatically encrypted. Volumes that are created from
     * encrypted snapshots are also automatically encrypted. Your encrypted volumes and any associated snapshots always
     * remain protected. For more information, see Amazon EBS encryption in the Amazon EBS User Guide.
     */
    public function createSnapshot(CreateSnapshotRequest $input, ?RequestOverrideConfig $overrides = null): Snapshot
    {
        /** @var Snapshot */
        return $this->executeOperation(
            CreateSnapshotOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates crash-consistent snapshots of multiple EBS volumes attached to an Amazon EC2 instance. Volumes are chosen by
     * specifying an instance. Each volume attached to the specified instance will produce one snapshot that is
     * crash-consistent across the instance. You can include all of the volumes currently attached to the instance, or you
     * can exclude the root volume or specific data (non-root) volumes from the multi-volume snapshot set. The location of
     * the source instance determines where you can create the snapshots. If the source instance is in a Region, you must
     * create the snapshots in the same Region as the instance. If the source instance is in a Local Zone, you can create
     * the snapshots in the same Local Zone or in its parent Amazon Web Services Region. If the source instance is on an
     * Outpost, you can create the snapshots on the same Outpost or in its parent Amazon Web Services Region.
     */
    public function createSnapshots(
        CreateSnapshotsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateSnapshotsResult
    {
        /** @var CreateSnapshotsResult */
        return $this->executeOperation(
            CreateSnapshotsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a data feed for Spot Instances, enabling you to view Spot Instance usage logs. You can create one data feed
     * per Amazon Web Services account. For more information, see Spot Instance data feed in the Amazon EC2 User Guide.
     */
    public function createSpotDatafeedSubscription(
        CreateSpotDatafeedSubscriptionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateSpotDatafeedSubscriptionResult
    {
        /** @var CreateSpotDatafeedSubscriptionResult */
        return $this->executeOperation(
            CreateSpotDatafeedSubscriptionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Stores an AMI as a single object in an Amazon S3 bucket. To use this API, you must have the required permissions. For
     * more information, see Permissions for storing and restoring AMIs using S3 in the Amazon EC2 User Guide. For more
     * information, see Store and restore an AMI using S3 in the Amazon EC2 User Guide.
     */
    public function createStoreImageTask(
        CreateStoreImageTaskRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateStoreImageTaskResult
    {
        /** @var CreateStoreImageTaskResult */
        return $this->executeOperation(
            CreateStoreImageTaskOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a subnet in the specified VPC. For an IPv4 only subnet, specify an IPv4 CIDR block. If the VPC has an IPv6
     * CIDR block, you can create an IPv6 only subnet or a dual stack subnet instead. For an IPv6 only subnet, specify an
     * IPv6 CIDR block. For a dual stack subnet, specify both an IPv4 CIDR block and an IPv6 CIDR block. A subnet CIDR block
     * must not overlap the CIDR block of an existing subnet in the VPC. After you create a subnet, you can't change its
     * CIDR block. The allowed size for an IPv4 subnet is between a /28 netmask (16 IP addresses) and a /16 netmask (65,536
     * IP addresses). Amazon Web Services reserves both the first four and the last IPv4 address in each subnet's CIDR
     * block. They're not available for your use. If you've associated an IPv6 CIDR block with your VPC, you can associate
     * an IPv6 CIDR block with a subnet when you create it. If you add more than one subnet to a VPC, they're set up in a
     * star topology with a logical router in the middle. When you stop an instance in a subnet, it retains its private IPv4
     * address. It's therefore possible to have a subnet with no running instances (they're all stopped), but no remaining
     * IP addresses available. For more information, see Subnets in the Amazon VPC User Guide.
     */
    public function createSubnet(
        CreateSubnetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateSubnetResult
    {
        /** @var CreateSubnetResult */
        return $this->executeOperation(
            CreateSubnetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a subnet CIDR reservation. For more information, see Subnet CIDR reservations in the Amazon VPC User Guide
     * and Manage prefixes for your network interfaces in the Amazon EC2 User Guide.
     */
    public function createSubnetCidrReservation(
        CreateSubnetCidrReservationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateSubnetCidrReservationResult
    {
        /** @var CreateSubnetCidrReservationResult */
        return $this->executeOperation(
            CreateSubnetCidrReservationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds or overwrites only the specified tags for the specified Amazon EC2 resource or resources. When you specify an
     * existing tag key, the value is overwritten with the new value. Each resource can have a maximum of 50 tags. Each tag
     * consists of a key and optional value. Tag keys must be unique per resource. For more information about tags, see Tag
     * your Amazon EC2 resources in the Amazon Elastic Compute Cloud User Guide. For more information about creating IAM
     * policies that control users' access to resources based on tags, see Supported resource-level permissions for Amazon
     * EC2 API actions in the Amazon Elastic Compute Cloud User Guide.
     */
    public function createTags(CreateTagsRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            CreateTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a Traffic Mirror filter. A Traffic Mirror filter is a set of rules that defines the traffic to mirror. By
     * default, no traffic is mirrored. To mirror traffic, use CreateTrafficMirrorFilterRule to add Traffic Mirror rules to
     * the filter. The rules you add define what traffic gets mirrored. You can also use
     * ModifyTrafficMirrorFilterNetworkServices to mirror supported network services.
     */
    public function createTrafficMirrorFilter(
        ?CreateTrafficMirrorFilterRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateTrafficMirrorFilterResult
    {
        /** @var CreateTrafficMirrorFilterResult */
        return $this->executeOperation(
            CreateTrafficMirrorFilterOperation::instance(),
            $input ?? new CreateTrafficMirrorFilterRequest(),
            $overrides
        );
    }

    /**
     * Creates a Traffic Mirror filter rule. A Traffic Mirror rule defines the Traffic Mirror source traffic to mirror. You
     * need the Traffic Mirror filter ID when you create the rule.
     */
    public function createTrafficMirrorFilterRule(
        CreateTrafficMirrorFilterRuleRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTrafficMirrorFilterRuleResult
    {
        /** @var CreateTrafficMirrorFilterRuleResult */
        return $this->executeOperation(
            CreateTrafficMirrorFilterRuleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a Traffic Mirror session. A Traffic Mirror session actively copies packets from a Traffic Mirror source to a
     * Traffic Mirror target. Create a filter, and then assign it to the session to define a subset of the traffic to
     * mirror, for example all TCP traffic. The Traffic Mirror source and the Traffic Mirror target (monitoring appliances)
     * can be in the same VPC, or in a different VPC connected via VPC peering or a transit gateway. By default, no traffic
     * is mirrored. Use CreateTrafficMirrorFilter to create filter rules that specify the traffic to mirror.
     */
    public function createTrafficMirrorSession(
        CreateTrafficMirrorSessionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTrafficMirrorSessionResult
    {
        /** @var CreateTrafficMirrorSessionResult */
        return $this->executeOperation(
            CreateTrafficMirrorSessionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a target for your Traffic Mirror session. A Traffic Mirror target is the destination for mirrored traffic.
     * The Traffic Mirror source and the Traffic Mirror target (monitoring appliances) can be in the same VPC, or in
     * different VPCs connected via VPC peering or a transit gateway. A Traffic Mirror target can be a network interface, a
     * Network Load Balancer, or a Gateway Load Balancer endpoint. To use the target in a Traffic Mirror session, use
     * CreateTrafficMirrorSession.
     */
    public function createTrafficMirrorTarget(
        ?CreateTrafficMirrorTargetRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateTrafficMirrorTargetResult
    {
        /** @var CreateTrafficMirrorTargetResult */
        return $this->executeOperation(
            CreateTrafficMirrorTargetOperation::instance(),
            $input ?? new CreateTrafficMirrorTargetRequest(),
            $overrides
        );
    }

    /**
     * Creates a transit gateway. You can use a transit gateway to interconnect your virtual private clouds (VPC) and
     * on-premises networks. After the transit gateway enters the available state, you can attach your VPCs and VPN
     * connections to the transit gateway. To attach your VPCs, use CreateTransitGatewayVpcAttachment. To attach a VPN
     * connection, use CreateCustomerGateway to create a customer gateway and specify the ID of the customer gateway and the
     * ID of the transit gateway in a call to CreateVpnConnection. When you create a transit gateway, we create a default
     * transit gateway route table and use it as the default association route table and the default propagation route
     * table. You can use CreateTransitGatewayRouteTable to create additional transit gateway route tables. If you disable
     * automatic route propagation, we do not create a default transit gateway route table. You can use
     * EnableTransitGatewayRouteTablePropagation to propagate routes from a resource attachment to a transit gateway route
     * table. If you disable automatic associations, you can use AssociateTransitGatewayRouteTable to associate a resource
     * attachment with a transit gateway route table.
     */
    public function createTransitGateway(
        ?CreateTransitGatewayRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayResult
    {
        /** @var CreateTransitGatewayResult */
        return $this->executeOperation(
            CreateTransitGatewayOperation::instance(),
            $input ?? new CreateTransitGatewayRequest(),
            $overrides
        );
    }

    /**
     * Creates a Connect attachment from a specified transit gateway attachment. A Connect attachment is a GRE-based tunnel
     * attachment that you can use to establish a connection between a transit gateway and an appliance. A Connect
     * attachment uses an existing VPC or Amazon Web Services Direct Connect attachment as the underlying transport
     * mechanism.
     */
    public function createTransitGatewayConnect(
        CreateTransitGatewayConnectRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayConnectResult
    {
        /** @var CreateTransitGatewayConnectResult */
        return $this->executeOperation(
            CreateTransitGatewayConnectOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a Connect peer for a specified transit gateway Connect attachment between a transit gateway and an appliance.
     * The peer address and transit gateway address must be the same IP address family (IPv4 or IPv6). For more information,
     * see Connect peers in the Amazon Web Services Transit Gateways Guide.
     */
    public function createTransitGatewayConnectPeer(
        CreateTransitGatewayConnectPeerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayConnectPeerResult
    {
        /** @var CreateTransitGatewayConnectPeerResult */
        return $this->executeOperation(
            CreateTransitGatewayConnectPeerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a metering policy for a transit gateway to track and measure network traffic.
     */
    public function createTransitGatewayMeteringPolicy(
        CreateTransitGatewayMeteringPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayMeteringPolicyResult
    {
        /** @var CreateTransitGatewayMeteringPolicyResult */
        return $this->executeOperation(
            CreateTransitGatewayMeteringPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an entry in a transit gateway metering policy to define traffic measurement rules.
     */
    public function createTransitGatewayMeteringPolicyEntry(
        CreateTransitGatewayMeteringPolicyEntryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayMeteringPolicyEntryResult
    {
        /** @var CreateTransitGatewayMeteringPolicyEntryResult */
        return $this->executeOperation(
            CreateTransitGatewayMeteringPolicyEntryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a multicast domain using the specified transit gateway. The transit gateway must be in the available state
     * before you create a domain. Use DescribeTransitGateways to see the state of transit gateway.
     */
    public function createTransitGatewayMulticastDomain(
        CreateTransitGatewayMulticastDomainRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayMulticastDomainResult
    {
        /** @var CreateTransitGatewayMulticastDomainResult */
        return $this->executeOperation(
            CreateTransitGatewayMulticastDomainOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a network function attachment that connects the specified transit gateway to a Gateway Load Balancer endpoint
     * service. Traffic that you route to the attachment is sent to the network function appliances behind the endpoint
     * service. To use this operation, you must be the owner of the transit gateway. You can create one network function
     * attachment for each combination of transit gateway and endpoint service. The attachment remains in the
     * pendingAcceptance state until the endpoint service owner accepts the endpoint connection.
     */
    public function createTransitGatewayNetworkFunctionAttachment(
        CreateTransitGatewayNetworkFunctionAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayNetworkFunctionAttachmentResult
    {
        /** @var CreateTransitGatewayNetworkFunctionAttachmentResult */
        return $this->executeOperation(
            CreateTransitGatewayNetworkFunctionAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Requests a transit gateway peering attachment between the specified transit gateway (requester) and a peer transit
     * gateway (accepter). The peer transit gateway can be in your account or a different Amazon Web Services account. After
     * you create the peering attachment, the owner of the accepter transit gateway must accept the attachment request.
     */
    public function createTransitGatewayPeeringAttachment(
        CreateTransitGatewayPeeringAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayPeeringAttachmentResult
    {
        /** @var CreateTransitGatewayPeeringAttachmentResult */
        return $this->executeOperation(
            CreateTransitGatewayPeeringAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a transit gateway policy table.
     */
    public function createTransitGatewayPolicyTable(
        CreateTransitGatewayPolicyTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayPolicyTableResult
    {
        /** @var CreateTransitGatewayPolicyTableResult */
        return $this->executeOperation(
            CreateTransitGatewayPolicyTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an entry in a transit gateway policy table to route matching traffic to a specified route table.
     */
    public function createTransitGatewayPolicyTableEntry(
        CreateTransitGatewayPolicyTableEntryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayPolicyTableEntryResult
    {
        /** @var CreateTransitGatewayPolicyTableEntryResult */
        return $this->executeOperation(
            CreateTransitGatewayPolicyTableEntryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a reference (route) to a prefix list in a specified transit gateway route table.
     */
    public function createTransitGatewayPrefixListReference(
        CreateTransitGatewayPrefixListReferenceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayPrefixListReferenceResult
    {
        /** @var CreateTransitGatewayPrefixListReferenceResult */
        return $this->executeOperation(
            CreateTransitGatewayPrefixListReferenceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a static route for the specified transit gateway route table.
     */
    public function createTransitGatewayRoute(
        CreateTransitGatewayRouteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayRouteResult
    {
        /** @var CreateTransitGatewayRouteResult */
        return $this->executeOperation(
            CreateTransitGatewayRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a route table for the specified transit gateway.
     */
    public function createTransitGatewayRouteTable(
        CreateTransitGatewayRouteTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayRouteTableResult
    {
        /** @var CreateTransitGatewayRouteTableResult */
        return $this->executeOperation(
            CreateTransitGatewayRouteTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Advertises a new transit gateway route table.
     */
    public function createTransitGatewayRouteTableAnnouncement(
        CreateTransitGatewayRouteTableAnnouncementRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayRouteTableAnnouncementResult
    {
        /** @var CreateTransitGatewayRouteTableAnnouncementResult */
        return $this->executeOperation(
            CreateTransitGatewayRouteTableAnnouncementOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches the specified VPC to the specified transit gateway. If you attach a VPC with a CIDR range that overlaps the
     * CIDR range of a VPC that is already attached, the new VPC CIDR range is not propagated to the default propagation
     * route table. To send VPC traffic to an attached transit gateway, add a route to the VPC route table using
     * CreateRoute.
     */
    public function createTransitGatewayVpcAttachment(
        CreateTransitGatewayVpcAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTransitGatewayVpcAttachmentResult
    {
        /** @var CreateTransitGatewayVpcAttachmentResult */
        return $this->executeOperation(
            CreateTransitGatewayVpcAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * An Amazon Web Services Verified Access endpoint is where you define your application along with an optional
     * endpoint-level access policy.
     */
    public function createVerifiedAccessEndpoint(
        CreateVerifiedAccessEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVerifiedAccessEndpointResult
    {
        /** @var CreateVerifiedAccessEndpointResult */
        return $this->executeOperation(
            CreateVerifiedAccessEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * An Amazon Web Services Verified Access group is a collection of Amazon Web Services Verified Access endpoints who's
     * associated applications have similar security requirements. Each instance within a Verified Access group shares an
     * Verified Access policy. For example, you can group all Verified Access instances associated with "sales" applications
     * together and use one common Verified Access policy.
     */
    public function createVerifiedAccessGroup(
        CreateVerifiedAccessGroupRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVerifiedAccessGroupResult
    {
        /** @var CreateVerifiedAccessGroupResult */
        return $this->executeOperation(
            CreateVerifiedAccessGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * An Amazon Web Services Verified Access instance is a regional entity that evaluates application requests and grants
     * access only when your security requirements are met.
     */
    public function createVerifiedAccessInstance(
        ?CreateVerifiedAccessInstanceRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateVerifiedAccessInstanceResult
    {
        /** @var CreateVerifiedAccessInstanceResult */
        return $this->executeOperation(
            CreateVerifiedAccessInstanceOperation::instance(),
            $input ?? new CreateVerifiedAccessInstanceRequest(),
            $overrides
        );
    }

    /**
     * A trust provider is a third-party entity that creates, maintains, and manages identity information for users and
     * devices. When an application request is made, the identity information sent by the trust provider is evaluated by
     * Verified Access before allowing or denying the application request.
     */
    public function createVerifiedAccessTrustProvider(
        CreateVerifiedAccessTrustProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVerifiedAccessTrustProviderResult
    {
        /** @var CreateVerifiedAccessTrustProviderResult */
        return $this->executeOperation(
            CreateVerifiedAccessTrustProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an EBS volume that can be attached to an instance in the same Availability Zone. You can create a new empty
     * volume or restore a volume from an EBS snapshot. Any Amazon Web Services Marketplace product codes from the snapshot
     * are propagated to the volume. You can create encrypted volumes. Encrypted volumes must be attached to instances that
     * support Amazon EBS encryption. Volumes that are created from encrypted snapshots are also automatically encrypted.
     * For more information, see Amazon EBS encryption in the Amazon EBS User Guide. You can tag your volumes during
     * creation. For more information, see Tag your Amazon EC2 resources in the Amazon EC2 User Guide. For more information,
     * see Create an Amazon EBS volume in the Amazon EBS User Guide.
     */
    public function createVolume(?CreateVolumeRequest $input = null, ?RequestOverrideConfig $overrides = null): Volume
    {
        /** @var Volume */
        return $this->executeOperation(
            CreateVolumeOperation::instance(),
            $input ?? new CreateVolumeRequest(),
            $overrides
        );
    }

    /**
     * Creates a VPC with the specified CIDR blocks. A VPC must have an associated IPv4 CIDR block. You can choose an IPv4
     * CIDR block or an IPAM-allocated IPv4 CIDR block. You can optionally associate an IPv6 CIDR block with a VPC. You can
     * choose an IPv6 CIDR block, an Amazon-provided IPv6 CIDR block, an IPAM-allocated IPv6 CIDR block, or an IPv6 CIDR
     * block that you brought to Amazon Web Services. For more information, see IP addressing for your VPCs and subnets in
     * the Amazon VPC User Guide. By default, each instance that you launch in the VPC has the default DHCP options, which
     * include only a default DNS server that we provide (AmazonProvidedDNS). For more information, see DHCP option sets in
     * the Amazon VPC User Guide. You can specify DNS options and tenancy for a VPC when you create it. You can't change the
     * tenancy of a VPC after you create it. For more information, see VPC configuration options in the Amazon VPC User
     * Guide.
     */
    public function createVpc(
        ?CreateVpcRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateVpcResult
    {
        /** @var CreateVpcResult */
        return $this->executeOperation(
            CreateVpcOperation::instance(),
            $input ?? new CreateVpcRequest(),
            $overrides
        );
    }

    /**
     * Create a VPC Block Public Access (BPA) exclusion. A VPC BPA exclusion is a mode that can be applied to a single VPC
     * or subnet that exempts it from the account’s BPA mode and will allow bidirectional or egress-only access. You can
     * create BPA exclusions for VPCs and subnets even when BPA is not enabled on the account to ensure that there is no
     * traffic disruption to the exclusions when VPC BPA is turned on. To learn more about VPC BPA, see Block public access
     * to VPCs and subnets in the Amazon VPC User Guide.
     */
    public function createVpcBlockPublicAccessExclusion(
        CreateVpcBlockPublicAccessExclusionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVpcBlockPublicAccessExclusionResult
    {
        /** @var CreateVpcBlockPublicAccessExclusionResult */
        return $this->executeOperation(
            CreateVpcBlockPublicAccessExclusionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a VPC Encryption Control configuration for a specified VPC. VPC Encryption Control enables you to enforce
     * encryption for all data in transit within and between VPCs to meet compliance requirements for standards like HIPAA,
     * FedRAMP, and PCI DSS. For more information, see Enforce VPC encryption in transit in the Amazon VPC User Guide.
     */
    public function createVpcEncryptionControl(
        CreateVpcEncryptionControlRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVpcEncryptionControlResult
    {
        /** @var CreateVpcEncryptionControlResult */
        return $this->executeOperation(
            CreateVpcEncryptionControlOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a VPC endpoint. A VPC endpoint provides a private connection between the specified VPC and the specified
     * endpoint service. You can use an endpoint service provided by Amazon Web Services, an Amazon Web Services Marketplace
     * Partner, or another Amazon Web Services account. For more information, see the Amazon Web Services PrivateLink User
     * Guide.
     */
    public function createVpcEndpoint(
        CreateVpcEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVpcEndpointResult
    {
        /** @var CreateVpcEndpointResult */
        return $this->executeOperation(
            CreateVpcEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a connection notification for a specified VPC endpoint or VPC endpoint service. A connection notification
     * notifies you of specific endpoint events. You must create an SNS topic to receive notifications. For more
     * information, see Creating an Amazon SNS topic in the Amazon SNS Developer Guide. You can create a connection
     * notification for interface endpoints only.
     */
    public function createVpcEndpointConnectionNotification(
        CreateVpcEndpointConnectionNotificationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVpcEndpointConnectionNotificationResult
    {
        /** @var CreateVpcEndpointConnectionNotificationResult */
        return $this->executeOperation(
            CreateVpcEndpointConnectionNotificationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a VPC endpoint service to which service consumers (Amazon Web Services accounts, users, and IAM roles) can
     * connect. Before you create an endpoint service, you must create one of the following for your service: A Network Load
     * Balancer. Service consumers connect to your service using an interface endpoint. A Gateway Load Balancer. Service
     * consumers connect to your service using a Gateway Load Balancer endpoint. If you set the private DNS name, you must
     * prove that you own the private DNS domain name. For more information, see the Amazon Web Services PrivateLink Guide.
     */
    public function createVpcEndpointServiceConfiguration(
        ?CreateVpcEndpointServiceConfigurationRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateVpcEndpointServiceConfigurationResult
    {
        /** @var CreateVpcEndpointServiceConfigurationResult */
        return $this->executeOperation(
            CreateVpcEndpointServiceConfigurationOperation::instance(),
            $input ?? new CreateVpcEndpointServiceConfigurationRequest(),
            $overrides
        );
    }

    /**
     * Requests a VPC peering connection between two VPCs: a requester VPC that you own and an accepter VPC with which to
     * create the connection. The accepter VPC can belong to another Amazon Web Services account and can be in a different
     * Region to the requester VPC. The requester VPC and accepter VPC cannot have overlapping CIDR blocks. Limitations and
     * rules apply to a VPC peering connection. For more information, see the VPC peering limitations in the VPC Peering
     * Guide. The owner of the accepter VPC must accept the peering request to activate the peering connection. The VPC
     * peering connection request expires after 7 days, after which it cannot be accepted or rejected. Multipath resilience
     * replicates the traffic of an inter-Region VPC peering connection across multiple network paths. If you create a VPC
     * peering connection request between VPCs with overlapping CIDR blocks, the VPC peering connection has a status of
     * failed.
     */
    public function createVpcPeeringConnection(
        CreateVpcPeeringConnectionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVpcPeeringConnectionResult
    {
        /** @var CreateVpcPeeringConnectionResult */
        return $this->executeOperation(
            CreateVpcPeeringConnectionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a VPN concentrator that aggregates multiple VPN connections to a transit gateway.
     */
    public function createVpnConcentrator(
        CreateVpnConcentratorRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVpnConcentratorResult
    {
        /** @var CreateVpnConcentratorResult */
        return $this->executeOperation(
            CreateVpnConcentratorOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a VPN connection between an existing virtual private gateway or transit gateway and a customer gateway. The
     * supported connection type is ipsec.1. The response includes information that you need to give to your network
     * administrator to configure your customer gateway. We strongly recommend that you use HTTPS when calling this
     * operation because the response contains sensitive cryptographic information for configuring your customer gateway
     * device. If you decide to shut down your VPN connection for any reason and later create a new VPN connection, you must
     * reconfigure your customer gateway with the new information returned from this call. This is an idempotent operation.
     * If you perform the operation more than once, Amazon EC2 doesn't return an error. For more information, see Amazon Web
     * Services Site-to-Site VPN in the Amazon Web Services Site-to-Site VPN User Guide.
     */
    public function createVpnConnection(
        CreateVpnConnectionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVpnConnectionResult
    {
        /** @var CreateVpnConnectionResult */
        return $this->executeOperation(
            CreateVpnConnectionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a static route associated with a VPN connection between an existing virtual private gateway and a VPN
     * customer gateway. The static route allows traffic to be routed from the virtual private gateway to the VPN customer
     * gateway. For more information, see Amazon Web Services Site-to-Site VPN in the Amazon Web Services Site-to-Site VPN
     * User Guide.
     */
    public function createVpnConnectionRoute(
        CreateVpnConnectionRouteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            CreateVpnConnectionRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a virtual private gateway. A virtual private gateway is the endpoint on the VPC side of your VPN connection.
     * You can create a virtual private gateway before creating the VPC itself. For more information, see Amazon Web
     * Services Site-to-Site VPN in the Amazon Web Services Site-to-Site VPN User Guide.
     */
    public function createVpnGateway(
        CreateVpnGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVpnGatewayResult
    {
        /** @var CreateVpnGatewayResult */
        return $this->executeOperation(
            CreateVpnGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an application status check. The following rules apply: Deleting a check automatically removes all of its
     * associations. Use DescribeApplicationStatusChecks to view existing checks before deleting.
     */
    public function deleteApplicationStatusCheck(
        DeleteApplicationStatusCheckRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteApplicationStatusCheckResult
    {
        /** @var DeleteApplicationStatusCheckResult */
        return $this->executeOperation(
            DeleteApplicationStatusCheckOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an existing Capacity Manager data export configuration. This stops future scheduled exports but does not
     * delete previously exported files from S3.
     */
    public function deleteCapacityManagerDataExport(
        DeleteCapacityManagerDataExportRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteCapacityManagerDataExportResult
    {
        /** @var DeleteCapacityManagerDataExportResult */
        return $this->executeOperation(
            DeleteCapacityManagerDataExportOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a carrier gateway. If you do not delete the route that contains the carrier gateway as the Target, the route
     * is a blackhole route. For information about how to delete a route, see DeleteRoute.
     */
    public function deleteCarrierGateway(
        DeleteCarrierGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteCarrierGatewayResult
    {
        /** @var DeleteCarrierGatewayResult */
        return $this->executeOperation(
            DeleteCarrierGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified Client VPN endpoint. You must disassociate all target networks before you can delete a Client
     * VPN endpoint.
     */
    public function deleteClientVpnEndpoint(
        DeleteClientVpnEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteClientVpnEndpointResult
    {
        /** @var DeleteClientVpnEndpointResult */
        return $this->executeOperation(
            DeleteClientVpnEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the authorization policy for a Client VPN endpoint.
     */
    public function deleteClientVpnEndpointAuthorizationPolicy(
        DeleteClientVpnEndpointAuthorizationPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteClientVpnEndpointAuthorizationPolicyResult
    {
        /** @var DeleteClientVpnEndpointAuthorizationPolicyResult */
        return $this->executeOperation(
            DeleteClientVpnEndpointAuthorizationPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a route from a Client VPN endpoint. You can only delete routes that you manually added using the
     * CreateClientVpnRoute action. You cannot delete routes that were automatically added when associating a subnet. To
     * remove routes that have been automatically added, disassociate the target subnet from the Client VPN endpoint.
     */
    public function deleteClientVpnRoute(
        DeleteClientVpnRouteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteClientVpnRouteResult
    {
        /** @var DeleteClientVpnRouteResult */
        return $this->executeOperation(
            DeleteClientVpnRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a range of customer-owned IP addresses.
     */
    public function deleteCoipCidr(
        DeleteCoipCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteCoipCidrResult
    {
        /** @var DeleteCoipCidrResult */
        return $this->executeOperation(
            DeleteCoipCidrOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a pool of customer-owned IP (CoIP) addresses.
     */
    public function deleteCoipPool(
        DeleteCoipPoolRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteCoipPoolResult
    {
        /** @var DeleteCoipPoolResult */
        return $this->executeOperation(
            DeleteCoipPoolOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified customer gateway. You must delete the VPN connection before you can delete the customer
     * gateway.
     */
    public function deleteCustomerGateway(
        DeleteCustomerGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteCustomerGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified set of DHCP options. You must disassociate the set of DHCP options before you can delete it.
     * You can disassociate the set of DHCP options by associating either a new set of options or the default set of options
     * with the VPC.
     */
    public function deleteDhcpOptions(DeleteDhcpOptionsRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteDhcpOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an egress-only internet gateway.
     */
    public function deleteEgressOnlyInternetGateway(
        DeleteEgressOnlyInternetGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteEgressOnlyInternetGatewayResult
    {
        /** @var DeleteEgressOnlyInternetGatewayResult */
        return $this->executeOperation(
            DeleteEgressOnlyInternetGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified EC2 Fleet request. After you delete an EC2 Fleet request, it launches no new instances. You
     * must also specify whether a deleted EC2 Fleet request should terminate its instances. If you choose to terminate the
     * instances, the EC2 Fleet request enters the deleted_terminating state. Otherwise, it enters the deleted_running
     * state, and the instances continue to run until they are interrupted or you terminate them manually. A deleted instant
     * fleet with running instances is not supported. When you delete an instant fleet, Amazon EC2 automatically terminates
     * all its instances. For fleets with more than 1000 instances, the deletion request might fail. If your fleet has more
     * than 1000 instances, first terminate most of the instances manually, leaving 1000 or fewer. Then delete the fleet,
     * and the remaining instances will be terminated automatically. Terminating an instance is permanent and irreversible.
     * After you terminate an instance, you can no longer connect to it, and it can't be recovered. All attached Amazon EBS
     * volumes that are configured to be deleted on termination are also permanently deleted and can't be recovered. All
     * data stored on instance store volumes is permanently lost. For more information, see How instance termination works.
     * Before you terminate an instance, ensure that you have backed up all data that you need to retain after the
     * termination to persistent storage. Restrictions You can delete up to 25 fleets of type instant in a single request.
     * You can delete up to 100 fleets of type maintain or request in a single request. You can delete up to 125 fleets in a
     * single request, provided you do not exceed the quota for each fleet type, as specified above. If you exceed the
     * specified number of fleets to delete, no fleets are deleted. For more information, see Delete an EC2 Fleet request
     * and the instances in the fleet in the Amazon EC2 User Guide.
     */
    public function deleteFleets(
        DeleteFleetsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteFleetsResult
    {
        /** @var DeleteFleetsResult */
        return $this->executeOperation(
            DeleteFleetsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes one or more flow logs.
     */
    public function deleteFlowLogs(
        DeleteFlowLogsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteFlowLogsResult
    {
        /** @var DeleteFlowLogsResult */
        return $this->executeOperation(
            DeleteFlowLogsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified Amazon FPGA Image (AFI).
     */
    public function deleteFpgaImage(
        DeleteFpgaImageRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteFpgaImageResult
    {
        /** @var DeleteFpgaImageResult */
        return $this->executeOperation(
            DeleteFpgaImageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified image usage report. For more information, see View your AMI usage in the Amazon EC2 User Guide.
     */
    public function deleteImageUsageReport(
        DeleteImageUsageReportRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteImageUsageReportResult
    {
        /** @var DeleteImageUsageReportResult */
        return $this->executeOperation(
            DeleteImageUsageReportOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified EC2 Instance Connect Endpoint.
     */
    public function deleteInstanceConnectEndpoint(
        DeleteInstanceConnectEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteInstanceConnectEndpointResult
    {
        /** @var DeleteInstanceConnectEndpointResult */
        return $this->executeOperation(
            DeleteInstanceConnectEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified event window. For more information, see Define event windows for scheduled events in the Amazon
     * EC2 User Guide.
     */
    public function deleteInstanceEventWindow(
        DeleteInstanceEventWindowRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteInstanceEventWindowResult
    {
        /** @var DeleteInstanceEventWindowResult */
        return $this->executeOperation(
            DeleteInstanceEventWindowOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified internet gateway. You must detach the internet gateway from the VPC before you can delete it.
     */
    public function deleteInternetGateway(
        DeleteInternetGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteInternetGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Delete an IPAM. Deleting an IPAM removes all monitored data associated with the IPAM including the historical data
     * for CIDRs. For more information, see Delete an IPAM in the Amazon VPC IPAM User Guide.
     */
    public function deleteIpam(DeleteIpamRequest $input, ?RequestOverrideConfig $overrides = null): DeleteIpamResult
    {
        /** @var DeleteIpamResult */
        return $this->executeOperation(
            DeleteIpamOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Delete a verification token. A verification token is an Amazon Web Services-generated random value that you can use
     * to prove ownership of an external resource. For example, you can use a verification token to validate that you
     * control a public IP address range when you bring an IP address range to Amazon Web Services (BYOIP).
     */
    public function deleteIpamExternalResourceVerificationToken(
        DeleteIpamExternalResourceVerificationTokenRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteIpamExternalResourceVerificationTokenResult
    {
        /** @var DeleteIpamExternalResourceVerificationTokenResult */
        return $this->executeOperation(
            DeleteIpamExternalResourceVerificationTokenOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an IPAM internet registry association. Before deleting, you must remove all routing policy registrations
     * associated with the internet registry.
     */
    public function deleteIpamInternetRegistryAssociation(
        DeleteIpamInternetRegistryAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteIpamInternetRegistryAssociationResult
    {
        /** @var DeleteIpamInternetRegistryAssociationResult */
        return $this->executeOperation(
            DeleteIpamInternetRegistryAssociationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an IPAM policy. An IPAM policy is a set of rules that define how public IPv4 addresses from IPAM pools are
     * allocated to Amazon Web Services resources. Each rule maps an Amazon Web Services service to IPAM pools that the
     * service will use to get IP addresses. A single policy can have multiple rules and be applied to multiple Amazon Web
     * Services Regions. If the IPAM pool run out of addresses then the services fallback to Amazon-provided IP addresses. A
     * policy can be applied to an individual Amazon Web Services account or an entity within Amazon Web Services
     * Organizations.
     */
    public function deleteIpamPolicy(
        DeleteIpamPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteIpamPolicyResult
    {
        /** @var DeleteIpamPolicyResult */
        return $this->executeOperation(
            DeleteIpamPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Delete an IPAM pool. You cannot delete an IPAM pool if there are allocations in it or CIDRs provisioned to it. To
     * release allocations, see ReleaseIpamPoolAllocation. To deprovision pool CIDRs, see DeprovisionIpamPoolCidr. For more
     * information, see Delete a pool in the Amazon VPC IPAM User Guide.
     */
    public function deleteIpamPool(
        DeleteIpamPoolRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteIpamPoolResult
    {
        /** @var DeleteIpamPoolResult */
        return $this->executeOperation(
            DeleteIpamPoolOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an IPAM prefix list resolver. Before deleting a resolver, you must first delete all resolver targets
     * associated with it.
     */
    public function deleteIpamPrefixListResolver(
        DeleteIpamPrefixListResolverRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteIpamPrefixListResolverResult
    {
        /** @var DeleteIpamPrefixListResolverResult */
        return $this->executeOperation(
            DeleteIpamPrefixListResolverOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an IPAM prefix list resolver target. This removes the association between the resolver and the managed prefix
     * list, stopping automatic CIDR synchronization. For more information about IPAM prefix list resolver, see Automate
     * prefix list updates with IPAM in the Amazon VPC IPAM User Guide.
     */
    public function deleteIpamPrefixListResolverTarget(
        DeleteIpamPrefixListResolverTargetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteIpamPrefixListResolverTargetResult
    {
        /** @var DeleteIpamPrefixListResolverTargetResult */
        return $this->executeOperation(
            DeleteIpamPrefixListResolverTargetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an IPAM resource discovery. A resource discovery is an IPAM component that enables IPAM to manage and monitor
     * resources that belong to the owning account.
     */
    public function deleteIpamResourceDiscovery(
        DeleteIpamResourceDiscoveryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteIpamResourceDiscoveryResult
    {
        /** @var DeleteIpamResourceDiscoveryResult */
        return $this->executeOperation(
            DeleteIpamResourceDiscoveryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a routing policy registration for a specified CIDR prefix.
     */
    public function deleteIpamRoutingPolicyRegistration(
        DeleteIpamRoutingPolicyRegistrationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteIpamRoutingPolicyRegistrationResult
    {
        /** @var DeleteIpamRoutingPolicyRegistrationResult */
        return $this->executeOperation(
            DeleteIpamRoutingPolicyRegistrationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Delete the scope for an IPAM. You cannot delete the default scopes. For more information, see Delete a scope in the
     * Amazon VPC IPAM User Guide.
     */
    public function deleteIpamScope(
        DeleteIpamScopeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteIpamScopeResult
    {
        /** @var DeleteIpamScopeResult */
        return $this->executeOperation(
            DeleteIpamScopeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified key pair, by removing the public key from Amazon EC2.
     */
    public function deleteKeyPair(
        ?DeleteKeyPairRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DeleteKeyPairResult
    {
        /** @var DeleteKeyPairResult */
        return $this->executeOperation(
            DeleteKeyPairOperation::instance(),
            $input ?? new DeleteKeyPairRequest(),
            $overrides
        );
    }

    /**
     * Deletes a launch template. Deleting a launch template deletes all of its versions.
     */
    public function deleteLaunchTemplate(
        ?DeleteLaunchTemplateRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DeleteLaunchTemplateResult
    {
        /** @var DeleteLaunchTemplateResult */
        return $this->executeOperation(
            DeleteLaunchTemplateOperation::instance(),
            $input ?? new DeleteLaunchTemplateRequest(),
            $overrides
        );
    }

    /**
     * Deletes one or more versions of a launch template. You can't delete the default version of a launch template; you
     * must first assign a different version as the default. If the default version is the only version for the launch
     * template, you must delete the entire launch template using DeleteLaunchTemplate. You can delete up to 200 launch
     * template versions in a single request. To delete more than 200 versions in a single request, use
     * DeleteLaunchTemplate, which deletes the launch template and all of its versions. For more information, see Delete a
     * launch template version in the Amazon EC2 User Guide.
     */
    public function deleteLaunchTemplateVersions(
        DeleteLaunchTemplateVersionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteLaunchTemplateVersionsResult
    {
        /** @var DeleteLaunchTemplateVersionsResult */
        return $this->executeOperation(
            DeleteLaunchTemplateVersionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified route from the specified local gateway route table.
     */
    public function deleteLocalGatewayRoute(
        DeleteLocalGatewayRouteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteLocalGatewayRouteResult
    {
        /** @var DeleteLocalGatewayRouteResult */
        return $this->executeOperation(
            DeleteLocalGatewayRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a local gateway route table.
     */
    public function deleteLocalGatewayRouteTable(
        DeleteLocalGatewayRouteTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteLocalGatewayRouteTableResult
    {
        /** @var DeleteLocalGatewayRouteTableResult */
        return $this->executeOperation(
            DeleteLocalGatewayRouteTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a local gateway route table virtual interface group association.
     */
    public function deleteLocalGatewayRouteTableVirtualInterfaceGroupAssociation(
        DeleteLocalGatewayRouteTableVirtualInterfaceGroupAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteLocalGatewayRouteTableVirtualInterfaceGroupAssociationResult
    {
        /** @var DeleteLocalGatewayRouteTableVirtualInterfaceGroupAssociationResult */
        return $this->executeOperation(
            DeleteLocalGatewayRouteTableVirtualInterfaceGroupAssociationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified association between a VPC and local gateway route table.
     */
    public function deleteLocalGatewayRouteTableVpcAssociation(
        DeleteLocalGatewayRouteTableVpcAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteLocalGatewayRouteTableVpcAssociationResult
    {
        /** @var DeleteLocalGatewayRouteTableVpcAssociationResult */
        return $this->executeOperation(
            DeleteLocalGatewayRouteTableVpcAssociationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified local gateway virtual interface.
     */
    public function deleteLocalGatewayVirtualInterface(
        DeleteLocalGatewayVirtualInterfaceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteLocalGatewayVirtualInterfaceResult
    {
        /** @var DeleteLocalGatewayVirtualInterfaceResult */
        return $this->executeOperation(
            DeleteLocalGatewayVirtualInterfaceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Delete the specified local gateway interface group.
     */
    public function deleteLocalGatewayVirtualInterfaceGroup(
        DeleteLocalGatewayVirtualInterfaceGroupRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteLocalGatewayVirtualInterfaceGroupResult
    {
        /** @var DeleteLocalGatewayVirtualInterfaceGroupResult */
        return $this->executeOperation(
            DeleteLocalGatewayVirtualInterfaceGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified managed prefix list. You must first remove all references to the prefix list in your resources.
     */
    public function deleteManagedPrefixList(
        DeleteManagedPrefixListRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteManagedPrefixListResult
    {
        /** @var DeleteManagedPrefixListResult */
        return $this->executeOperation(
            DeleteManagedPrefixListOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified metric category. Associations between the metric category and your instances are removed
     * asynchronously. For more information, see Use metric categories for additional metrics in the Amazon EC2 User Guide.
     */
    public function deleteMetricCategory(
        DeleteMetricCategoryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteMetricCategoryResult
    {
        /** @var DeleteMetricCategoryResult */
        return $this->executeOperation(
            DeleteMetricCategoryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified NAT gateway. Deleting a public NAT gateway disassociates its Elastic IP address, but does not
     * release the address from your account. Deleting a NAT gateway does not delete any NAT gateway routes in your route
     * tables.
     */
    public function deleteNatGateway(
        DeleteNatGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteNatGatewayResult
    {
        /** @var DeleteNatGatewayResult */
        return $this->executeOperation(
            DeleteNatGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified network ACL. You can't delete the ACL if it's associated with any subnets. You can't delete the
     * default network ACL.
     */
    public function deleteNetworkAcl(DeleteNetworkAclRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteNetworkAclOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified ingress or egress entry (rule) from the specified network ACL.
     */
    public function deleteNetworkAclEntry(
        DeleteNetworkAclEntryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteNetworkAclEntryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified Network Access Scope.
     */
    public function deleteNetworkInsightsAccessScope(
        DeleteNetworkInsightsAccessScopeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteNetworkInsightsAccessScopeResult
    {
        /** @var DeleteNetworkInsightsAccessScopeResult */
        return $this->executeOperation(
            DeleteNetworkInsightsAccessScopeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified Network Access Scope analysis.
     */
    public function deleteNetworkInsightsAccessScopeAnalysis(
        DeleteNetworkInsightsAccessScopeAnalysisRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteNetworkInsightsAccessScopeAnalysisResult
    {
        /** @var DeleteNetworkInsightsAccessScopeAnalysisResult */
        return $this->executeOperation(
            DeleteNetworkInsightsAccessScopeAnalysisOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified network insights analysis.
     */
    public function deleteNetworkInsightsAnalysis(
        DeleteNetworkInsightsAnalysisRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteNetworkInsightsAnalysisResult
    {
        /** @var DeleteNetworkInsightsAnalysisResult */
        return $this->executeOperation(
            DeleteNetworkInsightsAnalysisOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified path.
     */
    public function deleteNetworkInsightsPath(
        DeleteNetworkInsightsPathRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteNetworkInsightsPathResult
    {
        /** @var DeleteNetworkInsightsPathResult */
        return $this->executeOperation(
            DeleteNetworkInsightsPathOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified network interface. You must detach the network interface before you can delete it.
     */
    public function deleteNetworkInterface(
        DeleteNetworkInterfaceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteNetworkInterfaceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a permission for a network interface. By default, you cannot delete the permission if the account for which
     * you're removing the permission has attached the network interface to an instance. However, you can force delete the
     * permission, regardless of any attachment.
     */
    public function deleteNetworkInterfacePermission(
        DeleteNetworkInterfacePermissionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteNetworkInterfacePermissionResult
    {
        /** @var DeleteNetworkInterfacePermissionResult */
        return $this->executeOperation(
            DeleteNetworkInterfacePermissionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes one or more flex cost allocation policies.
     */
    public function deleteNetworkingFlexCostAllocationPolicies(
        DeleteNetworkingFlexCostAllocationPoliciesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteNetworkingFlexCostAllocationPoliciesResult
    {
        /** @var DeleteNetworkingFlexCostAllocationPoliciesResult */
        return $this->executeOperation(
            DeleteNetworkingFlexCostAllocationPoliciesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified placement group. You must terminate all instances in the placement group before you can delete
     * the placement group. You cannot delete a placement group that is a parent of a cluster placement group. Delete the
     * cluster placement groups first. For more information, see Placement groups in the Amazon EC2 User Guide.
     */
    public function deletePlacementGroup(
        DeletePlacementGroupRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeletePlacementGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Delete a public IPv4 pool. A public IPv4 pool is an EC2 IP address pool required for the public IPv4 CIDRs that you
     * own and bring to Amazon Web Services to manage with IPAM. IPv6 addresses you bring to Amazon Web Services, however,
     * use IPAM pools only.
     */
    public function deletePublicIpv4Pool(
        DeletePublicIpv4PoolRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeletePublicIpv4PoolResult
    {
        /** @var DeletePublicIpv4PoolResult */
        return $this->executeOperation(
            DeletePublicIpv4PoolOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the queued purchases for the specified Reserved Instances.
     */
    public function deleteQueuedReservedInstances(
        DeleteQueuedReservedInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteQueuedReservedInstancesResult
    {
        /** @var DeleteQueuedReservedInstancesResult */
        return $this->executeOperation(
            DeleteQueuedReservedInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified route from the specified route table.
     */
    public function deleteRoute(DeleteRouteRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified route server. Amazon VPC Route Server simplifies routing for traffic between workloads that are
     * deployed within a VPC and its internet gateways. With this feature, VPC Route Server dynamically updates VPC and
     * internet gateway route tables with your preferred IPv4 or IPv6 routes to achieve routing fault tolerance for those
     * workloads. This enables you to automatically reroute traffic within a VPC, which increases the manageability of VPC
     * routing and interoperability with third-party workloads. Route server supports the follow route table types: VPC
     * route tables not associated with subnets Subnet route tables Internet gateway route tables Route server does not
     * support route tables associated with virtual private gateways. To propagate routes into a transit gateway route
     * table, use Transit Gateway Connect. For more information see Dynamic routing in your VPC with VPC Route Server in the
     * Amazon VPC User Guide.
     */
    public function deleteRouteServer(
        DeleteRouteServerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteRouteServerResult
    {
        /** @var DeleteRouteServerResult */
        return $this->executeOperation(
            DeleteRouteServerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified route server endpoint. A route server endpoint is an Amazon Web Services-managed component
     * inside a subnet that facilitates BGP (Border Gateway Protocol) connections between your route server and your BGP
     * peers.
     */
    public function deleteRouteServerEndpoint(
        DeleteRouteServerEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteRouteServerEndpointResult
    {
        /** @var DeleteRouteServerEndpointResult */
        return $this->executeOperation(
            DeleteRouteServerEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified BGP peer from a route server. A route server peer is a session between a route server endpoint
     * and the device deployed in Amazon Web Services (such as a firewall appliance or other network security function
     * running on an EC2 instance). The device must meet these requirements: Have an elastic network interface in the VPC
     * Support BGP (Border Gateway Protocol) Can initiate BGP sessions
     */
    public function deleteRouteServerPeer(
        DeleteRouteServerPeerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteRouteServerPeerResult
    {
        /** @var DeleteRouteServerPeerResult */
        return $this->executeOperation(
            DeleteRouteServerPeerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified route table. You must disassociate the route table from any subnets before you can delete it.
     * You can't delete the main route table.
     */
    public function deleteRouteTable(DeleteRouteTableRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteRouteTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a secondary network. You must delete all secondary subnets in the secondary network before you can delete the
     * secondary network.
     */
    public function deleteSecondaryNetwork(
        DeleteSecondaryNetworkRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteSecondaryNetworkResult
    {
        /** @var DeleteSecondaryNetworkResult */
        return $this->executeOperation(
            DeleteSecondaryNetworkOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a secondary subnet. A secondary subnet must not contain any secondary interfaces prior to deletion.
     */
    public function deleteSecondarySubnet(
        DeleteSecondarySubnetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteSecondarySubnetResult
    {
        /** @var DeleteSecondarySubnetResult */
        return $this->executeOperation(
            DeleteSecondarySubnetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a security group. If you attempt to delete a security group that is associated with an instance or network
     * interface, is referenced by another security group in the same VPC, or has a VPC association, the operation fails
     * with DependencyViolation.
     */
    public function deleteSecurityGroup(
        ?DeleteSecurityGroupRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DeleteSecurityGroupResult
    {
        /** @var DeleteSecurityGroupResult */
        return $this->executeOperation(
            DeleteSecurityGroupOperation::instance(),
            $input ?? new DeleteSecurityGroupRequest(),
            $overrides
        );
    }

    /**
     * Deletes the specified snapshot. When you make periodic snapshots of a volume, the snapshots are incremental, and only
     * the blocks on the device that have changed since your last snapshot are saved in the new snapshot. When you delete a
     * snapshot, only the data not needed for any other snapshot is removed. So regardless of which prior snapshots have
     * been deleted, all active snapshots will have access to all the information needed to restore the volume. You cannot
     * delete a snapshot of the root device of an EBS volume used by a registered AMI. You must first deregister the AMI
     * before you can delete the snapshot. For more information, see Delete an Amazon EBS snapshot in the Amazon EBS User
     * Guide.
     */
    public function deleteSnapshot(DeleteSnapshotRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteSnapshotOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the data feed for Spot Instances.
     */
    public function deleteSpotDatafeedSubscription(
        ?DeleteSpotDatafeedSubscriptionRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteSpotDatafeedSubscriptionOperation::instance(),
            $input ?? new DeleteSpotDatafeedSubscriptionRequest(),
            $overrides
        );
    }

    /**
     * Deletes the specified subnet. You must terminate all running instances in the subnet before you can delete the
     * subnet.
     */
    public function deleteSubnet(DeleteSubnetRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteSubnetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a subnet CIDR reservation.
     */
    public function deleteSubnetCidrReservation(
        DeleteSubnetCidrReservationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteSubnetCidrReservationResult
    {
        /** @var DeleteSubnetCidrReservationResult */
        return $this->executeOperation(
            DeleteSubnetCidrReservationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified set of tags from the specified set of resources. To list the current tags, use DescribeTags.
     * For more information about tags, see Tag your Amazon EC2 resources in the Amazon Elastic Compute Cloud User Guide.
     */
    public function deleteTags(DeleteTagsRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified Traffic Mirror filter. You cannot delete a Traffic Mirror filter that is in use by a Traffic
     * Mirror session.
     */
    public function deleteTrafficMirrorFilter(
        DeleteTrafficMirrorFilterRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTrafficMirrorFilterResult
    {
        /** @var DeleteTrafficMirrorFilterResult */
        return $this->executeOperation(
            DeleteTrafficMirrorFilterOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified Traffic Mirror rule.
     */
    public function deleteTrafficMirrorFilterRule(
        DeleteTrafficMirrorFilterRuleRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTrafficMirrorFilterRuleResult
    {
        /** @var DeleteTrafficMirrorFilterRuleResult */
        return $this->executeOperation(
            DeleteTrafficMirrorFilterRuleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified Traffic Mirror session.
     */
    public function deleteTrafficMirrorSession(
        DeleteTrafficMirrorSessionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTrafficMirrorSessionResult
    {
        /** @var DeleteTrafficMirrorSessionResult */
        return $this->executeOperation(
            DeleteTrafficMirrorSessionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified Traffic Mirror target. You cannot delete a Traffic Mirror target that is in use by a Traffic
     * Mirror session.
     */
    public function deleteTrafficMirrorTarget(
        DeleteTrafficMirrorTargetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTrafficMirrorTargetResult
    {
        /** @var DeleteTrafficMirrorTargetResult */
        return $this->executeOperation(
            DeleteTrafficMirrorTargetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified transit gateway.
     */
    public function deleteTransitGateway(
        DeleteTransitGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayResult
    {
        /** @var DeleteTransitGatewayResult */
        return $this->executeOperation(
            DeleteTransitGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a Transit Gateway attachment for a Client VPN endpoint. The Transit Gateway owner can delete the attachment
     * to remove the association between the Client VPN endpoint and the Transit Gateway.
     */
    public function deleteTransitGatewayClientVpnAttachment(
        DeleteTransitGatewayClientVpnAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayClientVpnAttachmentResult
    {
        /** @var DeleteTransitGatewayClientVpnAttachmentResult */
        return $this->executeOperation(
            DeleteTransitGatewayClientVpnAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified Connect attachment. You must first delete any Connect peers for the attachment.
     */
    public function deleteTransitGatewayConnect(
        DeleteTransitGatewayConnectRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayConnectResult
    {
        /** @var DeleteTransitGatewayConnectResult */
        return $this->executeOperation(
            DeleteTransitGatewayConnectOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified Connect peer.
     */
    public function deleteTransitGatewayConnectPeer(
        DeleteTransitGatewayConnectPeerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayConnectPeerResult
    {
        /** @var DeleteTransitGatewayConnectPeerResult */
        return $this->executeOperation(
            DeleteTransitGatewayConnectPeerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a transit gateway metering policy.
     */
    public function deleteTransitGatewayMeteringPolicy(
        DeleteTransitGatewayMeteringPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayMeteringPolicyResult
    {
        /** @var DeleteTransitGatewayMeteringPolicyResult */
        return $this->executeOperation(
            DeleteTransitGatewayMeteringPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an entry from a transit gateway metering policy.
     */
    public function deleteTransitGatewayMeteringPolicyEntry(
        DeleteTransitGatewayMeteringPolicyEntryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayMeteringPolicyEntryResult
    {
        /** @var DeleteTransitGatewayMeteringPolicyEntryResult */
        return $this->executeOperation(
            DeleteTransitGatewayMeteringPolicyEntryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified transit gateway multicast domain.
     */
    public function deleteTransitGatewayMulticastDomain(
        DeleteTransitGatewayMulticastDomainRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayMulticastDomainResult
    {
        /** @var DeleteTransitGatewayMulticastDomainResult */
        return $this->executeOperation(
            DeleteTransitGatewayMulticastDomainOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified network function attachment. The attachment must be in the available or pendingAcceptance
     * state.
     */
    public function deleteTransitGatewayNetworkFunctionAttachment(
        DeleteTransitGatewayNetworkFunctionAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayNetworkFunctionAttachmentResult
    {
        /** @var DeleteTransitGatewayNetworkFunctionAttachmentResult */
        return $this->executeOperation(
            DeleteTransitGatewayNetworkFunctionAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a transit gateway peering attachment.
     */
    public function deleteTransitGatewayPeeringAttachment(
        DeleteTransitGatewayPeeringAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayPeeringAttachmentResult
    {
        /** @var DeleteTransitGatewayPeeringAttachmentResult */
        return $this->executeOperation(
            DeleteTransitGatewayPeeringAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified transit gateway policy table.
     */
    public function deleteTransitGatewayPolicyTable(
        DeleteTransitGatewayPolicyTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayPolicyTableResult
    {
        /** @var DeleteTransitGatewayPolicyTableResult */
        return $this->executeOperation(
            DeleteTransitGatewayPolicyTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified transit gateway policy table entry.
     */
    public function deleteTransitGatewayPolicyTableEntry(
        DeleteTransitGatewayPolicyTableEntryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayPolicyTableEntryResult
    {
        /** @var DeleteTransitGatewayPolicyTableEntryResult */
        return $this->executeOperation(
            DeleteTransitGatewayPolicyTableEntryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a reference (route) to a prefix list in a specified transit gateway route table.
     */
    public function deleteTransitGatewayPrefixListReference(
        DeleteTransitGatewayPrefixListReferenceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayPrefixListReferenceResult
    {
        /** @var DeleteTransitGatewayPrefixListReferenceResult */
        return $this->executeOperation(
            DeleteTransitGatewayPrefixListReferenceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified route from the specified transit gateway route table.
     */
    public function deleteTransitGatewayRoute(
        DeleteTransitGatewayRouteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayRouteResult
    {
        /** @var DeleteTransitGatewayRouteResult */
        return $this->executeOperation(
            DeleteTransitGatewayRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified transit gateway route table. Before you can delete a transit gateway route table, you must
     * disassociate all attachments from it by using DisassociateTransitGatewayRouteTable and wait for the disassociations
     * to complete. You can't delete a transit gateway route table that is the default association route table or default
     * propagation route table for the transit gateway. To change the default route tables, use ModifyTransitGateway.
     */
    public function deleteTransitGatewayRouteTable(
        DeleteTransitGatewayRouteTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayRouteTableResult
    {
        /** @var DeleteTransitGatewayRouteTableResult */
        return $this->executeOperation(
            DeleteTransitGatewayRouteTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Advertises to the transit gateway that a transit gateway route table is deleted.
     */
    public function deleteTransitGatewayRouteTableAnnouncement(
        DeleteTransitGatewayRouteTableAnnouncementRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayRouteTableAnnouncementResult
    {
        /** @var DeleteTransitGatewayRouteTableAnnouncementResult */
        return $this->executeOperation(
            DeleteTransitGatewayRouteTableAnnouncementOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified VPC attachment.
     */
    public function deleteTransitGatewayVpcAttachment(
        DeleteTransitGatewayVpcAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTransitGatewayVpcAttachmentResult
    {
        /** @var DeleteTransitGatewayVpcAttachmentResult */
        return $this->executeOperation(
            DeleteTransitGatewayVpcAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Delete an Amazon Web Services Verified Access endpoint.
     */
    public function deleteVerifiedAccessEndpoint(
        DeleteVerifiedAccessEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteVerifiedAccessEndpointResult
    {
        /** @var DeleteVerifiedAccessEndpointResult */
        return $this->executeOperation(
            DeleteVerifiedAccessEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Delete an Amazon Web Services Verified Access group.
     */
    public function deleteVerifiedAccessGroup(
        DeleteVerifiedAccessGroupRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteVerifiedAccessGroupResult
    {
        /** @var DeleteVerifiedAccessGroupResult */
        return $this->executeOperation(
            DeleteVerifiedAccessGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Delete an Amazon Web Services Verified Access instance.
     */
    public function deleteVerifiedAccessInstance(
        DeleteVerifiedAccessInstanceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteVerifiedAccessInstanceResult
    {
        /** @var DeleteVerifiedAccessInstanceResult */
        return $this->executeOperation(
            DeleteVerifiedAccessInstanceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Delete an Amazon Web Services Verified Access trust provider.
     */
    public function deleteVerifiedAccessTrustProvider(
        DeleteVerifiedAccessTrustProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteVerifiedAccessTrustProviderResult
    {
        /** @var DeleteVerifiedAccessTrustProviderResult */
        return $this->executeOperation(
            DeleteVerifiedAccessTrustProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified EBS volume. The volume must be in the available state (not attached to an instance). The volume
     * can remain in the deleting state for several minutes. For more information, see Delete an Amazon EBS volume in the
     * Amazon EBS User Guide.
     */
    public function deleteVolume(DeleteVolumeRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteVolumeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified VPC. You must detach or delete all gateways and resources that are associated with the VPC
     * before you can delete it. For example, you must terminate all instances running in the VPC, delete all security
     * groups associated with the VPC (except the default one), delete all route tables associated with the VPC (except the
     * default one), and so on. When you delete the VPC, it deletes the default security group, network ACL, and route table
     * for the VPC. If you created a flow log for the VPC that you are deleting, note that flow logs for deleted VPCs are
     * eventually automatically removed.
     */
    public function deleteVpc(DeleteVpcRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteVpcOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Delete a VPC Block Public Access (BPA) exclusion. A VPC BPA exclusion is a mode that can be applied to a single VPC
     * or subnet that exempts it from the account’s BPA mode and will allow bidirectional or egress-only access. You can
     * create BPA exclusions for VPCs and subnets even when BPA is not enabled on the account to ensure that there is no
     * traffic disruption to the exclusions when VPC BPA is turned on. To learn more about VPC BPA, see Block public access
     * to VPCs and subnets in the Amazon VPC User Guide.
     */
    public function deleteVpcBlockPublicAccessExclusion(
        DeleteVpcBlockPublicAccessExclusionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteVpcBlockPublicAccessExclusionResult
    {
        /** @var DeleteVpcBlockPublicAccessExclusionResult */
        return $this->executeOperation(
            DeleteVpcBlockPublicAccessExclusionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a VPC Encryption Control configuration. This removes the encryption policy enforcement from the specified
     * VPC. For more information, see Enforce VPC encryption in transit in the Amazon VPC User Guide.
     */
    public function deleteVpcEncryptionControl(
        DeleteVpcEncryptionControlRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteVpcEncryptionControlResult
    {
        /** @var DeleteVpcEncryptionControlResult */
        return $this->executeOperation(
            DeleteVpcEncryptionControlOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified VPC endpoint connection notifications.
     */
    public function deleteVpcEndpointConnectionNotifications(
        DeleteVpcEndpointConnectionNotificationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteVpcEndpointConnectionNotificationsResult
    {
        /** @var DeleteVpcEndpointConnectionNotificationsResult */
        return $this->executeOperation(
            DeleteVpcEndpointConnectionNotificationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified VPC endpoint service configurations. Before you can delete an endpoint service configuration,
     * you must reject any Available or PendingAcceptance interface endpoint connections that are attached to the service.
     */
    public function deleteVpcEndpointServiceConfigurations(
        DeleteVpcEndpointServiceConfigurationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteVpcEndpointServiceConfigurationsResult
    {
        /** @var DeleteVpcEndpointServiceConfigurationsResult */
        return $this->executeOperation(
            DeleteVpcEndpointServiceConfigurationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified VPC endpoints. When you delete a gateway endpoint, we delete the endpoint routes in the route
     * tables for the endpoint. When you delete a Gateway Load Balancer endpoint, we delete its endpoint network interfaces.
     * You can only delete Gateway Load Balancer endpoints when the routes that are associated with the endpoint are
     * deleted. When you delete an interface endpoint, we delete its endpoint network interfaces.
     */
    public function deleteVpcEndpoints(
        DeleteVpcEndpointsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteVpcEndpointsResult
    {
        /** @var DeleteVpcEndpointsResult */
        return $this->executeOperation(
            DeleteVpcEndpointsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a VPC peering connection. Either the owner of the requester VPC or the owner of the accepter VPC can delete
     * the VPC peering connection if it's in the active state. The owner of the requester VPC can delete a VPC peering
     * connection in the pending-acceptance state. You cannot delete a VPC peering connection that's in the failed or
     * rejected state.
     */
    public function deleteVpcPeeringConnection(
        DeleteVpcPeeringConnectionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteVpcPeeringConnectionResult
    {
        /** @var DeleteVpcPeeringConnectionResult */
        return $this->executeOperation(
            DeleteVpcPeeringConnectionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified VPN concentrator.
     */
    public function deleteVpnConcentrator(
        DeleteVpnConcentratorRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteVpnConcentratorResult
    {
        /** @var DeleteVpnConcentratorResult */
        return $this->executeOperation(
            DeleteVpnConcentratorOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified VPN connection. If you're deleting the VPC and its associated components, we recommend that you
     * detach the virtual private gateway from the VPC and delete the VPC before deleting the VPN connection. If you believe
     * that the tunnel credentials for your VPN connection have been compromised, you can delete the VPN connection and
     * create a new one that has new keys, without needing to delete the VPC or virtual private gateway. If you create a new
     * VPN connection, you must reconfigure the customer gateway device using the new configuration information returned
     * with the new VPN connection ID. For certificate-based authentication, delete all Certificate Manager (ACM) private
     * certificates used for the Amazon Web Services-side tunnel endpoints for the VPN connection before deleting the VPN
     * connection.
     */
    public function deleteVpnConnection(
        DeleteVpnConnectionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteVpnConnectionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified static route associated with a VPN connection between an existing virtual private gateway and a
     * VPN customer gateway. The static route allows traffic to be routed from the virtual private gateway to the VPN
     * customer gateway.
     */
    public function deleteVpnConnectionRoute(
        DeleteVpnConnectionRouteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteVpnConnectionRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified virtual private gateway. You must first detach the virtual private gateway from the VPC. Note
     * that you don't need to delete the virtual private gateway if you plan to delete and recreate the VPN connection
     * between your VPC and your network.
     */
    public function deleteVpnGateway(DeleteVpnGatewayRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteVpnGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Releases the specified address range that you provisioned for use with your Amazon Web Services resources through
     * bring your own IP addresses (BYOIP) and deletes the corresponding address pool. Before you can release an address
     * range, you must stop advertising it and you must not have any IP addresses allocated from its address range.
     */
    public function deprovisionByoipCidr(
        DeprovisionByoipCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeprovisionByoipCidrResult
    {
        /** @var DeprovisionByoipCidrResult */
        return $this->executeOperation(
            DeprovisionByoipCidrOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deprovisions your Autonomous System Number (ASN) from your Amazon Web Services account. This action can only be
     * called after any BYOIP CIDR associations are removed from your Amazon Web Services account with
     * DisassociateIpamByoasn. For more information, see Tutorial: Bring your ASN to IPAM in the Amazon VPC IPAM guide.
     */
    public function deprovisionIpamByoasn(
        DeprovisionIpamByoasnRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeprovisionIpamByoasnResult
    {
        /** @var DeprovisionIpamByoasnResult */
        return $this->executeOperation(
            DeprovisionIpamByoasnOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deprovision a CIDR provisioned from an IPAM pool. If you deprovision a CIDR from a pool that has a source pool, the
     * CIDR is recycled back into the source pool. For more information, see Deprovision pool CIDRs in the Amazon VPC IPAM
     * User Guide.
     */
    public function deprovisionIpamPoolCidr(
        DeprovisionIpamPoolCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeprovisionIpamPoolCidrResult
    {
        /** @var DeprovisionIpamPoolCidrResult */
        return $this->executeOperation(
            DeprovisionIpamPoolCidrOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deprovision a CIDR from a public IPv4 pool.
     */
    public function deprovisionPublicIpv4PoolCidr(
        DeprovisionPublicIpv4PoolCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeprovisionPublicIpv4PoolCidrResult
    {
        /** @var DeprovisionPublicIpv4PoolCidrResult */
        return $this->executeOperation(
            DeprovisionPublicIpv4PoolCidrOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deregisters the specified AMI. A deregistered AMI can't be used to launch new instances. If a deregistered EBS-backed
     * AMI matches a Recycle Bin retention rule, it moves to the Recycle Bin for the specified retention period. It can be
     * restored before its retention period expires, after which it is permanently deleted. If the deregistered AMI doesn't
     * match a retention rule, it is permanently deleted immediately. For more information, see Recover deleted Amazon EBS
     * snapshots and EBS-backed AMIs with Recycle Bin in the Amazon EBS User Guide. When deregistering an EBS-backed AMI,
     * you can optionally delete its associated snapshots at the same time. However, if a snapshot is associated with
     * multiple AMIs, it won't be deleted even if specified for deletion, although the AMI will still be deregistered.
     * Deregistering an AMI does not delete the following: Instances already launched from the AMI. You'll continue to incur
     * usage costs for the instances until you terminate them. For EBS-backed AMIs: Snapshots that are associated with
     * multiple AMIs. You'll continue to incur snapshot storage costs. For instance store-backed AMIs: The files uploaded to
     * Amazon S3 during AMI creation. You'll continue to incur S3 storage costs. For more information, see Deregister an
     * Amazon EC2 AMI in the Amazon EC2 User Guide.
     */
    public function deregisterImage(
        DeregisterImageRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeregisterImageResult
    {
        /** @var DeregisterImageResult */
        return $this->executeOperation(
            DeregisterImageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deregisters tag keys to prevent tags that have the specified tag keys from being included in scheduled event
     * notifications for resources in the Region.
     */
    public function deregisterInstanceEventNotificationAttributes(
        DeregisterInstanceEventNotificationAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeregisterInstanceEventNotificationAttributesResult
    {
        /** @var DeregisterInstanceEventNotificationAttributesResult */
        return $this->executeOperation(
            DeregisterInstanceEventNotificationAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deregisters the specified members (network interfaces) from the transit gateway multicast group.
     */
    public function deregisterTransitGatewayMulticastGroupMembers(
        ?DeregisterTransitGatewayMulticastGroupMembersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DeregisterTransitGatewayMulticastGroupMembersResult
    {
        /** @var DeregisterTransitGatewayMulticastGroupMembersResult */
        return $this->executeOperation(
            DeregisterTransitGatewayMulticastGroupMembersOperation::instance(),
            $input ?? new DeregisterTransitGatewayMulticastGroupMembersRequest(),
            $overrides
        );
    }

    /**
     * Deregisters the specified sources (network interfaces) from the transit gateway multicast group.
     */
    public function deregisterTransitGatewayMulticastGroupSources(
        ?DeregisterTransitGatewayMulticastGroupSourcesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DeregisterTransitGatewayMulticastGroupSourcesResult
    {
        /** @var DeregisterTransitGatewayMulticastGroupSourcesResult */
        return $this->executeOperation(
            DeregisterTransitGatewayMulticastGroupSourcesOperation::instance(),
            $input ?? new DeregisterTransitGatewayMulticastGroupSourcesRequest(),
            $overrides
        );
    }

    /**
     * Describes attributes of your Amazon Web Services account. The following are the supported account attributes:
     * default-vpc: The ID of the default VPC for your account, or none. max-instances: This attribute is no longer
     * supported. The returned value does not reflect your actual vCPU limit for running On-Demand Instances. For more
     * information, see On-Demand Instance Limits in the Amazon Elastic Compute Cloud User Guide. max-elastic-ips: The
     * maximum number of Elastic IP addresses that you can allocate. supported-platforms: This attribute is deprecated.
     * vpc-max-elastic-ips: The maximum number of Elastic IP addresses that you can allocate.
     * vpc-max-security-groups-per-interface: The maximum number of security groups that you can assign to a network
     * interface. The order of the elements in the response, including those within nested structures, might vary.
     * Applications should not assume the elements appear in a particular order.
     */
    public function describeAccountAttributes(
        ?DescribeAccountAttributesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeAccountAttributesResult
    {
        /** @var DescribeAccountAttributesResult */
        return $this->executeOperation(
            DescribeAccountAttributesOperation::instance(),
            $input ?? new DescribeAccountAttributesRequest(),
            $overrides
        );
    }

    /**
     * Describes the account-level VPC Encryption Control configuration for your account. VPC Encryption Control enables you
     * to enforce encryption for all data in transit within and between VPCs to meet compliance requirements. For more
     * information, see Enforce VPC encryption in transit in the Amazon VPC User Guide.
     */
    public function describeAccountVpcEncryptionControl(
        ?DescribeAccountVpcEncryptionControlRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeAccountVpcEncryptionControlResult
    {
        /** @var DescribeAccountVpcEncryptionControlResult */
        return $this->executeOperation(
            DescribeAccountVpcEncryptionControlOperation::instance(),
            $input ?? new DescribeAccountVpcEncryptionControlRequest(),
            $overrides
        );
    }

    /**
     * Describes an Elastic IP address transfer. For more information, see Transfer Elastic IP addresses in the Amazon VPC
     * User Guide. When you transfer an Elastic IP address, there is a two-step handshake between the source and transfer
     * Amazon Web Services accounts. When the source account starts the transfer, the transfer account has seven days to
     * accept the Elastic IP address transfer. During those seven days, the source account can view the pending transfer by
     * using this action. After seven days, the transfer expires and ownership of the Elastic IP address returns to the
     * source account. Accepted transfers are visible to the source account for 14 days after the transfers have been
     * accepted.
     */
    public function describeAddressTransfers(
        ?DescribeAddressTransfersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeAddressTransfersResult
    {
        /** @var DescribeAddressTransfersResult */
        return $this->executeOperation(
            DescribeAddressTransfersOperation::instance(),
            $input ?? new DescribeAddressTransfersRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeAddressTransfers()}.
     *
     * @return Paginator<DescribeAddressTransfersResult>
     */
    public function describeAddressTransfersPaginated(?DescribeAddressTransfersRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeAddressTransfersOperation::instance(),
            $input ?? new DescribeAddressTransfersRequest(),
            DescribeAddressTransfersResult::class
        );
    }

    /**
     * Describes the specified Elastic IP addresses or all of your Elastic IP addresses.
     */
    public function describeAddresses(
        ?DescribeAddressesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeAddressesResult
    {
        /** @var DescribeAddressesResult */
        return $this->executeOperation(
            DescribeAddressesOperation::instance(),
            $input ?? new DescribeAddressesRequest(),
            $overrides
        );
    }

    /**
     * Describes the attributes of the specified Elastic IP addresses. For requirements, see Using reverse DNS for email
     * applications.
     */
    public function describeAddressesAttribute(
        ?DescribeAddressesAttributeRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeAddressesAttributeResult
    {
        /** @var DescribeAddressesAttributeResult */
        return $this->executeOperation(
            DescribeAddressesAttributeOperation::instance(),
            $input ?? new DescribeAddressesAttributeRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeAddressesAttribute()}.
     *
     * @return Paginator<DescribeAddressesAttributeResult>
     */
    public function describeAddressesAttributePaginated(?DescribeAddressesAttributeRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeAddressesAttributeOperation::instance(),
            $input ?? new DescribeAddressesAttributeRequest(),
            DescribeAddressesAttributeResult::class
        );
    }

    /**
     * Describes the longer ID format settings for all resource types in a specific Region. This request is useful for
     * performing a quick audit to determine whether a specific Region is fully opted in for longer IDs (17-character IDs).
     * This request only returns information about resource types that support longer IDs. The following resource types
     * support longer IDs: bundle | conversion-task | customer-gateway | dhcp-options | elastic-ip-allocation |
     * elastic-ip-association | export-task | flow-log | image | import-task | instance | internet-gateway | network-acl |
     * network-acl-association | network-interface | network-interface-attachment | prefix-list | reservation | route-table
     * | route-table-association | security-group | snapshot | subnet | subnet-cidr-block-association | volume | vpc |
     * vpc-cidr-block-association | vpc-endpoint | vpc-peering-connection | vpn-connection | vpn-gateway.
     */
    public function describeAggregateIdFormat(
        ?DescribeAggregateIdFormatRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeAggregateIdFormatResult
    {
        /** @var DescribeAggregateIdFormatResult */
        return $this->executeOperation(
            DescribeAggregateIdFormatOperation::instance(),
            $input ?? new DescribeAggregateIdFormatRequest(),
            $overrides
        );
    }

    /**
     * Describes the aggregated application health status for the specified instances. The following rules apply: The
     * instance-level status is derived from all application status checks with the aggregation setting set to included. Use
     * DescribeApplicationStatusChecks to view the configuration of individual checks. Use
     * EnableApplicationStatusCheckSuppression to temporarily suppress health check results from affecting the
     * instance-level status.
     */
    public function describeApplicationStatus(
        ?DescribeApplicationStatusRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeApplicationStatusResult
    {
        /** @var DescribeApplicationStatusResult */
        return $this->executeOperation(
            DescribeApplicationStatusOperation::instance(),
            $input ?? new DescribeApplicationStatusRequest(),
            $overrides
        );
    }

    /**
     * Describes the associations for one or more application status checks. For more information, see Application status
     * checks. To avoid timeouts and retrieve complete results, use the pagination parameters. The order of the elements in
     * the response, including those within nested structures, might vary.
     */
    public function describeApplicationStatusCheckAssociations(
        ?DescribeApplicationStatusCheckAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeApplicationStatusCheckAssociationsResult
    {
        /** @var DescribeApplicationStatusCheckAssociationsResult */
        return $this->executeOperation(
            DescribeApplicationStatusCheckAssociationsOperation::instance(),
            $input ?? new DescribeApplicationStatusCheckAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Describes application status checks, including configuration details such as protocol, port, path, thresholds, and
     * associations. Results are paginated. Use the NextToken parameter to retrieve additional results. The following rules
     * apply: If you do not specify any application status check IDs, all checks in your account are returned. Use
     * DescribeApplicationStatus to see the actual health status of instances.
     */
    public function describeApplicationStatusChecks(
        ?DescribeApplicationStatusChecksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeApplicationStatusChecksResult
    {
        /** @var DescribeApplicationStatusChecksResult */
        return $this->executeOperation(
            DescribeApplicationStatusChecksOperation::instance(),
            $input ?? new DescribeApplicationStatusChecksRequest(),
            $overrides
        );
    }

    /**
     * Describes the Availability Zones, Local Zones, and Wavelength Zones that are available to you. For more information
     * about Availability Zones, Local Zones, and Wavelength Zones, see Regions and zones in the Amazon EC2 User Guide. The
     * order of the elements in the response, including those within nested structures, might vary. Applications should not
     * assume the elements appear in a particular order.
     */
    public function describeAvailabilityZones(
        ?DescribeAvailabilityZonesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeAvailabilityZonesResult
    {
        /** @var DescribeAvailabilityZonesResult */
        return $this->executeOperation(
            DescribeAvailabilityZonesOperation::instance(),
            $input ?? new DescribeAvailabilityZonesRequest(),
            $overrides
        );
    }

    /**
     * Describes the current Infrastructure Performance metric subscriptions.
     */
    public function describeAwsNetworkPerformanceMetricSubscriptions(
        ?DescribeAwsNetworkPerformanceMetricSubscriptionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeAwsNetworkPerformanceMetricSubscriptionsResult
    {
        /** @var DescribeAwsNetworkPerformanceMetricSubscriptionsResult */
        return $this->executeOperation(
            DescribeAwsNetworkPerformanceMetricSubscriptionsOperation::instance(),
            $input ?? new DescribeAwsNetworkPerformanceMetricSubscriptionsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeAwsNetworkPerformanceMetricSubscriptions()}.
     *
     * @return Paginator<DescribeAwsNetworkPerformanceMetricSubscriptionsResult>
     */
    public function describeAwsNetworkPerformanceMetricSubscriptionsPaginated(
        ?DescribeAwsNetworkPerformanceMetricSubscriptionsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeAwsNetworkPerformanceMetricSubscriptionsOperation::instance(),
            $input ?? new DescribeAwsNetworkPerformanceMetricSubscriptionsRequest(),
            DescribeAwsNetworkPerformanceMetricSubscriptionsResult::class
        );
    }

    /**
     * Describes the specified bundle tasks or all of your bundle tasks. Completed bundle tasks are listed for only a
     * limited time. If your bundle task is no longer in the list, you can still register an AMI from it. Just use
     * RegisterImage with the Amazon S3 bucket name and image manifest name you provided to the bundle task. The order of
     * the elements in the response, including those within nested structures, might vary. Applications should not assume
     * the elements appear in a particular order.
     */
    public function describeBundleTasks(
        ?DescribeBundleTasksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeBundleTasksResult
    {
        /** @var DescribeBundleTasksResult */
        return $this->executeOperation(
            DescribeBundleTasksOperation::instance(),
            $input ?? new DescribeBundleTasksRequest(),
            $overrides
        );
    }

    /**
     * Wait until {@see self::describeBundleTasks()} reports the bundle task as complete.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeBundleTasks()
     */
    public function waitUntilBundleTaskComplete(
        DescribeBundleTasksRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeBundleTasksOperation::instance(),
            'BundleTaskComplete',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes the IP address ranges that were provisioned for use with Amazon Web Services resources through through
     * bring your own IP addresses (BYOIP).
     */
    public function describeByoipCidrs(
        DescribeByoipCidrsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeByoipCidrsResult
    {
        /** @var DescribeByoipCidrsResult */
        return $this->executeOperation(
            DescribeByoipCidrsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeByoipCidrs()}.
     *
     * @return Paginator<DescribeByoipCidrsResult>
     */
    public function describeByoipCidrsPaginated(DescribeByoipCidrsRequest $input): Paginator
    {
        return $this->createPaginator(
            DescribeByoipCidrsOperation::instance(),
            $input,
            DescribeByoipCidrsResult::class
        );
    }

    /**
     * Describes the events for the specified Capacity Block extension during the specified time.
     */
    public function describeCapacityBlockExtensionHistory(
        ?DescribeCapacityBlockExtensionHistoryRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityBlockExtensionHistoryResult
    {
        /** @var DescribeCapacityBlockExtensionHistoryResult */
        return $this->executeOperation(
            DescribeCapacityBlockExtensionHistoryOperation::instance(),
            $input ?? new DescribeCapacityBlockExtensionHistoryRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCapacityBlockExtensionHistory()}.
     *
     * @return Paginator<DescribeCapacityBlockExtensionHistoryResult>
     */
    public function describeCapacityBlockExtensionHistoryPaginated(
        ?DescribeCapacityBlockExtensionHistoryRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeCapacityBlockExtensionHistoryOperation::instance(),
            $input ?? new DescribeCapacityBlockExtensionHistoryRequest(),
            DescribeCapacityBlockExtensionHistoryResult::class
        );
    }

    /**
     * Describes Capacity Block extension offerings available for purchase in the Amazon Web Services Region that you're
     * currently using.
     */
    public function describeCapacityBlockExtensionOfferings(
        DescribeCapacityBlockExtensionOfferingsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityBlockExtensionOfferingsResult
    {
        /** @var DescribeCapacityBlockExtensionOfferingsResult */
        return $this->executeOperation(
            DescribeCapacityBlockExtensionOfferingsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCapacityBlockExtensionOfferings()}.
     *
     * @return Paginator<DescribeCapacityBlockExtensionOfferingsResult>
     */
    public function describeCapacityBlockExtensionOfferingsPaginated(
        DescribeCapacityBlockExtensionOfferingsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            DescribeCapacityBlockExtensionOfferingsOperation::instance(),
            $input,
            DescribeCapacityBlockExtensionOfferingsResult::class
        );
    }

    /**
     * Describes Capacity Block offerings available for purchase in the Amazon Web Services Region that you're currently
     * using. With Capacity Blocks, you can purchase a specific GPU instance type or EC2 UltraServer for a period of time.
     * To search for an available Capacity Block offering, you specify a reservation duration and instance count.
     */
    public function describeCapacityBlockOfferings(
        DescribeCapacityBlockOfferingsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityBlockOfferingsResult
    {
        /** @var DescribeCapacityBlockOfferingsResult */
        return $this->executeOperation(
            DescribeCapacityBlockOfferingsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCapacityBlockOfferings()}.
     *
     * @return Paginator<DescribeCapacityBlockOfferingsResult>
     */
    public function describeCapacityBlockOfferingsPaginated(DescribeCapacityBlockOfferingsRequest $input): Paginator
    {
        return $this->createPaginator(
            DescribeCapacityBlockOfferingsOperation::instance(),
            $input,
            DescribeCapacityBlockOfferingsResult::class
        );
    }

    /**
     * Describes the availability of capacity for the specified Capacity blocks, or all of your Capacity Blocks.
     */
    public function describeCapacityBlockStatus(
        ?DescribeCapacityBlockStatusRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityBlockStatusResult
    {
        /** @var DescribeCapacityBlockStatusResult */
        return $this->executeOperation(
            DescribeCapacityBlockStatusOperation::instance(),
            $input ?? new DescribeCapacityBlockStatusRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCapacityBlockStatus()}.
     *
     * @return Paginator<DescribeCapacityBlockStatusResult>
     */
    public function describeCapacityBlockStatusPaginated(?DescribeCapacityBlockStatusRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeCapacityBlockStatusOperation::instance(),
            $input ?? new DescribeCapacityBlockStatusRequest(),
            DescribeCapacityBlockStatusResult::class
        );
    }

    /**
     * Describes details about Capacity Blocks in the Amazon Web Services Region that you're currently using.
     */
    public function describeCapacityBlocks(
        ?DescribeCapacityBlocksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityBlocksResult
    {
        /** @var DescribeCapacityBlocksResult */
        return $this->executeOperation(
            DescribeCapacityBlocksOperation::instance(),
            $input ?? new DescribeCapacityBlocksRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCapacityBlocks()}.
     *
     * @return Paginator<DescribeCapacityBlocksResult>
     */
    public function describeCapacityBlocksPaginated(?DescribeCapacityBlocksRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeCapacityBlocksOperation::instance(),
            $input ?? new DescribeCapacityBlocksRequest(),
            DescribeCapacityBlocksResult::class
        );
    }

    /**
     * Describes one or more Capacity Manager data export configurations. Returns information about export settings,
     * delivery status, and recent export activity.
     */
    public function describeCapacityManagerDataExports(
        ?DescribeCapacityManagerDataExportsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityManagerDataExportsResult
    {
        /** @var DescribeCapacityManagerDataExportsResult */
        return $this->executeOperation(
            DescribeCapacityManagerDataExportsOperation::instance(),
            $input ?? new DescribeCapacityManagerDataExportsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCapacityManagerDataExports()}.
     *
     * @return Paginator<DescribeCapacityManagerDataExportsResult>
     */
    public function describeCapacityManagerDataExportsPaginated(
        ?DescribeCapacityManagerDataExportsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeCapacityManagerDataExportsOperation::instance(),
            $input ?? new DescribeCapacityManagerDataExportsRequest(),
            DescribeCapacityManagerDataExportsResult::class
        );
    }

    /**
     * Describes a request to assign the billing of the unused capacity of a Capacity Reservation. For more information, see
     * Billing assignment for shared Amazon EC2 Capacity Reservations.
     */
    public function describeCapacityReservationBillingRequests(
        DescribeCapacityReservationBillingRequestsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityReservationBillingRequestsResult
    {
        /** @var DescribeCapacityReservationBillingRequestsResult */
        return $this->executeOperation(
            DescribeCapacityReservationBillingRequestsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCapacityReservationBillingRequests()}.
     *
     * @return Paginator<DescribeCapacityReservationBillingRequestsResult>
     */
    public function describeCapacityReservationBillingRequestsPaginated(
        DescribeCapacityReservationBillingRequestsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            DescribeCapacityReservationBillingRequestsOperation::instance(),
            $input,
            DescribeCapacityReservationBillingRequestsResult::class
        );
    }

    /**
     * Describes one or more Capacity Reservation cancellation quotes. The results describe only the quotes that you have
     * previously generated by using the CreateCapacityReservationCancellationQuote action.
     */
    public function describeCapacityReservationCancellationQuotes(
        ?DescribeCapacityReservationCancellationQuotesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityReservationCancellationQuotesResult
    {
        /** @var DescribeCapacityReservationCancellationQuotesResult */
        return $this->executeOperation(
            DescribeCapacityReservationCancellationQuotesOperation::instance(),
            $input ?? new DescribeCapacityReservationCancellationQuotesRequest(),
            $overrides
        );
    }

    /**
     * Describes one or more Capacity Reservation date change quotes that you generated by using the
     * CreateCapacityReservationDateChangeQuote operation.
     */
    public function describeCapacityReservationDateChangeQuotes(
        ?DescribeCapacityReservationDateChangeQuotesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityReservationDateChangeQuotesResult
    {
        /** @var DescribeCapacityReservationDateChangeQuotesResult */
        return $this->executeOperation(
            DescribeCapacityReservationDateChangeQuotesOperation::instance(),
            $input ?? new DescribeCapacityReservationDateChangeQuotesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCapacityReservationDateChangeQuotes()}.
     *
     * @return Paginator<DescribeCapacityReservationDateChangeQuotesResult>
     */
    public function describeCapacityReservationDateChangeQuotesPaginated(
        ?DescribeCapacityReservationDateChangeQuotesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeCapacityReservationDateChangeQuotesOperation::instance(),
            $input ?? new DescribeCapacityReservationDateChangeQuotesRequest(),
            DescribeCapacityReservationDateChangeQuotesResult::class
        );
    }

    /**
     * Describes one or more Capacity Reservation Fleets.
     */
    public function describeCapacityReservationFleets(
        ?DescribeCapacityReservationFleetsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityReservationFleetsResult
    {
        /** @var DescribeCapacityReservationFleetsResult */
        return $this->executeOperation(
            DescribeCapacityReservationFleetsOperation::instance(),
            $input ?? new DescribeCapacityReservationFleetsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCapacityReservationFleets()}.
     *
     * @return Paginator<DescribeCapacityReservationFleetsResult>
     */
    public function describeCapacityReservationFleetsPaginated(
        ?DescribeCapacityReservationFleetsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeCapacityReservationFleetsOperation::instance(),
            $input ?? new DescribeCapacityReservationFleetsRequest(),
            DescribeCapacityReservationFleetsResult::class
        );
    }

    /**
     * Describes a tree-based hierarchy that represents the physical host placement of your pending or active Capacity
     * Reservations within an Availability Zone or Local Zone. You can use this information to determine the relative
     * proximity of your capacity within the Amazon Web Services network before it is launched and use this information to
     * allocate capacity together to support your tightly coupled workloads. Capacity Reservation topology is supported for
     * specific instance types only. For more information, see Prerequisites for Amazon EC2 instance topology in the Amazon
     * EC2 User Guide. The Amazon EC2 API follows an eventual consistency model due to the distributed nature of the system
     * supporting it. As a result, when you call the DescribeCapacityReservationTopology API command immediately after
     * launching instances, the response might return a null value for capacityBlockId because the data might not have fully
     * propagated across all subsystems. For more information, see Eventual consistency in the Amazon EC2 API in the Amazon
     * EC2 Developer Guide. For more information, see Amazon EC2 topology in the Amazon EC2 User Guide.
     */
    public function describeCapacityReservationTopology(
        ?DescribeCapacityReservationTopologyRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityReservationTopologyResult
    {
        /** @var DescribeCapacityReservationTopologyResult */
        return $this->executeOperation(
            DescribeCapacityReservationTopologyOperation::instance(),
            $input ?? new DescribeCapacityReservationTopologyRequest(),
            $overrides
        );
    }

    /**
     * Describes one or more of your Capacity Reservations. The results describe only the Capacity Reservations in the
     * Amazon Web Services Region that you're currently using.
     */
    public function describeCapacityReservations(
        ?DescribeCapacityReservationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCapacityReservationsResult
    {
        /** @var DescribeCapacityReservationsResult */
        return $this->executeOperation(
            DescribeCapacityReservationsOperation::instance(),
            $input ?? new DescribeCapacityReservationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCapacityReservations()}.
     *
     * @return Paginator<DescribeCapacityReservationsResult>
     */
    public function describeCapacityReservationsPaginated(?DescribeCapacityReservationsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeCapacityReservationsOperation::instance(),
            $input ?? new DescribeCapacityReservationsRequest(),
            DescribeCapacityReservationsResult::class
        );
    }

    /**
     * Describes one or more of your carrier gateways.
     */
    public function describeCarrierGateways(
        ?DescribeCarrierGatewaysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCarrierGatewaysResult
    {
        /** @var DescribeCarrierGatewaysResult */
        return $this->executeOperation(
            DescribeCarrierGatewaysOperation::instance(),
            $input ?? new DescribeCarrierGatewaysRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCarrierGateways()}.
     *
     * @return Paginator<DescribeCarrierGatewaysResult>
     */
    public function describeCarrierGatewaysPaginated(?DescribeCarrierGatewaysRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeCarrierGatewaysOperation::instance(),
            $input ?? new DescribeCarrierGatewaysRequest(),
            DescribeCarrierGatewaysResult::class
        );
    }

    /**
     * This action is deprecated. Describes your linked EC2-Classic instances. This request only returns information about
     * EC2-Classic instances linked to a VPC through ClassicLink. You cannot use this request to return information about
     * other instances.
     */
    public function describeClassicLinkInstances(
        ?DescribeClassicLinkInstancesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeClassicLinkInstancesResult
    {
        /** @var DescribeClassicLinkInstancesResult */
        return $this->executeOperation(
            DescribeClassicLinkInstancesOperation::instance(),
            $input ?? new DescribeClassicLinkInstancesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeClassicLinkInstances()}.
     *
     * @return Paginator<DescribeClassicLinkInstancesResult>
     */
    public function describeClassicLinkInstancesPaginated(?DescribeClassicLinkInstancesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeClassicLinkInstancesOperation::instance(),
            $input ?? new DescribeClassicLinkInstancesRequest(),
            DescribeClassicLinkInstancesResult::class
        );
    }

    /**
     * Describes the authorization rules for a specified Client VPN endpoint.
     */
    public function describeClientVpnAuthorizationRules(
        DescribeClientVpnAuthorizationRulesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeClientVpnAuthorizationRulesResult
    {
        /** @var DescribeClientVpnAuthorizationRulesResult */
        return $this->executeOperation(
            DescribeClientVpnAuthorizationRulesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeClientVpnAuthorizationRules()}.
     *
     * @return Paginator<DescribeClientVpnAuthorizationRulesResult>
     */
    public function describeClientVpnAuthorizationRulesPaginated(
        DescribeClientVpnAuthorizationRulesRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            DescribeClientVpnAuthorizationRulesOperation::instance(),
            $input,
            DescribeClientVpnAuthorizationRulesResult::class
        );
    }

    /**
     * Describes active client connections and connections that have been terminated within the last 60 minutes for the
     * specified Client VPN endpoint.
     */
    public function describeClientVpnConnections(
        DescribeClientVpnConnectionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeClientVpnConnectionsResult
    {
        /** @var DescribeClientVpnConnectionsResult */
        return $this->executeOperation(
            DescribeClientVpnConnectionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeClientVpnConnections()}.
     *
     * @return Paginator<DescribeClientVpnConnectionsResult>
     */
    public function describeClientVpnConnectionsPaginated(DescribeClientVpnConnectionsRequest $input): Paginator
    {
        return $this->createPaginator(
            DescribeClientVpnConnectionsOperation::instance(),
            $input,
            DescribeClientVpnConnectionsResult::class
        );
    }

    /**
     * Describes one or more Client VPN endpoints in the account.
     */
    public function describeClientVpnEndpoints(
        ?DescribeClientVpnEndpointsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeClientVpnEndpointsResult
    {
        /** @var DescribeClientVpnEndpointsResult */
        return $this->executeOperation(
            DescribeClientVpnEndpointsOperation::instance(),
            $input ?? new DescribeClientVpnEndpointsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeClientVpnEndpoints()}.
     *
     * @return Paginator<DescribeClientVpnEndpointsResult>
     */
    public function describeClientVpnEndpointsPaginated(?DescribeClientVpnEndpointsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeClientVpnEndpointsOperation::instance(),
            $input ?? new DescribeClientVpnEndpointsRequest(),
            DescribeClientVpnEndpointsResult::class
        );
    }

    /**
     * Describes the routes for the specified Client VPN endpoint.
     */
    public function describeClientVpnRoutes(
        DescribeClientVpnRoutesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeClientVpnRoutesResult
    {
        /** @var DescribeClientVpnRoutesResult */
        return $this->executeOperation(
            DescribeClientVpnRoutesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeClientVpnRoutes()}.
     *
     * @return Paginator<DescribeClientVpnRoutesResult>
     */
    public function describeClientVpnRoutesPaginated(DescribeClientVpnRoutesRequest $input): Paginator
    {
        return $this->createPaginator(
            DescribeClientVpnRoutesOperation::instance(),
            $input,
            DescribeClientVpnRoutesResult::class
        );
    }

    /**
     * Describes the target networks associated with the specified Client VPN endpoint.
     */
    public function describeClientVpnTargetNetworks(
        DescribeClientVpnTargetNetworksRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeClientVpnTargetNetworksResult
    {
        /** @var DescribeClientVpnTargetNetworksResult */
        return $this->executeOperation(
            DescribeClientVpnTargetNetworksOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeClientVpnTargetNetworks()}.
     *
     * @return Paginator<DescribeClientVpnTargetNetworksResult>
     */
    public function describeClientVpnTargetNetworksPaginated(DescribeClientVpnTargetNetworksRequest $input): Paginator
    {
        return $this->createPaginator(
            DescribeClientVpnTargetNetworksOperation::instance(),
            $input,
            DescribeClientVpnTargetNetworksResult::class
        );
    }

    /**
     * Describes the specified customer-owned address pools or all of your customer-owned address pools.
     */
    public function describeCoipPools(
        ?DescribeCoipPoolsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCoipPoolsResult
    {
        /** @var DescribeCoipPoolsResult */
        return $this->executeOperation(
            DescribeCoipPoolsOperation::instance(),
            $input ?? new DescribeCoipPoolsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeCoipPools()}.
     *
     * @return Paginator<DescribeCoipPoolsResult>
     */
    public function describeCoipPoolsPaginated(?DescribeCoipPoolsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeCoipPoolsOperation::instance(),
            $input ?? new DescribeCoipPoolsRequest(),
            DescribeCoipPoolsResult::class
        );
    }

    /**
     * Describes the specified conversion tasks or all your conversion tasks. For more information, see the VM Import/Export
     * User Guide. For information about the import manifest referenced by this API action, see VM Import Manifest.
     */
    public function describeConversionTasks(
        ?DescribeConversionTasksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeConversionTasksResult
    {
        /** @var DescribeConversionTasksResult */
        return $this->executeOperation(
            DescribeConversionTasksOperation::instance(),
            $input ?? new DescribeConversionTasksRequest(),
            $overrides
        );
    }

    /**
     * Wait until {@see self::describeConversionTasks()} reports the conversion task as cancelled.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeConversionTasks()
     */
    public function waitUntilConversionTaskCancelled(
        DescribeConversionTasksRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeConversionTasksOperation::instance(),
            'ConversionTaskCancelled',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeConversionTasks()} reports the conversion task as completed.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeConversionTasks()
     */
    public function waitUntilConversionTaskCompleted(
        DescribeConversionTasksRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeConversionTasksOperation::instance(),
            'ConversionTaskCompleted',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeConversionTasks()} reports the conversion task as deleted.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeConversionTasks()
     */
    public function waitUntilConversionTaskDeleted(
        DescribeConversionTasksRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeConversionTasksOperation::instance(),
            'ConversionTaskDeleted',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes one or more of your VPN customer gateways. For more information, see Amazon Web Services Site-to-Site VPN
     * in the Amazon Web Services Site-to-Site VPN User Guide.
     */
    public function describeCustomerGateways(
        ?DescribeCustomerGatewaysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeCustomerGatewaysResult
    {
        /** @var DescribeCustomerGatewaysResult */
        return $this->executeOperation(
            DescribeCustomerGatewaysOperation::instance(),
            $input ?? new DescribeCustomerGatewaysRequest(),
            $overrides
        );
    }

    /**
     * Wait until {@see self::describeCustomerGateways()} reports the customer gateway as available.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeCustomerGateways()
     */
    public function waitUntilCustomerGatewayAvailable(
        DescribeCustomerGatewaysRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeCustomerGatewaysOperation::instance(),
            'CustomerGatewayAvailable',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes the metadata of an account status report, including the status of the report. To view the full report,
     * download it from the Amazon S3 bucket where it was saved. Reports are accessible only when they have the complete
     * status. Reports with other statuses (running, cancelled, or error) are not available in the S3 bucket. For more
     * information about downloading objects from an S3 bucket, see Downloading objects in the Amazon Simple Storage Service
     * User Guide. For more information, see Generating the account status report for declarative policies in the Amazon Web
     * Services Organizations User Guide.
     */
    public function describeDeclarativePoliciesReports(
        ?DescribeDeclarativePoliciesReportsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeDeclarativePoliciesReportsResult
    {
        /** @var DescribeDeclarativePoliciesReportsResult */
        return $this->executeOperation(
            DescribeDeclarativePoliciesReportsOperation::instance(),
            $input ?? new DescribeDeclarativePoliciesReportsRequest(),
            $overrides
        );
    }

    /**
     * Describes your DHCP option sets. The default is to describe all your DHCP option sets. Alternatively, you can specify
     * specific DHCP option set IDs or filter the results to include only the DHCP option sets that match specific criteria.
     * For more information, see DHCP option sets in the Amazon VPC User Guide.
     */
    public function describeDhcpOptions(
        ?DescribeDhcpOptionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeDhcpOptionsResult
    {
        /** @var DescribeDhcpOptionsResult */
        return $this->executeOperation(
            DescribeDhcpOptionsOperation::instance(),
            $input ?? new DescribeDhcpOptionsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeDhcpOptions()}.
     *
     * @return Paginator<DescribeDhcpOptionsResult>
     */
    public function describeDhcpOptionsPaginated(?DescribeDhcpOptionsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeDhcpOptionsOperation::instance(),
            $input ?? new DescribeDhcpOptionsRequest(),
            DescribeDhcpOptionsResult::class
        );
    }

    /**
     * Describes your egress-only internet gateways. The default is to describe all your egress-only internet gateways.
     * Alternatively, you can specify specific egress-only internet gateway IDs or filter the results to include only the
     * egress-only internet gateways that match specific criteria.
     */
    public function describeEgressOnlyInternetGateways(
        ?DescribeEgressOnlyInternetGatewaysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeEgressOnlyInternetGatewaysResult
    {
        /** @var DescribeEgressOnlyInternetGatewaysResult */
        return $this->executeOperation(
            DescribeEgressOnlyInternetGatewaysOperation::instance(),
            $input ?? new DescribeEgressOnlyInternetGatewaysRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeEgressOnlyInternetGateways()}.
     *
     * @return Paginator<DescribeEgressOnlyInternetGatewaysResult>
     */
    public function describeEgressOnlyInternetGatewaysPaginated(
        ?DescribeEgressOnlyInternetGatewaysRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeEgressOnlyInternetGatewaysOperation::instance(),
            $input ?? new DescribeEgressOnlyInternetGatewaysRequest(),
            DescribeEgressOnlyInternetGatewaysResult::class
        );
    }

    /**
     * Amazon Elastic Graphics reached end of life on January 8, 2024. Describes the Elastic Graphics accelerator associated
     * with your instances.
     */
    public function describeElasticGpus(
        ?DescribeElasticGpusRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeElasticGpusResult
    {
        /** @var DescribeElasticGpusResult */
        return $this->executeOperation(
            DescribeElasticGpusOperation::instance(),
            $input ?? new DescribeElasticGpusRequest(),
            $overrides
        );
    }

    /**
     * Describes the specified export image tasks or all of your export image tasks.
     */
    public function describeExportImageTasks(
        ?DescribeExportImageTasksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeExportImageTasksResult
    {
        /** @var DescribeExportImageTasksResult */
        return $this->executeOperation(
            DescribeExportImageTasksOperation::instance(),
            $input ?? new DescribeExportImageTasksRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeExportImageTasks()}.
     *
     * @return Paginator<DescribeExportImageTasksResult>
     */
    public function describeExportImageTasksPaginated(?DescribeExportImageTasksRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeExportImageTasksOperation::instance(),
            $input ?? new DescribeExportImageTasksRequest(),
            DescribeExportImageTasksResult::class
        );
    }

    /**
     * Describes the specified export instance tasks or all of your export instance tasks.
     */
    public function describeExportTasks(
        ?DescribeExportTasksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeExportTasksResult
    {
        /** @var DescribeExportTasksResult */
        return $this->executeOperation(
            DescribeExportTasksOperation::instance(),
            $input ?? new DescribeExportTasksRequest(),
            $overrides
        );
    }

    /**
     * Wait until {@see self::describeExportTasks()} reports the export task as cancelled.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeExportTasks()
     */
    public function waitUntilExportTaskCancelled(
        DescribeExportTasksRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeExportTasksOperation::instance(),
            'ExportTaskCancelled',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeExportTasks()} reports the export task as completed.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeExportTasks()
     */
    public function waitUntilExportTaskCompleted(
        DescribeExportTasksRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeExportTasksOperation::instance(),
            'ExportTaskCompleted',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describe details for Windows AMIs that are configured for Windows fast launch.
     */
    public function describeFastLaunchImages(
        ?DescribeFastLaunchImagesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeFastLaunchImagesResult
    {
        /** @var DescribeFastLaunchImagesResult */
        return $this->executeOperation(
            DescribeFastLaunchImagesOperation::instance(),
            $input ?? new DescribeFastLaunchImagesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeFastLaunchImages()}.
     *
     * @return Paginator<DescribeFastLaunchImagesResult>
     */
    public function describeFastLaunchImagesPaginated(?DescribeFastLaunchImagesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeFastLaunchImagesOperation::instance(),
            $input ?? new DescribeFastLaunchImagesRequest(),
            DescribeFastLaunchImagesResult::class
        );
    }

    /**
     * Describes the state of fast snapshot restores for your snapshots.
     */
    public function describeFastSnapshotRestores(
        ?DescribeFastSnapshotRestoresRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeFastSnapshotRestoresResult
    {
        /** @var DescribeFastSnapshotRestoresResult */
        return $this->executeOperation(
            DescribeFastSnapshotRestoresOperation::instance(),
            $input ?? new DescribeFastSnapshotRestoresRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeFastSnapshotRestores()}.
     *
     * @return Paginator<DescribeFastSnapshotRestoresResult>
     */
    public function describeFastSnapshotRestoresPaginated(?DescribeFastSnapshotRestoresRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeFastSnapshotRestoresOperation::instance(),
            $input ?? new DescribeFastSnapshotRestoresRequest(),
            DescribeFastSnapshotRestoresResult::class
        );
    }

    /**
     * Describes the events for the specified EC2 Fleet during the specified time. EC2 Fleet events are delayed by up to 30
     * seconds before they can be described. This ensures that you can query by the last evaluated time and not miss a
     * recorded event. EC2 Fleet events are available for 48 hours. For more information, see Monitor fleet events using
     * Amazon EventBridge in the Amazon EC2 User Guide.
     */
    public function describeFleetHistory(
        DescribeFleetHistoryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeFleetHistoryResult
    {
        /** @var DescribeFleetHistoryResult */
        return $this->executeOperation(
            DescribeFleetHistoryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the running instances for the specified EC2 Fleet. Currently, DescribeFleetInstances does not support
     * fleets of type instant. Instead, use DescribeFleets, specifying the instant fleet ID in the request. For more
     * information, see Describe your EC2 Fleet in the Amazon EC2 User Guide.
     */
    public function describeFleetInstances(
        DescribeFleetInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeFleetInstancesResult
    {
        /** @var DescribeFleetInstancesResult */
        return $this->executeOperation(
            DescribeFleetInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the specified EC2 Fleet or all of your EC2 Fleets. If a fleet is of type instant, you must specify the
     * fleet ID in the request, otherwise the fleet does not appear in the response. For more information, see Describe your
     * EC2 Fleet in the Amazon EC2 User Guide.
     */
    public function describeFleets(
        ?DescribeFleetsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeFleetsResult
    {
        /** @var DescribeFleetsResult */
        return $this->executeOperation(
            DescribeFleetsOperation::instance(),
            $input ?? new DescribeFleetsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeFleets()}.
     *
     * @return Paginator<DescribeFleetsResult>
     */
    public function describeFleetsPaginated(?DescribeFleetsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeFleetsOperation::instance(),
            $input ?? new DescribeFleetsRequest(),
            DescribeFleetsResult::class
        );
    }

    /**
     * Describes one or more flow logs. To view the published flow log records, you must view the log destination. For
     * example, the CloudWatch Logs log group, the Amazon S3 bucket, or the Kinesis Data Firehose delivery stream.
     */
    public function describeFlowLogs(
        ?DescribeFlowLogsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeFlowLogsResult
    {
        /** @var DescribeFlowLogsResult */
        return $this->executeOperation(
            DescribeFlowLogsOperation::instance(),
            $input ?? new DescribeFlowLogsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeFlowLogs()}.
     *
     * @return Paginator<DescribeFlowLogsResult>
     */
    public function describeFlowLogsPaginated(?DescribeFlowLogsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeFlowLogsOperation::instance(),
            $input ?? new DescribeFlowLogsRequest(),
            DescribeFlowLogsResult::class
        );
    }

    /**
     * Describes the specified attribute of the specified Amazon FPGA Image (AFI).
     */
    public function describeFpgaImageAttribute(
        DescribeFpgaImageAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeFpgaImageAttributeResult
    {
        /** @var DescribeFpgaImageAttributeResult */
        return $this->executeOperation(
            DescribeFpgaImageAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the Amazon FPGA Images (AFIs) available to you. These include public AFIs, private AFIs that you own, and
     * AFIs owned by other Amazon Web Services accounts for which you have load permissions.
     */
    public function describeFpgaImages(
        ?DescribeFpgaImagesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeFpgaImagesResult
    {
        /** @var DescribeFpgaImagesResult */
        return $this->executeOperation(
            DescribeFpgaImagesOperation::instance(),
            $input ?? new DescribeFpgaImagesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeFpgaImages()}.
     *
     * @return Paginator<DescribeFpgaImagesResult>
     */
    public function describeFpgaImagesPaginated(?DescribeFpgaImagesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeFpgaImagesOperation::instance(),
            $input ?? new DescribeFpgaImagesRequest(),
            DescribeFpgaImagesResult::class
        );
    }

    /**
     * Describes the Dedicated Host reservations that are available to purchase. The results describe all of the Dedicated
     * Host reservation offerings, including offerings that might not match the instance family and Region of your Dedicated
     * Hosts. When purchasing an offering, ensure that the instance family and Region of the offering matches that of the
     * Dedicated Hosts with which it is to be associated. For more information about supported instance types, see Dedicated
     * Hosts in the Amazon EC2 User Guide.
     */
    public function describeHostReservationOfferings(
        ?DescribeHostReservationOfferingsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeHostReservationOfferingsResult
    {
        /** @var DescribeHostReservationOfferingsResult */
        return $this->executeOperation(
            DescribeHostReservationOfferingsOperation::instance(),
            $input ?? new DescribeHostReservationOfferingsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeHostReservationOfferings()}.
     *
     * @return Paginator<DescribeHostReservationOfferingsResult>
     */
    public function describeHostReservationOfferingsPaginated(
        ?DescribeHostReservationOfferingsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeHostReservationOfferingsOperation::instance(),
            $input ?? new DescribeHostReservationOfferingsRequest(),
            DescribeHostReservationOfferingsResult::class
        );
    }

    /**
     * Describes reservations that are associated with Dedicated Hosts in your account.
     */
    public function describeHostReservations(
        ?DescribeHostReservationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeHostReservationsResult
    {
        /** @var DescribeHostReservationsResult */
        return $this->executeOperation(
            DescribeHostReservationsOperation::instance(),
            $input ?? new DescribeHostReservationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeHostReservations()}.
     *
     * @return Paginator<DescribeHostReservationsResult>
     */
    public function describeHostReservationsPaginated(?DescribeHostReservationsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeHostReservationsOperation::instance(),
            $input ?? new DescribeHostReservationsRequest(),
            DescribeHostReservationsResult::class
        );
    }

    /**
     * Describes the specified Dedicated Hosts or all your Dedicated Hosts. The results describe only the Dedicated Hosts in
     * the Region you're currently using. All listed instances consume capacity on your Dedicated Host. Dedicated Hosts that
     * have recently been released are listed with the state released.
     */
    public function describeHosts(
        ?DescribeHostsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeHostsResult
    {
        /** @var DescribeHostsResult */
        return $this->executeOperation(
            DescribeHostsOperation::instance(),
            $input ?? new DescribeHostsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeHosts()}.
     *
     * @return Paginator<DescribeHostsResult>
     */
    public function describeHostsPaginated(?DescribeHostsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeHostsOperation::instance(),
            $input ?? new DescribeHostsRequest(),
            DescribeHostsResult::class
        );
    }

    /**
     * Describes your IAM instance profile associations.
     */
    public function describeIamInstanceProfileAssociations(
        ?DescribeIamInstanceProfileAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIamInstanceProfileAssociationsResult
    {
        /** @var DescribeIamInstanceProfileAssociationsResult */
        return $this->executeOperation(
            DescribeIamInstanceProfileAssociationsOperation::instance(),
            $input ?? new DescribeIamInstanceProfileAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeIamInstanceProfileAssociations()}.
     *
     * @return Paginator<DescribeIamInstanceProfileAssociationsResult>
     */
    public function describeIamInstanceProfileAssociationsPaginated(
        ?DescribeIamInstanceProfileAssociationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeIamInstanceProfileAssociationsOperation::instance(),
            $input ?? new DescribeIamInstanceProfileAssociationsRequest(),
            DescribeIamInstanceProfileAssociationsResult::class
        );
    }

    /**
     * Describes the ID format settings for your resources on a per-Region basis, for example, to view which resource types
     * are enabled for longer IDs. This request only returns information about resource types whose ID formats can be
     * modified; it does not return information about other resource types. The following resource types support longer IDs:
     * bundle | conversion-task | customer-gateway | dhcp-options | elastic-ip-allocation | elastic-ip-association |
     * export-task | flow-log | image | import-task | instance | internet-gateway | network-acl | network-acl-association |
     * network-interface | network-interface-attachment | prefix-list | reservation | route-table | route-table-association
     * | security-group | snapshot | subnet | subnet-cidr-block-association | volume | vpc | vpc-cidr-block-association |
     * vpc-endpoint | vpc-peering-connection | vpn-connection | vpn-gateway. These settings apply to the IAM user who makes
     * the request; they do not apply to the entire Amazon Web Services account. By default, an IAM user defaults to the
     * same settings as the root user, unless they explicitly override the settings by running the ModifyIdFormat command.
     * Resources created with longer IDs are visible to all IAM users, regardless of these settings and provided that they
     * have permission to use the relevant Describe command for the resource type.
     */
    public function describeIdFormat(
        ?DescribeIdFormatRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIdFormatResult
    {
        /** @var DescribeIdFormatResult */
        return $this->executeOperation(
            DescribeIdFormatOperation::instance(),
            $input ?? new DescribeIdFormatRequest(),
            $overrides
        );
    }

    /**
     * Describes the ID format settings for resources for the specified IAM user, IAM role, or root user. For example, you
     * can view the resource types that are enabled for longer IDs. This request only returns information about resource
     * types whose ID formats can be modified; it does not return information about other resource types. For more
     * information, see Resource IDs in the Amazon Elastic Compute Cloud User Guide. The following resource types support
     * longer IDs: bundle | conversion-task | customer-gateway | dhcp-options | elastic-ip-allocation |
     * elastic-ip-association | export-task | flow-log | image | import-task | instance | internet-gateway | network-acl |
     * network-acl-association | network-interface | network-interface-attachment | prefix-list | reservation | route-table
     * | route-table-association | security-group | snapshot | subnet | subnet-cidr-block-association | volume | vpc |
     * vpc-cidr-block-association | vpc-endpoint | vpc-peering-connection | vpn-connection | vpn-gateway. These settings
     * apply to the principal specified in the request. They do not apply to the principal that makes the request.
     */
    public function describeIdentityIdFormat(
        DescribeIdentityIdFormatRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIdentityIdFormatResult
    {
        /** @var DescribeIdentityIdFormatResult */
        return $this->executeOperation(
            DescribeIdentityIdFormatOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the specified attribute of the specified AMI. You can specify only one attribute at a time. The order of
     * the elements in the response, including those within nested structures, might vary. Applications should not assume
     * the elements appear in a particular order.
     */
    public function describeImageAttribute(
        DescribeImageAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ImageAttribute
    {
        /** @var ImageAttribute */
        return $this->executeOperation(
            DescribeImageAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes your Amazon Web Services resources that are referencing the specified images. For more information, see
     * Identify your resources referencing specified AMIs in the Amazon EC2 User Guide.
     */
    public function describeImageReferences(
        DescribeImageReferencesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeImageReferencesResult
    {
        /** @var DescribeImageReferencesResult */
        return $this->executeOperation(
            DescribeImageReferencesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeImageReferences()}.
     *
     * @return Paginator<DescribeImageReferencesResult>
     */
    public function describeImageReferencesPaginated(DescribeImageReferencesRequest $input): Paginator
    {
        return $this->createPaginator(
            DescribeImageReferencesOperation::instance(),
            $input,
            DescribeImageReferencesResult::class
        );
    }

    /**
     * Describes the entries in image usage reports, showing how your images are used across other Amazon Web Services
     * accounts. For more information, see View your AMI usage in the Amazon EC2 User Guide.
     */
    public function describeImageUsageReportEntries(
        ?DescribeImageUsageReportEntriesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeImageUsageReportEntriesResult
    {
        /** @var DescribeImageUsageReportEntriesResult */
        return $this->executeOperation(
            DescribeImageUsageReportEntriesOperation::instance(),
            $input ?? new DescribeImageUsageReportEntriesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeImageUsageReportEntries()}.
     *
     * @return Paginator<DescribeImageUsageReportEntriesResult>
     */
    public function describeImageUsageReportEntriesPaginated(
        ?DescribeImageUsageReportEntriesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeImageUsageReportEntriesOperation::instance(),
            $input ?? new DescribeImageUsageReportEntriesRequest(),
            DescribeImageUsageReportEntriesResult::class
        );
    }

    /**
     * Describes the configuration and status of image usage reports, filtered by report IDs or image IDs. For more
     * information, see View your AMI usage in the Amazon EC2 User Guide.
     */
    public function describeImageUsageReports(
        ?DescribeImageUsageReportsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeImageUsageReportsResult
    {
        /** @var DescribeImageUsageReportsResult */
        return $this->executeOperation(
            DescribeImageUsageReportsOperation::instance(),
            $input ?? new DescribeImageUsageReportsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeImageUsageReports()}.
     *
     * @return Paginator<DescribeImageUsageReportsResult>
     */
    public function describeImageUsageReportsPaginated(?DescribeImageUsageReportsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeImageUsageReportsOperation::instance(),
            $input ?? new DescribeImageUsageReportsRequest(),
            DescribeImageUsageReportsResult::class
        );
    }

    /**
     * Wait until {@see self::describeImageUsageReports()} reports the image usage report as available.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeImageUsageReports()
     */
    public function waitUntilImageUsageReportAvailable(
        DescribeImageUsageReportsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeImageUsageReportsOperation::instance(),
            'ImageUsageReportAvailable',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes the specified images (AMIs, AKIs, and ARIs) available to you or all of the images available to you. The
     * images available to you include public images, private images that you own, and private images owned by other Amazon
     * Web Services accounts for which you have explicit launch permissions. Recently deregistered images appear in the
     * returned results for a short interval and then return empty results. After all instances that reference a
     * deregistered AMI are terminated, specifying the ID of the image will eventually return an error indicating that the
     * AMI ID cannot be found. When Allowed AMIs is set to enabled, only allowed images are returned in the results, with
     * the imageAllowed field set to true for each image. In audit-mode, the imageAllowed field is set to true for images
     * that meet the account's Allowed AMIs criteria, and false for images that don't meet the criteria. For more
     * information, see Allowed AMIs. The Amazon EC2 API follows an eventual consistency model. This means that the result
     * of an API command you run that creates or modifies resources might not be immediately available to all subsequent
     * commands you run. For guidance on how to manage eventual consistency, see Eventual consistency in the Amazon EC2 API
     * in the Amazon EC2 Developer Guide. We strongly recommend using only paginated requests. Unpaginated requests are
     * susceptible to throttling and timeouts. The order of the elements in the response, including those within nested
     * structures, might vary. Applications should not assume the elements appear in a particular order.
     */
    public function describeImages(
        ?DescribeImagesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeImagesResult
    {
        /** @var DescribeImagesResult */
        return $this->executeOperation(
            DescribeImagesOperation::instance(),
            $input ?? new DescribeImagesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeImages()}.
     *
     * @return Paginator<DescribeImagesResult>
     */
    public function describeImagesPaginated(?DescribeImagesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeImagesOperation::instance(),
            $input ?? new DescribeImagesRequest(),
            DescribeImagesResult::class
        );
    }

    /**
     * Wait until {@see self::describeImages()} reports the image as available.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeImages()
     */
    public function waitUntilImageAvailable(
        DescribeImagesRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeImagesOperation::instance(),
            'ImageAvailable',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeImages()} reports the image as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeImages()
     */
    public function waitUntilImageExists(
        DescribeImagesRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeImagesOperation::instance(),
            'ImageExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Displays details about an import virtual machine or import snapshot tasks that are already created.
     */
    public function describeImportImageTasks(
        ?DescribeImportImageTasksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeImportImageTasksResult
    {
        /** @var DescribeImportImageTasksResult */
        return $this->executeOperation(
            DescribeImportImageTasksOperation::instance(),
            $input ?? new DescribeImportImageTasksRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeImportImageTasks()}.
     *
     * @return Paginator<DescribeImportImageTasksResult>
     */
    public function describeImportImageTasksPaginated(?DescribeImportImageTasksRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeImportImageTasksOperation::instance(),
            $input ?? new DescribeImportImageTasksRequest(),
            DescribeImportImageTasksResult::class
        );
    }

    /**
     * Describes your import snapshot tasks.
     */
    public function describeImportSnapshotTasks(
        ?DescribeImportSnapshotTasksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeImportSnapshotTasksResult
    {
        /** @var DescribeImportSnapshotTasksResult */
        return $this->executeOperation(
            DescribeImportSnapshotTasksOperation::instance(),
            $input ?? new DescribeImportSnapshotTasksRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeImportSnapshotTasks()}.
     *
     * @return Paginator<DescribeImportSnapshotTasksResult>
     */
    public function describeImportSnapshotTasksPaginated(?DescribeImportSnapshotTasksRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeImportSnapshotTasksOperation::instance(),
            $input ?? new DescribeImportSnapshotTasksRequest(),
            DescribeImportSnapshotTasksResult::class
        );
    }

    /**
     * Wait until {@see self::describeImportSnapshotTasks()} reports the snapshot as imported.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeImportSnapshotTasks()
     */
    public function waitUntilSnapshotImported(
        DescribeImportSnapshotTasksRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeImportSnapshotTasksOperation::instance(),
            'SnapshotImported',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes the specified attribute of the specified instance. You can specify only one attribute at a time. Available
     * attributes include SQL license exemption configuration for instances registered with the SQL LE service.
     */
    public function describeInstanceAttribute(
        DescribeInstanceAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): InstanceAttribute
    {
        /** @var InstanceAttribute */
        return $this->executeOperation(
            DescribeInstanceAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the specified EC2 Instance Connect Endpoints or all EC2 Instance Connect Endpoints.
     */
    public function describeInstanceConnectEndpoints(
        ?DescribeInstanceConnectEndpointsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstanceConnectEndpointsResult
    {
        /** @var DescribeInstanceConnectEndpointsResult */
        return $this->executeOperation(
            DescribeInstanceConnectEndpointsOperation::instance(),
            $input ?? new DescribeInstanceConnectEndpointsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeInstanceConnectEndpoints()}.
     *
     * @return Paginator<DescribeInstanceConnectEndpointsResult>
     */
    public function describeInstanceConnectEndpointsPaginated(
        ?DescribeInstanceConnectEndpointsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeInstanceConnectEndpointsOperation::instance(),
            $input ?? new DescribeInstanceConnectEndpointsRequest(),
            DescribeInstanceConnectEndpointsResult::class
        );
    }

    /**
     * Describes the credit option for CPU usage of the specified burstable performance instances. The credit options are
     * standard and unlimited. If you do not specify an instance ID, Amazon EC2 returns burstable performance instances with
     * the unlimited credit option, as well as instances that were previously configured as T2, T3, and T3a with the
     * unlimited credit option. For example, if you resize a T2 instance, while it is configured as unlimited, to an M4
     * instance, Amazon EC2 returns the M4 instance. If you specify one or more instance IDs, Amazon EC2 returns the credit
     * option (standard or unlimited) of those instances. If you specify an instance ID that is not a burstable performance
     * instance, Amazon EC2 returns the standard credit option. Recently terminated instances might appear in the returned
     * results. This interval is usually less than one hour. If an Availability Zone is experiencing a service disruption
     * and you specify instance IDs in the affected zone, or do not specify any instance IDs at all, the call fails. If you
     * specify only instance IDs in an unaffected zone, the call works normally. For more information, see Burstable
     * performance instances in the Amazon EC2 User Guide.
     */
    public function describeInstanceCreditSpecifications(
        ?DescribeInstanceCreditSpecificationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstanceCreditSpecificationsResult
    {
        /** @var DescribeInstanceCreditSpecificationsResult */
        return $this->executeOperation(
            DescribeInstanceCreditSpecificationsOperation::instance(),
            $input ?? new DescribeInstanceCreditSpecificationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeInstanceCreditSpecifications()}.
     *
     * @return Paginator<DescribeInstanceCreditSpecificationsResult>
     */
    public function describeInstanceCreditSpecificationsPaginated(
        ?DescribeInstanceCreditSpecificationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeInstanceCreditSpecificationsOperation::instance(),
            $input ?? new DescribeInstanceCreditSpecificationsRequest(),
            DescribeInstanceCreditSpecificationsResult::class
        );
    }

    /**
     * Describes the tag keys that are registered to appear in scheduled event notifications for resources in the current
     * Region.
     */
    public function describeInstanceEventNotificationAttributes(
        ?DescribeInstanceEventNotificationAttributesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstanceEventNotificationAttributesResult
    {
        /** @var DescribeInstanceEventNotificationAttributesResult */
        return $this->executeOperation(
            DescribeInstanceEventNotificationAttributesOperation::instance(),
            $input ?? new DescribeInstanceEventNotificationAttributesRequest(),
            $overrides
        );
    }

    /**
     * Describes the specified event windows or all event windows. If you specify event window IDs, the output includes
     * information for only the specified event windows. If you specify filters, the output includes information for only
     * those event windows that meet the filter criteria. If you do not specify event windows IDs or filters, the output
     * includes information for all event windows, which can affect performance. We recommend that you use pagination to
     * ensure that the operation returns quickly and successfully. For more information, see Define event windows for
     * scheduled events in the Amazon EC2 User Guide.
     */
    public function describeInstanceEventWindows(
        ?DescribeInstanceEventWindowsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstanceEventWindowsResult
    {
        /** @var DescribeInstanceEventWindowsResult */
        return $this->executeOperation(
            DescribeInstanceEventWindowsOperation::instance(),
            $input ?? new DescribeInstanceEventWindowsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeInstanceEventWindows()}.
     *
     * @return Paginator<DescribeInstanceEventWindowsResult>
     */
    public function describeInstanceEventWindowsPaginated(?DescribeInstanceEventWindowsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeInstanceEventWindowsOperation::instance(),
            $input ?? new DescribeInstanceEventWindowsRequest(),
            DescribeInstanceEventWindowsResult::class
        );
    }

    /**
     * Describes the AMI that was used to launch an instance, even if the AMI is deprecated, deregistered, made private (no
     * longer public or shared with your account), or not allowed. If you specify instance IDs, the output includes
     * information for only the specified instances. If you specify filters, the output includes information for only those
     * instances that meet the filter criteria. If you do not specify instance IDs or filters, the output includes
     * information for all instances, which can affect performance. If you specify an instance ID that is not valid, an
     * instance that doesn't exist, or an instance that you do not own, an error (InvalidInstanceID.NotFound) is returned.
     * Recently terminated instances might appear in the returned results. This interval is usually less than one hour. In
     * the rare case where an Availability Zone is experiencing a service disruption and you specify instance IDs that are
     * in the affected Availability Zone, or do not specify any instance IDs at all, the call fails. If you specify only
     * instance IDs that are in an unaffected Availability Zone, the call works normally. The order of the elements in the
     * response, including those within nested structures, might vary. Applications should not assume the elements appear in
     * a particular order.
     */
    public function describeInstanceImageMetadata(
        ?DescribeInstanceImageMetadataRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstanceImageMetadataResult
    {
        /** @var DescribeInstanceImageMetadataResult */
        return $this->executeOperation(
            DescribeInstanceImageMetadataOperation::instance(),
            $input ?? new DescribeInstanceImageMetadataRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeInstanceImageMetadata()}.
     *
     * @return Paginator<DescribeInstanceImageMetadataResult>
     */
    public function describeInstanceImageMetadataPaginated(
        ?DescribeInstanceImageMetadataRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeInstanceImageMetadataOperation::instance(),
            $input ?? new DescribeInstanceImageMetadataRequest(),
            DescribeInstanceImageMetadataResult::class
        );
    }

    /**
     * Describes the historical SQL Server High Availability states for Amazon EC2 instances that are enabled for Amazon EC2
     * High Availability for SQL Server monitoring.
     */
    public function describeInstanceSqlHaHistoryStates(
        ?DescribeInstanceSqlHaHistoryStatesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstanceSqlHaHistoryStatesResult
    {
        /** @var DescribeInstanceSqlHaHistoryStatesResult */
        return $this->executeOperation(
            DescribeInstanceSqlHaHistoryStatesOperation::instance(),
            $input ?? new DescribeInstanceSqlHaHistoryStatesRequest(),
            $overrides
        );
    }

    /**
     * Describes the SQL Server High Availability states for Amazon EC2 instances that are enabled for Amazon EC2 High
     * Availability for SQL Server monitoring.
     */
    public function describeInstanceSqlHaStates(
        ?DescribeInstanceSqlHaStatesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstanceSqlHaStatesResult
    {
        /** @var DescribeInstanceSqlHaStatesResult */
        return $this->executeOperation(
            DescribeInstanceSqlHaStatesOperation::instance(),
            $input ?? new DescribeInstanceSqlHaStatesRequest(),
            $overrides
        );
    }

    /**
     * Describes the status of the specified instances or all of your instances. By default, only running instances are
     * described, unless you specifically indicate to return the status of all instances. Instance status includes the
     * following components: Status checks - Amazon EC2 performs status checks on running EC2 instances to identify hardware
     * and software issues. For more information, see Status checks for your instances and Troubleshoot instances with
     * failed status checks in the Amazon EC2 User Guide. Application status checks - Amazon EC2 reports application-level
     * health status for instances, indicating whether applications running on the instance are functioning properly.
     * Scheduled events - Amazon EC2 can schedule events (such as reboot, stop, or terminate) for your instances related to
     * hardware issues, software updates, or system maintenance. For more information, see Scheduled events for your
     * instances in the Amazon EC2 User Guide. Instance state - You can manage your instances from the moment you launch
     * them through their termination. For more information, see Instance lifecycle in the Amazon EC2 User Guide. The Amazon
     * EC2 API follows an eventual consistency model. This means that the result of an API command you run that creates or
     * modifies resources might not be immediately available to all subsequent commands you run. For guidance on how to
     * manage eventual consistency, see Eventual consistency in the Amazon EC2 API in the Amazon EC2 Developer Guide. The
     * order of the elements in the response, including those within nested structures, might vary. Applications should not
     * assume the elements appear in a particular order.
     */
    public function describeInstanceStatus(
        ?DescribeInstanceStatusRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstanceStatusResult
    {
        /** @var DescribeInstanceStatusResult */
        return $this->executeOperation(
            DescribeInstanceStatusOperation::instance(),
            $input ?? new DescribeInstanceStatusRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeInstanceStatus()}.
     *
     * @return Paginator<DescribeInstanceStatusResult>
     */
    public function describeInstanceStatusPaginated(?DescribeInstanceStatusRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeInstanceStatusOperation::instance(),
            $input ?? new DescribeInstanceStatusRequest(),
            DescribeInstanceStatusResult::class
        );
    }

    /**
     * Wait until {@see self::describeInstanceStatus()} reports the instance status as OK.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeInstanceStatus()
     */
    public function waitUntilInstanceStatusOk(
        DescribeInstanceStatusRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeInstanceStatusOperation::instance(),
            'InstanceStatusOk',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeInstanceStatus()} reports the system status as OK.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeInstanceStatus()
     */
    public function waitUntilSystemStatusOk(
        DescribeInstanceStatusRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeInstanceStatusOperation::instance(),
            'SystemStatusOk',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes a tree-based hierarchy that represents the physical host placement of your EC2 instances within an
     * Availability Zone or Local Zone. You can use this information to determine the relative proximity of your EC2
     * instances within the Amazon Web Services network to support your tightly coupled workloads. Instance topology is
     * supported for specific instance types only. For more information, see Prerequisites for Amazon EC2 instance topology
     * in the Amazon EC2 User Guide. The Amazon EC2 API follows an eventual consistency model due to the distributed nature
     * of the system supporting it. As a result, when you call the DescribeInstanceTopology API command immediately after
     * launching instances, the response might return a null value for capacityBlockId because the data might not have fully
     * propagated across all subsystems. For more information, see Eventual consistency in the Amazon EC2 API in the Amazon
     * EC2 Developer Guide. For more information, see Amazon EC2 topology in the Amazon EC2 User Guide.
     */
    public function describeInstanceTopology(
        ?DescribeInstanceTopologyRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstanceTopologyResult
    {
        /** @var DescribeInstanceTopologyResult */
        return $this->executeOperation(
            DescribeInstanceTopologyOperation::instance(),
            $input ?? new DescribeInstanceTopologyRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeInstanceTopology()}.
     *
     * @return Paginator<DescribeInstanceTopologyResult>
     */
    public function describeInstanceTopologyPaginated(?DescribeInstanceTopologyRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeInstanceTopologyOperation::instance(),
            $input ?? new DescribeInstanceTopologyRequest(),
            DescribeInstanceTopologyResult::class
        );
    }

    /**
     * Lists the instance types that are offered for the specified location. If no location is specified, the default is to
     * list the instance types that are offered in the current Region.
     */
    public function describeInstanceTypeOfferings(
        ?DescribeInstanceTypeOfferingsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstanceTypeOfferingsResult
    {
        /** @var DescribeInstanceTypeOfferingsResult */
        return $this->executeOperation(
            DescribeInstanceTypeOfferingsOperation::instance(),
            $input ?? new DescribeInstanceTypeOfferingsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeInstanceTypeOfferings()}.
     *
     * @return Paginator<DescribeInstanceTypeOfferingsResult>
     */
    public function describeInstanceTypeOfferingsPaginated(
        ?DescribeInstanceTypeOfferingsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeInstanceTypeOfferingsOperation::instance(),
            $input ?? new DescribeInstanceTypeOfferingsRequest(),
            DescribeInstanceTypeOfferingsResult::class
        );
    }

    /**
     * Describes the specified instance types. By default, all instance types for the current Region are described.
     * Alternatively, you can filter the results. To include instance types that are not supported in the current Region,
     * set IncludeUnsupportedInRegion to true.
     */
    public function describeInstanceTypes(
        ?DescribeInstanceTypesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstanceTypesResult
    {
        /** @var DescribeInstanceTypesResult */
        return $this->executeOperation(
            DescribeInstanceTypesOperation::instance(),
            $input ?? new DescribeInstanceTypesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeInstanceTypes()}.
     *
     * @return Paginator<DescribeInstanceTypesResult>
     */
    public function describeInstanceTypesPaginated(?DescribeInstanceTypesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeInstanceTypesOperation::instance(),
            $input ?? new DescribeInstanceTypesRequest(),
            DescribeInstanceTypesResult::class
        );
    }

    /**
     * Describes the specified instances or all instances. If you specify instance IDs, the output includes information for
     * only the specified instances. If you specify filters, the output includes information for only those instances that
     * meet the filter criteria. If you do not specify instance IDs or filters, the output includes information for all
     * instances, which can affect performance. We recommend that you use pagination to ensure that the operation returns
     * quickly and successfully. The response includes SQL license exemption status information for instances registered
     * with the SQL LE service, providing visibility into license exemption configuration and status. If you specify an
     * instance ID that is not valid, an error is returned. If you specify an instance that you do not own, it is not
     * included in the output. Recently terminated instances might appear in the returned results. This interval is usually
     * less than one hour. If you describe instances in the rare case where an Availability Zone is experiencing a service
     * disruption and you specify instance IDs that are in the affected zone, or do not specify any instance IDs at all, the
     * call fails. If you describe instances and specify only instance IDs that are in an unaffected zone, the call works
     * normally. The Amazon EC2 API follows an eventual consistency model. This means that the result of an API command you
     * run that creates or modifies resources might not be immediately available to all subsequent commands you run. For
     * guidance on how to manage eventual consistency, see Eventual consistency in the Amazon EC2 API in the Amazon EC2
     * Developer Guide. We strongly recommend using only paginated requests. Unpaginated requests are susceptible to
     * throttling and timeouts. The order of the elements in the response, including those within nested structures, might
     * vary. Applications should not assume the elements appear in a particular order.
     */
    public function describeInstances(
        ?DescribeInstancesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInstancesResult
    {
        /** @var DescribeInstancesResult */
        return $this->executeOperation(
            DescribeInstancesOperation::instance(),
            $input ?? new DescribeInstancesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeInstances()}.
     *
     * @return Paginator<DescribeInstancesResult>
     */
    public function describeInstancesPaginated(?DescribeInstancesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeInstancesOperation::instance(),
            $input ?? new DescribeInstancesRequest(),
            DescribeInstancesResult::class
        );
    }

    /**
     * Wait until {@see self::describeInstances()} reports the instance as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeInstances()
     */
    public function waitUntilInstanceExists(
        DescribeInstancesRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeInstancesOperation::instance(),
            'InstanceExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeInstances()} reports the instance as running.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeInstances()
     */
    public function waitUntilInstanceRunning(
        DescribeInstancesRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeInstancesOperation::instance(),
            'InstanceRunning',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeInstances()} reports the instance as stopped.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeInstances()
     */
    public function waitUntilInstanceStopped(
        DescribeInstancesRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeInstancesOperation::instance(),
            'InstanceStopped',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeInstances()} reports the instance as terminated.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeInstances()
     */
    public function waitUntilInstanceTerminated(
        DescribeInstancesRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeInstancesOperation::instance(),
            'InstanceTerminated',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes your internet gateways. The default is to describe all your internet gateways. Alternatively, you can
     * specify specific internet gateway IDs or filter the results to include only the internet gateways that match specific
     * criteria.
     */
    public function describeInternetGateways(
        ?DescribeInternetGatewaysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeInternetGatewaysResult
    {
        /** @var DescribeInternetGatewaysResult */
        return $this->executeOperation(
            DescribeInternetGatewaysOperation::instance(),
            $input ?? new DescribeInternetGatewaysRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeInternetGateways()}.
     *
     * @return Paginator<DescribeInternetGatewaysResult>
     */
    public function describeInternetGatewaysPaginated(?DescribeInternetGatewaysRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeInternetGatewaysOperation::instance(),
            $input ?? new DescribeInternetGatewaysRequest(),
            DescribeInternetGatewaysResult::class
        );
    }

    /**
     * Wait until {@see self::describeInternetGateways()} reports the internet gateway as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeInternetGateways()
     */
    public function waitUntilInternetGatewayExists(
        DescribeInternetGatewaysRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeInternetGatewaysOperation::instance(),
            'InternetGatewayExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes your Autonomous System Numbers (ASNs), their provisioning statuses, and the BYOIP CIDRs with which they are
     * associated. For more information, see Tutorial: Bring your ASN to IPAM in the Amazon VPC IPAM guide.
     */
    public function describeIpamByoasn(
        ?DescribeIpamByoasnRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamByoasnResult
    {
        /** @var DescribeIpamByoasnResult */
        return $this->executeOperation(
            DescribeIpamByoasnOperation::instance(),
            $input ?? new DescribeIpamByoasnRequest(),
            $overrides
        );
    }

    /**
     * Describe verification tokens. A verification token is an Amazon Web Services-generated random value that you can use
     * to prove ownership of an external resource. For example, you can use a verification token to validate that you
     * control a public IP address range when you bring an IP address range to Amazon Web Services (BYOIP).
     */
    public function describeIpamExternalResourceVerificationTokens(
        ?DescribeIpamExternalResourceVerificationTokensRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamExternalResourceVerificationTokensResult
    {
        /** @var DescribeIpamExternalResourceVerificationTokensResult */
        return $this->executeOperation(
            DescribeIpamExternalResourceVerificationTokensOperation::instance(),
            $input ?? new DescribeIpamExternalResourceVerificationTokensRequest(),
            $overrides
        );
    }

    /**
     * Describes one or more IPAM internet registry associations. We recommend using pagination to ensure that the operation
     * returns quickly and successfully.
     */
    public function describeIpamInternetRegistryAssociations(
        ?DescribeIpamInternetRegistryAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamInternetRegistryAssociationsResult
    {
        /** @var DescribeIpamInternetRegistryAssociationsResult */
        return $this->executeOperation(
            DescribeIpamInternetRegistryAssociationsOperation::instance(),
            $input ?? new DescribeIpamInternetRegistryAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Describes one or more IPAM policies. An IPAM policy is a set of rules that define how public IPv4 addresses from IPAM
     * pools are allocated to Amazon Web Services resources. Each rule maps an Amazon Web Services service to IPAM pools
     * that the service will use to get IP addresses. A single policy can have multiple rules and be applied to multiple
     * Amazon Web Services Regions. If the IPAM pool run out of addresses then the services fallback to Amazon-provided IP
     * addresses. A policy can be applied to an individual Amazon Web Services account or an entity within Amazon Web
     * Services Organizations.
     */
    public function describeIpamPolicies(
        ?DescribeIpamPoliciesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamPoliciesResult
    {
        /** @var DescribeIpamPoliciesResult */
        return $this->executeOperation(
            DescribeIpamPoliciesOperation::instance(),
            $input ?? new DescribeIpamPoliciesRequest(),
            $overrides
        );
    }

    /**
     * Describes IPAM pool allocations. You can describe all allocations owned by you across all pools, or you can describe
     * specific allocations by ID. If you specify IpamPoolAllocationIds, the results include only the specified allocations.
     * If you do not specify IpamPoolAllocationIds, the results include all allocations owned by you. You can use Filters to
     * narrow the results. This action returns only allocations directly owned by you. To view all allocations in a pool you
     * own or that has been shared with you, including allocations owned by other accounts, use GetIpamPoolAllocations.
     */
    public function describeIpamPoolAllocations(
        ?DescribeIpamPoolAllocationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamPoolAllocationsResult
    {
        /** @var DescribeIpamPoolAllocationsResult */
        return $this->executeOperation(
            DescribeIpamPoolAllocationsOperation::instance(),
            $input ?? new DescribeIpamPoolAllocationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeIpamPoolAllocations()}.
     *
     * @return Paginator<DescribeIpamPoolAllocationsResult>
     */
    public function describeIpamPoolAllocationsPaginated(?DescribeIpamPoolAllocationsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeIpamPoolAllocationsOperation::instance(),
            $input ?? new DescribeIpamPoolAllocationsRequest(),
            DescribeIpamPoolAllocationsResult::class
        );
    }

    /**
     * Get information about your IPAM pools.
     */
    public function describeIpamPools(
        ?DescribeIpamPoolsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamPoolsResult
    {
        /** @var DescribeIpamPoolsResult */
        return $this->executeOperation(
            DescribeIpamPoolsOperation::instance(),
            $input ?? new DescribeIpamPoolsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeIpamPools()}.
     *
     * @return Paginator<DescribeIpamPoolsResult>
     */
    public function describeIpamPoolsPaginated(?DescribeIpamPoolsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeIpamPoolsOperation::instance(),
            $input ?? new DescribeIpamPoolsRequest(),
            DescribeIpamPoolsResult::class
        );
    }

    /**
     * Describes one or more IPAM prefix list resolver Targets. Use this operation to view the configuration and status of
     * resolver targets.
     */
    public function describeIpamPrefixListResolverTargets(
        ?DescribeIpamPrefixListResolverTargetsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamPrefixListResolverTargetsResult
    {
        /** @var DescribeIpamPrefixListResolverTargetsResult */
        return $this->executeOperation(
            DescribeIpamPrefixListResolverTargetsOperation::instance(),
            $input ?? new DescribeIpamPrefixListResolverTargetsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeIpamPrefixListResolverTargets()}.
     *
     * @return Paginator<DescribeIpamPrefixListResolverTargetsResult>
     */
    public function describeIpamPrefixListResolverTargetsPaginated(
        ?DescribeIpamPrefixListResolverTargetsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeIpamPrefixListResolverTargetsOperation::instance(),
            $input ?? new DescribeIpamPrefixListResolverTargetsRequest(),
            DescribeIpamPrefixListResolverTargetsResult::class
        );
    }

    /**
     * Describes one or more IPAM prefix list resolvers. Use this operation to view the configuration, status, and
     * properties of your resolvers.
     */
    public function describeIpamPrefixListResolvers(
        ?DescribeIpamPrefixListResolversRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamPrefixListResolversResult
    {
        /** @var DescribeIpamPrefixListResolversResult */
        return $this->executeOperation(
            DescribeIpamPrefixListResolversOperation::instance(),
            $input ?? new DescribeIpamPrefixListResolversRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeIpamPrefixListResolvers()}.
     *
     * @return Paginator<DescribeIpamPrefixListResolversResult>
     */
    public function describeIpamPrefixListResolversPaginated(
        ?DescribeIpamPrefixListResolversRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeIpamPrefixListResolversOperation::instance(),
            $input ?? new DescribeIpamPrefixListResolversRequest(),
            DescribeIpamPrefixListResolversResult::class
        );
    }

    /**
     * Describes IPAM resource discoveries. A resource discovery is an IPAM component that enables IPAM to manage and
     * monitor resources that belong to the owning account.
     */
    public function describeIpamResourceDiscoveries(
        ?DescribeIpamResourceDiscoveriesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamResourceDiscoveriesResult
    {
        /** @var DescribeIpamResourceDiscoveriesResult */
        return $this->executeOperation(
            DescribeIpamResourceDiscoveriesOperation::instance(),
            $input ?? new DescribeIpamResourceDiscoveriesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeIpamResourceDiscoveries()}.
     *
     * @return Paginator<DescribeIpamResourceDiscoveriesResult>
     */
    public function describeIpamResourceDiscoveriesPaginated(
        ?DescribeIpamResourceDiscoveriesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeIpamResourceDiscoveriesOperation::instance(),
            $input ?? new DescribeIpamResourceDiscoveriesRequest(),
            DescribeIpamResourceDiscoveriesResult::class
        );
    }

    /**
     * Describes resource discovery association with an Amazon VPC IPAM. An associated resource discovery is a resource
     * discovery that has been associated with an IPAM..
     */
    public function describeIpamResourceDiscoveryAssociations(
        ?DescribeIpamResourceDiscoveryAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamResourceDiscoveryAssociationsResult
    {
        /** @var DescribeIpamResourceDiscoveryAssociationsResult */
        return $this->executeOperation(
            DescribeIpamResourceDiscoveryAssociationsOperation::instance(),
            $input ?? new DescribeIpamResourceDiscoveryAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeIpamResourceDiscoveryAssociations()}.
     *
     * @return Paginator<DescribeIpamResourceDiscoveryAssociationsResult>
     */
    public function describeIpamResourceDiscoveryAssociationsPaginated(
        ?DescribeIpamResourceDiscoveryAssociationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeIpamResourceDiscoveryAssociationsOperation::instance(),
            $input ?? new DescribeIpamResourceDiscoveryAssociationsRequest(),
            DescribeIpamResourceDiscoveryAssociationsResult::class
        );
    }

    /**
     * Get information about your IPAM scopes.
     */
    public function describeIpamScopes(
        ?DescribeIpamScopesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamScopesResult
    {
        /** @var DescribeIpamScopesResult */
        return $this->executeOperation(
            DescribeIpamScopesOperation::instance(),
            $input ?? new DescribeIpamScopesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeIpamScopes()}.
     *
     * @return Paginator<DescribeIpamScopesResult>
     */
    public function describeIpamScopesPaginated(?DescribeIpamScopesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeIpamScopesOperation::instance(),
            $input ?? new DescribeIpamScopesRequest(),
            DescribeIpamScopesResult::class
        );
    }

    /**
     * Get information about your IPAM pools. For more information, see What is IPAM? in the Amazon VPC IPAM User Guide.
     */
    public function describeIpams(
        ?DescribeIpamsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpamsResult
    {
        /** @var DescribeIpamsResult */
        return $this->executeOperation(
            DescribeIpamsOperation::instance(),
            $input ?? new DescribeIpamsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeIpams()}.
     *
     * @return Paginator<DescribeIpamsResult>
     */
    public function describeIpamsPaginated(?DescribeIpamsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeIpamsOperation::instance(),
            $input ?? new DescribeIpamsRequest(),
            DescribeIpamsResult::class
        );
    }

    /**
     * Describes your IPv6 address pools.
     */
    public function describeIpv6Pools(
        ?DescribeIpv6PoolsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeIpv6PoolsResult
    {
        /** @var DescribeIpv6PoolsResult */
        return $this->executeOperation(
            DescribeIpv6PoolsOperation::instance(),
            $input ?? new DescribeIpv6PoolsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeIpv6Pools()}.
     *
     * @return Paginator<DescribeIpv6PoolsResult>
     */
    public function describeIpv6PoolsPaginated(?DescribeIpv6PoolsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeIpv6PoolsOperation::instance(),
            $input ?? new DescribeIpv6PoolsRequest(),
            DescribeIpv6PoolsResult::class
        );
    }

    /**
     * Describes the specified key pairs or all of your key pairs. For more information about key pairs, see Amazon EC2 key
     * pairs in the Amazon EC2 User Guide.
     */
    public function describeKeyPairs(
        ?DescribeKeyPairsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeKeyPairsResult
    {
        /** @var DescribeKeyPairsResult */
        return $this->executeOperation(
            DescribeKeyPairsOperation::instance(),
            $input ?? new DescribeKeyPairsRequest(),
            $overrides
        );
    }

    /**
     * Wait until {@see self::describeKeyPairs()} reports the key pair as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeKeyPairs()
     */
    public function waitUntilKeyPairExists(
        DescribeKeyPairsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeKeyPairsOperation::instance(),
            'KeyPairExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes one or more versions of a specified launch template. You can describe all versions, individual versions, or
     * a range of versions. You can also describe all the latest versions or all the default versions of all the launch
     * templates in your account.
     */
    public function describeLaunchTemplateVersions(
        ?DescribeLaunchTemplateVersionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeLaunchTemplateVersionsResult
    {
        /** @var DescribeLaunchTemplateVersionsResult */
        return $this->executeOperation(
            DescribeLaunchTemplateVersionsOperation::instance(),
            $input ?? new DescribeLaunchTemplateVersionsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeLaunchTemplateVersions()}.
     *
     * @return Paginator<DescribeLaunchTemplateVersionsResult>
     */
    public function describeLaunchTemplateVersionsPaginated(
        ?DescribeLaunchTemplateVersionsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeLaunchTemplateVersionsOperation::instance(),
            $input ?? new DescribeLaunchTemplateVersionsRequest(),
            DescribeLaunchTemplateVersionsResult::class
        );
    }

    /**
     * Describes one or more launch templates.
     */
    public function describeLaunchTemplates(
        ?DescribeLaunchTemplatesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeLaunchTemplatesResult
    {
        /** @var DescribeLaunchTemplatesResult */
        return $this->executeOperation(
            DescribeLaunchTemplatesOperation::instance(),
            $input ?? new DescribeLaunchTemplatesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeLaunchTemplates()}.
     *
     * @return Paginator<DescribeLaunchTemplatesResult>
     */
    public function describeLaunchTemplatesPaginated(?DescribeLaunchTemplatesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeLaunchTemplatesOperation::instance(),
            $input ?? new DescribeLaunchTemplatesRequest(),
            DescribeLaunchTemplatesResult::class
        );
    }

    /**
     * Describes the associations between virtual interface groups and local gateway route tables.
     */
    public function describeLocalGatewayRouteTableVirtualInterfaceGroupAssociations(
        ?DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsResult
    {
        /** @var DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsResult */
        return $this->executeOperation(
            DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsOperation::instance(),
            $input ?? new DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeLocalGatewayRouteTableVirtualInterfaceGroupAssociations()}.
     *
     * @return Paginator<DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsResult>
     */
    public function describeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsPaginated(
        ?DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsOperation::instance(),
            $input ?? new DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsRequest(),
            DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsResult::class
        );
    }

    /**
     * Describes the specified associations between VPCs and local gateway route tables.
     */
    public function describeLocalGatewayRouteTableVpcAssociations(
        ?DescribeLocalGatewayRouteTableVpcAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeLocalGatewayRouteTableVpcAssociationsResult
    {
        /** @var DescribeLocalGatewayRouteTableVpcAssociationsResult */
        return $this->executeOperation(
            DescribeLocalGatewayRouteTableVpcAssociationsOperation::instance(),
            $input ?? new DescribeLocalGatewayRouteTableVpcAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeLocalGatewayRouteTableVpcAssociations()}.
     *
     * @return Paginator<DescribeLocalGatewayRouteTableVpcAssociationsResult>
     */
    public function describeLocalGatewayRouteTableVpcAssociationsPaginated(
        ?DescribeLocalGatewayRouteTableVpcAssociationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeLocalGatewayRouteTableVpcAssociationsOperation::instance(),
            $input ?? new DescribeLocalGatewayRouteTableVpcAssociationsRequest(),
            DescribeLocalGatewayRouteTableVpcAssociationsResult::class
        );
    }

    /**
     * Describes one or more local gateway route tables. By default, all local gateway route tables are described.
     * Alternatively, you can filter the results.
     */
    public function describeLocalGatewayRouteTables(
        ?DescribeLocalGatewayRouteTablesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeLocalGatewayRouteTablesResult
    {
        /** @var DescribeLocalGatewayRouteTablesResult */
        return $this->executeOperation(
            DescribeLocalGatewayRouteTablesOperation::instance(),
            $input ?? new DescribeLocalGatewayRouteTablesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeLocalGatewayRouteTables()}.
     *
     * @return Paginator<DescribeLocalGatewayRouteTablesResult>
     */
    public function describeLocalGatewayRouteTablesPaginated(
        ?DescribeLocalGatewayRouteTablesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeLocalGatewayRouteTablesOperation::instance(),
            $input ?? new DescribeLocalGatewayRouteTablesRequest(),
            DescribeLocalGatewayRouteTablesResult::class
        );
    }

    /**
     * Describes the specified local gateway virtual interface groups.
     */
    public function describeLocalGatewayVirtualInterfaceGroups(
        ?DescribeLocalGatewayVirtualInterfaceGroupsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeLocalGatewayVirtualInterfaceGroupsResult
    {
        /** @var DescribeLocalGatewayVirtualInterfaceGroupsResult */
        return $this->executeOperation(
            DescribeLocalGatewayVirtualInterfaceGroupsOperation::instance(),
            $input ?? new DescribeLocalGatewayVirtualInterfaceGroupsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeLocalGatewayVirtualInterfaceGroups()}.
     *
     * @return Paginator<DescribeLocalGatewayVirtualInterfaceGroupsResult>
     */
    public function describeLocalGatewayVirtualInterfaceGroupsPaginated(
        ?DescribeLocalGatewayVirtualInterfaceGroupsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeLocalGatewayVirtualInterfaceGroupsOperation::instance(),
            $input ?? new DescribeLocalGatewayVirtualInterfaceGroupsRequest(),
            DescribeLocalGatewayVirtualInterfaceGroupsResult::class
        );
    }

    /**
     * Describes the specified local gateway virtual interfaces.
     */
    public function describeLocalGatewayVirtualInterfaces(
        ?DescribeLocalGatewayVirtualInterfacesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeLocalGatewayVirtualInterfacesResult
    {
        /** @var DescribeLocalGatewayVirtualInterfacesResult */
        return $this->executeOperation(
            DescribeLocalGatewayVirtualInterfacesOperation::instance(),
            $input ?? new DescribeLocalGatewayVirtualInterfacesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeLocalGatewayVirtualInterfaces()}.
     *
     * @return Paginator<DescribeLocalGatewayVirtualInterfacesResult>
     */
    public function describeLocalGatewayVirtualInterfacesPaginated(
        ?DescribeLocalGatewayVirtualInterfacesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeLocalGatewayVirtualInterfacesOperation::instance(),
            $input ?? new DescribeLocalGatewayVirtualInterfacesRequest(),
            DescribeLocalGatewayVirtualInterfacesResult::class
        );
    }

    /**
     * Describes one or more local gateways. By default, all local gateways are described. Alternatively, you can filter the
     * results.
     */
    public function describeLocalGateways(
        ?DescribeLocalGatewaysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeLocalGatewaysResult
    {
        /** @var DescribeLocalGatewaysResult */
        return $this->executeOperation(
            DescribeLocalGatewaysOperation::instance(),
            $input ?? new DescribeLocalGatewaysRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeLocalGateways()}.
     *
     * @return Paginator<DescribeLocalGatewaysResult>
     */
    public function describeLocalGatewaysPaginated(?DescribeLocalGatewaysRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeLocalGatewaysOperation::instance(),
            $input ?? new DescribeLocalGatewaysRequest(),
            DescribeLocalGatewaysResult::class
        );
    }

    /**
     * Describes the lock status for a snapshot.
     */
    public function describeLockedSnapshots(
        ?DescribeLockedSnapshotsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeLockedSnapshotsResult
    {
        /** @var DescribeLockedSnapshotsResult */
        return $this->executeOperation(
            DescribeLockedSnapshotsOperation::instance(),
            $input ?? new DescribeLockedSnapshotsRequest(),
            $overrides
        );
    }

    /**
     * Describes the specified EC2 Mac Dedicated Host or all of your EC2 Mac Dedicated Hosts.
     */
    public function describeMacHosts(
        ?DescribeMacHostsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeMacHostsResult
    {
        /** @var DescribeMacHostsResult */
        return $this->executeOperation(
            DescribeMacHostsOperation::instance(),
            $input ?? new DescribeMacHostsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeMacHosts()}.
     *
     * @return Paginator<DescribeMacHostsResult>
     */
    public function describeMacHostsPaginated(?DescribeMacHostsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeMacHostsOperation::instance(),
            $input ?? new DescribeMacHostsRequest(),
            DescribeMacHostsResult::class
        );
    }

    /**
     * Describes a System Integrity Protection (SIP) modification task or volume ownership delegation task for an Amazon EC2
     * Mac instance. For more information, see Configure SIP for Amazon EC2 instances in the Amazon EC2 User Guide.
     */
    public function describeMacModificationTasks(
        ?DescribeMacModificationTasksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeMacModificationTasksResult
    {
        /** @var DescribeMacModificationTasksResult */
        return $this->executeOperation(
            DescribeMacModificationTasksOperation::instance(),
            $input ?? new DescribeMacModificationTasksRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeMacModificationTasks()}.
     *
     * @return Paginator<DescribeMacModificationTasksResult>
     */
    public function describeMacModificationTasksPaginated(?DescribeMacModificationTasksRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeMacModificationTasksOperation::instance(),
            $input ?? new DescribeMacModificationTasksRequest(),
            DescribeMacModificationTasksResult::class
        );
    }

    /**
     * Describes your managed prefix lists and any Amazon Web Services-managed prefix lists.
     */
    public function describeManagedPrefixLists(
        ?DescribeManagedPrefixListsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeManagedPrefixListsResult
    {
        /** @var DescribeManagedPrefixListsResult */
        return $this->executeOperation(
            DescribeManagedPrefixListsOperation::instance(),
            $input ?? new DescribeManagedPrefixListsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeManagedPrefixLists()}.
     *
     * @return Paginator<DescribeManagedPrefixListsResult>
     */
    public function describeManagedPrefixListsPaginated(?DescribeManagedPrefixListsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeManagedPrefixListsOperation::instance(),
            $input ?? new DescribeManagedPrefixListsRequest(),
            DescribeManagedPrefixListsResult::class
        );
    }

    /**
     * Describes the specified metric categories, or all of your metric categories. For more information, see Use metric
     * categories for additional metrics in the Amazon EC2 User Guide.
     */
    public function describeMetricCategories(
        ?DescribeMetricCategoriesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeMetricCategoriesResult
    {
        /** @var DescribeMetricCategoriesResult */
        return $this->executeOperation(
            DescribeMetricCategoriesOperation::instance(),
            $input ?? new DescribeMetricCategoriesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeMetricCategories()}.
     *
     * @return Paginator<DescribeMetricCategoriesResult>
     */
    public function describeMetricCategoriesPaginated(?DescribeMetricCategoriesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeMetricCategoriesOperation::instance(),
            $input ?? new DescribeMetricCategoriesRequest(),
            DescribeMetricCategoriesResult::class
        );
    }

    /**
     * This action is deprecated. Describes your Elastic IP addresses that are being moved from or being restored to the
     * EC2-Classic platform. This request does not return information about any other Elastic IP addresses in your account.
     */
    public function describeMovingAddresses(
        ?DescribeMovingAddressesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeMovingAddressesResult
    {
        /** @var DescribeMovingAddressesResult */
        return $this->executeOperation(
            DescribeMovingAddressesOperation::instance(),
            $input ?? new DescribeMovingAddressesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeMovingAddresses()}.
     *
     * @return Paginator<DescribeMovingAddressesResult>
     */
    public function describeMovingAddressesPaginated(?DescribeMovingAddressesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeMovingAddressesOperation::instance(),
            $input ?? new DescribeMovingAddressesRequest(),
            DescribeMovingAddressesResult::class
        );
    }

    /**
     * Describes your NAT gateways. The default is to describe all your NAT gateways. Alternatively, you can specify
     * specific NAT gateway IDs or filter the results to include only the NAT gateways that match specific criteria.
     */
    public function describeNatGateways(
        ?DescribeNatGatewaysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeNatGatewaysResult
    {
        /** @var DescribeNatGatewaysResult */
        return $this->executeOperation(
            DescribeNatGatewaysOperation::instance(),
            $input ?? new DescribeNatGatewaysRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeNatGateways()}.
     *
     * @return Paginator<DescribeNatGatewaysResult>
     */
    public function describeNatGatewaysPaginated(?DescribeNatGatewaysRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeNatGatewaysOperation::instance(),
            $input ?? new DescribeNatGatewaysRequest(),
            DescribeNatGatewaysResult::class
        );
    }

    /**
     * Wait until {@see self::describeNatGateways()} reports the NAT gateway as available.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeNatGateways()
     */
    public function waitUntilNatGatewayAvailable(
        DescribeNatGatewaysRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeNatGatewaysOperation::instance(),
            'NatGatewayAvailable',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeNatGateways()} reports the NAT gateway as deleted.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeNatGateways()
     */
    public function waitUntilNatGatewayDeleted(
        DescribeNatGatewaysRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeNatGatewaysOperation::instance(),
            'NatGatewayDeleted',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes your network ACLs. The default is to describe all your network ACLs. Alternatively, you can specify
     * specific network ACL IDs or filter the results to include only the network ACLs that match specific criteria. For
     * more information, see Network ACLs in the Amazon VPC User Guide.
     */
    public function describeNetworkAcls(
        ?DescribeNetworkAclsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeNetworkAclsResult
    {
        /** @var DescribeNetworkAclsResult */
        return $this->executeOperation(
            DescribeNetworkAclsOperation::instance(),
            $input ?? new DescribeNetworkAclsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeNetworkAcls()}.
     *
     * @return Paginator<DescribeNetworkAclsResult>
     */
    public function describeNetworkAclsPaginated(?DescribeNetworkAclsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeNetworkAclsOperation::instance(),
            $input ?? new DescribeNetworkAclsRequest(),
            DescribeNetworkAclsResult::class
        );
    }

    /**
     * Describes the specified Network Access Scope analyses.
     */
    public function describeNetworkInsightsAccessScopeAnalyses(
        ?DescribeNetworkInsightsAccessScopeAnalysesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeNetworkInsightsAccessScopeAnalysesResult
    {
        /** @var DescribeNetworkInsightsAccessScopeAnalysesResult */
        return $this->executeOperation(
            DescribeNetworkInsightsAccessScopeAnalysesOperation::instance(),
            $input ?? new DescribeNetworkInsightsAccessScopeAnalysesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeNetworkInsightsAccessScopeAnalyses()}.
     *
     * @return Paginator<DescribeNetworkInsightsAccessScopeAnalysesResult>
     */
    public function describeNetworkInsightsAccessScopeAnalysesPaginated(
        ?DescribeNetworkInsightsAccessScopeAnalysesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeNetworkInsightsAccessScopeAnalysesOperation::instance(),
            $input ?? new DescribeNetworkInsightsAccessScopeAnalysesRequest(),
            DescribeNetworkInsightsAccessScopeAnalysesResult::class
        );
    }

    /**
     * Describes the specified Network Access Scopes.
     */
    public function describeNetworkInsightsAccessScopes(
        ?DescribeNetworkInsightsAccessScopesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeNetworkInsightsAccessScopesResult
    {
        /** @var DescribeNetworkInsightsAccessScopesResult */
        return $this->executeOperation(
            DescribeNetworkInsightsAccessScopesOperation::instance(),
            $input ?? new DescribeNetworkInsightsAccessScopesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeNetworkInsightsAccessScopes()}.
     *
     * @return Paginator<DescribeNetworkInsightsAccessScopesResult>
     */
    public function describeNetworkInsightsAccessScopesPaginated(
        ?DescribeNetworkInsightsAccessScopesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeNetworkInsightsAccessScopesOperation::instance(),
            $input ?? new DescribeNetworkInsightsAccessScopesRequest(),
            DescribeNetworkInsightsAccessScopesResult::class
        );
    }

    /**
     * Describes one or more of your network insights analyses.
     */
    public function describeNetworkInsightsAnalyses(
        ?DescribeNetworkInsightsAnalysesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeNetworkInsightsAnalysesResult
    {
        /** @var DescribeNetworkInsightsAnalysesResult */
        return $this->executeOperation(
            DescribeNetworkInsightsAnalysesOperation::instance(),
            $input ?? new DescribeNetworkInsightsAnalysesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeNetworkInsightsAnalyses()}.
     *
     * @return Paginator<DescribeNetworkInsightsAnalysesResult>
     */
    public function describeNetworkInsightsAnalysesPaginated(
        ?DescribeNetworkInsightsAnalysesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeNetworkInsightsAnalysesOperation::instance(),
            $input ?? new DescribeNetworkInsightsAnalysesRequest(),
            DescribeNetworkInsightsAnalysesResult::class
        );
    }

    /**
     * Describes one or more of your paths.
     */
    public function describeNetworkInsightsPaths(
        ?DescribeNetworkInsightsPathsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeNetworkInsightsPathsResult
    {
        /** @var DescribeNetworkInsightsPathsResult */
        return $this->executeOperation(
            DescribeNetworkInsightsPathsOperation::instance(),
            $input ?? new DescribeNetworkInsightsPathsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeNetworkInsightsPaths()}.
     *
     * @return Paginator<DescribeNetworkInsightsPathsResult>
     */
    public function describeNetworkInsightsPathsPaginated(?DescribeNetworkInsightsPathsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeNetworkInsightsPathsOperation::instance(),
            $input ?? new DescribeNetworkInsightsPathsRequest(),
            DescribeNetworkInsightsPathsResult::class
        );
    }

    /**
     * Describes a network interface attribute. You can specify only one attribute at a time.
     */
    public function describeNetworkInterfaceAttribute(
        DescribeNetworkInterfaceAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeNetworkInterfaceAttributeResult
    {
        /** @var DescribeNetworkInterfaceAttributeResult */
        return $this->executeOperation(
            DescribeNetworkInterfaceAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the permissions for your network interfaces.
     */
    public function describeNetworkInterfacePermissions(
        ?DescribeNetworkInterfacePermissionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeNetworkInterfacePermissionsResult
    {
        /** @var DescribeNetworkInterfacePermissionsResult */
        return $this->executeOperation(
            DescribeNetworkInterfacePermissionsOperation::instance(),
            $input ?? new DescribeNetworkInterfacePermissionsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeNetworkInterfacePermissions()}.
     *
     * @return Paginator<DescribeNetworkInterfacePermissionsResult>
     */
    public function describeNetworkInterfacePermissionsPaginated(
        ?DescribeNetworkInterfacePermissionsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeNetworkInterfacePermissionsOperation::instance(),
            $input ?? new DescribeNetworkInterfacePermissionsRequest(),
            DescribeNetworkInterfacePermissionsResult::class
        );
    }

    /**
     * Describes the specified network interfaces or all your network interfaces. If you have a large number of network
     * interfaces, the operation fails unless you use pagination or one of the following filters: attachment.instance-id,
     * group-id, mac-address, private-dns-name, private-ip-address, subnet-id, or vpc-id. We strongly recommend using only
     * paginated requests. Unpaginated requests are susceptible to throttling and timeouts.
     */
    public function describeNetworkInterfaces(
        ?DescribeNetworkInterfacesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeNetworkInterfacesResult
    {
        /** @var DescribeNetworkInterfacesResult */
        return $this->executeOperation(
            DescribeNetworkInterfacesOperation::instance(),
            $input ?? new DescribeNetworkInterfacesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeNetworkInterfaces()}.
     *
     * @return Paginator<DescribeNetworkInterfacesResult>
     */
    public function describeNetworkInterfacesPaginated(?DescribeNetworkInterfacesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeNetworkInterfacesOperation::instance(),
            $input ?? new DescribeNetworkInterfacesRequest(),
            DescribeNetworkInterfacesResult::class
        );
    }

    /**
     * Wait until {@see self::describeNetworkInterfaces()} reports the network interface as available.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeNetworkInterfaces()
     */
    public function waitUntilNetworkInterfaceAvailable(
        DescribeNetworkInterfacesRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeNetworkInterfacesOperation::instance(),
            'NetworkInterfaceAvailable',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes one or more of your flex cost allocation policies. We recommend using pagination to ensure that the
     * operation returns quickly and successfully.
     */
    public function describeNetworkingFlexCostAllocationPolicies(
        ?DescribeNetworkingFlexCostAllocationPoliciesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeNetworkingFlexCostAllocationPoliciesResult
    {
        /** @var DescribeNetworkingFlexCostAllocationPoliciesResult */
        return $this->executeOperation(
            DescribeNetworkingFlexCostAllocationPoliciesOperation::instance(),
            $input ?? new DescribeNetworkingFlexCostAllocationPoliciesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeNetworkingFlexCostAllocationPolicies()}.
     *
     * @return Paginator<DescribeNetworkingFlexCostAllocationPoliciesResult>
     */
    public function describeNetworkingFlexCostAllocationPoliciesPaginated(
        ?DescribeNetworkingFlexCostAllocationPoliciesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeNetworkingFlexCostAllocationPoliciesOperation::instance(),
            $input ?? new DescribeNetworkingFlexCostAllocationPoliciesRequest(),
            DescribeNetworkingFlexCostAllocationPoliciesResult::class
        );
    }

    /**
     * Describes the associations between your flex cost allocation policies and network resources. We recommend using
     * pagination to ensure that the operation returns quickly and successfully.
     */
    public function describeNetworkingFlexCostAllocationPolicyAssociations(
        ?DescribeNetworkingFlexCostAllocationPolicyAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeNetworkingFlexCostAllocationPolicyAssociationsResult
    {
        /** @var DescribeNetworkingFlexCostAllocationPolicyAssociationsResult */
        return $this->executeOperation(
            DescribeNetworkingFlexCostAllocationPolicyAssociationsOperation::instance(),
            $input ?? new DescribeNetworkingFlexCostAllocationPolicyAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeNetworkingFlexCostAllocationPolicyAssociations()}.
     *
     * @return Paginator<DescribeNetworkingFlexCostAllocationPolicyAssociationsResult>
     */
    public function describeNetworkingFlexCostAllocationPolicyAssociationsPaginated(
        ?DescribeNetworkingFlexCostAllocationPolicyAssociationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeNetworkingFlexCostAllocationPolicyAssociationsOperation::instance(),
            $input ?? new DescribeNetworkingFlexCostAllocationPolicyAssociationsRequest(),
            DescribeNetworkingFlexCostAllocationPolicyAssociationsResult::class
        );
    }

    /**
     * Describes the Outposts link aggregation groups (LAGs). LAGs are only available for second-generation Outposts racks
     * at this time.
     */
    public function describeOutpostLags(
        ?DescribeOutpostLagsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeOutpostLagsResult
    {
        /** @var DescribeOutpostLagsResult */
        return $this->executeOperation(
            DescribeOutpostLagsOperation::instance(),
            $input ?? new DescribeOutpostLagsRequest(),
            $overrides
        );
    }

    /**
     * Describes the specified placement groups or all of your placement groups. To describe a specific placement group that
     * is shared with your account, you must specify the ID of the placement group using the GroupId parameter. Specifying
     * the name of a shared placement group using the GroupNames parameter will result in an error. For more information,
     * see Placement groups in the Amazon EC2 User Guide.
     */
    public function describePlacementGroups(
        ?DescribePlacementGroupsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribePlacementGroupsResult
    {
        /** @var DescribePlacementGroupsResult */
        return $this->executeOperation(
            DescribePlacementGroupsOperation::instance(),
            $input ?? new DescribePlacementGroupsRequest(),
            $overrides
        );
    }

    /**
     * Describes available Amazon Web Services services in a prefix list format, which includes the prefix list name and
     * prefix list ID of the service and the IP address range for the service.
     */
    public function describePrefixLists(
        ?DescribePrefixListsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribePrefixListsResult
    {
        /** @var DescribePrefixListsResult */
        return $this->executeOperation(
            DescribePrefixListsOperation::instance(),
            $input ?? new DescribePrefixListsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describePrefixLists()}.
     *
     * @return Paginator<DescribePrefixListsResult>
     */
    public function describePrefixListsPaginated(?DescribePrefixListsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribePrefixListsOperation::instance(),
            $input ?? new DescribePrefixListsRequest(),
            DescribePrefixListsResult::class
        );
    }

    /**
     * Describes the ID format settings for the root user and all IAM roles and IAM users that have explicitly specified a
     * longer ID (17-character ID) preference. By default, all IAM roles and IAM users default to the same ID settings as
     * the root user, unless they explicitly override the settings. This request is useful for identifying those IAM users
     * and IAM roles that have overridden the default ID settings. The following resource types support longer IDs: bundle |
     * conversion-task | customer-gateway | dhcp-options | elastic-ip-allocation | elastic-ip-association | export-task |
     * flow-log | image | import-task | instance | internet-gateway | network-acl | network-acl-association |
     * network-interface | network-interface-attachment | prefix-list | reservation | route-table | route-table-association
     * | security-group | snapshot | subnet | subnet-cidr-block-association | volume | vpc | vpc-cidr-block-association |
     * vpc-endpoint | vpc-peering-connection | vpn-connection | vpn-gateway.
     */
    public function describePrincipalIdFormat(
        ?DescribePrincipalIdFormatRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribePrincipalIdFormatResult
    {
        /** @var DescribePrincipalIdFormatResult */
        return $this->executeOperation(
            DescribePrincipalIdFormatOperation::instance(),
            $input ?? new DescribePrincipalIdFormatRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describePrincipalIdFormat()}.
     *
     * @return Paginator<DescribePrincipalIdFormatResult>
     */
    public function describePrincipalIdFormatPaginated(?DescribePrincipalIdFormatRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribePrincipalIdFormatOperation::instance(),
            $input ?? new DescribePrincipalIdFormatRequest(),
            DescribePrincipalIdFormatResult::class
        );
    }

    /**
     * Describes the specified IPv4 address pools.
     */
    public function describePublicIpv4Pools(
        ?DescribePublicIpv4PoolsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribePublicIpv4PoolsResult
    {
        /** @var DescribePublicIpv4PoolsResult */
        return $this->executeOperation(
            DescribePublicIpv4PoolsOperation::instance(),
            $input ?? new DescribePublicIpv4PoolsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describePublicIpv4Pools()}.
     *
     * @return Paginator<DescribePublicIpv4PoolsResult>
     */
    public function describePublicIpv4PoolsPaginated(?DescribePublicIpv4PoolsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribePublicIpv4PoolsOperation::instance(),
            $input ?? new DescribePublicIpv4PoolsRequest(),
            DescribePublicIpv4PoolsResult::class
        );
    }

    /**
     * Describes the Regions that are enabled for your account, or all Regions. For a list of the Regions supported by
     * Amazon EC2, see Amazon EC2 service endpoints. For information about enabling and disabling Regions for your account,
     * see Specify which Amazon Web Services Regions your account can use in the Amazon Web Services Account Management
     * Reference Guide. The order of the elements in the response, including those within nested structures, might vary.
     * Applications should not assume the elements appear in a particular order.
     */
    public function describeRegions(
        ?DescribeRegionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeRegionsResult
    {
        /** @var DescribeRegionsResult */
        return $this->executeOperation(
            DescribeRegionsOperation::instance(),
            $input ?? new DescribeRegionsRequest(),
            $overrides
        );
    }

    /**
     * Describes a root volume replacement task. For more information, see Replace a root volume in the Amazon EC2 User
     * Guide.
     */
    public function describeReplaceRootVolumeTasks(
        ?DescribeReplaceRootVolumeTasksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeReplaceRootVolumeTasksResult
    {
        /** @var DescribeReplaceRootVolumeTasksResult */
        return $this->executeOperation(
            DescribeReplaceRootVolumeTasksOperation::instance(),
            $input ?? new DescribeReplaceRootVolumeTasksRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeReplaceRootVolumeTasks()}.
     *
     * @return Paginator<DescribeReplaceRootVolumeTasksResult>
     */
    public function describeReplaceRootVolumeTasksPaginated(
        ?DescribeReplaceRootVolumeTasksRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeReplaceRootVolumeTasksOperation::instance(),
            $input ?? new DescribeReplaceRootVolumeTasksRequest(),
            DescribeReplaceRootVolumeTasksResult::class
        );
    }

    /**
     * Describes one or more of the Reserved Instances that you purchased. For more information about Reserved Instances,
     * see Reserved Instances in the Amazon EC2 User Guide. The order of the elements in the response, including those
     * within nested structures, might vary. Applications should not assume the elements appear in a particular order.
     */
    public function describeReservedInstances(
        ?DescribeReservedInstancesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeReservedInstancesResult
    {
        /** @var DescribeReservedInstancesResult */
        return $this->executeOperation(
            DescribeReservedInstancesOperation::instance(),
            $input ?? new DescribeReservedInstancesRequest(),
            $overrides
        );
    }

    /**
     * Describes your account's Reserved Instance listings in the Reserved Instance Marketplace. The Reserved Instance
     * Marketplace matches sellers who want to resell Reserved Instance capacity that they no longer need with buyers who
     * want to purchase additional capacity. Reserved Instances bought and sold through the Reserved Instance Marketplace
     * work like any other Reserved Instances. As a seller, you choose to list some or all of your Reserved Instances, and
     * you specify the upfront price to receive for them. Your Reserved Instances are then listed in the Reserved Instance
     * Marketplace and are available for purchase. As a buyer, you specify the configuration of the Reserved Instance to
     * purchase, and the Marketplace matches what you're searching for with what's available. The Marketplace first sells
     * the lowest priced Reserved Instances to you, and continues to sell available Reserved Instance listings to you until
     * your demand is met. You are charged based on the total price of all of the listings that you purchase. For more
     * information, see Sell in the Reserved Instance Marketplace in the Amazon EC2 User Guide. The order of the elements in
     * the response, including those within nested structures, might vary. Applications should not assume the elements
     * appear in a particular order.
     */
    public function describeReservedInstancesListings(
        ?DescribeReservedInstancesListingsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeReservedInstancesListingsResult
    {
        /** @var DescribeReservedInstancesListingsResult */
        return $this->executeOperation(
            DescribeReservedInstancesListingsOperation::instance(),
            $input ?? new DescribeReservedInstancesListingsRequest(),
            $overrides
        );
    }

    /**
     * Describes the modifications made to your Reserved Instances. If no parameter is specified, information about all your
     * Reserved Instances modification requests is returned. If a modification ID is specified, only information about the
     * specific modification is returned. For more information, see Modify Reserved Instances in the Amazon EC2 User Guide.
     * The order of the elements in the response, including those within nested structures, might vary. Applications should
     * not assume the elements appear in a particular order.
     */
    public function describeReservedInstancesModifications(
        ?DescribeReservedInstancesModificationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeReservedInstancesModificationsResult
    {
        /** @var DescribeReservedInstancesModificationsResult */
        return $this->executeOperation(
            DescribeReservedInstancesModificationsOperation::instance(),
            $input ?? new DescribeReservedInstancesModificationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeReservedInstancesModifications()}.
     *
     * @return Paginator<DescribeReservedInstancesModificationsResult>
     */
    public function describeReservedInstancesModificationsPaginated(
        ?DescribeReservedInstancesModificationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeReservedInstancesModificationsOperation::instance(),
            $input ?? new DescribeReservedInstancesModificationsRequest(),
            DescribeReservedInstancesModificationsResult::class
        );
    }

    /**
     * Describes Reserved Instance offerings that are available for purchase. With Reserved Instances, you purchase the
     * right to launch instances for a period of time. During that time period, you do not receive insufficient capacity
     * errors, and you pay a lower usage rate than the rate charged for On-Demand instances for the actual time used. If you
     * have listed your own Reserved Instances for sale in the Reserved Instance Marketplace, they will be excluded from
     * these results. This is to ensure that you do not purchase your own Reserved Instances. For more information, see Sell
     * in the Reserved Instance Marketplace in the Amazon EC2 User Guide. The order of the elements in the response,
     * including those within nested structures, might vary. Applications should not assume the elements appear in a
     * particular order.
     */
    public function describeReservedInstancesOfferings(
        ?DescribeReservedInstancesOfferingsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeReservedInstancesOfferingsResult
    {
        /** @var DescribeReservedInstancesOfferingsResult */
        return $this->executeOperation(
            DescribeReservedInstancesOfferingsOperation::instance(),
            $input ?? new DescribeReservedInstancesOfferingsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeReservedInstancesOfferings()}.
     *
     * @return Paginator<DescribeReservedInstancesOfferingsResult>
     */
    public function describeReservedInstancesOfferingsPaginated(
        ?DescribeReservedInstancesOfferingsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeReservedInstancesOfferingsOperation::instance(),
            $input ?? new DescribeReservedInstancesOfferingsRequest(),
            DescribeReservedInstancesOfferingsResult::class
        );
    }

    /**
     * Describes one or more route server endpoints. A route server endpoint is an Amazon Web Services-managed component
     * inside a subnet that facilitates BGP (Border Gateway Protocol) connections between your route server and your BGP
     * peers. For more information see Dynamic routing in your VPC with VPC Route Server in the Amazon VPC User Guide.
     */
    public function describeRouteServerEndpoints(
        ?DescribeRouteServerEndpointsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeRouteServerEndpointsResult
    {
        /** @var DescribeRouteServerEndpointsResult */
        return $this->executeOperation(
            DescribeRouteServerEndpointsOperation::instance(),
            $input ?? new DescribeRouteServerEndpointsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeRouteServerEndpoints()}.
     *
     * @return Paginator<DescribeRouteServerEndpointsResult>
     */
    public function describeRouteServerEndpointsPaginated(?DescribeRouteServerEndpointsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeRouteServerEndpointsOperation::instance(),
            $input ?? new DescribeRouteServerEndpointsRequest(),
            DescribeRouteServerEndpointsResult::class
        );
    }

    /**
     * Describes one or more route server peers. A route server peer is a session between a route server endpoint and the
     * device deployed in Amazon Web Services (such as a firewall appliance or other network security function running on an
     * EC2 instance). The device must meet these requirements: Have an elastic network interface in the VPC Support BGP
     * (Border Gateway Protocol) Can initiate BGP sessions For more information see Dynamic routing in your VPC with VPC
     * Route Server in the Amazon VPC User Guide.
     */
    public function describeRouteServerPeers(
        ?DescribeRouteServerPeersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeRouteServerPeersResult
    {
        /** @var DescribeRouteServerPeersResult */
        return $this->executeOperation(
            DescribeRouteServerPeersOperation::instance(),
            $input ?? new DescribeRouteServerPeersRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeRouteServerPeers()}.
     *
     * @return Paginator<DescribeRouteServerPeersResult>
     */
    public function describeRouteServerPeersPaginated(?DescribeRouteServerPeersRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeRouteServerPeersOperation::instance(),
            $input ?? new DescribeRouteServerPeersRequest(),
            DescribeRouteServerPeersResult::class
        );
    }

    /**
     * Describes one or more route servers. Amazon VPC Route Server simplifies routing for traffic between workloads that
     * are deployed within a VPC and its internet gateways. With this feature, VPC Route Server dynamically updates VPC and
     * internet gateway route tables with your preferred IPv4 or IPv6 routes to achieve routing fault tolerance for those
     * workloads. This enables you to automatically reroute traffic within a VPC, which increases the manageability of VPC
     * routing and interoperability with third-party workloads. Route server supports the follow route table types: VPC
     * route tables not associated with subnets Subnet route tables Internet gateway route tables Route server does not
     * support route tables associated with virtual private gateways. To propagate routes into a transit gateway route
     * table, use Transit Gateway Connect. For more information see Dynamic routing in your VPC with VPC Route Server in the
     * Amazon VPC User Guide.
     */
    public function describeRouteServers(
        ?DescribeRouteServersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeRouteServersResult
    {
        /** @var DescribeRouteServersResult */
        return $this->executeOperation(
            DescribeRouteServersOperation::instance(),
            $input ?? new DescribeRouteServersRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeRouteServers()}.
     *
     * @return Paginator<DescribeRouteServersResult>
     */
    public function describeRouteServersPaginated(?DescribeRouteServersRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeRouteServersOperation::instance(),
            $input ?? new DescribeRouteServersRequest(),
            DescribeRouteServersResult::class
        );
    }

    /**
     * Describes your route tables. The default is to describe all your route tables. Alternatively, you can specify
     * specific route table IDs or filter the results to include only the route tables that match specific criteria. Each
     * subnet in your VPC must be associated with a route table. If a subnet is not explicitly associated with any route
     * table, it is implicitly associated with the main route table. This command does not return the subnet ID for implicit
     * associations. For more information, see Route tables in the Amazon VPC User Guide.
     */
    public function describeRouteTables(
        ?DescribeRouteTablesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeRouteTablesResult
    {
        /** @var DescribeRouteTablesResult */
        return $this->executeOperation(
            DescribeRouteTablesOperation::instance(),
            $input ?? new DescribeRouteTablesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeRouteTables()}.
     *
     * @return Paginator<DescribeRouteTablesResult>
     */
    public function describeRouteTablesPaginated(?DescribeRouteTablesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeRouteTablesOperation::instance(),
            $input ?? new DescribeRouteTablesRequest(),
            DescribeRouteTablesResult::class
        );
    }

    /**
     * Finds available schedules that meet the specified criteria. You can search for an available schedule no more than 3
     * months in advance. You must meet the minimum required duration of 1,200 hours per year. For example, the minimum
     * daily schedule is 4 hours, the minimum weekly schedule is 24 hours, and the minimum monthly schedule is 100 hours.
     * After you find a schedule that meets your needs, call PurchaseScheduledInstances to purchase Scheduled Instances with
     * that schedule.
     */
    public function describeScheduledInstanceAvailability(
        DescribeScheduledInstanceAvailabilityRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeScheduledInstanceAvailabilityResult
    {
        /** @var DescribeScheduledInstanceAvailabilityResult */
        return $this->executeOperation(
            DescribeScheduledInstanceAvailabilityOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeScheduledInstanceAvailability()}.
     *
     * @return Paginator<DescribeScheduledInstanceAvailabilityResult>
     */
    public function describeScheduledInstanceAvailabilityPaginated(
        DescribeScheduledInstanceAvailabilityRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            DescribeScheduledInstanceAvailabilityOperation::instance(),
            $input,
            DescribeScheduledInstanceAvailabilityResult::class
        );
    }

    /**
     * Describes the specified Scheduled Instances or all your Scheduled Instances.
     */
    public function describeScheduledInstances(
        ?DescribeScheduledInstancesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeScheduledInstancesResult
    {
        /** @var DescribeScheduledInstancesResult */
        return $this->executeOperation(
            DescribeScheduledInstancesOperation::instance(),
            $input ?? new DescribeScheduledInstancesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeScheduledInstances()}.
     *
     * @return Paginator<DescribeScheduledInstancesResult>
     */
    public function describeScheduledInstancesPaginated(?DescribeScheduledInstancesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeScheduledInstancesOperation::instance(),
            $input ?? new DescribeScheduledInstancesRequest(),
            DescribeScheduledInstancesResult::class
        );
    }

    /**
     * Describes one or more of your secondary interfaces.
     */
    public function describeSecondaryInterfaces(
        ?DescribeSecondaryInterfacesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSecondaryInterfacesResult
    {
        /** @var DescribeSecondaryInterfacesResult */
        return $this->executeOperation(
            DescribeSecondaryInterfacesOperation::instance(),
            $input ?? new DescribeSecondaryInterfacesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSecondaryInterfaces()}.
     *
     * @return Paginator<DescribeSecondaryInterfacesResult>
     */
    public function describeSecondaryInterfacesPaginated(?DescribeSecondaryInterfacesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeSecondaryInterfacesOperation::instance(),
            $input ?? new DescribeSecondaryInterfacesRequest(),
            DescribeSecondaryInterfacesResult::class
        );
    }

    /**
     * Describes one or more secondary networks.
     */
    public function describeSecondaryNetworks(
        ?DescribeSecondaryNetworksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSecondaryNetworksResult
    {
        /** @var DescribeSecondaryNetworksResult */
        return $this->executeOperation(
            DescribeSecondaryNetworksOperation::instance(),
            $input ?? new DescribeSecondaryNetworksRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSecondaryNetworks()}.
     *
     * @return Paginator<DescribeSecondaryNetworksResult>
     */
    public function describeSecondaryNetworksPaginated(?DescribeSecondaryNetworksRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeSecondaryNetworksOperation::instance(),
            $input ?? new DescribeSecondaryNetworksRequest(),
            DescribeSecondaryNetworksResult::class
        );
    }

    /**
     * Wait until {@see self::describeSecondaryNetworks()} reports the secondary network creation as complete.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeSecondaryNetworks()
     */
    public function waitUntilSecondaryNetworkCreateComplete(
        DescribeSecondaryNetworksRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeSecondaryNetworksOperation::instance(),
            'SecondaryNetworkCreateComplete',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeSecondaryNetworks()} reports the secondary network deletion as complete.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeSecondaryNetworks()
     */
    public function waitUntilSecondaryNetworkDeleteComplete(
        DescribeSecondaryNetworksRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeSecondaryNetworksOperation::instance(),
            'SecondaryNetworkDeleteComplete',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes one or more of your secondary subnets.
     */
    public function describeSecondarySubnets(
        ?DescribeSecondarySubnetsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSecondarySubnetsResult
    {
        /** @var DescribeSecondarySubnetsResult */
        return $this->executeOperation(
            DescribeSecondarySubnetsOperation::instance(),
            $input ?? new DescribeSecondarySubnetsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSecondarySubnets()}.
     *
     * @return Paginator<DescribeSecondarySubnetsResult>
     */
    public function describeSecondarySubnetsPaginated(?DescribeSecondarySubnetsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeSecondarySubnetsOperation::instance(),
            $input ?? new DescribeSecondarySubnetsRequest(),
            DescribeSecondarySubnetsResult::class
        );
    }

    /**
     * Wait until {@see self::describeSecondarySubnets()} reports the secondary subnet creation as complete.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeSecondarySubnets()
     */
    public function waitUntilSecondarySubnetCreateComplete(
        DescribeSecondarySubnetsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeSecondarySubnetsOperation::instance(),
            'SecondarySubnetCreateComplete',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeSecondarySubnets()} reports the secondary subnet deletion as complete.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeSecondarySubnets()
     */
    public function waitUntilSecondarySubnetDeleteComplete(
        DescribeSecondarySubnetsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeSecondarySubnetsOperation::instance(),
            'SecondarySubnetDeleteComplete',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes the VPCs on the other side of a VPC peering or Transit Gateway connection that are referencing the security
     * groups you've specified in this request.
     */
    public function describeSecurityGroupReferences(
        DescribeSecurityGroupReferencesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSecurityGroupReferencesResult
    {
        /** @var DescribeSecurityGroupReferencesResult */
        return $this->executeOperation(
            DescribeSecurityGroupReferencesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes one or more of your security group rules.
     */
    public function describeSecurityGroupRules(
        ?DescribeSecurityGroupRulesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSecurityGroupRulesResult
    {
        /** @var DescribeSecurityGroupRulesResult */
        return $this->executeOperation(
            DescribeSecurityGroupRulesOperation::instance(),
            $input ?? new DescribeSecurityGroupRulesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSecurityGroupRules()}.
     *
     * @return Paginator<DescribeSecurityGroupRulesResult>
     */
    public function describeSecurityGroupRulesPaginated(?DescribeSecurityGroupRulesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeSecurityGroupRulesOperation::instance(),
            $input ?? new DescribeSecurityGroupRulesRequest(),
            DescribeSecurityGroupRulesResult::class
        );
    }

    /**
     * Describes security group VPC associations made with AssociateSecurityGroupVpc.
     */
    public function describeSecurityGroupVpcAssociations(
        ?DescribeSecurityGroupVpcAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSecurityGroupVpcAssociationsResult
    {
        /** @var DescribeSecurityGroupVpcAssociationsResult */
        return $this->executeOperation(
            DescribeSecurityGroupVpcAssociationsOperation::instance(),
            $input ?? new DescribeSecurityGroupVpcAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSecurityGroupVpcAssociations()}.
     *
     * @return Paginator<DescribeSecurityGroupVpcAssociationsResult>
     */
    public function describeSecurityGroupVpcAssociationsPaginated(
        ?DescribeSecurityGroupVpcAssociationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeSecurityGroupVpcAssociationsOperation::instance(),
            $input ?? new DescribeSecurityGroupVpcAssociationsRequest(),
            DescribeSecurityGroupVpcAssociationsResult::class
        );
    }

    /**
     * Wait until {@see self::describeSecurityGroupVpcAssociations()} reports the security group VPC association as
     * associated.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeSecurityGroupVpcAssociations()
     */
    public function waitUntilSecurityGroupVpcAssociationAssociated(
        DescribeSecurityGroupVpcAssociationsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeSecurityGroupVpcAssociationsOperation::instance(),
            'SecurityGroupVpcAssociationAssociated',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeSecurityGroupVpcAssociations()} reports the security group VPC association as
     * disassociated.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeSecurityGroupVpcAssociations()
     */
    public function waitUntilSecurityGroupVpcAssociationDisassociated(
        DescribeSecurityGroupVpcAssociationsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeSecurityGroupVpcAssociationsOperation::instance(),
            'SecurityGroupVpcAssociationDisassociated',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes the specified security groups or all of your security groups.
     */
    public function describeSecurityGroups(
        ?DescribeSecurityGroupsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSecurityGroupsResult
    {
        /** @var DescribeSecurityGroupsResult */
        return $this->executeOperation(
            DescribeSecurityGroupsOperation::instance(),
            $input ?? new DescribeSecurityGroupsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSecurityGroups()}.
     *
     * @return Paginator<DescribeSecurityGroupsResult>
     */
    public function describeSecurityGroupsPaginated(?DescribeSecurityGroupsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeSecurityGroupsOperation::instance(),
            $input ?? new DescribeSecurityGroupsRequest(),
            DescribeSecurityGroupsResult::class
        );
    }

    /**
     * Wait until {@see self::describeSecurityGroups()} reports the security group as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeSecurityGroups()
     */
    public function waitUntilSecurityGroupExists(
        DescribeSecurityGroupsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeSecurityGroupsOperation::instance(),
            'SecurityGroupExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes the Outpost service link virtual interfaces.
     */
    public function describeServiceLinkVirtualInterfaces(
        ?DescribeServiceLinkVirtualInterfacesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeServiceLinkVirtualInterfacesResult
    {
        /** @var DescribeServiceLinkVirtualInterfacesResult */
        return $this->executeOperation(
            DescribeServiceLinkVirtualInterfacesOperation::instance(),
            $input ?? new DescribeServiceLinkVirtualInterfacesRequest(),
            $overrides
        );
    }

    /**
     * Describes the specified attribute of the specified snapshot. You can specify only one attribute at a time. For more
     * information about EBS snapshots, see Amazon EBS snapshots in the Amazon EBS User Guide.
     */
    public function describeSnapshotAttribute(
        DescribeSnapshotAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSnapshotAttributeResult
    {
        /** @var DescribeSnapshotAttributeResult */
        return $this->executeOperation(
            DescribeSnapshotAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the storage tier status of one or more Amazon EBS snapshots.
     */
    public function describeSnapshotTierStatus(
        ?DescribeSnapshotTierStatusRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSnapshotTierStatusResult
    {
        /** @var DescribeSnapshotTierStatusResult */
        return $this->executeOperation(
            DescribeSnapshotTierStatusOperation::instance(),
            $input ?? new DescribeSnapshotTierStatusRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSnapshotTierStatus()}.
     *
     * @return Paginator<DescribeSnapshotTierStatusResult>
     */
    public function describeSnapshotTierStatusPaginated(?DescribeSnapshotTierStatusRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeSnapshotTierStatusOperation::instance(),
            $input ?? new DescribeSnapshotTierStatusRequest(),
            DescribeSnapshotTierStatusResult::class
        );
    }

    /**
     * Describes the specified EBS snapshots available to you or all of the EBS snapshots available to you. The snapshots
     * available to you include public snapshots, private snapshots that you own, and private snapshots owned by other
     * Amazon Web Services accounts for which you have explicit create volume permissions. The create volume permissions
     * fall into the following categories: public: The owner of the snapshot granted create volume permissions for the
     * snapshot to the all group. All Amazon Web Services accounts have create volume permissions for these snapshots.
     * explicit: The owner of the snapshot granted create volume permissions to a specific Amazon Web Services account.
     * implicit: An Amazon Web Services account has implicit create volume permissions for all snapshots it owns. The list
     * of snapshots returned can be filtered by specifying snapshot IDs, snapshot owners, or Amazon Web Services accounts
     * with create volume permissions. If no options are specified, Amazon EC2 returns all snapshots for which you have
     * create volume permissions. If you specify one or more snapshot IDs, only snapshots that have the specified IDs are
     * returned. If you specify an invalid snapshot ID, an error is returned. If you specify a snapshot ID for which you do
     * not have access, it is not included in the returned results. If you specify one or more snapshot owners using the
     * OwnerIds option, only snapshots from the specified owners and for which you have access are returned. The results can
     * include the Amazon Web Services account IDs of the specified owners, amazon for snapshots owned by Amazon, or self
     * for snapshots that you own. If you specify a list of restorable users, only snapshots with create snapshot
     * permissions for those users are returned. You can specify Amazon Web Services account IDs (if you own the snapshots),
     * self for snapshots for which you own or have explicit permissions, or all for public snapshots. If you are describing
     * a long list of snapshots, we recommend that you paginate the output to make the list more manageable. For more
     * information, see Pagination. For more information about EBS snapshots, see Amazon EBS snapshots in the Amazon EBS
     * User Guide. We strongly recommend using only paginated requests. Unpaginated requests are susceptible to throttling
     * and timeouts.
     */
    public function describeSnapshots(
        ?DescribeSnapshotsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSnapshotsResult
    {
        /** @var DescribeSnapshotsResult */
        return $this->executeOperation(
            DescribeSnapshotsOperation::instance(),
            $input ?? new DescribeSnapshotsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSnapshots()}.
     *
     * @return Paginator<DescribeSnapshotsResult>
     */
    public function describeSnapshotsPaginated(?DescribeSnapshotsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeSnapshotsOperation::instance(),
            $input ?? new DescribeSnapshotsRequest(),
            DescribeSnapshotsResult::class
        );
    }

    /**
     * Wait until {@see self::describeSnapshots()} reports the snapshot as completed.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeSnapshots()
     */
    public function waitUntilSnapshotCompleted(
        DescribeSnapshotsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeSnapshotsOperation::instance(),
            'SnapshotCompleted',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes the data feed for Spot Instances. For more information, see Spot Instance data feed in the Amazon EC2 User
     * Guide.
     */
    public function describeSpotDatafeedSubscription(
        ?DescribeSpotDatafeedSubscriptionRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSpotDatafeedSubscriptionResult
    {
        /** @var DescribeSpotDatafeedSubscriptionResult */
        return $this->executeOperation(
            DescribeSpotDatafeedSubscriptionOperation::instance(),
            $input ?? new DescribeSpotDatafeedSubscriptionRequest(),
            $overrides
        );
    }

    /**
     * Describes the running instances for the specified Spot Fleet.
     */
    public function describeSpotFleetInstances(
        DescribeSpotFleetInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSpotFleetInstancesResponse
    {
        /** @var DescribeSpotFleetInstancesResponse */
        return $this->executeOperation(
            DescribeSpotFleetInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the events for the specified Spot Fleet request during the specified time. Spot Fleet events are delayed by
     * up to 30 seconds before they can be described. This ensures that you can query by the last evaluated time and not
     * miss a recorded event. Spot Fleet events are available for 48 hours. For more information, see Monitor fleet events
     * using Amazon EventBridge in the Amazon EC2 User Guide.
     */
    public function describeSpotFleetRequestHistory(
        DescribeSpotFleetRequestHistoryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSpotFleetRequestHistoryResponse
    {
        /** @var DescribeSpotFleetRequestHistoryResponse */
        return $this->executeOperation(
            DescribeSpotFleetRequestHistoryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes your Spot Fleet requests. Spot Fleet requests are deleted 48 hours after they are canceled and their
     * instances are terminated.
     */
    public function describeSpotFleetRequests(
        ?DescribeSpotFleetRequestsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSpotFleetRequestsResponse
    {
        /** @var DescribeSpotFleetRequestsResponse */
        return $this->executeOperation(
            DescribeSpotFleetRequestsOperation::instance(),
            $input ?? new DescribeSpotFleetRequestsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSpotFleetRequests()}.
     *
     * @return Paginator<DescribeSpotFleetRequestsResponse>
     */
    public function describeSpotFleetRequestsPaginated(?DescribeSpotFleetRequestsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeSpotFleetRequestsOperation::instance(),
            $input ?? new DescribeSpotFleetRequestsRequest(),
            DescribeSpotFleetRequestsResponse::class
        );
    }

    /**
     * Describes the specified Spot Instance requests. You can use DescribeSpotInstanceRequests to find a running Spot
     * Instance by examining the response. If the status of the Spot Instance is fulfilled, the instance ID appears in the
     * response and contains the identifier of the instance. Alternatively, you can use DescribeInstances with a filter to
     * look for instances where the instance lifecycle is spot. We recommend that you set MaxResults to a value between 5
     * and 1000 to limit the number of items returned. This paginates the output, which makes the list more manageable and
     * returns the items faster. If the list of items exceeds your MaxResults value, then that number of items is returned
     * along with a NextToken value that can be passed to a subsequent DescribeSpotInstanceRequests request to retrieve the
     * remaining items. Spot Instance requests are deleted four hours after they are canceled and their instances are
     * terminated.
     */
    public function describeSpotInstanceRequests(
        ?DescribeSpotInstanceRequestsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSpotInstanceRequestsResult
    {
        /** @var DescribeSpotInstanceRequestsResult */
        return $this->executeOperation(
            DescribeSpotInstanceRequestsOperation::instance(),
            $input ?? new DescribeSpotInstanceRequestsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSpotInstanceRequests()}.
     *
     * @return Paginator<DescribeSpotInstanceRequestsResult>
     */
    public function describeSpotInstanceRequestsPaginated(?DescribeSpotInstanceRequestsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeSpotInstanceRequestsOperation::instance(),
            $input ?? new DescribeSpotInstanceRequestsRequest(),
            DescribeSpotInstanceRequestsResult::class
        );
    }

    /**
     * Wait until {@see self::describeSpotInstanceRequests()} satisfies the modeled `SpotInstanceRequestFulfilled`
     * condition.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeSpotInstanceRequests()
     */
    public function waitUntilSpotInstanceRequestFulfilled(
        DescribeSpotInstanceRequestsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeSpotInstanceRequestsOperation::instance(),
            'SpotInstanceRequestFulfilled',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes the Spot price history. For more information, see Spot Instance pricing history in the Amazon EC2 User
     * Guide. When you specify a start and end time, the operation returns the prices of the instance types within that time
     * range. It also returns the last price change before the start time, which is the effective price as of the start
     * time.
     */
    public function describeSpotPriceHistory(
        ?DescribeSpotPriceHistoryRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSpotPriceHistoryResult
    {
        /** @var DescribeSpotPriceHistoryResult */
        return $this->executeOperation(
            DescribeSpotPriceHistoryOperation::instance(),
            $input ?? new DescribeSpotPriceHistoryRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSpotPriceHistory()}.
     *
     * @return Paginator<DescribeSpotPriceHistoryResult>
     */
    public function describeSpotPriceHistoryPaginated(?DescribeSpotPriceHistoryRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeSpotPriceHistoryOperation::instance(),
            $input ?? new DescribeSpotPriceHistoryRequest(),
            DescribeSpotPriceHistoryResult::class
        );
    }

    /**
     * Describes the stale security group rules for security groups referenced across a VPC peering connection, transit
     * gateway connection, or with a security group VPC association. Rules are stale when they reference a deleted security
     * group. Rules can also be stale if they reference a security group in a peer VPC for which the VPC peering connection
     * has been deleted, across a transit gateway where the transit gateway has been deleted (or the transit gateway
     * security group referencing feature has been disabled), or if a security group VPC association has been disassociated.
     */
    public function describeStaleSecurityGroups(
        DescribeStaleSecurityGroupsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeStaleSecurityGroupsResult
    {
        /** @var DescribeStaleSecurityGroupsResult */
        return $this->executeOperation(
            DescribeStaleSecurityGroupsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeStaleSecurityGroups()}.
     *
     * @return Paginator<DescribeStaleSecurityGroupsResult>
     */
    public function describeStaleSecurityGroupsPaginated(DescribeStaleSecurityGroupsRequest $input): Paginator
    {
        return $this->createPaginator(
            DescribeStaleSecurityGroupsOperation::instance(),
            $input,
            DescribeStaleSecurityGroupsResult::class
        );
    }

    /**
     * Describes the progress of the AMI store tasks. You can describe the store tasks for specified AMIs. If you don't
     * specify the AMIs, you get a paginated list of store tasks from the last 31 days. For each AMI task, the response
     * indicates if the task is InProgress, Completed, or Failed. For tasks InProgress, the response shows the estimated
     * progress as a percentage. Tasks are listed in reverse chronological order. Currently, only tasks from the past 31
     * days can be viewed. To use this API, you must have the required permissions. For more information, see Permissions
     * for storing and restoring AMIs using S3 in the Amazon EC2 User Guide. For more information, see Store and restore an
     * AMI using S3 in the Amazon EC2 User Guide.
     */
    public function describeStoreImageTasks(
        ?DescribeStoreImageTasksRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeStoreImageTasksResult
    {
        /** @var DescribeStoreImageTasksResult */
        return $this->executeOperation(
            DescribeStoreImageTasksOperation::instance(),
            $input ?? new DescribeStoreImageTasksRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeStoreImageTasks()}.
     *
     * @return Paginator<DescribeStoreImageTasksResult>
     */
    public function describeStoreImageTasksPaginated(?DescribeStoreImageTasksRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeStoreImageTasksOperation::instance(),
            $input ?? new DescribeStoreImageTasksRequest(),
            DescribeStoreImageTasksResult::class
        );
    }

    /**
     * Wait until {@see self::describeStoreImageTasks()} reports the store image task as complete.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeStoreImageTasks()
     */
    public function waitUntilStoreImageTaskComplete(
        DescribeStoreImageTasksRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeStoreImageTasksOperation::instance(),
            'StoreImageTaskComplete',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes your subnets. The default is to describe all your subnets. Alternatively, you can specify specific subnet
     * IDs or filter the results to include only the subnets that match specific criteria. For more information, see Subnets
     * in the Amazon VPC User Guide.
     */
    public function describeSubnets(
        ?DescribeSubnetsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeSubnetsResult
    {
        /** @var DescribeSubnetsResult */
        return $this->executeOperation(
            DescribeSubnetsOperation::instance(),
            $input ?? new DescribeSubnetsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeSubnets()}.
     *
     * @return Paginator<DescribeSubnetsResult>
     */
    public function describeSubnetsPaginated(?DescribeSubnetsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeSubnetsOperation::instance(),
            $input ?? new DescribeSubnetsRequest(),
            DescribeSubnetsResult::class
        );
    }

    /**
     * Wait until {@see self::describeSubnets()} reports the subnet as available.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeSubnets()
     */
    public function waitUntilSubnetAvailable(
        DescribeSubnetsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeSubnetsOperation::instance(),
            'SubnetAvailable',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes the specified tags for your EC2 resources. For more information about tags, see Tag your Amazon EC2
     * resources in the Amazon Elastic Compute Cloud User Guide. We strongly recommend using only paginated requests.
     * Unpaginated requests are susceptible to throttling and timeouts. The order of the elements in the response, including
     * those within nested structures, might vary. Applications should not assume the elements appear in a particular order.
     */
    public function describeTags(
        ?DescribeTagsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTagsResult
    {
        /** @var DescribeTagsResult */
        return $this->executeOperation(
            DescribeTagsOperation::instance(),
            $input ?? new DescribeTagsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTags()}.
     *
     * @return Paginator<DescribeTagsResult>
     */
    public function describeTagsPaginated(?DescribeTagsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeTagsOperation::instance(),
            $input ?? new DescribeTagsRequest(),
            DescribeTagsResult::class
        );
    }

    /**
     * Describe traffic mirror filters that determine the traffic that is mirrored.
     */
    public function describeTrafficMirrorFilterRules(
        ?DescribeTrafficMirrorFilterRulesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTrafficMirrorFilterRulesResult
    {
        /** @var DescribeTrafficMirrorFilterRulesResult */
        return $this->executeOperation(
            DescribeTrafficMirrorFilterRulesOperation::instance(),
            $input ?? new DescribeTrafficMirrorFilterRulesRequest(),
            $overrides
        );
    }

    /**
     * Describes one or more Traffic Mirror filters.
     */
    public function describeTrafficMirrorFilters(
        ?DescribeTrafficMirrorFiltersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTrafficMirrorFiltersResult
    {
        /** @var DescribeTrafficMirrorFiltersResult */
        return $this->executeOperation(
            DescribeTrafficMirrorFiltersOperation::instance(),
            $input ?? new DescribeTrafficMirrorFiltersRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTrafficMirrorFilters()}.
     *
     * @return Paginator<DescribeTrafficMirrorFiltersResult>
     */
    public function describeTrafficMirrorFiltersPaginated(?DescribeTrafficMirrorFiltersRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeTrafficMirrorFiltersOperation::instance(),
            $input ?? new DescribeTrafficMirrorFiltersRequest(),
            DescribeTrafficMirrorFiltersResult::class
        );
    }

    /**
     * Describes one or more Traffic Mirror sessions. By default, all Traffic Mirror sessions are described. Alternatively,
     * you can filter the results.
     */
    public function describeTrafficMirrorSessions(
        ?DescribeTrafficMirrorSessionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTrafficMirrorSessionsResult
    {
        /** @var DescribeTrafficMirrorSessionsResult */
        return $this->executeOperation(
            DescribeTrafficMirrorSessionsOperation::instance(),
            $input ?? new DescribeTrafficMirrorSessionsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTrafficMirrorSessions()}.
     *
     * @return Paginator<DescribeTrafficMirrorSessionsResult>
     */
    public function describeTrafficMirrorSessionsPaginated(
        ?DescribeTrafficMirrorSessionsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeTrafficMirrorSessionsOperation::instance(),
            $input ?? new DescribeTrafficMirrorSessionsRequest(),
            DescribeTrafficMirrorSessionsResult::class
        );
    }

    /**
     * Information about one or more Traffic Mirror targets.
     */
    public function describeTrafficMirrorTargets(
        ?DescribeTrafficMirrorTargetsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTrafficMirrorTargetsResult
    {
        /** @var DescribeTrafficMirrorTargetsResult */
        return $this->executeOperation(
            DescribeTrafficMirrorTargetsOperation::instance(),
            $input ?? new DescribeTrafficMirrorTargetsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTrafficMirrorTargets()}.
     *
     * @return Paginator<DescribeTrafficMirrorTargetsResult>
     */
    public function describeTrafficMirrorTargetsPaginated(?DescribeTrafficMirrorTargetsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeTrafficMirrorTargetsOperation::instance(),
            $input ?? new DescribeTrafficMirrorTargetsRequest(),
            DescribeTrafficMirrorTargetsResult::class
        );
    }

    /**
     * Describes one or more attachments between resources and transit gateways. By default, all attachments are described.
     * Alternatively, you can filter the results by attachment ID, attachment state, resource ID, or resource owner.
     */
    public function describeTransitGatewayAttachments(
        ?DescribeTransitGatewayAttachmentsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewayAttachmentsResult
    {
        /** @var DescribeTransitGatewayAttachmentsResult */
        return $this->executeOperation(
            DescribeTransitGatewayAttachmentsOperation::instance(),
            $input ?? new DescribeTransitGatewayAttachmentsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTransitGatewayAttachments()}.
     *
     * @return Paginator<DescribeTransitGatewayAttachmentsResult>
     */
    public function describeTransitGatewayAttachmentsPaginated(
        ?DescribeTransitGatewayAttachmentsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeTransitGatewayAttachmentsOperation::instance(),
            $input ?? new DescribeTransitGatewayAttachmentsRequest(),
            DescribeTransitGatewayAttachmentsResult::class
        );
    }

    /**
     * Describes one or more Connect peers.
     */
    public function describeTransitGatewayConnectPeers(
        ?DescribeTransitGatewayConnectPeersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewayConnectPeersResult
    {
        /** @var DescribeTransitGatewayConnectPeersResult */
        return $this->executeOperation(
            DescribeTransitGatewayConnectPeersOperation::instance(),
            $input ?? new DescribeTransitGatewayConnectPeersRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTransitGatewayConnectPeers()}.
     *
     * @return Paginator<DescribeTransitGatewayConnectPeersResult>
     */
    public function describeTransitGatewayConnectPeersPaginated(
        ?DescribeTransitGatewayConnectPeersRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeTransitGatewayConnectPeersOperation::instance(),
            $input ?? new DescribeTransitGatewayConnectPeersRequest(),
            DescribeTransitGatewayConnectPeersResult::class
        );
    }

    /**
     * Describes one or more Connect attachments.
     */
    public function describeTransitGatewayConnects(
        ?DescribeTransitGatewayConnectsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewayConnectsResult
    {
        /** @var DescribeTransitGatewayConnectsResult */
        return $this->executeOperation(
            DescribeTransitGatewayConnectsOperation::instance(),
            $input ?? new DescribeTransitGatewayConnectsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTransitGatewayConnects()}.
     *
     * @return Paginator<DescribeTransitGatewayConnectsResult>
     */
    public function describeTransitGatewayConnectsPaginated(
        ?DescribeTransitGatewayConnectsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeTransitGatewayConnectsOperation::instance(),
            $input ?? new DescribeTransitGatewayConnectsRequest(),
            DescribeTransitGatewayConnectsResult::class
        );
    }

    /**
     * Describes one or more transit gateway metering policies.
     */
    public function describeTransitGatewayMeteringPolicies(
        ?DescribeTransitGatewayMeteringPoliciesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewayMeteringPoliciesResult
    {
        /** @var DescribeTransitGatewayMeteringPoliciesResult */
        return $this->executeOperation(
            DescribeTransitGatewayMeteringPoliciesOperation::instance(),
            $input ?? new DescribeTransitGatewayMeteringPoliciesRequest(),
            $overrides
        );
    }

    /**
     * Describes one or more transit gateway multicast domains.
     */
    public function describeTransitGatewayMulticastDomains(
        ?DescribeTransitGatewayMulticastDomainsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewayMulticastDomainsResult
    {
        /** @var DescribeTransitGatewayMulticastDomainsResult */
        return $this->executeOperation(
            DescribeTransitGatewayMulticastDomainsOperation::instance(),
            $input ?? new DescribeTransitGatewayMulticastDomainsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTransitGatewayMulticastDomains()}.
     *
     * @return Paginator<DescribeTransitGatewayMulticastDomainsResult>
     */
    public function describeTransitGatewayMulticastDomainsPaginated(
        ?DescribeTransitGatewayMulticastDomainsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeTransitGatewayMulticastDomainsOperation::instance(),
            $input ?? new DescribeTransitGatewayMulticastDomainsRequest(),
            DescribeTransitGatewayMulticastDomainsResult::class
        );
    }

    /**
     * Describes one or more network function attachments. You can describe attachments that you own or that are attached to
     * a transit gateway that you own.
     */
    public function describeTransitGatewayNetworkFunctionAttachments(
        ?DescribeTransitGatewayNetworkFunctionAttachmentsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewayNetworkFunctionAttachmentsResult
    {
        /** @var DescribeTransitGatewayNetworkFunctionAttachmentsResult */
        return $this->executeOperation(
            DescribeTransitGatewayNetworkFunctionAttachmentsOperation::instance(),
            $input ?? new DescribeTransitGatewayNetworkFunctionAttachmentsRequest(),
            $overrides
        );
    }

    /**
     * Describes your transit gateway peering attachments.
     */
    public function describeTransitGatewayPeeringAttachments(
        ?DescribeTransitGatewayPeeringAttachmentsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewayPeeringAttachmentsResult
    {
        /** @var DescribeTransitGatewayPeeringAttachmentsResult */
        return $this->executeOperation(
            DescribeTransitGatewayPeeringAttachmentsOperation::instance(),
            $input ?? new DescribeTransitGatewayPeeringAttachmentsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTransitGatewayPeeringAttachments()}.
     *
     * @return Paginator<DescribeTransitGatewayPeeringAttachmentsResult>
     */
    public function describeTransitGatewayPeeringAttachmentsPaginated(
        ?DescribeTransitGatewayPeeringAttachmentsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeTransitGatewayPeeringAttachmentsOperation::instance(),
            $input ?? new DescribeTransitGatewayPeeringAttachmentsRequest(),
            DescribeTransitGatewayPeeringAttachmentsResult::class
        );
    }

    /**
     * Describes one or more transit gateway route policy tables.
     */
    public function describeTransitGatewayPolicyTables(
        ?DescribeTransitGatewayPolicyTablesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewayPolicyTablesResult
    {
        /** @var DescribeTransitGatewayPolicyTablesResult */
        return $this->executeOperation(
            DescribeTransitGatewayPolicyTablesOperation::instance(),
            $input ?? new DescribeTransitGatewayPolicyTablesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTransitGatewayPolicyTables()}.
     *
     * @return Paginator<DescribeTransitGatewayPolicyTablesResult>
     */
    public function describeTransitGatewayPolicyTablesPaginated(
        ?DescribeTransitGatewayPolicyTablesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeTransitGatewayPolicyTablesOperation::instance(),
            $input ?? new DescribeTransitGatewayPolicyTablesRequest(),
            DescribeTransitGatewayPolicyTablesResult::class
        );
    }

    /**
     * Describes one or more transit gateway route table advertisements.
     */
    public function describeTransitGatewayRouteTableAnnouncements(
        ?DescribeTransitGatewayRouteTableAnnouncementsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewayRouteTableAnnouncementsResult
    {
        /** @var DescribeTransitGatewayRouteTableAnnouncementsResult */
        return $this->executeOperation(
            DescribeTransitGatewayRouteTableAnnouncementsOperation::instance(),
            $input ?? new DescribeTransitGatewayRouteTableAnnouncementsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTransitGatewayRouteTableAnnouncements()}.
     *
     * @return Paginator<DescribeTransitGatewayRouteTableAnnouncementsResult>
     */
    public function describeTransitGatewayRouteTableAnnouncementsPaginated(
        ?DescribeTransitGatewayRouteTableAnnouncementsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeTransitGatewayRouteTableAnnouncementsOperation::instance(),
            $input ?? new DescribeTransitGatewayRouteTableAnnouncementsRequest(),
            DescribeTransitGatewayRouteTableAnnouncementsResult::class
        );
    }

    /**
     * Describes one or more transit gateway route tables. By default, all transit gateway route tables are described.
     * Alternatively, you can filter the results.
     */
    public function describeTransitGatewayRouteTables(
        ?DescribeTransitGatewayRouteTablesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewayRouteTablesResult
    {
        /** @var DescribeTransitGatewayRouteTablesResult */
        return $this->executeOperation(
            DescribeTransitGatewayRouteTablesOperation::instance(),
            $input ?? new DescribeTransitGatewayRouteTablesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTransitGatewayRouteTables()}.
     *
     * @return Paginator<DescribeTransitGatewayRouteTablesResult>
     */
    public function describeTransitGatewayRouteTablesPaginated(
        ?DescribeTransitGatewayRouteTablesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeTransitGatewayRouteTablesOperation::instance(),
            $input ?? new DescribeTransitGatewayRouteTablesRequest(),
            DescribeTransitGatewayRouteTablesResult::class
        );
    }

    /**
     * Describes one or more VPC attachments. By default, all VPC attachments are described. Alternatively, you can filter
     * the results.
     */
    public function describeTransitGatewayVpcAttachments(
        ?DescribeTransitGatewayVpcAttachmentsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewayVpcAttachmentsResult
    {
        /** @var DescribeTransitGatewayVpcAttachmentsResult */
        return $this->executeOperation(
            DescribeTransitGatewayVpcAttachmentsOperation::instance(),
            $input ?? new DescribeTransitGatewayVpcAttachmentsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTransitGatewayVpcAttachments()}.
     *
     * @return Paginator<DescribeTransitGatewayVpcAttachmentsResult>
     */
    public function describeTransitGatewayVpcAttachmentsPaginated(
        ?DescribeTransitGatewayVpcAttachmentsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeTransitGatewayVpcAttachmentsOperation::instance(),
            $input ?? new DescribeTransitGatewayVpcAttachmentsRequest(),
            DescribeTransitGatewayVpcAttachmentsResult::class
        );
    }

    /**
     * Describes one or more transit gateways. By default, all transit gateways are described. Alternatively, you can filter
     * the results.
     */
    public function describeTransitGateways(
        ?DescribeTransitGatewaysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTransitGatewaysResult
    {
        /** @var DescribeTransitGatewaysResult */
        return $this->executeOperation(
            DescribeTransitGatewaysOperation::instance(),
            $input ?? new DescribeTransitGatewaysRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTransitGateways()}.
     *
     * @return Paginator<DescribeTransitGatewaysResult>
     */
    public function describeTransitGatewaysPaginated(?DescribeTransitGatewaysRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeTransitGatewaysOperation::instance(),
            $input ?? new DescribeTransitGatewaysRequest(),
            DescribeTransitGatewaysResult::class
        );
    }

    /**
     * Describes one or more network interface trunk associations.
     */
    public function describeTrunkInterfaceAssociations(
        ?DescribeTrunkInterfaceAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeTrunkInterfaceAssociationsResult
    {
        /** @var DescribeTrunkInterfaceAssociationsResult */
        return $this->executeOperation(
            DescribeTrunkInterfaceAssociationsOperation::instance(),
            $input ?? new DescribeTrunkInterfaceAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeTrunkInterfaceAssociations()}.
     *
     * @return Paginator<DescribeTrunkInterfaceAssociationsResult>
     */
    public function describeTrunkInterfaceAssociationsPaginated(
        ?DescribeTrunkInterfaceAssociationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeTrunkInterfaceAssociationsOperation::instance(),
            $input ?? new DescribeTrunkInterfaceAssociationsRequest(),
            DescribeTrunkInterfaceAssociationsResult::class
        );
    }

    /**
     * Describes the specified Amazon Web Services Verified Access endpoints.
     */
    public function describeVerifiedAccessEndpoints(
        ?DescribeVerifiedAccessEndpointsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVerifiedAccessEndpointsResult
    {
        /** @var DescribeVerifiedAccessEndpointsResult */
        return $this->executeOperation(
            DescribeVerifiedAccessEndpointsOperation::instance(),
            $input ?? new DescribeVerifiedAccessEndpointsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVerifiedAccessEndpoints()}.
     *
     * @return Paginator<DescribeVerifiedAccessEndpointsResult>
     */
    public function describeVerifiedAccessEndpointsPaginated(
        ?DescribeVerifiedAccessEndpointsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeVerifiedAccessEndpointsOperation::instance(),
            $input ?? new DescribeVerifiedAccessEndpointsRequest(),
            DescribeVerifiedAccessEndpointsResult::class
        );
    }

    /**
     * Describes the specified Verified Access groups.
     */
    public function describeVerifiedAccessGroups(
        ?DescribeVerifiedAccessGroupsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVerifiedAccessGroupsResult
    {
        /** @var DescribeVerifiedAccessGroupsResult */
        return $this->executeOperation(
            DescribeVerifiedAccessGroupsOperation::instance(),
            $input ?? new DescribeVerifiedAccessGroupsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVerifiedAccessGroups()}.
     *
     * @return Paginator<DescribeVerifiedAccessGroupsResult>
     */
    public function describeVerifiedAccessGroupsPaginated(?DescribeVerifiedAccessGroupsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeVerifiedAccessGroupsOperation::instance(),
            $input ?? new DescribeVerifiedAccessGroupsRequest(),
            DescribeVerifiedAccessGroupsResult::class
        );
    }

    /**
     * Describes the specified Amazon Web Services Verified Access instances.
     */
    public function describeVerifiedAccessInstanceLoggingConfigurations(
        ?DescribeVerifiedAccessInstanceLoggingConfigurationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVerifiedAccessInstanceLoggingConfigurationsResult
    {
        /** @var DescribeVerifiedAccessInstanceLoggingConfigurationsResult */
        return $this->executeOperation(
            DescribeVerifiedAccessInstanceLoggingConfigurationsOperation::instance(),
            $input ?? new DescribeVerifiedAccessInstanceLoggingConfigurationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVerifiedAccessInstanceLoggingConfigurations()}.
     *
     * @return Paginator<DescribeVerifiedAccessInstanceLoggingConfigurationsResult>
     */
    public function describeVerifiedAccessInstanceLoggingConfigurationsPaginated(
        ?DescribeVerifiedAccessInstanceLoggingConfigurationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeVerifiedAccessInstanceLoggingConfigurationsOperation::instance(),
            $input ?? new DescribeVerifiedAccessInstanceLoggingConfigurationsRequest(),
            DescribeVerifiedAccessInstanceLoggingConfigurationsResult::class
        );
    }

    /**
     * Describes the specified Amazon Web Services Verified Access instances.
     */
    public function describeVerifiedAccessInstances(
        ?DescribeVerifiedAccessInstancesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVerifiedAccessInstancesResult
    {
        /** @var DescribeVerifiedAccessInstancesResult */
        return $this->executeOperation(
            DescribeVerifiedAccessInstancesOperation::instance(),
            $input ?? new DescribeVerifiedAccessInstancesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVerifiedAccessInstances()}.
     *
     * @return Paginator<DescribeVerifiedAccessInstancesResult>
     */
    public function describeVerifiedAccessInstancesPaginated(
        ?DescribeVerifiedAccessInstancesRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeVerifiedAccessInstancesOperation::instance(),
            $input ?? new DescribeVerifiedAccessInstancesRequest(),
            DescribeVerifiedAccessInstancesResult::class
        );
    }

    /**
     * Describes the specified Amazon Web Services Verified Access trust providers.
     */
    public function describeVerifiedAccessTrustProviders(
        ?DescribeVerifiedAccessTrustProvidersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVerifiedAccessTrustProvidersResult
    {
        /** @var DescribeVerifiedAccessTrustProvidersResult */
        return $this->executeOperation(
            DescribeVerifiedAccessTrustProvidersOperation::instance(),
            $input ?? new DescribeVerifiedAccessTrustProvidersRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVerifiedAccessTrustProviders()}.
     *
     * @return Paginator<DescribeVerifiedAccessTrustProvidersResult>
     */
    public function describeVerifiedAccessTrustProvidersPaginated(
        ?DescribeVerifiedAccessTrustProvidersRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeVerifiedAccessTrustProvidersOperation::instance(),
            $input ?? new DescribeVerifiedAccessTrustProvidersRequest(),
            DescribeVerifiedAccessTrustProvidersResult::class
        );
    }

    /**
     * Describes the specified attribute of the specified volume. You can specify only one attribute at a time. For more
     * information about EBS volumes, see Amazon EBS volumes in the Amazon EBS User Guide.
     */
    public function describeVolumeAttribute(
        DescribeVolumeAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVolumeAttributeResult
    {
        /** @var DescribeVolumeAttributeResult */
        return $this->executeOperation(
            DescribeVolumeAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the status of the specified volumes. Volume status provides the result of the checks performed on your
     * volumes to determine events that can impair the performance of your volumes. The performance of a volume can be
     * affected if an issue occurs on the volume's underlying host. If the volume's underlying host experiences a power
     * outage or system issue, after the system is restored, there could be data inconsistencies on the volume. Volume
     * events notify you if this occurs. Volume actions notify you if any action needs to be taken in response to the event.
     * The DescribeVolumeStatus operation provides the following information about the specified volumes: Status: Reflects
     * the current status of the volume. The possible values are ok, impaired , warning, or insufficient-data. If all checks
     * pass, the overall status of the volume is ok. If the check fails, the overall status is impaired. If the status is
     * insufficient-data, then the checks might still be taking place on your volume at the time. We recommend that you
     * retry the request. For more information about volume status, see Monitor the status of your volumes in the Amazon EBS
     * User Guide. Events: Reflect the cause of a volume status and might require you to take action. For example, if your
     * volume returns an impaired status, then the volume event might be potential-data-inconsistency. This means that your
     * volume has been affected by an issue with the underlying host, has all I/O operations disabled, and might have
     * inconsistent data. Actions: Reflect the actions you might have to take in response to an event. For example, if the
     * status of the volume is impaired and the volume event shows potential-data-inconsistency, then the action shows
     * enable-volume-io. This means that you may want to enable the I/O operations for the volume and then check the volume
     * for data consistency. For more information, see Work with an impaired EBS volume. Volume status is based on the
     * volume status checks, and does not reflect the volume state. Therefore, volume status does not indicate volumes in
     * the error state (for example, when a volume is incapable of accepting I/O.) The order of the elements in the
     * response, including those within nested structures, might vary. Applications should not assume the elements appear in
     * a particular order.
     */
    public function describeVolumeStatus(
        ?DescribeVolumeStatusRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVolumeStatusResult
    {
        /** @var DescribeVolumeStatusResult */
        return $this->executeOperation(
            DescribeVolumeStatusOperation::instance(),
            $input ?? new DescribeVolumeStatusRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVolumeStatus()}.
     *
     * @return Paginator<DescribeVolumeStatusResult>
     */
    public function describeVolumeStatusPaginated(?DescribeVolumeStatusRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeVolumeStatusOperation::instance(),
            $input ?? new DescribeVolumeStatusRequest(),
            DescribeVolumeStatusResult::class
        );
    }

    /**
     * Describes the specified EBS volumes or all of your EBS volumes. If you are describing a long list of volumes, we
     * recommend that you paginate the output to make the list more manageable. For more information, see Pagination. For
     * more information about EBS volumes, see Amazon EBS volumes in the Amazon EBS User Guide. We strongly recommend using
     * only paginated requests. Unpaginated requests are susceptible to throttling and timeouts. The order of the elements
     * in the response, including those within nested structures, might vary. Applications should not assume the elements
     * appear in a particular order.
     */
    public function describeVolumes(
        ?DescribeVolumesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVolumesResult
    {
        /** @var DescribeVolumesResult */
        return $this->executeOperation(
            DescribeVolumesOperation::instance(),
            $input ?? new DescribeVolumesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVolumes()}.
     *
     * @return Paginator<DescribeVolumesResult>
     */
    public function describeVolumesPaginated(?DescribeVolumesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeVolumesOperation::instance(),
            $input ?? new DescribeVolumesRequest(),
            DescribeVolumesResult::class
        );
    }

    /**
     * Wait until {@see self::describeVolumes()} reports the volume as available.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeVolumes()
     */
    public function waitUntilVolumeAvailable(
        DescribeVolumesRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeVolumesOperation::instance(),
            'VolumeAvailable',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeVolumes()} reports the volume as deleted.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeVolumes()
     */
    public function waitUntilVolumeDeleted(
        DescribeVolumesRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeVolumesOperation::instance(),
            'VolumeDeleted',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeVolumes()} reports the volume as in use.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeVolumes()
     */
    public function waitUntilVolumeInUse(
        DescribeVolumesRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeVolumesOperation::instance(),
            'VolumeInUse',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes the most recent volume modification request for the specified EBS volumes. For more information, see
     * Monitor the progress of volume modifications in the Amazon EBS User Guide.
     */
    public function describeVolumesModifications(
        ?DescribeVolumesModificationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVolumesModificationsResult
    {
        /** @var DescribeVolumesModificationsResult */
        return $this->executeOperation(
            DescribeVolumesModificationsOperation::instance(),
            $input ?? new DescribeVolumesModificationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVolumesModifications()}.
     *
     * @return Paginator<DescribeVolumesModificationsResult>
     */
    public function describeVolumesModificationsPaginated(?DescribeVolumesModificationsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeVolumesModificationsOperation::instance(),
            $input ?? new DescribeVolumesModificationsRequest(),
            DescribeVolumesModificationsResult::class
        );
    }

    /**
     * Describes the specified attribute of the specified VPC. You can specify only one attribute at a time.
     */
    public function describeVpcAttribute(
        DescribeVpcAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcAttributeResult
    {
        /** @var DescribeVpcAttributeResult */
        return $this->executeOperation(
            DescribeVpcAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describe VPC Block Public Access (BPA) exclusions. A VPC BPA exclusion is a mode that can be applied to a single VPC
     * or subnet that exempts it from the account’s BPA mode and will allow bidirectional or egress-only access. You can
     * create BPA exclusions for VPCs and subnets even when BPA is not enabled on the account to ensure that there is no
     * traffic disruption to the exclusions when VPC BPA is turned on. To learn more about VPC BPA, see Block public access
     * to VPCs and subnets in the Amazon VPC User Guide.
     */
    public function describeVpcBlockPublicAccessExclusions(
        ?DescribeVpcBlockPublicAccessExclusionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcBlockPublicAccessExclusionsResult
    {
        /** @var DescribeVpcBlockPublicAccessExclusionsResult */
        return $this->executeOperation(
            DescribeVpcBlockPublicAccessExclusionsOperation::instance(),
            $input ?? new DescribeVpcBlockPublicAccessExclusionsRequest(),
            $overrides
        );
    }

    /**
     * Describe VPC Block Public Access (BPA) options. VPC Block Public Access (BPA) enables you to block resources in VPCs
     * and subnets that you own in a Region from reaching or being reached from the internet through internet gateways and
     * egress-only internet gateways. To learn more about VPC BPA, see Block public access to VPCs and subnets in the Amazon
     * VPC User Guide.
     */
    public function describeVpcBlockPublicAccessOptions(
        ?DescribeVpcBlockPublicAccessOptionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcBlockPublicAccessOptionsResult
    {
        /** @var DescribeVpcBlockPublicAccessOptionsResult */
        return $this->executeOperation(
            DescribeVpcBlockPublicAccessOptionsOperation::instance(),
            $input ?? new DescribeVpcBlockPublicAccessOptionsRequest(),
            $overrides
        );
    }

    /**
     * This action is deprecated. Describes the ClassicLink status of the specified VPCs.
     */
    public function describeVpcClassicLink(
        ?DescribeVpcClassicLinkRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcClassicLinkResult
    {
        /** @var DescribeVpcClassicLinkResult */
        return $this->executeOperation(
            DescribeVpcClassicLinkOperation::instance(),
            $input ?? new DescribeVpcClassicLinkRequest(),
            $overrides
        );
    }

    /**
     * This action is deprecated. Describes the ClassicLink DNS support status of one or more VPCs. If enabled, the DNS
     * hostname of a linked EC2-Classic instance resolves to its private IP address when addressed from an instance in the
     * VPC to which it's linked. Similarly, the DNS hostname of an instance in a VPC resolves to its private IP address when
     * addressed from a linked EC2-Classic instance.
     */
    public function describeVpcClassicLinkDnsSupport(
        ?DescribeVpcClassicLinkDnsSupportRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcClassicLinkDnsSupportResult
    {
        /** @var DescribeVpcClassicLinkDnsSupportResult */
        return $this->executeOperation(
            DescribeVpcClassicLinkDnsSupportOperation::instance(),
            $input ?? new DescribeVpcClassicLinkDnsSupportRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVpcClassicLinkDnsSupport()}.
     *
     * @return Paginator<DescribeVpcClassicLinkDnsSupportResult>
     */
    public function describeVpcClassicLinkDnsSupportPaginated(
        ?DescribeVpcClassicLinkDnsSupportRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeVpcClassicLinkDnsSupportOperation::instance(),
            $input ?? new DescribeVpcClassicLinkDnsSupportRequest(),
            DescribeVpcClassicLinkDnsSupportResult::class
        );
    }

    /**
     * Describes one or more VPC Encryption Control configurations. VPC Encryption Control enables you to enforce encryption
     * for all data in transit within and between VPCs to meet compliance requirements You can filter the results to return
     * information about specific encryption controls or VPCs. For more information, see Enforce VPC encryption in transit
     * in the Amazon VPC User Guide.
     */
    public function describeVpcEncryptionControls(
        ?DescribeVpcEncryptionControlsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcEncryptionControlsResult
    {
        /** @var DescribeVpcEncryptionControlsResult */
        return $this->executeOperation(
            DescribeVpcEncryptionControlsOperation::instance(),
            $input ?? new DescribeVpcEncryptionControlsRequest(),
            $overrides
        );
    }

    /**
     * Describes the VPC resources, VPC endpoint services, Amazon Lattice services, or service networks associated with the
     * VPC endpoint.
     */
    public function describeVpcEndpointAssociations(
        ?DescribeVpcEndpointAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcEndpointAssociationsResult
    {
        /** @var DescribeVpcEndpointAssociationsResult */
        return $this->executeOperation(
            DescribeVpcEndpointAssociationsOperation::instance(),
            $input ?? new DescribeVpcEndpointAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Describes the connection notifications for VPC endpoints and VPC endpoint services.
     */
    public function describeVpcEndpointConnectionNotifications(
        ?DescribeVpcEndpointConnectionNotificationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcEndpointConnectionNotificationsResult
    {
        /** @var DescribeVpcEndpointConnectionNotificationsResult */
        return $this->executeOperation(
            DescribeVpcEndpointConnectionNotificationsOperation::instance(),
            $input ?? new DescribeVpcEndpointConnectionNotificationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVpcEndpointConnectionNotifications()}.
     *
     * @return Paginator<DescribeVpcEndpointConnectionNotificationsResult>
     */
    public function describeVpcEndpointConnectionNotificationsPaginated(
        ?DescribeVpcEndpointConnectionNotificationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeVpcEndpointConnectionNotificationsOperation::instance(),
            $input ?? new DescribeVpcEndpointConnectionNotificationsRequest(),
            DescribeVpcEndpointConnectionNotificationsResult::class
        );
    }

    /**
     * Describes the VPC endpoint connections to your VPC endpoint services, including any endpoints that are pending your
     * acceptance.
     */
    public function describeVpcEndpointConnections(
        ?DescribeVpcEndpointConnectionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcEndpointConnectionsResult
    {
        /** @var DescribeVpcEndpointConnectionsResult */
        return $this->executeOperation(
            DescribeVpcEndpointConnectionsOperation::instance(),
            $input ?? new DescribeVpcEndpointConnectionsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVpcEndpointConnections()}.
     *
     * @return Paginator<DescribeVpcEndpointConnectionsResult>
     */
    public function describeVpcEndpointConnectionsPaginated(
        ?DescribeVpcEndpointConnectionsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeVpcEndpointConnectionsOperation::instance(),
            $input ?? new DescribeVpcEndpointConnectionsRequest(),
            DescribeVpcEndpointConnectionsResult::class
        );
    }

    /**
     * Describes the VPC endpoint service configurations in your account (your services).
     */
    public function describeVpcEndpointServiceConfigurations(
        ?DescribeVpcEndpointServiceConfigurationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcEndpointServiceConfigurationsResult
    {
        /** @var DescribeVpcEndpointServiceConfigurationsResult */
        return $this->executeOperation(
            DescribeVpcEndpointServiceConfigurationsOperation::instance(),
            $input ?? new DescribeVpcEndpointServiceConfigurationsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVpcEndpointServiceConfigurations()}.
     *
     * @return Paginator<DescribeVpcEndpointServiceConfigurationsResult>
     */
    public function describeVpcEndpointServiceConfigurationsPaginated(
        ?DescribeVpcEndpointServiceConfigurationsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeVpcEndpointServiceConfigurationsOperation::instance(),
            $input ?? new DescribeVpcEndpointServiceConfigurationsRequest(),
            DescribeVpcEndpointServiceConfigurationsResult::class
        );
    }

    /**
     * Describes the principals (service consumers) that are permitted to discover your VPC endpoint service. Principal ARNs
     * with path components aren't supported.
     */
    public function describeVpcEndpointServicePermissions(
        DescribeVpcEndpointServicePermissionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcEndpointServicePermissionsResult
    {
        /** @var DescribeVpcEndpointServicePermissionsResult */
        return $this->executeOperation(
            DescribeVpcEndpointServicePermissionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVpcEndpointServicePermissions()}.
     *
     * @return Paginator<DescribeVpcEndpointServicePermissionsResult>
     */
    public function describeVpcEndpointServicePermissionsPaginated(
        DescribeVpcEndpointServicePermissionsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            DescribeVpcEndpointServicePermissionsOperation::instance(),
            $input,
            DescribeVpcEndpointServicePermissionsResult::class
        );
    }

    /**
     * Describes available services to which you can create a VPC endpoint. When the service provider and the consumer have
     * different accounts in multiple Availability Zones, and the consumer views the VPC endpoint service information, the
     * response only includes the common Availability Zones. For example, when the service provider account uses us-east-1a
     * and us-east-1c and the consumer uses us-east-1a and us-east-1b, the response includes the VPC endpoint services in
     * the common Availability Zone, us-east-1a.
     */
    public function describeVpcEndpointServices(
        ?DescribeVpcEndpointServicesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcEndpointServicesResult
    {
        /** @var DescribeVpcEndpointServicesResult */
        return $this->executeOperation(
            DescribeVpcEndpointServicesOperation::instance(),
            $input ?? new DescribeVpcEndpointServicesRequest(),
            $overrides
        );
    }

    /**
     * Describes your VPC endpoints. The default is to describe all your VPC endpoints. Alternatively, you can specify
     * specific VPC endpoint IDs or filter the results to include only the VPC endpoints that match specific criteria.
     */
    public function describeVpcEndpoints(
        ?DescribeVpcEndpointsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcEndpointsResult
    {
        /** @var DescribeVpcEndpointsResult */
        return $this->executeOperation(
            DescribeVpcEndpointsOperation::instance(),
            $input ?? new DescribeVpcEndpointsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVpcEndpoints()}.
     *
     * @return Paginator<DescribeVpcEndpointsResult>
     */
    public function describeVpcEndpointsPaginated(?DescribeVpcEndpointsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeVpcEndpointsOperation::instance(),
            $input ?? new DescribeVpcEndpointsRequest(),
            DescribeVpcEndpointsResult::class
        );
    }

    /**
     * Describes your VPC peering connections. The default is to describe all your VPC peering connections. Alternatively,
     * you can specify specific VPC peering connection IDs or filter the results to include only the VPC peering connections
     * that match specific criteria.
     */
    public function describeVpcPeeringConnections(
        ?DescribeVpcPeeringConnectionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcPeeringConnectionsResult
    {
        /** @var DescribeVpcPeeringConnectionsResult */
        return $this->executeOperation(
            DescribeVpcPeeringConnectionsOperation::instance(),
            $input ?? new DescribeVpcPeeringConnectionsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVpcPeeringConnections()}.
     *
     * @return Paginator<DescribeVpcPeeringConnectionsResult>
     */
    public function describeVpcPeeringConnectionsPaginated(
        ?DescribeVpcPeeringConnectionsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            DescribeVpcPeeringConnectionsOperation::instance(),
            $input ?? new DescribeVpcPeeringConnectionsRequest(),
            DescribeVpcPeeringConnectionsResult::class
        );
    }

    /**
     * Wait until {@see self::describeVpcPeeringConnections()} reports the VPC peering connection as deleted.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeVpcPeeringConnections()
     */
    public function waitUntilVpcPeeringConnectionDeleted(
        DescribeVpcPeeringConnectionsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeVpcPeeringConnectionsOperation::instance(),
            'VpcPeeringConnectionDeleted',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeVpcPeeringConnections()} reports the VPC peering connection as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeVpcPeeringConnections()
     */
    public function waitUntilVpcPeeringConnectionExists(
        DescribeVpcPeeringConnectionsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeVpcPeeringConnectionsOperation::instance(),
            'VpcPeeringConnectionExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes your VPCs. The default is to describe all your VPCs. Alternatively, you can specify specific VPC IDs or
     * filter the results to include only the VPCs that match specific criteria.
     */
    public function describeVpcs(
        ?DescribeVpcsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpcsResult
    {
        /** @var DescribeVpcsResult */
        return $this->executeOperation(
            DescribeVpcsOperation::instance(),
            $input ?? new DescribeVpcsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVpcs()}.
     *
     * @return Paginator<DescribeVpcsResult>
     */
    public function describeVpcsPaginated(?DescribeVpcsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeVpcsOperation::instance(),
            $input ?? new DescribeVpcsRequest(),
            DescribeVpcsResult::class
        );
    }

    /**
     * Wait until {@see self::describeVpcs()} reports the VPC as available.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeVpcs()
     */
    public function waitUntilVpcAvailable(
        DescribeVpcsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeVpcsOperation::instance(),
            'VpcAvailable',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeVpcs()} reports the VPC as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeVpcs()
     */
    public function waitUntilVpcExists(
        DescribeVpcsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeVpcsOperation::instance(),
            'VpcExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes one or more of your VPN concentrators.
     */
    public function describeVpnConcentrators(
        ?DescribeVpnConcentratorsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpnConcentratorsResult
    {
        /** @var DescribeVpnConcentratorsResult */
        return $this->executeOperation(
            DescribeVpnConcentratorsOperation::instance(),
            $input ?? new DescribeVpnConcentratorsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::describeVpnConcentrators()}.
     *
     * @return Paginator<DescribeVpnConcentratorsResult>
     */
    public function describeVpnConcentratorsPaginated(?DescribeVpnConcentratorsRequest $input = null): Paginator
    {
        return $this->createPaginator(
            DescribeVpnConcentratorsOperation::instance(),
            $input ?? new DescribeVpnConcentratorsRequest(),
            DescribeVpnConcentratorsResult::class
        );
    }

    /**
     * Describes one or more of your VPN connections. For more information, see Amazon Web Services Site-to-Site VPN in the
     * Amazon Web Services Site-to-Site VPN User Guide.
     */
    public function describeVpnConnections(
        ?DescribeVpnConnectionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpnConnectionsResult
    {
        /** @var DescribeVpnConnectionsResult */
        return $this->executeOperation(
            DescribeVpnConnectionsOperation::instance(),
            $input ?? new DescribeVpnConnectionsRequest(),
            $overrides
        );
    }

    /**
     * Wait until {@see self::describeVpnConnections()} reports the VPN connection as available.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeVpnConnections()
     */
    public function waitUntilVpnConnectionAvailable(
        DescribeVpnConnectionsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeVpnConnectionsOperation::instance(),
            'VpnConnectionAvailable',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::describeVpnConnections()} reports the VPN connection as deleted.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::describeVpnConnections()
     */
    public function waitUntilVpnConnectionDeleted(
        DescribeVpnConnectionsRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            DescribeVpnConnectionsOperation::instance(),
            'VpnConnectionDeleted',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Describes one or more of your virtual private gateways. For more information, see Amazon Web Services Site-to-Site
     * VPN in the Amazon Web Services Site-to-Site VPN User Guide.
     */
    public function describeVpnGateways(
        ?DescribeVpnGatewaysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DescribeVpnGatewaysResult
    {
        /** @var DescribeVpnGatewaysResult */
        return $this->executeOperation(
            DescribeVpnGatewaysOperation::instance(),
            $input ?? new DescribeVpnGatewaysRequest(),
            $overrides
        );
    }

    /**
     * This action is deprecated. Unlinks (detaches) a linked EC2-Classic instance from a VPC. After the instance has been
     * unlinked, the VPC security groups are no longer associated with it. An instance is automatically unlinked from a VPC
     * when it's stopped.
     */
    public function detachClassicLinkVpc(
        DetachClassicLinkVpcRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DetachClassicLinkVpcResult
    {
        /** @var DetachClassicLinkVpcResult */
        return $this->executeOperation(
            DetachClassicLinkVpcOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes a watermark from the specified AMI. This is an idempotent operation. It succeeds even if the watermark does
     * not exist on the image. Removing a watermark from an image does not affect derivative images that already carry the
     * watermark. Only the AMI owner can detach watermarks.
     */
    public function detachImageWatermark(
        DetachImageWatermarkRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DetachImageWatermarkResult
    {
        /** @var DetachImageWatermarkResult */
        return $this->executeOperation(
            DetachImageWatermarkOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Detaches an internet gateway from a VPC, disabling connectivity between the internet and the VPC. The VPC must not
     * contain any running instances with Elastic IP addresses or public IPv4 addresses.
     */
    public function detachInternetGateway(
        DetachInternetGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DetachInternetGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Detaches a network interface from an instance.
     */
    public function detachNetworkInterface(
        DetachNetworkInterfaceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DetachNetworkInterfaceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Detaches the specified Amazon Web Services Verified Access trust provider from the specified Amazon Web Services
     * Verified Access instance.
     */
    public function detachVerifiedAccessTrustProvider(
        DetachVerifiedAccessTrustProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DetachVerifiedAccessTrustProviderResult
    {
        /** @var DetachVerifiedAccessTrustProviderResult */
        return $this->executeOperation(
            DetachVerifiedAccessTrustProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Detaches an EBS volume from an instance. Make sure to unmount any file systems on the device within your operating
     * system before detaching the volume. Failure to do so can result in the volume becoming stuck in the busy state while
     * detaching. If this happens, detachment can be delayed indefinitely until you unmount the volume, force detachment,
     * reboot the instance, or all three. If an EBS volume is the root device of an instance, it can't be detached while the
     * instance is running. To detach the root volume, stop the instance first. When a volume with an Amazon Web Services
     * Marketplace product code is detached from an instance, the product code is no longer associated with the instance.
     * You can't detach or force detach volumes that are attached to Amazon Web Services-managed resources. Attempting to do
     * this results in the UnsupportedOperationException exception. For more information, see Detach an Amazon EBS volume in
     * the Amazon EBS User Guide.
     */
    public function detachVolume(DetachVolumeRequest $input, ?RequestOverrideConfig $overrides = null): VolumeAttachment
    {
        /** @var VolumeAttachment */
        return $this->executeOperation(
            DetachVolumeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Detaches a virtual private gateway from a VPC. You do this if you're planning to turn off the VPC and not use it
     * anymore. You can confirm a virtual private gateway has been completely detached from a VPC by describing the virtual
     * private gateway (any attachments to the virtual private gateway are also described). You must wait for the
     * attachment's state to switch to detached before you can delete the VPC or attach a different VPC to the virtual
     * private gateway.
     */
    public function detachVpnGateway(DetachVpnGatewayRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DetachVpnGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disables Elastic IP address transfer. For more information, see Transfer Elastic IP addresses in the Amazon VPC User
     * Guide.
     */
    public function disableAddressTransfer(
        DisableAddressTransferRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableAddressTransferResult
    {
        /** @var DisableAddressTransferResult */
        return $this->executeOperation(
            DisableAddressTransferOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disables Allowed AMIs for your account in the specified Amazon Web Services Region. When set to disabled, the image
     * criteria in your Allowed AMIs settings do not apply, and no restrictions are placed on AMI discoverability or usage.
     * Users in your account can launch instances using any public AMI or AMI shared with your account. The Allowed AMIs
     * feature does not restrict the AMIs owned by your account. Regardless of the criteria you set, the AMIs created by
     * your account will always be discoverable and usable by users in your account. For more information, see Control the
     * discovery and use of AMIs in Amazon EC2 with Allowed AMIs in Amazon EC2 User Guide.
     */
    public function disableAllowedImagesSettings(
        ?DisableAllowedImagesSettingsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableAllowedImagesSettingsResult
    {
        /** @var DisableAllowedImagesSettingsResult */
        return $this->executeOperation(
            DisableAllowedImagesSettingsOperation::instance(),
            $input ?? new DisableAllowedImagesSettingsRequest(),
            $overrides
        );
    }

    /**
     * Disables suppression of application status checks for the specified instances. After suppression is disabled, health
     * check results resume affecting the instance-level application status. You can specify a maximum of 100 instance IDs
     * for each request.
     */
    public function disableApplicationStatusCheckSuppression(
        ?DisableApplicationStatusCheckSuppressionRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableApplicationStatusCheckSuppressionResult
    {
        /** @var DisableApplicationStatusCheckSuppressionResult */
        return $this->executeOperation(
            DisableApplicationStatusCheckSuppressionOperation::instance(),
            $input ?? new DisableApplicationStatusCheckSuppressionRequest(),
            $overrides
        );
    }

    /**
     * Disables Infrastructure Performance metric subscriptions.
     */
    public function disableAwsNetworkPerformanceMetricSubscription(
        ?DisableAwsNetworkPerformanceMetricSubscriptionRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableAwsNetworkPerformanceMetricSubscriptionResult
    {
        /** @var DisableAwsNetworkPerformanceMetricSubscriptionResult */
        return $this->executeOperation(
            DisableAwsNetworkPerformanceMetricSubscriptionOperation::instance(),
            $input ?? new DisableAwsNetworkPerformanceMetricSubscriptionRequest(),
            $overrides
        );
    }

    /**
     * Disables EC2 Capacity Manager for your account. This stops data ingestion and removes access to capacity analytics
     * and optimization recommendations. Previously collected data is retained but no new data will be processed.
     */
    public function disableCapacityManager(
        ?DisableCapacityManagerRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableCapacityManagerResult
    {
        /** @var DisableCapacityManagerResult */
        return $this->executeOperation(
            DisableCapacityManagerOperation::instance(),
            $input ?? new DisableCapacityManagerRequest(),
            $overrides
        );
    }

    /**
     * Disables EBS encryption by default for your account in the current Region. After you disable encryption by default,
     * you can still create encrypted volumes by enabling encryption when you create each volume. Disabling encryption by
     * default does not change the encryption status of your existing volumes. For more information, see Amazon EBS
     * encryption in the Amazon EBS User Guide.
     */
    public function disableEbsEncryptionByDefault(
        ?DisableEbsEncryptionByDefaultRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableEbsEncryptionByDefaultResult
    {
        /** @var DisableEbsEncryptionByDefaultResult */
        return $this->executeOperation(
            DisableEbsEncryptionByDefaultOperation::instance(),
            $input ?? new DisableEbsEncryptionByDefaultRequest(),
            $overrides
        );
    }

    /**
     * Discontinue Windows fast launch for a Windows AMI, and clean up existing pre-provisioned snapshots. After you disable
     * Windows fast launch, the AMI uses the standard launch process for each new instance. Amazon EC2 must remove all
     * pre-provisioned snapshots before you can enable Windows fast launch again. You can only change these settings for
     * Windows AMIs that you own or that have been shared with you.
     */
    public function disableFastLaunch(
        DisableFastLaunchRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableFastLaunchResult
    {
        /** @var DisableFastLaunchResult */
        return $this->executeOperation(
            DisableFastLaunchOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disables fast snapshot restores for the specified snapshots in the specified Availability Zones.
     */
    public function disableFastSnapshotRestores(
        DisableFastSnapshotRestoresRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableFastSnapshotRestoresResult
    {
        /** @var DisableFastSnapshotRestoresResult */
        return $this->executeOperation(
            DisableFastSnapshotRestoresOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets the AMI state to disabled and removes all launch permissions from the AMI. A disabled AMI can't be used for
     * instance launches. A disabled AMI can't be shared. If an AMI was public or previously shared, it is made private. If
     * an AMI was shared with an Amazon Web Services account, organization, or Organizational Unit, they lose access to the
     * disabled AMI. A disabled AMI does not appear in DescribeImages API calls by default. Only the AMI owner can disable
     * an AMI. You can re-enable a disabled AMI using EnableImage. For more information, see Disable an AMI in the Amazon
     * EC2 User Guide.
     */
    public function disableImage(
        DisableImageRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableImageResult
    {
        /** @var DisableImageResult */
        return $this->executeOperation(
            DisableImageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disables block public access for AMIs at the account level in the specified Amazon Web Services Region. This removes
     * the block public access restriction from your account. With the restriction removed, you can publicly share your AMIs
     * in the specified Amazon Web Services Region. For more information, see Block public access to your AMIs in the Amazon
     * EC2 User Guide.
     */
    public function disableImageBlockPublicAccess(
        ?DisableImageBlockPublicAccessRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableImageBlockPublicAccessResult
    {
        /** @var DisableImageBlockPublicAccessResult */
        return $this->executeOperation(
            DisableImageBlockPublicAccessOperation::instance(),
            $input ?? new DisableImageBlockPublicAccessRequest(),
            $overrides
        );
    }

    /**
     * Cancels the deprecation of the specified AMI. For more information, see Deprecate an Amazon EC2 AMI in the Amazon EC2
     * User Guide.
     */
    public function disableImageDeprecation(
        DisableImageDeprecationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableImageDeprecationResult
    {
        /** @var DisableImageDeprecationResult */
        return $this->executeOperation(
            DisableImageDeprecationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disables deregistration protection for an AMI. When deregistration protection is disabled, the AMI can be
     * deregistered. If you chose to include a 24-hour cooldown period when you enabled deregistration protection for the
     * AMI, then, when you disable deregistration protection, you won’t immediately be able to deregister the AMI. For
     * more information, see Protect an Amazon EC2 AMI from deregistration in the Amazon EC2 User Guide.
     */
    public function disableImageDeregistrationProtection(
        DisableImageDeregistrationProtectionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableImageDeregistrationProtectionResult
    {
        /** @var DisableImageDeregistrationProtectionResult */
        return $this->executeOperation(
            DisableImageDeregistrationProtectionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disable Amazon EC2 instances running in an SQL Server High Availability cluster from SQL Server High Availability
     * instance standby detection monitoring. Once disabled, Amazon Web Services no longer monitors the metadata for the
     * instances to determine whether they are active or standby nodes in the SQL Server High Availability cluster.
     */
    public function disableInstanceSqlHaStandbyDetections(
        DisableInstanceSqlHaStandbyDetectionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableInstanceSqlHaStandbyDetectionsResult
    {
        /** @var DisableInstanceSqlHaStandbyDetectionsResult */
        return $this->executeOperation(
            DisableInstanceSqlHaStandbyDetectionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disable the IPAM account. For more information, see Enable integration with Organizations in the Amazon VPC IPAM User
     * Guide.
     */
    public function disableIpamOrganizationAdminAccount(
        DisableIpamOrganizationAdminAccountRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableIpamOrganizationAdminAccountResult
    {
        /** @var DisableIpamOrganizationAdminAccountResult */
        return $this->executeOperation(
            DisableIpamOrganizationAdminAccountOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disables an IPAM policy. An IPAM policy is a set of rules that define how public IPv4 addresses from IPAM pools are
     * allocated to Amazon Web Services resources. Each rule maps an Amazon Web Services service to IPAM pools that the
     * service will use to get IP addresses. A single policy can have multiple rules and be applied to multiple Amazon Web
     * Services Regions. If the IPAM pool run out of addresses then the services fallback to Amazon-provided IP addresses. A
     * policy can be applied to an individual Amazon Web Services account or an entity within Amazon Web Services
     * Organizations.
     */
    public function disableIpamPolicy(
        DisableIpamPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableIpamPolicyResult
    {
        /** @var DisableIpamPolicyResult */
        return $this->executeOperation(
            DisableIpamPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disables route propagation from a route server to a specified route table. When enabled, route server propagation
     * installs the routes in the FIB on the route table you've specified. Route server supports IPv4 and IPv6 route
     * propagation. Amazon VPC Route Server simplifies routing for traffic between workloads that are deployed within a VPC
     * and its internet gateways. With this feature, VPC Route Server dynamically updates VPC and internet gateway route
     * tables with your preferred IPv4 or IPv6 routes to achieve routing fault tolerance for those workloads. This enables
     * you to automatically reroute traffic within a VPC, which increases the manageability of VPC routing and
     * interoperability with third-party workloads. Route server supports the follow route table types: VPC route tables not
     * associated with subnets Subnet route tables Internet gateway route tables Route server does not support route tables
     * associated with virtual private gateways. To propagate routes into a transit gateway route table, use Transit Gateway
     * Connect. For more information see Dynamic routing in your VPC with VPC Route Server in the Amazon VPC User Guide.
     */
    public function disableRouteServerPropagation(
        DisableRouteServerPropagationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableRouteServerPropagationResult
    {
        /** @var DisableRouteServerPropagationResult */
        return $this->executeOperation(
            DisableRouteServerPropagationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disables access to the EC2 serial console of all instances for your account. By default, access to the EC2 serial
     * console is disabled for your account. For more information, see Manage account access to the EC2 serial console in
     * the Amazon EC2 User Guide.
     */
    public function disableSerialConsoleAccess(
        ?DisableSerialConsoleAccessRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableSerialConsoleAccessResult
    {
        /** @var DisableSerialConsoleAccessResult */
        return $this->executeOperation(
            DisableSerialConsoleAccessOperation::instance(),
            $input ?? new DisableSerialConsoleAccessRequest(),
            $overrides
        );
    }

    /**
     * Disables the block public access for snapshots setting at the account level for the specified Amazon Web Services
     * Region. After you disable block public access for snapshots in a Region, users can publicly share snapshots in that
     * Region. Enabling block public access for snapshots in block-all-sharing mode does not change the permissions for
     * snapshots that are already publicly shared. Instead, it prevents these snapshots from be publicly visible and
     * publicly accessible. Therefore, the attributes for these snapshots still indicate that they are publicly shared, even
     * though they are not publicly available. If you disable block public access , these snapshots will become publicly
     * available again. For more information, see Block public access for snapshots in the Amazon EBS User Guide .
     */
    public function disableSnapshotBlockPublicAccess(
        ?DisableSnapshotBlockPublicAccessRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableSnapshotBlockPublicAccessResult
    {
        /** @var DisableSnapshotBlockPublicAccessResult */
        return $this->executeOperation(
            DisableSnapshotBlockPublicAccessOperation::instance(),
            $input ?? new DisableSnapshotBlockPublicAccessRequest(),
            $overrides
        );
    }

    /**
     * Disables the specified resource attachment from propagating routes to the specified propagation route table.
     */
    public function disableTransitGatewayRouteTablePropagation(
        DisableTransitGatewayRouteTablePropagationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableTransitGatewayRouteTablePropagationResult
    {
        /** @var DisableTransitGatewayRouteTablePropagationResult */
        return $this->executeOperation(
            DisableTransitGatewayRouteTablePropagationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disables a virtual private gateway (VGW) from propagating routes to a specified route table of a VPC.
     */
    public function disableVgwRoutePropagation(
        DisableVgwRoutePropagationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DisableVgwRoutePropagationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * This action is deprecated. Disables ClassicLink for a VPC. You cannot disable ClassicLink for a VPC that has
     * EC2-Classic instances linked to it.
     */
    public function disableVpcClassicLink(
        DisableVpcClassicLinkRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableVpcClassicLinkResult
    {
        /** @var DisableVpcClassicLinkResult */
        return $this->executeOperation(
            DisableVpcClassicLinkOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * This action is deprecated. Disables ClassicLink DNS support for a VPC. If disabled, DNS hostnames resolve to public
     * IP addresses when addressed between a linked EC2-Classic instance and instances in the VPC to which it's linked. You
     * must specify a VPC ID in the request.
     */
    public function disableVpcClassicLinkDnsSupport(
        ?DisableVpcClassicLinkDnsSupportRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableVpcClassicLinkDnsSupportResult
    {
        /** @var DisableVpcClassicLinkDnsSupportResult */
        return $this->executeOperation(
            DisableVpcClassicLinkDnsSupportOperation::instance(),
            $input ?? new DisableVpcClassicLinkDnsSupportRequest(),
            $overrides
        );
    }

    /**
     * Disassociates an Elastic IP address from the instance or network interface it's associated with. This is an
     * idempotent operation. If you perform the operation more than once, Amazon EC2 doesn't return an error. An address
     * cannot be disassociated if the all of the following conditions are met: Network interface has a
     * publicDualStackDnsName publicDnsName Public IPv4 address is the primary public IPv4 address Network interface only
     * has one remaining public IPv4 address
     */
    public function disassociateAddress(
        ?DisassociateAddressRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DisassociateAddressOperation::instance(),
            $input ?? new DisassociateAddressRequest(),
            $overrides
        );
    }

    /**
     * Disassociates an application status check from instances or tags. After disassociation, health monitoring stops for
     * the affected instances. The following rules apply: You must specify either TargetTagAssociations or InstanceIds, but
     * not both. Specifying both results in an InvalidParameterCombination error. The application status check must already
     * exist and belong to your account. Tag keys must not be blank.
     */
    public function disassociateApplicationStatusCheck(
        DisassociateApplicationStatusCheckRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateApplicationStatusCheckResult
    {
        /** @var DisassociateApplicationStatusCheckResult */
        return $this->executeOperation(
            DisassociateApplicationStatusCheckOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Cancels a pending request to assign billing of the unused capacity of a Capacity Reservation to a consumer account,
     * or revokes a request that has already been accepted. For more information, see Billing assignment for shared Amazon
     * EC2 Capacity Reservations.
     */
    public function disassociateCapacityReservationBillingOwner(
        DisassociateCapacityReservationBillingOwnerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateCapacityReservationBillingOwnerResult
    {
        /** @var DisassociateCapacityReservationBillingOwnerResult */
        return $this->executeOperation(
            DisassociateCapacityReservationBillingOwnerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates a target network from the specified Client VPN endpoint. When you disassociate the last target network
     * from a Client VPN, the following happens: The route that was automatically added for the VPC is deleted All active
     * client connections are terminated New client connections are disallowed The Client VPN endpoint's status changes to
     * pending-associate
     */
    public function disassociateClientVpnTargetNetwork(
        DisassociateClientVpnTargetNetworkRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateClientVpnTargetNetworkResult
    {
        /** @var DisassociateClientVpnTargetNetworkResult */
        return $this->executeOperation(
            DisassociateClientVpnTargetNetworkOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates an IAM role from an Certificate Manager (ACM) certificate. Disassociating an IAM role from an ACM
     * certificate removes the Amazon S3 object that contains the certificate, certificate chain, and encrypted private key
     * from the Amazon S3 bucket. It also revokes the IAM role's permission to use the KMS key used to encrypt the private
     * key. This effectively revokes the role's permission to use the certificate.
     */
    public function disassociateEnclaveCertificateIamRole(
        DisassociateEnclaveCertificateIamRoleRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateEnclaveCertificateIamRoleResult
    {
        /** @var DisassociateEnclaveCertificateIamRoleResult */
        return $this->executeOperation(
            DisassociateEnclaveCertificateIamRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates an IAM instance profile from a running or stopped instance. Use DescribeIamInstanceProfileAssociations
     * to get the association ID.
     */
    public function disassociateIamInstanceProfile(
        DisassociateIamInstanceProfileRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateIamInstanceProfileResult
    {
        /** @var DisassociateIamInstanceProfileResult */
        return $this->executeOperation(
            DisassociateIamInstanceProfileOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates one or more targets from an event window. For more information, see Define event windows for scheduled
     * events in the Amazon EC2 User Guide.
     */
    public function disassociateInstanceEventWindow(
        DisassociateInstanceEventWindowRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateInstanceEventWindowResult
    {
        /** @var DisassociateInstanceEventWindowResult */
        return $this->executeOperation(
            DisassociateInstanceEventWindowOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Remove the association between your Autonomous System Number (ASN) and your BYOIP CIDR. You may want to use this
     * action to disassociate an ASN from a CIDR or if you want to swap ASNs. For more information, see Tutorial: Bring your
     * ASN to IPAM in the Amazon VPC IPAM guide.
     */
    public function disassociateIpamByoasn(
        DisassociateIpamByoasnRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateIpamByoasnResult
    {
        /** @var DisassociateIpamByoasnResult */
        return $this->executeOperation(
            DisassociateIpamByoasnOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates a resource discovery from an Amazon VPC IPAM. A resource discovery is an IPAM component that enables
     * IPAM to manage and monitor resources that belong to the owning account.
     */
    public function disassociateIpamResourceDiscovery(
        DisassociateIpamResourceDiscoveryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateIpamResourceDiscoveryResult
    {
        /** @var DisassociateIpamResourceDiscoveryResult */
        return $this->executeOperation(
            DisassociateIpamResourceDiscoveryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes an associated KMS key from an Amazon EBS snapshot. After you disassociate the key, it can no longer be used
     * to access the snapshot's data. The snapshot's original encryption key is unaffected.
     */
    public function disassociateKmsKeyId(
        DisassociateKmsKeyIdRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateKmsKeyIdResult
    {
        /** @var DisassociateKmsKeyIdResult */
        return $this->executeOperation(
            DisassociateKmsKeyIdOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates secondary Elastic IP addresses (EIPs) from a public NAT gateway. You cannot disassociate your primary
     * EIP. For more information, see Edit secondary IP address associations in the Amazon VPC User Guide. While
     * disassociating is in progress, you cannot associate/disassociate additional EIPs while the connections are being
     * drained. You are, however, allowed to delete the NAT gateway. An EIP is released only at the end of
     * MaxDrainDurationSeconds. It stays associated and supports the existing connections but does not support any new
     * connections (new connections are distributed across the remaining associated EIPs). As the existing connections drain
     * out, the EIPs (and the corresponding private IP addresses mapped to them) are released.
     */
    public function disassociateNatGatewayAddress(
        DisassociateNatGatewayAddressRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateNatGatewayAddressResult
    {
        /** @var DisassociateNatGatewayAddressResult */
        return $this->executeOperation(
            DisassociateNatGatewayAddressOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates a flex cost allocation policy from one or more network resources.
     */
    public function disassociateNetworkingFlexCostAllocationPolicy(
        DisassociateNetworkingFlexCostAllocationPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateNetworkingFlexCostAllocationPolicyResult
    {
        /** @var DisassociateNetworkingFlexCostAllocationPolicyResult */
        return $this->executeOperation(
            DisassociateNetworkingFlexCostAllocationPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates a route server from a VPC. A route server association is the connection established between a route
     * server and a VPC. For more information see Dynamic routing in your VPC with VPC Route Server in the Amazon VPC User
     * Guide.
     */
    public function disassociateRouteServer(
        DisassociateRouteServerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateRouteServerResult
    {
        /** @var DisassociateRouteServerResult */
        return $this->executeOperation(
            DisassociateRouteServerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates a subnet or gateway from a route table. After you perform this action, the subnet no longer uses the
     * routes in the route table. Instead, it uses the routes in the VPC's main route table. For more information about
     * route tables, see Route tables in the Amazon VPC User Guide.
     */
    public function disassociateRouteTable(
        DisassociateRouteTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DisassociateRouteTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates a security group from a VPC. You cannot disassociate the security group if any Elastic network
     * interfaces in the associated VPC are still associated with the security group. Note that the disassociation is
     * asynchronous and you can check the status of the request with DescribeSecurityGroupVpcAssociations.
     */
    public function disassociateSecurityGroupVpc(
        DisassociateSecurityGroupVpcRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateSecurityGroupVpcResult
    {
        /** @var DisassociateSecurityGroupVpcResult */
        return $this->executeOperation(
            DisassociateSecurityGroupVpcOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates a CIDR block from a subnet. Currently, you can disassociate an IPv6 CIDR block only. You must detach or
     * delete all gateways and resources that are associated with the CIDR block before you can disassociate it.
     */
    public function disassociateSubnetCidrBlock(
        DisassociateSubnetCidrBlockRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateSubnetCidrBlockResult
    {
        /** @var DisassociateSubnetCidrBlockResult */
        return $this->executeOperation(
            DisassociateSubnetCidrBlockOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates the specified subnets from the transit gateway multicast domain.
     */
    public function disassociateTransitGatewayMulticastDomain(
        DisassociateTransitGatewayMulticastDomainRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateTransitGatewayMulticastDomainResult
    {
        /** @var DisassociateTransitGatewayMulticastDomainResult */
        return $this->executeOperation(
            DisassociateTransitGatewayMulticastDomainOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the association between an an attachment and a policy table.
     */
    public function disassociateTransitGatewayPolicyTable(
        DisassociateTransitGatewayPolicyTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateTransitGatewayPolicyTableResult
    {
        /** @var DisassociateTransitGatewayPolicyTableResult */
        return $this->executeOperation(
            DisassociateTransitGatewayPolicyTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates a resource attachment from a transit gateway route table.
     */
    public function disassociateTransitGatewayRouteTable(
        DisassociateTransitGatewayRouteTableRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateTransitGatewayRouteTableResult
    {
        /** @var DisassociateTransitGatewayRouteTableResult */
        return $this->executeOperation(
            DisassociateTransitGatewayRouteTableOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes an association between a branch network interface with a trunk network interface.
     */
    public function disassociateTrunkInterface(
        DisassociateTrunkInterfaceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateTrunkInterfaceResult
    {
        /** @var DisassociateTrunkInterfaceResult */
        return $this->executeOperation(
            DisassociateTrunkInterfaceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disassociates a CIDR block from a VPC. To disassociate the CIDR block, you must specify its association ID. You can
     * get the association ID by using DescribeVpcs. You must detach or delete all gateways and resources that are
     * associated with the CIDR block before you can disassociate it. You cannot disassociate the CIDR block with which you
     * originally created the VPC (the primary CIDR block).
     */
    public function disassociateVpcCidrBlock(
        DisassociateVpcCidrBlockRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateVpcCidrBlockResult
    {
        /** @var DisassociateVpcCidrBlockResult */
        return $this->executeOperation(
            DisassociateVpcCidrBlockOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables Elastic IP address transfer. For more information, see Transfer Elastic IP addresses in the Amazon VPC User
     * Guide.
     */
    public function enableAddressTransfer(
        EnableAddressTransferRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableAddressTransferResult
    {
        /** @var EnableAddressTransferResult */
        return $this->executeOperation(
            EnableAddressTransferOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables Allowed AMIs for your account in the specified Amazon Web Services Region. Two values are accepted: enabled:
     * The image criteria in your Allowed AMIs settings are applied. As a result, only AMIs matching these criteria are
     * discoverable and can be used by your account to launch instances. audit-mode: The image criteria in your Allowed AMIs
     * settings are not applied. No restrictions are placed on AMI discoverability or usage. Users in your account can
     * launch instances using any public AMI or AMI shared with your account. The purpose of audit-mode is to indicate which
     * AMIs will be affected when Allowed AMIs is enabled. In audit-mode, each AMI displays either "ImageAllowed": true or
     * "ImageAllowed": false to indicate whether the AMI will be discoverable and available to users in the account when
     * Allowed AMIs is enabled. The Allowed AMIs feature does not restrict the AMIs owned by your account. Regardless of the
     * criteria you set, the AMIs created by your account will always be discoverable and usable by users in your account.
     * For more information, see Control the discovery and use of AMIs in Amazon EC2 with Allowed AMIs in Amazon EC2 User
     * Guide.
     */
    public function enableAllowedImagesSettings(
        EnableAllowedImagesSettingsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableAllowedImagesSettingsResult
    {
        /** @var EnableAllowedImagesSettingsResult */
        return $this->executeOperation(
            EnableAllowedImagesSettingsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Suppresses application status checks for the specified instances. While suppressed, health checks continue to run but
     * do not affect the instance-level application status. The following rules apply: You can specify a maximum of 100
     * instance IDs for each request. Use DisableApplicationStatusCheckSuppression to resume normal health check reporting.
     * If you do not specify DurationSeconds, suppression continues indefinitely until you call
     * DisableApplicationStatusCheckSuppression.
     */
    public function enableApplicationStatusCheckSuppression(
        ?EnableApplicationStatusCheckSuppressionRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): EnableApplicationStatusCheckSuppressionResult
    {
        /** @var EnableApplicationStatusCheckSuppressionResult */
        return $this->executeOperation(
            EnableApplicationStatusCheckSuppressionOperation::instance(),
            $input ?? new EnableApplicationStatusCheckSuppressionRequest(),
            $overrides
        );
    }

    /**
     * Enables Infrastructure Performance subscriptions.
     */
    public function enableAwsNetworkPerformanceMetricSubscription(
        ?EnableAwsNetworkPerformanceMetricSubscriptionRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): EnableAwsNetworkPerformanceMetricSubscriptionResult
    {
        /** @var EnableAwsNetworkPerformanceMetricSubscriptionResult */
        return $this->executeOperation(
            EnableAwsNetworkPerformanceMetricSubscriptionOperation::instance(),
            $input ?? new EnableAwsNetworkPerformanceMetricSubscriptionRequest(),
            $overrides
        );
    }

    /**
     * Enables EC2 Capacity Manager for your account. This starts data ingestion for your EC2 capacity usage across
     * On-Demand, Spot, and Capacity Reservations. Initial data processing may take several hours to complete.
     */
    public function enableCapacityManager(
        ?EnableCapacityManagerRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): EnableCapacityManagerResult
    {
        /** @var EnableCapacityManagerResult */
        return $this->executeOperation(
            EnableCapacityManagerOperation::instance(),
            $input ?? new EnableCapacityManagerRequest(),
            $overrides
        );
    }

    /**
     * Enables EBS encryption by default for your account in the current Region. After you enable encryption by default, the
     * EBS volumes that you create are always encrypted, either using the default KMS key or the KMS key that you specified
     * when you created each volume. For more information, see Amazon EBS encryption in the Amazon EBS User Guide. Enabling
     * encryption by default has no effect on the encryption status of your existing volumes. After you enable encryption by
     * default, you can no longer launch instances using instance types that do not support encryption. For more
     * information, see Supported instance types.
     */
    public function enableEbsEncryptionByDefault(
        ?EnableEbsEncryptionByDefaultRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): EnableEbsEncryptionByDefaultResult
    {
        /** @var EnableEbsEncryptionByDefaultResult */
        return $this->executeOperation(
            EnableEbsEncryptionByDefaultOperation::instance(),
            $input ?? new EnableEbsEncryptionByDefaultRequest(),
            $overrides
        );
    }

    /**
     * When you enable Windows fast launch for a Windows AMI, images are pre-provisioned, using snapshots to launch
     * instances up to 65% faster. To create the optimized Windows image, Amazon EC2 launches an instance and runs through
     * Sysprep steps, rebooting as required. Then it creates a set of reserved snapshots that are used for subsequent
     * launches. The reserved snapshots are automatically replenished as they are used, depending on your settings for
     * launch frequency. You can only change these settings for Windows AMIs that you own or that have been shared with you.
     */
    public function enableFastLaunch(
        EnableFastLaunchRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableFastLaunchResult
    {
        /** @var EnableFastLaunchResult */
        return $this->executeOperation(
            EnableFastLaunchOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables fast snapshot restores for the specified snapshots in the specified Availability Zones. You get the full
     * benefit of fast snapshot restores after they enter the enabled state. For more information, see Amazon EBS fast
     * snapshot restore in the Amazon EBS User Guide.
     */
    public function enableFastSnapshotRestores(
        EnableFastSnapshotRestoresRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableFastSnapshotRestoresResult
    {
        /** @var EnableFastSnapshotRestoresResult */
        return $this->executeOperation(
            EnableFastSnapshotRestoresOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Re-enables a disabled AMI. The re-enabled AMI is marked as available and can be used for instance launches, appears
     * in describe operations, and can be shared. Amazon Web Services accounts, organizations, and Organizational Units that
     * lost access to the AMI when it was disabled do not regain access automatically. Once the AMI is available, it can be
     * shared with them again. Only the AMI owner can re-enable a disabled AMI. For more information, see Disable an Amazon
     * EC2 AMI in the Amazon EC2 User Guide.
     */
    public function enableImage(EnableImageRequest $input, ?RequestOverrideConfig $overrides = null): EnableImageResult
    {
        /** @var EnableImageResult */
        return $this->executeOperation(
            EnableImageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables block public access for AMIs at the account level in the specified Amazon Web Services Region. This prevents
     * the public sharing of your AMIs. However, if you already have public AMIs, they will remain publicly available. The
     * API can take up to 10 minutes to configure this setting. During this time, if you run GetImageBlockPublicAccessState,
     * the response will be unblocked. When the API has completed the configuration, the response will be block-new-sharing.
     * For more information, see Block public access to your AMIs in the Amazon EC2 User Guide.
     */
    public function enableImageBlockPublicAccess(
        EnableImageBlockPublicAccessRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableImageBlockPublicAccessResult
    {
        /** @var EnableImageBlockPublicAccessResult */
        return $this->executeOperation(
            EnableImageBlockPublicAccessOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables deprecation of the specified AMI at the specified date and time. For more information, see Deprecate an AMI
     * in the Amazon EC2 User Guide.
     */
    public function enableImageDeprecation(
        EnableImageDeprecationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableImageDeprecationResult
    {
        /** @var EnableImageDeprecationResult */
        return $this->executeOperation(
            EnableImageDeprecationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables deregistration protection for an AMI. When deregistration protection is enabled, the AMI can't be
     * deregistered. To allow the AMI to be deregistered, you must first disable deregistration protection. For more
     * information, see Protect an Amazon EC2 AMI from deregistration in the Amazon EC2 User Guide.
     */
    public function enableImageDeregistrationProtection(
        EnableImageDeregistrationProtectionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableImageDeregistrationProtectionResult
    {
        /** @var EnableImageDeregistrationProtectionResult */
        return $this->executeOperation(
            EnableImageDeregistrationProtectionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enable Amazon EC2 instances running in an SQL Server High Availability cluster for SQL Server High Availability
     * instance standby detection monitoring. Once enabled, Amazon Web Services monitors the metadata for the instances to
     * determine whether they are active or standby nodes in the SQL Server High Availability cluster. If the instances are
     * determined to be standby failover nodes, Amazon Web Services automatically applies SQL Server licensing fee waiver
     * for those instances. To register an instance, it must be running a Windows SQL Server license-included AMI and have
     * the Amazon Web Services Systems Manager agent installed and running. Only Windows Server 2019 and later and SQL
     * Server (Standard and Enterprise editions) 2017 and later are supported. For more information, see Prerequisites for
     * using SQL Server High Availability instance standby detection.
     */
    public function enableInstanceSqlHaStandbyDetections(
        EnableInstanceSqlHaStandbyDetectionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableInstanceSqlHaStandbyDetectionsResult
    {
        /** @var EnableInstanceSqlHaStandbyDetectionsResult */
        return $this->executeOperation(
            EnableInstanceSqlHaStandbyDetectionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables Resource Public Key Infrastructure (RPKI) on an existing IPAM internet registry association by providing BGP
     * Public Key Infrastructure (BPKI) certificate details. After enabling, you can create Route Origin Authorizations
     * (ROAs) for prefixes registered with the internet registry.
     */
    public function enableIpamInternetRegistryAssociation(
        EnableIpamInternetRegistryAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableIpamInternetRegistryAssociationResult
    {
        /** @var EnableIpamInternetRegistryAssociationResult */
        return $this->executeOperation(
            EnableIpamInternetRegistryAssociationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enable an Organizations member account as the IPAM admin account. You cannot select the Organizations management
     * account as the IPAM admin account. For more information, see Enable integration with Organizations in the Amazon VPC
     * IPAM User Guide.
     */
    public function enableIpamOrganizationAdminAccount(
        EnableIpamOrganizationAdminAccountRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableIpamOrganizationAdminAccountResult
    {
        /** @var EnableIpamOrganizationAdminAccountResult */
        return $this->executeOperation(
            EnableIpamOrganizationAdminAccountOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables an IPAM policy. An IPAM policy is a set of rules that define how public IPv4 addresses from IPAM pools are
     * allocated to Amazon Web Services resources. Each rule maps an Amazon Web Services service to IPAM pools that the
     * service will use to get IP addresses. A single policy can have multiple rules and be applied to multiple Amazon Web
     * Services Regions. If the IPAM pool run out of addresses then the services fallback to Amazon-provided IP addresses. A
     * policy can be applied to an individual Amazon Web Services account or an entity within Amazon Web Services
     * Organizations. For more information, see Define public IPv4 allocation strategy with IPAM policies in the Amazon VPC
     * IPAM User Guide.
     */
    public function enableIpamPolicy(
        EnableIpamPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableIpamPolicyResult
    {
        /** @var EnableIpamPolicyResult */
        return $this->executeOperation(
            EnableIpamPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Establishes a trust relationship between Reachability Analyzer and Organizations. This operation must be performed by
     * the management account for the organization. After you establish a trust relationship, a user in the management
     * account or a delegated administrator account can run a cross-account analysis using resources from the member
     * accounts.
     */
    public function enableReachabilityAnalyzerOrganizationSharing(
        ?EnableReachabilityAnalyzerOrganizationSharingRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): EnableReachabilityAnalyzerOrganizationSharingResult
    {
        /** @var EnableReachabilityAnalyzerOrganizationSharingResult */
        return $this->executeOperation(
            EnableReachabilityAnalyzerOrganizationSharingOperation::instance(),
            $input ?? new EnableReachabilityAnalyzerOrganizationSharingRequest(),
            $overrides
        );
    }

    /**
     * Defines which route tables the route server can update with routes. When enabled, route server propagation installs
     * the routes in the FIB on the route table you've specified. Route server supports IPv4 and IPv6 route propagation. For
     * more information see Dynamic routing in your VPC with VPC Route Server in the Amazon VPC User Guide.
     */
    public function enableRouteServerPropagation(
        EnableRouteServerPropagationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableRouteServerPropagationResult
    {
        /** @var EnableRouteServerPropagationResult */
        return $this->executeOperation(
            EnableRouteServerPropagationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables access to the EC2 serial console of all instances for your account. By default, access to the EC2 serial
     * console is disabled for your account. For more information, see Manage account access to the EC2 serial console in
     * the Amazon EC2 User Guide.
     */
    public function enableSerialConsoleAccess(
        ?EnableSerialConsoleAccessRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): EnableSerialConsoleAccessResult
    {
        /** @var EnableSerialConsoleAccessResult */
        return $this->executeOperation(
            EnableSerialConsoleAccessOperation::instance(),
            $input ?? new EnableSerialConsoleAccessRequest(),
            $overrides
        );
    }

    /**
     * Enables or modifies the block public access for snapshots setting at the account level for the specified Amazon Web
     * Services Region. After you enable block public access for snapshots in a Region, users can no longer request public
     * sharing for snapshots in that Region. Snapshots that are already publicly shared are either treated as private or
     * they remain publicly shared, depending on the State that you specify. Enabling block public access for snapshots in
     * block all sharing mode does not change the permissions for snapshots that are already publicly shared. Instead, it
     * prevents these snapshots from be publicly visible and publicly accessible. Therefore, the attributes for these
     * snapshots still indicate that they are publicly shared, even though they are not publicly available. If you later
     * disable block public access or change the mode to block new sharing, these snapshots will become publicly available
     * again. For more information, see Block public access for snapshots in the Amazon EBS User Guide.
     */
    public function enableSnapshotBlockPublicAccess(
        EnableSnapshotBlockPublicAccessRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableSnapshotBlockPublicAccessResult
    {
        /** @var EnableSnapshotBlockPublicAccessResult */
        return $this->executeOperation(
            EnableSnapshotBlockPublicAccessOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables the specified attachment to propagate routes to the specified propagation route table.
     */
    public function enableTransitGatewayRouteTablePropagation(
        EnableTransitGatewayRouteTablePropagationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableTransitGatewayRouteTablePropagationResult
    {
        /** @var EnableTransitGatewayRouteTablePropagationResult */
        return $this->executeOperation(
            EnableTransitGatewayRouteTablePropagationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables a virtual private gateway (VGW) to propagate routes to the specified route table of a VPC.
     */
    public function enableVgwRoutePropagation(
        EnableVgwRoutePropagationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            EnableVgwRoutePropagationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables I/O operations for a volume that had I/O operations disabled because the data on the volume was potentially
     * inconsistent.
     */
    public function enableVolumeIO(EnableVolumeIORequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            EnableVolumeIOOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * This action is deprecated. Enables a VPC for ClassicLink. You can then link EC2-Classic instances to your
     * ClassicLink-enabled VPC to allow communication over private IP addresses. You cannot enable your VPC for ClassicLink
     * if any of your VPC route tables have existing routes for address ranges within the 10.0.0.0/8 IP address range,
     * excluding local routes for VPCs in the 10.0.0.0/16 and 10.1.0.0/16 IP address ranges.
     */
    public function enableVpcClassicLink(
        EnableVpcClassicLinkRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableVpcClassicLinkResult
    {
        /** @var EnableVpcClassicLinkResult */
        return $this->executeOperation(
            EnableVpcClassicLinkOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * This action is deprecated. Enables a VPC to support DNS hostname resolution for ClassicLink. If enabled, the DNS
     * hostname of a linked EC2-Classic instance resolves to its private IP address when addressed from an instance in the
     * VPC to which it's linked. Similarly, the DNS hostname of an instance in a VPC resolves to its private IP address when
     * addressed from a linked EC2-Classic instance. You must specify a VPC ID in the request.
     */
    public function enableVpcClassicLinkDnsSupport(
        ?EnableVpcClassicLinkDnsSupportRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): EnableVpcClassicLinkDnsSupportResult
    {
        /** @var EnableVpcClassicLinkDnsSupportResult */
        return $this->executeOperation(
            EnableVpcClassicLinkDnsSupportOperation::instance(),
            $input ?? new EnableVpcClassicLinkDnsSupportRequest(),
            $overrides
        );
    }

    /**
     * Downloads the client certificate revocation list for the specified Client VPN endpoint.
     */
    public function exportClientVpnClientCertificateRevocationList(
        ExportClientVpnClientCertificateRevocationListRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ExportClientVpnClientCertificateRevocationListResult
    {
        /** @var ExportClientVpnClientCertificateRevocationListResult */
        return $this->executeOperation(
            ExportClientVpnClientCertificateRevocationListOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Downloads the contents of the Client VPN endpoint configuration file for the specified Client VPN endpoint. The
     * Client VPN endpoint configuration file includes the Client VPN endpoint and certificate information clients need to
     * establish a connection with the Client VPN endpoint.
     */
    public function exportClientVpnClientConfiguration(
        ExportClientVpnClientConfigurationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ExportClientVpnClientConfigurationResult
    {
        /** @var ExportClientVpnClientConfigurationResult */
        return $this->executeOperation(
            ExportClientVpnClientConfigurationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Exports an Amazon Machine Image (AMI) to a VM file. For more information, see Exporting a VM directly from an Amazon
     * Machine Image (AMI) in the VM Import/Export User Guide.
     */
    public function exportImage(ExportImageRequest $input, ?RequestOverrideConfig $overrides = null): ExportImageResult
    {
        /** @var ExportImageResult */
        return $this->executeOperation(
            ExportImageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Exports routes from the specified transit gateway route table to the specified S3 bucket. By default, all routes are
     * exported. Alternatively, you can filter by CIDR range. The routes are saved to the specified bucket in a JSON file.
     * For more information, see Export route tables to Amazon S3 in the Amazon Web Services Transit Gateways Guide.
     */
    public function exportTransitGatewayRoutes(
        ExportTransitGatewayRoutesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ExportTransitGatewayRoutesResult
    {
        /** @var ExportTransitGatewayRoutesResult */
        return $this->executeOperation(
            ExportTransitGatewayRoutesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Exports the client configuration for a Verified Access instance.
     */
    public function exportVerifiedAccessInstanceClientConfiguration(
        ExportVerifiedAccessInstanceClientConfigurationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ExportVerifiedAccessInstanceClientConfigurationResult
    {
        /** @var ExportVerifiedAccessInstanceClientConfigurationResult */
        return $this->executeOperation(
            ExportVerifiedAccessInstanceClientConfigurationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns the currently negotiated security parameters for an active VPN tunnel, including IKE version, DH groups,
     * encryption algorithms, and integrity algorithms.
     */
    public function getActiveVpnTunnelStatus(
        GetActiveVpnTunnelStatusRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetActiveVpnTunnelStatusResult
    {
        /** @var GetActiveVpnTunnelStatusResult */
        return $this->executeOperation(
            GetActiveVpnTunnelStatusOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets the current state of the Allowed AMIs setting and the list of Allowed AMIs criteria at the account level in the
     * specified Region. The Allowed AMIs feature does not restrict the AMIs owned by your account. Regardless of the
     * criteria you set, the AMIs created by your account will always be discoverable and usable by users in your account.
     * For more information, see Control the discovery and use of AMIs in Amazon EC2 with Allowed AMIs in Amazon EC2 User
     * Guide.
     */
    public function getAllowedImagesSettings(
        ?GetAllowedImagesSettingsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetAllowedImagesSettingsResult
    {
        /** @var GetAllowedImagesSettingsResult */
        return $this->executeOperation(
            GetAllowedImagesSettingsOperation::instance(),
            $input ?? new GetAllowedImagesSettingsRequest(),
            $overrides
        );
    }

    /**
     * Returns the IAM roles that are associated with the specified ACM (ACM) certificate. It also returns the name of the
     * Amazon S3 bucket and the Amazon S3 object key where the certificate, certificate chain, and encrypted private key
     * bundle are stored, and the ARN of the KMS key that's used to encrypt the private key.
     */
    public function getAssociatedEnclaveCertificateIamRoles(
        GetAssociatedEnclaveCertificateIamRolesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetAssociatedEnclaveCertificateIamRolesResult
    {
        /** @var GetAssociatedEnclaveCertificateIamRolesResult */
        return $this->executeOperation(
            GetAssociatedEnclaveCertificateIamRolesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets information about the IPv6 CIDR block associations for a specified IPv6 address pool.
     */
    public function getAssociatedIpv6PoolCidrs(
        GetAssociatedIpv6PoolCidrsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetAssociatedIpv6PoolCidrsResult
    {
        /** @var GetAssociatedIpv6PoolCidrsResult */
        return $this->executeOperation(
            GetAssociatedIpv6PoolCidrsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getAssociatedIpv6PoolCidrs()}.
     *
     * @return Paginator<GetAssociatedIpv6PoolCidrsResult>
     */
    public function getAssociatedIpv6PoolCidrsPaginated(GetAssociatedIpv6PoolCidrsRequest $input): Paginator
    {
        return $this->createPaginator(
            GetAssociatedIpv6PoolCidrsOperation::instance(),
            $input,
            GetAssociatedIpv6PoolCidrsResult::class
        );
    }

    /**
     * Gets network performance data.
     */
    public function getAwsNetworkPerformanceData(
        ?GetAwsNetworkPerformanceDataRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetAwsNetworkPerformanceDataResult
    {
        /** @var GetAwsNetworkPerformanceDataResult */
        return $this->executeOperation(
            GetAwsNetworkPerformanceDataOperation::instance(),
            $input ?? new GetAwsNetworkPerformanceDataRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getAwsNetworkPerformanceData()}.
     *
     * @return Paginator<GetAwsNetworkPerformanceDataResult>
     */
    public function getAwsNetworkPerformanceDataPaginated(?GetAwsNetworkPerformanceDataRequest $input = null): Paginator
    {
        return $this->createPaginator(
            GetAwsNetworkPerformanceDataOperation::instance(),
            $input ?? new GetAwsNetworkPerformanceDataRequest(),
            GetAwsNetworkPerformanceDataResult::class
        );
    }

    /**
     * Retrieves the current configuration and status of EC2 Capacity Manager for your account, including enablement status,
     * Organizations access settings, and data ingestion status.
     */
    public function getCapacityManagerAttributes(
        ?GetCapacityManagerAttributesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetCapacityManagerAttributesResult
    {
        /** @var GetCapacityManagerAttributesResult */
        return $this->executeOperation(
            GetCapacityManagerAttributesOperation::instance(),
            $input ?? new GetCapacityManagerAttributesRequest(),
            $overrides
        );
    }

    /**
     * Retrieves capacity usage metrics for your EC2 resources. Returns time-series data for metrics like unused capacity,
     * utilization rates, and costs across On-Demand, Spot, and Capacity Reservations. Data can be grouped and filtered by
     * various dimensions such as region, account, and instance family.
     */
    public function getCapacityManagerMetricData(
        GetCapacityManagerMetricDataRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetCapacityManagerMetricDataResult
    {
        /** @var GetCapacityManagerMetricDataResult */
        return $this->executeOperation(
            GetCapacityManagerMetricDataOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getCapacityManagerMetricData()}.
     *
     * @return Paginator<GetCapacityManagerMetricDataResult>
     */
    public function getCapacityManagerMetricDataPaginated(GetCapacityManagerMetricDataRequest $input): Paginator
    {
        return $this->createPaginator(
            GetCapacityManagerMetricDataOperation::instance(),
            $input,
            GetCapacityManagerMetricDataResult::class
        );
    }

    /**
     * Retrieves the available dimension values for capacity metrics within a specified time range. This is useful for
     * discovering what accounts, regions, instance families, and other dimensions have data available for filtering and
     * grouping.
     */
    public function getCapacityManagerMetricDimensions(
        GetCapacityManagerMetricDimensionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetCapacityManagerMetricDimensionsResult
    {
        /** @var GetCapacityManagerMetricDimensionsResult */
        return $this->executeOperation(
            GetCapacityManagerMetricDimensionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getCapacityManagerMetricDimensions()}.
     *
     * @return Paginator<GetCapacityManagerMetricDimensionsResult>
     */
    public function getCapacityManagerMetricDimensionsPaginated(
        GetCapacityManagerMetricDimensionsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetCapacityManagerMetricDimensionsOperation::instance(),
            $input,
            GetCapacityManagerMetricDimensionsResult::class
        );
    }

    /**
     * Retrieves the tag keys that are currently being monitored by EC2 Capacity Manager. Monitored tag keys are included as
     * dimensions in capacity metric data, enabling you to group and filter metrics by tag values.
     */
    public function getCapacityManagerMonitoredTagKeys(
        ?GetCapacityManagerMonitoredTagKeysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetCapacityManagerMonitoredTagKeysResult
    {
        /** @var GetCapacityManagerMonitoredTagKeysResult */
        return $this->executeOperation(
            GetCapacityManagerMonitoredTagKeysOperation::instance(),
            $input ?? new GetCapacityManagerMonitoredTagKeysRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getCapacityManagerMonitoredTagKeys()}.
     *
     * @return Paginator<GetCapacityManagerMonitoredTagKeysResult>
     */
    public function getCapacityManagerMonitoredTagKeysPaginated(
        ?GetCapacityManagerMonitoredTagKeysRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            GetCapacityManagerMonitoredTagKeysOperation::instance(),
            $input ?? new GetCapacityManagerMonitoredTagKeysRequest(),
            GetCapacityManagerMonitoredTagKeysResult::class
        );
    }

    /**
     * Scores how well each instance type and Availability Zone combination can support a capacity request, based on current
     * Amazon EC2 capacity. The response includes a score for each combination and an aggregate score for all combinations
     * in the request. This action doesn't launch or reserve instances, and a score doesn't guarantee that a later launch
     * will succeed. Call this action in the Region where you turned on Capacity Manager. A single request can include
     * Availability Zones in any Region. Real-time supportability checks are available only to Amazon Web Services Support
     * customers on the Unified Operations plan. For more information, see Check supportability in the Amazon EC2 User
     * Guide.
     */
    public function getCapacityManagerSupportabilityScores(
        GetCapacityManagerSupportabilityScoresRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetCapacityManagerSupportabilityScoresResult
    {
        /** @var GetCapacityManagerSupportabilityScoresResult */
        return $this->executeOperation(
            GetCapacityManagerSupportabilityScoresOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets usage information about a Capacity Reservation. If the Capacity Reservation is shared, it shows usage
     * information for the Capacity Reservation owner and each Amazon Web Services account that is currently using the
     * shared capacity. If the Capacity Reservation is not shared, it shows only the Capacity Reservation owner's usage.
     */
    public function getCapacityReservationUsage(
        GetCapacityReservationUsageRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetCapacityReservationUsageResult
    {
        /** @var GetCapacityReservationUsageResult */
        return $this->executeOperation(
            GetCapacityReservationUsageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the authorization policy for a Client VPN endpoint.
     */
    public function getClientVpnEndpointAuthorizationPolicy(
        GetClientVpnEndpointAuthorizationPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetClientVpnEndpointAuthorizationPolicyResult
    {
        /** @var GetClientVpnEndpointAuthorizationPolicyResult */
        return $this->executeOperation(
            GetClientVpnEndpointAuthorizationPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the allocations from the specified customer-owned address pool.
     */
    public function getCoipPoolUsage(
        GetCoipPoolUsageRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetCoipPoolUsageResult
    {
        /** @var GetCoipPoolUsageResult */
        return $this->executeOperation(
            GetCoipPoolUsageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets the console output for the specified instance. For Linux instances, the instance console output displays the
     * exact console output that would normally be displayed on a physical monitor attached to a computer. For Windows
     * instances, the instance console output includes the last three system event log errors. For more information, see
     * Instance console output in the Amazon EC2 User Guide.
     */
    public function getConsoleOutput(
        GetConsoleOutputRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetConsoleOutputResult
    {
        /** @var GetConsoleOutputResult */
        return $this->executeOperation(
            GetConsoleOutputOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieve a JPG-format screenshot of a running instance to help with troubleshooting. The returned content is
     * Base64-encoded. For more information, see Instance console output in the Amazon EC2 User Guide.
     */
    public function getConsoleScreenshot(
        GetConsoleScreenshotRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetConsoleScreenshotResult
    {
        /** @var GetConsoleScreenshotResult */
        return $this->executeOperation(
            GetConsoleScreenshotOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves a summary of the account status report. To view the full report, download it from the Amazon S3 bucket
     * where it was saved. Reports are accessible only when they have the complete status. Reports with other statuses
     * (running, cancelled, or error) are not available in the S3 bucket. For more information about downloading objects
     * from an S3 bucket, see Downloading objects in the Amazon Simple Storage Service User Guide. For more information, see
     * Generating the account status report for declarative policies in the Amazon Web Services Organizations User Guide.
     */
    public function getDeclarativePoliciesReportSummary(
        GetDeclarativePoliciesReportSummaryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDeclarativePoliciesReportSummaryResult
    {
        /** @var GetDeclarativePoliciesReportSummaryResult */
        return $this->executeOperation(
            GetDeclarativePoliciesReportSummaryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the default credit option for CPU usage of a burstable performance instance family. For more information,
     * see Burstable performance instances in the Amazon EC2 User Guide.
     */
    public function getDefaultCreditSpecification(
        GetDefaultCreditSpecificationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDefaultCreditSpecificationResult
    {
        /** @var GetDefaultCreditSpecificationResult */
        return $this->executeOperation(
            GetDefaultCreditSpecificationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the default KMS key for EBS encryption by default for your account in this Region. For more information,
     * see Amazon EBS encryption in the Amazon EBS User Guide.
     */
    public function getEbsDefaultKmsKeyId(
        ?GetEbsDefaultKmsKeyIdRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetEbsDefaultKmsKeyIdResult
    {
        /** @var GetEbsDefaultKmsKeyIdResult */
        return $this->executeOperation(
            GetEbsDefaultKmsKeyIdOperation::instance(),
            $input ?? new GetEbsDefaultKmsKeyIdRequest(),
            $overrides
        );
    }

    /**
     * Describes whether EBS encryption by default is enabled for your account in the current Region. For more information,
     * see Amazon EBS encryption in the Amazon EBS User Guide.
     */
    public function getEbsEncryptionByDefault(
        ?GetEbsEncryptionByDefaultRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetEbsEncryptionByDefaultResult
    {
        /** @var GetEbsEncryptionByDefaultResult */
        return $this->executeOperation(
            GetEbsEncryptionByDefaultOperation::instance(),
            $input ?? new GetEbsEncryptionByDefaultRequest(),
            $overrides
        );
    }

    /**
     * Gets the enabled IPAM policy. An IPAM policy is a set of rules that define how public IPv4 addresses from IPAM pools
     * are allocated to Amazon Web Services resources. Each rule maps an Amazon Web Services service to IPAM pools that the
     * service will use to get IP addresses. A single policy can have multiple rules and be applied to multiple Amazon Web
     * Services Regions. If the IPAM pool run out of addresses then the services fallback to Amazon-provided IP addresses. A
     * policy can be applied to an individual Amazon Web Services account or an entity within Amazon Web Services
     * Organizations.
     */
    public function getEnabledIpamPolicy(
        ?GetEnabledIpamPolicyRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetEnabledIpamPolicyResult
    {
        /** @var GetEnabledIpamPolicyResult */
        return $this->executeOperation(
            GetEnabledIpamPolicyOperation::instance(),
            $input ?? new GetEnabledIpamPolicyRequest(),
            $overrides
        );
    }

    /**
     * Generates a CloudFormation template that streamlines and automates the integration of VPC flow logs with Amazon
     * Athena. This make it easier for you to query and gain insights from VPC flow logs data. Based on the information that
     * you provide, we configure resources in the template to do the following: Create a table in Athena that maps fields to
     * a custom log format Create a Lambda function that updates the table with new partitions on a daily, weekly, or
     * monthly basis Create a table partitioned between two timestamps in the past Create a set of named queries in Athena
     * that you can use to get started quickly GetFlowLogsIntegrationTemplate does not support integration between Amazon
     * Web Services Transit Gateway Flow Logs or Amazon Web Services Cloud WAN Flow Logs and Amazon Athena.
     */
    public function getFlowLogsIntegrationTemplate(
        GetFlowLogsIntegrationTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetFlowLogsIntegrationTemplateResult
    {
        /** @var GetFlowLogsIntegrationTemplateResult */
        return $this->executeOperation(
            GetFlowLogsIntegrationTemplateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Lists the resource groups to which a Capacity Reservation has been added.
     */
    public function getGroupsForCapacityReservation(
        GetGroupsForCapacityReservationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetGroupsForCapacityReservationResult
    {
        /** @var GetGroupsForCapacityReservationResult */
        return $this->executeOperation(
            GetGroupsForCapacityReservationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getGroupsForCapacityReservation()}.
     *
     * @return Paginator<GetGroupsForCapacityReservationResult>
     */
    public function getGroupsForCapacityReservationPaginated(GetGroupsForCapacityReservationRequest $input): Paginator
    {
        return $this->createPaginator(
            GetGroupsForCapacityReservationOperation::instance(),
            $input,
            GetGroupsForCapacityReservationResult::class
        );
    }

    /**
     * Preview a reservation purchase with configurations that match those of your Dedicated Host. You must have active
     * Dedicated Hosts in your account before you purchase a reservation. This is a preview of the PurchaseHostReservation
     * action and does not result in the offering being purchased.
     */
    public function getHostReservationPurchasePreview(
        GetHostReservationPurchasePreviewRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetHostReservationPurchasePreviewResult
    {
        /** @var GetHostReservationPurchasePreviewResult */
        return $this->executeOperation(
            GetHostReservationPurchasePreviewOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the ancestry chain of the specified AMI, tracing its lineage back to the root AMI. For more information,
     * see AMI ancestry in Amazon EC2 User Guide.
     */
    public function getImageAncestry(
        GetImageAncestryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetImageAncestryResult
    {
        /** @var GetImageAncestryResult */
        return $this->executeOperation(
            GetImageAncestryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets the current state of block public access for AMIs at the account level in the specified Amazon Web Services
     * Region. For more information, see Block public access to your AMIs in the Amazon EC2 User Guide.
     */
    public function getImageBlockPublicAccessState(
        ?GetImageBlockPublicAccessStateRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetImageBlockPublicAccessStateResult
    {
        /** @var GetImageBlockPublicAccessStateResult */
        return $this->executeOperation(
            GetImageBlockPublicAccessStateOperation::instance(),
            $input ?? new GetImageBlockPublicAccessStateRequest(),
            $overrides
        );
    }

    /**
     * Describes the Amazon Inspector vulnerability findings for the specified AMI. You can get findings for AMIs that you
     * own, AMIs that are shared with you, and public AMIs. Amazon Inspector returns findings only for AMIs that it has
     * scanned.
     */
    public function getImageFindings(
        GetImageFindingsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetImageFindingsResult
    {
        /** @var GetImageFindingsResult */
        return $this->executeOperation(
            GetImageFindingsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getImageFindings()}.
     *
     * @return Paginator<GetImageFindingsResult>
     */
    public function getImageFindingsPaginated(GetImageFindingsRequest $input): Paginator
    {
        return $this->createPaginator(
            GetImageFindingsOperation::instance(),
            $input,
            GetImageFindingsResult::class
        );
    }

    /**
     * Gets the default instance metadata service (IMDS) settings that are set at the account level in the specified Amazon
     * Web Services  Region. For more information, see Order of precedence for instance metadata options in the Amazon EC2
     * User Guide.
     */
    public function getInstanceMetadataDefaults(
        ?GetInstanceMetadataDefaultsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetInstanceMetadataDefaultsResult
    {
        /** @var GetInstanceMetadataDefaultsResult */
        return $this->executeOperation(
            GetInstanceMetadataDefaultsOperation::instance(),
            $input ?? new GetInstanceMetadataDefaultsRequest(),
            $overrides
        );
    }

    /**
     * Gets the public endorsement key associated with the Nitro Trusted Platform Module (NitroTPM) for the specified
     * instance.
     */
    public function getInstanceTpmEkPub(
        GetInstanceTpmEkPubRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetInstanceTpmEkPubResult
    {
        /** @var GetInstanceTpmEkPubResult */
        return $this->executeOperation(
            GetInstanceTpmEkPubOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns a list of instance types with the specified instance attributes. You can use the response to preview the
     * instance types without launching instances. Note that the response does not consider capacity. When you specify
     * multiple parameters, you get instance types that satisfy all of the specified parameters. If you specify multiple
     * values for a parameter, you get instance types that satisfy any of the specified values. For more information, see
     * Preview instance types with specified attributes, Specify attributes for instance type selection for EC2 Fleet or
     * Spot Fleet, and Spot placement score in the Amazon EC2 User Guide, and Creating mixed instance groups using
     * attribute-based instance type selection in the Amazon EC2 Auto Scaling User Guide.
     */
    public function getInstanceTypesFromInstanceRequirements(
        GetInstanceTypesFromInstanceRequirementsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetInstanceTypesFromInstanceRequirementsResult
    {
        /** @var GetInstanceTypesFromInstanceRequirementsResult */
        return $this->executeOperation(
            GetInstanceTypesFromInstanceRequirementsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getInstanceTypesFromInstanceRequirements()}.
     *
     * @return Paginator<GetInstanceTypesFromInstanceRequirementsResult>
     */
    public function getInstanceTypesFromInstanceRequirementsPaginated(
        GetInstanceTypesFromInstanceRequirementsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetInstanceTypesFromInstanceRequirementsOperation::instance(),
            $input,
            GetInstanceTypesFromInstanceRequirementsResult::class
        );
    }

    /**
     * A binary representation of the UEFI variable store. Only non-volatile variables are stored. This is a base64 encoded
     * and zlib compressed binary value that must be properly encoded. When you use register-image to create an AMI, you can
     * create an exact copy of your variable store by passing the UEFI data in the UefiData parameter. You can modify the
     * UEFI data by using the python-uefivars tool on GitHub. You can use the tool to convert the UEFI data into a
     * human-readable format (JSON), which you can inspect and modify, and then convert back into the binary format to use
     * with register-image. For more information, see UEFI Secure Boot in the Amazon EC2 User Guide.
     */
    public function getInstanceUefiData(
        GetInstanceUefiDataRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetInstanceUefiDataResult
    {
        /** @var GetInstanceUefiDataResult */
        return $this->executeOperation(
            GetInstanceUefiDataOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieve historical information about a CIDR within an IPAM scope. For more information, see View the history of IP
     * addresses in the Amazon VPC IPAM User Guide.
     */
    public function getIpamAddressHistory(
        GetIpamAddressHistoryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamAddressHistoryResult
    {
        /** @var GetIpamAddressHistoryResult */
        return $this->executeOperation(
            GetIpamAddressHistoryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getIpamAddressHistory()}.
     *
     * @return Paginator<GetIpamAddressHistoryResult>
     */
    public function getIpamAddressHistoryPaginated(GetIpamAddressHistoryRequest $input): Paginator
    {
        return $this->createPaginator(
            GetIpamAddressHistoryOperation::instance(),
            $input,
            GetIpamAddressHistoryResult::class
        );
    }

    /**
     * Gets IPAM discovered accounts. A discovered account is an Amazon Web Services account that is monitored under a
     * resource discovery. If you have integrated IPAM with Amazon Web Services Organizations, all accounts in the
     * organization are discovered accounts. Only the IPAM account can get all discovered accounts in the organization.
     */
    public function getIpamDiscoveredAccounts(
        GetIpamDiscoveredAccountsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamDiscoveredAccountsResult
    {
        /** @var GetIpamDiscoveredAccountsResult */
        return $this->executeOperation(
            GetIpamDiscoveredAccountsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getIpamDiscoveredAccounts()}.
     *
     * @return Paginator<GetIpamDiscoveredAccountsResult>
     */
    public function getIpamDiscoveredAccountsPaginated(GetIpamDiscoveredAccountsRequest $input): Paginator
    {
        return $this->createPaginator(
            GetIpamDiscoveredAccountsOperation::instance(),
            $input,
            GetIpamDiscoveredAccountsResult::class
        );
    }

    /**
     * Gets the public IP addresses that have been discovered by IPAM.
     */
    public function getIpamDiscoveredPublicAddresses(
        GetIpamDiscoveredPublicAddressesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamDiscoveredPublicAddressesResult
    {
        /** @var GetIpamDiscoveredPublicAddressesResult */
        return $this->executeOperation(
            GetIpamDiscoveredPublicAddressesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns the resource CIDRs that are monitored as part of a resource discovery. A discovered resource is a resource
     * CIDR monitored under a resource discovery. The following resources can be discovered: VPCs, Public IPv4 pools, VPC
     * subnets, and Elastic IP addresses.
     */
    public function getIpamDiscoveredResourceCidrs(
        GetIpamDiscoveredResourceCidrsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamDiscoveredResourceCidrsResult
    {
        /** @var GetIpamDiscoveredResourceCidrsResult */
        return $this->executeOperation(
            GetIpamDiscoveredResourceCidrsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getIpamDiscoveredResourceCidrs()}.
     *
     * @return Paginator<GetIpamDiscoveredResourceCidrsResult>
     */
    public function getIpamDiscoveredResourceCidrsPaginated(GetIpamDiscoveredResourceCidrsRequest $input): Paginator
    {
        return $this->createPaginator(
            GetIpamDiscoveredResourceCidrsOperation::instance(),
            $input,
            GetIpamDiscoveredResourceCidrsResult::class
        );
    }

    /**
     * Retrieves Border Gateway Protocol (BGP) routes discovered by IPAM resource discovery for a specified Region. Use this
     * operation to view the Bring Your Own IP (BYOIP) address ranges that are currently advertised through BGP. We
     * recommend using pagination to ensure that the operation returns quickly and successfully.
     */
    public function getIpamDiscoveredRoutes(
        GetIpamDiscoveredRoutesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamDiscoveredRoutesResult
    {
        /** @var GetIpamDiscoveredRoutesResult */
        return $this->executeOperation(
            GetIpamDiscoveredRoutesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves Autonomous System Numbers (ASNs) registered with an internet registry for an IPAM internet registry
     * association. We recommend using pagination to ensure that the operation returns quickly and successfully.
     */
    public function getIpamInternetRegistryAssociationAsns(
        GetIpamInternetRegistryAssociationAsnsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamInternetRegistryAssociationAsnsResult
    {
        /** @var GetIpamInternetRegistryAssociationAsnsResult */
        return $this->executeOperation(
            GetIpamInternetRegistryAssociationAsnsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves IP address CIDRs registered with an internet registry for an IPAM internet registry association. We
     * recommend using pagination to ensure that the operation returns quickly and successfully.
     */
    public function getIpamInternetRegistryAssociationCidrs(
        GetIpamInternetRegistryAssociationCidrsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamInternetRegistryAssociationCidrsResult
    {
        /** @var GetIpamInternetRegistryAssociationCidrsResult */
        return $this->executeOperation(
            GetIpamInternetRegistryAssociationCidrsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets the allocation rules for an IPAM policy. An IPAM policy is a set of rules that define how public IPv4 addresses
     * from IPAM pools are allocated to Amazon Web Services resources. Each rule maps an Amazon Web Services service to IPAM
     * pools that the service will use to get IP addresses. A single policy can have multiple rules and be applied to
     * multiple Amazon Web Services Regions. If the IPAM pool run out of addresses then the services fallback to
     * Amazon-provided IP addresses. A policy can be applied to an individual Amazon Web Services account or an entity
     * within Amazon Web Services Organizations. Allocation rules are optional configurations within an IPAM policy that map
     * Amazon Web Services resource types to specific IPAM pools. If no rules are defined, the resource types default to
     * using Amazon-provided IP addresses.
     */
    public function getIpamPolicyAllocationRules(
        GetIpamPolicyAllocationRulesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamPolicyAllocationRulesResult
    {
        /** @var GetIpamPolicyAllocationRulesResult */
        return $this->executeOperation(
            GetIpamPolicyAllocationRulesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets the Amazon Web Services Organizations targets for an IPAM policy. An IPAM policy is a set of rules that define
     * how public IPv4 addresses from IPAM pools are allocated to Amazon Web Services resources. Each rule maps an Amazon
     * Web Services service to IPAM pools that the service will use to get IP addresses. A single policy can have multiple
     * rules and be applied to multiple Amazon Web Services Regions. If the IPAM pool run out of addresses then the services
     * fallback to Amazon-provided IP addresses. A policy can be applied to an individual Amazon Web Services account or an
     * entity within Amazon Web Services Organizations. A target can be an individual Amazon Web Services account or an
     * entity within an Amazon Web Services Organization to which an IPAM policy can be applied.
     */
    public function getIpamPolicyOrganizationTargets(
        GetIpamPolicyOrganizationTargetsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamPolicyOrganizationTargetsResult
    {
        /** @var GetIpamPolicyOrganizationTargetsResult */
        return $this->executeOperation(
            GetIpamPolicyOrganizationTargetsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Get a list of all the CIDR allocations in an IPAM pool. The Region you use should be the IPAM pool locale. The locale
     * is the Amazon Web Services Region where this IPAM pool is available for allocations. If you use this action after
     * AllocateIpamPoolCidr or ReleaseIpamPoolAllocation, note that all EC2 API actions follow an eventual consistency
     * model.
     */
    public function getIpamPoolAllocations(
        GetIpamPoolAllocationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamPoolAllocationsResult
    {
        /** @var GetIpamPoolAllocationsResult */
        return $this->executeOperation(
            GetIpamPoolAllocationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getIpamPoolAllocations()}.
     *
     * @return Paginator<GetIpamPoolAllocationsResult>
     */
    public function getIpamPoolAllocationsPaginated(GetIpamPoolAllocationsRequest $input): Paginator
    {
        return $this->createPaginator(
            GetIpamPoolAllocationsOperation::instance(),
            $input,
            GetIpamPoolAllocationsResult::class
        );
    }

    /**
     * Get the CIDRs provisioned to an IPAM pool.
     */
    public function getIpamPoolCidrs(
        GetIpamPoolCidrsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamPoolCidrsResult
    {
        /** @var GetIpamPoolCidrsResult */
        return $this->executeOperation(
            GetIpamPoolCidrsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getIpamPoolCidrs()}.
     *
     * @return Paginator<GetIpamPoolCidrsResult>
     */
    public function getIpamPoolCidrsPaginated(GetIpamPoolCidrsRequest $input): Paginator
    {
        return $this->createPaginator(
            GetIpamPoolCidrsOperation::instance(),
            $input,
            GetIpamPoolCidrsResult::class
        );
    }

    /**
     * Retrieves the CIDR selection rules for an IPAM prefix list resolver. Use this operation to view the business logic
     * that determines which CIDRs are selected for synchronization with prefix lists.
     */
    public function getIpamPrefixListResolverRules(
        GetIpamPrefixListResolverRulesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamPrefixListResolverRulesResult
    {
        /** @var GetIpamPrefixListResolverRulesResult */
        return $this->executeOperation(
            GetIpamPrefixListResolverRulesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getIpamPrefixListResolverRules()}.
     *
     * @return Paginator<GetIpamPrefixListResolverRulesResult>
     */
    public function getIpamPrefixListResolverRulesPaginated(GetIpamPrefixListResolverRulesRequest $input): Paginator
    {
        return $this->createPaginator(
            GetIpamPrefixListResolverRulesOperation::instance(),
            $input,
            GetIpamPrefixListResolverRulesResult::class
        );
    }

    /**
     * Retrieves the CIDR entries for a specific version of an IPAM prefix list resolver. This shows the actual CIDRs that
     * were selected and synchronized at a particular point in time.
     */
    public function getIpamPrefixListResolverVersionEntries(
        GetIpamPrefixListResolverVersionEntriesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamPrefixListResolverVersionEntriesResult
    {
        /** @var GetIpamPrefixListResolverVersionEntriesResult */
        return $this->executeOperation(
            GetIpamPrefixListResolverVersionEntriesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getIpamPrefixListResolverVersionEntries()}.
     *
     * @return Paginator<GetIpamPrefixListResolverVersionEntriesResult>
     */
    public function getIpamPrefixListResolverVersionEntriesPaginated(
        GetIpamPrefixListResolverVersionEntriesRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetIpamPrefixListResolverVersionEntriesOperation::instance(),
            $input,
            GetIpamPrefixListResolverVersionEntriesResult::class
        );
    }

    /**
     * Retrieves version information for an IPAM prefix list resolver. Each version is a snapshot of what CIDRs matched your
     * rules at that moment in time. The version number increments every time the CIDR list changes due to infrastructure
     * changes. Version example: Initial State (Version 1) Production environment: vpc-prod-web (10.1.0.0/16) - tagged
     * env=prod vpc-prod-db (10.2.0.0/16) - tagged env=prod Resolver rule: Include all VPCs tagged env=prod Version 1 CIDRs:
     * 10.1.0.0/16, 10.2.0.0/16 Infrastructure Change (Version 2) New VPC added: vpc-prod-api (10.3.0.0/16) - tagged
     * env=prod IPAM automatically detects the change and creates a new version. Version 2 CIDRs: 10.1.0.0/16, 10.2.0.0/16,
     * 10.3.0.0/16
     */
    public function getIpamPrefixListResolverVersions(
        GetIpamPrefixListResolverVersionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamPrefixListResolverVersionsResult
    {
        /** @var GetIpamPrefixListResolverVersionsResult */
        return $this->executeOperation(
            GetIpamPrefixListResolverVersionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getIpamPrefixListResolverVersions()}.
     *
     * @return Paginator<GetIpamPrefixListResolverVersionsResult>
     */
    public function getIpamPrefixListResolverVersionsPaginated(
        GetIpamPrefixListResolverVersionsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetIpamPrefixListResolverVersionsOperation::instance(),
            $input,
            GetIpamPrefixListResolverVersionsResult::class
        );
    }

    /**
     * Returns resource CIDRs managed by IPAM in a given scope. If an IPAM is associated with more than one resource
     * discovery, the resource CIDRs across all of the resource discoveries is returned. A resource discovery is an IPAM
     * component that enables IPAM to manage and monitor resources that belong to the owning account.
     */
    public function getIpamResourceCidrs(
        GetIpamResourceCidrsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamResourceCidrsResult
    {
        /** @var GetIpamResourceCidrsResult */
        return $this->executeOperation(
            GetIpamResourceCidrsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getIpamResourceCidrs()}.
     *
     * @return Paginator<GetIpamResourceCidrsResult>
     */
    public function getIpamResourceCidrsPaginated(GetIpamResourceCidrsRequest $input): Paginator
    {
        return $this->createPaginator(
            GetIpamResourceCidrsOperation::instance(),
            $input,
            GetIpamResourceCidrsResult::class
        );
    }

    /**
     * Retrieves the current Route Origin Authorizations (ROAs) published to the RPKI for an IPAM internet registry
     * association. We recommend using pagination to ensure that the operation returns quickly and successfully.
     */
    public function getIpamRouteOriginAuthorizations(
        GetIpamRouteOriginAuthorizationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamRouteOriginAuthorizationsResult
    {
        /** @var GetIpamRouteOriginAuthorizationsResult */
        return $this->executeOperation(
            GetIpamRouteOriginAuthorizationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves route protection findings for an IPAM. Route protection findings show the Resource Public Key
     * Infrastructure (RPKI) validation status of your Bring Your Own IP (BYOIP) routes. Findings identify routes that have
     * valid, invalid, or unknown validation states. We recommend using pagination to ensure that the operation returns
     * quickly and successfully.
     */
    public function getIpamRouteProtectionFindings(
        GetIpamRouteProtectionFindingsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamRouteProtectionFindingsResult
    {
        /** @var GetIpamRouteProtectionFindingsResult */
        return $this->executeOperation(
            GetIpamRouteProtectionFindingsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the history of routing policy registration changes for an IPAM internet registry association. We recommend
     * using pagination to ensure that the operation returns quickly and successfully.
     */
    public function getIpamRoutingPolicyRegistrationDeltas(
        GetIpamRoutingPolicyRegistrationDeltasRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamRoutingPolicyRegistrationDeltasResult
    {
        /** @var GetIpamRoutingPolicyRegistrationDeltasResult */
        return $this->executeOperation(
            GetIpamRoutingPolicyRegistrationDeltasOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves routing policy registrations for an IPAM internet registry association. Each registration represents a
     * Route Origin Authorization (ROA) that has been created or is pending publication to the RPKI. We recommend using
     * pagination to ensure that the operation returns quickly and successfully.
     */
    public function getIpamRoutingPolicyRegistrations(
        GetIpamRoutingPolicyRegistrationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetIpamRoutingPolicyRegistrationsResult
    {
        /** @var GetIpamRoutingPolicyRegistrationsResult */
        return $this->executeOperation(
            GetIpamRoutingPolicyRegistrationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the configuration data of the specified instance. You can use this data to create a launch template. This
     * action calls on other describe actions to get instance information. Depending on your instance configuration, you may
     * need to allow the following actions in your IAM policy: DescribeSpotInstanceRequests,
     * DescribeInstanceCreditSpecifications, DescribeVolumes, and DescribeInstanceAttribute. Or, you can allow describe*
     * depending on your instance requirements.
     */
    public function getLaunchTemplateData(
        GetLaunchTemplateDataRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetLaunchTemplateDataResult
    {
        /** @var GetLaunchTemplateDataResult */
        return $this->executeOperation(
            GetLaunchTemplateDataOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets information about the resources that are associated with the specified managed prefix list.
     */
    public function getManagedPrefixListAssociations(
        GetManagedPrefixListAssociationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetManagedPrefixListAssociationsResult
    {
        /** @var GetManagedPrefixListAssociationsResult */
        return $this->executeOperation(
            GetManagedPrefixListAssociationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getManagedPrefixListAssociations()}.
     *
     * @return Paginator<GetManagedPrefixListAssociationsResult>
     */
    public function getManagedPrefixListAssociationsPaginated(GetManagedPrefixListAssociationsRequest $input): Paginator
    {
        return $this->createPaginator(
            GetManagedPrefixListAssociationsOperation::instance(),
            $input,
            GetManagedPrefixListAssociationsResult::class
        );
    }

    /**
     * Gets information about the entries for a specified managed prefix list.
     */
    public function getManagedPrefixListEntries(
        GetManagedPrefixListEntriesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetManagedPrefixListEntriesResult
    {
        /** @var GetManagedPrefixListEntriesResult */
        return $this->executeOperation(
            GetManagedPrefixListEntriesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getManagedPrefixListEntries()}.
     *
     * @return Paginator<GetManagedPrefixListEntriesResult>
     */
    public function getManagedPrefixListEntriesPaginated(GetManagedPrefixListEntriesRequest $input): Paginator
    {
        return $this->createPaginator(
            GetManagedPrefixListEntriesOperation::instance(),
            $input,
            GetManagedPrefixListEntriesResult::class
        );
    }

    /**
     * Retrieves the managed resource visibility configuration for the account. The response indicates whether managed
     * resources are hidden or visible by default.
     */
    public function getManagedResourceVisibility(
        ?GetManagedResourceVisibilityRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetManagedResourceVisibilityResult
    {
        /** @var GetManagedResourceVisibilityResult */
        return $this->executeOperation(
            GetManagedResourceVisibilityOperation::instance(),
            $input ?? new GetManagedResourceVisibilityRequest(),
            $overrides
        );
    }

    /**
     * Gets the findings for the specified Network Access Scope analysis.
     */
    public function getNetworkInsightsAccessScopeAnalysisFindings(
        GetNetworkInsightsAccessScopeAnalysisFindingsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetNetworkInsightsAccessScopeAnalysisFindingsResult
    {
        /** @var GetNetworkInsightsAccessScopeAnalysisFindingsResult */
        return $this->executeOperation(
            GetNetworkInsightsAccessScopeAnalysisFindingsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getNetworkInsightsAccessScopeAnalysisFindings()}.
     *
     * @return Paginator<GetNetworkInsightsAccessScopeAnalysisFindingsResult>
     */
    public function getNetworkInsightsAccessScopeAnalysisFindingsPaginated(
        GetNetworkInsightsAccessScopeAnalysisFindingsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetNetworkInsightsAccessScopeAnalysisFindingsOperation::instance(),
            $input,
            GetNetworkInsightsAccessScopeAnalysisFindingsResult::class
        );
    }

    /**
     * Gets the content for the specified Network Access Scope.
     */
    public function getNetworkInsightsAccessScopeContent(
        GetNetworkInsightsAccessScopeContentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetNetworkInsightsAccessScopeContentResult
    {
        /** @var GetNetworkInsightsAccessScopeContentResult */
        return $this->executeOperation(
            GetNetworkInsightsAccessScopeContentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the versions of a flex cost allocation policy.
     */
    public function getNetworkingFlexCostAllocationPolicyVersions(
        GetNetworkingFlexCostAllocationPolicyVersionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetNetworkingFlexCostAllocationPolicyVersionsResult
    {
        /** @var GetNetworkingFlexCostAllocationPolicyVersionsResult */
        return $this->executeOperation(
            GetNetworkingFlexCostAllocationPolicyVersionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the encrypted administrator password for a running Windows instance. The Windows password is generated at
     * boot by the EC2Config service or EC2Launch scripts (Windows Server 2016 and later). This usually only happens the
     * first time an instance is launched. For more information, see EC2Config and EC2Launch in the Amazon EC2 User Guide.
     * For the EC2Config service, the password is not generated for rebundled AMIs unless Ec2SetPassword is enabled before
     * bundling. The password is encrypted using the key pair that you specified when you launched the instance. You must
     * provide the corresponding key pair file. When you launch an instance, password generation and encryption may take a
     * few minutes. If you try to retrieve the password before it's available, the output returns an empty string. We
     * recommend that you wait up to 15 minutes after launching an instance before trying to retrieve the generated
     * password.
     */
    public function getPasswordData(
        GetPasswordDataRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetPasswordDataResult
    {
        /** @var GetPasswordDataResult */
        return $this->executeOperation(
            GetPasswordDataOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Wait until {@see self::getPasswordData()} reports the password data as available.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getPasswordData()
     */
    public function waitUntilPasswordDataAvailable(
        GetPasswordDataRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetPasswordDataOperation::instance(),
            'PasswordDataAvailable',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Returns a quote and exchange information for exchanging one or more specified Convertible Reserved Instances for a
     * new Convertible Reserved Instance. If the exchange cannot be performed, the reason is returned in the response. Use
     * AcceptReservedInstancesExchangeQuote to perform the exchange.
     */
    public function getReservedInstancesExchangeQuote(
        GetReservedInstancesExchangeQuoteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetReservedInstancesExchangeQuoteResult
    {
        /** @var GetReservedInstancesExchangeQuoteResult */
        return $this->executeOperation(
            GetReservedInstancesExchangeQuoteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets information about the associations for the specified route server. A route server association is the connection
     * established between a route server and a VPC. For more information see Dynamic routing in your VPC with VPC Route
     * Server in the Amazon VPC User Guide.
     */
    public function getRouteServerAssociations(
        GetRouteServerAssociationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetRouteServerAssociationsResult
    {
        /** @var GetRouteServerAssociationsResult */
        return $this->executeOperation(
            GetRouteServerAssociationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets information about the route propagations for the specified route server. When enabled, route server propagation
     * installs the routes in the FIB on the route table you've specified. Route server supports IPv4 and IPv6 route
     * propagation. Amazon VPC Route Server simplifies routing for traffic between workloads that are deployed within a VPC
     * and its internet gateways. With this feature, VPC Route Server dynamically updates VPC and internet gateway route
     * tables with your preferred IPv4 or IPv6 routes to achieve routing fault tolerance for those workloads. This enables
     * you to automatically reroute traffic within a VPC, which increases the manageability of VPC routing and
     * interoperability with third-party workloads. Route server supports the follow route table types: VPC route tables not
     * associated with subnets Subnet route tables Internet gateway route tables Route server does not support route tables
     * associated with virtual private gateways. To propagate routes into a transit gateway route table, use Transit Gateway
     * Connect.
     */
    public function getRouteServerPropagations(
        GetRouteServerPropagationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetRouteServerPropagationsResult
    {
        /** @var GetRouteServerPropagationsResult */
        return $this->executeOperation(
            GetRouteServerPropagationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets the routing database for the specified route server. The Routing Information Base (RIB) serves as a database
     * that stores all the routing information and network topology data collected by a router or routing system, such as
     * routes learned from BGP peers. The RIB is constantly updated as new routing information is received or existing
     * routes change. This ensures that the route server always has the most current view of the network topology and can
     * make optimal routing decisions. Amazon VPC Route Server simplifies routing for traffic between workloads that are
     * deployed within a VPC and its internet gateways. With this feature, VPC Route Server dynamically updates VPC and
     * internet gateway route tables with your preferred IPv4 or IPv6 routes to achieve routing fault tolerance for those
     * workloads. This enables you to automatically reroute traffic within a VPC, which increases the manageability of VPC
     * routing and interoperability with third-party workloads. Route server supports the follow route table types: VPC
     * route tables not associated with subnets Subnet route tables Internet gateway route tables Route server does not
     * support route tables associated with virtual private gateways. To propagate routes into a transit gateway route
     * table, use Transit Gateway Connect.
     */
    public function getRouteServerRoutingDatabase(
        GetRouteServerRoutingDatabaseRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetRouteServerRoutingDatabaseResult
    {
        /** @var GetRouteServerRoutingDatabaseResult */
        return $this->executeOperation(
            GetRouteServerRoutingDatabaseOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets security groups that can be associated by the Amazon Web Services account making the request with network
     * interfaces in the specified VPC.
     */
    public function getSecurityGroupsForVpc(
        GetSecurityGroupsForVpcRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetSecurityGroupsForVpcResult
    {
        /** @var GetSecurityGroupsForVpcResult */
        return $this->executeOperation(
            GetSecurityGroupsForVpcOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getSecurityGroupsForVpc()}.
     *
     * @return Paginator<GetSecurityGroupsForVpcResult>
     */
    public function getSecurityGroupsForVpcPaginated(GetSecurityGroupsForVpcRequest $input): Paginator
    {
        return $this->createPaginator(
            GetSecurityGroupsForVpcOperation::instance(),
            $input,
            GetSecurityGroupsForVpcResult::class
        );
    }

    /**
     * Retrieves the access status of your account to the EC2 serial console of all instances. By default, access to the EC2
     * serial console is disabled for your account. For more information, see Manage account access to the EC2 serial
     * console in the Amazon EC2 User Guide.
     */
    public function getSerialConsoleAccessStatus(
        ?GetSerialConsoleAccessStatusRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetSerialConsoleAccessStatusResult
    {
        /** @var GetSerialConsoleAccessStatusResult */
        return $this->executeOperation(
            GetSerialConsoleAccessStatusOperation::instance(),
            $input ?? new GetSerialConsoleAccessStatusRequest(),
            $overrides
        );
    }

    /**
     * Gets the current state of block public access for snapshots setting for the account and Region. For more information,
     * see Block public access for snapshots in the Amazon EBS User Guide.
     */
    public function getSnapshotBlockPublicAccessState(
        ?GetSnapshotBlockPublicAccessStateRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetSnapshotBlockPublicAccessStateResult
    {
        /** @var GetSnapshotBlockPublicAccessStateResult */
        return $this->executeOperation(
            GetSnapshotBlockPublicAccessStateOperation::instance(),
            $input ?? new GetSnapshotBlockPublicAccessStateRequest(),
            $overrides
        );
    }

    /**
     * Calculates the Spot placement score for a Region or Availability Zone based on the specified target capacity and
     * compute requirements. You can specify your compute requirements either by using InstanceRequirementsWithMetadata and
     * letting Amazon EC2 choose the optimal instance types to fulfill your Spot request, or you can specify the instance
     * types by using InstanceTypes. For more information, see Spot placement score in the Amazon EC2 User Guide.
     */
    public function getSpotPlacementScores(
        GetSpotPlacementScoresRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetSpotPlacementScoresResult
    {
        /** @var GetSpotPlacementScoresResult */
        return $this->executeOperation(
            GetSpotPlacementScoresOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getSpotPlacementScores()}.
     *
     * @return Paginator<GetSpotPlacementScoresResult>
     */
    public function getSpotPlacementScoresPaginated(GetSpotPlacementScoresRequest $input): Paginator
    {
        return $this->createPaginator(
            GetSpotPlacementScoresOperation::instance(),
            $input,
            GetSpotPlacementScoresResult::class
        );
    }

    /**
     * Gets information about the subnet CIDR reservations.
     */
    public function getSubnetCidrReservations(
        GetSubnetCidrReservationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetSubnetCidrReservationsResult
    {
        /** @var GetSubnetCidrReservationsResult */
        return $this->executeOperation(
            GetSubnetCidrReservationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Describes the NAT configuration for the specified transit gateway attachment. Only the owner of the transit gateway
     * can describe the NAT configuration.
     */
    public function getTransitGatewayAttachmentNatConfiguration(
        GetTransitGatewayAttachmentNatConfigurationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetTransitGatewayAttachmentNatConfigurationResult
    {
        /** @var GetTransitGatewayAttachmentNatConfigurationResult */
        return $this->executeOperation(
            GetTransitGatewayAttachmentNatConfigurationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Lists the route tables to which the specified resource attachment propagates routes.
     */
    public function getTransitGatewayAttachmentPropagations(
        GetTransitGatewayAttachmentPropagationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetTransitGatewayAttachmentPropagationsResult
    {
        /** @var GetTransitGatewayAttachmentPropagationsResult */
        return $this->executeOperation(
            GetTransitGatewayAttachmentPropagationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getTransitGatewayAttachmentPropagations()}.
     *
     * @return Paginator<GetTransitGatewayAttachmentPropagationsResult>
     */
    public function getTransitGatewayAttachmentPropagationsPaginated(
        GetTransitGatewayAttachmentPropagationsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetTransitGatewayAttachmentPropagationsOperation::instance(),
            $input,
            GetTransitGatewayAttachmentPropagationsResult::class
        );
    }

    /**
     * Retrieves the entries for a transit gateway metering policy.
     */
    public function getTransitGatewayMeteringPolicyEntries(
        GetTransitGatewayMeteringPolicyEntriesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetTransitGatewayMeteringPolicyEntriesResult
    {
        /** @var GetTransitGatewayMeteringPolicyEntriesResult */
        return $this->executeOperation(
            GetTransitGatewayMeteringPolicyEntriesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets information about the associations for the transit gateway multicast domain.
     */
    public function getTransitGatewayMulticastDomainAssociations(
        GetTransitGatewayMulticastDomainAssociationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetTransitGatewayMulticastDomainAssociationsResult
    {
        /** @var GetTransitGatewayMulticastDomainAssociationsResult */
        return $this->executeOperation(
            GetTransitGatewayMulticastDomainAssociationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getTransitGatewayMulticastDomainAssociations()}.
     *
     * @return Paginator<GetTransitGatewayMulticastDomainAssociationsResult>
     */
    public function getTransitGatewayMulticastDomainAssociationsPaginated(
        GetTransitGatewayMulticastDomainAssociationsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetTransitGatewayMulticastDomainAssociationsOperation::instance(),
            $input,
            GetTransitGatewayMulticastDomainAssociationsResult::class
        );
    }

    /**
     * Gets a list of the transit gateway policy table associations.
     */
    public function getTransitGatewayPolicyTableAssociations(
        GetTransitGatewayPolicyTableAssociationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetTransitGatewayPolicyTableAssociationsResult
    {
        /** @var GetTransitGatewayPolicyTableAssociationsResult */
        return $this->executeOperation(
            GetTransitGatewayPolicyTableAssociationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getTransitGatewayPolicyTableAssociations()}.
     *
     * @return Paginator<GetTransitGatewayPolicyTableAssociationsResult>
     */
    public function getTransitGatewayPolicyTableAssociationsPaginated(
        GetTransitGatewayPolicyTableAssociationsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetTransitGatewayPolicyTableAssociationsOperation::instance(),
            $input,
            GetTransitGatewayPolicyTableAssociationsResult::class
        );
    }

    /**
     * Returns a list of transit gateway policy table entries.
     */
    public function getTransitGatewayPolicyTableEntries(
        GetTransitGatewayPolicyTableEntriesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetTransitGatewayPolicyTableEntriesResult
    {
        /** @var GetTransitGatewayPolicyTableEntriesResult */
        return $this->executeOperation(
            GetTransitGatewayPolicyTableEntriesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getTransitGatewayPolicyTableEntries()}.
     *
     * @return Paginator<GetTransitGatewayPolicyTableEntriesResult>
     */
    public function getTransitGatewayPolicyTableEntriesPaginated(
        GetTransitGatewayPolicyTableEntriesRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetTransitGatewayPolicyTableEntriesOperation::instance(),
            $input,
            GetTransitGatewayPolicyTableEntriesResult::class
        );
    }

    /**
     * Gets information about the prefix list references in a specified transit gateway route table.
     */
    public function getTransitGatewayPrefixListReferences(
        GetTransitGatewayPrefixListReferencesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetTransitGatewayPrefixListReferencesResult
    {
        /** @var GetTransitGatewayPrefixListReferencesResult */
        return $this->executeOperation(
            GetTransitGatewayPrefixListReferencesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getTransitGatewayPrefixListReferences()}.
     *
     * @return Paginator<GetTransitGatewayPrefixListReferencesResult>
     */
    public function getTransitGatewayPrefixListReferencesPaginated(
        GetTransitGatewayPrefixListReferencesRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetTransitGatewayPrefixListReferencesOperation::instance(),
            $input,
            GetTransitGatewayPrefixListReferencesResult::class
        );
    }

    /**
     * Gets information about the associations for the specified transit gateway route table.
     */
    public function getTransitGatewayRouteTableAssociations(
        GetTransitGatewayRouteTableAssociationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetTransitGatewayRouteTableAssociationsResult
    {
        /** @var GetTransitGatewayRouteTableAssociationsResult */
        return $this->executeOperation(
            GetTransitGatewayRouteTableAssociationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getTransitGatewayRouteTableAssociations()}.
     *
     * @return Paginator<GetTransitGatewayRouteTableAssociationsResult>
     */
    public function getTransitGatewayRouteTableAssociationsPaginated(
        GetTransitGatewayRouteTableAssociationsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetTransitGatewayRouteTableAssociationsOperation::instance(),
            $input,
            GetTransitGatewayRouteTableAssociationsResult::class
        );
    }

    /**
     * Gets information about the route table propagations for the specified transit gateway route table.
     */
    public function getTransitGatewayRouteTablePropagations(
        GetTransitGatewayRouteTablePropagationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetTransitGatewayRouteTablePropagationsResult
    {
        /** @var GetTransitGatewayRouteTablePropagationsResult */
        return $this->executeOperation(
            GetTransitGatewayRouteTablePropagationsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getTransitGatewayRouteTablePropagations()}.
     *
     * @return Paginator<GetTransitGatewayRouteTablePropagationsResult>
     */
    public function getTransitGatewayRouteTablePropagationsPaginated(
        GetTransitGatewayRouteTablePropagationsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            GetTransitGatewayRouteTablePropagationsOperation::instance(),
            $input,
            GetTransitGatewayRouteTablePropagationsResult::class
        );
    }

    /**
     * Get the Verified Access policy associated with the endpoint.
     */
    public function getVerifiedAccessEndpointPolicy(
        GetVerifiedAccessEndpointPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetVerifiedAccessEndpointPolicyResult
    {
        /** @var GetVerifiedAccessEndpointPolicyResult */
        return $this->executeOperation(
            GetVerifiedAccessEndpointPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets the targets for the specified network CIDR endpoint for Verified Access.
     */
    public function getVerifiedAccessEndpointTargets(
        GetVerifiedAccessEndpointTargetsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetVerifiedAccessEndpointTargetsResult
    {
        /** @var GetVerifiedAccessEndpointTargetsResult */
        return $this->executeOperation(
            GetVerifiedAccessEndpointTargetsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Shows the contents of the Verified Access policy associated with the group.
     */
    public function getVerifiedAccessGroupPolicy(
        GetVerifiedAccessGroupPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetVerifiedAccessGroupPolicyResult
    {
        /** @var GetVerifiedAccessGroupPolicyResult */
        return $this->executeOperation(
            GetVerifiedAccessGroupPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets information about resources in a VPC that are blocking encryption enforcement. For more information, see Enforce
     * VPC encryption in transit in the Amazon VPC User Guide.
     */
    public function getVpcResourcesBlockingEncryptionEnforcement(
        GetVpcResourcesBlockingEncryptionEnforcementRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetVpcResourcesBlockingEncryptionEnforcementResult
    {
        /** @var GetVpcResourcesBlockingEncryptionEnforcementResult */
        return $this->executeOperation(
            GetVpcResourcesBlockingEncryptionEnforcementOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Download an Amazon Web Services-provided sample configuration file to be used with the customer gateway device
     * specified for your Site-to-Site VPN connection.
     */
    public function getVpnConnectionDeviceSampleConfiguration(
        GetVpnConnectionDeviceSampleConfigurationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetVpnConnectionDeviceSampleConfigurationResult
    {
        /** @var GetVpnConnectionDeviceSampleConfigurationResult */
        return $this->executeOperation(
            GetVpnConnectionDeviceSampleConfigurationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Obtain a list of customer gateway devices for which sample configuration files can be provided. The request has no
     * additional parameters. You can also see the list of device types with sample configuration files available under Your
     * customer gateway device in the Amazon Web Services Site-to-Site VPN User Guide.
     */
    public function getVpnConnectionDeviceTypes(
        ?GetVpnConnectionDeviceTypesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetVpnConnectionDeviceTypesResult
    {
        /** @var GetVpnConnectionDeviceTypesResult */
        return $this->executeOperation(
            GetVpnConnectionDeviceTypesOperation::instance(),
            $input ?? new GetVpnConnectionDeviceTypesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getVpnConnectionDeviceTypes()}.
     *
     * @return Paginator<GetVpnConnectionDeviceTypesResult>
     */
    public function getVpnConnectionDeviceTypesPaginated(?GetVpnConnectionDeviceTypesRequest $input = null): Paginator
    {
        return $this->createPaginator(
            GetVpnConnectionDeviceTypesOperation::instance(),
            $input ?? new GetVpnConnectionDeviceTypesRequest(),
            GetVpnConnectionDeviceTypesResult::class
        );
    }

    /**
     * Get details of available tunnel endpoint maintenance.
     */
    public function getVpnTunnelReplacementStatus(
        GetVpnTunnelReplacementStatusRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetVpnTunnelReplacementStatusResult
    {
        /** @var GetVpnTunnelReplacementStatusResult */
        return $this->executeOperation(
            GetVpnTunnelReplacementStatusOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Uploads a client certificate revocation list to the specified Client VPN endpoint. Uploading a client certificate
     * revocation list overwrites the existing client certificate revocation list. Uploading a client certificate revocation
     * list resets existing client connections.
     */
    public function importClientVpnClientCertificateRevocationList(
        ImportClientVpnClientCertificateRevocationListRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ImportClientVpnClientCertificateRevocationListResult
    {
        /** @var ImportClientVpnClientCertificateRevocationListResult */
        return $this->executeOperation(
            ImportClientVpnClientCertificateRevocationListOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * To import your virtual machines (VMs) with a console-based experience, you can use the Import virtual machine images
     * to Amazon Web Services template in the Migration Hub Orchestrator console. For more information, see the Migration
     * Hub Orchestrator User Guide . Import single or multi-volume disk images or EBS snapshots into an Amazon Machine Image
     * (AMI). Amazon Web Services VM Import/Export strongly recommends specifying a value for either the --license-type or
     * --usage-operation parameter when you create a new VM Import task. This ensures your operating system is licensed
     * appropriately and your billing is optimized. For more information, see Importing a VM as an image using VM
     * Import/Export in the VM Import/Export User Guide.
     */
    public function importImage(
        ?ImportImageRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ImportImageResult
    {
        /** @var ImportImageResult */
        return $this->executeOperation(
            ImportImageOperation::instance(),
            $input ?? new ImportImageRequest(),
            $overrides
        );
    }

    /**
     * We recommend that you use the ImportImage API instead. For more information, see Importing a VM as an image using VM
     * Import/Export in the VM Import/Export User Guide. Creates an import instance task using metadata from the specified
     * disk image. This API action supports only single-volume VMs. To import multi-volume VMs, use ImportImage instead. For
     * information about the import manifest referenced by this API action, see VM Import Manifest. This API action is not
     * supported by the Command Line Interface (CLI).
     */
    public function importInstance(
        ImportInstanceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ImportInstanceResult
    {
        /** @var ImportInstanceResult */
        return $this->executeOperation(
            ImportInstanceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Imports the public key from an RSA or ED25519 key pair that you created using a third-party tool. You give Amazon Web
     * Services only the public key. The private key is never transferred between you and Amazon Web Services. For more
     * information about the requirements for importing a key pair, see Create a key pair and import the public key to
     * Amazon EC2 in the Amazon EC2 User Guide.
     */
    public function importKeyPair(
        ImportKeyPairRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ImportKeyPairResult
    {
        /** @var ImportKeyPairResult */
        return $this->executeOperation(
            ImportKeyPairOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Imports a disk into an EBS snapshot. For more information, see Importing a disk as a snapshot using VM Import/Export
     * in the VM Import/Export User Guide.
     */
    public function importSnapshot(
        ?ImportSnapshotRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ImportSnapshotResult
    {
        /** @var ImportSnapshotResult */
        return $this->executeOperation(
            ImportSnapshotOperation::instance(),
            $input ?? new ImportSnapshotRequest(),
            $overrides
        );
    }

    /**
     * This API action supports only single-volume VMs. To import multi-volume VMs, use ImportImage instead. To import a
     * disk to a snapshot, use ImportSnapshot instead. Creates an import volume task using metadata from the specified disk
     * image. For information about the import manifest referenced by this API action, see VM Import Manifest. This API
     * action is not supported by the Command Line Interface (CLI).
     */
    public function importVolume(
        ImportVolumeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ImportVolumeResult
    {
        /** @var ImportVolumeResult */
        return $this->executeOperation(
            ImportVolumeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Lists one or more AMIs that are currently in the Recycle Bin. For more information, see Recycle Bin in the Amazon EC2
     * User Guide.
     */
    public function listImagesInRecycleBin(
        ?ListImagesInRecycleBinRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListImagesInRecycleBinResult
    {
        /** @var ListImagesInRecycleBinResult */
        return $this->executeOperation(
            ListImagesInRecycleBinOperation::instance(),
            $input ?? new ListImagesInRecycleBinRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listImagesInRecycleBin()}.
     *
     * @return Paginator<ListImagesInRecycleBinResult>
     */
    public function listImagesInRecycleBinPaginated(?ListImagesInRecycleBinRequest $input = null): Paginator
    {
        return $this->createPaginator(
            ListImagesInRecycleBinOperation::instance(),
            $input ?? new ListImagesInRecycleBinRequest(),
            ListImagesInRecycleBinResult::class
        );
    }

    /**
     * Lists one or more snapshots that are currently in the Recycle Bin.
     */
    public function listSnapshotsInRecycleBin(
        ?ListSnapshotsInRecycleBinRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListSnapshotsInRecycleBinResult
    {
        /** @var ListSnapshotsInRecycleBinResult */
        return $this->executeOperation(
            ListSnapshotsInRecycleBinOperation::instance(),
            $input ?? new ListSnapshotsInRecycleBinRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listSnapshotsInRecycleBin()}.
     *
     * @return Paginator<ListSnapshotsInRecycleBinResult>
     */
    public function listSnapshotsInRecycleBinPaginated(?ListSnapshotsInRecycleBinRequest $input = null): Paginator
    {
        return $this->createPaginator(
            ListSnapshotsInRecycleBinOperation::instance(),
            $input ?? new ListSnapshotsInRecycleBinRequest(),
            ListSnapshotsInRecycleBinResult::class
        );
    }

    /**
     * Lists one or more volumes that are currently in the Recycle Bin.
     */
    public function listVolumesInRecycleBin(
        ?ListVolumesInRecycleBinRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListVolumesInRecycleBinResult
    {
        /** @var ListVolumesInRecycleBinResult */
        return $this->executeOperation(
            ListVolumesInRecycleBinOperation::instance(),
            $input ?? new ListVolumesInRecycleBinRequest(),
            $overrides
        );
    }

    /**
     * Locks an Amazon EBS snapshot in either governance or compliance mode to protect it against accidental or malicious
     * deletions for a specific duration. A locked snapshot can't be deleted. You can also use this action to modify the
     * lock settings for a snapshot that is already locked. The allowed modifications depend on the lock mode and lock
     * state: If the snapshot is locked in governance mode, you can modify the lock mode and the lock duration or lock
     * expiration date. If the snapshot is locked in compliance mode and it is in the cooling-off period, you can modify the
     * lock mode and the lock duration or lock expiration date. If the snapshot is locked in compliance mode and the
     * cooling-off period has lapsed, you can only increase the lock duration or extend the lock expiration date.
     */
    public function lockSnapshot(
        LockSnapshotRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): LockSnapshotResult
    {
        /** @var LockSnapshotResult */
        return $this->executeOperation(
            LockSnapshotOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the account-level VPC Encryption Control configuration. This sets the encryption control mode and resource
     * exclusions that apply to the VPCs in your account. VPC Encryption Control enables you to enforce encryption for all
     * data in transit within and between VPCs to meet compliance requirements. For more information, see Enforce VPC
     * encryption in transit in the Amazon VPC User Guide.
     */
    public function modifyAccountVpcEncryptionControl(
        ?ModifyAccountVpcEncryptionControlRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ModifyAccountVpcEncryptionControlResult
    {
        /** @var ModifyAccountVpcEncryptionControlResult */
        return $this->executeOperation(
            ModifyAccountVpcEncryptionControlOperation::instance(),
            $input ?? new ModifyAccountVpcEncryptionControlRequest(),
            $overrides
        );
    }

    /**
     * Modifies an attribute of the specified Elastic IP address. For requirements, see Using reverse DNS for email
     * applications.
     */
    public function modifyAddressAttribute(
        ModifyAddressAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyAddressAttributeResult
    {
        /** @var ModifyAddressAttributeResult */
        return $this->executeOperation(
            ModifyAddressAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies an existing application status check. You can update the protocol, port, path, thresholds, and other
     * configuration settings. The following rules apply: The application status check must exist and belong to your
     * account. Changes take effect on the next health check interval.
     */
    public function modifyApplicationStatusCheck(
        ModifyApplicationStatusCheckRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyApplicationStatusCheckResult
    {
        /** @var ModifyApplicationStatusCheckResult */
        return $this->executeOperation(
            ModifyApplicationStatusCheckOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Changes the opt-in status of the specified zone group for your account.
     */
    public function modifyAvailabilityZoneGroup(
        ModifyAvailabilityZoneGroupRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyAvailabilityZoneGroupResult
    {
        /** @var ModifyAvailabilityZoneGroupResult */
        return $this->executeOperation(
            ModifyAvailabilityZoneGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies a Capacity Reservation's capacity, instance eligibility, and the conditions under which it is to be
     * released. You can't modify a Capacity Reservation's instance type, EBS optimization, platform, instance store
     * settings, Availability Zone, or tenancy. If you need to modify any of these attributes, we recommend that you cancel
     * the Capacity Reservation, and then create a new one with the required attributes. For more information, see Modify an
     * active Capacity Reservation. The allowed modifications depend on the state of the Capacity Reservation: assessing or
     * scheduled state - You can modify the tags only. pending state - You can't modify the Capacity Reservation in any way.
     * active state but still within the commitment duration - You can't decrease the instance count or set an end date that
     * is within the commitment duration. All other modifications are allowed. active state with no commitment duration or
     * elapsed commitment duration - All modifications are allowed. expired, cancelled, unsupported, or failed state - You
     * can't modify the Capacity Reservation in any way. For a future-dated Capacity Reservation that has not yet been
     * delivered, pushing out the start date requires a quote generated by CreateCapacityReservationDateChangeQuote. For
     * more information, see Modify an active Capacity Reservation in the Amazon EC2 User Guide.
     */
    public function modifyCapacityReservation(
        ModifyCapacityReservationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyCapacityReservationResult
    {
        /** @var ModifyCapacityReservationResult */
        return $this->executeOperation(
            ModifyCapacityReservationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies a Capacity Reservation Fleet. When you modify the total target capacity of a Capacity Reservation Fleet, the
     * Fleet automatically creates new Capacity Reservations, or modifies or cancels existing Capacity Reservations in the
     * Fleet to meet the new total target capacity. When you modify the end date for the Fleet, the end dates for all of the
     * individual Capacity Reservations in the Fleet are updated accordingly.
     */
    public function modifyCapacityReservationFleet(
        ModifyCapacityReservationFleetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyCapacityReservationFleetResult
    {
        /** @var ModifyCapacityReservationFleetResult */
        return $this->executeOperation(
            ModifyCapacityReservationFleetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified Client VPN endpoint. Modifying the DNS server resets existing client connections.
     */
    public function modifyClientVpnEndpoint(
        ModifyClientVpnEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyClientVpnEndpointResult
    {
        /** @var ModifyClientVpnEndpointResult */
        return $this->executeOperation(
            ModifyClientVpnEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates or updates the authorization policy for a Client VPN endpoint. A Client VPN endpoint can have one
     * authorization policy. If a policy already exists for the endpoint, the values that you specify replace the
     * corresponding values in the existing policy, and values that you do not specify remain unchanged.
     */
    public function modifyClientVpnEndpointAuthorizationPolicy(
        ModifyClientVpnEndpointAuthorizationPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyClientVpnEndpointAuthorizationPolicyResult
    {
        /** @var ModifyClientVpnEndpointAuthorizationPolicyResult */
        return $this->executeOperation(
            ModifyClientVpnEndpointAuthorizationPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the default credit option for CPU usage of burstable performance instances. The default credit option is set
     * at the account level per Amazon Web Services Region, and is specified per instance family. All new burstable
     * performance instances in the account launch using the default credit option. ModifyDefaultCreditSpecification is an
     * asynchronous operation, which works at an Amazon Web Services Region level and modifies the credit option for each
     * Availability Zone. All zones in a Region are updated within five minutes. But if instances are launched during this
     * operation, they might not get the new credit option until the zone is updated. To verify whether the update has
     * occurred, you can call GetDefaultCreditSpecification and check DefaultCreditSpecification for updates. For more
     * information, see Burstable performance instances in the Amazon EC2 User Guide.
     */
    public function modifyDefaultCreditSpecification(
        ModifyDefaultCreditSpecificationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyDefaultCreditSpecificationResult
    {
        /** @var ModifyDefaultCreditSpecificationResult */
        return $this->executeOperation(
            ModifyDefaultCreditSpecificationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Changes the default KMS key for EBS encryption by default for your account in this Region. Amazon Web Services
     * creates a unique Amazon Web Services managed KMS key in each Region for use with encryption by default. If you change
     * the default KMS key to a symmetric customer managed KMS key, it is used instead of the Amazon Web Services managed
     * KMS key. Amazon EBS does not support asymmetric KMS keys. If you delete or disable the customer managed KMS key that
     * you specified for use with encryption by default, your instances will fail to launch. For more information, see
     * Amazon EBS encryption in the Amazon EBS User Guide.
     */
    public function modifyEbsDefaultKmsKeyId(
        ModifyEbsDefaultKmsKeyIdRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyEbsDefaultKmsKeyIdResult
    {
        /** @var ModifyEbsDefaultKmsKeyIdResult */
        return $this->executeOperation(
            ModifyEbsDefaultKmsKeyIdOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified EC2 Fleet. You can only modify an EC2 Fleet request of type maintain. While the EC2 Fleet is
     * being modified, it is in the modifying state. To scale up your EC2 Fleet, increase its target capacity. The EC2 Fleet
     * launches the additional Spot Instances according to the allocation strategy for the EC2 Fleet request. If the
     * allocation strategy is lowest-price, the EC2 Fleet launches instances using the Spot Instance pool with the lowest
     * price. If the allocation strategy is diversified, the EC2 Fleet distributes the instances across the Spot Instance
     * pools. If the allocation strategy is capacity-optimized, EC2 Fleet launches instances from Spot Instance pools with
     * optimal capacity for the number of instances that are launching. To scale down your EC2 Fleet, decrease its target
     * capacity. First, the EC2 Fleet cancels any open requests that exceed the new target capacity. You can request that
     * the EC2 Fleet terminate Spot Instances until the size of the fleet no longer exceeds the new target capacity. If the
     * allocation strategy is lowest-price, the EC2 Fleet terminates the instances with the highest price per unit. If the
     * allocation strategy is capacity-optimized, the EC2 Fleet terminates the instances in the Spot Instance pools that
     * have the least available Spot Instance capacity. If the allocation strategy is diversified, the EC2 Fleet terminates
     * instances across the Spot Instance pools. Alternatively, you can request that the EC2 Fleet keep the fleet at its
     * current size, but not replace any Spot Instances that are interrupted or that you terminate manually. If you are
     * finished with your EC2 Fleet for now, but will use it again later, you can set the target capacity to 0.
     */
    public function modifyFleet(ModifyFleetRequest $input, ?RequestOverrideConfig $overrides = null): ModifyFleetResult
    {
        /** @var ModifyFleetResult */
        return $this->executeOperation(
            ModifyFleetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified attribute of the specified Amazon FPGA Image (AFI).
     */
    public function modifyFpgaImageAttribute(
        ModifyFpgaImageAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyFpgaImageAttributeResult
    {
        /** @var ModifyFpgaImageAttributeResult */
        return $this->executeOperation(
            ModifyFpgaImageAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modify the auto-placement setting of a Dedicated Host. When auto-placement is enabled, any instances that you launch
     * with a tenancy of host but without a specific host ID are placed onto any available Dedicated Host in your account
     * that has auto-placement enabled. When auto-placement is disabled, you need to provide a host ID to have the instance
     * launch onto a specific host. If no host ID is provided, the instance is launched onto a suitable host with
     * auto-placement enabled. You can also use this API action to modify a Dedicated Host to support either multiple
     * instance types in an instance family, or to support a specific instance type only.
     */
    public function modifyHosts(ModifyHostsRequest $input, ?RequestOverrideConfig $overrides = null): ModifyHostsResult
    {
        /** @var ModifyHostsResult */
        return $this->executeOperation(
            ModifyHostsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the ID format for the specified resource on a per-Region basis. You can specify that resources should
     * receive longer IDs (17-character IDs) when they are created. This request can only be used to modify longer ID
     * settings for resource types that are within the opt-in period. Resources currently in their opt-in period include:
     * bundle | conversion-task | customer-gateway | dhcp-options | elastic-ip-allocation | elastic-ip-association |
     * export-task | flow-log | image | import-task | internet-gateway | network-acl | network-acl-association |
     * network-interface | network-interface-attachment | prefix-list | route-table | route-table-association |
     * security-group | subnet | subnet-cidr-block-association | vpc | vpc-cidr-block-association | vpc-endpoint |
     * vpc-peering-connection | vpn-connection | vpn-gateway. This setting applies to the IAM user who makes the request; it
     * does not apply to the entire Amazon Web Services account. By default, an IAM user defaults to the same settings as
     * the root user. If you're using this action as the root user, then these settings apply to the entire account, unless
     * an IAM user explicitly overrides these settings for themselves. For more information, see Resource IDs in the Amazon
     * Elastic Compute Cloud User Guide. Resources created with longer IDs are visible to all IAM roles and users,
     * regardless of these settings and provided that they have permission to use the relevant Describe command for the
     * resource type.
     */
    public function modifyIdFormat(ModifyIdFormatRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ModifyIdFormatOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the ID format of a resource for a specified IAM user, IAM role, or the root user for an account; or all IAM
     * users, IAM roles, and the root user for an account. You can specify that resources should receive longer IDs
     * (17-character IDs) when they are created. This request can only be used to modify longer ID settings for resource
     * types that are within the opt-in period. Resources currently in their opt-in period include: bundle | conversion-task
     * | customer-gateway | dhcp-options | elastic-ip-allocation | elastic-ip-association | export-task | flow-log | image |
     * import-task | internet-gateway | network-acl | network-acl-association | network-interface |
     * network-interface-attachment | prefix-list | route-table | route-table-association | security-group | subnet |
     * subnet-cidr-block-association | vpc | vpc-cidr-block-association | vpc-endpoint | vpc-peering-connection |
     * vpn-connection | vpn-gateway. For more information, see Resource IDs in the Amazon Elastic Compute Cloud User Guide.
     * This setting applies to the principal specified in the request; it does not apply to the principal that makes the
     * request. Resources created with longer IDs are visible to all IAM roles and users, regardless of these settings and
     * provided that they have permission to use the relevant Describe command for the resource type.
     */
    public function modifyIdentityIdFormat(
        ModifyIdentityIdFormatRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ModifyIdentityIdFormatOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified attribute of the specified AMI. You can specify only one attribute at a time. To specify the
     * attribute, you can use the Attribute parameter, or one of the following parameters: Description, ImdsSupport, or
     * LaunchPermission. Images with an Amazon Web Services Marketplace product code cannot be made public. To enable the
     * SriovNetSupport enhanced networking attribute of an image, enable SriovNetSupport on an instance and create an AMI
     * from the instance.
     */
    public function modifyImageAttribute(
        ModifyImageAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ModifyImageAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified attribute of the specified instance. You can specify only one attribute at a time. Note: Using
     * this action to change the security groups associated with an elastic network interface (ENI) attached to an instance
     * can result in an error if the instance has more than one ENI. To change the security groups associated with an ENI
     * attached to an instance that has multiple ENIs, we recommend that you use the ModifyNetworkInterfaceAttribute action.
     * To modify some attributes, the instance must be stopped. For more information, see Modify a stopped instance in the
     * Amazon EC2 User Guide.
     */
    public function modifyInstanceAttribute(
        ModifyInstanceAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ModifyInstanceAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the Capacity Reservation settings for a stopped instance. Use this action to configure an instance to target
     * a specific Capacity Reservation, run in any open Capacity Reservation with matching attributes, run in On-Demand
     * Instance capacity, or only run in a Capacity Reservation.
     */
    public function modifyInstanceCapacityReservationAttributes(
        ModifyInstanceCapacityReservationAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyInstanceCapacityReservationAttributesResult
    {
        /** @var ModifyInstanceCapacityReservationAttributesResult */
        return $this->executeOperation(
            ModifyInstanceCapacityReservationAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified EC2 Instance Connect Endpoint. For more information, see Modify an EC2 Instance Connect
     * Endpoint in the Amazon EC2 User Guide.
     */
    public function modifyInstanceConnectEndpoint(
        ModifyInstanceConnectEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyInstanceConnectEndpointResult
    {
        /** @var ModifyInstanceConnectEndpointResult */
        return $this->executeOperation(
            ModifyInstanceConnectEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * By default, all vCPUs for the instance type are active when you launch an instance. When you configure the number of
     * active vCPUs for the instance, it can help you save on licensing costs and optimize performance. The base cost of the
     * instance remains unchanged. The number of active vCPUs equals the number of threads per CPU core multiplied by the
     * number of cores. The instance must be in a Stopped state before you make changes. Some instance type options do not
     * support this capability. For more information, see Supported CPU options in the Amazon EC2 User Guide.
     */
    public function modifyInstanceCpuOptions(
        ModifyInstanceCpuOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyInstanceCpuOptionsResult
    {
        /** @var ModifyInstanceCpuOptionsResult */
        return $this->executeOperation(
            ModifyInstanceCpuOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the credit option for CPU usage on a running or stopped burstable performance instance. The credit options
     * are standard and unlimited. For more information, see Burstable performance instances in the Amazon EC2 User Guide.
     */
    public function modifyInstanceCreditSpecification(
        ModifyInstanceCreditSpecificationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyInstanceCreditSpecificationResult
    {
        /** @var ModifyInstanceCreditSpecificationResult */
        return $this->executeOperation(
            ModifyInstanceCreditSpecificationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the start time for a scheduled Amazon EC2 instance event.
     */
    public function modifyInstanceEventStartTime(
        ModifyInstanceEventStartTimeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyInstanceEventStartTimeResult
    {
        /** @var ModifyInstanceEventStartTimeResult */
        return $this->executeOperation(
            ModifyInstanceEventStartTimeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified event window. You can define either a set of time ranges or a cron expression when modifying
     * the event window, but not both. To modify the targets associated with the event window, use the
     * AssociateInstanceEventWindow and DisassociateInstanceEventWindow API. If Amazon Web Services has already scheduled an
     * event, modifying an event window won't change the time of the scheduled event. For more information, see Define event
     * windows for scheduled events in the Amazon EC2 User Guide.
     */
    public function modifyInstanceEventWindow(
        ModifyInstanceEventWindowRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyInstanceEventWindowResult
    {
        /** @var ModifyInstanceEventWindowResult */
        return $this->executeOperation(
            ModifyInstanceEventWindowOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the recovery behavior of your instance to disable simplified automatic recovery or set the recovery behavior
     * to default. The default configuration will not enable simplified automatic recovery for an unsupported instance type.
     * For more information, see Simplified automatic recovery. Modifies the reboot migration behavior during a
     * user-initiated reboot of an instance that has a pending system-reboot event. For more information, see Enable or
     * disable reboot migration.
     */
    public function modifyInstanceMaintenanceOptions(
        ModifyInstanceMaintenanceOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyInstanceMaintenanceOptionsResult
    {
        /** @var ModifyInstanceMaintenanceOptionsResult */
        return $this->executeOperation(
            ModifyInstanceMaintenanceOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the default instance metadata service (IMDS) settings at the account level in the specified Amazon Web
     * Services  Region. To remove a parameter's account-level default setting, specify no-preference. If an account-level
     * setting is cleared with no-preference, then the instance launch considers the other instance metadata settings. For
     * more information, see Order of precedence for instance metadata options in the Amazon EC2 User Guide.
     */
    public function modifyInstanceMetadataDefaults(
        ?ModifyInstanceMetadataDefaultsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ModifyInstanceMetadataDefaultsResult
    {
        /** @var ModifyInstanceMetadataDefaultsResult */
        return $this->executeOperation(
            ModifyInstanceMetadataDefaultsOperation::instance(),
            $input ?? new ModifyInstanceMetadataDefaultsRequest(),
            $overrides
        );
    }

    /**
     * Modify the instance metadata parameters on a running or stopped instance. When you modify the parameters on a stopped
     * instance, they are applied when the instance is started. When you modify the parameters on a running instance, the
     * API responds with a state of “pending”. After the parameter modifications are successfully applied to the
     * instance, the state of the modifications changes from “pending” to “applied” in subsequent describe-instances
     * API calls. For more information, see Instance metadata and user data in the Amazon EC2 User Guide.
     */
    public function modifyInstanceMetadataOptions(
        ModifyInstanceMetadataOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyInstanceMetadataOptionsResult
    {
        /** @var ModifyInstanceMetadataOptionsResult */
        return $this->executeOperation(
            ModifyInstanceMetadataOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Change the configuration of the network performance options for an existing instance.
     */
    public function modifyInstanceNetworkPerformanceOptions(
        ModifyInstanceNetworkPerformanceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyInstanceNetworkPerformanceResult
    {
        /** @var ModifyInstanceNetworkPerformanceResult */
        return $this->executeOperation(
            ModifyInstanceNetworkPerformanceOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the placement attributes for a specified instance. You can do the following: Modify the affinity between an
     * instance and a Dedicated Host. When affinity is set to host and the instance is not associated with a specific
     * Dedicated Host, the next time the instance is started, it is automatically associated with the host on which it
     * lands. If the instance is restarted or rebooted, this relationship persists. Change the Dedicated Host with which an
     * instance is associated. Change the instance tenancy of an instance. Move an instance to or from a placement group. At
     * least one attribute for affinity, host ID, tenancy, or placement group name must be specified in the request.
     * Affinity and tenancy can be modified in the same request. To modify the host ID, tenancy, placement group, or
     * partition for an instance, the instance must be in the stopped state.
     */
    public function modifyInstancePlacement(
        ModifyInstancePlacementRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyInstancePlacementResult
    {
        /** @var ModifyInstancePlacementResult */
        return $this->executeOperation(
            ModifyInstancePlacementOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modify the configurations of an IPAM.
     */
    public function modifyIpam(ModifyIpamRequest $input, ?RequestOverrideConfig $overrides = null): ModifyIpamResult
    {
        /** @var ModifyIpamResult */
        return $this->executeOperation(
            ModifyIpamOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the allocation rules in an IPAM policy. An IPAM policy is a set of rules that define how public IPv4
     * addresses from IPAM pools are allocated to Amazon Web Services resources. Each rule maps an Amazon Web Services
     * service to IPAM pools that the service will use to get IP addresses. A single policy can have multiple rules and be
     * applied to multiple Amazon Web Services Regions. If the IPAM pool run out of addresses then the services fallback to
     * Amazon-provided IP addresses. A policy can be applied to an individual Amazon Web Services account or an entity
     * within Amazon Web Services Organizations. Allocation rules are optional configurations within an IPAM policy that map
     * Amazon Web Services resource types to specific IPAM pools. If no rules are defined, the resource types default to
     * using Amazon-provided IP addresses.
     */
    public function modifyIpamPolicyAllocationRules(
        ModifyIpamPolicyAllocationRulesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyIpamPolicyAllocationRulesResult
    {
        /** @var ModifyIpamPolicyAllocationRulesResult */
        return $this->executeOperation(
            ModifyIpamPolicyAllocationRulesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modify the configurations of an IPAM pool. For more information, see Modify a pool in the Amazon VPC IPAM User Guide.
     */
    public function modifyIpamPool(
        ModifyIpamPoolRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyIpamPoolResult
    {
        /** @var ModifyIpamPoolResult */
        return $this->executeOperation(
            ModifyIpamPoolOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the description of an IPAM pool allocation. For more information, see Modify an IPAM pool allocation in the
     * Amazon VPC IPAM User Guide.
     */
    public function modifyIpamPoolAllocation(
        ModifyIpamPoolAllocationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyIpamPoolAllocationResult
    {
        /** @var ModifyIpamPoolAllocationResult */
        return $this->executeOperation(
            ModifyIpamPoolAllocationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies an IPAM prefix list resolver. You can update the description and CIDR selection rules. Changes to rules will
     * trigger re-evaluation and potential updates to associated prefix lists.
     */
    public function modifyIpamPrefixListResolver(
        ModifyIpamPrefixListResolverRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyIpamPrefixListResolverResult
    {
        /** @var ModifyIpamPrefixListResolverResult */
        return $this->executeOperation(
            ModifyIpamPrefixListResolverOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies an IPAM prefix list resolver target. You can update version tracking settings and the desired version of the
     * target prefix list.
     */
    public function modifyIpamPrefixListResolverTarget(
        ModifyIpamPrefixListResolverTargetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyIpamPrefixListResolverTargetResult
    {
        /** @var ModifyIpamPrefixListResolverTargetResult */
        return $this->executeOperation(
            ModifyIpamPrefixListResolverTargetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modify a resource CIDR. You can use this action to transfer resource CIDRs between scopes and ignore resource CIDRs
     * that you do not want to manage. If set to false, the resource will not be tracked for overlap, it cannot be
     * auto-imported into a pool, and it will be removed from any pool it has an allocation in. For more information, see
     * Move resource CIDRs between scopes and Change the monitoring state of resource CIDRs in the Amazon VPC IPAM User
     * Guide.
     */
    public function modifyIpamResourceCidr(
        ModifyIpamResourceCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyIpamResourceCidrResult
    {
        /** @var ModifyIpamResourceCidrResult */
        return $this->executeOperation(
            ModifyIpamResourceCidrOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies a resource discovery. A resource discovery is an IPAM component that enables IPAM to manage and monitor
     * resources that belong to the owning account.
     */
    public function modifyIpamResourceDiscovery(
        ModifyIpamResourceDiscoveryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyIpamResourceDiscoveryResult
    {
        /** @var ModifyIpamResourceDiscoveryResult */
        return $this->executeOperation(
            ModifyIpamResourceDiscoveryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies an existing routing policy registration. You can update the authorized ASNs, maximum prefix length, and
     * other properties of a Route Origin Authorization (ROA).
     */
    public function modifyIpamRoutingPolicyRegistration(
        ModifyIpamRoutingPolicyRegistrationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyIpamRoutingPolicyRegistrationResult
    {
        /** @var ModifyIpamRoutingPolicyRegistrationResult */
        return $this->executeOperation(
            ModifyIpamRoutingPolicyRegistrationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modify an IPAM scope.
     */
    public function modifyIpamScope(
        ModifyIpamScopeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyIpamScopeResult
    {
        /** @var ModifyIpamScopeResult */
        return $this->executeOperation(
            ModifyIpamScopeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies a launch template. You can specify which version of the launch template to set as the default version. When
     * launching an instance, the default version applies when a launch template version is not specified.
     */
    public function modifyLaunchTemplate(
        ?ModifyLaunchTemplateRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ModifyLaunchTemplateResult
    {
        /** @var ModifyLaunchTemplateResult */
        return $this->executeOperation(
            ModifyLaunchTemplateOperation::instance(),
            $input ?? new ModifyLaunchTemplateRequest(),
            $overrides
        );
    }

    /**
     * Modifies the specified local gateway route.
     */
    public function modifyLocalGatewayRoute(
        ModifyLocalGatewayRouteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyLocalGatewayRouteResult
    {
        /** @var ModifyLocalGatewayRouteResult */
        return $this->executeOperation(
            ModifyLocalGatewayRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified managed prefix list. Adding or removing entries in a prefix list creates a new version of the
     * prefix list. Changing the name of the prefix list does not affect the version. If you specify a current version
     * number that does not match the true current version number, the request fails.
     */
    public function modifyManagedPrefixList(
        ModifyManagedPrefixListRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyManagedPrefixListResult
    {
        /** @var ModifyManagedPrefixListResult */
        return $this->executeOperation(
            ModifyManagedPrefixListOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the managed resource visibility configuration for the account. Use this operation to control whether managed
     * resources are hidden or visible by default. Visibility settings are account-wide and affect all IAM principals
     * uniformly. Hidden resources remain fully operational and billable.
     */
    public function modifyManagedResourceVisibility(
        ModifyManagedResourceVisibilityRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyManagedResourceVisibilityResult
    {
        /** @var ModifyManagedResourceVisibilityResult */
        return $this->executeOperation(
            ModifyManagedResourceVisibilityOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the metrics in the specified metric category. The metrics that you specify replace the existing metrics.
     * Instances that are associated with the metric category are updated asynchronously. For more information, see Use
     * metric categories for additional metrics in the Amazon EC2 User Guide.
     */
    public function modifyMetricCategory(
        ModifyMetricCategoryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyMetricCategoryResult
    {
        /** @var ModifyMetricCategoryResult */
        return $this->executeOperation(
            ModifyMetricCategoryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified network interface attribute. You can specify only one attribute at a time. You can use this
     * action to attach and detach security groups from an existing EC2 instance.
     */
    public function modifyNetworkInterfaceAttribute(
        ModifyNetworkInterfaceAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ModifyNetworkInterfaceAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies a flex cost allocation policy. Changing a policy document or ShowBackEnabled creates a new version of the
     * policy. Changing only the description doesn't create a new version. A policy can have up to 100 versions. Versions
     * are never removed, so after a policy reaches 100 versions, you can't change its policy document or ShowBackEnabled.
     * Policies that are managed by a declarative policy aren't subject to this limit.
     */
    public function modifyNetworkingFlexCostAllocationPolicy(
        ModifyNetworkingFlexCostAllocationPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyNetworkingFlexCostAllocationPolicyResult
    {
        /** @var ModifyNetworkingFlexCostAllocationPolicyResult */
        return $this->executeOperation(
            ModifyNetworkingFlexCostAllocationPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the options for instance hostnames for the specified instance.
     */
    public function modifyPrivateDnsNameOptions(
        ModifyPrivateDnsNameOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyPrivateDnsNameOptionsResult
    {
        /** @var ModifyPrivateDnsNameOptionsResult */
        return $this->executeOperation(
            ModifyPrivateDnsNameOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modify public hostname options for a network interface. For more information, see EC2 instance hostnames, DNS names,
     * and domains in the Amazon EC2 User Guide.
     */
    public function modifyPublicIpDnsNameOptions(
        ModifyPublicIpDnsNameOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyPublicIpDnsNameOptionsResult
    {
        /** @var ModifyPublicIpDnsNameOptionsResult */
        return $this->executeOperation(
            ModifyPublicIpDnsNameOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the configuration of your Reserved Instances, such as the Availability Zone, instance count, or instance
     * type. The Reserved Instances to be modified must be identical, except for Availability Zone, network platform, and
     * instance type. For more information, see Modify Reserved Instances in the Amazon EC2 User Guide.
     */
    public function modifyReservedInstances(
        ModifyReservedInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyReservedInstancesResult
    {
        /** @var ModifyReservedInstancesResult */
        return $this->executeOperation(
            ModifyReservedInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the configuration of an existing route server. Amazon VPC Route Server simplifies routing for traffic
     * between workloads that are deployed within a VPC and its internet gateways. With this feature, VPC Route Server
     * dynamically updates VPC and internet gateway route tables with your preferred IPv4 or IPv6 routes to achieve routing
     * fault tolerance for those workloads. This enables you to automatically reroute traffic within a VPC, which increases
     * the manageability of VPC routing and interoperability with third-party workloads. Route server supports the follow
     * route table types: VPC route tables not associated with subnets Subnet route tables Internet gateway route tables
     * Route server does not support route tables associated with virtual private gateways. To propagate routes into a
     * transit gateway route table, use Transit Gateway Connect. For more information see Dynamic routing in your VPC with
     * VPC Route Server in the Amazon VPC User Guide.
     */
    public function modifyRouteServer(
        ModifyRouteServerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyRouteServerResult
    {
        /** @var ModifyRouteServerResult */
        return $this->executeOperation(
            ModifyRouteServerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the rules of a security group.
     */
    public function modifySecurityGroupRules(
        ModifySecurityGroupRulesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifySecurityGroupRulesResult
    {
        /** @var ModifySecurityGroupRulesResult */
        return $this->executeOperation(
            ModifySecurityGroupRulesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds or removes permission settings for the specified snapshot. You may add or remove specified Amazon Web Services
     * account IDs from a snapshot's list of create volume permissions, but you cannot do both in a single operation. If you
     * need to both add and remove account IDs for a snapshot, you must use multiple operations. You can make up to 500
     * modifications to a snapshot in a single operation. Encrypted snapshots and snapshots with Amazon Web Services
     * Marketplace product codes cannot be made public. Snapshots encrypted with your default KMS key cannot be shared with
     * other accounts. For more information about modifying snapshot permissions, see Share a snapshot in the Amazon EBS
     * User Guide.
     */
    public function modifySnapshotAttribute(
        ModifySnapshotAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ModifySnapshotAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Archives an Amazon EBS snapshot. When you archive a snapshot, it is converted to a full snapshot that includes all of
     * the blocks of data that were written to the volume at the time the snapshot was created, and moved from the standard
     * tier to the archive tier. For more information, see Archive Amazon EBS snapshots in the Amazon EBS User Guide.
     */
    public function modifySnapshotTier(
        ModifySnapshotTierRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifySnapshotTierResult
    {
        /** @var ModifySnapshotTierResult */
        return $this->executeOperation(
            ModifySnapshotTierOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified Spot Fleet request. You can only modify a Spot Fleet request of type maintain. While the Spot
     * Fleet request is being modified, it is in the modifying state. To scale up your Spot Fleet, increase its target
     * capacity. The Spot Fleet launches the additional Spot Instances according to the allocation strategy for the Spot
     * Fleet request. If the allocation strategy is lowestPrice, the Spot Fleet launches instances using the Spot Instance
     * pool with the lowest price. If the allocation strategy is diversified, the Spot Fleet distributes the instances
     * across the Spot Instance pools. If the allocation strategy is capacityOptimized, Spot Fleet launches instances from
     * Spot Instance pools with optimal capacity for the number of instances that are launching. To scale down your Spot
     * Fleet, decrease its target capacity. First, the Spot Fleet cancels any open requests that exceed the new target
     * capacity. You can request that the Spot Fleet terminate Spot Instances until the size of the fleet no longer exceeds
     * the new target capacity. If the allocation strategy is lowestPrice, the Spot Fleet terminates the instances with the
     * highest price per unit. If the allocation strategy is capacityOptimized, the Spot Fleet terminates the instances in
     * the Spot Instance pools that have the least available Spot Instance capacity. If the allocation strategy is
     * diversified, the Spot Fleet terminates instances across the Spot Instance pools. Alternatively, you can request that
     * the Spot Fleet keep the fleet at its current size, but not replace any Spot Instances that are interrupted or that
     * you terminate manually. If you are finished with your Spot Fleet for now, but will use it again later, you can set
     * the target capacity to 0.
     */
    public function modifySpotFleetRequest(
        ModifySpotFleetRequestRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifySpotFleetRequestResponse
    {
        /** @var ModifySpotFleetRequestResponse */
        return $this->executeOperation(
            ModifySpotFleetRequestOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies a subnet attribute. You can only modify one attribute at a time. Use this action to modify subnets on Amazon
     * Web Services Outposts. To modify a subnet on an Outpost rack, set both MapCustomerOwnedIpOnLaunch and
     * CustomerOwnedIpv4Pool. These two parameters act as a single attribute. To modify a subnet on an Outpost server, set
     * either EnableLniAtDeviceIndex or DisableLniAtDeviceIndex. For more information about Amazon Web Services Outposts,
     * see the following: Outpost servers Outpost racks
     */
    public function modifySubnetAttribute(
        ModifySubnetAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ModifySubnetAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Allows or restricts mirroring network services. By default, Amazon DNS network services are not eligible for Traffic
     * Mirror. Use AddNetworkServices to add network services to a Traffic Mirror filter. When a network service is added to
     * the Traffic Mirror filter, all traffic related to that network service will be mirrored. When you no longer want to
     * mirror network services, use RemoveNetworkServices to remove the network services from the Traffic Mirror filter.
     */
    public function modifyTrafficMirrorFilterNetworkServices(
        ModifyTrafficMirrorFilterNetworkServicesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyTrafficMirrorFilterNetworkServicesResult
    {
        /** @var ModifyTrafficMirrorFilterNetworkServicesResult */
        return $this->executeOperation(
            ModifyTrafficMirrorFilterNetworkServicesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified Traffic Mirror rule. DestinationCidrBlock and SourceCidrBlock must both be an IPv4 range or an
     * IPv6 range.
     */
    public function modifyTrafficMirrorFilterRule(
        ModifyTrafficMirrorFilterRuleRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyTrafficMirrorFilterRuleResult
    {
        /** @var ModifyTrafficMirrorFilterRuleResult */
        return $this->executeOperation(
            ModifyTrafficMirrorFilterRuleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies a Traffic Mirror session.
     */
    public function modifyTrafficMirrorSession(
        ModifyTrafficMirrorSessionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyTrafficMirrorSessionResult
    {
        /** @var ModifyTrafficMirrorSessionResult */
        return $this->executeOperation(
            ModifyTrafficMirrorSessionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified transit gateway. When you modify a transit gateway, the modified options are applied to new
     * transit gateway attachments only. Your existing transit gateway attachments are not modified.
     */
    public function modifyTransitGateway(
        ModifyTransitGatewayRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyTransitGatewayResult
    {
        /** @var ModifyTransitGatewayResult */
        return $this->executeOperation(
            ModifyTransitGatewayOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the NAT configuration for the specified transit gateway attachment. Use this operation to do the following:
     * Enable or disable NAT gateway support for the attachment. Specify whether the transit gateway installs routes for the
     * NAT CIDRs. Replace the NAT gateway rules for the attachment. Only the owner of the transit gateway can modify the NAT
     * configuration. With NAT gateway support enabled, the transit gateway translates addresses in each rule's
     * MatchSourceCidr range to the corresponding addresses in its NatCidr range. The transit gateway applies changes
     * asynchronously. To check the result, use GetTransitGatewayAttachmentNatConfiguration.
     */
    public function modifyTransitGatewayAttachmentNatConfiguration(
        ModifyTransitGatewayAttachmentNatConfigurationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyTransitGatewayAttachmentNatConfigurationResult
    {
        /** @var ModifyTransitGatewayAttachmentNatConfigurationResult */
        return $this->executeOperation(
            ModifyTransitGatewayAttachmentNatConfigurationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies a transit gateway metering policy.
     */
    public function modifyTransitGatewayMeteringPolicy(
        ModifyTransitGatewayMeteringPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyTransitGatewayMeteringPolicyResult
    {
        /** @var ModifyTransitGatewayMeteringPolicyResult */
        return $this->executeOperation(
            ModifyTransitGatewayMeteringPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds Availability Zones to or removes Availability Zones from the specified network function attachment. The
     * attachment must be in the available state. You must specify at least one Availability Zone to add or remove, and the
     * attachment must keep at least one Availability Zone. Adding an Availability Zone provisions a new Gateway Load
     * Balancer endpoint in that Availability Zone. If the endpoint service doesn't automatically accept connection
     * requests, the endpoint service owner must accept the endpoint connection for each Availability Zone that you add.
     */
    public function modifyTransitGatewayNetworkFunctionAttachment(
        ModifyTransitGatewayNetworkFunctionAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyTransitGatewayNetworkFunctionAttachmentResult
    {
        /** @var ModifyTransitGatewayNetworkFunctionAttachmentResult */
        return $this->executeOperation(
            ModifyTransitGatewayNetworkFunctionAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the options for a transit gateway peering attachment. The peering attachment must be in the available state.
     * You can allow multipath resilience for your side of an inter-Region transit gateway peering attachment between
     * supported Regions. Multipath resilience isn't supported for transit gateway peering attachments in the same Region.
     * It takes effect only when both the requester and the accepter allow it. To modify the requester side, send the
     * request in the Region of the requester transit gateway. To modify the accepter side, send the request in the Region
     * of the accepter transit gateway. To check whether multipath resilience is in effect, use
     * DescribeTransitGatewayPeeringAttachments and check multipathResilienceStatus.
     */
    public function modifyTransitGatewayPeeringAttachment(
        ModifyTransitGatewayPeeringAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyTransitGatewayPeeringAttachmentResult
    {
        /** @var ModifyTransitGatewayPeeringAttachmentResult */
        return $this->executeOperation(
            ModifyTransitGatewayPeeringAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified transit gateway policy table entry.
     */
    public function modifyTransitGatewayPolicyTableEntry(
        ModifyTransitGatewayPolicyTableEntryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyTransitGatewayPolicyTableEntryResult
    {
        /** @var ModifyTransitGatewayPolicyTableEntryResult */
        return $this->executeOperation(
            ModifyTransitGatewayPolicyTableEntryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies a reference (route) to a prefix list in a specified transit gateway route table.
     */
    public function modifyTransitGatewayPrefixListReference(
        ModifyTransitGatewayPrefixListReferenceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyTransitGatewayPrefixListReferenceResult
    {
        /** @var ModifyTransitGatewayPrefixListReferenceResult */
        return $this->executeOperation(
            ModifyTransitGatewayPrefixListReferenceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified VPC attachment.
     */
    public function modifyTransitGatewayVpcAttachment(
        ModifyTransitGatewayVpcAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyTransitGatewayVpcAttachmentResult
    {
        /** @var ModifyTransitGatewayVpcAttachmentResult */
        return $this->executeOperation(
            ModifyTransitGatewayVpcAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the configuration of the specified Amazon Web Services Verified Access endpoint.
     */
    public function modifyVerifiedAccessEndpoint(
        ModifyVerifiedAccessEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVerifiedAccessEndpointResult
    {
        /** @var ModifyVerifiedAccessEndpointResult */
        return $this->executeOperation(
            ModifyVerifiedAccessEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified Amazon Web Services Verified Access endpoint policy.
     */
    public function modifyVerifiedAccessEndpointPolicy(
        ModifyVerifiedAccessEndpointPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVerifiedAccessEndpointPolicyResult
    {
        /** @var ModifyVerifiedAccessEndpointPolicyResult */
        return $this->executeOperation(
            ModifyVerifiedAccessEndpointPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified Amazon Web Services Verified Access group configuration.
     */
    public function modifyVerifiedAccessGroup(
        ModifyVerifiedAccessGroupRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVerifiedAccessGroupResult
    {
        /** @var ModifyVerifiedAccessGroupResult */
        return $this->executeOperation(
            ModifyVerifiedAccessGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified Amazon Web Services Verified Access group policy.
     */
    public function modifyVerifiedAccessGroupPolicy(
        ModifyVerifiedAccessGroupPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVerifiedAccessGroupPolicyResult
    {
        /** @var ModifyVerifiedAccessGroupPolicyResult */
        return $this->executeOperation(
            ModifyVerifiedAccessGroupPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the configuration of the specified Amazon Web Services Verified Access instance.
     */
    public function modifyVerifiedAccessInstance(
        ModifyVerifiedAccessInstanceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVerifiedAccessInstanceResult
    {
        /** @var ModifyVerifiedAccessInstanceResult */
        return $this->executeOperation(
            ModifyVerifiedAccessInstanceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the logging configuration for the specified Amazon Web Services Verified Access instance.
     */
    public function modifyVerifiedAccessInstanceLoggingConfiguration(
        ModifyVerifiedAccessInstanceLoggingConfigurationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVerifiedAccessInstanceLoggingConfigurationResult
    {
        /** @var ModifyVerifiedAccessInstanceLoggingConfigurationResult */
        return $this->executeOperation(
            ModifyVerifiedAccessInstanceLoggingConfigurationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the configuration of the specified Amazon Web Services Verified Access trust provider.
     */
    public function modifyVerifiedAccessTrustProvider(
        ModifyVerifiedAccessTrustProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVerifiedAccessTrustProviderResult
    {
        /** @var ModifyVerifiedAccessTrustProviderResult */
        return $this->executeOperation(
            ModifyVerifiedAccessTrustProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * You can modify several parameters of an existing EBS volume, including volume size, volume type, and IOPS capacity.
     * If your EBS volume is attached to a current-generation EC2 instance type, you might be able to apply these changes
     * without stopping the instance or detaching the volume from it. For more information about modifying EBS volumes, see
     * Amazon EBS Elastic Volumes in the Amazon EBS User Guide. When you complete a resize operation on your volume, you
     * need to extend the volume's file-system size to take advantage of the new storage capacity. For more information, see
     * Extend the file system. For more information, see Monitor the progress of volume modifications in the Amazon EBS User
     * Guide. With previous-generation instance types, resizing an EBS volume might require detaching and reattaching the
     * volume or stopping and restarting the instance. After you initiate a volume modification, you must wait for that
     * modification to reach the completed state before you can initiate another modification for the same volume. You can
     * modify a volume up to four times within a rolling 24-hour period, as long as the volume is in the in-use or available
     * state, and all previous modifications for that volume are completed. If you exceed this limit, you get an error
     * message that indicates when you can perform your next modification.
     */
    public function modifyVolume(
        ModifyVolumeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVolumeResult
    {
        /** @var ModifyVolumeResult */
        return $this->executeOperation(
            ModifyVolumeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies a volume attribute. By default, all I/O operations for the volume are suspended when the data on the volume
     * is determined to be potentially inconsistent, to prevent undetectable, latent data corruption. The I/O access to the
     * volume can be resumed by first enabling I/O access and then checking the data consistency on your volume. You can
     * change the default behavior to resume I/O operations. We recommend that you change this only for boot volumes or for
     * volumes that are stateless or disposable.
     */
    public function modifyVolumeAttribute(
        ModifyVolumeAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ModifyVolumeAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the specified attribute of the specified VPC.
     */
    public function modifyVpcAttribute(ModifyVpcAttributeRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ModifyVpcAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modify VPC Block Public Access (BPA) exclusions. A VPC BPA exclusion is a mode that can be applied to a single VPC or
     * subnet that exempts it from the account’s BPA mode and will allow bidirectional or egress-only access. You can
     * create BPA exclusions for VPCs and subnets even when BPA is not enabled on the account to ensure that there is no
     * traffic disruption to the exclusions when VPC BPA is turned on.
     */
    public function modifyVpcBlockPublicAccessExclusion(
        ModifyVpcBlockPublicAccessExclusionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpcBlockPublicAccessExclusionResult
    {
        /** @var ModifyVpcBlockPublicAccessExclusionResult */
        return $this->executeOperation(
            ModifyVpcBlockPublicAccessExclusionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modify VPC Block Public Access (BPA) options. VPC Block Public Access (BPA) enables you to block resources in VPCs
     * and subnets that you own in a Region from reaching or being reached from the internet through internet gateways and
     * egress-only internet gateways. To learn more about VPC BPA, see Block public access to VPCs and subnets in the Amazon
     * VPC User Guide.
     */
    public function modifyVpcBlockPublicAccessOptions(
        ModifyVpcBlockPublicAccessOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpcBlockPublicAccessOptionsResult
    {
        /** @var ModifyVpcBlockPublicAccessOptionsResult */
        return $this->executeOperation(
            ModifyVpcBlockPublicAccessOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the encryption control configuration for a VPC. You can update the encryption mode and exclusion settings
     * for various gateway types and peering connections. For more information, see Enforce VPC encryption in transit in the
     * Amazon VPC User Guide.
     */
    public function modifyVpcEncryptionControl(
        ModifyVpcEncryptionControlRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpcEncryptionControlResult
    {
        /** @var ModifyVpcEncryptionControlResult */
        return $this->executeOperation(
            ModifyVpcEncryptionControlOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies attributes of a specified VPC endpoint. The attributes that you can modify depend on the type of VPC
     * endpoint (interface, gateway, or Gateway Load Balancer). For more information, see the Amazon Web Services
     * PrivateLink Guide.
     */
    public function modifyVpcEndpoint(
        ModifyVpcEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpcEndpointResult
    {
        /** @var ModifyVpcEndpointResult */
        return $this->executeOperation(
            ModifyVpcEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies a connection notification for VPC endpoint or VPC endpoint service. You can change the SNS topic for the
     * notification, or the events for which to be notified.
     */
    public function modifyVpcEndpointConnectionNotification(
        ModifyVpcEndpointConnectionNotificationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpcEndpointConnectionNotificationResult
    {
        /** @var ModifyVpcEndpointConnectionNotificationResult */
        return $this->executeOperation(
            ModifyVpcEndpointConnectionNotificationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the billing account for VPC endpoint usage/charges.
     */
    public function modifyVpcEndpointPayerResponsibility(
        ModifyVpcEndpointPayerResponsibilityRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpcEndpointPayerResponsibilityResult
    {
        /** @var ModifyVpcEndpointPayerResponsibilityResult */
        return $this->executeOperation(
            ModifyVpcEndpointPayerResponsibilityOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the attributes of the specified VPC endpoint service configuration. If you set or modify the private DNS
     * name, you must prove that you own the private DNS domain name.
     */
    public function modifyVpcEndpointServiceConfiguration(
        ModifyVpcEndpointServiceConfigurationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpcEndpointServiceConfigurationResult
    {
        /** @var ModifyVpcEndpointServiceConfigurationResult */
        return $this->executeOperation(
            ModifyVpcEndpointServiceConfigurationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the payer responsibility for your VPC endpoint service.
     */
    public function modifyVpcEndpointServicePayerResponsibility(
        ModifyVpcEndpointServicePayerResponsibilityRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpcEndpointServicePayerResponsibilityResult
    {
        /** @var ModifyVpcEndpointServicePayerResponsibilityResult */
        return $this->executeOperation(
            ModifyVpcEndpointServicePayerResponsibilityOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the permissions for your VPC endpoint service. You can add or remove permissions for service consumers
     * (Amazon Web Services accounts, users, and IAM roles) to connect to your endpoint service. Principal ARNs with path
     * components aren't supported. If you grant permissions to all principals, the service is public. Any users who know
     * the name of a public service can send a request to attach an endpoint. If the service does not require manual
     * approval, attachments are automatically approved. By default, principals that you grant permissions to can create VPC
     * endpoints that connect to your endpoint service. For Gateway Load Balancer endpoint services, you can instead grant
     * permissions so that principals can create transit gateway attachments that connect to your endpoint service. To do
     * so, specify transit-gateway-attachment for PermissionType. The two permission types are independent. A principal can
     * have either or both.
     */
    public function modifyVpcEndpointServicePermissions(
        ModifyVpcEndpointServicePermissionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpcEndpointServicePermissionsResult
    {
        /** @var ModifyVpcEndpointServicePermissionsResult */
        return $this->executeOperation(
            ModifyVpcEndpointServicePermissionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the VPC peering connection options on one side of a VPC peering connection. If the peered VPCs are in the
     * same Amazon Web Services account, you can enable DNS resolution for queries from the local VPC. This ensures that
     * queries from the local VPC resolve to private IP addresses in the peer VPC. This option is not available if the
     * peered VPCs are in different Amazon Web Services accounts or different Regions. For peered VPCs in different Amazon
     * Web Services accounts, each Amazon Web Services account owner must initiate a separate request to modify the peering
     * connection options. For inter-region peering connections, you must use the Region for the requester VPC to modify the
     * requester VPC peering options and the Region for the accepter VPC to modify the accepter VPC peering options. To
     * verify which VPCs are the accepter and the requester for a VPC peering connection, use the
     * DescribeVpcPeeringConnections command. Multipath resilience replicates the traffic of an inter-Region VPC peering
     * connection across multiple network paths. You can allow multipath resilience for your side of the connection if both
     * of its Regions are supported. It takes effect only when both the requester and the accepter allow it. Additional
     * charges apply when multipath resilience is in effect. For more information, see Amazon VPC pricing. To check whether
     * multipath resilience is in effect, use DescribeVpcPeeringConnections and check multipathResilienceStatus.
     */
    public function modifyVpcPeeringConnectionOptions(
        ModifyVpcPeeringConnectionOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpcPeeringConnectionOptionsResult
    {
        /** @var ModifyVpcPeeringConnectionOptionsResult */
        return $this->executeOperation(
            ModifyVpcPeeringConnectionOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the instance tenancy attribute of the specified VPC. You can change the instance tenancy attribute of a VPC
     * to default only. You cannot change the instance tenancy attribute to dedicated. After you modify the tenancy of the
     * VPC, any new instances that you launch into the VPC have a tenancy of default, unless you specify otherwise during
     * launch. The tenancy of any existing instances in the VPC is not affected. For more information, see Dedicated
     * Instances in the Amazon EC2 User Guide.
     */
    public function modifyVpcTenancy(
        ModifyVpcTenancyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpcTenancyResult
    {
        /** @var ModifyVpcTenancyResult */
        return $this->executeOperation(
            ModifyVpcTenancyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the customer gateway or the target gateway of an Amazon Web Services Site-to-Site VPN connection. To modify
     * the target gateway, the following migration options are available: An existing virtual private gateway to a new
     * virtual private gateway An existing virtual private gateway to a transit gateway An existing transit gateway to a new
     * transit gateway An existing transit gateway to a virtual private gateway Before you perform the migration to the new
     * gateway, you must configure the new gateway. Use CreateVpnGateway to create a virtual private gateway, or
     * CreateTransitGateway to create a transit gateway. This step is required when you migrate from a virtual private
     * gateway with static routes to a transit gateway. You must delete the static routes before you migrate to the new
     * gateway. Keep a copy of the static route before you delete it. You will need to add back these routes to the transit
     * gateway after the VPN connection migration is complete. After you migrate to the new gateway, you might need to
     * modify your VPC route table. Use CreateRoute and DeleteRoute to make the changes described in Update VPC route tables
     * in the Amazon Web Services Site-to-Site VPN User Guide. When the new gateway is a transit gateway, modify the transit
     * gateway route table to allow traffic between the VPC and the Amazon Web Services Site-to-Site VPN connection. Use
     * CreateTransitGatewayRoute to add the routes. If you deleted VPN static routes, you must add the static routes to the
     * transit gateway route table. After you perform this operation, the VPN endpoint's IP addresses on the Amazon Web
     * Services side and the tunnel options remain intact. Your Amazon Web Services Site-to-Site VPN connection will be
     * temporarily unavailable for a brief period while we provision the new endpoints.
     */
    public function modifyVpnConnection(
        ModifyVpnConnectionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpnConnectionResult
    {
        /** @var ModifyVpnConnectionResult */
        return $this->executeOperation(
            ModifyVpnConnectionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the connection options for your Site-to-Site VPN connection. When you modify the VPN connection options, the
     * VPN endpoint IP addresses on the Amazon Web Services side do not change, and the tunnel options do not change. Your
     * VPN connection will be temporarily unavailable for a brief period while the VPN connection is updated.
     */
    public function modifyVpnConnectionOptions(
        ModifyVpnConnectionOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpnConnectionOptionsResult
    {
        /** @var ModifyVpnConnectionOptionsResult */
        return $this->executeOperation(
            ModifyVpnConnectionOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the VPN tunnel endpoint certificate.
     */
    public function modifyVpnTunnelCertificate(
        ModifyVpnTunnelCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpnTunnelCertificateResult
    {
        /** @var ModifyVpnTunnelCertificateResult */
        return $this->executeOperation(
            ModifyVpnTunnelCertificateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the options for a VPN tunnel in an Amazon Web Services Site-to-Site VPN connection. You can modify multiple
     * options for a tunnel in a single request, but you can only modify one tunnel at a time. For more information, see
     * Site-to-Site VPN tunnel options for your Site-to-Site VPN connection in the Amazon Web Services Site-to-Site VPN User
     * Guide.
     */
    public function modifyVpnTunnelOptions(
        ModifyVpnTunnelOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ModifyVpnTunnelOptionsResult
    {
        /** @var ModifyVpnTunnelOptionsResult */
        return $this->executeOperation(
            ModifyVpnTunnelOptionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables detailed monitoring for a running instance. Otherwise, basic monitoring is enabled. For more information, see
     * Monitor your instances using CloudWatch in the Amazon EC2 User Guide. To disable detailed monitoring, see
     * UnmonitorInstances.
     */
    public function monitorInstances(
        MonitorInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): MonitorInstancesResult
    {
        /** @var MonitorInstancesResult */
        return $this->executeOperation(
            MonitorInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * This action is deprecated. Moves an Elastic IP address from the EC2-Classic platform to the EC2-VPC platform. The
     * Elastic IP address must be allocated to your account for more than 24 hours, and it must not be associated with an
     * instance. After the Elastic IP address is moved, it is no longer available for use in the EC2-Classic platform. You
     * cannot move an Elastic IP address that was originally allocated for use in the EC2-VPC platform to the EC2-Classic
     * platform.
     */
    public function moveAddressToVpc(
        MoveAddressToVpcRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): MoveAddressToVpcResult
    {
        /** @var MoveAddressToVpcResult */
        return $this->executeOperation(
            MoveAddressToVpcOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Move a BYOIPv4 CIDR to IPAM from a public IPv4 pool. If you already have a BYOIPv4 CIDR with Amazon Web Services, you
     * can move the CIDR to IPAM from a public IPv4 pool. You cannot move an IPv6 CIDR to IPAM. If you are bringing a new IP
     * address to Amazon Web Services for the first time, complete the steps in Tutorial: BYOIP address CIDRs to IPAM.
     */
    public function moveByoipCidrToIpam(
        MoveByoipCidrToIpamRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): MoveByoipCidrToIpamResult
    {
        /** @var MoveByoipCidrToIpamResult */
        return $this->executeOperation(
            MoveByoipCidrToIpamOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Move available capacity from a source Capacity Reservation to a destination Capacity Reservation. The source Capacity
     * Reservation and the destination Capacity Reservation must be active, owned by your Amazon Web Services account, and
     * share the following: Instance type Platform Availability Zone Tenancy Placement group Capacity Reservation end time -
     * At specific time or Manually.
     */
    public function moveCapacityReservationInstances(
        MoveCapacityReservationInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): MoveCapacityReservationInstancesResult
    {
        /** @var MoveCapacityReservationInstancesResult */
        return $this->executeOperation(
            MoveCapacityReservationInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Provisions an IPv4 or IPv6 address range for use with your Amazon Web Services resources through bring your own IP
     * addresses (BYOIP) and creates a corresponding address pool. After the address range is provisioned, it is ready to be
     * advertised. Amazon Web Services verifies that you own the address range and are authorized to advertise it. You must
     * ensure that the address range is registered to you and that you created an RPKI ROA to authorize Amazon ASNs 16509
     * and 14618 to advertise the address range. For the Amazon Web Services GovCloud (US) Regions, authorize only ASN 8987.
     * For the Amazon Web Services European Sovereign Cloud, authorize ASNs 16509 and 214101. For more information, see
     * Bring your own IP addresses (BYOIP) in the Amazon EC2 User Guide. Provisioning an address range is an asynchronous
     * operation, so the call returns immediately, but the address range is not ready to use until its status changes from
     * pending-provision to provisioned. For more information, see Onboard your address range.
     */
    public function provisionByoipCidr(
        ProvisionByoipCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ProvisionByoipCidrResult
    {
        /** @var ProvisionByoipCidrResult */
        return $this->executeOperation(
            ProvisionByoipCidrOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Provisions your Autonomous System Number (ASN) for use in your Amazon Web Services account. This action requires
     * authorization context for Amazon to bring the ASN to an Amazon Web Services account. For more information, see
     * Tutorial: Bring your ASN to IPAM in the Amazon VPC IPAM guide.
     */
    public function provisionIpamByoasn(
        ProvisionIpamByoasnRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ProvisionIpamByoasnResult
    {
        /** @var ProvisionIpamByoasnResult */
        return $this->executeOperation(
            ProvisionIpamByoasnOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Provision a CIDR to an IPAM pool. You can use this action to provision new CIDRs to a top-level pool or to transfer a
     * CIDR from a top-level pool to a pool within it. For more information, see Provision CIDRs to pools in the Amazon VPC
     * IPAM User Guide.
     */
    public function provisionIpamPoolCidr(
        ProvisionIpamPoolCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ProvisionIpamPoolCidrResult
    {
        /** @var ProvisionIpamPoolCidrResult */
        return $this->executeOperation(
            ProvisionIpamPoolCidrOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Provision a CIDR to a public IPv4 pool. For more information about IPAM, see What is IPAM? in the Amazon VPC IPAM
     * User Guide.
     */
    public function provisionPublicIpv4PoolCidr(
        ProvisionPublicIpv4PoolCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ProvisionPublicIpv4PoolCidrResult
    {
        /** @var ProvisionPublicIpv4PoolCidrResult */
        return $this->executeOperation(
            ProvisionPublicIpv4PoolCidrOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Purchase the Capacity Block for use with your account. With Capacity Blocks you ensure GPU capacity is available for
     * machine learning (ML) workloads. You must specify the ID of the Capacity Block offering you are purchasing.
     */
    public function purchaseCapacityBlock(
        PurchaseCapacityBlockRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PurchaseCapacityBlockResult
    {
        /** @var PurchaseCapacityBlockResult */
        return $this->executeOperation(
            PurchaseCapacityBlockOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Purchase the Capacity Block extension for use with your account. You must specify the ID of the Capacity Block
     * extension offering you are purchasing.
     */
    public function purchaseCapacityBlockExtension(
        PurchaseCapacityBlockExtensionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PurchaseCapacityBlockExtensionResult
    {
        /** @var PurchaseCapacityBlockExtensionResult */
        return $this->executeOperation(
            PurchaseCapacityBlockExtensionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Purchase a reservation with configurations that match those of your Dedicated Host. You must have active Dedicated
     * Hosts in your account before you purchase a reservation. This action results in the specified reservation being
     * purchased and charged to your account.
     */
    public function purchaseHostReservation(
        PurchaseHostReservationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PurchaseHostReservationResult
    {
        /** @var PurchaseHostReservationResult */
        return $this->executeOperation(
            PurchaseHostReservationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Purchases a Reserved Instance for use with your account. With Reserved Instances, you pay a lower hourly rate
     * compared to On-Demand instance pricing. Use DescribeReservedInstancesOfferings to get a list of Reserved Instance
     * offerings that match your specifications. After you've purchased a Reserved Instance, you can check for your new
     * Reserved Instance with DescribeReservedInstances. To queue a purchase for a future date and time, specify a purchase
     * time. If you do not specify a purchase time, the default is the current time. For more information, see Reserved
     * Instances and Sell in the Reserved Instance Marketplace in the Amazon EC2 User Guide.
     */
    public function purchaseReservedInstancesOffering(
        PurchaseReservedInstancesOfferingRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PurchaseReservedInstancesOfferingResult
    {
        /** @var PurchaseReservedInstancesOfferingResult */
        return $this->executeOperation(
            PurchaseReservedInstancesOfferingOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * You can no longer purchase Scheduled Instances. Purchases the Scheduled Instances with the specified schedule.
     * Scheduled Instances enable you to purchase Amazon EC2 compute capacity by the hour for a one-year term. Before you
     * can purchase a Scheduled Instance, you must call DescribeScheduledInstanceAvailability to check for available
     * schedules and obtain a purchase token. After you purchase a Scheduled Instance, you must call RunScheduledInstances
     * during each scheduled time period. After you purchase a Scheduled Instance, you can't cancel, modify, or resell your
     * purchase.
     */
    public function purchaseScheduledInstances(
        PurchaseScheduledInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PurchaseScheduledInstancesResult
    {
        /** @var PurchaseScheduledInstancesResult */
        return $this->executeOperation(
            PurchaseScheduledInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Requests a reboot of the specified instances. This operation is asynchronous; it only queues a request to reboot the
     * specified instances. The operation succeeds if the instances are valid and belong to you. Requests to reboot
     * terminated instances are ignored. If an instance does not cleanly shut down within a few minutes, Amazon EC2 performs
     * a hard reboot. For more information about troubleshooting, see Troubleshoot an unreachable instance in the Amazon EC2
     * User Guide.
     */
    public function rebootInstances(RebootInstancesRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            RebootInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Registers an AMI. When you're creating an instance-store backed AMI, registering the AMI is the final step in the
     * creation process. For more information about creating AMIs, see Create an AMI from a snapshot and Create an
     * instance-store backed AMI in the Amazon EC2 User Guide. If needed, you can deregister an AMI at any time. Any
     * modifications you make to an AMI backed by an instance store volume invalidates its registration. If you make changes
     * to an image, deregister the previous image and register the new image. Register a snapshot of a root device volume
     * You can use RegisterImage to create an Amazon EBS-backed Linux AMI from a snapshot of a root device volume. You
     * specify the snapshot using a block device mapping. You can't set the encryption state of the volume using the block
     * device mapping. If the snapshot is encrypted, or encryption by default is enabled, the root volume of an instance
     * launched from the AMI is encrypted. For more information, see Create an AMI from a snapshot and Use encryption with
     * EBS-backed AMIs in the Amazon EC2 User Guide. Amazon Web Services Marketplace product codes If any snapshots have
     * Amazon Web Services Marketplace product codes, they are copied to the new AMI. In most cases, AMIs for Windows,
     * RedHat, SUSE, and SQL Server require correct licensing information to be present on the AMI. For more information,
     * see Understand AMI billing information in the Amazon EC2 User Guide. When creating an AMI from a snapshot, the
     * RegisterImage operation derives the correct billing information from the snapshot's metadata, but this requires the
     * appropriate metadata to be present. To verify if the correct billing information was applied, check the
     * PlatformDetails field on the new AMI. If the field is empty or doesn't match the expected operating system code (for
     * example, Windows, RedHat, SUSE, or SQL), the AMI creation was unsuccessful, and you should discard the AMI and
     * instead create the AMI from an instance. For more information, see Create an AMI from an instance in the Amazon EC2
     * User Guide. If you purchase a Reserved Instance to apply to an On-Demand Instance that was launched from an AMI with
     * a billing product code, make sure that the Reserved Instance has the matching billing product code. If you purchase a
     * Reserved Instance without the matching billing product code, the Reserved Instance is not applied to the On-Demand
     * Instance. For information about how to obtain the platform details and billing information of an AMI, see Understand
     * AMI billing information in the Amazon EC2 User Guide.
     */
    public function registerImage(
        RegisterImageRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RegisterImageResult
    {
        /** @var RegisterImageResult */
        return $this->executeOperation(
            RegisterImageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Registers a set of tag keys to include in scheduled event notifications for your resources. To remove tags, use
     * DeregisterInstanceEventNotificationAttributes.
     */
    public function registerInstanceEventNotificationAttributes(
        RegisterInstanceEventNotificationAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RegisterInstanceEventNotificationAttributesResult
    {
        /** @var RegisterInstanceEventNotificationAttributesResult */
        return $this->executeOperation(
            RegisterInstanceEventNotificationAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Registers members (network interfaces) with the transit gateway multicast group. A member is a network interface
     * associated with a supported EC2 instance that receives multicast traffic. For more information, see Multicast on
     * transit gateways in the Amazon Web Services Transit Gateways Guide. After you add the members, use
     * SearchTransitGatewayMulticastGroups to verify that the members were added to the transit gateway multicast group.
     */
    public function registerTransitGatewayMulticastGroupMembers(
        RegisterTransitGatewayMulticastGroupMembersRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RegisterTransitGatewayMulticastGroupMembersResult
    {
        /** @var RegisterTransitGatewayMulticastGroupMembersResult */
        return $this->executeOperation(
            RegisterTransitGatewayMulticastGroupMembersOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Registers sources (network interfaces) with the specified transit gateway multicast group. A multicast source is a
     * network interface attached to a supported instance that sends multicast traffic. For more information about supported
     * instances, see Multicast on transit gateways in the Amazon Web Services Transit Gateways Guide. After you add the
     * source, use SearchTransitGatewayMulticastGroups to verify that the source was added to the multicast group.
     */
    public function registerTransitGatewayMulticastGroupSources(
        RegisterTransitGatewayMulticastGroupSourcesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RegisterTransitGatewayMulticastGroupSourcesResult
    {
        /** @var RegisterTransitGatewayMulticastGroupSourcesResult */
        return $this->executeOperation(
            RegisterTransitGatewayMulticastGroupSourcesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Rejects a request to assign billing of the available capacity of a shared Capacity Reservation to your account. For
     * more information, see Billing assignment for shared Amazon EC2 Capacity Reservations.
     */
    public function rejectCapacityReservationBillingOwnership(
        RejectCapacityReservationBillingOwnershipRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RejectCapacityReservationBillingOwnershipResult
    {
        /** @var RejectCapacityReservationBillingOwnershipResult */
        return $this->executeOperation(
            RejectCapacityReservationBillingOwnershipOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Rejects a Transit Gateway attachment request for a Client VPN endpoint. The Transit Gateway owner can reject the
     * attachment request to prevent the Client VPN endpoint from routing traffic through the Transit Gateway.
     */
    public function rejectTransitGatewayClientVpnAttachment(
        RejectTransitGatewayClientVpnAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RejectTransitGatewayClientVpnAttachmentResult
    {
        /** @var RejectTransitGatewayClientVpnAttachmentResult */
        return $this->executeOperation(
            RejectTransitGatewayClientVpnAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Rejects a request to associate cross-account subnets with a transit gateway multicast domain.
     */
    public function rejectTransitGatewayMulticastDomainAssociations(
        ?RejectTransitGatewayMulticastDomainAssociationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): RejectTransitGatewayMulticastDomainAssociationsResult
    {
        /** @var RejectTransitGatewayMulticastDomainAssociationsResult */
        return $this->executeOperation(
            RejectTransitGatewayMulticastDomainAssociationsOperation::instance(),
            $input ?? new RejectTransitGatewayMulticastDomainAssociationsRequest(),
            $overrides
        );
    }

    /**
     * Rejects a transit gateway peering attachment request.
     */
    public function rejectTransitGatewayPeeringAttachment(
        RejectTransitGatewayPeeringAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RejectTransitGatewayPeeringAttachmentResult
    {
        /** @var RejectTransitGatewayPeeringAttachmentResult */
        return $this->executeOperation(
            RejectTransitGatewayPeeringAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Rejects a request to attach a VPC to a transit gateway. The VPC attachment must be in the pendingAcceptance state.
     * Use DescribeTransitGatewayVpcAttachments to view your pending VPC attachment requests. Use
     * AcceptTransitGatewayVpcAttachment to accept a VPC attachment request.
     */
    public function rejectTransitGatewayVpcAttachment(
        RejectTransitGatewayVpcAttachmentRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RejectTransitGatewayVpcAttachmentResult
    {
        /** @var RejectTransitGatewayVpcAttachmentResult */
        return $this->executeOperation(
            RejectTransitGatewayVpcAttachmentOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Rejects VPC endpoint connection requests to your VPC endpoint service.
     */
    public function rejectVpcEndpointConnections(
        RejectVpcEndpointConnectionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RejectVpcEndpointConnectionsResult
    {
        /** @var RejectVpcEndpointConnectionsResult */
        return $this->executeOperation(
            RejectVpcEndpointConnectionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Rejects a VPC peering connection request. The VPC peering connection must be in the pending-acceptance state. Use the
     * DescribeVpcPeeringConnections request to view your outstanding VPC peering connection requests. To delete an active
     * VPC peering connection, or to delete a VPC peering connection request that you initiated, use
     * DeleteVpcPeeringConnection.
     */
    public function rejectVpcPeeringConnection(
        RejectVpcPeeringConnectionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RejectVpcPeeringConnectionResult
    {
        /** @var RejectVpcPeeringConnectionResult */
        return $this->executeOperation(
            RejectVpcPeeringConnectionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Releases the specified Elastic IP address. [Default VPC] Releasing an Elastic IP address automatically disassociates
     * it from any instance that it's associated with. Alternatively, you can disassociate an Elastic IP address without
     * releasing it. [Nondefault VPC] You must disassociate the Elastic IP address before you can release it. Otherwise,
     * Amazon EC2 returns an error (InvalidIPAddress.InUse). After releasing an Elastic IP address, it is released to the IP
     * address pool. Be sure to update your DNS records and any servers or devices that communicate with the address. If you
     * attempt to release an Elastic IP address that you already released, you'll get an AuthFailure error if the address is
     * already allocated to another Amazon Web Services account. After you release an Elastic IP address, you might be able
     * to recover it. For more information, see Release an Elastic IP address.
     */
    public function releaseAddress(?ReleaseAddressRequest $input = null, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ReleaseAddressOperation::instance(),
            $input ?? new ReleaseAddressRequest(),
            $overrides
        );
    }

    /**
     * When you no longer want to use an On-Demand Dedicated Host it can be released. On-Demand billing is stopped and the
     * host goes into released state. The host ID of Dedicated Hosts that have been released can no longer be specified in
     * another request, for example, to modify the host. You must stop or terminate all instances on a host before it can be
     * released. When Dedicated Hosts are released, it may take some time for them to stop counting toward your limit and
     * you may receive capacity errors when trying to allocate new Dedicated Hosts. Wait a few minutes and then try again.
     * Released hosts still appear in a DescribeHosts response.
     */
    public function releaseHosts(
        ReleaseHostsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ReleaseHostsResult
    {
        /** @var ReleaseHostsResult */
        return $this->executeOperation(
            ReleaseHostsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Release an allocation within an IPAM pool. The Region you use should be the IPAM pool locale. The locale is the
     * Amazon Web Services Region where this IPAM pool is available for allocations. You can only use this action to release
     * manual allocations. To remove an allocation for a resource without deleting the resource, set its monitored state to
     * false using ModifyIpamResourceCidr. For more information, see Release an allocation in the Amazon VPC IPAM User
     * Guide. All EC2 API actions follow an eventual consistency model.
     */
    public function releaseIpamPoolAllocation(
        ReleaseIpamPoolAllocationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ReleaseIpamPoolAllocationResult
    {
        /** @var ReleaseIpamPoolAllocationResult */
        return $this->executeOperation(
            ReleaseIpamPoolAllocationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Replaces an IAM instance profile for the specified running instance. You can use this action to change the IAM
     * instance profile that's associated with an instance without having to disassociate the existing IAM instance profile
     * first. Use DescribeIamInstanceProfileAssociations to get the association ID.
     */
    public function replaceIamInstanceProfileAssociation(
        ReplaceIamInstanceProfileAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ReplaceIamInstanceProfileAssociationResult
    {
        /** @var ReplaceIamInstanceProfileAssociationResult */
        return $this->executeOperation(
            ReplaceIamInstanceProfileAssociationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets or replaces the criteria for Allowed AMIs. The ImageCriteria can include up to: 10 ImageCriterion The Allowed
     * AMIs feature does not restrict the AMIs owned by your account. Regardless of the criteria you set, the AMIs created
     * by your account will always be discoverable and usable by users in your account. For more information, see Control
     * the discovery and use of AMIs in Amazon EC2 with Allowed AMIs in Amazon EC2 User Guide.
     */
    public function replaceImageCriteriaInAllowedImagesSettings(
        ?ReplaceImageCriteriaInAllowedImagesSettingsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ReplaceImageCriteriaInAllowedImagesSettingsResult
    {
        /** @var ReplaceImageCriteriaInAllowedImagesSettingsResult */
        return $this->executeOperation(
            ReplaceImageCriteriaInAllowedImagesSettingsOperation::instance(),
            $input ?? new ReplaceImageCriteriaInAllowedImagesSettingsRequest(),
            $overrides
        );
    }

    /**
     * Replaces or removes the instance type specification for an AMI. The instance type specification defines which
     * instance types are compatible with the AMI. When you launch an instance using RunInstances, Amazon EC2 validates the
     * requested instance type against the AMI's instance type specification. If the instance type is not compatible, the
     * request fails with an InvalidParameterCombination error. You can specify supported instance types, unsupported
     * instance types, or both. The evaluation logic is as follows: No specification set – all instance types are allowed.
     * Only UnsupportedInstanceTypes set – All instance types are allowed except those that match the unsupported list.
     * SupportedInstanceTypes set – The instance type must match the supported list and must not match the unsupported
     * list. Instance type entries support wildcard patterns using * (for example, t3.* matches all t3 sizes). To remove an
     * existing instance type specification, omit the InstanceTypeSpecification parameter or set it to null. To set the
     * instance type specification, you must be the AMI owner. You cannot set an instance type specification on an AMI that
     * is listed in Amazon Web Services Marketplace, and you cannot list an AMI in Amazon Web Services Marketplace if it has
     * an instance type specification set.
     */
    public function replaceImageInstanceTypeSpecification(
        ReplaceImageInstanceTypeSpecificationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ReplaceImageInstanceTypeSpecificationResult
    {
        /** @var ReplaceImageInstanceTypeSpecificationResult */
        return $this->executeOperation(
            ReplaceImageInstanceTypeSpecificationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Changes which network ACL a subnet is associated with. By default when you create a subnet, it's automatically
     * associated with the default network ACL. For more information, see Network ACLs in the Amazon VPC User Guide. This is
     * an idempotent operation.
     */
    public function replaceNetworkAclAssociation(
        ReplaceNetworkAclAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ReplaceNetworkAclAssociationResult
    {
        /** @var ReplaceNetworkAclAssociationResult */
        return $this->executeOperation(
            ReplaceNetworkAclAssociationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Replaces an entry (rule) in a network ACL. For more information, see Network ACLs in the Amazon VPC User Guide.
     */
    public function replaceNetworkAclEntry(
        ReplaceNetworkAclEntryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ReplaceNetworkAclEntryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Replaces an existing route within a route table in a VPC. You must specify either a destination CIDR block or a
     * prefix list ID. You must also specify exactly one of the resources from the parameter list, or reset the local route
     * to its default target. For more information, see Route tables in the Amazon VPC User Guide.
     */
    public function replaceRoute(ReplaceRouteRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ReplaceRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Changes the route table associated with a given subnet, internet gateway, or virtual private gateway in a VPC. After
     * the operation completes, the subnet or gateway uses the routes in the new route table. For more information about
     * route tables, see Route tables in the Amazon VPC User Guide. You can also use this operation to change which table is
     * the main route table in the VPC. Specify the main route table's association ID and the route table ID of the new main
     * route table.
     */
    public function replaceRouteTableAssociation(
        ReplaceRouteTableAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ReplaceRouteTableAssociationResult
    {
        /** @var ReplaceRouteTableAssociationResult */
        return $this->executeOperation(
            ReplaceRouteTableAssociationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Replaces the specified route in the specified transit gateway route table.
     */
    public function replaceTransitGatewayRoute(
        ReplaceTransitGatewayRouteRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ReplaceTransitGatewayRouteResult
    {
        /** @var ReplaceTransitGatewayRouteResult */
        return $this->executeOperation(
            ReplaceTransitGatewayRouteOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Trigger replacement of specified VPN tunnel.
     */
    public function replaceVpnTunnel(
        ReplaceVpnTunnelRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ReplaceVpnTunnelResult
    {
        /** @var ReplaceVpnTunnelResult */
        return $this->executeOperation(
            ReplaceVpnTunnelOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Submits feedback about the status of an instance. The instance must be in the running state. If your experience with
     * the instance differs from the instance status returned by DescribeInstanceStatus, use ReportInstanceStatus to report
     * your experience with the instance. Amazon EC2 collects this information to improve the accuracy of status checks. Use
     * of this action does not change the value returned by DescribeInstanceStatus.
     */
    public function reportInstanceStatus(
        ReportInstanceStatusRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ReportInstanceStatusOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a Spot Fleet request. The Spot Fleet request specifies the total target capacity and the On-Demand target
     * capacity. Amazon EC2 calculates the difference between the total capacity and On-Demand capacity, and launches the
     * difference as Spot capacity. You can submit a single request that includes multiple launch specifications that vary
     * by instance type, AMI, Availability Zone, or subnet. By default, the Spot Fleet requests Spot Instances in the Spot
     * Instance pool where the price per unit is the lowest. Each launch specification can include its own instance
     * weighting that reflects the value of the instance type to your application workload. Alternatively, you can specify
     * that the Spot Fleet distribute the target capacity across the Spot pools included in its launch specifications. By
     * ensuring that the Spot Instances in your Spot Fleet are in different Spot pools, you can improve the availability of
     * your fleet. You can specify tags for the Spot Fleet request and instances launched by the fleet. You cannot tag other
     * resource types in a Spot Fleet request because only the spot-fleet-request and instance resource types are supported.
     * For more information, see Spot Fleet requests in the Amazon EC2 User Guide. We strongly discourage using the
     * RequestSpotFleet API because it is a legacy API with no planned investment. For options for requesting Spot
     * Instances, see Which is the best Spot request method to use? in the Amazon EC2 User Guide.
     */
    public function requestSpotFleet(
        RequestSpotFleetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RequestSpotFleetResponse
    {
        /** @var RequestSpotFleetResponse */
        return $this->executeOperation(
            RequestSpotFleetOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a Spot Instance request. For more information, see Work with Spot Instance in the Amazon EC2 User Guide. We
     * strongly discourage using the RequestSpotInstances API because it is a legacy API with no planned investment. For
     * options for requesting Spot Instances, see Which is the best Spot request method to use? in the Amazon EC2 User
     * Guide.
     */
    public function requestSpotInstances(
        ?RequestSpotInstancesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): RequestSpotInstancesResult
    {
        /** @var RequestSpotInstancesResult */
        return $this->executeOperation(
            RequestSpotInstancesOperation::instance(),
            $input ?? new RequestSpotInstancesRequest(),
            $overrides
        );
    }

    /**
     * Resets the attribute of the specified IP address. For requirements, see Using reverse DNS for email applications.
     */
    public function resetAddressAttribute(
        ResetAddressAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ResetAddressAttributeResult
    {
        /** @var ResetAddressAttributeResult */
        return $this->executeOperation(
            ResetAddressAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Resets the default KMS key for EBS encryption for your account in this Region to the Amazon Web Services managed KMS
     * key for EBS. After resetting the default KMS key to the Amazon Web Services managed KMS key, you can continue to
     * encrypt by a customer managed KMS key by specifying it when you create the volume. For more information, see Amazon
     * EBS encryption in the Amazon EBS User Guide.
     */
    public function resetEbsDefaultKmsKeyId(
        ?ResetEbsDefaultKmsKeyIdRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ResetEbsDefaultKmsKeyIdResult
    {
        /** @var ResetEbsDefaultKmsKeyIdResult */
        return $this->executeOperation(
            ResetEbsDefaultKmsKeyIdOperation::instance(),
            $input ?? new ResetEbsDefaultKmsKeyIdRequest(),
            $overrides
        );
    }

    /**
     * Resets the specified attribute of the specified Amazon FPGA Image (AFI) to its default value. You can only reset the
     * load permission attribute.
     */
    public function resetFpgaImageAttribute(
        ResetFpgaImageAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ResetFpgaImageAttributeResult
    {
        /** @var ResetFpgaImageAttributeResult */
        return $this->executeOperation(
            ResetFpgaImageAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Resets an attribute of an AMI to its default value.
     */
    public function resetImageAttribute(
        ResetImageAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ResetImageAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Resets an attribute of an instance to its default value. To reset the kernel or ramdisk, the instance must be in a
     * stopped state. To reset the sourceDestCheck, the instance can be either running or stopped. The sourceDestCheck
     * attribute controls whether source/destination checking is enabled. The default value is true, which means checking is
     * enabled. This value must be false for a NAT instance to perform NAT. For more information, see NAT instances in the
     * Amazon VPC User Guide.
     */
    public function resetInstanceAttribute(
        ResetInstanceAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ResetInstanceAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Resets a network interface attribute. You can specify only one attribute at a time.
     */
    public function resetNetworkInterfaceAttribute(
        ResetNetworkInterfaceAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ResetNetworkInterfaceAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Resets permission settings for the specified snapshot. For more information about modifying snapshot permissions, see
     * Share a snapshot in the Amazon EBS User Guide.
     */
    public function resetSnapshotAttribute(
        ResetSnapshotAttributeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ResetSnapshotAttributeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * This action is deprecated. Restores an Elastic IP address that was previously moved to the EC2-VPC platform back to
     * the EC2-Classic platform. You cannot move an Elastic IP address that was originally allocated for use in EC2-VPC. The
     * Elastic IP address must not be associated with an instance or network interface.
     */
    public function restoreAddressToClassic(
        RestoreAddressToClassicRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RestoreAddressToClassicResult
    {
        /** @var RestoreAddressToClassicResult */
        return $this->executeOperation(
            RestoreAddressToClassicOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Restores an AMI from the Recycle Bin. For more information, see Recover deleted Amazon EBS snapshots and EBS-back
     * AMIs with Recycle Bin in the Amazon EC2 User Guide.
     */
    public function restoreImageFromRecycleBin(
        RestoreImageFromRecycleBinRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RestoreImageFromRecycleBinResult
    {
        /** @var RestoreImageFromRecycleBinResult */
        return $this->executeOperation(
            RestoreImageFromRecycleBinOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Restores the entries from a previous version of a managed prefix list to a new version of the prefix list.
     */
    public function restoreManagedPrefixListVersion(
        RestoreManagedPrefixListVersionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RestoreManagedPrefixListVersionResult
    {
        /** @var RestoreManagedPrefixListVersionResult */
        return $this->executeOperation(
            RestoreManagedPrefixListVersionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Restores a snapshot from the Recycle Bin. For more information, see Restore snapshots from the Recycle Bin in the
     * Amazon EBS User Guide.
     */
    public function restoreSnapshotFromRecycleBin(
        RestoreSnapshotFromRecycleBinRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RestoreSnapshotFromRecycleBinResult
    {
        /** @var RestoreSnapshotFromRecycleBinResult */
        return $this->executeOperation(
            RestoreSnapshotFromRecycleBinOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Restores an archived Amazon EBS snapshot for use temporarily or permanently, or modifies the restore period or
     * restore type for a snapshot that was previously temporarily restored. For more information see Restore an archived
     * snapshot and modify the restore period or restore type for a temporarily restored snapshot in the Amazon EBS User
     * Guide.
     */
    public function restoreSnapshotTier(
        RestoreSnapshotTierRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RestoreSnapshotTierResult
    {
        /** @var RestoreSnapshotTierResult */
        return $this->executeOperation(
            RestoreSnapshotTierOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Restores a volume from the Recycle Bin. For more information, see Restore volumes from the Recycle Bin in the Amazon
     * EBS User Guide.
     */
    public function restoreVolumeFromRecycleBin(
        RestoreVolumeFromRecycleBinRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RestoreVolumeFromRecycleBinResult
    {
        /** @var RestoreVolumeFromRecycleBinResult */
        return $this->executeOperation(
            RestoreVolumeFromRecycleBinOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes an ingress authorization rule from a Client VPN endpoint.
     */
    public function revokeClientVpnIngress(
        RevokeClientVpnIngressRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RevokeClientVpnIngressResult
    {
        /** @var RevokeClientVpnIngressResult */
        return $this->executeOperation(
            RevokeClientVpnIngressOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified outbound (egress) rules from the specified security group. You can specify rules using either
     * rule IDs or security group rule properties. If you use rule properties, the values that you specify (for example,
     * ports) must match the existing rule's values exactly. Each rule has a protocol, from and to ports, and destination
     * (CIDR range, security group, or prefix list). For the TCP and UDP protocols, you must also specify the destination
     * port or range of ports. For the ICMP protocol, you must also specify the ICMP type and code. If the security group
     * rule has a description, you do not need to specify the description to revoke the rule. For a default VPC, if the
     * values you specify do not match the existing rule's values, no error is returned, and the output describes the
     * security group rules that were not revoked. Amazon Web Services recommends that you describe the security group to
     * verify that the rules were removed. Rule changes are propagated to instances within the security group as quickly as
     * possible. However, a small delay might occur.
     */
    public function revokeSecurityGroupEgress(
        RevokeSecurityGroupEgressRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RevokeSecurityGroupEgressResult
    {
        /** @var RevokeSecurityGroupEgressResult */
        return $this->executeOperation(
            RevokeSecurityGroupEgressOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified inbound (ingress) rules from a security group. You can specify rules using either rule IDs or
     * security group rule properties. If you use rule properties, the values that you specify (for example, ports) must
     * match the existing rule's values exactly. Each rule has a protocol, from and to ports, and source (CIDR range,
     * security group, or prefix list). For the TCP and UDP protocols, you must also specify the destination port or range
     * of ports. For the ICMP protocol, you must also specify the ICMP type and code. If the security group rule has a
     * description, you do not need to specify the description to revoke the rule. For a default VPC, if the values you
     * specify do not match the existing rule's values, no error is returned, and the output describes the security group
     * rules that were not revoked. For a non-default VPC, if the values you specify do not match the existing rule's
     * values, an InvalidPermission.NotFound client error is returned, and no rules are revoked. Amazon Web Services
     * recommends that you describe the security group to verify that the rules were removed. Rule changes are propagated to
     * instances within the security group as quickly as possible. However, a small delay might occur.
     */
    public function revokeSecurityGroupIngress(
        ?RevokeSecurityGroupIngressRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): RevokeSecurityGroupIngressResult
    {
        /** @var RevokeSecurityGroupIngressResult */
        return $this->executeOperation(
            RevokeSecurityGroupIngressOperation::instance(),
            $input ?? new RevokeSecurityGroupIngressRequest(),
            $overrides
        );
    }

    /**
     * Launches the specified number of instances using an AMI for which you have permissions. You can specify a number of
     * options, or leave the default options. The following rules apply: If you don't specify a subnet ID, we choose a
     * default subnet from your default VPC for you. If you don't have a default VPC, you must specify a subnet ID in the
     * request. All instances have a network interface with a primary private IPv4 address. If you don't specify this
     * address, we choose one from the IPv4 range of your subnet. Not all instance types support IPv6 addresses. For more
     * information, see Instance types. If you don't specify a security group ID, we use the default security group for the
     * VPC. For more information, see Security groups. If any of the AMIs have a product code attached for which the user
     * has not subscribed, the request fails. You can create a launch template, which is a resource that contains the
     * parameters to launch an instance. When you launch an instance using RunInstances, you can specify the launch template
     * instead of specifying the launch parameters. To ensure faster instance launches, break up large requests into smaller
     * batches. For example, create five separate launch requests for 100 instances each instead of one launch request for
     * 500 instances. RunInstances is subject to both request rate limiting and resource rate limiting. For more
     * information, see Request throttling. An instance is ready for you to use when it's in the running state. You can
     * check the state of your instance using DescribeInstances. You can tag instances and EBS volumes during launch, after
     * launch, or both. For more information, see CreateTags and Tagging your Amazon EC2 resources. Linux instances have
     * access to the public key of the key pair at boot. You can use this key to provide secure access to the instance.
     * Amazon EC2 public images use this feature to provide secure access without passwords. For more information, see Key
     * pairs. For troubleshooting, see What to do if an instance immediately terminates, and Troubleshooting connecting to
     * your instance.
     */
    public function runInstances(RunInstancesRequest $input, ?RequestOverrideConfig $overrides = null): Reservation
    {
        /** @var Reservation */
        return $this->executeOperation(
            RunInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Launches the specified Scheduled Instances. Before you can launch a Scheduled Instance, you must purchase it and
     * obtain an identifier using PurchaseScheduledInstances. You must launch a Scheduled Instance during its scheduled time
     * period. You can't stop or reboot a Scheduled Instance, but you can terminate it as needed. If you terminate a
     * Scheduled Instance before the current scheduled time period ends, you can launch it again after a few minutes.
     */
    public function runScheduledInstances(
        RunScheduledInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RunScheduledInstancesResult
    {
        /** @var RunScheduledInstancesResult */
        return $this->executeOperation(
            RunScheduledInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Searches for routes in the specified local gateway route table.
     */
    public function searchLocalGatewayRoutes(
        SearchLocalGatewayRoutesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): SearchLocalGatewayRoutesResult
    {
        /** @var SearchLocalGatewayRoutesResult */
        return $this->executeOperation(
            SearchLocalGatewayRoutesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::searchLocalGatewayRoutes()}.
     *
     * @return Paginator<SearchLocalGatewayRoutesResult>
     */
    public function searchLocalGatewayRoutesPaginated(SearchLocalGatewayRoutesRequest $input): Paginator
    {
        return $this->createPaginator(
            SearchLocalGatewayRoutesOperation::instance(),
            $input,
            SearchLocalGatewayRoutesResult::class
        );
    }

    /**
     * Searches one or more transit gateway multicast groups and returns the group membership information.
     */
    public function searchTransitGatewayMulticastGroups(
        SearchTransitGatewayMulticastGroupsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): SearchTransitGatewayMulticastGroupsResult
    {
        /** @var SearchTransitGatewayMulticastGroupsResult */
        return $this->executeOperation(
            SearchTransitGatewayMulticastGroupsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::searchTransitGatewayMulticastGroups()}.
     *
     * @return Paginator<SearchTransitGatewayMulticastGroupsResult>
     */
    public function searchTransitGatewayMulticastGroupsPaginated(
        SearchTransitGatewayMulticastGroupsRequest $input
    ): Paginator
    {
        return $this->createPaginator(
            SearchTransitGatewayMulticastGroupsOperation::instance(),
            $input,
            SearchTransitGatewayMulticastGroupsResult::class
        );
    }

    /**
     * Searches for routes in the specified transit gateway route table.
     */
    public function searchTransitGatewayRoutes(
        SearchTransitGatewayRoutesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): SearchTransitGatewayRoutesResult
    {
        /** @var SearchTransitGatewayRoutesResult */
        return $this->executeOperation(
            SearchTransitGatewayRoutesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::searchTransitGatewayRoutes()}.
     *
     * @return Paginator<SearchTransitGatewayRoutesResult>
     */
    public function searchTransitGatewayRoutesPaginated(SearchTransitGatewayRoutesRequest $input): Paginator
    {
        return $this->createPaginator(
            SearchTransitGatewayRoutesOperation::instance(),
            $input,
            SearchTransitGatewayRoutesResult::class
        );
    }

    /**
     * Sends a diagnostic interrupt to the specified Amazon EC2 instance to trigger a kernel panic (on Linux instances), or
     * a blue screen/stop error (on Windows instances). For instances based on Intel and AMD processors, the interrupt is
     * received as a non-maskable interrupt (NMI). In general, the operating system crashes and reboots when a kernel panic
     * or stop error is triggered. The operating system can also be configured to perform diagnostic tasks, such as
     * generating a memory dump file, loading a secondary kernel, or obtaining a call trace. Before sending a diagnostic
     * interrupt to your instance, ensure that its operating system is configured to perform the required diagnostic tasks.
     * For more information about configuring your operating system to generate a crash dump when a kernel panic or stop
     * error occurs, see Send a diagnostic interrupt (for advanced users) in the Amazon EC2 User Guide.
     */
    public function sendDiagnosticInterrupt(
        SendDiagnosticInterruptRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            SendDiagnosticInterruptOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Generates an account status report. The report is generated asynchronously, and can take several hours to complete.
     * The report provides the current status of all attributes supported by declarative policies for the accounts within
     * the specified scope. The scope is determined by the specified TargetId, which can represent an individual account, or
     * all the accounts that fall under the specified organizational unit (OU) or root (the entire Amazon Web Services
     * Organization). The report is saved to your specified S3 bucket, using the following path structure (with the
     * capitalized placeholders representing your specific values):
     * s3://AMZN-S3-DEMO-BUCKET/YOUR-OPTIONAL-S3-PREFIX/ec2_TARGETID_REPORTID_YYYYMMDDTHHMMZ.csv Prerequisites for
     * generating a report The StartDeclarativePoliciesReport API can only be called by the management account or delegated
     * administrators for the organization. An S3 bucket must be available before generating the report (you can create a
     * new one or use an existing one), it must be in the same Region where the report generation request is made, and it
     * must have an appropriate bucket policy. For a sample S3 policy, see Sample Amazon S3 policy under Examples. Trusted
     * access must be enabled for the service for which the declarative policy will enforce a baseline configuration. If you
     * use the Amazon Web Services Organizations console, this is done automatically when you enable declarative policies.
     * The API uses the following service principal to identify the EC2 service: ec2.amazonaws.com. For more information on
     * how to enable trusted access with the Amazon Web Services CLI and Amazon Web Services SDKs, see Using Organizations
     * with other Amazon Web Services services in the Amazon Web Services Organizations User Guide. Only one report per
     * organization can be generated at a time. Attempting to generate a report while another is in progress will result in
     * an error. For more information, including the required IAM permissions to run this API, see Generating the account
     * status report for declarative policies in the Amazon Web Services Organizations User Guide.
     */
    public function startDeclarativePoliciesReport(
        StartDeclarativePoliciesReportRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): StartDeclarativePoliciesReportResult
    {
        /** @var StartDeclarativePoliciesReportResult */
        return $this->executeOperation(
            StartDeclarativePoliciesReportOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Starts an Amazon EBS-backed instance that you've previously stopped. Instances that use Amazon EBS volumes as their
     * root devices can be quickly stopped and started. When an instance is stopped, the compute resources are released and
     * you are not billed for instance usage. However, your root partition Amazon EBS volume remains and continues to
     * persist your data, and you are charged for Amazon EBS volume usage. You can restart your instance at any time. Every
     * time you start your instance, Amazon EC2 charges a one-minute minimum for instance usage, and thereafter charges per
     * second for instance usage. Before stopping an instance, make sure it is in a state from which it can be restarted.
     * Stopping an instance does not preserve data stored in RAM. Performing this operation on an instance that uses an
     * instance store as its root device returns an error. If you attempt to start a T3 instance with host tenancy and the
     * unlimited CPU credit option, the request fails. The unlimited CPU credit option is not supported on Dedicated Hosts.
     * Before you start the instance, either change its CPU credit option to standard, or change its tenancy to default or
     * dedicated. For more information, see Stop and start Amazon EC2 instances in the Amazon EC2 User Guide.
     */
    public function startInstances(
        StartInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): StartInstancesResult
    {
        /** @var StartInstancesResult */
        return $this->executeOperation(
            StartInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Starts analyzing the specified Network Access Scope.
     */
    public function startNetworkInsightsAccessScopeAnalysis(
        StartNetworkInsightsAccessScopeAnalysisRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): StartNetworkInsightsAccessScopeAnalysisResult
    {
        /** @var StartNetworkInsightsAccessScopeAnalysisResult */
        return $this->executeOperation(
            StartNetworkInsightsAccessScopeAnalysisOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Starts analyzing the specified path. If the path is reachable, the operation returns the shortest feasible path.
     */
    public function startNetworkInsightsAnalysis(
        StartNetworkInsightsAnalysisRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): StartNetworkInsightsAnalysisResult
    {
        /** @var StartNetworkInsightsAnalysisResult */
        return $this->executeOperation(
            StartNetworkInsightsAnalysisOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Initiates the verification process to prove that the service provider owns the private DNS name domain for the
     * endpoint service. The service provider must successfully perform the verification before the consumer can use the
     * name to access the service. Before the service provider runs this command, they must add a record to the DNS server.
     */
    public function startVpcEndpointServicePrivateDnsVerification(
        StartVpcEndpointServicePrivateDnsVerificationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): StartVpcEndpointServicePrivateDnsVerificationResult
    {
        /** @var StartVpcEndpointServicePrivateDnsVerificationResult */
        return $this->executeOperation(
            StartVpcEndpointServicePrivateDnsVerificationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Stops an Amazon EBS-backed instance. You can restart your instance at any time using the StartInstances API. For more
     * information, see Stop and start Amazon EC2 instances in the Amazon EC2 User Guide. When you stop or hibernate an
     * instance, we shut it down. By default, this includes a graceful operating system (OS) shutdown. To bypass the
     * graceful shutdown, use the skipOsShutdown parameter; however, this might risk data integrity. You can use the
     * StopInstances operation together with the Hibernate parameter to hibernate an instance if the instance is enabled for
     * hibernation and meets the hibernation prerequisites. Stopping an instance doesn't preserve data stored in RAM, while
     * hibernation does. If hibernation fails, a normal shutdown occurs. For more information, see Hibernate your Amazon EC2
     * instance in the Amazon EC2 User Guide. If your instance appears stuck in the stopping state, there might be an issue
     * with the underlying host computer. You can use the StopInstances operation together with the Force parameter to force
     * stop your instance. For more information, see Troubleshoot Amazon EC2 instance stop issues in the Amazon EC2 User
     * Guide. Stopping and hibernating an instance differs from rebooting or terminating it. For example, a stopped or
     * hibernated instance retains its root volume and any data volumes, unlike terminated instances where these volumes are
     * automatically deleted. For more information about the differences between stopping, hibernating, rebooting, and
     * terminating instances, see Amazon EC2 instance state changes in the Amazon EC2 User Guide. We don't charge for
     * instance usage or data transfer fees when an instance is stopped. However, the root volume and any data volumes
     * remain and continue to persist your data, and you're charged for volume usage. Every time you start your instance,
     * Amazon EC2 charges a one-minute minimum for instance usage, followed by per-second billing. You can't stop or
     * hibernate instance store-backed instances.
     */
    public function stopInstances(
        StopInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): StopInstancesResult
    {
        /** @var StopInstancesResult */
        return $this->executeOperation(
            StopInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Terminates active Client VPN endpoint connections. This action can be used to terminate a specific client connection,
     * or up to five connections established by a specific user.
     */
    public function terminateClientVpnConnections(
        TerminateClientVpnConnectionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): TerminateClientVpnConnectionsResult
    {
        /** @var TerminateClientVpnConnectionsResult */
        return $this->executeOperation(
            TerminateClientVpnConnectionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Terminates (deletes) the specified instances. This operation is idempotent; if you terminate an instance more than
     * once, each call succeeds. Terminating an instance is permanent and irreversible. After you terminate an instance, you
     * can no longer connect to it, and it can't be recovered. All attached Amazon EBS volumes that are configured to be
     * deleted on termination are also permanently deleted and can't be recovered. All data stored on instance store volumes
     * is permanently lost. For more information, see How instance termination works. Before you terminate an instance,
     * ensure that you have backed up all data that you need to retain after the termination to persistent storage. If you
     * specify multiple instances and the request fails (for example, because of a single incorrect instance ID), none of
     * the instances are terminated. If you terminate multiple instances across multiple Availability Zones, and one or more
     * of the specified instances are enabled for termination protection, the request fails with the following results: The
     * specified instances that are in the same Availability Zone as the protected instance are not terminated. The
     * specified instances that are in different Availability Zones, where no other specified instances are protected, are
     * successfully terminated. For example, say you have the following instances: Instance A: us-east-1a; Not protected
     * Instance B: us-east-1a; Not protected Instance C: us-east-1b; Protected Instance D: us-east-1b; not protected If you
     * attempt to terminate all of these instances in the same request, the request reports failure with the following
     * results: Instance A and Instance B are successfully terminated because none of the specified instances in us-east-1a
     * are enabled for termination protection. Instance C and Instance D fail to terminate because at least one of the
     * specified instances in us-east-1b (Instance C) is enabled for termination protection. Terminated instances remain
     * visible after termination (for approximately one hour). By default, Amazon EC2 deletes all EBS volumes that were
     * attached when the instance launched. Volumes attached after instance launch continue running. By default, the
     * TerminateInstances operation includes a graceful operating system (OS) shutdown. To bypass the graceful shutdown, use
     * the skipOsShutdown parameter; however, this might risk data integrity. You can stop, start, and terminate EBS-backed
     * instances. You can only terminate instance store-backed instances. What happens to an instance differs if you stop or
     * terminate it. For example, when you stop an instance, the root device and any other devices attached to the instance
     * persist. When you terminate an instance, any attached EBS volumes with the DeleteOnTermination block device mapping
     * parameter set to true are automatically deleted. For more information about the differences between stopping and
     * terminating instances, see Amazon EC2 instance state changes in the Amazon EC2 User Guide. When you terminate an
     * instance, we attempt to terminate it forcibly after a short while. If your instance appears stuck in the
     * shutting-down state after a period of time, there might be an issue with the underlying host computer. For more
     * information about terminating and troubleshooting terminating your instances, see Terminate Amazon EC2 instances and
     * Troubleshooting terminating your instance in the Amazon EC2 User Guide.
     */
    public function terminateInstances(
        TerminateInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): TerminateInstancesResult
    {
        /** @var TerminateInstancesResult */
        return $this->executeOperation(
            TerminateInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Unassigns the specified IPv6 addresses or Prefix Delegation prefixes from a network interface.
     */
    public function unassignIpv6Addresses(
        UnassignIpv6AddressesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UnassignIpv6AddressesResult
    {
        /** @var UnassignIpv6AddressesResult */
        return $this->executeOperation(
            UnassignIpv6AddressesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Unassigns the specified secondary private IP addresses or IPv4 Prefix Delegation prefixes from a network interface.
     */
    public function unassignPrivateIpAddresses(
        UnassignPrivateIpAddressesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UnassignPrivateIpAddressesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Unassigns secondary private IPv4 addresses from a private NAT gateway. You cannot unassign your primary private IP.
     * For more information, see Edit secondary IP address associations in the Amazon VPC User Guide. While unassigning is
     * in progress, you cannot assign/unassign additional IP addresses while the connections are being drained. You are,
     * however, allowed to delete the NAT gateway. A private IP address will only be released at the end of
     * MaxDrainDurationSeconds. The private IP addresses stay associated and support the existing connections, but do not
     * support any new connections (new connections are distributed across the remaining assigned private IP address). After
     * the existing connections drain out, the private IP addresses are released.
     */
    public function unassignPrivateNatGatewayAddress(
        UnassignPrivateNatGatewayAddressRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UnassignPrivateNatGatewayAddressResult
    {
        /** @var UnassignPrivateNatGatewayAddressResult */
        return $this->executeOperation(
            UnassignPrivateNatGatewayAddressOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Unlocks a snapshot that is locked in governance mode or that is locked in compliance mode but still in the
     * cooling-off period. You can't unlock a snapshot that is locked in compliance mode after the cooling-off period has
     * expired.
     */
    public function unlockSnapshot(
        UnlockSnapshotRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UnlockSnapshotResult
    {
        /** @var UnlockSnapshotResult */
        return $this->executeOperation(
            UnlockSnapshotOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disables detailed monitoring for a running instance. For more information, see Monitoring your instances and volumes
     * in the Amazon EC2 User Guide.
     */
    public function unmonitorInstances(
        UnmonitorInstancesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UnmonitorInstancesResult
    {
        /** @var UnmonitorInstancesResult */
        return $this->executeOperation(
            UnmonitorInstancesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Activates or deactivates tag keys for monitoring by EC2 Capacity Manager. Activated tag keys are included as
     * dimensions in capacity metric data, enabling you to group and filter metrics by tag values.
     */
    public function updateCapacityManagerMonitoredTagKeys(
        ?UpdateCapacityManagerMonitoredTagKeysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): UpdateCapacityManagerMonitoredTagKeysResult
    {
        /** @var UpdateCapacityManagerMonitoredTagKeysResult */
        return $this->executeOperation(
            UpdateCapacityManagerMonitoredTagKeysOperation::instance(),
            $input ?? new UpdateCapacityManagerMonitoredTagKeysRequest(),
            $overrides
        );
    }

    /**
     * Updates the Organizations access setting for EC2 Capacity Manager. This controls whether Capacity Manager can
     * aggregate data from all accounts in your Amazon Web Services Organization or only from the current account.
     */
    public function updateCapacityManagerOrganizationsAccess(
        UpdateCapacityManagerOrganizationsAccessRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateCapacityManagerOrganizationsAccessResult
    {
        /** @var UpdateCapacityManagerOrganizationsAccessResult */
        return $this->executeOperation(
            UpdateCapacityManagerOrganizationsAccessOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the number of instances allocated to an interruptible reservation, allowing you to add more capacity or
     * reclaim capacity to your source Capacity Reservation.
     */
    public function updateInterruptibleCapacityReservationAllocation(
        UpdateInterruptibleCapacityReservationAllocationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateInterruptibleCapacityReservationAllocationResult
    {
        /** @var UpdateInterruptibleCapacityReservationAllocationResult */
        return $this->executeOperation(
            UpdateInterruptibleCapacityReservationAllocationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the description of an egress (outbound) security group rule. You can replace an existing description, or add
     * a description to a rule that did not have one previously. You can remove a description for a security group rule by
     * omitting the description parameter in the request.
     */
    public function updateSecurityGroupRuleDescriptionsEgress(
        ?UpdateSecurityGroupRuleDescriptionsEgressRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): UpdateSecurityGroupRuleDescriptionsEgressResult
    {
        /** @var UpdateSecurityGroupRuleDescriptionsEgressResult */
        return $this->executeOperation(
            UpdateSecurityGroupRuleDescriptionsEgressOperation::instance(),
            $input ?? new UpdateSecurityGroupRuleDescriptionsEgressRequest(),
            $overrides
        );
    }

    /**
     * Updates the description of an ingress (inbound) security group rule. You can replace an existing description, or add
     * a description to a rule that did not have one previously. You can remove a description for a security group rule by
     * omitting the description parameter in the request.
     */
    public function updateSecurityGroupRuleDescriptionsIngress(
        ?UpdateSecurityGroupRuleDescriptionsIngressRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): UpdateSecurityGroupRuleDescriptionsIngressResult
    {
        /** @var UpdateSecurityGroupRuleDescriptionsIngressResult */
        return $this->executeOperation(
            UpdateSecurityGroupRuleDescriptionsIngressOperation::instance(),
            $input ?? new UpdateSecurityGroupRuleDescriptionsIngressRequest(),
            $overrides
        );
    }

    /**
     * Validates whether the specified security groups can be associated with a single network interface. The operation
     * checks Amazon Virtual Private Cloud (Amazon VPC) quotas. It checks inbound or outbound rules per security group and
     * security groups per network interface. Only authorized Amazon Web Services services can call this operation. For more
     * information about security group quotas, see Amazon VPC quotas in the Amazon VPC User Guide.
     */
    public function validateSecurityGroupQuotasForInterface(
        ValidateSecurityGroupQuotasForInterfaceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ValidateSecurityGroupQuotasForInterfaceResult
    {
        /** @var ValidateSecurityGroupQuotasForInterfaceResult */
        return $this->executeOperation(
            ValidateSecurityGroupQuotasForInterfaceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Stops advertising an address range that is provisioned as an address pool. You can perform this operation at most
     * once every 10 seconds, even if you specify different address ranges each time. It can take a few minutes before
     * traffic to the specified addresses stops routing to Amazon Web Services because of BGP propagation delays.
     */
    public function withdrawByoipCidr(
        WithdrawByoipCidrRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): WithdrawByoipCidrResult
    {
        /** @var WithdrawByoipCidrResult */
        return $this->executeOperation(
            WithdrawByoipCidrOperation::instance(),
            $input,
            $overrides
        );
    }
}
