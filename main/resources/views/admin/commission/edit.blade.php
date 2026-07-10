<x-layout>
	<x-commissions.layout 
		:commissions="$commissions" 
		method="PATCH"
		:commission="$commission_value"
		:currencies="$currencies" 
		:action="route('commission.update',[$commission_value->id])"
		:users="$users" />

</x-layout>