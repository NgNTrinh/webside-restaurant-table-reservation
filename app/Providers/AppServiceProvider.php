<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;

class AppServiceProvider extends ServiceProvider
{
    public function getCategotiesProduct()
    {
        try {
            $categories = Category::orderBy('id', 'DESC')->get();
            $listCategory = [];
            Category::recursive($categories, $parents = 0, $level = 1, $listCategory);
            return $listCategory;
        } catch (\Exception $e) {
            // Trả về mảng rỗng nếu có lỗi kết nối database
            return [];
        }
    }

    public function register(): void
    {
        // Load helper functions
        require_once app_path('Helpers/RouteHelper.php');
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                $categories = $this->getCategotiesProduct();
                $view->with('categories', $categories);
            } catch (\Exception $e) {
                // Nếu có lỗi, gán mảng rỗng để tránh crash
                $view->with('categories', []);
            }
        });
    }
}
