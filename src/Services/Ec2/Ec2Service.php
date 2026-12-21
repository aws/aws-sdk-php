<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2;

use Aws\Services\Ec2\Operation\AcceptAddressTransferOperation;
use Aws\Services\Ec2\Operation\AcceptCapacityReservationBillingOwnershipOperation;
use Aws\Services\Ec2\Operation\AcceptReservedInstancesExchangeQuoteOperation;
use Aws\Services\Ec2\Operation\AcceptTransitGatewayClientVpnAttachmentOperation;
use Aws\Services\Ec2\Operation\AcceptTransitGatewayMulticastDomainAssociationsOperation;
use Aws\Services\Ec2\Operation\AcceptTransitGatewayPeeringAttachmentOperation;
use Aws\Services\Ec2\Operation\AcceptTransitGatewaySseConnectAttachmentOperation;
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
use Aws\Services\Ec2\Operation\CreateSecondaryNetworkAclAssociationOperation;
use Aws\Services\Ec2\Operation\CreateSecondaryNetworkAclEntriesOperation;
use Aws\Services\Ec2\Operation\CreateSecondaryNetworkAclOperation;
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
use Aws\Services\Ec2\Operation\CreateVirtualEdgeNetworkGatewayAllowedAdvertisementOperation;
use Aws\Services\Ec2\Operation\CreateVirtualEdgeNetworkGatewayOperation;
use Aws\Services\Ec2\Operation\CreateVirtualEdgeNetworkGatewayRouteTableAssociationOperation;
use Aws\Services\Ec2\Operation\CreateVirtualEdgeNetworkGatewayRouteTableOperation;
use Aws\Services\Ec2\Operation\CreateVirtualEdgeNetworkGatewayRoutesOperation;
use Aws\Services\Ec2\Operation\CreateVirtualEdgeNetworkRouteServerPeerOperation;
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
use Aws\Services\Ec2\Operation\DeleteSecondaryNetworkAclAssociationOperation;
use Aws\Services\Ec2\Operation\DeleteSecondaryNetworkAclEntriesOperation;
use Aws\Services\Ec2\Operation\DeleteSecondaryNetworkAclOperation;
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
use Aws\Services\Ec2\Operation\DeleteVirtualEdgeNetworkGatewayAllowedAdvertisementOperation;
use Aws\Services\Ec2\Operation\DeleteVirtualEdgeNetworkGatewayOperation;
use Aws\Services\Ec2\Operation\DeleteVirtualEdgeNetworkGatewayRouteTableAssociationOperation;
use Aws\Services\Ec2\Operation\DeleteVirtualEdgeNetworkGatewayRouteTableOperation;
use Aws\Services\Ec2\Operation\DeleteVirtualEdgeNetworkGatewayRoutesOperation;
use Aws\Services\Ec2\Operation\DeleteVirtualEdgeNetworkRouteServerPeerOperation;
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
use Aws\Services\Ec2\Operation\DescribeSecondaryNetworkAclAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeSecondaryNetworkAclEntriesOperation;
use Aws\Services\Ec2\Operation\DescribeSecondaryNetworkAclsOperation;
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
use Aws\Services\Ec2\Operation\DescribeVirtualEdgeNetworkGatewayAllowedAdvertisementsOperation;
use Aws\Services\Ec2\Operation\DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsOperation;
use Aws\Services\Ec2\Operation\DescribeVirtualEdgeNetworkGatewayRouteTableFibOperation;
use Aws\Services\Ec2\Operation\DescribeVirtualEdgeNetworkGatewayRouteTableRibOperation;
use Aws\Services\Ec2\Operation\DescribeVirtualEdgeNetworkGatewayRouteTablesOperation;
use Aws\Services\Ec2\Operation\DescribeVirtualEdgeNetworkGatewayRoutesOperation;
use Aws\Services\Ec2\Operation\DescribeVirtualEdgeNetworkGatewaysOperation;
use Aws\Services\Ec2\Operation\DescribeVirtualEdgeNetworkRouteServerPeersOperation;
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
use Aws\Services\Ec2\Operation\DisableAwsOrganizationsFeatureOperation;
use Aws\Services\Ec2\Operation\DisableAwsOrganizationsManagementOperation;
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
use Aws\Services\Ec2\Operation\EnableAwsOrganizationsFeatureOperation;
use Aws\Services\Ec2\Operation\EnableAwsOrganizationsManagementOperation;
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
use Aws\Services\Ec2\Operation\FailoverVolumesOperation;
use Aws\Services\Ec2\Operation\GetActiveVpnTunnelStatusOperation;
use Aws\Services\Ec2\Operation\GetAllowedImagesSettingsOperation;
use Aws\Services\Ec2\Operation\GetAssociatedEnclaveCertificateIamRolesOperation;
use Aws\Services\Ec2\Operation\GetAssociatedIpv6PoolCidrsOperation;
use Aws\Services\Ec2\Operation\GetAwsNetworkPerformanceDataOperation;
use Aws\Services\Ec2\Operation\GetAwsOrganizationsFeatureStateOperation;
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
use Aws\Services\Ec2\Operation\ModifySecurityGroupAttributeOperation;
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
use Aws\Services\Ec2\Operation\RejectTransitGatewaySseConnectAttachmentOperation;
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
use Aws\Services\Ec2\Operation\ResetSecurityGroupAttributeOperation;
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
use Smithy\Core\Serde\Schema;
use Smithy\Core\Shape\GeneratedServiceTrait;
use Smithy\Core\Shape\ServiceInterface;
use Smithy\Core\Shape\ShapeType;

/**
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
final class Ec2Service implements ServiceInterface
{
    use GeneratedServiceTrait;

    private static ?Schema $SCHEMA = null;

    public static function name(): string
    {
        return 'Ec2';
    }

    public static function id(): string
    {
        return 'com.amazonaws.ec2#AmazonEC2';
    }

    public static function version(): string
    {
        return '2016-11-15';
    }

    /**
     * Get the service shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.ec2#AmazonEC2',
            type: ShapeType::Service,
            traitsById: [
                'aws.api#service' => ['sdkId' => 'EC2', 'arnNamespace' => 'ec2', 'cloudFormationName' => 'EC2', 'cloudTrailEventSource' => 'ec2.amazonaws.com', 'endpointPrefix' => 'ec2'],
                'aws.auth#sigv4' => ['name' => 'ec2'],
                'aws.protocols#ec2Query' => [],
                'smithy.api#documentation' => '<fullname>Amazon Elastic Compute Cloud</fullname>
         <p>This is the <i>Amazon EC2 API Reference</i>. It provides descriptions, API request
            parameters, and the XML response for each of the Amazon EC2 Query API actions. Note that the
            Amazon EC2 API includes actions for Amazon EC2 plus additional services, such as Amazon EBS and Amazon VPC.</p>
         <p class="title">
            <b>Learn more</b>
         </p>
         <ul>
            <li>
               <p>To learn about using the Query API, see 
                <a href="https://docs.aws.amazon.com/ec2/latest/devguide/ec2-low-level-api.html">Using the API for Amazon EC2</a>.</p>
            </li>
            <li>
               <p>To learn about the permissions required to call an Amazon EC2 API action, see 
                <a href="https://docs.aws.amazon.com/service-authorization/latest/reference/list_amazonec2.html">Actions, resources, and condition keys for Amazon EC2</a>.</p>
            </li>
            <li>
               <p>To get the list of API actions by service and resource, see 
                <a href="https://docs.aws.amazon.com/ec2/latest/devguide/OperationList-query.html">Actions by service</a>.</p>
            </li>
            <li>
               <p>To get the alphabetical list of API actions, see 
                .</p>
            </li>
            <li>
               <p>To get descriptions of the API error codes, see 
                <a href="https://docs.aws.amazon.com/ec2/latest/devguide/errors-overview.html">Error codes for the Amazon EC2 API</a>.</p>
            </li>
         </ul>
         <p>Alternatively, use one of the following methods to access the Amazon EC2 API, instead of using
            the Query API directly:</p>
         <ul>
            <li>
               <p>
                  <a href="https://docs.aws.amazon.com/cli/latest/reference/ec2/">Amazon Web Services CLI Command Reference - ec2 commands</a>
               </p>
            </li>
            <li>
               <p>
                  <a href="https://docs.aws.amazon.com/AWSCloudFormation/latest/TemplateReference/AWS_EC2.html">CloudFormation - Amazon EC2 resource type reference</a>
               </p>
            </li>
            <li>
               <p>
                  <a href="https://docs.aws.amazon.com/powershell/v5/reference/items/EC2_cmdlets.html">Amazon Web Services Tools for PowerShell Cmdlet Reference - Amazon EC2 cmdlets</a>
               </p>
            </li>
            <li>
               <p>
                  <a href="https://builder.aws.com/build/tools">Amazon Web Services SDKs</a>
               </p>
            </li>
         </ul>',
                'smithy.api#title' => 'Amazon Elastic Compute Cloud',
                'smithy.api#xmlNamespace' => ['uri' => 'http://ec2.amazonaws.com/doc/2016-11-15'],
                'smithy.rules#endpointBdd' => ['version' => '1.1', 'parameters' => ['Region' => ['builtIn' => 'AWS::Region', 'required' => false, 'documentation' => 'The AWS region used to dispatch the request.', 'type' => 'string'], 'UseDualStack' => ['builtIn' => 'AWS::UseDualStack', 'required' => true, 'default' => false, 'documentation' => 'When true, use the dual-stack endpoint. If the configured endpoint does not support dual-stack, dispatching the request MAY return an error.', 'type' => 'boolean'], 'UseFIPS' => ['builtIn' => 'AWS::UseFIPS', 'required' => true, 'default' => false, 'documentation' => 'When true, send this request to the FIPS-compliant regional endpoint. If the configured endpoint does not have a FIPS compliant endpoint, dispatching the request will return an error.', 'type' => 'boolean'], 'Endpoint' => ['builtIn' => 'SDK::Endpoint', 'required' => false, 'documentation' => 'Override the endpoint used to send this request', 'type' => 'string']], 'conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Endpoint']]], ['fn' => 'isSet', 'argv' => [['ref' => 'Region']]], ['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult'], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]], ['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']], true]], ['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']], true]], ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']]], 'results' => [['conditions' => [], 'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://ec2-fips.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'FIPS and DualStack are enabled, but this partition does not support one or both', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://ec2.{Region}.amazonaws.com', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://ec2-fips.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'FIPS is enabled but this partition does not support FIPS', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://ec2.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://ec2.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'Invalid Configuration: Missing Region', 'type' => 'error']], 'root' => 2, 'nodeCount' => 14, 'nodes' => '/////wAAAAH/////AAAAAAAAAA0AAAADAAAAAQAAAAQF9eEMAAAAAgAAAAUF9eEMAAAAAwAAAAgAAAAGAAAABAAAAAcF9eELAAAABQX14QkF9eEKAAAABAAAAAsAAAAJAAAABgAAAAoF9eEIAAAABwX14QYF9eEHAAAABQAAAAwF9eEFAAAABgX14QQF9eEFAAAAAwX14QEAAAAOAAAABAX14QIF9eED'],
                'smithy.rules#endpointRuleSet' => ['version' => '1.0', 'parameters' => ['Region' => ['builtIn' => 'AWS::Region', 'required' => false, 'documentation' => 'The AWS region used to dispatch the request.', 'type' => 'string'], 'UseDualStack' => ['builtIn' => 'AWS::UseDualStack', 'required' => true, 'default' => false, 'documentation' => 'When true, use the dual-stack endpoint. If the configured endpoint does not support dual-stack, dispatching the request MAY return an error.', 'type' => 'boolean'], 'UseFIPS' => ['builtIn' => 'AWS::UseFIPS', 'required' => true, 'default' => false, 'documentation' => 'When true, send this request to the FIPS-compliant regional endpoint. If the configured endpoint does not have a FIPS compliant endpoint, dispatching the request will return an error.', 'type' => 'boolean'], 'Endpoint' => ['builtIn' => 'SDK::Endpoint', 'required' => false, 'documentation' => 'Override the endpoint used to send this request', 'type' => 'string']], 'rules' => [['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Endpoint']]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]], 'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Region']]]], 'rules' => [['conditions' => [['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult']], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']]]], ['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://ec2-fips.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'FIPS and DualStack are enabled, but this partition does not support one or both', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']], true]]], 'rules' => [['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']]], 'endpoint' => ['url' => 'https://ec2.{Region}.amazonaws.com', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://ec2-fips.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'FIPS is enabled but this partition does not support FIPS', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://ec2.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [], 'endpoint' => ['url' => 'https://ec2.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree']], 'type' => 'tree'], ['conditions' => [], 'error' => 'Invalid Configuration: Missing Region', 'type' => 'error']]],
                'smithy.rules#endpointTests' => ['testCases' => [['documentation' => 'For region af-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.af-south-1.amazonaws.com']], 'params' => ['Region' => 'af-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.ap-east-1.amazonaws.com']], 'params' => ['Region' => 'ap-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.ap-northeast-1.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.ap-northeast-2.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-3 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.ap-northeast-3.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-3', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.ap-south-1.amazonaws.com']], 'params' => ['Region' => 'ap-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-south-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.ap-south-1.api.aws']], 'params' => ['Region' => 'ap-south-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region ap-southeast-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.ap-southeast-1.amazonaws.com']], 'params' => ['Region' => 'ap-southeast-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-southeast-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.ap-southeast-2.amazonaws.com']], 'params' => ['Region' => 'ap-southeast-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-southeast-3 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.ap-southeast-3.amazonaws.com']], 'params' => ['Region' => 'ap-southeast-3', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ca-central-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.ca-central-1.amazonaws.com']], 'params' => ['Region' => 'ca-central-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ca-central-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2-fips.ca-central-1.amazonaws.com']], 'params' => ['Region' => 'ca-central-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region eu-central-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.eu-central-1.amazonaws.com']], 'params' => ['Region' => 'eu-central-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-north-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.eu-north-1.amazonaws.com']], 'params' => ['Region' => 'eu-north-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.eu-south-1.amazonaws.com']], 'params' => ['Region' => 'eu-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.eu-west-1.amazonaws.com']], 'params' => ['Region' => 'eu-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.eu-west-1.api.aws']], 'params' => ['Region' => 'eu-west-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region eu-west-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.eu-west-2.amazonaws.com']], 'params' => ['Region' => 'eu-west-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-3 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.eu-west-3.amazonaws.com']], 'params' => ['Region' => 'eu-west-3', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region me-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.me-south-1.amazonaws.com']], 'params' => ['Region' => 'me-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region sa-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.sa-east-1.amazonaws.com']], 'params' => ['Region' => 'sa-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region sa-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.sa-east-1.api.aws']], 'params' => ['Region' => 'sa-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-east-1.amazonaws.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2-fips.us-east-1.amazonaws.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-east-1.api.aws']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-east-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-east-2.amazonaws.com']], 'params' => ['Region' => 'us-east-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-east-2 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2-fips.us-east-2.amazonaws.com']], 'params' => ['Region' => 'us-east-2', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-east-2 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-east-2.api.aws']], 'params' => ['Region' => 'us-east-2', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-west-1.amazonaws.com']], 'params' => ['Region' => 'us-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-west-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2-fips.us-west-1.amazonaws.com']], 'params' => ['Region' => 'us-west-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-west-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-west-2.amazonaws.com']], 'params' => ['Region' => 'us-west-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-west-2 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2-fips.us-west-2.amazonaws.com']], 'params' => ['Region' => 'us-west-2', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-west-2 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-west-2.api.aws']], 'params' => ['Region' => 'us-west-2', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-east-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://ec2-fips.us-east-1.api.aws']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region cn-north-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.cn-north-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region cn-northwest-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.cn-northwest-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-northwest-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region cn-north-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://ec2-fips.cn-north-1.api.amazonwebservices.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region cn-north-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2-fips.cn-north-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region cn-north-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.cn-north-1.api.amazonwebservices.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-gov-east-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-gov-west-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://ec2-fips.us-gov-east-1.api.aws']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-gov-east-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-gov-east-1.api.aws']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-iso-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-iso-east-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-iso-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-iso-west-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-iso-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2-fips.us-iso-east-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-isob-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2.us-isob-east-1.sc2s.sgov.gov']], 'params' => ['Region' => 'us-isob-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-isob-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://ec2-fips.us-isob-east-1.sc2s.sgov.gov']], 'params' => ['Region' => 'us-isob-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For custom endpoint with region set and fips disabled and dualstack disabled', 'expect' => ['endpoint' => ['url' => 'https://example.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with region not set and fips disabled and dualstack disabled', 'expect' => ['endpoint' => ['url' => 'https://example.com']], 'params' => ['UseFIPS' => false, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with fips enabled and dualstack disabled', 'expect' => ['error' => 'Invalid Configuration: FIPS and custom endpoint are not supported'], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with fips disabled and dualstack enabled', 'expect' => ['error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported'], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => true, 'Endpoint' => 'https://example.com']], ['documentation' => 'Missing region', 'expect' => ['error' => 'Invalid Configuration: Missing Region']]], 'version' => '1.0']
            ]
        );
    }

    /**
     * @return list<class-string>
     */
    public static function operations(): array
    {
        return [
            AcceptAddressTransferOperation::class,
            AcceptCapacityReservationBillingOwnershipOperation::class,
            AcceptReservedInstancesExchangeQuoteOperation::class,
            AcceptTransitGatewayClientVpnAttachmentOperation::class,
            AcceptTransitGatewayMulticastDomainAssociationsOperation::class,
            AcceptTransitGatewayPeeringAttachmentOperation::class,
            AcceptTransitGatewaySseConnectAttachmentOperation::class,
            AcceptTransitGatewayVpcAttachmentOperation::class,
            AcceptVpcEndpointConnectionsOperation::class,
            AcceptVpcPeeringConnectionOperation::class,
            AdvertiseByoipCidrOperation::class,
            AllocateAddressOperation::class,
            AllocateHostsOperation::class,
            AllocateIpamPoolCidrOperation::class,
            ApplySecurityGroupsToClientVpnTargetNetworkOperation::class,
            AssignIpv6AddressesOperation::class,
            AssignPrivateIpAddressesOperation::class,
            AssignPrivateNatGatewayAddressOperation::class,
            AssociateAddressOperation::class,
            AssociateApplicationStatusCheckOperation::class,
            AssociateCapacityReservationBillingOwnerOperation::class,
            AssociateClientVpnTargetNetworkOperation::class,
            AssociateDhcpOptionsOperation::class,
            AssociateEnclaveCertificateIamRoleOperation::class,
            AssociateIamInstanceProfileOperation::class,
            AssociateInstanceEventWindowOperation::class,
            AssociateIpamByoasnOperation::class,
            AssociateIpamResourceDiscoveryOperation::class,
            AssociateKmsKeyIdOperation::class,
            AssociateNatGatewayAddressOperation::class,
            AssociateNetworkingFlexCostAllocationPolicyOperation::class,
            AssociateRouteServerOperation::class,
            AssociateRouteTableOperation::class,
            AssociateSecurityGroupVpcOperation::class,
            AssociateSubnetCidrBlockOperation::class,
            AssociateTransitGatewayMulticastDomainOperation::class,
            AssociateTransitGatewayPolicyTableOperation::class,
            AssociateTransitGatewayRouteTableOperation::class,
            AssociateTrunkInterfaceOperation::class,
            AssociateVpcCidrBlockOperation::class,
            AttachClassicLinkVpcOperation::class,
            AttachImageWatermarkOperation::class,
            AttachInternetGatewayOperation::class,
            AttachNetworkInterfaceOperation::class,
            AttachVerifiedAccessTrustProviderOperation::class,
            AttachVolumeOperation::class,
            AttachVpnGatewayOperation::class,
            AuthorizeClientVpnIngressOperation::class,
            AuthorizeSecurityGroupEgressOperation::class,
            AuthorizeSecurityGroupIngressOperation::class,
            BatchModifyIpamRoutingPolicyRegistrationsOperation::class,
            BundleInstanceOperation::class,
            CancelBundleTaskOperation::class,
            CancelCapacityReservationOperation::class,
            CancelCapacityReservationFleetsOperation::class,
            CancelConversionTaskOperation::class,
            CancelDeclarativePoliciesReportOperation::class,
            CancelExportTaskOperation::class,
            CancelImageLaunchPermissionOperation::class,
            CancelImportTaskOperation::class,
            CancelReservedInstancesListingOperation::class,
            CancelSpotFleetRequestsOperation::class,
            CancelSpotInstanceRequestsOperation::class,
            ConfirmProductInstanceOperation::class,
            CopyFpgaImageOperation::class,
            CopyImageOperation::class,
            CopySnapshotOperation::class,
            CopyVolumesOperation::class,
            CreateApplicationStatusCheckOperation::class,
            CreateCapacityManagerDataExportOperation::class,
            CreateCapacityReservationOperation::class,
            CreateCapacityReservationBySplittingOperation::class,
            CreateCapacityReservationCancellationQuoteOperation::class,
            CreateCapacityReservationDateChangeQuoteOperation::class,
            CreateCapacityReservationFleetOperation::class,
            CreateCarrierGatewayOperation::class,
            CreateClientVpnEndpointOperation::class,
            CreateClientVpnRouteOperation::class,
            CreateCoipCidrOperation::class,
            CreateCoipPoolOperation::class,
            CreateCustomerGatewayOperation::class,
            CreateDefaultSubnetOperation::class,
            CreateDefaultVpcOperation::class,
            CreateDelegateMacVolumeOwnershipTaskOperation::class,
            CreateDhcpOptionsOperation::class,
            CreateEgressOnlyInternetGatewayOperation::class,
            CreateFleetOperation::class,
            CreateFlowLogsOperation::class,
            CreateFpgaImageOperation::class,
            CreateImageOperation::class,
            CreateImageUsageReportOperation::class,
            CreateInstanceConnectEndpointOperation::class,
            CreateInstanceEventWindowOperation::class,
            CreateInstanceExportTaskOperation::class,
            CreateInternetGatewayOperation::class,
            CreateInterruptibleCapacityReservationAllocationOperation::class,
            CreateIpamOperation::class,
            CreateIpamExternalResourceVerificationTokenOperation::class,
            CreateIpamInternetRegistryAssociationOperation::class,
            CreateIpamPolicyOperation::class,
            CreateIpamPoolOperation::class,
            CreateIpamPrefixListResolverOperation::class,
            CreateIpamPrefixListResolverTargetOperation::class,
            CreateIpamResourceDiscoveryOperation::class,
            CreateIpamRoutingPolicyRegistrationOperation::class,
            CreateIpamScopeOperation::class,
            CreateKeyPairOperation::class,
            CreateLaunchTemplateOperation::class,
            CreateLaunchTemplateVersionOperation::class,
            CreateLocalGatewayRouteOperation::class,
            CreateLocalGatewayRouteTableOperation::class,
            CreateLocalGatewayRouteTableVirtualInterfaceGroupAssociationOperation::class,
            CreateLocalGatewayRouteTableVpcAssociationOperation::class,
            CreateLocalGatewayVirtualInterfaceOperation::class,
            CreateLocalGatewayVirtualInterfaceGroupOperation::class,
            CreateMacSystemIntegrityProtectionModificationTaskOperation::class,
            CreateManagedPrefixListOperation::class,
            CreateMetricCategoryOperation::class,
            CreateNatGatewayOperation::class,
            CreateNetworkAclOperation::class,
            CreateNetworkAclEntryOperation::class,
            CreateNetworkingFlexCostAllocationPolicyOperation::class,
            CreateNetworkInsightsAccessScopeOperation::class,
            CreateNetworkInsightsPathOperation::class,
            CreateNetworkInterfaceOperation::class,
            CreateNetworkInterfacePermissionOperation::class,
            CreatePlacementGroupOperation::class,
            CreatePublicIpv4PoolOperation::class,
            CreateReplaceRootVolumeTaskOperation::class,
            CreateReservedInstancesListingOperation::class,
            CreateRestoreImageTaskOperation::class,
            CreateRouteOperation::class,
            CreateRouteServerOperation::class,
            CreateRouteServerEndpointOperation::class,
            CreateRouteServerPeerOperation::class,
            CreateRouteTableOperation::class,
            CreateSecondaryNetworkOperation::class,
            CreateSecondaryNetworkAclOperation::class,
            CreateSecondaryNetworkAclAssociationOperation::class,
            CreateSecondaryNetworkAclEntriesOperation::class,
            CreateSecondarySubnetOperation::class,
            CreateSecurityGroupOperation::class,
            CreateSnapshotOperation::class,
            CreateSnapshotsOperation::class,
            CreateSpotDatafeedSubscriptionOperation::class,
            CreateStoreImageTaskOperation::class,
            CreateSubnetOperation::class,
            CreateSubnetCidrReservationOperation::class,
            CreateTagsOperation::class,
            CreateTrafficMirrorFilterOperation::class,
            CreateTrafficMirrorFilterRuleOperation::class,
            CreateTrafficMirrorSessionOperation::class,
            CreateTrafficMirrorTargetOperation::class,
            CreateTransitGatewayOperation::class,
            CreateTransitGatewayConnectOperation::class,
            CreateTransitGatewayConnectPeerOperation::class,
            CreateTransitGatewayMeteringPolicyOperation::class,
            CreateTransitGatewayMeteringPolicyEntryOperation::class,
            CreateTransitGatewayMulticastDomainOperation::class,
            CreateTransitGatewayNetworkFunctionAttachmentOperation::class,
            CreateTransitGatewayPeeringAttachmentOperation::class,
            CreateTransitGatewayPolicyTableOperation::class,
            CreateTransitGatewayPolicyTableEntryOperation::class,
            CreateTransitGatewayPrefixListReferenceOperation::class,
            CreateTransitGatewayRouteOperation::class,
            CreateTransitGatewayRouteTableOperation::class,
            CreateTransitGatewayRouteTableAnnouncementOperation::class,
            CreateTransitGatewayVpcAttachmentOperation::class,
            CreateVerifiedAccessEndpointOperation::class,
            CreateVerifiedAccessGroupOperation::class,
            CreateVerifiedAccessInstanceOperation::class,
            CreateVerifiedAccessTrustProviderOperation::class,
            CreateVirtualEdgeNetworkGatewayOperation::class,
            CreateVirtualEdgeNetworkGatewayAllowedAdvertisementOperation::class,
            CreateVirtualEdgeNetworkGatewayRoutesOperation::class,
            CreateVirtualEdgeNetworkGatewayRouteTableOperation::class,
            CreateVirtualEdgeNetworkGatewayRouteTableAssociationOperation::class,
            CreateVirtualEdgeNetworkRouteServerPeerOperation::class,
            CreateVolumeOperation::class,
            CreateVpcOperation::class,
            CreateVpcBlockPublicAccessExclusionOperation::class,
            CreateVpcEncryptionControlOperation::class,
            CreateVpcEndpointOperation::class,
            CreateVpcEndpointConnectionNotificationOperation::class,
            CreateVpcEndpointServiceConfigurationOperation::class,
            CreateVpcPeeringConnectionOperation::class,
            CreateVpnConcentratorOperation::class,
            CreateVpnConnectionOperation::class,
            CreateVpnConnectionRouteOperation::class,
            CreateVpnGatewayOperation::class,
            DeleteApplicationStatusCheckOperation::class,
            DeleteCapacityManagerDataExportOperation::class,
            DeleteCarrierGatewayOperation::class,
            DeleteClientVpnEndpointOperation::class,
            DeleteClientVpnEndpointAuthorizationPolicyOperation::class,
            DeleteClientVpnRouteOperation::class,
            DeleteCoipCidrOperation::class,
            DeleteCoipPoolOperation::class,
            DeleteCustomerGatewayOperation::class,
            DeleteDhcpOptionsOperation::class,
            DeleteEgressOnlyInternetGatewayOperation::class,
            DeleteFleetsOperation::class,
            DeleteFlowLogsOperation::class,
            DeleteFpgaImageOperation::class,
            DeleteImageUsageReportOperation::class,
            DeleteInstanceConnectEndpointOperation::class,
            DeleteInstanceEventWindowOperation::class,
            DeleteInternetGatewayOperation::class,
            DeleteIpamOperation::class,
            DeleteIpamExternalResourceVerificationTokenOperation::class,
            DeleteIpamInternetRegistryAssociationOperation::class,
            DeleteIpamPolicyOperation::class,
            DeleteIpamPoolOperation::class,
            DeleteIpamPrefixListResolverOperation::class,
            DeleteIpamPrefixListResolverTargetOperation::class,
            DeleteIpamResourceDiscoveryOperation::class,
            DeleteIpamRoutingPolicyRegistrationOperation::class,
            DeleteIpamScopeOperation::class,
            DeleteKeyPairOperation::class,
            DeleteLaunchTemplateOperation::class,
            DeleteLaunchTemplateVersionsOperation::class,
            DeleteLocalGatewayRouteOperation::class,
            DeleteLocalGatewayRouteTableOperation::class,
            DeleteLocalGatewayRouteTableVirtualInterfaceGroupAssociationOperation::class,
            DeleteLocalGatewayRouteTableVpcAssociationOperation::class,
            DeleteLocalGatewayVirtualInterfaceOperation::class,
            DeleteLocalGatewayVirtualInterfaceGroupOperation::class,
            DeleteManagedPrefixListOperation::class,
            DeleteMetricCategoryOperation::class,
            DeleteNatGatewayOperation::class,
            DeleteNetworkAclOperation::class,
            DeleteNetworkAclEntryOperation::class,
            DeleteNetworkingFlexCostAllocationPoliciesOperation::class,
            DeleteNetworkInsightsAccessScopeOperation::class,
            DeleteNetworkInsightsAccessScopeAnalysisOperation::class,
            DeleteNetworkInsightsAnalysisOperation::class,
            DeleteNetworkInsightsPathOperation::class,
            DeleteNetworkInterfaceOperation::class,
            DeleteNetworkInterfacePermissionOperation::class,
            DeletePlacementGroupOperation::class,
            DeletePublicIpv4PoolOperation::class,
            DeleteQueuedReservedInstancesOperation::class,
            DeleteRouteOperation::class,
            DeleteRouteServerOperation::class,
            DeleteRouteServerEndpointOperation::class,
            DeleteRouteServerPeerOperation::class,
            DeleteRouteTableOperation::class,
            DeleteSecondaryNetworkOperation::class,
            DeleteSecondaryNetworkAclOperation::class,
            DeleteSecondaryNetworkAclAssociationOperation::class,
            DeleteSecondaryNetworkAclEntriesOperation::class,
            DeleteSecondarySubnetOperation::class,
            DeleteSecurityGroupOperation::class,
            DeleteSnapshotOperation::class,
            DeleteSpotDatafeedSubscriptionOperation::class,
            DeleteSubnetOperation::class,
            DeleteSubnetCidrReservationOperation::class,
            DeleteTagsOperation::class,
            DeleteTrafficMirrorFilterOperation::class,
            DeleteTrafficMirrorFilterRuleOperation::class,
            DeleteTrafficMirrorSessionOperation::class,
            DeleteTrafficMirrorTargetOperation::class,
            DeleteTransitGatewayOperation::class,
            DeleteTransitGatewayClientVpnAttachmentOperation::class,
            DeleteTransitGatewayConnectOperation::class,
            DeleteTransitGatewayConnectPeerOperation::class,
            DeleteTransitGatewayMeteringPolicyOperation::class,
            DeleteTransitGatewayMeteringPolicyEntryOperation::class,
            DeleteTransitGatewayMulticastDomainOperation::class,
            DeleteTransitGatewayNetworkFunctionAttachmentOperation::class,
            DeleteTransitGatewayPeeringAttachmentOperation::class,
            DeleteTransitGatewayPolicyTableOperation::class,
            DeleteTransitGatewayPolicyTableEntryOperation::class,
            DeleteTransitGatewayPrefixListReferenceOperation::class,
            DeleteTransitGatewayRouteOperation::class,
            DeleteTransitGatewayRouteTableOperation::class,
            DeleteTransitGatewayRouteTableAnnouncementOperation::class,
            DeleteTransitGatewayVpcAttachmentOperation::class,
            DeleteVerifiedAccessEndpointOperation::class,
            DeleteVerifiedAccessGroupOperation::class,
            DeleteVerifiedAccessInstanceOperation::class,
            DeleteVerifiedAccessTrustProviderOperation::class,
            DeleteVirtualEdgeNetworkGatewayOperation::class,
            DeleteVirtualEdgeNetworkGatewayAllowedAdvertisementOperation::class,
            DeleteVirtualEdgeNetworkGatewayRoutesOperation::class,
            DeleteVirtualEdgeNetworkGatewayRouteTableOperation::class,
            DeleteVirtualEdgeNetworkGatewayRouteTableAssociationOperation::class,
            DeleteVirtualEdgeNetworkRouteServerPeerOperation::class,
            DeleteVolumeOperation::class,
            DeleteVpcOperation::class,
            DeleteVpcBlockPublicAccessExclusionOperation::class,
            DeleteVpcEncryptionControlOperation::class,
            DeleteVpcEndpointConnectionNotificationsOperation::class,
            DeleteVpcEndpointsOperation::class,
            DeleteVpcEndpointServiceConfigurationsOperation::class,
            DeleteVpcPeeringConnectionOperation::class,
            DeleteVpnConcentratorOperation::class,
            DeleteVpnConnectionOperation::class,
            DeleteVpnConnectionRouteOperation::class,
            DeleteVpnGatewayOperation::class,
            DeprovisionByoipCidrOperation::class,
            DeprovisionIpamByoasnOperation::class,
            DeprovisionIpamPoolCidrOperation::class,
            DeprovisionPublicIpv4PoolCidrOperation::class,
            DeregisterImageOperation::class,
            DeregisterInstanceEventNotificationAttributesOperation::class,
            DeregisterTransitGatewayMulticastGroupMembersOperation::class,
            DeregisterTransitGatewayMulticastGroupSourcesOperation::class,
            DescribeAccountAttributesOperation::class,
            DescribeAccountVpcEncryptionControlOperation::class,
            DescribeAddressesOperation::class,
            DescribeAddressesAttributeOperation::class,
            DescribeAddressTransfersOperation::class,
            DescribeAggregateIdFormatOperation::class,
            DescribeApplicationStatusOperation::class,
            DescribeApplicationStatusCheckAssociationsOperation::class,
            DescribeApplicationStatusChecksOperation::class,
            DescribeAvailabilityZonesOperation::class,
            DescribeAwsNetworkPerformanceMetricSubscriptionsOperation::class,
            DescribeBundleTasksOperation::class,
            DescribeByoipCidrsOperation::class,
            DescribeCapacityBlockExtensionHistoryOperation::class,
            DescribeCapacityBlockExtensionOfferingsOperation::class,
            DescribeCapacityBlockOfferingsOperation::class,
            DescribeCapacityBlocksOperation::class,
            DescribeCapacityBlockStatusOperation::class,
            DescribeCapacityManagerDataExportsOperation::class,
            DescribeCapacityReservationBillingRequestsOperation::class,
            DescribeCapacityReservationCancellationQuotesOperation::class,
            DescribeCapacityReservationDateChangeQuotesOperation::class,
            DescribeCapacityReservationFleetsOperation::class,
            DescribeCapacityReservationsOperation::class,
            DescribeCapacityReservationTopologyOperation::class,
            DescribeCarrierGatewaysOperation::class,
            DescribeClassicLinkInstancesOperation::class,
            DescribeClientVpnAuthorizationRulesOperation::class,
            DescribeClientVpnConnectionsOperation::class,
            DescribeClientVpnEndpointsOperation::class,
            DescribeClientVpnRoutesOperation::class,
            DescribeClientVpnTargetNetworksOperation::class,
            DescribeCoipPoolsOperation::class,
            DescribeConversionTasksOperation::class,
            DescribeCustomerGatewaysOperation::class,
            DescribeDeclarativePoliciesReportsOperation::class,
            DescribeDhcpOptionsOperation::class,
            DescribeEgressOnlyInternetGatewaysOperation::class,
            DescribeElasticGpusOperation::class,
            DescribeExportImageTasksOperation::class,
            DescribeExportTasksOperation::class,
            DescribeFastLaunchImagesOperation::class,
            DescribeFastSnapshotRestoresOperation::class,
            DescribeFleetHistoryOperation::class,
            DescribeFleetInstancesOperation::class,
            DescribeFleetsOperation::class,
            DescribeFlowLogsOperation::class,
            DescribeFpgaImageAttributeOperation::class,
            DescribeFpgaImagesOperation::class,
            DescribeHostReservationOfferingsOperation::class,
            DescribeHostReservationsOperation::class,
            DescribeHostsOperation::class,
            DescribeIamInstanceProfileAssociationsOperation::class,
            DescribeIdentityIdFormatOperation::class,
            DescribeIdFormatOperation::class,
            DescribeImageAttributeOperation::class,
            DescribeImageReferencesOperation::class,
            DescribeImagesOperation::class,
            DescribeImageUsageReportEntriesOperation::class,
            DescribeImageUsageReportsOperation::class,
            DescribeImportImageTasksOperation::class,
            DescribeImportSnapshotTasksOperation::class,
            DescribeInstanceAttributeOperation::class,
            DescribeInstanceConnectEndpointsOperation::class,
            DescribeInstanceCreditSpecificationsOperation::class,
            DescribeInstanceEventNotificationAttributesOperation::class,
            DescribeInstanceEventWindowsOperation::class,
            DescribeInstanceImageMetadataOperation::class,
            DescribeInstancesOperation::class,
            DescribeInstanceSqlHaHistoryStatesOperation::class,
            DescribeInstanceSqlHaStatesOperation::class,
            DescribeInstanceStatusOperation::class,
            DescribeInstanceTopologyOperation::class,
            DescribeInstanceTypeOfferingsOperation::class,
            DescribeInstanceTypesOperation::class,
            DescribeInternetGatewaysOperation::class,
            DescribeIpamByoasnOperation::class,
            DescribeIpamExternalResourceVerificationTokensOperation::class,
            DescribeIpamInternetRegistryAssociationsOperation::class,
            DescribeIpamPoliciesOperation::class,
            DescribeIpamPoolAllocationsOperation::class,
            DescribeIpamPoolsOperation::class,
            DescribeIpamPrefixListResolversOperation::class,
            DescribeIpamPrefixListResolverTargetsOperation::class,
            DescribeIpamResourceDiscoveriesOperation::class,
            DescribeIpamResourceDiscoveryAssociationsOperation::class,
            DescribeIpamsOperation::class,
            DescribeIpamScopesOperation::class,
            DescribeIpv6PoolsOperation::class,
            DescribeKeyPairsOperation::class,
            DescribeLaunchTemplatesOperation::class,
            DescribeLaunchTemplateVersionsOperation::class,
            DescribeLocalGatewayRouteTablesOperation::class,
            DescribeLocalGatewayRouteTableVirtualInterfaceGroupAssociationsOperation::class,
            DescribeLocalGatewayRouteTableVpcAssociationsOperation::class,
            DescribeLocalGatewaysOperation::class,
            DescribeLocalGatewayVirtualInterfaceGroupsOperation::class,
            DescribeLocalGatewayVirtualInterfacesOperation::class,
            DescribeLockedSnapshotsOperation::class,
            DescribeMacHostsOperation::class,
            DescribeMacModificationTasksOperation::class,
            DescribeManagedPrefixListsOperation::class,
            DescribeMetricCategoriesOperation::class,
            DescribeMovingAddressesOperation::class,
            DescribeNatGatewaysOperation::class,
            DescribeNetworkAclsOperation::class,
            DescribeNetworkingFlexCostAllocationPoliciesOperation::class,
            DescribeNetworkingFlexCostAllocationPolicyAssociationsOperation::class,
            DescribeNetworkInsightsAccessScopeAnalysesOperation::class,
            DescribeNetworkInsightsAccessScopesOperation::class,
            DescribeNetworkInsightsAnalysesOperation::class,
            DescribeNetworkInsightsPathsOperation::class,
            DescribeNetworkInterfaceAttributeOperation::class,
            DescribeNetworkInterfacePermissionsOperation::class,
            DescribeNetworkInterfacesOperation::class,
            DescribeOutpostLagsOperation::class,
            DescribePlacementGroupsOperation::class,
            DescribePrefixListsOperation::class,
            DescribePrincipalIdFormatOperation::class,
            DescribePublicIpv4PoolsOperation::class,
            DescribeRegionsOperation::class,
            DescribeReplaceRootVolumeTasksOperation::class,
            DescribeReservedInstancesOperation::class,
            DescribeReservedInstancesListingsOperation::class,
            DescribeReservedInstancesModificationsOperation::class,
            DescribeReservedInstancesOfferingsOperation::class,
            DescribeRouteServerEndpointsOperation::class,
            DescribeRouteServerPeersOperation::class,
            DescribeRouteServersOperation::class,
            DescribeRouteTablesOperation::class,
            DescribeScheduledInstanceAvailabilityOperation::class,
            DescribeScheduledInstancesOperation::class,
            DescribeSecondaryInterfacesOperation::class,
            DescribeSecondaryNetworkAclAssociationsOperation::class,
            DescribeSecondaryNetworkAclEntriesOperation::class,
            DescribeSecondaryNetworkAclsOperation::class,
            DescribeSecondaryNetworksOperation::class,
            DescribeSecondarySubnetsOperation::class,
            DescribeSecurityGroupReferencesOperation::class,
            DescribeSecurityGroupRulesOperation::class,
            DescribeSecurityGroupsOperation::class,
            DescribeSecurityGroupVpcAssociationsOperation::class,
            DescribeServiceLinkVirtualInterfacesOperation::class,
            DescribeSnapshotAttributeOperation::class,
            DescribeSnapshotsOperation::class,
            DescribeSnapshotTierStatusOperation::class,
            DescribeSpotDatafeedSubscriptionOperation::class,
            DescribeSpotFleetInstancesOperation::class,
            DescribeSpotFleetRequestHistoryOperation::class,
            DescribeSpotFleetRequestsOperation::class,
            DescribeSpotInstanceRequestsOperation::class,
            DescribeSpotPriceHistoryOperation::class,
            DescribeStaleSecurityGroupsOperation::class,
            DescribeStoreImageTasksOperation::class,
            DescribeSubnetsOperation::class,
            DescribeTagsOperation::class,
            DescribeTrafficMirrorFilterRulesOperation::class,
            DescribeTrafficMirrorFiltersOperation::class,
            DescribeTrafficMirrorSessionsOperation::class,
            DescribeTrafficMirrorTargetsOperation::class,
            DescribeTransitGatewayAttachmentsOperation::class,
            DescribeTransitGatewayConnectPeersOperation::class,
            DescribeTransitGatewayConnectsOperation::class,
            DescribeTransitGatewayMeteringPoliciesOperation::class,
            DescribeTransitGatewayMulticastDomainsOperation::class,
            DescribeTransitGatewayNetworkFunctionAttachmentsOperation::class,
            DescribeTransitGatewayPeeringAttachmentsOperation::class,
            DescribeTransitGatewayPolicyTablesOperation::class,
            DescribeTransitGatewayRouteTableAnnouncementsOperation::class,
            DescribeTransitGatewayRouteTablesOperation::class,
            DescribeTransitGatewaysOperation::class,
            DescribeTransitGatewayVpcAttachmentsOperation::class,
            DescribeTrunkInterfaceAssociationsOperation::class,
            DescribeVerifiedAccessEndpointsOperation::class,
            DescribeVerifiedAccessGroupsOperation::class,
            DescribeVerifiedAccessInstanceLoggingConfigurationsOperation::class,
            DescribeVerifiedAccessInstancesOperation::class,
            DescribeVerifiedAccessTrustProvidersOperation::class,
            DescribeVirtualEdgeNetworkGatewayAllowedAdvertisementsOperation::class,
            DescribeVirtualEdgeNetworkGatewayRoutesOperation::class,
            DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsOperation::class,
            DescribeVirtualEdgeNetworkGatewayRouteTableFibOperation::class,
            DescribeVirtualEdgeNetworkGatewayRouteTableRibOperation::class,
            DescribeVirtualEdgeNetworkGatewayRouteTablesOperation::class,
            DescribeVirtualEdgeNetworkGatewaysOperation::class,
            DescribeVirtualEdgeNetworkRouteServerPeersOperation::class,
            DescribeVolumeAttributeOperation::class,
            DescribeVolumesOperation::class,
            DescribeVolumesModificationsOperation::class,
            DescribeVolumeStatusOperation::class,
            DescribeVpcAttributeOperation::class,
            DescribeVpcBlockPublicAccessExclusionsOperation::class,
            DescribeVpcBlockPublicAccessOptionsOperation::class,
            DescribeVpcClassicLinkOperation::class,
            DescribeVpcClassicLinkDnsSupportOperation::class,
            DescribeVpcEncryptionControlsOperation::class,
            DescribeVpcEndpointAssociationsOperation::class,
            DescribeVpcEndpointConnectionNotificationsOperation::class,
            DescribeVpcEndpointConnectionsOperation::class,
            DescribeVpcEndpointsOperation::class,
            DescribeVpcEndpointServiceConfigurationsOperation::class,
            DescribeVpcEndpointServicePermissionsOperation::class,
            DescribeVpcEndpointServicesOperation::class,
            DescribeVpcPeeringConnectionsOperation::class,
            DescribeVpcsOperation::class,
            DescribeVpnConcentratorsOperation::class,
            DescribeVpnConnectionsOperation::class,
            DescribeVpnGatewaysOperation::class,
            DetachClassicLinkVpcOperation::class,
            DetachImageWatermarkOperation::class,
            DetachInternetGatewayOperation::class,
            DetachNetworkInterfaceOperation::class,
            DetachVerifiedAccessTrustProviderOperation::class,
            DetachVolumeOperation::class,
            DetachVpnGatewayOperation::class,
            DisableAddressTransferOperation::class,
            DisableAllowedImagesSettingsOperation::class,
            DisableApplicationStatusCheckSuppressionOperation::class,
            DisableAwsNetworkPerformanceMetricSubscriptionOperation::class,
            DisableAwsOrganizationsFeatureOperation::class,
            DisableAwsOrganizationsManagementOperation::class,
            DisableCapacityManagerOperation::class,
            DisableEbsEncryptionByDefaultOperation::class,
            DisableFastLaunchOperation::class,
            DisableFastSnapshotRestoresOperation::class,
            DisableImageOperation::class,
            DisableImageBlockPublicAccessOperation::class,
            DisableImageDeprecationOperation::class,
            DisableImageDeregistrationProtectionOperation::class,
            DisableInstanceSqlHaStandbyDetectionsOperation::class,
            DisableIpamOrganizationAdminAccountOperation::class,
            DisableIpamPolicyOperation::class,
            DisableRouteServerPropagationOperation::class,
            DisableSerialConsoleAccessOperation::class,
            DisableSnapshotBlockPublicAccessOperation::class,
            DisableTransitGatewayRouteTablePropagationOperation::class,
            DisableVgwRoutePropagationOperation::class,
            DisableVpcClassicLinkOperation::class,
            DisableVpcClassicLinkDnsSupportOperation::class,
            DisassociateAddressOperation::class,
            DisassociateApplicationStatusCheckOperation::class,
            DisassociateCapacityReservationBillingOwnerOperation::class,
            DisassociateClientVpnTargetNetworkOperation::class,
            DisassociateEnclaveCertificateIamRoleOperation::class,
            DisassociateIamInstanceProfileOperation::class,
            DisassociateInstanceEventWindowOperation::class,
            DisassociateIpamByoasnOperation::class,
            DisassociateIpamResourceDiscoveryOperation::class,
            DisassociateKmsKeyIdOperation::class,
            DisassociateNatGatewayAddressOperation::class,
            DisassociateNetworkingFlexCostAllocationPolicyOperation::class,
            DisassociateRouteServerOperation::class,
            DisassociateRouteTableOperation::class,
            DisassociateSecurityGroupVpcOperation::class,
            DisassociateSubnetCidrBlockOperation::class,
            DisassociateTransitGatewayMulticastDomainOperation::class,
            DisassociateTransitGatewayPolicyTableOperation::class,
            DisassociateTransitGatewayRouteTableOperation::class,
            DisassociateTrunkInterfaceOperation::class,
            DisassociateVpcCidrBlockOperation::class,
            EnableAddressTransferOperation::class,
            EnableAllowedImagesSettingsOperation::class,
            EnableApplicationStatusCheckSuppressionOperation::class,
            EnableAwsNetworkPerformanceMetricSubscriptionOperation::class,
            EnableAwsOrganizationsFeatureOperation::class,
            EnableAwsOrganizationsManagementOperation::class,
            EnableCapacityManagerOperation::class,
            EnableEbsEncryptionByDefaultOperation::class,
            EnableFastLaunchOperation::class,
            EnableFastSnapshotRestoresOperation::class,
            EnableImageOperation::class,
            EnableImageBlockPublicAccessOperation::class,
            EnableImageDeprecationOperation::class,
            EnableImageDeregistrationProtectionOperation::class,
            EnableInstanceSqlHaStandbyDetectionsOperation::class,
            EnableIpamInternetRegistryAssociationOperation::class,
            EnableIpamOrganizationAdminAccountOperation::class,
            EnableIpamPolicyOperation::class,
            EnableReachabilityAnalyzerOrganizationSharingOperation::class,
            EnableRouteServerPropagationOperation::class,
            EnableSerialConsoleAccessOperation::class,
            EnableSnapshotBlockPublicAccessOperation::class,
            EnableTransitGatewayRouteTablePropagationOperation::class,
            EnableVgwRoutePropagationOperation::class,
            EnableVolumeIOOperation::class,
            EnableVpcClassicLinkOperation::class,
            EnableVpcClassicLinkDnsSupportOperation::class,
            ExportClientVpnClientCertificateRevocationListOperation::class,
            ExportClientVpnClientConfigurationOperation::class,
            ExportImageOperation::class,
            ExportTransitGatewayRoutesOperation::class,
            ExportVerifiedAccessInstanceClientConfigurationOperation::class,
            FailoverVolumesOperation::class,
            GetActiveVpnTunnelStatusOperation::class,
            GetAllowedImagesSettingsOperation::class,
            GetAssociatedEnclaveCertificateIamRolesOperation::class,
            GetAssociatedIpv6PoolCidrsOperation::class,
            GetAwsNetworkPerformanceDataOperation::class,
            GetAwsOrganizationsFeatureStateOperation::class,
            GetCapacityManagerAttributesOperation::class,
            GetCapacityManagerMetricDataOperation::class,
            GetCapacityManagerMetricDimensionsOperation::class,
            GetCapacityManagerMonitoredTagKeysOperation::class,
            GetCapacityManagerSupportabilityScoresOperation::class,
            GetCapacityReservationUsageOperation::class,
            GetClientVpnEndpointAuthorizationPolicyOperation::class,
            GetCoipPoolUsageOperation::class,
            GetConsoleOutputOperation::class,
            GetConsoleScreenshotOperation::class,
            GetDeclarativePoliciesReportSummaryOperation::class,
            GetDefaultCreditSpecificationOperation::class,
            GetEbsDefaultKmsKeyIdOperation::class,
            GetEbsEncryptionByDefaultOperation::class,
            GetEnabledIpamPolicyOperation::class,
            GetFlowLogsIntegrationTemplateOperation::class,
            GetGroupsForCapacityReservationOperation::class,
            GetHostReservationPurchasePreviewOperation::class,
            GetImageAncestryOperation::class,
            GetImageBlockPublicAccessStateOperation::class,
            GetImageFindingsOperation::class,
            GetInstanceMetadataDefaultsOperation::class,
            GetInstanceTpmEkPubOperation::class,
            GetInstanceTypesFromInstanceRequirementsOperation::class,
            GetInstanceUefiDataOperation::class,
            GetIpamAddressHistoryOperation::class,
            GetIpamDiscoveredAccountsOperation::class,
            GetIpamDiscoveredPublicAddressesOperation::class,
            GetIpamDiscoveredResourceCidrsOperation::class,
            GetIpamDiscoveredRoutesOperation::class,
            GetIpamInternetRegistryAssociationAsnsOperation::class,
            GetIpamInternetRegistryAssociationCidrsOperation::class,
            GetIpamPolicyAllocationRulesOperation::class,
            GetIpamPolicyOrganizationTargetsOperation::class,
            GetIpamPoolAllocationsOperation::class,
            GetIpamPoolCidrsOperation::class,
            GetIpamPrefixListResolverRulesOperation::class,
            GetIpamPrefixListResolverVersionEntriesOperation::class,
            GetIpamPrefixListResolverVersionsOperation::class,
            GetIpamResourceCidrsOperation::class,
            GetIpamRouteOriginAuthorizationsOperation::class,
            GetIpamRouteProtectionFindingsOperation::class,
            GetIpamRoutingPolicyRegistrationDeltasOperation::class,
            GetIpamRoutingPolicyRegistrationsOperation::class,
            GetLaunchTemplateDataOperation::class,
            GetManagedPrefixListAssociationsOperation::class,
            GetManagedPrefixListEntriesOperation::class,
            GetManagedResourceVisibilityOperation::class,
            GetNetworkingFlexCostAllocationPolicyVersionsOperation::class,
            GetNetworkInsightsAccessScopeAnalysisFindingsOperation::class,
            GetNetworkInsightsAccessScopeContentOperation::class,
            GetPasswordDataOperation::class,
            GetReservedInstancesExchangeQuoteOperation::class,
            GetRouteServerAssociationsOperation::class,
            GetRouteServerPropagationsOperation::class,
            GetRouteServerRoutingDatabaseOperation::class,
            GetSecurityGroupsForVpcOperation::class,
            GetSerialConsoleAccessStatusOperation::class,
            GetSnapshotBlockPublicAccessStateOperation::class,
            GetSpotPlacementScoresOperation::class,
            GetSubnetCidrReservationsOperation::class,
            GetTransitGatewayAttachmentNatConfigurationOperation::class,
            GetTransitGatewayAttachmentPropagationsOperation::class,
            GetTransitGatewayMeteringPolicyEntriesOperation::class,
            GetTransitGatewayMulticastDomainAssociationsOperation::class,
            GetTransitGatewayPolicyTableAssociationsOperation::class,
            GetTransitGatewayPolicyTableEntriesOperation::class,
            GetTransitGatewayPrefixListReferencesOperation::class,
            GetTransitGatewayRouteTableAssociationsOperation::class,
            GetTransitGatewayRouteTablePropagationsOperation::class,
            GetVerifiedAccessEndpointPolicyOperation::class,
            GetVerifiedAccessEndpointTargetsOperation::class,
            GetVerifiedAccessGroupPolicyOperation::class,
            GetVpcResourcesBlockingEncryptionEnforcementOperation::class,
            GetVpnConnectionDeviceSampleConfigurationOperation::class,
            GetVpnConnectionDeviceTypesOperation::class,
            GetVpnTunnelReplacementStatusOperation::class,
            ImportClientVpnClientCertificateRevocationListOperation::class,
            ImportImageOperation::class,
            ImportInstanceOperation::class,
            ImportKeyPairOperation::class,
            ImportSnapshotOperation::class,
            ImportVolumeOperation::class,
            ListImagesInRecycleBinOperation::class,
            ListSnapshotsInRecycleBinOperation::class,
            ListVolumesInRecycleBinOperation::class,
            LockSnapshotOperation::class,
            ModifyAccountVpcEncryptionControlOperation::class,
            ModifyAddressAttributeOperation::class,
            ModifyApplicationStatusCheckOperation::class,
            ModifyAvailabilityZoneGroupOperation::class,
            ModifyCapacityReservationOperation::class,
            ModifyCapacityReservationFleetOperation::class,
            ModifyClientVpnEndpointOperation::class,
            ModifyClientVpnEndpointAuthorizationPolicyOperation::class,
            ModifyDefaultCreditSpecificationOperation::class,
            ModifyEbsDefaultKmsKeyIdOperation::class,
            ModifyFleetOperation::class,
            ModifyFpgaImageAttributeOperation::class,
            ModifyHostsOperation::class,
            ModifyIdentityIdFormatOperation::class,
            ModifyIdFormatOperation::class,
            ModifyImageAttributeOperation::class,
            ModifyInstanceAttributeOperation::class,
            ModifyInstanceCapacityReservationAttributesOperation::class,
            ModifyInstanceConnectEndpointOperation::class,
            ModifyInstanceCpuOptionsOperation::class,
            ModifyInstanceCreditSpecificationOperation::class,
            ModifyInstanceEventStartTimeOperation::class,
            ModifyInstanceEventWindowOperation::class,
            ModifyInstanceMaintenanceOptionsOperation::class,
            ModifyInstanceMetadataDefaultsOperation::class,
            ModifyInstanceMetadataOptionsOperation::class,
            ModifyInstanceNetworkPerformanceOptionsOperation::class,
            ModifyInstancePlacementOperation::class,
            ModifyIpamOperation::class,
            ModifyIpamPolicyAllocationRulesOperation::class,
            ModifyIpamPoolOperation::class,
            ModifyIpamPoolAllocationOperation::class,
            ModifyIpamPrefixListResolverOperation::class,
            ModifyIpamPrefixListResolverTargetOperation::class,
            ModifyIpamResourceCidrOperation::class,
            ModifyIpamResourceDiscoveryOperation::class,
            ModifyIpamRoutingPolicyRegistrationOperation::class,
            ModifyIpamScopeOperation::class,
            ModifyLaunchTemplateOperation::class,
            ModifyLocalGatewayRouteOperation::class,
            ModifyManagedPrefixListOperation::class,
            ModifyManagedResourceVisibilityOperation::class,
            ModifyMetricCategoryOperation::class,
            ModifyNetworkingFlexCostAllocationPolicyOperation::class,
            ModifyNetworkInterfaceAttributeOperation::class,
            ModifyPrivateDnsNameOptionsOperation::class,
            ModifyPublicIpDnsNameOptionsOperation::class,
            ModifyReservedInstancesOperation::class,
            ModifyRouteServerOperation::class,
            ModifySecurityGroupAttributeOperation::class,
            ModifySecurityGroupRulesOperation::class,
            ModifySnapshotAttributeOperation::class,
            ModifySnapshotTierOperation::class,
            ModifySpotFleetRequestOperation::class,
            ModifySubnetAttributeOperation::class,
            ModifyTrafficMirrorFilterNetworkServicesOperation::class,
            ModifyTrafficMirrorFilterRuleOperation::class,
            ModifyTrafficMirrorSessionOperation::class,
            ModifyTransitGatewayOperation::class,
            ModifyTransitGatewayAttachmentNatConfigurationOperation::class,
            ModifyTransitGatewayMeteringPolicyOperation::class,
            ModifyTransitGatewayNetworkFunctionAttachmentOperation::class,
            ModifyTransitGatewayPeeringAttachmentOperation::class,
            ModifyTransitGatewayPolicyTableEntryOperation::class,
            ModifyTransitGatewayPrefixListReferenceOperation::class,
            ModifyTransitGatewayVpcAttachmentOperation::class,
            ModifyVerifiedAccessEndpointOperation::class,
            ModifyVerifiedAccessEndpointPolicyOperation::class,
            ModifyVerifiedAccessGroupOperation::class,
            ModifyVerifiedAccessGroupPolicyOperation::class,
            ModifyVerifiedAccessInstanceOperation::class,
            ModifyVerifiedAccessInstanceLoggingConfigurationOperation::class,
            ModifyVerifiedAccessTrustProviderOperation::class,
            ModifyVolumeOperation::class,
            ModifyVolumeAttributeOperation::class,
            ModifyVpcAttributeOperation::class,
            ModifyVpcBlockPublicAccessExclusionOperation::class,
            ModifyVpcBlockPublicAccessOptionsOperation::class,
            ModifyVpcEncryptionControlOperation::class,
            ModifyVpcEndpointOperation::class,
            ModifyVpcEndpointConnectionNotificationOperation::class,
            ModifyVpcEndpointPayerResponsibilityOperation::class,
            ModifyVpcEndpointServiceConfigurationOperation::class,
            ModifyVpcEndpointServicePayerResponsibilityOperation::class,
            ModifyVpcEndpointServicePermissionsOperation::class,
            ModifyVpcPeeringConnectionOptionsOperation::class,
            ModifyVpcTenancyOperation::class,
            ModifyVpnConnectionOperation::class,
            ModifyVpnConnectionOptionsOperation::class,
            ModifyVpnTunnelCertificateOperation::class,
            ModifyVpnTunnelOptionsOperation::class,
            MonitorInstancesOperation::class,
            MoveAddressToVpcOperation::class,
            MoveByoipCidrToIpamOperation::class,
            MoveCapacityReservationInstancesOperation::class,
            ProvisionByoipCidrOperation::class,
            ProvisionIpamByoasnOperation::class,
            ProvisionIpamPoolCidrOperation::class,
            ProvisionPublicIpv4PoolCidrOperation::class,
            PurchaseCapacityBlockOperation::class,
            PurchaseCapacityBlockExtensionOperation::class,
            PurchaseHostReservationOperation::class,
            PurchaseReservedInstancesOfferingOperation::class,
            PurchaseScheduledInstancesOperation::class,
            RebootInstancesOperation::class,
            RegisterImageOperation::class,
            RegisterInstanceEventNotificationAttributesOperation::class,
            RegisterTransitGatewayMulticastGroupMembersOperation::class,
            RegisterTransitGatewayMulticastGroupSourcesOperation::class,
            RejectCapacityReservationBillingOwnershipOperation::class,
            RejectTransitGatewayClientVpnAttachmentOperation::class,
            RejectTransitGatewayMulticastDomainAssociationsOperation::class,
            RejectTransitGatewayPeeringAttachmentOperation::class,
            RejectTransitGatewaySseConnectAttachmentOperation::class,
            RejectTransitGatewayVpcAttachmentOperation::class,
            RejectVpcEndpointConnectionsOperation::class,
            RejectVpcPeeringConnectionOperation::class,
            ReleaseAddressOperation::class,
            ReleaseHostsOperation::class,
            ReleaseIpamPoolAllocationOperation::class,
            ReplaceIamInstanceProfileAssociationOperation::class,
            ReplaceImageCriteriaInAllowedImagesSettingsOperation::class,
            ReplaceImageInstanceTypeSpecificationOperation::class,
            ReplaceNetworkAclAssociationOperation::class,
            ReplaceNetworkAclEntryOperation::class,
            ReplaceRouteOperation::class,
            ReplaceRouteTableAssociationOperation::class,
            ReplaceTransitGatewayRouteOperation::class,
            ReplaceVpnTunnelOperation::class,
            ReportInstanceStatusOperation::class,
            RequestSpotFleetOperation::class,
            RequestSpotInstancesOperation::class,
            ResetAddressAttributeOperation::class,
            ResetEbsDefaultKmsKeyIdOperation::class,
            ResetFpgaImageAttributeOperation::class,
            ResetImageAttributeOperation::class,
            ResetInstanceAttributeOperation::class,
            ResetNetworkInterfaceAttributeOperation::class,
            ResetSecurityGroupAttributeOperation::class,
            ResetSnapshotAttributeOperation::class,
            RestoreAddressToClassicOperation::class,
            RestoreImageFromRecycleBinOperation::class,
            RestoreManagedPrefixListVersionOperation::class,
            RestoreSnapshotFromRecycleBinOperation::class,
            RestoreSnapshotTierOperation::class,
            RestoreVolumeFromRecycleBinOperation::class,
            RevokeClientVpnIngressOperation::class,
            RevokeSecurityGroupEgressOperation::class,
            RevokeSecurityGroupIngressOperation::class,
            RunInstancesOperation::class,
            RunScheduledInstancesOperation::class,
            SearchLocalGatewayRoutesOperation::class,
            SearchTransitGatewayMulticastGroupsOperation::class,
            SearchTransitGatewayRoutesOperation::class,
            SendDiagnosticInterruptOperation::class,
            StartDeclarativePoliciesReportOperation::class,
            StartInstancesOperation::class,
            StartNetworkInsightsAccessScopeAnalysisOperation::class,
            StartNetworkInsightsAnalysisOperation::class,
            StartVpcEndpointServicePrivateDnsVerificationOperation::class,
            StopInstancesOperation::class,
            TerminateClientVpnConnectionsOperation::class,
            TerminateInstancesOperation::class,
            UnassignIpv6AddressesOperation::class,
            UnassignPrivateIpAddressesOperation::class,
            UnassignPrivateNatGatewayAddressOperation::class,
            UnlockSnapshotOperation::class,
            UnmonitorInstancesOperation::class,
            UpdateCapacityManagerMonitoredTagKeysOperation::class,
            UpdateCapacityManagerOrganizationsAccessOperation::class,
            UpdateInterruptibleCapacityReservationAllocationOperation::class,
            UpdateSecurityGroupRuleDescriptionsEgressOperation::class,
            UpdateSecurityGroupRuleDescriptionsIngressOperation::class,
            ValidateSecurityGroupQuotasForInterfaceOperation::class,
            WithdrawByoipCidrOperation::class
        ];
    }
}
