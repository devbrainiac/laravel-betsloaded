<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AdsController extends Controller
{
    public function new()
    {
        $pageTitle = 'Ads New';
        return view('admin.ads.new', compact('pageTitle'));
    }

    public function add(Request $request)
    {
        $adType = $request->input('ad_type'); // Determine if it's a link or image ad

        if ($adType === 'image') {
            // Validation for image-based ad
            $validator = Validator::make($request->all(), [
                'ads_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'ads_position' => 'required|string|max:255',
                'website_url' => 'nullable|url|max:255',
                'contract_expiry' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                $notify[] = ['error', 'Validation failed: ' . $validator->errors()->first()];
                return back()->withNotify($notify);
            }

            // Determine the file configuration key based on ad position
            $fileConfigKey = 'blog'; // Default fallback
            $targetWidth = 1200; // Default from blog
            $targetHeight = 660; // Default from blog
            if ($request->input('ads_position') === 'Header') {
                $fileConfigKey = 'header';
                $targetWidth = 510;
                $targetHeight = 144;
            } elseif ($request->input('ads_position') === 'Footer Sticky') {
                $fileConfigKey = 'footerSticky';
                $targetWidth = 680;
                $targetHeight = 60;
            } elseif ($request->input('ads_position') === 'Below View More Prediction Button') {
                $fileConfigKey = 'belowViewMore';
                $targetWidth = 300;
                $targetHeight = 250;
            } elseif ($request->input('ads_position') === 'Above Free Punter Picks') {
                $fileConfigKey = 'aboveFreePunterPicks';
                $targetWidth = 510;
                $targetHeight = 144;
            }

            // Get the size using getFileSize
            $size = getFileSize($fileConfigKey);

            // Create a new ad instance
            $ad = new Ad();
            $ad->ads_position = $request->input('ads_position');
            $ad->website_url = $request->input('website_url');
            $ad->contract_expiry = $request->input('contract_expiry');
            $ad->type = 'image'; // Set ad type

            // Handle image upload using custom fileUploader
            if ($request->hasFile('ads_image')) {
                try {
                    // Validate image dimensions
                    $imageSize = getimagesize($request->file('ads_image'));
                    $width = $imageSize[0];
                    $height = $imageSize[1];

                    $datePath = date('Y') . '/' . date('m');
                    $path = "assets/images/content/$datePath";
                    $image = fileUploader($request->ads_image, $path);
                    $ad->image_path = "$datePath/$image";
                } catch (\Exception $exp) {
                    Log::error('Image Upload Failed: ' . $exp->getMessage());
                    $notify[] = ['error', 'Couldn\'t upload the image'];
                    return back()->withNotify($notify);
                }
            } else {
                $notify[] = ['error', 'No image provided'];
                return back()->withNotify($notify);
            }
        } else {
            // Validation for link-based ad
            $validator = Validator::make($request->all(), [
                'website_url' => 'required|url|max:255',
                'anchor_text' => 'nullable|string|max:255',
                'contract_expiry' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                $notify[] = ['error', 'Validation failed: ' . $validator->errors()->first()];
                return back()->withNotify($notify);
            }

            // Create a new ad instance for link-based ad
            $ad = new Ad();
            $ad->website_url = $request->input('website_url');
            $ad->anchor_text = $request->input('anchor_text');
            $ad->contract_expiry = $request->input('contract_expiry');
            $ad->ads_position = $request->input('ads_position_link');
            $ad->type = 'link'; // Set ad type
        }

        // Save the ad to the database
        $ad->save();

        $notify[] = ['success', 'Ad added successfully!'];
        return redirect()->route('admin.ads.new')->withNotify($notify);
    }
    
public function manage()
{
    $this->pageTitle = 'Manage Ads';
    return $this->adData();
}

protected function adData($scope = null)
{
    $ads = Ad::query();

    if ($scope) {
        $ads = Ad::$scope();
    }

    if (request()->has('type')) {
        $ads->where('type', request()->type);
    }

    // ✅ Filter by contract_status: active or inactive
    if (request()->has('filter.contract_status')) {
        $status = request('filter.contract_status');
        if ($status === 'active') {
            $ads->where(function ($q) {
                $q->whereNull('contract_expiry')
                  ->orWhere('contract_expiry', '>', now());
            });
        } elseif ($status === 'inactive') {
            $ads->whereNotNull('contract_expiry')
                ->where('contract_expiry', '<=', now());
        }
    }

    $ads->select([
        'ads.id',
        'ads.type',
        'ads.ads_position',
        'ads.image_path',
        'ads.website_url',
        'ads.anchor_text',
        'ads.contract_expiry',
    ])
        ->searchable(['type', 'ads_position', 'website_url', 'anchor_text', 'contract_expiry'])
        ->filterable()
        ->orderable();

    $ads = $ads->dynamicPaginate();

    $pageTitle = $this->pageTitle;
    return view('admin.ads.manage', compact('pageTitle', 'ads'));
}


public function updateStatus(Request $request)
{
    $request->validate([
        'ad_id' => 'required|exists:ads,id',
        'action' => 'required|in:expire,delete',
    ]);

    $ad = Ad::findOrFail($request->input('ad_id'));
    $notify = [];

    try {
        if ($request->input('action') === 'expire') {
            $ad->contract_expiry = now()->subDay();
            $ad->save();
            $notify[] = ['success', 'Ad marked as expired successfully!'];
        } elseif ($request->input('action') === 'delete') {
            if ($ad->type === 'image' && $ad->image_path) {
                $imagePath = public_path("assets/images/content/{$ad->image_path}");
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            $ad->delete();
            $notify[] = ['success', 'Ad deleted successfully!'];
        }
    } catch (\Exception $exp) {
        \Log::error('Ad Update Failed: ' . $exp->getMessage());
        $notify[] = ['error', 'An error occurred while updating the ad'];
    }

    return redirect()->route('admin.ads.manage')->withNotify($notify);
}

    
}