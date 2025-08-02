@extends('layouts.app', [
    'class' => 'acl-page',
    'classPage' => 'acl-page',
    'activePage' => 'acl.edit',
    'title' => __('Редактировать роль'),
    'menuParent' => 'roles',
    'breadcrumbs' => 'acl / edit'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-6">
                                    <h4 class="card-title">{{ __('Редактирование прав для роли:') }} {{ $userRole->name }}</h4>
                                </div>
                                <div class="col-6 text-right">
                                    <a href="{{ route('user.role.index') }}" class="btn btn-sm btn-primary">
                                        {{ __('Вернуться к списку') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="permissions-table">
                                    <thead>
                                    <tr>
                                        <th class="text-left" style="width: 250px;">{{ __('Раздел') }}</th>
                                        <th class="text-center">{{ __('Просмотр') }}</th>
                                        <th class="text-center">{{ __('Создание') }}</th>
                                        <th class="text-center">{{ __('Редактирование') }}</th>
                                        <th class="text-center">{{ __('Удаление') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php
                                        $menuStructure = [
                                            ['name' => 'Посты', 'group' => 'post', 'key' => 'post'],
                                            ['name' => 'Аватары', 'group' => 'avatar', 'key' => 'avatar'],
                                            ['name' => 'Категории', 'group' => 'category', 'key' => 'categoryList'],
                                            ['name' => 'Конкурсы', 'group' => 'contest', 'key' => 'contest'],
                                            ['name' => 'Статистика', 'group' => 'variable', 'key' => 'variable'],
                                            ['name' => 'Уведомления', 'group' => 'notification', 'key' => 'notificationList'],
                                            ['name' => 'Контент', 'group' => 'content', 'key' => 'content'],
                                            ['name' => 'Отзывы', 'group' => 'testimonial', 'key' => 'testimonial'],
                                            ['name' => 'Администраторы', 'group' => 'admin', 'key' => 'admin'],
                                            ['name' => 'FAQ', 'group' => 'faq', 'key' => 'faq']
                                        ];
                                    @endphp

                                    @foreach($menuStructure as $menuItem)
                                        <tr class="permission-row">
                                            <td class="text-left font-weight-bold">
                                                {{ $menuItem['name'] }}
                                            </td>
                                            @foreach(['view', 'store', 'edit', 'delete'] as $action)
                                                <td class="text-center">
                                                    @if(isset($aclMap[$menuItem['group']][$menuItem['key']]['crud'][$action]))
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox"
                                                                       class="form-check-input permission-checkbox"
                                                                       data-group="{{ $menuItem['group'] }}"
                                                                       data-name="{{ $menuItem['key'] }}"
                                                                       data-type="crud"
                                                                       data-action="{{ $action }}"
                                                                        {{ $aclMap[$menuItem['group']][$menuItem['key']]['crud'][$action] ? 'checked' : '' }}
                                                                        {{ $userRole->name === 'SuperAdmin' ? 'checked disabled' : '' }}>
                                                                <span class="form-check-sign"></span>
                                                            </label>
                                                        </div>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            // Обработка изменения чекбоксов
            $('.permission-checkbox').change(function () {
                const checkbox = $(this);
                const data = {
                    group: checkbox.data('group'),
                    name: checkbox.data('name'),
                    type: checkbox.data('type'),
                    action: checkbox.data('action'),
                    isEnable: checkbox.prop('checked') ? 1 : 0,
                    _token: $('meta[name="csrf-token"]').attr('content')
                };

                $.ajax({
                    url: '{{ route('acl.update', ['userRole' => $userRole->id]) }}',
                    method: 'POST',
                    data: data,
                    success: function(response) {
                        toastr.success('Права успешно обновлены');
                    },
                    error: function(xhr) {
                        checkbox.prop('checked', !checkbox.prop('checked'));
                        toastr.error('Произошла ошибка при обновлении прав');
                    }
                });
            });
        });
    </script>

    <style>
        #permissions-table {
            background-color: transparent;
        }

        .permission-row {
            background-color: transparent !important;
        }

        .form-check {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
        }

        .permission-checkbox:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Сохраняем темный фон при активном состоянии */
        .permission-row:hover,
        .permission-row:active,
        .permission-row:focus {
            background-color: transparent !important;
        }

        /* Стили для чекбоксов */
        .form-check-input:checked ~ .form-check-sign::after {
            color: #e14eca;
        }
    </style>
@endpush