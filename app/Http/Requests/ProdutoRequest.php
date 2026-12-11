<?php

namespace App\Http\Requests;

use App\Models\Produto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:160'],
            'descricao' => ['required', 'string', 'max:10000'],
            'preco' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'preco_promocional' => ['nullable', 'numeric', 'min:0', 'lt:preco'],
            'categoria_id' => ['required', 'integer', Rule::exists('categorias', 'id')->where('ativa', true)],
            'tamanhos' => ['required', 'array', 'min:1', 'max:20'],
            'tamanhos.*' => ['required', 'integer', 'between:16,50', 'distinct'],
            'estoque' => ['required', 'integer', 'between:0,100000'],
            'destaque' => ['sometimes', 'boolean'],
            'ativo' => ['sometimes', 'boolean'],
            'imagens' => ['sometimes', 'array', 'max:8'],
            'imagens.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:max_width=4096,max_height=4096',
            ],
            'remover_imagens' => ['sometimes', 'array'],
            'remover_imagens.*' => ['integer', Rule::exists('imagens_produto', 'id')],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $produto = $this->route('produto');
                if (! $produto instanceof Produto) {
                    return;
                }

                $imagensAtuais = $produto->imagens()->count();
                $imagensRemovidas = $produto->imagens()
                    ->whereIn('id', $this->input('remover_imagens', []))
                    ->count();
                $novasImagens = count($this->file('imagens', []));

                if ($imagensAtuais - $imagensRemovidas + $novasImagens > 8) {
                    $validator->errors()->add('imagens', 'Um produto pode ter no máximo oito imagens.');
                }
            },
        ];
    }
}
