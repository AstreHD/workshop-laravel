@extends('layout.app')

@section('content')
    <h1>Livres</h1>

    <a href="{{route('books.create')}}"></a>

    <table class="table">
        <thead>
            @if($books->isEmpty())
                <tr>
                    <td colspan="3">Aucun livre à commander.</td>
                </tr>
            @else
                <tr>
                    <th scope="col">Titre</th>
                    <th scope="col">Pages</th>
                    <th scope="col">Quantité</th>
                </tr>
            @endif
        </thead>
        <tbody>

            @foreach($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->pages }}</td>
                <td>{{ $book->quantity }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $books->links() }}
    
@endsection