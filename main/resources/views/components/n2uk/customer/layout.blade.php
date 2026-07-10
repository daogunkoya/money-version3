<!-- resources/views/components/senders/layout.blade.php -->
@props([
    'title',
    'action',
    'user_id',
    'currencies',
    'method' => 'POST',
    'sender' => null,
    'selectedSenderId' => null,
    'selectedBank' => null,
    'cancelUrl' => '#'
])
<div class="panel panel-default">
    <div class="panel-heading">
        <h4 style="display:inline-block;text-transform:uppercase;">{{ $title }}</h4>
    </div>
    <div class="panel-body">
        <div class="panel-resize">
            <div class="row">
                <div class="col-md-7 col-md-offset-3">
                    <ol class="breadcrumb">
                        <li class="active">{{ $title }}</li>
                    </ol>
                </div>
            </div>

            <x-n2uk.customer.form
                :method="$method"
                :action="$action"
                :currencies="$currencies"
                :selectedSenderId="$selectedSenderId"
                :selectedBank="$selectedBank"
                :cancelUrl="$cancelUrl"
                :user_id="$user_id"
                :sender="$sender"
            />

            @isset($slot)
                {{ $slot }}
            @endisset
        </div>
    </div>
</div>