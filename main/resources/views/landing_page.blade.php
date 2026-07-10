<x-layout>
		@section('content')
			
			<div class="col-md-12">
				<x-dashboard.subscription-notice :subscription="$subscription" />
				<x-dashboard.how-it-works />
				<!-----chat---->
				<canvas id="myChart" ></canvas>
				<x-dashboard.transaction-table :transactions="$transactions" />
				<x-dashboard.customer-table :customers="$customers" />
				</div>
				</div>
			</div>
			</section>
			

		@endsection

		<x-dashboard.chart />

</x-layout>