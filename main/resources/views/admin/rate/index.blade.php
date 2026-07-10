<x-layout>
	<x-rates.layout 
		:rates="$rates" 
		:currencies="$currencies" 
		:action="route('rate.store')"
		:users="$users" />


</x-layout>
