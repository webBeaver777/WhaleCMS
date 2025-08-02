@extends('layouts.app', [
'class' => 'statistics-page',
'classPage' => 'statistics-page',
'activePage' => 'statistics.index',
'title' => __('Статистика'),
'menuParent' => 'statistics',
'breadcrumbs' => 'statistic'
])

<div class="modal fade" id="ticketModal" tabindex="-1" role="dialog" aria-labelledby="ticketModalLabel"
     aria-hidden="true" style="display: none">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content card direct-chat direct-chat-primary">
            <div class="card-header">
                <h3 class="card-title" id="ticketModalLabel">Переписка по тикету</h3>
                <button id="cboxClose" type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <div class="scroll">
                    <!-- Здесь будут отображаться сообщения -->
                </div>
            </div>
        </div>
    </div>
</div>
@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <a href="{{ route('reports.tickets') }}"
                       class="btn btn-sm btn-primary">{{ __('Вернуться к списку') }}</a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-5">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title bordered-title">
                                <h3>Статистика по пользователю {{  $user->name }}</h3>
                                <form id="period-form" action="javascript:void(0);">
                                    <div class="period-select">
                                        <label for="period-select" class="col-form-label label-period">За
                                            период:</label>
                                        <div class="form-group">
                                            <select id="period-select" class="selectpicker" name="period"
                                                    data-size="7" data-style="btn btn-primary"
                                                    title="{{ __('Выбрать') }}">
                                                <option value="day" {{ $period === 'day' ? 'selected' : '' }}>День
                                                </option>
                                                <option value="week" {{ $period === 'week' ? 'selected' : '' }}>Неделя
                                                </option>
                                                <option value="month" {{ $period === 'month' ? 'selected' : '' }}>
                                                    Месяц
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-12 col-form-label label-period">В промежутке:</label>
                                        <div class="form-group col-md-3 col-sm-6 col-12">
                                            <label for="start_date" class="col-form-label p-0">От</label>
                                            <input type="text" id="start_date" class="form-control" name="start_date"
                                                   data-provide="datepicker" autocomplete="off">
                                        </div>
                                        <div class="form-group col-md-3 col-sm-6 col-12">
                                            <label for="end_date" class="col-form-label p-0">До</label>
                                            <input type="text" id="end_date" class="form-control" name="end_date"
                                                   data-provide="datepicker" autocomplete="off">
                                        </div>
                                    </div>
                                </form>
                                <p id="ticket-count" class="ticket-count"></p>
                            </div>
                        </div>
                        <div class="card-body table-full-width">
                            <div class="table-responsive">
                                <table class="table tablesorter" id="color-table">
                                    <thead class="text-primary">
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div id="pagination" class="d-flex justify-content-center period-pagination">

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function () {
            var ticketId = null; // Переменная для хранения ID тикета

            $('#ticketModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                ticketId = button.data('ticket-id');
                // Загрузка сообщений для указанного тикета
                loadMessages(ticketId);
            });

            function loadMessages(ticketId) {
                var modal = $('#ticketModal');
                var scrollContainer = modal.find('.scroll');

                scrollContainer.empty();

                $.ajax({
                    url: "{{ route('ticket.showMessages', ['ticket' => ':ticketId']) }}".replace(':ticketId', ticketId),
                    method: "GET",
                    success: function (response) {
                        var messages = response.data;
                        // Отображение сообщений
                        messages.forEach(function (message) {
                            var messageElement = generateMessageElement(message);
                            scrollContainer.append(messageElement);
                        });

                        scrollContainer.animate({scrollTop: scrollContainer.prop("scrollHeight")}, 1);
                    }
                });
            }

            function generateMessageElement(message) {
                let {created_at: date, message: text, author: {name, avatar}} = message;

                let messageElement = $('<div>').addClass('msg-single');
                messageElement.addClass('d-flex').addClass('align-items-center');

                let textAndName = $('<div>').addClass('pl-2').addClass('mw-100');
                let spanName = $('<span>').addClass('name').html(name);
                let spanDate = $('<span>').addClass('date').html(' (' + date + ')');
                let divDateName = $('<div>').addClass('date-name');
                let divText = $('<p>').addClass('msg').html(text);

                let divImg = $('<div>').addClass('author-img');
                let img = $('<img>').attr('src', avatar).attr('width', '30').addClass('img1');
                divDateName.append(spanName).append(spanDate);
                textAndName.append(divDateName).append(divText);
                divImg.append(img);
                messageElement.append(divImg).append(textAndName);

                return messageElement;
            }
        });
    </script>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            var startDate = $('#start_date');
            var endDate = $('#end_date');
            var periodSelect = $('#period-select');
            startDate.datepicker({
                dateFormat: 'yy-mm-dd', // Формат даты
                autoclose: true, // Автоматическое закрытие календаря после выбора даты
                clearBtn: true, // Кнопка очистки выбранной даты
                maxViewMode: 3, // Максимальный режим представления календаря (до месяца)
                startDate: '-3m', // Максимальная дата - 3 месяца назад
                endDate: '+3y', // Максимальная дата - 3 года вперед
            }).on('change', function (e) {
                var startVal = startDate.val().replace(/\//g, '-');
                var form = $('#period-form');
                form.find(startDate).val(startVal + ' 00:00:00');
                updatePeriodSelect();
            });
            endDate.datepicker({
                dateFormat: 'yy-mm-dd', // Формат даты
                autoclose: true, // Автоматическое закрытие календаря после выбора даты
                clearBtn: true, // Кнопка очистки выбранной даты
                maxViewMode: 3, // Максимальный режим представления календаря (до месяца)
                startDate: '-3m', // Максимальная дата - 3 месяца назад
                endDate: '+3y', // Максимальная дата - 3 года вперед
            }).on('change', function (e) {
                updatePeriodSelect();
                var form = $('#period-form');
                var endVal = endDate.val().replace(/\//g, '-');
                form.find(endDate).val(endVal + ' 23:59:59');
            });

            function updatePeriodSelect() {
                var selectedPeriod = periodSelect.val();
                if (startDate.val() || endDate.val()) {
                    selectedPeriod = 'custom';
                }
                periodSelect.val(selectedPeriod);
            }

            function updateData(page = 1) {
                var period = $('#period-select').val();
                var startDate = $('#start_date').val();
                var endDate = $('#end_date').val();

                $.ajax({
                    url: "{{ route('user.statistic.ajax', ['user' => $user->id]) }}",
                    method: "GET",
                    data: {
                        period: period,
                        start_date: startDate,
                        end_date: endDate,
                        page: page,
                    },
                    success: function (response) {
                        $('#ticket-count').text('Обработано тикетов: ' + response.responsesCount);

                        var tableBody = $('#color-table tbody');
                        tableBody.empty();
                        if (response.tickets && response.tickets.data.length > 0) {
                            response.tickets.data.forEach(function (ticket) {
                                var createdDate = moment(ticket.created_at).format("YYYY-MM-DD HH:mm:ss");
                                var updatedDate = moment(ticket.updated_at).format("YYYY-MM-DD HH:mm:ss");
                                var row = $('<tr>');
                                row.append('<td>' + ticket.id + '</td>');
                                var ticketLink = $('<a>')
                                    .attr('href', '#')
                                    .attr('data-toggle', 'modal')
                                    .attr('data-target', '#ticketModal')
                                    .attr('data-ticket-id', ticket.id)
                                    .attr('data-admin-id', ticket.admin_id)
                                    .text(ticket.custom_topic || ticket.title_en);

                                var td = $('<td>').append(ticketLink);
                                row.append(td);
                                row.append('<td>' + createdDate + '</td>');
                                row.append('<td>' + updatedDate + '</td>');
                                tableBody.append(row);
                            });
                        } else {
                            var row = $('<tr>');
                            row.append('<td colspan="4">За этот период данные отсутствуют</td>');
                            tableBody.append(row);
                        }
                        paginateTable(response.pagination.current_page, response.pagination.last_page);
                    }
                });
            }
            function paginateTable(currentPage, lastPage) {
                var paginationElement = $('#pagination');
                paginationElement.empty();

                if (currentPage > 1) {
                    var prevButton = $('<button class="btn btn-info">')
                        .text('Предыдущая страница')
                        .click(function () {
                            updateData(currentPage - 1);
                        });
                    paginationElement.append(prevButton);
                }

                if (currentPage < lastPage) {
                    var nextButton = $('<button class="btn btn-info">')
                        .text('Следующая страница')
                        .click(function () {
                            updateData(currentPage + 1);
                        });
                    paginationElement.append(nextButton);
                }
            }

            $(document).on('click', '#pagination button', function () {
                var page = $(this).data('page');
                if (page) {
                    updateData(page);
                }
            });

            $('#start_date, #end_date').on('change', function () {
                updateData();
            });

            $('#period-select').on('change', function() {
                startDate.val('');
                endDate.val('');
                updateData();
            });
            updateData();
        });
    </script>
@endpush
