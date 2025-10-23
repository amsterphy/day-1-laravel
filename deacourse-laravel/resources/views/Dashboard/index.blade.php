@extends('Layout/isUser')

@section('content')
    <h3>{{ $title }}</h3>
    <form method="POST" action={{ route('dashboard_logout') }}>
        @csrf
        <input name="token" type="hidden" value="{{ $users->token }}" />
        <button>LOGOUT</button>
    </form>
    {{ session()->get('message') }}
    <hr />
    <form method="POST" action={{ route('article_add_action') }}>
        @csrf
        <input type="text" placeholder="title" name="title" />
        <input type="text" placeholder="description" name="description" />
        <input type="text" placeholder="tag" name="tag" />
        <button type="submit">ADD</button>
    </form>
    <table border="1">
        <tr>
            <th>id</th>
            <th>title</th>
            <th>description</th>
            <th>tag</th>
            <th>action</th>
        </tr>
        @foreach ($articles as $article)
            <tr>
                <td>{{ $article->id }}</td>
                <td>{{ $article->title }}</td>
                <td>{{ $article->description }}</td>
                <td>{{ $article->tag }}</td>
                <td>
                    <div>
                        <a href="{{ route('article_edit_form', ['id' => $article->id]) }}">Edit</a>
                        <form method="POST" action={{ route('article_delete_action') }}>
                            @csrf
                            <input type="hidden" name="id" value="{{ $article->id }}" />
                            <button type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
