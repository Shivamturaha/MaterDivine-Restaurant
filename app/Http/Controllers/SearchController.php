<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\Category;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $maxPrice = $request->get('max_price');
        $categorySlug = $request->get('category');
        
        $results = [
            'menu_items' => [],
            'categories' => [],
            'trending' => [],
        ];
        
        if (strlen($query) < 1 && !$maxPrice && !$categorySlug) {
            return response()->json($results);
        }
        
        // Search Menu Items
        $menuQuery = MenuItem::where('is_active', true)->with('category');
        
        if ($query) {
            $menuQuery->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            });
        }
        
        if ($maxPrice) {
            $menuQuery->where('price', '<=', $maxPrice);
        }
        
        if ($categorySlug) {
            $menuQuery->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }
        
        $results['menu_items'] = $menuQuery->take(10)->get()->map(function($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'description' => $item->description,
                'price' => $item->price,
                'image' => $item->image,
                'category' => $item->category ? $item->category->name : null,
                'is_featured' => $item->is_featured,
            ];
        });
        
        // Search Categories
        if ($query) {
            $results['categories'] = Category::where('is_active', true)
                ->where('name', 'like', "%{$query}%")
                ->take(5)
                ->get()
                ->map(function($cat) {
                    return [
                        'id' => $cat->id,
                        'name' => $cat->name,
                        'slug' => $cat->slug,
                    ];
                });
        }
        
        // Trending/Featured Items
        if (!$query && !$maxPrice && !$categorySlug) {
            $results['trending'] = MenuItem::where('is_active', true)
                ->where('is_featured', true)
                ->with('category')
                ->take(6)
                ->get()
                ->map(function($item) {
                    return [
                        'id' => $item->id,
                        'name' => $item->name,
                        'price' => $item->price,
                        'image' => $item->image,
                        'category' => $item->category ? $item->category->name : null,
                    ];
                });
        }
        
        return response()->json($results);
    }
    
    public function suggestions()
    {
        // Get popular categories and trending items for initial display
        $categories = Category::where('is_active', true)->take(6)->get(['id', 'name', 'slug']);
        $trending = MenuItem::where('is_active', true)
            ->where('is_featured', true)
            ->with('category')
            ->take(4)
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'price' => $item->price,
                    'image' => $item->image,
                    'category' => $item->category ? $item->category->name : null,
                ];
            });
            
        return response()->json([
            'categories' => $categories,
            'trending' => $trending,
        ]);
    }
}
