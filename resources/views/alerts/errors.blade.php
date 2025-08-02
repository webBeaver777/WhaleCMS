@if (!$errors->isEmpty())
    @foreach ($errors->all() as $error)
        <script>
            $.notify({
                icon: "tim-icons icon-bell-55",
                message: "{{ $error }}"

            }, {
                type: type[4],
                timer: 8000,
                placement: {
                    from: 'top',
                    align: 'right'
                }
            });
        </script>
    @endforeach
@endif
