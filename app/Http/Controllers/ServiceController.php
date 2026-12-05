<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Public service catalog (anyone can browse). */
class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $category = $request->query('category');
        $sort = $request->query('sort', 'newest');

        $services = Service::listed()
            ->with(['provider', 'category'])
            ->when($q !== '', function ($query) use ($q) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
                $query->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('description', 'like', $like));
            })
            ->when($category, fn ($query) => $query->where('category_id', $category))
            ->when($sort === 'price_asc', fn ($query) => $query->orderBy('base_price'))
            ->when($sort === 'price_desc', fn ($query) => $query->orderByDesc('base_price'))
            ->when(! in_array($sort, ['price_asc', 'price_desc'], true), fn ($query) => $query->latest())
            ->paginate(9)
            ->withQueryString();

        return view('services.index', [
            'services' => $services,
            'categories' => ServiceCategory::where('is_active', true)->orderBy('name')->get(),
            'q' => $q, 'category' => $category, 'sort' => $sort,
        ]);
    }

    public function show(Service $service): View
    {
        abort_unless(Service::listed()->whereKey($service->id)->exists(), 404);

        return view('services.show', ['service' => $service->load(['provider.user', 'category'])]);
    }
}
