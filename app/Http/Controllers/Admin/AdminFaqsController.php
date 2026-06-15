<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminFaqsController extends Controller
{
    public function index()
    {
        $faqs = Faq::with('category')->orderBy('order')->get();
        $categories = FaqCategory::orderBy('order')->get();
        return view('admin.faqs.index', compact('faqs', 'categories'));
    }

    public function categories()
    {
        $categories = FaqCategory::orderBy('order')->get();
        return view('admin.faqs.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:faq_categories',
            'description' => 'nullable|string',
            'order' => 'integer',
            'status' => 'boolean'
        ]);

        FaqCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'order' => $request->order ?? 0,
            'status' => $request->status ?? true
        ]);

        return redirect()->route('admin.faq.categories')->with('success', 'Category created successfully!');
    }

    public function updateCategory(Request $request, FaqCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:faq_categories,name,' . $category->id,
            'description' => 'nullable|string',
            'order' => 'integer',
            'status' => 'boolean'
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'order' => $request->order ?? 0,
            'status' => $request->status ?? true
        ]);

        return redirect()->route('admin.faq.categories')->with('success', 'Category updated successfully!');
    }

    public function deleteCategory(FaqCategory $category)
    {
        $category->delete();
        return redirect()->route('admin.faq.categories')->with('success', 'Category deleted successfully!');
    }

    public function storeFaq(Request $request)
    {
        $request->validate([
            'faq_category_id' => 'required|exists:faq_categories,id',
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'order' => 'integer',
            'status' => 'boolean'
        ]);

        Faq::create($request->all());

        return redirect()->route('admin.faqs')->with('success', 'FAQ created successfully!');
    }

    public function updateFaq(Request $request, Faq $faq)
    {
        $request->validate([
            'faq_category_id' => 'required|exists:faq_categories,id',
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'order' => 'integer',
            'status' => 'boolean'
        ]);

        $faq->update($request->all());

        return redirect()->route('admin.faqs')->with('success', 'FAQ updated successfully!');
    }

    public function deleteFaq(Faq $faq)
    {
        $faq->delete();
        return redirect()->route('admin.faqs')->with('success', 'FAQ deleted successfully!');
    }

    public function updateOrder(Request $request)
    {
        foreach ($request->order as $id => $order) {
            Faq::where('id', $id)->update(['order' => $order]);
        }
        return response()->json(['success' => true]);
    }
}