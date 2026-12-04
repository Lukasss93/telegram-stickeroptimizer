<?php

namespace App\Telegram\Commands;

use App\Telegram\Conversations\SettingsConversation;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Handlers\Type\Command\Command;

class SettingsCommand implements Command
{
    public function description(): string
    {
        return 'Bot settings';
    }

    public function __invoke(Nutgram $bot): void
    {
        SettingsConversation::begin($bot);
    }
}
