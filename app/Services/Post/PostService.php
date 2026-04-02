<?php
namespace App\Services\Post;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Post;

class PostService{
    
    public function getAll(array $filters = []):LengthAwarePaginator{ 
        $query = Post::latest();
        if(!empty($filters['status'])){
           $query->where('status',$filters['status']); 
        }
        return $query->paginate(Post::PAGINATE);
    }
    /*
    public function getAll():LengthAwarePaginator{ 
        $query = Post::latest();

        return $query->paginate(Post::PAGINATE);
    }
    */
    public function find(int $id): Post{
        return Post::findOrFail($id);
    }

    //Request $request
    public function create(array $data):Post{
        /*return Post::create([
            'title' => $request->input('title'),
            //'featured'=> $request->input('featured'),
            'content'=> $request->input('content'),
            'status'=> $request->input('status'),
        ]);
        */
        return Post::create($data);
    }
    
    public function update(int $id, array $data):bool{
        return Post::where('id',$id)->update($data);
    }
    
    public function delete(int $id):bool{
        return Post::where('id',$id)->delete();
    } 
}