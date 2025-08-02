<?php 

namespace App\Support\Api;

use Illuminate\Pagination\LengthAwarePaginator;

class Collection
{
    public static function paginator($request, $response, $items, $path)
    {
        $object = $response->object();

        $collection = collect($object->data);

        return [
            $items => new LengthAwarePaginator(
                $collection->forPage(1, $object->meta->per_page),
                $object->meta->total,
                $object->meta->per_page,
                $request->page,
                ['path' => $path]
            )
        ];
    }
}