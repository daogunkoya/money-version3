<!-- resources/views/components/receivers/layout.blade.php -->
@props([
    'title',
    'action',
    'method' => 'POST',
    'receiver' => null,
    'senders' => [],
    'banks' => [],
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

            <x-receivers.form
                :method="$method"
                :action="$action"
                :receiver="$receiver"
                :senders="$senders"
                :banks="$banks"
                :selectedSenderId="$selectedSenderId"
                :selectedBank="$selectedBank"
                :cancelUrl="$cancelUrl"
            />

            @isset($slot)
                {{ $slot }}
            @endisset
        </div>
    </div>
</div>