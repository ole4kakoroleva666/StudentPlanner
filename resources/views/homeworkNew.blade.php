@extends('main')

@section('assets')
@vite(['resources/css/homeworkNew.css', 'resources/js/homeworkNew.js'])
@endsection

@section('content')
<main>
        <section>
            <div class="container">
                <div class="title">
                    <a href="/homework" id="backBtn" title="Назад к списку ДЗ">
                        <img src="{{ asset('media/back.svg') }}" alt="Назад">
                    </a>
                    <p>Добавить домашнее задание</p>
                </div>

                <div class="create-homework-card">
                    <form id="newHomeworkForm"
                          data-store-url="{{ route('homework.store') }}"
                          data-subjects='@json($subjects ?? [])'>
                        <div class="create-homework">

                            <div class="one-section">
                                <label for="hwSubjectInput">Предмет</label>
                                <div class="new-homework-input">
                                    <input type="text" id="hwSubjectInput" placeholder="Например, Математика" required>
                                </div>
                            </div>

                            <div class="one-section">
                                <label for="hwTextInput">Задание</label>
                                <div class="new-homework-input">
                                    <input type="text" id="hwTextInput" placeholder="Что нужно сделать..." required>
                                </div>
                            </div>

                            <div class="one-section">
                                <label for="hwDeadlineInput">Срок сдачи</label>
                                <div class="new-homework-input date-input-wrapper">
                                    <input type="text" id="hwDeadlineInput" placeholder="ДД.ММ.ГГ" maxlength="8" autocomplete="off">
                                    <input type="date" id="hwDatePicker" class="date-picker-native" tabindex="-1">
                                    <img src="{{ asset('media/calendar.svg') }}" alt="calendar" id="calendarIcon" title="Выбрать дату в календаре">
                                </div>
                            </div>
                        </div>

                        <div class="upload-file">
                            <span class="upload-file-text">Прикрепить файл:</span>
                            <div class="upload-file-input">
                                <input type="file" id="hwFileInput" class="file-input-hidden">
                                <label for="hwFileInput" class="upload-file-button">
                                    <img src="{{ asset('media/file.svg') }}" alt="upload">
                                    <span id="fileNameLabel">Выбрать файл</span>
                                </label>
                            </div>
                        </div>

                        <div class="create-button">
                            <button type="submit" id="addHwSubmitBtn" class="add-task-button">
                                Сохранить домашнее задание
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </section>

        
    </main>
@endsection
