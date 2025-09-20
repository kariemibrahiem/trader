<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class translationWrap extends Command
{
    protected $signature = 'translations:wrap';
    protected $description = 'Wrap plain text in Blade views with {{ trns("...") }} and create backups in resources/backs';

    public function handle()
    {
        $viewsPath = resource_path('views');
        $backupPath = resource_path('backs');

        // لو فولدر الباكب مش موجود نعمله
        if (!is_dir($backupPath)) {
            mkdir($backupPath, 0755, true);
        }

        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewsPath));

        foreach ($iterator as $file) {
            if ($file->isFile() && in_array($file->getExtension(), ['blade.php', 'php', 'html'])) {
                $this->processFile($file->getRealPath(), $viewsPath, $backupPath);
            }
        }

        $this->info('✅ Done wrapping plain text with {{ trns("...") }} in views. Backups stored in resources/backs');
    }

    protected function processFile($path, $viewsPath, $backupPath)
    {
        $content = file_get_contents($path);

        // regex يمسك النصوص العادية بين التاجات (مش جوه {{ }} أو @)
        $pattern = '/>([^<\{\}@]+)</u';

        $newContent = preg_replace_callback($pattern, function ($matches) {
            $text = trim($matches[1]);
            if ($text === '') {
                return "><"; // سيبها فاضية
            }

            // لو النص بالفعل فيه trns() سيبه زي ما هو
            if (strpos($text, 'trns(') !== false) {
                return ">{$matches[1]}<";
            }

            return "> {{ trns(\"" . addslashes($text) . "\") }} <";
        }, $content);

        // --- نعمل نسخة باك أب بنفس الباث النسبي ---
        $relativePath = str_replace($viewsPath, '', $path);
        $backupFilePath = $backupPath . $relativePath;

        $backupDir = dirname($backupFilePath);
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        // اكتب النسخة الأصلية في الباك أب
        file_put_contents($backupFilePath, $content);

        // عدّل الملف الأصلي
        file_put_contents($path, $newContent);

        $this->line("📝 Processed: $relativePath (backup saved)");
    }
}
