<?php

namespace App\Http\Requests;

use App\Models\Lead;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $lead = $this->route('lead');

        return [
            'contact_id' => ['required', 'exists:contacts,id'],
            'status' => ['required', 'string', 'in:'.implode(',', Lead::STATUSES)],
            'source' => ['nullable', 'string', 'max:255'],
            'source_id' => ['nullable', 'string', 'max:255', Rule::unique('leads', 'source_id')->ignore($lead?->id)],
            'campaign_id' => ['nullable', 'string', 'max:255'],
            'adset_id' => ['nullable', 'string', 'max:255'],
            'ad_id' => ['nullable', 'string', 'max:255'],
            'form_id' => ['nullable', 'string', 'max:255'],
            'page_id' => ['nullable', 'string', 'max:255'],
        ];
    }
}
