<?php

namespace App\Jobs;

use App\Enums\StickerTemplate;
use App\ImageFilters\WatermarkFilter;
use App\Models\Chat;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use InvalidArgumentException;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use ProtoneMedia\LaravelFFMpeg\Watermark;
use SergiX44\Nutgram\Nutgram;
use SergiX44\Nutgram\Telegram\Types\Internal\InputFile;
use Throwable;

class OptimizeVideoStickerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected const int FILESIZE_LIMIT = 256;
    protected const int LENGTH_LIMIT = 3;
    protected const int FPS = 30;

    public function __construct(
        protected int $chatID,
        protected int $replyID,
        protected string $fileID,
        protected ?int $statusMessageId,
    ) {
        $this->onQueue('video');
    }

    public function handle(Nutgram $bot): void
    {
        //initialize disks
        $tmpDisk = Storage::disk('temp');
        $convertedDisk = Storage::disk('converted');

        //file names
        $videoFilename = uniqid('', true).'.webm';
        $watermarkFilename = uniqid('', true).'.png';

        try {
            //get file from telegram
            $file = $bot->getFile($this->fileID);

            //check if file exists
            if ($file === null) {
                throw new InvalidArgumentException('Invalid file');
            }

            //get chat + settings
            $chat = Chat::find($this->chatID);
            $chatSettings = $chat->settings();
            $template = StickerTemplate::from($chatSettings->get('template'));

            //open file
            $media = FFMpeg::openUrl($file->url());

            //get video stream
            $videoStream = $media->probe()->video();

            //check if video stream exists
            if ($videoStream === null || $videoStream->width() === null || $videoStream->height() === null) {
                throw new InvalidArgumentException('Invalid video stream');
            }

            //resized dimensions
            $resizedDimensions = $this->resizeDimensions(
                $videoStream->width(),
                $videoStream->height(),
                $template->getSide()
            );
            $resizedWidth = $resizedDimensions['width'];
            $resizedHeight = $resizedDimensions['height'];

            //build export
            $export = $media
                ->export()
                ->videoFilter("scale=w={$resizedWidth}:h={$resizedHeight}:reset_sar=1")
                ->clip(0, self::LENGTH_LIMIT)
                ->frameRate(self::FPS)
                ->withoutAudio()
                ->video('libvpx-vp9', self::FILESIZE_LIMIT.'k');

            //create watermark
            if ($chatSettings->get('watermark.opacity') > 0) {
                Image::canvas($resizedWidth, $resizedHeight)
                    ->filter(WatermarkFilter::make($chatSettings))
                    ->save($tmpDisk->path($watermarkFilename), 100, 'png');

                //add the watermark (same size as the video, so it covers the whole frame)
                $export->watermark(
                    FFMpeg::disk($tmpDisk)->open($watermarkFilename),
                    fn (Watermark $watermark) => $watermark->center()
                );
            }

            //save video
            $export
                ->toDisk($convertedDisk)
                ->save($videoFilename);

            //send converted file
            $bot->sendDocument(
                document: InputFile::make($convertedDisk->readStream($videoFilename)),
                chat_id: $this->chatID,
                reply_to_message_id: $this->replyID,
                allow_sending_without_reply: true,
            );

            //save statistic
            stats('video.optimized');
        } catch (Throwable $e) {
            report($e);
            $bot->sendMessage(
                text: trans('optimize.error'),
                chat_id: $this->chatID,
                reply_to_message_id: $this->replyID,
                allow_sending_without_reply: true,
            );
        } finally {
            //delete status message
            if ($this->statusMessageId !== null) {
                $bot->deleteMessage($this->chatID, $this->statusMessageId);
            }

            //delete converted file
            if ($convertedDisk->exists($videoFilename)) {
                $convertedDisk->delete($videoFilename);
            }

            //delete watermark
            if ($tmpDisk->exists($watermarkFilename)) {
                $tmpDisk->delete($watermarkFilename);
            }
        }
    }

    /**
     * @return array{width: int, height: int}
     */
    protected function resizeDimensions(int $width, int $height, int $limit): array
    {
        if ($width > $height) {
            $height = (int)(($height * $limit) / $width);
            $width = $limit;
        } else {
            $width = (int)(($width * $limit) / $height);
            $height = $limit;
        }

        return ['width' => $width, 'height' => $height];
    }
}
