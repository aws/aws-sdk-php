<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\MacSystemIntegrityProtectionConfigurationRequest;
use Aws\Services\Ec2\Shape\MacSystemIntegrityProtectionSettingStatus;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class CreateMacSystemIntegrityProtectionModificationTaskRequest implements
    SerializableStructInterface,
    JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateMacSystemIntegrityProtectionModificationTaskRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_MAC_SYSTEM_INTEGRITY_PROTECTION_STATUS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_MAC_CREDENTIALS;
    private static Schema $SCHEMA_MAC_SYSTEM_INTEGRITY_PROTECTION_CONFIGURATION;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    public readonly ?MacSystemIntegrityProtectionSettingStatus $macSystemIntegrityProtectionStatus;

    /**
     * @param ?string $instanceId The ID of the Amazon EC2 Mac instance.
     * @param ?MacSystemIntegrityProtectionSettingStatus $macSystemIntegrityProtectionStatus Specifies the overall SIP
     *        status for the instance. To enable all SIP settings, specify enabled. To disable all SIP settings, specify
     * disabled.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring Idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $macCredentials [Apple silicon Mac instances only] Specifies the following credentials: Internal disk
     *        administrative user Username - Only the default administrative user (aws-managed-user) is supported and it is
     * used by
     *        default. You can't specify a different administrative user. Password - If you did not change the default
     * password for
     *        aws-managed-user, specify the default password, which is blank. Otherwise, specify your password. Amazon EBS
     * root
     *        volume administrative user Username - If you did not change the default administrative user, specify ec2-user.
     *        Otherwise, specify the username for your administrative user. Password - Specify the password for the
     * administrative
     *        user. The credentials must be specified in the following JSON format: {
     *        "internalDiskPassword":"internal-disk-admin_password", "rootVolumeUsername":"root-volume-admin_username",
     *        "rootVolumepassword":"root-volume-admin_password" }
     * @param ?MacSystemIntegrityProtectionConfigurationRequest $macSystemIntegrityProtectionConfiguration Specifies the
     *        overrides to selectively enable or disable individual SIP settings. The individual settings you specify here
     * override
     *        the overall SIP status you specify for MacSystemIntegrityProtectionStatus.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        MacSystemIntegrityProtectionSettingStatus|string|null $macSystemIntegrityProtectionStatus = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        /** @sensitive */
        public readonly ?string $macCredentials = null,
        public readonly ?MacSystemIntegrityProtectionConfigurationRequest $macSystemIntegrityProtectionConfiguration = null,
        public readonly ?array $tagSpecifications = null
    ) {
        $this->macSystemIntegrityProtectionStatus = $macSystemIntegrityProtectionStatus === null || $macSystemIntegrityProtectionStatus instanceof MacSystemIntegrityProtectionSettingStatus ? $macSystemIntegrityProtectionStatus : MacSystemIntegrityProtectionSettingStatus::fromValue($macSystemIntegrityProtectionStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createMacSystemIntegrityProtectionModificationTaskRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_MAC_SYSTEM_INTEGRITY_PROTECTION_STATUS = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_MAC_CREDENTIALS = $m[4];
        self::$SCHEMA_MAC_SYSTEM_INTEGRITY_PROTECTION_CONFIGURATION = $m[5];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[6];
        return self::$SCHEMA = $s;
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
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->macSystemIntegrityProtectionStatus)) {
            $serializer->serializeString(self::$SCHEMA_MAC_SYSTEM_INTEGRITY_PROTECTION_STATUS, $this->macSystemIntegrityProtectionStatus->value, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->macCredentials)) {
            $serializer->serializeString(self::$SCHEMA_MAC_CREDENTIALS, $this->macCredentials, 4);
        }
        if (isset($this->macSystemIntegrityProtectionConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_MAC_SYSTEM_INTEGRITY_PROTECTION_CONFIGURATION, $this->macSystemIntegrityProtectionConfiguration, 5);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->macSystemIntegrityProtectionStatus,
            2 => $this->clientToken,
            3 => $this->dryRun,
            4 => $this->macCredentials,
            5 => $this->macSystemIntegrityProtectionConfiguration,
            6 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->macSystemIntegrityProtectionStatus,
            $this->clientToken,
            $this->dryRun,
            $this->macCredentials,
            $this->macSystemIntegrityProtectionConfiguration,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
