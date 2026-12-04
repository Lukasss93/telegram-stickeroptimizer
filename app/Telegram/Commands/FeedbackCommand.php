<?php

namespace App\Telegram\Commands;

use App\Telegram\Conversations\FeedbackConversation;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Handlers\Type\Command\Command;

class FeedbackCommand implements Command
{
    public function description(): string
    {
        return 'Send a feedback about the bot';
    }

    public function __invoke(Nutgram $bot): void
    {
        FeedbackConversation::begin($bot);
    }
}
