@props([
    'rates'
])

<table  id="sort-table" class="table table-striped table-bordered tablesorter">
    <thead>
                <tr>
                    <th>No</th>
                    <th>Date</th>
                    <th>Member</th>
                    <th>Rate</th>	
                    <th>Bou</th>	
                    <th>Sold</th>	
                    <th>Currrency</th>	
                    <th>Actions</th>
                
                    
                </tr>
        </thead>
        <tbody>
                 <?php $x=0; ?>
@foreach($rates as $rate)
                    <tr>
                        <td><?php  echo $x=$x+1;?></td>
                        <td>{{ $rate->created_at->format('d/m/Y')}}, {{ $rate->created_at->diffForHumans() }}</td>
                        <td>{{$rate->user->name}}</td>
                        <td>{{$rate->rate}}</td>
                        <td>{{$rate->bou_rate}}</td>
                        <td>{{$rate->sold_rate}}</td>
                        <td>{{$rate->currency->code}}</td>
                        <td>
                        <a href= {{route('rate.edit', $rate->id)}} class="btn btn-default btn-block">Edit</a>
                            <x-shared.form
                                :action="route('rate.destroy',[$rate->id])"
                                :method="'DELETE'"
                                enctype="multipart/form-data"
                            >
                            <x-shared.submit-button 
                                label="Delete" 
                                :class="'btn btn-danger btn-block'" />
                            </x-shared.form>
                        </td>
                     </tr> 
                     
                @endforeach						
        </tbody>
            
        </table>