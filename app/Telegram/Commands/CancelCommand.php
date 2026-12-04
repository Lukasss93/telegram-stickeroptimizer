<?php

namespace App\Telegram\Commands;

use SergiX44\Nutgram\Handlers\Type\Command\Command;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Keyboard\ReplyKeyboardRemove;

class CancelCommand implements Command
{
    public function description(): string
    {
        return 'Cancel current action';
    }

    public function __invoke(Nutgram $bot): void
    {
        try {
            $bot->endConversation();

            $bot->sendMessage(
                text: 'Removing keyboard...',
                reply_markup: new ReplyKeyboardRemove(true),
            )?->delete();
        } finally {
            stats('command.cancel');
        }
    }
}
