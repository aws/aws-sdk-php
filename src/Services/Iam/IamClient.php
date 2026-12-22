<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam;

use Aws\Core\Client\AbstractAwsClient;
use Aws\Core\Client\AbstractAwsClientConfig;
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
use Aws\Services\Iam\Exception\IamException;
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
use Aws\Services\Iam\Operation\AcceptDelegationRequestOperation;
use Aws\Services\Iam\Operation\AcquireRoleOperation;
use Aws\Services\Iam\Operation\AddClientIDToOpenIDConnectProviderOperation;
use Aws\Services\Iam\Operation\AddRoleToInstanceProfileOperation;
use Aws\Services\Iam\Operation\AddUserToGroupOperation;
use Aws\Services\Iam\Operation\AssociateDelegationRequestOperation;
use Aws\Services\Iam\Operation\AttachGroupPolicyOperation;
use Aws\Services\Iam\Operation\AttachRolePolicyOperation;
use Aws\Services\Iam\Operation\AttachUserPolicyOperation;
use Aws\Services\Iam\Operation\ChangePasswordOperation;
use Aws\Services\Iam\Operation\CreateAccessKeyOperation;
use Aws\Services\Iam\Operation\CreateAccountAliasOperation;
use Aws\Services\Iam\Operation\CreateDelegationRequestOperation;
use Aws\Services\Iam\Operation\CreateGroupOperation;
use Aws\Services\Iam\Operation\CreateInstanceProfileOperation;
use Aws\Services\Iam\Operation\CreateLoginProfileOperation;
use Aws\Services\Iam\Operation\CreateOpenIDConnectProviderOperation;
use Aws\Services\Iam\Operation\CreatePolicyOperation;
use Aws\Services\Iam\Operation\CreatePolicyVersionOperation;
use Aws\Services\Iam\Operation\CreateRoleOperation;
use Aws\Services\Iam\Operation\CreateSAMLProviderOperation;
use Aws\Services\Iam\Operation\CreateServiceLinkedRoleOperation;
use Aws\Services\Iam\Operation\CreateServiceSpecificCredentialOperation;
use Aws\Services\Iam\Operation\CreateUserOperation;
use Aws\Services\Iam\Operation\CreateVirtualMFADeviceOperation;
use Aws\Services\Iam\Operation\CreateWorkloadIdentityProviderOperation;
use Aws\Services\Iam\Operation\CreateWorkloadIdentityProviderOutboundSignerOperation;
use Aws\Services\Iam\Operation\CreateWorkloadIdentityTemplateOperation;
use Aws\Services\Iam\Operation\DeactivateMFADeviceOperation;
use Aws\Services\Iam\Operation\DeleteAccessKeyOperation;
use Aws\Services\Iam\Operation\DeleteAccountAliasOperation;
use Aws\Services\Iam\Operation\DeleteAccountPasswordPolicyOperation;
use Aws\Services\Iam\Operation\DeleteGroupOperation;
use Aws\Services\Iam\Operation\DeleteGroupPolicyOperation;
use Aws\Services\Iam\Operation\DeleteInstanceProfileOperation;
use Aws\Services\Iam\Operation\DeleteLoginProfileOperation;
use Aws\Services\Iam\Operation\DeleteOpenIDConnectProviderOperation;
use Aws\Services\Iam\Operation\DeletePolicyOperation;
use Aws\Services\Iam\Operation\DeletePolicyVersionOperation;
use Aws\Services\Iam\Operation\DeleteRoleOperation;
use Aws\Services\Iam\Operation\DeleteRolePermissionsBoundaryOperation;
use Aws\Services\Iam\Operation\DeleteRolePolicyOperation;
use Aws\Services\Iam\Operation\DeleteSAMLProviderOperation;
use Aws\Services\Iam\Operation\DeleteSSHPublicKeyOperation;
use Aws\Services\Iam\Operation\DeleteServerCertificateOperation;
use Aws\Services\Iam\Operation\DeleteServiceLinkedRoleOperation;
use Aws\Services\Iam\Operation\DeleteServiceSpecificCredentialOperation;
use Aws\Services\Iam\Operation\DeleteSigningCertificateOperation;
use Aws\Services\Iam\Operation\DeleteUserOperation;
use Aws\Services\Iam\Operation\DeleteUserPermissionsBoundaryOperation;
use Aws\Services\Iam\Operation\DeleteUserPolicyOperation;
use Aws\Services\Iam\Operation\DeleteVirtualMFADeviceOperation;
use Aws\Services\Iam\Operation\DeleteWorkloadIdentityProviderOperation;
use Aws\Services\Iam\Operation\DeleteWorkloadIdentityProviderOutboundSignerOperation;
use Aws\Services\Iam\Operation\DeleteWorkloadIdentityProviderResourcePolicyOperation;
use Aws\Services\Iam\Operation\DeleteWorkloadIdentityTemplateAttestationPolicyOperation;
use Aws\Services\Iam\Operation\DeleteWorkloadIdentityTemplateOperation;
use Aws\Services\Iam\Operation\DetachGroupPolicyOperation;
use Aws\Services\Iam\Operation\DetachRolePolicyOperation;
use Aws\Services\Iam\Operation\DetachUserPolicyOperation;
use Aws\Services\Iam\Operation\DisableOrganizationLevelResourcesOperation;
use Aws\Services\Iam\Operation\DisableOrganizationsRootCredentialsManagementOperation;
use Aws\Services\Iam\Operation\DisableOrganizationsRootSessionsOperation;
use Aws\Services\Iam\Operation\DisableOutboundWebIdentityFederationOperation;
use Aws\Services\Iam\Operation\DisableWorkloadIdentityProviderOutboundSignerOperation;
use Aws\Services\Iam\Operation\EnableMFADeviceOperation;
use Aws\Services\Iam\Operation\EnableOrganizationLevelResourcesOperation;
use Aws\Services\Iam\Operation\EnableOrganizationsRootCredentialsManagementOperation;
use Aws\Services\Iam\Operation\EnableOrganizationsRootSessionsOperation;
use Aws\Services\Iam\Operation\EnableOutboundWebIdentityFederationOperation;
use Aws\Services\Iam\Operation\EnableWorkloadIdentityProviderOutboundSignerOperation;
use Aws\Services\Iam\Operation\GenerateCredentialReportOperation;
use Aws\Services\Iam\Operation\GenerateOrganizationsAccessReportOperation;
use Aws\Services\Iam\Operation\GenerateServiceLastAccessedDetailsOperation;
use Aws\Services\Iam\Operation\GetAccessKeyLastUsedOperation;
use Aws\Services\Iam\Operation\GetAccountAuthorizationDetailsOperation;
use Aws\Services\Iam\Operation\GetAccountPasswordPolicyOperation;
use Aws\Services\Iam\Operation\GetAccountPropertiesOperation;
use Aws\Services\Iam\Operation\GetAccountSummaryOperation;
use Aws\Services\Iam\Operation\GetContextKeysForCustomPolicyOperation;
use Aws\Services\Iam\Operation\GetContextKeysForPrincipalPolicyOperation;
use Aws\Services\Iam\Operation\GetCredentialReportOperation;
use Aws\Services\Iam\Operation\GetDelegationRequestOperation;
use Aws\Services\Iam\Operation\GetGroupOperation;
use Aws\Services\Iam\Operation\GetGroupPolicyOperation;
use Aws\Services\Iam\Operation\GetHumanReadableSummaryOperation;
use Aws\Services\Iam\Operation\GetInstanceProfileOperation;
use Aws\Services\Iam\Operation\GetLoginProfileOperation;
use Aws\Services\Iam\Operation\GetMFADeviceOperation;
use Aws\Services\Iam\Operation\GetOpenIDConnectProviderOperation;
use Aws\Services\Iam\Operation\GetOrganizationsAccessReportOperation;
use Aws\Services\Iam\Operation\GetOutboundWebIdentityFederationInfoOperation;
use Aws\Services\Iam\Operation\GetPolicyOperation;
use Aws\Services\Iam\Operation\GetPolicyVersionOperation;
use Aws\Services\Iam\Operation\GetRoleOperation;
use Aws\Services\Iam\Operation\GetRolePolicyOperation;
use Aws\Services\Iam\Operation\GetRoleTemplateVersionOperation;
use Aws\Services\Iam\Operation\GetSAMLProviderOperation;
use Aws\Services\Iam\Operation\GetSSHPublicKeyOperation;
use Aws\Services\Iam\Operation\GetServerCertificateOperation;
use Aws\Services\Iam\Operation\GetServiceLastAccessedDetailsOperation;
use Aws\Services\Iam\Operation\GetServiceLastAccessedDetailsWithEntitiesOperation;
use Aws\Services\Iam\Operation\GetServiceLinkedRoleDeletionStatusOperation;
use Aws\Services\Iam\Operation\GetUserOperation;
use Aws\Services\Iam\Operation\GetUserPolicyOperation;
use Aws\Services\Iam\Operation\GetWorkloadIdentityProviderDeletionStatusOperation;
use Aws\Services\Iam\Operation\GetWorkloadIdentityProviderOperation;
use Aws\Services\Iam\Operation\GetWorkloadIdentityProviderResourcePolicyOperation;
use Aws\Services\Iam\Operation\GetWorkloadIdentityTemplateAttestationPolicyOperation;
use Aws\Services\Iam\Operation\GetWorkloadIdentityTemplateOperation;
use Aws\Services\Iam\Operation\ListAccessKeysOperation;
use Aws\Services\Iam\Operation\ListAccountAliasesOperation;
use Aws\Services\Iam\Operation\ListAttachedGroupPoliciesOperation;
use Aws\Services\Iam\Operation\ListAttachedRolePoliciesOperation;
use Aws\Services\Iam\Operation\ListAttachedUserPoliciesOperation;
use Aws\Services\Iam\Operation\ListDelegationRequestsOperation;
use Aws\Services\Iam\Operation\ListEntitiesForPolicyOperation;
use Aws\Services\Iam\Operation\ListGroupPoliciesOperation;
use Aws\Services\Iam\Operation\ListGroupsForUserOperation;
use Aws\Services\Iam\Operation\ListGroupsOperation;
use Aws\Services\Iam\Operation\ListInstanceProfileTagsOperation;
use Aws\Services\Iam\Operation\ListInstanceProfilesForRoleOperation;
use Aws\Services\Iam\Operation\ListInstanceProfilesOperation;
use Aws\Services\Iam\Operation\ListMFADeviceTagsOperation;
use Aws\Services\Iam\Operation\ListMFADevicesOperation;
use Aws\Services\Iam\Operation\ListOpenIDConnectProviderTagsOperation;
use Aws\Services\Iam\Operation\ListOpenIDConnectProvidersOperation;
use Aws\Services\Iam\Operation\ListOrganizationsFeaturesOperation;
use Aws\Services\Iam\Operation\ListPoliciesGrantingServiceAccessOperation;
use Aws\Services\Iam\Operation\ListPoliciesOperation;
use Aws\Services\Iam\Operation\ListPolicyTagsOperation;
use Aws\Services\Iam\Operation\ListPolicyVersionsOperation;
use Aws\Services\Iam\Operation\ListRolePoliciesOperation;
use Aws\Services\Iam\Operation\ListRoleTagsOperation;
use Aws\Services\Iam\Operation\ListRolesOperation;
use Aws\Services\Iam\Operation\ListSAMLProviderTagsOperation;
use Aws\Services\Iam\Operation\ListSAMLProvidersOperation;
use Aws\Services\Iam\Operation\ListSSHPublicKeysOperation;
use Aws\Services\Iam\Operation\ListServerCertificateTagsOperation;
use Aws\Services\Iam\Operation\ListServerCertificatesOperation;
use Aws\Services\Iam\Operation\ListServiceSpecificCredentialsOperation;
use Aws\Services\Iam\Operation\ListSigningCertificatesOperation;
use Aws\Services\Iam\Operation\ListUserPoliciesOperation;
use Aws\Services\Iam\Operation\ListUserTagsOperation;
use Aws\Services\Iam\Operation\ListUsersOperation;
use Aws\Services\Iam\Operation\ListVirtualMFADevicesOperation;
use Aws\Services\Iam\Operation\ListWorkloadIdentityProviderOutboundSignersOperation;
use Aws\Services\Iam\Operation\ListWorkloadIdentityProviderTagsOperation;
use Aws\Services\Iam\Operation\ListWorkloadIdentityProvidersOperation;
use Aws\Services\Iam\Operation\ListWorkloadIdentityTemplateTagsOperation;
use Aws\Services\Iam\Operation\ListWorkloadIdentityTemplatesOperation;
use Aws\Services\Iam\Operation\PutAccountPropertiesOperation;
use Aws\Services\Iam\Operation\PutGroupPolicyOperation;
use Aws\Services\Iam\Operation\PutRolePermissionsBoundaryOperation;
use Aws\Services\Iam\Operation\PutRolePolicyOperation;
use Aws\Services\Iam\Operation\PutUserPermissionsBoundaryOperation;
use Aws\Services\Iam\Operation\PutUserPolicyOperation;
use Aws\Services\Iam\Operation\PutWorkloadIdentityProviderResourcePolicyOperation;
use Aws\Services\Iam\Operation\PutWorkloadIdentityTemplateAttestationPolicyOperation;
use Aws\Services\Iam\Operation\RejectDelegationRequestOperation;
use Aws\Services\Iam\Operation\RemoveClientIDFromOpenIDConnectProviderOperation;
use Aws\Services\Iam\Operation\RemoveRoleFromInstanceProfileOperation;
use Aws\Services\Iam\Operation\RemoveUserFromGroupOperation;
use Aws\Services\Iam\Operation\ResetServiceSpecificCredentialOperation;
use Aws\Services\Iam\Operation\ResyncMFADeviceOperation;
use Aws\Services\Iam\Operation\SendDelegationTokenOperation;
use Aws\Services\Iam\Operation\SetDefaultPolicyVersionOperation;
use Aws\Services\Iam\Operation\SetSecurityTokenServicePreferencesOperation;
use Aws\Services\Iam\Operation\SimulateCustomPolicyOperation;
use Aws\Services\Iam\Operation\SimulatePrincipalPolicyOperation;
use Aws\Services\Iam\Operation\TagInstanceProfileOperation;
use Aws\Services\Iam\Operation\TagMFADeviceOperation;
use Aws\Services\Iam\Operation\TagOpenIDConnectProviderOperation;
use Aws\Services\Iam\Operation\TagPolicyOperation;
use Aws\Services\Iam\Operation\TagRoleOperation;
use Aws\Services\Iam\Operation\TagSAMLProviderOperation;
use Aws\Services\Iam\Operation\TagServerCertificateOperation;
use Aws\Services\Iam\Operation\TagUserOperation;
use Aws\Services\Iam\Operation\TagWorkloadIdentityProviderOperation;
use Aws\Services\Iam\Operation\TagWorkloadIdentityTemplateOperation;
use Aws\Services\Iam\Operation\UntagInstanceProfileOperation;
use Aws\Services\Iam\Operation\UntagMFADeviceOperation;
use Aws\Services\Iam\Operation\UntagOpenIDConnectProviderOperation;
use Aws\Services\Iam\Operation\UntagPolicyOperation;
use Aws\Services\Iam\Operation\UntagRoleOperation;
use Aws\Services\Iam\Operation\UntagSAMLProviderOperation;
use Aws\Services\Iam\Operation\UntagServerCertificateOperation;
use Aws\Services\Iam\Operation\UntagUserOperation;
use Aws\Services\Iam\Operation\UntagWorkloadIdentityProviderOperation;
use Aws\Services\Iam\Operation\UntagWorkloadIdentityTemplateOperation;
use Aws\Services\Iam\Operation\UpdateAccessKeyOperation;
use Aws\Services\Iam\Operation\UpdateAccountPasswordPolicyOperation;
use Aws\Services\Iam\Operation\UpdateAssumeRolePolicyOperation;
use Aws\Services\Iam\Operation\UpdateDelegationRequestOperation;
use Aws\Services\Iam\Operation\UpdateGroupOperation;
use Aws\Services\Iam\Operation\UpdateLoginProfileOperation;
use Aws\Services\Iam\Operation\UpdateOpenIDConnectProviderOperation;
use Aws\Services\Iam\Operation\UpdateOpenIDConnectProviderThumbprintOperation;
use Aws\Services\Iam\Operation\UpdateRoleDescriptionOperation;
use Aws\Services\Iam\Operation\UpdateRoleOperation;
use Aws\Services\Iam\Operation\UpdateSAMLProviderOperation;
use Aws\Services\Iam\Operation\UpdateSSHPublicKeyOperation;
use Aws\Services\Iam\Operation\UpdateServerCertificateOperation;
use Aws\Services\Iam\Operation\UpdateServiceSpecificCredentialOperation;
use Aws\Services\Iam\Operation\UpdateSigningCertificateOperation;
use Aws\Services\Iam\Operation\UpdateUserOperation;
use Aws\Services\Iam\Operation\UpdateWorkloadIdentityProviderOutboundSignerOperation;
use Aws\Services\Iam\Operation\UploadSSHPublicKeyOperation;
use Aws\Services\Iam\Operation\UploadServerCertificateOperation;
use Aws\Services\Iam\Operation\UploadSigningCertificateOperation;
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
use Smithy\Client\Pagination\ItemPaginator;
use Smithy\Client\Pagination\Paginator;
use Smithy\Client\Plugin\PluginCollection;
use Smithy\Client\RequestOverrideConfig;
use Smithy\Client\Waiter\WaiterConfig;
use Smithy\Client\Waiter\WaiterFailureException;
use Smithy\Client\Waiter\WaiterResult;
use Smithy\Core\Unit;

/**
 * Client for the Iam service.
 *
 * Emitted by ClientGenerator. Every operation method is a thin
 * typed wrapper around AbstractAwsClient::executeOperation().
 * the pipeline, retry loop, endpoint resolver, signer, and
 * transport all live on the base class.
 *
 * Identity and Access Management Identity and Access Management (IAM) is a web service for securely controlling access
 * to Amazon Web Services services. With IAM, you can centrally manage users, security credentials such as access keys,
 * and permissions that control which Amazon Web Services resources users and applications can access. For more
 * information about IAM, see Identity and Access Management (IAM) and the Identity and Access Management User Guide.
 * Programmatic access to IAM We recommend that you use the Amazon Web Services SDKs to make programmatic API calls to
 * IAM. The Amazon Web Services SDKs consist of libraries and sample code for various programming languages and
 * platforms (for example, Java, Ruby, .NET, iOS, and Android). The SDKs provide a convenient way to create programmatic
 * access to IAM and Amazon Web Services. For example, the SDKs take care of tasks such as cryptographically signing
 * requests, managing errors, and retrying requests automatically. For more information, see Tools to build on Amazon
 * Web Services. Alternatively, you can also use the IAM Query API to make direct calls to the IAM service. For more
 * information about calling the IAM Query API, see Making query requests in the Identity and Access Management User
 * Guide. IAM supports GET and POST requests for all actions. That is, the API does not require you to use GET for some
 * actions and POST for others. However, GET requests are subject to the limitation size of a URL. Therefore, for
 * operations that require larger sizes, use a POST request. Signing requests Requests must be signed using an access
 * key ID and a secret access key. We strongly recommend that you do not use your Amazon Web Services account access key
 * ID and secret access key for everyday work with IAM. You can use the access key ID and secret access key for an IAM
 * user or you can use the Security Token Service to generate temporary security credentials and use those to sign
 * requests. To sign requests, we recommend that you use Signature Version 4. If you have an existing application that
 * uses Signature Version 2, you do not have to update it to use Signature Version 4. However, some operations now
 * require Signature Version 4. The documentation for operations that require version 4 indicate this requirement.
 * Additional resources Amazon Web Services security credentials. This topic provides general information about the
 * types of credentials used for accessing Amazon Web Services. IAM best practices. This topic presents a list of
 * suggestions for using the IAM service to help secure your Amazon Web Services resources. Signing Amazon Web Services
 * API requests. This set of topics walk you through the process of signing a request using an access key ID and secret
 * access key.
 */
final class IamClient extends AbstractAwsClient implements IamClientInterface
{
    public function __construct(
        AbstractAwsClientConfig $config,
        PluginCollection $plugins = new PluginCollection()
    )
    {
        parent::__construct(
            $config->withService(IamService::instance()),
            $plugins
        );
    }

    /**
     * Accepts a delegation request, granting the requested temporary access. Once the delegation request is accepted, it is
     * eligible to send the exchange token to the partner. The SendDelegationToken API has to be explicitly called to send
     * the delegation token. At the time of acceptance, IAM records the details and the state of the identity that called
     * this API. This is the identity that gets mapped to the delegated credential. An accepted request may be rejected
     * before the exchange token is sent to the partner.
     *
     * @throws ConcurrentModificationException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function acceptDelegationRequest(
        AcceptDelegationRequestRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            AcceptDelegationRequestOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Acquires an IAM role from the specified role template, creating the role if it does not already exist in the account.
     * The role takes its configuration—including its name, path, trust policy, inline and managed policies, permissions
     * boundary, tags, and maximum session duration—from the role template version that you specify. For more information
     * about roles, see IAM roles in the IAM User Guide. If the template version defines parameters, use the
     * ReplacementValues parameter to supply the values that the service substitutes into the role during creation.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws NameConflictException
     * @throws NoSuchEntityException
     * @throws RoleModifiedException
     * @throws RoleTemplateDisabledException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function acquireRole(
        AcquireRoleRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AcquireRoleResponse
    {
        /** @var AcquireRoleResponse */
        return $this->executeOperation(
            AcquireRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds a new client ID (also known as audience) to the list of client IDs already registered for the specified IAM
     * OpenID Connect (OIDC) provider resource. This operation is idempotent; it does not fail or return an error if you add
     * an existing client ID to the provider.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function addClientIDToOpenIDConnectProvider(
        AddClientIDToOpenIDConnectProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            AddClientIDToOpenIDConnectProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds the specified IAM role to the specified instance profile. An instance profile can contain only one role, and
     * this quota cannot be increased. You can remove the existing role and then add a different role to an instance
     * profile. You must then wait for the change to appear across all of Amazon Web Services because of eventual
     * consistency. To force the change, you must disassociate the instance profile and then associate the instance profile,
     * or you can stop your instance and then restart it. The caller of this operation must be granted the PassRole
     * permission on the IAM role by a permissions policy. When using the iam:AssociatedResourceArn condition in a policy to
     * restrict the PassRole IAM action, special considerations apply if the policy is intended to define access for the
     * AddRoleToInstanceProfile action. In this case, you cannot specify a Region or instance ID in the EC2 instance ARN.
     * The ARN value must be arn:aws:ec2:*:CallerAccountId:instance/*. Using any other ARN value may lead to unexpected
     * evaluation results. For more information about roles, see IAM roles in the IAM User Guide. For more information about
     * instance profiles, see Using instance profiles in the IAM User Guide.
     *
     * @throws EntityAlreadyExistsException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function addRoleToInstanceProfile(
        AddRoleToInstanceProfileRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            AddRoleToInstanceProfileOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds the specified user to the specified group.
     *
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function addUserToGroup(AddUserToGroupRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            AddUserToGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Associates a delegation request with the current identity. If the partner that created the delegation request has
     * specified the owner account during creation, only an identity from that owner account can call the
     * AssociateDelegationRequest API for the specified delegation request. Once the AssociateDelegationRequest API call is
     * successful, the ARN of the current calling identity will be stored as the ownerId of the request. If the partner that
     * created the delegation request has not specified the owner account during creation, any caller from any account can
     * call the AssociateDelegationRequest API for the delegation request. Once this API call is successful, the ARN of the
     * current calling identity will be stored as the ownerId and the Amazon Web Services account ID of the current calling
     * identity will be stored as the ownerAccount of the request. For more details, see Managing Permissions for Delegation
     * Requests.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function associateDelegationRequest(
        AssociateDelegationRequestRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            AssociateDelegationRequestOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches the specified managed policy to the specified IAM group. You use this operation to attach a managed policy
     * to a group. To embed an inline policy in a group, use PutGroupPolicy . As a best practice, you can validate your IAM
     * policies. To learn more, see Validating IAM policies in the IAM User Guide. For more information about policies, see
     * Managed policies and inline policies in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws PolicyNotAttachableException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function attachGroupPolicy(AttachGroupPolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            AttachGroupPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches the specified managed policy to the specified IAM role. When you attach a managed policy to a role, the
     * managed policy becomes part of the role's permission (access) policy. You cannot use a managed policy as the role's
     * trust policy. The role's trust policy is created at the same time as the role, using CreateRole . You can update a
     * role's trust policy using UpdateAssumerolePolicy . Use this operation to attach a managed policy to a role. To embed
     * an inline policy in a role, use PutRolePolicy . For more information about policies, see Managed policies and inline
     * policies in the IAM User Guide. As a best practice, you can validate your IAM policies. To learn more, see Validating
     * IAM policies in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws PolicyNotAttachableException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function attachRolePolicy(AttachRolePolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            AttachRolePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches the specified managed policy to the specified user. You use this operation to attach a managed policy to a
     * user. To embed an inline policy in a user, use PutUserPolicy . As a best practice, you can validate your IAM
     * policies. To learn more, see Validating IAM policies in the IAM User Guide. For more information about policies, see
     * Managed policies and inline policies in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws PolicyNotAttachableException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function attachUserPolicy(AttachUserPolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            AttachUserPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Changes the password of the IAM user who is calling this operation. This operation can be performed using the CLI,
     * the Amazon Web Services API, or the My Security Credentials page in the Amazon Web Services Management Console. The
     * Amazon Web Services account root user password is not affected by this operation. Use UpdateLoginProfile to use the
     * CLI, the Amazon Web Services API, or the Users page in the IAM console to change the password for any IAM user. For
     * more information about modifying passwords, see Managing passwords in the IAM User Guide.
     *
     * @throws EntityTemporarilyUnmodifiableException
     * @throws InvalidUserTypeException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws PasswordPolicyViolationException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function changePassword(ChangePasswordRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ChangePasswordOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new Amazon Web Services secret access key and corresponding Amazon Web Services access key ID for the
     * specified user. The default status for new keys is Active. If you do not specify a user name, IAM determines the user
     * name implicitly based on the Amazon Web Services access key ID signing the request. This operation works for access
     * keys under the Amazon Web Services account. Consequently, you can use this operation to manage Amazon Web Services
     * account root user credentials. This is true even if the Amazon Web Services account has no associated users. For
     * information about quotas on the number of keys you can create, see IAM and STS quotas in the IAM User Guide. To
     * ensure the security of your Amazon Web Services account, the secret access key is accessible only during key and user
     * creation. You must save the key (for example, in a text file) if you want to be able to access it again. If a secret
     * key is lost, you can delete the access keys for the associated user and then create new keys.
     *
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createAccessKey(
        ?CreateAccessKeyRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateAccessKeyResponse
    {
        /** @var CreateAccessKeyResponse */
        return $this->executeOperation(
            CreateAccessKeyOperation::instance(),
            $input ?? new CreateAccessKeyRequest(),
            $overrides
        );
    }

    /**
     * Creates an alias for your Amazon Web Services account. For information about using an Amazon Web Services account
     * alias, see Creating, deleting, and listing an Amazon Web Services account alias in the Amazon Web Services Sign-In
     * User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws LimitExceededException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createAccountAlias(CreateAccountAliasRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            CreateAccountAliasOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an IAM delegation request for temporary access delegation. This API is not available for general use. In
     * order to use this API, a caller first need to go through an onboarding process described in the partner onboarding
     * documentation.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createDelegationRequest(
        CreateDelegationRequestRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateDelegationRequestResponse
    {
        /** @var CreateDelegationRequestResponse */
        return $this->executeOperation(
            CreateDelegationRequestOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new group. For information about the number of groups you can create, see IAM and STS quotas in the IAM
     * User Guide.
     *
     * @throws EntityAlreadyExistsException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createGroup(
        CreateGroupRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateGroupResponse
    {
        /** @var CreateGroupResponse */
        return $this->executeOperation(
            CreateGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new instance profile. For information about instance profiles, see Using roles for applications on Amazon
     * EC2 in the IAM User Guide, and Instance profiles in the Amazon EC2 User Guide. For information about the number of
     * instance profiles you can create, see IAM object quotas in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createInstanceProfile(
        CreateInstanceProfileRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateInstanceProfileResponse
    {
        /** @var CreateInstanceProfileResponse */
        return $this->executeOperation(
            CreateInstanceProfileOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a password for the specified IAM user. A password allows an IAM user to access Amazon Web Services services
     * through the Amazon Web Services Management Console. You can use the CLI, the Amazon Web Services API, or the Users
     * page in the IAM console to create a password for any IAM user. Use ChangePassword to update your own existing
     * password in the My Security Credentials page in the Amazon Web Services Management Console. For more information
     * about managing passwords, see Managing passwords in the IAM User Guide.
     *
     * @throws EntityAlreadyExistsException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws PasswordPolicyViolationException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createLoginProfile(
        ?CreateLoginProfileRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateLoginProfileResponse
    {
        /** @var CreateLoginProfileResponse */
        return $this->executeOperation(
            CreateLoginProfileOperation::instance(),
            $input ?? new CreateLoginProfileRequest(),
            $overrides
        );
    }

    /**
     * Creates an IAM entity to describe an identity provider (IdP) that supports OpenID Connect (OIDC). The OIDC provider
     * that you create with this operation can be used as a principal in a role's trust policy. Such a policy establishes a
     * trust relationship between Amazon Web Services and the OIDC provider. If you are using an OIDC identity provider from
     * Google, Facebook, or Amazon Cognito, you don't need to create a separate IAM identity provider. These OIDC identity
     * providers are already built-in to Amazon Web Services and are available for your use. Instead, you can move directly
     * to creating new roles using your identity provider. To learn more, see Creating a role for web identity or OpenID
     * connect federation in the IAM User Guide. When you create the IAM OIDC provider, you specify the following: The URL
     * of the OIDC identity provider (IdP) to trust A list of client IDs (also known as audiences) that identify the
     * application or applications allowed to authenticate using the OIDC provider A list of tags that are attached to the
     * specified IAM OIDC provider A list of thumbprints of one or more server certificates that the IdP uses A trusted
     * identity propagation context provider that defines how the subject is derived and how keys from the provider's token
     * are mapped into trusted context keys. Specifying a context provider enables trusted identity propagation for the
     * provider. For more information, see ContextProvider. The ARN of an IAM Identity Center instance to associate with the
     * OIDC provider. If you specify an IAM Identity Center instance, you must also specify a context provider. You get the
     * URL, client IDs, and thumbprints from the OIDC IdP you want to use to access Amazon Web Services. Amazon Web Services
     * secures communication with OIDC identity providers (IdPs) using our library of trusted root certificate authorities
     * (CAs) to verify the JSON Web Key Set (JWKS) endpoint's TLS certificate. If your OIDC IdP relies on a certificate that
     * is not signed by one of these trusted CAs, only then we secure communication using the thumbprints set in the IdP's
     * configuration. The trust for the OIDC provider is derived from the IAM provider that this operation creates.
     * Therefore, it is best to limit access to the CreateOpenIDConnectProvider operation to highly privileged users. To
     * control who can configure trusted identity propagation on an OIDC provider, use the iam:EnableIdentityPropagation,
     * iam:EnableIdentityCenterAssociation, iam:RequestIdentityProviderIssuers, iam:ResourceIdentityProviderIssuers,
     * iam:RequestIdentityCenterInstanceArn, and iam:ResourceIdentityCenterInstanceArn condition keys in IAM policies. The
     * Request keys contain the values in the request. The Resource keys contain the values stored on the provider.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws OpenIdIdpCommunicationErrorException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createOpenIDConnectProvider(
        CreateOpenIDConnectProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateOpenIDConnectProviderResponse
    {
        /** @var CreateOpenIDConnectProviderResponse */
        return $this->executeOperation(
            CreateOpenIDConnectProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new managed policy for your Amazon Web Services account. This operation creates a policy version with a
     * version identifier of v1 and sets v1 as the policy's default version. For more information about policy versions, see
     * Versioning for managed policies in the IAM User Guide. As a best practice, you can validate your IAM policies. To
     * learn more, see Validating IAM policies in the IAM User Guide. For more information about managed policies in
     * general, see Managed policies and inline policies in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createPolicy(
        CreatePolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreatePolicyResponse
    {
        /** @var CreatePolicyResponse */
        return $this->executeOperation(
            CreatePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new version of the specified managed policy. To update a managed policy, you create a new policy version. A
     * managed policy can have up to five versions. If the policy has five versions, you must delete an existing version
     * using DeletePolicyVersion before you create a new version. Optionally, you can set the new version as the policy's
     * default version. The default version is the version that is in effect for the IAM users, groups, and roles to which
     * the policy is attached. For more information about managed policy versions, see Versioning for managed policies in
     * the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createPolicyVersion(
        CreatePolicyVersionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreatePolicyVersionResponse
    {
        /** @var CreatePolicyVersionResponse */
        return $this->executeOperation(
            CreatePolicyVersionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new role for your Amazon Web Services account. For more information about roles, see IAM roles in the IAM
     * User Guide. For information about quotas for role names and the number of roles you can create, see IAM and STS
     * quotas in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createRole(CreateRoleRequest $input, ?RequestOverrideConfig $overrides = null): CreateRoleResponse
    {
        /** @var CreateRoleResponse */
        return $this->executeOperation(
            CreateRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an IAM resource that describes an identity provider (IdP) that supports SAML 2.0. The SAML provider resource
     * that you create with this operation can be used as a principal in an IAM role's trust policy. Such a policy can
     * enable federated users who sign in using the SAML IdP to assume the role. You can create an IAM role that supports
     * Web-based single sign-on (SSO) to the Amazon Web Services Management Console or one that supports API access to
     * Amazon Web Services. When you create the SAML provider resource, you upload a SAML metadata document that you get
     * from your IdP. That document includes the issuer's name, expiration information, and keys that can be used to
     * validate the SAML authentication response (assertions) that the IdP sends. You must generate the metadata document
     * using the identity management software that is used as your organization's IdP. This operation requires Signature
     * Version 4. For more information, see Enabling SAML 2.0 federated users to access the Amazon Web Services Management
     * Console and About SAML 2.0-based federation in the IAM User Guide. To control who can configure trusted identity
     * propagation on a SAML provider, use the iam:EnableIdentityPropagation, iam:EnableIdentityCenterAssociation,
     * iam:RequestIdentityProviderIssuers, iam:ResourceIdentityProviderIssuers, iam:RequestIdentityCenterInstanceArn, and
     * iam:ResourceIdentityCenterInstanceArn condition keys in IAM policies. The Request keys contain the values in the
     * request. The Resource keys contain the values stored on the provider.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createSAMLProvider(
        CreateSAMLProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateSAMLProviderResponse
    {
        /** @var CreateSAMLProviderResponse */
        return $this->executeOperation(
            CreateSAMLProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an IAM role that is linked to a specific Amazon Web Services service. The service controls the attached
     * policies and when the role can be deleted. This helps ensure that the service is not broken by an unexpectedly
     * changed or deleted role, which could put your Amazon Web Services resources into an unknown state. Allowing the
     * service to control the role helps improve service stability and proper cleanup when a service and its role are no
     * longer needed. For more information, see Using service-linked roles in the IAM User Guide. To attach a policy to this
     * service-linked role, you must make the request using the Amazon Web Services service that depends on this role.
     *
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createServiceLinkedRole(
        CreateServiceLinkedRoleRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateServiceLinkedRoleResponse
    {
        /** @var CreateServiceLinkedRoleResponse */
        return $this->executeOperation(
            CreateServiceLinkedRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Generates a set of credentials consisting of a user name and password that can be used to access the service
     * specified in the request. These credentials are generated by IAM, and can be used only for the specified service. You
     * can have a maximum of two sets of service-specific credentials for each supported service per user. You can reset the
     * password to a new service-generated value by calling ResetServiceSpecificCredential. For more information about using
     * service-specific credentials to authenticate to an Amazon Web Services service, refer to the following docs: For
     * service-specific credentials with CodeCommit, refer to IAM credentials for CodeCommit: Git credentials, SSH keys, and
     * Amazon Web Services access keys in the IAM User Guide. For service-specific credentials with Amazon Keyspaces (for
     * Apache Cassandra), refer to Use IAM with Amazon Keyspaces (for Apache Cassandra) in the IAM User Guide. For services
     * that support long-term API keys, refer to API keys for Amazon Web Services services in the IAM User Guide.
     *
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceNotSupportedException
     * @throws IamException
     */
    public function createServiceSpecificCredential(
        CreateServiceSpecificCredentialRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateServiceSpecificCredentialResponse
    {
        /** @var CreateServiceSpecificCredentialResponse */
        return $this->executeOperation(
            CreateServiceSpecificCredentialOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new IAM user for your Amazon Web Services account. For information about quotas for the number of IAM users
     * you can create, see IAM and STS quotas in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createUser(CreateUserRequest $input, ?RequestOverrideConfig $overrides = null): CreateUserResponse
    {
        /** @var CreateUserResponse */
        return $this->executeOperation(
            CreateUserOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a new virtual MFA device for the Amazon Web Services account. After creating the virtual MFA, use
     * EnableMFADevice to attach the MFA device to an IAM user. For more information about creating and working with virtual
     * MFA devices, see Using a virtual MFA device in the IAM User Guide. For information about the maximum number of MFA
     * devices you can create, see IAM and STS quotas in the IAM User Guide. The seed information contained in the QR code
     * and the Base32 string should be treated like any other secret access information. In other words, protect the seed
     * information as you would your Amazon Web Services access keys or your passwords. After you provision your virtual
     * device, you should ensure that the information is destroyed following secure procedures.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createVirtualMFADevice(
        CreateVirtualMFADeviceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateVirtualMFADeviceResponse
    {
        /** @var CreateVirtualMFADeviceResponse */
        return $this->executeOperation(
            CreateVirtualMFADeviceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a workload identity provider in your account or in your organization, according to ResourceScope. A provider
     * is the issuer and the trust boundary for every workload identifier minted under it. The provider's name must be
     * unique within the collection it is created in. A name conflict returns EntityAlreadyExistsException. IAM creates one
     * JSON Web Token (JWT) outbound signer for each supported signing algorithm along with the provider.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createWorkloadIdentityProvider(
        CreateWorkloadIdentityProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateWorkloadIdentityProviderResponse
    {
        /** @var CreateWorkloadIdentityProviderResponse */
        return $this->executeOperation(
            CreateWorkloadIdentityProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches an Amazon Web Services Private CA certificate authority to a workload identity provider as an X.509 outbound
     * signer, in a slot that is empty. An outbound signer is the signing authority a provider uses to issue credentials of
     * one format. It belongs to its provider and has no ARN of its own. IAM groups X.509 signers into slots by key
     * algorithm. For an organization-scoped provider, only the organization's management account or a delegated
     * administrator can call this operation. The new signer starts in IN_TRANSITION and begins signing after
     * SigningDelayInHours. Until then, the provider issues no X.509 credentials from it. To see the new signer and its
     * StartSigningTime, call GetWorkloadIdentityProvider or ListWorkloadIdentityProviderOutboundSigners. If the slot for
     * the certificate authority's key algorithm already holds any signer, the request fails with
     * EntityAlreadyExistsException. That includes a signer that is disabled, VALIDATING or INACTIVE. To replace the
     * authority in a slot, use UpdateWorkloadIdentityProviderOutboundSigner. To free the slot, use
     * DeleteWorkloadIdentityProviderOutboundSigner. The certificate authority must meet all of the following requirements,
     * and a certificate authority that fails any of them returns InvalidInputException: It is in the US East (N. Virginia)
     * Amazon Web Services Region, us-east-1. Its status is ACTIVE. Its type is ROOT or SUBORDINATE. A subordinate
     * certificate authority must chain up to a root certificate authority, which is the certificate IAM publishes as the
     * trust anchor. Its key algorithm is one of EC_prime256v1, EC_secp384r1, EC_secp521r1, RSA_2048, RSA_3072 or RSA_4096.
     * ML-DSA and SM2 keys are not supported. It is a service-affiliated certificate authority created for use with IAM
     * Workload Identity, with a UsageMode of SERVICE_AFFILIATED and a service affiliation code of IAM_WORKLOAD_IDENTITY.
     * IAM chooses the signature algorithm from the certificate authority's key algorithm rather than from the certificate
     * authority's configured signing algorithm: EC_prime256v1 signs with ECDSA_SHA_256. EC_secp384r1 signs with
     * ECDSA_SHA_384. EC_secp521r1 signs with ECDSA_SHA_512. RSA_2048 signs with RSASSA_PKCS1_V1_5_SHA_256. RSA_3072 and
     * RSA_4096 sign with RSASSA_PKCS1_V1_5_SHA_384. IAM calls Amazon Web Services Private CA with your credentials, so you
     * need the acm-pca permissions on the certificate authority. If the certificate authority is in another account, that
     * certificate authority's resource policy must grant them too.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createWorkloadIdentityProviderOutboundSigner(
        CreateWorkloadIdentityProviderOutboundSignerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateWorkloadIdentityProviderOutboundSignerResponse
    {
        /** @var CreateWorkloadIdentityProviderOutboundSignerResponse */
        return $this->executeOperation(
            CreateWorkloadIdentityProviderOutboundSignerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a workload identity template under a workload identity provider. The operation accepts two mutually exclusive
     * modes, and the member you supply decides which one you are in. TemplateDefinition puts the request in template
     * definition mode, and PathPattern puts it in direct authoring mode. Use template definition mode when a service-owned
     * definition already covers the workload you are onboarding. IAM then renders the pattern and the attestation policy
     * for you, so there is less to get wrong. Use direct authoring mode when no definition covers your case, or when you
     * need a pattern or an attestation policy that the available definitions do not offer. Template definition mode – You
     * name a service-owned definition through TemplateDefinition and supply only the values that definition leaves open.
     * WorkloadIdentityTemplateDefinitionType carries which values a given definition leaves open and the name it gives each
     * one. IAM renders PathPattern and AttestationPolicy from the definition, so you author neither. In this mode, Tags is
     * the only other request parameter you can supply. Direct authoring mode – You must supply Name,
     * WorkloadIdentityProviderArn and PathPattern yourself, and you can supply Description, PathPrefix, AttestationPolicy
     * and Tags. Because the two modes make different members mandatory, no member of this request is unconditionally
     * required, and every parameter below therefore reads Required: No. The per-mode rules are what govern.
     * TemplateDefinition is required in template definition mode and forbidden in direct authoring mode. Name,
     * WorkloadIdentityProviderArn and PathPattern are required in direct authoring mode and forbidden in template
     * definition mode, where IAM renders all three from the definition. AttestationPolicy is optional on this operation. A
     * policy supplied here is equivalent to one supplied later by PutWorkloadIdentityTemplateAttestationPolicy, and a
     * template created without one admits nothing until a policy is set.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function createWorkloadIdentityTemplate(
        ?CreateWorkloadIdentityTemplateRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): CreateWorkloadIdentityTemplateResponse
    {
        /** @var CreateWorkloadIdentityTemplateResponse */
        return $this->executeOperation(
            CreateWorkloadIdentityTemplateOperation::instance(),
            $input ?? new CreateWorkloadIdentityTemplateRequest(),
            $overrides
        );
    }

    /**
     * Deactivates the specified MFA device and removes it from association with the user name for which it was originally
     * enabled. For more information about creating and working with virtual MFA devices, see Enabling a virtual
     * multi-factor authentication (MFA) device in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws EntityTemporarilyUnmodifiableException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deactivateMFADevice(
        DeactivateMFADeviceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeactivateMFADeviceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the access key pair associated with the specified IAM user. If you do not specify a user name, IAM determines
     * the user name implicitly based on the Amazon Web Services access key ID signing the request. This operation works for
     * access keys under the Amazon Web Services account. Consequently, you can use this operation to manage Amazon Web
     * Services account root user credentials even if the Amazon Web Services account has no associated users.
     *
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteAccessKey(DeleteAccessKeyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteAccessKeyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified Amazon Web Services account alias. For information about using an Amazon Web Services account
     * alias, see Creating, deleting, and listing an Amazon Web Services account alias in the Amazon Web Services Sign-In
     * User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteAccountAlias(DeleteAccountAliasRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteAccountAliasOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the password policy for the Amazon Web Services account. There are no parameters.
     *
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteAccountPasswordPolicy(?Unit $input = null, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteAccountPasswordPolicyOperation::instance(),
            $input ?? new Unit(),
            $overrides
        );
    }

    /**
     * Deletes the specified IAM group. The group must not contain any users or have any attached policies.
     *
     * @throws DeleteConflictException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteGroup(DeleteGroupRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified inline policy that is embedded in the specified IAM group. A group can also have managed
     * policies attached to it. To detach a managed policy from a group, use DetachGroupPolicy. For more information about
     * policies, refer to Managed policies and inline policies in the IAM User Guide.
     *
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteGroupPolicy(DeleteGroupPolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteGroupPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified instance profile. The instance profile must not have an associated role. Make sure that you do
     * not have any Amazon EC2 instances running with the instance profile you are about to delete. Deleting a role or
     * instance profile that is associated with a running instance will break any applications running on the instance. For
     * more information about instance profiles, see Using instance profiles in the IAM User Guide.
     *
     * @throws DeleteConflictException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteInstanceProfile(
        DeleteInstanceProfileRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteInstanceProfileOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the password for the specified IAM user or root user, For more information, see Managing passwords for IAM
     * users. You can use the CLI, the Amazon Web Services API, or the Users page in the IAM console to delete a password
     * for any IAM user. You can use ChangePassword to update, but not delete, your own password in the My Security
     * Credentials page in the Amazon Web Services Management Console. Deleting a user's password does not prevent a user
     * from accessing Amazon Web Services through the command line interface or the API. To prevent all user access, you
     * must also either make any access keys inactive or delete them. For more information about making keys inactive or
     * deleting them, see UpdateAccessKey and DeleteAccessKey.
     *
     * @throws EntityTemporarilyUnmodifiableException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteLoginProfile(
        ?DeleteLoginProfileRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteLoginProfileOperation::instance(),
            $input ?? new DeleteLoginProfileRequest(),
            $overrides
        );
    }

    /**
     * Deletes an OpenID Connect identity provider (IdP) resource object in IAM. Deleting the provider also deletes its
     * trusted identity propagation context provider and removes any IAM Identity Center instance association. Deleting an
     * IAM OIDC provider resource does not update any roles that reference the provider as a principal in their trust
     * policies. Any attempt to assume a role that references a deleted provider fails.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteOpenIDConnectProvider(
        DeleteOpenIDConnectProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteOpenIDConnectProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified managed policy. Before you can delete a managed policy, you must first detach the policy from
     * all users, groups, and roles that it is attached to. In addition, you must delete all the policy's versions. The
     * following steps describe the process for deleting a managed policy: Detach the policy from all users, groups, and
     * roles that the policy is attached to, using DetachUserPolicy, DetachGroupPolicy, or DetachRolePolicy. To list all the
     * users, groups, and roles that a policy is attached to, use ListEntitiesForPolicy. Delete all versions of the policy
     * using DeletePolicyVersion. To list the policy's versions, use ListPolicyVersions. You cannot use DeletePolicyVersion
     * to delete the version that is marked as the default version. You delete the policy's default version in the next step
     * of the process. Delete the policy (this automatically deletes the policy's default version) using this operation. For
     * information about managed policies, see Managed policies and inline policies in the IAM User Guide.
     *
     * @throws DeleteConflictException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deletePolicy(DeletePolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeletePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified version from the specified managed policy. You cannot delete the default version from a policy
     * using this operation. To delete the default version from a policy, use DeletePolicy. To find out which version of a
     * policy is marked as the default version, use ListPolicyVersions. For information about versions for managed policies,
     * see Versioning for managed policies in the IAM User Guide.
     *
     * @throws DeleteConflictException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deletePolicyVersion(
        DeletePolicyVersionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeletePolicyVersionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified role. Unlike the Amazon Web Services Management Console, when you delete a role
     * programmatically, you must delete the items attached to the role manually, or the deletion fails. For more
     * information, see Deleting an IAM role. Before attempting to delete a role, remove the following attached items:
     * Inline policies (DeleteRolePolicy) Attached managed policies (DetachRolePolicy) Instance profile
     * (RemoveRoleFromInstanceProfile) Optional – Delete instance profile after detaching from role for resource clean up
     * (DeleteInstanceProfile) Make sure that you do not have any Amazon EC2 instances running with the role you are about
     * to delete. Deleting a role or instance profile that is associated with a running instance will break any applications
     * running on the instance.
     *
     * @throws ConcurrentModificationException
     * @throws DeleteConflictException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function deleteRole(DeleteRoleRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the permissions boundary for the specified IAM role. You cannot set the boundary for a service-linked role.
     * Deleting the permissions boundary for a role might increase its permissions. For example, it might allow anyone who
     * assumes the role to perform all the actions granted in its permissions policies.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function deleteRolePermissionsBoundary(
        DeleteRolePermissionsBoundaryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteRolePermissionsBoundaryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified inline policy that is embedded in the specified IAM role. A role can also have managed policies
     * attached to it. To detach a managed policy from a role, use DetachRolePolicy. For more information about policies,
     * refer to Managed policies and inline policies in the IAM User Guide.
     *
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function deleteRolePolicy(DeleteRolePolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteRolePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a SAML provider resource in IAM. Deleting the provider resource from IAM does not update any roles that
     * reference the SAML provider resource's ARN as a principal in their trust policies. Any attempt to assume a role that
     * references a non-existent provider resource ARN fails. This operation requires Signature Version 4.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteSAMLProvider(DeleteSAMLProviderRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteSAMLProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified SSH public key. The SSH public key deleted by this operation is used only for authenticating
     * the associated IAM user to an CodeCommit repository. For more information about using SSH keys to authenticate to an
     * CodeCommit repository, see Set up CodeCommit for SSH connections in the CodeCommit User Guide.
     *
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function deleteSSHPublicKey(DeleteSSHPublicKeyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteSSHPublicKeyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified server certificate. For more information about working with server certificates, see Working
     * with server certificates in the IAM User Guide. This topic also includes a list of Amazon Web Services services that
     * can use the server certificates that you manage with IAM. If you are using a server certificate with Elastic Load
     * Balancing, deleting the certificate could have implications for your application. If Elastic Load Balancing doesn't
     * detect the deletion of bound certificates, it may continue to use the certificates. This could cause Elastic Load
     * Balancing to stop accepting traffic. We recommend that you remove the reference to the certificate from Elastic Load
     * Balancing before using this command to delete the certificate. For more information, see DeleteLoadBalancerListeners
     * in the Elastic Load Balancing API Reference.
     *
     * @throws DeleteConflictException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteServerCertificate(
        DeleteServerCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteServerCertificateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Submits a service-linked role deletion request and returns a DeletionTaskId, which you can use to check the status of
     * the deletion. Before you call this operation, confirm that the role has no active sessions and that any resources
     * used by the role in the linked service are deleted. If you call this operation more than once for the same
     * service-linked role and an earlier deletion task is not complete, then the DeletionTaskId of the earlier request is
     * returned. If you submit a deletion request for a service-linked role whose linked service is still accessing a
     * resource, then the deletion task fails. If it fails, the GetServiceLinkedRoleDeletionStatus operation returns the
     * reason for the failure, usually including the resources that must be deleted. To delete the service-linked role, you
     * must first remove those resources from the linked service and then submit the deletion request again. Resources are
     * specific to the service that is linked to the role. For more information about removing resources from a service, see
     * the Amazon Web Services documentation for your service. For more information about service-linked roles, see Roles
     * terms and concepts: Amazon Web Services service-linked role in the IAM User Guide.
     *
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteServiceLinkedRole(
        DeleteServiceLinkedRoleRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteServiceLinkedRoleResponse
    {
        /** @var DeleteServiceLinkedRoleResponse */
        return $this->executeOperation(
            DeleteServiceLinkedRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified service-specific credential.
     *
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function deleteServiceSpecificCredential(
        DeleteServiceSpecificCredentialRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteServiceSpecificCredentialOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a signing certificate associated with the specified IAM user. If you do not specify a user name, IAM
     * determines the user name implicitly based on the Amazon Web Services access key ID signing the request. This
     * operation works for access keys under the Amazon Web Services account. Consequently, you can use this operation to
     * manage Amazon Web Services account root user credentials even if the Amazon Web Services account has no associated
     * IAM users.
     *
     * @throws ConcurrentModificationException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteSigningCertificate(
        DeleteSigningCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteSigningCertificateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified IAM user. Unlike the Amazon Web Services Management Console, when you delete a user
     * programmatically, you must delete the items attached to the user manually, or the deletion fails. For more
     * information, see Deleting an IAM user. Before attempting to delete a user, remove the following items: Password
     * (DeleteLoginProfile) Access keys (DeleteAccessKey) Signing certificate (DeleteSigningCertificate) SSH public key
     * (DeleteSSHPublicKey) Git credentials (DeleteServiceSpecificCredential) Multi-factor authentication (MFA) device
     * (DeactivateMFADevice, DeleteVirtualMFADevice) Inline policies (DeleteUserPolicy) Attached managed policies
     * (DetachUserPolicy) Group memberships (RemoveUserFromGroup)
     *
     * @throws ConcurrentModificationException
     * @throws DeleteConflictException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteUser(DeleteUserRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteUserOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the permissions boundary for the specified IAM user. Deleting the permissions boundary for a user might
     * increase its permissions by allowing the user to perform all the actions granted in its permissions policies.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteUserPermissionsBoundary(
        DeleteUserPermissionsBoundaryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteUserPermissionsBoundaryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the specified inline policy that is embedded in the specified IAM user. A user can also have managed policies
     * attached to it. To detach a managed policy from a user, use DetachUserPolicy. For more information about policies,
     * refer to Managed policies and inline policies in the IAM User Guide.
     *
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteUserPolicy(DeleteUserPolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteUserPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a virtual MFA device. You must deactivate a user's virtual MFA device before you can delete it. For
     * information about deactivating MFA devices, see DeactivateMFADevice.
     *
     * @throws ConcurrentModificationException
     * @throws DeleteConflictException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteVirtualMFADevice(
        DeleteVirtualMFADeviceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteVirtualMFADeviceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a workload identity provider. The provider must be empty first. A workload identity template that still
     * references it causes DeleteConflictException. Delete every X.509 outbound signer on the provider before you delete
     * the provider itself. A provider that does not exist returns NoSuchEntityException rather than success, so a
     * mis-addressed ARN cannot read as a completed delete. The response carries a DeletionTaskId, a unique token that
     * expires 24 hours after the call. Pass it to GetWorkloadIdentityProviderDeletionStatus to read the status of the
     * deletion.
     *
     * @throws ConcurrentModificationException
     * @throws DeleteConflictException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteWorkloadIdentityProvider(
        DeleteWorkloadIdentityProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteWorkloadIdentityProviderResponse
    {
        /** @var DeleteWorkloadIdentityProviderResponse */
        return $this->executeOperation(
            DeleteWorkloadIdentityProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Permanently removes one X.509 outbound signer entry from a workload identity provider. The provider stops signing
     * with that entry's certificate authority, and IAM stops publishing the entry's trust material. The certificate
     * authority itself is not deleted. For an organization-scoped provider, only the organization's management account or a
     * delegated administrator can call this operation. Credentials issued by a deleted signer can no longer be verified. To
     * stop signing while keeping existing credentials verifiable, use DisableWorkloadIdentityProviderOutboundSigner and
     * wait until the signer is INACTIVE before you delete it. You can delete a VALIDATING or an INACTIVE entry. IAM rejects
     * an ACTIVE or an IN_TRANSITION entry with InvalidInputException, so disable the signer first. You identify the entry
     * by its certificate authority, through the identifier and the account. IAM removes only that entry, even if the slot
     * holds others. After you delete the last entry in a slot, CreateWorkloadIdentityProviderOutboundSigner can fill the
     * slot again. IAM releases the association in Amazon Web Services Private CA using your credentials. If Amazon Web
     * Services Private CA refuses to release the association, IAM removes nothing. If Amazon Web Services Private CA
     * reports that the association is already gone, the deletion goes ahead. In neither case is the certificate authority
     * or its certificate deleted. The certificate authority remains in Amazon Web Services Private CA in your account, and
     * deleting it there is a separate action that you take yourself. Delete every X.509 outbound signer on a provider
     * before you delete the provider itself.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteWorkloadIdentityProviderOutboundSigner(
        DeleteWorkloadIdentityProviderOutboundSignerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteWorkloadIdentityProviderOutboundSignerResponse
    {
        /** @var DeleteWorkloadIdentityProviderOutboundSignerResponse */
        return $this->executeOperation(
            DeleteWorkloadIdentityProviderOutboundSignerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the resource policy from a workload identity provider and leaves the provider in place. Removing the policy
     * while member accounts hold records bound to this provider leaves those members unable to delete their own records,
     * because DeleteWorkloadIdentityTemplate requires iam:DisassociateWorkloadIdentityTemplate permission on the provider.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteWorkloadIdentityProviderResourcePolicy(
        DeleteWorkloadIdentityProviderResourcePolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteWorkloadIdentityProviderResourcePolicyResponse
    {
        /** @var DeleteWorkloadIdentityProviderResourcePolicyResponse */
        return $this->executeOperation(
            DeleteWorkloadIdentityProviderResourcePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a workload identity template, addressed by its own ARN. A template that does not exist returns
     * NoSuchEntityException rather than success, so a mis-addressed ARN cannot read as a completed delete.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteWorkloadIdentityTemplate(
        DeleteWorkloadIdentityTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteWorkloadIdentityTemplateResponse
    {
        /** @var DeleteWorkloadIdentityTemplateResponse */
        return $this->executeOperation(
            DeleteWorkloadIdentityTemplateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes a workload identity template's attestation policy and leaves the template itself in place. The template
     * admits nothing until a policy is set again. A template that holds no policy returns NoSuchEntityException rather than
     * success.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function deleteWorkloadIdentityTemplateAttestationPolicy(
        DeleteWorkloadIdentityTemplateAttestationPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteWorkloadIdentityTemplateAttestationPolicyResponse
    {
        /** @var DeleteWorkloadIdentityTemplateAttestationPolicyResponse */
        return $this->executeOperation(
            DeleteWorkloadIdentityTemplateAttestationPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified managed policy from the specified IAM group. A group can also have inline policies embedded
     * with it. To delete an inline policy, use DeleteGroupPolicy. For information about policies, see Managed policies and
     * inline policies in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function detachGroupPolicy(DetachGroupPolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DetachGroupPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified managed policy from the specified role. A role can also have inline policies embedded with it.
     * To delete an inline policy, use DeleteRolePolicy. For information about policies, see Managed policies and inline
     * policies in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function detachRolePolicy(DetachRolePolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DetachRolePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified managed policy from the specified user. A user can also have inline policies embedded with it.
     * To delete an inline policy, use DeleteUserPolicy. For information about policies, see Managed policies and inline
     * policies in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function detachUserPolicy(DetachUserPolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DetachUserPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Disables your organization's ability to create organization-level resources. An organization-level resource is an IAM
     * resource that your organization owns instead of an individual Amazon Web Services account owning it. After you
     * disable this capability, your organization returns to its default state and cannot create organization-level
     * resources until the management account enables the capability again. The organization-level resources that this
     * capability governs include workload identity providers and workload identity templates that you create with a
     * ResourceScope of ORGANIZATION. Delete your organization's organization-level resources before you call this
     * operation. If any organization-level resource still exists, IAM rejects the request with
     * OrganizationLevelResourcesExistException. To delete an organization-scoped workload identity provider or workload
     * identity template, see DeleteWorkloadIdentityProvider and DeleteWorkloadIdentityTemplate. This operation acts on the
     * organization that the calling account belongs to. Only the management account of that organization can call this
     * operation. A delegated administrator for IAM cannot call it.
     *
     * @throws CallerIsNotManagementAccountException
     * @throws OrganizationLevelResourcesExistException
     * @throws OrganizationNotFoundException
     * @throws OrganizationNotInAllFeaturesModeException
     * @throws ServiceAccessNotEnabledException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function disableOrganizationLevelResources(
        ?DisableOrganizationLevelResourcesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableOrganizationLevelResourcesResponse
    {
        /** @var DisableOrganizationLevelResourcesResponse */
        return $this->executeOperation(
            DisableOrganizationLevelResourcesOperation::instance(),
            $input ?? new DisableOrganizationLevelResourcesRequest(),
            $overrides
        );
    }

    /**
     * Disables the management of privileged root user credentials across member accounts in your organization. When you
     * disable this feature, the management account and the delegated administrator for IAM can no longer manage root user
     * credentials for member accounts in your organization.
     *
     * @throws AccountNotManagementOrDelegatedAdministratorException
     * @throws OrganizationNotFoundException
     * @throws OrganizationNotInAllFeaturesModeException
     * @throws ServiceAccessNotEnabledException
     * @throws IamException
     */
    public function disableOrganizationsRootCredentialsManagement(
        ?DisableOrganizationsRootCredentialsManagementRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableOrganizationsRootCredentialsManagementResponse
    {
        /** @var DisableOrganizationsRootCredentialsManagementResponse */
        return $this->executeOperation(
            DisableOrganizationsRootCredentialsManagementOperation::instance(),
            $input ?? new DisableOrganizationsRootCredentialsManagementRequest(),
            $overrides
        );
    }

    /**
     * Disables root user sessions for privileged tasks across member accounts in your organization. When you disable this
     * feature, the management account and the delegated administrator for IAM can no longer perform privileged tasks on
     * member accounts in your organization.
     *
     * @throws AccountNotManagementOrDelegatedAdministratorException
     * @throws OrganizationNotFoundException
     * @throws OrganizationNotInAllFeaturesModeException
     * @throws ServiceAccessNotEnabledException
     * @throws IamException
     */
    public function disableOrganizationsRootSessions(
        ?DisableOrganizationsRootSessionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): DisableOrganizationsRootSessionsResponse
    {
        /** @var DisableOrganizationsRootSessionsResponse */
        return $this->executeOperation(
            DisableOrganizationsRootSessionsOperation::instance(),
            $input ?? new DisableOrganizationsRootSessionsRequest(),
            $overrides
        );
    }

    /**
     * Disables the outbound identity federation feature for your Amazon Web Services account. When disabled, IAM principals
     * in the account cannot use the GetWebIdentityToken API to obtain JSON Web Tokens (JWTs) for authentication with
     * external services. This operation does not affect tokens that were issued before the feature was disabled.
     *
     * @throws FeatureDisabledException
     * @throws IamException
     */
    public function disableOutboundWebIdentityFederation(
        ?Unit $input = null,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DisableOutboundWebIdentityFederationOperation::instance(),
            $input ?? new Unit(),
            $overrides
        );
    }

    /**
     * Immediately stops a workload identity provider from issuing X.509 credentials. For an organization-scoped provider,
     * only the organization's management account or a delegated administrator can call this operation. It stops every X.509
     * signer that is signing or waiting to sign – That includes both halves of a rotation in progress, across all slots.
     * A signing entry gets an EndSigningTime of now, and an entry still in IN_TRANSITION stops before it ever signs. It
     * keeps trust material published for 12 hours – Every stopped entry gets a DiscoveryExpirationTime of now plus 12
     * hours, so credentials it already issued keep verifying. Stopped entries become VALIDATING, then INACTIVE after 12
     * hours. It removes nothing – IAM keeps the certificate authority associations and the signer configuration, so
     * EnableWorkloadIdentityProviderOutboundSigner can resume signing. It is idempotent – Calling it again while a signer
     * is still VALIDATING succeeds and changes nothing.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function disableWorkloadIdentityProviderOutboundSigner(
        DisableWorkloadIdentityProviderOutboundSignerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisableWorkloadIdentityProviderOutboundSignerResponse
    {
        /** @var DisableWorkloadIdentityProviderOutboundSignerResponse */
        return $this->executeOperation(
            DisableWorkloadIdentityProviderOutboundSignerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables the specified MFA device and associates it with the specified IAM user. When enabled, the MFA device is
     * required for every subsequent login by the IAM user associated with the device.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws EntityTemporarilyUnmodifiableException
     * @throws InvalidAuthenticationCodeException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function enableMFADevice(EnableMFADeviceRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            EnableMFADeviceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Enables your organization to create organization-level resources. An organization-level resource is an IAM resource
     * that your organization owns instead of an individual Amazon Web Services account owning it. Creating
     * organization-level resources is an opt-in capability. Your organization cannot create organization-level resources
     * until the management account enables the capability by calling this operation. The organization-level resources that
     * this capability governs include workload identity providers and workload identity templates that you create with a
     * ResourceScope of ORGANIZATION. For more information, see CreateWorkloadIdentityProvider and
     * CreateWorkloadIdentityTemplate. This operation acts on the organization that the calling account belongs to. Only the
     * management account of that organization can call this operation. A delegated administrator for IAM cannot call it.
     * Before you call this operation, your organization must be configured with the following settings: You must manage
     * your Amazon Web Services accounts in Organizations. Your organization must have All features enabled. For more
     * information, see Available feature sets in the Organizations User Guide. Enable trusted access for Identity and
     * Access Management in Organizations. For details, see IAM and Organizations in the Organizations User Guide.
     *
     * @throws CallerIsNotManagementAccountException
     * @throws OrganizationNotFoundException
     * @throws OrganizationNotInAllFeaturesModeException
     * @throws ServiceAccessNotEnabledException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function enableOrganizationLevelResources(
        ?EnableOrganizationLevelResourcesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): EnableOrganizationLevelResourcesResponse
    {
        /** @var EnableOrganizationLevelResourcesResponse */
        return $this->executeOperation(
            EnableOrganizationLevelResourcesOperation::instance(),
            $input ?? new EnableOrganizationLevelResourcesRequest(),
            $overrides
        );
    }

    /**
     * Enables the management of privileged root user credentials across member accounts in your organization. When you
     * enable root credentials management for centralized root access, the management account and the delegated
     * administrator for IAM can manage root user credentials for member accounts in your organization. Before you enable
     * centralized root access, you must have an account configured with the following settings: You must manage your Amazon
     * Web Services accounts in Organizations. Enable trusted access for Identity and Access Management in Organizations.
     * For details, see IAM and Organizations in the Organizations User Guide.
     *
     * @throws AccountNotManagementOrDelegatedAdministratorException
     * @throws CallerIsNotManagementAccountException
     * @throws OrganizationNotFoundException
     * @throws OrganizationNotInAllFeaturesModeException
     * @throws ServiceAccessNotEnabledException
     * @throws IamException
     */
    public function enableOrganizationsRootCredentialsManagement(
        ?EnableOrganizationsRootCredentialsManagementRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): EnableOrganizationsRootCredentialsManagementResponse
    {
        /** @var EnableOrganizationsRootCredentialsManagementResponse */
        return $this->executeOperation(
            EnableOrganizationsRootCredentialsManagementOperation::instance(),
            $input ?? new EnableOrganizationsRootCredentialsManagementRequest(),
            $overrides
        );
    }

    /**
     * Allows the management account or delegated administrator to perform privileged tasks on member accounts in your
     * organization. For more information, see Centrally manage root access for member accounts in the Identity and Access
     * Management User Guide. Before you enable this feature, you must have an account configured with the following
     * settings: You must manage your Amazon Web Services accounts in Organizations. Enable trusted access for Identity and
     * Access Management in Organizations. For details, see IAM and Organizations in the Organizations User Guide.
     *
     * @throws AccountNotManagementOrDelegatedAdministratorException
     * @throws CallerIsNotManagementAccountException
     * @throws OrganizationNotFoundException
     * @throws OrganizationNotInAllFeaturesModeException
     * @throws ServiceAccessNotEnabledException
     * @throws IamException
     */
    public function enableOrganizationsRootSessions(
        ?EnableOrganizationsRootSessionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): EnableOrganizationsRootSessionsResponse
    {
        /** @var EnableOrganizationsRootSessionsResponse */
        return $this->executeOperation(
            EnableOrganizationsRootSessionsOperation::instance(),
            $input ?? new EnableOrganizationsRootSessionsRequest(),
            $overrides
        );
    }

    /**
     * Enables the outbound identity federation feature for your Amazon Web Services account. When enabled, IAM principals
     * in your account can use the GetWebIdentityToken API to obtain JSON Web Tokens (JWTs) for secure authentication with
     * external services. This operation also generates a unique issuer URL for your Amazon Web Services account.
     *
     * @throws FeatureEnabledException
     * @throws IamException
     */
    public function enableOutboundWebIdentityFederation(
        ?Unit $input = null,
        ?RequestOverrideConfig $overrides = null
    ): EnableOutboundWebIdentityFederationResponse
    {
        /** @var EnableOutboundWebIdentityFederationResponse */
        return $this->executeOperation(
            EnableOutboundWebIdentityFederationOperation::instance(),
            $input ?? new Unit(),
            $overrides
        );
    }

    /**
     * Resumes X.509 signing that was stopped with DisableWorkloadIdentityProviderOutboundSigner. For an organization-scoped
     * provider, only the organization's management account or a delegated administrator can call this operation. In each
     * slot, IAM resumes the entry that stopped signing most recently, even if that entry has already become INACTIVE. Each
     * resumed entry returns to IN_TRANSITION and IAM clears its end and expiration times. The entry starts signing after
     * SigningDelayInHours, so its trust material reaches verifiers again first. Other entries keep retiring on their own
     * schedule. Two rules govern which entries IAM can resume. IAM never resumes an entry that a cancelled rotation stopped
     * before it ever signed, and it does resume an entry that you disabled during its IN_TRANSITION period. IAM does not
     * recheck the certificate authority when it resumes a signer. Confirm that the certificate authority is still active in
     * Amazon Web Services Private CA before you enable the signer. Otherwise, credentials issued after signing resumes
     * fail.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function enableWorkloadIdentityProviderOutboundSigner(
        EnableWorkloadIdentityProviderOutboundSignerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EnableWorkloadIdentityProviderOutboundSignerResponse
    {
        /** @var EnableWorkloadIdentityProviderOutboundSignerResponse */
        return $this->executeOperation(
            EnableWorkloadIdentityProviderOutboundSignerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Generates a credential report for the Amazon Web Services account. For more information about the credential report,
     * see Getting credential reports in the IAM User Guide.
     *
     * @throws LimitExceededException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function generateCredentialReport(
        ?Unit $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GenerateCredentialReportResponse
    {
        /** @var GenerateCredentialReportResponse */
        return $this->executeOperation(
            GenerateCredentialReportOperation::instance(),
            $input ?? new Unit(),
            $overrides
        );
    }

    /**
     * Generates a report for service last accessed data for Organizations. You can generate a report for any entities
     * (organization root, organizational unit, or account) or policies in your organization. To call this operation, you
     * must be signed in using your Organizations management account credentials. You can use your long-term IAM user or
     * root user credentials, or temporary credentials from assuming an IAM role. SCPs must be enabled for your organization
     * root. You must have the required IAM and Organizations permissions. For more information, see Refining permissions
     * using service last accessed data in the IAM User Guide. You can generate a service last accessed data report for
     * entities by specifying only the entity's path. This data includes a list of services that are allowed by any service
     * control policies (SCPs) that apply to the entity. You can generate a service last accessed data report for a policy
     * by specifying an entity's path and an optional Organizations policy ID. This data includes a list of services that
     * are allowed by the specified SCP. For each service in both report types, the data includes the most recent account
     * activity that the policy allows to account principals in the entity or the entity's children. For important
     * information about the data, reporting period, permissions required, troubleshooting, and supported Regions see
     * Reducing permissions using service last accessed data in the IAM User Guide. The data includes all attempts to access
     * Amazon Web Services, not just the successful ones. This includes all attempts that were made using the Amazon Web
     * Services Management Console, the Amazon Web Services API through any of the SDKs, or any of the command line tools.
     * An unexpected entry in the service last accessed data does not mean that an account has been compromised, because the
     * request might have been denied. Refer to your CloudTrail logs as the authoritative source for information about all
     * API calls and whether they were successful or denied access. For more information, see Logging IAM events with
     * CloudTrail in the IAM User Guide. This operation returns a JobId. Use this parameter in the
     * GetOrganizationsAccessReport operation to check the status of the report generation. To check the status of this
     * request, use the JobId parameter in the GetOrganizationsAccessReport operation and test the JobStatus response
     * parameter. When the job is complete, you can retrieve the report. To generate a service last accessed data report for
     * entities, specify an entity path without specifying the optional Organizations policy ID. The type of entity that you
     * specify determines the data returned in the report. Root – When you specify the organizations root as the entity,
     * the resulting report lists all of the services allowed by SCPs that are attached to your root. For each service, the
     * report includes data for all accounts in your organization except the management account, because the management
     * account is not limited by SCPs. OU – When you specify an organizational unit (OU) as the entity, the resulting
     * report lists all of the services allowed by SCPs that are attached to the OU and its parents. For each service, the
     * report includes data for all accounts in the OU or its children. This data excludes the management account, because
     * the management account is not limited by SCPs. management account – When you specify the management account, the
     * resulting report lists all Amazon Web Services services, because the management account is not limited by SCPs. For
     * each service, the report includes data for only the management account. Account – When you specify another account
     * as the entity, the resulting report lists all of the services allowed by SCPs that are attached to the account and
     * its parents. For each service, the report includes data for only the specified account. To generate a service last
     * accessed data report for policies, specify an entity path and the optional Organizations policy ID. The type of
     * entity that you specify determines the data returned for each service. Root – When you specify the root entity and
     * a policy ID, the resulting report lists all of the services that are allowed by the specified SCP. For each service,
     * the report includes data for all accounts in your organization to which the SCP applies. This data excludes the
     * management account, because the management account is not limited by SCPs. If the SCP is not attached to any entities
     * in the organization, then the report will return a list of services with no data. OU – When you specify an OU
     * entity and a policy ID, the resulting report lists all of the services that are allowed by the specified SCP. For
     * each service, the report includes data for all accounts in the OU or its children to which the SCP applies. This
     * means that other accounts outside the OU that are affected by the SCP might not be included in the data. This data
     * excludes the management account, because the management account is not limited by SCPs. If the SCP is not attached to
     * the OU or one of its children, the report will return a list of services with no data. management account – When
     * you specify the management account, the resulting report lists all Amazon Web Services services, because the
     * management account is not limited by SCPs. If you specify a policy ID in the CLI or API, the policy is ignored. For
     * each service, the report includes data for only the management account. Account – When you specify another account
     * entity and a policy ID, the resulting report lists all of the services that are allowed by the specified SCP. For
     * each service, the report includes data for only the specified account. This means that other accounts in the
     * organization that are affected by the SCP might not be included in the data. If the SCP is not attached to the
     * account, the report will return a list of services with no data. Service last accessed data does not use other policy
     * types when determining whether a principal could access a service. These other policy types include identity-based
     * policies, resource-based policies, access control lists, IAM permissions boundaries, and STS assume role policies. It
     * only applies SCP logic. For more about the evaluation of policy types, see Evaluating policies in the IAM User Guide.
     * For more information about service last accessed data, see Reducing policy scope by viewing user activity in the IAM
     * User Guide.
     *
     * @throws ReportGenerationLimitExceededException
     * @throws IamException
     */
    public function generateOrganizationsAccessReport(
        GenerateOrganizationsAccessReportRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GenerateOrganizationsAccessReportResponse
    {
        /** @var GenerateOrganizationsAccessReportResponse */
        return $this->executeOperation(
            GenerateOrganizationsAccessReportOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Generates a report that includes details about when an IAM resource (user, group, role, or policy) was last used in
     * an attempt to access Amazon Web Services services. Recent activity usually appears within four hours. IAM reports
     * activity for at least the last 400 days, or less if your Region began supporting this feature within the last year.
     * For more information, see Regions where data is tracked. For more information about services and actions for which
     * action last accessed information is displayed, see IAM action last accessed information services and actions. The
     * service last accessed data includes all attempts to access an Amazon Web Services API, not just the successful ones.
     * This includes all attempts that were made using the Amazon Web Services Management Console, the Amazon Web Services
     * API through any of the SDKs, or any of the command line tools. An unexpected entry in the service last accessed data
     * does not mean that your account has been compromised, because the request might have been denied. Refer to your
     * CloudTrail logs as the authoritative source for information about all API calls and whether they were successful or
     * denied access. For more information, see Logging IAM events with CloudTrail in the IAM User Guide. The
     * GenerateServiceLastAccessedDetails operation returns a JobId. Use this parameter in the following operations to
     * retrieve the following details from your report: GetServiceLastAccessedDetails – Use this operation for users,
     * groups, roles, or policies to list every Amazon Web Services service that the resource could access using permissions
     * policies. For each service, the response includes information about the most recent access attempt. The JobId
     * returned by GenerateServiceLastAccessedDetail must be used by the same role within a session, or by the same user
     * when used to call GetServiceLastAccessedDetail. GetServiceLastAccessedDetailsWithEntities – Use this operation for
     * groups and policies to list information about the associated entities (users or roles) that attempted to access a
     * specific Amazon Web Services service. To check the status of the GenerateServiceLastAccessedDetails request, use the
     * JobId parameter in the same operations and test the JobStatus response parameter. For additional information about
     * the permissions policies that allow an identity (user, group, or role) to access specific services, use the
     * ListPoliciesGrantingServiceAccess operation. Service last accessed data does not use other policy types when
     * determining whether a resource could access a service. These other policy types include resource-based policies,
     * access control lists, Organizations policies, IAM permissions boundaries, and STS assume role policies. It only
     * applies permissions policy logic. For more about the evaluation of policy types, see Evaluating policies in the IAM
     * User Guide. For more information about service and action last accessed data, see Reducing permissions using service
     * last accessed data in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function generateServiceLastAccessedDetails(
        GenerateServiceLastAccessedDetailsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GenerateServiceLastAccessedDetailsResponse
    {
        /** @var GenerateServiceLastAccessedDetailsResponse */
        return $this->executeOperation(
            GenerateServiceLastAccessedDetailsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves information about when the specified access key was last used. The information includes the date and time
     * of last use, along with the Amazon Web Services service and Region that were specified in the last request made with
     * that key.
     *
     * @throws IamException
     */
    public function getAccessKeyLastUsed(
        GetAccessKeyLastUsedRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetAccessKeyLastUsedResponse
    {
        /** @var GetAccessKeyLastUsedResponse */
        return $this->executeOperation(
            GetAccessKeyLastUsedOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves information about all IAM users, groups, roles, and policies in your Amazon Web Services account, including
     * their relationships to one another. Use this operation to obtain a snapshot of the configuration of IAM permissions
     * (users, groups, roles, and policies) in your account. Policies returned by this operation are URL-encoded compliant
     * with RFC 3986. You can use a URL decoding method to convert the policy back to plain JSON text. For example, if you
     * use Java, you can use the decode method of the java.net.URLDecoder utility class in the Java SDK. Other languages and
     * SDKs provide similar functionality, and some SDKs do this decoding automatically. You can optionally filter the
     * results using the Filter parameter. You can paginate the results using the MaxItems and Marker parameters.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getAccountAuthorizationDetails(
        ?GetAccountAuthorizationDetailsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetAccountAuthorizationDetailsResponse
    {
        /** @var GetAccountAuthorizationDetailsResponse */
        return $this->executeOperation(
            GetAccountAuthorizationDetailsOperation::instance(),
            $input ?? new GetAccountAuthorizationDetailsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getAccountAuthorizationDetails()}.
     *
     * @return Paginator<GetAccountAuthorizationDetailsResponse>
     */
    public function getAccountAuthorizationDetailsPaginated(
        ?GetAccountAuthorizationDetailsRequest $input = null
    ): Paginator
    {
        return $this->createPaginator(
            GetAccountAuthorizationDetailsOperation::instance(),
            $input ?? new GetAccountAuthorizationDetailsRequest(),
            GetAccountAuthorizationDetailsResponse::class
        );
    }

    /**
     * Retrieves the password policy for the Amazon Web Services account. This tells you the complexity requirements and
     * mandatory rotation periods for the IAM user passwords in your account. For more information about using a password
     * policy, see Managing an IAM password policy.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getAccountPasswordPolicy(
        ?Unit $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetAccountPasswordPolicyResponse
    {
        /** @var GetAccountPasswordPolicyResponse */
        return $this->executeOperation(
            GetAccountPasswordPolicyOperation::instance(),
            $input ?? new Unit(),
            $overrides
        );
    }

    /**
     * Retrieves the account-level properties for the caller's Amazon Web Services account. Account properties are
     * configuration settings that control account-wide IAM features such as Role Manager. The service returns properties as
     * key-value pairs in Namespace/PropertyName format. Each namespace groups related configuration settings. Use
     * PutAccountProperties to modify these properties.
     *
     * @throws InvalidInputException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getAccountProperties(
        ?GetAccountPropertiesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetAccountPropertiesResponse
    {
        /** @var GetAccountPropertiesResponse */
        return $this->executeOperation(
            GetAccountPropertiesOperation::instance(),
            $input ?? new GetAccountPropertiesRequest(),
            $overrides
        );
    }

    /**
     * Retrieves information about IAM entity usage and IAM quotas in the Amazon Web Services account. For information about
     * IAM quotas, see IAM and STS quotas in the IAM User Guide.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getAccountSummary(
        ?Unit $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetAccountSummaryResponse
    {
        /** @var GetAccountSummaryResponse */
        return $this->executeOperation(
            GetAccountSummaryOperation::instance(),
            $input ?? new Unit(),
            $overrides
        );
    }

    /**
     * Gets a list of all of the context keys referenced in the input policies. The policies are supplied as a list of one
     * or more strings. To get the context keys from policies associated with an IAM user, group, or role, use
     * GetContextKeysForPrincipalPolicy. Context keys are variables maintained by Amazon Web Services and its services that
     * provide details about the context of an API query request. Context keys can be evaluated by testing against a value
     * specified in an IAM policy. Use GetContextKeysForCustomPolicy to understand what key names and values you must supply
     * when you call SimulateCustomPolicy. Note that all parameters are shown in unencoded form here for clarity but must be
     * URL encoded to be included as a part of a real HTML request.
     *
     * @throws InvalidInputException
     * @throws IamException
     */
    public function getContextKeysForCustomPolicy(
        GetContextKeysForCustomPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetContextKeysForPolicyResponse
    {
        /** @var GetContextKeysForPolicyResponse */
        return $this->executeOperation(
            GetContextKeysForCustomPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets a list of all of the context keys referenced in all the IAM policies that are attached to the specified IAM
     * entity. The entity can be an IAM user, group, or role. If you specify a user, then the request also includes all of
     * the policies attached to groups that the user is a member of. You can optionally include a list of one or more
     * additional policies, specified as strings. If you want to include only a list of policies by string, use
     * GetContextKeysForCustomPolicy instead. Note: This operation discloses information about the permissions granted to
     * other users. If you do not want users to see other user's permissions, then consider allowing them to use
     * GetContextKeysForCustomPolicy instead. Context keys are variables maintained by Amazon Web Services and its services
     * that provide details about the context of an API query request. Context keys can be evaluated by testing against a
     * value in an IAM policy. Use GetContextKeysForPrincipalPolicy to understand what key names and values you must supply
     * when you call SimulatePrincipalPolicy. This operation doesn't return context keys referenced by service control
     * policies (SCPs). Only context keys referenced by the identity-based policies attached to the specified entity, and
     * any additional policies that you provide, are included.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function getContextKeysForPrincipalPolicy(
        GetContextKeysForPrincipalPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetContextKeysForPolicyResponse
    {
        /** @var GetContextKeysForPolicyResponse */
        return $this->executeOperation(
            GetContextKeysForPrincipalPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves a credential report for the Amazon Web Services account. For more information about the credential report,
     * see Getting credential reports in the IAM User Guide.
     *
     * @throws CredentialReportExpiredException
     * @throws CredentialReportNotPresentException
     * @throws CredentialReportNotReadyException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getCredentialReport(
        ?Unit $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetCredentialReportResponse
    {
        /** @var GetCredentialReportResponse */
        return $this->executeOperation(
            GetCredentialReportOperation::instance(),
            $input ?? new Unit(),
            $overrides
        );
    }

    /**
     * Retrieves information about a specific delegation request. If a delegation request has no owner or owner account,
     * GetDelegationRequest for that delegation request can be called by any account. If the owner account is assigned but
     * there is no owner id, only identities within that owner account can call GetDelegationRequest for the delegation
     * request. Once the delegation request is fully owned, the owner of the request gets a default permission to get that
     * delegation request. For more details, see Managing Permissions for Delegation Requests.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getDelegationRequest(
        GetDelegationRequestRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDelegationRequestResponse
    {
        /** @var GetDelegationRequestResponse */
        return $this->executeOperation(
            GetDelegationRequestOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns a list of IAM users that are in the specified IAM group. You can paginate the results using the MaxItems and
     * Marker parameters.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getGroup(GetGroupRequest $input, ?RequestOverrideConfig $overrides = null): GetGroupResponse
    {
        /** @var GetGroupResponse */
        return $this->executeOperation(
            GetGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getGroup()}.
     *
     * @return ItemPaginator<GetGroupResponse>
     */
    public function getGroupPaginated(GetGroupRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            GetGroupOperation::instance(),
            $input,
            GetGroupResponse::class
        );
    }

    /**
     * Retrieves the specified inline policy document that is embedded in the specified IAM group. Policies returned by this
     * operation are URL-encoded compliant with RFC 3986. You can use a URL decoding method to convert the policy back to
     * plain JSON text. For example, if you use Java, you can use the decode method of the java.net.URLDecoder utility class
     * in the Java SDK. Other languages and SDKs provide similar functionality, and some SDKs do this decoding
     * automatically. An IAM group can also have managed policies attached to it. To retrieve a managed policy document that
     * is attached to a group, use GetPolicy to determine the policy's default version, then use GetPolicyVersion to
     * retrieve the policy document. For more information about policies, see Managed policies and inline policies in the
     * IAM User Guide.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getGroupPolicy(
        GetGroupPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetGroupPolicyResponse
    {
        /** @var GetGroupPolicyResponse */
        return $this->executeOperation(
            GetGroupPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves a human readable summary for a given entity. At this time, the only supported entity type is
     * delegation-request This method uses a Large Language Model (LLM) to generate the summary. If a delegation request has
     * no owner or owner account, GetHumanReadableSummary for that delegation request can be called by any account. If the
     * owner account is assigned but there is no owner id, only identities within that owner account can call
     * GetHumanReadableSummary for the delegation request to retrieve a summary of that request. Once the delegation request
     * is fully owned, the owner of the request gets a default permission to get that delegation request. For more details,
     * read default permissions granted to delegation requests. These rules are identical to GetDelegationRequest API
     * behavior, such that a party who has permissions to call GetDelegationRequest for a given delegation request will
     * always be able to retrieve the human readable summary for that request.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getHumanReadableSummary(
        GetHumanReadableSummaryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetHumanReadableSummaryResponse
    {
        /** @var GetHumanReadableSummaryResponse */
        return $this->executeOperation(
            GetHumanReadableSummaryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves information about the specified instance profile, including the instance profile's path, GUID, ARN, and
     * role. For more information about instance profiles, see Using instance profiles in the IAM User Guide.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getInstanceProfile(
        GetInstanceProfileRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetInstanceProfileResponse
    {
        /** @var GetInstanceProfileResponse */
        return $this->executeOperation(
            GetInstanceProfileOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Wait until {@see self::getInstanceProfile()} reports the instance profile as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getInstanceProfile()
     */
    public function waitUntilInstanceProfileExists(
        GetInstanceProfileRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetInstanceProfileOperation::instance(),
            'InstanceProfileExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Retrieves the user name for the specified IAM user. A login profile is created when you create a password for the
     * user to access the Amazon Web Services Management Console. If the user does not exist or does not have a password,
     * the operation returns a 404 (NoSuchEntity) error. If you create an IAM user with access to the console, the
     * CreateDate reflects the date you created the initial password for the user. If you create an IAM user with
     * programmatic access, and then later add a password for the user to access the Amazon Web Services Management Console,
     * the CreateDate reflects the initial password creation date. A user with programmatic access does not have a login
     * profile unless you create a password for the user to access the Amazon Web Services Management Console.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getLoginProfile(
        ?GetLoginProfileRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetLoginProfileResponse
    {
        /** @var GetLoginProfileResponse */
        return $this->executeOperation(
            GetLoginProfileOperation::instance(),
            $input ?? new GetLoginProfileRequest(),
            $overrides
        );
    }

    /**
     * Retrieves information about an MFA device for a specified user.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getMFADevice(
        GetMFADeviceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetMFADeviceResponse
    {
        /** @var GetMFADeviceResponse */
        return $this->executeOperation(
            GetMFADeviceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns information about the specified OpenID Connect (OIDC) provider resource object in IAM.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getOpenIDConnectProvider(
        GetOpenIDConnectProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetOpenIDConnectProviderResponse
    {
        /** @var GetOpenIDConnectProviderResponse */
        return $this->executeOperation(
            GetOpenIDConnectProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the service last accessed data report for Organizations that was previously generated using the
     * GenerateOrganizationsAccessReport operation. This operation retrieves the status of your report job and the report
     * contents. Depending on the parameters that you passed when you generated the report, the data returned could include
     * different information. For details, see GenerateOrganizationsAccessReport. To call this operation, you must be signed
     * in to the management account in your organization. SCPs must be enabled for your organization root. You must have
     * permissions to perform this operation. For more information, see Refining permissions using service last accessed
     * data in the IAM User Guide. For each service that principals in an account (root user, IAM users, or IAM roles) could
     * access using SCPs, the operation returns details about the most recent access attempt. If there was no attempt, the
     * service is listed without details about the most recent attempt to access the service. If the operation fails, it
     * returns the reason that it failed. By default, the list is sorted by service namespace.
     *
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function getOrganizationsAccessReport(
        GetOrganizationsAccessReportRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetOrganizationsAccessReportResponse
    {
        /** @var GetOrganizationsAccessReportResponse */
        return $this->executeOperation(
            GetOrganizationsAccessReportOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the configuration information for the outbound identity federation feature in your Amazon Web Services
     * account. The response includes the unique issuer URL for your Amazon Web Services account and the current
     * enabled/disabled status of the feature. Use this operation to obtain the issuer URL that you need to configure trust
     * relationships with external services.
     *
     * @throws FeatureDisabledException
     * @throws IamException
     */
    public function getOutboundWebIdentityFederationInfo(
        ?Unit $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetOutboundWebIdentityFederationInfoResponse
    {
        /** @var GetOutboundWebIdentityFederationInfoResponse */
        return $this->executeOperation(
            GetOutboundWebIdentityFederationInfoOperation::instance(),
            $input ?? new Unit(),
            $overrides
        );
    }

    /**
     * Retrieves information about the specified managed policy, including the policy's default version and the total number
     * of IAM users, groups, and roles to which the policy is attached. To retrieve the list of the specific users, groups,
     * and roles that the policy is attached to, use ListEntitiesForPolicy. This operation returns metadata about the
     * policy. To retrieve the actual policy document for a specific version of the policy, use GetPolicyVersion. This
     * operation retrieves information about managed policies. To retrieve information about an inline policy that is
     * embedded with an IAM user, group, or role, use GetUserPolicy, GetGroupPolicy, or GetRolePolicy. For more information
     * about policies, see Managed policies and inline policies in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getPolicy(GetPolicyRequest $input, ?RequestOverrideConfig $overrides = null): GetPolicyResponse
    {
        /** @var GetPolicyResponse */
        return $this->executeOperation(
            GetPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Wait until {@see self::getPolicy()} reports the policy as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getPolicy()
     */
    public function waitUntilPolicyExists(
        GetPolicyRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetPolicyOperation::instance(),
            'PolicyExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Retrieves information about the specified version of the specified managed policy, including the policy document.
     * Policies returned by this operation are URL-encoded compliant with RFC 3986. You can use a URL decoding method to
     * convert the policy back to plain JSON text. For example, if you use Java, you can use the decode method of the
     * java.net.URLDecoder utility class in the Java SDK. Other languages and SDKs provide similar functionality, and some
     * SDKs do this decoding automatically. To list the available versions for a policy, use ListPolicyVersions. This
     * operation retrieves information about managed policies. To retrieve information about an inline policy that is
     * embedded in a user, group, or role, use GetUserPolicy, GetGroupPolicy, or GetRolePolicy. For more information about
     * the types of policies, see Managed policies and inline policies in the IAM User Guide. For more information about
     * managed policy versions, see Versioning for managed policies in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getPolicyVersion(
        GetPolicyVersionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetPolicyVersionResponse
    {
        /** @var GetPolicyVersionResponse */
        return $this->executeOperation(
            GetPolicyVersionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves information about the specified role, including the role's path, GUID, ARN, and the role's trust policy
     * that grants permission to assume the role. For more information about roles, see IAM roles in the IAM User Guide.
     * Policies returned by this operation are URL-encoded compliant with RFC 3986. You can use a URL decoding method to
     * convert the policy back to plain JSON text. For example, if you use Java, you can use the decode method of the
     * java.net.URLDecoder utility class in the Java SDK. Other languages and SDKs provide similar functionality, and some
     * SDKs do this decoding automatically.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getRole(GetRoleRequest $input, ?RequestOverrideConfig $overrides = null): GetRoleResponse
    {
        /** @var GetRoleResponse */
        return $this->executeOperation(
            GetRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Wait until {@see self::getRole()} reports the role as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getRole()
     */
    public function waitUntilRoleExists(
        GetRoleRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetRoleOperation::instance(),
            'RoleExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Retrieves the specified inline policy document that is embedded with the specified IAM role. Policies returned by
     * this operation are URL-encoded compliant with RFC 3986. You can use a URL decoding method to convert the policy back
     * to plain JSON text. For example, if you use Java, you can use the decode method of the java.net.URLDecoder utility
     * class in the Java SDK. Other languages and SDKs provide similar functionality, and some SDKs do this decoding
     * automatically. An IAM role can also have managed policies attached to it. To retrieve a managed policy document that
     * is attached to a role, use GetPolicy to determine the policy's default version, then use GetPolicyVersion to retrieve
     * the policy document. For more information about policies, see Managed policies and inline policies in the IAM User
     * Guide. For more information about roles, see IAM roles in the IAM User Guide.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getRolePolicy(
        GetRolePolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetRolePolicyResponse
    {
        /** @var GetRolePolicyResponse */
        return $this->executeOperation(
            GetRolePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves information about a version of the specified role template. Role templates define a reusable
     * configuration—including role name and path patterns, trust policy, inline and managed policies, permissions
     * boundary, tags, and maximum session duration—that you use to create IAM roles with AcquireRole. If you do not
     * specify a minor version, the service returns the template's default minor version.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getRoleTemplateVersion(
        GetRoleTemplateVersionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetRoleTemplateVersionResponse
    {
        /** @var GetRoleTemplateVersionResponse */
        return $this->executeOperation(
            GetRoleTemplateVersionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns the SAML provider metadocument that was uploaded when the IAM SAML provider resource object was created or
     * updated. This operation requires Signature Version 4.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getSAMLProvider(
        GetSAMLProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetSAMLProviderResponse
    {
        /** @var GetSAMLProviderResponse */
        return $this->executeOperation(
            GetSAMLProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the specified SSH public key, including metadata about the key. The SSH public key retrieved by this
     * operation is used only for authenticating the associated IAM user to an CodeCommit repository. For more information
     * about using SSH keys to authenticate to an CodeCommit repository, see Set up CodeCommit for SSH connections in the
     * CodeCommit User Guide.
     *
     * @throws NoSuchEntityException
     * @throws UnrecognizedPublicKeyEncodingException
     * @throws IamException
     */
    public function getSSHPublicKey(
        GetSSHPublicKeyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetSSHPublicKeyResponse
    {
        /** @var GetSSHPublicKeyResponse */
        return $this->executeOperation(
            GetSSHPublicKeyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves information about the specified server certificate stored in IAM. For more information about working with
     * server certificates, see Working with server certificates in the IAM User Guide. This topic includes a list of Amazon
     * Web Services services that can use the server certificates that you manage with IAM.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getServerCertificate(
        GetServerCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetServerCertificateResponse
    {
        /** @var GetServerCertificateResponse */
        return $this->executeOperation(
            GetServerCertificateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves a service last accessed report that was created using the GenerateServiceLastAccessedDetails operation. You
     * can use the JobId parameter in GetServiceLastAccessedDetails to retrieve the status of your report job. When the
     * report is complete, you can retrieve the generated report. The report includes a list of Amazon Web Services services
     * that the resource (user, group, role, or managed policy) can access. Service last accessed data does not use other
     * policy types when determining whether a resource could access a service. These other policy types include
     * resource-based policies, access control lists, Organizations policies, IAM permissions boundaries, and STS assume
     * role policies. It only applies permissions policy logic. For more about the evaluation of policy types, see
     * Evaluating policies in the IAM User Guide. For each service that the resource could access using permissions
     * policies, the operation returns details about the most recent access attempt. If there was no attempt, the service is
     * listed without details about the most recent attempt to access the service. If the operation fails, the
     * GetServiceLastAccessedDetails operation returns the reason that it failed. The GetServiceLastAccessedDetails
     * operation returns a list of services. This list includes the number of entities that have attempted to access the
     * service and the date and time of the last attempt. It also returns the ARN of the following entity, depending on the
     * resource ARN that you used to generate the report: User – Returns the user ARN that you used to generate the report
     * Group – Returns the ARN of the group member (user) that last attempted to access the service Role – Returns the
     * role ARN that you used to generate the report Policy – Returns the ARN of the user or role that last used the
     * policy to attempt to access the service By default, the list is sorted by service namespace. If you specified
     * ACTION_LEVEL granularity when you generated the report, this operation returns service and action last accessed data.
     * This includes the most recent access attempt for each tracked action within a service. Otherwise, this operation
     * returns only service data. For more information about service and action last accessed data, see Reducing permissions
     * using service last accessed data in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function getServiceLastAccessedDetails(
        GetServiceLastAccessedDetailsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetServiceLastAccessedDetailsResponse
    {
        /** @var GetServiceLastAccessedDetailsResponse */
        return $this->executeOperation(
            GetServiceLastAccessedDetailsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * After you generate a group or policy report using the GenerateServiceLastAccessedDetails operation, you can use the
     * JobId parameter in GetServiceLastAccessedDetailsWithEntities. This operation retrieves the status of your report job
     * and a list of entities that could have used group or policy permissions to access the specified service. Group –
     * For a group report, this operation returns a list of users in the group that could have used the group’s policies
     * in an attempt to access the service. Policy – For a policy report, this operation returns a list of entities (users
     * or roles) that could have used the policy in an attempt to access the service. You can also use this operation for
     * user or role reports to retrieve details about those entities. If the operation fails, the
     * GetServiceLastAccessedDetailsWithEntities operation returns the reason that it failed. By default, the list of
     * associated entities is sorted by date, with the most recent access listed first.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function getServiceLastAccessedDetailsWithEntities(
        GetServiceLastAccessedDetailsWithEntitiesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetServiceLastAccessedDetailsWithEntitiesResponse
    {
        /** @var GetServiceLastAccessedDetailsWithEntitiesResponse */
        return $this->executeOperation(
            GetServiceLastAccessedDetailsWithEntitiesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the status of your service-linked role deletion. After you use DeleteServiceLinkedRole to submit a
     * service-linked role for deletion, you can use the DeletionTaskId parameter in GetServiceLinkedRoleDeletionStatus to
     * check the status of the deletion. If the deletion fails, this operation returns the reason that it failed, if that
     * information is returned by the service.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getServiceLinkedRoleDeletionStatus(
        GetServiceLinkedRoleDeletionStatusRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetServiceLinkedRoleDeletionStatusResponse
    {
        /** @var GetServiceLinkedRoleDeletionStatusResponse */
        return $this->executeOperation(
            GetServiceLinkedRoleDeletionStatusOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves information about the specified IAM user, including the user's creation date, path, unique ID, and ARN. If
     * you do not specify a user name, IAM determines the user name implicitly based on the Amazon Web Services access key
     * ID used to sign the request to this operation.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getUser(?GetUserRequest $input = null, ?RequestOverrideConfig $overrides = null): GetUserResponse
    {
        /** @var GetUserResponse */
        return $this->executeOperation(
            GetUserOperation::instance(),
            $input ?? new GetUserRequest(),
            $overrides
        );
    }

    /**
     * Wait until {@see self::getUser()} reports the user as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getUser()
     */
    public function waitUntilUserExists(
        GetUserRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetUserOperation::instance(),
            'UserExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Retrieves the specified inline policy document that is embedded in the specified IAM user. Policies returned by this
     * operation are URL-encoded compliant with RFC 3986. You can use a URL decoding method to convert the policy back to
     * plain JSON text. For example, if you use Java, you can use the decode method of the java.net.URLDecoder utility class
     * in the Java SDK. Other languages and SDKs provide similar functionality, and some SDKs do this decoding
     * automatically. An IAM user can also have managed policies attached to it. To retrieve a managed policy document that
     * is attached to a user, use GetPolicy to determine the policy's default version. Then use GetPolicyVersion to retrieve
     * the policy document. For more information about policies, see Managed policies and inline policies in the IAM User
     * Guide.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getUserPolicy(
        GetUserPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetUserPolicyResponse
    {
        /** @var GetUserPolicyResponse */
        return $this->executeOperation(
            GetUserPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves a workload identity provider by ARN, including its tags and its outbound signers.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getWorkloadIdentityProvider(
        GetWorkloadIdentityProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetWorkloadIdentityProviderResponse
    {
        /** @var GetWorkloadIdentityProviderResponse */
        return $this->executeOperation(
            GetWorkloadIdentityProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Reads the status of the deletion whose identifier DeleteWorkloadIdentityProvider returned. Only the account that sent
     * the delete can read it, and only until the identifier expires.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getWorkloadIdentityProviderDeletionStatus(
        GetWorkloadIdentityProviderDeletionStatusRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetWorkloadIdentityProviderDeletionStatusResponse
    {
        /** @var GetWorkloadIdentityProviderDeletionStatusResponse */
        return $this->executeOperation(
            GetWorkloadIdentityProviderDeletionStatusOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Reads the resource policy on a workload identity provider. NoSuchEntityException covers both a provider that does not
     * exist and a provider that has no resource policy.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getWorkloadIdentityProviderResourcePolicy(
        GetWorkloadIdentityProviderResourcePolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetWorkloadIdentityProviderResourcePolicyResponse
    {
        /** @var GetWorkloadIdentityProviderResourcePolicyResponse */
        return $this->executeOperation(
            GetWorkloadIdentityProviderResourcePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves a workload identity template, including its tags, addressed by its own ARN rather than by any name. The
     * attestation policy is deliberately not returned here. It is read through
     * GetWorkloadIdentityTemplateAttestationPolicy, so a principal that is granted the template read does not thereby learn
     * what the template will attest.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getWorkloadIdentityTemplate(
        GetWorkloadIdentityTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetWorkloadIdentityTemplateResponse
    {
        /** @var GetWorkloadIdentityTemplateResponse */
        return $this->executeOperation(
            GetWorkloadIdentityTemplateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves a workload identity template's attestation policy. NoSuchEntityException covers both a template that does
     * not exist and a template that holds no policy.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function getWorkloadIdentityTemplateAttestationPolicy(
        GetWorkloadIdentityTemplateAttestationPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetWorkloadIdentityTemplateAttestationPolicyResponse
    {
        /** @var GetWorkloadIdentityTemplateAttestationPolicyResponse */
        return $this->executeOperation(
            GetWorkloadIdentityTemplateAttestationPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns information about the access key IDs associated with the specified IAM user. If there is none, the operation
     * returns an empty list. Although each user is limited to a small number of keys, you can still paginate the results
     * using the MaxItems and Marker parameters. If the UserName is not specified, the user name is determined implicitly
     * based on the Amazon Web Services access key ID used to sign the request. If a temporary access key is used, then
     * UserName is required. If a long-term key is assigned to the user, then UserName is not required. This operation works
     * for access keys under the Amazon Web Services account. If the Amazon Web Services account has no associated users,
     * the root user returns it's own access key IDs by running this command. To ensure the security of your Amazon Web
     * Services account, the secret access key is accessible only during key and user creation.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listAccessKeys(
        ?ListAccessKeysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListAccessKeysResponse
    {
        /** @var ListAccessKeysResponse */
        return $this->executeOperation(
            ListAccessKeysOperation::instance(),
            $input ?? new ListAccessKeysRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listAccessKeys()}.
     *
     * @return ItemPaginator<ListAccessKeysResponse>
     */
    public function listAccessKeysPaginated(?ListAccessKeysRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListAccessKeysOperation::instance(),
            $input ?? new ListAccessKeysRequest(),
            ListAccessKeysResponse::class
        );
    }

    /**
     * Lists the account alias associated with the Amazon Web Services account (Note: you can have only one). For
     * information about using an Amazon Web Services account alias, see Creating, deleting, and listing an Amazon Web
     * Services account alias in the IAM User Guide.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listAccountAliases(
        ?ListAccountAliasesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListAccountAliasesResponse
    {
        /** @var ListAccountAliasesResponse */
        return $this->executeOperation(
            ListAccountAliasesOperation::instance(),
            $input ?? new ListAccountAliasesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listAccountAliases()}.
     *
     * @return ItemPaginator<ListAccountAliasesResponse>
     */
    public function listAccountAliasesPaginated(?ListAccountAliasesRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListAccountAliasesOperation::instance(),
            $input ?? new ListAccountAliasesRequest(),
            ListAccountAliasesResponse::class
        );
    }

    /**
     * Lists all managed policies that are attached to the specified IAM group. An IAM group can also have inline policies
     * embedded with it. To list the inline policies for a group, use ListGroupPolicies. For information about policies, see
     * Managed policies and inline policies in the IAM User Guide. You can paginate the results using the MaxItems and
     * Marker parameters. You can use the PathPrefix parameter to limit the list of policies to only those matching the
     * specified path prefix. If there are no policies attached to the specified group (or none that match the specified
     * path prefix), the operation returns an empty list.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listAttachedGroupPolicies(
        ListAttachedGroupPoliciesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListAttachedGroupPoliciesResponse
    {
        /** @var ListAttachedGroupPoliciesResponse */
        return $this->executeOperation(
            ListAttachedGroupPoliciesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listAttachedGroupPolicies()}.
     *
     * @return ItemPaginator<ListAttachedGroupPoliciesResponse>
     */
    public function listAttachedGroupPoliciesPaginated(ListAttachedGroupPoliciesRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListAttachedGroupPoliciesOperation::instance(),
            $input,
            ListAttachedGroupPoliciesResponse::class
        );
    }

    /**
     * Lists all managed policies that are attached to the specified IAM role. An IAM role can also have inline policies
     * embedded with it. To list the inline policies for a role, use ListRolePolicies. For information about policies, see
     * Managed policies and inline policies in the IAM User Guide. You can paginate the results using the MaxItems and
     * Marker parameters. You can use the PathPrefix parameter to limit the list of policies to only those matching the
     * specified path prefix. If there are no policies attached to the specified role (or none that match the specified path
     * prefix), the operation returns an empty list.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listAttachedRolePolicies(
        ListAttachedRolePoliciesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListAttachedRolePoliciesResponse
    {
        /** @var ListAttachedRolePoliciesResponse */
        return $this->executeOperation(
            ListAttachedRolePoliciesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listAttachedRolePolicies()}.
     *
     * @return ItemPaginator<ListAttachedRolePoliciesResponse>
     */
    public function listAttachedRolePoliciesPaginated(ListAttachedRolePoliciesRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListAttachedRolePoliciesOperation::instance(),
            $input,
            ListAttachedRolePoliciesResponse::class
        );
    }

    /**
     * Lists all managed policies that are attached to the specified IAM user. An IAM user can also have inline policies
     * embedded with it. To list the inline policies for a user, use ListUserPolicies. For information about policies, see
     * Managed policies and inline policies in the IAM User Guide. You can paginate the results using the MaxItems and
     * Marker parameters. You can use the PathPrefix parameter to limit the list of policies to only those matching the
     * specified path prefix. If there are no policies attached to the specified group (or none that match the specified
     * path prefix), the operation returns an empty list.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listAttachedUserPolicies(
        ListAttachedUserPoliciesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListAttachedUserPoliciesResponse
    {
        /** @var ListAttachedUserPoliciesResponse */
        return $this->executeOperation(
            ListAttachedUserPoliciesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listAttachedUserPolicies()}.
     *
     * @return ItemPaginator<ListAttachedUserPoliciesResponse>
     */
    public function listAttachedUserPoliciesPaginated(ListAttachedUserPoliciesRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListAttachedUserPoliciesOperation::instance(),
            $input,
            ListAttachedUserPoliciesResponse::class
        );
    }

    /**
     * Lists delegation requests based on the specified criteria. If a delegation request has no owner, even if it is
     * assigned to a specific account, it will not be part of the ListDelegationRequests output for that account. For more
     * details, see Managing Permissions for Delegation Requests.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listDelegationRequests(
        ?ListDelegationRequestsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListDelegationRequestsResponse
    {
        /** @var ListDelegationRequestsResponse */
        return $this->executeOperation(
            ListDelegationRequestsOperation::instance(),
            $input ?? new ListDelegationRequestsRequest(),
            $overrides
        );
    }

    /**
     * Lists all IAM users, groups, and roles that the specified managed policy is attached to. You can use the optional
     * EntityFilter parameter to limit the results to a particular type of entity (users, groups, or roles). For example, to
     * list only the roles that are attached to the specified policy, set EntityFilter to Role. You can paginate the results
     * using the MaxItems and Marker parameters.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listEntitiesForPolicy(
        ListEntitiesForPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListEntitiesForPolicyResponse
    {
        /** @var ListEntitiesForPolicyResponse */
        return $this->executeOperation(
            ListEntitiesForPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listEntitiesForPolicy()}.
     *
     * @return Paginator<ListEntitiesForPolicyResponse>
     */
    public function listEntitiesForPolicyPaginated(ListEntitiesForPolicyRequest $input): Paginator
    {
        return $this->createPaginator(
            ListEntitiesForPolicyOperation::instance(),
            $input,
            ListEntitiesForPolicyResponse::class
        );
    }

    /**
     * Lists the names of the inline policies that are embedded in the specified IAM group. An IAM group can also have
     * managed policies attached to it. To list the managed policies that are attached to a group, use
     * ListAttachedGroupPolicies. For more information about policies, see Managed policies and inline policies in the IAM
     * User Guide. You can paginate the results using the MaxItems and Marker parameters. If there are no inline policies
     * embedded with the specified group, the operation returns an empty list.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listGroupPolicies(
        ListGroupPoliciesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListGroupPoliciesResponse
    {
        /** @var ListGroupPoliciesResponse */
        return $this->executeOperation(
            ListGroupPoliciesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listGroupPolicies()}.
     *
     * @return ItemPaginator<ListGroupPoliciesResponse>
     */
    public function listGroupPoliciesPaginated(ListGroupPoliciesRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListGroupPoliciesOperation::instance(),
            $input,
            ListGroupPoliciesResponse::class
        );
    }

    /**
     * Lists the IAM groups that have the specified path prefix. You can paginate the results using the MaxItems and Marker
     * parameters.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listGroups(
        ?ListGroupsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListGroupsResponse
    {
        /** @var ListGroupsResponse */
        return $this->executeOperation(
            ListGroupsOperation::instance(),
            $input ?? new ListGroupsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listGroups()}.
     *
     * @return ItemPaginator<ListGroupsResponse>
     */
    public function listGroupsPaginated(?ListGroupsRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListGroupsOperation::instance(),
            $input ?? new ListGroupsRequest(),
            ListGroupsResponse::class
        );
    }

    /**
     * Lists the IAM groups that the specified IAM user belongs to. You can paginate the results using the MaxItems and
     * Marker parameters.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listGroupsForUser(
        ListGroupsForUserRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListGroupsForUserResponse
    {
        /** @var ListGroupsForUserResponse */
        return $this->executeOperation(
            ListGroupsForUserOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listGroupsForUser()}.
     *
     * @return ItemPaginator<ListGroupsForUserResponse>
     */
    public function listGroupsForUserPaginated(ListGroupsForUserRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListGroupsForUserOperation::instance(),
            $input,
            ListGroupsForUserResponse::class
        );
    }

    /**
     * Lists the tags that are attached to the specified IAM instance profile. The returned list of tags is sorted by tag
     * key. For more information about tagging, see Tagging IAM resources in the IAM User Guide.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listInstanceProfileTags(
        ListInstanceProfileTagsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListInstanceProfileTagsResponse
    {
        /** @var ListInstanceProfileTagsResponse */
        return $this->executeOperation(
            ListInstanceProfileTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listInstanceProfileTags()}.
     *
     * @return ItemPaginator<ListInstanceProfileTagsResponse>
     */
    public function listInstanceProfileTagsPaginated(ListInstanceProfileTagsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListInstanceProfileTagsOperation::instance(),
            $input,
            ListInstanceProfileTagsResponse::class
        );
    }

    /**
     * Lists the instance profiles that have the specified path prefix. If there are none, the operation returns an empty
     * list. For more information about instance profiles, see Using instance profiles in the IAM User Guide. IAM
     * resource-listing operations return a subset of the available attributes for the resource. For example, this operation
     * does not return tags, even though they are an attribute of the returned object. To view all of the information for an
     * instance profile, see GetInstanceProfile. You can paginate the results using the MaxItems and Marker parameters.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listInstanceProfiles(
        ?ListInstanceProfilesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListInstanceProfilesResponse
    {
        /** @var ListInstanceProfilesResponse */
        return $this->executeOperation(
            ListInstanceProfilesOperation::instance(),
            $input ?? new ListInstanceProfilesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listInstanceProfiles()}.
     *
     * @return ItemPaginator<ListInstanceProfilesResponse>
     */
    public function listInstanceProfilesPaginated(?ListInstanceProfilesRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListInstanceProfilesOperation::instance(),
            $input ?? new ListInstanceProfilesRequest(),
            ListInstanceProfilesResponse::class
        );
    }

    /**
     * Lists the instance profiles that have the specified associated IAM role. If there are none, the operation returns an
     * empty list. For more information about instance profiles, go to Using instance profiles in the IAM User Guide. You
     * can paginate the results using the MaxItems and Marker parameters.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listInstanceProfilesForRole(
        ListInstanceProfilesForRoleRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListInstanceProfilesForRoleResponse
    {
        /** @var ListInstanceProfilesForRoleResponse */
        return $this->executeOperation(
            ListInstanceProfilesForRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listInstanceProfilesForRole()}.
     *
     * @return ItemPaginator<ListInstanceProfilesForRoleResponse>
     */
    public function listInstanceProfilesForRolePaginated(ListInstanceProfilesForRoleRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListInstanceProfilesForRoleOperation::instance(),
            $input,
            ListInstanceProfilesForRoleResponse::class
        );
    }

    /**
     * Lists the tags that are attached to the specified IAM virtual multi-factor authentication (MFA) device. The returned
     * list of tags is sorted by tag key. For more information about tagging, see Tagging IAM resources in the IAM User
     * Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listMFADeviceTags(
        ListMFADeviceTagsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListMFADeviceTagsResponse
    {
        /** @var ListMFADeviceTagsResponse */
        return $this->executeOperation(
            ListMFADeviceTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listMFADeviceTags()}.
     *
     * @return ItemPaginator<ListMFADeviceTagsResponse>
     */
    public function listMFADeviceTagsPaginated(ListMFADeviceTagsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListMFADeviceTagsOperation::instance(),
            $input,
            ListMFADeviceTagsResponse::class
        );
    }

    /**
     * Lists the MFA devices for an IAM user. If the request includes a IAM user name, then this operation lists all the MFA
     * devices associated with the specified user. If you do not specify a user name, IAM determines the user name
     * implicitly based on the Amazon Web Services access key ID signing the request for this operation. You can paginate
     * the results using the MaxItems and Marker parameters.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listMFADevices(
        ?ListMFADevicesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListMFADevicesResponse
    {
        /** @var ListMFADevicesResponse */
        return $this->executeOperation(
            ListMFADevicesOperation::instance(),
            $input ?? new ListMFADevicesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listMFADevices()}.
     *
     * @return ItemPaginator<ListMFADevicesResponse>
     */
    public function listMFADevicesPaginated(?ListMFADevicesRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListMFADevicesOperation::instance(),
            $input ?? new ListMFADevicesRequest(),
            ListMFADevicesResponse::class
        );
    }

    /**
     * Lists the tags that are attached to the specified OpenID Connect (OIDC)-compatible identity provider. The returned
     * list of tags is sorted by tag key. For more information, see About web identity federation. For more information
     * about tagging, see Tagging IAM resources in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listOpenIDConnectProviderTags(
        ListOpenIDConnectProviderTagsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListOpenIDConnectProviderTagsResponse
    {
        /** @var ListOpenIDConnectProviderTagsResponse */
        return $this->executeOperation(
            ListOpenIDConnectProviderTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listOpenIDConnectProviderTags()}.
     *
     * @return ItemPaginator<ListOpenIDConnectProviderTagsResponse>
     */
    public function listOpenIDConnectProviderTagsPaginated(ListOpenIDConnectProviderTagsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListOpenIDConnectProviderTagsOperation::instance(),
            $input,
            ListOpenIDConnectProviderTagsResponse::class
        );
    }

    /**
     * Lists information about the IAM OpenID Connect (OIDC) provider resource objects defined in the Amazon Web Services
     * account. IAM resource-listing operations return a subset of the available attributes for the resource. For example,
     * this operation does not return tags, even though they are an attribute of the returned object. To view all of the
     * information for an OIDC provider, see GetOpenIDConnectProvider.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listOpenIDConnectProviders(
        ?ListOpenIDConnectProvidersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListOpenIDConnectProvidersResponse
    {
        /** @var ListOpenIDConnectProvidersResponse */
        return $this->executeOperation(
            ListOpenIDConnectProvidersOperation::instance(),
            $input ?? new ListOpenIDConnectProvidersRequest(),
            $overrides
        );
    }

    /**
     * Lists the centralized root access features enabled for your organization. For more information, see Centrally manage
     * root access for member accounts.
     *
     * @throws AccountNotManagementOrDelegatedAdministratorException
     * @throws OrganizationNotFoundException
     * @throws OrganizationNotInAllFeaturesModeException
     * @throws ServiceAccessNotEnabledException
     * @throws IamException
     */
    public function listOrganizationsFeatures(
        ?ListOrganizationsFeaturesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListOrganizationsFeaturesResponse
    {
        /** @var ListOrganizationsFeaturesResponse */
        return $this->executeOperation(
            ListOrganizationsFeaturesOperation::instance(),
            $input ?? new ListOrganizationsFeaturesRequest(),
            $overrides
        );
    }

    /**
     * Lists all the managed policies that are available in your Amazon Web Services account, including your own
     * customer-defined managed policies and all Amazon Web Services managed policies. You can filter the list of policies
     * that is returned using the optional OnlyAttached, Scope, and PathPrefix parameters. For example, to list only the
     * customer managed policies in your Amazon Web Services account, set Scope to Local. To list only Amazon Web Services
     * managed policies, set Scope to AWS. You can paginate the results using the MaxItems and Marker parameters. For more
     * information about managed policies, see Managed policies and inline policies in the IAM User Guide. IAM
     * resource-listing operations return a subset of the available attributes for the resource. For example, this operation
     * does not return tags, even though they are an attribute of the returned object. To view all of the information for a
     * customer manged policy, see GetPolicy.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listPolicies(
        ?ListPoliciesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListPoliciesResponse
    {
        /** @var ListPoliciesResponse */
        return $this->executeOperation(
            ListPoliciesOperation::instance(),
            $input ?? new ListPoliciesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listPolicies()}.
     *
     * @return ItemPaginator<ListPoliciesResponse>
     */
    public function listPoliciesPaginated(?ListPoliciesRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListPoliciesOperation::instance(),
            $input ?? new ListPoliciesRequest(),
            ListPoliciesResponse::class
        );
    }

    /**
     * Retrieves a list of policies that the IAM identity (user, group, or role) can use to access each specified service.
     * This operation does not use other policy types when determining whether a resource could access a service. These
     * other policy types include resource-based policies, access control lists, Organizations policies, IAM permissions
     * boundaries, and STS assume role policies. It only applies permissions policy logic. For more about the evaluation of
     * policy types, see Evaluating policies in the IAM User Guide. The list of policies returned by the operation depends
     * on the ARN of the identity that you provide. User – The list of policies includes the managed and inline policies
     * that are attached to the user directly. The list also includes any additional managed and inline policies that are
     * attached to the group to which the user belongs. Group – The list of policies includes only the managed and inline
     * policies that are attached to the group directly. Policies that are attached to the group’s user are not included.
     * Role – The list of policies includes only the managed and inline policies that are attached to the role. For each
     * managed policy, this operation returns the ARN and policy name. For each inline policy, it returns the policy name
     * and the entity to which it is attached. Inline policies do not have an ARN. For more information about these policy
     * types, see Managed policies and inline policies in the IAM User Guide. Policies that are attached to users and roles
     * as permissions boundaries are not returned. To view which managed policy is currently used to set the permissions
     * boundary for a user or role, use the GetUser or GetRole operations.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function listPoliciesGrantingServiceAccess(
        ListPoliciesGrantingServiceAccessRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListPoliciesGrantingServiceAccessResponse
    {
        /** @var ListPoliciesGrantingServiceAccessResponse */
        return $this->executeOperation(
            ListPoliciesGrantingServiceAccessOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Lists the tags that are attached to the specified IAM customer managed policy. The returned list of tags is sorted by
     * tag key. For more information about tagging, see Tagging IAM resources in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listPolicyTags(
        ListPolicyTagsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListPolicyTagsResponse
    {
        /** @var ListPolicyTagsResponse */
        return $this->executeOperation(
            ListPolicyTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listPolicyTags()}.
     *
     * @return ItemPaginator<ListPolicyTagsResponse>
     */
    public function listPolicyTagsPaginated(ListPolicyTagsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListPolicyTagsOperation::instance(),
            $input,
            ListPolicyTagsResponse::class
        );
    }

    /**
     * Lists information about the versions of the specified managed policy, including the version that is currently set as
     * the policy's default version. For more information about managed policies, see Managed policies and inline policies
     * in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listPolicyVersions(
        ListPolicyVersionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListPolicyVersionsResponse
    {
        /** @var ListPolicyVersionsResponse */
        return $this->executeOperation(
            ListPolicyVersionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listPolicyVersions()}.
     *
     * @return ItemPaginator<ListPolicyVersionsResponse>
     */
    public function listPolicyVersionsPaginated(ListPolicyVersionsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListPolicyVersionsOperation::instance(),
            $input,
            ListPolicyVersionsResponse::class
        );
    }

    /**
     * Lists the names of the inline policies that are embedded in the specified IAM role. An IAM role can also have managed
     * policies attached to it. To list the managed policies that are attached to a role, use ListAttachedRolePolicies. For
     * more information about policies, see Managed policies and inline policies in the IAM User Guide. You can paginate the
     * results using the MaxItems and Marker parameters. If there are no inline policies embedded with the specified role,
     * the operation returns an empty list.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listRolePolicies(
        ListRolePoliciesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListRolePoliciesResponse
    {
        /** @var ListRolePoliciesResponse */
        return $this->executeOperation(
            ListRolePoliciesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listRolePolicies()}.
     *
     * @return ItemPaginator<ListRolePoliciesResponse>
     */
    public function listRolePoliciesPaginated(ListRolePoliciesRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListRolePoliciesOperation::instance(),
            $input,
            ListRolePoliciesResponse::class
        );
    }

    /**
     * Lists the tags that are attached to the specified role. The returned list of tags is sorted by tag key. For more
     * information about tagging, see Tagging IAM resources in the IAM User Guide.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listRoleTags(
        ListRoleTagsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListRoleTagsResponse
    {
        /** @var ListRoleTagsResponse */
        return $this->executeOperation(
            ListRoleTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listRoleTags()}.
     *
     * @return ItemPaginator<ListRoleTagsResponse>
     */
    public function listRoleTagsPaginated(ListRoleTagsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListRoleTagsOperation::instance(),
            $input,
            ListRoleTagsResponse::class
        );
    }

    /**
     * Lists the IAM roles that have the specified path prefix. If there are none, the operation returns an empty list. For
     * more information about roles, see IAM roles in the IAM User Guide. IAM resource-listing operations return a subset of
     * the available attributes for the resource. This operation does not return the following attributes, even though they
     * are an attribute of the returned object: PermissionsBoundary RoleLastUsed Tags To view all of the information for a
     * role, see GetRole. You can paginate the results using the MaxItems and Marker parameters.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listRoles(
        ?ListRolesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListRolesResponse
    {
        /** @var ListRolesResponse */
        return $this->executeOperation(
            ListRolesOperation::instance(),
            $input ?? new ListRolesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listRoles()}.
     *
     * @return ItemPaginator<ListRolesResponse>
     */
    public function listRolesPaginated(?ListRolesRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListRolesOperation::instance(),
            $input ?? new ListRolesRequest(),
            ListRolesResponse::class
        );
    }

    /**
     * Lists the tags that are attached to the specified Security Assertion Markup Language (SAML) identity provider. The
     * returned list of tags is sorted by tag key. For more information, see About SAML 2.0-based federation. For more
     * information about tagging, see Tagging IAM resources in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listSAMLProviderTags(
        ListSAMLProviderTagsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListSAMLProviderTagsResponse
    {
        /** @var ListSAMLProviderTagsResponse */
        return $this->executeOperation(
            ListSAMLProviderTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listSAMLProviderTags()}.
     *
     * @return ItemPaginator<ListSAMLProviderTagsResponse>
     */
    public function listSAMLProviderTagsPaginated(ListSAMLProviderTagsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListSAMLProviderTagsOperation::instance(),
            $input,
            ListSAMLProviderTagsResponse::class
        );
    }

    /**
     * Lists the SAML provider resource objects defined in IAM in the account. IAM resource-listing operations return a
     * subset of the available attributes for the resource. For example, this operation does not return tags, even though
     * they are an attribute of the returned object. To view all of the information for a SAML provider, see
     * GetSAMLProvider. This operation requires Signature Version 4.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listSAMLProviders(
        ?ListSAMLProvidersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListSAMLProvidersResponse
    {
        /** @var ListSAMLProvidersResponse */
        return $this->executeOperation(
            ListSAMLProvidersOperation::instance(),
            $input ?? new ListSAMLProvidersRequest(),
            $overrides
        );
    }

    /**
     * Returns information about the SSH public keys associated with the specified IAM user. If none exists, the operation
     * returns an empty list. The SSH public keys returned by this operation are used only for authenticating the IAM user
     * to an CodeCommit repository. For more information about using SSH keys to authenticate to an CodeCommit repository,
     * see Set up CodeCommit for SSH connections in the CodeCommit User Guide. Although each user is limited to a small
     * number of keys, you can still paginate the results using the MaxItems and Marker parameters.
     *
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function listSSHPublicKeys(
        ?ListSSHPublicKeysRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListSSHPublicKeysResponse
    {
        /** @var ListSSHPublicKeysResponse */
        return $this->executeOperation(
            ListSSHPublicKeysOperation::instance(),
            $input ?? new ListSSHPublicKeysRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listSSHPublicKeys()}.
     *
     * @return ItemPaginator<ListSSHPublicKeysResponse>
     */
    public function listSSHPublicKeysPaginated(?ListSSHPublicKeysRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListSSHPublicKeysOperation::instance(),
            $input ?? new ListSSHPublicKeysRequest(),
            ListSSHPublicKeysResponse::class
        );
    }

    /**
     * Lists the tags that are attached to the specified IAM server certificate. The returned list of tags is sorted by tag
     * key. For more information about tagging, see Tagging IAM resources in the IAM User Guide. For certificates in a
     * Region supported by Certificate Manager (ACM), we recommend that you don't use IAM server certificates. Instead, use
     * ACM to provision, manage, and deploy your server certificates. For more information about IAM server certificates,
     * Working with server certificates in the IAM User Guide.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listServerCertificateTags(
        ListServerCertificateTagsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListServerCertificateTagsResponse
    {
        /** @var ListServerCertificateTagsResponse */
        return $this->executeOperation(
            ListServerCertificateTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listServerCertificateTags()}.
     *
     * @return ItemPaginator<ListServerCertificateTagsResponse>
     */
    public function listServerCertificateTagsPaginated(ListServerCertificateTagsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListServerCertificateTagsOperation::instance(),
            $input,
            ListServerCertificateTagsResponse::class
        );
    }

    /**
     * Lists the server certificates stored in IAM that have the specified path prefix. If none exist, the operation returns
     * an empty list. You can paginate the results using the MaxItems and Marker parameters. For more information about
     * working with server certificates, see Working with server certificates in the IAM User Guide. This topic also
     * includes a list of Amazon Web Services services that can use the server certificates that you manage with IAM. IAM
     * resource-listing operations return a subset of the available attributes for the resource. For example, this operation
     * does not return tags, even though they are an attribute of the returned object. To view all of the information for a
     * servercertificate, see GetServerCertificate.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listServerCertificates(
        ?ListServerCertificatesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListServerCertificatesResponse
    {
        /** @var ListServerCertificatesResponse */
        return $this->executeOperation(
            ListServerCertificatesOperation::instance(),
            $input ?? new ListServerCertificatesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listServerCertificates()}.
     *
     * @return ItemPaginator<ListServerCertificatesResponse>
     */
    public function listServerCertificatesPaginated(?ListServerCertificatesRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListServerCertificatesOperation::instance(),
            $input ?? new ListServerCertificatesRequest(),
            ListServerCertificatesResponse::class
        );
    }

    /**
     * Returns information about the service-specific credentials associated with the specified IAM user. If none exists,
     * the operation returns an empty list. The service-specific credentials returned by this operation are used only for
     * authenticating the IAM user to a specific service. For more information about using service-specific credentials to
     * authenticate to an Amazon Web Services service, refer to the following docs: For service-specific credentials with
     * CodeCommit, refer to IAM credentials for CodeCommit: Git credentials, SSH keys, and Amazon Web Services access keys
     * in the IAM User Guide. For service-specific credentials with Amazon Keyspaces (for Apache Cassandra), refer to Use
     * IAM with Amazon Keyspaces (for Apache Cassandra) in the IAM User Guide. For services that support long-term API keys,
     * refer to API keys for Amazon Web Services services in the IAM User Guide.
     *
     * @throws NoSuchEntityException
     * @throws ServiceNotSupportedException
     * @throws IamException
     */
    public function listServiceSpecificCredentials(
        ?ListServiceSpecificCredentialsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListServiceSpecificCredentialsResponse
    {
        /** @var ListServiceSpecificCredentialsResponse */
        return $this->executeOperation(
            ListServiceSpecificCredentialsOperation::instance(),
            $input ?? new ListServiceSpecificCredentialsRequest(),
            $overrides
        );
    }

    /**
     * Returns information about the signing certificates associated with the specified IAM user. If none exists, the
     * operation returns an empty list. Although each user is limited to a small number of signing certificates, you can
     * still paginate the results using the MaxItems and Marker parameters. If the UserName field is not specified, the user
     * name is determined implicitly based on the Amazon Web Services access key ID used to sign the request for this
     * operation. This operation works for access keys under the Amazon Web Services account. Consequently, you can use this
     * operation to manage Amazon Web Services account root user credentials even if the Amazon Web Services account has no
     * associated users.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listSigningCertificates(
        ?ListSigningCertificatesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListSigningCertificatesResponse
    {
        /** @var ListSigningCertificatesResponse */
        return $this->executeOperation(
            ListSigningCertificatesOperation::instance(),
            $input ?? new ListSigningCertificatesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listSigningCertificates()}.
     *
     * @return ItemPaginator<ListSigningCertificatesResponse>
     */
    public function listSigningCertificatesPaginated(?ListSigningCertificatesRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListSigningCertificatesOperation::instance(),
            $input ?? new ListSigningCertificatesRequest(),
            ListSigningCertificatesResponse::class
        );
    }

    /**
     * Lists the names of the inline policies embedded in the specified IAM user. An IAM user can also have managed policies
     * attached to it. To list the managed policies that are attached to a user, use ListAttachedUserPolicies. For more
     * information about policies, see Managed policies and inline policies in the IAM User Guide. You can paginate the
     * results using the MaxItems and Marker parameters. If there are no inline policies embedded with the specified user,
     * the operation returns an empty list.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listUserPolicies(
        ListUserPoliciesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListUserPoliciesResponse
    {
        /** @var ListUserPoliciesResponse */
        return $this->executeOperation(
            ListUserPoliciesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listUserPolicies()}.
     *
     * @return ItemPaginator<ListUserPoliciesResponse>
     */
    public function listUserPoliciesPaginated(ListUserPoliciesRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListUserPoliciesOperation::instance(),
            $input,
            ListUserPoliciesResponse::class
        );
    }

    /**
     * Lists the tags that are attached to the specified IAM user. The returned list of tags is sorted by tag key. For more
     * information about tagging, see Tagging IAM resources in the IAM User Guide.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listUserTags(
        ListUserTagsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListUserTagsResponse
    {
        /** @var ListUserTagsResponse */
        return $this->executeOperation(
            ListUserTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listUserTags()}.
     *
     * @return ItemPaginator<ListUserTagsResponse>
     */
    public function listUserTagsPaginated(ListUserTagsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListUserTagsOperation::instance(),
            $input,
            ListUserTagsResponse::class
        );
    }

    /**
     * Lists the IAM users that have the specified path prefix. If no path prefix is specified, the operation returns all
     * users in the Amazon Web Services account. If there are none, the operation returns an empty list. IAM
     * resource-listing operations return a subset of the available attributes for the resource. This operation does not
     * return the following attributes, even though they are an attribute of the returned object: PermissionsBoundary Tags
     * To view all of the information for a user, see GetUser. You can paginate the results using the MaxItems and Marker
     * parameters.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listUsers(
        ?ListUsersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListUsersResponse
    {
        /** @var ListUsersResponse */
        return $this->executeOperation(
            ListUsersOperation::instance(),
            $input ?? new ListUsersRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listUsers()}.
     *
     * @return ItemPaginator<ListUsersResponse>
     */
    public function listUsersPaginated(?ListUsersRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListUsersOperation::instance(),
            $input ?? new ListUsersRequest(),
            ListUsersResponse::class
        );
    }

    /**
     * Lists the virtual MFA devices defined in the Amazon Web Services account by assignment status. If you do not specify
     * an assignment status, the operation returns a list of all virtual MFA devices. Assignment status can be Assigned,
     * Unassigned, or Any. IAM resource-listing operations return a subset of the available attributes for the resource. For
     * example, this operation does not return tags, even though they are an attribute of the returned object. To view tag
     * information for a virtual MFA device, see ListMFADeviceTags. You can paginate the results using the MaxItems and
     * Marker parameters.
     *
     * @throws IamException
     */
    public function listVirtualMFADevices(
        ?ListVirtualMFADevicesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListVirtualMFADevicesResponse
    {
        /** @var ListVirtualMFADevicesResponse */
        return $this->executeOperation(
            ListVirtualMFADevicesOperation::instance(),
            $input ?? new ListVirtualMFADevicesRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listVirtualMFADevices()}.
     *
     * @return ItemPaginator<ListVirtualMFADevicesResponse>
     */
    public function listVirtualMFADevicesPaginated(?ListVirtualMFADevicesRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListVirtualMFADevicesOperation::instance(),
            $input ?? new ListVirtualMFADevicesRequest(),
            ListVirtualMFADevicesResponse::class
        );
    }

    /**
     * Lists every outbound signer of a workload identity provider: X.509 and JWT, in every status, including retired
     * (INACTIVE) entries. For an organization-scoped provider, any account in the organization can call this operation.
     * GetWorkloadIdentityProvider also returns the provider's signers, but at most ten per credential format and without
     * retired entries. Use this operation to see every entry, for example to find retired entries to delete. One flat list
     * – SignerType on each entry tells you its format and which member of Configuration is set. Consistent order, not
     * chronological – Signers are returned in the same order on every call, but that order is not by signing time, so a
     * signer recorded later can appear before one recorded earlier. Sort on StartSigningTime if you need time order.
     * Consistent paging – Signers created or deleted between calls do not shift the page boundary, so each entry appears
     * at most once. Markers are tied to the request – A marker only works with the same provider ARN, spelled exactly as
     * in the request that returned it. A provider with no signers returns an empty list with IsTruncated set to false. You
     * can paginate the results using the MaxItems and Marker parameters. If IsTruncated is true, pass the returned Marker
     * in the next request to retrieve the next page, and repeat until IsTruncated is false.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listWorkloadIdentityProviderOutboundSigners(
        ListWorkloadIdentityProviderOutboundSignersRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListWorkloadIdentityProviderOutboundSignersResponse
    {
        /** @var ListWorkloadIdentityProviderOutboundSignersResponse */
        return $this->executeOperation(
            ListWorkloadIdentityProviderOutboundSignersOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listWorkloadIdentityProviderOutboundSigners()}.
     *
     * @return ItemPaginator<ListWorkloadIdentityProviderOutboundSignersResponse>
     */
    public function listWorkloadIdentityProviderOutboundSignersPaginated(
        ListWorkloadIdentityProviderOutboundSignersRequest $input
    ): ItemPaginator
    {
        return $this->createItemPaginator(
            ListWorkloadIdentityProviderOutboundSignersOperation::instance(),
            $input,
            ListWorkloadIdentityProviderOutboundSignersResponse::class
        );
    }

    /**
     * Lists the tags that are attached to the specified workload identity provider. If no tags are attached to the
     * specified resource, the response contains an empty list. For more information about tagging, see Tagging IAM
     * resources in the IAM User Guide. You can paginate the results using the MaxItems and Marker parameters. If
     * IsTruncated is true, pass the returned Marker in the next request to retrieve the next page.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listWorkloadIdentityProviderTags(
        ListWorkloadIdentityProviderTagsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListWorkloadIdentityProviderTagsResponse
    {
        /** @var ListWorkloadIdentityProviderTagsResponse */
        return $this->executeOperation(
            ListWorkloadIdentityProviderTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listWorkloadIdentityProviderTags()}.
     *
     * @return ItemPaginator<ListWorkloadIdentityProviderTagsResponse>
     */
    public function listWorkloadIdentityProviderTagsPaginated(
        ListWorkloadIdentityProviderTagsRequest $input
    ): ItemPaginator
    {
        return $this->createItemPaginator(
            ListWorkloadIdentityProviderTagsOperation::instance(),
            $input,
            ListWorkloadIdentityProviderTagsResponse::class
        );
    }

    /**
     * Lists the workload identity providers in one collection. If there are none, the operation returns an empty list.
     * ResourceScope selects the collection and defaults to ACCOUNT, matching the create default, so you list an
     * organization's providers by passing ORGANIZATION. You can paginate the results using the MaxItems and Marker
     * parameters.
     *
     * @throws InvalidInputException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listWorkloadIdentityProviders(
        ?ListWorkloadIdentityProvidersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListWorkloadIdentityProvidersResponse
    {
        /** @var ListWorkloadIdentityProvidersResponse */
        return $this->executeOperation(
            ListWorkloadIdentityProvidersOperation::instance(),
            $input ?? new ListWorkloadIdentityProvidersRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listWorkloadIdentityProviders()}.
     *
     * @return ItemPaginator<ListWorkloadIdentityProvidersResponse>
     */
    public function listWorkloadIdentityProvidersPaginated(
        ?ListWorkloadIdentityProvidersRequest $input = null
    ): ItemPaginator
    {
        return $this->createItemPaginator(
            ListWorkloadIdentityProvidersOperation::instance(),
            $input ?? new ListWorkloadIdentityProvidersRequest(),
            ListWorkloadIdentityProvidersResponse::class
        );
    }

    /**
     * Lists the tags that are attached to the specified workload identity template. If no tags are attached to the
     * specified resource, the response contains an empty list. For more information about tagging, see Tagging IAM
     * resources in the IAM User Guide. You can paginate the results using the MaxItems and Marker parameters. If
     * IsTruncated is true, pass the returned Marker in the next request to retrieve the next page.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listWorkloadIdentityTemplateTags(
        ListWorkloadIdentityTemplateTagsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListWorkloadIdentityTemplateTagsResponse
    {
        /** @var ListWorkloadIdentityTemplateTagsResponse */
        return $this->executeOperation(
            ListWorkloadIdentityTemplateTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listWorkloadIdentityTemplateTags()}.
     *
     * @return ItemPaginator<ListWorkloadIdentityTemplateTagsResponse>
     */
    public function listWorkloadIdentityTemplateTagsPaginated(
        ListWorkloadIdentityTemplateTagsRequest $input
    ): ItemPaginator
    {
        return $this->createItemPaginator(
            ListWorkloadIdentityTemplateTagsOperation::instance(),
            $input,
            ListWorkloadIdentityTemplateTagsResponse::class
        );
    }

    /**
     * Lists the workload identity templates under a workload identity provider. If there are none, the operation returns an
     * empty list. You can paginate the results using the MaxItems and Marker parameters.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function listWorkloadIdentityTemplates(
        ListWorkloadIdentityTemplatesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListWorkloadIdentityTemplatesResponse
    {
        /** @var ListWorkloadIdentityTemplatesResponse */
        return $this->executeOperation(
            ListWorkloadIdentityTemplatesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listWorkloadIdentityTemplates()}.
     *
     * @return ItemPaginator<ListWorkloadIdentityTemplatesResponse>
     */
    public function listWorkloadIdentityTemplatesPaginated(ListWorkloadIdentityTemplatesRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListWorkloadIdentityTemplatesOperation::instance(),
            $input,
            ListWorkloadIdentityTemplatesResponse::class
        );
    }

    /**
     * Sets account-level properties for the caller's Amazon Web Services account. Account properties are configuration
     * settings that control account-wide IAM features such as Role Manager. Specify properties as key-value pairs in
     * Namespace/PropertyName format. All properties in a single request must belong to the same namespace. Use
     * GetAccountProperties to view the current properties.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function putAccountProperties(
        PutAccountPropertiesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutAccountPropertiesResponse
    {
        /** @var PutAccountPropertiesResponse */
        return $this->executeOperation(
            PutAccountPropertiesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds or updates an inline policy document that is embedded in the specified IAM group. A user can also have managed
     * policies attached to it. To attach a managed policy to a group, use AttachGroupPolicy . To create a new managed
     * policy, use CreatePolicy . For information about policies, see Managed policies and inline policies in the IAM User
     * Guide. For information about the maximum number of inline policies that you can embed in a group, see IAM and STS
     * quotas in the IAM User Guide. Because policy documents can be large, you should use POST rather than GET when calling
     * PutGroupPolicy. For general information about using the Query API with IAM, see Making query requests in the IAM User
     * Guide.
     *
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function putGroupPolicy(PutGroupPolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            PutGroupPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds or updates the policy that is specified as the IAM role's permissions boundary. You can use an Amazon Web
     * Services managed policy or a customer managed policy to set the boundary for a role. Use the boundary to control the
     * maximum permissions that the role can have. Setting a permissions boundary is an advanced feature that can affect the
     * permissions for the role. You cannot set the boundary for a service-linked role. Policies used as permissions
     * boundaries do not provide permissions. You must also attach a permissions policy to the role. To learn how the
     * effective permissions for a role are evaluated, see IAM JSON policy evaluation logic in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws PolicyNotAttachableException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function putRolePermissionsBoundary(
        PutRolePermissionsBoundaryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            PutRolePermissionsBoundaryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds or updates an inline policy document that is embedded in the specified IAM role. When you embed an inline policy
     * in a role, the inline policy is used as part of the role's access (permissions) policy. The role's trust policy is
     * created at the same time as the role, using CreateRole . You can update a role's trust policy using
     * UpdateAssumeRolePolicy . For more information about roles, see IAM roles in the IAM User Guide. A role can also have
     * a managed policy attached to it. To attach a managed policy to a role, use AttachRolePolicy . To create a new managed
     * policy, use CreatePolicy . For information about policies, see Managed policies and inline policies in the IAM User
     * Guide. For information about the maximum number of inline policies that you can embed with a role, see IAM and STS
     * quotas in the IAM User Guide. Because policy documents can be large, you should use POST rather than GET when calling
     * PutRolePolicy. For general information about using the Query API with IAM, see Making query requests in the IAM User
     * Guide.
     *
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function putRolePolicy(PutRolePolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            PutRolePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds or updates the policy that is specified as the IAM user's permissions boundary. You can use an Amazon Web
     * Services managed policy or a customer managed policy to set the boundary for a user. Use the boundary to control the
     * maximum permissions that the user can have. Setting a permissions boundary is an advanced feature that can affect the
     * permissions for the user. Policies that are used as permissions boundaries do not provide permissions. You must also
     * attach a permissions policy to the user. To learn how the effective permissions for a user are evaluated, see IAM
     * JSON policy evaluation logic in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws PolicyNotAttachableException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function putUserPermissionsBoundary(
        PutUserPermissionsBoundaryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            PutUserPermissionsBoundaryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds or updates an inline policy document that is embedded in the specified IAM user. An IAM user can also have a
     * managed policy attached to it. To attach a managed policy to a user, use AttachUserPolicy . To create a new managed
     * policy, use CreatePolicy . For information about policies, see Managed policies and inline policies in the IAM User
     * Guide. For information about the maximum number of inline policies that you can embed in a user, see IAM and STS
     * quotas in the IAM User Guide. Because policy documents can be large, you should use POST rather than GET when calling
     * PutUserPolicy. For general information about using the Query API with IAM, see Making query requests in the IAM User
     * Guide.
     *
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function putUserPolicy(PutUserPolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            PutUserPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Attaches a resource policy to a workload identity provider, or replaces the one attached. A provider carries at most
     * one resource policy, and the policy is a property of the provider rather than a resource of its own. A member account
     * binding to an organization-scoped provider needs a matching Allow here for iam:AssociateWorkloadIdentityTemplate or
     * iam:DisassociateWorkloadIdentityTemplate, in addition to its own identity policy.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function putWorkloadIdentityProviderResourcePolicy(
        PutWorkloadIdentityProviderResourcePolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutWorkloadIdentityProviderResourcePolicyResponse
    {
        /** @var PutWorkloadIdentityProviderResourcePolicyResponse */
        return $this->executeOperation(
            PutWorkloadIdentityProviderResourcePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets a workload identity template's attestation policy. The operation is an upsert, so any previous policy is
     * superseded.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function putWorkloadIdentityTemplateAttestationPolicy(
        PutWorkloadIdentityTemplateAttestationPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutWorkloadIdentityTemplateAttestationPolicyResponse
    {
        /** @var PutWorkloadIdentityTemplateAttestationPolicyResponse */
        return $this->executeOperation(
            PutWorkloadIdentityTemplateAttestationPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Rejects a delegation request, denying the requested temporary access. Once a request is rejected, it cannot be
     * accepted or updated later. Rejected requests expire after 7 days. When rejecting a request, an optional explanation
     * can be added using the Notes request parameter. For more details, see Managing Permissions for Delegation Requests.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function rejectDelegationRequest(
        RejectDelegationRequestRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            RejectDelegationRequestOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified client ID (also known as audience) from the list of client IDs registered for the specified IAM
     * OpenID Connect (OIDC) provider resource object. This operation is idempotent; it does not fail or return an error if
     * you try to remove a client ID that does not exist.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function removeClientIDFromOpenIDConnectProvider(
        RemoveClientIDFromOpenIDConnectProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            RemoveClientIDFromOpenIDConnectProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified IAM role from the specified Amazon EC2 instance profile. Make sure that you do not have any
     * Amazon EC2 instances running with the role you are about to remove from the instance profile. Removing a role from an
     * instance profile that is associated with a running instance might break any applications running on the instance. For
     * more information about roles, see IAM roles in the IAM User Guide. For more information about instance profiles, see
     * Using instance profiles in the IAM User Guide.
     *
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function removeRoleFromInstanceProfile(
        RemoveRoleFromInstanceProfileRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            RemoveRoleFromInstanceProfileOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified user from the specified group.
     *
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function removeUserFromGroup(
        RemoveUserFromGroupRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            RemoveUserFromGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Resets the password for a service-specific credential. The new password is Amazon Web Services generated and
     * cryptographically strong. It cannot be configured by the user. Resetting the password immediately invalidates the
     * previous password associated with this user.
     *
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function resetServiceSpecificCredential(
        ResetServiceSpecificCredentialRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ResetServiceSpecificCredentialResponse
    {
        /** @var ResetServiceSpecificCredentialResponse */
        return $this->executeOperation(
            ResetServiceSpecificCredentialOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Synchronizes the specified MFA device with its IAM resource object on the Amazon Web Services servers. For more
     * information about creating and working with virtual MFA devices, see Using a virtual MFA device in the IAM User
     * Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidAuthenticationCodeException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function resyncMFADevice(ResyncMFADeviceRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            ResyncMFADeviceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sends the exchange token for an accepted delegation request. The exchange token is sent to the partner via an
     * asynchronous notification channel, established by the partner. The delegation request must be in the ACCEPTED state
     * when calling this API. After the SendDelegationToken API call is successful, the request transitions to a FINALIZED
     * state and cannot be rolled back. However, a user may reject an accepted request before the SendDelegationToken API is
     * called. For more details, see Managing Permissions for Delegation Requests.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function sendDelegationToken(
        SendDelegationTokenRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            SendDelegationTokenOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets the specified version of the specified policy as the policy's default (operative) version. This operation
     * affects all users, groups, and roles that the policy is attached to. To list the users, groups, and roles that the
     * policy is attached to, use ListEntitiesForPolicy. For information about managed policies, see Managed policies and
     * inline policies in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function setDefaultPolicyVersion(
        SetDefaultPolicyVersionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            SetDefaultPolicyVersionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets the specified version of the global endpoint token as the token version used for the Amazon Web Services
     * account. By default, Security Token Service (STS) is available as a global service, and all STS requests go to a
     * single endpoint at https://sts.amazonaws.com. Amazon Web Services recommends using Regional STS endpoints to reduce
     * latency, build in redundancy, and increase session token availability. For information about Regional endpoints for
     * STS, see Security Token Service endpoints and quotas in the Amazon Web Services General Reference. If you make an STS
     * call to the global endpoint, the resulting session tokens might be valid in some Regions but not others. It depends
     * on the version that is set in this operation. Version 1 tokens are valid only in Amazon Web Services Regions that are
     * available by default. These tokens do not work in manually enabled Regions, such as Asia Pacific (Hong Kong). Version
     * 2 tokens are valid in all Regions. However, version 2 tokens are longer and might affect systems where you
     * temporarily store tokens. For information, see Activating and deactivating STS in an Amazon Web Services Region in
     * the IAM User Guide. To view the current session token version, see the GlobalEndpointTokenVersion entry in the
     * response of the GetAccountSummary operation.
     *
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function setSecurityTokenServicePreferences(
        SetSecurityTokenServicePreferencesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            SetSecurityTokenServicePreferencesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Simulate how a set of IAM policies and optionally a resource-based policy works with a list of API operations and
     * Amazon Web Services resources to determine the policies' effective permissions. The policies are provided as strings.
     * The simulation does not perform the API operations; it only checks the authorization to determine if the simulated
     * policies allow or deny the operations. You can simulate resources that don't exist in your account. If you want to
     * simulate existing policies that are attached to an IAM user, group, or role, use SimulatePrincipalPolicy instead.
     * Context keys are variables that are maintained by Amazon Web Services and its services and which provide details
     * about the context of an API query request. You can use the Condition element of an IAM policy to evaluate context
     * keys. To get the list of context keys that the policies require for correct simulation, use
     * GetContextKeysForCustomPolicy. If the output is long, you can use MaxItems and Marker parameters to paginate the
     * results. The IAM policy simulator evaluates statements in identity-based policies, service control policies (SCPs)
     * including their condition keys and resource scoping, and the inputs that you provide during simulation. The policy
     * simulator results can differ from your live Amazon Web Services environment. We recommend that you check your
     * policies against your live Amazon Web Services environment after testing using the policy simulator to confirm that
     * you have the desired results. For more information about using the policy simulator, see Testing IAM policies with
     * the IAM policy simulator in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws PolicyEvaluationException
     * @throws IamException
     */
    public function simulateCustomPolicy(
        SimulateCustomPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): SimulatePolicyResponse
    {
        /** @var SimulatePolicyResponse */
        return $this->executeOperation(
            SimulateCustomPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::simulateCustomPolicy()}.
     *
     * @return ItemPaginator<SimulatePolicyResponse>
     */
    public function simulateCustomPolicyPaginated(SimulateCustomPolicyRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            SimulateCustomPolicyOperation::instance(),
            $input,
            SimulatePolicyResponse::class
        );
    }

    /**
     * Simulate how a set of IAM policies attached to an IAM entity works with a list of API operations and Amazon Web
     * Services resources to determine the policies' effective permissions. The entity can be an IAM user, group, or role.
     * If you specify a user, then the simulation also includes all of the policies that are attached to groups that the
     * user belongs to. You can simulate resources that don't exist in your account. You can optionally include a list of
     * one or more additional policies specified as strings to include in the simulation. If you want to simulate only
     * policies specified as strings, use SimulateCustomPolicy instead. You can also optionally include one resource-based
     * policy to be evaluated with each of the resources included in the simulation for IAM users only. The simulation does
     * not perform the API operations; it only checks the authorization to determine if the simulated policies allow or deny
     * the operations. For cross-account simulations, EvalDecisionDetails returns the decision for each policy type
     * (identity-based policy, resource-based policy, and permissions boundary). This helps you identify which policy type
     * is responsible for an allow or deny decision when policies span multiple accounts. Note: This operation discloses
     * information about the permissions granted to other users. If you do not want users to see other user's permissions,
     * then consider allowing them to use SimulateCustomPolicy instead. Context keys are variables maintained by Amazon Web
     * Services and its services that provide details about the context of an API query request. You can use the Condition
     * element of an IAM policy to evaluate context keys. To get the list of context keys that the policies require for
     * correct simulation, use GetContextKeysForPrincipalPolicy. If the output is long, you can use the MaxItems and Marker
     * parameters to paginate the results. The IAM policy simulator evaluates statements in identity-based policies, service
     * control policies (SCPs) including their condition keys and resource scoping, and the inputs that you provide during
     * simulation. The policy simulator results can differ from your live Amazon Web Services environment. We recommend that
     * you check your policies against your live Amazon Web Services environment after testing using the policy simulator to
     * confirm that you have the desired results. For more information about using the policy simulator, see Testing IAM
     * policies with the IAM policy simulator in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws PolicyEvaluationException
     * @throws IamException
     */
    public function simulatePrincipalPolicy(
        SimulatePrincipalPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): SimulatePolicyResponse
    {
        /** @var SimulatePolicyResponse */
        return $this->executeOperation(
            SimulatePrincipalPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::simulatePrincipalPolicy()}.
     *
     * @return ItemPaginator<SimulatePolicyResponse>
     */
    public function simulatePrincipalPolicyPaginated(SimulatePrincipalPolicyRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            SimulatePrincipalPolicyOperation::instance(),
            $input,
            SimulatePolicyResponse::class
        );
    }

    /**
     * Adds one or more tags to an IAM instance profile. If a tag with the same key name already exists, then that tag is
     * overwritten with the new value. Each tag consists of a key name and an associated value. By assigning tags to your
     * resources, you can do the following: Administrative grouping and discovery - Attach tags to resources to aid in
     * organization and search. For example, you could search for all resources with the key name Project and the value
     * MyImportantProject. Or search for all resources with the key name Cost Center and the value 41200. Access control -
     * Include tags in IAM user-based and resource-based policies. You can use tags to restrict access to only an IAM
     * instance profile that has a specified tag attached. For examples of policies that show how to use tags to control
     * access, see Control access using IAM tags in the IAM User Guide. If any one of the tags is invalid or if you exceed
     * the allowed maximum number of tags, then the entire request fails and the resource is not created. For more
     * information about tagging, see Tagging IAM resources in the IAM User Guide. Amazon Web Services always interprets the
     * tag Value as a single string. If you need to store an array, you can store comma-separated values in the string.
     * However, you must interpret the value in your code.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function tagInstanceProfile(TagInstanceProfileRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            TagInstanceProfileOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds one or more tags to an IAM virtual multi-factor authentication (MFA) device. If a tag with the same key name
     * already exists, then that tag is overwritten with the new value. A tag consists of a key name and an associated
     * value. By assigning tags to your resources, you can do the following: Administrative grouping and discovery - Attach
     * tags to resources to aid in organization and search. For example, you could search for all resources with the key
     * name Project and the value MyImportantProject. Or search for all resources with the key name Cost Center and the
     * value 41200. Access control - Include tags in IAM user-based and resource-based policies. You can use tags to
     * restrict access to only an IAM virtual MFA device that has a specified tag attached. For examples of policies that
     * show how to use tags to control access, see Control access using IAM tags in the IAM User Guide. If any one of the
     * tags is invalid or if you exceed the allowed maximum number of tags, then the entire request fails and the resource
     * is not created. For more information about tagging, see Tagging IAM resources in the IAM User Guide. Amazon Web
     * Services always interprets the tag Value as a single string. If you need to store an array, you can store
     * comma-separated values in the string. However, you must interpret the value in your code.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function tagMFADevice(TagMFADeviceRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            TagMFADeviceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds one or more tags to an OpenID Connect (OIDC)-compatible identity provider. For more information about these
     * providers, see About web identity federation. If a tag with the same key name already exists, then that tag is
     * overwritten with the new value. A tag consists of a key name and an associated value. By assigning tags to your
     * resources, you can do the following: Administrative grouping and discovery - Attach tags to resources to aid in
     * organization and search. For example, you could search for all resources with the key name Project and the value
     * MyImportantProject. Or search for all resources with the key name Cost Center and the value 41200. Access control -
     * Include tags in IAM identity-based and resource-based policies. You can use tags to restrict access to only an OIDC
     * provider that has a specified tag attached. For examples of policies that show how to use tags to control access, see
     * Control access using IAM tags in the IAM User Guide. If any one of the tags is invalid or if you exceed the allowed
     * maximum number of tags, then the entire request fails and the resource is not created. For more information about
     * tagging, see Tagging IAM resources in the IAM User Guide. Amazon Web Services always interprets the tag Value as a
     * single string. If you need to store an array, you can store comma-separated values in the string. However, you must
     * interpret the value in your code.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function tagOpenIDConnectProvider(
        TagOpenIDConnectProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            TagOpenIDConnectProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds one or more tags to an IAM customer managed policy. If a tag with the same key name already exists, then that
     * tag is overwritten with the new value. A tag consists of a key name and an associated value. By assigning tags to
     * your resources, you can do the following: Administrative grouping and discovery - Attach tags to resources to aid in
     * organization and search. For example, you could search for all resources with the key name Project and the value
     * MyImportantProject. Or search for all resources with the key name Cost Center and the value 41200. Access control -
     * Include tags in IAM user-based and resource-based policies. You can use tags to restrict access to only an IAM
     * customer managed policy that has a specified tag attached. For examples of policies that show how to use tags to
     * control access, see Control access using IAM tags in the IAM User Guide. If any one of the tags is invalid or if you
     * exceed the allowed maximum number of tags, then the entire request fails and the resource is not created. For more
     * information about tagging, see Tagging IAM resources in the IAM User Guide. Amazon Web Services always interprets the
     * tag Value as a single string. If you need to store an array, you can store comma-separated values in the string.
     * However, you must interpret the value in your code.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function tagPolicy(TagPolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            TagPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds one or more tags to an IAM role. The role can be a regular role or a service-linked role. If a tag with the same
     * key name already exists, then that tag is overwritten with the new value. A tag consists of a key name and an
     * associated value. By assigning tags to your resources, you can do the following: Administrative grouping and
     * discovery - Attach tags to resources to aid in organization and search. For example, you could search for all
     * resources with the key name Project and the value MyImportantProject. Or search for all resources with the key name
     * Cost Center and the value 41200. Access control - Include tags in IAM user-based and resource-based policies. You can
     * use tags to restrict access to only an IAM role that has a specified tag attached. You can also restrict access to
     * only those resources that have a certain tag attached. For examples of policies that show how to use tags to control
     * access, see Control access using IAM tags in the IAM User Guide. Cost allocation - Use tags to help track which
     * individuals and teams are using which Amazon Web Services resources. If any one of the tags is invalid or if you
     * exceed the allowed maximum number of tags, then the entire request fails and the resource is not created. For more
     * information about tagging, see Tagging IAM resources in the IAM User Guide. Amazon Web Services always interprets the
     * tag Value as a single string. If you need to store an array, you can store comma-separated values in the string.
     * However, you must interpret the value in your code. For more information about tagging, see Tagging IAM identities in
     * the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function tagRole(TagRoleRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            TagRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds one or more tags to a Security Assertion Markup Language (SAML) identity provider. For more information about
     * these providers, see About SAML 2.0-based federation . If a tag with the same key name already exists, then that tag
     * is overwritten with the new value. A tag consists of a key name and an associated value. By assigning tags to your
     * resources, you can do the following: Administrative grouping and discovery - Attach tags to resources to aid in
     * organization and search. For example, you could search for all resources with the key name Project and the value
     * MyImportantProject. Or search for all resources with the key name Cost Center and the value 41200. Access control -
     * Include tags in IAM user-based and resource-based policies. You can use tags to restrict access to only a SAML
     * identity provider that has a specified tag attached. For examples of policies that show how to use tags to control
     * access, see Control access using IAM tags in the IAM User Guide. If any one of the tags is invalid or if you exceed
     * the allowed maximum number of tags, then the entire request fails and the resource is not created. For more
     * information about tagging, see Tagging IAM resources in the IAM User Guide. Amazon Web Services always interprets the
     * tag Value as a single string. If you need to store an array, you can store comma-separated values in the string.
     * However, you must interpret the value in your code.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function tagSAMLProvider(TagSAMLProviderRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            TagSAMLProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds one or more tags to an IAM server certificate. If a tag with the same key name already exists, then that tag is
     * overwritten with the new value. For certificates in a Region supported by Certificate Manager (ACM), we recommend
     * that you don't use IAM server certificates. Instead, use ACM to provision, manage, and deploy your server
     * certificates. For more information about IAM server certificates, Working with server certificates in the IAM User
     * Guide. A tag consists of a key name and an associated value. By assigning tags to your resources, you can do the
     * following: Administrative grouping and discovery - Attach tags to resources to aid in organization and search. For
     * example, you could search for all resources with the key name Project and the value MyImportantProject. Or search for
     * all resources with the key name Cost Center and the value 41200. Access control - Include tags in IAM user-based and
     * resource-based policies. You can use tags to restrict access to only a server certificate that has a specified tag
     * attached. For examples of policies that show how to use tags to control access, see Control access using IAM tags in
     * the IAM User Guide. Cost allocation - Use tags to help track which individuals and teams are using which Amazon Web
     * Services resources. If any one of the tags is invalid or if you exceed the allowed maximum number of tags, then the
     * entire request fails and the resource is not created. For more information about tagging, see Tagging IAM resources
     * in the IAM User Guide. Amazon Web Services always interprets the tag Value as a single string. If you need to store
     * an array, you can store comma-separated values in the string. However, you must interpret the value in your code.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function tagServerCertificate(
        TagServerCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            TagServerCertificateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds one or more tags to an IAM user. If a tag with the same key name already exists, then that tag is overwritten
     * with the new value. A tag consists of a key name and an associated value. By assigning tags to your resources, you
     * can do the following: Administrative grouping and discovery - Attach tags to resources to aid in organization and
     * search. For example, you could search for all resources with the key name Project and the value MyImportantProject.
     * Or search for all resources with the key name Cost Center and the value 41200. Access control - Include tags in IAM
     * identity-based and resource-based policies. You can use tags to restrict access to only an IAM requesting user that
     * has a specified tag attached. You can also restrict access to only those resources that have a certain tag attached.
     * For examples of policies that show how to use tags to control access, see Control access using IAM tags in the IAM
     * User Guide. Cost allocation - Use tags to help track which individuals and teams are using which Amazon Web Services
     * resources. If any one of the tags is invalid or if you exceed the allowed maximum number of tags, then the entire
     * request fails and the resource is not created. For more information about tagging, see Tagging IAM resources in the
     * IAM User Guide. Amazon Web Services always interprets the tag Value as a single string. If you need to store an
     * array, you can store comma-separated values in the string. However, you must interpret the value in your code. For
     * more information about tagging, see Tagging IAM identities in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function tagUser(TagUserRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            TagUserOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds tags to the specified workload identity provider. A supplied key replaces the value of an existing tag with that
     * key, and tags with other keys are unchanged. Tag keys are case sensitive. A request that would leave the provider
     * with two tag keys that differ only in case is rejected with InvalidInputException, whether both keys are in the
     * request or one is already attached. For more information about tagging, see Tagging IAM resources in the IAM User
     * Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function tagWorkloadIdentityProvider(
        TagWorkloadIdentityProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            TagWorkloadIdentityProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds tags to the specified workload identity template. A supplied key replaces the value of an existing tag with that
     * key, and tags with other keys are unchanged. Tag keys are case sensitive. A request that would leave the template
     * with two tag keys that differ only in case is rejected with InvalidInputException, whether both keys are in the
     * request or one is already attached. For more information about tagging, see Tagging IAM resources in the IAM User
     * Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function tagWorkloadIdentityTemplate(
        TagWorkloadIdentityTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            TagWorkloadIdentityTemplateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified tags from the IAM instance profile. For more information about tagging, see Tagging IAM
     * resources in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function untagInstanceProfile(
        UntagInstanceProfileRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UntagInstanceProfileOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified tags from the IAM virtual multi-factor authentication (MFA) device. For more information about
     * tagging, see Tagging IAM resources in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function untagMFADevice(UntagMFADeviceRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UntagMFADeviceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified tags from the specified OpenID Connect (OIDC)-compatible identity provider in IAM. For more
     * information about OIDC providers, see About web identity federation. For more information about tagging, see Tagging
     * IAM resources in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function untagOpenIDConnectProvider(
        UntagOpenIDConnectProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UntagOpenIDConnectProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified tags from the customer managed policy. For more information about tagging, see Tagging IAM
     * resources in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function untagPolicy(UntagPolicyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UntagPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified tags from the role. For more information about tagging, see Tagging IAM resources in the IAM
     * User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function untagRole(UntagRoleRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UntagRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified tags from the specified Security Assertion Markup Language (SAML) identity provider in IAM. For
     * more information about these providers, see About web identity federation. For more information about tagging, see
     * Tagging IAM resources in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function untagSAMLProvider(UntagSAMLProviderRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UntagSAMLProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified tags from the IAM server certificate. For more information about tagging, see Tagging IAM
     * resources in the IAM User Guide. For certificates in a Region supported by Certificate Manager (ACM), we recommend
     * that you don't use IAM server certificates. Instead, use ACM to provision, manage, and deploy your server
     * certificates. For more information about IAM server certificates, Working with server certificates in the IAM User
     * Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function untagServerCertificate(
        UntagServerCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UntagServerCertificateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified tags from the user. For more information about tagging, see Tagging IAM resources in the IAM
     * User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function untagUser(UntagUserRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UntagUserOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified tag keys from the workload identity provider. In a valid request, IAM ignores keys that are not
     * attached to the resource. For more information about tagging, see Tagging IAM resources in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function untagWorkloadIdentityProvider(
        UntagWorkloadIdentityProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UntagWorkloadIdentityProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the specified tag keys from the workload identity template. In a valid request, IAM ignores keys that are not
     * attached to the resource. For more information about tagging, see Tagging IAM resources in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function untagWorkloadIdentityTemplate(
        UntagWorkloadIdentityTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UntagWorkloadIdentityTemplateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Changes the status of the specified access key from Active to Inactive, or vice versa. This operation can be used to
     * disable a user's key as part of a key rotation workflow. If the UserName is not specified, the user name is
     * determined implicitly based on the Amazon Web Services access key ID used to sign the request. If a temporary access
     * key is used, then UserName is required. If a long-term key is assigned to the user, then UserName is not required.
     * This operation works for access keys under the Amazon Web Services account. Consequently, you can use this operation
     * to manage Amazon Web Services account root user credentials even if the Amazon Web Services account has no associated
     * users. For information about rotating keys, see Managing keys and certificates in the IAM User Guide.
     *
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateAccessKey(UpdateAccessKeyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateAccessKeyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the password policy settings for the Amazon Web Services account. This operation does not support partial
     * updates. No parameters are required, but if you do not specify a parameter, that parameter's value reverts to its
     * default value. See the Request Parameters section for each parameter's default value. Also note that some parameters
     * do not allow the default parameter to be explicitly set. Instead, to invoke the default value, do not include that
     * parameter when you invoke the operation. For more information about using a password policy, see Managing an IAM
     * password policy in the IAM User Guide.
     *
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateAccountPasswordPolicy(
        ?UpdateAccountPasswordPolicyRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateAccountPasswordPolicyOperation::instance(),
            $input ?? new UpdateAccountPasswordPolicyRequest(),
            $overrides
        );
    }

    /**
     * Updates the policy that grants an IAM entity permission to assume a role. This is typically referred to as the "role
     * trust policy". For more information about roles, see Using roles to delegate permissions and federate identities.
     *
     * @throws LimitExceededException
     * @throws MalformedPolicyDocumentException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function updateAssumeRolePolicy(
        UpdateAssumeRolePolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateAssumeRolePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates an existing delegation request with additional information. When the delegation request is updated, it
     * reaches the PENDING_APPROVAL state. Once a delegation request has an owner, that owner gets a default permission to
     * update the delegation request. For more details, see Managing Permissions for Delegation Requests.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateDelegationRequest(
        UpdateDelegationRequestRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateDelegationRequestOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the name and/or the path of the specified IAM group. You should understand the implications of changing a
     * group's path or name. For more information, see Renaming users and groups in the IAM User Guide. The person making
     * the request (the principal), must have permission to change the role group with the old name and the new name. For
     * example, to change the group named Managers to MGRs, the principal must have a policy that allows them to update both
     * groups. If the principal has permission to update the Managers group, but not the MGRs group, then the update fails.
     * For more information about permissions, see Access management.
     *
     * @throws EntityAlreadyExistsException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateGroup(UpdateGroupRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateGroupOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Changes the password or the maximum sign-in session duration for the specified IAM user. You can use the CLI, the
     * Amazon Web Services API, or the Users page in the IAM console to change the password for any IAM user. Use
     * ChangePassword to change your own password in the My Security Credentials page in the Amazon Web Services Management
     * Console. For more information about modifying passwords, see Managing passwords in the IAM User Guide.
     *
     * @throws EntityTemporarilyUnmodifiableException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws PasswordPolicyViolationException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateLoginProfile(UpdateLoginProfileRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateLoginProfileOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the configuration of an existing IAM OpenID Connect (OIDC) identity provider resource object. Use this
     * operation to set, change, or remove the trusted identity propagation context provider, and to associate or
     * disassociate an IAM Identity Center instance with the provider. This operation does not update the OIDC provider's
     * server certificate thumbprints. Thumbprints are managed only by the UpdateOpenIDConnectProviderThumbprint operation.
     * To change a provider's thumbprints, call that operation instead. To remove a configuration rather than replace it,
     * use the RemoveContextProvider and RemoveIdentityCenterInstance parameters. For each configuration, provide either the
     * new value or the corresponding Remove flag in a single request, but not both. For example, specifying both
     * ContextProvider and RemoveContextProvider in the same request is not allowed. A single request can change either the
     * context provider or the IAM Identity Center association, but not both. To change both, make separate
     * UpdateOpenIDConnectProvider requests. To remove the context provider, first remove the IAM Identity Center
     * association in a separate request. To control who can configure trusted identity propagation on an OIDC provider, use
     * the iam:EnableIdentityPropagation, iam:EnableIdentityCenterAssociation, iam:ResourceIdentityProviderIssuers,
     * iam:RequestIdentityCenterInstanceArn, and iam:ResourceIdentityCenterInstanceArn condition keys in IAM policies. The
     * Request keys contain the values in the request. The Resource keys contain the values stored on the provider.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateOpenIDConnectProvider(
        UpdateOpenIDConnectProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateOpenIDConnectProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Replaces the existing list of server certificate thumbprints associated with an OpenID Connect (OIDC) provider
     * resource object with a new list of thumbprints. The list that you pass with this operation completely replaces the
     * existing list of thumbprints. (The lists are not merged.) Typically, you need to update a thumbprint only when the
     * identity provider certificate changes, which occurs rarely. However, if the provider's certificate does change, any
     * attempt to assume an IAM role that specifies the OIDC provider as a principal fails until the certificate thumbprint
     * is updated. Amazon Web Services secures communication with OIDC identity providers (IdPs) using our library of
     * trusted root certificate authorities (CAs) to verify the JSON Web Key Set (JWKS) endpoint's TLS certificate. If your
     * OIDC IdP relies on a certificate that is not signed by one of these trusted CAs, only then we secure communication
     * using the thumbprints set in the IdP's configuration. Trust for the OIDC provider is derived from the provider
     * certificate and is validated by the thumbprint. Therefore, it is best to limit access to the
     * UpdateOpenIDConnectProviderThumbprint operation to highly privileged users.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateOpenIDConnectProviderThumbprint(
        UpdateOpenIDConnectProviderThumbprintRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateOpenIDConnectProviderThumbprintOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the description, maximum session duration, or maximum sign-in session duration of a role. You cannot change
     * the maximum sign-in session duration of a service-linked role.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function updateRole(UpdateRoleRequest $input, ?RequestOverrideConfig $overrides = null): UpdateRoleResponse
    {
        /** @var UpdateRoleResponse */
        return $this->executeOperation(
            UpdateRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Use UpdateRole instead. Modifies only the description of a role. This operation performs the same function as the
     * Description parameter in the UpdateRole operation.
     *
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws UnmodifiableEntityException
     * @throws IamException
     */
    public function updateRoleDescription(
        UpdateRoleDescriptionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateRoleDescriptionResponse
    {
        /** @var UpdateRoleDescriptionResponse */
        return $this->executeOperation(
            UpdateRoleDescriptionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the metadata document, SAML encryption settings, and private keys for an existing SAML provider. To rotate
     * private keys, add your new private key and then remove the old key in a separate request. You can also use this
     * operation to set, change, or remove the trusted identity propagation context provider, and to associate or
     * disassociate an IAM Identity Center instance with the provider. To remove a configuration rather than replace it, use
     * the RemoveContextProvider and RemoveIdentityCenterInstance parameters. For each configuration, provide either the new
     * value or the corresponding Remove flag in a single request, but not both. A single request can change either the
     * context provider or the provider metadata, but not both. Provider metadata includes the SAML metadata document,
     * assertion encryption mode, private keys, and IAM Identity Center association. To change both, make separate
     * UpdateSAMLProvider requests. To remove the context provider, first remove the IAM Identity Center association in a
     * separate request. To control who can configure trusted identity propagation on a SAML provider, use the
     * iam:EnableIdentityPropagation, iam:EnableIdentityCenterAssociation, iam:RequestIdentityProviderIssuers,
     * iam:ResourceIdentityProviderIssuers, iam:RequestIdentityCenterInstanceArn, and iam:ResourceIdentityCenterInstanceArn
     * condition keys in IAM policies. The Request keys contain the values in the request. The Resource keys contain the
     * values stored on the provider.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateSAMLProvider(
        UpdateSAMLProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateSAMLProviderResponse
    {
        /** @var UpdateSAMLProviderResponse */
        return $this->executeOperation(
            UpdateSAMLProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets the status of an IAM user's SSH public key to active or inactive. SSH public keys that are inactive cannot be
     * used for authentication. This operation can be used to disable a user's SSH public key as part of a key rotation work
     * flow. The SSH public key affected by this operation is used only for authenticating the associated IAM user to an
     * CodeCommit repository. For more information about using SSH keys to authenticate to an CodeCommit repository, see Set
     * up CodeCommit for SSH connections in the CodeCommit User Guide.
     *
     * @throws InvalidInputException
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function updateSSHPublicKey(UpdateSSHPublicKeyRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateSSHPublicKeyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the name and/or the path of the specified server certificate stored in IAM. For more information about
     * working with server certificates, see Working with server certificates in the IAM User Guide. This topic also
     * includes a list of Amazon Web Services services that can use the server certificates that you manage with IAM. You
     * should understand the implications of changing a server certificate's path or name. For more information, see
     * Renaming a server certificate in the IAM User Guide. The person making the request (the principal), must have
     * permission to change the server certificate with the old name and the new name. For example, to change the
     * certificate named ProductionCert to ProdCert, the principal must have a policy that allows them to update both
     * certificates. If the principal has permission to update the ProductionCert group, but not the ProdCert certificate,
     * then the update fails. For more information about permissions, see Access management in the IAM User Guide.
     *
     * @throws EntityAlreadyExistsException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateServerCertificate(
        UpdateServerCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateServerCertificateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets the status of a service-specific credential to Active or Inactive. Service-specific credentials that are
     * inactive cannot be used for authentication to the service. This operation can be used to disable a user's
     * service-specific credential as part of a credential rotation work flow.
     *
     * @throws NoSuchEntityException
     * @throws IamException
     */
    public function updateServiceSpecificCredential(
        UpdateServiceSpecificCredentialRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateServiceSpecificCredentialOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Changes the status of the specified user signing certificate from active to disabled, or vice versa. This operation
     * can be used to disable an IAM user's signing certificate as part of a certificate rotation work flow. If the UserName
     * field is not specified, the user name is determined implicitly based on the Amazon Web Services access key ID used to
     * sign the request. This operation works for access keys under the Amazon Web Services account. Consequently, you can
     * use this operation to manage Amazon Web Services account root user credentials even if the Amazon Web Services
     * account has no associated users.
     *
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateSigningCertificate(
        UpdateSigningCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateSigningCertificateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the name and/or the path of the specified IAM user. You should understand the implications of changing an IAM
     * user's path or name. For more information, see Renaming an IAM user and Renaming an IAM group in the IAM User Guide.
     * To change a user name, the requester must have appropriate permissions on both the source object and the target
     * object. For example, to change Bob to Robert, the entity making the request must have permission on Bob and Robert,
     * or must have permission on all (*). For more information about permissions, see Permissions and policies.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws EntityTemporarilyUnmodifiableException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateUser(UpdateUserRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UpdateUserOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Rotates the X.509 outbound signer in a slot to a different Amazon Web Services Private CA certificate authority with
     * the same key algorithm. You can also use it to cancel or re-time a rotation that is already in progress. For an
     * organization-scoped provider, only the organization's management account or a delegated administrator can call this
     * operation. The certificate authority you specify determines what happens: A new authority – IAM adds a new entry
     * that starts signing after SigningDelayInHours. The current signer keeps signing until that moment and then stops, so
     * there is no gap and no overlap in signing. The current signer stays VALIDATING for 12 hours after it stops, then
     * becomes INACTIVE. The authority that is currently signing – If a rotation is pending, IAM cancels it and signing
     * continues without interruption. If no rotation is pending, the request makes no change. The authority that is being
     * rotated in – This changes the rotation's timing. Its start time moves to now plus SigningDelayInHours, and the
     * current signer stops at that same moment. IAM adds no entry. You can shorten the delay, and IAM does not check that
     * the delay leaves verifiers enough time to obtain the new trust material. An authority whose entry in the slot has
     * stopped signing – An entry that is disabled, VALIDATING or INACTIVE attaches again as the incoming signer,
     * following the rotation process above. A slot holds at most five entries. When a rotation would exceed that, IAM first
     * deletes the oldest INACTIVE entries in the slot, calling DeleteWorkloadIdentityProviderOutboundSigner on your behalf.
     * Those deletions are permanent even if the rotation then fails. If there are not enough INACTIVE entries, the request
     * fails with LimitExceededException. This operation only rotates within a slot. The certificate authority must
     * therefore use the same key algorithm as the slot's signer, and it must meet the certificate authority requirements
     * listed under CreateWorkloadIdentityProviderOutboundSigner. To start using a different key algorithm, use
     * CreateWorkloadIdentityProviderOutboundSigner to fill that slot.
     *
     * @throws ConcurrentModificationException
     * @throws InvalidInputException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function updateWorkloadIdentityProviderOutboundSigner(
        UpdateWorkloadIdentityProviderOutboundSignerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateWorkloadIdentityProviderOutboundSignerResponse
    {
        /** @var UpdateWorkloadIdentityProviderOutboundSignerResponse */
        return $this->executeOperation(
            UpdateWorkloadIdentityProviderOutboundSignerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Uploads an SSH public key and associates it with the specified IAM user. The SSH public key uploaded by this
     * operation can be used only for authenticating the associated IAM user to an CodeCommit repository. For more
     * information about using SSH keys to authenticate to an CodeCommit repository, see Set up CodeCommit for SSH
     * connections in the CodeCommit User Guide.
     *
     * @throws DuplicateSSHPublicKeyException
     * @throws InvalidPublicKeyException
     * @throws LimitExceededException
     * @throws NoSuchEntityException
     * @throws UnrecognizedPublicKeyEncodingException
     * @throws IamException
     */
    public function uploadSSHPublicKey(
        UploadSSHPublicKeyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UploadSSHPublicKeyResponse
    {
        /** @var UploadSSHPublicKeyResponse */
        return $this->executeOperation(
            UploadSSHPublicKeyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Uploads a server certificate entity for the Amazon Web Services account. The server certificate entity includes a
     * public key certificate, a private key, and an optional certificate chain, which should all be PEM-encoded. We
     * recommend that you use Certificate Manager to provision, manage, and deploy your server certificates. With ACM you
     * can request a certificate, deploy it to Amazon Web Services resources, and let ACM handle certificate renewals for
     * you. Certificates provided by ACM are free. For more information about using ACM, see the Certificate Manager User
     * Guide. For more information about working with server certificates, see Working with server certificates in the IAM
     * User Guide. This topic includes a list of Amazon Web Services services that can use the server certificates that you
     * manage with IAM. For information about the number of server certificates you can upload, see IAM and STS quotas in
     * the IAM User Guide. Because the body of the public key certificate, private key, and the certificate chain can be
     * large, you should use POST rather than GET when calling UploadServerCertificate. For information about setting up
     * signatures and authorization through the API, see Signing Amazon Web Services API requests in the Amazon Web Services
     * General Reference. For general information about using the Query API with IAM, see Calling the API by making HTTP
     * query requests in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws EntityAlreadyExistsException
     * @throws InvalidInputException
     * @throws KeyPairMismatchException
     * @throws LimitExceededException
     * @throws MalformedCertificateException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function uploadServerCertificate(
        UploadServerCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UploadServerCertificateResponse
    {
        /** @var UploadServerCertificateResponse */
        return $this->executeOperation(
            UploadServerCertificateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Uploads an X.509 signing certificate and associates it with the specified IAM user. Some Amazon Web Services services
     * require you to use certificates to validate requests that are signed with a corresponding private key. When you
     * upload the certificate, its default status is Active. For information about when you would use an X.509 signing
     * certificate, see Managing server certificates in IAM in the IAM User Guide. If the UserName is not specified, the IAM
     * user name is determined implicitly based on the Amazon Web Services access key ID used to sign the request. This
     * operation works for access keys under the Amazon Web Services account. Consequently, you can use this operation to
     * manage Amazon Web Services account root user credentials even if the Amazon Web Services account has no associated
     * users. Because the body of an X.509 certificate can be large, you should use POST rather than GET when calling
     * UploadSigningCertificate. For information about setting up signatures and authorization through the API, see Signing
     * Amazon Web Services API requests in the Amazon Web Services General Reference. For general information about using
     * the Query API with IAM, see Making query requests in the IAM User Guide.
     *
     * @throws ConcurrentModificationException
     * @throws DuplicateCertificateException
     * @throws EntityAlreadyExistsException
     * @throws InvalidCertificateException
     * @throws LimitExceededException
     * @throws MalformedCertificateException
     * @throws NoSuchEntityException
     * @throws ServiceFailureException
     * @throws IamException
     */
    public function uploadSigningCertificate(
        UploadSigningCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UploadSigningCertificateResponse
    {
        /** @var UploadSigningCertificateResponse */
        return $this->executeOperation(
            UploadSigningCertificateOperation::instance(),
            $input,
            $overrides
        );
    }
}
