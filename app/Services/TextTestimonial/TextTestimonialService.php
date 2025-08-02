<?php

namespace App\Services\TextTestimonial;

use App\Models\TestimonialText;

class TextTestimonialService
{
    public function index($request)
    {
        $perPage = 14;

        $testimonials = TestimonialText::query()
            ->orderBy('created_at', 'desc');

        return match ($request->sort) {
            'accepted' => $testimonials->where('status', 'accepted')
                ->paginate($perPage),
            'declined' => $testimonials->where('status', 'declined')
                ->paginate($perPage),
            'in_review' => $testimonials->where('status', 'in_review')
                ->paginate($perPage),
            'favorite_no' => $testimonials->where('favorite', '!=', 1)
                ->paginate($perPage),
            'favorite_yes' => $testimonials->where('favorite', 1)
                ->paginate($perPage),
            default => $testimonials->paginate($perPage),
        };
    }

    public function store($request): void
    {
        TestimonialText::create([
            'user_id' => $request->user_id,
            'name' => $request->name,
            'wallet_address' => $request->wallet_address,
            'status' => $request->status,
            'favorite' => $request->favorite,
            'estimation' => $request->estimation,
            'description' => $request->description,
        ]);
    }

    public function show(string $id)
    {
        return TestimonialText::find($id);
    }

    public function update($request, $id): void
    {
        $data = $request->all();

        TestimonialText::find($id)
            ->update($data);
    }

    public function accepted(string $id): void
    {
        TestimonialText::find($id)
            ->update(['status' => 'accepted']);
    }

    public function declined(string $id): void
    {
        TestimonialText::find($id)
            ->update(['status' => 'declined']);
    }

    public function favorite($id, $favorite)
    {
        TestimonialText::find($id)
            ->update(['favorite' => $favorite]);
    }

    public function search($search)
    {
        return TestimonialText::where('id', $search)
            ->orWhere('id', $search)
            ->orWhere('name', 'like', '%'.$search.'%')
            ->orWhere('wallet_address', 'like' , '%'.$search.'%')
            ->orderBy('created_at', 'desc')
            ->limit(14)
            ->get();
    }

    public function destroy($id): void
    {
        TestimonialText::find($id)
            ->delete();
    }
}
