<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\EkPubKeyFormat;
use Aws\Services\Ec2\Shape\EkPubKeyType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetInstanceTpmEkPubRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetInstanceTpmEkPubRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_KEY_TYPE;
    private static Schema $SCHEMA_KEY_FORMAT;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?EkPubKeyType $keyType;
    public readonly ?EkPubKeyFormat $keyFormat;

    /**
     * @param ?string $instanceId The ID of the instance for which to get the public endorsement key.
     * @param ?EkPubKeyType $keyType The required public endorsement key type.
     * @param ?EkPubKeyFormat $keyFormat The required public endorsement key format. Specify der for a DER-encoded public
     *        key that is compatible with OpenSSL. Specify tpmt for a TPM 2.0 format that is compatible with tpm2-tools. The
     *        returned key is base64 encoded.
     * @param ?bool $dryRun Specify this parameter to verify whether the request will succeed, without actually making the
     *        request. If the request will succeed, the response is DryRunOperation. Otherwise, the response is
     *        UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        EkPubKeyType|string|null $keyType = null,
        EkPubKeyFormat|string|null $keyFormat = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->keyType = $keyType === null || $keyType instanceof EkPubKeyType ? $keyType : EkPubKeyType::fromValue($keyType);
        $this->keyFormat = $keyFormat === null || $keyFormat instanceof EkPubKeyFormat ? $keyFormat : EkPubKeyFormat::fromValue($keyFormat);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getInstanceTpmEkPubRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_KEY_TYPE = $m[1];
        self::$SCHEMA_KEY_FORMAT = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->keyType)) {
            $serializer->serializeString(self::$SCHEMA_KEY_TYPE, $this->keyType->value, 1);
        }
        if (isset($this->keyFormat)) {
            $serializer->serializeString(self::$SCHEMA_KEY_FORMAT, $this->keyFormat->value, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->keyType,
            2 => $this->keyFormat,
            3 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->keyType,
            $this->keyFormat,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
