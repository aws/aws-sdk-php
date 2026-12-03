<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class summaryKeyType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#summaryKeyType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function users(): self
    {
        return self::$known['Users'] ??= new self('Users');
    }

    public static function usersQuota(): self
    {
        return self::$known['UsersQuota'] ??= new self('UsersQuota');
    }

    public static function groups(): self
    {
        return self::$known['Groups'] ??= new self('Groups');
    }

    public static function groupsQuota(): self
    {
        return self::$known['GroupsQuota'] ??= new self('GroupsQuota');
    }

    public static function serverCertificates(): self
    {
        return self::$known['ServerCertificates'] ??= new self('ServerCertificates');
    }

    public static function serverCertificatesQuota(): self
    {
        return self::$known['ServerCertificatesQuota'] ??= new self('ServerCertificatesQuota');
    }

    public static function userPolicySizeQuota(): self
    {
        return self::$known['UserPolicySizeQuota'] ??= new self('UserPolicySizeQuota');
    }

    public static function groupPolicySizeQuota(): self
    {
        return self::$known['GroupPolicySizeQuota'] ??= new self('GroupPolicySizeQuota');
    }

    public static function groupsPerUserQuota(): self
    {
        return self::$known['GroupsPerUserQuota'] ??= new self('GroupsPerUserQuota');
    }

    public static function signingCertificatesPerUserQuota(): self
    {
        return self::$known['SigningCertificatesPerUserQuota'] ??= new self('SigningCertificatesPerUserQuota');
    }

    public static function accessKeysPerUserQuota(): self
    {
        return self::$known['AccessKeysPerUserQuota'] ??= new self('AccessKeysPerUserQuota');
    }

    public static function mFADevices(): self
    {
        return self::$known['MFADevices'] ??= new self('MFADevices');
    }

    public static function mFADevicesInUse(): self
    {
        return self::$known['MFADevicesInUse'] ??= new self('MFADevicesInUse');
    }

    public static function accountMFAEnabled(): self
    {
        return self::$known['AccountMFAEnabled'] ??= new self('AccountMFAEnabled');
    }

    public static function accountAccessKeysPresent(): self
    {
        return self::$known['AccountAccessKeysPresent'] ??= new self('AccountAccessKeysPresent');
    }

    public static function accountPasswordPresent(): self
    {
        return self::$known['AccountPasswordPresent'] ??= new self('AccountPasswordPresent');
    }

    public static function accountSigningCertificatesPresent(): self
    {
        return self::$known['AccountSigningCertificatesPresent'] ??= new self('AccountSigningCertificatesPresent');
    }

    public static function attachedPoliciesPerGroupQuota(): self
    {
        return self::$known['AttachedPoliciesPerGroupQuota'] ??= new self('AttachedPoliciesPerGroupQuota');
    }

    public static function attachedPoliciesPerRoleQuota(): self
    {
        return self::$known['AttachedPoliciesPerRoleQuota'] ??= new self('AttachedPoliciesPerRoleQuota');
    }

    public static function attachedPoliciesPerUserQuota(): self
    {
        return self::$known['AttachedPoliciesPerUserQuota'] ??= new self('AttachedPoliciesPerUserQuota');
    }

    public static function policies(): self
    {
        return self::$known['Policies'] ??= new self('Policies');
    }

    public static function policiesQuota(): self
    {
        return self::$known['PoliciesQuota'] ??= new self('PoliciesQuota');
    }

    public static function policySizeQuota(): self
    {
        return self::$known['PolicySizeQuota'] ??= new self('PolicySizeQuota');
    }

    public static function policyVersionsInUse(): self
    {
        return self::$known['PolicyVersionsInUse'] ??= new self('PolicyVersionsInUse');
    }

    public static function policyVersionsInUseQuota(): self
    {
        return self::$known['PolicyVersionsInUseQuota'] ??= new self('PolicyVersionsInUseQuota');
    }

    public static function versionsPerPolicyQuota(): self
    {
        return self::$known['VersionsPerPolicyQuota'] ??= new self('VersionsPerPolicyQuota');
    }

    public static function globalEndpointTokenVersion(): self
    {
        return self::$known['GlobalEndpointTokenVersion'] ??= new self('GlobalEndpointTokenVersion');
    }

    public static function assumeRolePolicySizeQuota(): self
    {
        return self::$known['AssumeRolePolicySizeQuota'] ??= new self('AssumeRolePolicySizeQuota');
    }

    public static function instanceProfiles(): self
    {
        return self::$known['InstanceProfiles'] ??= new self('InstanceProfiles');
    }

    public static function instanceProfilesQuota(): self
    {
        return self::$known['InstanceProfilesQuota'] ??= new self('InstanceProfilesQuota');
    }

    public static function providers(): self
    {
        return self::$known['Providers'] ??= new self('Providers');
    }

    public static function rolePolicySizeQuota(): self
    {
        return self::$known['RolePolicySizeQuota'] ??= new self('RolePolicySizeQuota');
    }

    public static function roles(): self
    {
        return self::$known['Roles'] ??= new self('Roles');
    }

    public static function rolesQuota(): self
    {
        return self::$known['RolesQuota'] ??= new self('RolesQuota');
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
            'Users' => self::$known['Users'] ??= new self('Users'),
            'UsersQuota' => self::$known['UsersQuota'] ??= new self('UsersQuota'),
            'Groups' => self::$known['Groups'] ??= new self('Groups'),
            'GroupsQuota' => self::$known['GroupsQuota'] ??= new self('GroupsQuota'),
            'ServerCertificates' => self::$known['ServerCertificates'] ??= new self('ServerCertificates'),
            'ServerCertificatesQuota' => self::$known['ServerCertificatesQuota'] ??= new self('ServerCertificatesQuota'),
            'UserPolicySizeQuota' => self::$known['UserPolicySizeQuota'] ??= new self('UserPolicySizeQuota'),
            'GroupPolicySizeQuota' => self::$known['GroupPolicySizeQuota'] ??= new self('GroupPolicySizeQuota'),
            'GroupsPerUserQuota' => self::$known['GroupsPerUserQuota'] ??= new self('GroupsPerUserQuota'),
            'SigningCertificatesPerUserQuota' => self::$known['SigningCertificatesPerUserQuota'] ??= new self('SigningCertificatesPerUserQuota'),
            'AccessKeysPerUserQuota' => self::$known['AccessKeysPerUserQuota'] ??= new self('AccessKeysPerUserQuota'),
            'MFADevices' => self::$known['MFADevices'] ??= new self('MFADevices'),
            'MFADevicesInUse' => self::$known['MFADevicesInUse'] ??= new self('MFADevicesInUse'),
            'AccountMFAEnabled' => self::$known['AccountMFAEnabled'] ??= new self('AccountMFAEnabled'),
            'AccountAccessKeysPresent' => self::$known['AccountAccessKeysPresent'] ??= new self('AccountAccessKeysPresent'),
            'AccountPasswordPresent' => self::$known['AccountPasswordPresent'] ??= new self('AccountPasswordPresent'),
            'AccountSigningCertificatesPresent' => self::$known['AccountSigningCertificatesPresent'] ??= new self('AccountSigningCertificatesPresent'),
            'AttachedPoliciesPerGroupQuota' => self::$known['AttachedPoliciesPerGroupQuota'] ??= new self('AttachedPoliciesPerGroupQuota'),
            'AttachedPoliciesPerRoleQuota' => self::$known['AttachedPoliciesPerRoleQuota'] ??= new self('AttachedPoliciesPerRoleQuota'),
            'AttachedPoliciesPerUserQuota' => self::$known['AttachedPoliciesPerUserQuota'] ??= new self('AttachedPoliciesPerUserQuota'),
            'Policies' => self::$known['Policies'] ??= new self('Policies'),
            'PoliciesQuota' => self::$known['PoliciesQuota'] ??= new self('PoliciesQuota'),
            'PolicySizeQuota' => self::$known['PolicySizeQuota'] ??= new self('PolicySizeQuota'),
            'PolicyVersionsInUse' => self::$known['PolicyVersionsInUse'] ??= new self('PolicyVersionsInUse'),
            'PolicyVersionsInUseQuota' => self::$known['PolicyVersionsInUseQuota'] ??= new self('PolicyVersionsInUseQuota'),
            'VersionsPerPolicyQuota' => self::$known['VersionsPerPolicyQuota'] ??= new self('VersionsPerPolicyQuota'),
            'GlobalEndpointTokenVersion' => self::$known['GlobalEndpointTokenVersion'] ??= new self('GlobalEndpointTokenVersion'),
            'AssumeRolePolicySizeQuota' => self::$known['AssumeRolePolicySizeQuota'] ??= new self('AssumeRolePolicySizeQuota'),
            'InstanceProfiles' => self::$known['InstanceProfiles'] ??= new self('InstanceProfiles'),
            'InstanceProfilesQuota' => self::$known['InstanceProfilesQuota'] ??= new self('InstanceProfilesQuota'),
            'Providers' => self::$known['Providers'] ??= new self('Providers'),
            'RolePolicySizeQuota' => self::$known['RolePolicySizeQuota'] ??= new self('RolePolicySizeQuota'),
            'Roles' => self::$known['Roles'] ??= new self('Roles'),
            'RolesQuota' => self::$known['RolesQuota'] ??= new self('RolesQuota'),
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
        return [self::users(), self::usersQuota(), self::groups(), self::groupsQuota(), self::serverCertificates(), self::serverCertificatesQuota(), self::userPolicySizeQuota(), self::groupPolicySizeQuota(), self::groupsPerUserQuota(), self::signingCertificatesPerUserQuota(), self::accessKeysPerUserQuota(), self::mFADevices(), self::mFADevicesInUse(), self::accountMFAEnabled(), self::accountAccessKeysPresent(), self::accountPasswordPresent(), self::accountSigningCertificatesPresent(), self::attachedPoliciesPerGroupQuota(), self::attachedPoliciesPerRoleQuota(), self::attachedPoliciesPerUserQuota(), self::policies(), self::policiesQuota(), self::policySizeQuota(), self::policyVersionsInUse(), self::policyVersionsInUseQuota(), self::versionsPerPolicyQuota(), self::globalEndpointTokenVersion(), self::assumeRolePolicySizeQuota(), self::instanceProfiles(), self::instanceProfilesQuota(), self::providers(), self::rolePolicySizeQuota(), self::roles(), self::rolesQuota()];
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
        return Schemas::summaryKeyType();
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
