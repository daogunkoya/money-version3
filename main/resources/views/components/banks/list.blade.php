@props([
    'banks'
])

<table  id="sort-table" class="table table-striped table-bordered tablesorter">
    <thead>
                <tr>
                    <th>NO</th>
                    <th>BankS</th>
                    <th>Type</th>	
                    <th colspn = "2">Actions</th>
                </tr>
        </thead>
        <tbody>
                 <?php $x=0; ?>
                 @foreach($banks as $bank)
                    <tr>
                        <td><?php  echo $x=$x+1;?></td>
                        <td>{{ucfirst($bank->name)}}</td>
                        <td>{{$status=$bank->status =='p' ? 'Pick Up': 'Bank Account'}} </td>
                        <td>
                        <a href= {{route('bank.edit', $bank->id)}} class="btn btn-default btn-block">Edit</a>
                        <x-shared.form 
                            :action="route('bank.destroy', $bank->id)"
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
        {{$banks->render()}}