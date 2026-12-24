@extends('admin.layouts.base')

@section('title', 'Редактировать комментарий #' . $comment->id)

@section('content')
    <div class="mx-auto max-w-2xl rounded-lg border border-gray-200 bg-white p-5">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-lg font-semibold text-gray-900">
                Редактировать комментарий #{{ $comment->id }}
            </h1>

            <a
                href="{{ route('admin.comments.show', $comment) }}"
                class="text-sm text-primary hover:underline"
            >
                К комментарию
            </a>
        </div>

        @include('admin.comment.partials._form')
    </div>
@endsection
