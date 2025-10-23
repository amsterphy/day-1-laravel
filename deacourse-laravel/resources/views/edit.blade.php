@extends('Layout/isUser')

@section('content')
    <div>
        <h3>EDIT PAGE</h3>
        <form method="POST" action={{ route('article_edit_action') }}>
            @csrf
            <input type="hidden" name="id" value="{{ $article->id }}" />
            <input type="text" name="title" placeholder="title" value="{{ $article->title }}" />
            <input type="text" name="description" placeholder="description" value="{{ $article->description }}" />
            <input type="text" name="tag" placeholder="tag" value="{{ $article->tag }}" />
            <button type="submit">Edit Artikel</button>
        </form>
        <br />
        <a href="{{ route('dashboard_index') }}">← Kembali</a>
    </div>
@endsection
