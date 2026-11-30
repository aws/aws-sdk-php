<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Details about a version of an Lambda layer.
 */
final class LayerVersionContentOutput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#LayerVersionContentOutput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE_SIZE;
    private static Schema $SCHEMA_LOCATION;
    private static Schema $SCHEMA_CODE_SHA256;
    private static Schema $SCHEMA_SIGNING_PROFILE_VERSION_ARN;
    private static Schema $SCHEMA_SIGNING_JOB_ARN;
    private static Schema $SCHEMA_RESOLVED_S3_OBJECT;

    public readonly int $codeSize;

    /**
     * @param ?int $codeSize The size of the layer archive in bytes.
     * @param ?string $location A link to the layer archive in Amazon S3 that is valid for 10 minutes.
     * @param ?string $codeSha256 The SHA-256 hash of the layer archive.
     * @param ?string $signingProfileVersionArn The Amazon Resource Name (ARN) for a signing profile version.
     * @param ?string $signingJobArn The Amazon Resource Name (ARN) of a signing job.
     * @param ?ResolvedS3Object $resolvedS3Object The resolved Amazon S3 object that contains the layer archive.
     */
    public function __construct(
        ?int $codeSize = null,
        public readonly ?string $location = null,
        public readonly ?string $codeSha256 = null,
        public readonly ?string $signingProfileVersionArn = null,
        public readonly ?string $signingJobArn = null,
        public readonly ?ResolvedS3Object $resolvedS3Object = null
    ) {
        $this->codeSize = $codeSize ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::layerVersionContentOutput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE_SIZE = $m[0];
        self::$SCHEMA_LOCATION = $m[1];
        self::$SCHEMA_CODE_SHA256 = $m[2];
        self::$SCHEMA_SIGNING_PROFILE_VERSION_ARN = $m[3];
        self::$SCHEMA_SIGNING_JOB_ARN = $m[4];
        self::$SCHEMA_RESOLVED_S3_OBJECT = $m[5];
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
        $serializer->serializeInteger(self::$SCHEMA_CODE_SIZE, $this->codeSize, 0);
        if (isset($this->location)) {
            $serializer->serializeString(self::$SCHEMA_LOCATION, $this->location, 1);
        }
        if (isset($this->codeSha256)) {
            $serializer->serializeString(self::$SCHEMA_CODE_SHA256, $this->codeSha256, 2);
        }
        if (isset($this->signingProfileVersionArn)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_PROFILE_VERSION_ARN, $this->signingProfileVersionArn, 3);
        }
        if (isset($this->signingJobArn)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_JOB_ARN, $this->signingJobArn, 4);
        }
        if (isset($this->resolvedS3Object)) {
            $serializer->serializeStruct(self::$SCHEMA_RESOLVED_S3_OBJECT, $this->resolvedS3Object, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->codeSize,
            1 => $this->location,
            2 => $this->codeSha256,
            3 => $this->signingProfileVersionArn,
            4 => $this->signingJobArn,
            5 => $this->resolvedS3Object,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->codeSize,
            $this->location,
            $this->codeSha256,
            $this->signingProfileVersionArn,
            $this->signingJobArn,
            $this->resolvedS3Object
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
