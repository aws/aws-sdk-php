<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AttributeValue;
use Aws\Services\Ec2\Shape\LaunchPermissionModifications;
use Aws\Services\Ec2\Shape\OperationType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for ModifyImageAttribute.
 */
final class ModifyImageAttributeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyImageAttributeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_ATTRIBUTE;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_LAUNCH_PERMISSION;
    private static Schema $SCHEMA_OPERATION_TYPE;
    private static Schema $SCHEMA_PRODUCT_CODES;
    private static Schema $SCHEMA_USER_GROUPS;
    private static Schema $SCHEMA_USER_IDS;
    private static Schema $SCHEMA_VALUE;
    private static Schema $SCHEMA_ORGANIZATION_ARNS;
    private static Schema $SCHEMA_ORGANIZATIONAL_UNIT_ARNS;
    private static Schema $SCHEMA_IMDS_SUPPORT;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?OperationType $operationType;

    /**
     * @param ?string $imageId The ID of the AMI.
     * @param ?string $attribute The name of the attribute to modify. Valid values: description | imdsSupport |
     *        launchPermission
     * @param ?AttributeValue $description A new description for the AMI.
     * @param ?LaunchPermissionModifications $launchPermission A new launch permission for the AMI.
     * @param ?OperationType $operationType The operation type. This parameter can be used only when the Attribute parameter
     *        is launchPermission.
     * @param list<string>|null $productCodes
     * @param list<string>|null $userGroups
     * @param list<string>|null $userIds
     * @param ?string $value The value of the attribute being modified. This parameter can be used only when the Attribute
     *        parameter is description or imdsSupport.
     * @param list<string>|null $organizationArns
     * @param list<string>|null $organizationalUnitArns
     * @param ?AttributeValue $imdsSupport Set to v2.0 to indicate that IMDSv2 is specified in the AMI. Instances launched
     *        from this AMI will have HttpTokens automatically set to required so that, by default, the instance requires
     * that
     *        IMDSv2 is used when requesting instance metadata. In addition, HttpPutResponseHopLimit is set to 2. For more
     *        information, see Configure the AMI in the Amazon EC2 User Guide. Do not use this parameter unless your AMI
     * software
     *        supports IMDSv2. After you set the value to v2.0, you can't undo it. The only way to “reset” your AMI is
     * to
     *        create a new AMI from the underlying snapshot.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $imageId = null,
        public readonly ?string $attribute = null,
        public readonly ?AttributeValue $description = null,
        public readonly ?LaunchPermissionModifications $launchPermission = null,
        OperationType|string|null $operationType = null,
        public readonly ?array $productCodes = null,
        public readonly ?array $userGroups = null,
        public readonly ?array $userIds = null,
        public readonly ?string $value = null,
        public readonly ?array $organizationArns = null,
        public readonly ?array $organizationalUnitArns = null,
        public readonly ?AttributeValue $imdsSupport = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->operationType = $operationType === null || $operationType instanceof OperationType ? $operationType : OperationType::fromValue($operationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyImageAttributeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_ID = $m[0];
        self::$SCHEMA_ATTRIBUTE = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_LAUNCH_PERMISSION = $m[3];
        self::$SCHEMA_OPERATION_TYPE = $m[4];
        self::$SCHEMA_PRODUCT_CODES = $m[5];
        self::$SCHEMA_USER_GROUPS = $m[6];
        self::$SCHEMA_USER_IDS = $m[7];
        self::$SCHEMA_VALUE = $m[8];
        self::$SCHEMA_ORGANIZATION_ARNS = $m[9];
        self::$SCHEMA_ORGANIZATIONAL_UNIT_ARNS = $m[10];
        self::$SCHEMA_IMDS_SUPPORT = $m[11];
        self::$SCHEMA_DRY_RUN = $m[12];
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
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 0);
        }
        if (isset($this->attribute)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTE, $this->attribute, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeStruct(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->launchPermission)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_PERMISSION, $this->launchPermission, 3);
        }
        if (isset($this->operationType)) {
            $serializer->serializeString(self::$SCHEMA_OPERATION_TYPE, $this->operationType->value, 4);
        }
        if (isset($this->productCodes)) {
            $serializer->serializeList(self::$SCHEMA_PRODUCT_CODES, $this->productCodes, 5);
        }
        if (isset($this->userGroups)) {
            $serializer->serializeList(self::$SCHEMA_USER_GROUPS, $this->userGroups, 6);
        }
        if (isset($this->userIds)) {
            $serializer->serializeList(self::$SCHEMA_USER_IDS, $this->userIds, 7);
        }
        if (isset($this->value)) {
            $serializer->serializeString(self::$SCHEMA_VALUE, $this->value, 8);
        }
        if (isset($this->organizationArns)) {
            $serializer->serializeList(self::$SCHEMA_ORGANIZATION_ARNS, $this->organizationArns, 9);
        }
        if (isset($this->organizationalUnitArns)) {
            $serializer->serializeList(self::$SCHEMA_ORGANIZATIONAL_UNIT_ARNS, $this->organizationalUnitArns, 10);
        }
        if (isset($this->imdsSupport)) {
            $serializer->serializeStruct(self::$SCHEMA_IMDS_SUPPORT, $this->imdsSupport, 11);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageId,
            1 => $this->attribute,
            2 => $this->description,
            3 => $this->launchPermission,
            4 => $this->operationType,
            5 => $this->productCodes,
            6 => $this->userGroups,
            7 => $this->userIds,
            8 => $this->value,
            9 => $this->organizationArns,
            10 => $this->organizationalUnitArns,
            11 => $this->imdsSupport,
            12 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageId,
            $this->attribute,
            $this->description,
            $this->launchPermission,
            $this->operationType,
            $this->productCodes,
            $this->userGroups,
            $this->userIds,
            $this->value,
            $this->organizationArns,
            $this->organizationalUnitArns,
            $this->imdsSupport,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
