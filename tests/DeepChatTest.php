<?php

declare(strict_types=1);

namespace Survos\AiChatBundle\Tests;

use Dom\HTMLDocument;
use Survos\AiChatBundle\Tests\Fixtures\ChatKernel;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Twig\Environment;

final class DeepChatTest extends KernelTestCase
{
    protected static function getKernelClass(): string
    {
        return ChatKernel::class;
    }

    public function testRendersTheHostEndpointAndRoundTripsHistory(): void
    {
        $twig = self::getContainer()->get(Environment::class);
        $history = [['role' => 'user', 'text' => 'Show "Arts & Culture" <sources>']];
        $html = $twig->createTemplate(<<<'TWIG'
            <twig:survos:deep_chat :url="endpoint" csrfToken="test-token"
                :history="history" data-controller="host" aria-label="Ask the archive" />
            TWIG)->render(['endpoint' => '/ask?thread=1&lang=en', 'history' => $history]);
        $element = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('deep-chat');

        self::assertNotNull($element);
        self::assertSame('Ask the archive', $element->getAttribute('aria-label'));
        self::assertContains('host', explode(' ', $element->getAttribute('data-controller')));
        self::assertContains('survos--ai-chat-bundle--deep-chat', explode(' ', $element->getAttribute('data-controller')));
        self::assertSame($history, json_decode($element->getAttribute('history'), true, flags: JSON_THROW_ON_ERROR));
        self::assertSame(['maxMessages' => 1], json_decode($element->getAttribute('requestBodyLimits'), true, flags: JSON_THROW_ON_ERROR));
        $connect = json_decode($element->getAttribute('connect'), true, flags: JSON_THROW_ON_ERROR);
        self::assertSame('/ask?thread=1&lang=en', $connect['url']);
        self::assertSame('test-token', $connect['headers']['X-CSRF-TOKEN']);
    }
}
