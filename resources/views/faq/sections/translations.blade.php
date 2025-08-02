@extends('layouts.app', [
    'class' => 'faq-page',
    'activePage' => 'faq.sections.translations',
    'title' => __('Section Translations'),
    'menuParent' => 'faq'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Section Translations</h4>
                </div>
                <div class="card-body">
                    @include('alerts.faq-success')
                    @include('alerts.faq-error')

                    <!-- Навигация по языкам -->
                    <div class="d-flex mb-3">
                        @foreach($locales as $locale)
                            <button type="button"
                                    class="btn {{ $loop->first ? 'btn-primary' : 'btn-outline-primary' }} mr-2 language-selector"
                                    data-language="{{ $locale }}">
                                {{ \App\Enum\Locale::from($locale)->name }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Формы для каждого языка -->
                    @foreach($locales as $locale)
                        <div class="language-form" id="form-{{ $locale }}"
                             style="{{ !$loop->first ? 'display: none;' : '' }}">
                            <form action="{{ route('faq.sections.translations.update', $faqSection) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="language" value="{{ $locale }}">

                                <div class="form-group">
                                    <label>Section Name ({{ \App\Enum\Locale::from($locale)->name }})</label>
                                    <input type="text"
                                           name="section"
                                           class="form-control @error('section') is-invalid @enderror"
                                           value="{{ $faqSection->getSection($locale) }}"
                                            {{ $locale === 'en' ? 'required' : '' }}>
                                    @error('section')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary mr-2">
                                        Save {{ \App\Enum\Locale::from($locale)->name }}
                                    </button>
                                    <a href="{{ route('faq.sections.index') }}" class="btn btn-secondary">Back</a>
                                </div>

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
        $(document).ready(function () {
            // Обработчик клика по кнопкам языков
            $('.language-selector').click(function () {
                const selectedLanguage = $(this).data('language');

                // Переключаем активную кнопку
                $('.language-selector').removeClass('btn-primary').addClass('btn-outline-primary');
                $(this).removeClass('btn-outline-primary').addClass('btn-primary');

                // Показываем нужную форму
                $('.language-form').hide();
                $(`#form-${selectedLanguage}`).show();
            });

            // Сохраняем выбранный язык
            localStorage.setItem('selectedLanguage', selectedLanguage);
        });
    </script>
@endpush