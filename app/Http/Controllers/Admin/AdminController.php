<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\CurlRequest;
use App\Models\AdminNotification;
use App\Models\Deposit;
use App\Models\Donation;
use App\Models\Gallery;
use App\Models\Membership;
use App\Models\Post;
use App\Models\SubscriptionPlan;
use App\Models\Tip;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserLogin;
use App\Models\Withdrawal;
use App\Rules\FileTypeValidate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Str;

class AdminController extends Controller
{

    public function dashboard()
    {
        $pageTitle = 'Dashboard';

        // User Info
        $widget['total_users'] = User::count();
        $widget['active_users'] = User::where('status', 1)->count();
        $widget['inactive_users'] = User::where('status', 0)->count();

        $tips = Tip::all();


        // user Browsing, Country, Operating Log
        $userLoginData = UserLogin::where('created_at', '>=', Carbon::now()->subDay(30))->get(['browser', 'os', 'country']);

        $chart['user_browser_counter'] = $userLoginData->groupBy('browser')->map(function ($item, $key) {
            return collect($item)->count();
        });
        $chart['user_os_counter'] = $userLoginData->groupBy('os')->map(function ($item, $key) {
            return collect($item)->count();
        });
        $chart['user_country_counter'] = $userLoginData->groupBy('country')->map(function ($item, $key) {
            return collect($item)->count();
        })->sort()->reverse()->take(5);

        $siteHistory['total_memberships'] = Membership::count();


        return view('admin.dashboard', compact('pageTitle', 'widget', 'chart', 'siteHistory', 'tips'));
    }

    public function post()
    {
        $pageTitle = 'Blog Post';
        $posts = Post::latest()->get();
        return view('admin.post.list', compact('pageTitle', 'posts'));
    }

    public function postAdd()
    {

        $pageTitle = 'Add New Post';
        return view('admin.post.add', compact('pageTitle'));

    }

    public function postEdit($id)
    {
        $post = Post::findOrFail($id);
        $pageTitle = 'Edit Post - ' . strLimit($post->title, 30);
        return view('admin.post.edit', compact('pageTitle', 'post'));
    }

    public function postESubmit(Request $request, $id)
    {

        $request->validate([
            'image_input' => ['nullable', new FileTypeValidate(['jpeg', 'jpg', 'png'])]
        ]);

        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required',
            'meta_keywords' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $data = Post::findOrFail($id);
        $data->title = $request->title;
        $data->body = $request->body;
        $data->meta_keywords = $request->meta_keywords;
        $data->meta_title = $request->meta_title;
        $data->meta_description = $request->meta_description;

        if ($request->hasFile('image_input')) {
            try {
                $datePath = date('Y') . '/' . date('m');
                $path = "assets/images/content/$datePath";
                $image = fileUploader($request->image_input, $path, getFileSize('blog'));
                $data->image = "$datePath/$image";
            } catch (\Exception $exp) {
                Log::error('Image Upload Failed: ' . $exp->getMessage());
                $notify[] = ['error', 'Couldn\'t upload the image'];
                return back()->withNotify($notify);
            }
        }

        $data->save();

        $notify[] = ['success', 'Post content updated successfully'];
        return to_route('admin.post.index')->withNotify($notify);
    }

    public function postDelete($id)
    {
        $post = Post::find($id);

        if (!$post) {
            $notify[] = ['error', 'Post not found'];
            return back()->withNotify($notify);
        }

        $post->delete();

        $notify[] = ['error', 'Post deleted successfully!'];
        return back()->withNotify($notify);

    }



    public function postSubmit(Request $request)
    {
        $request->validate([
            'image_input' => ['nullable', new FileTypeValidate(['jpeg', 'jpg', 'png'])]
        ]);

        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required',
            'meta_keywords' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $post = new Post();
        $post->title = $request->title;
        $post->slug = \Illuminate\Support\Str::slug($request->title);
        $post->body = $request->body;
        $post->meta_keywords = $request->meta_keywords;
        $post->meta_title = $request->meta_title;
        $post->meta_description = $request->meta_description;

        if ($request->hasFile('image_input')) {
            try {
                $datePath = date('Y') . '/' . date('m');
                $path = "assets/images/content/$datePath";
                $image = fileUploader($request->image_input, $path, getFileSize('blog'));
                $post->image = "$datePath/$image";
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the image'];
                return back()->withNotify($notify);
            }
        }

        $post->save();

        $notify[] = ['success', 'Post created successfully'];
        return back()->withNotify($notify);

    }


    public function subplans()
    {
        $pageTitle = 'Subscription Plan Manager ';
        $plans = SubscriptionPlan::latest()->paginate(10);
        return view('admin.subplan', compact('pageTitle', 'plans'));
    }

public function addPlan(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'duration' => 'required|in:weekly,two_weeks,monthly',
        'price' => 'required|numeric',
        'features' => 'nullable|array',
    ]);

    SubscriptionPlan::create([
        'name' => $request->name,
        'duration' => $request->duration,
        'price' => $request->price,
        'features' => json_encode($request->features),
    ]);

    $notify[] = ['success', 'Plan created successfully'];
    return back()->withNotify($notify);
}

public function updatePlan(Request $request, $id)
{
    $plan = SubscriptionPlan::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'duration' => 'required|in:weekly,two_weeks,monthly',
        'price' => 'required|numeric',
        'features' => 'nullable|array',
    ]);

    $plan->update([
        'name' => $request->name,
        'duration' => $request->duration,
        'price' => $request->price,
        'features' => json_encode($request->features),
    ]);

    $notify[] = ['success', 'Plan edited successfully'];
    return back()->withNotify($notify);
}
    public function deletePlan($id)
    {
        SubscriptionPlan::findOrFail($id)->delete();
        $notify[] = ['success', 'Plan deleted successfully!'];
        return back()->withNotify($notify);

    }


public function tips()
    {
        $tips = Tip::all();
        return view('tips.index', compact('tips'));
    }

    public function ptips(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Tip::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

$notify[] = ['success', 'Tip created successfully.'];
        return back()->withNotify($notify);
    }

    public function dtips(Tip $tip)
    {
        $tip->delete();
        $notify[] = ['success', 'Tip deleted successfully.'];
        return back()->withNotify($notify);
    }

}