@extends('layouts/main')

@section('header-title')
    Контакты
@endsection

@section('content')

    @if($errors -> any())
        <div class="block__error">
            <ul>
                @foreach($errors->all() as $err)
                    <li>
                        {{$err}}
                    </li>
                @endforeach
            </ul>
        </div>

    @endif

    <h1>Контакты</h1>
    <form class="form__message" action="/contact" method="post">
        @csrf
        <label for="name">Имя</label>
        <input type="text" name="name" placeholder="Введите имя" id="name" value="{{old('name')}}">

        <label for="email">email</label>
        <input type="email" name="email" placeholder="Введите email" id="email" value="{{old('email')}}">

        <label for="subject">Тема</label>
        <input type="text" name="subject" placeholder="Введите Тему" id="subject" value="{{old('subject')}}">

        <label for="message">сообщение</label>
        <textarea name="message" id="message" placeholder="введите сообщение">
            {{old('message')}}</textarea>

        <button type="submit">отправить</button>
    </form>
@endsection
