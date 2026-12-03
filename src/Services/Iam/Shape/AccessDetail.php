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
 * An object that contains details about when a principal in the reported Organizations entity last attempted to access
 * an Amazon Web Services service. A principal can be an IAM user, an IAM role, or the Amazon Web Services account root
 * user within the reported Organizations entity. This data type is a response element in the
 * GetOrganizationsAccessReport operation.
 */
final class AccessDetail implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#AccessDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_NAME;
    private static Schema $SCHEMA_SERVICE_NAMESPACE;
    private static Schema $SCHEMA_REGION;
    private static Schema $SCHEMA_ENTITY_PATH;
    private static Schema $SCHEMA_LAST_AUTHENTICATED_TIME;
    private static Schema $SCHEMA_TOTAL_AUTHENTICATED_ENTITIES;

    /**
     * @param ?string $serviceName The name of the service in which access was attempted.
     * @param ?string $serviceNamespace The namespace of the service in which access was attempted. To learn the service
     *        namespace of a service, see Actions, resources, and condition keys for Amazon Web Services services in the
     * Service
     *        Authorization Reference. Choose the name of the service to view details for that service. In the first
     * paragraph,
     *        find the service prefix. For example, (service prefix: a4b). For more information about service namespaces,
     * see
     *        Amazon Web Services service namespaces in the Amazon Web Services General Reference.
     * @param ?string $region The Region where the last service access attempt occurred. This field is null if no principals
     *        in the reported Organizations entity attempted to access the service within the tracking period.
     * @param ?string $entityPath The path of the Organizations entity (root, organizational unit, or account) from which an
     *        authenticated principal last attempted to access the service. Amazon Web Services does not report
     * unauthenticated
     *        requests. This field is null if no principals (IAM users, IAM roles, or root user) in the reported
     * Organizations
     *        entity attempted to access the service within the tracking period.
     * @param ?float $lastAuthenticatedTime The date and time, in ISO 8601 date-time format, when an authenticated
     *        principal most recently attempted to access the service. Amazon Web Services does not report unauthenticated
     *        requests. This field is null if no principals in the reported Organizations entity attempted to access the
     * service
     *        within the tracking period.
     * @param ?int $totalAuthenticatedEntities The number of accounts with authenticated principals (root user, IAM users,
     *        and IAM roles) that attempted to access the service in the tracking period.
     */
    public function __construct(
        public readonly ?string $serviceName = null,
        public readonly ?string $serviceNamespace = null,
        public readonly ?string $region = null,
        public readonly ?string $entityPath = null,
        public readonly ?float $lastAuthenticatedTime = null,
        public readonly ?int $totalAuthenticatedEntities = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::accessDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_NAME = $m[0];
        self::$SCHEMA_SERVICE_NAMESPACE = $m[1];
        self::$SCHEMA_REGION = $m[2];
        self::$SCHEMA_ENTITY_PATH = $m[3];
        self::$SCHEMA_LAST_AUTHENTICATED_TIME = $m[4];
        self::$SCHEMA_TOTAL_AUTHENTICATED_ENTITIES = $m[5];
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
        if (isset($this->region)) {
            $serializer->serializeString(self::$SCHEMA_REGION, $this->region, 2);
        }
        if (isset($this->entityPath)) {
            $serializer->serializeString(self::$SCHEMA_ENTITY_PATH, $this->entityPath, 3);
        }
        if (isset($this->lastAuthenticatedTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_AUTHENTICATED_TIME, $this->lastAuthenticatedTime, 4);
        }
        if (isset($this->totalAuthenticatedEntities)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_AUTHENTICATED_ENTITIES, $this->totalAuthenticatedEntities, 5);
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
            2 => $this->region,
            3 => $this->entityPath,
            4 => $this->lastAuthenticatedTime,
            5 => $this->totalAuthenticatedEntities,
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
            $this->region,
            $this->entityPath,
            $this->lastAuthenticatedTime,
            $this->totalAuthenticatedEntities
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
