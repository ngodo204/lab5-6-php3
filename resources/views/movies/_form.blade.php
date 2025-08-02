@if($errors->any())
    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label>Tiêu đề:</label><br>
<input type="text" name="title" value="{{ old('title', $movie->title ?? '') }}" required><br><br>

<label>Poster (<=2MB):</label><br>
@if(isset($movie) && $movie->poster)
    <div>
        <img src="{{ asset('storage/' . $movie->poster) }}" width="120" alt="Existing poster">
    </div>
@endif
<input type="file" name="poster" accept="image/*"><br><br>

<label>Giới thiệu:</label><br>
<input type="text" name="intro" value="{{ old('intro', $movie->intro ?? '') }}" required><br><br>

<label>Ngày công chiếu:</label><br>
<input type="date" name="release_date" value="{{ old('release_date', isset($movie) ? $movie->release_date->format('Y-m-d') : '') }}" required><br><br>

<label>Thể loại:</label><br>
<select name="genre_id" required>
    <option value="">-- Chọn thể loại --</option>
    @foreach($genres as $genre)
        <option value="{{ $genre->id }}"
            @if(old('genre_id', $movie->genre_id ?? '') == $genre->id) selected @endif>
            {{ $genre->name }}
        </option>
    @endforeach
</select><br><br>

<button type="submit">Lưu</button>
