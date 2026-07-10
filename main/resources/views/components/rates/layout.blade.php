@props(
    [
    'method' => 'POST',
    'action',
    'rates',
    'rate' => null,
    'currencies',
    'users'
    ])

    @section('content')
                      
        <div class="row">
            <div class="col-sm-9 col-sm-offset-1">
                <div class="panel panel-default">
                    <div class="panel-heading">
                            <h6>Set Rate</h6>
                    </div>
                    <div class="panel-body">
                           
                        <x-rates.form 
                            :action="$action" 
                            :method="$method"
                            :rates="$rates" 
                            :rate="$rate"
                            :currencies="$currencies" 
                            :users="$users"/>
    
                    </div>
                </div>
                <h6>Rate History</h6>

                        <x-rates.list 
                            :rates="$rates" />

                                {{$rates->render()}}
                    </div>
        </div>
        
    
    @endsection
    
    @section('script')
                code_id = $('#currency_id').find(":selected").val()
                        show(code_id)
                
                $('#currency_id').on('change', function(e) {
                        code_id = this.value;
                        show(code_id)   
                })
    
                function show(){
                    $.ajax({
                            type:'GET',
                            url:"{{route('currencies.show',' ')}}" + + code_id	,
                            error:function(error){ console.log(error)},
                            success:function(response){
                                if(response.income_category == 'profit'){
                                    $('#income_profit').show()
                                    $('#income_commission').hide()
                                }else{
                                    $('#income_commission').show()
                                    $('#income_profit').hide()
                                }
                            }
                        })
                }
                
    @stop
    
    