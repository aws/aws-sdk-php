<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Input;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class AddPermissionInput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#AddPermissionInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOPIC_ARN;
    private static Schema $SCHEMA_LABEL;
    private static Schema $SCHEMA_AWS_ACCOUNT_ID;
    private static Schema $SCHEMA_ACTION_NAME;

    /**
     * @param ?string $topicArn The ARN of the topic whose access control policy you wish to modify.
     * @param ?string $label A unique identifier for the new policy statement.
     * @param list<string>|null $aWSAccountId
     * @param list<string>|null $actionName
     */
    public function __construct(
        public readonly ?string $topicArn = null,
        public readonly ?string $label = null,
        public readonly ?array $aWSAccountId = null,
        public readonly ?array $actionName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::addPermissionInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOPIC_ARN = $m[0];
        self::$SCHEMA_LABEL = $m[1];
        self::$SCHEMA_AWS_ACCOUNT_ID = $m[2];
        self::$SCHEMA_ACTION_NAME = $m[3];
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
        if (isset($this->topicArn)) {
            $serializer->serializeString(self::$SCHEMA_TOPIC_ARN, $this->topicArn, 0);
        }
        if (isset($this->label)) {
            $serializer->serializeString(self::$SCHEMA_LABEL, $this->label, 1);
        }
        if (isset($this->aWSAccountId)) {
            $serializer->serializeList(self::$SCHEMA_AWS_ACCOUNT_ID, $this->aWSAccountId, 2);
        }
        if (isset($this->actionName)) {
            $serializer->serializeList(self::$SCHEMA_ACTION_NAME, $this->actionName, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->topicArn,
            1 => $this->label,
            2 => $this->aWSAccountId,
            3 => $this->actionName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->topicArn,
            $this->label,
            $this->aWSAccountId,
            $this->actionName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
