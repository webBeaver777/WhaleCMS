@extends('layouts.app', [
  'class' => 'comments-page',
  'classPage' => 'comments-page',
  'activePage' => 'comments',
  'title' => __('Комментарии'),
  'menuParent' => 'post',
  'breadcrumbs' => 'post'
])

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <div class="card ">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('Комментарии к посту') }}</h3>
                            <a href="{{route('post.edit', $post->id)}}">{{$post->name}}</a>
                            <button id="del" class="btn btn-danger btn-delete pull-right" disabled>Delete</button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table tablesorter">
                                    <thead class=" text-primary">
                                    <tr>
                                        <th style="width: 5%">ID</th>
                                        <th style="width: 15%">{{ __('Пользователь') }}</th>
                                        <th style="width: 65%">{{ __('Комментарий / Ответ') }}</th>
                                        <th style="width: 15%">{{ __('Действие') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($comments as $comment)
                                        <tr>
                                            <td>{{$comment->id}}</td>
                                            <td>{{$comment->user->name}}</td>
                                            <td>{{$comment->content}}</td>
                                            <td class="d-flex justify-content-start">
                                                <input class="del-comments" type="checkbox" value="{{$comment->id}}">
                                            </td>
                                        </tr>
                                        @if($comment->answers->count() > 0)
                                        <tr class="bg-dark">
                                            <th class="pt-1 pb-1"><i class="tim-icons icon-minimal-up"></i></th>
                                            <th class="pt-1 pb-1">{{ __('Ответы') }}</th>
                                            <th class="pt-1 pb-1"></th>
                                            <th class="pt-1 pb-1"></th>
                                        </tr>
                                        @foreach($comment->answers()->take(2)->get() as $answer)
                                            <tr class="bg-dark">
                                                <td class="pt-1 pb-1">{{$answer->id}}</td>
                                                <td class="pt-1 pb-1">{{$answer->user->name}}</td>
                                                <td class="pt-1 pb-1">{{$answer->content}}</td>
                                                <td class="pt-1 pb-1" class="d-flex justify-content-end">
                                                    <input class="del-answers" type="checkbox" value="{{$answer->id}}">
                                                </td>
                                            </tr>
                                        @endforeach
                                            @if($comment->answers->count() > 2)
                                                <tr class="bg-dark" id="more-answers-{{$comment->id}}">
                                                    <td></td>
                                                    <td colspan="3">
                                                        <a class="show-more" data-id="{{$comment->id}}" href="javascript:;">Показать еще</a>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endif
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center">
                        {{ $comments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function () {
            demo.checkFullPageBackgroundImage();

            $('.del-comments, .del-answers').change(function(){
                $('.btn-delete').prop('disabled', true);
                if ($('input:checkbox:checked').length > 0) {
                    $('.btn-delete').prop('disabled', false);
                }
            });

            $('.show-more').on('click', function() {

                let comment_id = $(this).data('id');

                $.ajax({
                    url: `/post/comment/${comment_id}/answers`,
                    method: "get",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (data) {
                        let block = $(`#more-answers-${comment_id}`)
                        block.hide()
                        block.after(data);
                    }
                });
            });

            $('#del').on('click', () => {

                let condition = confirm("Вы уверены?");

                if(condition) {
                    // get comments ids
                    let comments_ids =
                        $('input:checkbox[class="del-comments"]:checked')
                            .map(function() {
                                return $(this).val();
                            }).get();

                    // get answers ids
                    let answers_ids =
                        $('input:checkbox[class="del-answers"]:checked')
                            .map(function() {
                                return $(this).val();
                            }).get();

                    // ajax remove
                    $.ajax({
                        url: "{{ route('posts.comments.delete', $post->id)}}",
                        method: "post",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            comments_ids,
                            answers_ids
                        },
                        success: function (data) {
                            location.reload();
                        }
                    });
                }

            });


        });
    </script>
@endpush
