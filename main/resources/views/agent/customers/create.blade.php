<x-layout>
    <x-senders.layout
        :user_id="auth()->id()"
        title="Register New Sender"
        :action="route('senders.store')"
        method="POST"
        :currencies="$currencies"
        :selectedSenderId="$id ?? null"
        :cancelUrl="route('receivers.index')"
    />
</x-layout>
