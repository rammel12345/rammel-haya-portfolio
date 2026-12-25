<?php

namespace App\Http\Requests;

class UpdateProjectRequest extends StoreProjectRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('project')) === true;
    }

    protected function prepareForValidation(): void
    {
        // Require explicit publication choices to avoid publishing drafts accidentally.
        $this->mergeIfMissing(['technologies' => []]);
    }
}
