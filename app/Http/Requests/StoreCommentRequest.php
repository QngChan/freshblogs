<?php

namespace App\Http\Requests;

use App\Models\Comment;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'body' => ['required_without:giphy_id', 'nullable', 'string', 'min:2', 'max:500'],
            'parent_id' => ['nullable', 'integer', Rule::exists(Comment::class, 'id')],
            'quoted_comment_id' => ['nullable', 'integer', Rule::exists(Comment::class, 'id')],
            'gif' => ['prohibited'],
            'giphy_id' => ['nullable', 'string', 'max:64', 'regex:/^[A-Za-z0-9_-]+$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['body.required_without' => 'Yorum boş olamaz; metin yaz veya GIF ekle.'];
    }

    /**
     * Hata mesajı görünsün diye doğrudan yorum bölümüne döner.
     */
    protected function getRedirectUrl(): string
    {
        return url()->previous().'#yorumlar';
    }
}
