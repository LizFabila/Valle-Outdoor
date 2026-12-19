<?php

namespace App\Http\Requests\Admin;

class UpdateFotoRequest extends StoreFotoRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('foto'));
    }

    public function rules(): array
    {
        return [...parent::rules(), 'foto' => ['nullable', 'image', 'max:4096']];
    }
}
