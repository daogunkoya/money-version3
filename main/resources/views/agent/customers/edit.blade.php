
<x-layout>
    @section('content')
        <x-senders.layout
            title="Edit Sender"
            :action="route('senders.update', $agentcustomer->id)"
            method="PUT"
			:sender="$agentcustomer"
            :currencies="$currencies"
          	:user_id="auth()->id()"
            :selectedSenderId="$id ?? null"
            cancelUrl="{{ route('receivers.index') }}"
        />
    @endsection

   
</x-layout>