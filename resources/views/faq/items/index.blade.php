@extends('layouts.app', [
    'class' => 'faq-page',
    'activePage' => 'faq.sections.items.index',
    'title' => __('FAQ Questions'),
    'menuParent' => 'faq'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <h4 class="card-title mb-0">Questions - {{ $section->getSection('en') }}</h4>
                                    <p class="text-muted mb-0">Total questions: {{ $items->count() }}</p>
                                </div>
                                <div class="col-6 text-right">
                                    <button type="button" class="btn btn-info btn-sm mr-2" id="save-order">
                                        <i class="tim-icons icon-bullet-list-67"></i> Update Order
                                    </button>
                                    <a href="{{ route('faq.sections.items.create', $section) }}"
                                       class="btn btn-primary btn-sm">
                                        <i class="tim-icons icon-simple-add"></i> Add Question
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            @include('alerts.faq-success')
                            @include('alerts.faq-error')

                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Question (EN)</th>
                                        <th>Answer (EN)</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($items as $item)
                                        <tr>
                                            <td style="width: 100px;">
                                                <input type="number"
                                                       class="form-control sort-order"
                                                       value="{{ $item->sort_order }}"
                                                       data-id="{{ $item->id }}"
                                                       min="0">
                                            </td>
                                            <td>{{ $item->getQuestion('en') }}</td>
                                            <td>{{ $item->getAnswer('en') }}</td>
                                            <td class="td-actions text-right">
                                                <a href="{{ route('faq.items.translations', $item) }}"
                                                   class="btn btn-info btn-link"
                                                   title="Edit Translations">
                                                    <i class="tim-icons icon-globe-2"></i>
                                                </a>

                                                <form action="{{ route('faq.items.destroy', $item) }}"
                                                      method="POST"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-danger btn-link"
                                                            title="Delete Question"
                                                            onclick="return confirm('Are you sure you want to delete this question?')">
                                                        <i class="tim-icons icon-simple-remove"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">No questions found</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="text-left mt-3">
                        <a href="{{ route('faq.sections.index') }}" class="btn btn-primary btn">
                            <i class="tim-icons icon-minimal-left"></i> Back to Sections
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            $('#save-order').click(function () {
                const btn = $(this);
                const originalHtml = btn.html();

                // Показываем индикатор загрузки
                btn.html('<i class="tim-icons icon-refresh-01 spinner"></i> Updating...');
                btn.prop('disabled', true);

                const items = [];
                $('.sort-order').each(function () {
                    items.push({
                        id: $(this).data('id'),
                        sort_order: parseInt($(this).val()) || 0
                    });
                });

                $.ajax({
                    url: '{{ route("faq.items.updateOrder") }}',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    data: {
                        items: items
                    },
                    success: function (response) {
                        if (response.success) {
                            // Показываем уведомление об успехе
                            showNotification('success', response.message);
                            // Перезагружаем страницу через 1 секунду
                            setTimeout(() => window.location.reload(), 1000);
                        }
                    },
                    error: function (xhr) {
                        const message = xhr.responseJSON?.message || 'Failed to update order';
                        showNotification('danger', message);
                    },
                    complete: function () {
                        // Возвращаем кнопку в исходное состояние
                        btn.html(originalHtml);
                        btn.prop('disabled', false);
                    }
                });
            });

            // Функция для показа уведомлений
            function showNotification(type, message) {
                if (type === 'success') {
                    $.notify({
                        icon: "tim-icons icon-check-2",
                        message: message
                    }, {
                        type: type,
                        timer: 3000,
                        placement: {
                            from: 'top',
                            align: 'right'
                        }
                    });
                } else {
                    $.notify({
                        icon: "tim-icons icon-alert-circle-exc",
                        message: message
                    }, {
                        type: type,
                        timer: 3000,
                        placement: {
                            from: 'top',
                            align: 'right'
                        }
                    });
                }
            }
        });
    </script>
@endpush

@push('css')
    <style>
        .sort-order {
            width: 80px !important;
        }

        .spinner {
            display: inline-block;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
    </style>
@endpush
