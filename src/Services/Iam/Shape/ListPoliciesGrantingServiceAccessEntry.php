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
 * Contains details about the permissions policies that are attached to the specified identity (user, group, or role).
 * This data type is used as a response element in the ListPoliciesGrantingServiceAccess operation.
 */
final class ListPoliciesGrantingServiceAccessEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ListPoliciesGrantingServiceAccessEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_NAMESPACE;
    private static Schema $SCHEMA_POLICIES;

    /**
     * @param ?string $serviceNamespace The namespace of the service that was accessed. To learn the service namespace of a
     *        service, see Actions, resources, and condition keys for Amazon Web Services services in the Service
     * Authorization
     *        Reference. Choose the name of the service to view details for that service. In the first paragraph, find the
     * service
     *        prefix. For example, (service prefix: a4b). For more information about service namespaces, see Amazon Web
     * Services
     *        service namespaces in the Amazon Web Services General Reference.
     * @param list<\Aws\Services\Iam\Shape\PolicyGrantingServiceAccess>|null $policies
     */
    public function __construct(
        public readonly ?string $serviceNamespace = null,
        public readonly ?array $policies = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listPoliciesGrantingServiceAccessEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_NAMESPACE = $m[0];
        self::$SCHEMA_POLICIES = $m[1];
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
        if (isset($this->serviceNamespace)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAMESPACE, $this->serviceNamespace, 0);
        }
        if (isset($this->policies)) {
            $serializer->serializeList(self::$SCHEMA_POLICIES, $this->policies, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceNamespace,
            1 => $this->policies,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceNamespace,
            $this->policies
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
