<?php

namespace App\Http\Controllers;

use App\Http\Requests\TextTestimonial\deleteRequest;
use App\Http\Requests\TextTestimonial\IndexRequest;
use App\Http\Requests\TextTestimonial\StoreTextTestimonialRequest;
use App\Http\Requests\TextTestimonial\updateRequest;
use App\Models\TestimonialText;
use App\Services\TextTestimonial\TextTestimonialService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TextTestimonialController extends Controller
{
    private TextTestimonialService $service;

    public function __construct(TextTestimonialService $service)
    {
        $this->service = $service;
    }

    public function index(IndexRequest $request)
    {
        if (! empty($request->search)) {
            $testimonials = $this->service->search($request->search);

            return view('testimonial.text.search', compact('testimonials'));
        }

        $testimonials = $this->service->index($request);

        return view('testimonial.text.index', compact('testimonials'));
    }

    public function create()
    {
        return view('testimonial.text.create');
    }

    public function store(StoreTextTestimonialRequest $request)
    {
        $this->service->store($request);

        Session::flash('flash_message', 'Review create !');

        return response('OK', 200);
    }

    public function show(string $id)
    {
        $testimonial = $this->service->show($id);

        return view('testimonial.text.show', compact('testimonial'));
    }

    public function edit(string $id)
    {
        $testimonial = TestimonialText::find($id);

        return view('testimonial.text.edit', compact('testimonial'));
    }

    public function update(updateRequest $request, string $id)
    {
        $this->service->update($request, $id);

        Session::flash('flash_message', 'Review update !');

        return response('OK', 200);
    }

    public function accepted(string $id): void
    {
        $this->service->accepted($id);

        Session::flash('flash_message', 'Review accepted !');
    }

    public function declined(string $id): void
    {
        $this->service->declined($id);

        Session::flash('flash_message', 'Review declined !');
    }

    public function favorite($id, Request $request): void
    {
        $this->service->favorite($id, $request->favorite);

        Session::flash('flash_message', 'Review favorite update !');
    }

    public function destroy(deleteRequest $deleteRequest, string $id): RedirectResponse
    {
        $this->service->destroy($id);

        Session::flash('flash_message', 'Review deleted !');

        return redirect()->route('testimonials-text.index');
    }
}
