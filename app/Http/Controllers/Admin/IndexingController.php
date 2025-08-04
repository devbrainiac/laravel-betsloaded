<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Indexing;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class IndexingController extends Controller
{
    /**
     * Display the indexing list, add form, or edit form based on mode.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
public function index(Request $request)
{
    $this->pageTitle = 'SEO Pages';
    $mode = $request->query('mode', 'index'); // Default to index

    switch ($mode) {
        case 'add':
            $this->pageTitle = 'Add New SEO Page';
            return view('admin.indexing', ['pageTitle' => $this->pageTitle, 'mode' => $mode, 'editData' => null]);
        case 'edit':
            $id = $request->query('id');
            $editData = Indexing::findOrFail($id);
            $this->pageTitle = 'Edit SEO Page: ' . $editData->keyword;
            return view('admin.indexing', ['pageTitle' => $this->pageTitle, 'mode' => $mode, 'editData' => $editData]);
        default:
            return $this->indexingData();
    }
}

protected function indexingData($scope = null)
{
    $indexing = Indexing::query();
    if ($scope) {
        $indexing = Indexing::$scope();
    }

    if (request()->has('keyword')) {
        $indexing->where('keyword', 'like', '%' . request()->keyword . '%');
    }

    $indexing->select([
        'id',
        'keyword',
        'slug',
        'meta_keywords',
        'meta_title',
        'meta_description',
        'content',
    ])
        ->searchable(['keyword', 'slug', 'meta_keywords', 'meta_title', 'meta_description'])
        ->filterable()
        ->orderable();

    $indexing = $indexing->dynamicPaginate();

    $pageTitle = $this->pageTitle;
    $mode = 'index';
    $editData = null;
    $emptyMessage = 'No indexing entries found.';

    return view('admin.indexing', compact('pageTitle', 'indexing', 'mode', 'editData', 'emptyMessage'));
}

    /**
     * Handle form submission for both add and edit.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function handleForm(Request $request)
    {
        $action = $request->input('action');

        switch ($action) {
            case 'add':
                return $this->store($request);
            case 'edit':
                $id = $request->input('id');
                return $this->update($request, $id);
            default:
                return response()->json(['success' => false, 'message' => 'Invalid action specified.'], 422);
        }
    }

    /**
     * Store a newly created indexing entry in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:indexings,slug',
            'meta_keywords' => 'nullable|string|max:255',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string|max:500',
            'content' => 'required|string',
        ]);

        $metaKeywords = $request->meta_keywords;
        if ($metaKeywords) {
            $decoded = json_decode($metaKeywords, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $metaKeywords = implode(',', array_map(function ($item) {
                    return is_array($item) && isset($item['value']) ? trim($item['value']) : trim($item);
                }, $decoded));
            } else {
                $metaKeywords = implode(',', array_map('trim', explode(',', $metaKeywords)));
            }
        }

        Indexing::create([
            'keyword' => $request->keyword,
            'slug' => Str::slug($request->slug),
            'meta_keywords' => $metaKeywords,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'content' => $request->content,
        ]);

        return response()->json(['success' => true, 'message' => 'Indexing entry created successfully.']);
    }

    /**
     * Update the specified indexing entry in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'keyword' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:indexings,slug,' . $id,
            'meta_keywords' => 'nullable|string|max:255',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string|max:500',
            'content' => 'required|string',
        ]);

        $metaKeywords = $request->meta_keywords;
        if ($metaKeywords) {
            $decoded = json_decode($metaKeywords, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $metaKeywords = implode(',', array_map(function ($item) {
                    return is_array($item) && isset($item['value']) ? trim($item['value']) : trim($item);
                }, $decoded));
            } else {
                $metaKeywords = implode(',', array_map('trim', explode(',', $metaKeywords)));
            }
        }

        $index = Indexing::findOrFail($id);
        $index->update([
            'keyword' => $request->keyword,
            'slug' => Str::slug($request->slug),
            'meta_keywords' => $metaKeywords,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'content' => $request->content,
        ]);

        return response()->json(['success' => true, 'message' => 'Indexing entry updated successfully.']);
    }

    /**
     * Remove the specified indexing entry from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $index = Indexing::findOrFail($id);
        $index->delete();

        return response()->json(['success' => true, 'message' => 'Indexing entry deleted successfully.']);
    }
}