<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialsController extends Controller
{
    private const PER_PAGE = 4;

    public function index(): View
    {
        $testimonials = Testimonial::query()
            ->where('status', 'active')
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->paginate(self::PER_PAGE);

        return view('testimonials', compact('testimonials'));
    }

    public function feed(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));

        $paginator = Testimonial::query()
            ->where('status', 'active')
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->paginate(self::PER_PAGE, ['*'], 'page', $page);

        $html = view('partials.testimonials-grid-items', [
            'testimonials' => $paginator,
        ])->render();

        return response()->json([
            'html' => $html,
            'has_more' => $paginator->hasMorePages(),
        ]);
    }
}