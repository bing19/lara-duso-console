<?php

namespace App\Http\Controllers;

use App\Comment;
use App\Product;
use DB;
use Illuminate\Http\Request;

class ReviewsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'breadcrumbs', 'settings']);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));
        $status = $request->input('status', 'all');

        $reviews = Comment::query()
            ->from('comments')
            ->leftJoin('products', 'products.link', '=', 'comments.link')
            ->leftJoin('products_translations', function ($join) {
                $join->on('products.id', '=', 'products_translations.product_id')
                    ->where('products_translations.lang', '=', app()->getLocale());
            })
            ->where('comments.created_for', 'product')
            ->when($status === 'pending', function ($query) {
                $query->where('comments.is_active', 0);
            })
            ->when($status === 'published', function ($query) {
                $query->where('comments.is_active', 1);
            })
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($query) use ($like) {
                    $query->where('products_translations.title', 'like', $like)
                        ->orWhere('comments.link', 'like', $like)
                        ->orWhere('comments.user_name', 'like', $like)
                        ->orWhere('comments.user_email', 'like', $like)
                        ->orWhere('comments.message', 'like', $like);
                });
            })
            ->select([
                'comments.*',
                'products.id as product_id',
                'products_translations.title as product_title',
            ])
            ->orderBy('comments.created_at', 'desc')
            ->orderBy('comments.id', 'desc')
            ->paginate(15)
            ->appends($request->query());

        return view('reviews.index', [
            'reviews' => $reviews,
            'search' => $search,
            'status' => $status,
            'title' => 'Отзывы',
        ]);
    }

    public function create()
    {
        return view('reviews.create', [
            'products' => $this->productsForSelect(),
            'title' => 'Добавить отзыв',
        ]);
    }

    public function store(Request $request)
    {
        $this->normalizeReviewFields($request);
        $this->prepareProductId($request);
        $this->validateReview($request);

        $product = Product::findOrFail($request->input('product_id'));
        $now = now();

        DB::transaction(function () use ($request, $product, $now) {
            $review = new Comment;
            $review->created_for = 'product';
            $review->parent_id = 0;
            $review->by_user_id = auth()->id();
            $review->user_name = $request->input('user_name');
            $review->user_email = $request->input('user_email');
            $review->message = $request->input('message');
            $review->link = $product->link;
            $review->is_active = $this->isChecked($request->input('is_active')) ? 1 : 0;
            $review->stars = (int) $request->input('stars');
            $review->created_at = $now;
            $review->updated_at = $now;
            $review->save();

            Comment::recalculateProductRating($review->link);
        });

        return redirect('/products/reviews')->with([
            'message' => 'Отзыв добавлен.',
            'type' => 'alert-success',
        ]);
    }

    public function edit($id)
    {
        $review = $this->productReview($id);

        return view('reviews.edit', [
            'review' => $review,
            'products' => $this->productsForSelect(),
            'title' => 'Редактирование отзыва',
        ]);
    }

    public function update(Request $request, $id)
    {
        $review = $this->productReview($id);
        $oldLink = $review->link;

        $this->normalizeReviewFields($request);
        $this->prepareProductId($request);
        $this->validateReview($request);
        $product = Product::findOrFail($request->input('product_id'));
        $now = now();

        DB::transaction(function () use ($request, $review, $product, $oldLink, $now) {
            $review->user_name = $request->input('user_name');
            $review->user_email = $request->input('user_email');
            $review->message = $request->input('message');
            $review->link = $product->link;
            $review->is_active = $this->isChecked($request->input('is_active')) ? 1 : 0;
            $review->stars = (int) $request->input('stars');
            $review->updated_at = $now;
            $review->save();

            Comment::recalculateProductRating($oldLink);
            if ($oldLink !== $review->link) {
                Comment::recalculateProductRating($review->link);
            }
        });

        return redirect('/products/reviews')->with([
            'message' => 'Отзыв обновлён.',
            'type' => 'alert-success',
        ]);
    }

    public function approve($id)
    {
        $review = $this->productReview($id);

        DB::transaction(function () use ($review) {
            $review->is_active = 1;
            $review->updated_at = now();
            $review->save();

            Comment::recalculateProductRating($review->link);
        });

        return redirect('/products/reviews')->with([
            'message' => 'Отзыв опубликован.',
            'type' => 'alert-success',
        ]);
    }

    public function destroy($id)
    {
        $review = $this->productReview($id);
        $link = $review->link;

        DB::transaction(function () use ($review, $link) {
            $review->delete();
            Comment::recalculateProductRating($link);
        });

        return redirect('/products/reviews')->with([
            'message' => 'Отзыв удалён.',
            'type' => 'alert-success',
        ]);
    }

    public function mass(Request $request)
    {
        $action = $request->input('action');
        $ids = array_values(array_filter((array) $request->input('selected', []), 'is_numeric'));

        if (!in_array($action, ['publish', 'delete'], true) || empty($ids)) {
            return redirect('/products/reviews')->with([
                'message' => 'Выберите отзывы и действие.',
                'type' => 'alert-warning',
            ]);
        }

        $reviews = Comment::query()
            ->where('created_for', 'product')
            ->whereIn('id', $ids)
            ->get();
        $links = $reviews->pluck('link')->filter()->unique()->values()->all();

        DB::transaction(function () use ($action, $ids, $links) {
            $query = Comment::query()
                ->where('created_for', 'product')
                ->whereIn('id', $ids);

            if ($action === 'publish') {
                $query->update([
                    'is_active' => 1,
                    'updated_at' => now(),
                ]);
            } else {
                $query->delete();
            }

            foreach ($links as $link) {
                Comment::recalculateProductRating($link);
            }
        });

        return redirect('/products/reviews')->with([
            'message' => $action === 'publish' ? 'Отзывы опубликованы.' : 'Отзывы удалены.',
            'type' => 'alert-success',
        ]);
    }

    private function productReview($id)
    {
        return Comment::query()
            ->where('created_for', 'product')
            ->findOrFail($id);
    }

    private function prepareProductId(Request $request)
    {
        $productId = $request->input('product_id');

        if (!$productId) {
            $link = $request->input('product_link', $request->input('link', $request->input('product')));
            if ($link) {
                $productId = Product::where('link', $link)->value('id');
            }
        }

        $request->merge(['product_id' => $productId]);
    }

    private function normalizeReviewFields(Request $request)
    {
        $request->merge([
            'user_name' => $request->input('user_name', $request->input('name')),
            'user_email' => $request->input('user_email', $request->input('email')),
            'message' => $request->input('message', $request->input('text')),
        ]);
    }

    private function validateReview(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'user_name' => 'nullable|string|max:55',
            'user_email' => 'nullable|email|max:125',
            'message' => 'nullable|string|max:1255',
            'stars' => 'required|integer|between:1,5',
        ]);
    }

    private function isChecked($value)
    {
        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    private function productsForSelect()
    {
        return DB::table('products')
            ->leftJoin('products_translations', function ($join) {
                $join->on('products.id', '=', 'products_translations.product_id')
                    ->where('products_translations.lang', '=', app()->getLocale());
            })
            ->whereNotNull('products.link')
            ->select([
                'products.id',
                'products.link',
                DB::raw('COALESCE(products_translations.title, products.link) as title'),
            ])
            ->orderBy('title')
            ->get();
    }
}
