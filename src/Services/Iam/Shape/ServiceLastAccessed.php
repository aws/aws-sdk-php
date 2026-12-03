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
 * Contains details about the most recent attempt to access the service. This data type is used as a response element in
 * the GetServiceLastAccessedDetails operation.
 */
final class ServiceLastAccessed implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ServiceLastAccessed';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_NAME;
    private static Schema $SCHEMA_SERVICE_NAMESPACE;
    private static Schema $SCHEMA_LAST_AUTHENTICATED;
    private static Schema $SCHEMA_LAST_AUTHENTICATED_ENTITY;
    private static Schema $SCHEMA_LAST_AUTHENTICATED_REGION;
    private static Schema $SCHEMA_TOTAL_AUTHENTICATED_ENTITIES;
    private static Schema $SCHEMA_TRACKED_ACTIONS_LAST_ACCESSED;

    /**
     * @param ?string $serviceName The name of the service in which access was attempted.
     * @param ?string $serviceNamespace The namespace of the service in which access was attempted. To learn the service
     *        namespace of a service, see Actions, resources, and condition keys for Amazon Web Services services in the
     * Service
     *        Authorization Reference. Choose the name of the service to view details for that service. In the first
     * paragraph,
     *        find the service prefix. For example, (service prefix: a4b). For more information about service namespaces,
     * see
     *        Amazon Web Services Service Namespaces in the Amazon Web Services General Reference.
     * @param ?float $lastAuthenticated The date and time, in ISO 8601 date-time format, when an authenticated entity most
     *        recently attempted to access the service. Amazon Web Services does not report unauthenticated requests. This
     * field is
     *        null if no IAM entities attempted to access the service within the tracking period.
     * @param ?string $lastAuthenticatedEntity The ARN of the authenticated entity (user or role) that last attempted to
     *        access the service. Amazon Web Services does not report unauthenticated requests. This field is null if no IAM
     *        entities attempted to access the service within the tracking period.
     * @param ?string $lastAuthenticatedRegion The Region from which the authenticated entity (user or role) last attempted
     *        to access the service. Amazon Web Services does not report unauthenticated requests. This field is null if no
     * IAM
     *        entities attempted to access the service within the tracking period.
     * @param ?int $totalAuthenticatedEntities The total number of authenticated principals (root user, IAM users, or IAM
     *        roles) that have attempted to access the service. This field is null if no principals attempted to access the
     * service
     *        within the tracking period.
     * @param list<\Aws\Services\Iam\Shape\TrackedActionLastAccessed>|null $trackedActionsLastAccessed
     */
    public function __construct(
        public readonly ?string $serviceName = null,
        public readonly ?string $serviceNamespace = null,
        public readonly ?float $lastAuthenticated = null,
        public readonly ?string $lastAuthenticatedEntity = null,
        public readonly ?string $lastAuthenticatedRegion = null,
        public readonly ?int $totalAuthenticatedEntities = null,
        public readonly ?array $trackedActionsLastAccessed = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::serviceLastAccessed();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_NAME = $m[0];
        self::$SCHEMA_SERVICE_NAMESPACE = $m[1];
        self::$SCHEMA_LAST_AUTHENTICATED = $m[2];
        self::$SCHEMA_LAST_AUTHENTICATED_ENTITY = $m[3];
        self::$SCHEMA_LAST_AUTHENTICATED_REGION = $m[4];
        self::$SCHEMA_TOTAL_AUTHENTICATED_ENTITIES = $m[5];
        self::$SCHEMA_TRACKED_ACTIONS_LAST_ACCESSED = $m[6];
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
        if (isset($this->serviceName)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAME, $this->serviceName, 0);
        }
        if (isset($this->serviceNamespace)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_NAMESPACE, $this->serviceNamespace, 1);
        }
        if (isset($this->lastAuthenticated)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_AUTHENTICATED, $this->lastAuthenticated, 2);
        }
        if (isset($this->lastAuthenticatedEntity)) {
            $serializer->serializeString(self::$SCHEMA_LAST_AUTHENTICATED_ENTITY, $this->lastAuthenticatedEntity, 3);
        }
        if (isset($this->lastAuthenticatedRegion)) {
            $serializer->serializeString(self::$SCHEMA_LAST_AUTHENTICATED_REGION, $this->lastAuthenticatedRegion, 4);
        }
        if (isset($this->totalAuthenticatedEntities)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_AUTHENTICATED_ENTITIES, $this->totalAuthenticatedEntities, 5);
        }
        if (isset($this->trackedActionsLastAccessed)) {
            $serializer->serializeList(self::$SCHEMA_TRACKED_ACTIONS_LAST_ACCESSED, $this->trackedActionsLastAccessed, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceName,
            1 => $this->serviceNamespace,
            2 => $this->lastAuthenticated,
            3 => $this->lastAuthenticatedEntity,
            4 => $this->lastAuthenticatedRegion,
            5 => $this->totalAuthenticatedEntities,
            6 => $this->trackedActionsLastAccessed,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceName,
            $this->serviceNamespace,
            $this->lastAuthenticated,
            $this->lastAuthenticatedEntity,
            $this->lastAuthenticatedRegion,
            $this->totalAuthenticatedEntities,
            $this->trackedActionsLastAccessed
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
