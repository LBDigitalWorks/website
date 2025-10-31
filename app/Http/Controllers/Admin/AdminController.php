<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Vote;
use App\Models\VoteSite;
use App\Models\User;
use App\Models\News;
use App\Models\Coupon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'total_votes' => Vote::count(),
            'recent_orders' => Order::orderBy('created_at', 'desc')->limit(5)->get(),
            'recent_votes' => Vote::with('voteSite')->orderBy('voted_on', 'desc')->limit(5)->get(),
        ];

        return view('admin.dashboard', $stats);
    }

    /**
     * Display product management
     */
    public function products()
    {
        $products = Product::orderBy('sort_order')->orderBy('created_at', 'desc')->get();
        return view('admin.products', compact('products'));
    }

    /**
     * Store new product
     */
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:128',
            'description' => 'required|string',
            'category' => 'required|string|max:32',
            'price_cents' => 'required|integer|min:1',
            'image_url' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'featured' => 'boolean',
            'enabled' => 'boolean',
        ]);

        Product::create($request->all());

        return redirect()->route('admin.products')->with('success', 'Product created successfully!');
    }

    /**
     * Update product
     */
    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:128',
            'description' => 'required|string',
            'category' => 'required|string|max:32',
            'price_cents' => 'required|integer|min:1',
            'image_url' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'featured' => 'boolean',
            'enabled' => 'boolean',
        ]);

        $product->update($request->all());

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    /**
     * Delete product
     */
    public function deleteProduct(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Product deleted successfully!');
    }

    /**
     * Display order management
     */
    public function orders()
    {
        $orders = Order::with('coupon')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    /**
     * Display vote site management
     */
    public function voteSites()
    {
        $voteSites = VoteSite::orderBy('sort_order')->get();
        return view('admin.vote-sites', compact('voteSites'));
    }

    /**
     * Store new vote site
     */
    public function storeVoteSite(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:128',
            'url' => 'required|string|max:255',
            'callback_secret' => 'required|string|max:255',
            'cooldown_hours' => 'required|integer|min:1',
            'reward_amount' => 'nullable|integer',
            'sort_order' => 'nullable|integer',
            'enabled' => 'boolean',
        ]);

        VoteSite::create($request->all());

        return redirect()->route('admin.vote-sites')->with('success', 'Vote site created successfully!');
    }

    /**
     * Update vote site
     */
    public function updateVoteSite(Request $request, VoteSite $voteSite)
    {
        $request->validate([
            'name' => 'required|string|max:128',
            'url' => 'required|string|max:255',
            'callback_secret' => 'required|string|max:255',
            'cooldown_hours' => 'required|integer|min:1',
            'reward_amount' => 'nullable|integer',
            'sort_order' => 'nullable|integer',
            'enabled' => 'boolean',
        ]);

        $voteSite->update($request->all());

        return redirect()->route('admin.vote-sites')->with('success', 'Vote site updated successfully!');
    }

    /**
     * Delete vote site
     */
    public function deleteVoteSite(VoteSite $voteSite)
    {
        $voteSite->delete();
        return redirect()->route('admin.vote-sites')->with('success', 'Vote site deleted successfully!');
    }

    /**
     * Display user management
     */
    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.users', compact('users'));
    }

    /**
     * Update user
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'is_admin' => 'nullable|boolean',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'is_admin' => $request->boolean('is_admin'),
        ]);

        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }

    /**
     * Delete user
     */
    public function deleteUser(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')->with('error', 'You cannot delete your own account!');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully!');
    }

    /**
     * Display news management
     */
    public function news()
    {
        $news = News::orderBy('sort_order')->orderBy('created_at', 'desc')->get();
        return view('admin.news', compact('news'));
    }

    /**
     * Store new news article
     */
    public function storeNews(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image_url' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:128',
            'sort_order' => 'nullable|integer',
            'published' => 'boolean',
        ]);

        News::create([
            'title' => $request->title,
            'content' => $request->content,
            'image_url' => $request->image_url,
            'author' => $request->author ?? 'Admin',
            'sort_order' => $request->sort_order ?? 0,
            'published' => $request->has('published') ? true : false,
        ]);

        return redirect()->route('admin.news')->with('success', 'News article created successfully!');
    }

    /**
     * Update news article
     */
    public function updateNews(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image_url' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:128',
            'sort_order' => 'nullable|integer',
            'published' => 'boolean',
        ]);

        $news->update([
            'title' => $request->title,
            'content' => $request->content,
            'image_url' => $request->image_url,
            'author' => $request->author ?? 'Admin',
            'sort_order' => $request->sort_order ?? 0,
            'published' => $request->has('published') ? true : false,
        ]);

        return redirect()->route('admin.news')->with('success', 'News article updated successfully!');
    }

    /**
     * Delete news article
     */
    public function deleteNews(News $news)
    {
        $news->delete();
        return redirect()->route('admin.news')->with('success', 'News article deleted successfully!');
    }

    /**
     * Display coupon management
     */
    public function coupons()
    {
        $coupons = Coupon::orderBy('created_at', 'desc')->get();
        return view('admin.coupons', compact('coupons'));
    }

    /**
     * Store new coupon
     */
    public function storeCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'minimum_purchase' => 'nullable|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'description' => 'nullable|string',
        ]);

        Coupon::create([
            'code' => strtoupper(trim($request->code)),
            'type' => $request->type,
            'value' => $request->value,
            'max_uses' => $request->max_uses,
            'minimum_purchase' => $request->minimum_purchase,
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
            'active' => true,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.coupons')->with('success', 'Coupon created successfully!');
    }

    /**
     * Update coupon
     */
    public function updateCoupon(Request $request, Coupon $coupon)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'minimum_purchase' => 'nullable|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'active' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $coupon->update([
            'code' => strtoupper(trim($request->code)),
            'type' => $request->type,
            'value' => $request->value,
            'max_uses' => $request->max_uses,
            'minimum_purchase' => $request->minimum_purchase,
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
            'active' => $request->has('active'),
            'description' => $request->description,
        ]);

        return redirect()->route('admin.coupons')->with('success', 'Coupon updated successfully!');
    }

    /**
     * Delete coupon
     */
    public function deleteCoupon(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('admin.coupons')->with('success', 'Coupon deleted successfully!');
    }
}
