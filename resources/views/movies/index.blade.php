@extends('layouts.app')

@section('content')
    <h1>Danh sách phim</h1>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <a href="{{ route('movies.create') }}">Thêm phim mới</a>

    <table border="1" cellpadding="6" cellspacing="0" style="width:100%; margin-top:10px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Poster</th>
                <th>Tiêu đề</th>
                <th>Thể loại</th>
                <th>Ngày công chiếu</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movies as $movie)
                <tr>
                    <td>{{ $movie->id }}</td>
                    <td>
                        @if($movie->poster)
                            <img src="{{ asset('storage/' . $movie->poster) }}" alt="Poster" width="80">
                        @else
                            (Không có)
                        @endif
                    </td>
                    <td>{{ $movie->title }}</td>
                    <td>{{ $movie->genre?->name }}</td>
                    <td>{{ $movie->release_date->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('movies.show', $movie) }}">Xem</a> |
                        <a href="{{ route('movies.edit', $movie) }}">Sửa</a> |
                        <form action="{{ route('movies.destroy', $movie) }}" method="POST" style="display:inline" onsubmit="return confirm('Xóa phim?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:none; border:none; color:red; cursor:pointer;">Xóa</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 10px;">
        {{ $movies->withQueryString()->links() }}
    </div>
@endsection

