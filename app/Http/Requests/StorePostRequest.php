<?php

namespace App\Http\Requests;

use App\Models\Post;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Post::class) ?? false;
    }

    /**
     * Formdaki boş anket seçeneklerini ayıklar; anketsiz yazılar da kaydedilebilir.
     */
    protected function prepareForValidation(): void
    {
        if (is_array($this->input('poll_options'))) {
            $options = array_values(array_filter($this->input('poll_options'), filled(...)));
            $this->merge(['poll_options' => $options === [] ? null : $options]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $imageRules = ['file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'];

        return [
            'title' => ['required', 'string', 'max:180'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:100000', Rule::when($this->input('status') !== 'draft', 'min:80')],
            'category_ids' => ['required_without:new_category', 'nullable', 'array', 'max:5'],
            'category_ids.*' => ['integer', Rule::exists('categories', 'id')],
            'new_category' => ['nullable', 'string', 'max:80', 'regex:/[\pL\pN]/u', Rule::prohibitedIf(! $this->user()->canManageContent())],
            'tags' => ['nullable', 'string', 'max:500', $this->validTags(...)],
            'status' => ['required', Rule::in(['draft', 'published', 'scheduled', 'archived'])],
            'published_at' => ['exclude_unless:status,scheduled', 'required', 'date', 'after:now'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'cover_image' => ['nullable', ...$imageRules],
            'remove_cover' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => $imageRules,
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
            'poll_question' => ['nullable', 'required_with:poll_options', 'string', 'max:255'],
            'poll_options' => ['nullable', 'required_with:poll_question', 'array', 'min:2', 'max:5'],
            'poll_options.*' => ['string', 'max:180', 'distinct:ignore_case'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_ids.required_without' => 'En az bir kategori seç.',
            'category_ids.max' => 'En fazla 5 kategori seçebilirsin.',
            'new_category.regex' => 'Kategori adı en az bir harf veya rakam içermelidir.',
            'new_category.prohibited' => 'Yeni kategoriyi yalnızca editör ve yöneticiler oluşturabilir.',
            'published_at.required' => 'Planlanan yazı için yayın tarihi seç.',
            'published_at.after' => 'Yayın tarihi gelecekte bir zaman olmalıdır.',
            'images.max' => 'Tek seferde en fazla 10 görsel yükleyebilirsin.',
            'poll_question.required_with' => 'Anket seçenekleri için bir soru yaz.',
            'poll_options.required_with' => 'Anket için en az iki seçenek gir.',
            'poll_options.min' => 'Anket için en az iki seçenek gir.',
            'poll_options.*.distinct' => 'Anket seçenekleri birbirinden farklı olmalıdır.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'category_ids.*' => 'kategori',
            'new_category' => 'yeni kategori',
            'tags' => 'etiketler',
            'published_at' => 'yayın tarihi',
            'meta_title' => 'SEO başlığı',
            'meta_description' => 'SEO açıklaması',
            'cover_image' => 'kapak görseli',
            'images' => 'yazı görselleri',
            'images.*' => 'yazı görseli',
            'poll_question' => 'anket sorusu',
            'poll_options' => 'anket seçenekleri',
            'poll_options.*' => 'anket seçeneği',
        ];
    }

    /**
     * Virgülle ayrılan etiketleri tekrarsız bir listeye çevirir.
     *
     * @return array<string, string> Kısa ad => etiket adı
     */
    public function tagNames(): array
    {
        return collect(explode(',', (string) $this->input('tags')))
            ->map(fn (string $name): string => trim($name, " \t\n\r#"))
            ->filter(fn (string $name): bool => Str::slug($name) !== '')
            ->keyBy(fn (string $name): string => Str::slug($name))
            ->all();
    }

    private function validTags(string $attribute, mixed $value, Closure $fail): void
    {
        $names = $this->tagNames();

        if (count($names) > 10) {
            $fail('En fazla 10 etiket ekleyebilirsin.');
        }

        if (collect($names)->contains(fn (string $name): bool => mb_strlen($name) > 50)) {
            $fail('Her etiket en fazla 50 karakter olabilir.');
        }
    }
}
