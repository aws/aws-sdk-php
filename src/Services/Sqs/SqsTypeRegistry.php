<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs;

use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\TypeRegistryDeserializeTrait;
use Smithy\Core\Serde\TypeRegistryInterface;

/**
 * Shape-ID registry for the Sqs service.
 *
 * Populated once at codegen time from the service closure. Callers
 * use `schemaFor` for lazy schema resolution, `classFor` for the
 * class name when they need to reflect on the generated type, and
 * `shapeIdFor` for the inverse lookup keyed by class. `deserialize`
 * builds the registered shape that a document's discriminator names.
 */
final class SqsTypeRegistry implements TypeRegistryInterface
{
    use TypeRegistryDeserializeTrait;

    /**
     * @var array<string, class-string>
     */
    private const CLASSES_BY_SHAPE_ID = [
        'com.amazonaws.sqs#AddPermissionRequest' => 'Aws\\Services\\Sqs\\Input\\AddPermissionRequest',
        'com.amazonaws.sqs#BatchEntryIdsNotDistinct' => 'Aws\\Services\\Sqs\\Exception\\BatchEntryIdsNotDistinctException',
        'com.amazonaws.sqs#BatchRequestTooLong' => 'Aws\\Services\\Sqs\\Exception\\BatchRequestTooLongException',
        'com.amazonaws.sqs#BatchResultErrorEntry' => 'Aws\\Services\\Sqs\\Shape\\BatchResultErrorEntry',
        'com.amazonaws.sqs#CancelMessageMoveTaskRequest' => 'Aws\\Services\\Sqs\\Input\\CancelMessageMoveTaskRequest',
        'com.amazonaws.sqs#CancelMessageMoveTaskResult' => 'Aws\\Services\\Sqs\\Output\\CancelMessageMoveTaskResult',
        'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequest' => 'Aws\\Services\\Sqs\\Input\\ChangeMessageVisibilityBatchRequest',
        'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequestEntry' => 'Aws\\Services\\Sqs\\Shape\\ChangeMessageVisibilityBatchRequestEntry',
        'com.amazonaws.sqs#ChangeMessageVisibilityBatchResult' => 'Aws\\Services\\Sqs\\Output\\ChangeMessageVisibilityBatchResult',
        'com.amazonaws.sqs#ChangeMessageVisibilityBatchResultEntry' => 'Aws\\Services\\Sqs\\Shape\\ChangeMessageVisibilityBatchResultEntry',
        'com.amazonaws.sqs#ChangeMessageVisibilityRequest' => 'Aws\\Services\\Sqs\\Input\\ChangeMessageVisibilityRequest',
        'com.amazonaws.sqs#CreateQueueRequest' => 'Aws\\Services\\Sqs\\Input\\CreateQueueRequest',
        'com.amazonaws.sqs#CreateQueueResult' => 'Aws\\Services\\Sqs\\Output\\CreateQueueResult',
        'com.amazonaws.sqs#DeleteMessageBatchRequest' => 'Aws\\Services\\Sqs\\Input\\DeleteMessageBatchRequest',
        'com.amazonaws.sqs#DeleteMessageBatchRequestEntry' => 'Aws\\Services\\Sqs\\Shape\\DeleteMessageBatchRequestEntry',
        'com.amazonaws.sqs#DeleteMessageBatchResult' => 'Aws\\Services\\Sqs\\Output\\DeleteMessageBatchResult',
        'com.amazonaws.sqs#DeleteMessageBatchResultEntry' => 'Aws\\Services\\Sqs\\Shape\\DeleteMessageBatchResultEntry',
        'com.amazonaws.sqs#DeleteMessageRequest' => 'Aws\\Services\\Sqs\\Input\\DeleteMessageRequest',
        'com.amazonaws.sqs#DeleteQueueRequest' => 'Aws\\Services\\Sqs\\Input\\DeleteQueueRequest',
        'com.amazonaws.sqs#EmptyBatchRequest' => 'Aws\\Services\\Sqs\\Exception\\EmptyBatchRequestException',
        'com.amazonaws.sqs#GetQueueAttributesRequest' => 'Aws\\Services\\Sqs\\Input\\GetQueueAttributesRequest',
        'com.amazonaws.sqs#GetQueueAttributesResult' => 'Aws\\Services\\Sqs\\Output\\GetQueueAttributesResult',
        'com.amazonaws.sqs#GetQueueUrlRequest' => 'Aws\\Services\\Sqs\\Input\\GetQueueUrlRequest',
        'com.amazonaws.sqs#GetQueueUrlResult' => 'Aws\\Services\\Sqs\\Output\\GetQueueUrlResult',
        'com.amazonaws.sqs#InvalidAddress' => 'Aws\\Services\\Sqs\\Exception\\InvalidAddressException',
        'com.amazonaws.sqs#InvalidAttributeName' => 'Aws\\Services\\Sqs\\Exception\\InvalidAttributeNameException',
        'com.amazonaws.sqs#InvalidAttributeValue' => 'Aws\\Services\\Sqs\\Exception\\InvalidAttributeValueException',
        'com.amazonaws.sqs#InvalidBatchEntryId' => 'Aws\\Services\\Sqs\\Exception\\InvalidBatchEntryIdException',
        'com.amazonaws.sqs#InvalidIdFormat' => 'Aws\\Services\\Sqs\\Exception\\InvalidIdFormatException',
        'com.amazonaws.sqs#InvalidMessageContents' => 'Aws\\Services\\Sqs\\Exception\\InvalidMessageContentsException',
        'com.amazonaws.sqs#InvalidSecurity' => 'Aws\\Services\\Sqs\\Exception\\InvalidSecurityException',
        'com.amazonaws.sqs#KmsAccessDenied' => 'Aws\\Services\\Sqs\\Exception\\KmsAccessDeniedException',
        'com.amazonaws.sqs#KmsDisabled' => 'Aws\\Services\\Sqs\\Exception\\KmsDisabledException',
        'com.amazonaws.sqs#KmsInvalidKeyUsage' => 'Aws\\Services\\Sqs\\Exception\\KmsInvalidKeyUsageException',
        'com.amazonaws.sqs#KmsInvalidState' => 'Aws\\Services\\Sqs\\Exception\\KmsInvalidStateException',
        'com.amazonaws.sqs#KmsNotFound' => 'Aws\\Services\\Sqs\\Exception\\KmsNotFoundException',
        'com.amazonaws.sqs#KmsOptInRequired' => 'Aws\\Services\\Sqs\\Exception\\KmsOptInRequiredException',
        'com.amazonaws.sqs#KmsThrottled' => 'Aws\\Services\\Sqs\\Exception\\KmsThrottledException',
        'com.amazonaws.sqs#ListDeadLetterSourceQueuesRequest' => 'Aws\\Services\\Sqs\\Input\\ListDeadLetterSourceQueuesRequest',
        'com.amazonaws.sqs#ListDeadLetterSourceQueuesResult' => 'Aws\\Services\\Sqs\\Output\\ListDeadLetterSourceQueuesResult',
        'com.amazonaws.sqs#ListMessageMoveTasksRequest' => 'Aws\\Services\\Sqs\\Input\\ListMessageMoveTasksRequest',
        'com.amazonaws.sqs#ListMessageMoveTasksResult' => 'Aws\\Services\\Sqs\\Output\\ListMessageMoveTasksResult',
        'com.amazonaws.sqs#ListMessageMoveTasksResultEntry' => 'Aws\\Services\\Sqs\\Shape\\ListMessageMoveTasksResultEntry',
        'com.amazonaws.sqs#ListQueueTagsRequest' => 'Aws\\Services\\Sqs\\Input\\ListQueueTagsRequest',
        'com.amazonaws.sqs#ListQueueTagsResult' => 'Aws\\Services\\Sqs\\Output\\ListQueueTagsResult',
        'com.amazonaws.sqs#ListQueuesRequest' => 'Aws\\Services\\Sqs\\Input\\ListQueuesRequest',
        'com.amazonaws.sqs#ListQueuesResult' => 'Aws\\Services\\Sqs\\Output\\ListQueuesResult',
        'com.amazonaws.sqs#Message' => 'Aws\\Services\\Sqs\\Shape\\Message',
        'com.amazonaws.sqs#MessageAttributeValue' => 'Aws\\Services\\Sqs\\Shape\\MessageAttributeValue',
        'com.amazonaws.sqs#MessageNotInflight' => 'Aws\\Services\\Sqs\\Exception\\MessageNotInflightException',
        'com.amazonaws.sqs#MessageSystemAttributeName' => 'Aws\\Services\\Sqs\\Shape\\MessageSystemAttributeName',
        'com.amazonaws.sqs#MessageSystemAttributeNameForSends' => 'Aws\\Services\\Sqs\\Shape\\MessageSystemAttributeNameForSends',
        'com.amazonaws.sqs#MessageSystemAttributeValue' => 'Aws\\Services\\Sqs\\Shape\\MessageSystemAttributeValue',
        'com.amazonaws.sqs#OverLimit' => 'Aws\\Services\\Sqs\\Exception\\OverLimitException',
        'com.amazonaws.sqs#PurgeQueueInProgress' => 'Aws\\Services\\Sqs\\Exception\\PurgeQueueInProgressException',
        'com.amazonaws.sqs#PurgeQueueRequest' => 'Aws\\Services\\Sqs\\Input\\PurgeQueueRequest',
        'com.amazonaws.sqs#QueueAttributeName' => 'Aws\\Services\\Sqs\\Shape\\QueueAttributeName',
        'com.amazonaws.sqs#QueueDeletedRecently' => 'Aws\\Services\\Sqs\\Exception\\QueueDeletedRecentlyException',
        'com.amazonaws.sqs#QueueDoesNotExist' => 'Aws\\Services\\Sqs\\Exception\\QueueDoesNotExistException',
        'com.amazonaws.sqs#QueueNameExists' => 'Aws\\Services\\Sqs\\Exception\\QueueNameExistsException',
        'com.amazonaws.sqs#ReceiptHandleIsInvalid' => 'Aws\\Services\\Sqs\\Exception\\ReceiptHandleIsInvalidException',
        'com.amazonaws.sqs#ReceiveMessageRequest' => 'Aws\\Services\\Sqs\\Input\\ReceiveMessageRequest',
        'com.amazonaws.sqs#ReceiveMessageResult' => 'Aws\\Services\\Sqs\\Output\\ReceiveMessageResult',
        'com.amazonaws.sqs#RemovePermissionRequest' => 'Aws\\Services\\Sqs\\Input\\RemovePermissionRequest',
        'com.amazonaws.sqs#RequestThrottled' => 'Aws\\Services\\Sqs\\Exception\\RequestThrottledException',
        'com.amazonaws.sqs#ResourceNotFoundException' => 'Aws\\Services\\Sqs\\Exception\\ResourceNotFoundException',
        'com.amazonaws.sqs#SendMessageBatchRequest' => 'Aws\\Services\\Sqs\\Input\\SendMessageBatchRequest',
        'com.amazonaws.sqs#SendMessageBatchRequestEntry' => 'Aws\\Services\\Sqs\\Shape\\SendMessageBatchRequestEntry',
        'com.amazonaws.sqs#SendMessageBatchResult' => 'Aws\\Services\\Sqs\\Output\\SendMessageBatchResult',
        'com.amazonaws.sqs#SendMessageBatchResultEntry' => 'Aws\\Services\\Sqs\\Shape\\SendMessageBatchResultEntry',
        'com.amazonaws.sqs#SendMessageRequest' => 'Aws\\Services\\Sqs\\Input\\SendMessageRequest',
        'com.amazonaws.sqs#SendMessageResult' => 'Aws\\Services\\Sqs\\Output\\SendMessageResult',
        'com.amazonaws.sqs#SetQueueAttributesRequest' => 'Aws\\Services\\Sqs\\Input\\SetQueueAttributesRequest',
        'com.amazonaws.sqs#StartMessageMoveTaskRequest' => 'Aws\\Services\\Sqs\\Input\\StartMessageMoveTaskRequest',
        'com.amazonaws.sqs#StartMessageMoveTaskResult' => 'Aws\\Services\\Sqs\\Output\\StartMessageMoveTaskResult',
        'com.amazonaws.sqs#TagQueueRequest' => 'Aws\\Services\\Sqs\\Input\\TagQueueRequest',
        'com.amazonaws.sqs#TooManyEntriesInBatchRequest' => 'Aws\\Services\\Sqs\\Exception\\TooManyEntriesInBatchRequestException',
        'com.amazonaws.sqs#UnsupportedOperation' => 'Aws\\Services\\Sqs\\Exception\\UnsupportedOperationException',
        'com.amazonaws.sqs#UntagQueueRequest' => 'Aws\\Services\\Sqs\\Input\\UntagQueueRequest'
    ];

    /**
     * @var array<class-string, string>
     */
    private const SHAPE_IDS_BY_CLASS = [
        'Aws\\Services\\Sqs\\Input\\AddPermissionRequest' => 'com.amazonaws.sqs#AddPermissionRequest',
        'Aws\\Services\\Sqs\\Exception\\BatchEntryIdsNotDistinctException' => 'com.amazonaws.sqs#BatchEntryIdsNotDistinct',
        'Aws\\Services\\Sqs\\Exception\\BatchRequestTooLongException' => 'com.amazonaws.sqs#BatchRequestTooLong',
        'Aws\\Services\\Sqs\\Shape\\BatchResultErrorEntry' => 'com.amazonaws.sqs#BatchResultErrorEntry',
        'Aws\\Services\\Sqs\\Input\\CancelMessageMoveTaskRequest' => 'com.amazonaws.sqs#CancelMessageMoveTaskRequest',
        'Aws\\Services\\Sqs\\Output\\CancelMessageMoveTaskResult' => 'com.amazonaws.sqs#CancelMessageMoveTaskResult',
        'Aws\\Services\\Sqs\\Input\\ChangeMessageVisibilityBatchRequest' => 'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequest',
        'Aws\\Services\\Sqs\\Shape\\ChangeMessageVisibilityBatchRequestEntry' => 'com.amazonaws.sqs#ChangeMessageVisibilityBatchRequestEntry',
        'Aws\\Services\\Sqs\\Output\\ChangeMessageVisibilityBatchResult' => 'com.amazonaws.sqs#ChangeMessageVisibilityBatchResult',
        'Aws\\Services\\Sqs\\Shape\\ChangeMessageVisibilityBatchResultEntry' => 'com.amazonaws.sqs#ChangeMessageVisibilityBatchResultEntry',
        'Aws\\Services\\Sqs\\Input\\ChangeMessageVisibilityRequest' => 'com.amazonaws.sqs#ChangeMessageVisibilityRequest',
        'Aws\\Services\\Sqs\\Input\\CreateQueueRequest' => 'com.amazonaws.sqs#CreateQueueRequest',
        'Aws\\Services\\Sqs\\Output\\CreateQueueResult' => 'com.amazonaws.sqs#CreateQueueResult',
        'Aws\\Services\\Sqs\\Input\\DeleteMessageBatchRequest' => 'com.amazonaws.sqs#DeleteMessageBatchRequest',
        'Aws\\Services\\Sqs\\Shape\\DeleteMessageBatchRequestEntry' => 'com.amazonaws.sqs#DeleteMessageBatchRequestEntry',
        'Aws\\Services\\Sqs\\Output\\DeleteMessageBatchResult' => 'com.amazonaws.sqs#DeleteMessageBatchResult',
        'Aws\\Services\\Sqs\\Shape\\DeleteMessageBatchResultEntry' => 'com.amazonaws.sqs#DeleteMessageBatchResultEntry',
        'Aws\\Services\\Sqs\\Input\\DeleteMessageRequest' => 'com.amazonaws.sqs#DeleteMessageRequest',
        'Aws\\Services\\Sqs\\Input\\DeleteQueueRequest' => 'com.amazonaws.sqs#DeleteQueueRequest',
        'Aws\\Services\\Sqs\\Exception\\EmptyBatchRequestException' => 'com.amazonaws.sqs#EmptyBatchRequest',
        'Aws\\Services\\Sqs\\Input\\GetQueueAttributesRequest' => 'com.amazonaws.sqs#GetQueueAttributesRequest',
        'Aws\\Services\\Sqs\\Output\\GetQueueAttributesResult' => 'com.amazonaws.sqs#GetQueueAttributesResult',
        'Aws\\Services\\Sqs\\Input\\GetQueueUrlRequest' => 'com.amazonaws.sqs#GetQueueUrlRequest',
        'Aws\\Services\\Sqs\\Output\\GetQueueUrlResult' => 'com.amazonaws.sqs#GetQueueUrlResult',
        'Aws\\Services\\Sqs\\Exception\\InvalidAddressException' => 'com.amazonaws.sqs#InvalidAddress',
        'Aws\\Services\\Sqs\\Exception\\InvalidAttributeNameException' => 'com.amazonaws.sqs#InvalidAttributeName',
        'Aws\\Services\\Sqs\\Exception\\InvalidAttributeValueException' => 'com.amazonaws.sqs#InvalidAttributeValue',
        'Aws\\Services\\Sqs\\Exception\\InvalidBatchEntryIdException' => 'com.amazonaws.sqs#InvalidBatchEntryId',
        'Aws\\Services\\Sqs\\Exception\\InvalidIdFormatException' => 'com.amazonaws.sqs#InvalidIdFormat',
        'Aws\\Services\\Sqs\\Exception\\InvalidMessageContentsException' => 'com.amazonaws.sqs#InvalidMessageContents',
        'Aws\\Services\\Sqs\\Exception\\InvalidSecurityException' => 'com.amazonaws.sqs#InvalidSecurity',
        'Aws\\Services\\Sqs\\Exception\\KmsAccessDeniedException' => 'com.amazonaws.sqs#KmsAccessDenied',
        'Aws\\Services\\Sqs\\Exception\\KmsDisabledException' => 'com.amazonaws.sqs#KmsDisabled',
        'Aws\\Services\\Sqs\\Exception\\KmsInvalidKeyUsageException' => 'com.amazonaws.sqs#KmsInvalidKeyUsage',
        'Aws\\Services\\Sqs\\Exception\\KmsInvalidStateException' => 'com.amazonaws.sqs#KmsInvalidState',
        'Aws\\Services\\Sqs\\Exception\\KmsNotFoundException' => 'com.amazonaws.sqs#KmsNotFound',
        'Aws\\Services\\Sqs\\Exception\\KmsOptInRequiredException' => 'com.amazonaws.sqs#KmsOptInRequired',
        'Aws\\Services\\Sqs\\Exception\\KmsThrottledException' => 'com.amazonaws.sqs#KmsThrottled',
        'Aws\\Services\\Sqs\\Input\\ListDeadLetterSourceQueuesRequest' => 'com.amazonaws.sqs#ListDeadLetterSourceQueuesRequest',
        'Aws\\Services\\Sqs\\Output\\ListDeadLetterSourceQueuesResult' => 'com.amazonaws.sqs#ListDeadLetterSourceQueuesResult',
        'Aws\\Services\\Sqs\\Input\\ListMessageMoveTasksRequest' => 'com.amazonaws.sqs#ListMessageMoveTasksRequest',
        'Aws\\Services\\Sqs\\Output\\ListMessageMoveTasksResult' => 'com.amazonaws.sqs#ListMessageMoveTasksResult',
        'Aws\\Services\\Sqs\\Shape\\ListMessageMoveTasksResultEntry' => 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry',
        'Aws\\Services\\Sqs\\Input\\ListQueueTagsRequest' => 'com.amazonaws.sqs#ListQueueTagsRequest',
        'Aws\\Services\\Sqs\\Output\\ListQueueTagsResult' => 'com.amazonaws.sqs#ListQueueTagsResult',
        'Aws\\Services\\Sqs\\Input\\ListQueuesRequest' => 'com.amazonaws.sqs#ListQueuesRequest',
        'Aws\\Services\\Sqs\\Output\\ListQueuesResult' => 'com.amazonaws.sqs#ListQueuesResult',
        'Aws\\Services\\Sqs\\Shape\\Message' => 'com.amazonaws.sqs#Message',
        'Aws\\Services\\Sqs\\Shape\\MessageAttributeValue' => 'com.amazonaws.sqs#MessageAttributeValue',
        'Aws\\Services\\Sqs\\Exception\\MessageNotInflightException' => 'com.amazonaws.sqs#MessageNotInflight',
        'Aws\\Services\\Sqs\\Shape\\MessageSystemAttributeName' => 'com.amazonaws.sqs#MessageSystemAttributeName',
        'Aws\\Services\\Sqs\\Shape\\MessageSystemAttributeNameForSends' => 'com.amazonaws.sqs#MessageSystemAttributeNameForSends',
        'Aws\\Services\\Sqs\\Shape\\MessageSystemAttributeValue' => 'com.amazonaws.sqs#MessageSystemAttributeValue',
        'Aws\\Services\\Sqs\\Exception\\OverLimitException' => 'com.amazonaws.sqs#OverLimit',
        'Aws\\Services\\Sqs\\Exception\\PurgeQueueInProgressException' => 'com.amazonaws.sqs#PurgeQueueInProgress',
        'Aws\\Services\\Sqs\\Input\\PurgeQueueRequest' => 'com.amazonaws.sqs#PurgeQueueRequest',
        'Aws\\Services\\Sqs\\Shape\\QueueAttributeName' => 'com.amazonaws.sqs#QueueAttributeName',
        'Aws\\Services\\Sqs\\Exception\\QueueDeletedRecentlyException' => 'com.amazonaws.sqs#QueueDeletedRecently',
        'Aws\\Services\\Sqs\\Exception\\QueueDoesNotExistException' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'Aws\\Services\\Sqs\\Exception\\QueueNameExistsException' => 'com.amazonaws.sqs#QueueNameExists',
        'Aws\\Services\\Sqs\\Exception\\ReceiptHandleIsInvalidException' => 'com.amazonaws.sqs#ReceiptHandleIsInvalid',
        'Aws\\Services\\Sqs\\Input\\ReceiveMessageRequest' => 'com.amazonaws.sqs#ReceiveMessageRequest',
        'Aws\\Services\\Sqs\\Output\\ReceiveMessageResult' => 'com.amazonaws.sqs#ReceiveMessageResult',
        'Aws\\Services\\Sqs\\Input\\RemovePermissionRequest' => 'com.amazonaws.sqs#RemovePermissionRequest',
        'Aws\\Services\\Sqs\\Exception\\RequestThrottledException' => 'com.amazonaws.sqs#RequestThrottled',
        'Aws\\Services\\Sqs\\Exception\\ResourceNotFoundException' => 'com.amazonaws.sqs#ResourceNotFoundException',
        'Aws\\Services\\Sqs\\Input\\SendMessageBatchRequest' => 'com.amazonaws.sqs#SendMessageBatchRequest',
        'Aws\\Services\\Sqs\\Shape\\SendMessageBatchRequestEntry' => 'com.amazonaws.sqs#SendMessageBatchRequestEntry',
        'Aws\\Services\\Sqs\\Output\\SendMessageBatchResult' => 'com.amazonaws.sqs#SendMessageBatchResult',
        'Aws\\Services\\Sqs\\Shape\\SendMessageBatchResultEntry' => 'com.amazonaws.sqs#SendMessageBatchResultEntry',
        'Aws\\Services\\Sqs\\Input\\SendMessageRequest' => 'com.amazonaws.sqs#SendMessageRequest',
        'Aws\\Services\\Sqs\\Output\\SendMessageResult' => 'com.amazonaws.sqs#SendMessageResult',
        'Aws\\Services\\Sqs\\Input\\SetQueueAttributesRequest' => 'com.amazonaws.sqs#SetQueueAttributesRequest',
        'Aws\\Services\\Sqs\\Input\\StartMessageMoveTaskRequest' => 'com.amazonaws.sqs#StartMessageMoveTaskRequest',
        'Aws\\Services\\Sqs\\Output\\StartMessageMoveTaskResult' => 'com.amazonaws.sqs#StartMessageMoveTaskResult',
        'Aws\\Services\\Sqs\\Input\\TagQueueRequest' => 'com.amazonaws.sqs#TagQueueRequest',
        'Aws\\Services\\Sqs\\Exception\\TooManyEntriesInBatchRequestException' => 'com.amazonaws.sqs#TooManyEntriesInBatchRequest',
        'Aws\\Services\\Sqs\\Exception\\UnsupportedOperationException' => 'com.amazonaws.sqs#UnsupportedOperation',
        'Aws\\Services\\Sqs\\Input\\UntagQueueRequest' => 'com.amazonaws.sqs#UntagQueueRequest'
    ];

    /**
     * Return the generated class name for a Smithy shape ID,
     * or null when the ID is unknown to this service.
     */
    public function classFor(string $shapeId): ?string
    {
        return self::CLASSES_BY_SHAPE_ID[$shapeId] ?? null;
    }

    /**
     * Return the Smithy shape ID for a generated class.
     * Returns null when this codegen run did not produce the class.
     *
     * @param class-string $class
     */
    public function shapeIdFor(string $class): ?string
    {
        return self::SHAPE_IDS_BY_CLASS[$class] ?? null;
    }

    /**
     * Resolve a shape ID to its `Schema` object. Uses the generated
     * class's lazy `schema()` static, so schemas are only built the
     * first time they are accessed.
     *
     * Returns null when the shape ID is not registered.
     */
    public function schemaFor(string $shapeId): ?Schema
    {
        $class = self::CLASSES_BY_SHAPE_ID[$shapeId] ?? null;
        if ($class === null) {
            return null;
        }
        return \method_exists($class, 'schema') ? $class::schema() : null;
    }

    /**
     * Iterate every registered (shape ID, class-string) pair. Useful
     * for building higher-level indexes on top of the registry (a
     * category-scoped subset, a namespace filter, etc.).
     *
     * @return array<string, class-string>
     */
    public function all(): array
    {
        return self::CLASSES_BY_SHAPE_ID;
    }
}
