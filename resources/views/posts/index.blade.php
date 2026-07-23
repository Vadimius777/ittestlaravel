@extends('layouts/main')

@section('header-title')
    Посты сайта
@endsection

@section('content')
    <h1>Посты сайта</h1>
    <div class="block__cards">
    @foreach($posts as $el)

            <div class="cards">
                <p>{{$el->title}}</p>
                <p>{{$el->anons}}</p>
                <p>{{$el->text}}</p>
            </div>
    @endforeach
    </div>
    @include('includes.aside')
@endsection

