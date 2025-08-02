@foreach($answers as $answer)
    <tr class="bg-dark">
        <td class="pt-1 pb-1">{{$answer->id}}</td>
        <td class="pt-1 pb-1">{{$answer->user->name}}</td>
        <td class="pt-1 pb-1">{{$answer->content}}</td>
        <td class="pt-1 pb-1" class="d-flex justify-content-end">
            <input class="del-answers" type="checkbox" value="{{$answer->id}}">
        </td>
    </tr>
@endforeach
