<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes the state of a Client VPN endpoint.
 */
final class ClientVpnEndpointStatus implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ClientVpnEndpointStatus';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CODE;
    private static Schema $SCHEMA_MESSAGE;

    public readonly ?ClientVpnEndpointStatusCode $code;

    /**
     * @param ?ClientVpnEndpointStatusCode $code The state of the Client VPN endpoint. Possible states include:
     *        pending-associate - The Client VPN endpoint has been created but no target networks have been associated. The
     * Client
     *        VPN endpoint cannot accept connections. available - The Client VPN endpoint has been created and a target
     * network has
     *        been associated. The Client VPN endpoint can accept connections. deleting - The Client VPN endpoint is being
     * deleted.
     *        The Client VPN endpoint cannot accept connections. deleted - The Client VPN endpoint has been deleted. The
     * Client VPN
     *        endpoint cannot accept connections. pending - The Client VPN endpoint has been created with a Transit Gateway
     *        configuration and is waiting for the Transit Gateway attachment to be accepted. The Client VPN endpoint cannot
     * accept
     *        connections.
     * @param ?string $message A message about the status of the Client VPN endpoint.
     */
    public function __construct(
        ClientVpnEndpointStatusCode|string|null $code = null,
        public readonly ?string $message = null
    ) {
        $this->code = $code === null || $code instanceof ClientVpnEndpointStatusCode ? $code : ClientVpnEndpointStatusCode::fromValue($code);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::clientVpnEndpointStatus();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CODE = $m[0];
        self::$SCHEMA_MESSAGE = $m[1];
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
        if (isset($this->code)) {
            $serializer->serializeString(self::$SCHEMA_CODE, $this->code->value, 0);
        }
        if (isset($this->message)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->message, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->code,
            1 => $this->message,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->code,
            $this->message
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
