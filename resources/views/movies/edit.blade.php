@extends('layouts.app')

@section('content')
    <h1>Sửa phim: {{ $movie->title }}</h1>

    <form action="{{ route('movies.update', $movie) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('movies._form', ['movie' => $movie, 'genres' => $genres])
    </form>

    <a href="{{ route('movies.index') }}">Quay lại</a>
@endsection
