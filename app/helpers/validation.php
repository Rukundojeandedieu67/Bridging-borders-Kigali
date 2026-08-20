<?php
function clean_string(mixed $value, int $maxLength = 255): string
{
    $value = is_string($value) ? trim(strip_tags($value)) : '';
    return mb_substr($value, 0, $maxLength);
}

function is_valid_email(mixed $value): bool
{
    return is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
}

function is_valid_int(mixed $value): bool
{
    return filter_var($value, FILTER_VALIDATE_INT) !== false;
}

function is_allowed_value(mixed $value, array $allowed): bool
{
    return is_string($value) && in_array($value, $allowed, true);
}

function escaped(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function upload_story_file(?array $file, string $kind, array &$errors): ?string
{
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $uploadError = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($uploadError !== UPLOAD_ERR_OK) {
        $errors[] = match ($uploadError) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The file is larger than the server upload limit. Choose a smaller file or increase upload_max_filesize and post_max_size.',
            UPLOAD_ERR_PARTIAL => 'The file upload was interrupted. Please try again.',
            UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => 'The server could not save the upload. Please check the upload directory.',
            default => 'The file upload failed. Please try again.',
        };
        return null;
    }

    $maxBytes = 100 * 1024 * 1024;
    if (($file['size'] ?? 0) > $maxBytes) {
        $errors[] = 'Uploaded files must be 100 MB or smaller.';
        return null;
    }

    $allowed = [
        'jpg' => ['image/jpeg', 'image/jpg'],
        'jpeg' => ['image/jpeg', 'image/jpg'],
        'png' => ['image/png'],
        'webp' => ['image/webp'],
        'mp4' => ['video/mp4'],
        'webm' => ['video/webm'],
        'ogv' => ['video/ogg'],
        'mov' => ['video/quicktime'],
        'm4v' => ['video/x-m4v', 'video/mp4'],
        'avi' => ['video/x-msvideo', 'video/avi'],
        'mkv' => ['video/x-matroska'],
        '3gp' => ['video/3gpp'],
    ];
    $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'] ?? '');

    if (!isset($allowed[$extension]) || !in_array($mime, $allowed[$extension], true)) {
        $errors[] = 'Upload a valid JPG, PNG, WEBP image, or MP4, WEBM, OGV, MOV, M4V, AVI, MKV, or 3GP video.';
        return null;
    }

    $isVideo = str_starts_with((string) $mime, 'video/');
    if (($kind === 'video' && !$isVideo) || ($kind === 'image' && $isVideo)) {
        $errors[] = $kind === 'video'
            ? 'The media file must be a valid video.'
            : 'The thumbnail file must be a valid image.';
        return null;
    }

    $uploadDirectory = dirname(__DIR__, 2) . '/public/uploads/stories';
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
        $errors[] = 'The upload directory is unavailable.';
        return null;
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extension;
    $destination = $uploadDirectory . '/' . $filename;
    if (!is_uploaded_file($file['tmp_name']) || !move_uploaded_file($file['tmp_name'], $destination)) {
        $errors[] = 'The file could not be saved. Please try again.';
        return null;
    }

    return 'uploads/stories/' . $filename;
}

function upload_story_media(string $storyType, ?array $file, array &$errors): ?string
{
    if ($storyType === 'video') {
        return upload_story_file($file, 'video', $errors);
    }
    if ($storyType === 'photo_essay') {
        return upload_story_file($file, 'image', $errors);
    }
    return null;
}
