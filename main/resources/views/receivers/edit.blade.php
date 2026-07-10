<!-- resources/views/receivers/edit.blade.php -->
<x-layout>
    @section('content')
        <x-receivers.layout
            title="Edit Receiver"
            action="{{ route('receivers.update', $receiver->id) }}"
            method="PUT"
            :receiver="$receiver"
            :senders="[]"
            :banks="$bank"
            cancelUrl="{{ route('receivers.index') }}"
        />
    @endsection

    @section('script')
        $(function(){
            // Same JS as create view if needed
        });
    @endsection
</x-layout>