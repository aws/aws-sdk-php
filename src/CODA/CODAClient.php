<?php
namespace Aws\CODA;

use Aws\AwsClient;

/**
 * This client is used to interact with the **AWS IAM CODA** service.
 * @method \Aws\Result acceptDelegation(array $args = [])
 * @phpstan-method \Aws\Result acceptDelegation(array{
 *     ClientToken?: string,
 *     DelegationArn?: string,
 *     Acknowledgments?: list<'POLICY_AND_SCOPE_REVIEWED'>,
 *     CapabilityParameters?: list<array{CapabilityArn?: string, Parameters?: list<array>, RoleName?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise acceptDelegationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise acceptDelegationAsync(array{
 *     ClientToken?: string,
 *     DelegationArn?: string,
 *     Acknowledgments?: list<'POLICY_AND_SCOPE_REVIEWED'>,
 *     CapabilityParameters?: list<array{CapabilityArn?: string, Parameters?: list<array>, RoleName?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result acceptDelegationRenewal(array $args = [])
 * @phpstan-method \Aws\Result acceptDelegationRenewal(array{ClientToken?: string, DelegationArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise acceptDelegationRenewalAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise acceptDelegationRenewalAsync(array{ClientToken?: string, DelegationArn?: string, ...} $args = [])
 * @method \Aws\Result associateCapabilityGrant(array $args = [])
 * @phpstan-method \Aws\Result associateCapabilityGrant(array{ClientToken?: string, AccessGroupArn?: string, CapabilityGrantArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise associateCapabilityGrantAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise associateCapabilityGrantAsync(array{ClientToken?: string, AccessGroupArn?: string, CapabilityGrantArn?: string, ...} $args = [])
 * @method \Aws\Result cancelDelegation(array $args = [])
 * @phpstan-method \Aws\Result cancelDelegation(array{ClientToken?: string, DelegationArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise cancelDelegationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise cancelDelegationAsync(array{ClientToken?: string, DelegationArn?: string, ...} $args = [])
 * @method \Aws\Result createAccessGroup(array $args = [])
 * @phpstan-method \Aws\Result createAccessGroup(array{ClientToken?: string, Name?: string, Description?: string, Tags?: array<string, string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise createAccessGroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createAccessGroupAsync(array{ClientToken?: string, Name?: string, Description?: string, Tags?: array<string, string>, ...} $args = [])
 * @method \Aws\Result createCapability(array $args = [])
 * @phpstan-method \Aws\Result createCapability(array{
 *     ClientToken?: string,
 *     Name?: string,
 *     Type?: 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY',
 *     Description?: string,
 *     DefaultRoleName?: string,
 *     ManagedPolicyArns?: list<string>,
 *     PolicyDocument?: string,
 *     ParameterDefinitions?: list<array{
 *         Name?: string,
 *         Type?: 'BOOLEAN'|'NUMBER'|'STRING',
 *         Description?: string,
 *         IsRequired?: bool,
 *         Source?: 'SERVICE_PROVIDER',
 *         ...,
 *     }>,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createCapabilityAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createCapabilityAsync(array{
 *     ClientToken?: string,
 *     Name?: string,
 *     Type?: 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY',
 *     Description?: string,
 *     DefaultRoleName?: string,
 *     ManagedPolicyArns?: list<string>,
 *     PolicyDocument?: string,
 *     ParameterDefinitions?: list<array{
 *         Name?: string,
 *         Type?: 'BOOLEAN'|'NUMBER'|'STRING',
 *         Description?: string,
 *         IsRequired?: bool,
 *         Source?: 'SERVICE_PROVIDER',
 *         ...,
 *     }>,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createDelegation(array $args = [])
 * @phpstan-method \Aws\Result createDelegation(array{
 *     ClientToken?: string,
 *     PackageArn?: string,
 *     DefaultAccessGroupArn?: string,
 *     Target?: array{
 *         Account?: string,
 *         Organization?: array{ManagementAccountId?: string, ...},
 *         OrganizationalUnits?: array{ManagementAccountId?: string, OrganizationalUnitIds?: list<string>, ...},
 *         ...,
 *     },
 *     TargetName?: string,
 *     ExpiresAt?: int|string|\DateTimeInterface,
 *     Message?: string,
 *     Description?: string,
 *     CapabilityParameters?: list<array{CapabilityArn?: string, Parameters?: list<array>, RoleName?: string, ...}>,
 *     RoleTags?: array<string, string>,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createDelegationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createDelegationAsync(array{
 *     ClientToken?: string,
 *     PackageArn?: string,
 *     DefaultAccessGroupArn?: string,
 *     Target?: array{
 *         Account?: string,
 *         Organization?: array{ManagementAccountId?: string, ...},
 *         OrganizationalUnits?: array{ManagementAccountId?: string, OrganizationalUnitIds?: list<string>, ...},
 *         ...,
 *     },
 *     TargetName?: string,
 *     ExpiresAt?: int|string|\DateTimeInterface,
 *     Message?: string,
 *     Description?: string,
 *     CapabilityParameters?: list<array{CapabilityArn?: string, Parameters?: list<array>, RoleName?: string, ...}>,
 *     RoleTags?: array<string, string>,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createDelegationRenewal(array $args = [])
 * @phpstan-method \Aws\Result createDelegationRenewal(array{
 *     ClientToken?: string,
 *     DelegationArn?: string,
 *     ProposedExpiresAt?: int|string|\DateTimeInterface,
 *     Message?: string,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createDelegationRenewalAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createDelegationRenewalAsync(array{
 *     ClientToken?: string,
 *     DelegationArn?: string,
 *     ProposedExpiresAt?: int|string|\DateTimeInterface,
 *     Message?: string,
 *     ...,
 * } $args = [])
 * @method \Aws\Result createPackage(array $args = [])
 * @phpstan-method \Aws\Result createPackage(array{
 *     ClientToken?: string,
 *     Name?: string,
 *     CapabilityArns?: list<string>,
 *     Description?: string,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise createPackageAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise createPackageAsync(array{
 *     ClientToken?: string,
 *     Name?: string,
 *     CapabilityArns?: list<string>,
 *     Description?: string,
 *     Tags?: array<string, string>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result deleteAccessGroup(array $args = [])
 * @phpstan-method \Aws\Result deleteAccessGroup(array{ClientToken?: string, AccessGroupArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteAccessGroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteAccessGroupAsync(array{ClientToken?: string, AccessGroupArn?: string, ...} $args = [])
 * @method \Aws\Result deleteCapability(array $args = [])
 * @phpstan-method \Aws\Result deleteCapability(array{ClientToken?: string, CapabilityArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deleteCapabilityAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deleteCapabilityAsync(array{ClientToken?: string, CapabilityArn?: string, ...} $args = [])
 * @method \Aws\Result deletePackage(array $args = [])
 * @phpstan-method \Aws\Result deletePackage(array{ClientToken?: string, PackageArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise deletePackageAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise deletePackageAsync(array{ClientToken?: string, PackageArn?: string, ...} $args = [])
 * @method \Aws\Result disassociateCapabilityGrant(array $args = [])
 * @phpstan-method \Aws\Result disassociateCapabilityGrant(array{ClientToken?: string, AccessGroupArn?: string, CapabilityGrantArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise disassociateCapabilityGrantAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise disassociateCapabilityGrantAsync(array{ClientToken?: string, AccessGroupArn?: string, CapabilityGrantArn?: string, ...} $args = [])
 * @method \Aws\Result getAccessGroup(array $args = [])
 * @phpstan-method \Aws\Result getAccessGroup(array{AccessGroupArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAccessGroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAccessGroupAsync(array{AccessGroupArn?: string, ...} $args = [])
 * @method \Aws\Result getAccessGroupPolicy(array $args = [])
 * @phpstan-method \Aws\Result getAccessGroupPolicy(array{AccessGroupArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getAccessGroupPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getAccessGroupPolicyAsync(array{AccessGroupArn?: string, ...} $args = [])
 * @method \Aws\Result getCapability(array $args = [])
 * @phpstan-method \Aws\Result getCapability(array{CapabilityArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCapabilityAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCapabilityAsync(array{CapabilityArn?: string, ...} $args = [])
 * @method \Aws\Result getCapabilityGrant(array $args = [])
 * @phpstan-method \Aws\Result getCapabilityGrant(array{CapabilityGrantArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getCapabilityGrantAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getCapabilityGrantAsync(array{CapabilityGrantArn?: string, ...} $args = [])
 * @method \Aws\Result getDelegation(array $args = [])
 * @phpstan-method \Aws\Result getDelegation(array{DelegationArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getDelegationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getDelegationAsync(array{DelegationArn?: string, ...} $args = [])
 * @method \Aws\Result getLinkedAccount(array $args = [])
 * @phpstan-method \Aws\Result getLinkedAccount(array{LinkedAccountArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getLinkedAccountAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getLinkedAccountAsync(array{LinkedAccountArn?: string, ...} $args = [])
 * @method \Aws\Result getPackage(array $args = [])
 * @phpstan-method \Aws\Result getPackage(array{PackageArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getPackageAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getPackageAsync(array{PackageArn?: string, ...} $args = [])
 * @method \Aws\Result getSettings(array $args = [])
 * @phpstan-method \Aws\Result getSettings(array{...} $args = [])
 * @method \GuzzleHttp\Promise\Promise getSettingsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise getSettingsAsync(array{...} $args = [])
 * @method \Aws\Result listAccessGroups(array $args = [])
 * @phpstan-method \Aws\Result listAccessGroups(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     Name?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     CapabilityGrantArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     LinkedAccountArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listAccessGroupsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listAccessGroupsAsync(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     Name?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     CapabilityGrantArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     LinkedAccountArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listCapabilities(array $args = [])
 * @phpstan-method \Aws\Result listCapabilities(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     OwnerType?: 'AWS_MANAGED'|'SERVICE_PROVIDER',
 *     Name?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     Type?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY', ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listCapabilitiesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCapabilitiesAsync(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     OwnerType?: 'AWS_MANAGED'|'SERVICE_PROVIDER',
 *     Name?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     Type?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY', ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listCapabilityGrants(array $args = [])
 * @phpstan-method \Aws\Result listCapabilityGrants(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     AccessGroupArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     CapabilityArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     DelegationArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     LinkedAccountArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     Status?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: 'ACTIVE'|'FAILED'|'INACTIVE'|'REVOKED'|'SUSPENDED', ...}>,
 *     Type?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY', ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listCapabilityGrantsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listCapabilityGrantsAsync(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     AccessGroupArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     CapabilityArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     DelegationArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     LinkedAccountArn?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     Status?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: 'ACTIVE'|'FAILED'|'INACTIVE'|'REVOKED'|'SUSPENDED', ...}>,
 *     Type?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY', ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listDelegations(array $args = [])
 * @phpstan-method \Aws\Result listDelegations(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     Direction?: 'INCOMING'|'OUTGOING',
 *     Status?: list<array{
 *         Comparison?: 'CONTAINS'|'EQUALS',
 *         Value?: 'ACCEPTED'|'CANCELLED'|'EXPIRED'|'REJECTED'|'REQUESTED'|'REQUEST_EXPIRED'|'REVOKED'|'SUSPENDED',
 *         ...,
 *     }>,
 *     RenewalStatus?: list<array{
 *         Comparison?: 'CONTAINS'|'EQUALS',
 *         Value?: 'PENDING_RENEWAL'|'RENEWAL_REJECTED'|'RENEWAL_REQUEST_EXPIRED'|'RENEWED',
 *         ...,
 *     }>,
 *     TargetAccountId?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listDelegationsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listDelegationsAsync(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     Direction?: 'INCOMING'|'OUTGOING',
 *     Status?: list<array{
 *         Comparison?: 'CONTAINS'|'EQUALS',
 *         Value?: 'ACCEPTED'|'CANCELLED'|'EXPIRED'|'REJECTED'|'REQUESTED'|'REQUEST_EXPIRED'|'REVOKED'|'SUSPENDED',
 *         ...,
 *     }>,
 *     RenewalStatus?: list<array{
 *         Comparison?: 'CONTAINS'|'EQUALS',
 *         Value?: 'PENDING_RENEWAL'|'RENEWAL_REJECTED'|'RENEWAL_REQUEST_EXPIRED'|'RENEWED',
 *         ...,
 *     }>,
 *     TargetAccountId?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listLinkedAccounts(array $args = [])
 * @phpstan-method \Aws\Result listLinkedAccounts(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     DisplayName?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listLinkedAccountsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listLinkedAccountsAsync(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     DisplayName?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listPackages(array $args = [])
 * @phpstan-method \Aws\Result listPackages(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     Name?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise listPackagesAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listPackagesAsync(array{
 *     MaxResults?: int,
 *     NextToken?: string,
 *     Name?: list<array{Comparison?: 'CONTAINS'|'EQUALS', Value?: string, ...}>,
 *     ...,
 * } $args = [])
 * @method \Aws\Result listTagsForResource(array $args = [])
 * @phpstan-method \Aws\Result listTagsForResource(array{ResourceArn?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise listTagsForResourceAsync(array{ResourceArn?: string, ...} $args = [])
 * @method \Aws\Result putAccessGroupPolicy(array $args = [])
 * @phpstan-method \Aws\Result putAccessGroupPolicy(array{ClientToken?: string, AccessGroupArn?: string, PolicyDocument?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise putAccessGroupPolicyAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise putAccessGroupPolicyAsync(array{ClientToken?: string, AccessGroupArn?: string, PolicyDocument?: string, ...} $args = [])
 * @method \Aws\Result rejectDelegation(array $args = [])
 * @phpstan-method \Aws\Result rejectDelegation(array{ClientToken?: string, DelegationArn?: string, StatusReason?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise rejectDelegationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise rejectDelegationAsync(array{ClientToken?: string, DelegationArn?: string, StatusReason?: string, ...} $args = [])
 * @method \Aws\Result rejectDelegationRenewal(array $args = [])
 * @phpstan-method \Aws\Result rejectDelegationRenewal(array{ClientToken?: string, DelegationArn?: string, StatusReason?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise rejectDelegationRenewalAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise rejectDelegationRenewalAsync(array{ClientToken?: string, DelegationArn?: string, StatusReason?: string, ...} $args = [])
 * @method \Aws\Result revokeDelegation(array $args = [])
 * @phpstan-method \Aws\Result revokeDelegation(array{ClientToken?: string, DelegationArn?: string, StatusReason?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise revokeDelegationAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise revokeDelegationAsync(array{ClientToken?: string, DelegationArn?: string, StatusReason?: string, ...} $args = [])
 * @method \Aws\Result tagResource(array $args = [])
 * @phpstan-method \Aws\Result tagResource(array{ClientToken?: string, ResourceArn?: string, Tags?: array<string, string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise tagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise tagResourceAsync(array{ClientToken?: string, ResourceArn?: string, Tags?: array<string, string>, ...} $args = [])
 * @method \Aws\Result untagResource(array $args = [])
 * @phpstan-method \Aws\Result untagResource(array{ClientToken?: string, ResourceArn?: string, TagKeys?: list<string>, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise untagResourceAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise untagResourceAsync(array{ClientToken?: string, ResourceArn?: string, TagKeys?: list<string>, ...} $args = [])
 * @method \Aws\Result updateAccessGroup(array $args = [])
 * @phpstan-method \Aws\Result updateAccessGroup(array{ClientToken?: string, AccessGroupArn?: string, Name?: string, Description?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise updateAccessGroupAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateAccessGroupAsync(array{ClientToken?: string, AccessGroupArn?: string, Name?: string, Description?: string, ...} $args = [])
 * @method \Aws\Result updateLinkedAccount(array $args = [])
 * @phpstan-method \Aws\Result updateLinkedAccount(array{ClientToken?: string, LinkedAccountArn?: string, DisplayName?: string, ...} $args = [])
 * @method \GuzzleHttp\Promise\Promise updateLinkedAccountAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateLinkedAccountAsync(array{ClientToken?: string, LinkedAccountArn?: string, DisplayName?: string, ...} $args = [])
 * @method \Aws\Result updateSettings(array $args = [])
 * @phpstan-method \Aws\Result updateSettings(array{
 *     ClientToken?: string,
 *     SessionContextMapping?: array{OperatorEntity?: string, OperatorDepartment?: string, OperatorTeam?: string, Operator?: string, ...},
 *     ...,
 * } $args = [])
 * @method \GuzzleHttp\Promise\Promise updateSettingsAsync(array $args = [])
 * @phpstan-method \GuzzleHttp\Promise\Promise updateSettingsAsync(array{
 *     ClientToken?: string,
 *     SessionContextMapping?: array{OperatorEntity?: string, OperatorDepartment?: string, OperatorTeam?: string, Operator?: string, ...},
 *     ...,
 * } $args = [])
 */
class CODAClient extends AwsClient {}
