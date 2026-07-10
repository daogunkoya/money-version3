@extends('layouts.layout')
@section('content')
    <style>
        input {
            border: 0;
            text-transform: uppercase;
        }
    </style>

    <form method="POST" action="{{ action([App\Http\Controllers\TransactionsController::class, 'store']) }}"
        enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="myurl" id="myurl" value="{{ url('/') }}">
        <input type="hidden" name="note" id="note" value="{{ $transaction['note'] ?? '' }}">
        <input type="hidden" name="identity" id="identity" value="{{ $transaction['identity'] ?? '' }}">
        <input type="hidden" name="type" id="user_type" value="{{ auth()->user()->type ?? '' }}">
        <input type="hidden" name="agent_commission" id="agent_commission"
            value="{{ $transaction['agent_commission'] ?? '' }}">
        <input type="hidden" name="credit" id="credit" value="{{ $transaction['agent_commission'] ?? '' }}">
        <input type="hidden" name="user_name" id="user_name" value="{{ auth()->user()->name ?? '' }}">
        <input type="hidden" name="user_id" id="user_id" value="{{ auth()->id() }}">
        <input type="hidden" name="receiver_id" id="receiver_id" value="{{ $transaction['receiver_id'] ?? '' }}">
        <input type="hidden" name="sender_id" id="sender_id" value="{{ $transaction['sender_id'] ?? '' }}">
        <input type="hidden" name="receiver_fname" id="receiver_fname" value="{{ $transaction['receiver_fname'] ?? '' }}">
        <input type="hidden" name="receiver_lname" id="receiver_lname" value="{{ $transaction['receiver_lname'] ?? '' }}">
        <input type="hidden" name="currency_id" id="currency_id" value="{{ $transaction['currency_id'] ?? '' }}">
        <input type="hidden" name="currency_income" id="currency_income"
            value="{{ $transaction['currency_income'] ?? '' }}">
        <input type="hidden" name="bou_rate" id="bou_rate" value="{{ $transaction['bou_rate'] ?? '' }}">
        <input type="hidden" name="sold_rate" id="sold_rate" value="{{ $transaction['sold_rate'] ?? '' }}">
        <input type="hidden" name="allow_payment" id="allow_payment"
            value="{{ App\Setting_transaction::setting()->allow_payment ?? '' }}">


        <div class="panel panel-danger col-md-10 col-md-offset-1" id = "summary"
            style = "display:show;text-transform:uppercase;line-height:2.5em;">
            <h4>Transaction Summary <i class="fa fa-shopping-cart fa-2x"></i></h4>
            <div class="panel-body">

                <div class="row ">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Sender Name</strong>
                    </div>
                    <div class="col-md-5 ">
                        <strong><input type="text" name="sender_name"
                                value="{{ $transaction['sender_name'] ?? '' }}"></strong>

                    </div>
                </div>

                <div class="row ">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Receiver Name</strong>
                    </div>
                    <div class="col-md-5 ">
                        <strong><input type="text" name="receiver_name"
                                value="{{ $transaction['receiver_name'] ?? '' }}"></strong>
                    </div>
                </div>
                <div class="row ">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Receiver Phone</strong>
                    </div>
                    <div class="col-md-5 ">

                        <strong><input type="text" name="receiver_phone"
                                value="{{ $transaction['receiver_phone'] ?? '' }}"></strong>

                    </div>
                </div>

                <div class="row ">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Bank Name</strong>
                    </div>
                    <div class="col-md-5 ">
                        <strong><input type="text" name="bank" value="{{ $transaction['bank'] ?? '' }}"></strong>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Account NUmber</strong>
                    </div>
                    <div class="col-md-5 ">
                        <strong><input type="text" name="account_number"
                                value="{{ $transaction['account_number'] ?? '' }}"></strong>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Transfer Option</strong>
                    </div>
                    <div class="col-md-5 ">
                        <strong><input type="text" name="transfer_type"
                                value="{{ $transaction['transfer_type'] ?? '' }}"></strong>
                    </div>
                </div>
                <p />
                <p />
                <div class="row ">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Sending</strong>
                    </div>
                    <div class="col-md-5 ">
                        <strong><input type="text" name="amount"
                                value="{{ $transaction['amount'] ?? '' }}"></strong>
                    </div>
                </div>

                <div class="row ">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Commission</strong>
                    </div>
                    <div class="col-md-5 ">
                        <strong><input type="text" name="commission"
                                value="{{ $transaction['commission'] ?? '' }}"></strong>
                    </div>
                </div>

                <div class="row ">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Local Currency</strong>
                    </div>
                    <div class="col-md-5 ">
                        <strong><input type="text" name="local_payment"
                                value="{{ $transaction['local_payment'] ?? '' }}"></strong>
                    </div>
                </div>

                <div class="row ">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Exchange Rate</strong>
                    </div>
                    <div class="col-md-5 ">

                        <strong style = "display:{{ $transaction['currency_income'] === 'commission' ? 'show' : 'none' }}">
                            <input type="text" name="exchange_rate"
                                value="{{ $transaction['exchange_rate'] ?? '' }}"></strong>
                        <strong style = "display:{{ $transaction['currency_income'] === 'profit' ? 'show' : 'none' }}">
                            <input type="text" name="bou_rate" value="{{ $transaction['bou_rate'] ?? '' }}"></strong>
                    </div>
                </div>

                <div class="row ">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Total</strong>
                    </div>
                    <div class="col-md-5 ">
                        <strong><input type="text" name="total" value="{{ $transaction['total'] ?? '' }}"></strong>
                    </div>
                </div>
                <div class="row ">
                    <div class="col-md-4 col-md-offset-1">
                        <strong>Destination</strong>
                    </div>
                    <div class="col-md-5 ">
                        <strong><input type="text" name="destination_currency"
                                value="{{ $transaction['destination_currency'] ?? '' }}"></strong>
                    </div>
                </div>

                <div class="row ">
                    <div class="col-md-4 col-md-offset-1">


                        <Button type="submit" class="btn btn-primary col-md-12 btn-block">Submit</Button>
                    </div>
                    <div class="col-md-5 ">
                        <a href={{ URL::to('/') }} class="btn btn-success btn-block">Cancel</a>
                    </div>
                </div>

            </div>
        </div>
    @stop
