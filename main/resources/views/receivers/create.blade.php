<!-- resources/views/receivers/create.blade.php -->
<x-layout>
    @section('content')
        <x-receivers.layout
            title="Create New Receiver"
            action="{{ route('receivers.store') }}"
            method="POST"
            :senders="$sender"
            :banks="$bank"
            :selectedSenderId="$id ?? null"
            cancelUrl="{{ route('receivers.index') }}"
        />
    @endsection

    @section('script')
        $(function(){
            var myurl = $('#myurl').val() + '/' + $('#user_id').val() + '/customer';
            $.ajax({
                method: 'get',
                url: myurl,
                success: function(response) {
                    $('#senders').append($('<option>Select Sender</option>'));
                    $.each(response, function(sender) {
                        $('#senders').append($("<option></option>")
                            .attr("value", response[sender].id)
                            .text(response[sender].name.toUpperCase()));
                    });
                },
                error: function(error) {
                    console.log(error);
                }
            });
        });
    @endsection
</x-layout>