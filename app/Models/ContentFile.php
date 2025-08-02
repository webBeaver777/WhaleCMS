<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $path
 * @property mixed $filesize
 * @property mixed|\Ramsey\Uuid\UuidInterface $key
 */
class ContentFile extends Model
{
    use HasFactory;

    public $fillable = [
        'locale',
        'section',
        'path',
        'filename',
        'filesize',
        'mime',
    ];

    public function getLinkAttribute()
    {
        return sprintf('%s/%s', env('DO_SPACES_URL'), $this->path);
    }

    public function getHumanFilesizeAttribute()
    {
        if (isset($this->filesize) && $this->filesize > 0) {
            $base = log($this->filesize) / log(1024);
            $suffixes = ['bytes', 'KB', 'MB', 'GB', 'TB'];

            return sprintf(
                '%s %s',
                round(pow(1024, $base - floor($base)), 2),
                $suffixes[floor($base)]
            );
        }

        return $this->filesize;
    }
}
