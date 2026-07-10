@extends('layouts.layout')
@section('content')
    <style>
        .currency_commission,
        .currency_profit {
            display: none;
        }
    </style>
    <div class="panel panel-default">
        <div class="panel-heading">
            <div id="output1"></div>
            <h4>Send Money<i class="glyphicon glyphicon-send"></i></h4>
        </div>
        <div class="panel-body">

            <form method="POST" action="{{ route('transactions.summary') }}" accept-charset="UTF-8" class="form-horizontal"
                enctype="multipart/form-data">
					@csrf
                <input type="hidden" name="myurl" id="myurl" value="{{ url('/') }}">
                <input type="hidden" name="sender_name" id="sender_name" value="">
                <input type="hidden" name="receiver_name" id="receiver_name" value="">
                <input type="hidden" name="note" id="note" value="">
                <input type="hidden" name="identity" id="identity" value="">
                <input type="hidden" name="type" id="user_type" value="{{ auth()->user()->type ?? '' }}">
                <input type="hidden" name="currency_id" id="currency_id" value="1">
                <input type="hidden" name="currency_income" id="currency_income" value="commission">
                <input type="hidden" name="destination_currency" id="destination_currency" value="none">
                <input type="hidden" name="agent_commission" id="agent_commission" value="">
                <input type="hidden" name="credit" id="credit" value="">
                <input type="hidden" name="user_name" id="user_name" value="{{ auth()->user()->name ?? '' }}">
                <input type="hidden" name="user_id" id="user_id" value="{{ auth()->id() }}">
                <input type="hidden" name="receiver_id" id="receiver_id" value="{{ $receiverId ?? '' }}">
                <input type="hidden" name="sender_id" id="sender_id" value="{{ $senderId ?? '' }}">







                <div class="row">
                    <div class="col-md-6 col-md-offset-3">
                        <!--sender details-->
                        <div class="form-group">
                            <label for="senders">Sender</label><span class="essential">*</span>
                            <select name="senders" id="senders" class="form-control">
                                <option value="">-- Select Sender --</option>
                                <!-- Options will be populated dynamically -->
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-md-offset-3">
                        <div class="form-group">
                            <label for="receivers">Select Receiver</label><span class="essential">*</span>
                            <select name="receivers" id="receivers" class="form-control">
                                <option value="">-- Select Receiver --</option>
                                <!-- Options will be populated dynamically -->
                            </select>
                        </div>

                    </div>
                </div>
                <!--Receivers-->
                <div class="well">
                    <div class="row">
                        <div class="col-md-4 offset-md-1">
                            <div class="form-group form-group-sm">
                                <label for="receiver_fname">Receiver First Name</label>
                                <input type="text" name="receiver_fname" id="receiver_fname" class="form-control"
                                    placeholder="Receiver First name" readonly value="{{ old('receiver_fname') }}">
                            </div>
                        </div>
                        <div class="col-md-4 offset-md-1">
                            <div class="form-group form-group-sm">
                                <label for="receiver_lname">Receiver Last Name</label>
                                <input type="text" name="receiver_lname" id="receiver_lname" class="form-control"
                                    placeholder="Receiver Last name" readonly value="{{ old('receiver_lname') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 offset-md-1">
                            <div class="form-group form-group-sm">
                                <label for="receiver_phone">Receiver Phone</label>
                                <input type="text" name="receiver_phone" id="receiver_phone" class="form-control"
                                    placeholder="Receiver phone" readonly value="{{ old('receiver_phone') }}">
                            </div>
                        </div>
                        <div class="col-md-4 offset-md-1">
                            <div class="form-group form-group-sm">
                                <label for="Transfer_type">Transfer Option</label>
                                <input type="text" name="transfer_type" id="Transfer_type" class="form-control"
                                    placeholder="transfer_type" readonly value="{{ old('transfer_type') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 offset-md-1">
                            <div class="form-group form-group-sm">
                                <label for="bank">Receiver Bank</label>
                                <input type="text" name="bank" id="bank" class="form-control"
                                    placeholder="Receiver Bank" readonly value="{{ old('bank') }}">
                            </div>
                        </div>
                        <div class="col-md-4 offset-md-1">
                            <div class="form-group form-group-sm">
                                <label for="account_number">Receiver Account Number</label>
                                <input type="text" name="account_number" id="account_number" class="form-control"
                                    placeholder="Receiver Account number" readonly value="{{ old('account_number') }}">
                            </div>
                        </div>
                    </div>
                </div>
                <!--Transaction operation here-->

                <div class="row">
                    <div class="col-md-5 offset-md-3">
                        <div class="form-group form-group-sm">
                            <label for="amount" id="amount_label">Amount To Send £</label><span
                                class="essential">*</span>
                            <input type="text" name="amount" id="amount" class="form-control"
                                placeholder="Enter Amount" maxlength="10" value="{{ old('amount') }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5 offset-md-3">
                        <div class="form-group form-group-sm">
                            <label for="local_payment" id="local_label">Amount To Collect Naira ₦</label><span
                                class="essential">*</span>
                            <input type="text" name="local_payment" id="local_payment" class="form-control"
                                placeholder="Amount To Collect" maxlength="13" value="{{ old('local_payment') }}">
                        </div>
                    </div>
                </div>
                <div class="row currency_commission">
                    <div class="col-md-5 offset-md-3">
                        <div class="form-group form-group-sm">
                            <label for="commission">Commission</label>
                            <input type="text" name="commission" id="commission" class="form-control"
                                placeholder="Commission" readonly value="{{ old('commission') }}">
                        </div>
                    </div>
                </div>
                <div class="row currency_commission">
                    <div class="col-md-5 offset-md-3">
                        <div class="form-group form-group-sm">
                            <label for="total">Total</label>
                            <input type="text" name="total" id="total" class="form-control"
                                placeholder="Total" readonly value="{{ old('total') }}">
                        </div>
                    </div>
                </div>

                <div class="row currency_commission">
                    <div class="col-md-5 offset-md-3">
                        <div class="form-group form-group-sm">
                            <label for="exchange_rate">Exchange Rate</label>
                            <input type="text" name="exchange_rate" id="exchange_rate" class="form-control"
                                placeholder="Exchange Rate" readonly value="{{ auth()->user()->rate()->rate ?? '' }}">
                        </div>
                    </div>
                </div>

                <div class="row currency_profit">
                    <div class="col-md-5 offset-md-3">
                        <div class="form-group form-group-sm">
                            <label for="bou_rate">Bou Rate</label>
                            <input type="text" name="bou_rate" id="bou_rate" class="form-control"
                                placeholder="Rate" readonly value="{{ auth()->user()->rate()->bou_rate ?? '' }}">
                        </div>
                    </div>
                </div>

                <div class="row currency_profit">
                    <div class="col-md-5 offset-md-3">
                        <div class="form-group form-group-sm">
                            <label for="sold_rate">Sold Rate</label>
                            <input type="text" name="sold_rate" id="sold_rate" class="form-control"
                                placeholder="Exchange Rate" readonly value="{{ auth()->user()->rate()->sold_rate ?? '' }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary btn-block">
                            Submit
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>

@stop



@section('script')

    $.getScript("{{ asset('js/transaction/create.js') }}", function() {
    console.log('script running')
    });

    $.getScript("{{ asset('js/transaction/converter.js') }}", function() {
    console.log('converter running')
    });
@stop
