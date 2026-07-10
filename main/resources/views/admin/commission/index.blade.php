<x-layout>
	<x-commissions.layout 
		:commissions="$commissions" 
		method="POST"
		:commission="null"
		:currencies="$currencies" 
		:action="route('commission.store')"
		:users="$users" />

</x-layout>