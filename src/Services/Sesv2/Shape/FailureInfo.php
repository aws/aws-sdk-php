<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that contains the failure details about a job.
 */
final class FailureInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#FailureInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FAILED_RECORDS_S3_URL;
    private static Schema $SCHEMA_ERROR_MESSAGE;

    /**
     * @param ?string $failedRecordsS3Url An Amazon S3 pre-signed URL that contains all the failed records and related
     *        information.
     * @param ?string $errorMessage A message about why the job failed.
     */
    public function __construct(
        public readonly ?string $failedRecordsS3Url = null,
        public readonly ?string $errorMessage = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::failureInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FAILED_RECORDS_S3_URL = $m[0];
        self::$SCHEMA_ERROR_MESSAGE = $m[1];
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
        if (isset($this->failedRecordsS3Url)) {
            $serializer->serializeString(self::$SCHEMA_FAILED_RECORDS_S3_URL, $this->failedRecordsS3Url, 0);
        }
        if (isset($this->errorMessage)) {
            $serializer->serializeString(self::$SCHEMA_ERROR_MESSAGE, $this->errorMessage, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->failedRecordsS3Url,
            1 => $this->errorMessage,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->failedRecordsS3Url,
            $this->errorMessage
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
