<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateDelegationRequestResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateDelegationRequestResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONSOLE_DEEP_LINK;
    private static Schema $SCHEMA_DELEGATION_REQUEST_ID;

    /**
     * @param ?string $consoleDeepLink A deep link URL to the Amazon Web Services Management Console for managing the
     *        delegation request. For a console based workflow, partners should redirect the customer to this URL. If the
     * customer
     *        is not logged in to any Amazon Web Services account, the Amazon Web Services workflow will automatically
     * direct the
     *        customer to log in and then display the delegation request approval page.
     * @param ?string $delegationRequestId The unique identifier for the created delegation request.
     */
    public function __construct(
        public readonly ?string $consoleDeepLink = null,
        public readonly ?string $delegationRequestId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createDelegationRequestResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONSOLE_DEEP_LINK = $m[0];
        self::$SCHEMA_DELEGATION_REQUEST_ID = $m[1];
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
        if (isset($this->consoleDeepLink)) {
            $serializer->serializeString(self::$SCHEMA_CONSOLE_DEEP_LINK, $this->consoleDeepLink, 0);
        }
        if (isset($this->delegationRequestId)) {
            $serializer->serializeString(self::$SCHEMA_DELEGATION_REQUEST_ID, $this->delegationRequestId, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->consoleDeepLink,
            1 => $this->delegationRequestId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->consoleDeepLink,
            $this->delegationRequestId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
