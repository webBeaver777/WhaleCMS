<?php

namespace App\Http\Controllers\Content;

use App\Enum\Locale;
use App\Http\Controllers\Controller;
use App\Models\ContentFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class FilesController extends Controller
{
    private string $storage = 'do';

    public function index()
    {
        $locales = Locale::cases();

        $sections = [
            'tactile',
            'uniteverse',
            'forcecoin',
            'royalty',
            'whitepaper',
        ];

        $files = ContentFile::all()->groupBy('section');

        return view('content.files.index', compact('sections', 'locales', 'files'));
    }

    public function ajax(Request $request)
    {
        $files = ContentFile::all()->groupBy('section');

        return view('content.files.list', compact('files'));
    }

    public function upload(Request $request)
    {
        $uploadedFile = $request->file('file');

        $params = $request->only([
            'locale',
            'section',
        ]);

        $path = Storage::disk($this->storage)->put('content_files', $uploadedFile);

        ContentFile::updateOrCreate(
            [
                'locale' => $params['locale'],
                'section' => $params['section'],
            ],
            [
                'locale' => $params['locale'],
                'section' => $params['section'],
                'path' => $path,
                'filename' => $uploadedFile->getClientOriginalName(),
                'filesize' => $uploadedFile->getSize(),
                'mime' => $uploadedFile->getClientMimeType(),
            ],
        );
    }

    public function delete(Request $request, ContentFile $file)
    {
        if ($file->is_default) {
            throw ValidationException::withMessages([
                'message' => 'You couldn`t delete default file!',
            ]);
        }

        $file->delete();

        $files = ContentFile::all()->groupBy('section');

        return view('content.files.list', compact('files'));
    }

    public function lock(Request $request, ContentFile $file)
    {
        $file->is_default = ! $file->is_default;
        $file->save();

        $files = ContentFile::all()->groupBy('section');

        return view('content.files.list', compact('files'));
    }
}
