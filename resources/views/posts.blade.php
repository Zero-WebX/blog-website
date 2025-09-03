@extends('layouts.layout')

@section('title')
	Посты
@endsection

@section('caption')
<h2 style="padding-left: 15px;  padding-top: 15px">Посты</h2>

@endsection



@section('content')
<div>
	
<!--<div class="m-3 d-flex">
    <input type="text" id="tagFilter" class="form-control me-2" placeholder="Введите теги через пробел">
    <button class="btn btn-primary" onclick="filterPosts()">Поиск</button>
</div>-->
	
	
	
<form id="filterForm" class="d-flex m-3">
   <input type="text" name="tags" id="tagInput" class="form-control me-2" placeholder="Введите теги" value="{{ request('tags') }}">
    <button type="submit" class="btn btn-primary">Поиск</button>
</form>

<div class="container">
    <div class="row" id="postContainer">
        @include('partials.postlist', ['data' => $data])
    </div>
</div>
	
	<div class="d-flex justify-content-between my-4">
    @if ($data->onFirstPage())
        <button class="btn btn-outline-secondary disabled">
            ← Назад
        </button>
    @else
        <a href="{{ $data->previousPageUrl() }}" class="btn btn-outline-purple">
            ← Назад
        </a>
    @endif

    @if ($data->hasMorePages())
        <a href="{{ $data->nextPageUrl() }}" class="btn btn-outline-purple ms-auto">
            Вперёд →
        </a>
    @else
        <button class="btn btn-outline-secondary disabled ms-auto">
            Вперёд →
        </button>
    @endif
</div>
	


</div>	


@endsection

@section('scripts')
<script>
function filterPosts() {
    const input = document.getElementById('tagFilter');
    if (!input) return;

    const tagsToFilter = input.value.trim().toLowerCase().split(' ').filter(tag => tag !== '');

    document.querySelectorAll('.post-block').forEach(post => {
        const tagElements = post.querySelectorAll('.badge');
        const postTags = Array.from(tagElements).map(el => el.textContent.toLowerCase());

        const matches = tagsToFilter.every(tag => postTags.includes(tag));

        // Используем Bootstrap-класс d-none
        if (matches || tagsToFilter.length === 0) {
            post.classList.remove('d-none');
        } else {
            post.classList.add('d-none');
        }
    });
}
</script>
<script>
function clearTagInput() {
    const input = document.getElementById('tagInput');
    input.value = '';
    document.getElementById('filterForm').submit();
}
</script>



@endsection