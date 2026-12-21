<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Output;

use Aws\Services\Sts\Schemas;
use Aws\Services\Sts\Shape\ProvidedContext;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful IssueWorkloadIdentityContext request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class IssueWorkloadIdentityContextResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#IssueWorkloadIdentityContextResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PROVIDED_CONTEXT;
    private static Schema $SCHEMA_SUBJECT;
    private static Schema $SCHEMA_AUDIENCE;
    private static Schema $SCHEMA_EXPIRATION;
    private static Schema $SCHEMA_SESSION_EXPIRATION;

    /**
     * @param ?ProvidedContext $providedContext The context to pass to AssumeRole in ProvidedContexts. ProviderArn is the
     *        ARN of the workload identity provider that issued the context. ContextAssertion is the signed and encrypted
     * context.
     *        It is present only if the request specified TargetRoleArn. Pass the context as the only entry in
     * ProvidedContexts.
     *        Treat the context assertion like a credential until it expires.
     * @param ?string $subject The identifier of the workload, up to 256 characters. For a workload identity provider that
     *        uses the SPIFFE naming scheme, this is the SPIFFE ID of the workload, for example
     *        spiffe://example.org/payments/checkout. A role session from this context carries this value as the identity of
     * the
     *        workload.
     * @param ?string $audience The Amazon Web Services service principal that can pass the context to AssumeRole. This is
     *        the service principal of the caller. Present only if the request specified TargetRoleArn.
     * @param ?float $expiration The date and time, in UTC, after which AssumeRole no longer accepts the context. Present
     *        only if the request specified TargetRoleArn.
     * @param ?float $sessionExpiration The latest date and time, in UTC, at which a role session from this context can end.
     *        Present only if the request specified both TargetRoleArn and SessionDurationSeconds.
     */
    public function __construct(
        public readonly ?ProvidedContext $providedContext = null,
        public readonly ?string $subject = null,
        public readonly ?string $audience = null,
        public readonly ?float $expiration = null,
        public readonly ?float $sessionExpiration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::issueWorkloadIdentityContextResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PROVIDED_CONTEXT = $m[0];
        self::$SCHEMA_SUBJECT = $m[1];
        self::$SCHEMA_AUDIENCE = $m[2];
        self::$SCHEMA_EXPIRATION = $m[3];
        self::$SCHEMA_SESSION_EXPIRATION = $m[4];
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
        if (isset($this->providedContext)) {
            $serializer->serializeStruct(self::$SCHEMA_PROVIDED_CONTEXT, $this->providedContext, 0);
        }
        if (isset($this->subject)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT, $this->subject, 1);
        }
        if (isset($this->audience)) {
            $serializer->serializeString(self::$SCHEMA_AUDIENCE, $this->audience, 2);
        }
        if (isset($this->expiration)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION, $this->expiration, 3);
        }
        if (isset($this->sessionExpiration)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SESSION_EXPIRATION, $this->sessionExpiration, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->providedContext,
            1 => $this->subject,
            2 => $this->audience,
            3 => $this->expiration,
            4 => $this->sessionExpiration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->providedContext,
            $this->subject,
            $this->audience,
            $this->expiration,
            $this->sessionExpiration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
