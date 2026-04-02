<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Requests\Post\CreatePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Services\Post\PostService;

class PostController extends Controller
{
    public function __construct(protected PostService $service)
    {
       // throw new \Exception('Not implemented');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //$posts = $this->service->getAll();
        $posts = $this->service->getAll($request->only('status'));
        return view('posts.index',compact('posts')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.form',['post'=>new Post()]);
    }

    /**
     * Store a newly created resource in storage.
    */
                        //(Request $request)                   
    public function store(CreatePostRequest $request)
    {
        /*
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft, published',
        ]);
        */
        //validar que la imagen viene
        //almacenarla en el storage
        //generar un path/nombre
/*
        Post::create([
            'title' => $request->input('title'),
            //'featured'=> $request->input('featured'),
            'content'=> $request->input('content'),
            'status'=> $request->input('status'),
        ]);
*/        
        $this->service->create($request->validated());
        return redirect()->route('posts.index')->with('message', 'Post creado exitosamente!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {   //$post
        $post = $this->service->find($id);
        return view('posts.form',compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());
        return redirect()->route('posts.index')->with('message','Post actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->service->delete($id);
        return redirect()->route('posts.index')->with('message','Post Eliminado exitosamente');
    }
}
