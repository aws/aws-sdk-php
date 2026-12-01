<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateFlowLogsResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateFlowLogsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_FLOW_LOG_IDS;
    private static Schema $SCHEMA_UNSUCCESSFUL;

    /**
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request.
     * @param list<string>|null $flowLogIds
     * @param list<\Aws\Services\Ec2\Shape\UnsuccessfulItem>|null $unsuccessful
     */
    public function __construct(
        public readonly ?string $clientToken = null,
        public readonly ?array $flowLogIds = null,
        public readonly ?array $unsuccessful = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createFlowLogsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_TOKEN = $m[0];
        self::$SCHEMA_FLOW_LOG_IDS = $m[1];
        self::$SCHEMA_UNSUCCESSFUL = $m[2];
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
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 0);
        }
        if (isset($this->flowLogIds)) {
            $serializer->serializeList(self::$SCHEMA_FLOW_LOG_IDS, $this->flowLogIds, 1);
        }
        if (isset($this->unsuccessful)) {
            $serializer->serializeList(self::$SCHEMA_UNSUCCESSFUL, $this->unsuccessful, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientToken,
            1 => $this->flowLogIds,
            2 => $this->unsuccessful,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientToken,
            $this->flowLogIds,
            $this->unsuccessful
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
