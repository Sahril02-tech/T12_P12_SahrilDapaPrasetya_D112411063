<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

class PostsController extends Controller
{
    /**
     * READ ALL POSTS (Materi Modul)
     * Admin: semua post | Editor: hanya post miliknya | Reader: 403
     */
    public function index(Request $request)
    {
        if (Gate::denies('read-post')) {
            return response()->json([
                'success' => false,
                'status'  => 403,
                'message' => 'You are unauthorized'
            ], 403);
        }

        if (Auth::user()->role == 'admin') {
            $posts = Post::orderBy("id", "DESC")->paginate(2)->toArray();
        } else {
            $posts = Post::where(['user_id' => Auth::user()->id])
                         ->orderBy("id", "DESC")
                         ->paginate(2)
                         ->toArray();
        }

        $response = [
            "total_count" => $posts["total"],
            "limit"       => $posts["per_page"],
            "pagination"  => [
                "next_page"    => $posts["next_page_url"],
                "current_page" => $posts["current_page"]
            ],
            "data" => $posts["data"],
        ];

        return response()->json($response, 200);
    }

    /**
     * TANTANGAN 1: CREATE POST (Admin & Editor)
     */
    public function store(Request $request)
    {
        if (Gate::denies('create-post')) {
            return response()->json([
                'success' => false,
                'status'  => 403,
                'message' => 'You are unauthorized'
            ], 403);
        }

        $input = $request->all();

        $validationRules = [
            'title'   => 'required|min:5',
            'content' => 'required|min:10',
            'status'  => 'required|in:draft,published',
        ];

        $validator = Validator::make($input, $validationRules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $post = new Post;
        $post->title   = $request->input('title');
        $post->content = $request->input('content');
        $post->status  = $request->input('status');
        $post->user_id = Auth::user()->id;

        if ($request->hasFile('image')) {
            $cleanTitle = preg_replace('/[^A-Za-z0-9\-]/', '_', $request->input('title'));
            $imageName  = Auth::user()->id . '_' . time() . '_' . $cleanTitle;

            $request->file('image')->move(storage_path('uploads/image_post'), $imageName);
            $post->image = $imageName;
        }

        $post->save();

        return response()->json($post, 200);
    }

    /**
     * TANTANGAN 2: READ DETAIL POST
     * Admin: semua post | Editor: hanya post miliknya | Reader: 403
     */
    public function show($id)
    {
        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        if (Gate::denies('show-post', $post)) {
            return response()->json([
                'success' => false,
                'status'  => 403,
                'message' => 'You are unauthorized'
            ], 403);
        }

        return response()->json($post, 200);
    }

    /**
     * UPDATE POST (Materi Modul)
     * Admin: semua post | Editor: hanya post miliknya | Reader: 403
     */
    public function update(Request $request, $id)
    {
        $input = $request->all();
        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        if (Gate::denies('update-post', $post)) {
            return response()->json([
                'success' => false,
                'status'  => 403,
                'message' => 'You are unauthorized'
            ], 403);
        }

        $validationRules = [
            'title'   => 'required|min:5',
            'content' => 'required|min:10',
            'status'  => 'required|in:draft,published',
        ];

        $validator = Validator::make($input, $validationRules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $post->fill($input);

        if ($request->hasFile('image')) {
            $cleanTitle = preg_replace('/[^A-Za-z0-9\-]/', '_', $request->input('title'));
            $imageName  = Auth::user()->id . '_' . time() . '_' . $cleanTitle;

            if ($post->image) {
                $oldImagePath = storage_path('uploads/image_post') . '/' . $post->image;
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $request->file('image')->move(storage_path('uploads/image_post'), $imageName);
            $post->image = $imageName;
        }

        $post->save();

        return response()->json($post, 200);
    }

    /**
     * TANTANGAN 3: DELETE POST
     * Admin: semua post | Editor: hanya post miliknya | Reader: 403
     */
    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        if (Gate::denies('delete-post', $post)) {
            return response()->json([
                'success' => false,
                'status'  => 403,
                'message' => 'You are unauthorized'
            ], 403);
        }

        $post->delete();

        return response()->json([
            'message'  => 'Deleted successfully',
            'post_id'  => $id
        ], 200);
    }

        /**
     * GET /post/image/{imageName}
     * Tantangan 2: Menampilkan gambar dari post
     */
    public function image($imageName)
    {
        $imagePath = storage_path('uploads/image_post') . '/' . $imageName;

        if (file_exists($imagePath)) {
            $file = file_get_contents($imagePath);
            return response($file, 200)->header('Content-Type', 'image/jpeg');
        }

        return response()->json([
            "message" => "Image not found"
        ], 404);
    }
}