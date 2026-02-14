<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\ProductReview;
use App\Models\PostComment;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    /**
     * Apply auth middleware.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show user dashboard.
     */
    public function index()
    {
        return view('user.index');
    }

    /**
     * Show user profile.
     */
    public function profile()
    {
        $profile = auth()->user();
        return view('user.users.profile', compact('profile'));
    }

    /**
     * Update user profile.
     */
    public function profileUpdate(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found');
        }

        $data = $request->only(['name', 'email', 'phone', 'photo']); // whitelist fields
        $status = $user->fill($data)->save();

        if ($status) {
            return redirect()->back()->with('success', 'Successfully updated your profile');
        }

        return redirect()->back()->with('error', 'Please try again!');
    }

    // ======================
    // Orders
    // ======================

    public function orderIndex()
    {
        $orders = Order::where('user_id', auth()->id())
                        ->orderBy('id', 'DESC')
                        ->paginate(10);

        return view('user.order.index', compact('orders'));
    }

    public function userOrderDelete($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return redirect()->back()->with('error', 'Order not found');
        }

        if (in_array($order->status, ['process', 'delivered', 'cancel'])) {
            return redirect()->back()->with('error', 'You cannot delete this order now');
        }

        $status = $order->delete();

        if ($status) {
            return redirect()->route('user.order.index')->with('success', 'Order successfully deleted');
        }

        return redirect()->back()->with('error', 'Order could not be deleted');
    }

    public function orderShow($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return redirect()->back()->with('error', 'Order not found');
        }

        return view('user.order.show', compact('order'));
    }

    // ======================
    // Product Reviews
    // ======================

    public function productReviewIndex()
    {
        $reviews = ProductReview::getAllUserReview();
        return view('user.review.index', compact('reviews'));
    }

    public function productReviewEdit($id)
    {
        $review = ProductReview::find($id);

        if (!$review) {
            return redirect()->back()->with('error', 'Review not found');
        }

        return view('user.review.edit', compact('review'));
    }

    public function productReviewUpdate(Request $request, $id)
    {
        $review = ProductReview::find($id);

        if (!$review) {
            return redirect()->back()->with('error', 'Review not found');
        }

        $data = $request->only(['review', 'rate']); // whitelist fields
        $status = $review->fill($data)->save();

        if ($status) {
            return redirect()->route('user.productreview.index')->with('success', 'Review successfully updated');
        }

        return redirect()->back()->with('error', 'Something went wrong! Please try again.');
    }

    public function productReviewDelete($id)
    {
        $review = ProductReview::find($id);

        if (!$review) {
            return redirect()->back()->with('error', 'Review not found');
        }

        $status = $review->delete();

        if ($status) {
            return redirect()->route('user.productreview.index')->with('success', 'Successfully deleted review');
        }

        return redirect()->back()->with('error', 'Something went wrong! Try again.');
    }

    // ======================
    // Post Comments
    // ======================

    public function userComment()
    {
        $comments = PostComment::getAllUserComments();
        return view('user.comment.index', compact('comments'));
    }

    public function userCommentDelete($id)
    {
        $comment = PostComment::find($id);

        if (!$comment) {
            return redirect()->back()->with('error', 'Comment not found');
        }

        $status = $comment->delete();

        if ($status) {
            return redirect()->back()->with('success', 'Comment successfully deleted');
        }

        return redirect()->back()->with('error', 'Error occurred. Please try again');
    }

    public function userCommentEdit($id)
    {
        $comment = PostComment::find($id);

        if (!$comment) {
            return redirect()->back()->with('error', 'Comment not found');
        }

        return view('user.comment.edit', compact('comment'));
    }

    public function userCommentUpdate(Request $request, $id)
    {
        $comment = PostComment::find($id);

        if (!$comment) {
            return redirect()->back()->with('error', 'Comment not found');
        }

        $data = $request->only(['comment']); // whitelist
        $status = $comment->fill($data)->save();

        if ($status) {
            return redirect()->route('user.post-comment.index')->with('success', 'Comment successfully updated');
        }

        return redirect()->back()->with('error', 'Something went wrong! Please try again.');
    }

    // ======================
    // Password Change
    // ======================

    public function changePassword()
    {
        return view('user.layouts.userPasswordChange');
    }

    // Password change
    public function changPasswordStore(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required', 'min:6', 'confirmed'], // 'confirmed' checks new_password_confirmation
        ]);

        $user = User::find(auth()->id());

        if (!$user) {
            return redirect()->back()->with('error', 'User not found');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('user')->with('success', 'Password successfully changed');
    }
}
