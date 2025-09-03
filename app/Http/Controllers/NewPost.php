<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use App\Http\Requests\NewPostRequest;
use App\Models\posts;
use App\Models\users;
use App\Models\comments;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\DB;


class NewPost extends Controller
{
// Новый пост
	public function newpost(NewPostRequest $req){
		$user = Auth::user();
		$userid =$user->id;
		/// Валидация в laravel встроенная
		$post = posts::create([
			'userid' =>$userid,
			'caption' => $req->caption,
			'content' => $req->content,
			'tags' => mb_strtolower($req->tags),
			
			'perm'=> $req->perm
			]);
	//Проверка есть ли изображение
		if ($req->hasFile('postimg')){
			$extension = $req -> file('postimg')-> getClientOriginalExtension();
			///Создание имя файла
			$filename = $post->id. '.'.$extension;
			/////Сохранение в паку
			
//			try {
//    $req->file('postimg')->move(storage_path('app/public/postimages'), $filename);
//    \Log::info('Файл успешно сохранён', ['filename' => $filename]);
//} catch (\Exception $e) {
//    \Log::error('Ошибка при сохранении файла', ['message' => $e->getMessage()]);
//    dd('Ошибка при сохранении файла:', $e->getMessage());
//}
			
			//////
		$path =$req->file('postimg')->storeAs('public/postimages', $filename);
			
			
			rename(
    storage_path('app/public/postimages/' . $filename),
    public_path('storage/postimages/' . $filename)
);
			
			
			
		/// Сохранение пути в таблице
			
			$post-> update(['postimg'=> 'postimages/'.$filename]);
			return	redirect()->route('myposts')->with('success', 'Ваш пост опубликован!');
			
			
			
		}
		else{
			
			$post-> update(['postimg'=> 'postimages/'.'default.png']);
			return	redirect()->route('myposts')->with('success', 'Ваш пост опубликован!');}
		
		
	
		 
	}
	// Мои посты
	public function myposts()
{
    $user = Auth::user();
    $userid = $user->id;

    $feed = DB::table('posts')
        ->leftJoin('subscribers', function ($join) use ($userid) {
            $join->on('subscribers.hosterid', '=', 'posts.userid')
                 ->where('subscribers.subscriberid', '=', $userid);
        })
        ->leftJoin('usersrequests', function ($join) use ($userid) {
            $join->on('usersrequests.hosterid', '=', 'posts.userid')
                 ->where('usersrequests.senderid', '=', $userid);
        })
        ->join('users', 'users.id', '=', 'posts.userid')
        ->where(function ($query) {
            $query->whereNotNull('subscribers.subscriberid') // ты подписан
                  ->orWhere('usersrequests.hosterack', '=', 1); // тебе дали доступ
        })
        ->select('posts.*', 'users.name')
        ->orderBy('posts.updated_at', 'desc') // 🔥 Сортировка по обновлению
        ->paginate(6);

    return view('myposts', ['data' => $feed]);
}
	// Все посты 
	
public function index(Request $request){
    $data = Post::paginate(6);

    if ($request->ajax()) {
        return view('partials.ajaxresponse', compact('data'));
    }

    return view('posts', compact('data'));
}	
	
	
	public function allpublicposts(Request $request){
    $myid = auth()->id();

    $query = DB::table('posts')
        ->join('users', 'users.id', '=', 'posts.userid')
        ->leftJoin('usersrequests', function ($join) use ($myid) {
            $join->on('usersrequests.hosterid', '=', 'posts.userid')
                 ->where('usersrequests.senderid', '=', $myid)
                 ->where('usersrequests.hosterack', '=', 1);
        })
        ->select('posts.*', 'users.name')
        ->where(function ($query) {
            $query->where('posts.perm', '=', 'public')
                  ->orWhere(function ($subquery) {
                      $subquery->where('posts.perm', '=', 'byrequest')
                               ->whereNotNull('usersrequests.id');
                  });
        })
        ->orderBy('posts.updated_at', 'desc');

    if ($request->filled('tags')) {
        $tags = explode(' ', strtolower($request->input('tags')));
        $query->where(function ($q) use ($tags) {
            foreach ($tags as $tag) {
                $q->where('posts.tags', 'like', "%$tag%");
            }
        });
    }

    $data = $query->paginate(6)->withQueryString();

    if ($request->ajax()) {
        return view('partials.postlist', ['data' => $data])->render();
    }

    return view('posts', ['data' => $data]);
}
	
	public function onepostshow($id){
		
		
		$post = new posts();
		
		
		$postcomments = DB::table('Comments')
			-> join('users', 'users.id', '=', 'Comments.userid')
			-> select('Comments.*','users.name')
			-> where('Comments.IdPost', '=',$id)
			-> orderby('Comments.updated_at', 'desc')
			-> get();
		
		
		
		
		
		
		//return view('myposts', ['data'=>$post-> where ('userid','=',$userid)->get()]); 
		return view('onepost', ['data'=>$post->find($id), 'comments'=>$postcomments]);
	
		 
	}
	
	public function onepostmodifyshow($id){
			
		$post = new posts();
		
		
		
		//return view('myposts', ['data'=>$post-> where ('userid','=',$userid)->get()]); 
		return view('postmodify', ['data'=>$post->find($id)]);
	
		 
	}
	public function onepostdelete($id){
	
		
		$post = new posts();
 $posts = DB::table('posts')
			
			-> select('posts.*')
			-> where('posts.id', '=',$id)	
			-> delete();	
		
		//return view('myposts', ['data'=>$post-> where ('userid','=',$userid)->get()]); 
		return	redirect()->route('myposts')->with('success', 'Ваш пост удален!');}
	
	public function onepostmodifysave(NewPostRequest $req){
		
		$user = Auth::user();
		$userid =$user->id;
		/// Валидация в laravel встроенная
		
		$idpost = $req->post_id;
		$post = posts::find($idpost);
		
			$post->userid =$userid;
			$post->caption = $req->caption;
			$post->content = $req->content;
			$post->tags = mb_strtolower($req->tags);
			
			$post->perm=$req->perm;
		
	//Проверка есть ли изображение
		if ($req->hasFile('postimg')){
			$extension = $req -> file('postimg')-> getClientOriginalExtension();
			///Создание имя файла
			$filename = $post->id. '.'.$extension;
			/////Сохранение в паку
			$path =$req->file('postimg')->storeAs('public/postimages', $filename);
			
		/// Сохранение пути в таблице
			
			$post-> update(['postimg'=> 'postimages/'.$filename]);
			
			rename(
    storage_path('app/public/postimages/' . $filename),
    public_path('storage/postimages/' . $filename)
);
			
			
			return	redirect()->route('myposts')->with('success', 'Ваш пост опубликован!');
			
			
			
		}
		else{
			
			$post-> update(['postimg'=> 'postimages/'.'default.png']);
			return	redirect()->route('myposts')->with('success', 'Ваш пост опубликован!');}
	}
	
		 
	
}
