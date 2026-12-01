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
 * Describes the Amazon EBS features supported by the instance type.
 */
final class EbsInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EbsInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EBS_OPTIMIZED_SUPPORT;
    private static Schema $SCHEMA_ENCRYPTION_SUPPORT;
    private static Schema $SCHEMA_EBS_OPTIMIZED_INFO;
    private static Schema $SCHEMA_NVME_SUPPORT;
    private static Schema $SCHEMA_MAXIMUM_EBS_ATTACHMENTS;
    private static Schema $SCHEMA_ATTACHMENT_LIMIT_TYPE;
    private static Schema $SCHEMA_MAXIMUM_EBS_CARDS;
    private static Schema $SCHEMA_EBS_CARDS;

    public readonly ?EbsOptimizedSupport $ebsOptimizedSupport;
    public readonly ?EbsEncryptionSupport $encryptionSupport;
    public readonly ?EbsNvmeSupport $nvmeSupport;
    public readonly ?AttachmentLimitType $attachmentLimitType;

    /**
     * @param ?EbsOptimizedSupport $ebsOptimizedSupport Indicates whether the instance type is Amazon EBS-optimized. For
     *        more information, see Amazon EBS-optimized instances in Amazon EC2 User Guide.
     * @param ?EbsEncryptionSupport $encryptionSupport Indicates whether Amazon EBS encryption is supported.
     * @param ?EbsOptimizedInfo $ebsOptimizedInfo Describes the optimized EBS performance for the instance type.
     * @param ?EbsNvmeSupport $nvmeSupport Indicates whether non-volatile memory express (NVMe) is supported.
     * @param ?int $maximumEbsAttachments Indicates the maximum number of Amazon EBS volumes that can be attached to the
     *        instance type. For more information, see Amazon EBS volume limits for Amazon EC2 instances in the Amazon EC2
     * User
     *        Guide.
     * @param ?AttachmentLimitType $attachmentLimitType Indicates whether the instance type features a shared or dedicated
     *        Amazon EBS volume attachment limit. For more information, see Amazon EBS volume limits for Amazon EC2
     * instances in
     *        the Amazon EC2 User Guide.
     * @param ?int $maximumEbsCards Indicates the number of EBS cards supported by the instance type.
     * @param list<\Aws\Services\Ec2\Shape\EbsCardInfo>|null $ebsCards
     */
    public function __construct(
        EbsOptimizedSupport|string|null $ebsOptimizedSupport = null,
        EbsEncryptionSupport|string|null $encryptionSupport = null,
        public readonly ?EbsOptimizedInfo $ebsOptimizedInfo = null,
        EbsNvmeSupport|string|null $nvmeSupport = null,
        public readonly ?int $maximumEbsAttachments = null,
        AttachmentLimitType|string|null $attachmentLimitType = null,
        public readonly ?int $maximumEbsCards = null,
        public readonly ?array $ebsCards = null
    ) {
        $this->ebsOptimizedSupport = $ebsOptimizedSupport === null || $ebsOptimizedSupport instanceof EbsOptimizedSupport ? $ebsOptimizedSupport : EbsOptimizedSupport::fromValue($ebsOptimizedSupport);
        $this->encryptionSupport = $encryptionSupport === null || $encryptionSupport instanceof EbsEncryptionSupport ? $encryptionSupport : EbsEncryptionSupport::fromValue($encryptionSupport);
        $this->nvmeSupport = $nvmeSupport === null || $nvmeSupport instanceof EbsNvmeSupport ? $nvmeSupport : EbsNvmeSupport::fromValue($nvmeSupport);
        $this->attachmentLimitType = $attachmentLimitType === null || $attachmentLimitType instanceof AttachmentLimitType ? $attachmentLimitType : AttachmentLimitType::fromValue($attachmentLimitType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ebsInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EBS_OPTIMIZED_SUPPORT = $m[0];
        self::$SCHEMA_ENCRYPTION_SUPPORT = $m[1];
        self::$SCHEMA_EBS_OPTIMIZED_INFO = $m[2];
        self::$SCHEMA_NVME_SUPPORT = $m[3];
        self::$SCHEMA_MAXIMUM_EBS_ATTACHMENTS = $m[4];
        self::$SCHEMA_ATTACHMENT_LIMIT_TYPE = $m[5];
        self::$SCHEMA_MAXIMUM_EBS_CARDS = $m[6];
        self::$SCHEMA_EBS_CARDS = $m[7];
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
        if (isset($this->ebsOptimizedSupport)) {
            $serializer->serializeString(self::$SCHEMA_EBS_OPTIMIZED_SUPPORT, $this->ebsOptimizedSupport->value, 0);
        }
        if (isset($this->encryptionSupport)) {
            $serializer->serializeString(self::$SCHEMA_ENCRYPTION_SUPPORT, $this->encryptionSupport->value, 1);
        }
        if (isset($this->ebsOptimizedInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_EBS_OPTIMIZED_INFO, $this->ebsOptimizedInfo, 2);
        }
        if (isset($this->nvmeSupport)) {
            $serializer->serializeString(self::$SCHEMA_NVME_SUPPORT, $this->nvmeSupport->value, 3);
        }
        if (isset($this->maximumEbsAttachments)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_EBS_ATTACHMENTS, $this->maximumEbsAttachments, 4);
        }
        if (isset($this->attachmentLimitType)) {
            $serializer->serializeString(self::$SCHEMA_ATTACHMENT_LIMIT_TYPE, $this->attachmentLimitType->value, 5);
        }
        if (isset($this->maximumEbsCards)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_EBS_CARDS, $this->maximumEbsCards, 6);
        }
        if (isset($this->ebsCards)) {
            $serializer->serializeList(self::$SCHEMA_EBS_CARDS, $this->ebsCards, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ebsOptimizedSupport,
            1 => $this->encryptionSupport,
            2 => $this->ebsOptimizedInfo,
            3 => $this->nvmeSupport,
            4 => $this->maximumEbsAttachments,
            5 => $this->attachmentLimitType,
            6 => $this->maximumEbsCards,
            7 => $this->ebsCards,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ebsOptimizedSupport,
            $this->encryptionSupport,
            $this->ebsOptimizedInfo,
            $this->nvmeSupport,
            $this->maximumEbsAttachments,
            $this->attachmentLimitType,
            $this->maximumEbsCards,
            $this->ebsCards
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
