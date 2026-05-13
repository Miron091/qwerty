<?php

namespace App\Http\Controllers;
use App\Policies\PostPolicy;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Services\PostService;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PostController extends Controller
{
   private PostService $postService;
    //реализация Dependency Injection
    public function __construct(PostService $postService){
        $this->postService = $postService;
    }

    public function index()
    {
//        $this->authorize('viewAny', Post::class);
        $posts = $this->postService->getAllPosts();
        return View::make('posts.index', ['posts' => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create',Post::class);
        return View::make('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePostRequest $request)
    {
        $this->authorize('create',Post::class);
       $validated = $request->validated();//произведение валидации данных

        $this->postService->createPost($validated);

       return Redirect::route('posts.index')->with('success', 'Пост успешно создан');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $this->authorize('viewAny',Post::class);
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $post = $this->postService->getPostById($id);
        $this->authorize('update', $post);
        return View::make('posts.edit', ['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePostRequest $request, $id)
    {
        $post = $this->postService->getPostById($id);
        $this->authorize('update', $post);
        $validated = $request->validated();
        $this->postService->updatePost($post, $validated);
        return Redirect::route('posts.index')->with('success', 'Пост успешно обновлён');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return Redirect::route('posts.index')->with('success', 'Пост успешно удалён');
    }
}
