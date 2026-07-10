
    @props(
        [
        'method' => 'POST',
        'action',
        'commissions',
        'commission' => null,
        'currencies',
        'users'
    ])
    @section('content')
            
        <div class="row">
            <div class="col-sm-11 col-sm-offset-1">
                <div class="panel panel-default">
                    <div class="panel-heading">
                            <h6>Set Commission</h6>
                    </div>
                    <div class="panel-body">
                           <x-commissions.form 
                            :action="$action" 
                            :method="$method" 
                            :commissions="$commissions"
                            :commission="$commission"
                            :currencies="$currencies"
                            :users="$users"/>
    
                    </div>
                </div>
            
                    <x-commissions.list
                        :commissions="$commissions" />
                    </div>
        </div>
        
    
    @endsection
