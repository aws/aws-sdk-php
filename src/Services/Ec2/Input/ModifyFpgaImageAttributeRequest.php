<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\FpgaImageAttributeName;
use Aws\Services\Ec2\Shape\LoadPermissionModifications;
use Aws\Services\Ec2\Shape\OperationType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyFpgaImageAttributeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyFpgaImageAttributeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FPGA_IMAGE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ATTRIBUTE;
    private static Schema $SCHEMA_OPERATION_TYPE;
    private static Schema $SCHEMA_USER_IDS;
    private static Schema $SCHEMA_USER_GROUPS;
    private static Schema $SCHEMA_PRODUCT_CODES;
    private static Schema $SCHEMA_LOAD_PERMISSION;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_NAME;

    public readonly ?FpgaImageAttributeName $attribute;
    public readonly ?OperationType $operationType;

    /**
     * @param ?string $fpgaImageId The ID of the AFI.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?FpgaImageAttributeName $attribute The name of the attribute.
     * @param ?OperationType $operationType The operation type.
     * @param list<string>|null $userIds
     * @param list<string>|null $userGroups
     * @param list<string>|null $productCodes
     * @param ?LoadPermissionModifications $loadPermission The load permission for the AFI.
     * @param ?string $description A description for the AFI.
     * @param ?string $name A name for the AFI.
     */
    public function __construct(
        public readonly ?string $fpgaImageId = null,
        public readonly ?bool $dryRun = null,
        FpgaImageAttributeName|string|null $attribute = null,
        OperationType|string|null $operationType = null,
        public readonly ?array $userIds = null,
        public readonly ?array $userGroups = null,
        public readonly ?array $productCodes = null,
        public readonly ?LoadPermissionModifications $loadPermission = null,
        public readonly ?string $description = null,
        public readonly ?string $name = null
    ) {
        $this->attribute = $attribute === null || $attribute instanceof FpgaImageAttributeName ? $attribute : FpgaImageAttributeName::fromValue($attribute);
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
        $s = Schemas::modifyFpgaImageAttributeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FPGA_IMAGE_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_ATTRIBUTE = $m[2];
        self::$SCHEMA_OPERATION_TYPE = $m[3];
        self::$SCHEMA_USER_IDS = $m[4];
        self::$SCHEMA_USER_GROUPS = $m[5];
        self::$SCHEMA_PRODUCT_CODES = $m[6];
        self::$SCHEMA_LOAD_PERMISSION = $m[7];
        self::$SCHEMA_DESCRIPTION = $m[8];
        self::$SCHEMA_NAME = $m[9];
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
        if (isset($this->fpgaImageId)) {
            $serializer->serializeString(self::$SCHEMA_FPGA_IMAGE_ID, $this->fpgaImageId, 0);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->attribute)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTE, $this->attribute->value, 2);
        }
        if (isset($this->operationType)) {
            $serializer->serializeString(self::$SCHEMA_OPERATION_TYPE, $this->operationType->value, 3);
        }
        if (isset($this->userIds)) {
            $serializer->serializeList(self::$SCHEMA_USER_IDS, $this->userIds, 4);
        }
        if (isset($this->userGroups)) {
            $serializer->serializeList(self::$SCHEMA_USER_GROUPS, $this->userGroups, 5);
        }
        if (isset($this->productCodes)) {
            $serializer->serializeList(self::$SCHEMA_PRODUCT_CODES, $this->productCodes, 6);
        }
        if (isset($this->loadPermission)) {
            $serializer->serializeStruct(self::$SCHEMA_LOAD_PERMISSION, $this->loadPermission, 7);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 8);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fpgaImageId,
            1 => $this->dryRun,
            2 => $this->attribute,
            3 => $this->operationType,
            4 => $this->userIds,
            5 => $this->userGroups,
            6 => $this->productCodes,
            7 => $this->loadPermission,
            8 => $this->description,
            9 => $this->name,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fpgaImageId,
            $this->dryRun,
            $this->attribute,
            $this->operationType,
            $this->userIds,
            $this->userGroups,
            $this->productCodes,
            $this->loadPermission,
            $this->description,
            $this->name
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
