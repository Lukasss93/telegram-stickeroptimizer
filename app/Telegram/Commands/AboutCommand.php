<?php

namespace App\Telegram\Commands;

use SergiX44\Nutgram\Handlers\Type\Command\Command;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Properties\ParseMode;

class AboutCommand implements Command
{
    public function description(): string
    {
        return 'About the bot';
    }

    public function __invoke(Nutgram $bot): void
    {
        $bot->sendMessage(
            text: message('about'),
            parse_mode: ParseMode::HTML,
            disable_web_page_preview: true,
        );

        stats('command.about');
    }
}
