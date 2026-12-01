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
 * The criteria that are evaluated to determine which AMIs are discoverable and usable in your account for the specified
 * Amazon Web Services Region. For more information, see How Allowed AMIs works in the Amazon EC2 User Guide.
 */
final class ImageCriterion implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImageCriterion';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE_PROVIDERS;
    private static Schema $SCHEMA_MARKETPLACE_PRODUCT_CODES;
    private static Schema $SCHEMA_IMAGE_NAMES;
    private static Schema $SCHEMA_DEPRECATION_TIME_CONDITION;
    private static Schema $SCHEMA_CREATION_DATE_CONDITION;
    private static Schema $SCHEMA_IMAGE_WATERMARKS;
    private static Schema $SCHEMA_SCAN_RESULT_CONDITION;

    /**
     * @param list<string>|null $imageProviders
     * @param list<string>|null $marketplaceProductCodes
     * @param list<string>|null $imageNames
     * @param ?DeprecationTimeCondition $deprecationTimeCondition The maximum period since deprecation for allowed images.
     * @param ?CreationDateCondition $creationDateCondition The maximum age for allowed images.
     * @param list<\Aws\Services\Ec2\Shape\ImageWatermarkFilterResponse>|null $imageWatermarks
     * @param ?ScanResultCondition $scanResultCondition The Amazon Inspector scan-result criteria that an AMI must meet to
     *        be allowed. The criteria can limit the highest finding severity, the number of days since Amazon Inspector
     * last
     *        scanned the AMI, and the number of days since Amazon Inspector reported a fix as available.
     */
    public function __construct(
        public readonly ?array $imageProviders = null,
        public readonly ?array $marketplaceProductCodes = null,
        public readonly ?array $imageNames = null,
        public readonly ?DeprecationTimeCondition $deprecationTimeCondition = null,
        public readonly ?CreationDateCondition $creationDateCondition = null,
        public readonly ?array $imageWatermarks = null,
        public readonly ?ScanResultCondition $scanResultCondition = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::imageCriterion();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE_PROVIDERS = $m[0];
        self::$SCHEMA_MARKETPLACE_PRODUCT_CODES = $m[1];
        self::$SCHEMA_IMAGE_NAMES = $m[2];
        self::$SCHEMA_DEPRECATION_TIME_CONDITION = $m[3];
        self::$SCHEMA_CREATION_DATE_CONDITION = $m[4];
        self::$SCHEMA_IMAGE_WATERMARKS = $m[5];
        self::$SCHEMA_SCAN_RESULT_CONDITION = $m[6];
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
        if (isset($this->imageProviders)) {
            $serializer->serializeList(self::$SCHEMA_IMAGE_PROVIDERS, $this->imageProviders, 0);
        }
        if (isset($this->marketplaceProductCodes)) {
            $serializer->serializeList(self::$SCHEMA_MARKETPLACE_PRODUCT_CODES, $this->marketplaceProductCodes, 1);
        }
        if (isset($this->imageNames)) {
            $serializer->serializeList(self::$SCHEMA_IMAGE_NAMES, $this->imageNames, 2);
        }
        if (isset($this->deprecationTimeCondition)) {
            $serializer->serializeStruct(self::$SCHEMA_DEPRECATION_TIME_CONDITION, $this->deprecationTimeCondition, 3);
        }
        if (isset($this->creationDateCondition)) {
            $serializer->serializeStruct(self::$SCHEMA_CREATION_DATE_CONDITION, $this->creationDateCondition, 4);
        }
        if (isset($this->imageWatermarks)) {
            $serializer->serializeList(self::$SCHEMA_IMAGE_WATERMARKS, $this->imageWatermarks, 5);
        }
        if (isset($this->scanResultCondition)) {
            $serializer->serializeStruct(self::$SCHEMA_SCAN_RESULT_CONDITION, $this->scanResultCondition, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->imageProviders,
            1 => $this->marketplaceProductCodes,
            2 => $this->imageNames,
            3 => $this->deprecationTimeCondition,
            4 => $this->creationDateCondition,
            5 => $this->imageWatermarks,
            6 => $this->scanResultCondition,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->imageProviders,
            $this->marketplaceProductCodes,
            $this->imageNames,
            $this->deprecationTimeCondition,
            $this->creationDateCondition,
            $this->imageWatermarks,
            $this->scanResultCondition
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
