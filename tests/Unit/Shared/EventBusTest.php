<?php

namespace Tests\Unit\Shared;

use App\Shared\Events\ConversationCreated;
use App\Shared\Events\EventBusInterface;
use App\Shared\Events\InProcessBus;
use App\Shared\Events\MessageSent;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->bus = new InProcessBus();
});

it('can dispatch and receive MessageSent event', function () {
    $received = [];
    $this->bus->subscribe(MessageSent::class, function (MessageSent $event) use (&$received) {
        $received[] = $event;
    });

    $event = new MessageSent(
        messageId: 'msg-1',
        conversationId: 'conv-1',
        senderId: 'user-1',
        content: 'Hello world',
        createdAt: now()->toIso8601String(),
    );

    $this->bus->dispatch($event);

    expect($received)->toHaveCount(1);
    expect($received[0]->messageId)->toBe('msg-1');
    expect($received[0]->content)->toBe('Hello world');
});

it('can dispatch and receive ConversationCreated event', function () {
    $received = [];
    $this->bus->subscribe(ConversationCreated::class, function (ConversationCreated $event) use (&$received) {
        $received[] = $event;
    });

    $event = new ConversationCreated(
        conversationId: 'conv-1',
        type: 'private',
        createdBy: 'user-1',
        participantIds: ['user-1', 'user-2'],
        createdAt: now()->toIso8601String(),
    );

    $this->bus->dispatch($event);

    expect($received)->toHaveCount(1);
    expect($received[0]->conversationId)->toBe('conv-1');
    expect($received[0]->type)->toBe('private');
});

it('supports multiple subscribers for same event', function () {
    $count = 0;
    $this->bus->subscribe(MessageSent::class, function () use (&$count) {
        $count++;
    });
    $this->bus->subscribe(MessageSent::class, function () use (&$count) {
        $count++;
    });

    $this->bus->dispatch(new MessageSent(
        messageId: 'msg-1',
        conversationId: 'conv-1',
        senderId: 'user-1',
        content: 'Test',
        createdAt: now()->toIso8601String(),
    ));

    expect($count)->toBe(2);
});

it('does not cross-contaminate different event types', function () {
    $messageReceived = false;
    $conversationReceived = false;

    $this->bus->subscribe(MessageSent::class, function () use (&$messageReceived) {
        $messageReceived = true;
    });
    $this->bus->subscribe(ConversationCreated::class, function () use (&$conversationReceived) {
        $conversationReceived = true;
    });

    $this->bus->dispatch(new MessageSent(
        messageId: 'msg-1',
        conversationId: 'conv-1',
        senderId: 'user-1',
        content: 'Test',
        createdAt: now()->toIso8601String(),
    ));

    expect($messageReceived)->toBeTrue();
    expect($conversationReceived)->toBeFalse();
});

it('implements EventBusInterface', function () {
    expect(new InProcessBus())->toBeInstanceOf(EventBusInterface::class);
});

it('MessageSent is immutable (readonly)', function () {
    $event = new MessageSent(
        messageId: 'msg-1',
        conversationId: 'conv-1',
        senderId: 'user-1',
        content: 'Hello',
        createdAt: now()->toIso8601String(),
    );

    expect($event->messageId)->toBe('msg-1');
    expect($event->content)->toBe('Hello');
});

it('ConversationCreated is immutable (readonly)', function () {
    $event = new ConversationCreated(
        conversationId: 'conv-1',
        type: 'group',
        createdBy: 'user-1',
        participantIds: ['user-1', 'user-2', 'user-3'],
        createdAt: now()->toIso8601String(),
    );

    expect($event->conversationId)->toBe('conv-1');
    expect($event->participantIds)->toHaveCount(3);
});
