@extends('layouts.app')

@section('content')
    <h1>{{ $movie->title }}</h1>

    @if($movie->poster)
        <div>
            <img src="{{ asset('storage/' . $movie->poster) }}" width="200" alt="Poster">
        </div>
    @endif

    <p><strong>Giới thiệu:</strong> {{ $movie->intro }}</p>
    <p><strong>Thể loại:</strong> {{ $movie->genre?->name }}</p>
    <p><strong>Ngày công chiếu:</strong> {{ $movie->release_date->format('Y-m-d') }}</p>

    <a href="{{ route('movies.edit', $movie) }}">Sửa</a> |
    <a href="{{ route('movies.index') }}">Quay lại danh sách</a>
@endsection
