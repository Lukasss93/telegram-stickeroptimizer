<?php

namespace App\Telegram\Exceptions;

use SergiX44\Nutgram\Exception\ApiException;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Exceptions\TelegramException;

class MessageToDeleteNotFoundException extends ApiException
{
    public static ?string $pattern = '.*message to delete not found.*';

    public function __invoke(Nutgram $bot, TelegramException $e): void
    {
        //ignore this exception
    }
}
