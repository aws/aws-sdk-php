<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes an Amazon FPGA image (AFI).
 */
final class FpgaImage implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FpgaImage';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FPGA_IMAGE_ID;
    private static Schema $SCHEMA_FPGA_IMAGE_GLOBAL_ID;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_SHELL_VERSION;
    private static Schema $SCHEMA_PCI_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_UPDATE_TIME;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_OWNER_ALIAS;
    private static Schema $SCHEMA_PRODUCT_CODES;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_PUBLIC;
    private static Schema $SCHEMA_DATA_RETENTION_SUPPORT;
    private static Schema $SCHEMA_INSTANCE_TYPES;

    /**
     * @param ?string $fpgaImageId The FPGA image identifier (AFI ID).
     * @param ?string $fpgaImageGlobalId The global FPGA image identifier (AGFI ID).
     * @param ?string $name The name of the AFI.
     * @param ?string $description The description of the AFI.
     * @param ?string $shellVersion The version of the Amazon Web Services Shell that was used to create the bitstream.
     * @param ?PciId $pciId Information about the PCI bus.
     * @param ?FpgaImageState $state Information about the state of the AFI.
     * @param ?float $createTime The date and time the AFI was created.
     * @param ?float $updateTime The time of the most recent update to the AFI.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the AFI.
     * @param ?string $ownerAlias The alias of the AFI owner. Possible values include self, amazon, and aws-marketplace.
     * @param list<\Aws\Services\Ec2\Shape\ProductCode>|null $productCodes
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?bool $public Indicates whether the AFI is public.
     * @param ?bool $dataRetentionSupport Indicates whether data retention support is enabled for the AFI.
     * @param list<string>|null $instanceTypes
     */
    public function __construct(
        public readonly ?string $fpgaImageId = null,
        public readonly ?string $fpgaImageGlobalId = null,
        public readonly ?string $name = null,
        public readonly ?string $description = null,
        public readonly ?string $shellVersion = null,
        public readonly ?PciId $pciId = null,
        public readonly ?FpgaImageState $state = null,
        public readonly ?float $createTime = null,
        public readonly ?float $updateTime = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $ownerAlias = null,
        public readonly ?array $productCodes = null,
        public readonly ?array $tags = null,
        public readonly ?bool $public = null,
        public readonly ?bool $dataRetentionSupport = null,
        public readonly ?array $instanceTypes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fpgaImage();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FPGA_IMAGE_ID = $m[0];
        self::$SCHEMA_FPGA_IMAGE_GLOBAL_ID = $m[1];
        self::$SCHEMA_NAME = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_SHELL_VERSION = $m[4];
        self::$SCHEMA_PCI_ID = $m[5];
        self::$SCHEMA_STATE = $m[6];
        self::$SCHEMA_CREATE_TIME = $m[7];
        self::$SCHEMA_UPDATE_TIME = $m[8];
        self::$SCHEMA_OWNER_ID = $m[9];
        self::$SCHEMA_OWNER_ALIAS = $m[10];
        self::$SCHEMA_PRODUCT_CODES = $m[11];
        self::$SCHEMA_TAGS = $m[12];
        self::$SCHEMA_PUBLIC = $m[13];
        self::$SCHEMA_DATA_RETENTION_SUPPORT = $m[14];
        self::$SCHEMA_INSTANCE_TYPES = $m[15];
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
        if (isset($this->fpgaImageGlobalId)) {
            $serializer->serializeString(self::$SCHEMA_FPGA_IMAGE_GLOBAL_ID, $this->fpgaImageGlobalId, 1);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->shellVersion)) {
            $serializer->serializeString(self::$SCHEMA_SHELL_VERSION, $this->shellVersion, 4);
        }
        if (isset($this->pciId)) {
            $serializer->serializeStruct(self::$SCHEMA_PCI_ID, $this->pciId, 5);
        }
        if (isset($this->state)) {
            $serializer->serializeStruct(self::$SCHEMA_STATE, $this->state, 6);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 7);
        }
        if (isset($this->updateTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATE_TIME, $this->updateTime, 8);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 9);
        }
        if (isset($this->ownerAlias)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ALIAS, $this->ownerAlias, 10);
        }
        if (isset($this->productCodes)) {
            $serializer->serializeList(self::$SCHEMA_PRODUCT_CODES, $this->productCodes, 11);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 12);
        }
        if (isset($this->public)) {
            $serializer->serializeBoolean(self::$SCHEMA_PUBLIC, $this->public, 13);
        }
        if (isset($this->dataRetentionSupport)) {
            $serializer->serializeBoolean(self::$SCHEMA_DATA_RETENTION_SUPPORT, $this->dataRetentionSupport, 14);
        }
        if (isset($this->instanceTypes)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_TYPES, $this->instanceTypes, 15);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fpgaImageId,
            1 => $this->fpgaImageGlobalId,
            2 => $this->name,
            3 => $this->description,
            4 => $this->shellVersion,
            5 => $this->pciId,
            6 => $this->state,
            7 => $this->createTime,
            8 => $this->updateTime,
            9 => $this->ownerId,
            10 => $this->ownerAlias,
            11 => $this->productCodes,
            12 => $this->tags,
            13 => $this->public,
            14 => $this->dataRetentionSupport,
            15 => $this->instanceTypes,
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
            $this->fpgaImageGlobalId,
            $this->name,
            $this->description,
            $this->shellVersion,
            $this->pciId,
            $this->state,
            $this->createTime,
            $this->updateTime,
            $this->ownerId,
            $this->ownerAlias,
            $this->productCodes,
            $this->tags,
            $this->public,
            $this->dataRetentionSupport,
            $this->instanceTypes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
