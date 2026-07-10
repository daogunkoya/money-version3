@props([
	'subscription'
	])
<section id="no	tice"><div class="well well-lg">
    <i class="fa fa-time"></i> 
    <span class="label label-info">{{App\User::find(@Auth::id())->previousLoginAt()}}	</span>
    <span class="text-danger pull-right">
        @if(Auth::user()->body)Note: {{Auth::user()->body}}
        @endif
        
    </span>
    <div>
    @if($subscription->days_left < 30)
        {{$subscription->check()}}
        <h1 style = "display:inline;">{{$subscription->days_left}} days left!</h1>
        <strong class="text-danger">
                Your MoneyApp Manager will soon expire, re-activate  
                your subscription with a new payment to 
                continue using this service without restriction or interruption. 
                Once you have make payment, the service will 
                be extended for another 24 months
        </strong>
        <a href="{{route('payments.pay',['subscription',$subscription->id])}}" class="btn btn-primary">Pay Nows</a>
    @endif
    </div>
</section>