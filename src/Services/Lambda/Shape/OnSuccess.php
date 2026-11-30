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
 * A destination for events that were processed successfully. To retain records of successful asynchronous invocations,
 * you can configure an Amazon SNS topic, Amazon SQS queue, Lambda function, or Amazon EventBridge event bus as the
 * destination. OnSuccess is not supported in CreateEventSourceMapping or UpdateEventSourceMapping requests.
 */
final class OnSuccess implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#OnSuccess';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESTINATION;

    /**
     * @param ?string $destination The Amazon Resource Name (ARN) of the destination resource. Amazon SNS destinations have
     *        a message size limit of 256 KB. If the combined size of the function request and response payload exceeds the
     * limit,
     *        Lambda will drop the payload when sending OnFailure event to the destination. For details on this behavior,
     * refer to
     *        Retaining records of asynchronous invocations.
     */
    public function __construct(
        public readonly ?string $destination = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::onSuccess();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESTINATION = $m[0];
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
        if (isset($this->destination)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION, $this->destination, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->destination,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->destination
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
