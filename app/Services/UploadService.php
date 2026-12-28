<?php
declare(strict_types=1);

namespace App\Services;

use finfo;

/**
 * Validates and stages uploaded tattoo reference images purely in memory / PHP temp dir.
 * Files are deleted immediately after email dispatch — never stored permanently.
 */
class UploadService
{
    private int $maxFiles;
    private int $maxFileBytes;
    private int $maxTotalBytes;
    /** @var array<string, string> */
    private array $allowedMime;

    public function __construct(array $config = [])
    {
        $this->maxFiles = (int) ($config['max_files'] ?? 3);
        $this->maxFileBytes = (int) ($config['max_file_bytes'] ?? 3 * 1024 * 1024);
        $this->maxTotalBytes = (int) ($config['max_total_bytes'] ?? 7 * 1024 * 1024);
        $this->allowedMime = $config['allowed_mime'] ?? [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
    }

    /**
     * @param array<string, mixed>|null $fileBag $_FILES['reference_images']
     * @return array{attachments: list<array{path: string, name: string, mime: string}>, errors: list<string>}
     */
    public function process(?array $fileBag): array
    {
        $attachments = [];
        $errors = [];

        if ($fileBag === null || !isset($fileBag['name'])) {
            return ['attachments' => [], 'errors' => []];
        }

        // Normalize single vs multiple file uploads
        $names = is_array($fileBag['name']) ? $fileBag['name'] : [$fileBag['name']];
        $tmpNames = is_array($fileBag['tmp_name']) ? $fileBag['tmp_name'] : [$fileBag['tmp_name']];
        $sizes = is_array($fileBag['size']) ? $fileBag['size'] : [$fileBag['size']];
        $errorCodes = is_array($fileBag['error']) ? $fileBag['error'] : [$fileBag['error']];

        $selectedIndices = [];
        foreach ($names as $i => $name) {
            $err = (int) ($errorCodes[$i] ?? UPLOAD_ERR_NO_FILE);
            if ($err === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $selectedIndices[] = $i;
        }

        if (count($selectedIndices) > $this->maxFiles) {
            $errors[] = "You may upload at most {$this->maxFiles} reference images.";
            return ['attachments' => [], 'errors' => $errors];
        }

        $totalBytes = 0;
        $finfo = new finfo(FILEINFO_MIME_TYPE);

        foreach ($selectedIndices as $i) {
            $originalName = (string) ($names[$i] ?? 'reference');
            $tmpPath = (string) ($tmpNames[$i] ?? '');
            $size = (int) ($sizes[$i] ?? 0);
            $err = (int) ($errorCodes[$i] ?? UPLOAD_ERR_NO_FILE);

            if ($err !== UPLOAD_ERR_OK) {
                $errors[] = "Failed to upload \"{$this->safeLabel($originalName)}\". Please try a smaller image.";
                continue;
            }

            if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
                $errors[] = 'Invalid uploaded file detected.';
                continue;
            }

            if ($size <= 0 || $size > $this->maxFileBytes) {
                $mb = round($this->maxFileBytes / (1024 * 1024), 1);
                $errors[] = "\"{$this->safeLabel($originalName)}\" exceeds the {$mb} MB per-file limit.";
                continue;
            }

            $totalBytes += $size;
            if ($totalBytes > $this->maxTotalBytes) {
                $totalMb = round($this->maxTotalBytes / (1024 * 1024), 1);
                $errors[] = "Combined reference images must not exceed {$totalMb} MB.";
                break;
            }

            $mime = (string) $finfo->file($tmpPath);
            if (!isset($this->allowedMime[$mime])) {
                $errors[] = "\"{$this->safeLabel($originalName)}\" is not a supported image type. Use JPG, PNG, or WebP.";
                continue;
            }

            // Extra check: verify file actually decodes as an image (blocks disguised executables/scripts)
            if (@getimagesize($tmpPath) === false) {
                $errors[] = "\"{$this->safeLabel($originalName)}\" could not be verified as a valid image.";
                continue;
            }

            $ext = $this->allowedMime[$mime];
            $base = preg_replace('/[^a-zA-Z0-9_-]+/', '-', pathinfo($originalName, PATHINFO_FILENAME)) ?? 'reference';
            $base = trim(substr($base, 0, 40), '-') ?: 'reference';
            $safeName = sprintf('ref-%d-%s.%s', count($attachments) + 1, $base, $ext);

            $stagedPath = tempnam(sys_get_temp_dir(), 'dt_ref_');
            if ($stagedPath === false || !move_uploaded_file($tmpPath, $stagedPath)) {
                if ($stagedPath !== false && is_file($stagedPath)) {
                    @unlink($stagedPath);
                }
                $errors[] = "Could not process \"{$this->safeLabel($originalName)}\".";
                continue;
            }

            $attachments[] = [
                'path' => $stagedPath,
                'name' => $safeName,
                'mime' => $mime,
            ];
        }

        if ($errors !== []) {
            $this->cleanup($attachments);
            return ['attachments' => [], 'errors' => $errors];
        }

        return ['attachments' => $attachments, 'errors' => []];
    }

    /**
     * @param list<array{path: string, name: string, mime: string}> $attachments
     */
    public function cleanup(array $attachments): void
    {
        foreach ($attachments as $file) {
            if (!empty($file['path']) && is_file($file['path'])) {
                @unlink($file['path']);
            }
        }
    }

    private function safeLabel(string $name): string
    {
        $clean = basename(str_replace('\\', '/', $name));
        return preg_replace('/[^\w.\- ]+/', '', $clean) ?: 'image';
    }
}
