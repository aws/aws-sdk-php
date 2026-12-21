<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam;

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
use Smithy\Core\Serde\Schema;
use Smithy\Core\Shape\GeneratedServiceTrait;
use Smithy\Core\Shape\ServiceInterface;
use Smithy\Core\Shape\ShapeType;

/**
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
final class IamService implements ServiceInterface
{
    use GeneratedServiceTrait;

    private static ?Schema $SCHEMA = null;

    public static function name(): string
    {
        return 'Iam';
    }

    public static function id(): string
    {
        return 'com.amazonaws.iam#AWSIdentityManagementV20100508';
    }

    public static function version(): string
    {
        return '2010-05-08';
    }

    /**
     * Get the service shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.iam#AWSIdentityManagementV20100508',
            type: ShapeType::Service,
            traitsById: [
                'aws.api#service' => ['sdkId' => 'IAM', 'arnNamespace' => 'iam', 'cloudFormationName' => 'IAM', 'cloudTrailEventSource' => 'iam.amazonaws.com', 'endpointPrefix' => 'iam'],
                'aws.auth#sigv4' => ['name' => 'iam'],
                'aws.protocols#awsQuery' => [],
                'smithy.api#documentation' => '<fullname>Identity and Access Management</fullname>
         <p>Identity and Access Management (IAM) is a web service for securely controlling 
      access to Amazon Web Services services. With IAM, you can centrally manage users, security credentials
      such as access keys, and permissions that control which Amazon Web Services resources users and 
      applications can access. For more information about IAM, see <a href="http://aws.amazon.com/iam/">Identity and Access Management (IAM)</a> and the <a href="https://docs.aws.amazon.com/IAM/latest/UserGuide/">Identity and Access Management User Guide</a>.</p>
         <p>
            <b>Programmatic access to IAM</b>
         </p>
         <p>We recommend that you use the Amazon Web Services SDKs to make programmatic API calls to IAM. The Amazon Web Services
      SDKs consist of libraries and sample code for various programming languages and platforms
      (for example, Java, Ruby, .NET, iOS, and Android). The SDKs provide a convenient way to
      create programmatic access to IAM and Amazon Web Services. For example, the SDKs take care of tasks such as
      cryptographically signing requests, managing errors, and retrying requests automatically.
      For more information, see <a href="http://aws.amazon.com/tools/">Tools to build on
        Amazon Web Services</a>.</p>
         <p>Alternatively, you can also use the IAM Query API to make direct calls to the IAM
      service. For more information about calling the IAM Query API, see <a href="https://docs.aws.amazon.com/IAM/latest/UserGuide/IAM_UsingQueryAPI.html">Making query
        requests</a> in the <i>Identity and Access Management User Guide</i>. IAM supports GET and
      POST requests for all actions. That is, the API does not require you to use GET for some
      actions and POST for others. However, GET requests are subject to the limitation size of a
      URL. Therefore, for operations that require larger sizes, use a POST request.</p>
         <p>
            <b>Signing requests</b>
         </p>
         <p>Requests must be signed using an access key ID and a secret access key. We strongly
      recommend that you do not use your Amazon Web Services account access key ID and secret access key for
      everyday work with IAM. You can use the access key ID and secret access key for an
      IAM user or you can use the Security Token Service to generate temporary security credentials and use
      those to sign requests.</p>
         <p>To sign requests, we recommend that you use <a href="https://docs.aws.amazon.com/general/latest/gr/signature-version-4.html">Signature Version 4</a>. If you have an
      existing application that uses Signature Version 2, you do not have to update it to use
      Signature Version 4. However, some operations now require Signature Version 4. The
      documentation for operations that require version 4 indicate this requirement.</p>
         <p>
            <b>Additional resources</b>
         </p>
         <ul>
            <li>
               <p>
                  <a href="https://docs.aws.amazon.com/general/latest/gr/aws-security-credentials.html">Amazon Web Services
          security credentials</a>. This topic provides general information about the types of
          credentials used for accessing Amazon Web Services.</p>
            </li>
            <li>
               <p>
                  <a href="https://docs.aws.amazon.com/IAM/latest/UserGuide/IAMBestPractices.html">IAM best
          practices</a>. This topic presents a list of suggestions for using the IAM service
          to help secure your Amazon Web Services resources.</p>
            </li>
            <li>
               <p>
                  <a href="https://docs.aws.amazon.com/general/latest/gr/signing_aws_api_requests.html">Signing
          Amazon Web Services API requests</a>. This set of topics walk you through the process of signing a
          request using an access key ID and secret access key.</p>
            </li>
         </ul>',
                'smithy.api#title' => 'AWS Identity and Access Management',
                'smithy.api#xmlNamespace' => ['uri' => 'https://iam.amazonaws.com/doc/2010-05-08/'],
                'smithy.rules#endpointBdd' => ['version' => '1.1', 'parameters' => ['UseDualStack' => ['builtIn' => 'AWS::UseDualStack', 'required' => true, 'default' => false, 'documentation' => 'When true, use the dual-stack endpoint. If the configured endpoint does not support dual-stack, dispatching the request MAY return an error.', 'type' => 'boolean'], 'UseFIPS' => ['builtIn' => 'AWS::UseFIPS', 'required' => true, 'default' => false, 'documentation' => 'When true, send this request to the FIPS-compliant regional endpoint. If the configured endpoint does not have a FIPS compliant endpoint, dispatching the request will return an error.', 'type' => 'boolean'], 'Endpoint' => ['builtIn' => 'SDK::Endpoint', 'required' => false, 'documentation' => 'Override the endpoint used to send this request', 'type' => 'string'], 'Region' => ['builtIn' => 'AWS::Region', 'required' => false, 'documentation' => 'The AWS region used to dispatch the request.', 'type' => 'string']], 'conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Endpoint']]], ['fn' => 'isSet', 'argv' => [['ref' => 'Region']]], ['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult'], ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws']], ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-cn']], ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']], ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]], ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-b']], ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-e']], ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-f']], ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-eusc']], ['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']], true]], ['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']], true]]], 'results' => [['conditions' => [], 'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.amazonaws.com', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.amazonaws.com', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.global.api.aws', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.global.api.aws', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.global.api.amazonwebservices.com.cn', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.api.amazonwebservices.com.cn', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.cn-north-1.amazonaws.com.cn', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.amazonaws.com.cn', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.us-gov.api.aws', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-gov-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.us-gov.amazonaws.com', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-gov-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.us-iso-east-1.c2s.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-iso-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.us-iso-east-1.c2s.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-iso-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.api.aws.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-iso-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.api.aws.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-iso-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.us-isob-east-1.sc2s.sgov.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isob-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.us-isob-east-1.sc2s.sgov.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isob-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.api.aws.scloud', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isob-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.api.aws.scloud', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isob-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.eu-isoe-west-1.cloud.adc-e.uk', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eu-isoe-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.cloud.adc-e.uk', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eu-isoe-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.api.cloud-aws.adc-e.uk', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eu-isoe-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.api.cloud-aws.adc-e.uk', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eu-isoe-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.us-isof-south-1.csp.hci.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isof-south-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.csp.hci.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isof-south-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.api.aws.hci.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isof-south-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.api.aws.hci.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isof-south-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.eusc-de-east-1.amazonaws.eu', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eusc-de-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.amazonaws.eu', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eusc-de-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.global.api.amazonwebservices.eu', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eusc-de-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.api.amazonwebservices.eu', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eusc-de-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.{PartitionResult#implicitGlobalRegion}.{PartitionResult#dualStackDnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => '{PartitionResult#implicitGlobalRegion}']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'FIPS and DualStack are enabled, but this partition does not support one or both', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.{PartitionResult#implicitGlobalRegion}.{PartitionResult#dnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => '{PartitionResult#implicitGlobalRegion}']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'FIPS is enabled but this partition does not support FIPS', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.{PartitionResult#implicitGlobalRegion}.{PartitionResult#dualStackDnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => '{PartitionResult#implicitGlobalRegion}']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.{PartitionResult#implicitGlobalRegion}.{PartitionResult#dnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => '{PartitionResult#implicitGlobalRegion}']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'Invalid Configuration: Missing Region', 'type' => 'error']], 'root' => 2, 'nodeCount' => 43, 'nodes' => '/////wAAAAH/////AAAAAAAAACoAAAADAAAAAQAAAAQF9eEpAAAAAgAAAAUF9eEpAAAAAwAAACcAAAAGAAAABAAAACQAAAAHAAAABQAAACMAAAAIAAAABgAAACAAAAAJAAAABwAAABQAAAAKAAAACAAAAA8AAAALAAAACQX14RIAAAAMAAAACgX14RYAAAANAAAACwX14RoAAAAOAAAADAX14R4F9eEoAAAACQX14RQAAAAQAAAACgX14RgAAAARAAAACwX14RwAAAASAAAADAX14SAAAAATAAAADQX14SYF9eEnAAAACAAAABoAAAAVAAAACQX14RMAAAAWAAAACgX14RcAAAAXAAAACwX14RsAAAAYAAAADAX14R8AAAAZAAAADgX14SQF9eElAAAACQX14RUAAAAbAAAACgX14RkAAAAcAAAACwX14R0AAAAdAAAADAX14SEAAAAeAAAADQAAAB8F9eEjAAAADgX14SIF9eEjAAAABwAAACIAAAAhAAAACAX14RAF9eEOAAAACAX14REF9eEPAAAACAX14QwF9eENAAAABwAAACYAAAAlAAAACAX14QgF9eEKAAAACAX14QkF9eELAAAABwAAACkAAAAoAAAACAX14QYF9eEEAAAACAX14QcF9eEFAAAABwX14QEAAAArAAAACAX14QIF9eED'],
                'smithy.rules#endpointRuleSet' => ['version' => '1.0', 'parameters' => ['UseDualStack' => ['builtIn' => 'AWS::UseDualStack', 'required' => true, 'default' => false, 'documentation' => 'When true, use the dual-stack endpoint. If the configured endpoint does not support dual-stack, dispatching the request MAY return an error.', 'type' => 'boolean'], 'UseFIPS' => ['builtIn' => 'AWS::UseFIPS', 'required' => true, 'default' => false, 'documentation' => 'When true, send this request to the FIPS-compliant regional endpoint. If the configured endpoint does not have a FIPS compliant endpoint, dispatching the request will return an error.', 'type' => 'boolean'], 'Endpoint' => ['builtIn' => 'SDK::Endpoint', 'required' => false, 'documentation' => 'Override the endpoint used to send this request', 'type' => 'string'], 'Region' => ['builtIn' => 'AWS::Region', 'required' => false, 'documentation' => 'The AWS region used to dispatch the request.', 'type' => 'string']], 'rules' => [['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Endpoint']]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]], 'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree']], 'type' => 'tree'], ['conditions' => [], 'rules' => [['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Region']]]], 'rules' => [['conditions' => [['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult']], 'rules' => [['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam.amazonaws.com', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam-fips.amazonaws.com', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam.global.api.aws', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam-fips.global.api.aws', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-cn']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam.global.api.amazonwebservices.com.cn', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-cn']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam-fips.api.amazonwebservices.com.cn', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-cn']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam.cn-north-1.amazonaws.com.cn', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-cn']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam-fips.amazonaws.com.cn', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam.us-gov.api.aws', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-gov-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam.us-gov.api.aws', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-gov-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam.us-gov.amazonaws.com', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-gov-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam.us-gov.amazonaws.com', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-gov-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam.us-iso-east-1.c2s.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-iso-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam-fips.us-iso-east-1.c2s.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-iso-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam.api.aws.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-iso-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam-fips.api.aws.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-iso-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-b']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam.us-isob-east-1.sc2s.sgov.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isob-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-b']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam-fips.us-isob-east-1.sc2s.sgov.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isob-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-b']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam.api.aws.scloud', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isob-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-b']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam-fips.api.aws.scloud', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isob-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-e']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam.eu-isoe-west-1.cloud.adc-e.uk', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eu-isoe-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-e']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam-fips.cloud.adc-e.uk', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eu-isoe-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-e']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam.api.cloud-aws.adc-e.uk', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eu-isoe-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-e']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam-fips.api.cloud-aws.adc-e.uk', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eu-isoe-west-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-f']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam.us-isof-south-1.csp.hci.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isof-south-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-f']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam-fips.csp.hci.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isof-south-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-f']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam.api.aws.hci.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isof-south-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-iso-f']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam-fips.api.aws.hci.ic.gov', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isof-south-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-eusc']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam.eusc-de-east-1.amazonaws.eu', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eusc-de-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-eusc']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'endpoint' => ['url' => 'https://iam-fips.amazonaws.eu', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eusc-de-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-eusc']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam.global.api.amazonwebservices.eu', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eusc-de-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-eusc']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'endpoint' => ['url' => 'https://iam-fips.api.amazonwebservices.eu', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eusc-de-east-1']]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']]]], ['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.{PartitionResult#implicitGlobalRegion}.{PartitionResult#dualStackDnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => '{PartitionResult#implicitGlobalRegion}']]], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'FIPS and DualStack are enabled, but this partition does not support one or both', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], false]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']], true]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://iam-fips.{PartitionResult#implicitGlobalRegion}.{PartitionResult#dnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => '{PartitionResult#implicitGlobalRegion}']]], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'FIPS is enabled but this partition does not support FIPS', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://iam.{PartitionResult#implicitGlobalRegion}.{PartitionResult#dualStackDnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => '{PartitionResult#implicitGlobalRegion}']]], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [], 'endpoint' => ['url' => 'https://iam.{PartitionResult#implicitGlobalRegion}.{PartitionResult#dnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => '{PartitionResult#implicitGlobalRegion}']]], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree']], 'type' => 'tree'], ['conditions' => [], 'error' => 'Invalid Configuration: Missing Region', 'type' => 'error']], 'type' => 'tree']]],
                'smithy.rules#endpointTests' => ['testCases' => [['documentation' => 'For custom endpoint with region not set and fips disabled', 'expect' => ['endpoint' => ['url' => 'https://example.com']], 'params' => ['Endpoint' => 'https://example.com', 'UseFIPS' => false]], ['documentation' => 'For custom endpoint with fips enabled', 'expect' => ['error' => 'Invalid Configuration: FIPS and custom endpoint are not supported'], 'params' => ['Endpoint' => 'https://example.com', 'UseFIPS' => true]], ['documentation' => 'For custom endpoint with fips disabled and dualstack enabled', 'expect' => ['error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported'], 'params' => ['Endpoint' => 'https://example.com', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-east-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'url' => 'https://iam-fips.global.api.aws']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region us-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'url' => 'https://iam-fips.amazonaws.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'url' => 'https://iam.global.api.aws']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-east-1']]], 'url' => 'https://iam.amazonaws.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region cn-northwest-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'url' => 'https://iam-fips.api.amazonwebservices.com.cn']], 'params' => ['Region' => 'cn-northwest-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region cn-northwest-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'url' => 'https://iam-fips.amazonaws.com.cn']], 'params' => ['Region' => 'cn-northwest-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region cn-northwest-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'url' => 'https://iam.global.api.amazonwebservices.com.cn']], 'params' => ['Region' => 'cn-northwest-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region cn-northwest-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'cn-north-1']]], 'url' => 'https://iam.cn-north-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-northwest-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eusc-de-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eusc-de-east-1']]], 'url' => 'https://iam-fips.amazonaws.eu']], 'params' => ['Region' => 'eusc-de-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region eusc-de-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eusc-de-east-1']]], 'url' => 'https://iam.eusc-de-east-1.amazonaws.eu']], 'params' => ['Region' => 'eusc-de-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-iso-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-iso-east-1']]], 'url' => 'https://iam-fips.us-iso-east-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-iso-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-iso-east-1']]], 'url' => 'https://iam.us-iso-east-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-isob-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isob-east-1']]], 'url' => 'https://iam-fips.us-isob-east-1.sc2s.sgov.gov']], 'params' => ['Region' => 'us-isob-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-isob-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isob-east-1']]], 'url' => 'https://iam.us-isob-east-1.sc2s.sgov.gov']], 'params' => ['Region' => 'us-isob-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-isoe-west-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eu-isoe-west-1']]], 'url' => 'https://iam-fips.cloud.adc-e.uk']], 'params' => ['Region' => 'eu-isoe-west-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region eu-isoe-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'eu-isoe-west-1']]], 'url' => 'https://iam.eu-isoe-west-1.cloud.adc-e.uk']], 'params' => ['Region' => 'eu-isoe-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-isof-south-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isof-south-1']]], 'url' => 'https://iam-fips.csp.hci.ic.gov']], 'params' => ['Region' => 'us-isof-south-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-isof-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-isof-south-1']]], 'url' => 'https://iam.us-isof-south-1.csp.hci.ic.gov']], 'params' => ['Region' => 'us-isof-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-west-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-gov-west-1']]], 'url' => 'https://iam.us-gov.api.aws']], 'params' => ['Region' => 'us-gov-west-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region us-gov-west-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-gov-west-1']]], 'url' => 'https://iam.us-gov.amazonaws.com']], 'params' => ['Region' => 'us-gov-west-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-west-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-gov-west-1']]], 'url' => 'https://iam.us-gov.api.aws']], 'params' => ['Region' => 'us-gov-west-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-gov-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => 'us-gov-west-1']]], 'url' => 'https://iam.us-gov.amazonaws.com']], 'params' => ['Region' => 'us-gov-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'Missing region', 'expect' => ['error' => 'Invalid Configuration: Missing Region']]], 'version' => '1.0']
            ]
        );
    }

    /**
     * @return list<class-string>
     */
    public static function operations(): array
    {
        return [
            AcceptDelegationRequestOperation::class,
            AcquireRoleOperation::class,
            AddClientIDToOpenIDConnectProviderOperation::class,
            AddRoleToInstanceProfileOperation::class,
            AddUserToGroupOperation::class,
            AssociateDelegationRequestOperation::class,
            AttachGroupPolicyOperation::class,
            AttachRolePolicyOperation::class,
            AttachUserPolicyOperation::class,
            ChangePasswordOperation::class,
            CreateAccessKeyOperation::class,
            CreateAccountAliasOperation::class,
            CreateDelegationRequestOperation::class,
            CreateGroupOperation::class,
            CreateInstanceProfileOperation::class,
            CreateLoginProfileOperation::class,
            CreateOpenIDConnectProviderOperation::class,
            CreatePolicyOperation::class,
            CreatePolicyVersionOperation::class,
            CreateRoleOperation::class,
            CreateSAMLProviderOperation::class,
            CreateServiceLinkedRoleOperation::class,
            CreateServiceSpecificCredentialOperation::class,
            CreateUserOperation::class,
            CreateVirtualMFADeviceOperation::class,
            CreateWorkloadIdentityProviderOperation::class,
            CreateWorkloadIdentityProviderOutboundSignerOperation::class,
            CreateWorkloadIdentityTemplateOperation::class,
            DeactivateMFADeviceOperation::class,
            DeleteAccessKeyOperation::class,
            DeleteAccountAliasOperation::class,
            DeleteAccountPasswordPolicyOperation::class,
            DeleteGroupOperation::class,
            DeleteGroupPolicyOperation::class,
            DeleteInstanceProfileOperation::class,
            DeleteLoginProfileOperation::class,
            DeleteOpenIDConnectProviderOperation::class,
            DeletePolicyOperation::class,
            DeletePolicyVersionOperation::class,
            DeleteRoleOperation::class,
            DeleteRolePermissionsBoundaryOperation::class,
            DeleteRolePolicyOperation::class,
            DeleteSAMLProviderOperation::class,
            DeleteServerCertificateOperation::class,
            DeleteServiceLinkedRoleOperation::class,
            DeleteServiceSpecificCredentialOperation::class,
            DeleteSigningCertificateOperation::class,
            DeleteSSHPublicKeyOperation::class,
            DeleteUserOperation::class,
            DeleteUserPermissionsBoundaryOperation::class,
            DeleteUserPolicyOperation::class,
            DeleteVirtualMFADeviceOperation::class,
            DeleteWorkloadIdentityProviderOperation::class,
            DeleteWorkloadIdentityProviderOutboundSignerOperation::class,
            DeleteWorkloadIdentityProviderResourcePolicyOperation::class,
            DeleteWorkloadIdentityTemplateOperation::class,
            DeleteWorkloadIdentityTemplateAttestationPolicyOperation::class,
            DetachGroupPolicyOperation::class,
            DetachRolePolicyOperation::class,
            DetachUserPolicyOperation::class,
            DisableOrganizationLevelResourcesOperation::class,
            DisableOrganizationsRootCredentialsManagementOperation::class,
            DisableOrganizationsRootSessionsOperation::class,
            DisableOutboundWebIdentityFederationOperation::class,
            DisableWorkloadIdentityProviderOutboundSignerOperation::class,
            EnableMFADeviceOperation::class,
            EnableOrganizationLevelResourcesOperation::class,
            EnableOrganizationsRootCredentialsManagementOperation::class,
            EnableOrganizationsRootSessionsOperation::class,
            EnableOutboundWebIdentityFederationOperation::class,
            EnableWorkloadIdentityProviderOutboundSignerOperation::class,
            GenerateCredentialReportOperation::class,
            GenerateOrganizationsAccessReportOperation::class,
            GenerateServiceLastAccessedDetailsOperation::class,
            GetAccessKeyLastUsedOperation::class,
            GetAccountAuthorizationDetailsOperation::class,
            GetAccountPasswordPolicyOperation::class,
            GetAccountPropertiesOperation::class,
            GetAccountSummaryOperation::class,
            GetContextKeysForCustomPolicyOperation::class,
            GetContextKeysForPrincipalPolicyOperation::class,
            GetCredentialReportOperation::class,
            GetDelegationRequestOperation::class,
            GetGroupOperation::class,
            GetGroupPolicyOperation::class,
            GetHumanReadableSummaryOperation::class,
            GetInstanceProfileOperation::class,
            GetLoginProfileOperation::class,
            GetMFADeviceOperation::class,
            GetOpenIDConnectProviderOperation::class,
            GetOrganizationsAccessReportOperation::class,
            GetOutboundWebIdentityFederationInfoOperation::class,
            GetPolicyOperation::class,
            GetPolicyVersionOperation::class,
            GetRoleOperation::class,
            GetRolePolicyOperation::class,
            GetRoleTemplateVersionOperation::class,
            GetSAMLProviderOperation::class,
            GetServerCertificateOperation::class,
            GetServiceLastAccessedDetailsOperation::class,
            GetServiceLastAccessedDetailsWithEntitiesOperation::class,
            GetServiceLinkedRoleDeletionStatusOperation::class,
            GetSSHPublicKeyOperation::class,
            GetUserOperation::class,
            GetUserPolicyOperation::class,
            GetWorkloadIdentityProviderOperation::class,
            GetWorkloadIdentityProviderDeletionStatusOperation::class,
            GetWorkloadIdentityProviderResourcePolicyOperation::class,
            GetWorkloadIdentityTemplateOperation::class,
            GetWorkloadIdentityTemplateAttestationPolicyOperation::class,
            ListAccessKeysOperation::class,
            ListAccountAliasesOperation::class,
            ListAttachedGroupPoliciesOperation::class,
            ListAttachedRolePoliciesOperation::class,
            ListAttachedUserPoliciesOperation::class,
            ListDelegationRequestsOperation::class,
            ListEntitiesForPolicyOperation::class,
            ListGroupPoliciesOperation::class,
            ListGroupsOperation::class,
            ListGroupsForUserOperation::class,
            ListInstanceProfilesOperation::class,
            ListInstanceProfilesForRoleOperation::class,
            ListInstanceProfileTagsOperation::class,
            ListMFADevicesOperation::class,
            ListMFADeviceTagsOperation::class,
            ListOpenIDConnectProvidersOperation::class,
            ListOpenIDConnectProviderTagsOperation::class,
            ListOrganizationsFeaturesOperation::class,
            ListPoliciesOperation::class,
            ListPoliciesGrantingServiceAccessOperation::class,
            ListPolicyTagsOperation::class,
            ListPolicyVersionsOperation::class,
            ListRolePoliciesOperation::class,
            ListRolesOperation::class,
            ListRoleTagsOperation::class,
            ListSAMLProvidersOperation::class,
            ListSAMLProviderTagsOperation::class,
            ListServerCertificatesOperation::class,
            ListServerCertificateTagsOperation::class,
            ListServiceSpecificCredentialsOperation::class,
            ListSigningCertificatesOperation::class,
            ListSSHPublicKeysOperation::class,
            ListUserPoliciesOperation::class,
            ListUsersOperation::class,
            ListUserTagsOperation::class,
            ListVirtualMFADevicesOperation::class,
            ListWorkloadIdentityProviderOutboundSignersOperation::class,
            ListWorkloadIdentityProvidersOperation::class,
            ListWorkloadIdentityProviderTagsOperation::class,
            ListWorkloadIdentityTemplatesOperation::class,
            ListWorkloadIdentityTemplateTagsOperation::class,
            PutAccountPropertiesOperation::class,
            PutGroupPolicyOperation::class,
            PutRolePermissionsBoundaryOperation::class,
            PutRolePolicyOperation::class,
            PutUserPermissionsBoundaryOperation::class,
            PutUserPolicyOperation::class,
            PutWorkloadIdentityProviderResourcePolicyOperation::class,
            PutWorkloadIdentityTemplateAttestationPolicyOperation::class,
            RejectDelegationRequestOperation::class,
            RemoveClientIDFromOpenIDConnectProviderOperation::class,
            RemoveRoleFromInstanceProfileOperation::class,
            RemoveUserFromGroupOperation::class,
            ResetServiceSpecificCredentialOperation::class,
            ResyncMFADeviceOperation::class,
            SendDelegationTokenOperation::class,
            SetDefaultPolicyVersionOperation::class,
            SetSecurityTokenServicePreferencesOperation::class,
            SimulateCustomPolicyOperation::class,
            SimulatePrincipalPolicyOperation::class,
            TagInstanceProfileOperation::class,
            TagMFADeviceOperation::class,
            TagOpenIDConnectProviderOperation::class,
            TagPolicyOperation::class,
            TagRoleOperation::class,
            TagSAMLProviderOperation::class,
            TagServerCertificateOperation::class,
            TagUserOperation::class,
            TagWorkloadIdentityProviderOperation::class,
            TagWorkloadIdentityTemplateOperation::class,
            UntagInstanceProfileOperation::class,
            UntagMFADeviceOperation::class,
            UntagOpenIDConnectProviderOperation::class,
            UntagPolicyOperation::class,
            UntagRoleOperation::class,
            UntagSAMLProviderOperation::class,
            UntagServerCertificateOperation::class,
            UntagUserOperation::class,
            UntagWorkloadIdentityProviderOperation::class,
            UntagWorkloadIdentityTemplateOperation::class,
            UpdateAccessKeyOperation::class,
            UpdateAccountPasswordPolicyOperation::class,
            UpdateAssumeRolePolicyOperation::class,
            UpdateDelegationRequestOperation::class,
            UpdateGroupOperation::class,
            UpdateLoginProfileOperation::class,
            UpdateOpenIDConnectProviderOperation::class,
            UpdateOpenIDConnectProviderThumbprintOperation::class,
            UpdateRoleOperation::class,
            UpdateRoleDescriptionOperation::class,
            UpdateSAMLProviderOperation::class,
            UpdateServerCertificateOperation::class,
            UpdateServiceSpecificCredentialOperation::class,
            UpdateSigningCertificateOperation::class,
            UpdateSSHPublicKeyOperation::class,
            UpdateUserOperation::class,
            UpdateWorkloadIdentityProviderOutboundSignerOperation::class,
            UploadServerCertificateOperation::class,
            UploadSigningCertificateOperation::class,
            UploadSSHPublicKeyOperation::class
        ];
    }
}
