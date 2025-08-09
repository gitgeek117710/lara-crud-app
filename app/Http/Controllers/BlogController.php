<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->paginate(10); // Paginate the results, showing 10 blogs per page
        return view('blog.index', [
            'blogs' => $blogs,
        ]);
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
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'banner_image' => 'required|image',
        ]);

        $data['user_id'] = auth()->id(); // Assuming the user is authenticated

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request->file('banner_image')->store('blog_banner_images', 'public');
        }

        Blog::create($data);
        return to_route('blog.index')->with('message', 'Blog post created successfully.');

        // Another Logic to store the blog post
        //$blogPost = new Blog();
        //$blogPost->title = $request->title;
        //$blogPost->description = $request->description;
        //$blogPost->user_id = auth()->id(); // Assuming the user is authenticated

        //if ($request->hasFile('banner_image')) {
        //    $blogPost->banner_image = $request->file('banner_image')->store('banner_images');
        //}

        //$blogPost->save();

        //return redirect()->route('blog.index')->with('success', 'Blog post created successfully.');
        //echo "<pre>";
        //print_r($request->all());
        //echo "</pre>";
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        return view('blog.show', [
            'blog' => $blog,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        // Check if the authenticated user is the owner of the blog post
        if ($blog->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('blog.edit', [
            'blog' => $blog,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        // Check if the authenticated user is the owner of the blog post
        if ($blog->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'banner_image' => 'nullable|image',
        ]);

        if ($request->hasFile('banner_image')) {
            Storage::disk('public')->delete($blog->banner_image); // Delete old image
            // Store the new image
            // Ensure you have the Storage facade imported at the top of this file
            $data['banner_image'] = $request->file('banner_image')->store('blog_banner_images', 'public');
        }

        $blog->update($data);
        return to_route('blog.show', $blog->id)->with('message', 'Blog post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        // Check if the authenticated user is the owner of the blog post
        if ($blog->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        Storage::disk('public')->delete($blog->banner_image); // Delete the banner image
        $blog->delete(); // Delete the blog post

        return to_route('blog.index')->with('message', 'Blog post deleted successfully.');
    }
}
