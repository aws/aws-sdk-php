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
 * Retrieves the URL of an existing queue based on its name and, optionally, the Amazon Web Services account ID.
 */
final class GetQueueUrlRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#GetQueueUrlRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_QUEUE_NAME;
    private static Schema $SCHEMA_QUEUE_OWNER_AWS_ACCOUNT_ID;

    /**
     * @param ?string $queueName (Required) The name of the queue for which you want to fetch the URL. The name can be up to
     *        80 characters long and can include alphanumeric characters, hyphens (-), and underscores (_). Queue URLs and
     * names
     *        are case-sensitive.
     * @param ?string $queueOwnerAWSAccountId (Optional) The Amazon Web Services account ID of the account that created the
     *        queue. This is only required when you are attempting to access a queue owned by another Amazon Web Services
     * account.
     */
    public function __construct(
        public readonly ?string $queueName = null,
        public readonly ?string $queueOwnerAWSAccountId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getQueueUrlRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_QUEUE_NAME = $m[0];
        self::$SCHEMA_QUEUE_OWNER_AWS_ACCOUNT_ID = $m[1];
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
        if (isset($this->queueName)) {
            $serializer->serializeString(self::$SCHEMA_QUEUE_NAME, $this->queueName, 0);
        }
        if (isset($this->queueOwnerAWSAccountId)) {
            $serializer->serializeString(self::$SCHEMA_QUEUE_OWNER_AWS_ACCOUNT_ID, $this->queueOwnerAWSAccountId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->queueName,
            1 => $this->queueOwnerAWSAccountId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->queueName,
            $this->queueOwnerAWSAccountId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
