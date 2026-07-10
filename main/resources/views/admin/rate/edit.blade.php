<x-layout>
	<x-rates.layout 
		:rates="$rates" 
		method="PATCH"
		:rate="$rate_selected"
		:currencies="$currencies" 
		:action="route('rate.update',[$rate_selected->id])"
		:users="$users" />


</x-layout>
