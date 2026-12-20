<?php

namespace TCG\Voyager\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

final class UploadName
{
    public static function validate(UploadedFile $file, bool $image = false): void
    {
        $extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
        if (!$image) {
            $extensions = array_merge($extensions, ['pdf', 'mp4', 'mp3', 'csv', 'txt', 'zip', 'doc', 'docx', 'xls', 'xlsx']);
        }

        $name = $file->getClientOriginalName();
        if (!$file->isValid() || str_starts_with($name, '.')
            || !in_array(strtolower($file->getClientOriginalExtension()), $extensions, true)
            || preg_match('/\.(?:php\d*|phtml|phar|cgi|shtml)\./i', $name)) {
            throw ValidationException::withMessages(['file' => __('voyager::generic.mimetype_not_allowed')]);
        }
    }
}
