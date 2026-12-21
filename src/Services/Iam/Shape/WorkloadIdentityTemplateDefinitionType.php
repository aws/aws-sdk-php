<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Names a service-owned template definition and carries only the values that definition leaves open. This data type is
 * used as a request parameter in the CreateWorkloadIdentityTemplate operation, where supplying it selects the template
 * definition mode. In that mode the service renders PathPattern and AttestationPolicy from the definition, so you
 * author neither. There is no Tags member here. Tags are the request's top-level Tags parameter in both modes, as on
 * every other create operation, so a definition carries only the values it leaves open and ReplacementValues is never a
 * channel for tags.
 */
final class WorkloadIdentityTemplateDefinitionType implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#WorkloadIdentityTemplateDefinitionType';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TEMPLATE_DEFINITION_ARN;
    private static Schema $SCHEMA_REPLACEMENT_VALUES;

    /**
     * @param ?string $templateDefinitionArn The Amazon Resource Name (ARN) of the service-owned template definition to
     *        render from.
     * @param array<string, \Aws\Services\Iam\Shape\WorkloadIdentityReplacementValueEntry>|null $replacementValues
     */
    public function __construct(
        public readonly ?string $templateDefinitionArn = null,
        public readonly ?array $replacementValues = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::workloadIdentityTemplateDefinitionType();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TEMPLATE_DEFINITION_ARN = $m[0];
        self::$SCHEMA_REPLACEMENT_VALUES = $m[1];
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
        if (isset($this->templateDefinitionArn)) {
            $serializer->serializeString(self::$SCHEMA_TEMPLATE_DEFINITION_ARN, $this->templateDefinitionArn, 0);
        }
        if (isset($this->replacementValues)) {
            $serializer->serializeMap(self::$SCHEMA_REPLACEMENT_VALUES, $this->replacementValues, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->templateDefinitionArn,
            1 => $this->replacementValues,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->templateDefinitionArn,
            $this->replacementValues
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
