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

final class StartDeclarativePoliciesReportRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#StartDeclarativePoliciesReportRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_S3_BUCKET;
    private static Schema $SCHEMA_TARGET_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_S3_PREFIX;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    /**
     * @param ?string $s3Bucket The name of the S3 bucket where the report will be saved. The bucket must be in the same
     *        Region where the report generation request is made.
     * @param ?string $targetId The root ID, organizational unit ID, or account ID. Format: For root: r-ab12 For OU:
     *        ou-ab12-cdef1234 For account: 123456789012
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $s3Prefix The prefix for your S3 object.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $s3Bucket = null,
        public readonly ?string $targetId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $s3Prefix = null,
        public readonly ?array $tagSpecifications = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::startDeclarativePoliciesReportRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_S3_BUCKET = $m[0];
        self::$SCHEMA_TARGET_ID = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_S3_PREFIX = $m[3];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[4];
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
        if (isset($this->s3Bucket)) {
            $serializer->serializeString(self::$SCHEMA_S3_BUCKET, $this->s3Bucket, 0);
        }
        if (isset($this->targetId)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_ID, $this->targetId, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->s3Prefix)) {
            $serializer->serializeString(self::$SCHEMA_S3_PREFIX, $this->s3Prefix, 3);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->s3Bucket,
            1 => $this->targetId,
            2 => $this->dryRun,
            3 => $this->s3Prefix,
            4 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->s3Bucket,
            $this->targetId,
            $this->dryRun,
            $this->s3Prefix,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
