<x-layout>

<x-banks.layout 
	:banks="$banks" 
	:action="route('bank.store')"
	method="POST"
	 />

</x-layout>