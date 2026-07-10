@props(
    [
        'method' => 'POST',
        'action',
        'banks',
        'bank' => null,
    ]
)
    @section('content')
            
    
        <div class="row">
            <div class="text-center col-sm-11 col-sm-offset-1">
                <div class="panel panel-default">
                    <div class="panel-heading">
                            <h6>Banks For Transaction</h6>
                    </div>
                    <div class="panel-body">
                           <x-banks.form 
                            :action="$action" 
                            :method="$method" 
                            :banks="$banks"
                            :bank="$bank"
                            />
    
                    </div>
                </div>
                    <x-banks.list 
                        :banks="$banks" />
                
                    </div>
        </div>
        
    
    @endsection
    
   