<x-layout>

	<x-banks.layout 
		:banks="$banks" 
		:bank="$bank_selected"
		:action="route('bank.update',[$bank_selected->id])"
		method="PATCH"
		 />
	
	</x-layout>