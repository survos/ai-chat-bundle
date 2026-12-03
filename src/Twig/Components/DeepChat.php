<?php

declare(strict_types=1);

namespace Survos\AiChatBundle\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent('survos:deep_chat', template: '@SurvosAiChat/components/deep_chat.html.twig')]
final class DeepChat
{
    public string $url;
    public string $csrfToken;

    /** @var list<array{role: string, text?: string, html?: string}> */
    public array $history = [];

    public string $placeholder = 'Ask a question…';
    public int $maxLength = 2000;
}
