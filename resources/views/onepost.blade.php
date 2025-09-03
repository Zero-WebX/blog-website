@extends('layouts.layout')

@section('title')
    {{ $data->caption }}
@endsection

@section('caption')
    <div class="py-3 px-4 border-bottom">
        <h2 class="fw-bold">{{ $data->caption }}</h2>
    </div>
@endsection

@section('content')
<div class="container py-4">

    {{-- Изображение поста --}}
    @if(!empty($data->postimg))
    <div class="mb-4 text-center">
        <img class="img-fluid rounded shadow-sm"
             style="max-height: 350px; object-fit: cover;"
             src="{{ asset('storage/' . $data->postimg) }}"
             alt="изображение поста">
    </div>
    @endif

    {{-- Теги --}}
    <div class="mb-3">
        @foreach (explode(' ', $data->tags) as $tag)
            @if (!empty($tag))
                <span class="badge bg-warning text-dark me-1">{{ $tag }}</span>
            @endif
        @endforeach
    </div>

    {{-- Кнопки редактирования --}}
    @if(auth()->id() == $data->userid)
    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('postmodify', $data->id) }}" class="btn btn-outline-warning rounded-pill">
            ✏️ Редактировать
        </a>
        <a href="{{ route('postdelete', $data->id) }}" class="btn btn-outline-danger rounded-pill">
            🗑️ Удалить
        </a>
    </div>
    @endif

    {{-- Контент поста --}}
    <div class="mb-5">
        <p class="fs-5">{{ $data->content }}</p>
    </div>

    {{-- Комментарии --}}
    <div class="mb-4">
        <h5 class="mb-3">💬 Комментарии</h5>

        @auth
        <div class="text-end mb-3">
            <a href="#comment-form" class="btn btn-sm text-white"
               style="background-color: #6f42c1; transition: background-color 0.3s;"
               data-bs-toggle="modal"
               data-bs-target="#commentModal"
               onmouseover="this.style.backgroundColor='#8540d4'"
               onmouseout="this.style.backgroundColor='#6f42c1'">
               ➕ Добавить комментарий
            </a>
        </div>
        @endauth

        @forelse($comments as $each)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">{{ $each->name }}</h6>
                <p class="card-text">{{ \Illuminate\Support\Str::limit($each->comment, 120) }}</p>
                <div class="text-end">
                    <small class="text-muted">{{ $each->updated_at }}</small>
                </div>
            </div>
        </div>
        @empty
        <p class="text-muted">Комментариев пока нет.</p>
        @endforelse
    </div>

    {{-- Модальное окно добавления комментария --}}
    <div class="modal fade" id="commentModal" tabindex="-1" aria-labelledby="commentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-purple text-white">
                    <h5 class="modal-title">Добавить комментарий</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('newcomment-form') }}" method="POST">
                        @csrf
                        <input type="hidden" name="post_id" value="{{ $data->id }}">
                        <div class="mb-3">
                            <label for="content" class="form-label">Комментарий</label>
                            <textarea class="form-control" id="content" name="content" rows="3" required></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Отправить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection