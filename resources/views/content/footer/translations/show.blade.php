@extends('layouts.app', [
  'activePage' => 'footer.index',
  'menuParent' => 'footer',
  'breadcrumbs' => 'footer'
])

@section('content')
    <div class="content">
        @if(Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
        @endif
        <h1>{{ $footer->name }} Language</h1>
        @include('content.footer.translations.create-translations-fields', ['id' => $footer->id])
        @include('content.footer.translations.edit-translations-fields')
        <div class="row">
            <div class="col-12">
                @if($footer->icon)
                    <div class="d-flex justify-content-center">
                        <img src="{{ $footer->icon }}" alt="icon" style="width: 100px; height: 100px">
                    </div>
                @endif
                @if($footer->translations->count() > 0)
                    <div id="body-table">
                        <table class="table">
                            <thead>
                            <tr>
                                <th class="text-center" style="width: 5rem">#</th>
                                <th style="width: 5rem">Language</th>
                                <th style="width: auto">Text</th>
                                @if(isset($footer->parent_id))
                                    <th style="width: auto">Link</th>
                                @endif
                                <th class="text-right">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php $count = 1 @endphp
                            @foreach($footer->translations as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td><p class="text-center text-danger text-uppercase">{{ $item->language }}</p></td>
                                    <td>{{ $item->text }}</td>
                                    @if(isset($footer->parent_id))
                                        <td><p class="text-info">{{ $item->link }}</p></td>
                                    @endif
                                    <td class="d-flex justify-content-end">
                                        <button type="button" rel="tooltip"
                                                class="btn btn-success btn-sm btn-icon mr-1"
                                                id="edit-about-language"
                                                data-toggle="modal" data-target="#footerFieldEditModal"
                                                onclick="showLanguage('{{ $item->id }}')"
                                        >
                                            <i class="tim-icons icon-pencil"></i>
                                        </button>
                                        <form method="POST"
                                              action="{{ route('content.footer.destroy.language', $item->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" rel="tooltip"
                                                    class="btn btn-danger btn-sm btn-icon">
                                                <i class="tim-icons icon-simple-remove"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <h3>Not translations</h3>
                @endif
            </div>
        </div>

    </div>
@endsection

@push('js')
    <script>
        setTimeout(function () {
            $(".alert").remove();
        }, 2500);
    </script>
@endpush
