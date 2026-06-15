<?php

namespace App\Http\Controllers;

use App\Models\FaqCategory;
use Illuminate\View\View;

class FaqsController extends Controller
{
    public function index(): View
    {
        $faqCategories = FaqCategory::query()
            ->where('status', true)
            ->whereHas('faqs', fn ($q) => $q->where('status', true))
            ->with([
                'faqs' => fn ($q) => $q->where('status', true)->orderBy('order'),
            ])
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        return view('faqs', compact('faqCategories'));
    }
}
