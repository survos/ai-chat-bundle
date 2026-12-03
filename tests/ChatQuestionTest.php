<?php

declare(strict_types=1);

namespace Survos\AiChatBundle\Tests;

use Dom\HTMLDocument;
use Survos\AiChatBundle\Tests\Fixtures\ChatKernel;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Twig\Environment;

final class ChatQuestionTest extends KernelTestCase
{
    protected static function getKernelClass(): string
    {
        return ChatKernel::class;
    }

    public function testPostsTheHostsTokenQuestionAndExtraFields(): void
    {
        $html = self::getContainer()->get(Environment::class)->createTemplate(<<<'TWIG'
            <twig:survos:chat_question url="/library/chat" csrfToken="sample-token" label="Ask the librarian"
                inputId="library-question" :note="notice" :maxLength="1000">
                <twig:block name="fields"><input type="hidden" name="collection" value="newspapers"></twig:block>
            </twig:survos:chat_question>
            TWIG)->render(['notice' => 'No <script> markup']);
        $form = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector('form');

        self::assertSame('post', $form->getAttribute('method'));
        self::assertSame('/library/chat', $form->getAttribute('action'));
        self::assertSame('sample-token', $form->querySelector('[name="_token"]')->getAttribute('value'));
        self::assertSame('newspapers', $form->querySelector('[name="collection"]')->getAttribute('value'));
        $input = $form->querySelector('[name="question"]');
        self::assertSame('library-question', $input->getAttribute('id'));
        self::assertSame('1000', $input->getAttribute('maxlength'));
        self::assertSame('No <script> markup', $form->querySelector('#'.$input->getAttribute('aria-describedby'))->textContent);
        self::assertNull($form->querySelector('script'));
    }
}
