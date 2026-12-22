<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts;

use Aws\Core\Client\AbstractAwsClient;
use Aws\Core\Client\AbstractAwsClientConfig;
use Aws\Services\Sts\Exception\ExpiredTokenException;
use Aws\Services\Sts\Exception\ExpiredTradeInTokenException;
use Aws\Services\Sts\Exception\IDPCommunicationErrorException;
use Aws\Services\Sts\Exception\IDPRejectedClaimException;
use Aws\Services\Sts\Exception\InsufficientSessionLifetimeException;
use Aws\Services\Sts\Exception\InvalidAttestationDocumentException;
use Aws\Services\Sts\Exception\InvalidAuthorizationMessageException;
use Aws\Services\Sts\Exception\InvalidContextAssertionException;
use Aws\Services\Sts\Exception\InvalidIdentityTokenException;
use Aws\Services\Sts\Exception\InvalidSubjectCredentialsException;
use Aws\Services\Sts\Exception\InvalidWorkloadIdentityConfigurationException;
use Aws\Services\Sts\Exception\JWTPayloadSizeExceededException;
use Aws\Services\Sts\Exception\MalformedCertificateSigningRequestException;
use Aws\Services\Sts\Exception\MalformedPolicyDocumentException;
use Aws\Services\Sts\Exception\OutboundWebIdentityFederationDisabledException;
use Aws\Services\Sts\Exception\PackedPolicyTooLargeException;
use Aws\Services\Sts\Exception\RegionDisabledException;
use Aws\Services\Sts\Exception\RegionalSignerUnavailableException;
use Aws\Services\Sts\Exception\ResourceNotFoundException;
use Aws\Services\Sts\Exception\SessionDurationEscalationException;
use Aws\Services\Sts\Exception\SignerNotConfiguredException;
use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\AssumeRoleRequest;
use Aws\Services\Sts\Input\AssumeRoleWithSAMLRequest;
use Aws\Services\Sts\Input\AssumeRoleWithWebIdentityRequest;
use Aws\Services\Sts\Input\AssumeRootRequest;
use Aws\Services\Sts\Input\DecodeAuthorizationMessageRequest;
use Aws\Services\Sts\Input\GetAccessKeyInfoRequest;
use Aws\Services\Sts\Input\GetCallerIdentityRequest;
use Aws\Services\Sts\Input\GetCertificateRequest;
use Aws\Services\Sts\Input\GetDelegatedAccessTokenRequest;
use Aws\Services\Sts\Input\GetFederationTokenRequest;
use Aws\Services\Sts\Input\GetScopedCredentialsRequest;
use Aws\Services\Sts\Input\GetSessionTokenRequest;
use Aws\Services\Sts\Input\GetTrustBundlesRequest;
use Aws\Services\Sts\Input\GetWebIdentityTokenRequest;
use Aws\Services\Sts\Input\IssueWorkloadIdentityContextRequest;
use Aws\Services\Sts\Operation\AssumeRoleOperation;
use Aws\Services\Sts\Operation\AssumeRoleWithSAMLOperation;
use Aws\Services\Sts\Operation\AssumeRoleWithWebIdentityOperation;
use Aws\Services\Sts\Operation\AssumeRootOperation;
use Aws\Services\Sts\Operation\DecodeAuthorizationMessageOperation;
use Aws\Services\Sts\Operation\GetAccessKeyInfoOperation;
use Aws\Services\Sts\Operation\GetCallerIdentityOperation;
use Aws\Services\Sts\Operation\GetCertificateOperation;
use Aws\Services\Sts\Operation\GetDelegatedAccessTokenOperation;
use Aws\Services\Sts\Operation\GetFederationTokenOperation;
use Aws\Services\Sts\Operation\GetScopedCredentialsOperation;
use Aws\Services\Sts\Operation\GetSessionTokenOperation;
use Aws\Services\Sts\Operation\GetTrustBundlesOperation;
use Aws\Services\Sts\Operation\GetWebIdentityTokenOperation;
use Aws\Services\Sts\Operation\IssueWorkloadIdentityContextOperation;
use Aws\Services\Sts\Output\AssumeRoleResponse;
use Aws\Services\Sts\Output\AssumeRoleWithSAMLResponse;
use Aws\Services\Sts\Output\AssumeRoleWithWebIdentityResponse;
use Aws\Services\Sts\Output\AssumeRootResponse;
use Aws\Services\Sts\Output\DecodeAuthorizationMessageResponse;
use Aws\Services\Sts\Output\GetAccessKeyInfoResponse;
use Aws\Services\Sts\Output\GetCallerIdentityResponse;
use Aws\Services\Sts\Output\GetCertificateResponse;
use Aws\Services\Sts\Output\GetDelegatedAccessTokenResponse;
use Aws\Services\Sts\Output\GetFederationTokenResponse;
use Aws\Services\Sts\Output\GetScopedCredentialsResponse;
use Aws\Services\Sts\Output\GetSessionTokenResponse;
use Aws\Services\Sts\Output\GetTrustBundlesResponse;
use Aws\Services\Sts\Output\GetWebIdentityTokenResponse;
use Aws\Services\Sts\Output\IssueWorkloadIdentityContextResponse;
use Smithy\Client\Plugin\PluginCollection;
use Smithy\Client\RequestOverrideConfig;

/**
 * Client for the Sts service.
 *
 * Emitted by ClientGenerator. Every operation method is a thin
 * typed wrapper around AbstractAwsClient::executeOperation().
 * the pipeline, retry loop, endpoint resolver, signer, and
 * transport all live on the base class.
 *
 * Security Token Service Amazon Web Services provides Security Token Service (STS) as a web service that enables you to
 * request temporary, limited-privilege credentials for users. This guide describes the STS API. For more information,
 * see Temporary Security Credentials in the IAM User Guide. As an alternative to using the API, you can use one of the
 * Amazon Web Services SDKs, which consist of libraries and sample code for various programming languages and platforms
 * such as Java, Ruby, .NET, iOS, Android, and others. The SDKs provide a convenient way to create programmatic access
 * to STS. For example, the SDKs can cryptographically sign requests, manage errors, and retry requests automatically.
 * For information about the Amazon Web Services SDKs, see Tools to Build on Amazon Web Services. For information about
 * setting up signatures and authorization through the API, see Signing Amazon Web Services API Requests in the Amazon
 * Web Services General Reference. For general information about the Query API, see Making Query Requests in the IAM
 * User Guide. For information about using security tokens with other Amazon Web Services products, see Amazon Web
 * Services Services That Work with IAM in the IAM User Guide. For information about STS endpoints, see STS Regions and
 * endpoints in the IAM User Guide. For information about logging STS API calls, see Logging IAM and STS API calls with
 * CloudTrail in the IAM User Guide.
 */
final class StsClient extends AbstractAwsClient implements StsClientInterface
{
    public function __construct(
        AbstractAwsClientConfig $config,
        PluginCollection $plugins = new PluginCollection()
    )
    {
        parent::__construct(
            $config->withService(StsService::instance()),
            $plugins
        );
    }

    /**
     * Returns a set of temporary security credentials that you can use to access Amazon Web Services resources. These
     * temporary credentials consist of an access key ID, a secret access key, and a security token. Typically, you use
     * AssumeRole within your account or for cross-account access. For a comparison of AssumeRole with other API operations
     * that produce temporary credentials, see Requesting Temporary Security Credentials and Compare STS credentials in the
     * IAM User Guide. Permissions The temporary security credentials created by AssumeRole can be used to make API calls to
     * any Amazon Web Services service with the following exception: You cannot call the Amazon Web Services STS
     * GetFederationToken or GetSessionToken API operations. (Optional) You can pass inline or managed session policies to
     * this operation. You can pass a single JSON policy document to use as an inline session policy. You can also specify
     * up to 10 managed policy Amazon Resource Names (ARNs) to use as managed session policies. The plaintext that you use
     * for both inline and managed session policies can't exceed 2,048 characters. Passing policies to this operation
     * returns new temporary credentials. The resulting session's permissions are the intersection of the role's
     * identity-based policy and the session policies. You can use the role's temporary credentials in subsequent Amazon Web
     * Services API calls to access resources in the account that owns the role. You cannot use session policies to grant
     * more permissions than those allowed by the identity-based policy of the role that is being assumed. For more
     * information, see Session Policies in the IAM User Guide. When you create a role, you create two policies: a role
     * trust policy that specifies who can assume the role, and a permissions policy that specifies what can be done with
     * the role. You specify the trusted principal that is allowed to assume the role in the role trust policy. To assume a
     * role from a different account, your Amazon Web Services account must be trusted by the role. The trust relationship
     * is defined in the role's trust policy when the role is created. That trust policy states which accounts are allowed
     * to delegate that access to users in the account. A user who wants to access a role in a different account must also
     * have permissions that are delegated from the account administrator. The administrator must attach a policy that
     * allows the user to call AssumeRole for the ARN of the role in the other account. To allow a user to assume a role in
     * the same account, you can do either of the following: Attach a policy to the user that allows the user to call
     * AssumeRole (as long as the role's trust policy trusts the account). Add the user as a principal directly in the
     * role's trust policy. You can do either because the role’s trust policy acts as an IAM resource-based policy. When a
     * resource-based policy grants access to a principal in the same account, no additional identity-based policy is
     * required. For more information about trust policies and resource-based policies, see IAM Policies in the IAM User
     * Guide. Tags (Optional) You can pass tag key-value pairs to your session. These tags are called session tags. For more
     * information about session tags, see Passing Session Tags in STS in the IAM User Guide. An administrator must grant
     * you the permissions necessary to pass session tags. The administrator can also create granular permissions to allow
     * you to pass only specific session tags. For more information, see Tutorial: Using Tags for Attribute-Based Access
     * Control in the IAM User Guide. You can set the session tags as transitive. Transitive tags persist during role
     * chaining. For more information, see Chaining Roles with Session Tags in the IAM User Guide. Using MFA with AssumeRole
     * (Optional) You can include multi-factor authentication (MFA) information when you call AssumeRole. This is useful for
     * cross-account scenarios to ensure that the user that assumes the role has been authenticated with an Amazon Web
     * Services MFA device. In that scenario, the trust policy of the role being assumed includes a condition that tests for
     * MFA authentication. If the caller does not include valid MFA information, the request to assume the role is denied.
     * The condition in a trust policy that tests for MFA authentication might look like the following example. "Condition":
     * {"Bool": {"aws:MultiFactorAuthPresent": true}} For more information, see Configuring MFA-Protected API Access in the
     * IAM User Guide guide. To use MFA with AssumeRole, you pass values for the SerialNumber and TokenCode parameters. The
     * SerialNumber value identifies the user's hardware or virtual MFA device. The TokenCode is the time-based one-time
     * password (TOTP) that the MFA device produces.
     *
     * @throws ExpiredTokenException
     * @throws InvalidContextAssertionException
     * @throws MalformedPolicyDocumentException
     * @throws PackedPolicyTooLargeException
     * @throws RegionDisabledException
     * @throws StsException
     */
    public function assumeRole(AssumeRoleRequest $input, ?RequestOverrideConfig $overrides = null): AssumeRoleResponse
    {
        /** @var AssumeRoleResponse */
        return $this->executeOperation(
            AssumeRoleOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns a set of temporary security credentials for users who have been authenticated via a SAML authentication
     * response. This operation provides a mechanism for tying an enterprise identity store or directory to role-based
     * Amazon Web Services access without user-specific credentials or configuration. For a comparison of AssumeRoleWithSAML
     * with the other API operations that produce temporary credentials, see Requesting Temporary Security Credentials and
     * Compare STS credentials in the IAM User Guide. The temporary security credentials returned by this operation consist
     * of an access key ID, a secret access key, and a security token. Applications can use these temporary security
     * credentials to sign calls to Amazon Web Services services. AssumeRoleWithSAML will not work on IAM Identity Center
     * managed roles. These roles' names start with AWSReservedSSO_. Session Duration By default, the temporary security
     * credentials created by AssumeRoleWithSAML last for one hour. However, you can use the optional DurationSeconds
     * parameter to specify the duration of your session. Your role session lasts for the duration that you specify, or
     * until the time specified in the SAML authentication response's SessionNotOnOrAfter value, whichever is shorter. You
     * can provide a DurationSeconds value from 900 seconds (15 minutes) up to the maximum session duration setting for the
     * role. This setting can have a value from 1 hour to 12 hours. To learn how to view the maximum value for your role,
     * see View the Maximum Session Duration Setting for a Role in the IAM User Guide. The maximum session duration limit
     * applies when you use the AssumeRole* API operations or the assume-role* CLI commands. However the limit does not
     * apply when you use those operations to create a console URL. For more information, see Using IAM Roles in the IAM
     * User Guide. Role chaining limits your CLI or Amazon Web Services API role session to a maximum of one hour. When you
     * use the AssumeRole API operation to assume a role, you can specify the duration of your role session with the
     * DurationSeconds parameter. You can specify a parameter value of up to 43200 seconds (12 hours), depending on the
     * maximum session duration setting for your role. However, if you assume a role using role chaining and provide a
     * DurationSeconds parameter value greater than one hour, the operation fails. Permissions The temporary security
     * credentials created by AssumeRoleWithSAML can be used to make API calls to any Amazon Web Services service with the
     * following exception: you cannot call the STS GetFederationToken or GetSessionToken API operations. (Optional) You can
     * pass inline or managed session policies to this operation. You can pass a single JSON policy document to use as an
     * inline session policy. You can also specify up to 10 managed policy Amazon Resource Names (ARNs) to use as managed
     * session policies. The plaintext that you use for both inline and managed session policies can't exceed 2,048
     * characters. Passing policies to this operation returns new temporary credentials. The resulting session's permissions
     * are the intersection of the role's identity-based policy and the session policies. You can use the role's temporary
     * credentials in subsequent Amazon Web Services API calls to access resources in the account that owns the role. You
     * cannot use session policies to grant more permissions than those allowed by the identity-based policy of the role
     * that is being assumed. For more information, see Session Policies in the IAM User Guide. Calling AssumeRoleWithSAML
     * does not require the use of Amazon Web Services security credentials. The identity of the caller is validated by
     * using keys in the metadata document that is uploaded for the SAML provider entity for your identity provider. Calling
     * AssumeRoleWithSAML can result in an entry in your CloudTrail logs. The entry includes the value in the NameID element
     * of the SAML assertion. We recommend that you use a NameIDType that is not associated with any personally identifiable
     * information (PII). For example, you could instead use the persistent identifier
     * (urn:oasis:names:tc:SAML:2.0:nameid-format:persistent). Tags (Optional) You can configure your IdP to pass attributes
     * into your SAML assertion as session tags. Each session tag consists of a key name and an associated value. For more
     * information about session tags, see Passing Session Tags in STS in the IAM User Guide. You can pass up to 50 session
     * tags. The plaintext session tag keys can’t exceed 128 characters and the values can’t exceed 256 characters. For
     * these and additional limits, see IAM and STS Character Limits in the IAM User Guide. You can pass a session tag with
     * the same key as a tag that is attached to the role. When you do, session tags override the role's tags with the same
     * key. An administrator must grant you the permissions necessary to pass session tags. The administrator can also
     * create granular permissions to allow you to pass only specific session tags. For more information, see Tutorial:
     * Using Tags for Attribute-Based Access Control in the IAM User Guide. You can set the session tags as transitive.
     * Transitive tags persist during role chaining. For more information, see Chaining Roles with Session Tags in the IAM
     * User Guide. SAML Configuration Before your application can call AssumeRoleWithSAML, you must configure your SAML
     * identity provider (IdP) to issue the claims required by Amazon Web Services. Additionally, you must use Identity and
     * Access Management (IAM) to create a SAML provider entity in your Amazon Web Services account that represents your
     * identity provider. You must also create an IAM role that specifies this SAML provider in its trust policy. For more
     * information, see the following resources: About SAML 2.0-based Federation in the IAM User Guide. Creating SAML
     * Identity Providers in the IAM User Guide. Configuring a Relying Party and Claims in the IAM User Guide. Creating a
     * Role for SAML 2.0 Federation in the IAM User Guide.
     *
     * @throws ExpiredTokenException
     * @throws IDPRejectedClaimException
     * @throws InvalidIdentityTokenException
     * @throws MalformedPolicyDocumentException
     * @throws PackedPolicyTooLargeException
     * @throws RegionDisabledException
     * @throws StsException
     */
    public function assumeRoleWithSAML(
        AssumeRoleWithSAMLRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssumeRoleWithSAMLResponse
    {
        /** @var AssumeRoleWithSAMLResponse */
        return $this->executeOperation(
            AssumeRoleWithSAMLOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns a set of temporary security credentials for users who have been authenticated in a mobile or web application
     * with a web identity provider. Example providers include the OAuth 2.0 providers Login with Amazon and Facebook, or
     * any OpenID Connect-compatible identity provider such as Google or Amazon Cognito federated identities. For mobile
     * applications, we recommend that you use Amazon Cognito. You can use Amazon Cognito with the Amazon Web Services SDK
     * for iOS Developer Guide and the Amazon Web Services SDK for Android Developer Guide to uniquely identify a user. You
     * can also supply the user with a consistent identity throughout the lifetime of an application. To learn more about
     * Amazon Cognito, see Amazon Cognito identity pools in Amazon Cognito Developer Guide. Calling
     * AssumeRoleWithWebIdentity does not require the use of Amazon Web Services security credentials. Therefore, you can
     * distribute an application (for example, on mobile devices) that requests temporary security credentials without
     * including long-term Amazon Web Services credentials in the application. You also don't need to deploy server-based
     * proxy services that use long-term Amazon Web Services credentials. Instead, the identity of the caller is validated
     * by using a token from the web identity provider. For a comparison of AssumeRoleWithWebIdentity with the other API
     * operations that produce temporary credentials, see Requesting Temporary Security Credentials and Compare STS
     * credentials in the IAM User Guide. The temporary security credentials returned by this API consist of an access key
     * ID, a secret access key, and a security token. Applications can use these temporary security credentials to sign
     * calls to Amazon Web Services service API operations. Session Duration By default, the temporary security credentials
     * created by AssumeRoleWithWebIdentity last for one hour. However, you can use the optional DurationSeconds parameter
     * to specify the duration of your session. You can provide a value from 900 seconds (15 minutes) up to the maximum
     * session duration setting for the role. This setting can have a value from 1 hour to 12 hours. To learn how to view
     * the maximum value for your role, see Update the maximum session duration for a role in the IAM User Guide. The
     * maximum session duration limit applies when you use the AssumeRole* API operations or the assume-role* CLI commands.
     * However the limit does not apply when you use those operations to create a console URL. For more information, see
     * Using IAM Roles in the IAM User Guide. Permissions The temporary security credentials created by
     * AssumeRoleWithWebIdentity can be used to make API calls to any Amazon Web Services service with the following
     * exception: you cannot call the STS GetFederationToken or GetSessionToken API operations. (Optional) You can pass
     * inline or managed session policies to this operation. You can pass a single JSON policy document to use as an inline
     * session policy. You can also specify up to 10 managed policy Amazon Resource Names (ARNs) to use as managed session
     * policies. The plaintext that you use for both inline and managed session policies can't exceed 2,048 characters.
     * Passing policies to this operation returns new temporary credentials. The resulting session's permissions are the
     * intersection of the role's identity-based policy and the session policies. You can use the role's temporary
     * credentials in subsequent Amazon Web Services API calls to access resources in the account that owns the role. You
     * cannot use session policies to grant more permissions than those allowed by the identity-based policy of the role
     * that is being assumed. For more information, see Session Policies in the IAM User Guide. Tags (Optional) You can
     * configure your IdP to pass attributes into your web identity token as session tags. Each session tag consists of a
     * key name and an associated value. For more information about session tags, see Passing session tags using
     * AssumeRoleWithWebIdentity in the IAM User Guide. You can pass up to 50 session tags. The plaintext session tag keys
     * can’t exceed 128 characters and the values can’t exceed 256 characters. For these and additional limits, see IAM
     * and STS Character Limits in the IAM User Guide. You can pass a session tag with the same key as a tag that is
     * attached to the role. When you do, the session tag overrides the role tag with the same key. An administrator must
     * grant you the permissions necessary to pass session tags. The administrator can also create granular permissions to
     * allow you to pass only specific session tags. For more information, see Tutorial: Using Tags for Attribute-Based
     * Access Control in the IAM User Guide. You can set the session tags as transitive. Transitive tags persist during role
     * chaining. For more information, see Chaining Roles with Session Tags in the IAM User Guide. Identities Before your
     * application can call AssumeRoleWithWebIdentity, you must have an identity token from a supported identity provider
     * and create a role that the application can assume. The role that your application assumes must trust the identity
     * provider that is associated with the identity token. In other words, the identity provider must be specified in the
     * role's trust policy. Calling AssumeRoleWithWebIdentity can result in an entry in your CloudTrail logs. The entry
     * includes the Subject of the provided web identity token. We recommend that you avoid using any personally
     * identifiable information (PII) in this field. For example, you could instead use a GUID or a pairwise identifier, as
     * suggested in the OIDC specification. For more information about how to use OIDC federation and the
     * AssumeRoleWithWebIdentity API, see the following resources: Using Web Identity Federation API Operations for Mobile
     * Apps and Federation Through a Web-based Identity Provider. Amazon Web Services SDK for iOS Developer Guide and Amazon
     * Web Services SDK for Android Developer Guide. These toolkits contain sample apps that show how to invoke the identity
     * providers. The toolkits then show how to use the information from these providers to get and use temporary security
     * credentials.
     *
     * @throws ExpiredTokenException
     * @throws IDPCommunicationErrorException
     * @throws IDPRejectedClaimException
     * @throws InvalidIdentityTokenException
     * @throws MalformedPolicyDocumentException
     * @throws PackedPolicyTooLargeException
     * @throws RegionDisabledException
     * @throws StsException
     */
    public function assumeRoleWithWebIdentity(
        AssumeRoleWithWebIdentityRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssumeRoleWithWebIdentityResponse
    {
        /** @var AssumeRoleWithWebIdentityResponse */
        return $this->executeOperation(
            AssumeRoleWithWebIdentityOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns a set of short term credentials you can use to perform privileged tasks on a member account in your
     * organization. You must use credentials from an Organizations management account or a delegated administrator account
     * for IAM to call AssumeRoot. You cannot use root user credentials to make this call. Before you can launch a
     * privileged session, you must have centralized root access in your organization. For steps to enable this feature, see
     * Centralize root access for member accounts in the IAM User Guide. The STS global endpoint is not supported for
     * AssumeRoot. You must send this request to a Regional STS endpoint. For more information, see Endpoints. You can track
     * AssumeRoot in CloudTrail logs to determine what actions were performed in a session. For more information, see Track
     * privileged tasks in CloudTrail in the IAM User Guide. When granting access to privileged tasks you should only grant
     * the necessary permissions required to perform that task. For more information, see Security best practices in IAM. In
     * addition, you can use service control policies (SCPs) to manage and limit permissions in your organization. See
     * General examples in the Organizations User Guide for more information on SCPs.
     *
     * @throws ExpiredTokenException
     * @throws RegionDisabledException
     * @throws StsException
     */
    public function assumeRoot(AssumeRootRequest $input, ?RequestOverrideConfig $overrides = null): AssumeRootResponse
    {
        /** @var AssumeRootResponse */
        return $this->executeOperation(
            AssumeRootOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Decodes additional information about the authorization status of a request from an encoded message returned in
     * response to an Amazon Web Services request. For example, if a user is not authorized to perform an operation that he
     * or she has requested, the request returns a Client.UnauthorizedOperation response (an HTTP 403 response). Some Amazon
     * Web Services operations additionally return an encoded message that can provide details about this authorization
     * failure. Only certain Amazon Web Services operations return an encoded authorization message. The documentation for
     * an individual operation indicates whether that operation returns an encoded message in addition to returning an HTTP
     * code. The message is encoded because the details of the authorization status can contain privileged information that
     * the user who requested the operation should not see. To decode an authorization status message, a user must be
     * granted permissions through an IAM policy to request the DecodeAuthorizationMessage (sts:DecodeAuthorizationMessage)
     * action. The decoded message includes the following type of information: Whether the request was denied due to an
     * explicit deny or due to the absence of an explicit allow. For more information, see Determining Whether a Request is
     * Allowed or Denied in the IAM User Guide. The principal who made the request. The requested action. The requested
     * resource. The values of condition keys in the context of the user's request.
     *
     * @throws InvalidAuthorizationMessageException
     * @throws StsException
     */
    public function decodeAuthorizationMessage(
        DecodeAuthorizationMessageRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DecodeAuthorizationMessageResponse
    {
        /** @var DecodeAuthorizationMessageResponse */
        return $this->executeOperation(
            DecodeAuthorizationMessageOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns the account identifier for the specified access key ID. Access keys consist of two parts: an access key ID
     * (for example, AKIAIOSFODNN7EXAMPLE) and a secret access key (for example, wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY).
     * For more information about access keys, see Managing Access Keys for IAM Users in the IAM User Guide. When you pass
     * an access key ID to this operation, it returns the ID of the Amazon Web Services account to which the keys belong.
     * Access key IDs beginning with AKIA are long-term credentials for an IAM user or the Amazon Web Services account root
     * user. Access key IDs beginning with ASIA are temporary credentials that are created using STS operations. If the
     * account in the response belongs to you, you can sign in as the root user and review your root user access keys. Then,
     * you can pull a credentials report to learn which IAM user owns the keys. To learn who requested the temporary
     * credentials for an ASIA access key, view the STS events in your CloudTrail logs in the IAM User Guide. This operation
     * does not indicate the state of the access key. The key might be active, inactive, or deleted. Active keys might not
     * have permissions to perform an operation. Providing a deleted access key might return an error that the key doesn't
     * exist.
     *
     * @throws StsException
     */
    public function getAccessKeyInfo(
        GetAccessKeyInfoRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetAccessKeyInfoResponse
    {
        /** @var GetAccessKeyInfoResponse */
        return $this->executeOperation(
            GetAccessKeyInfoOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns details about the IAM user or role whose credentials are used to call the operation. No permissions are
     * required to perform this operation. If an administrator attaches a policy to your identity that explicitly denies
     * access to the sts:GetCallerIdentity action, you can still perform this operation. Permissions are not required
     * because the same information is returned when access is denied. To view an example response, see I Am Not Authorized
     * to Perform: iam:DeleteVirtualMFADevice in the IAM User Guide.
     *
     * @throws StsException
     */
    public function getCallerIdentity(
        ?GetCallerIdentityRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetCallerIdentityResponse
    {
        /** @var GetCallerIdentityResponse */
        return $this->executeOperation(
            GetCallerIdentityOperation::instance(),
            $input ?? new GetCallerIdentityRequest(),
            $overrides
        );
    }

    /**
     * Returns an X.509 SPIFFE Verifiable Identity Document (X509-SVID) for the workload identity of the calling session.
     * Your workload can use the certificate to prove its identity to peers, for example in mutual TLS (mTLS). The X.509
     * signer of the workload identity provider that issued the workload identity of the session signs the certificate in
     * the Amazon Web Services Region that you send the request to. You can call GetCertificate only with temporary
     * credentials for a role session that has a workload identity, and the workload identity provider must use the SPIFFE
     * naming scheme. You can't call it with long-term IAM user credentials or with federated user credentials from
     * GetFederationToken. Amazon Web Services STS denies the request if the calling session doesn't have a workload
     * identity. Amazon Web Services STS also denies the request if the workload identity template or provider of the
     * session no longer exists. Amazon Web Services STS takes the identity in the certificate from the calling session, not
     * from the request. Amazon Web Services STS uses only the public key from the certificate signing request (CSR) that
     * you provide. The certificate chain in the response can include the root certificate authority (CA) certificate, so
     * don't use it as a source of trust anchors. To verify certificates that Amazon Web Services STS issues, get trust
     * anchors only from GetTrustBundles. To call GetCertificate, you must have permission for the sts:GetCertificate
     * action. Because Amazon Web Services STS issues the certificate on your behalf, you must also have permission for the
     * acm-pca:IssueCertificate and acm-pca:GetCertificate actions on the certificate authority (CA) that the signer of the
     * workload identity provider uses. Amazon Web Services STS returns some errors from Amazon Web Services Private CA to
     * you. If Amazon Web Services Private CA denies the request, the request fails with an access denied error. Check your
     * permissions on the CA. If the account that owns the CA has exceeded its Amazon Web Services Private CA quota for
     * issuing certificates, the request fails with a throttling error. Check the quotas for Amazon Web Services Private CA
     * in that account. The GetCertificate API is not available on the STS global endpoint. Send requests to an STS endpoint
     * in an Amazon Web Services Region.
     *
     * @throws MalformedCertificateSigningRequestException
     * @throws RegionalSignerUnavailableException
     * @throws SignerNotConfiguredException
     * @throws StsException
     */
    public function getCertificate(
        GetCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetCertificateResponse
    {
        /** @var GetCertificateResponse */
        return $this->executeOperation(
            GetCertificateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Exchanges a trade-in token for temporary Amazon Web Services credentials with the permissions associated with the
     * assumed principal. This operation allows you to obtain credentials for a specific principal based on a trade-in
     * token, enabling delegation of access to Amazon Web Services resources.
     *
     * @throws ExpiredTradeInTokenException
     * @throws PackedPolicyTooLargeException
     * @throws RegionDisabledException
     * @throws StsException
     */
    public function getDelegatedAccessToken(
        GetDelegatedAccessTokenRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDelegatedAccessTokenResponse
    {
        /** @var GetDelegatedAccessTokenResponse */
        return $this->executeOperation(
            GetDelegatedAccessTokenOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns a set of temporary security credentials (consisting of an access key ID, a secret access key, and a security
     * token) for a user. A typical use is in a proxy application that gets temporary security credentials on behalf of
     * distributed applications inside a corporate network. You must call the GetFederationToken operation using the
     * long-term security credentials of an IAM user. As a result, this call is appropriate in contexts where those
     * credentials can be safeguarded, usually in a server-based application. For a comparison of GetFederationToken with
     * the other API operations that produce temporary credentials, see Requesting Temporary Security Credentials and
     * Compare STS credentials in the IAM User Guide. Although it is possible to call GetFederationToken using the security
     * credentials of an Amazon Web Services account root user rather than an IAM user that you create for the purpose of a
     * proxy application, we do not recommend it. For more information, see Safeguard your root user credentials and don't
     * use them for everyday tasks in the IAM User Guide. You can create a mobile-based or browser-based app that can
     * authenticate users using a web identity provider like Login with Amazon, Facebook, Google, or an OpenID
     * Connect-compatible identity provider. In this case, we recommend that you use Amazon Cognito or
     * AssumeRoleWithWebIdentity. For more information, see Federation Through a Web-based Identity Provider in the IAM User
     * Guide. Session duration The temporary credentials are valid for the specified duration, from 900 seconds (15 minutes)
     * up to a maximum of 129,600 seconds (36 hours). The default session duration is 43,200 seconds (12 hours). Temporary
     * credentials obtained by using the root user credentials have a maximum duration of 3,600 seconds (1 hour).
     * Permissions You can use the temporary credentials created by GetFederationToken in any Amazon Web Services service
     * with the following exceptions: You cannot call any IAM operations using the CLI or the Amazon Web Services API. This
     * limitation does not apply to console sessions. You cannot call any STS operations except GetCallerIdentity,
     * GetScopedCredentials, or GetDelegatedAccessToken. You can use temporary credentials for single sign-on (SSO) to the
     * console. You must pass an inline or managed session policy to this operation. You can pass a single JSON policy
     * document to use as an inline session policy. You can also specify up to 10 managed policy Amazon Resource Names
     * (ARNs) to use as managed session policies. The plaintext that you use for both inline and managed session policies
     * can't exceed 2,048 characters. Though the session policy parameters are optional, if you do not pass a policy, then
     * the resulting federated user session has no permissions. When you pass session policies, the session permissions are
     * the intersection of the IAM user policies and the session policies that you pass. This gives you a way to further
     * restrict the permissions for a federated user. You cannot use session policies to grant more permissions than those
     * that are defined in the permissions policy of the IAM user. For more information, see Session Policies in the IAM
     * User Guide. For information about using GetFederationToken to create temporary security credentials, see
     * GetFederationToken—Federation Through a Custom Identity Broker. You can use the credentials to access a resource
     * that has a resource-based policy. If that policy specifically references the federated user session in the Principal
     * element of the policy, the session has the permissions allowed by the policy. These permissions are granted in
     * addition to the permissions granted by the session policies. Tags (Optional) You can pass tag key-value pairs to your
     * session. These are called session tags. For more information about session tags, see Passing Session Tags in STS in
     * the IAM User Guide. You can create a mobile-based or browser-based app that can authenticate users using a web
     * identity provider like Login with Amazon, Facebook, Google, or an OpenID Connect-compatible identity provider. In
     * this case, we recommend that you use Amazon Cognito or AssumeRoleWithWebIdentity. For more information, see
     * Federation Through a Web-based Identity Provider in the IAM User Guide. An administrator must grant you the
     * permissions necessary to pass session tags. The administrator can also create granular permissions to allow you to
     * pass only specific session tags. For more information, see Tutorial: Using Tags for Attribute-Based Access Control in
     * the IAM User Guide. Tag key–value pairs are not case sensitive, but case is preserved. This means that you cannot
     * have separate Department and department tag keys. Assume that the user that you are federating has the
     * Department=Marketing tag and you pass the department=engineering session tag. Department and department are not saved
     * as separate tags, and the session tag passed in the request takes precedence over the user tag.
     *
     * @throws MalformedPolicyDocumentException
     * @throws PackedPolicyTooLargeException
     * @throws RegionDisabledException
     * @throws StsException
     */
    public function getFederationToken(
        GetFederationTokenRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetFederationTokenResponse
    {
        /** @var GetFederationTokenResponse */
        return $this->executeOperation(
            GetFederationTokenOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns a set of temporary security credentials that are scoped down from the caller's existing temporary security
     * credentials. GetScopedCredentials preserves the caller's identity while narrowing the permissions and optionally
     * shortening the session lifetime. For a comparison of GetScopedCredentials with the other API operations that produce
     * temporary security credentials, see Requesting Temporary Security Credentials and Compare STS credentials in the IAM
     * User Guide. Credential requirements You can only call GetScopedCredentials with temporary security credentials, for
     * example, credentials from an assumed role or a federated session. You cannot call it with IAM user credentials or
     * root credentials. If you want to scope down IAM user credentials, first call GetSessionToken to get temporary
     * security credentials, and then call GetScopedCredentials with those credentials. The GetScopedCredentials API is not
     * available on the STS Global endpoint.
     *
     * @throws InsufficientSessionLifetimeException
     * @throws InvalidSubjectCredentialsException
     * @throws MalformedPolicyDocumentException
     * @throws PackedPolicyTooLargeException
     * @throws StsException
     */
    public function getScopedCredentials(
        ?GetScopedCredentialsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetScopedCredentialsResponse
    {
        /** @var GetScopedCredentialsResponse */
        return $this->executeOperation(
            GetScopedCredentialsOperation::instance(),
            $input ?? new GetScopedCredentialsRequest(),
            $overrides
        );
    }

    /**
     * Returns a set of temporary credentials for an Amazon Web Services account or IAM user. The credentials consist of an
     * access key ID, a secret access key, and a security token. Typically, you use GetSessionToken if you want to use MFA
     * to protect programmatic calls to specific Amazon Web Services API operations like Amazon EC2 StopInstances.
     * MFA-enabled IAM users must call GetSessionToken and submit an MFA code that is associated with their MFA device.
     * Using the temporary security credentials that the call returns, IAM users can then make programmatic calls to API
     * operations that require MFA authentication. An incorrect MFA code causes the API to return an access denied error.
     * For a comparison of GetSessionToken with the other API operations that produce temporary credentials, see Requesting
     * Temporary Security Credentials and Compare STS credentials in the IAM User Guide. No permissions are required for
     * users to perform this operation. The purpose of the sts:GetSessionToken operation is to authenticate the user using
     * MFA. You cannot use policies to control authentication operations. For more information, see Permissions for
     * GetSessionToken in the IAM User Guide. Session Duration The GetSessionToken operation must be called by using the
     * long-term Amazon Web Services security credentials of an IAM user. Credentials that are created by IAM users are
     * valid for the duration that you specify. This duration can range from 900 seconds (15 minutes) up to a maximum of
     * 129,600 seconds (36 hours), with a default of 43,200 seconds (12 hours). Credentials based on account credentials can
     * range from 900 seconds (15 minutes) up to 3,600 seconds (1 hour), with a default of 1 hour. Permissions The temporary
     * security credentials created by GetSessionToken can be used to make API calls to any Amazon Web Services service with
     * the following exceptions: You cannot call any IAM API operations unless MFA authentication information is included in
     * the request. You cannot call any STS API except AssumeRole, GetCallerIdentity, GetScopedCredentials,
     * GetWebIdentityToken, or GetDelegatedAccessToken. The credentials that GetSessionToken returns are based on
     * permissions associated with the IAM user whose credentials were used to call the operation. The temporary credentials
     * have the same permissions as the IAM user. Although it is possible to call GetSessionToken using the security
     * credentials of an Amazon Web Services account root user rather than an IAM user, we do not recommend it. If
     * GetSessionToken is called using root user credentials, the temporary credentials have root user permissions. For more
     * information, see Safeguard your root user credentials and don't use them for everyday tasks in the IAM User Guide For
     * more information about using GetSessionToken to create temporary credentials, see Temporary Credentials for Users in
     * Untrusted Environments in the IAM User Guide.
     *
     * @throws RegionDisabledException
     * @throws StsException
     */
    public function getSessionToken(
        ?GetSessionTokenRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetSessionTokenResponse
    {
        /** @var GetSessionTokenResponse */
        return $this->executeOperation(
            GetSessionTokenOperation::instance(),
            $input ?? new GetSessionTokenRequest(),
            $overrides
        );
    }

    /**
     * Returns the trust bundles for a workload identity provider. Relying parties use a trust bundle to verify the
     * X509-SVIDs and JWT-SVIDs of the workloads of that provider. For more information, see GetCertificate and
     * GetWebIdentityToken. A trust bundle contains the public keys that the provider currently publishes. Amazon Web
     * Services STS publishes the key of a new signer before the signer starts signing. After a signer stops signing, Amazon
     * Web Services STS continues to publish its key for at least as long as any certificate or token that it signed is
     * valid. Get the trust bundle again at the interval in its spiffe_refresh_hint value, and trust every key that it
     * contains. If the provider has no signers, the trust bundle contains no keys. You can get the trust bundles for a
     * provider that your account owns. For a provider that an organization owns, you can get its trust bundles from any
     * account in that organization. If you specify a provider that doesn't exist or that is outside that scope, the request
     * fails with ResourceNotFoundException. You can call GetTrustBundles with long-term or temporary credentials. You must
     * have permission for the sts:GetTrustBundles action. The action doesn't support resource-level permissions. The
     * GetTrustBundles API is not available on the STS global endpoint. Send requests to an STS endpoint in an Amazon Web
     * Services Region.
     *
     * @throws ResourceNotFoundException
     * @throws StsException
     */
    public function getTrustBundles(
        GetTrustBundlesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetTrustBundlesResponse
    {
        /** @var GetTrustBundlesResponse */
        return $this->executeOperation(
            GetTrustBundlesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns a signed JSON Web Token (JWT) that represents the calling Amazon Web Services identity or, if you set
     * SubjectMode to OriginIdentity, the human user or workload on whose behalf the calling session acts. The returned JWT
     * can be used to authenticate with external services that support OIDC discovery. The token is signed by Amazon Web
     * Services STS and can be publicly verified using the verification keys published at the issuer's JWKS endpoint. For a
     * token of type AWSIdentity (the default), the sub (subject) claim contains the identity that SubjectMode selects.
     * Whichever subject mode you use, the principal_id claim under the https://sts.amazonaws.com/ namespace contains the
     * ARN of the principal that requested the token, when that principal has an ARN. For a role session, this is the ARN of
     * the role. If you set TokenType to JWT_SVID, Amazon Web Services STS instead returns a JWT SPIFFE Verifiable Identity
     * Document (JWT-SVID) for the workload identity of the calling session. You can request a JWT-SVID only with temporary
     * credentials for a role session that has a workload identity, and the workload identity provider must use the SPIFFE
     * naming scheme. Amazon Web Services STS sets the sub claim to the SPIFFE ID of the workload and the iss claim from the
     * workload identity provider, and signs the token with the JWT signer of the provider. A JWT-SVID contains only the
     * sub, aud, iss, iat, exp, and jti claims. You must specify exactly one audience for a JWT-SVID, and you can't specify
     * Tags. The iss claim of a JWT-SVID identifies a public issuer endpoint that publishes OpenID Connect (OIDC) discovery
     * metadata and a JSON Web Key Set (JWKS) for the provider. Services that verify the token (relying parties) can verify
     * a JWT-SVID through standard OIDC discovery from the iss value, in the same way as a token of type AWSIdentity. They
     * can also verify it with the trust bundle that GetTrustBundles returns. TokenType is mutually exclusive with
     * SubjectMode and Scope. If you specify TokenType, with either value, you can't also specify SubjectMode or Scope. The
     * GetWebIdentityToken API is not available on the STS Global endpoint.
     *
     * @throws JWTPayloadSizeExceededException
     * @throws OutboundWebIdentityFederationDisabledException
     * @throws RegionalSignerUnavailableException
     * @throws SessionDurationEscalationException
     * @throws SignerNotConfiguredException
     * @throws StsException
     */
    public function getWebIdentityToken(
        GetWebIdentityTokenRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetWebIdentityTokenResponse
    {
        /** @var GetWebIdentityTokenResponse */
        return $this->executeOperation(
            GetWebIdentityTokenOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Issues a workload identity context for a workload that an Amazon Web Services service runs for you. The service
     * passes the context to AssumeRole in ProvidedContexts to get temporary security credentials for the workload. The
     * resulting role session has the workload identity. If the workload identity provider uses the SPIFFE naming scheme,
     * your workload can then call GetCertificate, or GetWebIdentityToken with a TokenType of JWT_SVID. Amazon Web Services
     * services that run workloads call this operation with their own service credentials. You don't call it yourself. The
     * service describes the workload in an attestation document, and names a workload identity template in
     * WorkloadIdentityTemplateArn. Amazon Web Services STS builds the identity of the workload from the template and the
     * attested values. The service must also name the account and the resource that it acts for, which Amazon Web Services
     * STS makes available as the aws:SourceAccount and aws:SourceArn condition keys. For a template that an account owns,
     * the source account must be that account. For one that an organization owns, the source account must be a member of
     * that organization. Amazon Web Services STS issues the context only if the template has an attestation policy, and
     * that policy allows the calling service to issue it for the attested values. The attestation policy sees each attested
     * value as a condition key whose name begins with aws:WorkloadAttestation/aws/. If the policy doesn't allow the
     * request, or the template doesn't exist, the request fails with AccessDenied. A context can be redeemed only by the
     * service that requested it, with the same source account and source ARN, only for the role in TargetRoleArn, and only
     * until Expiration. The role session that AssumeRole returns ends no later than SessionExpiration. The trust policy of
     * the role must allow the sts:AssumeRole action for the calling service. The IssueWorkloadIdentityContext API is not
     * available on the STS global endpoint or in every partition. Send requests to an STS endpoint in an Amazon Web
     * Services Region where the API is available.
     *
     * @throws InvalidAttestationDocumentException
     * @throws InvalidWorkloadIdentityConfigurationException
     * @throws StsException
     */
    public function issueWorkloadIdentityContext(
        IssueWorkloadIdentityContextRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): IssueWorkloadIdentityContextResponse
    {
        /** @var IssueWorkloadIdentityContextResponse */
        return $this->executeOperation(
            IssueWorkloadIdentityContextOperation::instance(),
            $input,
            $overrides
        );
    }
}
