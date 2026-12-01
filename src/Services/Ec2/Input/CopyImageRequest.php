<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for CopyImage.
 */
final class CopyImageRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CopyImageRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_SOURCE_IMAGE_ID;
    private static Schema $SCHEMA_SOURCE_REGION;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_KMS_KEY_ID;
    private static Schema $SCHEMA_DESTINATION_OUTPOST_ARN;
    private static Schema $SCHEMA_COPY_IMAGE_TAGS;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_SNAPSHOT_COPY_COMPLETION_DURATION_MINUTES;
    private static Schema $SCHEMA_DESTINATION_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_DESTINATION_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $name The name of the new AMI.
     * @param ?string $sourceImageId The ID of the AMI to copy.
     * @param ?string $sourceRegion The name of the Region that contains the AMI to copy.
     * @param ?string $clientToken Unique, case-sensitive identifier you provide to ensure idempotency of the request. For
     *        more information, see Ensuring idempotency in Amazon EC2 API requests in the Amazon EC2 API Reference.
     * @param ?string $description A description for the new AMI.
     * @param ?bool $encrypted Specifies whether to encrypt the snapshots of the copied image. You can encrypt a copy of an
     *        unencrypted snapshot, but you cannot create an unencrypted copy of an encrypted snapshot. The default KMS key
     * for
     *        Amazon EBS is used unless you specify a non-default Key Management Service (KMS) KMS key using KmsKeyId. For
     * more
     *        information, see Use encryption with EBS-backed AMIs in the Amazon EC2 User Guide.
     * @param ?string $kmsKeyId The identifier of the symmetric Key Management Service (KMS) KMS key to use when creating
     *        encrypted volumes. If this parameter is not specified, your Amazon Web Services managed KMS key for Amazon EBS
     * is
     *        used. If you specify a KMS key, you must also set the encrypted state to true. You can specify a KMS key using
     * any of
     *        the following: Key ID. For example, 1234abcd-12ab-34cd-56ef-1234567890ab. Key alias. For example,
     * alias/ExampleAlias.
     *        Key ARN. For example, arn:aws:kms:us-east-1:012345678910:key/1234abcd-12ab-34cd-56ef-1234567890ab. Alias ARN.
     * For
     *        example, arn:aws:kms:us-east-1:012345678910:alias/ExampleAlias. Amazon Web Services authenticates the KMS key
     *        asynchronously. Therefore, if you specify an identifier that is not valid, the action can appear to complete,
     * but
     *        eventually fails. The specified KMS key must exist in the destination Region. Amazon EBS does not support
     * asymmetric
     *        KMS keys.
     * @param ?string $destinationOutpostArn The Amazon Resource Name (ARN) of the Outpost for the new AMI. Only specify
     *        this parameter when copying an AMI from an Amazon Web Services Region to an Outpost. The AMI must be in the
     * Region of
     *        the destination Outpost. You can't copy an AMI from an Outpost to a Region, from one Outpost to another, or
     * within
     *        the same Outpost. For more information, see Copy AMIs from an Amazon Web Services Region to an Outpost in the
     * Amazon
     *        EBS User Guide. Only one of DestinationAvailabilityZone, DestinationAvailabilityZoneId, or
     * DestinationOutpostArn can
     *        be specified.
     * @param ?bool $copyImageTags Specifies whether to copy your user-defined AMI tags to the new AMI. The following tags
     *        are not be copied: System tags (prefixed with aws:) For public and shared AMIs, user-defined tags that are
     * attached
     *        by other Amazon Web Services accounts, except tags with the ec2:SharedTag/ prefix. For more information about
     * tag
     *        sharing, see Sharing tags in the Amazon EC2 User Guide. Default: Your user-defined AMI tags are not copied.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?int $snapshotCopyCompletionDurationMinutes Specify a completion duration, in 15 minute increments, to
     *        initiate a time-based AMI copy. The specified completion duration applies to each of the snapshots associated
     * with
     *        the AMI. Each snapshot associated with the AMI will be completed within the specified completion duration,
     * with copy
     *        throughput automatically adjusted for each snapshot based on its size to meet the timing target. If you do not
     *        specify a value, the AMI copy operation is completed on a best-effort basis. This parameter is not supported
     * when
     *        copying an AMI to or from a Local Zone, or to an Outpost. For more information, see Time-based copies for
     * Amazon EBS
     *        snapshots and EBS-backed AMIs.
     * @param ?string $destinationAvailabilityZone The Local Zone for the new AMI (for example, cn-north-1-pkx-1a). Only one
     *        of DestinationAvailabilityZone, DestinationAvailabilityZoneId, or DestinationOutpostArn can be specified.
     * @param ?string $destinationAvailabilityZoneId The ID of the Local Zone for the new AMI (for example, cnn1-pkx1-az1).
     *        Only one of DestinationAvailabilityZone, DestinationAvailabilityZoneId, or DestinationOutpostArn can be
     * specified.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $sourceImageId = null,
        public readonly ?string $sourceRegion = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $description = null,
        public readonly ?bool $encrypted = null,
        public readonly ?string $kmsKeyId = null,
        public readonly ?string $destinationOutpostArn = null,
        public readonly ?bool $copyImageTags = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?int $snapshotCopyCompletionDurationMinutes = null,
        public readonly ?string $destinationAvailabilityZone = null,
        public readonly ?string $destinationAvailabilityZoneId = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::copyImageRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAME = $m[0];
        self::$SCHEMA_SOURCE_IMAGE_ID = $m[1];
        self::$SCHEMA_SOURCE_REGION = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
        self::$SCHEMA_DESCRIPTION = $m[4];
        self::$SCHEMA_ENCRYPTED = $m[5];
        self::$SCHEMA_KMS_KEY_ID = $m[6];
        self::$SCHEMA_DESTINATION_OUTPOST_ARN = $m[7];
        self::$SCHEMA_COPY_IMAGE_TAGS = $m[8];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[9];
        self::$SCHEMA_SNAPSHOT_COPY_COMPLETION_DURATION_MINUTES = $m[10];
        self::$SCHEMA_DESTINATION_AVAILABILITY_ZONE = $m[11];
        self::$SCHEMA_DESTINATION_AVAILABILITY_ZONE_ID = $m[12];
        self::$SCHEMA_DRY_RUN = $m[13];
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
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 0);
        }
        if (isset($this->sourceImageId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IMAGE_ID, $this->sourceImageId, 1);
        }
        if (isset($this->sourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_REGION, $this->sourceRegion, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 4);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 5);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 6);
        }
        if (isset($this->destinationOutpostArn)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_OUTPOST_ARN, $this->destinationOutpostArn, 7);
        }
        if (isset($this->copyImageTags)) {
            $serializer->serializeBoolean(self::$SCHEMA_COPY_IMAGE_TAGS, $this->copyImageTags, 8);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 9);
        }
        if (isset($this->snapshotCopyCompletionDurationMinutes)) {
            $serializer->serializeInteger(self::$SCHEMA_SNAPSHOT_COPY_COMPLETION_DURATION_MINUTES, $this->snapshotCopyCompletionDurationMinutes, 10);
        }
        if (isset($this->destinationAvailabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_AVAILABILITY_ZONE, $this->destinationAvailabilityZone, 11);
        }
        if (isset($this->destinationAvailabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_AVAILABILITY_ZONE_ID, $this->destinationAvailabilityZoneId, 12);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->name,
            1 => $this->sourceImageId,
            2 => $this->sourceRegion,
            3 => $this->clientToken,
            4 => $this->description,
            5 => $this->encrypted,
            6 => $this->kmsKeyId,
            7 => $this->destinationOutpostArn,
            8 => $this->copyImageTags,
            9 => $this->tagSpecifications,
            10 => $this->snapshotCopyCompletionDurationMinutes,
            11 => $this->destinationAvailabilityZone,
            12 => $this->destinationAvailabilityZoneId,
            13 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->name,
            $this->sourceImageId,
            $this->sourceRegion,
            $this->clientToken,
            $this->description,
            $this->encrypted,
            $this->kmsKeyId,
            $this->destinationOutpostArn,
            $this->copyImageTags,
            $this->tagSpecifications,
            $this->snapshotCopyCompletionDurationMinutes,
            $this->destinationAvailabilityZone,
            $this->destinationAvailabilityZoneId,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
