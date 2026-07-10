<x-layout>
    @section('content')
        <!--------------------------------------search payment-------------------------------------------- -->


        <div class="col-md-12 well">
            <x-shared.form :action="route('partpayment.post_search')" :method="'POST'" enctype="multipart/form-data">
                <x-shared.hidden-field name="id" value="" />


                <div class="col-md-6">
				 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
				<x-shared.text-input
					 name="from" 
					 label="Start Date"
					  type="date" 
					  value="{{ old('from', \Carbon\Carbon::now()->format('Y-m-d')) }}"
					  id="datefrom" />
                    
                </div>

                <div class="col-md-6">
				 <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
				<x-shared.text-input
					 name="to" 
					 label="End Date"
					  type="date" 
					  value="{{ old('from', \Carbon\Carbon::now()->format('Y-m-d')) }}"
					  id="dateto" />
                    
                </div>

                <x-shared.submit-button label="Search" type="submit" class="btn btn-danger col-md-12 btn-block" />

            </x-shared.form>
        </div>

        <!----------------------------------------------------------------search payment-------------------------- !-->


        <div class="col-md-12 text-center">
            <h4> {{ $user }} Payment History</h4>


            <table class="table table-striped table-bordered tablesorter">
                <thead>
                    <tr>

                        <th>No </th>
                        <th>Date</th>
                        <th class = "text-center">Amount Paid </th>
                        <th class = "text-center">Fully Paid </th>
                    </tr>
                </thead>


                <tbody>
                    <?php $avater = 'noavatar.jpg';
                    $x = 0; ?>
                    @foreach ($payments as $key => $payment)
                        <tr>
                            <td>
                                {{ $key + 1 }}
                            </td>

                            <td> {{ $payment->created_at->format('Y-m-d') }} </td>

                            <td>
                                {{ number_format($payment->amount, 2) }}
                            </td>

                            <td>
                                @if ($payment->fully_paid === 0)
                                    <span class="text-danger">no</span>
                                @else
                                    <span class="">yes</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach


            </table>

            {{ $payments->render() }}

        </div>
    @endsection




</x-layout>
