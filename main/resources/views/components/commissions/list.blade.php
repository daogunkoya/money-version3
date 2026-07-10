@props([
    'commissions'
])
<table  id="sort-table" class="table table-striped table-bordered tablesorter">
    <thead>
                <tr>
                    <th>No</th>
                    <th>Member</th>
                    <th>From</th>
                    <th>To</th>	
                    <th>Currency</th>	
                    <th>Commission</th>
                    <th>Commission Ratio, B% Agent%</th>
                    <th colspan = "2">Actions</th>
                </tr>
        </thead>
        <tbody>
                 <?php $x=0; ?>
@foreach($commissions as $commission)
                    <tr>
                        <td><?php  echo $x=$x+1;?></td>
                        <td>{{$commission->user->name}}</td>
                        <td>{{$commission->start_from}}</td>
                        <td>{{$commission->end_at}}</td>
                        <td>{{$commission->currency->code}}</td>
                        <td>{{$commission->value}}</td>
                        <td>{{$commission->agent_quota}}%, {{100- $commission->agent_quota}}%</td>
                        <td>
                        <a href= {{route('commission.edit', $commission->id)}} class="btn btn-default btn-block">Edit</a>
                            <x-shared.form 
                                :action="route('commission.destroy', $commission->id)"
                                :method="'DELETE'"
                                enctype="multipart/form-data">
                        
                                <x-shared.submit-button
                                    label="Delete"
                                    type="submit"
                                    :class="'btn btn-danger btn-block'" />
                                    
                            </x-shared.form>
                        </td>
                     </tr> 
                     
                @endforeach						
        </tbody>
                
        </table>
        {{$commissions->render()}}