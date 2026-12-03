<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Input;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateServiceLinkedRoleRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#CreateServiceLinkedRoleRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AWS_SERVICE_NAME;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_CUSTOM_SUFFIX;

    /**
     * @param ?string $aWSServiceName The service principal for the Amazon Web Services service to which this role is
     *        attached. You use a string similar to a URL but without the http:// in front. For example:
     *        elasticbeanstalk.amazonaws.com. Service principals are unique and case-sensitive. To find the exact service
     * principal
     *        for your service-linked role, see Amazon Web Services services that work with IAM in the IAM User Guide. Look
     * for the
     *        services that have Yes in the Service-Linked Role column. Choose the Yes link to view the service-linked role
     *        documentation for that service.
     * @param ?string $description The description of the role.
     * @param ?string $customSuffix A string that you provide, which is combined with the service-provided prefix to form
     *        the complete role name. If you make multiple requests for the same service, then you must supply a different
     *        CustomSuffix for each request. Otherwise the request fails with a duplicate role name error. For example, you
     * could
     *        add -1 or -debug to the suffix. Some services do not support the CustomSuffix parameter. If you provide an
     * optional
     *        suffix and the operation fails, try the operation again without the suffix.
     */
    public function __construct(
        public readonly ?string $aWSServiceName = null,
        public readonly ?string $description = null,
        public readonly ?string $customSuffix = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createServiceLinkedRoleRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AWS_SERVICE_NAME = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_CUSTOM_SUFFIX = $m[2];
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
        if (isset($this->aWSServiceName)) {
            $serializer->serializeString(self::$SCHEMA_AWS_SERVICE_NAME, $this->aWSServiceName, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->customSuffix)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOM_SUFFIX, $this->customSuffix, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->aWSServiceName,
            1 => $this->description,
            2 => $this->customSuffix,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->aWSServiceName,
            $this->description,
            $this->customSuffix
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
