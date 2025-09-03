@extends('layouts.layout')

@auth
@else
<script>window.location.href="/login"</script>
@endauth


@section('title')
	Редактирование поста
@endsection
@section('caption')
<h2>Редактирование поста</h2>

@endsection

@section('content')
	

@endsection

@section('modifyform')
<div style="align-content: center; width: 100%; padding-top: 10px">
<form action="{{route('modifypub-form')}}" method="post" name="modifypub-form" enctype="multipart/form-data">
	@csrf
            <div class="form-group" >
                <label  for="caption">Заголовок поста:</label>
                <input  type="text" class="form-control" id="caption" name="caption" placeholder="Заголовок поста" value="{{$data->caption}}" required>
            </div>
	<!--ID поста -->
	  <input type="hidden" name="post_id" value="{{ $data->id }}">
	<!--ID поста -->
	       <div class="form-group" >
                <label  for="postimg">Изображение к посту:</label>
                <input  type="file" class="form-control" id="postimg" name="postimg" accept="image/*">
            </div>
	 <div class="form-group" >
                <label  for="tags">Теги:(вводить через пробел)</label>
                <input  type="text" class="form-control" id="tags" name="tags" value="{{$data->tags}}">
            </div>
	
	
	<div style="align-items: center; padding: 3px;"  class="d-flex justify-content-between alert bg-white b-2 p-2 m-2 h-30">
		<img  class="border rounded p-1" style="width: 100%; height: 25vh; object-fit:contain; border-style:groove"   src="{{ asset('storage/'.$data->postimg )}}" alt="изображение поста" id="preview">
	</div>
	
            
            <div class="form-group">
                <label for="content">Содержание:</label>
                <textarea type="text" class="form-control" id="content" rows="5" placeholder="Введите текст" name="content" required>{{$data->content}}</textarea>
            </div>
	        
	        <div class="form-group" >
				 <label for="perm">Кому будет виден пост:</label>
            <select name="perm" id="perm" class="form-select">
			 	   <option value = "public" @if($data->perm=='public') selected @endif>Всем</option>
				   <option value="byrequest" @if($data->perm=='byrequest') selected @endif>Только по запросу</option>
			</select>
				
            </div>
	
	
	<hr>
            <button type="submit" class="btn btn-primary  py-2" style="background-color:purple; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; transition: background-color 0.3s ease;"
        onmouseover="this.style.backgroundColor='#a64ca6'"
        onmouseout="this.style.backgroundColor='purple'" >Сохранить</button>
	    <a href="{{route('postdelete', $data->id)}}" class="btn btn-primary  py-2" style="background-color: darkred; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; transition: background-color 0.3s ease;"
		   onmouseover="this.style.backgroundColor='#F44548'"
        onmouseout="this.style.backgroundColor='darkred'" 
		   >Удалить</a>
	
        </form>
 </div>



<!--Скрипт для подставки временного изображения начало -->
<script>
document.getElementById('postimg').addEventListener("change", function(event) {
	const file = event.target.files[0];// Получаем файл
	
	if (file) {
		const reader = new FileReader();
		reader.onload = function(e){
			document.getElementById("preview").src = e.target.result;//Обновляем изображение
			
		};
		reader.readAsDataURL(file);
	}
});
</script>
<!--Скрипт для подставки временного изображения конец -->

	
 @endsection 