<?php

declare(strict_types=1);

namespace Survos\AiChatBundle\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent('survos:chat_question', template: '@SurvosAiChat/components/chat_question.html.twig')]
final class ChatQuestion
{
    public string $url;
    public string $csrfToken;
    public string $label;
    public string $inputId = 'chat-question';
    public string $placeholder = 'Ask a question…';
    public int $maxLength = 2000;
    public ?string $note = null;
}
