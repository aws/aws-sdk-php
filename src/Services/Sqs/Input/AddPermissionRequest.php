<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Input;

use Aws\Services\Sqs\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 *
 */
final class AddPermissionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#AddPermissionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_QUEUE_URL;
    private static Schema $SCHEMA_LABEL;
    private static Schema $SCHEMA_AWS_ACCOUNT_IDS;
    private static Schema $SCHEMA_ACTIONS;

    /**
     * @param ?string $queueUrl The URL of the Amazon SQS queue to which permissions are added. Queue URLs and names are
     *        case-sensitive.
     * @param ?string $label The unique identification of the permission you're setting (for example, AliceSendMessage).
     *        Maximum 80 characters. Allowed characters include alphanumeric characters, hyphens (-), and underscores (_).
     * @param list<string>|null $aWSAccountIds
     * @param list<string>|null $actions
     */
    public function __construct(
        public readonly ?string $queueUrl = null,
        public readonly ?string $label = null,
        public readonly ?array $aWSAccountIds = null,
        public readonly ?array $actions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::addPermissionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_QUEUE_URL = $m[0];
        self::$SCHEMA_LABEL = $m[1];
        self::$SCHEMA_AWS_ACCOUNT_IDS = $m[2];
        self::$SCHEMA_ACTIONS = $m[3];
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
        if (isset($this->queueUrl)) {
            $serializer->serializeString(self::$SCHEMA_QUEUE_URL, $this->queueUrl, 0);
        }
        if (isset($this->label)) {
            $serializer->serializeString(self::$SCHEMA_LABEL, $this->label, 1);
        }
        if (isset($this->aWSAccountIds)) {
            $serializer->serializeList(self::$SCHEMA_AWS_ACCOUNT_IDS, $this->aWSAccountIds, 2);
        }
        if (isset($this->actions)) {
            $serializer->serializeList(self::$SCHEMA_ACTIONS, $this->actions, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->queueUrl,
            1 => $this->label,
            2 => $this->aWSAccountIds,
            3 => $this->actions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->queueUrl,
            $this->label,
            $this->aWSAccountIds,
            $this->actions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
