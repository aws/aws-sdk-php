<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class CopySnapshotRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CopySnapshotRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_REGION;
    private static Schema $SCHEMA_SOURCE_SNAPSHOT_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DESTINATION_OUTPOST_ARN;
    private static Schema $SCHEMA_DESTINATION_REGION;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_KMS_KEY_ID;
    private static Schema $SCHEMA_PRESIGNED_URL;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_COMPLETION_DURATION_MINUTES;
    private static Schema $SCHEMA_DESTINATION_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $sourceRegion The ID of the Region that contains the snapshot to be copied.
     * @param ?string $sourceSnapshotId The ID of the EBS snapshot to copy.
     * @param ?string $description A description for the EBS snapshot.
     * @param ?string $destinationOutpostArn The Amazon Resource Name (ARN) of the Outpost to which to copy the snapshot.
     *        Only supported when copying a snapshot to an Outpost. For more information, see Copy snapshots from an Amazon
     * Web
     *        Services Region to an Outpost in the Amazon EBS User Guide.
     * @param ?string $destinationRegion Deprecated.
     * @param ?bool $encrypted To encrypt a copy of an unencrypted snapshot if encryption by default is not enabled, enable
     *        encryption using this parameter. Otherwise, omit this parameter. Copies of encrypted snapshots are encrypted,
     * even if
     *        you omit this parameter and encryption by default is not enabled. You cannot set this parameter to false. For
     * more
     *        information, see Amazon EBS encryption in the Amazon EBS User Guide.
     * @param ?string $kmsKeyId The identifier of the KMS key to use for Amazon EBS encryption. If this parameter is not
     *        specified, your KMS key for Amazon EBS is used. If KmsKeyId is specified, the encrypted state must be true.
     * You can
     *        specify the KMS key using any of the following: Key ID. For example, 1234abcd-12ab-34cd-56ef-1234567890ab. Key
     * alias.
     *        For example, alias/ExampleAlias. Key ARN. For example,
     *        arn:aws:kms:us-east-1:012345678910:key/1234abcd-12ab-34cd-56ef-1234567890ab. Alias ARN. For example,
     *        arn:aws:kms:us-east-1:012345678910:alias/ExampleAlias. Amazon Web Services authenticates the KMS key
     * asynchronously.
     *        Therefore, if you specify an ID, alias, or ARN that is not valid, the action can appear to complete, but
     * eventually
     *        fails.
     * @param ?string $presignedUrl Deprecated.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?int $completionDurationMinutes Not supported when copying snapshots to or from Local Zones or Outposts.
     *        Specify a completion duration, in 15 minute increments, to initiate a time-based snapshot copy. Time-based
     * snapshot
     *        copy operations complete within the specified duration. For more information, see Time-based copies. If you do
     * not
     *        specify a value, the snapshot copy operation is completed on a best-effort basis.
     * @param ?string $destinationAvailabilityZone The Local Zone, for example, cn-north-1-pkx-1a to which to copy the
     *        snapshot. Only supported when copying a snapshot to a Local Zone.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $sourceRegion = null,
        public readonly ?string $sourceSnapshotId = null,
        public readonly ?string $description = null,
        public readonly ?string $destinationOutpostArn = null,
        public readonly ?string $destinationRegion = null,
        public readonly ?bool $encrypted = null,
        public readonly ?string $kmsKeyId = null,
        /** @sensitive */
        public readonly ?string $presignedUrl = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?int $completionDurationMinutes = null,
        public readonly ?string $destinationAvailabilityZone = null,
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
        $s = Schemas::copySnapshotRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_REGION = $m[0];
        self::$SCHEMA_SOURCE_SNAPSHOT_ID = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_DESTINATION_OUTPOST_ARN = $m[3];
        self::$SCHEMA_DESTINATION_REGION = $m[4];
        self::$SCHEMA_ENCRYPTED = $m[5];
        self::$SCHEMA_KMS_KEY_ID = $m[6];
        self::$SCHEMA_PRESIGNED_URL = $m[7];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[8];
        self::$SCHEMA_COMPLETION_DURATION_MINUTES = $m[9];
        self::$SCHEMA_DESTINATION_AVAILABILITY_ZONE = $m[10];
        self::$SCHEMA_DRY_RUN = $m[11];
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
        if (isset($this->sourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_REGION, $this->sourceRegion, 0);
        }
        if (isset($this->sourceSnapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_SNAPSHOT_ID, $this->sourceSnapshotId, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->destinationOutpostArn)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_OUTPOST_ARN, $this->destinationOutpostArn, 3);
        }
        if (isset($this->destinationRegion)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_REGION, $this->destinationRegion, 4);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 5);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 6);
        }
        if (isset($this->presignedUrl)) {
            $serializer->serializeString(self::$SCHEMA_PRESIGNED_URL, $this->presignedUrl, 7);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 8);
        }
        if (isset($this->completionDurationMinutes)) {
            $serializer->serializeInteger(self::$SCHEMA_COMPLETION_DURATION_MINUTES, $this->completionDurationMinutes, 9);
        }
        if (isset($this->destinationAvailabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_AVAILABILITY_ZONE, $this->destinationAvailabilityZone, 10);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceRegion,
            1 => $this->sourceSnapshotId,
            2 => $this->description,
            3 => $this->destinationOutpostArn,
            4 => $this->destinationRegion,
            5 => $this->encrypted,
            6 => $this->kmsKeyId,
            7 => $this->presignedUrl,
            8 => $this->tagSpecifications,
            9 => $this->completionDurationMinutes,
            10 => $this->destinationAvailabilityZone,
            11 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceRegion,
            $this->sourceSnapshotId,
            $this->description,
            $this->destinationOutpostArn,
            $this->destinationRegion,
            $this->encrypted,
            $this->kmsKeyId,
            $this->presignedUrl,
            $this->tagSpecifications,
            $this->completionDurationMinutes,
            $this->destinationAvailabilityZone,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
