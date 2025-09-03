@extends('layouts.layout')

@auth
@else
<script>window.location.href="/login"</script>
@endauth


@section('title')
	Новый пост
@endsection
@section('caption')


@endsection

@section('content')
	

@endsection

@section('newpubform')
<div style="align-content: center; width: 100%; padding-top: 10px">
	<h5>Новый пост</h5>
<form action="{{route('newpub-form')}}" method="post" name="newpub-form" enctype="multipart/form-data">
	@csrf
            <div class="form-group" >
                <label  for="caption">Заголовок поста:</label>
                <input  type="text" class="form-control" id="caption" name="caption" placeholder="Заголовок поста" required>
            </div>
	
	       <div class="form-group" >
                <label  for="postimg">Изображение к посту:</label>
                <input  type="file" class="form-control" id="postimg" name="postimg" accept="image/*">
            </div>
	      
	    <div class="form-group" >
                <label  for="tags">Теги:(вводить через пробел)</label>
                <input  type="text" class="form-control" id="tags" name="tags" placeholder="коучинг программирование отдых" >
            </div>
	
            
            <div class="form-group">
                <label for="content">Содержание:</label>
                <textarea type="text" class="form-control" id="content" rows="5" placeholder="Введите текст" name="content" required></textarea>
            </div>
	        
	        <div class="form-group" >
				 <label for="perm">Кому будет виден пост:</label>
               <select name="perm" id="perm" class="form-select">
				   <option value = "public">Всем</option>
				   <option value="byrequest">Только по запросу</option>
				</select>
            </div>
	
	
	<hr>
            <button type="submit" class="btn btn-primary  py-2" style="background-color: purple; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; transition: background-color 0.3s ease;"
        onmouseover="this.style.backgroundColor='#a64ca6'"
        onmouseout="this.style.backgroundColor='purple'" >Опубликовать</button>
        </form>
 </div>
	
 @endsection 