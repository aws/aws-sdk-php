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
 * An Lambda layer.
 */
final class Layer implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#Layer';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE_SIZE;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_SIGNING_PROFILE_VERSION_ARN;
    private static Schema $SCHEMA_SIGNING_JOB_ARN;

    public readonly int $codeSize;

    /**
     * @param ?int $codeSize The size of the layer archive in bytes.
     * @param ?string $arn The Amazon Resource Name (ARN) of the function layer.
     * @param ?string $signingProfileVersionArn The Amazon Resource Name (ARN) for a signing profile version.
     * @param ?string $signingJobArn The Amazon Resource Name (ARN) of a signing job.
     */
    public function __construct(
        ?int $codeSize = null,
        public readonly ?string $arn = null,
        public readonly ?string $signingProfileVersionArn = null,
        public readonly ?string $signingJobArn = null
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
        $s = Schemas::layer();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE_SIZE = $m[0];
        self::$SCHEMA_ARN = $m[1];
        self::$SCHEMA_SIGNING_PROFILE_VERSION_ARN = $m[2];
        self::$SCHEMA_SIGNING_JOB_ARN = $m[3];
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
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 1);
        }
        if (isset($this->signingProfileVersionArn)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_PROFILE_VERSION_ARN, $this->signingProfileVersionArn, 2);
        }
        if (isset($this->signingJobArn)) {
            $serializer->serializeString(self::$SCHEMA_SIGNING_JOB_ARN, $this->signingJobArn, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->codeSize,
            1 => $this->arn,
            2 => $this->signingProfileVersionArn,
            3 => $this->signingJobArn,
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
            $this->arn,
            $this->signingProfileVersionArn,
            $this->signingJobArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
