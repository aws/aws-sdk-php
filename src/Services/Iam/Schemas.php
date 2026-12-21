<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam;

use Aws\Services\Iam\Exception\AccountNotManagementOrDelegatedAdministratorException;
use Aws\Services\Iam\Exception\CallerIsNotManagementAccountException;
use Aws\Services\Iam\Exception\ConcurrentModificationException;
use Aws\Services\Iam\Exception\CredentialReportExpiredException;
use Aws\Services\Iam\Exception\CredentialReportNotPresentException;
use Aws\Services\Iam\Exception\CredentialReportNotReadyException;
use Aws\Services\Iam\Exception\DeleteConflictException;
use Aws\Services\Iam\Exception\DuplicateCertificateException;
use Aws\Services\Iam\Exception\DuplicateSSHPublicKeyException;
use Aws\Services\Iam\Exception\EntityAlreadyExistsException;
use Aws\Services\Iam\Exception\EntityTemporarilyUnmodifiableException;
use Aws\Services\Iam\Exception\FeatureDisabledException;
use Aws\Services\Iam\Exception\FeatureEnabledException;
use Aws\Services\Iam\Exception\InvalidAuthenticationCodeException;
use Aws\Services\Iam\Exception\InvalidCertificateException;
use Aws\Services\Iam\Exception\InvalidInputException;
use Aws\Services\Iam\Exception\InvalidPublicKeyException;
use Aws\Services\Iam\Exception\InvalidUserTypeException;
use Aws\Services\Iam\Exception\KeyPairMismatchException;
use Aws\Services\Iam\Exception\LimitExceededException;
use Aws\Services\Iam\Exception\MalformedCertificateException;
use Aws\Services\Iam\Exception\MalformedPolicyDocumentException;
use Aws\Services\Iam\Exception\NameConflictException;
use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\Exception\OpenIdIdpCommunicationErrorException;
use Aws\Services\Iam\Exception\OrganizationLevelResourcesExistException;
use Aws\Services\Iam\Exception\OrganizationNotFoundException;
use Aws\Services\Iam\Exception\OrganizationNotInAllFeaturesModeException;
use Aws\Services\Iam\Exception\PasswordPolicyViolationException;
use Aws\Services\Iam\Exception\PolicyEvaluationException;
use Aws\Services\Iam\Exception\PolicyNotAttachableException;
use Aws\Services\Iam\Exception\ReportGenerationLimitExceededException;
use Aws\Services\Iam\Exception\RoleModifiedException;
use Aws\Services\Iam\Exception\RoleTemplateDisabledException;
use Aws\Services\Iam\Exception\ServiceAccessNotEnabledException;
use Aws\Services\Iam\Exception\ServiceFailureException;
use Aws\Services\Iam\Exception\ServiceNotSupportedException;
use Aws\Services\Iam\Exception\UnmodifiableEntityException;
use Aws\Services\Iam\Exception\UnrecognizedPublicKeyEncodingException;
use Aws\Services\Iam\Input\AcceptDelegationRequestRequest;
use Aws\Services\Iam\Input\AcquireRoleRequest;
use Aws\Services\Iam\Input\AddClientIDToOpenIDConnectProviderRequest;
use Aws\Services\Iam\Input\AddRoleToInstanceProfileRequest;
use Aws\Services\Iam\Input\AddUserToGroupRequest;
use Aws\Services\Iam\Input\AssociateDelegationRequestRequest;
use Aws\Services\Iam\Input\AttachGroupPolicyRequest;
use Aws\Services\Iam\Input\AttachRolePolicyRequest;
use Aws\Services\Iam\Input\AttachUserPolicyRequest;
use Aws\Services\Iam\Input\ChangePasswordRequest;
use Aws\Services\Iam\Input\CreateAccessKeyRequest;
use Aws\Services\Iam\Input\CreateAccountAliasRequest;
use Aws\Services\Iam\Input\CreateDelegationRequestRequest;
use Aws\Services\Iam\Input\CreateGroupRequest;
use Aws\Services\Iam\Input\CreateInstanceProfileRequest;
use Aws\Services\Iam\Input\CreateLoginProfileRequest;
use Aws\Services\Iam\Input\CreateOpenIDConnectProviderRequest;
use Aws\Services\Iam\Input\CreatePolicyRequest;
use Aws\Services\Iam\Input\CreatePolicyVersionRequest;
use Aws\Services\Iam\Input\CreateRoleRequest;
use Aws\Services\Iam\Input\CreateSAMLProviderRequest;
use Aws\Services\Iam\Input\CreateServiceLinkedRoleRequest;
use Aws\Services\Iam\Input\CreateServiceSpecificCredentialRequest;
use Aws\Services\Iam\Input\CreateUserRequest;
use Aws\Services\Iam\Input\CreateVirtualMFADeviceRequest;
use Aws\Services\Iam\Input\CreateWorkloadIdentityProviderOutboundSignerRequest;
use Aws\Services\Iam\Input\CreateWorkloadIdentityProviderRequest;
use Aws\Services\Iam\Input\CreateWorkloadIdentityTemplateRequest;
use Aws\Services\Iam\Input\DeactivateMFADeviceRequest;
use Aws\Services\Iam\Input\DeleteAccessKeyRequest;
use Aws\Services\Iam\Input\DeleteAccountAliasRequest;
use Aws\Services\Iam\Input\DeleteGroupPolicyRequest;
use Aws\Services\Iam\Input\DeleteGroupRequest;
use Aws\Services\Iam\Input\DeleteInstanceProfileRequest;
use Aws\Services\Iam\Input\DeleteLoginProfileRequest;
use Aws\Services\Iam\Input\DeleteOpenIDConnectProviderRequest;
use Aws\Services\Iam\Input\DeletePolicyRequest;
use Aws\Services\Iam\Input\DeletePolicyVersionRequest;
use Aws\Services\Iam\Input\DeleteRolePermissionsBoundaryRequest;
use Aws\Services\Iam\Input\DeleteRolePolicyRequest;
use Aws\Services\Iam\Input\DeleteRoleRequest;
use Aws\Services\Iam\Input\DeleteSAMLProviderRequest;
use Aws\Services\Iam\Input\DeleteSSHPublicKeyRequest;
use Aws\Services\Iam\Input\DeleteServerCertificateRequest;
use Aws\Services\Iam\Input\DeleteServiceLinkedRoleRequest;
use Aws\Services\Iam\Input\DeleteServiceSpecificCredentialRequest;
use Aws\Services\Iam\Input\DeleteSigningCertificateRequest;
use Aws\Services\Iam\Input\DeleteUserPermissionsBoundaryRequest;
use Aws\Services\Iam\Input\DeleteUserPolicyRequest;
use Aws\Services\Iam\Input\DeleteUserRequest;
use Aws\Services\Iam\Input\DeleteVirtualMFADeviceRequest;
use Aws\Services\Iam\Input\DeleteWorkloadIdentityProviderOutboundSignerRequest;
use Aws\Services\Iam\Input\DeleteWorkloadIdentityProviderRequest;
use Aws\Services\Iam\Input\DeleteWorkloadIdentityProviderResourcePolicyRequest;
use Aws\Services\Iam\Input\DeleteWorkloadIdentityTemplateAttestationPolicyRequest;
use Aws\Services\Iam\Input\DeleteWorkloadIdentityTemplateRequest;
use Aws\Services\Iam\Input\DetachGroupPolicyRequest;
use Aws\Services\Iam\Input\DetachRolePolicyRequest;
use Aws\Services\Iam\Input\DetachUserPolicyRequest;
use Aws\Services\Iam\Input\DisableOrganizationLevelResourcesRequest;
use Aws\Services\Iam\Input\DisableOrganizationsRootCredentialsManagementRequest;
use Aws\Services\Iam\Input\DisableOrganizationsRootSessionsRequest;
use Aws\Services\Iam\Input\DisableWorkloadIdentityProviderOutboundSignerRequest;
use Aws\Services\Iam\Input\EnableMFADeviceRequest;
use Aws\Services\Iam\Input\EnableOrganizationLevelResourcesRequest;
use Aws\Services\Iam\Input\EnableOrganizationsRootCredentialsManagementRequest;
use Aws\Services\Iam\Input\EnableOrganizationsRootSessionsRequest;
use Aws\Services\Iam\Input\EnableWorkloadIdentityProviderOutboundSignerRequest;
use Aws\Services\Iam\Input\GenerateOrganizationsAccessReportRequest;
use Aws\Services\Iam\Input\GenerateServiceLastAccessedDetailsRequest;
use Aws\Services\Iam\Input\GetAccessKeyLastUsedRequest;
use Aws\Services\Iam\Input\GetAccountAuthorizationDetailsRequest;
use Aws\Services\Iam\Input\GetAccountPropertiesRequest;
use Aws\Services\Iam\Input\GetContextKeysForCustomPolicyRequest;
use Aws\Services\Iam\Input\GetContextKeysForPrincipalPolicyRequest;
use Aws\Services\Iam\Input\GetDelegationRequestRequest;
use Aws\Services\Iam\Input\GetGroupPolicyRequest;
use Aws\Services\Iam\Input\GetGroupRequest;
use Aws\Services\Iam\Input\GetHumanReadableSummaryRequest;
use Aws\Services\Iam\Input\GetInstanceProfileRequest;
use Aws\Services\Iam\Input\GetLoginProfileRequest;
use Aws\Services\Iam\Input\GetMFADeviceRequest;
use Aws\Services\Iam\Input\GetOpenIDConnectProviderRequest;
use Aws\Services\Iam\Input\GetOrganizationsAccessReportRequest;
use Aws\Services\Iam\Input\GetPolicyRequest;
use Aws\Services\Iam\Input\GetPolicyVersionRequest;
use Aws\Services\Iam\Input\GetRolePolicyRequest;
use Aws\Services\Iam\Input\GetRoleRequest;
use Aws\Services\Iam\Input\GetRoleTemplateVersionRequest;
use Aws\Services\Iam\Input\GetSAMLProviderRequest;
use Aws\Services\Iam\Input\GetSSHPublicKeyRequest;
use Aws\Services\Iam\Input\GetServerCertificateRequest;
use Aws\Services\Iam\Input\GetServiceLastAccessedDetailsRequest;
use Aws\Services\Iam\Input\GetServiceLastAccessedDetailsWithEntitiesRequest;
use Aws\Services\Iam\Input\GetServiceLinkedRoleDeletionStatusRequest;
use Aws\Services\Iam\Input\GetUserPolicyRequest;
use Aws\Services\Iam\Input\GetUserRequest;
use Aws\Services\Iam\Input\GetWorkloadIdentityProviderDeletionStatusRequest;
use Aws\Services\Iam\Input\GetWorkloadIdentityProviderRequest;
use Aws\Services\Iam\Input\GetWorkloadIdentityProviderResourcePolicyRequest;
use Aws\Services\Iam\Input\GetWorkloadIdentityTemplateAttestationPolicyRequest;
use Aws\Services\Iam\Input\GetWorkloadIdentityTemplateRequest;
use Aws\Services\Iam\Input\ListAccessKeysRequest;
use Aws\Services\Iam\Input\ListAccountAliasesRequest;
use Aws\Services\Iam\Input\ListAttachedGroupPoliciesRequest;
use Aws\Services\Iam\Input\ListAttachedRolePoliciesRequest;
use Aws\Services\Iam\Input\ListAttachedUserPoliciesRequest;
use Aws\Services\Iam\Input\ListDelegationRequestsRequest;
use Aws\Services\Iam\Input\ListEntitiesForPolicyRequest;
use Aws\Services\Iam\Input\ListGroupPoliciesRequest;
use Aws\Services\Iam\Input\ListGroupsForUserRequest;
use Aws\Services\Iam\Input\ListGroupsRequest;
use Aws\Services\Iam\Input\ListInstanceProfileTagsRequest;
use Aws\Services\Iam\Input\ListInstanceProfilesForRoleRequest;
use Aws\Services\Iam\Input\ListInstanceProfilesRequest;
use Aws\Services\Iam\Input\ListMFADeviceTagsRequest;
use Aws\Services\Iam\Input\ListMFADevicesRequest;
use Aws\Services\Iam\Input\ListOpenIDConnectProviderTagsRequest;
use Aws\Services\Iam\Input\ListOpenIDConnectProvidersRequest;
use Aws\Services\Iam\Input\ListOrganizationsFeaturesRequest;
use Aws\Services\Iam\Input\ListPoliciesGrantingServiceAccessRequest;
use Aws\Services\Iam\Input\ListPoliciesRequest;
use Aws\Services\Iam\Input\ListPolicyTagsRequest;
use Aws\Services\Iam\Input\ListPolicyVersionsRequest;
use Aws\Services\Iam\Input\ListRolePoliciesRequest;
use Aws\Services\Iam\Input\ListRoleTagsRequest;
use Aws\Services\Iam\Input\ListRolesRequest;
use Aws\Services\Iam\Input\ListSAMLProviderTagsRequest;
use Aws\Services\Iam\Input\ListSAMLProvidersRequest;
use Aws\Services\Iam\Input\ListSSHPublicKeysRequest;
use Aws\Services\Iam\Input\ListServerCertificateTagsRequest;
use Aws\Services\Iam\Input\ListServerCertificatesRequest;
use Aws\Services\Iam\Input\ListServiceSpecificCredentialsRequest;
use Aws\Services\Iam\Input\ListSigningCertificatesRequest;
use Aws\Services\Iam\Input\ListUserPoliciesRequest;
use Aws\Services\Iam\Input\ListUserTagsRequest;
use Aws\Services\Iam\Input\ListUsersRequest;
use Aws\Services\Iam\Input\ListVirtualMFADevicesRequest;
use Aws\Services\Iam\Input\ListWorkloadIdentityProviderOutboundSignersRequest;
use Aws\Services\Iam\Input\ListWorkloadIdentityProviderTagsRequest;
use Aws\Services\Iam\Input\ListWorkloadIdentityProvidersRequest;
use Aws\Services\Iam\Input\ListWorkloadIdentityTemplateTagsRequest;
use Aws\Services\Iam\Input\ListWorkloadIdentityTemplatesRequest;
use Aws\Services\Iam\Input\PutAccountPropertiesRequest;
use Aws\Services\Iam\Input\PutGroupPolicyRequest;
use Aws\Services\Iam\Input\PutRolePermissionsBoundaryRequest;
use Aws\Services\Iam\Input\PutRolePolicyRequest;
use Aws\Services\Iam\Input\PutUserPermissionsBoundaryRequest;
use Aws\Services\Iam\Input\PutUserPolicyRequest;
use Aws\Services\Iam\Input\PutWorkloadIdentityProviderResourcePolicyRequest;
use Aws\Services\Iam\Input\PutWorkloadIdentityTemplateAttestationPolicyRequest;
use Aws\Services\Iam\Input\RejectDelegationRequestRequest;
use Aws\Services\Iam\Input\RemoveClientIDFromOpenIDConnectProviderRequest;
use Aws\Services\Iam\Input\RemoveRoleFromInstanceProfileRequest;
use Aws\Services\Iam\Input\RemoveUserFromGroupRequest;
use Aws\Services\Iam\Input\ResetServiceSpecificCredentialRequest;
use Aws\Services\Iam\Input\ResyncMFADeviceRequest;
use Aws\Services\Iam\Input\SendDelegationTokenRequest;
use Aws\Services\Iam\Input\SetDefaultPolicyVersionRequest;
use Aws\Services\Iam\Input\SetSecurityTokenServicePreferencesRequest;
use Aws\Services\Iam\Input\SimulateCustomPolicyRequest;
use Aws\Services\Iam\Input\SimulatePrincipalPolicyRequest;
use Aws\Services\Iam\Input\TagInstanceProfileRequest;
use Aws\Services\Iam\Input\TagMFADeviceRequest;
use Aws\Services\Iam\Input\TagOpenIDConnectProviderRequest;
use Aws\Services\Iam\Input\TagPolicyRequest;
use Aws\Services\Iam\Input\TagRoleRequest;
use Aws\Services\Iam\Input\TagSAMLProviderRequest;
use Aws\Services\Iam\Input\TagServerCertificateRequest;
use Aws\Services\Iam\Input\TagUserRequest;
use Aws\Services\Iam\Input\TagWorkloadIdentityProviderRequest;
use Aws\Services\Iam\Input\TagWorkloadIdentityTemplateRequest;
use Aws\Services\Iam\Input\UntagInstanceProfileRequest;
use Aws\Services\Iam\Input\UntagMFADeviceRequest;
use Aws\Services\Iam\Input\UntagOpenIDConnectProviderRequest;
use Aws\Services\Iam\Input\UntagPolicyRequest;
use Aws\Services\Iam\Input\UntagRoleRequest;
use Aws\Services\Iam\Input\UntagSAMLProviderRequest;
use Aws\Services\Iam\Input\UntagServerCertificateRequest;
use Aws\Services\Iam\Input\UntagUserRequest;
use Aws\Services\Iam\Input\UntagWorkloadIdentityProviderRequest;
use Aws\Services\Iam\Input\UntagWorkloadIdentityTemplateRequest;
use Aws\Services\Iam\Input\UpdateAccessKeyRequest;
use Aws\Services\Iam\Input\UpdateAccountPasswordPolicyRequest;
use Aws\Services\Iam\Input\UpdateAssumeRolePolicyRequest;
use Aws\Services\Iam\Input\UpdateDelegationRequestRequest;
use Aws\Services\Iam\Input\UpdateGroupRequest;
use Aws\Services\Iam\Input\UpdateLoginProfileRequest;
use Aws\Services\Iam\Input\UpdateOpenIDConnectProviderRequest;
use Aws\Services\Iam\Input\UpdateOpenIDConnectProviderThumbprintRequest;
use Aws\Services\Iam\Input\UpdateRoleDescriptionRequest;
use Aws\Services\Iam\Input\UpdateRoleRequest;
use Aws\Services\Iam\Input\UpdateSAMLProviderRequest;
use Aws\Services\Iam\Input\UpdateSSHPublicKeyRequest;
use Aws\Services\Iam\Input\UpdateServerCertificateRequest;
use Aws\Services\Iam\Input\UpdateServiceSpecificCredentialRequest;
use Aws\Services\Iam\Input\UpdateSigningCertificateRequest;
use Aws\Services\Iam\Input\UpdateUserRequest;
use Aws\Services\Iam\Input\UpdateWorkloadIdentityProviderOutboundSignerRequest;
use Aws\Services\Iam\Input\UploadSSHPublicKeyRequest;
use Aws\Services\Iam\Input\UploadServerCertificateRequest;
use Aws\Services\Iam\Input\UploadSigningCertificateRequest;
use Aws\Services\Iam\Output\AcquireRoleResponse;
use Aws\Services\Iam\Output\CreateAccessKeyResponse;
use Aws\Services\Iam\Output\CreateDelegationRequestResponse;
use Aws\Services\Iam\Output\CreateGroupResponse;
use Aws\Services\Iam\Output\CreateInstanceProfileResponse;
use Aws\Services\Iam\Output\CreateLoginProfileResponse;
use Aws\Services\Iam\Output\CreateOpenIDConnectProviderResponse;
use Aws\Services\Iam\Output\CreatePolicyResponse;
use Aws\Services\Iam\Output\CreatePolicyVersionResponse;
use Aws\Services\Iam\Output\CreateRoleResponse;
use Aws\Services\Iam\Output\CreateSAMLProviderResponse;
use Aws\Services\Iam\Output\CreateServiceLinkedRoleResponse;
use Aws\Services\Iam\Output\CreateServiceSpecificCredentialResponse;
use Aws\Services\Iam\Output\CreateUserResponse;
use Aws\Services\Iam\Output\CreateVirtualMFADeviceResponse;
use Aws\Services\Iam\Output\CreateWorkloadIdentityProviderOutboundSignerResponse;
use Aws\Services\Iam\Output\CreateWorkloadIdentityProviderResponse;
use Aws\Services\Iam\Output\CreateWorkloadIdentityTemplateResponse;
use Aws\Services\Iam\Output\DeleteServiceLinkedRoleResponse;
use Aws\Services\Iam\Output\DeleteWorkloadIdentityProviderOutboundSignerResponse;
use Aws\Services\Iam\Output\DeleteWorkloadIdentityProviderResourcePolicyResponse;
use Aws\Services\Iam\Output\DeleteWorkloadIdentityProviderResponse;
use Aws\Services\Iam\Output\DeleteWorkloadIdentityTemplateAttestationPolicyResponse;
use Aws\Services\Iam\Output\DeleteWorkloadIdentityTemplateResponse;
use Aws\Services\Iam\Output\DisableOrganizationLevelResourcesResponse;
use Aws\Services\Iam\Output\DisableOrganizationsRootCredentialsManagementResponse;
use Aws\Services\Iam\Output\DisableOrganizationsRootSessionsResponse;
use Aws\Services\Iam\Output\DisableWorkloadIdentityProviderOutboundSignerResponse;
use Aws\Services\Iam\Output\EnableOrganizationLevelResourcesResponse;
use Aws\Services\Iam\Output\EnableOrganizationsRootCredentialsManagementResponse;
use Aws\Services\Iam\Output\EnableOrganizationsRootSessionsResponse;
use Aws\Services\Iam\Output\EnableOutboundWebIdentityFederationResponse;
use Aws\Services\Iam\Output\EnableWorkloadIdentityProviderOutboundSignerResponse;
use Aws\Services\Iam\Output\GenerateCredentialReportResponse;
use Aws\Services\Iam\Output\GenerateOrganizationsAccessReportResponse;
use Aws\Services\Iam\Output\GenerateServiceLastAccessedDetailsResponse;
use Aws\Services\Iam\Output\GetAccessKeyLastUsedResponse;
use Aws\Services\Iam\Output\GetAccountAuthorizationDetailsResponse;
use Aws\Services\Iam\Output\GetAccountPasswordPolicyResponse;
use Aws\Services\Iam\Output\GetAccountPropertiesResponse;
use Aws\Services\Iam\Output\GetAccountSummaryResponse;
use Aws\Services\Iam\Output\GetContextKeysForPolicyResponse;
use Aws\Services\Iam\Output\GetCredentialReportResponse;
use Aws\Services\Iam\Output\GetDelegationRequestResponse;
use Aws\Services\Iam\Output\GetGroupPolicyResponse;
use Aws\Services\Iam\Output\GetGroupResponse;
use Aws\Services\Iam\Output\GetHumanReadableSummaryResponse;
use Aws\Services\Iam\Output\GetInstanceProfileResponse;
use Aws\Services\Iam\Output\GetLoginProfileResponse;
use Aws\Services\Iam\Output\GetMFADeviceResponse;
use Aws\Services\Iam\Output\GetOpenIDConnectProviderResponse;
use Aws\Services\Iam\Output\GetOrganizationsAccessReportResponse;
use Aws\Services\Iam\Output\GetOutboundWebIdentityFederationInfoResponse;
use Aws\Services\Iam\Output\GetPolicyResponse;
use Aws\Services\Iam\Output\GetPolicyVersionResponse;
use Aws\Services\Iam\Output\GetRolePolicyResponse;
use Aws\Services\Iam\Output\GetRoleResponse;
use Aws\Services\Iam\Output\GetRoleTemplateVersionResponse;
use Aws\Services\Iam\Output\GetSAMLProviderResponse;
use Aws\Services\Iam\Output\GetSSHPublicKeyResponse;
use Aws\Services\Iam\Output\GetServerCertificateResponse;
use Aws\Services\Iam\Output\GetServiceLastAccessedDetailsResponse;
use Aws\Services\Iam\Output\GetServiceLastAccessedDetailsWithEntitiesResponse;
use Aws\Services\Iam\Output\GetServiceLinkedRoleDeletionStatusResponse;
use Aws\Services\Iam\Output\GetUserPolicyResponse;
use Aws\Services\Iam\Output\GetUserResponse;
use Aws\Services\Iam\Output\GetWorkloadIdentityProviderDeletionStatusResponse;
use Aws\Services\Iam\Output\GetWorkloadIdentityProviderResourcePolicyResponse;
use Aws\Services\Iam\Output\GetWorkloadIdentityProviderResponse;
use Aws\Services\Iam\Output\GetWorkloadIdentityTemplateAttestationPolicyResponse;
use Aws\Services\Iam\Output\GetWorkloadIdentityTemplateResponse;
use Aws\Services\Iam\Output\ListAccessKeysResponse;
use Aws\Services\Iam\Output\ListAccountAliasesResponse;
use Aws\Services\Iam\Output\ListAttachedGroupPoliciesResponse;
use Aws\Services\Iam\Output\ListAttachedRolePoliciesResponse;
use Aws\Services\Iam\Output\ListAttachedUserPoliciesResponse;
use Aws\Services\Iam\Output\ListDelegationRequestsResponse;
use Aws\Services\Iam\Output\ListEntitiesForPolicyResponse;
use Aws\Services\Iam\Output\ListGroupPoliciesResponse;
use Aws\Services\Iam\Output\ListGroupsForUserResponse;
use Aws\Services\Iam\Output\ListGroupsResponse;
use Aws\Services\Iam\Output\ListInstanceProfileTagsResponse;
use Aws\Services\Iam\Output\ListInstanceProfilesForRoleResponse;
use Aws\Services\Iam\Output\ListInstanceProfilesResponse;
use Aws\Services\Iam\Output\ListMFADeviceTagsResponse;
use Aws\Services\Iam\Output\ListMFADevicesResponse;
use Aws\Services\Iam\Output\ListOpenIDConnectProviderTagsResponse;
use Aws\Services\Iam\Output\ListOpenIDConnectProvidersResponse;
use Aws\Services\Iam\Output\ListOrganizationsFeaturesResponse;
use Aws\Services\Iam\Output\ListPoliciesGrantingServiceAccessResponse;
use Aws\Services\Iam\Output\ListPoliciesResponse;
use Aws\Services\Iam\Output\ListPolicyTagsResponse;
use Aws\Services\Iam\Output\ListPolicyVersionsResponse;
use Aws\Services\Iam\Output\ListRolePoliciesResponse;
use Aws\Services\Iam\Output\ListRoleTagsResponse;
use Aws\Services\Iam\Output\ListRolesResponse;
use Aws\Services\Iam\Output\ListSAMLProviderTagsResponse;
use Aws\Services\Iam\Output\ListSAMLProvidersResponse;
use Aws\Services\Iam\Output\ListSSHPublicKeysResponse;
use Aws\Services\Iam\Output\ListServerCertificateTagsResponse;
use Aws\Services\Iam\Output\ListServerCertificatesResponse;
use Aws\Services\Iam\Output\ListServiceSpecificCredentialsResponse;
use Aws\Services\Iam\Output\ListSigningCertificatesResponse;
use Aws\Services\Iam\Output\ListUserPoliciesResponse;
use Aws\Services\Iam\Output\ListUserTagsResponse;
use Aws\Services\Iam\Output\ListUsersResponse;
use Aws\Services\Iam\Output\ListVirtualMFADevicesResponse;
use Aws\Services\Iam\Output\ListWorkloadIdentityProviderOutboundSignersResponse;
use Aws\Services\Iam\Output\ListWorkloadIdentityProviderTagsResponse;
use Aws\Services\Iam\Output\ListWorkloadIdentityProvidersResponse;
use Aws\Services\Iam\Output\ListWorkloadIdentityTemplateTagsResponse;
use Aws\Services\Iam\Output\ListWorkloadIdentityTemplatesResponse;
use Aws\Services\Iam\Output\PutAccountPropertiesResponse;
use Aws\Services\Iam\Output\PutWorkloadIdentityProviderResourcePolicyResponse;
use Aws\Services\Iam\Output\PutWorkloadIdentityTemplateAttestationPolicyResponse;
use Aws\Services\Iam\Output\ResetServiceSpecificCredentialResponse;
use Aws\Services\Iam\Output\SimulatePolicyResponse;
use Aws\Services\Iam\Output\UpdateRoleDescriptionResponse;
use Aws\Services\Iam\Output\UpdateRoleResponse;
use Aws\Services\Iam\Output\UpdateSAMLProviderResponse;
use Aws\Services\Iam\Output\UpdateWorkloadIdentityProviderOutboundSignerResponse;
use Aws\Services\Iam\Output\UploadSSHPublicKeyResponse;
use Aws\Services\Iam\Output\UploadServerCertificateResponse;
use Aws\Services\Iam\Output\UploadSigningCertificateResponse;
use Aws\Services\Iam\Shape\AccessAdvisorUsageGranularityType;
use Aws\Services\Iam\Shape\AccessDetail;
use Aws\Services\Iam\Shape\AccessKey;
use Aws\Services\Iam\Shape\AccessKeyLastUsed;
use Aws\Services\Iam\Shape\AccessKeyMetadata;
use Aws\Services\Iam\Shape\AttachedPermissionsBoundary;
use Aws\Services\Iam\Shape\AttachedPolicy;
use Aws\Services\Iam\Shape\AttachmentType;
use Aws\Services\Iam\Shape\ContextEntry;
use Aws\Services\Iam\Shape\ContextKeyTypeEnum;
use Aws\Services\Iam\Shape\ContextProvider;
use Aws\Services\Iam\Shape\ContextProviderKeyDefinition;
use Aws\Services\Iam\Shape\DelegationPermission;
use Aws\Services\Iam\Shape\DelegationRequest;
use Aws\Services\Iam\Shape\DeletionTaskFailureReasonType;
use Aws\Services\Iam\Shape\DeletionTaskStatusType;
use Aws\Services\Iam\Shape\EntityDetails;
use Aws\Services\Iam\Shape\EntityInfo;
use Aws\Services\Iam\Shape\EntityType;
use Aws\Services\Iam\Shape\ErrorDetails;
use Aws\Services\Iam\Shape\EvaluationResult;
use Aws\Services\Iam\Shape\FeatureType;
use Aws\Services\Iam\Shape\Group;
use Aws\Services\Iam\Shape\GroupDetail;
use Aws\Services\Iam\Shape\InlinePolicy;
use Aws\Services\Iam\Shape\InlinePolicyIdentifierType;
use Aws\Services\Iam\Shape\InstanceProfile;
use Aws\Services\Iam\Shape\ListPoliciesGrantingServiceAccessEntry;
use Aws\Services\Iam\Shape\LoginProfile;
use Aws\Services\Iam\Shape\MFADevice;
use Aws\Services\Iam\Shape\ManagedPolicyDetail;
use Aws\Services\Iam\Shape\OpenIDConnectProviderListEntry;
use Aws\Services\Iam\Shape\OrderedOrganizationPolicyType;
use Aws\Services\Iam\Shape\OrganizationsDecisionDetail;
use Aws\Services\Iam\Shape\ParameterDefinition;
use Aws\Services\Iam\Shape\PasswordPolicy;
use Aws\Services\Iam\Shape\PermissionsBoundaryAttachmentType;
use Aws\Services\Iam\Shape\PermissionsBoundaryDecisionDetail;
use Aws\Services\Iam\Shape\Policy;
use Aws\Services\Iam\Shape\PolicyDetail;
use Aws\Services\Iam\Shape\PolicyEvaluationDecisionType;
use Aws\Services\Iam\Shape\PolicyGrantingServiceAccess;
use Aws\Services\Iam\Shape\PolicyGroup;
use Aws\Services\Iam\Shape\PolicyIdentifier;
use Aws\Services\Iam\Shape\PolicyIdentifierPolicyType;
use Aws\Services\Iam\Shape\PolicyParameter;
use Aws\Services\Iam\Shape\PolicyParameterTypeEnum;
use Aws\Services\Iam\Shape\PolicyRole;
use Aws\Services\Iam\Shape\PolicySourceType;
use Aws\Services\Iam\Shape\PolicyUsageType;
use Aws\Services\Iam\Shape\PolicyUser;
use Aws\Services\Iam\Shape\PolicyVersion;
use Aws\Services\Iam\Shape\Position;
use Aws\Services\Iam\Shape\ReplacementValueEntry;
use Aws\Services\Iam\Shape\ReportFormatType;
use Aws\Services\Iam\Shape\ReportStateType;
use Aws\Services\Iam\Shape\ResourceSpecificResult;
use Aws\Services\Iam\Shape\Role;
use Aws\Services\Iam\Shape\RoleDetail;
use Aws\Services\Iam\Shape\RoleLastUsed;
use Aws\Services\Iam\Shape\RoleTemplateVersion;
use Aws\Services\Iam\Shape\RoleUsageType;
use Aws\Services\Iam\Shape\SAMLKeyHashEntry;
use Aws\Services\Iam\Shape\SAMLPrivateKey;
use Aws\Services\Iam\Shape\SAMLProviderListEntry;
use Aws\Services\Iam\Shape\SSHPublicKey;
use Aws\Services\Iam\Shape\SSHPublicKeyMetadata;
use Aws\Services\Iam\Shape\ServerCertificate;
use Aws\Services\Iam\Shape\ServerCertificateMetadata;
use Aws\Services\Iam\Shape\ServiceLastAccessed;
use Aws\Services\Iam\Shape\ServiceSpecificCredential;
use Aws\Services\Iam\Shape\ServiceSpecificCredentialMetadata;
use Aws\Services\Iam\Shape\SigningCertificate;
use Aws\Services\Iam\Shape\SourceRoleTemplate;
use Aws\Services\Iam\Shape\Statement;
use Aws\Services\Iam\Shape\Tag;
use Aws\Services\Iam\Shape\TagTemplate;
use Aws\Services\Iam\Shape\TrackedActionLastAccessed;
use Aws\Services\Iam\Shape\User;
use Aws\Services\Iam\Shape\UserDetail;
use Aws\Services\Iam\Shape\VirtualMFADevice;
use Aws\Services\Iam\Shape\WorkloadIdentityJwtOutboundSignerDetail;
use Aws\Services\Iam\Shape\WorkloadIdentityJwtSignerConfiguration;
use Aws\Services\Iam\Shape\WorkloadIdentityOutboundSignerConfiguration;
use Aws\Services\Iam\Shape\WorkloadIdentityOutboundSignerDetailConfiguration;
use Aws\Services\Iam\Shape\WorkloadIdentityOutboundSignerSummary;
use Aws\Services\Iam\Shape\WorkloadIdentityOutboundSigners;
use Aws\Services\Iam\Shape\WorkloadIdentityPrivateCa;
use Aws\Services\Iam\Shape\WorkloadIdentityProviderListEntry;
use Aws\Services\Iam\Shape\WorkloadIdentityReplacementValueEntry;
use Aws\Services\Iam\Shape\WorkloadIdentityResourceScopeType;
use Aws\Services\Iam\Shape\WorkloadIdentityTemplateDefinitionType;
use Aws\Services\Iam\Shape\WorkloadIdentityTemplateDeletionStatusType;
use Aws\Services\Iam\Shape\WorkloadIdentityTemplateSummary;
use Aws\Services\Iam\Shape\WorkloadIdentityX509OutboundSignerDetail;
use Aws\Services\Iam\Shape\assertionEncryptionModeType;
use Aws\Services\Iam\Shape\assignmentStatusType;
use Aws\Services\Iam\Shape\encodingType;
use Aws\Services\Iam\Shape\globalEndpointTokenVersion;
use Aws\Services\Iam\Shape\jobStatusType;
use Aws\Services\Iam\Shape\managedByTypeType;
use Aws\Services\Iam\Shape\parameterTypeType;
use Aws\Services\Iam\Shape\permissionCheckResultType;
use Aws\Services\Iam\Shape\permissionCheckStatusType;
use Aws\Services\Iam\Shape\policyOwnerEntityType;
use Aws\Services\Iam\Shape\policyScopeType;
use Aws\Services\Iam\Shape\policyType;
use Aws\Services\Iam\Shape\sortKeyType;
use Aws\Services\Iam\Shape\stateType;
use Aws\Services\Iam\Shape\statusType;
use Aws\Services\Iam\Shape\summaryKeyType;
use Aws\Services\Iam\Shape\summaryStateType;
use Aws\Services\Iam\Shape\workloadIdentityOutboundSignerDeletionStatusType;
use Aws\Services\Iam\Shape\workloadIdentityOutboundSignerStatusType;
use Aws\Services\Iam\Shape\workloadIdentityOutboundSignerTypeType;
use Aws\Services\Iam\Shape\workloadIdentityProviderSchemeType;
use Aws\Services\Iam\Shape\workloadIdentityProviderScopeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Shape\ShapeType;

/**
 * Centralized schema registry for all shapes in this service.
 *
 * Stores Schema objects as lazy public static properties.
 * Each structure has a dedicated member initializer.
 */
final class Schemas
{
    public static Schema $AcceptDelegationRequestRequest;
    public static Schema $AccessDetail;
    public static Schema $AccessKey;
    public static Schema $AccessKeyLastUsed;
    public static Schema $AccessKeyMetadata;
    public static Schema $AccountNotManagementOrDelegatedAdministratorException;
    public static Schema $AcquireRoleRequest;
    public static Schema $AcquireRoleResponse;
    public static Schema $AddClientIDToOpenIDConnectProviderRequest;
    public static Schema $AddRoleToInstanceProfileRequest;
    public static Schema $AddUserToGroupRequest;
    public static Schema $AssociateDelegationRequestRequest;
    public static Schema $AttachGroupPolicyRequest;
    public static Schema $AttachRolePolicyRequest;
    public static Schema $AttachUserPolicyRequest;
    public static Schema $AttachedPermissionsBoundary;
    public static Schema $AttachedPolicy;
    public static Schema $CallerIsNotManagementAccountException;
    public static Schema $ChangePasswordRequest;
    public static Schema $ConcurrentModificationException;
    public static Schema $ContextEntry;
    public static Schema $ContextProvider;
    public static Schema $ContextProviderKeyDefinition;
    public static Schema $CreateAccessKeyRequest;
    public static Schema $CreateAccessKeyResponse;
    public static Schema $CreateAccountAliasRequest;
    public static Schema $CreateDelegationRequestRequest;
    public static Schema $CreateDelegationRequestResponse;
    public static Schema $CreateGroupRequest;
    public static Schema $CreateGroupResponse;
    public static Schema $CreateInstanceProfileRequest;
    public static Schema $CreateInstanceProfileResponse;
    public static Schema $CreateLoginProfileRequest;
    public static Schema $CreateLoginProfileResponse;
    public static Schema $CreateOpenIDConnectProviderRequest;
    public static Schema $CreateOpenIDConnectProviderResponse;
    public static Schema $CreatePolicyRequest;
    public static Schema $CreatePolicyResponse;
    public static Schema $CreatePolicyVersionRequest;
    public static Schema $CreatePolicyVersionResponse;
    public static Schema $CreateRoleRequest;
    public static Schema $CreateRoleResponse;
    public static Schema $CreateSAMLProviderRequest;
    public static Schema $CreateSAMLProviderResponse;
    public static Schema $CreateServiceLinkedRoleRequest;
    public static Schema $CreateServiceLinkedRoleResponse;
    public static Schema $CreateServiceSpecificCredentialRequest;
    public static Schema $CreateServiceSpecificCredentialResponse;
    public static Schema $CreateUserRequest;
    public static Schema $CreateUserResponse;
    public static Schema $CreateVirtualMFADeviceRequest;
    public static Schema $CreateVirtualMFADeviceResponse;
    public static Schema $CreateWorkloadIdentityProviderOutboundSignerRequest;
    public static Schema $CreateWorkloadIdentityProviderOutboundSignerResponse;
    public static Schema $CreateWorkloadIdentityProviderRequest;
    public static Schema $CreateWorkloadIdentityProviderResponse;
    public static Schema $CreateWorkloadIdentityTemplateRequest;
    public static Schema $CreateWorkloadIdentityTemplateResponse;
    public static Schema $CredentialReportExpiredException;
    public static Schema $CredentialReportNotPresentException;
    public static Schema $CredentialReportNotReadyException;
    public static Schema $DeactivateMFADeviceRequest;
    public static Schema $DelegationPermission;
    public static Schema $DelegationRequest;
    public static Schema $DeleteAccessKeyRequest;
    public static Schema $DeleteAccountAliasRequest;
    public static Schema $DeleteConflictException;
    public static Schema $DeleteGroupPolicyRequest;
    public static Schema $DeleteGroupRequest;
    public static Schema $DeleteInstanceProfileRequest;
    public static Schema $DeleteLoginProfileRequest;
    public static Schema $DeleteOpenIDConnectProviderRequest;
    public static Schema $DeletePolicyRequest;
    public static Schema $DeletePolicyVersionRequest;
    public static Schema $DeleteRolePermissionsBoundaryRequest;
    public static Schema $DeleteRolePolicyRequest;
    public static Schema $DeleteRoleRequest;
    public static Schema $DeleteSAMLProviderRequest;
    public static Schema $DeleteSSHPublicKeyRequest;
    public static Schema $DeleteServerCertificateRequest;
    public static Schema $DeleteServiceLinkedRoleRequest;
    public static Schema $DeleteServiceLinkedRoleResponse;
    public static Schema $DeleteServiceSpecificCredentialRequest;
    public static Schema $DeleteSigningCertificateRequest;
    public static Schema $DeleteUserPermissionsBoundaryRequest;
    public static Schema $DeleteUserPolicyRequest;
    public static Schema $DeleteUserRequest;
    public static Schema $DeleteVirtualMFADeviceRequest;
    public static Schema $DeleteWorkloadIdentityProviderOutboundSignerRequest;
    public static Schema $DeleteWorkloadIdentityProviderOutboundSignerResponse;
    public static Schema $DeleteWorkloadIdentityProviderRequest;
    public static Schema $DeleteWorkloadIdentityProviderResourcePolicyRequest;
    public static Schema $DeleteWorkloadIdentityProviderResourcePolicyResponse;
    public static Schema $DeleteWorkloadIdentityProviderResponse;
    public static Schema $DeleteWorkloadIdentityTemplateAttestationPolicyRequest;
    public static Schema $DeleteWorkloadIdentityTemplateAttestationPolicyResponse;
    public static Schema $DeleteWorkloadIdentityTemplateRequest;
    public static Schema $DeleteWorkloadIdentityTemplateResponse;
    public static Schema $DeletionTaskFailureReasonType;
    public static Schema $DetachGroupPolicyRequest;
    public static Schema $DetachRolePolicyRequest;
    public static Schema $DetachUserPolicyRequest;
    public static Schema $DisableOrganizationLevelResourcesRequest;
    public static Schema $DisableOrganizationLevelResourcesResponse;
    public static Schema $DisableOrganizationsRootCredentialsManagementRequest;
    public static Schema $DisableOrganizationsRootCredentialsManagementResponse;
    public static Schema $DisableOrganizationsRootSessionsRequest;
    public static Schema $DisableOrganizationsRootSessionsResponse;
    public static Schema $DisableWorkloadIdentityProviderOutboundSignerRequest;
    public static Schema $DisableWorkloadIdentityProviderOutboundSignerResponse;
    public static Schema $DuplicateCertificateException;
    public static Schema $DuplicateSSHPublicKeyException;
    public static Schema $EnableMFADeviceRequest;
    public static Schema $EnableOrganizationLevelResourcesRequest;
    public static Schema $EnableOrganizationLevelResourcesResponse;
    public static Schema $EnableOrganizationsRootCredentialsManagementRequest;
    public static Schema $EnableOrganizationsRootCredentialsManagementResponse;
    public static Schema $EnableOrganizationsRootSessionsRequest;
    public static Schema $EnableOrganizationsRootSessionsResponse;
    public static Schema $EnableOutboundWebIdentityFederationResponse;
    public static Schema $EnableWorkloadIdentityProviderOutboundSignerRequest;
    public static Schema $EnableWorkloadIdentityProviderOutboundSignerResponse;
    public static Schema $EntityAlreadyExistsException;
    public static Schema $EntityDetails;
    public static Schema $EntityInfo;
    public static Schema $EntityTemporarilyUnmodifiableException;
    public static Schema $ErrorDetails;
    public static Schema $EvaluationResult;
    public static Schema $FeatureDisabledException;
    public static Schema $FeatureEnabledException;
    public static Schema $GenerateCredentialReportResponse;
    public static Schema $GenerateOrganizationsAccessReportRequest;
    public static Schema $GenerateOrganizationsAccessReportResponse;
    public static Schema $GenerateServiceLastAccessedDetailsRequest;
    public static Schema $GenerateServiceLastAccessedDetailsResponse;
    public static Schema $GetAccessKeyLastUsedRequest;
    public static Schema $GetAccessKeyLastUsedResponse;
    public static Schema $GetAccountAuthorizationDetailsRequest;
    public static Schema $GetAccountAuthorizationDetailsResponse;
    public static Schema $GetAccountPasswordPolicyResponse;
    public static Schema $GetAccountPropertiesRequest;
    public static Schema $GetAccountPropertiesResponse;
    public static Schema $GetAccountSummaryResponse;
    public static Schema $GetContextKeysForCustomPolicyRequest;
    public static Schema $GetContextKeysForPolicyResponse;
    public static Schema $GetContextKeysForPrincipalPolicyRequest;
    public static Schema $GetCredentialReportResponse;
    public static Schema $GetDelegationRequestRequest;
    public static Schema $GetDelegationRequestResponse;
    public static Schema $GetGroupPolicyRequest;
    public static Schema $GetGroupPolicyResponse;
    public static Schema $GetGroupRequest;
    public static Schema $GetGroupResponse;
    public static Schema $GetHumanReadableSummaryRequest;
    public static Schema $GetHumanReadableSummaryResponse;
    public static Schema $GetInstanceProfileRequest;
    public static Schema $GetInstanceProfileResponse;
    public static Schema $GetLoginProfileRequest;
    public static Schema $GetLoginProfileResponse;
    public static Schema $GetMFADeviceRequest;
    public static Schema $GetMFADeviceResponse;
    public static Schema $GetOpenIDConnectProviderRequest;
    public static Schema $GetOpenIDConnectProviderResponse;
    public static Schema $GetOrganizationsAccessReportRequest;
    public static Schema $GetOrganizationsAccessReportResponse;
    public static Schema $GetOutboundWebIdentityFederationInfoResponse;
    public static Schema $GetPolicyRequest;
    public static Schema $GetPolicyResponse;
    public static Schema $GetPolicyVersionRequest;
    public static Schema $GetPolicyVersionResponse;
    public static Schema $GetRolePolicyRequest;
    public static Schema $GetRolePolicyResponse;
    public static Schema $GetRoleRequest;
    public static Schema $GetRoleResponse;
    public static Schema $GetRoleTemplateVersionRequest;
    public static Schema $GetRoleTemplateVersionResponse;
    public static Schema $GetSAMLProviderRequest;
    public static Schema $GetSAMLProviderResponse;
    public static Schema $GetSSHPublicKeyRequest;
    public static Schema $GetSSHPublicKeyResponse;
    public static Schema $GetServerCertificateRequest;
    public static Schema $GetServerCertificateResponse;
    public static Schema $GetServiceLastAccessedDetailsRequest;
    public static Schema $GetServiceLastAccessedDetailsResponse;
    public static Schema $GetServiceLastAccessedDetailsWithEntitiesRequest;
    public static Schema $GetServiceLastAccessedDetailsWithEntitiesResponse;
    public static Schema $GetServiceLinkedRoleDeletionStatusRequest;
    public static Schema $GetServiceLinkedRoleDeletionStatusResponse;
    public static Schema $GetUserPolicyRequest;
    public static Schema $GetUserPolicyResponse;
    public static Schema $GetUserRequest;
    public static Schema $GetUserResponse;
    public static Schema $GetWorkloadIdentityProviderDeletionStatusRequest;
    public static Schema $GetWorkloadIdentityProviderDeletionStatusResponse;
    public static Schema $GetWorkloadIdentityProviderRequest;
    public static Schema $GetWorkloadIdentityProviderResourcePolicyRequest;
    public static Schema $GetWorkloadIdentityProviderResourcePolicyResponse;
    public static Schema $GetWorkloadIdentityProviderResponse;
    public static Schema $GetWorkloadIdentityTemplateAttestationPolicyRequest;
    public static Schema $GetWorkloadIdentityTemplateAttestationPolicyResponse;
    public static Schema $GetWorkloadIdentityTemplateRequest;
    public static Schema $GetWorkloadIdentityTemplateResponse;
    public static Schema $Group;
    public static Schema $GroupDetail;
    public static Schema $InlinePolicy;
    public static Schema $InlinePolicyIdentifierType;
    public static Schema $InstanceProfile;
    public static Schema $InvalidAuthenticationCodeException;
    public static Schema $InvalidCertificateException;
    public static Schema $InvalidInputException;
    public static Schema $InvalidPublicKeyException;
    public static Schema $InvalidUserTypeException;
    public static Schema $KeyPairMismatchException;
    public static Schema $LimitExceededException;
    public static Schema $ListAccessKeysRequest;
    public static Schema $ListAccessKeysResponse;
    public static Schema $ListAccountAliasesRequest;
    public static Schema $ListAccountAliasesResponse;
    public static Schema $ListAttachedGroupPoliciesRequest;
    public static Schema $ListAttachedGroupPoliciesResponse;
    public static Schema $ListAttachedRolePoliciesRequest;
    public static Schema $ListAttachedRolePoliciesResponse;
    public static Schema $ListAttachedUserPoliciesRequest;
    public static Schema $ListAttachedUserPoliciesResponse;
    public static Schema $ListDelegationRequestsRequest;
    public static Schema $ListDelegationRequestsResponse;
    public static Schema $ListEntitiesForPolicyRequest;
    public static Schema $ListEntitiesForPolicyResponse;
    public static Schema $ListGroupPoliciesRequest;
    public static Schema $ListGroupPoliciesResponse;
    public static Schema $ListGroupsForUserRequest;
    public static Schema $ListGroupsForUserResponse;
    public static Schema $ListGroupsRequest;
    public static Schema $ListGroupsResponse;
    public static Schema $ListInstanceProfileTagsRequest;
    public static Schema $ListInstanceProfileTagsResponse;
    public static Schema $ListInstanceProfilesForRoleRequest;
    public static Schema $ListInstanceProfilesForRoleResponse;
    public static Schema $ListInstanceProfilesRequest;
    public static Schema $ListInstanceProfilesResponse;
    public static Schema $ListMFADeviceTagsRequest;
    public static Schema $ListMFADeviceTagsResponse;
    public static Schema $ListMFADevicesRequest;
    public static Schema $ListMFADevicesResponse;
    public static Schema $ListOpenIDConnectProviderTagsRequest;
    public static Schema $ListOpenIDConnectProviderTagsResponse;
    public static Schema $ListOpenIDConnectProvidersRequest;
    public static Schema $ListOpenIDConnectProvidersResponse;
    public static Schema $ListOrganizationsFeaturesRequest;
    public static Schema $ListOrganizationsFeaturesResponse;
    public static Schema $ListPoliciesGrantingServiceAccessEntry;
    public static Schema $ListPoliciesGrantingServiceAccessRequest;
    public static Schema $ListPoliciesGrantingServiceAccessResponse;
    public static Schema $ListPoliciesRequest;
    public static Schema $ListPoliciesResponse;
    public static Schema $ListPolicyTagsRequest;
    public static Schema $ListPolicyTagsResponse;
    public static Schema $ListPolicyVersionsRequest;
    public static Schema $ListPolicyVersionsResponse;
    public static Schema $ListRolePoliciesRequest;
    public static Schema $ListRolePoliciesResponse;
    public static Schema $ListRoleTagsRequest;
    public static Schema $ListRoleTagsResponse;
    public static Schema $ListRolesRequest;
    public static Schema $ListRolesResponse;
    public static Schema $ListSAMLProviderTagsRequest;
    public static Schema $ListSAMLProviderTagsResponse;
    public static Schema $ListSAMLProvidersRequest;
    public static Schema $ListSAMLProvidersResponse;
    public static Schema $ListSSHPublicKeysRequest;
    public static Schema $ListSSHPublicKeysResponse;
    public static Schema $ListServerCertificateTagsRequest;
    public static Schema $ListServerCertificateTagsResponse;
    public static Schema $ListServerCertificatesRequest;
    public static Schema $ListServerCertificatesResponse;
    public static Schema $ListServiceSpecificCredentialsRequest;
    public static Schema $ListServiceSpecificCredentialsResponse;
    public static Schema $ListSigningCertificatesRequest;
    public static Schema $ListSigningCertificatesResponse;
    public static Schema $ListUserPoliciesRequest;
    public static Schema $ListUserPoliciesResponse;
    public static Schema $ListUserTagsRequest;
    public static Schema $ListUserTagsResponse;
    public static Schema $ListUsersRequest;
    public static Schema $ListUsersResponse;
    public static Schema $ListVirtualMFADevicesRequest;
    public static Schema $ListVirtualMFADevicesResponse;
    public static Schema $ListWorkloadIdentityProviderOutboundSignersRequest;
    public static Schema $ListWorkloadIdentityProviderOutboundSignersResponse;
    public static Schema $ListWorkloadIdentityProviderTagsRequest;
    public static Schema $ListWorkloadIdentityProviderTagsResponse;
    public static Schema $ListWorkloadIdentityProvidersRequest;
    public static Schema $ListWorkloadIdentityProvidersResponse;
    public static Schema $ListWorkloadIdentityTemplateTagsRequest;
    public static Schema $ListWorkloadIdentityTemplateTagsResponse;
    public static Schema $ListWorkloadIdentityTemplatesRequest;
    public static Schema $ListWorkloadIdentityTemplatesResponse;
    public static Schema $LoginProfile;
    public static Schema $MFADevice;
    public static Schema $MalformedCertificateException;
    public static Schema $MalformedPolicyDocumentException;
    public static Schema $ManagedPolicyDetail;
    public static Schema $NameConflictException;
    public static Schema $NoSuchEntityException;
    public static Schema $OpenIDConnectProviderListEntry;
    public static Schema $OpenIdIdpCommunicationErrorException;
    public static Schema $OrderedOrganizationPolicyType;
    public static Schema $OrganizationLevelResourcesExistException;
    public static Schema $OrganizationNotFoundException;
    public static Schema $OrganizationNotInAllFeaturesModeException;
    public static Schema $OrganizationsDecisionDetail;
    public static Schema $ParameterDefinition;
    public static Schema $PasswordPolicy;
    public static Schema $PasswordPolicyViolationException;
    public static Schema $PermissionsBoundaryDecisionDetail;
    public static Schema $Policy;
    public static Schema $PolicyDetail;
    public static Schema $PolicyEvaluationException;
    public static Schema $PolicyGrantingServiceAccess;
    public static Schema $PolicyGroup;
    public static Schema $PolicyNotAttachableException;
    public static Schema $PolicyParameter;
    public static Schema $PolicyRole;
    public static Schema $PolicyUser;
    public static Schema $PolicyVersion;
    public static Schema $Position;
    public static Schema $PutAccountPropertiesRequest;
    public static Schema $PutAccountPropertiesResponse;
    public static Schema $PutGroupPolicyRequest;
    public static Schema $PutRolePermissionsBoundaryRequest;
    public static Schema $PutRolePolicyRequest;
    public static Schema $PutUserPermissionsBoundaryRequest;
    public static Schema $PutUserPolicyRequest;
    public static Schema $PutWorkloadIdentityProviderResourcePolicyRequest;
    public static Schema $PutWorkloadIdentityProviderResourcePolicyResponse;
    public static Schema $PutWorkloadIdentityTemplateAttestationPolicyRequest;
    public static Schema $PutWorkloadIdentityTemplateAttestationPolicyResponse;
    public static Schema $RejectDelegationRequestRequest;
    public static Schema $RemoveClientIDFromOpenIDConnectProviderRequest;
    public static Schema $RemoveRoleFromInstanceProfileRequest;
    public static Schema $RemoveUserFromGroupRequest;
    public static Schema $ReplacementValueEntry;
    public static Schema $ReportGenerationLimitExceededException;
    public static Schema $ResetServiceSpecificCredentialRequest;
    public static Schema $ResetServiceSpecificCredentialResponse;
    public static Schema $ResourceSpecificResult;
    public static Schema $ResyncMFADeviceRequest;
    public static Schema $Role;
    public static Schema $RoleDetail;
    public static Schema $RoleLastUsed;
    public static Schema $RoleModifiedException;
    public static Schema $RoleTemplateDisabledException;
    public static Schema $RoleTemplateVersion;
    public static Schema $RoleUsageType;
    public static Schema $SAMLKeyHashEntry;
    public static Schema $SAMLPrivateKey;
    public static Schema $SAMLProviderListEntry;
    public static Schema $SSHPublicKey;
    public static Schema $SSHPublicKeyMetadata;
    public static Schema $SendDelegationTokenRequest;
    public static Schema $ServerCertificate;
    public static Schema $ServerCertificateMetadata;
    public static Schema $ServiceAccessNotEnabledException;
    public static Schema $ServiceFailureException;
    public static Schema $ServiceLastAccessed;
    public static Schema $ServiceNotSupportedException;
    public static Schema $ServiceSpecificCredential;
    public static Schema $ServiceSpecificCredentialMetadata;
    public static Schema $SetDefaultPolicyVersionRequest;
    public static Schema $SetSecurityTokenServicePreferencesRequest;
    public static Schema $SigningCertificate;
    public static Schema $SimulateCustomPolicyRequest;
    public static Schema $SimulatePolicyResponse;
    public static Schema $SimulatePrincipalPolicyRequest;
    public static Schema $SourceRoleTemplate;
    public static Schema $Statement;
    public static Schema $Tag;
    public static Schema $TagInstanceProfileRequest;
    public static Schema $TagMFADeviceRequest;
    public static Schema $TagOpenIDConnectProviderRequest;
    public static Schema $TagPolicyRequest;
    public static Schema $TagRoleRequest;
    public static Schema $TagSAMLProviderRequest;
    public static Schema $TagServerCertificateRequest;
    public static Schema $TagTemplate;
    public static Schema $TagUserRequest;
    public static Schema $TagWorkloadIdentityProviderRequest;
    public static Schema $TagWorkloadIdentityTemplateRequest;
    public static Schema $TrackedActionLastAccessed;
    public static Schema $UnmodifiableEntityException;
    public static Schema $UnrecognizedPublicKeyEncodingException;
    public static Schema $UntagInstanceProfileRequest;
    public static Schema $UntagMFADeviceRequest;
    public static Schema $UntagOpenIDConnectProviderRequest;
    public static Schema $UntagPolicyRequest;
    public static Schema $UntagRoleRequest;
    public static Schema $UntagSAMLProviderRequest;
    public static Schema $UntagServerCertificateRequest;
    public static Schema $UntagUserRequest;
    public static Schema $UntagWorkloadIdentityProviderRequest;
    public static Schema $UntagWorkloadIdentityTemplateRequest;
    public static Schema $UpdateAccessKeyRequest;
    public static Schema $UpdateAccountPasswordPolicyRequest;
    public static Schema $UpdateAssumeRolePolicyRequest;
    public static Schema $UpdateDelegationRequestRequest;
    public static Schema $UpdateGroupRequest;
    public static Schema $UpdateLoginProfileRequest;
    public static Schema $UpdateOpenIDConnectProviderRequest;
    public static Schema $UpdateOpenIDConnectProviderThumbprintRequest;
    public static Schema $UpdateRoleDescriptionRequest;
    public static Schema $UpdateRoleDescriptionResponse;
    public static Schema $UpdateRoleRequest;
    public static Schema $UpdateRoleResponse;
    public static Schema $UpdateSAMLProviderRequest;
    public static Schema $UpdateSAMLProviderResponse;
    public static Schema $UpdateSSHPublicKeyRequest;
    public static Schema $UpdateServerCertificateRequest;
    public static Schema $UpdateServiceSpecificCredentialRequest;
    public static Schema $UpdateSigningCertificateRequest;
    public static Schema $UpdateUserRequest;
    public static Schema $UpdateWorkloadIdentityProviderOutboundSignerRequest;
    public static Schema $UpdateWorkloadIdentityProviderOutboundSignerResponse;
    public static Schema $UploadSSHPublicKeyRequest;
    public static Schema $UploadSSHPublicKeyResponse;
    public static Schema $UploadServerCertificateRequest;
    public static Schema $UploadServerCertificateResponse;
    public static Schema $UploadSigningCertificateRequest;
    public static Schema $UploadSigningCertificateResponse;
    public static Schema $User;
    public static Schema $UserDetail;
    public static Schema $VirtualMFADevice;
    public static Schema $WorkloadIdentityJwtOutboundSignerDetail;
    public static Schema $WorkloadIdentityJwtSignerConfiguration;
    public static Schema $WorkloadIdentityOutboundSignerSummary;
    public static Schema $WorkloadIdentityOutboundSigners;
    public static Schema $WorkloadIdentityPrivateCa;
    public static Schema $WorkloadIdentityProviderListEntry;
    public static Schema $WorkloadIdentityReplacementValueEntry;
    public static Schema $WorkloadIdentityTemplateDefinitionType;
    public static Schema $WorkloadIdentityTemplateSummary;
    public static Schema $WorkloadIdentityX509OutboundSignerDetail;
    public static Schema $PolicyIdentifier;
    public static Schema $WorkloadIdentityOutboundSignerConfiguration;
    public static Schema $WorkloadIdentityOutboundSignerDetailConfiguration;
    public static Schema $AccessAdvisorUsageGranularityType;
    public static Schema $AttachmentType;
    public static Schema $ContextKeyTypeEnum;
    public static Schema $DeletionTaskStatusType;
    public static Schema $EntityType;
    public static Schema $FeatureType;
    public static Schema $PermissionsBoundaryAttachmentType;
    public static Schema $PolicyEvaluationDecisionType;
    public static Schema $PolicyIdentifierPolicyType;
    public static Schema $PolicyParameterTypeEnum;
    public static Schema $PolicySourceType;
    public static Schema $PolicyUsageType;
    public static Schema $ReportFormatType;
    public static Schema $ReportStateType;
    public static Schema $WorkloadIdentityResourceScopeType;
    public static Schema $WorkloadIdentityTemplateDeletionStatusType;
    public static Schema $assertionEncryptionModeType;
    public static Schema $assignmentStatusType;
    public static Schema $encodingType;
    public static Schema $globalEndpointTokenVersion;
    public static Schema $jobStatusType;
    public static Schema $managedByTypeType;
    public static Schema $parameterTypeType;
    public static Schema $permissionCheckResultType;
    public static Schema $permissionCheckStatusType;
    public static Schema $policyOwnerEntityType;
    public static Schema $policyScopeType;
    public static Schema $policyType;
    public static Schema $sortKeyType;
    public static Schema $stateType;
    public static Schema $statusType;
    public static Schema $summaryKeyType;
    public static Schema $summaryStateType;
    public static Schema $workloadIdentityOutboundSignerDeletionStatusType;
    public static Schema $workloadIdentityOutboundSignerStatusType;
    public static Schema $workloadIdentityOutboundSignerTypeType;
    public static Schema $workloadIdentityProviderSchemeType;
    public static Schema $workloadIdentityProviderScopeType;

    public static function acceptDelegationRequestRequest(): Schema
    {
        if (isset(self::$AcceptDelegationRequestRequest)) {
            return self::$AcceptDelegationRequestRequest;
        }

        return self::$AcceptDelegationRequestRequest = new Schema(
            id: 'com.amazonaws.iam#AcceptDelegationRequestRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AcceptDelegationRequestRequest$DelegationRequestId', type: ShapeType::String_, memberName: 'DelegationRequestId', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: AcceptDelegationRequestRequest::class
        );
    }

    public static function accessDetail(): Schema
    {
        if (isset(self::$AccessDetail)) {
            return self::$AccessDetail;
        }

        return self::$AccessDetail = new Schema(
            id: 'com.amazonaws.iam#AccessDetail',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AccessDetail$ServiceName', type: ShapeType::String_, memberName: 'ServiceName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AccessDetail$ServiceNamespace', type: ShapeType::String_, memberName: 'ServiceNamespace', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AccessDetail$Region', type: ShapeType::String_, memberName: 'Region', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#AccessDetail$EntityPath', type: ShapeType::String_, memberName: 'EntityPath', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#AccessDetail$LastAuthenticatedTime', type: ShapeType::Timestamp, memberName: 'LastAuthenticatedTime', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#AccessDetail$TotalAuthenticatedEntities', type: ShapeType::Integer, memberName: 'TotalAuthenticatedEntities', memberIndex: 5)
            ],
            targetClass: AccessDetail::class
        );
    }

    public static function accessKey(): Schema
    {
        if (isset(self::$AccessKey)) {
            return self::$AccessKey;
        }

        return self::$AccessKey = new Schema(
            id: 'com.amazonaws.iam#AccessKey',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AccessKey$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AccessKey$AccessKeyId', type: ShapeType::String_, memberName: 'AccessKeyId', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AccessKey$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 2, traits: [14 => true], targetClass: statusType::class),
                new Schema(id: 'com.amazonaws.iam#AccessKey$SecretAccessKey', type: ShapeType::String_, memberName: 'SecretAccessKey', memberIndex: 3, traits: [14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.iam#AccessKey$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 4)
            ],
            targetClass: AccessKey::class
        );
    }

    public static function accessKeyLastUsed(): Schema
    {
        if (isset(self::$AccessKeyLastUsed)) {
            return self::$AccessKeyLastUsed;
        }

        return self::$AccessKeyLastUsed = new Schema(
            id: 'com.amazonaws.iam#AccessKeyLastUsed',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AccessKeyLastUsed$ServiceName', type: ShapeType::String_, memberName: 'ServiceName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AccessKeyLastUsed$Region', type: ShapeType::String_, memberName: 'Region', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AccessKeyLastUsed$LastUsedDate', type: ShapeType::Timestamp, memberName: 'LastUsedDate', memberIndex: 2)
            ],
            targetClass: AccessKeyLastUsed::class
        );
    }

    public static function accessKeyMetadata(): Schema
    {
        if (isset(self::$AccessKeyMetadata)) {
            return self::$AccessKeyMetadata;
        }

        return self::$AccessKeyMetadata = new Schema(
            id: 'com.amazonaws.iam#AccessKeyMetadata',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AccessKeyMetadata$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#AccessKeyMetadata$AccessKeyId', type: ShapeType::String_, memberName: 'AccessKeyId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#AccessKeyMetadata$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 2, targetClass: statusType::class),
                new Schema(id: 'com.amazonaws.iam#AccessKeyMetadata$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 3)
            ],
            targetClass: AccessKeyMetadata::class
        );
    }

    public static function accountNotManagementOrDelegatedAdministratorException(): Schema
    {
        if (isset(self::$AccountNotManagementOrDelegatedAdministratorException)) {
            return self::$AccountNotManagementOrDelegatedAdministratorException;
        }

        return self::$AccountNotManagementOrDelegatedAdministratorException = new Schema(
            id: 'com.amazonaws.iam#AccountNotManagementOrDelegatedAdministratorException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AccountNotManagementOrDelegatedAdministratorException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: AccountNotManagementOrDelegatedAdministratorException::class
        );
    }

    public static function acquireRoleRequest(): Schema
    {
        if (isset(self::$AcquireRoleRequest)) {
            return self::$AcquireRoleRequest;
        }

        return self::$AcquireRoleRequest = new Schema(
            id: 'com.amazonaws.iam#AcquireRoleRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AcquireRoleRequest$TemplateArn', type: ShapeType::String_, memberName: 'TemplateArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AcquireRoleRequest$TemplateMinorVersion', type: ShapeType::Integer, memberName: 'TemplateMinorVersion', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#AcquireRoleRequest$ReplacementValues', type: ShapeType::Map, memberName: 'ReplacementValues', memberIndex: 2, mapKey: SchemasMembers::$shared['com.amazonaws.iam#mapStringReplacementValueEntry$key'] ??= new Schema(id: 'com.amazonaws.iam#mapStringReplacementValueEntry$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.iam#mapStringReplacementValueEntry$value'] ??= new Schema(id: 'com.amazonaws.iam#mapStringReplacementValueEntry$value', type: ShapeType::Structure, memberName: 'value', memberIndex: 1, members: self::replacementValueEntry()->getMembers(), targetClass: ReplacementValueEntry::class))
            ],
            targetClass: AcquireRoleRequest::class
        );
    }

    public static function acquireRoleResponse(): Schema
    {
        if (isset(self::$AcquireRoleResponse)) {
            return self::$AcquireRoleResponse;
        }

        return self::$AcquireRoleResponse = new Schema(
            id: 'com.amazonaws.iam#AcquireRoleResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AcquireRoleResponse$Role', type: ShapeType::Structure, memberName: 'Role', memberIndex: 0, members: self::role()->getMembers(), traits: [14 => true], targetClass: Role::class)
            ],
            targetClass: AcquireRoleResponse::class
        );
    }

    public static function addClientIDToOpenIDConnectProviderRequest(): Schema
    {
        if (isset(self::$AddClientIDToOpenIDConnectProviderRequest)) {
            return self::$AddClientIDToOpenIDConnectProviderRequest;
        }

        return self::$AddClientIDToOpenIDConnectProviderRequest = new Schema(
            id: 'com.amazonaws.iam#AddClientIDToOpenIDConnectProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AddClientIDToOpenIDConnectProviderRequest$OpenIDConnectProviderArn', type: ShapeType::String_, memberName: 'OpenIDConnectProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AddClientIDToOpenIDConnectProviderRequest$ClientID', type: ShapeType::String_, memberName: 'ClientID', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: AddClientIDToOpenIDConnectProviderRequest::class
        );
    }

    public static function addRoleToInstanceProfileRequest(): Schema
    {
        if (isset(self::$AddRoleToInstanceProfileRequest)) {
            return self::$AddRoleToInstanceProfileRequest;
        }

        return self::$AddRoleToInstanceProfileRequest = new Schema(
            id: 'com.amazonaws.iam#AddRoleToInstanceProfileRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AddRoleToInstanceProfileRequest$InstanceProfileName', type: ShapeType::String_, memberName: 'InstanceProfileName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AddRoleToInstanceProfileRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: AddRoleToInstanceProfileRequest::class
        );
    }

    public static function addUserToGroupRequest(): Schema
    {
        if (isset(self::$AddUserToGroupRequest)) {
            return self::$AddUserToGroupRequest;
        }

        return self::$AddUserToGroupRequest = new Schema(
            id: 'com.amazonaws.iam#AddUserToGroupRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AddUserToGroupRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AddUserToGroupRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: AddUserToGroupRequest::class
        );
    }

    public static function associateDelegationRequestRequest(): Schema
    {
        if (isset(self::$AssociateDelegationRequestRequest)) {
            return self::$AssociateDelegationRequestRequest;
        }

        return self::$AssociateDelegationRequestRequest = new Schema(
            id: 'com.amazonaws.iam#AssociateDelegationRequestRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AssociateDelegationRequestRequest$DelegationRequestId', type: ShapeType::String_, memberName: 'DelegationRequestId', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: AssociateDelegationRequestRequest::class
        );
    }

    public static function attachGroupPolicyRequest(): Schema
    {
        if (isset(self::$AttachGroupPolicyRequest)) {
            return self::$AttachGroupPolicyRequest;
        }

        return self::$AttachGroupPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#AttachGroupPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AttachGroupPolicyRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AttachGroupPolicyRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: AttachGroupPolicyRequest::class
        );
    }

    public static function attachRolePolicyRequest(): Schema
    {
        if (isset(self::$AttachRolePolicyRequest)) {
            return self::$AttachRolePolicyRequest;
        }

        return self::$AttachRolePolicyRequest = new Schema(
            id: 'com.amazonaws.iam#AttachRolePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AttachRolePolicyRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AttachRolePolicyRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: AttachRolePolicyRequest::class
        );
    }

    public static function attachUserPolicyRequest(): Schema
    {
        if (isset(self::$AttachUserPolicyRequest)) {
            return self::$AttachUserPolicyRequest;
        }

        return self::$AttachUserPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#AttachUserPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AttachUserPolicyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#AttachUserPolicyRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: AttachUserPolicyRequest::class
        );
    }

    public static function attachedPermissionsBoundary(): Schema
    {
        if (isset(self::$AttachedPermissionsBoundary)) {
            return self::$AttachedPermissionsBoundary;
        }

        return self::$AttachedPermissionsBoundary = new Schema(
            id: 'com.amazonaws.iam#AttachedPermissionsBoundary',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AttachedPermissionsBoundary$PermissionsBoundaryType', type: ShapeType::Enum, memberName: 'PermissionsBoundaryType', memberIndex: 0, targetClass: PermissionsBoundaryAttachmentType::class),
                new Schema(id: 'com.amazonaws.iam#AttachedPermissionsBoundary$PermissionsBoundaryArn', type: ShapeType::String_, memberName: 'PermissionsBoundaryArn', memberIndex: 1)
            ],
            targetClass: AttachedPermissionsBoundary::class
        );
    }

    public static function attachedPolicy(): Schema
    {
        if (isset(self::$AttachedPolicy)) {
            return self::$AttachedPolicy;
        }

        return self::$AttachedPolicy = new Schema(
            id: 'com.amazonaws.iam#AttachedPolicy',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#AttachedPolicy$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#AttachedPolicy$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 1)
            ],
            targetClass: AttachedPolicy::class
        );
    }

    public static function callerIsNotManagementAccountException(): Schema
    {
        if (isset(self::$CallerIsNotManagementAccountException)) {
            return self::$CallerIsNotManagementAccountException;
        }

        return self::$CallerIsNotManagementAccountException = new Schema(
            id: 'com.amazonaws.iam#CallerIsNotManagementAccountException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CallerIsNotManagementAccountException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: CallerIsNotManagementAccountException::class
        );
    }

    public static function changePasswordRequest(): Schema
    {
        if (isset(self::$ChangePasswordRequest)) {
            return self::$ChangePasswordRequest;
        }

        return self::$ChangePasswordRequest = new Schema(
            id: 'com.amazonaws.iam#ChangePasswordRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ChangePasswordRequest$OldPassword', type: ShapeType::String_, memberName: 'OldPassword', memberIndex: 0, traits: [14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.iam#ChangePasswordRequest$NewPassword', type: ShapeType::String_, memberName: 'NewPassword', memberIndex: 1, traits: [14 => true, 20 => true])
            ],
            targetClass: ChangePasswordRequest::class
        );
    }

    public static function concurrentModificationException(): Schema
    {
        if (isset(self::$ConcurrentModificationException)) {
            return self::$ConcurrentModificationException;
        }

        return self::$ConcurrentModificationException = new Schema(
            id: 'com.amazonaws.iam#ConcurrentModificationException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ConcurrentModificationException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ConcurrentModificationException::class
        );
    }

    public static function contextEntry(): Schema
    {
        if (isset(self::$ContextEntry)) {
            return self::$ContextEntry;
        }

        return self::$ContextEntry = new Schema(
            id: 'com.amazonaws.iam#ContextEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ContextEntry$ContextKeyName', type: ShapeType::String_, memberName: 'ContextKeyName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ContextEntry$ContextKeyValues', type: ShapeType::List_, memberName: 'ContextKeyValues', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#ContextKeyValueListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ContextKeyValueListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#ContextEntry$ContextKeyType', type: ShapeType::Enum, memberName: 'ContextKeyType', memberIndex: 2, targetClass: ContextKeyTypeEnum::class)
            ],
            targetClass: ContextEntry::class
        );
    }

    public static function contextProvider(): Schema
    {
        if (isset(self::$ContextProvider)) {
            return self::$ContextProvider;
        }

        return self::$ContextProvider = new Schema(
            id: 'com.amazonaws.iam#ContextProvider',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ContextProvider$SubjectSourceKey', type: ShapeType::String_, memberName: 'SubjectSourceKey', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ContextProvider$KeyDefinitionList', type: ShapeType::List_, memberName: 'KeyDefinitionList', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#keyDefinitionListType$member'] ??= new Schema(id: 'com.amazonaws.iam#keyDefinitionListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::contextProviderKeyDefinition()->getMembers(), targetClass: ContextProviderKeyDefinition::class)),
                new Schema(id: 'com.amazonaws.iam#ContextProvider$SubjectTypeValue', type: ShapeType::String_, memberName: 'SubjectTypeValue', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ContextProvider$SubjectTypeSourceKey', type: ShapeType::String_, memberName: 'SubjectTypeSourceKey', memberIndex: 3)
            ],
            targetClass: ContextProvider::class
        );
    }

    public static function contextProviderKeyDefinition(): Schema
    {
        if (isset(self::$ContextProviderKeyDefinition)) {
            return self::$ContextProviderKeyDefinition;
        }

        return self::$ContextProviderKeyDefinition = new Schema(
            id: 'com.amazonaws.iam#ContextProviderKeyDefinition',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ContextProviderKeyDefinition$SourceKey', type: ShapeType::String_, memberName: 'SourceKey', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ContextProviderKeyDefinition$TargetKey', type: ShapeType::String_, memberName: 'TargetKey', memberIndex: 1)
            ],
            targetClass: ContextProviderKeyDefinition::class
        );
    }

    public static function createAccessKeyRequest(): Schema
    {
        if (isset(self::$CreateAccessKeyRequest)) {
            return self::$CreateAccessKeyRequest;
        }

        return self::$CreateAccessKeyRequest = new Schema(
            id: 'com.amazonaws.iam#CreateAccessKeyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateAccessKeyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0)
            ],
            targetClass: CreateAccessKeyRequest::class
        );
    }

    public static function createAccessKeyResponse(): Schema
    {
        if (isset(self::$CreateAccessKeyResponse)) {
            return self::$CreateAccessKeyResponse;
        }

        return self::$CreateAccessKeyResponse = new Schema(
            id: 'com.amazonaws.iam#CreateAccessKeyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateAccessKeyResponse$AccessKey', type: ShapeType::Structure, memberName: 'AccessKey', memberIndex: 0, members: self::accessKey()->getMembers(), traits: [14 => true], targetClass: AccessKey::class)
            ],
            targetClass: CreateAccessKeyResponse::class
        );
    }

    public static function createAccountAliasRequest(): Schema
    {
        if (isset(self::$CreateAccountAliasRequest)) {
            return self::$CreateAccountAliasRequest;
        }

        return self::$CreateAccountAliasRequest = new Schema(
            id: 'com.amazonaws.iam#CreateAccountAliasRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateAccountAliasRequest$AccountAlias', type: ShapeType::String_, memberName: 'AccountAlias', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: CreateAccountAliasRequest::class
        );
    }

    public static function createDelegationRequestRequest(): Schema
    {
        if (isset(self::$CreateDelegationRequestRequest)) {
            return self::$CreateDelegationRequestRequest;
        }

        return self::$CreateDelegationRequestRequest = new Schema(
            id: 'com.amazonaws.iam#CreateDelegationRequestRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateDelegationRequestRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateDelegationRequestRequest$Permissions', type: ShapeType::Structure, memberName: 'Permissions', memberIndex: 1, members: self::delegationPermission()->getMembers(), traits: [14 => true], targetClass: DelegationPermission::class),
                new Schema(id: 'com.amazonaws.iam#CreateDelegationRequestRequest$RequestorWorkflowId', type: ShapeType::String_, memberName: 'RequestorWorkflowId', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateDelegationRequestRequest$NotificationChannel', type: ShapeType::String_, memberName: 'NotificationChannel', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateDelegationRequestRequest$SessionDuration', type: ShapeType::Integer, memberName: 'SessionDuration', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateDelegationRequestRequest$OwnerAccountId', type: ShapeType::String_, memberName: 'OwnerAccountId', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#CreateDelegationRequestRequest$RequestMessage', type: ShapeType::String_, memberName: 'RequestMessage', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#CreateDelegationRequestRequest$RedirectUrl', type: ShapeType::String_, memberName: 'RedirectUrl', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#CreateDelegationRequestRequest$OnlySendByOwner', type: ShapeType::Boolean, memberName: 'OnlySendByOwner', memberIndex: 8)
            ],
            targetClass: CreateDelegationRequestRequest::class
        );
    }

    public static function createDelegationRequestResponse(): Schema
    {
        if (isset(self::$CreateDelegationRequestResponse)) {
            return self::$CreateDelegationRequestResponse;
        }

        return self::$CreateDelegationRequestResponse = new Schema(
            id: 'com.amazonaws.iam#CreateDelegationRequestResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateDelegationRequestResponse$ConsoleDeepLink', type: ShapeType::String_, memberName: 'ConsoleDeepLink', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#CreateDelegationRequestResponse$DelegationRequestId', type: ShapeType::String_, memberName: 'DelegationRequestId', memberIndex: 1)
            ],
            targetClass: CreateDelegationRequestResponse::class
        );
    }

    public static function createGroupRequest(): Schema
    {
        if (isset(self::$CreateGroupRequest)) {
            return self::$CreateGroupRequest;
        }

        return self::$CreateGroupRequest = new Schema(
            id: 'com.amazonaws.iam#CreateGroupRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateGroupRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateGroupRequest$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 1)
            ],
            targetClass: CreateGroupRequest::class
        );
    }

    public static function createGroupResponse(): Schema
    {
        if (isset(self::$CreateGroupResponse)) {
            return self::$CreateGroupResponse;
        }

        return self::$CreateGroupResponse = new Schema(
            id: 'com.amazonaws.iam#CreateGroupResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateGroupResponse$Group', type: ShapeType::Structure, memberName: 'Group', memberIndex: 0, members: self::group()->getMembers(), traits: [14 => true], targetClass: Group::class)
            ],
            targetClass: CreateGroupResponse::class
        );
    }

    public static function createInstanceProfileRequest(): Schema
    {
        if (isset(self::$CreateInstanceProfileRequest)) {
            return self::$CreateInstanceProfileRequest;
        }

        return self::$CreateInstanceProfileRequest = new Schema(
            id: 'com.amazonaws.iam#CreateInstanceProfileRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateInstanceProfileRequest$InstanceProfileName', type: ShapeType::String_, memberName: 'InstanceProfileName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateInstanceProfileRequest$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#CreateInstanceProfileRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateInstanceProfileRequest::class
        );
    }

    public static function createInstanceProfileResponse(): Schema
    {
        if (isset(self::$CreateInstanceProfileResponse)) {
            return self::$CreateInstanceProfileResponse;
        }

        return self::$CreateInstanceProfileResponse = new Schema(
            id: 'com.amazonaws.iam#CreateInstanceProfileResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateInstanceProfileResponse$InstanceProfile', type: ShapeType::Structure, memberName: 'InstanceProfile', memberIndex: 0, members: self::instanceProfile()->getMembers(), traits: [14 => true], targetClass: InstanceProfile::class)
            ],
            targetClass: CreateInstanceProfileResponse::class
        );
    }

    public static function createLoginProfileRequest(): Schema
    {
        if (isset(self::$CreateLoginProfileRequest)) {
            return self::$CreateLoginProfileRequest;
        }

        return self::$CreateLoginProfileRequest = new Schema(
            id: 'com.amazonaws.iam#CreateLoginProfileRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateLoginProfileRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#CreateLoginProfileRequest$Password', type: ShapeType::String_, memberName: 'Password', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateLoginProfileRequest$PasswordResetRequired', type: ShapeType::Boolean, memberName: 'PasswordResetRequired', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#CreateLoginProfileRequest$MaxSigninSessionDuration', type: ShapeType::Integer, memberName: 'MaxSigninSessionDuration', memberIndex: 3)
            ],
            targetClass: CreateLoginProfileRequest::class
        );
    }

    public static function createLoginProfileResponse(): Schema
    {
        if (isset(self::$CreateLoginProfileResponse)) {
            return self::$CreateLoginProfileResponse;
        }

        return self::$CreateLoginProfileResponse = new Schema(
            id: 'com.amazonaws.iam#CreateLoginProfileResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateLoginProfileResponse$LoginProfile', type: ShapeType::Structure, memberName: 'LoginProfile', memberIndex: 0, members: self::loginProfile()->getMembers(), traits: [14 => true], targetClass: LoginProfile::class)
            ],
            targetClass: CreateLoginProfileResponse::class
        );
    }

    public static function createOpenIDConnectProviderRequest(): Schema
    {
        if (isset(self::$CreateOpenIDConnectProviderRequest)) {
            return self::$CreateOpenIDConnectProviderRequest;
        }

        return self::$CreateOpenIDConnectProviderRequest = new Schema(
            id: 'com.amazonaws.iam#CreateOpenIDConnectProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateOpenIDConnectProviderRequest$Url', type: ShapeType::String_, memberName: 'Url', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateOpenIDConnectProviderRequest$ClientIDList', type: ShapeType::List_, memberName: 'ClientIDList', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#clientIDListType$member'] ??= new Schema(id: 'com.amazonaws.iam#clientIDListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#CreateOpenIDConnectProviderRequest$ThumbprintList', type: ShapeType::List_, memberName: 'ThumbprintList', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.iam#thumbprintListType$member'] ??= new Schema(id: 'com.amazonaws.iam#thumbprintListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#CreateOpenIDConnectProviderRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.iam#CreateOpenIDConnectProviderRequest$ContextProvider', type: ShapeType::Structure, memberName: 'ContextProvider', memberIndex: 4, members: self::contextProvider()->getMembers(), targetClass: ContextProvider::class),
                new Schema(id: 'com.amazonaws.iam#CreateOpenIDConnectProviderRequest$IdentityCenterInstanceArn', type: ShapeType::String_, memberName: 'IdentityCenterInstanceArn', memberIndex: 5)
            ],
            targetClass: CreateOpenIDConnectProviderRequest::class
        );
    }

    public static function createOpenIDConnectProviderResponse(): Schema
    {
        if (isset(self::$CreateOpenIDConnectProviderResponse)) {
            return self::$CreateOpenIDConnectProviderResponse;
        }

        return self::$CreateOpenIDConnectProviderResponse = new Schema(
            id: 'com.amazonaws.iam#CreateOpenIDConnectProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateOpenIDConnectProviderResponse$OpenIDConnectProviderArn', type: ShapeType::String_, memberName: 'OpenIDConnectProviderArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#CreateOpenIDConnectProviderResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateOpenIDConnectProviderResponse::class
        );
    }

    public static function createPolicyRequest(): Schema
    {
        if (isset(self::$CreatePolicyRequest)) {
            return self::$CreatePolicyRequest;
        }

        return self::$CreatePolicyRequest = new Schema(
            id: 'com.amazonaws.iam#CreatePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreatePolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreatePolicyRequest$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreatePolicyRequest$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#CreatePolicyRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#CreatePolicyRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreatePolicyRequest::class
        );
    }

    public static function createPolicyResponse(): Schema
    {
        if (isset(self::$CreatePolicyResponse)) {
            return self::$CreatePolicyResponse;
        }

        return self::$CreatePolicyResponse = new Schema(
            id: 'com.amazonaws.iam#CreatePolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreatePolicyResponse$Policy', type: ShapeType::Structure, memberName: 'Policy', memberIndex: 0, members: self::policy()->getMembers(), targetClass: Policy::class)
            ],
            targetClass: CreatePolicyResponse::class
        );
    }

    public static function createPolicyVersionRequest(): Schema
    {
        if (isset(self::$CreatePolicyVersionRequest)) {
            return self::$CreatePolicyVersionRequest;
        }

        return self::$CreatePolicyVersionRequest = new Schema(
            id: 'com.amazonaws.iam#CreatePolicyVersionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreatePolicyVersionRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreatePolicyVersionRequest$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreatePolicyVersionRequest$SetAsDefault', type: ShapeType::Boolean, memberName: 'SetAsDefault', memberIndex: 2)
            ],
            targetClass: CreatePolicyVersionRequest::class
        );
    }

    public static function createPolicyVersionResponse(): Schema
    {
        if (isset(self::$CreatePolicyVersionResponse)) {
            return self::$CreatePolicyVersionResponse;
        }

        return self::$CreatePolicyVersionResponse = new Schema(
            id: 'com.amazonaws.iam#CreatePolicyVersionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreatePolicyVersionResponse$PolicyVersion', type: ShapeType::Structure, memberName: 'PolicyVersion', memberIndex: 0, members: self::policyVersion()->getMembers(), targetClass: PolicyVersion::class)
            ],
            targetClass: CreatePolicyVersionResponse::class
        );
    }

    public static function createRoleRequest(): Schema
    {
        if (isset(self::$CreateRoleRequest)) {
            return self::$CreateRoleRequest;
        }

        return self::$CreateRoleRequest = new Schema(
            id: 'com.amazonaws.iam#CreateRoleRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateRoleRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateRoleRequest$AssumeRolePolicyDocument', type: ShapeType::String_, memberName: 'AssumeRolePolicyDocument', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateRoleRequest$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#CreateRoleRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#CreateRoleRequest$MaxSessionDuration', type: ShapeType::Integer, memberName: 'MaxSessionDuration', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#CreateRoleRequest$MaxSigninSessionDuration', type: ShapeType::Integer, memberName: 'MaxSigninSessionDuration', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#CreateRoleRequest$PermissionsBoundary', type: ShapeType::String_, memberName: 'PermissionsBoundary', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#CreateRoleRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 7, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateRoleRequest::class
        );
    }

    public static function createRoleResponse(): Schema
    {
        if (isset(self::$CreateRoleResponse)) {
            return self::$CreateRoleResponse;
        }

        return self::$CreateRoleResponse = new Schema(
            id: 'com.amazonaws.iam#CreateRoleResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateRoleResponse$Role', type: ShapeType::Structure, memberName: 'Role', memberIndex: 0, members: self::role()->getMembers(), traits: [14 => true], targetClass: Role::class)
            ],
            targetClass: CreateRoleResponse::class
        );
    }

    public static function createSAMLProviderRequest(): Schema
    {
        if (isset(self::$CreateSAMLProviderRequest)) {
            return self::$CreateSAMLProviderRequest;
        }

        return self::$CreateSAMLProviderRequest = new Schema(
            id: 'com.amazonaws.iam#CreateSAMLProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateSAMLProviderRequest$SAMLMetadataDocument', type: ShapeType::String_, memberName: 'SAMLMetadataDocument', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateSAMLProviderRequest$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateSAMLProviderRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.iam#CreateSAMLProviderRequest$AssertionEncryptionMode', type: ShapeType::Enum, memberName: 'AssertionEncryptionMode', memberIndex: 3, targetClass: assertionEncryptionModeType::class),
                new Schema(id: 'com.amazonaws.iam#CreateSAMLProviderRequest$AddPrivateKey', type: ShapeType::String_, memberName: 'AddPrivateKey', memberIndex: 4, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateSAMLProviderRequest$ContextProvider', type: ShapeType::Structure, memberName: 'ContextProvider', memberIndex: 5, members: self::contextProvider()->getMembers(), targetClass: ContextProvider::class),
                new Schema(id: 'com.amazonaws.iam#CreateSAMLProviderRequest$IdentityCenterInstanceArn', type: ShapeType::String_, memberName: 'IdentityCenterInstanceArn', memberIndex: 6)
            ],
            targetClass: CreateSAMLProviderRequest::class
        );
    }

    public static function createSAMLProviderResponse(): Schema
    {
        if (isset(self::$CreateSAMLProviderResponse)) {
            return self::$CreateSAMLProviderResponse;
        }

        return self::$CreateSAMLProviderResponse = new Schema(
            id: 'com.amazonaws.iam#CreateSAMLProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateSAMLProviderResponse$SAMLProviderArn', type: ShapeType::String_, memberName: 'SAMLProviderArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#CreateSAMLProviderResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateSAMLProviderResponse::class
        );
    }

    public static function createServiceLinkedRoleRequest(): Schema
    {
        if (isset(self::$CreateServiceLinkedRoleRequest)) {
            return self::$CreateServiceLinkedRoleRequest;
        }

        return self::$CreateServiceLinkedRoleRequest = new Schema(
            id: 'com.amazonaws.iam#CreateServiceLinkedRoleRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateServiceLinkedRoleRequest$AWSServiceName', type: ShapeType::String_, memberName: 'AWSServiceName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateServiceLinkedRoleRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#CreateServiceLinkedRoleRequest$CustomSuffix', type: ShapeType::String_, memberName: 'CustomSuffix', memberIndex: 2)
            ],
            targetClass: CreateServiceLinkedRoleRequest::class
        );
    }

    public static function createServiceLinkedRoleResponse(): Schema
    {
        if (isset(self::$CreateServiceLinkedRoleResponse)) {
            return self::$CreateServiceLinkedRoleResponse;
        }

        return self::$CreateServiceLinkedRoleResponse = new Schema(
            id: 'com.amazonaws.iam#CreateServiceLinkedRoleResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateServiceLinkedRoleResponse$Role', type: ShapeType::Structure, memberName: 'Role', memberIndex: 0, members: self::role()->getMembers(), targetClass: Role::class)
            ],
            targetClass: CreateServiceLinkedRoleResponse::class
        );
    }

    public static function createServiceSpecificCredentialRequest(): Schema
    {
        if (isset(self::$CreateServiceSpecificCredentialRequest)) {
            return self::$CreateServiceSpecificCredentialRequest;
        }

        return self::$CreateServiceSpecificCredentialRequest = new Schema(
            id: 'com.amazonaws.iam#CreateServiceSpecificCredentialRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateServiceSpecificCredentialRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateServiceSpecificCredentialRequest$ServiceName', type: ShapeType::String_, memberName: 'ServiceName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateServiceSpecificCredentialRequest$CredentialAgeDays', type: ShapeType::Integer, memberName: 'CredentialAgeDays', memberIndex: 2)
            ],
            targetClass: CreateServiceSpecificCredentialRequest::class
        );
    }

    public static function createServiceSpecificCredentialResponse(): Schema
    {
        if (isset(self::$CreateServiceSpecificCredentialResponse)) {
            return self::$CreateServiceSpecificCredentialResponse;
        }

        return self::$CreateServiceSpecificCredentialResponse = new Schema(
            id: 'com.amazonaws.iam#CreateServiceSpecificCredentialResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateServiceSpecificCredentialResponse$ServiceSpecificCredential', type: ShapeType::Structure, memberName: 'ServiceSpecificCredential', memberIndex: 0, members: self::serviceSpecificCredential()->getMembers(), targetClass: ServiceSpecificCredential::class)
            ],
            targetClass: CreateServiceSpecificCredentialResponse::class
        );
    }

    public static function createUserRequest(): Schema
    {
        if (isset(self::$CreateUserRequest)) {
            return self::$CreateUserRequest;
        }

        return self::$CreateUserRequest = new Schema(
            id: 'com.amazonaws.iam#CreateUserRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateUserRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateUserRequest$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#CreateUserRequest$PermissionsBoundary', type: ShapeType::String_, memberName: 'PermissionsBoundary', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#CreateUserRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateUserRequest::class
        );
    }

    public static function createUserResponse(): Schema
    {
        if (isset(self::$CreateUserResponse)) {
            return self::$CreateUserResponse;
        }

        return self::$CreateUserResponse = new Schema(
            id: 'com.amazonaws.iam#CreateUserResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateUserResponse$User', type: ShapeType::Structure, memberName: 'User', memberIndex: 0, members: self::user()->getMembers(), targetClass: User::class)
            ],
            targetClass: CreateUserResponse::class
        );
    }

    public static function createVirtualMFADeviceRequest(): Schema
    {
        if (isset(self::$CreateVirtualMFADeviceRequest)) {
            return self::$CreateVirtualMFADeviceRequest;
        }

        return self::$CreateVirtualMFADeviceRequest = new Schema(
            id: 'com.amazonaws.iam#CreateVirtualMFADeviceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateVirtualMFADeviceRequest$VirtualMFADeviceName', type: ShapeType::String_, memberName: 'VirtualMFADeviceName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateVirtualMFADeviceRequest$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#CreateVirtualMFADeviceRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateVirtualMFADeviceRequest::class
        );
    }

    public static function createVirtualMFADeviceResponse(): Schema
    {
        if (isset(self::$CreateVirtualMFADeviceResponse)) {
            return self::$CreateVirtualMFADeviceResponse;
        }

        return self::$CreateVirtualMFADeviceResponse = new Schema(
            id: 'com.amazonaws.iam#CreateVirtualMFADeviceResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateVirtualMFADeviceResponse$VirtualMFADevice', type: ShapeType::Structure, memberName: 'VirtualMFADevice', memberIndex: 0, members: self::virtualMFADevice()->getMembers(), traits: [14 => true], targetClass: VirtualMFADevice::class)
            ],
            targetClass: CreateVirtualMFADeviceResponse::class
        );
    }

    public static function createWorkloadIdentityProviderOutboundSignerRequest(): Schema
    {
        if (isset(self::$CreateWorkloadIdentityProviderOutboundSignerRequest)) {
            return self::$CreateWorkloadIdentityProviderOutboundSignerRequest;
        }

        return self::$CreateWorkloadIdentityProviderOutboundSignerRequest = new Schema(
            id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderOutboundSignerRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderOutboundSignerRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderOutboundSignerRequest$OutboundSigner', type: ShapeType::Union, memberName: 'OutboundSigner', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerConfiguration$X509', type: ShapeType::Structure, memberName: 'X509', memberIndex: 0, targetClass: WorkloadIdentityPrivateCa::class)], traits: [14 => true], targetClass: WorkloadIdentityOutboundSignerConfiguration::class),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderOutboundSignerRequest$SigningDelayInHours', type: ShapeType::Integer, memberName: 'SigningDelayInHours', memberIndex: 2)
            ],
            targetClass: CreateWorkloadIdentityProviderOutboundSignerRequest::class
        );
    }

    public static function createWorkloadIdentityProviderOutboundSignerResponse(): Schema
    {
        if (isset(self::$CreateWorkloadIdentityProviderOutboundSignerResponse)) {
            return self::$CreateWorkloadIdentityProviderOutboundSignerResponse;
        }

        return self::$CreateWorkloadIdentityProviderOutboundSignerResponse = new Schema(
            id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderOutboundSignerResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CreateWorkloadIdentityProviderOutboundSignerResponse::class
        );
    }

    public static function createWorkloadIdentityProviderRequest(): Schema
    {
        if (isset(self::$CreateWorkloadIdentityProviderRequest)) {
            return self::$CreateWorkloadIdentityProviderRequest;
        }

        return self::$CreateWorkloadIdentityProviderRequest = new Schema(
            id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderRequest$ProviderName', type: ShapeType::String_, memberName: 'ProviderName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderRequest$Scheme', type: ShapeType::Enum, memberName: 'Scheme', memberIndex: 1, traits: [14 => true], targetClass: workloadIdentityProviderSchemeType::class),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderRequest$WorkloadIdentityDomain', type: ShapeType::String_, memberName: 'WorkloadIdentityDomain', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderRequest$ResourceScope', type: ShapeType::Enum, memberName: 'ResourceScope', memberIndex: 4, targetClass: workloadIdentityProviderScopeType::class),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateWorkloadIdentityProviderRequest::class
        );
    }

    public static function createWorkloadIdentityProviderResponse(): Schema
    {
        if (isset(self::$CreateWorkloadIdentityProviderResponse)) {
            return self::$CreateWorkloadIdentityProviderResponse;
        }

        return self::$CreateWorkloadIdentityProviderResponse = new Schema(
            id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse$ResourceScope', type: ShapeType::Enum, memberName: 'ResourceScope', memberIndex: 1, traits: [14 => true], targetClass: workloadIdentityProviderScopeType::class),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse$ProviderName', type: ShapeType::String_, memberName: 'ProviderName', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse$ProviderId', type: ShapeType::String_, memberName: 'ProviderId', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse$Scheme', type: ShapeType::Enum, memberName: 'Scheme', memberIndex: 4, traits: [14 => true], targetClass: workloadIdentityProviderSchemeType::class),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 5, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse$WorkloadIdentityDomain', type: ShapeType::String_, memberName: 'WorkloadIdentityDomain', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse$OutboundSigners', type: ShapeType::Structure, memberName: 'OutboundSigners', memberIndex: 8, members: [new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$X509', type: ShapeType::List_, memberName: 'X509', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#workloadIdentityX509OutboundSignerListType$member'] ??= new Schema(id: 'com.amazonaws.iam#workloadIdentityX509OutboundSignerListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::workloadIdentityX509OutboundSignerDetail()->getMembers(), targetClass: WorkloadIdentityX509OutboundSignerDetail::class)), new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$Jwt', type: ShapeType::List_, memberName: 'Jwt', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#workloadIdentityJwtOutboundSignerListType$member'] ??= new Schema(id: 'com.amazonaws.iam#workloadIdentityJwtOutboundSignerListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::workloadIdentityJwtOutboundSignerDetail()->getMembers(), targetClass: WorkloadIdentityJwtOutboundSignerDetail::class)), new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$OidcIssuerUri', type: ShapeType::String_, memberName: 'OidcIssuerUri', memberIndex: 2), new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$BundleEndpointUrl', type: ShapeType::String_, memberName: 'BundleEndpointUrl', memberIndex: 3)], targetClass: WorkloadIdentityOutboundSigners::class),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityProviderResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 9, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateWorkloadIdentityProviderResponse::class
        );
    }

    public static function createWorkloadIdentityTemplateRequest(): Schema
    {
        if (isset(self::$CreateWorkloadIdentityTemplateRequest)) {
            return self::$CreateWorkloadIdentityTemplateRequest;
        }

        return self::$CreateWorkloadIdentityTemplateRequest = new Schema(
            id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateRequest$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateRequest$ResourceScope', type: ShapeType::Enum, memberName: 'ResourceScope', memberIndex: 2, targetClass: WorkloadIdentityResourceScopeType::class),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateRequest$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateRequest$PathPattern', type: ShapeType::String_, memberName: 'PathPattern', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateRequest$AttestationPolicy', type: ShapeType::String_, memberName: 'AttestationPolicy', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 7, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateRequest$TemplateDefinition', type: ShapeType::Structure, memberName: 'TemplateDefinition', memberIndex: 8, members: self::workloadIdentityTemplateDefinitionType()->getMembers(), targetClass: WorkloadIdentityTemplateDefinitionType::class)
            ],
            targetClass: CreateWorkloadIdentityTemplateRequest::class
        );
    }

    public static function createWorkloadIdentityTemplateResponse(): Schema
    {
        if (isset(self::$CreateWorkloadIdentityTemplateResponse)) {
            return self::$CreateWorkloadIdentityTemplateResponse;
        }

        return self::$CreateWorkloadIdentityTemplateResponse = new Schema(
            id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse$TemplateId', type: ShapeType::String_, memberName: 'TemplateId', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse$ResourceScope', type: ShapeType::Enum, memberName: 'ResourceScope', memberIndex: 2, traits: [14 => true], targetClass: WorkloadIdentityResourceScopeType::class),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse$PathPattern', type: ShapeType::String_, memberName: 'PathPattern', memberIndex: 5, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 6, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 8),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse$AttestationPolicy', type: ShapeType::String_, memberName: 'AttestationPolicy', memberIndex: 9),
                new Schema(id: 'com.amazonaws.iam#CreateWorkloadIdentityTemplateResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 10, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateWorkloadIdentityTemplateResponse::class
        );
    }

    public static function credentialReportExpiredException(): Schema
    {
        if (isset(self::$CredentialReportExpiredException)) {
            return self::$CredentialReportExpiredException;
        }

        return self::$CredentialReportExpiredException = new Schema(
            id: 'com.amazonaws.iam#CredentialReportExpiredException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CredentialReportExpiredException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: CredentialReportExpiredException::class
        );
    }

    public static function credentialReportNotPresentException(): Schema
    {
        if (isset(self::$CredentialReportNotPresentException)) {
            return self::$CredentialReportNotPresentException;
        }

        return self::$CredentialReportNotPresentException = new Schema(
            id: 'com.amazonaws.iam#CredentialReportNotPresentException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CredentialReportNotPresentException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: CredentialReportNotPresentException::class
        );
    }

    public static function credentialReportNotReadyException(): Schema
    {
        if (isset(self::$CredentialReportNotReadyException)) {
            return self::$CredentialReportNotReadyException;
        }

        return self::$CredentialReportNotReadyException = new Schema(
            id: 'com.amazonaws.iam#CredentialReportNotReadyException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#CredentialReportNotReadyException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: CredentialReportNotReadyException::class
        );
    }

    public static function deactivateMFADeviceRequest(): Schema
    {
        if (isset(self::$DeactivateMFADeviceRequest)) {
            return self::$DeactivateMFADeviceRequest;
        }

        return self::$DeactivateMFADeviceRequest = new Schema(
            id: 'com.amazonaws.iam#DeactivateMFADeviceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeactivateMFADeviceRequest$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeactivateMFADeviceRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1)
            ],
            targetClass: DeactivateMFADeviceRequest::class
        );
    }

    public static function delegationPermission(): Schema
    {
        if (isset(self::$DelegationPermission)) {
            return self::$DelegationPermission;
        }

        return self::$DelegationPermission = new Schema(
            id: 'com.amazonaws.iam#DelegationPermission',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DelegationPermission$PolicyTemplateArn', type: ShapeType::String_, memberName: 'PolicyTemplateArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#DelegationPermission$Parameters', type: ShapeType::List_, memberName: 'Parameters', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyParameterListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyParameterListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyParameter()->getMembers(), targetClass: PolicyParameter::class))
            ],
            targetClass: DelegationPermission::class
        );
    }

    public static function delegationRequest(): Schema
    {
        if (isset(self::$DelegationRequest)) {
            return self::$DelegationRequest;
        }

        return self::$DelegationRequest = new Schema(
            id: 'com.amazonaws.iam#DelegationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$OnlySendByOwner', type: ShapeType::Boolean, memberName: 'OnlySendByOwner', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$DelegationRequestId', type: ShapeType::String_, memberName: 'DelegationRequestId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$OwnerAccountId', type: ShapeType::String_, memberName: 'OwnerAccountId', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$RequestMessage', type: ShapeType::String_, memberName: 'RequestMessage', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$Permissions', type: ShapeType::Structure, memberName: 'Permissions', memberIndex: 5, members: self::delegationPermission()->getMembers(), targetClass: DelegationPermission::class),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$PermissionPolicy', type: ShapeType::String_, memberName: 'PermissionPolicy', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$RolePermissionRestrictionArns', type: ShapeType::List_, memberName: 'RolePermissionRestrictionArns', memberIndex: 7, listMember: SchemasMembers::$shared['com.amazonaws.iam#rolePermissionRestrictionArnListType$member'] ??= new Schema(id: 'com.amazonaws.iam#rolePermissionRestrictionArnListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$OwnerId', type: ShapeType::String_, memberName: 'OwnerId', memberIndex: 8),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$ApproverId', type: ShapeType::String_, memberName: 'ApproverId', memberIndex: 9),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$State', type: ShapeType::Enum, memberName: 'State', memberIndex: 10, targetClass: stateType::class),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$ExpirationTime', type: ShapeType::Timestamp, memberName: 'ExpirationTime', memberIndex: 11),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$RequestorId', type: ShapeType::String_, memberName: 'RequestorId', memberIndex: 12),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$RequestorName', type: ShapeType::String_, memberName: 'RequestorName', memberIndex: 13),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 14),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$SessionDuration', type: ShapeType::Integer, memberName: 'SessionDuration', memberIndex: 15),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$RedirectUrl', type: ShapeType::String_, memberName: 'RedirectUrl', memberIndex: 16),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$Notes', type: ShapeType::String_, memberName: 'Notes', memberIndex: 17),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$RejectionReason', type: ShapeType::String_, memberName: 'RejectionReason', memberIndex: 18),
                new Schema(id: 'com.amazonaws.iam#DelegationRequest$UpdatedTime', type: ShapeType::Timestamp, memberName: 'UpdatedTime', memberIndex: 19)
            ],
            targetClass: DelegationRequest::class
        );
    }

    public static function deleteAccessKeyRequest(): Schema
    {
        if (isset(self::$DeleteAccessKeyRequest)) {
            return self::$DeleteAccessKeyRequest;
        }

        return self::$DeleteAccessKeyRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteAccessKeyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteAccessKeyRequest$AccessKeyId', type: ShapeType::String_, memberName: 'AccessKeyId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeleteAccessKeyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1)
            ],
            targetClass: DeleteAccessKeyRequest::class
        );
    }

    public static function deleteAccountAliasRequest(): Schema
    {
        if (isset(self::$DeleteAccountAliasRequest)) {
            return self::$DeleteAccountAliasRequest;
        }

        return self::$DeleteAccountAliasRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteAccountAliasRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteAccountAliasRequest$AccountAlias', type: ShapeType::String_, memberName: 'AccountAlias', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteAccountAliasRequest::class
        );
    }

    public static function deleteConflictException(): Schema
    {
        if (isset(self::$DeleteConflictException)) {
            return self::$DeleteConflictException;
        }

        return self::$DeleteConflictException = new Schema(
            id: 'com.amazonaws.iam#DeleteConflictException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteConflictException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: DeleteConflictException::class
        );
    }

    public static function deleteGroupPolicyRequest(): Schema
    {
        if (isset(self::$DeleteGroupPolicyRequest)) {
            return self::$DeleteGroupPolicyRequest;
        }

        return self::$DeleteGroupPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteGroupPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteGroupPolicyRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeleteGroupPolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: DeleteGroupPolicyRequest::class
        );
    }

    public static function deleteGroupRequest(): Schema
    {
        if (isset(self::$DeleteGroupRequest)) {
            return self::$DeleteGroupRequest;
        }

        return self::$DeleteGroupRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteGroupRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteGroupRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteGroupRequest::class
        );
    }

    public static function deleteInstanceProfileRequest(): Schema
    {
        if (isset(self::$DeleteInstanceProfileRequest)) {
            return self::$DeleteInstanceProfileRequest;
        }

        return self::$DeleteInstanceProfileRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteInstanceProfileRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteInstanceProfileRequest$InstanceProfileName', type: ShapeType::String_, memberName: 'InstanceProfileName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteInstanceProfileRequest::class
        );
    }

    public static function deleteLoginProfileRequest(): Schema
    {
        if (isset(self::$DeleteLoginProfileRequest)) {
            return self::$DeleteLoginProfileRequest;
        }

        return self::$DeleteLoginProfileRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteLoginProfileRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteLoginProfileRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0)
            ],
            targetClass: DeleteLoginProfileRequest::class
        );
    }

    public static function deleteOpenIDConnectProviderRequest(): Schema
    {
        if (isset(self::$DeleteOpenIDConnectProviderRequest)) {
            return self::$DeleteOpenIDConnectProviderRequest;
        }

        return self::$DeleteOpenIDConnectProviderRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteOpenIDConnectProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteOpenIDConnectProviderRequest$OpenIDConnectProviderArn', type: ShapeType::String_, memberName: 'OpenIDConnectProviderArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteOpenIDConnectProviderRequest::class
        );
    }

    public static function deletePolicyRequest(): Schema
    {
        if (isset(self::$DeletePolicyRequest)) {
            return self::$DeletePolicyRequest;
        }

        return self::$DeletePolicyRequest = new Schema(
            id: 'com.amazonaws.iam#DeletePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeletePolicyRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeletePolicyRequest::class
        );
    }

    public static function deletePolicyVersionRequest(): Schema
    {
        if (isset(self::$DeletePolicyVersionRequest)) {
            return self::$DeletePolicyVersionRequest;
        }

        return self::$DeletePolicyVersionRequest = new Schema(
            id: 'com.amazonaws.iam#DeletePolicyVersionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeletePolicyVersionRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeletePolicyVersionRequest$VersionId', type: ShapeType::String_, memberName: 'VersionId', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: DeletePolicyVersionRequest::class
        );
    }

    public static function deleteRolePermissionsBoundaryRequest(): Schema
    {
        if (isset(self::$DeleteRolePermissionsBoundaryRequest)) {
            return self::$DeleteRolePermissionsBoundaryRequest;
        }

        return self::$DeleteRolePermissionsBoundaryRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteRolePermissionsBoundaryRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteRolePermissionsBoundaryRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteRolePermissionsBoundaryRequest::class
        );
    }

    public static function deleteRolePolicyRequest(): Schema
    {
        if (isset(self::$DeleteRolePolicyRequest)) {
            return self::$DeleteRolePolicyRequest;
        }

        return self::$DeleteRolePolicyRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteRolePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteRolePolicyRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeleteRolePolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: DeleteRolePolicyRequest::class
        );
    }

    public static function deleteRoleRequest(): Schema
    {
        if (isset(self::$DeleteRoleRequest)) {
            return self::$DeleteRoleRequest;
        }

        return self::$DeleteRoleRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteRoleRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteRoleRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteRoleRequest::class
        );
    }

    public static function deleteSAMLProviderRequest(): Schema
    {
        if (isset(self::$DeleteSAMLProviderRequest)) {
            return self::$DeleteSAMLProviderRequest;
        }

        return self::$DeleteSAMLProviderRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteSAMLProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteSAMLProviderRequest$SAMLProviderArn', type: ShapeType::String_, memberName: 'SAMLProviderArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteSAMLProviderRequest::class
        );
    }

    public static function deleteSSHPublicKeyRequest(): Schema
    {
        if (isset(self::$DeleteSSHPublicKeyRequest)) {
            return self::$DeleteSSHPublicKeyRequest;
        }

        return self::$DeleteSSHPublicKeyRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteSSHPublicKeyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteSSHPublicKeyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeleteSSHPublicKeyRequest$SSHPublicKeyId', type: ShapeType::String_, memberName: 'SSHPublicKeyId', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: DeleteSSHPublicKeyRequest::class
        );
    }

    public static function deleteServerCertificateRequest(): Schema
    {
        if (isset(self::$DeleteServerCertificateRequest)) {
            return self::$DeleteServerCertificateRequest;
        }

        return self::$DeleteServerCertificateRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteServerCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteServerCertificateRequest$ServerCertificateName', type: ShapeType::String_, memberName: 'ServerCertificateName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteServerCertificateRequest::class
        );
    }

    public static function deleteServiceLinkedRoleRequest(): Schema
    {
        if (isset(self::$DeleteServiceLinkedRoleRequest)) {
            return self::$DeleteServiceLinkedRoleRequest;
        }

        return self::$DeleteServiceLinkedRoleRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteServiceLinkedRoleRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteServiceLinkedRoleRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteServiceLinkedRoleRequest::class
        );
    }

    public static function deleteServiceLinkedRoleResponse(): Schema
    {
        if (isset(self::$DeleteServiceLinkedRoleResponse)) {
            return self::$DeleteServiceLinkedRoleResponse;
        }

        return self::$DeleteServiceLinkedRoleResponse = new Schema(
            id: 'com.amazonaws.iam#DeleteServiceLinkedRoleResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteServiceLinkedRoleResponse$DeletionTaskId', type: ShapeType::String_, memberName: 'DeletionTaskId', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteServiceLinkedRoleResponse::class
        );
    }

    public static function deleteServiceSpecificCredentialRequest(): Schema
    {
        if (isset(self::$DeleteServiceSpecificCredentialRequest)) {
            return self::$DeleteServiceSpecificCredentialRequest;
        }

        return self::$DeleteServiceSpecificCredentialRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteServiceSpecificCredentialRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteServiceSpecificCredentialRequest$ServiceSpecificCredentialId', type: ShapeType::String_, memberName: 'ServiceSpecificCredentialId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeleteServiceSpecificCredentialRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1)
            ],
            targetClass: DeleteServiceSpecificCredentialRequest::class
        );
    }

    public static function deleteSigningCertificateRequest(): Schema
    {
        if (isset(self::$DeleteSigningCertificateRequest)) {
            return self::$DeleteSigningCertificateRequest;
        }

        return self::$DeleteSigningCertificateRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteSigningCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteSigningCertificateRequest$CertificateId', type: ShapeType::String_, memberName: 'CertificateId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeleteSigningCertificateRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1)
            ],
            targetClass: DeleteSigningCertificateRequest::class
        );
    }

    public static function deleteUserPermissionsBoundaryRequest(): Schema
    {
        if (isset(self::$DeleteUserPermissionsBoundaryRequest)) {
            return self::$DeleteUserPermissionsBoundaryRequest;
        }

        return self::$DeleteUserPermissionsBoundaryRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteUserPermissionsBoundaryRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteUserPermissionsBoundaryRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteUserPermissionsBoundaryRequest::class
        );
    }

    public static function deleteUserPolicyRequest(): Schema
    {
        if (isset(self::$DeleteUserPolicyRequest)) {
            return self::$DeleteUserPolicyRequest;
        }

        return self::$DeleteUserPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteUserPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteUserPolicyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeleteUserPolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: DeleteUserPolicyRequest::class
        );
    }

    public static function deleteUserRequest(): Schema
    {
        if (isset(self::$DeleteUserRequest)) {
            return self::$DeleteUserRequest;
        }

        return self::$DeleteUserRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteUserRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteUserRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteUserRequest::class
        );
    }

    public static function deleteVirtualMFADeviceRequest(): Schema
    {
        if (isset(self::$DeleteVirtualMFADeviceRequest)) {
            return self::$DeleteVirtualMFADeviceRequest;
        }

        return self::$DeleteVirtualMFADeviceRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteVirtualMFADeviceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteVirtualMFADeviceRequest$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteVirtualMFADeviceRequest::class
        );
    }

    public static function deleteWorkloadIdentityProviderOutboundSignerRequest(): Schema
    {
        if (isset(self::$DeleteWorkloadIdentityProviderOutboundSignerRequest)) {
            return self::$DeleteWorkloadIdentityProviderOutboundSignerRequest;
        }

        return self::$DeleteWorkloadIdentityProviderOutboundSignerRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderOutboundSignerRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderOutboundSignerRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderOutboundSignerRequest$OutboundSigner', type: ShapeType::Union, memberName: 'OutboundSigner', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerConfiguration$X509', type: ShapeType::Structure, memberName: 'X509', memberIndex: 0, targetClass: WorkloadIdentityPrivateCa::class)], traits: [14 => true], targetClass: WorkloadIdentityOutboundSignerConfiguration::class)
            ],
            targetClass: DeleteWorkloadIdentityProviderOutboundSignerRequest::class
        );
    }

    public static function deleteWorkloadIdentityProviderOutboundSignerResponse(): Schema
    {
        if (isset(self::$DeleteWorkloadIdentityProviderOutboundSignerResponse)) {
            return self::$DeleteWorkloadIdentityProviderOutboundSignerResponse;
        }

        return self::$DeleteWorkloadIdentityProviderOutboundSignerResponse = new Schema(
            id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderOutboundSignerResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderOutboundSignerResponse$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderOutboundSignerResponse$OutboundSigner', type: ShapeType::Union, memberName: 'OutboundSigner', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerConfiguration$X509', type: ShapeType::Structure, memberName: 'X509', memberIndex: 0, targetClass: WorkloadIdentityPrivateCa::class)], traits: [14 => true], targetClass: WorkloadIdentityOutboundSignerConfiguration::class),
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderOutboundSignerResponse$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 2, traits: [14 => true], targetClass: workloadIdentityOutboundSignerDeletionStatusType::class)
            ],
            targetClass: DeleteWorkloadIdentityProviderOutboundSignerResponse::class
        );
    }

    public static function deleteWorkloadIdentityProviderRequest(): Schema
    {
        if (isset(self::$DeleteWorkloadIdentityProviderRequest)) {
            return self::$DeleteWorkloadIdentityProviderRequest;
        }

        return self::$DeleteWorkloadIdentityProviderRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteWorkloadIdentityProviderRequest::class
        );
    }

    public static function deleteWorkloadIdentityProviderResourcePolicyRequest(): Schema
    {
        if (isset(self::$DeleteWorkloadIdentityProviderResourcePolicyRequest)) {
            return self::$DeleteWorkloadIdentityProviderResourcePolicyRequest;
        }

        return self::$DeleteWorkloadIdentityProviderResourcePolicyRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderResourcePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderResourcePolicyRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteWorkloadIdentityProviderResourcePolicyRequest::class
        );
    }

    public static function deleteWorkloadIdentityProviderResourcePolicyResponse(): Schema
    {
        if (isset(self::$DeleteWorkloadIdentityProviderResourcePolicyResponse)) {
            return self::$DeleteWorkloadIdentityProviderResourcePolicyResponse;
        }

        return self::$DeleteWorkloadIdentityProviderResourcePolicyResponse = new Schema(
            id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderResourcePolicyResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteWorkloadIdentityProviderResourcePolicyResponse::class
        );
    }

    public static function deleteWorkloadIdentityProviderResponse(): Schema
    {
        if (isset(self::$DeleteWorkloadIdentityProviderResponse)) {
            return self::$DeleteWorkloadIdentityProviderResponse;
        }

        return self::$DeleteWorkloadIdentityProviderResponse = new Schema(
            id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityProviderResponse$DeletionTaskId', type: ShapeType::String_, memberName: 'DeletionTaskId', memberIndex: 0)
            ],
            targetClass: DeleteWorkloadIdentityProviderResponse::class
        );
    }

    public static function deleteWorkloadIdentityTemplateAttestationPolicyRequest(): Schema
    {
        if (isset(self::$DeleteWorkloadIdentityTemplateAttestationPolicyRequest)) {
            return self::$DeleteWorkloadIdentityTemplateAttestationPolicyRequest;
        }

        return self::$DeleteWorkloadIdentityTemplateAttestationPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteWorkloadIdentityTemplateAttestationPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityTemplateAttestationPolicyRequest$WorkloadIdentityTemplateArn', type: ShapeType::String_, memberName: 'WorkloadIdentityTemplateArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteWorkloadIdentityTemplateAttestationPolicyRequest::class
        );
    }

    public static function deleteWorkloadIdentityTemplateAttestationPolicyResponse(): Schema
    {
        if (isset(self::$DeleteWorkloadIdentityTemplateAttestationPolicyResponse)) {
            return self::$DeleteWorkloadIdentityTemplateAttestationPolicyResponse;
        }

        return self::$DeleteWorkloadIdentityTemplateAttestationPolicyResponse = new Schema(
            id: 'com.amazonaws.iam#DeleteWorkloadIdentityTemplateAttestationPolicyResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteWorkloadIdentityTemplateAttestationPolicyResponse::class
        );
    }

    public static function deleteWorkloadIdentityTemplateRequest(): Schema
    {
        if (isset(self::$DeleteWorkloadIdentityTemplateRequest)) {
            return self::$DeleteWorkloadIdentityTemplateRequest;
        }

        return self::$DeleteWorkloadIdentityTemplateRequest = new Schema(
            id: 'com.amazonaws.iam#DeleteWorkloadIdentityTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityTemplateRequest$WorkloadIdentityTemplateArn', type: ShapeType::String_, memberName: 'WorkloadIdentityTemplateArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteWorkloadIdentityTemplateRequest::class
        );
    }

    public static function deleteWorkloadIdentityTemplateResponse(): Schema
    {
        if (isset(self::$DeleteWorkloadIdentityTemplateResponse)) {
            return self::$DeleteWorkloadIdentityTemplateResponse;
        }

        return self::$DeleteWorkloadIdentityTemplateResponse = new Schema(
            id: 'com.amazonaws.iam#DeleteWorkloadIdentityTemplateResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityTemplateResponse$WorkloadIdentityTemplateArn', type: ShapeType::String_, memberName: 'WorkloadIdentityTemplateArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DeleteWorkloadIdentityTemplateResponse$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, traits: [14 => true], targetClass: WorkloadIdentityTemplateDeletionStatusType::class)
            ],
            targetClass: DeleteWorkloadIdentityTemplateResponse::class
        );
    }

    public static function deletionTaskFailureReasonType(): Schema
    {
        if (isset(self::$DeletionTaskFailureReasonType)) {
            return self::$DeletionTaskFailureReasonType;
        }

        return self::$DeletionTaskFailureReasonType = new Schema(
            id: 'com.amazonaws.iam#DeletionTaskFailureReasonType',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DeletionTaskFailureReasonType$Reason', type: ShapeType::String_, memberName: 'Reason', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#DeletionTaskFailureReasonType$RoleUsageList', type: ShapeType::List_, memberName: 'RoleUsageList', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#RoleUsageListType$member'] ??= new Schema(id: 'com.amazonaws.iam#RoleUsageListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::roleUsageType()->getMembers(), targetClass: RoleUsageType::class))
            ],
            targetClass: DeletionTaskFailureReasonType::class
        );
    }

    public static function detachGroupPolicyRequest(): Schema
    {
        if (isset(self::$DetachGroupPolicyRequest)) {
            return self::$DetachGroupPolicyRequest;
        }

        return self::$DetachGroupPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#DetachGroupPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DetachGroupPolicyRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DetachGroupPolicyRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: DetachGroupPolicyRequest::class
        );
    }

    public static function detachRolePolicyRequest(): Schema
    {
        if (isset(self::$DetachRolePolicyRequest)) {
            return self::$DetachRolePolicyRequest;
        }

        return self::$DetachRolePolicyRequest = new Schema(
            id: 'com.amazonaws.iam#DetachRolePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DetachRolePolicyRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DetachRolePolicyRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: DetachRolePolicyRequest::class
        );
    }

    public static function detachUserPolicyRequest(): Schema
    {
        if (isset(self::$DetachUserPolicyRequest)) {
            return self::$DetachUserPolicyRequest;
        }

        return self::$DetachUserPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#DetachUserPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DetachUserPolicyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DetachUserPolicyRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: DetachUserPolicyRequest::class
        );
    }

    public static function disableOrganizationLevelResourcesRequest(): Schema
    {
        if (isset(self::$DisableOrganizationLevelResourcesRequest)) {
            return self::$DisableOrganizationLevelResourcesRequest;
        }

        return self::$DisableOrganizationLevelResourcesRequest = new Schema(
            id: 'com.amazonaws.iam#DisableOrganizationLevelResourcesRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DisableOrganizationLevelResourcesRequest::class
        );
    }

    public static function disableOrganizationLevelResourcesResponse(): Schema
    {
        if (isset(self::$DisableOrganizationLevelResourcesResponse)) {
            return self::$DisableOrganizationLevelResourcesResponse;
        }

        return self::$DisableOrganizationLevelResourcesResponse = new Schema(
            id: 'com.amazonaws.iam#DisableOrganizationLevelResourcesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DisableOrganizationLevelResourcesResponse$OrganizationId', type: ShapeType::String_, memberName: 'OrganizationId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#DisableOrganizationLevelResourcesResponse$EnabledFeatures', type: ShapeType::List_, memberName: 'EnabledFeatures', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#FeaturesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#FeaturesListType$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: FeatureType::class))
            ],
            targetClass: DisableOrganizationLevelResourcesResponse::class
        );
    }

    public static function disableOrganizationsRootCredentialsManagementRequest(): Schema
    {
        if (isset(self::$DisableOrganizationsRootCredentialsManagementRequest)) {
            return self::$DisableOrganizationsRootCredentialsManagementRequest;
        }

        return self::$DisableOrganizationsRootCredentialsManagementRequest = new Schema(
            id: 'com.amazonaws.iam#DisableOrganizationsRootCredentialsManagementRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DisableOrganizationsRootCredentialsManagementRequest::class
        );
    }

    public static function disableOrganizationsRootCredentialsManagementResponse(): Schema
    {
        if (isset(self::$DisableOrganizationsRootCredentialsManagementResponse)) {
            return self::$DisableOrganizationsRootCredentialsManagementResponse;
        }

        return self::$DisableOrganizationsRootCredentialsManagementResponse = new Schema(
            id: 'com.amazonaws.iam#DisableOrganizationsRootCredentialsManagementResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DisableOrganizationsRootCredentialsManagementResponse$OrganizationId', type: ShapeType::String_, memberName: 'OrganizationId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#DisableOrganizationsRootCredentialsManagementResponse$EnabledFeatures', type: ShapeType::List_, memberName: 'EnabledFeatures', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#FeaturesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#FeaturesListType$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: FeatureType::class))
            ],
            targetClass: DisableOrganizationsRootCredentialsManagementResponse::class
        );
    }

    public static function disableOrganizationsRootSessionsRequest(): Schema
    {
        if (isset(self::$DisableOrganizationsRootSessionsRequest)) {
            return self::$DisableOrganizationsRootSessionsRequest;
        }

        return self::$DisableOrganizationsRootSessionsRequest = new Schema(
            id: 'com.amazonaws.iam#DisableOrganizationsRootSessionsRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DisableOrganizationsRootSessionsRequest::class
        );
    }

    public static function disableOrganizationsRootSessionsResponse(): Schema
    {
        if (isset(self::$DisableOrganizationsRootSessionsResponse)) {
            return self::$DisableOrganizationsRootSessionsResponse;
        }

        return self::$DisableOrganizationsRootSessionsResponse = new Schema(
            id: 'com.amazonaws.iam#DisableOrganizationsRootSessionsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DisableOrganizationsRootSessionsResponse$OrganizationId', type: ShapeType::String_, memberName: 'OrganizationId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#DisableOrganizationsRootSessionsResponse$EnabledFeatures', type: ShapeType::List_, memberName: 'EnabledFeatures', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#FeaturesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#FeaturesListType$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: FeatureType::class))
            ],
            targetClass: DisableOrganizationsRootSessionsResponse::class
        );
    }

    public static function disableWorkloadIdentityProviderOutboundSignerRequest(): Schema
    {
        if (isset(self::$DisableWorkloadIdentityProviderOutboundSignerRequest)) {
            return self::$DisableWorkloadIdentityProviderOutboundSignerRequest;
        }

        return self::$DisableWorkloadIdentityProviderOutboundSignerRequest = new Schema(
            id: 'com.amazonaws.iam#DisableWorkloadIdentityProviderOutboundSignerRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DisableWorkloadIdentityProviderOutboundSignerRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#DisableWorkloadIdentityProviderOutboundSignerRequest$SignerType', type: ShapeType::Enum, memberName: 'SignerType', memberIndex: 1, traits: [14 => true], targetClass: workloadIdentityOutboundSignerTypeType::class)
            ],
            targetClass: DisableWorkloadIdentityProviderOutboundSignerRequest::class
        );
    }

    public static function disableWorkloadIdentityProviderOutboundSignerResponse(): Schema
    {
        if (isset(self::$DisableWorkloadIdentityProviderOutboundSignerResponse)) {
            return self::$DisableWorkloadIdentityProviderOutboundSignerResponse;
        }

        return self::$DisableWorkloadIdentityProviderOutboundSignerResponse = new Schema(
            id: 'com.amazonaws.iam#DisableWorkloadIdentityProviderOutboundSignerResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DisableWorkloadIdentityProviderOutboundSignerResponse::class
        );
    }

    public static function duplicateCertificateException(): Schema
    {
        if (isset(self::$DuplicateCertificateException)) {
            return self::$DuplicateCertificateException;
        }

        return self::$DuplicateCertificateException = new Schema(
            id: 'com.amazonaws.iam#DuplicateCertificateException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DuplicateCertificateException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: DuplicateCertificateException::class
        );
    }

    public static function duplicateSSHPublicKeyException(): Schema
    {
        if (isset(self::$DuplicateSSHPublicKeyException)) {
            return self::$DuplicateSSHPublicKeyException;
        }

        return self::$DuplicateSSHPublicKeyException = new Schema(
            id: 'com.amazonaws.iam#DuplicateSSHPublicKeyException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#DuplicateSSHPublicKeyException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: DuplicateSSHPublicKeyException::class
        );
    }

    public static function enableMFADeviceRequest(): Schema
    {
        if (isset(self::$EnableMFADeviceRequest)) {
            return self::$EnableMFADeviceRequest;
        }

        return self::$EnableMFADeviceRequest = new Schema(
            id: 'com.amazonaws.iam#EnableMFADeviceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#EnableMFADeviceRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#EnableMFADeviceRequest$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#EnableMFADeviceRequest$AuthenticationCode1', type: ShapeType::String_, memberName: 'AuthenticationCode1', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#EnableMFADeviceRequest$AuthenticationCode2', type: ShapeType::String_, memberName: 'AuthenticationCode2', memberIndex: 3, traits: [14 => true])
            ],
            targetClass: EnableMFADeviceRequest::class
        );
    }

    public static function enableOrganizationLevelResourcesRequest(): Schema
    {
        if (isset(self::$EnableOrganizationLevelResourcesRequest)) {
            return self::$EnableOrganizationLevelResourcesRequest;
        }

        return self::$EnableOrganizationLevelResourcesRequest = new Schema(
            id: 'com.amazonaws.iam#EnableOrganizationLevelResourcesRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: EnableOrganizationLevelResourcesRequest::class
        );
    }

    public static function enableOrganizationLevelResourcesResponse(): Schema
    {
        if (isset(self::$EnableOrganizationLevelResourcesResponse)) {
            return self::$EnableOrganizationLevelResourcesResponse;
        }

        return self::$EnableOrganizationLevelResourcesResponse = new Schema(
            id: 'com.amazonaws.iam#EnableOrganizationLevelResourcesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#EnableOrganizationLevelResourcesResponse$OrganizationId', type: ShapeType::String_, memberName: 'OrganizationId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#EnableOrganizationLevelResourcesResponse$EnabledFeatures', type: ShapeType::List_, memberName: 'EnabledFeatures', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#FeaturesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#FeaturesListType$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: FeatureType::class))
            ],
            targetClass: EnableOrganizationLevelResourcesResponse::class
        );
    }

    public static function enableOrganizationsRootCredentialsManagementRequest(): Schema
    {
        if (isset(self::$EnableOrganizationsRootCredentialsManagementRequest)) {
            return self::$EnableOrganizationsRootCredentialsManagementRequest;
        }

        return self::$EnableOrganizationsRootCredentialsManagementRequest = new Schema(
            id: 'com.amazonaws.iam#EnableOrganizationsRootCredentialsManagementRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: EnableOrganizationsRootCredentialsManagementRequest::class
        );
    }

    public static function enableOrganizationsRootCredentialsManagementResponse(): Schema
    {
        if (isset(self::$EnableOrganizationsRootCredentialsManagementResponse)) {
            return self::$EnableOrganizationsRootCredentialsManagementResponse;
        }

        return self::$EnableOrganizationsRootCredentialsManagementResponse = new Schema(
            id: 'com.amazonaws.iam#EnableOrganizationsRootCredentialsManagementResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#EnableOrganizationsRootCredentialsManagementResponse$OrganizationId', type: ShapeType::String_, memberName: 'OrganizationId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#EnableOrganizationsRootCredentialsManagementResponse$EnabledFeatures', type: ShapeType::List_, memberName: 'EnabledFeatures', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#FeaturesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#FeaturesListType$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: FeatureType::class))
            ],
            targetClass: EnableOrganizationsRootCredentialsManagementResponse::class
        );
    }

    public static function enableOrganizationsRootSessionsRequest(): Schema
    {
        if (isset(self::$EnableOrganizationsRootSessionsRequest)) {
            return self::$EnableOrganizationsRootSessionsRequest;
        }

        return self::$EnableOrganizationsRootSessionsRequest = new Schema(
            id: 'com.amazonaws.iam#EnableOrganizationsRootSessionsRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: EnableOrganizationsRootSessionsRequest::class
        );
    }

    public static function enableOrganizationsRootSessionsResponse(): Schema
    {
        if (isset(self::$EnableOrganizationsRootSessionsResponse)) {
            return self::$EnableOrganizationsRootSessionsResponse;
        }

        return self::$EnableOrganizationsRootSessionsResponse = new Schema(
            id: 'com.amazonaws.iam#EnableOrganizationsRootSessionsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#EnableOrganizationsRootSessionsResponse$OrganizationId', type: ShapeType::String_, memberName: 'OrganizationId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#EnableOrganizationsRootSessionsResponse$EnabledFeatures', type: ShapeType::List_, memberName: 'EnabledFeatures', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#FeaturesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#FeaturesListType$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: FeatureType::class))
            ],
            targetClass: EnableOrganizationsRootSessionsResponse::class
        );
    }

    public static function enableOutboundWebIdentityFederationResponse(): Schema
    {
        if (isset(self::$EnableOutboundWebIdentityFederationResponse)) {
            return self::$EnableOutboundWebIdentityFederationResponse;
        }

        return self::$EnableOutboundWebIdentityFederationResponse = new Schema(
            id: 'com.amazonaws.iam#EnableOutboundWebIdentityFederationResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#EnableOutboundWebIdentityFederationResponse$IssuerIdentifier', type: ShapeType::String_, memberName: 'IssuerIdentifier', memberIndex: 0)
            ],
            targetClass: EnableOutboundWebIdentityFederationResponse::class
        );
    }

    public static function enableWorkloadIdentityProviderOutboundSignerRequest(): Schema
    {
        if (isset(self::$EnableWorkloadIdentityProviderOutboundSignerRequest)) {
            return self::$EnableWorkloadIdentityProviderOutboundSignerRequest;
        }

        return self::$EnableWorkloadIdentityProviderOutboundSignerRequest = new Schema(
            id: 'com.amazonaws.iam#EnableWorkloadIdentityProviderOutboundSignerRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#EnableWorkloadIdentityProviderOutboundSignerRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#EnableWorkloadIdentityProviderOutboundSignerRequest$SignerType', type: ShapeType::Enum, memberName: 'SignerType', memberIndex: 1, traits: [14 => true], targetClass: workloadIdentityOutboundSignerTypeType::class),
                new Schema(id: 'com.amazonaws.iam#EnableWorkloadIdentityProviderOutboundSignerRequest$SigningDelayInHours', type: ShapeType::Integer, memberName: 'SigningDelayInHours', memberIndex: 2)
            ],
            targetClass: EnableWorkloadIdentityProviderOutboundSignerRequest::class
        );
    }

    public static function enableWorkloadIdentityProviderOutboundSignerResponse(): Schema
    {
        if (isset(self::$EnableWorkloadIdentityProviderOutboundSignerResponse)) {
            return self::$EnableWorkloadIdentityProviderOutboundSignerResponse;
        }

        return self::$EnableWorkloadIdentityProviderOutboundSignerResponse = new Schema(
            id: 'com.amazonaws.iam#EnableWorkloadIdentityProviderOutboundSignerResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: EnableWorkloadIdentityProviderOutboundSignerResponse::class
        );
    }

    public static function entityAlreadyExistsException(): Schema
    {
        if (isset(self::$EntityAlreadyExistsException)) {
            return self::$EntityAlreadyExistsException;
        }

        return self::$EntityAlreadyExistsException = new Schema(
            id: 'com.amazonaws.iam#EntityAlreadyExistsException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#EntityAlreadyExistsException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: EntityAlreadyExistsException::class
        );
    }

    public static function entityDetails(): Schema
    {
        if (isset(self::$EntityDetails)) {
            return self::$EntityDetails;
        }

        return self::$EntityDetails = new Schema(
            id: 'com.amazonaws.iam#EntityDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#EntityDetails$EntityInfo', type: ShapeType::Structure, memberName: 'EntityInfo', memberIndex: 0, members: self::entityInfo()->getMembers(), traits: [14 => true], targetClass: EntityInfo::class),
                new Schema(id: 'com.amazonaws.iam#EntityDetails$LastAuthenticated', type: ShapeType::Timestamp, memberName: 'LastAuthenticated', memberIndex: 1)
            ],
            targetClass: EntityDetails::class
        );
    }

    public static function entityInfo(): Schema
    {
        if (isset(self::$EntityInfo)) {
            return self::$EntityInfo;
        }

        return self::$EntityInfo = new Schema(
            id: 'com.amazonaws.iam#EntityInfo',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#EntityInfo$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#EntityInfo$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#EntityInfo$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 2, traits: [14 => true], targetClass: policyOwnerEntityType::class),
                new Schema(id: 'com.amazonaws.iam#EntityInfo$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#EntityInfo$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 4)
            ],
            targetClass: EntityInfo::class
        );
    }

    public static function entityTemporarilyUnmodifiableException(): Schema
    {
        if (isset(self::$EntityTemporarilyUnmodifiableException)) {
            return self::$EntityTemporarilyUnmodifiableException;
        }

        return self::$EntityTemporarilyUnmodifiableException = new Schema(
            id: 'com.amazonaws.iam#EntityTemporarilyUnmodifiableException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#EntityTemporarilyUnmodifiableException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: EntityTemporarilyUnmodifiableException::class
        );
    }

    public static function errorDetails(): Schema
    {
        if (isset(self::$ErrorDetails)) {
            return self::$ErrorDetails;
        }

        return self::$ErrorDetails = new Schema(
            id: 'com.amazonaws.iam#ErrorDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ErrorDetails$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ErrorDetails$Code', type: ShapeType::String_, memberName: 'Code', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: ErrorDetails::class
        );
    }

    public static function evaluationResult(): Schema
    {
        if (isset(self::$EvaluationResult)) {
            return self::$EvaluationResult;
        }

        return self::$EvaluationResult = new Schema(
            id: 'com.amazonaws.iam#EvaluationResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#EvaluationResult$EvalActionName', type: ShapeType::String_, memberName: 'EvalActionName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#EvaluationResult$EvalDecision', type: ShapeType::Enum, memberName: 'EvalDecision', memberIndex: 1, traits: [14 => true], targetClass: PolicyEvaluationDecisionType::class),
                new Schema(id: 'com.amazonaws.iam#EvaluationResult$EvalResourceName', type: ShapeType::String_, memberName: 'EvalResourceName', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#EvaluationResult$MatchedStatements', type: ShapeType::List_, memberName: 'MatchedStatements', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.iam#StatementListType$member'] ??= new Schema(id: 'com.amazonaws.iam#StatementListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::statement()->getMembers(), targetClass: Statement::class)),
                new Schema(id: 'com.amazonaws.iam#EvaluationResult$MissingContextValues', type: ShapeType::List_, memberName: 'MissingContextValues', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.iam#ContextKeyNamesResultListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ContextKeyNamesResultListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#EvaluationResult$OrganizationsDecisionDetail', type: ShapeType::Structure, memberName: 'OrganizationsDecisionDetail', memberIndex: 5, members: self::organizationsDecisionDetail()->getMembers(), targetClass: OrganizationsDecisionDetail::class),
                new Schema(id: 'com.amazonaws.iam#EvaluationResult$PermissionsBoundaryDecisionDetail', type: ShapeType::Structure, memberName: 'PermissionsBoundaryDecisionDetail', memberIndex: 6, members: self::permissionsBoundaryDecisionDetail()->getMembers(), targetClass: PermissionsBoundaryDecisionDetail::class),
                new Schema(id: 'com.amazonaws.iam#EvaluationResult$EvalDecisionDetails', type: ShapeType::Map, memberName: 'EvalDecisionDetails', memberIndex: 7, mapKey: SchemasMembers::$shared['com.amazonaws.iam#EvalDecisionDetailsType$key'] ??= new Schema(id: 'com.amazonaws.iam#EvalDecisionDetailsType$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.iam#EvalDecisionDetailsType$value'] ??= new Schema(id: 'com.amazonaws.iam#EvalDecisionDetailsType$value', type: ShapeType::Enum, memberName: 'value', memberIndex: 1, targetClass: PolicyEvaluationDecisionType::class)),
                new Schema(id: 'com.amazonaws.iam#EvaluationResult$ResourceSpecificResults', type: ShapeType::List_, memberName: 'ResourceSpecificResults', memberIndex: 8, listMember: SchemasMembers::$shared['com.amazonaws.iam#ResourceSpecificResultListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ResourceSpecificResultListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::resourceSpecificResult()->getMembers(), targetClass: ResourceSpecificResult::class))
            ],
            targetClass: EvaluationResult::class
        );
    }

    public static function featureDisabledException(): Schema
    {
        if (isset(self::$FeatureDisabledException)) {
            return self::$FeatureDisabledException;
        }

        return self::$FeatureDisabledException = new Schema(
            id: 'com.amazonaws.iam#FeatureDisabledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#FeatureDisabledException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: FeatureDisabledException::class
        );
    }

    public static function featureEnabledException(): Schema
    {
        if (isset(self::$FeatureEnabledException)) {
            return self::$FeatureEnabledException;
        }

        return self::$FeatureEnabledException = new Schema(
            id: 'com.amazonaws.iam#FeatureEnabledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#FeatureEnabledException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: FeatureEnabledException::class
        );
    }

    public static function generateCredentialReportResponse(): Schema
    {
        if (isset(self::$GenerateCredentialReportResponse)) {
            return self::$GenerateCredentialReportResponse;
        }

        return self::$GenerateCredentialReportResponse = new Schema(
            id: 'com.amazonaws.iam#GenerateCredentialReportResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GenerateCredentialReportResponse$State', type: ShapeType::Enum, memberName: 'State', memberIndex: 0, targetClass: ReportStateType::class),
                new Schema(id: 'com.amazonaws.iam#GenerateCredentialReportResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 1)
            ],
            targetClass: GenerateCredentialReportResponse::class
        );
    }

    public static function generateOrganizationsAccessReportRequest(): Schema
    {
        if (isset(self::$GenerateOrganizationsAccessReportRequest)) {
            return self::$GenerateOrganizationsAccessReportRequest;
        }

        return self::$GenerateOrganizationsAccessReportRequest = new Schema(
            id: 'com.amazonaws.iam#GenerateOrganizationsAccessReportRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GenerateOrganizationsAccessReportRequest$EntityPath', type: ShapeType::String_, memberName: 'EntityPath', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GenerateOrganizationsAccessReportRequest$OrganizationsPolicyId', type: ShapeType::String_, memberName: 'OrganizationsPolicyId', memberIndex: 1)
            ],
            targetClass: GenerateOrganizationsAccessReportRequest::class
        );
    }

    public static function generateOrganizationsAccessReportResponse(): Schema
    {
        if (isset(self::$GenerateOrganizationsAccessReportResponse)) {
            return self::$GenerateOrganizationsAccessReportResponse;
        }

        return self::$GenerateOrganizationsAccessReportResponse = new Schema(
            id: 'com.amazonaws.iam#GenerateOrganizationsAccessReportResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GenerateOrganizationsAccessReportResponse$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0)
            ],
            targetClass: GenerateOrganizationsAccessReportResponse::class
        );
    }

    public static function generateServiceLastAccessedDetailsRequest(): Schema
    {
        if (isset(self::$GenerateServiceLastAccessedDetailsRequest)) {
            return self::$GenerateServiceLastAccessedDetailsRequest;
        }

        return self::$GenerateServiceLastAccessedDetailsRequest = new Schema(
            id: 'com.amazonaws.iam#GenerateServiceLastAccessedDetailsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GenerateServiceLastAccessedDetailsRequest$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GenerateServiceLastAccessedDetailsRequest$Granularity', type: ShapeType::Enum, memberName: 'Granularity', memberIndex: 1, targetClass: AccessAdvisorUsageGranularityType::class)
            ],
            targetClass: GenerateServiceLastAccessedDetailsRequest::class
        );
    }

    public static function generateServiceLastAccessedDetailsResponse(): Schema
    {
        if (isset(self::$GenerateServiceLastAccessedDetailsResponse)) {
            return self::$GenerateServiceLastAccessedDetailsResponse;
        }

        return self::$GenerateServiceLastAccessedDetailsResponse = new Schema(
            id: 'com.amazonaws.iam#GenerateServiceLastAccessedDetailsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GenerateServiceLastAccessedDetailsResponse$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0)
            ],
            targetClass: GenerateServiceLastAccessedDetailsResponse::class
        );
    }

    public static function getAccessKeyLastUsedRequest(): Schema
    {
        if (isset(self::$GetAccessKeyLastUsedRequest)) {
            return self::$GetAccessKeyLastUsedRequest;
        }

        return self::$GetAccessKeyLastUsedRequest = new Schema(
            id: 'com.amazonaws.iam#GetAccessKeyLastUsedRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetAccessKeyLastUsedRequest$AccessKeyId', type: ShapeType::String_, memberName: 'AccessKeyId', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetAccessKeyLastUsedRequest::class
        );
    }

    public static function getAccessKeyLastUsedResponse(): Schema
    {
        if (isset(self::$GetAccessKeyLastUsedResponse)) {
            return self::$GetAccessKeyLastUsedResponse;
        }

        return self::$GetAccessKeyLastUsedResponse = new Schema(
            id: 'com.amazonaws.iam#GetAccessKeyLastUsedResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetAccessKeyLastUsedResponse$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#GetAccessKeyLastUsedResponse$AccessKeyLastUsed', type: ShapeType::Structure, memberName: 'AccessKeyLastUsed', memberIndex: 1, members: self::accessKeyLastUsed()->getMembers(), targetClass: AccessKeyLastUsed::class)
            ],
            targetClass: GetAccessKeyLastUsedResponse::class
        );
    }

    public static function getAccountAuthorizationDetailsRequest(): Schema
    {
        if (isset(self::$GetAccountAuthorizationDetailsRequest)) {
            return self::$GetAccountAuthorizationDetailsRequest;
        }

        return self::$GetAccountAuthorizationDetailsRequest = new Schema(
            id: 'com.amazonaws.iam#GetAccountAuthorizationDetailsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetAccountAuthorizationDetailsRequest$Filter', type: ShapeType::List_, memberName: 'Filter', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#entityListType$member'] ??= new Schema(id: 'com.amazonaws.iam#entityListType$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: EntityType::class)),
                new Schema(id: 'com.amazonaws.iam#GetAccountAuthorizationDetailsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#GetAccountAuthorizationDetailsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: GetAccountAuthorizationDetailsRequest::class
        );
    }

    public static function getAccountAuthorizationDetailsResponse(): Schema
    {
        if (isset(self::$GetAccountAuthorizationDetailsResponse)) {
            return self::$GetAccountAuthorizationDetailsResponse;
        }

        return self::$GetAccountAuthorizationDetailsResponse = new Schema(
            id: 'com.amazonaws.iam#GetAccountAuthorizationDetailsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetAccountAuthorizationDetailsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#GetAccountAuthorizationDetailsResponse$UserDetailList', type: ShapeType::List_, memberName: 'UserDetailList', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#userDetailListType$member'] ??= new Schema(id: 'com.amazonaws.iam#userDetailListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::userDetail()->getMembers(), targetClass: UserDetail::class)),
                new Schema(id: 'com.amazonaws.iam#GetAccountAuthorizationDetailsResponse$GroupDetailList', type: ShapeType::List_, memberName: 'GroupDetailList', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.iam#groupDetailListType$member'] ??= new Schema(id: 'com.amazonaws.iam#groupDetailListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::groupDetail()->getMembers(), targetClass: GroupDetail::class)),
                new Schema(id: 'com.amazonaws.iam#GetAccountAuthorizationDetailsResponse$RoleDetailList', type: ShapeType::List_, memberName: 'RoleDetailList', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.iam#roleDetailListType$member'] ??= new Schema(id: 'com.amazonaws.iam#roleDetailListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::roleDetail()->getMembers(), targetClass: RoleDetail::class)),
                new Schema(id: 'com.amazonaws.iam#GetAccountAuthorizationDetailsResponse$Policies', type: ShapeType::List_, memberName: 'Policies', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.iam#ManagedPolicyDetailListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetailListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::managedPolicyDetail()->getMembers(), targetClass: ManagedPolicyDetail::class)),
                new Schema(id: 'com.amazonaws.iam#GetAccountAuthorizationDetailsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 5)
            ],
            targetClass: GetAccountAuthorizationDetailsResponse::class
        );
    }

    public static function getAccountPasswordPolicyResponse(): Schema
    {
        if (isset(self::$GetAccountPasswordPolicyResponse)) {
            return self::$GetAccountPasswordPolicyResponse;
        }

        return self::$GetAccountPasswordPolicyResponse = new Schema(
            id: 'com.amazonaws.iam#GetAccountPasswordPolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetAccountPasswordPolicyResponse$PasswordPolicy', type: ShapeType::Structure, memberName: 'PasswordPolicy', memberIndex: 0, members: self::passwordPolicy()->getMembers(), traits: [14 => true], targetClass: PasswordPolicy::class)
            ],
            targetClass: GetAccountPasswordPolicyResponse::class
        );
    }

    public static function getAccountPropertiesRequest(): Schema
    {
        if (isset(self::$GetAccountPropertiesRequest)) {
            return self::$GetAccountPropertiesRequest;
        }

        return self::$GetAccountPropertiesRequest = new Schema(
            id: 'com.amazonaws.iam#GetAccountPropertiesRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: GetAccountPropertiesRequest::class
        );
    }

    public static function getAccountPropertiesResponse(): Schema
    {
        if (isset(self::$GetAccountPropertiesResponse)) {
            return self::$GetAccountPropertiesResponse;
        }

        return self::$GetAccountPropertiesResponse = new Schema(
            id: 'com.amazonaws.iam#GetAccountPropertiesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetAccountPropertiesResponse$Properties', type: ShapeType::Map, memberName: 'Properties', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.iam#accountPropertiesMapType$key'] ??= new Schema(id: 'com.amazonaws.iam#accountPropertiesMapType$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.iam#accountPropertiesMapType$value'] ??= new Schema(id: 'com.amazonaws.iam#accountPropertiesMapType$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: GetAccountPropertiesResponse::class
        );
    }

    public static function getAccountSummaryResponse(): Schema
    {
        if (isset(self::$GetAccountSummaryResponse)) {
            return self::$GetAccountSummaryResponse;
        }

        return self::$GetAccountSummaryResponse = new Schema(
            id: 'com.amazonaws.iam#GetAccountSummaryResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetAccountSummaryResponse$SummaryMap', type: ShapeType::Map, memberName: 'SummaryMap', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.iam#summaryMapType$key'] ??= new Schema(id: 'com.amazonaws.iam#summaryMapType$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.iam#summaryMapType$value'] ??= new Schema(id: 'com.amazonaws.iam#summaryMapType$value', type: ShapeType::Integer, memberName: 'value', memberIndex: 1))
            ],
            targetClass: GetAccountSummaryResponse::class
        );
    }

    public static function getContextKeysForCustomPolicyRequest(): Schema
    {
        if (isset(self::$GetContextKeysForCustomPolicyRequest)) {
            return self::$GetContextKeysForCustomPolicyRequest;
        }

        return self::$GetContextKeysForCustomPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#GetContextKeysForCustomPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetContextKeysForCustomPolicyRequest$PolicyInputList', type: ShapeType::List_, memberName: 'PolicyInputList', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#SimulationPolicyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#SimulationPolicyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: GetContextKeysForCustomPolicyRequest::class
        );
    }

    public static function getContextKeysForPolicyResponse(): Schema
    {
        if (isset(self::$GetContextKeysForPolicyResponse)) {
            return self::$GetContextKeysForPolicyResponse;
        }

        return self::$GetContextKeysForPolicyResponse = new Schema(
            id: 'com.amazonaws.iam#GetContextKeysForPolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetContextKeysForPolicyResponse$ContextKeyNames', type: ShapeType::List_, memberName: 'ContextKeyNames', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#ContextKeyNamesResultListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ContextKeyNamesResultListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0))
            ],
            targetClass: GetContextKeysForPolicyResponse::class
        );
    }

    public static function getContextKeysForPrincipalPolicyRequest(): Schema
    {
        if (isset(self::$GetContextKeysForPrincipalPolicyRequest)) {
            return self::$GetContextKeysForPrincipalPolicyRequest;
        }

        return self::$GetContextKeysForPrincipalPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#GetContextKeysForPrincipalPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetContextKeysForPrincipalPolicyRequest$PolicySourceArn', type: ShapeType::String_, memberName: 'PolicySourceArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetContextKeysForPrincipalPolicyRequest$PolicyInputList', type: ShapeType::List_, memberName: 'PolicyInputList', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#SimulationPolicyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#SimulationPolicyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0))
            ],
            targetClass: GetContextKeysForPrincipalPolicyRequest::class
        );
    }

    public static function getCredentialReportResponse(): Schema
    {
        if (isset(self::$GetCredentialReportResponse)) {
            return self::$GetCredentialReportResponse;
        }

        return self::$GetCredentialReportResponse = new Schema(
            id: 'com.amazonaws.iam#GetCredentialReportResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetCredentialReportResponse$Content', type: ShapeType::Blob, memberName: 'Content', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#GetCredentialReportResponse$ReportFormat', type: ShapeType::Enum, memberName: 'ReportFormat', memberIndex: 1, targetClass: ReportFormatType::class),
                new Schema(id: 'com.amazonaws.iam#GetCredentialReportResponse$GeneratedTime', type: ShapeType::Timestamp, memberName: 'GeneratedTime', memberIndex: 2)
            ],
            targetClass: GetCredentialReportResponse::class
        );
    }

    public static function getDelegationRequestRequest(): Schema
    {
        if (isset(self::$GetDelegationRequestRequest)) {
            return self::$GetDelegationRequestRequest;
        }

        return self::$GetDelegationRequestRequest = new Schema(
            id: 'com.amazonaws.iam#GetDelegationRequestRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetDelegationRequestRequest$DelegationRequestId', type: ShapeType::String_, memberName: 'DelegationRequestId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetDelegationRequestRequest$DelegationPermissionCheck', type: ShapeType::Boolean, memberName: 'DelegationPermissionCheck', memberIndex: 1)
            ],
            targetClass: GetDelegationRequestRequest::class
        );
    }

    public static function getDelegationRequestResponse(): Schema
    {
        if (isset(self::$GetDelegationRequestResponse)) {
            return self::$GetDelegationRequestResponse;
        }

        return self::$GetDelegationRequestResponse = new Schema(
            id: 'com.amazonaws.iam#GetDelegationRequestResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetDelegationRequestResponse$DelegationRequest', type: ShapeType::Structure, memberName: 'DelegationRequest', memberIndex: 0, members: self::delegationRequest()->getMembers(), targetClass: DelegationRequest::class),
                new Schema(id: 'com.amazonaws.iam#GetDelegationRequestResponse$PermissionCheckStatus', type: ShapeType::Enum, memberName: 'PermissionCheckStatus', memberIndex: 1, targetClass: permissionCheckStatusType::class),
                new Schema(id: 'com.amazonaws.iam#GetDelegationRequestResponse$PermissionCheckResult', type: ShapeType::Enum, memberName: 'PermissionCheckResult', memberIndex: 2, targetClass: permissionCheckResultType::class)
            ],
            targetClass: GetDelegationRequestResponse::class
        );
    }

    public static function getGroupPolicyRequest(): Schema
    {
        if (isset(self::$GetGroupPolicyRequest)) {
            return self::$GetGroupPolicyRequest;
        }

        return self::$GetGroupPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#GetGroupPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetGroupPolicyRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetGroupPolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: GetGroupPolicyRequest::class
        );
    }

    public static function getGroupPolicyResponse(): Schema
    {
        if (isset(self::$GetGroupPolicyResponse)) {
            return self::$GetGroupPolicyResponse;
        }

        return self::$GetGroupPolicyResponse = new Schema(
            id: 'com.amazonaws.iam#GetGroupPolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetGroupPolicyResponse$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetGroupPolicyResponse$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetGroupPolicyResponse$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: GetGroupPolicyResponse::class
        );
    }

    public static function getGroupRequest(): Schema
    {
        if (isset(self::$GetGroupRequest)) {
            return self::$GetGroupRequest;
        }

        return self::$GetGroupRequest = new Schema(
            id: 'com.amazonaws.iam#GetGroupRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetGroupRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetGroupRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#GetGroupRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: GetGroupRequest::class
        );
    }

    public static function getGroupResponse(): Schema
    {
        if (isset(self::$GetGroupResponse)) {
            return self::$GetGroupResponse;
        }

        return self::$GetGroupResponse = new Schema(
            id: 'com.amazonaws.iam#GetGroupResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetGroupResponse$Group', type: ShapeType::Structure, memberName: 'Group', memberIndex: 0, members: self::group()->getMembers(), traits: [14 => true], targetClass: Group::class),
                new Schema(id: 'com.amazonaws.iam#GetGroupResponse$Users', type: ShapeType::List_, memberName: 'Users', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#userListType$member'] ??= new Schema(id: 'com.amazonaws.iam#userListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::user()->getMembers(), targetClass: User::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetGroupResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#GetGroupResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 3)
            ],
            targetClass: GetGroupResponse::class
        );
    }

    public static function getHumanReadableSummaryRequest(): Schema
    {
        if (isset(self::$GetHumanReadableSummaryRequest)) {
            return self::$GetHumanReadableSummaryRequest;
        }

        return self::$GetHumanReadableSummaryRequest = new Schema(
            id: 'com.amazonaws.iam#GetHumanReadableSummaryRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetHumanReadableSummaryRequest$EntityArn', type: ShapeType::String_, memberName: 'EntityArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetHumanReadableSummaryRequest$Locale', type: ShapeType::String_, memberName: 'Locale', memberIndex: 1)
            ],
            targetClass: GetHumanReadableSummaryRequest::class
        );
    }

    public static function getHumanReadableSummaryResponse(): Schema
    {
        if (isset(self::$GetHumanReadableSummaryResponse)) {
            return self::$GetHumanReadableSummaryResponse;
        }

        return self::$GetHumanReadableSummaryResponse = new Schema(
            id: 'com.amazonaws.iam#GetHumanReadableSummaryResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetHumanReadableSummaryResponse$SummaryContent', type: ShapeType::String_, memberName: 'SummaryContent', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#GetHumanReadableSummaryResponse$Locale', type: ShapeType::String_, memberName: 'Locale', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#GetHumanReadableSummaryResponse$SummaryState', type: ShapeType::Enum, memberName: 'SummaryState', memberIndex: 2, targetClass: summaryStateType::class)
            ],
            targetClass: GetHumanReadableSummaryResponse::class
        );
    }

    public static function getInstanceProfileRequest(): Schema
    {
        if (isset(self::$GetInstanceProfileRequest)) {
            return self::$GetInstanceProfileRequest;
        }

        return self::$GetInstanceProfileRequest = new Schema(
            id: 'com.amazonaws.iam#GetInstanceProfileRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetInstanceProfileRequest$InstanceProfileName', type: ShapeType::String_, memberName: 'InstanceProfileName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetInstanceProfileRequest::class
        );
    }

    public static function getInstanceProfileResponse(): Schema
    {
        if (isset(self::$GetInstanceProfileResponse)) {
            return self::$GetInstanceProfileResponse;
        }

        return self::$GetInstanceProfileResponse = new Schema(
            id: 'com.amazonaws.iam#GetInstanceProfileResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetInstanceProfileResponse$InstanceProfile', type: ShapeType::Structure, memberName: 'InstanceProfile', memberIndex: 0, members: self::instanceProfile()->getMembers(), traits: [14 => true], targetClass: InstanceProfile::class)
            ],
            targetClass: GetInstanceProfileResponse::class
        );
    }

    public static function getLoginProfileRequest(): Schema
    {
        if (isset(self::$GetLoginProfileRequest)) {
            return self::$GetLoginProfileRequest;
        }

        return self::$GetLoginProfileRequest = new Schema(
            id: 'com.amazonaws.iam#GetLoginProfileRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetLoginProfileRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0)
            ],
            targetClass: GetLoginProfileRequest::class
        );
    }

    public static function getLoginProfileResponse(): Schema
    {
        if (isset(self::$GetLoginProfileResponse)) {
            return self::$GetLoginProfileResponse;
        }

        return self::$GetLoginProfileResponse = new Schema(
            id: 'com.amazonaws.iam#GetLoginProfileResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetLoginProfileResponse$LoginProfile', type: ShapeType::Structure, memberName: 'LoginProfile', memberIndex: 0, members: self::loginProfile()->getMembers(), traits: [14 => true], targetClass: LoginProfile::class)
            ],
            targetClass: GetLoginProfileResponse::class
        );
    }

    public static function getMFADeviceRequest(): Schema
    {
        if (isset(self::$GetMFADeviceRequest)) {
            return self::$GetMFADeviceRequest;
        }

        return self::$GetMFADeviceRequest = new Schema(
            id: 'com.amazonaws.iam#GetMFADeviceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetMFADeviceRequest$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetMFADeviceRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1)
            ],
            targetClass: GetMFADeviceRequest::class
        );
    }

    public static function getMFADeviceResponse(): Schema
    {
        if (isset(self::$GetMFADeviceResponse)) {
            return self::$GetMFADeviceResponse;
        }

        return self::$GetMFADeviceResponse = new Schema(
            id: 'com.amazonaws.iam#GetMFADeviceResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetMFADeviceResponse$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetMFADeviceResponse$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#GetMFADeviceResponse$EnableDate', type: ShapeType::Timestamp, memberName: 'EnableDate', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#GetMFADeviceResponse$Certifications', type: ShapeType::Map, memberName: 'Certifications', memberIndex: 3, mapKey: SchemasMembers::$shared['com.amazonaws.iam#CertificationMapType$key'] ??= new Schema(id: 'com.amazonaws.iam#CertificationMapType$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.iam#CertificationMapType$value'] ??= new Schema(id: 'com.amazonaws.iam#CertificationMapType$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: GetMFADeviceResponse::class
        );
    }

    public static function getOpenIDConnectProviderRequest(): Schema
    {
        if (isset(self::$GetOpenIDConnectProviderRequest)) {
            return self::$GetOpenIDConnectProviderRequest;
        }

        return self::$GetOpenIDConnectProviderRequest = new Schema(
            id: 'com.amazonaws.iam#GetOpenIDConnectProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetOpenIDConnectProviderRequest$OpenIDConnectProviderArn', type: ShapeType::String_, memberName: 'OpenIDConnectProviderArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetOpenIDConnectProviderRequest::class
        );
    }

    public static function getOpenIDConnectProviderResponse(): Schema
    {
        if (isset(self::$GetOpenIDConnectProviderResponse)) {
            return self::$GetOpenIDConnectProviderResponse;
        }

        return self::$GetOpenIDConnectProviderResponse = new Schema(
            id: 'com.amazonaws.iam#GetOpenIDConnectProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetOpenIDConnectProviderResponse$Url', type: ShapeType::String_, memberName: 'Url', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#GetOpenIDConnectProviderResponse$ClientIDList', type: ShapeType::List_, memberName: 'ClientIDList', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#clientIDListType$member'] ??= new Schema(id: 'com.amazonaws.iam#clientIDListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#GetOpenIDConnectProviderResponse$ThumbprintList', type: ShapeType::List_, memberName: 'ThumbprintList', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.iam#thumbprintListType$member'] ??= new Schema(id: 'com.amazonaws.iam#thumbprintListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#GetOpenIDConnectProviderResponse$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#GetOpenIDConnectProviderResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.iam#GetOpenIDConnectProviderResponse$ContextProvider', type: ShapeType::Structure, memberName: 'ContextProvider', memberIndex: 5, members: self::contextProvider()->getMembers(), targetClass: ContextProvider::class),
                new Schema(id: 'com.amazonaws.iam#GetOpenIDConnectProviderResponse$IdentityCenterInstanceArn', type: ShapeType::String_, memberName: 'IdentityCenterInstanceArn', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#GetOpenIDConnectProviderResponse$IdentityStoreArn', type: ShapeType::String_, memberName: 'IdentityStoreArn', memberIndex: 7)
            ],
            targetClass: GetOpenIDConnectProviderResponse::class
        );
    }

    public static function getOrganizationsAccessReportRequest(): Schema
    {
        if (isset(self::$GetOrganizationsAccessReportRequest)) {
            return self::$GetOrganizationsAccessReportRequest;
        }

        return self::$GetOrganizationsAccessReportRequest = new Schema(
            id: 'com.amazonaws.iam#GetOrganizationsAccessReportRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportRequest$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportRequest$SortKey', type: ShapeType::Enum, memberName: 'SortKey', memberIndex: 3, targetClass: sortKeyType::class)
            ],
            targetClass: GetOrganizationsAccessReportRequest::class
        );
    }

    public static function getOrganizationsAccessReportResponse(): Schema
    {
        if (isset(self::$GetOrganizationsAccessReportResponse)) {
            return self::$GetOrganizationsAccessReportResponse;
        }

        return self::$GetOrganizationsAccessReportResponse = new Schema(
            id: 'com.amazonaws.iam#GetOrganizationsAccessReportResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportResponse$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 0, traits: [14 => true], targetClass: jobStatusType::class),
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportResponse$JobCreationDate', type: ShapeType::Timestamp, memberName: 'JobCreationDate', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportResponse$JobCompletionDate', type: ShapeType::Timestamp, memberName: 'JobCompletionDate', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportResponse$NumberOfServicesAccessible', type: ShapeType::Integer, memberName: 'NumberOfServicesAccessible', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportResponse$NumberOfServicesNotAccessed', type: ShapeType::Integer, memberName: 'NumberOfServicesNotAccessed', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportResponse$AccessDetails', type: ShapeType::List_, memberName: 'AccessDetails', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.iam#AccessDetails$member'] ??= new Schema(id: 'com.amazonaws.iam#AccessDetails$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::accessDetail()->getMembers(), targetClass: AccessDetail::class)),
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#GetOrganizationsAccessReportResponse$ErrorDetails', type: ShapeType::Structure, memberName: 'ErrorDetails', memberIndex: 8, members: self::errorDetails()->getMembers(), targetClass: ErrorDetails::class)
            ],
            targetClass: GetOrganizationsAccessReportResponse::class
        );
    }

    public static function getOutboundWebIdentityFederationInfoResponse(): Schema
    {
        if (isset(self::$GetOutboundWebIdentityFederationInfoResponse)) {
            return self::$GetOutboundWebIdentityFederationInfoResponse;
        }

        return self::$GetOutboundWebIdentityFederationInfoResponse = new Schema(
            id: 'com.amazonaws.iam#GetOutboundWebIdentityFederationInfoResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetOutboundWebIdentityFederationInfoResponse$JwtVendingEnabled', type: ShapeType::Boolean, memberName: 'JwtVendingEnabled', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#GetOutboundWebIdentityFederationInfoResponse$IssuerIdentifier', type: ShapeType::String_, memberName: 'IssuerIdentifier', memberIndex: 1)
            ],
            targetClass: GetOutboundWebIdentityFederationInfoResponse::class
        );
    }

    public static function getPolicyRequest(): Schema
    {
        if (isset(self::$GetPolicyRequest)) {
            return self::$GetPolicyRequest;
        }

        return self::$GetPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#GetPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetPolicyRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetPolicyRequest::class
        );
    }

    public static function getPolicyResponse(): Schema
    {
        if (isset(self::$GetPolicyResponse)) {
            return self::$GetPolicyResponse;
        }

        return self::$GetPolicyResponse = new Schema(
            id: 'com.amazonaws.iam#GetPolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetPolicyResponse$Policy', type: ShapeType::Structure, memberName: 'Policy', memberIndex: 0, members: self::policy()->getMembers(), targetClass: Policy::class)
            ],
            targetClass: GetPolicyResponse::class
        );
    }

    public static function getPolicyVersionRequest(): Schema
    {
        if (isset(self::$GetPolicyVersionRequest)) {
            return self::$GetPolicyVersionRequest;
        }

        return self::$GetPolicyVersionRequest = new Schema(
            id: 'com.amazonaws.iam#GetPolicyVersionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetPolicyVersionRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetPolicyVersionRequest$VersionId', type: ShapeType::String_, memberName: 'VersionId', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: GetPolicyVersionRequest::class
        );
    }

    public static function getPolicyVersionResponse(): Schema
    {
        if (isset(self::$GetPolicyVersionResponse)) {
            return self::$GetPolicyVersionResponse;
        }

        return self::$GetPolicyVersionResponse = new Schema(
            id: 'com.amazonaws.iam#GetPolicyVersionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetPolicyVersionResponse$PolicyVersion', type: ShapeType::Structure, memberName: 'PolicyVersion', memberIndex: 0, members: self::policyVersion()->getMembers(), targetClass: PolicyVersion::class)
            ],
            targetClass: GetPolicyVersionResponse::class
        );
    }

    public static function getRolePolicyRequest(): Schema
    {
        if (isset(self::$GetRolePolicyRequest)) {
            return self::$GetRolePolicyRequest;
        }

        return self::$GetRolePolicyRequest = new Schema(
            id: 'com.amazonaws.iam#GetRolePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetRolePolicyRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetRolePolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: GetRolePolicyRequest::class
        );
    }

    public static function getRolePolicyResponse(): Schema
    {
        if (isset(self::$GetRolePolicyResponse)) {
            return self::$GetRolePolicyResponse;
        }

        return self::$GetRolePolicyResponse = new Schema(
            id: 'com.amazonaws.iam#GetRolePolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetRolePolicyResponse$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetRolePolicyResponse$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetRolePolicyResponse$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: GetRolePolicyResponse::class
        );
    }

    public static function getRoleRequest(): Schema
    {
        if (isset(self::$GetRoleRequest)) {
            return self::$GetRoleRequest;
        }

        return self::$GetRoleRequest = new Schema(
            id: 'com.amazonaws.iam#GetRoleRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetRoleRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetRoleRequest::class
        );
    }

    public static function getRoleResponse(): Schema
    {
        if (isset(self::$GetRoleResponse)) {
            return self::$GetRoleResponse;
        }

        return self::$GetRoleResponse = new Schema(
            id: 'com.amazonaws.iam#GetRoleResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetRoleResponse$Role', type: ShapeType::Structure, memberName: 'Role', memberIndex: 0, members: self::role()->getMembers(), traits: [14 => true], targetClass: Role::class)
            ],
            targetClass: GetRoleResponse::class
        );
    }

    public static function getRoleTemplateVersionRequest(): Schema
    {
        if (isset(self::$GetRoleTemplateVersionRequest)) {
            return self::$GetRoleTemplateVersionRequest;
        }

        return self::$GetRoleTemplateVersionRequest = new Schema(
            id: 'com.amazonaws.iam#GetRoleTemplateVersionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetRoleTemplateVersionRequest$TemplateArn', type: ShapeType::String_, memberName: 'TemplateArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetRoleTemplateVersionRequest$MinorVersion', type: ShapeType::Integer, memberName: 'MinorVersion', memberIndex: 1)
            ],
            targetClass: GetRoleTemplateVersionRequest::class
        );
    }

    public static function getRoleTemplateVersionResponse(): Schema
    {
        if (isset(self::$GetRoleTemplateVersionResponse)) {
            return self::$GetRoleTemplateVersionResponse;
        }

        return self::$GetRoleTemplateVersionResponse = new Schema(
            id: 'com.amazonaws.iam#GetRoleTemplateVersionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetRoleTemplateVersionResponse$RoleTemplateVersion', type: ShapeType::Structure, memberName: 'RoleTemplateVersion', memberIndex: 0, members: self::roleTemplateVersion()->getMembers(), traits: [14 => true], targetClass: RoleTemplateVersion::class)
            ],
            targetClass: GetRoleTemplateVersionResponse::class
        );
    }

    public static function getSAMLProviderRequest(): Schema
    {
        if (isset(self::$GetSAMLProviderRequest)) {
            return self::$GetSAMLProviderRequest;
        }

        return self::$GetSAMLProviderRequest = new Schema(
            id: 'com.amazonaws.iam#GetSAMLProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderRequest$SAMLProviderArn', type: ShapeType::String_, memberName: 'SAMLProviderArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetSAMLProviderRequest::class
        );
    }

    public static function getSAMLProviderResponse(): Schema
    {
        if (isset(self::$GetSAMLProviderResponse)) {
            return self::$GetSAMLProviderResponse;
        }

        return self::$GetSAMLProviderResponse = new Schema(
            id: 'com.amazonaws.iam#GetSAMLProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderResponse$SAMLProviderUUID', type: ShapeType::String_, memberName: 'SAMLProviderUUID', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderResponse$SAMLMetadataDocument', type: ShapeType::String_, memberName: 'SAMLMetadataDocument', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderResponse$ContextProvider', type: ShapeType::Structure, memberName: 'ContextProvider', memberIndex: 2, members: self::contextProvider()->getMembers(), targetClass: ContextProvider::class),
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderResponse$SAMLKeyHashes', type: ShapeType::List_, memberName: 'SAMLKeyHashes', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.iam#SAMLKeyHashListType$member'] ??= new Schema(id: 'com.amazonaws.iam#SAMLKeyHashListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::sAMLKeyHashEntry()->getMembers(), targetClass: SAMLKeyHashEntry::class)),
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderResponse$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderResponse$ValidUntil', type: ShapeType::Timestamp, memberName: 'ValidUntil', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderResponse$AssertionEncryptionMode', type: ShapeType::Enum, memberName: 'AssertionEncryptionMode', memberIndex: 7, targetClass: assertionEncryptionModeType::class),
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderResponse$PrivateKeyList', type: ShapeType::List_, memberName: 'PrivateKeyList', memberIndex: 8, listMember: SchemasMembers::$shared['com.amazonaws.iam#privateKeyList$member'] ??= new Schema(id: 'com.amazonaws.iam#privateKeyList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::sAMLPrivateKey()->getMembers(), targetClass: SAMLPrivateKey::class)),
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderResponse$IdentityCenterInstanceArn', type: ShapeType::String_, memberName: 'IdentityCenterInstanceArn', memberIndex: 9),
                new Schema(id: 'com.amazonaws.iam#GetSAMLProviderResponse$IdentityStoreArn', type: ShapeType::String_, memberName: 'IdentityStoreArn', memberIndex: 10)
            ],
            targetClass: GetSAMLProviderResponse::class
        );
    }

    public static function getSSHPublicKeyRequest(): Schema
    {
        if (isset(self::$GetSSHPublicKeyRequest)) {
            return self::$GetSSHPublicKeyRequest;
        }

        return self::$GetSSHPublicKeyRequest = new Schema(
            id: 'com.amazonaws.iam#GetSSHPublicKeyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetSSHPublicKeyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetSSHPublicKeyRequest$SSHPublicKeyId', type: ShapeType::String_, memberName: 'SSHPublicKeyId', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetSSHPublicKeyRequest$Encoding', type: ShapeType::Enum, memberName: 'Encoding', memberIndex: 2, traits: [14 => true], targetClass: encodingType::class)
            ],
            targetClass: GetSSHPublicKeyRequest::class
        );
    }

    public static function getSSHPublicKeyResponse(): Schema
    {
        if (isset(self::$GetSSHPublicKeyResponse)) {
            return self::$GetSSHPublicKeyResponse;
        }

        return self::$GetSSHPublicKeyResponse = new Schema(
            id: 'com.amazonaws.iam#GetSSHPublicKeyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetSSHPublicKeyResponse$SSHPublicKey', type: ShapeType::Structure, memberName: 'SSHPublicKey', memberIndex: 0, members: self::sSHPublicKey()->getMembers(), targetClass: SSHPublicKey::class)
            ],
            targetClass: GetSSHPublicKeyResponse::class
        );
    }

    public static function getServerCertificateRequest(): Schema
    {
        if (isset(self::$GetServerCertificateRequest)) {
            return self::$GetServerCertificateRequest;
        }

        return self::$GetServerCertificateRequest = new Schema(
            id: 'com.amazonaws.iam#GetServerCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetServerCertificateRequest$ServerCertificateName', type: ShapeType::String_, memberName: 'ServerCertificateName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetServerCertificateRequest::class
        );
    }

    public static function getServerCertificateResponse(): Schema
    {
        if (isset(self::$GetServerCertificateResponse)) {
            return self::$GetServerCertificateResponse;
        }

        return self::$GetServerCertificateResponse = new Schema(
            id: 'com.amazonaws.iam#GetServerCertificateResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetServerCertificateResponse$ServerCertificate', type: ShapeType::Structure, memberName: 'ServerCertificate', memberIndex: 0, members: self::serverCertificate()->getMembers(), traits: [14 => true], targetClass: ServerCertificate::class)
            ],
            targetClass: GetServerCertificateResponse::class
        );
    }

    public static function getServiceLastAccessedDetailsRequest(): Schema
    {
        if (isset(self::$GetServiceLastAccessedDetailsRequest)) {
            return self::$GetServiceLastAccessedDetailsRequest;
        }

        return self::$GetServiceLastAccessedDetailsRequest = new Schema(
            id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsRequest$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: GetServiceLastAccessedDetailsRequest::class
        );
    }

    public static function getServiceLastAccessedDetailsResponse(): Schema
    {
        if (isset(self::$GetServiceLastAccessedDetailsResponse)) {
            return self::$GetServiceLastAccessedDetailsResponse;
        }

        return self::$GetServiceLastAccessedDetailsResponse = new Schema(
            id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsResponse$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 0, traits: [14 => true], targetClass: jobStatusType::class),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsResponse$JobCreationDate', type: ShapeType::Timestamp, memberName: 'JobCreationDate', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsResponse$ServicesLastAccessed', type: ShapeType::List_, memberName: 'ServicesLastAccessed', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.iam#ServicesLastAccessed$member'] ??= new Schema(id: 'com.amazonaws.iam#ServicesLastAccessed$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::serviceLastAccessed()->getMembers(), targetClass: ServiceLastAccessed::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsResponse$JobCompletionDate', type: ShapeType::Timestamp, memberName: 'JobCompletionDate', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsResponse$JobType', type: ShapeType::Enum, memberName: 'JobType', memberIndex: 5, targetClass: AccessAdvisorUsageGranularityType::class),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsResponse$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 7, members: self::errorDetails()->getMembers(), targetClass: ErrorDetails::class)
            ],
            targetClass: GetServiceLastAccessedDetailsResponse::class
        );
    }

    public static function getServiceLastAccessedDetailsWithEntitiesRequest(): Schema
    {
        if (isset(self::$GetServiceLastAccessedDetailsWithEntitiesRequest)) {
            return self::$GetServiceLastAccessedDetailsWithEntitiesRequest;
        }

        return self::$GetServiceLastAccessedDetailsWithEntitiesRequest = new Schema(
            id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesRequest$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesRequest$ServiceNamespace', type: ShapeType::String_, memberName: 'ServiceNamespace', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 3)
            ],
            targetClass: GetServiceLastAccessedDetailsWithEntitiesRequest::class
        );
    }

    public static function getServiceLastAccessedDetailsWithEntitiesResponse(): Schema
    {
        if (isset(self::$GetServiceLastAccessedDetailsWithEntitiesResponse)) {
            return self::$GetServiceLastAccessedDetailsWithEntitiesResponse;
        }

        return self::$GetServiceLastAccessedDetailsWithEntitiesResponse = new Schema(
            id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesResponse$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 0, traits: [14 => true], targetClass: jobStatusType::class),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesResponse$JobCreationDate', type: ShapeType::Timestamp, memberName: 'JobCreationDate', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesResponse$JobCompletionDate', type: ShapeType::Timestamp, memberName: 'JobCompletionDate', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesResponse$EntityDetailsList', type: ShapeType::List_, memberName: 'EntityDetailsList', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.iam#entityDetailsListType$member'] ??= new Schema(id: 'com.amazonaws.iam#entityDetailsListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::entityDetails()->getMembers(), targetClass: EntityDetails::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#GetServiceLastAccessedDetailsWithEntitiesResponse$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 6, members: self::errorDetails()->getMembers(), targetClass: ErrorDetails::class)
            ],
            targetClass: GetServiceLastAccessedDetailsWithEntitiesResponse::class
        );
    }

    public static function getServiceLinkedRoleDeletionStatusRequest(): Schema
    {
        if (isset(self::$GetServiceLinkedRoleDeletionStatusRequest)) {
            return self::$GetServiceLinkedRoleDeletionStatusRequest;
        }

        return self::$GetServiceLinkedRoleDeletionStatusRequest = new Schema(
            id: 'com.amazonaws.iam#GetServiceLinkedRoleDeletionStatusRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetServiceLinkedRoleDeletionStatusRequest$DeletionTaskId', type: ShapeType::String_, memberName: 'DeletionTaskId', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetServiceLinkedRoleDeletionStatusRequest::class
        );
    }

    public static function getServiceLinkedRoleDeletionStatusResponse(): Schema
    {
        if (isset(self::$GetServiceLinkedRoleDeletionStatusResponse)) {
            return self::$GetServiceLinkedRoleDeletionStatusResponse;
        }

        return self::$GetServiceLinkedRoleDeletionStatusResponse = new Schema(
            id: 'com.amazonaws.iam#GetServiceLinkedRoleDeletionStatusResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetServiceLinkedRoleDeletionStatusResponse$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 0, traits: [14 => true], targetClass: DeletionTaskStatusType::class),
                new Schema(id: 'com.amazonaws.iam#GetServiceLinkedRoleDeletionStatusResponse$Reason', type: ShapeType::Structure, memberName: 'Reason', memberIndex: 1, members: self::deletionTaskFailureReasonType()->getMembers(), targetClass: DeletionTaskFailureReasonType::class)
            ],
            targetClass: GetServiceLinkedRoleDeletionStatusResponse::class
        );
    }

    public static function getUserPolicyRequest(): Schema
    {
        if (isset(self::$GetUserPolicyRequest)) {
            return self::$GetUserPolicyRequest;
        }

        return self::$GetUserPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#GetUserPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetUserPolicyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetUserPolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: GetUserPolicyRequest::class
        );
    }

    public static function getUserPolicyResponse(): Schema
    {
        if (isset(self::$GetUserPolicyResponse)) {
            return self::$GetUserPolicyResponse;
        }

        return self::$GetUserPolicyResponse = new Schema(
            id: 'com.amazonaws.iam#GetUserPolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetUserPolicyResponse$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetUserPolicyResponse$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetUserPolicyResponse$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: GetUserPolicyResponse::class
        );
    }

    public static function getUserRequest(): Schema
    {
        if (isset(self::$GetUserRequest)) {
            return self::$GetUserRequest;
        }

        return self::$GetUserRequest = new Schema(
            id: 'com.amazonaws.iam#GetUserRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetUserRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0)
            ],
            targetClass: GetUserRequest::class
        );
    }

    public static function getUserResponse(): Schema
    {
        if (isset(self::$GetUserResponse)) {
            return self::$GetUserResponse;
        }

        return self::$GetUserResponse = new Schema(
            id: 'com.amazonaws.iam#GetUserResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetUserResponse$User', type: ShapeType::Structure, memberName: 'User', memberIndex: 0, members: self::user()->getMembers(), traits: [14 => true], targetClass: User::class)
            ],
            targetClass: GetUserResponse::class
        );
    }

    public static function getWorkloadIdentityProviderDeletionStatusRequest(): Schema
    {
        if (isset(self::$GetWorkloadIdentityProviderDeletionStatusRequest)) {
            return self::$GetWorkloadIdentityProviderDeletionStatusRequest;
        }

        return self::$GetWorkloadIdentityProviderDeletionStatusRequest = new Schema(
            id: 'com.amazonaws.iam#GetWorkloadIdentityProviderDeletionStatusRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderDeletionStatusRequest$DeletionTaskId', type: ShapeType::String_, memberName: 'DeletionTaskId', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetWorkloadIdentityProviderDeletionStatusRequest::class
        );
    }

    public static function getWorkloadIdentityProviderDeletionStatusResponse(): Schema
    {
        if (isset(self::$GetWorkloadIdentityProviderDeletionStatusResponse)) {
            return self::$GetWorkloadIdentityProviderDeletionStatusResponse;
        }

        return self::$GetWorkloadIdentityProviderDeletionStatusResponse = new Schema(
            id: 'com.amazonaws.iam#GetWorkloadIdentityProviderDeletionStatusResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderDeletionStatusResponse$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderDeletionStatusResponse$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, traits: [14 => true], targetClass: DeletionTaskStatusType::class)
            ],
            targetClass: GetWorkloadIdentityProviderDeletionStatusResponse::class
        );
    }

    public static function getWorkloadIdentityProviderRequest(): Schema
    {
        if (isset(self::$GetWorkloadIdentityProviderRequest)) {
            return self::$GetWorkloadIdentityProviderRequest;
        }

        return self::$GetWorkloadIdentityProviderRequest = new Schema(
            id: 'com.amazonaws.iam#GetWorkloadIdentityProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetWorkloadIdentityProviderRequest::class
        );
    }

    public static function getWorkloadIdentityProviderResourcePolicyRequest(): Schema
    {
        if (isset(self::$GetWorkloadIdentityProviderResourcePolicyRequest)) {
            return self::$GetWorkloadIdentityProviderResourcePolicyRequest;
        }

        return self::$GetWorkloadIdentityProviderResourcePolicyRequest = new Schema(
            id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResourcePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResourcePolicyRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetWorkloadIdentityProviderResourcePolicyRequest::class
        );
    }

    public static function getWorkloadIdentityProviderResourcePolicyResponse(): Schema
    {
        if (isset(self::$GetWorkloadIdentityProviderResourcePolicyResponse)) {
            return self::$GetWorkloadIdentityProviderResourcePolicyResponse;
        }

        return self::$GetWorkloadIdentityProviderResourcePolicyResponse = new Schema(
            id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResourcePolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResourcePolicyResponse$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResourcePolicyResponse$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: GetWorkloadIdentityProviderResourcePolicyResponse::class
        );
    }

    public static function getWorkloadIdentityProviderResponse(): Schema
    {
        if (isset(self::$GetWorkloadIdentityProviderResponse)) {
            return self::$GetWorkloadIdentityProviderResponse;
        }

        return self::$GetWorkloadIdentityProviderResponse = new Schema(
            id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResponse$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResponse$ResourceScope', type: ShapeType::Enum, memberName: 'ResourceScope', memberIndex: 1, traits: [14 => true], targetClass: workloadIdentityProviderScopeType::class),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResponse$ProviderName', type: ShapeType::String_, memberName: 'ProviderName', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResponse$ProviderId', type: ShapeType::String_, memberName: 'ProviderId', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResponse$Scheme', type: ShapeType::Enum, memberName: 'Scheme', memberIndex: 4, traits: [14 => true], targetClass: workloadIdentityProviderSchemeType::class),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResponse$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 5, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResponse$WorkloadIdentityDomain', type: ShapeType::String_, memberName: 'WorkloadIdentityDomain', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResponse$OutboundSigners', type: ShapeType::Structure, memberName: 'OutboundSigners', memberIndex: 8, members: [new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$X509', type: ShapeType::List_, memberName: 'X509', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#workloadIdentityX509OutboundSignerListType$member'] ??= new Schema(id: 'com.amazonaws.iam#workloadIdentityX509OutboundSignerListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::workloadIdentityX509OutboundSignerDetail()->getMembers(), targetClass: WorkloadIdentityX509OutboundSignerDetail::class)), new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$Jwt', type: ShapeType::List_, memberName: 'Jwt', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#workloadIdentityJwtOutboundSignerListType$member'] ??= new Schema(id: 'com.amazonaws.iam#workloadIdentityJwtOutboundSignerListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::workloadIdentityJwtOutboundSignerDetail()->getMembers(), targetClass: WorkloadIdentityJwtOutboundSignerDetail::class)), new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$OidcIssuerUri', type: ShapeType::String_, memberName: 'OidcIssuerUri', memberIndex: 2), new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$BundleEndpointUrl', type: ShapeType::String_, memberName: 'BundleEndpointUrl', memberIndex: 3)], targetClass: WorkloadIdentityOutboundSigners::class),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityProviderResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 9, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: GetWorkloadIdentityProviderResponse::class
        );
    }

    public static function getWorkloadIdentityTemplateAttestationPolicyRequest(): Schema
    {
        if (isset(self::$GetWorkloadIdentityTemplateAttestationPolicyRequest)) {
            return self::$GetWorkloadIdentityTemplateAttestationPolicyRequest;
        }

        return self::$GetWorkloadIdentityTemplateAttestationPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateAttestationPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateAttestationPolicyRequest$WorkloadIdentityTemplateArn', type: ShapeType::String_, memberName: 'WorkloadIdentityTemplateArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetWorkloadIdentityTemplateAttestationPolicyRequest::class
        );
    }

    public static function getWorkloadIdentityTemplateAttestationPolicyResponse(): Schema
    {
        if (isset(self::$GetWorkloadIdentityTemplateAttestationPolicyResponse)) {
            return self::$GetWorkloadIdentityTemplateAttestationPolicyResponse;
        }

        return self::$GetWorkloadIdentityTemplateAttestationPolicyResponse = new Schema(
            id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateAttestationPolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateAttestationPolicyResponse$WorkloadIdentityTemplateArn', type: ShapeType::String_, memberName: 'WorkloadIdentityTemplateArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateAttestationPolicyResponse$AttestationPolicy', type: ShapeType::String_, memberName: 'AttestationPolicy', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: GetWorkloadIdentityTemplateAttestationPolicyResponse::class
        );
    }

    public static function getWorkloadIdentityTemplateRequest(): Schema
    {
        if (isset(self::$GetWorkloadIdentityTemplateRequest)) {
            return self::$GetWorkloadIdentityTemplateRequest;
        }

        return self::$GetWorkloadIdentityTemplateRequest = new Schema(
            id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateRequest$WorkloadIdentityTemplateArn', type: ShapeType::String_, memberName: 'WorkloadIdentityTemplateArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetWorkloadIdentityTemplateRequest::class
        );
    }

    public static function getWorkloadIdentityTemplateResponse(): Schema
    {
        if (isset(self::$GetWorkloadIdentityTemplateResponse)) {
            return self::$GetWorkloadIdentityTemplateResponse;
        }

        return self::$GetWorkloadIdentityTemplateResponse = new Schema(
            id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateResponse$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateResponse$TemplateId', type: ShapeType::String_, memberName: 'TemplateId', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateResponse$ResourceScope', type: ShapeType::Enum, memberName: 'ResourceScope', memberIndex: 2, traits: [14 => true], targetClass: WorkloadIdentityResourceScopeType::class),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateResponse$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateResponse$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateResponse$PathPattern', type: ShapeType::String_, memberName: 'PathPattern', memberIndex: 5, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateResponse$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 6, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateResponse$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 8),
                new Schema(id: 'com.amazonaws.iam#GetWorkloadIdentityTemplateResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 9, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: GetWorkloadIdentityTemplateResponse::class
        );
    }

    public static function group(): Schema
    {
        if (isset(self::$Group)) {
            return self::$Group;
        }

        return self::$Group = new Schema(
            id: 'com.amazonaws.iam#Group',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#Group$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#Group$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#Group$GroupId', type: ShapeType::String_, memberName: 'GroupId', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#Group$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#Group$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 4, traits: [14 => true])
            ],
            targetClass: Group::class
        );
    }

    public static function groupDetail(): Schema
    {
        if (isset(self::$GroupDetail)) {
            return self::$GroupDetail;
        }

        return self::$GroupDetail = new Schema(
            id: 'com.amazonaws.iam#GroupDetail',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#GroupDetail$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#GroupDetail$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#GroupDetail$GroupId', type: ShapeType::String_, memberName: 'GroupId', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#GroupDetail$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#GroupDetail$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#GroupDetail$GroupPolicyList', type: ShapeType::List_, memberName: 'GroupPolicyList', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyDetailListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyDetailListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyDetail()->getMembers(), targetClass: PolicyDetail::class)),
                new Schema(id: 'com.amazonaws.iam#GroupDetail$AttachedManagedPolicies', type: ShapeType::List_, memberName: 'AttachedManagedPolicies', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.iam#attachedPoliciesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#attachedPoliciesListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::attachedPolicy()->getMembers(), targetClass: AttachedPolicy::class))
            ],
            targetClass: GroupDetail::class
        );
    }

    public static function inlinePolicy(): Schema
    {
        if (isset(self::$InlinePolicy)) {
            return self::$InlinePolicy;
        }

        return self::$InlinePolicy = new Schema(
            id: 'com.amazonaws.iam#InlinePolicy',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#InlinePolicy$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#InlinePolicy$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: InlinePolicy::class
        );
    }

    public static function inlinePolicyIdentifierType(): Schema
    {
        if (isset(self::$InlinePolicyIdentifierType)) {
            return self::$InlinePolicyIdentifierType;
        }

        return self::$InlinePolicyIdentifierType = new Schema(
            id: 'com.amazonaws.iam#InlinePolicyIdentifierType',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#InlinePolicyIdentifierType$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#InlinePolicyIdentifierType$AttachmentType', type: ShapeType::Enum, memberName: 'AttachmentType', memberIndex: 1, traits: [14 => true], targetClass: AttachmentType::class),
                new Schema(id: 'com.amazonaws.iam#InlinePolicyIdentifierType$AttachmentName', type: ShapeType::String_, memberName: 'AttachmentName', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: InlinePolicyIdentifierType::class
        );
    }

    public static function instanceProfile(): Schema
    {
        if (isset(self::$InstanceProfile)) {
            return self::$InstanceProfile;
        }

        return self::$InstanceProfile = new Schema(
            id: 'com.amazonaws.iam#InstanceProfile',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#InstanceProfile$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#InstanceProfile$InstanceProfileName', type: ShapeType::String_, memberName: 'InstanceProfileName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#InstanceProfile$InstanceProfileId', type: ShapeType::String_, memberName: 'InstanceProfileId', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#InstanceProfile$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#InstanceProfile$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#InstanceProfile$Roles', type: ShapeType::List_, memberName: 'Roles', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.iam#roleListType$member'] ??= new Schema(id: 'com.amazonaws.iam#roleListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::role()->getMembers(), targetClass: Role::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#InstanceProfile$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: InstanceProfile::class
        );
    }

    public static function invalidAuthenticationCodeException(): Schema
    {
        if (isset(self::$InvalidAuthenticationCodeException)) {
            return self::$InvalidAuthenticationCodeException;
        }

        return self::$InvalidAuthenticationCodeException = new Schema(
            id: 'com.amazonaws.iam#InvalidAuthenticationCodeException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#InvalidAuthenticationCodeException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidAuthenticationCodeException::class
        );
    }

    public static function invalidCertificateException(): Schema
    {
        if (isset(self::$InvalidCertificateException)) {
            return self::$InvalidCertificateException;
        }

        return self::$InvalidCertificateException = new Schema(
            id: 'com.amazonaws.iam#InvalidCertificateException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#InvalidCertificateException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidCertificateException::class
        );
    }

    public static function invalidInputException(): Schema
    {
        if (isset(self::$InvalidInputException)) {
            return self::$InvalidInputException;
        }

        return self::$InvalidInputException = new Schema(
            id: 'com.amazonaws.iam#InvalidInputException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#InvalidInputException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidInputException::class
        );
    }

    public static function invalidPublicKeyException(): Schema
    {
        if (isset(self::$InvalidPublicKeyException)) {
            return self::$InvalidPublicKeyException;
        }

        return self::$InvalidPublicKeyException = new Schema(
            id: 'com.amazonaws.iam#InvalidPublicKeyException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#InvalidPublicKeyException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidPublicKeyException::class
        );
    }

    public static function invalidUserTypeException(): Schema
    {
        if (isset(self::$InvalidUserTypeException)) {
            return self::$InvalidUserTypeException;
        }

        return self::$InvalidUserTypeException = new Schema(
            id: 'com.amazonaws.iam#InvalidUserTypeException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#InvalidUserTypeException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidUserTypeException::class
        );
    }

    public static function keyPairMismatchException(): Schema
    {
        if (isset(self::$KeyPairMismatchException)) {
            return self::$KeyPairMismatchException;
        }

        return self::$KeyPairMismatchException = new Schema(
            id: 'com.amazonaws.iam#KeyPairMismatchException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#KeyPairMismatchException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KeyPairMismatchException::class
        );
    }

    public static function limitExceededException(): Schema
    {
        if (isset(self::$LimitExceededException)) {
            return self::$LimitExceededException;
        }

        return self::$LimitExceededException = new Schema(
            id: 'com.amazonaws.iam#LimitExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#LimitExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: LimitExceededException::class
        );
    }

    public static function listAccessKeysRequest(): Schema
    {
        if (isset(self::$ListAccessKeysRequest)) {
            return self::$ListAccessKeysRequest;
        }

        return self::$ListAccessKeysRequest = new Schema(
            id: 'com.amazonaws.iam#ListAccessKeysRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListAccessKeysRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListAccessKeysRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListAccessKeysRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListAccessKeysRequest::class
        );
    }

    public static function listAccessKeysResponse(): Schema
    {
        if (isset(self::$ListAccessKeysResponse)) {
            return self::$ListAccessKeysResponse;
        }

        return self::$ListAccessKeysResponse = new Schema(
            id: 'com.amazonaws.iam#ListAccessKeysResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListAccessKeysResponse$AccessKeyMetadata', type: ShapeType::List_, memberName: 'AccessKeyMetadata', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#accessKeyMetadataListType$member'] ??= new Schema(id: 'com.amazonaws.iam#accessKeyMetadataListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::accessKeyMetadata()->getMembers(), targetClass: AccessKeyMetadata::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListAccessKeysResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListAccessKeysResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListAccessKeysResponse::class
        );
    }

    public static function listAccountAliasesRequest(): Schema
    {
        if (isset(self::$ListAccountAliasesRequest)) {
            return self::$ListAccountAliasesRequest;
        }

        return self::$ListAccountAliasesRequest = new Schema(
            id: 'com.amazonaws.iam#ListAccountAliasesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListAccountAliasesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListAccountAliasesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 1)
            ],
            targetClass: ListAccountAliasesRequest::class
        );
    }

    public static function listAccountAliasesResponse(): Schema
    {
        if (isset(self::$ListAccountAliasesResponse)) {
            return self::$ListAccountAliasesResponse;
        }

        return self::$ListAccountAliasesResponse = new Schema(
            id: 'com.amazonaws.iam#ListAccountAliasesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListAccountAliasesResponse$AccountAliases', type: ShapeType::List_, memberName: 'AccountAliases', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#accountAliasListType$member'] ??= new Schema(id: 'com.amazonaws.iam#accountAliasListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListAccountAliasesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListAccountAliasesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListAccountAliasesResponse::class
        );
    }

    public static function listAttachedGroupPoliciesRequest(): Schema
    {
        if (isset(self::$ListAttachedGroupPoliciesRequest)) {
            return self::$ListAttachedGroupPoliciesRequest;
        }

        return self::$ListAttachedGroupPoliciesRequest = new Schema(
            id: 'com.amazonaws.iam#ListAttachedGroupPoliciesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListAttachedGroupPoliciesRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListAttachedGroupPoliciesRequest$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListAttachedGroupPoliciesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ListAttachedGroupPoliciesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 3)
            ],
            targetClass: ListAttachedGroupPoliciesRequest::class
        );
    }

    public static function listAttachedGroupPoliciesResponse(): Schema
    {
        if (isset(self::$ListAttachedGroupPoliciesResponse)) {
            return self::$ListAttachedGroupPoliciesResponse;
        }

        return self::$ListAttachedGroupPoliciesResponse = new Schema(
            id: 'com.amazonaws.iam#ListAttachedGroupPoliciesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListAttachedGroupPoliciesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListAttachedGroupPoliciesResponse$AttachedPolicies', type: ShapeType::List_, memberName: 'AttachedPolicies', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#attachedPoliciesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#attachedPoliciesListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::attachedPolicy()->getMembers(), targetClass: AttachedPolicy::class)),
                new Schema(id: 'com.amazonaws.iam#ListAttachedGroupPoliciesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListAttachedGroupPoliciesResponse::class
        );
    }

    public static function listAttachedRolePoliciesRequest(): Schema
    {
        if (isset(self::$ListAttachedRolePoliciesRequest)) {
            return self::$ListAttachedRolePoliciesRequest;
        }

        return self::$ListAttachedRolePoliciesRequest = new Schema(
            id: 'com.amazonaws.iam#ListAttachedRolePoliciesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListAttachedRolePoliciesRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListAttachedRolePoliciesRequest$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListAttachedRolePoliciesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ListAttachedRolePoliciesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 3)
            ],
            targetClass: ListAttachedRolePoliciesRequest::class
        );
    }

    public static function listAttachedRolePoliciesResponse(): Schema
    {
        if (isset(self::$ListAttachedRolePoliciesResponse)) {
            return self::$ListAttachedRolePoliciesResponse;
        }

        return self::$ListAttachedRolePoliciesResponse = new Schema(
            id: 'com.amazonaws.iam#ListAttachedRolePoliciesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListAttachedRolePoliciesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListAttachedRolePoliciesResponse$AttachedPolicies', type: ShapeType::List_, memberName: 'AttachedPolicies', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#attachedPoliciesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#attachedPoliciesListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::attachedPolicy()->getMembers(), targetClass: AttachedPolicy::class)),
                new Schema(id: 'com.amazonaws.iam#ListAttachedRolePoliciesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListAttachedRolePoliciesResponse::class
        );
    }

    public static function listAttachedUserPoliciesRequest(): Schema
    {
        if (isset(self::$ListAttachedUserPoliciesRequest)) {
            return self::$ListAttachedUserPoliciesRequest;
        }

        return self::$ListAttachedUserPoliciesRequest = new Schema(
            id: 'com.amazonaws.iam#ListAttachedUserPoliciesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListAttachedUserPoliciesRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListAttachedUserPoliciesRequest$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListAttachedUserPoliciesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ListAttachedUserPoliciesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 3)
            ],
            targetClass: ListAttachedUserPoliciesRequest::class
        );
    }

    public static function listAttachedUserPoliciesResponse(): Schema
    {
        if (isset(self::$ListAttachedUserPoliciesResponse)) {
            return self::$ListAttachedUserPoliciesResponse;
        }

        return self::$ListAttachedUserPoliciesResponse = new Schema(
            id: 'com.amazonaws.iam#ListAttachedUserPoliciesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListAttachedUserPoliciesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListAttachedUserPoliciesResponse$AttachedPolicies', type: ShapeType::List_, memberName: 'AttachedPolicies', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#attachedPoliciesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#attachedPoliciesListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::attachedPolicy()->getMembers(), targetClass: AttachedPolicy::class)),
                new Schema(id: 'com.amazonaws.iam#ListAttachedUserPoliciesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListAttachedUserPoliciesResponse::class
        );
    }

    public static function listDelegationRequestsRequest(): Schema
    {
        if (isset(self::$ListDelegationRequestsRequest)) {
            return self::$ListDelegationRequestsRequest;
        }

        return self::$ListDelegationRequestsRequest = new Schema(
            id: 'com.amazonaws.iam#ListDelegationRequestsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListDelegationRequestsRequest$OwnerId', type: ShapeType::String_, memberName: 'OwnerId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListDelegationRequestsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListDelegationRequestsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListDelegationRequestsRequest::class
        );
    }

    public static function listDelegationRequestsResponse(): Schema
    {
        if (isset(self::$ListDelegationRequestsResponse)) {
            return self::$ListDelegationRequestsResponse;
        }

        return self::$ListDelegationRequestsResponse = new Schema(
            id: 'com.amazonaws.iam#ListDelegationRequestsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListDelegationRequestsResponse$isTruncated', type: ShapeType::Boolean, memberName: 'isTruncated', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListDelegationRequestsResponse$DelegationRequests', type: ShapeType::List_, memberName: 'DelegationRequests', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#delegationRequestsListType$member'] ??= new Schema(id: 'com.amazonaws.iam#delegationRequestsListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::delegationRequest()->getMembers(), targetClass: DelegationRequest::class)),
                new Schema(id: 'com.amazonaws.iam#ListDelegationRequestsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListDelegationRequestsResponse::class
        );
    }

    public static function listEntitiesForPolicyRequest(): Schema
    {
        if (isset(self::$ListEntitiesForPolicyRequest)) {
            return self::$ListEntitiesForPolicyRequest;
        }

        return self::$ListEntitiesForPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#ListEntitiesForPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListEntitiesForPolicyRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListEntitiesForPolicyRequest$EntityFilter', type: ShapeType::Enum, memberName: 'EntityFilter', memberIndex: 1, targetClass: EntityType::class),
                new Schema(id: 'com.amazonaws.iam#ListEntitiesForPolicyRequest$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ListEntitiesForPolicyRequest$PolicyUsageFilter', type: ShapeType::Enum, memberName: 'PolicyUsageFilter', memberIndex: 3, targetClass: PolicyUsageType::class),
                new Schema(id: 'com.amazonaws.iam#ListEntitiesForPolicyRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#ListEntitiesForPolicyRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 5)
            ],
            targetClass: ListEntitiesForPolicyRequest::class
        );
    }

    public static function listEntitiesForPolicyResponse(): Schema
    {
        if (isset(self::$ListEntitiesForPolicyResponse)) {
            return self::$ListEntitiesForPolicyResponse;
        }

        return self::$ListEntitiesForPolicyResponse = new Schema(
            id: 'com.amazonaws.iam#ListEntitiesForPolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListEntitiesForPolicyResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListEntitiesForPolicyResponse$PolicyGroups', type: ShapeType::List_, memberName: 'PolicyGroups', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#PolicyGroupListType$member'] ??= new Schema(id: 'com.amazonaws.iam#PolicyGroupListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyGroup()->getMembers(), targetClass: PolicyGroup::class)),
                new Schema(id: 'com.amazonaws.iam#ListEntitiesForPolicyResponse$PolicyUsers', type: ShapeType::List_, memberName: 'PolicyUsers', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.iam#PolicyUserListType$member'] ??= new Schema(id: 'com.amazonaws.iam#PolicyUserListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyUser()->getMembers(), targetClass: PolicyUser::class)),
                new Schema(id: 'com.amazonaws.iam#ListEntitiesForPolicyResponse$PolicyRoles', type: ShapeType::List_, memberName: 'PolicyRoles', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.iam#PolicyRoleListType$member'] ??= new Schema(id: 'com.amazonaws.iam#PolicyRoleListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyRole()->getMembers(), targetClass: PolicyRole::class)),
                new Schema(id: 'com.amazonaws.iam#ListEntitiesForPolicyResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 4)
            ],
            targetClass: ListEntitiesForPolicyResponse::class
        );
    }

    public static function listGroupPoliciesRequest(): Schema
    {
        if (isset(self::$ListGroupPoliciesRequest)) {
            return self::$ListGroupPoliciesRequest;
        }

        return self::$ListGroupPoliciesRequest = new Schema(
            id: 'com.amazonaws.iam#ListGroupPoliciesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListGroupPoliciesRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListGroupPoliciesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListGroupPoliciesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListGroupPoliciesRequest::class
        );
    }

    public static function listGroupPoliciesResponse(): Schema
    {
        if (isset(self::$ListGroupPoliciesResponse)) {
            return self::$ListGroupPoliciesResponse;
        }

        return self::$ListGroupPoliciesResponse = new Schema(
            id: 'com.amazonaws.iam#ListGroupPoliciesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListGroupPoliciesResponse$PolicyNames', type: ShapeType::List_, memberName: 'PolicyNames', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyNameListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyNameListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListGroupPoliciesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListGroupPoliciesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListGroupPoliciesResponse::class
        );
    }

    public static function listGroupsForUserRequest(): Schema
    {
        if (isset(self::$ListGroupsForUserRequest)) {
            return self::$ListGroupsForUserRequest;
        }

        return self::$ListGroupsForUserRequest = new Schema(
            id: 'com.amazonaws.iam#ListGroupsForUserRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListGroupsForUserRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListGroupsForUserRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListGroupsForUserRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListGroupsForUserRequest::class
        );
    }

    public static function listGroupsForUserResponse(): Schema
    {
        if (isset(self::$ListGroupsForUserResponse)) {
            return self::$ListGroupsForUserResponse;
        }

        return self::$ListGroupsForUserResponse = new Schema(
            id: 'com.amazonaws.iam#ListGroupsForUserResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListGroupsForUserResponse$Groups', type: ShapeType::List_, memberName: 'Groups', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#groupListType$member'] ??= new Schema(id: 'com.amazonaws.iam#groupListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::group()->getMembers(), targetClass: Group::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListGroupsForUserResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListGroupsForUserResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListGroupsForUserResponse::class
        );
    }

    public static function listGroupsRequest(): Schema
    {
        if (isset(self::$ListGroupsRequest)) {
            return self::$ListGroupsRequest;
        }

        return self::$ListGroupsRequest = new Schema(
            id: 'com.amazonaws.iam#ListGroupsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListGroupsRequest$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListGroupsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListGroupsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListGroupsRequest::class
        );
    }

    public static function listGroupsResponse(): Schema
    {
        if (isset(self::$ListGroupsResponse)) {
            return self::$ListGroupsResponse;
        }

        return self::$ListGroupsResponse = new Schema(
            id: 'com.amazonaws.iam#ListGroupsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListGroupsResponse$Groups', type: ShapeType::List_, memberName: 'Groups', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#groupListType$member'] ??= new Schema(id: 'com.amazonaws.iam#groupListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::group()->getMembers(), targetClass: Group::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListGroupsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListGroupsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListGroupsResponse::class
        );
    }

    public static function listInstanceProfileTagsRequest(): Schema
    {
        if (isset(self::$ListInstanceProfileTagsRequest)) {
            return self::$ListInstanceProfileTagsRequest;
        }

        return self::$ListInstanceProfileTagsRequest = new Schema(
            id: 'com.amazonaws.iam#ListInstanceProfileTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfileTagsRequest$InstanceProfileName', type: ShapeType::String_, memberName: 'InstanceProfileName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfileTagsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfileTagsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListInstanceProfileTagsRequest::class
        );
    }

    public static function listInstanceProfileTagsResponse(): Schema
    {
        if (isset(self::$ListInstanceProfileTagsResponse)) {
            return self::$ListInstanceProfileTagsResponse;
        }

        return self::$ListInstanceProfileTagsResponse = new Schema(
            id: 'com.amazonaws.iam#ListInstanceProfileTagsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfileTagsResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfileTagsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfileTagsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListInstanceProfileTagsResponse::class
        );
    }

    public static function listInstanceProfilesForRoleRequest(): Schema
    {
        if (isset(self::$ListInstanceProfilesForRoleRequest)) {
            return self::$ListInstanceProfilesForRoleRequest;
        }

        return self::$ListInstanceProfilesForRoleRequest = new Schema(
            id: 'com.amazonaws.iam#ListInstanceProfilesForRoleRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesForRoleRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesForRoleRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesForRoleRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListInstanceProfilesForRoleRequest::class
        );
    }

    public static function listInstanceProfilesForRoleResponse(): Schema
    {
        if (isset(self::$ListInstanceProfilesForRoleResponse)) {
            return self::$ListInstanceProfilesForRoleResponse;
        }

        return self::$ListInstanceProfilesForRoleResponse = new Schema(
            id: 'com.amazonaws.iam#ListInstanceProfilesForRoleResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesForRoleResponse$InstanceProfiles', type: ShapeType::List_, memberName: 'InstanceProfiles', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#instanceProfileListType$member'] ??= new Schema(id: 'com.amazonaws.iam#instanceProfileListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::instanceProfile()->getMembers(), targetClass: InstanceProfile::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesForRoleResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesForRoleResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListInstanceProfilesForRoleResponse::class
        );
    }

    public static function listInstanceProfilesRequest(): Schema
    {
        if (isset(self::$ListInstanceProfilesRequest)) {
            return self::$ListInstanceProfilesRequest;
        }

        return self::$ListInstanceProfilesRequest = new Schema(
            id: 'com.amazonaws.iam#ListInstanceProfilesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesRequest$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListInstanceProfilesRequest::class
        );
    }

    public static function listInstanceProfilesResponse(): Schema
    {
        if (isset(self::$ListInstanceProfilesResponse)) {
            return self::$ListInstanceProfilesResponse;
        }

        return self::$ListInstanceProfilesResponse = new Schema(
            id: 'com.amazonaws.iam#ListInstanceProfilesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesResponse$InstanceProfiles', type: ShapeType::List_, memberName: 'InstanceProfiles', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#instanceProfileListType$member'] ??= new Schema(id: 'com.amazonaws.iam#instanceProfileListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::instanceProfile()->getMembers(), targetClass: InstanceProfile::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListInstanceProfilesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListInstanceProfilesResponse::class
        );
    }

    public static function listMFADeviceTagsRequest(): Schema
    {
        if (isset(self::$ListMFADeviceTagsRequest)) {
            return self::$ListMFADeviceTagsRequest;
        }

        return self::$ListMFADeviceTagsRequest = new Schema(
            id: 'com.amazonaws.iam#ListMFADeviceTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListMFADeviceTagsRequest$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListMFADeviceTagsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListMFADeviceTagsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListMFADeviceTagsRequest::class
        );
    }

    public static function listMFADeviceTagsResponse(): Schema
    {
        if (isset(self::$ListMFADeviceTagsResponse)) {
            return self::$ListMFADeviceTagsResponse;
        }

        return self::$ListMFADeviceTagsResponse = new Schema(
            id: 'com.amazonaws.iam#ListMFADeviceTagsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListMFADeviceTagsResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListMFADeviceTagsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListMFADeviceTagsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListMFADeviceTagsResponse::class
        );
    }

    public static function listMFADevicesRequest(): Schema
    {
        if (isset(self::$ListMFADevicesRequest)) {
            return self::$ListMFADevicesRequest;
        }

        return self::$ListMFADevicesRequest = new Schema(
            id: 'com.amazonaws.iam#ListMFADevicesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListMFADevicesRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListMFADevicesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListMFADevicesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListMFADevicesRequest::class
        );
    }

    public static function listMFADevicesResponse(): Schema
    {
        if (isset(self::$ListMFADevicesResponse)) {
            return self::$ListMFADevicesResponse;
        }

        return self::$ListMFADevicesResponse = new Schema(
            id: 'com.amazonaws.iam#ListMFADevicesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListMFADevicesResponse$MFADevices', type: ShapeType::List_, memberName: 'MFADevices', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#mfaDeviceListType$member'] ??= new Schema(id: 'com.amazonaws.iam#mfaDeviceListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::mFADevice()->getMembers(), targetClass: MFADevice::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListMFADevicesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListMFADevicesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListMFADevicesResponse::class
        );
    }

    public static function listOpenIDConnectProviderTagsRequest(): Schema
    {
        if (isset(self::$ListOpenIDConnectProviderTagsRequest)) {
            return self::$ListOpenIDConnectProviderTagsRequest;
        }

        return self::$ListOpenIDConnectProviderTagsRequest = new Schema(
            id: 'com.amazonaws.iam#ListOpenIDConnectProviderTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListOpenIDConnectProviderTagsRequest$OpenIDConnectProviderArn', type: ShapeType::String_, memberName: 'OpenIDConnectProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListOpenIDConnectProviderTagsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListOpenIDConnectProviderTagsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListOpenIDConnectProviderTagsRequest::class
        );
    }

    public static function listOpenIDConnectProviderTagsResponse(): Schema
    {
        if (isset(self::$ListOpenIDConnectProviderTagsResponse)) {
            return self::$ListOpenIDConnectProviderTagsResponse;
        }

        return self::$ListOpenIDConnectProviderTagsResponse = new Schema(
            id: 'com.amazonaws.iam#ListOpenIDConnectProviderTagsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListOpenIDConnectProviderTagsResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListOpenIDConnectProviderTagsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListOpenIDConnectProviderTagsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListOpenIDConnectProviderTagsResponse::class
        );
    }

    public static function listOpenIDConnectProvidersRequest(): Schema
    {
        if (isset(self::$ListOpenIDConnectProvidersRequest)) {
            return self::$ListOpenIDConnectProvidersRequest;
        }

        return self::$ListOpenIDConnectProvidersRequest = new Schema(
            id: 'com.amazonaws.iam#ListOpenIDConnectProvidersRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: ListOpenIDConnectProvidersRequest::class
        );
    }

    public static function listOpenIDConnectProvidersResponse(): Schema
    {
        if (isset(self::$ListOpenIDConnectProvidersResponse)) {
            return self::$ListOpenIDConnectProvidersResponse;
        }

        return self::$ListOpenIDConnectProvidersResponse = new Schema(
            id: 'com.amazonaws.iam#ListOpenIDConnectProvidersResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListOpenIDConnectProvidersResponse$OpenIDConnectProviderList', type: ShapeType::List_, memberName: 'OpenIDConnectProviderList', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#OpenIDConnectProviderListType$member'] ??= new Schema(id: 'com.amazonaws.iam#OpenIDConnectProviderListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::openIDConnectProviderListEntry()->getMembers(), targetClass: OpenIDConnectProviderListEntry::class))
            ],
            targetClass: ListOpenIDConnectProvidersResponse::class
        );
    }

    public static function listOrganizationsFeaturesRequest(): Schema
    {
        if (isset(self::$ListOrganizationsFeaturesRequest)) {
            return self::$ListOrganizationsFeaturesRequest;
        }

        return self::$ListOrganizationsFeaturesRequest = new Schema(
            id: 'com.amazonaws.iam#ListOrganizationsFeaturesRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: ListOrganizationsFeaturesRequest::class
        );
    }

    public static function listOrganizationsFeaturesResponse(): Schema
    {
        if (isset(self::$ListOrganizationsFeaturesResponse)) {
            return self::$ListOrganizationsFeaturesResponse;
        }

        return self::$ListOrganizationsFeaturesResponse = new Schema(
            id: 'com.amazonaws.iam#ListOrganizationsFeaturesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListOrganizationsFeaturesResponse$OrganizationId', type: ShapeType::String_, memberName: 'OrganizationId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListOrganizationsFeaturesResponse$EnabledFeatures', type: ShapeType::List_, memberName: 'EnabledFeatures', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#FeaturesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#FeaturesListType$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: FeatureType::class))
            ],
            targetClass: ListOrganizationsFeaturesResponse::class
        );
    }

    public static function listPoliciesGrantingServiceAccessEntry(): Schema
    {
        if (isset(self::$ListPoliciesGrantingServiceAccessEntry)) {
            return self::$ListPoliciesGrantingServiceAccessEntry;
        }

        return self::$ListPoliciesGrantingServiceAccessEntry = new Schema(
            id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessEntry$ServiceNamespace', type: ShapeType::String_, memberName: 'ServiceNamespace', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessEntry$Policies', type: ShapeType::List_, memberName: 'Policies', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyGrantingServiceAccessListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyGrantingServiceAccessListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyGrantingServiceAccess()->getMembers(), targetClass: PolicyGrantingServiceAccess::class))
            ],
            targetClass: ListPoliciesGrantingServiceAccessEntry::class
        );
    }

    public static function listPoliciesGrantingServiceAccessRequest(): Schema
    {
        if (isset(self::$ListPoliciesGrantingServiceAccessRequest)) {
            return self::$ListPoliciesGrantingServiceAccessRequest;
        }

        return self::$ListPoliciesGrantingServiceAccessRequest = new Schema(
            id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessRequest$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessRequest$ServiceNamespaces', type: ShapeType::List_, memberName: 'ServiceNamespaces', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#serviceNamespaceListType$member'] ??= new Schema(id: 'com.amazonaws.iam#serviceNamespaceListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListPoliciesGrantingServiceAccessRequest::class
        );
    }

    public static function listPoliciesGrantingServiceAccessResponse(): Schema
    {
        if (isset(self::$ListPoliciesGrantingServiceAccessResponse)) {
            return self::$ListPoliciesGrantingServiceAccessResponse;
        }

        return self::$ListPoliciesGrantingServiceAccessResponse = new Schema(
            id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessResponse$PoliciesGrantingServiceAccess', type: ShapeType::List_, memberName: 'PoliciesGrantingServiceAccess', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#listPolicyGrantingServiceAccessResponseListType$member'] ??= new Schema(id: 'com.amazonaws.iam#listPolicyGrantingServiceAccessResponseListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::listPoliciesGrantingServiceAccessEntry()->getMembers(), targetClass: ListPoliciesGrantingServiceAccessEntry::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListPoliciesGrantingServiceAccessResponse::class
        );
    }

    public static function listPoliciesRequest(): Schema
    {
        if (isset(self::$ListPoliciesRequest)) {
            return self::$ListPoliciesRequest;
        }

        return self::$ListPoliciesRequest = new Schema(
            id: 'com.amazonaws.iam#ListPoliciesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListPoliciesRequest$Scope', type: ShapeType::Enum, memberName: 'Scope', memberIndex: 0, targetClass: policyScopeType::class),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesRequest$OnlyAttached', type: ShapeType::Boolean, memberName: 'OnlyAttached', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesRequest$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesRequest$PolicyUsageFilter', type: ShapeType::Enum, memberName: 'PolicyUsageFilter', memberIndex: 3, targetClass: PolicyUsageType::class),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 5)
            ],
            targetClass: ListPoliciesRequest::class
        );
    }

    public static function listPoliciesResponse(): Schema
    {
        if (isset(self::$ListPoliciesResponse)) {
            return self::$ListPoliciesResponse;
        }

        return self::$ListPoliciesResponse = new Schema(
            id: 'com.amazonaws.iam#ListPoliciesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListPoliciesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesResponse$Policies', type: ShapeType::List_, memberName: 'Policies', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policy()->getMembers(), targetClass: Policy::class)),
                new Schema(id: 'com.amazonaws.iam#ListPoliciesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListPoliciesResponse::class
        );
    }

    public static function listPolicyTagsRequest(): Schema
    {
        if (isset(self::$ListPolicyTagsRequest)) {
            return self::$ListPolicyTagsRequest;
        }

        return self::$ListPolicyTagsRequest = new Schema(
            id: 'com.amazonaws.iam#ListPolicyTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListPolicyTagsRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListPolicyTagsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListPolicyTagsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListPolicyTagsRequest::class
        );
    }

    public static function listPolicyTagsResponse(): Schema
    {
        if (isset(self::$ListPolicyTagsResponse)) {
            return self::$ListPolicyTagsResponse;
        }

        return self::$ListPolicyTagsResponse = new Schema(
            id: 'com.amazonaws.iam#ListPolicyTagsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListPolicyTagsResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListPolicyTagsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListPolicyTagsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListPolicyTagsResponse::class
        );
    }

    public static function listPolicyVersionsRequest(): Schema
    {
        if (isset(self::$ListPolicyVersionsRequest)) {
            return self::$ListPolicyVersionsRequest;
        }

        return self::$ListPolicyVersionsRequest = new Schema(
            id: 'com.amazonaws.iam#ListPolicyVersionsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListPolicyVersionsRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListPolicyVersionsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListPolicyVersionsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListPolicyVersionsRequest::class
        );
    }

    public static function listPolicyVersionsResponse(): Schema
    {
        if (isset(self::$ListPolicyVersionsResponse)) {
            return self::$ListPolicyVersionsResponse;
        }

        return self::$ListPolicyVersionsResponse = new Schema(
            id: 'com.amazonaws.iam#ListPolicyVersionsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListPolicyVersionsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListPolicyVersionsResponse$Versions', type: ShapeType::List_, memberName: 'Versions', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyDocumentVersionListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyDocumentVersionListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyVersion()->getMembers(), targetClass: PolicyVersion::class)),
                new Schema(id: 'com.amazonaws.iam#ListPolicyVersionsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListPolicyVersionsResponse::class
        );
    }

    public static function listRolePoliciesRequest(): Schema
    {
        if (isset(self::$ListRolePoliciesRequest)) {
            return self::$ListRolePoliciesRequest;
        }

        return self::$ListRolePoliciesRequest = new Schema(
            id: 'com.amazonaws.iam#ListRolePoliciesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListRolePoliciesRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListRolePoliciesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListRolePoliciesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListRolePoliciesRequest::class
        );
    }

    public static function listRolePoliciesResponse(): Schema
    {
        if (isset(self::$ListRolePoliciesResponse)) {
            return self::$ListRolePoliciesResponse;
        }

        return self::$ListRolePoliciesResponse = new Schema(
            id: 'com.amazonaws.iam#ListRolePoliciesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListRolePoliciesResponse$PolicyNames', type: ShapeType::List_, memberName: 'PolicyNames', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyNameListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyNameListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListRolePoliciesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListRolePoliciesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListRolePoliciesResponse::class
        );
    }

    public static function listRoleTagsRequest(): Schema
    {
        if (isset(self::$ListRoleTagsRequest)) {
            return self::$ListRoleTagsRequest;
        }

        return self::$ListRoleTagsRequest = new Schema(
            id: 'com.amazonaws.iam#ListRoleTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListRoleTagsRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListRoleTagsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListRoleTagsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListRoleTagsRequest::class
        );
    }

    public static function listRoleTagsResponse(): Schema
    {
        if (isset(self::$ListRoleTagsResponse)) {
            return self::$ListRoleTagsResponse;
        }

        return self::$ListRoleTagsResponse = new Schema(
            id: 'com.amazonaws.iam#ListRoleTagsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListRoleTagsResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListRoleTagsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListRoleTagsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListRoleTagsResponse::class
        );
    }

    public static function listRolesRequest(): Schema
    {
        if (isset(self::$ListRolesRequest)) {
            return self::$ListRolesRequest;
        }

        return self::$ListRolesRequest = new Schema(
            id: 'com.amazonaws.iam#ListRolesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListRolesRequest$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListRolesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListRolesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListRolesRequest::class
        );
    }

    public static function listRolesResponse(): Schema
    {
        if (isset(self::$ListRolesResponse)) {
            return self::$ListRolesResponse;
        }

        return self::$ListRolesResponse = new Schema(
            id: 'com.amazonaws.iam#ListRolesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListRolesResponse$Roles', type: ShapeType::List_, memberName: 'Roles', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#roleListType$member'] ??= new Schema(id: 'com.amazonaws.iam#roleListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::role()->getMembers(), targetClass: Role::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListRolesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListRolesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListRolesResponse::class
        );
    }

    public static function listSAMLProviderTagsRequest(): Schema
    {
        if (isset(self::$ListSAMLProviderTagsRequest)) {
            return self::$ListSAMLProviderTagsRequest;
        }

        return self::$ListSAMLProviderTagsRequest = new Schema(
            id: 'com.amazonaws.iam#ListSAMLProviderTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListSAMLProviderTagsRequest$SAMLProviderArn', type: ShapeType::String_, memberName: 'SAMLProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListSAMLProviderTagsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListSAMLProviderTagsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListSAMLProviderTagsRequest::class
        );
    }

    public static function listSAMLProviderTagsResponse(): Schema
    {
        if (isset(self::$ListSAMLProviderTagsResponse)) {
            return self::$ListSAMLProviderTagsResponse;
        }

        return self::$ListSAMLProviderTagsResponse = new Schema(
            id: 'com.amazonaws.iam#ListSAMLProviderTagsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListSAMLProviderTagsResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListSAMLProviderTagsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListSAMLProviderTagsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListSAMLProviderTagsResponse::class
        );
    }

    public static function listSAMLProvidersRequest(): Schema
    {
        if (isset(self::$ListSAMLProvidersRequest)) {
            return self::$ListSAMLProvidersRequest;
        }

        return self::$ListSAMLProvidersRequest = new Schema(
            id: 'com.amazonaws.iam#ListSAMLProvidersRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: ListSAMLProvidersRequest::class
        );
    }

    public static function listSAMLProvidersResponse(): Schema
    {
        if (isset(self::$ListSAMLProvidersResponse)) {
            return self::$ListSAMLProvidersResponse;
        }

        return self::$ListSAMLProvidersResponse = new Schema(
            id: 'com.amazonaws.iam#ListSAMLProvidersResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListSAMLProvidersResponse$SAMLProviderList', type: ShapeType::List_, memberName: 'SAMLProviderList', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#SAMLProviderListType$member'] ??= new Schema(id: 'com.amazonaws.iam#SAMLProviderListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::sAMLProviderListEntry()->getMembers(), targetClass: SAMLProviderListEntry::class))
            ],
            targetClass: ListSAMLProvidersResponse::class
        );
    }

    public static function listSSHPublicKeysRequest(): Schema
    {
        if (isset(self::$ListSSHPublicKeysRequest)) {
            return self::$ListSSHPublicKeysRequest;
        }

        return self::$ListSSHPublicKeysRequest = new Schema(
            id: 'com.amazonaws.iam#ListSSHPublicKeysRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListSSHPublicKeysRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListSSHPublicKeysRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListSSHPublicKeysRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListSSHPublicKeysRequest::class
        );
    }

    public static function listSSHPublicKeysResponse(): Schema
    {
        if (isset(self::$ListSSHPublicKeysResponse)) {
            return self::$ListSSHPublicKeysResponse;
        }

        return self::$ListSSHPublicKeysResponse = new Schema(
            id: 'com.amazonaws.iam#ListSSHPublicKeysResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListSSHPublicKeysResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListSSHPublicKeysResponse$SSHPublicKeys', type: ShapeType::List_, memberName: 'SSHPublicKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#SSHPublicKeyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#SSHPublicKeyListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::sSHPublicKeyMetadata()->getMembers(), targetClass: SSHPublicKeyMetadata::class)),
                new Schema(id: 'com.amazonaws.iam#ListSSHPublicKeysResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListSSHPublicKeysResponse::class
        );
    }

    public static function listServerCertificateTagsRequest(): Schema
    {
        if (isset(self::$ListServerCertificateTagsRequest)) {
            return self::$ListServerCertificateTagsRequest;
        }

        return self::$ListServerCertificateTagsRequest = new Schema(
            id: 'com.amazonaws.iam#ListServerCertificateTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListServerCertificateTagsRequest$ServerCertificateName', type: ShapeType::String_, memberName: 'ServerCertificateName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListServerCertificateTagsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListServerCertificateTagsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListServerCertificateTagsRequest::class
        );
    }

    public static function listServerCertificateTagsResponse(): Schema
    {
        if (isset(self::$ListServerCertificateTagsResponse)) {
            return self::$ListServerCertificateTagsResponse;
        }

        return self::$ListServerCertificateTagsResponse = new Schema(
            id: 'com.amazonaws.iam#ListServerCertificateTagsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListServerCertificateTagsResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListServerCertificateTagsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListServerCertificateTagsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListServerCertificateTagsResponse::class
        );
    }

    public static function listServerCertificatesRequest(): Schema
    {
        if (isset(self::$ListServerCertificatesRequest)) {
            return self::$ListServerCertificatesRequest;
        }

        return self::$ListServerCertificatesRequest = new Schema(
            id: 'com.amazonaws.iam#ListServerCertificatesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListServerCertificatesRequest$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListServerCertificatesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListServerCertificatesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListServerCertificatesRequest::class
        );
    }

    public static function listServerCertificatesResponse(): Schema
    {
        if (isset(self::$ListServerCertificatesResponse)) {
            return self::$ListServerCertificatesResponse;
        }

        return self::$ListServerCertificatesResponse = new Schema(
            id: 'com.amazonaws.iam#ListServerCertificatesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListServerCertificatesResponse$ServerCertificateMetadataList', type: ShapeType::List_, memberName: 'ServerCertificateMetadataList', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#serverCertificateMetadataListType$member'] ??= new Schema(id: 'com.amazonaws.iam#serverCertificateMetadataListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::serverCertificateMetadata()->getMembers(), targetClass: ServerCertificateMetadata::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListServerCertificatesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListServerCertificatesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListServerCertificatesResponse::class
        );
    }

    public static function listServiceSpecificCredentialsRequest(): Schema
    {
        if (isset(self::$ListServiceSpecificCredentialsRequest)) {
            return self::$ListServiceSpecificCredentialsRequest;
        }

        return self::$ListServiceSpecificCredentialsRequest = new Schema(
            id: 'com.amazonaws.iam#ListServiceSpecificCredentialsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListServiceSpecificCredentialsRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListServiceSpecificCredentialsRequest$ServiceName', type: ShapeType::String_, memberName: 'ServiceName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListServiceSpecificCredentialsRequest$AllUsers', type: ShapeType::Boolean, memberName: 'AllUsers', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ListServiceSpecificCredentialsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#ListServiceSpecificCredentialsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 4)
            ],
            targetClass: ListServiceSpecificCredentialsRequest::class
        );
    }

    public static function listServiceSpecificCredentialsResponse(): Schema
    {
        if (isset(self::$ListServiceSpecificCredentialsResponse)) {
            return self::$ListServiceSpecificCredentialsResponse;
        }

        return self::$ListServiceSpecificCredentialsResponse = new Schema(
            id: 'com.amazonaws.iam#ListServiceSpecificCredentialsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListServiceSpecificCredentialsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListServiceSpecificCredentialsResponse$ServiceSpecificCredentials', type: ShapeType::List_, memberName: 'ServiceSpecificCredentials', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#ServiceSpecificCredentialsListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredentialsListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::serviceSpecificCredentialMetadata()->getMembers(), targetClass: ServiceSpecificCredentialMetadata::class)),
                new Schema(id: 'com.amazonaws.iam#ListServiceSpecificCredentialsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListServiceSpecificCredentialsResponse::class
        );
    }

    public static function listSigningCertificatesRequest(): Schema
    {
        if (isset(self::$ListSigningCertificatesRequest)) {
            return self::$ListSigningCertificatesRequest;
        }

        return self::$ListSigningCertificatesRequest = new Schema(
            id: 'com.amazonaws.iam#ListSigningCertificatesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListSigningCertificatesRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListSigningCertificatesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListSigningCertificatesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListSigningCertificatesRequest::class
        );
    }

    public static function listSigningCertificatesResponse(): Schema
    {
        if (isset(self::$ListSigningCertificatesResponse)) {
            return self::$ListSigningCertificatesResponse;
        }

        return self::$ListSigningCertificatesResponse = new Schema(
            id: 'com.amazonaws.iam#ListSigningCertificatesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListSigningCertificatesResponse$Certificates', type: ShapeType::List_, memberName: 'Certificates', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#certificateListType$member'] ??= new Schema(id: 'com.amazonaws.iam#certificateListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::signingCertificate()->getMembers(), targetClass: SigningCertificate::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListSigningCertificatesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListSigningCertificatesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListSigningCertificatesResponse::class
        );
    }

    public static function listUserPoliciesRequest(): Schema
    {
        if (isset(self::$ListUserPoliciesRequest)) {
            return self::$ListUserPoliciesRequest;
        }

        return self::$ListUserPoliciesRequest = new Schema(
            id: 'com.amazonaws.iam#ListUserPoliciesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListUserPoliciesRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListUserPoliciesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListUserPoliciesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListUserPoliciesRequest::class
        );
    }

    public static function listUserPoliciesResponse(): Schema
    {
        if (isset(self::$ListUserPoliciesResponse)) {
            return self::$ListUserPoliciesResponse;
        }

        return self::$ListUserPoliciesResponse = new Schema(
            id: 'com.amazonaws.iam#ListUserPoliciesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListUserPoliciesResponse$PolicyNames', type: ShapeType::List_, memberName: 'PolicyNames', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyNameListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyNameListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListUserPoliciesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListUserPoliciesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListUserPoliciesResponse::class
        );
    }

    public static function listUserTagsRequest(): Schema
    {
        if (isset(self::$ListUserTagsRequest)) {
            return self::$ListUserTagsRequest;
        }

        return self::$ListUserTagsRequest = new Schema(
            id: 'com.amazonaws.iam#ListUserTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListUserTagsRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListUserTagsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListUserTagsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListUserTagsRequest::class
        );
    }

    public static function listUserTagsResponse(): Schema
    {
        if (isset(self::$ListUserTagsResponse)) {
            return self::$ListUserTagsResponse;
        }

        return self::$ListUserTagsResponse = new Schema(
            id: 'com.amazonaws.iam#ListUserTagsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListUserTagsResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListUserTagsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListUserTagsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListUserTagsResponse::class
        );
    }

    public static function listUsersRequest(): Schema
    {
        if (isset(self::$ListUsersRequest)) {
            return self::$ListUsersRequest;
        }

        return self::$ListUsersRequest = new Schema(
            id: 'com.amazonaws.iam#ListUsersRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListUsersRequest$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ListUsersRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListUsersRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListUsersRequest::class
        );
    }

    public static function listUsersResponse(): Schema
    {
        if (isset(self::$ListUsersResponse)) {
            return self::$ListUsersResponse;
        }

        return self::$ListUsersResponse = new Schema(
            id: 'com.amazonaws.iam#ListUsersResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListUsersResponse$Users', type: ShapeType::List_, memberName: 'Users', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#userListType$member'] ??= new Schema(id: 'com.amazonaws.iam#userListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::user()->getMembers(), targetClass: User::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListUsersResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListUsersResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListUsersResponse::class
        );
    }

    public static function listVirtualMFADevicesRequest(): Schema
    {
        if (isset(self::$ListVirtualMFADevicesRequest)) {
            return self::$ListVirtualMFADevicesRequest;
        }

        return self::$ListVirtualMFADevicesRequest = new Schema(
            id: 'com.amazonaws.iam#ListVirtualMFADevicesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListVirtualMFADevicesRequest$AssignmentStatus', type: ShapeType::Enum, memberName: 'AssignmentStatus', memberIndex: 0, targetClass: assignmentStatusType::class),
                new Schema(id: 'com.amazonaws.iam#ListVirtualMFADevicesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListVirtualMFADevicesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListVirtualMFADevicesRequest::class
        );
    }

    public static function listVirtualMFADevicesResponse(): Schema
    {
        if (isset(self::$ListVirtualMFADevicesResponse)) {
            return self::$ListVirtualMFADevicesResponse;
        }

        return self::$ListVirtualMFADevicesResponse = new Schema(
            id: 'com.amazonaws.iam#ListVirtualMFADevicesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListVirtualMFADevicesResponse$VirtualMFADevices', type: ShapeType::List_, memberName: 'VirtualMFADevices', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#virtualMFADeviceListType$member'] ??= new Schema(id: 'com.amazonaws.iam#virtualMFADeviceListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::virtualMFADevice()->getMembers(), targetClass: VirtualMFADevice::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListVirtualMFADevicesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListVirtualMFADevicesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListVirtualMFADevicesResponse::class
        );
    }

    public static function listWorkloadIdentityProviderOutboundSignersRequest(): Schema
    {
        if (isset(self::$ListWorkloadIdentityProviderOutboundSignersRequest)) {
            return self::$ListWorkloadIdentityProviderOutboundSignersRequest;
        }

        return self::$ListWorkloadIdentityProviderOutboundSignersRequest = new Schema(
            id: 'com.amazonaws.iam#ListWorkloadIdentityProviderOutboundSignersRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderOutboundSignersRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderOutboundSignersRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderOutboundSignersRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListWorkloadIdentityProviderOutboundSignersRequest::class
        );
    }

    public static function listWorkloadIdentityProviderOutboundSignersResponse(): Schema
    {
        if (isset(self::$ListWorkloadIdentityProviderOutboundSignersResponse)) {
            return self::$ListWorkloadIdentityProviderOutboundSignersResponse;
        }

        return self::$ListWorkloadIdentityProviderOutboundSignersResponse = new Schema(
            id: 'com.amazonaws.iam#ListWorkloadIdentityProviderOutboundSignersResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderOutboundSignersResponse$OutboundSigners', type: ShapeType::List_, memberName: 'OutboundSigners', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#workloadIdentityOutboundSignerSummaryListType$member'] ??= new Schema(id: 'com.amazonaws.iam#workloadIdentityOutboundSignerSummaryListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::workloadIdentityOutboundSignerSummary()->getMembers(), targetClass: WorkloadIdentityOutboundSignerSummary::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderOutboundSignersResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderOutboundSignersResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListWorkloadIdentityProviderOutboundSignersResponse::class
        );
    }

    public static function listWorkloadIdentityProviderTagsRequest(): Schema
    {
        if (isset(self::$ListWorkloadIdentityProviderTagsRequest)) {
            return self::$ListWorkloadIdentityProviderTagsRequest;
        }

        return self::$ListWorkloadIdentityProviderTagsRequest = new Schema(
            id: 'com.amazonaws.iam#ListWorkloadIdentityProviderTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderTagsRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderTagsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderTagsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListWorkloadIdentityProviderTagsRequest::class
        );
    }

    public static function listWorkloadIdentityProviderTagsResponse(): Schema
    {
        if (isset(self::$ListWorkloadIdentityProviderTagsResponse)) {
            return self::$ListWorkloadIdentityProviderTagsResponse;
        }

        return self::$ListWorkloadIdentityProviderTagsResponse = new Schema(
            id: 'com.amazonaws.iam#ListWorkloadIdentityProviderTagsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderTagsResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderTagsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProviderTagsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListWorkloadIdentityProviderTagsResponse::class
        );
    }

    public static function listWorkloadIdentityProvidersRequest(): Schema
    {
        if (isset(self::$ListWorkloadIdentityProvidersRequest)) {
            return self::$ListWorkloadIdentityProvidersRequest;
        }

        return self::$ListWorkloadIdentityProvidersRequest = new Schema(
            id: 'com.amazonaws.iam#ListWorkloadIdentityProvidersRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProvidersRequest$ResourceScope', type: ShapeType::Enum, memberName: 'ResourceScope', memberIndex: 0, targetClass: workloadIdentityProviderScopeType::class),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProvidersRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProvidersRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListWorkloadIdentityProvidersRequest::class
        );
    }

    public static function listWorkloadIdentityProvidersResponse(): Schema
    {
        if (isset(self::$ListWorkloadIdentityProvidersResponse)) {
            return self::$ListWorkloadIdentityProvidersResponse;
        }

        return self::$ListWorkloadIdentityProvidersResponse = new Schema(
            id: 'com.amazonaws.iam#ListWorkloadIdentityProvidersResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProvidersResponse$WorkloadIdentityProviders', type: ShapeType::List_, memberName: 'WorkloadIdentityProviders', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#workloadIdentityProviderListType$member'] ??= new Schema(id: 'com.amazonaws.iam#workloadIdentityProviderListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::workloadIdentityProviderListEntry()->getMembers(), targetClass: WorkloadIdentityProviderListEntry::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProvidersResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityProvidersResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListWorkloadIdentityProvidersResponse::class
        );
    }

    public static function listWorkloadIdentityTemplateTagsRequest(): Schema
    {
        if (isset(self::$ListWorkloadIdentityTemplateTagsRequest)) {
            return self::$ListWorkloadIdentityTemplateTagsRequest;
        }

        return self::$ListWorkloadIdentityTemplateTagsRequest = new Schema(
            id: 'com.amazonaws.iam#ListWorkloadIdentityTemplateTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplateTagsRequest$WorkloadIdentityTemplateArn', type: ShapeType::String_, memberName: 'WorkloadIdentityTemplateArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplateTagsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplateTagsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2)
            ],
            targetClass: ListWorkloadIdentityTemplateTagsRequest::class
        );
    }

    public static function listWorkloadIdentityTemplateTagsResponse(): Schema
    {
        if (isset(self::$ListWorkloadIdentityTemplateTagsResponse)) {
            return self::$ListWorkloadIdentityTemplateTagsResponse;
        }

        return self::$ListWorkloadIdentityTemplateTagsResponse = new Schema(
            id: 'com.amazonaws.iam#ListWorkloadIdentityTemplateTagsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplateTagsResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplateTagsResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplateTagsResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListWorkloadIdentityTemplateTagsResponse::class
        );
    }

    public static function listWorkloadIdentityTemplatesRequest(): Schema
    {
        if (isset(self::$ListWorkloadIdentityTemplatesRequest)) {
            return self::$ListWorkloadIdentityTemplatesRequest;
        }

        return self::$ListWorkloadIdentityTemplatesRequest = new Schema(
            id: 'com.amazonaws.iam#ListWorkloadIdentityTemplatesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplatesRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplatesRequest$ResourceScope', type: ShapeType::Enum, memberName: 'ResourceScope', memberIndex: 1, targetClass: WorkloadIdentityResourceScopeType::class),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplatesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplatesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplatesRequest$Filter', type: ShapeType::String_, memberName: 'Filter', memberIndex: 4)
            ],
            targetClass: ListWorkloadIdentityTemplatesRequest::class
        );
    }

    public static function listWorkloadIdentityTemplatesResponse(): Schema
    {
        if (isset(self::$ListWorkloadIdentityTemplatesResponse)) {
            return self::$ListWorkloadIdentityTemplatesResponse;
        }

        return self::$ListWorkloadIdentityTemplatesResponse = new Schema(
            id: 'com.amazonaws.iam#ListWorkloadIdentityTemplatesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplatesResponse$WorkloadIdentityTemplates', type: ShapeType::List_, memberName: 'WorkloadIdentityTemplates', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#workloadIdentityTemplateSummaryListType$member'] ??= new Schema(id: 'com.amazonaws.iam#workloadIdentityTemplateSummaryListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::workloadIdentityTemplateSummary()->getMembers(), targetClass: WorkloadIdentityTemplateSummary::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplatesResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ListWorkloadIdentityTemplatesResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: ListWorkloadIdentityTemplatesResponse::class
        );
    }

    public static function loginProfile(): Schema
    {
        if (isset(self::$LoginProfile)) {
            return self::$LoginProfile;
        }

        return self::$LoginProfile = new Schema(
            id: 'com.amazonaws.iam#LoginProfile',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#LoginProfile$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#LoginProfile$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#LoginProfile$PasswordResetRequired', type: ShapeType::Boolean, memberName: 'PasswordResetRequired', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#LoginProfile$MaxSigninSessionDuration', type: ShapeType::Integer, memberName: 'MaxSigninSessionDuration', memberIndex: 3)
            ],
            targetClass: LoginProfile::class
        );
    }

    public static function mFADevice(): Schema
    {
        if (isset(self::$MFADevice)) {
            return self::$MFADevice;
        }

        return self::$MFADevice = new Schema(
            id: 'com.amazonaws.iam#MFADevice',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#MFADevice$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#MFADevice$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#MFADevice$EnableDate', type: ShapeType::Timestamp, memberName: 'EnableDate', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: MFADevice::class
        );
    }

    public static function malformedCertificateException(): Schema
    {
        if (isset(self::$MalformedCertificateException)) {
            return self::$MalformedCertificateException;
        }

        return self::$MalformedCertificateException = new Schema(
            id: 'com.amazonaws.iam#MalformedCertificateException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#MalformedCertificateException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: MalformedCertificateException::class
        );
    }

    public static function malformedPolicyDocumentException(): Schema
    {
        if (isset(self::$MalformedPolicyDocumentException)) {
            return self::$MalformedPolicyDocumentException;
        }

        return self::$MalformedPolicyDocumentException = new Schema(
            id: 'com.amazonaws.iam#MalformedPolicyDocumentException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#MalformedPolicyDocumentException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: MalformedPolicyDocumentException::class
        );
    }

    public static function managedPolicyDetail(): Schema
    {
        if (isset(self::$ManagedPolicyDetail)) {
            return self::$ManagedPolicyDetail;
        }

        return self::$ManagedPolicyDetail = new Schema(
            id: 'com.amazonaws.iam#ManagedPolicyDetail',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$IsAttachable', type: ShapeType::Boolean, memberName: 'IsAttachable', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$PolicyId', type: ShapeType::String_, memberName: 'PolicyId', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$DefaultVersionId', type: ShapeType::String_, memberName: 'DefaultVersionId', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$AttachmentCount', type: ShapeType::Integer, memberName: 'AttachmentCount', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$PermissionsBoundaryUsageCount', type: ShapeType::Integer, memberName: 'PermissionsBoundaryUsageCount', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 8),
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 9),
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$UpdateDate', type: ShapeType::Timestamp, memberName: 'UpdateDate', memberIndex: 10),
                new Schema(id: 'com.amazonaws.iam#ManagedPolicyDetail$PolicyVersionList', type: ShapeType::List_, memberName: 'PolicyVersionList', memberIndex: 11, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyDocumentVersionListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyDocumentVersionListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyVersion()->getMembers(), targetClass: PolicyVersion::class))
            ],
            targetClass: ManagedPolicyDetail::class
        );
    }

    public static function nameConflictException(): Schema
    {
        if (isset(self::$NameConflictException)) {
            return self::$NameConflictException;
        }

        return self::$NameConflictException = new Schema(
            id: 'com.amazonaws.iam#NameConflictException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#NameConflictException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: NameConflictException::class
        );
    }

    public static function noSuchEntityException(): Schema
    {
        if (isset(self::$NoSuchEntityException)) {
            return self::$NoSuchEntityException;
        }

        return self::$NoSuchEntityException = new Schema(
            id: 'com.amazonaws.iam#NoSuchEntityException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#NoSuchEntityException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: NoSuchEntityException::class
        );
    }

    public static function openIDConnectProviderListEntry(): Schema
    {
        if (isset(self::$OpenIDConnectProviderListEntry)) {
            return self::$OpenIDConnectProviderListEntry;
        }

        return self::$OpenIDConnectProviderListEntry = new Schema(
            id: 'com.amazonaws.iam#OpenIDConnectProviderListEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#OpenIDConnectProviderListEntry$IsTrustedIdentityPropagationEnabled', type: ShapeType::Boolean, memberName: 'IsTrustedIdentityPropagationEnabled', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#OpenIDConnectProviderListEntry$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 1)
            ],
            targetClass: OpenIDConnectProviderListEntry::class
        );
    }

    public static function openIdIdpCommunicationErrorException(): Schema
    {
        if (isset(self::$OpenIdIdpCommunicationErrorException)) {
            return self::$OpenIdIdpCommunicationErrorException;
        }

        return self::$OpenIdIdpCommunicationErrorException = new Schema(
            id: 'com.amazonaws.iam#OpenIdIdpCommunicationErrorException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#OpenIdIdpCommunicationErrorException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: OpenIdIdpCommunicationErrorException::class
        );
    }

    public static function orderedOrganizationPolicyType(): Schema
    {
        if (isset(self::$OrderedOrganizationPolicyType)) {
            return self::$OrderedOrganizationPolicyType;
        }

        return self::$OrderedOrganizationPolicyType = new Schema(
            id: 'com.amazonaws.iam#OrderedOrganizationPolicyType',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#OrderedOrganizationPolicyType$ServiceControlPolicyInputList', type: ShapeType::List_, memberName: 'ServiceControlPolicyInputList', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#SimulationPolicyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#SimulationPolicyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0))
            ],
            targetClass: OrderedOrganizationPolicyType::class
        );
    }

    public static function organizationLevelResourcesExistException(): Schema
    {
        if (isset(self::$OrganizationLevelResourcesExistException)) {
            return self::$OrganizationLevelResourcesExistException;
        }

        return self::$OrganizationLevelResourcesExistException = new Schema(
            id: 'com.amazonaws.iam#OrganizationLevelResourcesExistException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#OrganizationLevelResourcesExistException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: OrganizationLevelResourcesExistException::class
        );
    }

    public static function organizationNotFoundException(): Schema
    {
        if (isset(self::$OrganizationNotFoundException)) {
            return self::$OrganizationNotFoundException;
        }

        return self::$OrganizationNotFoundException = new Schema(
            id: 'com.amazonaws.iam#OrganizationNotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#OrganizationNotFoundException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: OrganizationNotFoundException::class
        );
    }

    public static function organizationNotInAllFeaturesModeException(): Schema
    {
        if (isset(self::$OrganizationNotInAllFeaturesModeException)) {
            return self::$OrganizationNotInAllFeaturesModeException;
        }

        return self::$OrganizationNotInAllFeaturesModeException = new Schema(
            id: 'com.amazonaws.iam#OrganizationNotInAllFeaturesModeException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#OrganizationNotInAllFeaturesModeException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: OrganizationNotInAllFeaturesModeException::class
        );
    }

    public static function organizationsDecisionDetail(): Schema
    {
        if (isset(self::$OrganizationsDecisionDetail)) {
            return self::$OrganizationsDecisionDetail;
        }

        return self::$OrganizationsDecisionDetail = new Schema(
            id: 'com.amazonaws.iam#OrganizationsDecisionDetail',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#OrganizationsDecisionDetail$AllowedByOrganizations', type: ShapeType::Boolean, memberName: 'AllowedByOrganizations', memberIndex: 0)
            ],
            targetClass: OrganizationsDecisionDetail::class
        );
    }

    public static function parameterDefinition(): Schema
    {
        if (isset(self::$ParameterDefinition)) {
            return self::$ParameterDefinition;
        }

        return self::$ParameterDefinition = new Schema(
            id: 'com.amazonaws.iam#ParameterDefinition',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ParameterDefinition$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ParameterDefinition$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 1, traits: [14 => true], targetClass: parameterTypeType::class),
                new Schema(id: 'com.amazonaws.iam#ParameterDefinition$IsRequired', type: ShapeType::Boolean, memberName: 'IsRequired', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ParameterDefinition$Immutable', type: ShapeType::Boolean, memberName: 'Immutable', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#ParameterDefinition$SubType', type: ShapeType::String_, memberName: 'SubType', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#ParameterDefinition$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#ParameterDefinition$DefaultValue', type: ShapeType::String_, memberName: 'DefaultValue', memberIndex: 6)
            ],
            targetClass: ParameterDefinition::class
        );
    }

    public static function passwordPolicy(): Schema
    {
        if (isset(self::$PasswordPolicy)) {
            return self::$PasswordPolicy;
        }

        return self::$PasswordPolicy = new Schema(
            id: 'com.amazonaws.iam#PasswordPolicy',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PasswordPolicy$RequireSymbols', type: ShapeType::Boolean, memberName: 'RequireSymbols', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#PasswordPolicy$RequireNumbers', type: ShapeType::Boolean, memberName: 'RequireNumbers', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#PasswordPolicy$RequireUppercaseCharacters', type: ShapeType::Boolean, memberName: 'RequireUppercaseCharacters', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#PasswordPolicy$RequireLowercaseCharacters', type: ShapeType::Boolean, memberName: 'RequireLowercaseCharacters', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#PasswordPolicy$AllowUsersToChangePassword', type: ShapeType::Boolean, memberName: 'AllowUsersToChangePassword', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#PasswordPolicy$ExpirePasswords', type: ShapeType::Boolean, memberName: 'ExpirePasswords', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#PasswordPolicy$MinimumPasswordLength', type: ShapeType::Integer, memberName: 'MinimumPasswordLength', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#PasswordPolicy$MaxPasswordAge', type: ShapeType::Integer, memberName: 'MaxPasswordAge', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#PasswordPolicy$PasswordReusePrevention', type: ShapeType::Integer, memberName: 'PasswordReusePrevention', memberIndex: 8),
                new Schema(id: 'com.amazonaws.iam#PasswordPolicy$HardExpiry', type: ShapeType::Boolean, memberName: 'HardExpiry', memberIndex: 9)
            ],
            targetClass: PasswordPolicy::class
        );
    }

    public static function passwordPolicyViolationException(): Schema
    {
        if (isset(self::$PasswordPolicyViolationException)) {
            return self::$PasswordPolicyViolationException;
        }

        return self::$PasswordPolicyViolationException = new Schema(
            id: 'com.amazonaws.iam#PasswordPolicyViolationException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PasswordPolicyViolationException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: PasswordPolicyViolationException::class
        );
    }

    public static function permissionsBoundaryDecisionDetail(): Schema
    {
        if (isset(self::$PermissionsBoundaryDecisionDetail)) {
            return self::$PermissionsBoundaryDecisionDetail;
        }

        return self::$PermissionsBoundaryDecisionDetail = new Schema(
            id: 'com.amazonaws.iam#PermissionsBoundaryDecisionDetail',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PermissionsBoundaryDecisionDetail$AllowedByPermissionsBoundary', type: ShapeType::Boolean, memberName: 'AllowedByPermissionsBoundary', memberIndex: 0)
            ],
            targetClass: PermissionsBoundaryDecisionDetail::class
        );
    }

    public static function policy(): Schema
    {
        if (isset(self::$Policy)) {
            return self::$Policy;
        }

        return self::$Policy = new Schema(
            id: 'com.amazonaws.iam#Policy',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#Policy$IsAttachable', type: ShapeType::Boolean, memberName: 'IsAttachable', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#Policy$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#Policy$PolicyId', type: ShapeType::String_, memberName: 'PolicyId', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#Policy$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#Policy$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#Policy$DefaultVersionId', type: ShapeType::String_, memberName: 'DefaultVersionId', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#Policy$AttachmentCount', type: ShapeType::Integer, memberName: 'AttachmentCount', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#Policy$PermissionsBoundaryUsageCount', type: ShapeType::Integer, memberName: 'PermissionsBoundaryUsageCount', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#Policy$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 8),
                new Schema(id: 'com.amazonaws.iam#Policy$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 9),
                new Schema(id: 'com.amazonaws.iam#Policy$UpdateDate', type: ShapeType::Timestamp, memberName: 'UpdateDate', memberIndex: 10),
                new Schema(id: 'com.amazonaws.iam#Policy$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 11, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: Policy::class
        );
    }

    public static function policyDetail(): Schema
    {
        if (isset(self::$PolicyDetail)) {
            return self::$PolicyDetail;
        }

        return self::$PolicyDetail = new Schema(
            id: 'com.amazonaws.iam#PolicyDetail',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PolicyDetail$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#PolicyDetail$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 1)
            ],
            targetClass: PolicyDetail::class
        );
    }

    public static function policyEvaluationException(): Schema
    {
        if (isset(self::$PolicyEvaluationException)) {
            return self::$PolicyEvaluationException;
        }

        return self::$PolicyEvaluationException = new Schema(
            id: 'com.amazonaws.iam#PolicyEvaluationException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PolicyEvaluationException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'server'],
            targetClass: PolicyEvaluationException::class
        );
    }

    public static function policyGrantingServiceAccess(): Schema
    {
        if (isset(self::$PolicyGrantingServiceAccess)) {
            return self::$PolicyGrantingServiceAccess;
        }

        return self::$PolicyGrantingServiceAccess = new Schema(
            id: 'com.amazonaws.iam#PolicyGrantingServiceAccess',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PolicyGrantingServiceAccess$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#PolicyGrantingServiceAccess$PolicyType', type: ShapeType::Enum, memberName: 'PolicyType', memberIndex: 1, traits: [14 => true], targetClass: policyType::class),
                new Schema(id: 'com.amazonaws.iam#PolicyGrantingServiceAccess$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#PolicyGrantingServiceAccess$EntityType', type: ShapeType::Enum, memberName: 'EntityType', memberIndex: 3, targetClass: policyOwnerEntityType::class),
                new Schema(id: 'com.amazonaws.iam#PolicyGrantingServiceAccess$EntityName', type: ShapeType::String_, memberName: 'EntityName', memberIndex: 4)
            ],
            targetClass: PolicyGrantingServiceAccess::class
        );
    }

    public static function policyGroup(): Schema
    {
        if (isset(self::$PolicyGroup)) {
            return self::$PolicyGroup;
        }

        return self::$PolicyGroup = new Schema(
            id: 'com.amazonaws.iam#PolicyGroup',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PolicyGroup$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#PolicyGroup$GroupId', type: ShapeType::String_, memberName: 'GroupId', memberIndex: 1)
            ],
            targetClass: PolicyGroup::class
        );
    }

    public static function policyNotAttachableException(): Schema
    {
        if (isset(self::$PolicyNotAttachableException)) {
            return self::$PolicyNotAttachableException;
        }

        return self::$PolicyNotAttachableException = new Schema(
            id: 'com.amazonaws.iam#PolicyNotAttachableException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PolicyNotAttachableException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: PolicyNotAttachableException::class
        );
    }

    public static function policyParameter(): Schema
    {
        if (isset(self::$PolicyParameter)) {
            return self::$PolicyParameter;
        }

        return self::$PolicyParameter = new Schema(
            id: 'com.amazonaws.iam#PolicyParameter',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PolicyParameter$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#PolicyParameter$Values', type: ShapeType::List_, memberName: 'Values', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyParameterValuesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyParameterValuesListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#PolicyParameter$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 2, targetClass: PolicyParameterTypeEnum::class)
            ],
            targetClass: PolicyParameter::class
        );
    }

    public static function policyRole(): Schema
    {
        if (isset(self::$PolicyRole)) {
            return self::$PolicyRole;
        }

        return self::$PolicyRole = new Schema(
            id: 'com.amazonaws.iam#PolicyRole',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PolicyRole$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#PolicyRole$RoleId', type: ShapeType::String_, memberName: 'RoleId', memberIndex: 1)
            ],
            targetClass: PolicyRole::class
        );
    }

    public static function policyUser(): Schema
    {
        if (isset(self::$PolicyUser)) {
            return self::$PolicyUser;
        }

        return self::$PolicyUser = new Schema(
            id: 'com.amazonaws.iam#PolicyUser',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PolicyUser$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#PolicyUser$UserId', type: ShapeType::String_, memberName: 'UserId', memberIndex: 1)
            ],
            targetClass: PolicyUser::class
        );
    }

    public static function policyVersion(): Schema
    {
        if (isset(self::$PolicyVersion)) {
            return self::$PolicyVersion;
        }

        return self::$PolicyVersion = new Schema(
            id: 'com.amazonaws.iam#PolicyVersion',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PolicyVersion$IsDefaultVersion', type: ShapeType::Boolean, memberName: 'IsDefaultVersion', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#PolicyVersion$Document', type: ShapeType::String_, memberName: 'Document', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#PolicyVersion$VersionId', type: ShapeType::String_, memberName: 'VersionId', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#PolicyVersion$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 3)
            ],
            targetClass: PolicyVersion::class
        );
    }

    public static function position(): Schema
    {
        if (isset(self::$Position)) {
            return self::$Position;
        }

        return self::$Position = new Schema(
            id: 'com.amazonaws.iam#Position',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#Position$Line', type: ShapeType::Integer, memberName: 'Line', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#Position$Column', type: ShapeType::Integer, memberName: 'Column', memberIndex: 1)
            ],
            targetClass: Position::class
        );
    }

    public static function putAccountPropertiesRequest(): Schema
    {
        if (isset(self::$PutAccountPropertiesRequest)) {
            return self::$PutAccountPropertiesRequest;
        }

        return self::$PutAccountPropertiesRequest = new Schema(
            id: 'com.amazonaws.iam#PutAccountPropertiesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PutAccountPropertiesRequest$Properties', type: ShapeType::Map, memberName: 'Properties', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.iam#accountPropertiesMapType$key'] ??= new Schema(id: 'com.amazonaws.iam#accountPropertiesMapType$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.iam#accountPropertiesMapType$value'] ??= new Schema(id: 'com.amazonaws.iam#accountPropertiesMapType$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1), traits: [14 => true])
            ],
            targetClass: PutAccountPropertiesRequest::class
        );
    }

    public static function putAccountPropertiesResponse(): Schema
    {
        if (isset(self::$PutAccountPropertiesResponse)) {
            return self::$PutAccountPropertiesResponse;
        }

        return self::$PutAccountPropertiesResponse = new Schema(
            id: 'com.amazonaws.iam#PutAccountPropertiesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutAccountPropertiesResponse::class
        );
    }

    public static function putGroupPolicyRequest(): Schema
    {
        if (isset(self::$PutGroupPolicyRequest)) {
            return self::$PutGroupPolicyRequest;
        }

        return self::$PutGroupPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#PutGroupPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PutGroupPolicyRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#PutGroupPolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#PutGroupPolicyRequest$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: PutGroupPolicyRequest::class
        );
    }

    public static function putRolePermissionsBoundaryRequest(): Schema
    {
        if (isset(self::$PutRolePermissionsBoundaryRequest)) {
            return self::$PutRolePermissionsBoundaryRequest;
        }

        return self::$PutRolePermissionsBoundaryRequest = new Schema(
            id: 'com.amazonaws.iam#PutRolePermissionsBoundaryRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PutRolePermissionsBoundaryRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#PutRolePermissionsBoundaryRequest$PermissionsBoundary', type: ShapeType::String_, memberName: 'PermissionsBoundary', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: PutRolePermissionsBoundaryRequest::class
        );
    }

    public static function putRolePolicyRequest(): Schema
    {
        if (isset(self::$PutRolePolicyRequest)) {
            return self::$PutRolePolicyRequest;
        }

        return self::$PutRolePolicyRequest = new Schema(
            id: 'com.amazonaws.iam#PutRolePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PutRolePolicyRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#PutRolePolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#PutRolePolicyRequest$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: PutRolePolicyRequest::class
        );
    }

    public static function putUserPermissionsBoundaryRequest(): Schema
    {
        if (isset(self::$PutUserPermissionsBoundaryRequest)) {
            return self::$PutUserPermissionsBoundaryRequest;
        }

        return self::$PutUserPermissionsBoundaryRequest = new Schema(
            id: 'com.amazonaws.iam#PutUserPermissionsBoundaryRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PutUserPermissionsBoundaryRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#PutUserPermissionsBoundaryRequest$PermissionsBoundary', type: ShapeType::String_, memberName: 'PermissionsBoundary', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: PutUserPermissionsBoundaryRequest::class
        );
    }

    public static function putUserPolicyRequest(): Schema
    {
        if (isset(self::$PutUserPolicyRequest)) {
            return self::$PutUserPolicyRequest;
        }

        return self::$PutUserPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#PutUserPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PutUserPolicyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#PutUserPolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#PutUserPolicyRequest$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: PutUserPolicyRequest::class
        );
    }

    public static function putWorkloadIdentityProviderResourcePolicyRequest(): Schema
    {
        if (isset(self::$PutWorkloadIdentityProviderResourcePolicyRequest)) {
            return self::$PutWorkloadIdentityProviderResourcePolicyRequest;
        }

        return self::$PutWorkloadIdentityProviderResourcePolicyRequest = new Schema(
            id: 'com.amazonaws.iam#PutWorkloadIdentityProviderResourcePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PutWorkloadIdentityProviderResourcePolicyRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#PutWorkloadIdentityProviderResourcePolicyRequest$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: PutWorkloadIdentityProviderResourcePolicyRequest::class
        );
    }

    public static function putWorkloadIdentityProviderResourcePolicyResponse(): Schema
    {
        if (isset(self::$PutWorkloadIdentityProviderResourcePolicyResponse)) {
            return self::$PutWorkloadIdentityProviderResourcePolicyResponse;
        }

        return self::$PutWorkloadIdentityProviderResourcePolicyResponse = new Schema(
            id: 'com.amazonaws.iam#PutWorkloadIdentityProviderResourcePolicyResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutWorkloadIdentityProviderResourcePolicyResponse::class
        );
    }

    public static function putWorkloadIdentityTemplateAttestationPolicyRequest(): Schema
    {
        if (isset(self::$PutWorkloadIdentityTemplateAttestationPolicyRequest)) {
            return self::$PutWorkloadIdentityTemplateAttestationPolicyRequest;
        }

        return self::$PutWorkloadIdentityTemplateAttestationPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#PutWorkloadIdentityTemplateAttestationPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#PutWorkloadIdentityTemplateAttestationPolicyRequest$WorkloadIdentityTemplateArn', type: ShapeType::String_, memberName: 'WorkloadIdentityTemplateArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#PutWorkloadIdentityTemplateAttestationPolicyRequest$AttestationPolicy', type: ShapeType::String_, memberName: 'AttestationPolicy', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: PutWorkloadIdentityTemplateAttestationPolicyRequest::class
        );
    }

    public static function putWorkloadIdentityTemplateAttestationPolicyResponse(): Schema
    {
        if (isset(self::$PutWorkloadIdentityTemplateAttestationPolicyResponse)) {
            return self::$PutWorkloadIdentityTemplateAttestationPolicyResponse;
        }

        return self::$PutWorkloadIdentityTemplateAttestationPolicyResponse = new Schema(
            id: 'com.amazonaws.iam#PutWorkloadIdentityTemplateAttestationPolicyResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutWorkloadIdentityTemplateAttestationPolicyResponse::class
        );
    }

    public static function rejectDelegationRequestRequest(): Schema
    {
        if (isset(self::$RejectDelegationRequestRequest)) {
            return self::$RejectDelegationRequestRequest;
        }

        return self::$RejectDelegationRequestRequest = new Schema(
            id: 'com.amazonaws.iam#RejectDelegationRequestRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#RejectDelegationRequestRequest$DelegationRequestId', type: ShapeType::String_, memberName: 'DelegationRequestId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#RejectDelegationRequestRequest$Notes', type: ShapeType::String_, memberName: 'Notes', memberIndex: 1)
            ],
            targetClass: RejectDelegationRequestRequest::class
        );
    }

    public static function removeClientIDFromOpenIDConnectProviderRequest(): Schema
    {
        if (isset(self::$RemoveClientIDFromOpenIDConnectProviderRequest)) {
            return self::$RemoveClientIDFromOpenIDConnectProviderRequest;
        }

        return self::$RemoveClientIDFromOpenIDConnectProviderRequest = new Schema(
            id: 'com.amazonaws.iam#RemoveClientIDFromOpenIDConnectProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#RemoveClientIDFromOpenIDConnectProviderRequest$OpenIDConnectProviderArn', type: ShapeType::String_, memberName: 'OpenIDConnectProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#RemoveClientIDFromOpenIDConnectProviderRequest$ClientID', type: ShapeType::String_, memberName: 'ClientID', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: RemoveClientIDFromOpenIDConnectProviderRequest::class
        );
    }

    public static function removeRoleFromInstanceProfileRequest(): Schema
    {
        if (isset(self::$RemoveRoleFromInstanceProfileRequest)) {
            return self::$RemoveRoleFromInstanceProfileRequest;
        }

        return self::$RemoveRoleFromInstanceProfileRequest = new Schema(
            id: 'com.amazonaws.iam#RemoveRoleFromInstanceProfileRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#RemoveRoleFromInstanceProfileRequest$InstanceProfileName', type: ShapeType::String_, memberName: 'InstanceProfileName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#RemoveRoleFromInstanceProfileRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: RemoveRoleFromInstanceProfileRequest::class
        );
    }

    public static function removeUserFromGroupRequest(): Schema
    {
        if (isset(self::$RemoveUserFromGroupRequest)) {
            return self::$RemoveUserFromGroupRequest;
        }

        return self::$RemoveUserFromGroupRequest = new Schema(
            id: 'com.amazonaws.iam#RemoveUserFromGroupRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#RemoveUserFromGroupRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#RemoveUserFromGroupRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: RemoveUserFromGroupRequest::class
        );
    }

    public static function replacementValueEntry(): Schema
    {
        if (isset(self::$ReplacementValueEntry)) {
            return self::$ReplacementValueEntry;
        }

        return self::$ReplacementValueEntry = new Schema(
            id: 'com.amazonaws.iam#ReplacementValueEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ReplacementValueEntry$Values', type: ShapeType::List_, memberName: 'Values', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#replacementValueListType$member'] ??= new Schema(id: 'com.amazonaws.iam#replacementValueListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: ReplacementValueEntry::class
        );
    }

    public static function reportGenerationLimitExceededException(): Schema
    {
        if (isset(self::$ReportGenerationLimitExceededException)) {
            return self::$ReportGenerationLimitExceededException;
        }

        return self::$ReportGenerationLimitExceededException = new Schema(
            id: 'com.amazonaws.iam#ReportGenerationLimitExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ReportGenerationLimitExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ReportGenerationLimitExceededException::class
        );
    }

    public static function resetServiceSpecificCredentialRequest(): Schema
    {
        if (isset(self::$ResetServiceSpecificCredentialRequest)) {
            return self::$ResetServiceSpecificCredentialRequest;
        }

        return self::$ResetServiceSpecificCredentialRequest = new Schema(
            id: 'com.amazonaws.iam#ResetServiceSpecificCredentialRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ResetServiceSpecificCredentialRequest$ServiceSpecificCredentialId', type: ShapeType::String_, memberName: 'ServiceSpecificCredentialId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ResetServiceSpecificCredentialRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1)
            ],
            targetClass: ResetServiceSpecificCredentialRequest::class
        );
    }

    public static function resetServiceSpecificCredentialResponse(): Schema
    {
        if (isset(self::$ResetServiceSpecificCredentialResponse)) {
            return self::$ResetServiceSpecificCredentialResponse;
        }

        return self::$ResetServiceSpecificCredentialResponse = new Schema(
            id: 'com.amazonaws.iam#ResetServiceSpecificCredentialResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ResetServiceSpecificCredentialResponse$ServiceSpecificCredential', type: ShapeType::Structure, memberName: 'ServiceSpecificCredential', memberIndex: 0, members: self::serviceSpecificCredential()->getMembers(), targetClass: ServiceSpecificCredential::class)
            ],
            targetClass: ResetServiceSpecificCredentialResponse::class
        );
    }

    public static function resourceSpecificResult(): Schema
    {
        if (isset(self::$ResourceSpecificResult)) {
            return self::$ResourceSpecificResult;
        }

        return self::$ResourceSpecificResult = new Schema(
            id: 'com.amazonaws.iam#ResourceSpecificResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ResourceSpecificResult$EvalResourceName', type: ShapeType::String_, memberName: 'EvalResourceName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ResourceSpecificResult$EvalResourceDecision', type: ShapeType::Enum, memberName: 'EvalResourceDecision', memberIndex: 1, traits: [14 => true], targetClass: PolicyEvaluationDecisionType::class),
                new Schema(id: 'com.amazonaws.iam#ResourceSpecificResult$MatchedStatements', type: ShapeType::List_, memberName: 'MatchedStatements', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.iam#StatementListType$member'] ??= new Schema(id: 'com.amazonaws.iam#StatementListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::statement()->getMembers(), targetClass: Statement::class)),
                new Schema(id: 'com.amazonaws.iam#ResourceSpecificResult$MissingContextValues', type: ShapeType::List_, memberName: 'MissingContextValues', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.iam#ContextKeyNamesResultListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ContextKeyNamesResultListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#ResourceSpecificResult$EvalDecisionDetails', type: ShapeType::Map, memberName: 'EvalDecisionDetails', memberIndex: 4, mapKey: SchemasMembers::$shared['com.amazonaws.iam#EvalDecisionDetailsType$key'] ??= new Schema(id: 'com.amazonaws.iam#EvalDecisionDetailsType$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.iam#EvalDecisionDetailsType$value'] ??= new Schema(id: 'com.amazonaws.iam#EvalDecisionDetailsType$value', type: ShapeType::Enum, memberName: 'value', memberIndex: 1, targetClass: PolicyEvaluationDecisionType::class)),
                new Schema(id: 'com.amazonaws.iam#ResourceSpecificResult$PermissionsBoundaryDecisionDetail', type: ShapeType::Structure, memberName: 'PermissionsBoundaryDecisionDetail', memberIndex: 5, members: self::permissionsBoundaryDecisionDetail()->getMembers(), targetClass: PermissionsBoundaryDecisionDetail::class)
            ],
            targetClass: ResourceSpecificResult::class
        );
    }

    public static function resyncMFADeviceRequest(): Schema
    {
        if (isset(self::$ResyncMFADeviceRequest)) {
            return self::$ResyncMFADeviceRequest;
        }

        return self::$ResyncMFADeviceRequest = new Schema(
            id: 'com.amazonaws.iam#ResyncMFADeviceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ResyncMFADeviceRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ResyncMFADeviceRequest$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ResyncMFADeviceRequest$AuthenticationCode1', type: ShapeType::String_, memberName: 'AuthenticationCode1', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ResyncMFADeviceRequest$AuthenticationCode2', type: ShapeType::String_, memberName: 'AuthenticationCode2', memberIndex: 3, traits: [14 => true])
            ],
            targetClass: ResyncMFADeviceRequest::class
        );
    }

    public static function role(): Schema
    {
        if (isset(self::$Role)) {
            return self::$Role;
        }

        return self::$Role = new Schema(
            id: 'com.amazonaws.iam#Role',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#Role$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#Role$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#Role$RoleId', type: ShapeType::String_, memberName: 'RoleId', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#Role$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#Role$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#Role$AssumeRolePolicyDocument', type: ShapeType::String_, memberName: 'AssumeRolePolicyDocument', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#Role$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#Role$MaxSessionDuration', type: ShapeType::Integer, memberName: 'MaxSessionDuration', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#Role$MaxSigninSessionDuration', type: ShapeType::Integer, memberName: 'MaxSigninSessionDuration', memberIndex: 8),
                new Schema(id: 'com.amazonaws.iam#Role$PermissionsBoundary', type: ShapeType::Structure, memberName: 'PermissionsBoundary', memberIndex: 9, members: self::attachedPermissionsBoundary()->getMembers(), targetClass: AttachedPermissionsBoundary::class),
                new Schema(id: 'com.amazonaws.iam#Role$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 10, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.iam#Role$RoleLastUsed', type: ShapeType::Structure, memberName: 'RoleLastUsed', memberIndex: 11, members: self::roleLastUsed()->getMembers(), targetClass: RoleLastUsed::class),
                new Schema(id: 'com.amazonaws.iam#Role$SourceRoleTemplate', type: ShapeType::Structure, memberName: 'SourceRoleTemplate', memberIndex: 12, members: self::sourceRoleTemplate()->getMembers(), targetClass: SourceRoleTemplate::class)
            ],
            targetClass: Role::class
        );
    }

    public static function roleDetail(): Schema
    {
        if (isset(self::$RoleDetail)) {
            return self::$RoleDetail;
        }

        return self::$RoleDetail = new Schema(
            id: 'com.amazonaws.iam#RoleDetail',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#RoleDetail$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#RoleDetail$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#RoleDetail$RoleId', type: ShapeType::String_, memberName: 'RoleId', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#RoleDetail$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#RoleDetail$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#RoleDetail$AssumeRolePolicyDocument', type: ShapeType::String_, memberName: 'AssumeRolePolicyDocument', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#RoleDetail$InstanceProfileList', type: ShapeType::List_, memberName: 'InstanceProfileList', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.iam#instanceProfileListType$member'] ??= new Schema(id: 'com.amazonaws.iam#instanceProfileListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::instanceProfile()->getMembers(), targetClass: InstanceProfile::class)),
                new Schema(id: 'com.amazonaws.iam#RoleDetail$RolePolicyList', type: ShapeType::List_, memberName: 'RolePolicyList', memberIndex: 7, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyDetailListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyDetailListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyDetail()->getMembers(), targetClass: PolicyDetail::class)),
                new Schema(id: 'com.amazonaws.iam#RoleDetail$AttachedManagedPolicies', type: ShapeType::List_, memberName: 'AttachedManagedPolicies', memberIndex: 8, listMember: SchemasMembers::$shared['com.amazonaws.iam#attachedPoliciesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#attachedPoliciesListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::attachedPolicy()->getMembers(), targetClass: AttachedPolicy::class)),
                new Schema(id: 'com.amazonaws.iam#RoleDetail$PermissionsBoundary', type: ShapeType::Structure, memberName: 'PermissionsBoundary', memberIndex: 9, members: self::attachedPermissionsBoundary()->getMembers(), targetClass: AttachedPermissionsBoundary::class),
                new Schema(id: 'com.amazonaws.iam#RoleDetail$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 10, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.iam#RoleDetail$RoleLastUsed', type: ShapeType::Structure, memberName: 'RoleLastUsed', memberIndex: 11, members: self::roleLastUsed()->getMembers(), targetClass: RoleLastUsed::class)
            ],
            targetClass: RoleDetail::class
        );
    }

    public static function roleLastUsed(): Schema
    {
        if (isset(self::$RoleLastUsed)) {
            return self::$RoleLastUsed;
        }

        return self::$RoleLastUsed = new Schema(
            id: 'com.amazonaws.iam#RoleLastUsed',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#RoleLastUsed$LastUsedDate', type: ShapeType::Timestamp, memberName: 'LastUsedDate', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#RoleLastUsed$Region', type: ShapeType::String_, memberName: 'Region', memberIndex: 1)
            ],
            targetClass: RoleLastUsed::class
        );
    }

    public static function roleModifiedException(): Schema
    {
        if (isset(self::$RoleModifiedException)) {
            return self::$RoleModifiedException;
        }

        return self::$RoleModifiedException = new Schema(
            id: 'com.amazonaws.iam#RoleModifiedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#RoleModifiedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: RoleModifiedException::class
        );
    }

    public static function roleTemplateDisabledException(): Schema
    {
        if (isset(self::$RoleTemplateDisabledException)) {
            return self::$RoleTemplateDisabledException;
        }

        return self::$RoleTemplateDisabledException = new Schema(
            id: 'com.amazonaws.iam#RoleTemplateDisabledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#RoleTemplateDisabledException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: RoleTemplateDisabledException::class
        );
    }

    public static function roleTemplateVersion(): Schema
    {
        if (isset(self::$RoleTemplateVersion)) {
            return self::$RoleTemplateVersion;
        }

        return self::$RoleTemplateVersion = new Schema(
            id: 'com.amazonaws.iam#RoleTemplateVersion',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$Enabled', type: ShapeType::Boolean, memberName: 'Enabled', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$VersionEnabled', type: ShapeType::Boolean, memberName: 'VersionEnabled', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$TemplateArn', type: ShapeType::String_, memberName: 'TemplateArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$TemplateVersionId', type: ShapeType::String_, memberName: 'TemplateVersionId', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$MajorVersion', type: ShapeType::Integer, memberName: 'MajorVersion', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$DefaultMinorVersion', type: ShapeType::Integer, memberName: 'DefaultMinorVersion', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$ManagedByType', type: ShapeType::Enum, memberName: 'ManagedByType', memberIndex: 8, targetClass: managedByTypeType::class),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$ManagedByValue', type: ShapeType::String_, memberName: 'ManagedByValue', memberIndex: 9),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$MinorVersion', type: ShapeType::Integer, memberName: 'MinorVersion', memberIndex: 10),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$RoleNamePattern', type: ShapeType::String_, memberName: 'RoleNamePattern', memberIndex: 11),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$RolePathPattern', type: ShapeType::String_, memberName: 'RolePathPattern', memberIndex: 12),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$RoleDescriptionPattern', type: ShapeType::String_, memberName: 'RoleDescriptionPattern', memberIndex: 13),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$AssumeRolePolicyDocumentTemplate', type: ShapeType::String_, memberName: 'AssumeRolePolicyDocumentTemplate', memberIndex: 14),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$InlinePolicyTemplates', type: ShapeType::List_, memberName: 'InlinePolicyTemplates', memberIndex: 15, listMember: SchemasMembers::$shared['com.amazonaws.iam#inlinePolicyTemplateListType$member'] ??= new Schema(id: 'com.amazonaws.iam#inlinePolicyTemplateListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::inlinePolicy()->getMembers(), targetClass: InlinePolicy::class)),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$ManagedPolicyArns', type: ShapeType::List_, memberName: 'ManagedPolicyArns', memberIndex: 16, listMember: SchemasMembers::$shared['com.amazonaws.iam#managedPolicyArnListType$member'] ??= new Schema(id: 'com.amazonaws.iam#managedPolicyArnListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$PermissionBoundaryArn', type: ShapeType::String_, memberName: 'PermissionBoundaryArn', memberIndex: 17),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$ParametersDefinition', type: ShapeType::List_, memberName: 'ParametersDefinition', memberIndex: 18, listMember: SchemasMembers::$shared['com.amazonaws.iam#parametersDefinitionListType$member'] ??= new Schema(id: 'com.amazonaws.iam#parametersDefinitionListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::parameterDefinition()->getMembers(), targetClass: ParameterDefinition::class)),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$RoleTagsTemplate', type: ShapeType::List_, memberName: 'RoleTagsTemplate', memberIndex: 19, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagTemplateListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagTemplateListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tagTemplate()->getMembers(), targetClass: TagTemplate::class)),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$MaxSessionDuration', type: ShapeType::Integer, memberName: 'MaxSessionDuration', memberIndex: 20),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$CreateTimestamp', type: ShapeType::Timestamp, memberName: 'CreateTimestamp', memberIndex: 21),
                new Schema(id: 'com.amazonaws.iam#RoleTemplateVersion$UpdateTimestamp', type: ShapeType::Timestamp, memberName: 'UpdateTimestamp', memberIndex: 22)
            ],
            targetClass: RoleTemplateVersion::class
        );
    }

    public static function roleUsageType(): Schema
    {
        if (isset(self::$RoleUsageType)) {
            return self::$RoleUsageType;
        }

        return self::$RoleUsageType = new Schema(
            id: 'com.amazonaws.iam#RoleUsageType',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#RoleUsageType$Region', type: ShapeType::String_, memberName: 'Region', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#RoleUsageType$Resources', type: ShapeType::List_, memberName: 'Resources', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#ArnListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ArnListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0))
            ],
            targetClass: RoleUsageType::class
        );
    }

    public static function sAMLKeyHashEntry(): Schema
    {
        if (isset(self::$SAMLKeyHashEntry)) {
            return self::$SAMLKeyHashEntry;
        }

        return self::$SAMLKeyHashEntry = new Schema(
            id: 'com.amazonaws.iam#SAMLKeyHashEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SAMLKeyHashEntry$IssuerURL', type: ShapeType::String_, memberName: 'IssuerURL', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#SAMLKeyHashEntry$KeyHashes', type: ShapeType::List_, memberName: 'KeyHashes', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#KeyHashListType$member'] ??= new Schema(id: 'com.amazonaws.iam#KeyHashListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0))
            ],
            targetClass: SAMLKeyHashEntry::class
        );
    }

    public static function sAMLPrivateKey(): Schema
    {
        if (isset(self::$SAMLPrivateKey)) {
            return self::$SAMLPrivateKey;
        }

        return self::$SAMLPrivateKey = new Schema(
            id: 'com.amazonaws.iam#SAMLPrivateKey',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SAMLPrivateKey$KeyId', type: ShapeType::String_, memberName: 'KeyId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#SAMLPrivateKey$Timestamp', type: ShapeType::Timestamp, memberName: 'Timestamp', memberIndex: 1)
            ],
            targetClass: SAMLPrivateKey::class
        );
    }

    public static function sAMLProviderListEntry(): Schema
    {
        if (isset(self::$SAMLProviderListEntry)) {
            return self::$SAMLProviderListEntry;
        }

        return self::$SAMLProviderListEntry = new Schema(
            id: 'com.amazonaws.iam#SAMLProviderListEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SAMLProviderListEntry$IsTrustedIdentityPropagationEnabled', type: ShapeType::Boolean, memberName: 'IsTrustedIdentityPropagationEnabled', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#SAMLProviderListEntry$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#SAMLProviderListEntry$ValidUntil', type: ShapeType::Timestamp, memberName: 'ValidUntil', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#SAMLProviderListEntry$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 3)
            ],
            targetClass: SAMLProviderListEntry::class
        );
    }

    public static function sSHPublicKey(): Schema
    {
        if (isset(self::$SSHPublicKey)) {
            return self::$SSHPublicKey;
        }

        return self::$SSHPublicKey = new Schema(
            id: 'com.amazonaws.iam#SSHPublicKey',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SSHPublicKey$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SSHPublicKey$SSHPublicKeyId', type: ShapeType::String_, memberName: 'SSHPublicKeyId', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SSHPublicKey$Fingerprint', type: ShapeType::String_, memberName: 'Fingerprint', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SSHPublicKey$SSHPublicKeyBody', type: ShapeType::String_, memberName: 'SSHPublicKeyBody', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SSHPublicKey$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 4, traits: [14 => true], targetClass: statusType::class),
                new Schema(id: 'com.amazonaws.iam#SSHPublicKey$UploadDate', type: ShapeType::Timestamp, memberName: 'UploadDate', memberIndex: 5)
            ],
            targetClass: SSHPublicKey::class
        );
    }

    public static function sSHPublicKeyMetadata(): Schema
    {
        if (isset(self::$SSHPublicKeyMetadata)) {
            return self::$SSHPublicKeyMetadata;
        }

        return self::$SSHPublicKeyMetadata = new Schema(
            id: 'com.amazonaws.iam#SSHPublicKeyMetadata',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SSHPublicKeyMetadata$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SSHPublicKeyMetadata$SSHPublicKeyId', type: ShapeType::String_, memberName: 'SSHPublicKeyId', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SSHPublicKeyMetadata$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 2, traits: [14 => true], targetClass: statusType::class),
                new Schema(id: 'com.amazonaws.iam#SSHPublicKeyMetadata$UploadDate', type: ShapeType::Timestamp, memberName: 'UploadDate', memberIndex: 3, traits: [14 => true])
            ],
            targetClass: SSHPublicKeyMetadata::class
        );
    }

    public static function sendDelegationTokenRequest(): Schema
    {
        if (isset(self::$SendDelegationTokenRequest)) {
            return self::$SendDelegationTokenRequest;
        }

        return self::$SendDelegationTokenRequest = new Schema(
            id: 'com.amazonaws.iam#SendDelegationTokenRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SendDelegationTokenRequest$DelegationRequestId', type: ShapeType::String_, memberName: 'DelegationRequestId', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: SendDelegationTokenRequest::class
        );
    }

    public static function serverCertificate(): Schema
    {
        if (isset(self::$ServerCertificate)) {
            return self::$ServerCertificate;
        }

        return self::$ServerCertificate = new Schema(
            id: 'com.amazonaws.iam#ServerCertificate',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ServerCertificate$ServerCertificateMetadata', type: ShapeType::Structure, memberName: 'ServerCertificateMetadata', memberIndex: 0, members: self::serverCertificateMetadata()->getMembers(), traits: [14 => true], targetClass: ServerCertificateMetadata::class),
                new Schema(id: 'com.amazonaws.iam#ServerCertificate$CertificateBody', type: ShapeType::String_, memberName: 'CertificateBody', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServerCertificate$CertificateChain', type: ShapeType::String_, memberName: 'CertificateChain', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ServerCertificate$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: ServerCertificate::class
        );
    }

    public static function serverCertificateMetadata(): Schema
    {
        if (isset(self::$ServerCertificateMetadata)) {
            return self::$ServerCertificateMetadata;
        }

        return self::$ServerCertificateMetadata = new Schema(
            id: 'com.amazonaws.iam#ServerCertificateMetadata',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ServerCertificateMetadata$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServerCertificateMetadata$ServerCertificateName', type: ShapeType::String_, memberName: 'ServerCertificateName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServerCertificateMetadata$ServerCertificateId', type: ShapeType::String_, memberName: 'ServerCertificateId', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServerCertificateMetadata$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServerCertificateMetadata$UploadDate', type: ShapeType::Timestamp, memberName: 'UploadDate', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#ServerCertificateMetadata$Expiration', type: ShapeType::Timestamp, memberName: 'Expiration', memberIndex: 5)
            ],
            targetClass: ServerCertificateMetadata::class
        );
    }

    public static function serviceAccessNotEnabledException(): Schema
    {
        if (isset(self::$ServiceAccessNotEnabledException)) {
            return self::$ServiceAccessNotEnabledException;
        }

        return self::$ServiceAccessNotEnabledException = new Schema(
            id: 'com.amazonaws.iam#ServiceAccessNotEnabledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ServiceAccessNotEnabledException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ServiceAccessNotEnabledException::class
        );
    }

    public static function serviceFailureException(): Schema
    {
        if (isset(self::$ServiceFailureException)) {
            return self::$ServiceFailureException;
        }

        return self::$ServiceFailureException = new Schema(
            id: 'com.amazonaws.iam#ServiceFailureException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ServiceFailureException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'server'],
            targetClass: ServiceFailureException::class
        );
    }

    public static function serviceLastAccessed(): Schema
    {
        if (isset(self::$ServiceLastAccessed)) {
            return self::$ServiceLastAccessed;
        }

        return self::$ServiceLastAccessed = new Schema(
            id: 'com.amazonaws.iam#ServiceLastAccessed',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ServiceLastAccessed$ServiceName', type: ShapeType::String_, memberName: 'ServiceName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServiceLastAccessed$ServiceNamespace', type: ShapeType::String_, memberName: 'ServiceNamespace', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServiceLastAccessed$LastAuthenticated', type: ShapeType::Timestamp, memberName: 'LastAuthenticated', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#ServiceLastAccessed$LastAuthenticatedEntity', type: ShapeType::String_, memberName: 'LastAuthenticatedEntity', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#ServiceLastAccessed$LastAuthenticatedRegion', type: ShapeType::String_, memberName: 'LastAuthenticatedRegion', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#ServiceLastAccessed$TotalAuthenticatedEntities', type: ShapeType::Integer, memberName: 'TotalAuthenticatedEntities', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#ServiceLastAccessed$TrackedActionsLastAccessed', type: ShapeType::List_, memberName: 'TrackedActionsLastAccessed', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.iam#TrackedActionsLastAccessed$member'] ??= new Schema(id: 'com.amazonaws.iam#TrackedActionsLastAccessed$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::trackedActionLastAccessed()->getMembers(), targetClass: TrackedActionLastAccessed::class))
            ],
            targetClass: ServiceLastAccessed::class
        );
    }

    public static function serviceNotSupportedException(): Schema
    {
        if (isset(self::$ServiceNotSupportedException)) {
            return self::$ServiceNotSupportedException;
        }

        return self::$ServiceNotSupportedException = new Schema(
            id: 'com.amazonaws.iam#ServiceNotSupportedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ServiceNotSupportedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ServiceNotSupportedException::class
        );
    }

    public static function serviceSpecificCredential(): Schema
    {
        if (isset(self::$ServiceSpecificCredential)) {
            return self::$ServiceSpecificCredential;
        }

        return self::$ServiceSpecificCredential = new Schema(
            id: 'com.amazonaws.iam#ServiceSpecificCredential',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredential$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredential$ServiceName', type: ShapeType::String_, memberName: 'ServiceName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredential$ServiceSpecificCredentialId', type: ShapeType::String_, memberName: 'ServiceSpecificCredentialId', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredential$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredential$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 4, traits: [14 => true], targetClass: statusType::class),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredential$ServiceUserName', type: ShapeType::String_, memberName: 'ServiceUserName', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredential$ServicePassword', type: ShapeType::String_, memberName: 'ServicePassword', memberIndex: 6, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredential$ExpirationDate', type: ShapeType::Timestamp, memberName: 'ExpirationDate', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredential$ServiceCredentialAlias', type: ShapeType::String_, memberName: 'ServiceCredentialAlias', memberIndex: 8),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredential$ServiceCredentialSecret', type: ShapeType::String_, memberName: 'ServiceCredentialSecret', memberIndex: 9, traits: [20 => true])
            ],
            targetClass: ServiceSpecificCredential::class
        );
    }

    public static function serviceSpecificCredentialMetadata(): Schema
    {
        if (isset(self::$ServiceSpecificCredentialMetadata)) {
            return self::$ServiceSpecificCredentialMetadata;
        }

        return self::$ServiceSpecificCredentialMetadata = new Schema(
            id: 'com.amazonaws.iam#ServiceSpecificCredentialMetadata',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredentialMetadata$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredentialMetadata$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, traits: [14 => true], targetClass: statusType::class),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredentialMetadata$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredentialMetadata$ServiceSpecificCredentialId', type: ShapeType::String_, memberName: 'ServiceSpecificCredentialId', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredentialMetadata$ServiceName', type: ShapeType::String_, memberName: 'ServiceName', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredentialMetadata$ServiceUserName', type: ShapeType::String_, memberName: 'ServiceUserName', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredentialMetadata$ServiceCredentialAlias', type: ShapeType::String_, memberName: 'ServiceCredentialAlias', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#ServiceSpecificCredentialMetadata$ExpirationDate', type: ShapeType::Timestamp, memberName: 'ExpirationDate', memberIndex: 7)
            ],
            targetClass: ServiceSpecificCredentialMetadata::class
        );
    }

    public static function setDefaultPolicyVersionRequest(): Schema
    {
        if (isset(self::$SetDefaultPolicyVersionRequest)) {
            return self::$SetDefaultPolicyVersionRequest;
        }

        return self::$SetDefaultPolicyVersionRequest = new Schema(
            id: 'com.amazonaws.iam#SetDefaultPolicyVersionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SetDefaultPolicyVersionRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SetDefaultPolicyVersionRequest$VersionId', type: ShapeType::String_, memberName: 'VersionId', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: SetDefaultPolicyVersionRequest::class
        );
    }

    public static function setSecurityTokenServicePreferencesRequest(): Schema
    {
        if (isset(self::$SetSecurityTokenServicePreferencesRequest)) {
            return self::$SetSecurityTokenServicePreferencesRequest;
        }

        return self::$SetSecurityTokenServicePreferencesRequest = new Schema(
            id: 'com.amazonaws.iam#SetSecurityTokenServicePreferencesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SetSecurityTokenServicePreferencesRequest$GlobalEndpointTokenVersion', type: ShapeType::Enum, memberName: 'GlobalEndpointTokenVersion', memberIndex: 0, traits: [14 => true], targetClass: globalEndpointTokenVersion::class)
            ],
            targetClass: SetSecurityTokenServicePreferencesRequest::class
        );
    }

    public static function signingCertificate(): Schema
    {
        if (isset(self::$SigningCertificate)) {
            return self::$SigningCertificate;
        }

        return self::$SigningCertificate = new Schema(
            id: 'com.amazonaws.iam#SigningCertificate',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SigningCertificate$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SigningCertificate$CertificateId', type: ShapeType::String_, memberName: 'CertificateId', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SigningCertificate$CertificateBody', type: ShapeType::String_, memberName: 'CertificateBody', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SigningCertificate$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 3, traits: [14 => true], targetClass: statusType::class),
                new Schema(id: 'com.amazonaws.iam#SigningCertificate$UploadDate', type: ShapeType::Timestamp, memberName: 'UploadDate', memberIndex: 4)
            ],
            targetClass: SigningCertificate::class
        );
    }

    public static function simulateCustomPolicyRequest(): Schema
    {
        if (isset(self::$SimulateCustomPolicyRequest)) {
            return self::$SimulateCustomPolicyRequest;
        }

        return self::$SimulateCustomPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#SimulateCustomPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$PolicyInputList', type: ShapeType::List_, memberName: 'PolicyInputList', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#SimulationPolicyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#SimulationPolicyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$ActionNames', type: ShapeType::List_, memberName: 'ActionNames', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#ActionNameListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ActionNameListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$PermissionsBoundaryPolicyInputList', type: ShapeType::List_, memberName: 'PermissionsBoundaryPolicyInputList', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.iam#SimulationPolicyListType$member']),
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$OrderedOrganizationPolicyInputList', type: ShapeType::List_, memberName: 'OrderedOrganizationPolicyInputList', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.iam#OrganizationPolicyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#OrganizationPolicyListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::orderedOrganizationPolicyType()->getMembers(), targetClass: OrderedOrganizationPolicyType::class)),
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$ResourceArns', type: ShapeType::List_, memberName: 'ResourceArns', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.iam#ResourceNameListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ResourceNameListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$ResourcePolicy', type: ShapeType::String_, memberName: 'ResourcePolicy', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$ResourceOwner', type: ShapeType::String_, memberName: 'ResourceOwner', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$CallerArn', type: ShapeType::String_, memberName: 'CallerArn', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$ContextEntries', type: ShapeType::List_, memberName: 'ContextEntries', memberIndex: 8, listMember: SchemasMembers::$shared['com.amazonaws.iam#ContextEntryListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ContextEntryListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::contextEntry()->getMembers(), targetClass: ContextEntry::class)),
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$ResourceHandlingOption', type: ShapeType::String_, memberName: 'ResourceHandlingOption', memberIndex: 9),
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 10),
                new Schema(id: 'com.amazonaws.iam#SimulateCustomPolicyRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 11)
            ],
            targetClass: SimulateCustomPolicyRequest::class
        );
    }

    public static function simulatePolicyResponse(): Schema
    {
        if (isset(self::$SimulatePolicyResponse)) {
            return self::$SimulatePolicyResponse;
        }

        return self::$SimulatePolicyResponse = new Schema(
            id: 'com.amazonaws.iam#SimulatePolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SimulatePolicyResponse$IsTruncated', type: ShapeType::Boolean, memberName: 'IsTruncated', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#SimulatePolicyResponse$EvaluationResults', type: ShapeType::List_, memberName: 'EvaluationResults', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#EvaluationResultsListType$member'] ??= new Schema(id: 'com.amazonaws.iam#EvaluationResultsListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::evaluationResult()->getMembers(), targetClass: EvaluationResult::class)),
                new Schema(id: 'com.amazonaws.iam#SimulatePolicyResponse$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2)
            ],
            targetClass: SimulatePolicyResponse::class
        );
    }

    public static function simulatePrincipalPolicyRequest(): Schema
    {
        if (isset(self::$SimulatePrincipalPolicyRequest)) {
            return self::$SimulatePrincipalPolicyRequest;
        }

        return self::$SimulatePrincipalPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$PolicySourceArn', type: ShapeType::String_, memberName: 'PolicySourceArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$ActionNames', type: ShapeType::List_, memberName: 'ActionNames', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#ActionNameListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ActionNameListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$PolicyInputList', type: ShapeType::List_, memberName: 'PolicyInputList', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.iam#SimulationPolicyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#SimulationPolicyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$PermissionsBoundaryPolicyInputList', type: ShapeType::List_, memberName: 'PermissionsBoundaryPolicyInputList', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.iam#SimulationPolicyListType$member']),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$PolicyExclusionList', type: ShapeType::List_, memberName: 'PolicyExclusionList', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.iam#PolicyExclusionsListType$member'] ??= new Schema(id: 'com.amazonaws.iam#PolicyExclusionsListType$member', type: ShapeType::Union, memberName: 'member', memberIndex: 0, members: self::policyIdentifier()->getMembers(), targetClass: PolicyIdentifier::class)),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$ResourceArns', type: ShapeType::List_, memberName: 'ResourceArns', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.iam#ResourceNameListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ResourceNameListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$ResourcePolicy', type: ShapeType::String_, memberName: 'ResourcePolicy', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$ResourceOwner', type: ShapeType::String_, memberName: 'ResourceOwner', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$CallerArn', type: ShapeType::String_, memberName: 'CallerArn', memberIndex: 8),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$ContextEntries', type: ShapeType::List_, memberName: 'ContextEntries', memberIndex: 9, listMember: SchemasMembers::$shared['com.amazonaws.iam#ContextEntryListType$member'] ??= new Schema(id: 'com.amazonaws.iam#ContextEntryListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::contextEntry()->getMembers(), targetClass: ContextEntry::class)),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$ResourceHandlingOption', type: ShapeType::String_, memberName: 'ResourceHandlingOption', memberIndex: 10),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 11),
                new Schema(id: 'com.amazonaws.iam#SimulatePrincipalPolicyRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 12)
            ],
            targetClass: SimulatePrincipalPolicyRequest::class
        );
    }

    public static function sourceRoleTemplate(): Schema
    {
        if (isset(self::$SourceRoleTemplate)) {
            return self::$SourceRoleTemplate;
        }

        return self::$SourceRoleTemplate = new Schema(
            id: 'com.amazonaws.iam#SourceRoleTemplate',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#SourceRoleTemplate$TemplateArn', type: ShapeType::String_, memberName: 'TemplateArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#SourceRoleTemplate$TemplateMinorVersion', type: ShapeType::Integer, memberName: 'TemplateMinorVersion', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: SourceRoleTemplate::class
        );
    }

    public static function statement(): Schema
    {
        if (isset(self::$Statement)) {
            return self::$Statement;
        }

        return self::$Statement = new Schema(
            id: 'com.amazonaws.iam#Statement',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#Statement$SourcePolicyId', type: ShapeType::String_, memberName: 'SourcePolicyId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#Statement$SourcePolicyType', type: ShapeType::Enum, memberName: 'SourcePolicyType', memberIndex: 1, targetClass: PolicySourceType::class),
                new Schema(id: 'com.amazonaws.iam#Statement$StartPosition', type: ShapeType::Structure, memberName: 'StartPosition', memberIndex: 2, members: self::position()->getMembers(), targetClass: Position::class),
                new Schema(id: 'com.amazonaws.iam#Statement$EndPosition', type: ShapeType::Structure, memberName: 'EndPosition', memberIndex: 3, members: self::position()->getMembers(), targetClass: Position::class)
            ],
            targetClass: Statement::class
        );
    }

    public static function tag(): Schema
    {
        if (isset(self::$Tag)) {
            return self::$Tag;
        }

        return self::$Tag = new Schema(
            id: 'com.amazonaws.iam#Tag',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#Tag$Key', type: ShapeType::String_, memberName: 'Key', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#Tag$Value', type: ShapeType::String_, memberName: 'Value', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: Tag::class
        );
    }

    public static function tagInstanceProfileRequest(): Schema
    {
        if (isset(self::$TagInstanceProfileRequest)) {
            return self::$TagInstanceProfileRequest;
        }

        return self::$TagInstanceProfileRequest = new Schema(
            id: 'com.amazonaws.iam#TagInstanceProfileRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TagInstanceProfileRequest$InstanceProfileName', type: ShapeType::String_, memberName: 'InstanceProfileName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#TagInstanceProfileRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: TagInstanceProfileRequest::class
        );
    }

    public static function tagMFADeviceRequest(): Schema
    {
        if (isset(self::$TagMFADeviceRequest)) {
            return self::$TagMFADeviceRequest;
        }

        return self::$TagMFADeviceRequest = new Schema(
            id: 'com.amazonaws.iam#TagMFADeviceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TagMFADeviceRequest$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#TagMFADeviceRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: TagMFADeviceRequest::class
        );
    }

    public static function tagOpenIDConnectProviderRequest(): Schema
    {
        if (isset(self::$TagOpenIDConnectProviderRequest)) {
            return self::$TagOpenIDConnectProviderRequest;
        }

        return self::$TagOpenIDConnectProviderRequest = new Schema(
            id: 'com.amazonaws.iam#TagOpenIDConnectProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TagOpenIDConnectProviderRequest$OpenIDConnectProviderArn', type: ShapeType::String_, memberName: 'OpenIDConnectProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#TagOpenIDConnectProviderRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: TagOpenIDConnectProviderRequest::class
        );
    }

    public static function tagPolicyRequest(): Schema
    {
        if (isset(self::$TagPolicyRequest)) {
            return self::$TagPolicyRequest;
        }

        return self::$TagPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#TagPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TagPolicyRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#TagPolicyRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: TagPolicyRequest::class
        );
    }

    public static function tagRoleRequest(): Schema
    {
        if (isset(self::$TagRoleRequest)) {
            return self::$TagRoleRequest;
        }

        return self::$TagRoleRequest = new Schema(
            id: 'com.amazonaws.iam#TagRoleRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TagRoleRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#TagRoleRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: TagRoleRequest::class
        );
    }

    public static function tagSAMLProviderRequest(): Schema
    {
        if (isset(self::$TagSAMLProviderRequest)) {
            return self::$TagSAMLProviderRequest;
        }

        return self::$TagSAMLProviderRequest = new Schema(
            id: 'com.amazonaws.iam#TagSAMLProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TagSAMLProviderRequest$SAMLProviderArn', type: ShapeType::String_, memberName: 'SAMLProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#TagSAMLProviderRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: TagSAMLProviderRequest::class
        );
    }

    public static function tagServerCertificateRequest(): Schema
    {
        if (isset(self::$TagServerCertificateRequest)) {
            return self::$TagServerCertificateRequest;
        }

        return self::$TagServerCertificateRequest = new Schema(
            id: 'com.amazonaws.iam#TagServerCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TagServerCertificateRequest$ServerCertificateName', type: ShapeType::String_, memberName: 'ServerCertificateName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#TagServerCertificateRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: TagServerCertificateRequest::class
        );
    }

    public static function tagTemplate(): Schema
    {
        if (isset(self::$TagTemplate)) {
            return self::$TagTemplate;
        }

        return self::$TagTemplate = new Schema(
            id: 'com.amazonaws.iam#TagTemplate',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TagTemplate$Key', type: ShapeType::String_, memberName: 'Key', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#TagTemplate$Value', type: ShapeType::String_, memberName: 'Value', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: TagTemplate::class
        );
    }

    public static function tagUserRequest(): Schema
    {
        if (isset(self::$TagUserRequest)) {
            return self::$TagUserRequest;
        }

        return self::$TagUserRequest = new Schema(
            id: 'com.amazonaws.iam#TagUserRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TagUserRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#TagUserRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: TagUserRequest::class
        );
    }

    public static function tagWorkloadIdentityProviderRequest(): Schema
    {
        if (isset(self::$TagWorkloadIdentityProviderRequest)) {
            return self::$TagWorkloadIdentityProviderRequest;
        }

        return self::$TagWorkloadIdentityProviderRequest = new Schema(
            id: 'com.amazonaws.iam#TagWorkloadIdentityProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TagWorkloadIdentityProviderRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#TagWorkloadIdentityProviderRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: TagWorkloadIdentityProviderRequest::class
        );
    }

    public static function tagWorkloadIdentityTemplateRequest(): Schema
    {
        if (isset(self::$TagWorkloadIdentityTemplateRequest)) {
            return self::$TagWorkloadIdentityTemplateRequest;
        }

        return self::$TagWorkloadIdentityTemplateRequest = new Schema(
            id: 'com.amazonaws.iam#TagWorkloadIdentityTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TagWorkloadIdentityTemplateRequest$WorkloadIdentityTemplateArn', type: ShapeType::String_, memberName: 'WorkloadIdentityTemplateArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#TagWorkloadIdentityTemplateRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: TagWorkloadIdentityTemplateRequest::class
        );
    }

    public static function trackedActionLastAccessed(): Schema
    {
        if (isset(self::$TrackedActionLastAccessed)) {
            return self::$TrackedActionLastAccessed;
        }

        return self::$TrackedActionLastAccessed = new Schema(
            id: 'com.amazonaws.iam#TrackedActionLastAccessed',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#TrackedActionLastAccessed$ActionName', type: ShapeType::String_, memberName: 'ActionName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#TrackedActionLastAccessed$LastAccessedEntity', type: ShapeType::String_, memberName: 'LastAccessedEntity', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#TrackedActionLastAccessed$LastAccessedTime', type: ShapeType::Timestamp, memberName: 'LastAccessedTime', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#TrackedActionLastAccessed$LastAccessedRegion', type: ShapeType::String_, memberName: 'LastAccessedRegion', memberIndex: 3)
            ],
            targetClass: TrackedActionLastAccessed::class
        );
    }

    public static function unmodifiableEntityException(): Schema
    {
        if (isset(self::$UnmodifiableEntityException)) {
            return self::$UnmodifiableEntityException;
        }

        return self::$UnmodifiableEntityException = new Schema(
            id: 'com.amazonaws.iam#UnmodifiableEntityException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UnmodifiableEntityException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: UnmodifiableEntityException::class
        );
    }

    public static function unrecognizedPublicKeyEncodingException(): Schema
    {
        if (isset(self::$UnrecognizedPublicKeyEncodingException)) {
            return self::$UnrecognizedPublicKeyEncodingException;
        }

        return self::$UnrecognizedPublicKeyEncodingException = new Schema(
            id: 'com.amazonaws.iam#UnrecognizedPublicKeyEncodingException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UnrecognizedPublicKeyEncodingException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: UnrecognizedPublicKeyEncodingException::class
        );
    }

    public static function untagInstanceProfileRequest(): Schema
    {
        if (isset(self::$UntagInstanceProfileRequest)) {
            return self::$UntagInstanceProfileRequest;
        }

        return self::$UntagInstanceProfileRequest = new Schema(
            id: 'com.amazonaws.iam#UntagInstanceProfileRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UntagInstanceProfileRequest$InstanceProfileName', type: ShapeType::String_, memberName: 'InstanceProfileName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UntagInstanceProfileRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagKeyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagKeyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: UntagInstanceProfileRequest::class
        );
    }

    public static function untagMFADeviceRequest(): Schema
    {
        if (isset(self::$UntagMFADeviceRequest)) {
            return self::$UntagMFADeviceRequest;
        }

        return self::$UntagMFADeviceRequest = new Schema(
            id: 'com.amazonaws.iam#UntagMFADeviceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UntagMFADeviceRequest$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UntagMFADeviceRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagKeyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagKeyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: UntagMFADeviceRequest::class
        );
    }

    public static function untagOpenIDConnectProviderRequest(): Schema
    {
        if (isset(self::$UntagOpenIDConnectProviderRequest)) {
            return self::$UntagOpenIDConnectProviderRequest;
        }

        return self::$UntagOpenIDConnectProviderRequest = new Schema(
            id: 'com.amazonaws.iam#UntagOpenIDConnectProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UntagOpenIDConnectProviderRequest$OpenIDConnectProviderArn', type: ShapeType::String_, memberName: 'OpenIDConnectProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UntagOpenIDConnectProviderRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagKeyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagKeyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: UntagOpenIDConnectProviderRequest::class
        );
    }

    public static function untagPolicyRequest(): Schema
    {
        if (isset(self::$UntagPolicyRequest)) {
            return self::$UntagPolicyRequest;
        }

        return self::$UntagPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#UntagPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UntagPolicyRequest$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UntagPolicyRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagKeyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagKeyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: UntagPolicyRequest::class
        );
    }

    public static function untagRoleRequest(): Schema
    {
        if (isset(self::$UntagRoleRequest)) {
            return self::$UntagRoleRequest;
        }

        return self::$UntagRoleRequest = new Schema(
            id: 'com.amazonaws.iam#UntagRoleRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UntagRoleRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UntagRoleRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagKeyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagKeyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: UntagRoleRequest::class
        );
    }

    public static function untagSAMLProviderRequest(): Schema
    {
        if (isset(self::$UntagSAMLProviderRequest)) {
            return self::$UntagSAMLProviderRequest;
        }

        return self::$UntagSAMLProviderRequest = new Schema(
            id: 'com.amazonaws.iam#UntagSAMLProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UntagSAMLProviderRequest$SAMLProviderArn', type: ShapeType::String_, memberName: 'SAMLProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UntagSAMLProviderRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagKeyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagKeyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: UntagSAMLProviderRequest::class
        );
    }

    public static function untagServerCertificateRequest(): Schema
    {
        if (isset(self::$UntagServerCertificateRequest)) {
            return self::$UntagServerCertificateRequest;
        }

        return self::$UntagServerCertificateRequest = new Schema(
            id: 'com.amazonaws.iam#UntagServerCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UntagServerCertificateRequest$ServerCertificateName', type: ShapeType::String_, memberName: 'ServerCertificateName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UntagServerCertificateRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagKeyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagKeyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: UntagServerCertificateRequest::class
        );
    }

    public static function untagUserRequest(): Schema
    {
        if (isset(self::$UntagUserRequest)) {
            return self::$UntagUserRequest;
        }

        return self::$UntagUserRequest = new Schema(
            id: 'com.amazonaws.iam#UntagUserRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UntagUserRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UntagUserRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagKeyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagKeyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: UntagUserRequest::class
        );
    }

    public static function untagWorkloadIdentityProviderRequest(): Schema
    {
        if (isset(self::$UntagWorkloadIdentityProviderRequest)) {
            return self::$UntagWorkloadIdentityProviderRequest;
        }

        return self::$UntagWorkloadIdentityProviderRequest = new Schema(
            id: 'com.amazonaws.iam#UntagWorkloadIdentityProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UntagWorkloadIdentityProviderRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UntagWorkloadIdentityProviderRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagKeyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagKeyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: UntagWorkloadIdentityProviderRequest::class
        );
    }

    public static function untagWorkloadIdentityTemplateRequest(): Schema
    {
        if (isset(self::$UntagWorkloadIdentityTemplateRequest)) {
            return self::$UntagWorkloadIdentityTemplateRequest;
        }

        return self::$UntagWorkloadIdentityTemplateRequest = new Schema(
            id: 'com.amazonaws.iam#UntagWorkloadIdentityTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UntagWorkloadIdentityTemplateRequest$WorkloadIdentityTemplateArn', type: ShapeType::String_, memberName: 'WorkloadIdentityTemplateArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UntagWorkloadIdentityTemplateRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagKeyListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagKeyListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: UntagWorkloadIdentityTemplateRequest::class
        );
    }

    public static function updateAccessKeyRequest(): Schema
    {
        if (isset(self::$UpdateAccessKeyRequest)) {
            return self::$UpdateAccessKeyRequest;
        }

        return self::$UpdateAccessKeyRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateAccessKeyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateAccessKeyRequest$AccessKeyId', type: ShapeType::String_, memberName: 'AccessKeyId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateAccessKeyRequest$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, traits: [14 => true], targetClass: statusType::class),
                new Schema(id: 'com.amazonaws.iam#UpdateAccessKeyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 2)
            ],
            targetClass: UpdateAccessKeyRequest::class
        );
    }

    public static function updateAccountPasswordPolicyRequest(): Schema
    {
        if (isset(self::$UpdateAccountPasswordPolicyRequest)) {
            return self::$UpdateAccountPasswordPolicyRequest;
        }

        return self::$UpdateAccountPasswordPolicyRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateAccountPasswordPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateAccountPasswordPolicyRequest$MinimumPasswordLength', type: ShapeType::Integer, memberName: 'MinimumPasswordLength', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#UpdateAccountPasswordPolicyRequest$RequireSymbols', type: ShapeType::Boolean, memberName: 'RequireSymbols', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#UpdateAccountPasswordPolicyRequest$RequireNumbers', type: ShapeType::Boolean, memberName: 'RequireNumbers', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#UpdateAccountPasswordPolicyRequest$RequireUppercaseCharacters', type: ShapeType::Boolean, memberName: 'RequireUppercaseCharacters', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#UpdateAccountPasswordPolicyRequest$RequireLowercaseCharacters', type: ShapeType::Boolean, memberName: 'RequireLowercaseCharacters', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#UpdateAccountPasswordPolicyRequest$AllowUsersToChangePassword', type: ShapeType::Boolean, memberName: 'AllowUsersToChangePassword', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#UpdateAccountPasswordPolicyRequest$MaxPasswordAge', type: ShapeType::Integer, memberName: 'MaxPasswordAge', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#UpdateAccountPasswordPolicyRequest$PasswordReusePrevention', type: ShapeType::Integer, memberName: 'PasswordReusePrevention', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#UpdateAccountPasswordPolicyRequest$HardExpiry', type: ShapeType::Boolean, memberName: 'HardExpiry', memberIndex: 8)
            ],
            targetClass: UpdateAccountPasswordPolicyRequest::class
        );
    }

    public static function updateAssumeRolePolicyRequest(): Schema
    {
        if (isset(self::$UpdateAssumeRolePolicyRequest)) {
            return self::$UpdateAssumeRolePolicyRequest;
        }

        return self::$UpdateAssumeRolePolicyRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateAssumeRolePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateAssumeRolePolicyRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateAssumeRolePolicyRequest$PolicyDocument', type: ShapeType::String_, memberName: 'PolicyDocument', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: UpdateAssumeRolePolicyRequest::class
        );
    }

    public static function updateDelegationRequestRequest(): Schema
    {
        if (isset(self::$UpdateDelegationRequestRequest)) {
            return self::$UpdateDelegationRequestRequest;
        }

        return self::$UpdateDelegationRequestRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateDelegationRequestRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateDelegationRequestRequest$DelegationRequestId', type: ShapeType::String_, memberName: 'DelegationRequestId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateDelegationRequestRequest$Notes', type: ShapeType::String_, memberName: 'Notes', memberIndex: 1)
            ],
            targetClass: UpdateDelegationRequestRequest::class
        );
    }

    public static function updateGroupRequest(): Schema
    {
        if (isset(self::$UpdateGroupRequest)) {
            return self::$UpdateGroupRequest;
        }

        return self::$UpdateGroupRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateGroupRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateGroupRequest$GroupName', type: ShapeType::String_, memberName: 'GroupName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateGroupRequest$NewPath', type: ShapeType::String_, memberName: 'NewPath', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#UpdateGroupRequest$NewGroupName', type: ShapeType::String_, memberName: 'NewGroupName', memberIndex: 2)
            ],
            targetClass: UpdateGroupRequest::class
        );
    }

    public static function updateLoginProfileRequest(): Schema
    {
        if (isset(self::$UpdateLoginProfileRequest)) {
            return self::$UpdateLoginProfileRequest;
        }

        return self::$UpdateLoginProfileRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateLoginProfileRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateLoginProfileRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateLoginProfileRequest$Password', type: ShapeType::String_, memberName: 'Password', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateLoginProfileRequest$PasswordResetRequired', type: ShapeType::Boolean, memberName: 'PasswordResetRequired', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#UpdateLoginProfileRequest$MaxSigninSessionDuration', type: ShapeType::Integer, memberName: 'MaxSigninSessionDuration', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#UpdateLoginProfileRequest$ResetMaxSigninSessionDuration', type: ShapeType::Boolean, memberName: 'ResetMaxSigninSessionDuration', memberIndex: 4)
            ],
            targetClass: UpdateLoginProfileRequest::class
        );
    }

    public static function updateOpenIDConnectProviderRequest(): Schema
    {
        if (isset(self::$UpdateOpenIDConnectProviderRequest)) {
            return self::$UpdateOpenIDConnectProviderRequest;
        }

        return self::$UpdateOpenIDConnectProviderRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateOpenIDConnectProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateOpenIDConnectProviderRequest$OpenIDConnectProviderArn', type: ShapeType::String_, memberName: 'OpenIDConnectProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateOpenIDConnectProviderRequest$ContextProvider', type: ShapeType::Structure, memberName: 'ContextProvider', memberIndex: 1, members: self::contextProvider()->getMembers(), targetClass: ContextProvider::class),
                new Schema(id: 'com.amazonaws.iam#UpdateOpenIDConnectProviderRequest$IdentityCenterInstanceArn', type: ShapeType::String_, memberName: 'IdentityCenterInstanceArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#UpdateOpenIDConnectProviderRequest$RemoveContextProvider', type: ShapeType::Boolean, memberName: 'RemoveContextProvider', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#UpdateOpenIDConnectProviderRequest$RemoveIdentityCenterInstance', type: ShapeType::Boolean, memberName: 'RemoveIdentityCenterInstance', memberIndex: 4)
            ],
            targetClass: UpdateOpenIDConnectProviderRequest::class
        );
    }

    public static function updateOpenIDConnectProviderThumbprintRequest(): Schema
    {
        if (isset(self::$UpdateOpenIDConnectProviderThumbprintRequest)) {
            return self::$UpdateOpenIDConnectProviderThumbprintRequest;
        }

        return self::$UpdateOpenIDConnectProviderThumbprintRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateOpenIDConnectProviderThumbprintRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateOpenIDConnectProviderThumbprintRequest$OpenIDConnectProviderArn', type: ShapeType::String_, memberName: 'OpenIDConnectProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateOpenIDConnectProviderThumbprintRequest$ThumbprintList', type: ShapeType::List_, memberName: 'ThumbprintList', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#thumbprintListType$member'] ??= new Schema(id: 'com.amazonaws.iam#thumbprintListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: UpdateOpenIDConnectProviderThumbprintRequest::class
        );
    }

    public static function updateRoleDescriptionRequest(): Schema
    {
        if (isset(self::$UpdateRoleDescriptionRequest)) {
            return self::$UpdateRoleDescriptionRequest;
        }

        return self::$UpdateRoleDescriptionRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateRoleDescriptionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateRoleDescriptionRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateRoleDescriptionRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: UpdateRoleDescriptionRequest::class
        );
    }

    public static function updateRoleDescriptionResponse(): Schema
    {
        if (isset(self::$UpdateRoleDescriptionResponse)) {
            return self::$UpdateRoleDescriptionResponse;
        }

        return self::$UpdateRoleDescriptionResponse = new Schema(
            id: 'com.amazonaws.iam#UpdateRoleDescriptionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateRoleDescriptionResponse$Role', type: ShapeType::Structure, memberName: 'Role', memberIndex: 0, members: self::role()->getMembers(), targetClass: Role::class)
            ],
            targetClass: UpdateRoleDescriptionResponse::class
        );
    }

    public static function updateRoleRequest(): Schema
    {
        if (isset(self::$UpdateRoleRequest)) {
            return self::$UpdateRoleRequest;
        }

        return self::$UpdateRoleRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateRoleRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateRoleRequest$RoleName', type: ShapeType::String_, memberName: 'RoleName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateRoleRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#UpdateRoleRequest$MaxSessionDuration', type: ShapeType::Integer, memberName: 'MaxSessionDuration', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#UpdateRoleRequest$MaxSigninSessionDuration', type: ShapeType::Integer, memberName: 'MaxSigninSessionDuration', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#UpdateRoleRequest$ResetMaxSigninSessionDuration', type: ShapeType::Boolean, memberName: 'ResetMaxSigninSessionDuration', memberIndex: 4)
            ],
            targetClass: UpdateRoleRequest::class
        );
    }

    public static function updateRoleResponse(): Schema
    {
        if (isset(self::$UpdateRoleResponse)) {
            return self::$UpdateRoleResponse;
        }

        return self::$UpdateRoleResponse = new Schema(
            id: 'com.amazonaws.iam#UpdateRoleResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateRoleResponse::class
        );
    }

    public static function updateSAMLProviderRequest(): Schema
    {
        if (isset(self::$UpdateSAMLProviderRequest)) {
            return self::$UpdateSAMLProviderRequest;
        }

        return self::$UpdateSAMLProviderRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateSAMLProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateSAMLProviderRequest$SAMLProviderArn', type: ShapeType::String_, memberName: 'SAMLProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateSAMLProviderRequest$SAMLMetadataDocument', type: ShapeType::String_, memberName: 'SAMLMetadataDocument', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#UpdateSAMLProviderRequest$AssertionEncryptionMode', type: ShapeType::Enum, memberName: 'AssertionEncryptionMode', memberIndex: 2, targetClass: assertionEncryptionModeType::class),
                new Schema(id: 'com.amazonaws.iam#UpdateSAMLProviderRequest$AddPrivateKey', type: ShapeType::String_, memberName: 'AddPrivateKey', memberIndex: 3, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateSAMLProviderRequest$RemovePrivateKey', type: ShapeType::String_, memberName: 'RemovePrivateKey', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#UpdateSAMLProviderRequest$ContextProvider', type: ShapeType::Structure, memberName: 'ContextProvider', memberIndex: 5, members: self::contextProvider()->getMembers(), targetClass: ContextProvider::class),
                new Schema(id: 'com.amazonaws.iam#UpdateSAMLProviderRequest$IdentityCenterInstanceArn', type: ShapeType::String_, memberName: 'IdentityCenterInstanceArn', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#UpdateSAMLProviderRequest$RemoveContextProvider', type: ShapeType::Boolean, memberName: 'RemoveContextProvider', memberIndex: 7),
                new Schema(id: 'com.amazonaws.iam#UpdateSAMLProviderRequest$RemoveIdentityCenterInstance', type: ShapeType::Boolean, memberName: 'RemoveIdentityCenterInstance', memberIndex: 8)
            ],
            targetClass: UpdateSAMLProviderRequest::class
        );
    }

    public static function updateSAMLProviderResponse(): Schema
    {
        if (isset(self::$UpdateSAMLProviderResponse)) {
            return self::$UpdateSAMLProviderResponse;
        }

        return self::$UpdateSAMLProviderResponse = new Schema(
            id: 'com.amazonaws.iam#UpdateSAMLProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateSAMLProviderResponse$SAMLProviderArn', type: ShapeType::String_, memberName: 'SAMLProviderArn', memberIndex: 0)
            ],
            targetClass: UpdateSAMLProviderResponse::class
        );
    }

    public static function updateSSHPublicKeyRequest(): Schema
    {
        if (isset(self::$UpdateSSHPublicKeyRequest)) {
            return self::$UpdateSSHPublicKeyRequest;
        }

        return self::$UpdateSSHPublicKeyRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateSSHPublicKeyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateSSHPublicKeyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateSSHPublicKeyRequest$SSHPublicKeyId', type: ShapeType::String_, memberName: 'SSHPublicKeyId', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateSSHPublicKeyRequest$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 2, traits: [14 => true], targetClass: statusType::class)
            ],
            targetClass: UpdateSSHPublicKeyRequest::class
        );
    }

    public static function updateServerCertificateRequest(): Schema
    {
        if (isset(self::$UpdateServerCertificateRequest)) {
            return self::$UpdateServerCertificateRequest;
        }

        return self::$UpdateServerCertificateRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateServerCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateServerCertificateRequest$ServerCertificateName', type: ShapeType::String_, memberName: 'ServerCertificateName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateServerCertificateRequest$NewPath', type: ShapeType::String_, memberName: 'NewPath', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#UpdateServerCertificateRequest$NewServerCertificateName', type: ShapeType::String_, memberName: 'NewServerCertificateName', memberIndex: 2)
            ],
            targetClass: UpdateServerCertificateRequest::class
        );
    }

    public static function updateServiceSpecificCredentialRequest(): Schema
    {
        if (isset(self::$UpdateServiceSpecificCredentialRequest)) {
            return self::$UpdateServiceSpecificCredentialRequest;
        }

        return self::$UpdateServiceSpecificCredentialRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateServiceSpecificCredentialRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateServiceSpecificCredentialRequest$ServiceSpecificCredentialId', type: ShapeType::String_, memberName: 'ServiceSpecificCredentialId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateServiceSpecificCredentialRequest$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, traits: [14 => true], targetClass: statusType::class),
                new Schema(id: 'com.amazonaws.iam#UpdateServiceSpecificCredentialRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 2)
            ],
            targetClass: UpdateServiceSpecificCredentialRequest::class
        );
    }

    public static function updateSigningCertificateRequest(): Schema
    {
        if (isset(self::$UpdateSigningCertificateRequest)) {
            return self::$UpdateSigningCertificateRequest;
        }

        return self::$UpdateSigningCertificateRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateSigningCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateSigningCertificateRequest$CertificateId', type: ShapeType::String_, memberName: 'CertificateId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateSigningCertificateRequest$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, traits: [14 => true], targetClass: statusType::class),
                new Schema(id: 'com.amazonaws.iam#UpdateSigningCertificateRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 2)
            ],
            targetClass: UpdateSigningCertificateRequest::class
        );
    }

    public static function updateUserRequest(): Schema
    {
        if (isset(self::$UpdateUserRequest)) {
            return self::$UpdateUserRequest;
        }

        return self::$UpdateUserRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateUserRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateUserRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateUserRequest$NewPath', type: ShapeType::String_, memberName: 'NewPath', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#UpdateUserRequest$NewUserName', type: ShapeType::String_, memberName: 'NewUserName', memberIndex: 2)
            ],
            targetClass: UpdateUserRequest::class
        );
    }

    public static function updateWorkloadIdentityProviderOutboundSignerRequest(): Schema
    {
        if (isset(self::$UpdateWorkloadIdentityProviderOutboundSignerRequest)) {
            return self::$UpdateWorkloadIdentityProviderOutboundSignerRequest;
        }

        return self::$UpdateWorkloadIdentityProviderOutboundSignerRequest = new Schema(
            id: 'com.amazonaws.iam#UpdateWorkloadIdentityProviderOutboundSignerRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UpdateWorkloadIdentityProviderOutboundSignerRequest$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UpdateWorkloadIdentityProviderOutboundSignerRequest$OutboundSigner', type: ShapeType::Union, memberName: 'OutboundSigner', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerConfiguration$X509', type: ShapeType::Structure, memberName: 'X509', memberIndex: 0, targetClass: WorkloadIdentityPrivateCa::class)], traits: [14 => true], targetClass: WorkloadIdentityOutboundSignerConfiguration::class),
                new Schema(id: 'com.amazonaws.iam#UpdateWorkloadIdentityProviderOutboundSignerRequest$SigningDelayInHours', type: ShapeType::Integer, memberName: 'SigningDelayInHours', memberIndex: 2)
            ],
            targetClass: UpdateWorkloadIdentityProviderOutboundSignerRequest::class
        );
    }

    public static function updateWorkloadIdentityProviderOutboundSignerResponse(): Schema
    {
        if (isset(self::$UpdateWorkloadIdentityProviderOutboundSignerResponse)) {
            return self::$UpdateWorkloadIdentityProviderOutboundSignerResponse;
        }

        return self::$UpdateWorkloadIdentityProviderOutboundSignerResponse = new Schema(
            id: 'com.amazonaws.iam#UpdateWorkloadIdentityProviderOutboundSignerResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateWorkloadIdentityProviderOutboundSignerResponse::class
        );
    }

    public static function uploadSSHPublicKeyRequest(): Schema
    {
        if (isset(self::$UploadSSHPublicKeyRequest)) {
            return self::$UploadSSHPublicKeyRequest;
        }

        return self::$UploadSSHPublicKeyRequest = new Schema(
            id: 'com.amazonaws.iam#UploadSSHPublicKeyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UploadSSHPublicKeyRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UploadSSHPublicKeyRequest$SSHPublicKeyBody', type: ShapeType::String_, memberName: 'SSHPublicKeyBody', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: UploadSSHPublicKeyRequest::class
        );
    }

    public static function uploadSSHPublicKeyResponse(): Schema
    {
        if (isset(self::$UploadSSHPublicKeyResponse)) {
            return self::$UploadSSHPublicKeyResponse;
        }

        return self::$UploadSSHPublicKeyResponse = new Schema(
            id: 'com.amazonaws.iam#UploadSSHPublicKeyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UploadSSHPublicKeyResponse$SSHPublicKey', type: ShapeType::Structure, memberName: 'SSHPublicKey', memberIndex: 0, members: self::sSHPublicKey()->getMembers(), targetClass: SSHPublicKey::class)
            ],
            targetClass: UploadSSHPublicKeyResponse::class
        );
    }

    public static function uploadServerCertificateRequest(): Schema
    {
        if (isset(self::$UploadServerCertificateRequest)) {
            return self::$UploadServerCertificateRequest;
        }

        return self::$UploadServerCertificateRequest = new Schema(
            id: 'com.amazonaws.iam#UploadServerCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UploadServerCertificateRequest$ServerCertificateName', type: ShapeType::String_, memberName: 'ServerCertificateName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UploadServerCertificateRequest$CertificateBody', type: ShapeType::String_, memberName: 'CertificateBody', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UploadServerCertificateRequest$PrivateKey', type: ShapeType::String_, memberName: 'PrivateKey', memberIndex: 2, traits: [14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.iam#UploadServerCertificateRequest$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#UploadServerCertificateRequest$CertificateChain', type: ShapeType::String_, memberName: 'CertificateChain', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#UploadServerCertificateRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: UploadServerCertificateRequest::class
        );
    }

    public static function uploadServerCertificateResponse(): Schema
    {
        if (isset(self::$UploadServerCertificateResponse)) {
            return self::$UploadServerCertificateResponse;
        }

        return self::$UploadServerCertificateResponse = new Schema(
            id: 'com.amazonaws.iam#UploadServerCertificateResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UploadServerCertificateResponse$ServerCertificateMetadata', type: ShapeType::Structure, memberName: 'ServerCertificateMetadata', memberIndex: 0, members: self::serverCertificateMetadata()->getMembers(), targetClass: ServerCertificateMetadata::class),
                new Schema(id: 'com.amazonaws.iam#UploadServerCertificateResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: UploadServerCertificateResponse::class
        );
    }

    public static function uploadSigningCertificateRequest(): Schema
    {
        if (isset(self::$UploadSigningCertificateRequest)) {
            return self::$UploadSigningCertificateRequest;
        }

        return self::$UploadSigningCertificateRequest = new Schema(
            id: 'com.amazonaws.iam#UploadSigningCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UploadSigningCertificateRequest$CertificateBody', type: ShapeType::String_, memberName: 'CertificateBody', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#UploadSigningCertificateRequest$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1)
            ],
            targetClass: UploadSigningCertificateRequest::class
        );
    }

    public static function uploadSigningCertificateResponse(): Schema
    {
        if (isset(self::$UploadSigningCertificateResponse)) {
            return self::$UploadSigningCertificateResponse;
        }

        return self::$UploadSigningCertificateResponse = new Schema(
            id: 'com.amazonaws.iam#UploadSigningCertificateResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UploadSigningCertificateResponse$Certificate', type: ShapeType::Structure, memberName: 'Certificate', memberIndex: 0, members: self::signingCertificate()->getMembers(), traits: [14 => true], targetClass: SigningCertificate::class)
            ],
            targetClass: UploadSigningCertificateResponse::class
        );
    }

    public static function user(): Schema
    {
        if (isset(self::$User)) {
            return self::$User;
        }

        return self::$User = new Schema(
            id: 'com.amazonaws.iam#User',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#User$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#User$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#User$UserId', type: ShapeType::String_, memberName: 'UserId', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#User$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#User$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#User$PasswordLastUsed', type: ShapeType::Timestamp, memberName: 'PasswordLastUsed', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#User$PermissionsBoundary', type: ShapeType::Structure, memberName: 'PermissionsBoundary', memberIndex: 6, members: self::attachedPermissionsBoundary()->getMembers(), targetClass: AttachedPermissionsBoundary::class),
                new Schema(id: 'com.amazonaws.iam#User$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 7, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: User::class
        );
    }

    public static function userDetail(): Schema
    {
        if (isset(self::$UserDetail)) {
            return self::$UserDetail;
        }

        return self::$UserDetail = new Schema(
            id: 'com.amazonaws.iam#UserDetail',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#UserDetail$Path', type: ShapeType::String_, memberName: 'Path', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#UserDetail$UserName', type: ShapeType::String_, memberName: 'UserName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#UserDetail$UserId', type: ShapeType::String_, memberName: 'UserId', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#UserDetail$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#UserDetail$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#UserDetail$UserPolicyList', type: ShapeType::List_, memberName: 'UserPolicyList', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.iam#policyDetailListType$member'] ??= new Schema(id: 'com.amazonaws.iam#policyDetailListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::policyDetail()->getMembers(), targetClass: PolicyDetail::class)),
                new Schema(id: 'com.amazonaws.iam#UserDetail$GroupList', type: ShapeType::List_, memberName: 'GroupList', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.iam#groupNameListType$member'] ??= new Schema(id: 'com.amazonaws.iam#groupNameListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.iam#UserDetail$AttachedManagedPolicies', type: ShapeType::List_, memberName: 'AttachedManagedPolicies', memberIndex: 7, listMember: SchemasMembers::$shared['com.amazonaws.iam#attachedPoliciesListType$member'] ??= new Schema(id: 'com.amazonaws.iam#attachedPoliciesListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::attachedPolicy()->getMembers(), targetClass: AttachedPolicy::class)),
                new Schema(id: 'com.amazonaws.iam#UserDetail$PermissionsBoundary', type: ShapeType::Structure, memberName: 'PermissionsBoundary', memberIndex: 8, members: self::attachedPermissionsBoundary()->getMembers(), targetClass: AttachedPermissionsBoundary::class),
                new Schema(id: 'com.amazonaws.iam#UserDetail$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 9, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: UserDetail::class
        );
    }

    public static function virtualMFADevice(): Schema
    {
        if (isset(self::$VirtualMFADevice)) {
            return self::$VirtualMFADevice;
        }

        return self::$VirtualMFADevice = new Schema(
            id: 'com.amazonaws.iam#VirtualMFADevice',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#VirtualMFADevice$SerialNumber', type: ShapeType::String_, memberName: 'SerialNumber', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#VirtualMFADevice$Base32StringSeed', type: ShapeType::Blob, memberName: 'Base32StringSeed', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.iam#VirtualMFADevice$QRCodePNG', type: ShapeType::Blob, memberName: 'QRCodePNG', memberIndex: 2, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.iam#VirtualMFADevice$User', type: ShapeType::Structure, memberName: 'User', memberIndex: 3, members: self::user()->getMembers(), targetClass: User::class),
                new Schema(id: 'com.amazonaws.iam#VirtualMFADevice$EnableDate', type: ShapeType::Timestamp, memberName: 'EnableDate', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#VirtualMFADevice$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.iam#tagListType$member'] ??= new Schema(id: 'com.amazonaws.iam#tagListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: VirtualMFADevice::class
        );
    }

    public static function workloadIdentityJwtOutboundSignerDetail(): Schema
    {
        if (isset(self::$WorkloadIdentityJwtOutboundSignerDetail)) {
            return self::$WorkloadIdentityJwtOutboundSignerDetail;
        }

        return self::$WorkloadIdentityJwtOutboundSignerDetail = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityJwtOutboundSignerDetail',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityJwtOutboundSignerDetail$SigningAlgorithm', type: ShapeType::String_, memberName: 'SigningAlgorithm', memberIndex: 0),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityJwtOutboundSignerDetail$Configuration', type: ShapeType::Structure, memberName: 'Configuration', memberIndex: 1, members: self::workloadIdentityJwtSignerConfiguration()->getMembers(), targetClass: WorkloadIdentityJwtSignerConfiguration::class),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityJwtOutboundSignerDetail$StartSigningTime', type: ShapeType::Timestamp, memberName: 'StartSigningTime', memberIndex: 2)
            ],
            targetClass: WorkloadIdentityJwtOutboundSignerDetail::class
        );
    }

    public static function workloadIdentityJwtSignerConfiguration(): Schema
    {
        if (isset(self::$WorkloadIdentityJwtSignerConfiguration)) {
            return self::$WorkloadIdentityJwtSignerConfiguration;
        }

        return self::$WorkloadIdentityJwtSignerConfiguration = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityJwtSignerConfiguration',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityJwtSignerConfiguration$KeyAlgorithm', type: ShapeType::String_, memberName: 'KeyAlgorithm', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: WorkloadIdentityJwtSignerConfiguration::class
        );
    }

    public static function workloadIdentityOutboundSignerSummary(): Schema
    {
        if (isset(self::$WorkloadIdentityOutboundSignerSummary)) {
            return self::$WorkloadIdentityOutboundSignerSummary;
        }

        return self::$WorkloadIdentityOutboundSignerSummary = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerSummary',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerSummary$SignerType', type: ShapeType::Enum, memberName: 'SignerType', memberIndex: 0, traits: [14 => true], targetClass: workloadIdentityOutboundSignerTypeType::class),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerSummary$StartSigningTime', type: ShapeType::Timestamp, memberName: 'StartSigningTime', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerSummary$Configuration', type: ShapeType::Union, memberName: 'Configuration', memberIndex: 2, members: [new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerDetailConfiguration$X509', type: ShapeType::Structure, memberName: 'X509', memberIndex: 0, targetClass: WorkloadIdentityPrivateCa::class), new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerDetailConfiguration$Jwt', type: ShapeType::Structure, memberName: 'Jwt', memberIndex: 1, targetClass: WorkloadIdentityJwtSignerConfiguration::class)], targetClass: WorkloadIdentityOutboundSignerDetailConfiguration::class),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerSummary$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 3, targetClass: workloadIdentityOutboundSignerStatusType::class),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerSummary$SigningAlgorithm', type: ShapeType::String_, memberName: 'SigningAlgorithm', memberIndex: 4),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerSummary$EndSigningTime', type: ShapeType::Timestamp, memberName: 'EndSigningTime', memberIndex: 5),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerSummary$DiscoveryExpirationTime', type: ShapeType::Timestamp, memberName: 'DiscoveryExpirationTime', memberIndex: 6)
            ],
            targetClass: WorkloadIdentityOutboundSignerSummary::class
        );
    }

    public static function workloadIdentityOutboundSigners(): Schema
    {
        if (isset(self::$WorkloadIdentityOutboundSigners)) {
            return self::$WorkloadIdentityOutboundSigners;
        }

        return self::$WorkloadIdentityOutboundSigners = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$X509', type: ShapeType::List_, memberName: 'X509', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#workloadIdentityX509OutboundSignerListType$member'] ??= new Schema(id: 'com.amazonaws.iam#workloadIdentityX509OutboundSignerListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::workloadIdentityX509OutboundSignerDetail()->getMembers(), targetClass: WorkloadIdentityX509OutboundSignerDetail::class)),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$Jwt', type: ShapeType::List_, memberName: 'Jwt', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.iam#workloadIdentityJwtOutboundSignerListType$member'] ??= new Schema(id: 'com.amazonaws.iam#workloadIdentityJwtOutboundSignerListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::workloadIdentityJwtOutboundSignerDetail()->getMembers(), targetClass: WorkloadIdentityJwtOutboundSignerDetail::class)),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$OidcIssuerUri', type: ShapeType::String_, memberName: 'OidcIssuerUri', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSigners$BundleEndpointUrl', type: ShapeType::String_, memberName: 'BundleEndpointUrl', memberIndex: 3)
            ],
            targetClass: WorkloadIdentityOutboundSigners::class
        );
    }

    public static function workloadIdentityPrivateCa(): Schema
    {
        if (isset(self::$WorkloadIdentityPrivateCa)) {
            return self::$WorkloadIdentityPrivateCa;
        }

        return self::$WorkloadIdentityPrivateCa = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityPrivateCa',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityPrivateCa$CertificateAuthorityId', type: ShapeType::String_, memberName: 'CertificateAuthorityId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityPrivateCa$AccountId', type: ShapeType::String_, memberName: 'AccountId', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: WorkloadIdentityPrivateCa::class
        );
    }

    public static function workloadIdentityProviderListEntry(): Schema
    {
        if (isset(self::$WorkloadIdentityProviderListEntry)) {
            return self::$WorkloadIdentityProviderListEntry;
        }

        return self::$WorkloadIdentityProviderListEntry = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityProviderListEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityProviderListEntry$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityProviderListEntry$ProviderName', type: ShapeType::String_, memberName: 'ProviderName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityProviderListEntry$ProviderId', type: ShapeType::String_, memberName: 'ProviderId', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityProviderListEntry$ResourceScope', type: ShapeType::Enum, memberName: 'ResourceScope', memberIndex: 3, traits: [14 => true], targetClass: workloadIdentityProviderScopeType::class),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityProviderListEntry$Scheme', type: ShapeType::Enum, memberName: 'Scheme', memberIndex: 4, traits: [14 => true], targetClass: workloadIdentityProviderSchemeType::class),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityProviderListEntry$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 5, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityProviderListEntry$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityProviderListEntry$WorkloadIdentityDomain', type: ShapeType::String_, memberName: 'WorkloadIdentityDomain', memberIndex: 7)
            ],
            targetClass: WorkloadIdentityProviderListEntry::class
        );
    }

    public static function workloadIdentityReplacementValueEntry(): Schema
    {
        if (isset(self::$WorkloadIdentityReplacementValueEntry)) {
            return self::$WorkloadIdentityReplacementValueEntry;
        }

        return self::$WorkloadIdentityReplacementValueEntry = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityReplacementValueEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityReplacementValueEntry$Values', type: ShapeType::List_, memberName: 'Values', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.iam#workloadIdentityReplacementValueListType$member'] ??= new Schema(id: 'com.amazonaws.iam#workloadIdentityReplacementValueListType$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: WorkloadIdentityReplacementValueEntry::class
        );
    }

    public static function workloadIdentityTemplateDefinitionType(): Schema
    {
        if (isset(self::$WorkloadIdentityTemplateDefinitionType)) {
            return self::$WorkloadIdentityTemplateDefinitionType;
        }

        return self::$WorkloadIdentityTemplateDefinitionType = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityTemplateDefinitionType',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityTemplateDefinitionType$TemplateDefinitionArn', type: ShapeType::String_, memberName: 'TemplateDefinitionArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityTemplateDefinitionType$ReplacementValues', type: ShapeType::Map, memberName: 'ReplacementValues', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.iam#mapStringWorkloadIdentityReplacementValueEntry$key'] ??= new Schema(id: 'com.amazonaws.iam#mapStringWorkloadIdentityReplacementValueEntry$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.iam#mapStringWorkloadIdentityReplacementValueEntry$value'] ??= new Schema(id: 'com.amazonaws.iam#mapStringWorkloadIdentityReplacementValueEntry$value', type: ShapeType::Structure, memberName: 'value', memberIndex: 1, members: self::workloadIdentityReplacementValueEntry()->getMembers(), targetClass: WorkloadIdentityReplacementValueEntry::class))
            ],
            targetClass: WorkloadIdentityTemplateDefinitionType::class
        );
    }

    public static function workloadIdentityTemplateSummary(): Schema
    {
        if (isset(self::$WorkloadIdentityTemplateSummary)) {
            return self::$WorkloadIdentityTemplateSummary;
        }

        return self::$WorkloadIdentityTemplateSummary = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityTemplateSummary',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityTemplateSummary$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityTemplateSummary$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityTemplateSummary$WorkloadIdentityProviderArn', type: ShapeType::String_, memberName: 'WorkloadIdentityProviderArn', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityTemplateSummary$ResourceScope', type: ShapeType::Enum, memberName: 'ResourceScope', memberIndex: 3, traits: [14 => true], targetClass: WorkloadIdentityResourceScopeType::class),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityTemplateSummary$PathPattern', type: ShapeType::String_, memberName: 'PathPattern', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityTemplateSummary$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 5, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityTemplateSummary$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 6),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityTemplateSummary$PathPrefix', type: ShapeType::String_, memberName: 'PathPrefix', memberIndex: 7)
            ],
            targetClass: WorkloadIdentityTemplateSummary::class
        );
    }

    public static function workloadIdentityX509OutboundSignerDetail(): Schema
    {
        if (isset(self::$WorkloadIdentityX509OutboundSignerDetail)) {
            return self::$WorkloadIdentityX509OutboundSignerDetail;
        }

        return self::$WorkloadIdentityX509OutboundSignerDetail = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityX509OutboundSignerDetail',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityX509OutboundSignerDetail$Configuration', type: ShapeType::Structure, memberName: 'Configuration', memberIndex: 0, members: self::workloadIdentityPrivateCa()->getMembers(), targetClass: WorkloadIdentityPrivateCa::class),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityX509OutboundSignerDetail$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, targetClass: workloadIdentityOutboundSignerStatusType::class),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityX509OutboundSignerDetail$StartSigningTime', type: ShapeType::Timestamp, memberName: 'StartSigningTime', memberIndex: 2),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityX509OutboundSignerDetail$EndSigningTime', type: ShapeType::Timestamp, memberName: 'EndSigningTime', memberIndex: 3),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityX509OutboundSignerDetail$DiscoveryExpirationTime', type: ShapeType::Timestamp, memberName: 'DiscoveryExpirationTime', memberIndex: 4)
            ],
            targetClass: WorkloadIdentityX509OutboundSignerDetail::class
        );
    }

    public static function policyIdentifier(): Schema
    {
        if (isset(self::$PolicyIdentifier)) {
            return self::$PolicyIdentifier;
        }

        return self::$PolicyIdentifier = new Schema(
            id: 'com.amazonaws.iam#PolicyIdentifier',
            type: ShapeType::Union,
            members: [
                new Schema(id: 'com.amazonaws.iam#PolicyIdentifier$PolicyType', type: ShapeType::Enum, memberName: 'PolicyType', memberIndex: 0, targetClass: PolicyIdentifierPolicyType::class),
                new Schema(id: 'com.amazonaws.iam#PolicyIdentifier$PolicyArn', type: ShapeType::String_, memberName: 'PolicyArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.iam#PolicyIdentifier$InlinePolicyIdentifier', type: ShapeType::Structure, memberName: 'InlinePolicyIdentifier', memberIndex: 2, members: self::inlinePolicyIdentifierType()->getMembers(), targetClass: InlinePolicyIdentifierType::class)
            ],
            targetClass: PolicyIdentifier::class
        );
    }

    public static function workloadIdentityOutboundSignerConfiguration(): Schema
    {
        if (isset(self::$WorkloadIdentityOutboundSignerConfiguration)) {
            return self::$WorkloadIdentityOutboundSignerConfiguration;
        }

        return self::$WorkloadIdentityOutboundSignerConfiguration = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerConfiguration',
            type: ShapeType::Union,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerConfiguration$X509', type: ShapeType::Structure, memberName: 'X509', memberIndex: 0, members: self::workloadIdentityPrivateCa()->getMembers(), targetClass: WorkloadIdentityPrivateCa::class)
            ],
            targetClass: WorkloadIdentityOutboundSignerConfiguration::class
        );
    }

    public static function workloadIdentityOutboundSignerDetailConfiguration(): Schema
    {
        if (isset(self::$WorkloadIdentityOutboundSignerDetailConfiguration)) {
            return self::$WorkloadIdentityOutboundSignerDetailConfiguration;
        }

        return self::$WorkloadIdentityOutboundSignerDetailConfiguration = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerDetailConfiguration',
            type: ShapeType::Union,
            members: [
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerDetailConfiguration$X509', type: ShapeType::Structure, memberName: 'X509', memberIndex: 0, members: self::workloadIdentityPrivateCa()->getMembers(), targetClass: WorkloadIdentityPrivateCa::class),
                new Schema(id: 'com.amazonaws.iam#WorkloadIdentityOutboundSignerDetailConfiguration$Jwt', type: ShapeType::Structure, memberName: 'Jwt', memberIndex: 1, members: self::workloadIdentityJwtSignerConfiguration()->getMembers(), targetClass: WorkloadIdentityJwtSignerConfiguration::class)
            ],
            targetClass: WorkloadIdentityOutboundSignerDetailConfiguration::class
        );
    }

    public static function accessAdvisorUsageGranularityType(): Schema
    {
        if (isset(self::$AccessAdvisorUsageGranularityType)) {
            return self::$AccessAdvisorUsageGranularityType;
        }

        return self::$AccessAdvisorUsageGranularityType = new Schema(
            id: 'com.amazonaws.iam#AccessAdvisorUsageGranularityType',
            type: ShapeType::Enum,
            targetClass: AccessAdvisorUsageGranularityType::class
        );
    }

    public static function attachmentType(): Schema
    {
        if (isset(self::$AttachmentType)) {
            return self::$AttachmentType;
        }

        return self::$AttachmentType = new Schema(
            id: 'com.amazonaws.iam#AttachmentType',
            type: ShapeType::Enum,
            targetClass: AttachmentType::class
        );
    }

    public static function contextKeyTypeEnum(): Schema
    {
        if (isset(self::$ContextKeyTypeEnum)) {
            return self::$ContextKeyTypeEnum;
        }

        return self::$ContextKeyTypeEnum = new Schema(
            id: 'com.amazonaws.iam#ContextKeyTypeEnum',
            type: ShapeType::Enum,
            targetClass: ContextKeyTypeEnum::class
        );
    }

    public static function deletionTaskStatusType(): Schema
    {
        if (isset(self::$DeletionTaskStatusType)) {
            return self::$DeletionTaskStatusType;
        }

        return self::$DeletionTaskStatusType = new Schema(
            id: 'com.amazonaws.iam#DeletionTaskStatusType',
            type: ShapeType::Enum,
            targetClass: DeletionTaskStatusType::class
        );
    }

    public static function entityType(): Schema
    {
        if (isset(self::$EntityType)) {
            return self::$EntityType;
        }

        return self::$EntityType = new Schema(
            id: 'com.amazonaws.iam#EntityType',
            type: ShapeType::Enum,
            targetClass: EntityType::class
        );
    }

    public static function featureType(): Schema
    {
        if (isset(self::$FeatureType)) {
            return self::$FeatureType;
        }

        return self::$FeatureType = new Schema(
            id: 'com.amazonaws.iam#FeatureType',
            type: ShapeType::Enum,
            targetClass: FeatureType::class
        );
    }

    public static function permissionsBoundaryAttachmentType(): Schema
    {
        if (isset(self::$PermissionsBoundaryAttachmentType)) {
            return self::$PermissionsBoundaryAttachmentType;
        }

        return self::$PermissionsBoundaryAttachmentType = new Schema(
            id: 'com.amazonaws.iam#PermissionsBoundaryAttachmentType',
            type: ShapeType::Enum,
            targetClass: PermissionsBoundaryAttachmentType::class
        );
    }

    public static function policyEvaluationDecisionType(): Schema
    {
        if (isset(self::$PolicyEvaluationDecisionType)) {
            return self::$PolicyEvaluationDecisionType;
        }

        return self::$PolicyEvaluationDecisionType = new Schema(
            id: 'com.amazonaws.iam#PolicyEvaluationDecisionType',
            type: ShapeType::Enum,
            targetClass: PolicyEvaluationDecisionType::class
        );
    }

    public static function policyIdentifierPolicyType(): Schema
    {
        if (isset(self::$PolicyIdentifierPolicyType)) {
            return self::$PolicyIdentifierPolicyType;
        }

        return self::$PolicyIdentifierPolicyType = new Schema(
            id: 'com.amazonaws.iam#PolicyIdentifierPolicyType',
            type: ShapeType::Enum,
            targetClass: PolicyIdentifierPolicyType::class
        );
    }

    public static function policyParameterTypeEnum(): Schema
    {
        if (isset(self::$PolicyParameterTypeEnum)) {
            return self::$PolicyParameterTypeEnum;
        }

        return self::$PolicyParameterTypeEnum = new Schema(
            id: 'com.amazonaws.iam#PolicyParameterTypeEnum',
            type: ShapeType::Enum,
            targetClass: PolicyParameterTypeEnum::class
        );
    }

    public static function policySourceType(): Schema
    {
        if (isset(self::$PolicySourceType)) {
            return self::$PolicySourceType;
        }

        return self::$PolicySourceType = new Schema(
            id: 'com.amazonaws.iam#PolicySourceType',
            type: ShapeType::Enum,
            targetClass: PolicySourceType::class
        );
    }

    public static function policyUsageType(): Schema
    {
        if (isset(self::$PolicyUsageType)) {
            return self::$PolicyUsageType;
        }

        return self::$PolicyUsageType = new Schema(
            id: 'com.amazonaws.iam#PolicyUsageType',
            type: ShapeType::Enum,
            targetClass: PolicyUsageType::class
        );
    }

    public static function reportFormatType(): Schema
    {
        if (isset(self::$ReportFormatType)) {
            return self::$ReportFormatType;
        }

        return self::$ReportFormatType = new Schema(
            id: 'com.amazonaws.iam#ReportFormatType',
            type: ShapeType::Enum,
            targetClass: ReportFormatType::class
        );
    }

    public static function reportStateType(): Schema
    {
        if (isset(self::$ReportStateType)) {
            return self::$ReportStateType;
        }

        return self::$ReportStateType = new Schema(
            id: 'com.amazonaws.iam#ReportStateType',
            type: ShapeType::Enum,
            targetClass: ReportStateType::class
        );
    }

    public static function workloadIdentityResourceScopeType(): Schema
    {
        if (isset(self::$WorkloadIdentityResourceScopeType)) {
            return self::$WorkloadIdentityResourceScopeType;
        }

        return self::$WorkloadIdentityResourceScopeType = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityResourceScopeType',
            type: ShapeType::Enum,
            targetClass: WorkloadIdentityResourceScopeType::class
        );
    }

    public static function workloadIdentityTemplateDeletionStatusType(): Schema
    {
        if (isset(self::$WorkloadIdentityTemplateDeletionStatusType)) {
            return self::$WorkloadIdentityTemplateDeletionStatusType;
        }

        return self::$WorkloadIdentityTemplateDeletionStatusType = new Schema(
            id: 'com.amazonaws.iam#WorkloadIdentityTemplateDeletionStatusType',
            type: ShapeType::Enum,
            targetClass: WorkloadIdentityTemplateDeletionStatusType::class
        );
    }

    public static function assertionEncryptionModeType(): Schema
    {
        if (isset(self::$assertionEncryptionModeType)) {
            return self::$assertionEncryptionModeType;
        }

        return self::$assertionEncryptionModeType = new Schema(
            id: 'com.amazonaws.iam#assertionEncryptionModeType',
            type: ShapeType::Enum,
            targetClass: assertionEncryptionModeType::class
        );
    }

    public static function assignmentStatusType(): Schema
    {
        if (isset(self::$assignmentStatusType)) {
            return self::$assignmentStatusType;
        }

        return self::$assignmentStatusType = new Schema(
            id: 'com.amazonaws.iam#assignmentStatusType',
            type: ShapeType::Enum,
            targetClass: assignmentStatusType::class
        );
    }

    public static function encodingType(): Schema
    {
        if (isset(self::$encodingType)) {
            return self::$encodingType;
        }

        return self::$encodingType = new Schema(
            id: 'com.amazonaws.iam#encodingType',
            type: ShapeType::Enum,
            targetClass: encodingType::class
        );
    }

    public static function globalEndpointTokenVersion(): Schema
    {
        if (isset(self::$globalEndpointTokenVersion)) {
            return self::$globalEndpointTokenVersion;
        }

        return self::$globalEndpointTokenVersion = new Schema(
            id: 'com.amazonaws.iam#globalEndpointTokenVersion',
            type: ShapeType::Enum,
            targetClass: globalEndpointTokenVersion::class
        );
    }

    public static function jobStatusType(): Schema
    {
        if (isset(self::$jobStatusType)) {
            return self::$jobStatusType;
        }

        return self::$jobStatusType = new Schema(
            id: 'com.amazonaws.iam#jobStatusType',
            type: ShapeType::Enum,
            targetClass: jobStatusType::class
        );
    }

    public static function managedByTypeType(): Schema
    {
        if (isset(self::$managedByTypeType)) {
            return self::$managedByTypeType;
        }

        return self::$managedByTypeType = new Schema(
            id: 'com.amazonaws.iam#managedByTypeType',
            type: ShapeType::Enum,
            targetClass: managedByTypeType::class
        );
    }

    public static function parameterTypeType(): Schema
    {
        if (isset(self::$parameterTypeType)) {
            return self::$parameterTypeType;
        }

        return self::$parameterTypeType = new Schema(
            id: 'com.amazonaws.iam#parameterTypeType',
            type: ShapeType::Enum,
            targetClass: parameterTypeType::class
        );
    }

    public static function permissionCheckResultType(): Schema
    {
        if (isset(self::$permissionCheckResultType)) {
            return self::$permissionCheckResultType;
        }

        return self::$permissionCheckResultType = new Schema(
            id: 'com.amazonaws.iam#permissionCheckResultType',
            type: ShapeType::Enum,
            targetClass: permissionCheckResultType::class
        );
    }

    public static function permissionCheckStatusType(): Schema
    {
        if (isset(self::$permissionCheckStatusType)) {
            return self::$permissionCheckStatusType;
        }

        return self::$permissionCheckStatusType = new Schema(
            id: 'com.amazonaws.iam#permissionCheckStatusType',
            type: ShapeType::Enum,
            targetClass: permissionCheckStatusType::class
        );
    }

    public static function policyOwnerEntityType(): Schema
    {
        if (isset(self::$policyOwnerEntityType)) {
            return self::$policyOwnerEntityType;
        }

        return self::$policyOwnerEntityType = new Schema(
            id: 'com.amazonaws.iam#policyOwnerEntityType',
            type: ShapeType::Enum,
            targetClass: policyOwnerEntityType::class
        );
    }

    public static function policyScopeType(): Schema
    {
        if (isset(self::$policyScopeType)) {
            return self::$policyScopeType;
        }

        return self::$policyScopeType = new Schema(
            id: 'com.amazonaws.iam#policyScopeType',
            type: ShapeType::Enum,
            targetClass: policyScopeType::class
        );
    }

    public static function policyType(): Schema
    {
        if (isset(self::$policyType)) {
            return self::$policyType;
        }

        return self::$policyType = new Schema(
            id: 'com.amazonaws.iam#policyType',
            type: ShapeType::Enum,
            targetClass: policyType::class
        );
    }

    public static function sortKeyType(): Schema
    {
        if (isset(self::$sortKeyType)) {
            return self::$sortKeyType;
        }

        return self::$sortKeyType = new Schema(
            id: 'com.amazonaws.iam#sortKeyType',
            type: ShapeType::Enum,
            targetClass: sortKeyType::class
        );
    }

    public static function stateType(): Schema
    {
        if (isset(self::$stateType)) {
            return self::$stateType;
        }

        return self::$stateType = new Schema(
            id: 'com.amazonaws.iam#stateType',
            type: ShapeType::Enum,
            targetClass: stateType::class
        );
    }

    public static function statusType(): Schema
    {
        if (isset(self::$statusType)) {
            return self::$statusType;
        }

        return self::$statusType = new Schema(
            id: 'com.amazonaws.iam#statusType',
            type: ShapeType::Enum,
            targetClass: statusType::class
        );
    }

    public static function summaryKeyType(): Schema
    {
        if (isset(self::$summaryKeyType)) {
            return self::$summaryKeyType;
        }

        return self::$summaryKeyType = new Schema(
            id: 'com.amazonaws.iam#summaryKeyType',
            type: ShapeType::Enum,
            targetClass: summaryKeyType::class
        );
    }

    public static function summaryStateType(): Schema
    {
        if (isset(self::$summaryStateType)) {
            return self::$summaryStateType;
        }

        return self::$summaryStateType = new Schema(
            id: 'com.amazonaws.iam#summaryStateType',
            type: ShapeType::Enum,
            targetClass: summaryStateType::class
        );
    }

    public static function workloadIdentityOutboundSignerDeletionStatusType(): Schema
    {
        if (isset(self::$workloadIdentityOutboundSignerDeletionStatusType)) {
            return self::$workloadIdentityOutboundSignerDeletionStatusType;
        }

        return self::$workloadIdentityOutboundSignerDeletionStatusType = new Schema(
            id: 'com.amazonaws.iam#workloadIdentityOutboundSignerDeletionStatusType',
            type: ShapeType::Enum,
            targetClass: workloadIdentityOutboundSignerDeletionStatusType::class
        );
    }

    public static function workloadIdentityOutboundSignerStatusType(): Schema
    {
        if (isset(self::$workloadIdentityOutboundSignerStatusType)) {
            return self::$workloadIdentityOutboundSignerStatusType;
        }

        return self::$workloadIdentityOutboundSignerStatusType = new Schema(
            id: 'com.amazonaws.iam#workloadIdentityOutboundSignerStatusType',
            type: ShapeType::Enum,
            targetClass: workloadIdentityOutboundSignerStatusType::class
        );
    }

    public static function workloadIdentityOutboundSignerTypeType(): Schema
    {
        if (isset(self::$workloadIdentityOutboundSignerTypeType)) {
            return self::$workloadIdentityOutboundSignerTypeType;
        }

        return self::$workloadIdentityOutboundSignerTypeType = new Schema(
            id: 'com.amazonaws.iam#workloadIdentityOutboundSignerTypeType',
            type: ShapeType::Enum,
            targetClass: workloadIdentityOutboundSignerTypeType::class
        );
    }

    public static function workloadIdentityProviderSchemeType(): Schema
    {
        if (isset(self::$workloadIdentityProviderSchemeType)) {
            return self::$workloadIdentityProviderSchemeType;
        }

        return self::$workloadIdentityProviderSchemeType = new Schema(
            id: 'com.amazonaws.iam#workloadIdentityProviderSchemeType',
            type: ShapeType::Enum,
            targetClass: workloadIdentityProviderSchemeType::class
        );
    }

    public static function workloadIdentityProviderScopeType(): Schema
    {
        if (isset(self::$workloadIdentityProviderScopeType)) {
            return self::$workloadIdentityProviderScopeType;
        }

        return self::$workloadIdentityProviderScopeType = new Schema(
            id: 'com.amazonaws.iam#workloadIdentityProviderScopeType',
            type: ShapeType::Enum,
            targetClass: workloadIdentityProviderScopeType::class
        );
    }

}

/**
 * Shared list and map member schemas for this service, keyed by member ID.
 *
 * Held here rather than on Schemas so no generated shape property can collide with it.
 */
final class SchemasMembers
{
    /** @var array<string, Schema> */
    public static array $shared = [];
}
