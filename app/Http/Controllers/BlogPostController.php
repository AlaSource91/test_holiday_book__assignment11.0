<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlogPostRequest;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogPostController extends Controller
{


    /**
     * Get the authenticated user.
     *
     * @return User
     */
    private function user(): User
    {
        return Auth::user();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::check() && $this->user()->isAdmin()) {
            // Admin sees all posts
            $posts = BlogPost::with('user')->latest()->paginate(10);
        } elseif (Auth::check()) {
            // Logged-in users see: all their own posts + published posts from others
            $posts = BlogPost::with('user')
                ->where(function($query) {
                    $query->where('user_id', $this->user()->id)
                          ->orWhere('status', 'published');
                })
                ->latest()
                ->paginate(10);
        } else {
            // Guests see only published posts
            $posts = BlogPost::where('status', 'published')->with('user')->latest()->paginate(10);
        }
        return view('blog.index', compact('posts'));
    }

    /**
     * Display the user's posts in a table.
     */
    public function myPosts()
    {
        if ($this->user()->isAdmin()) {
            // Admin can see all posts
            $posts = BlogPost::with('user')->latest()->get();
        } else {
            // Regular users see only their posts
            $posts = BlogPost::where('user_id', $this->user()->id)->with('user')->latest()->get();
        }
        return view('blog.my-posts', compact('posts'));
    }

    /**
     * Update the status of a blog post (admin only).
     */
    public function updateStatus(Request $request, BlogPost $post)
    {
        if (!$this->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'status' => 'required|in:pending,published,rejected',
        ]);

        $post->update(['status' => $request->status]);

        return back()->with('success', 'Post status updated successfully!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBlogPostRequest $request)
    {
        $validated = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blog-images', 'public');
            $validated['image'] = $imagePath;
        }

        // Create blog post with user_id
        $post = BlogPost::create([
            ...$validated,
            'user_id' => $this->user()->id,
        ]);

        return redirect()->route('blog.show', $post)
            ->with('success', 'Blog post created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(BlogPost $post)
    {
        $post->load('user');
        return view('blog.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogPost $post)
    {
        // Check if user owns the post or is admin
        if ($post->user_id !== $this->user()->id && !$this->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        // Regular users can only edit pending or rejected posts
        if (!$this->user()->isAdmin() && !in_array($post->status, ['pending', 'rejected'])) {
            abort(403, 'You cannot edit a published post. Please contact an administrator.');
        }

        return view('blog.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBlogPostRequest $request, BlogPost $post)
    {
        // Check if user owns the post or is admin
        if ($post->user_id !== $this->user()->id && !$this->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        // Regular users can only update pending or rejected posts
        if (!$this->user()->isAdmin() && !in_array($post->status, ['pending', 'rejected'])) {
            abort(403, 'You cannot update a published post. Please contact an administrator.');
        }

        $validated = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $imagePath = $request->file('image')->store('blog-images', 'public');
            $validated['image'] = $imagePath;
        }

        $post->update($validated);

        return redirect()->route('blog.show', $post)
            ->with('success', 'Blog post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogPost $post)
    {
        // Check if user owns the post or is admin
        if ($post->user_id !== $this->user()->id && !$this->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        // Regular users can only delete pending or rejected posts
        if (!$this->user()->isAdmin() && !in_array($post->status, ['pending', 'rejected'])) {
            abort(403, 'You cannot delete a published post. Please contact an administrator.');
        }

        // Delete image
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('blog.index')
            ->with('success', 'Blog post deleted successfully!');
    }
}
