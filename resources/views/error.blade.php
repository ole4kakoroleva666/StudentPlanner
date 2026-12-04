@extends('main')

@section('assets')
@vite(['resources/css/error.css'])
@endsection

@section('hideChrome', 'yes')

@section('content')
<main>
        <div class="error-main">

            <div class="sad">
                <p>:(</p>
            </div>

            <div class="number">
                <p>404</p>
            </div>

            <div class="error-text">
                <p>Ошибка</p>
            </div>

        </div>
    </main>
@endsection
