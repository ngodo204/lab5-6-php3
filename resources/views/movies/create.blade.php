@extends('layouts.app')

@section('content')
    <h1>Thêm phim mới</h1>

    <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('movies._form', ['movie' => null, 'genres' => $genres])
    </form>

    <a href="{{ route('movies.index') }}">Quay lại</a>
@endsection
