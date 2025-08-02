{{-- resources/views/FAQ/items/translations.blade.php --}}
@extends('layouts.app', [
    'class' => 'faq-page',
    'activePage' => 'faq.items.translations',
    'title' => __('Question Translations'),
    'menuParent' => 'faq'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Question Translations</h4>
                </div>
                <div class="card-body">
                    @include('alerts.faq-success')
                    @include('alerts.faq-error')

                    <!-- Навигация -->
                    <div class="d-flex mb-3">
                        @foreach($locales as $locale)
                            <button type="button"
                                    class="btn {{ $loop->first ? 'btn-primary' : 'btn-outline-primary' }} me-2 language-selector"
                                    data-language="{{ $locale }}">
                                {{ \App\Enum\Locale::from($locale)->name }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Формы для каждого языка -->
                    @foreach($locales as $locale)
                        <div class="language-form" id="form-{{ $locale }}" style="{{ !$loop->first ? 'display: none;' : '' }}">
                            <form action="{{ route('faq.items.translations.update', $faqItem) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="language" value="{{ $locale }}">

                                <div class="form-group">
                                    <label>Question ({{ \App\Enum\Locale::from($locale)->name }})</label>
                                    <input type="text"
                                           name="question"
                                           class="form-control @error('question') is-invalid @enderror"
                                           value="{{ $faqItem->getQuestion($locale) }}"
                                        {{ $locale === 'en' ? 'required' : '' }}>
                                    @error('question')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Answer ({{ \App\Enum\Locale::from($locale)->name }})</label>
                                    <textarea name="answer"
                                              class="form-control @error('answer') is-invalid @enderror"
                                              rows="4"
                                          {{ $locale === 'en' ? 'required' : '' }}>{{ $faqItem->getAnswer($locale) }}</textarea>
                                    @error('answer')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary mr-2">
                                    Save {{ \App\Enum\Locale::from($locale)->name }}
                                </button>
                                <a href="{{ route('faq.sections.items.index', $faqItem->section_id) }}"
                                   class="btn btn-secondary">Back</a>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // Обработчик клика по кнопкам языков
            $('.language-selector').click(function() {
                const selectedLanguage = $(this).data('language');

                // Переключаем активную кнопку
                $('.language-selector').removeClass('btn-primary').addClass('btn-outline-primary');
                $(this).removeClass('btn-outline-primary').addClass('btn-primary');

                // Показываем нужную форму
                $('.language-form').hide();
                $(`#form-${selectedLanguage}`).show();

                // Сохраняем выбранный язык
                localStorage.setItem('selectedLanguage', selectedLanguage);
            });

            // Восстанавливаем выбранный язык при загрузке страницы
            const savedLanguage = localStorage.getItem('selectedLanguage');
            if (savedLanguage) {
                $(`.language-selector[data-language="${savedLanguage}"]`).click();
            }

            // Очистка алертов
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 3000);
        });
    </script>
@endpush

@push('css')
    <style>
        .language-selector {
            margin-right: 10px;
        }

        .language-selector:last-child {
            margin-right: 0;
        }
    </style>
@endpush
