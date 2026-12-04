<?php

namespace App\Telegram\Commands;

use SergiX44\Nutgram\Handlers\Type\Command\Command;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;

class HelpCommand implements Command
{
    public function description(): string
    {
        return 'Help message';
    }

    public function __invoke(Nutgram $bot): void
    {
        $bot->sendMessage(
            text: message('start'),
            parse_mode: ParseMode::HTML,
        );

        stats('command.help');
    }
}
