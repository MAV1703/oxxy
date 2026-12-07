<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Throwable;

#[Signature('images:optimize {--width=800 : Максимальная ширина в px} {--quality=80 : Качество сжатия 1-100}')]
#[Description('Сжимает все превью товаров в storage/app/public/products/previews до заданной ширины и качества, перезаписывая файлы на месте')]
class OptimizeProductImages extends Command
{
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $width = (int) $this->option('width');
        $quality = (int) $this->option('quality');

        $files = collect(Storage::disk('public')->files('products/previews'))
            ->filter(fn (string $file) => in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), self::ALLOWED_EXTENSIONS, true));

        if ($files->isEmpty()) {
            $this->warn('В products/previews не найдено изображений.');

            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar($files->count());
        $bar->start();

        $processed = 0;
        $failed = 0;

        foreach ($files as $file) {
            try {
                $absolutePath = Storage::disk('public')->path($file);

                Image::fromPath($absolutePath)
                    ->scale(width: $width)
                    ->quality($quality)
                    ->storeAs(dirname($file), basename($file), 'public');

                $processed++;
            } catch (Throwable $e) {
                $failed++;
                $this->newLine();
                $this->error("Не удалось обработать {$file}: {$e->getMessage()}");
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Готово: обработано {$processed} файл(ов)".($failed ? ", ошибок: {$failed}" : '').'.');

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
