@extends('main')

@section('assets')
@vite(['resources/css/homework.css', 'resources/js/homework.js'])
@endsection

@section('content')
<main>
        <section>
            <div class="container">
                <div class="title">
                    <a href="/" id="backBtn" title="На главную">
                        <img src="{{ asset('media/back.svg') }}" alt="Назад">
                    </a>
                    <p>Домашнее задание</p>
                </div>

                <div class="create-my-homework">
                    <a href="/homeworkNew" class="add-hw-btn">
                        <img src="{{ asset('media/plus.svg') }}" alt="plus">
                        Добавить дз
                    </a>
                </div>

                <p class="subtitle">Ближайшее домашнее задание</p>

                <div class="hw-controls">
                    <div class="hw-sort-group">
                        <span class="hw-controls-label">Сортировка:</span>
                        <div class="hw-sort-toggle">
                            <button type="button" class="hw-sort-btn active" data-sort="deadline">По дедлайну</button>
                            <button type="button" class="hw-sort-btn" data-sort="added">По добавлению</button>
                        </div>
                    </div>
                    <div class="hw-filter-group">
                        <input type="text" id="hwSearchInput" class="hw-search" placeholder="Поиск по предмету или заданию...">
                    </div>
                </div>

                <div class="my-homework"
                     id="homeworkList"
                     data-homeworks='@json($homeworks ?? [])'>
                </div>

            </div>
        </section>

        
    </main>
@endsection
