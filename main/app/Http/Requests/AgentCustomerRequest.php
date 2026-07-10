<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgentCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'fname' => 'required',
            'lname' => 'required',
            'search' => 'required',
            'dob' => 'required',
            'mobile' => 'required',
            //
        ];
    }

    public function messages()
    {
        return [
            'fname.required' => 'First name is required',
            'lname.required' => 'last name is required',
            'search.required' => 'Please enter your Address or Postcode',
            'dob.required' => 'Date Of Birth is required',
            'mobile.required' => 'Sender mobile number is required',
            //
        ];
    }


    protected function prepareForValidation()
    {
        $this->merge([
            'phone' => $this->input('phone') ?: '0000000000',
            'mname' => $this->input('mname') ?: 'N/A',
            'email' => $this->input('email') ?: 'noemail@example.com',
            'photo_id' => $this->input('photo_id')??1,
            'address_id' => $this->input('address_id')??1,
            'address' => $this->input('address') ?? 'N/A',
            'number' => $this->input('number') ?? '000',
            'town' => $this->input('town') ?? 'N/A',
            'county' => $this->input('county') ?? 'N/A',
            'country' => $this->input('country') ?? 'N/A',  
            'search' => $this->input('search') ?? 'N/A',
            'postcode' => $this->input('postcode') ?? '000000',
            'title' => $this->input('title') ?? 'Mr',
            
        ]);
    }
}
