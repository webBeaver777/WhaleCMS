<?php

namespace App\Observers;

use App\Models\ContentFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ContentFileObserver
{
    private string $storage = 'do';

    public function creating(ContentFile $file)
    {
        $file->key = Str::uuid();
    }

    /**
     * Handle the ContentFile "created" event.
     */
    public function created(ContentFile $file): void
    {

    }

    /**
     * Handle the ContentFile "updating" event.
     */
    public function updating(ContentFile $file): void
    {
        Storage::disk($this->storage)->delete($file->getOriginal('path'));
    }

    /**
     * Handle the ContentFile "deleted" event.
     */
    public function deleted(ContentFile $file): void
    {
        Storage::disk($this->storage)->delete($file->path);
    }

    /**
     * Handle the ContentFile "restored" event.
     */
    public function restored(ContentFile $contentFile): void
    {
        //
    }

    /**
     * Handle the ContentFile "force deleted" event.
     */
    public function forceDeleted(ContentFile $contentFile): void
    {
        //
    }
}
