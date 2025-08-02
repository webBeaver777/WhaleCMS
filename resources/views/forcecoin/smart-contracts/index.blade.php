@extends('layouts.app', [
  'class' => 'forcecoin-smart-contracts-page',
  'classPage' => 'forcecoin-smart-contracts-page',
  'activePage' => 'forcecoin.smart-contracts-page.index',
  'title' => __('Force coin Smart Contracts'),
  'menuParent' => 'forcecoin-smart-contracts',
  'breadcrumbs' => 'forcecoin-smart-contracts'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <h1>Smart contract</h1>
            @include('forcecoin.smart-contracts.partials.create-modal')
            @include('forcecoin.smart-contracts.partials.update-modal')
            @if($smartContracts->count() > 0)
                <table class="table">
                    <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th>Contract Code</th>
                        <th>Title</th>
                        <th class="text-right">Edit\Delete</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($smartContracts as $item)
                        <tr>
                            <td class="text-center">{{$item->id}}</td>
                            <td>{{$item->contract}}</td>
                            <td>{{$item->title}}</td>
                            <td class="td-actions text-right d-flex justify-content-end">
                                <button type="button" rel="tooltip"
                                        class="btn btn-success btn-sm btn-icon mr-1 show-smart-contracts"
                                        data-toggle="modal"
                                        data-target="#updateSmartContractModal"
                                        smart-contract-id="{{ $item->id }}"
                                >
                                    <i class="tim-icons icon-settings"></i>
                                </button>
                                <form method="POST" action="{{ route('forcecoin.smart-contracts.destroy', $item->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" rel="tooltip" class="btn btn-danger btn-sm btn-icon"
                                            onclick="return confirm('{{ __("Are you sure you want to delete this smart-contract?") }}');">
                                        <i class="tim-icons icon-simple-remove"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @else
                <h4 class="d-flex justify-content-center">Записи отсутствуют</h4>
            @endif
            <div class="d-flex justify-content-center">{{ $smartContracts->links() }}</div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            setTimeout(function () {
                $(".alert").remove();
            }, 2500);

            $('form').submit(function () {
                $(this).find('button[type="submit"]').prop('disabled', true);
            });
        });
    </script>
@endpush
