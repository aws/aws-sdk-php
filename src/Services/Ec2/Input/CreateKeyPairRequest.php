<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\KeyFormat;
use Aws\Services\Ec2\Shape\KeyType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateKeyPairRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateKeyPairRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_KEY_NAME;
    private static Schema $SCHEMA_KEY_TYPE;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_KEY_FORMAT;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?KeyType $keyType;
    public readonly ?KeyFormat $keyFormat;

    /**
     * @param ?string $keyName A unique name for the key pair. Constraints: Up to 255 ASCII characters
     * @param ?KeyType $keyType The type of key pair. Note that ED25519 keys are not supported for Windows instances.
     *        Default: rsa
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?KeyFormat $keyFormat The format of the key pair. Default: pem
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $keyName = null,
        KeyType|string|null $keyType = null,
        public readonly ?array $tagSpecifications = null,
        KeyFormat|string|null $keyFormat = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->keyType = $keyType === null || $keyType instanceof KeyType ? $keyType : KeyType::fromValue($keyType);
        $this->keyFormat = $keyFormat === null || $keyFormat instanceof KeyFormat ? $keyFormat : KeyFormat::fromValue($keyFormat);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createKeyPairRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_KEY_NAME = $m[0];
        self::$SCHEMA_KEY_TYPE = $m[1];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[2];
        self::$SCHEMA_KEY_FORMAT = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->keyName)) {
            $serializer->serializeString(self::$SCHEMA_KEY_NAME, $this->keyName, 0);
        }
        if (isset($this->keyType)) {
            $serializer->serializeString(self::$SCHEMA_KEY_TYPE, $this->keyType->value, 1);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 2);
        }
        if (isset($this->keyFormat)) {
            $serializer->serializeString(self::$SCHEMA_KEY_FORMAT, $this->keyFormat->value, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->keyName,
            1 => $this->keyType,
            2 => $this->tagSpecifications,
            3 => $this->keyFormat,
            4 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->keyName,
            $this->keyType,
            $this->tagSpecifications,
            $this->keyFormat,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
