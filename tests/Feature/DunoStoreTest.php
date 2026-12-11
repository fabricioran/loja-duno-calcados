<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Produto;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class DunoStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_product_listing_render_catalog_items(): void
    {
        $product = $this->createProduct();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($product->nome);

        $this->get(route('vitrine', ['tamanho' => 39]))
            ->assertOk()
            ->assertSee($product->nome);

        $this->get(route('vitrine', ['tamanho' => 40]))
            ->assertOk()
            ->assertDontSee($product->nome);
    }

    public function test_admin_routes_require_an_authorized_user(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $customer = User::factory()->create();
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.produtos.index'))->assertOk();
        $this->get(route('admin.produtos.create'))->assertOk();
        $this->get(route('admin.categorias.index'))->assertOk();
        $this->get(route('admin.pedidos.index'))->assertOk();
    }

    public function test_checkout_records_demo_order_and_decrements_stock(): void
    {
        $product = $this->createProduct(stock: 5);

        $this->post(route('carrinho.add'), [
            'produto_id' => $product->id,
            'tamanho' => 39,
            'quantidade' => 2,
        ])->assertRedirect(route('carrinho.index'));

        $this->post(route('checkout.store'), [
            'cliente_nome' => 'Pessoa Compradora',
            'cliente_email' => 'cliente@example.com',
        ])->assertRedirect();

        $this->assertDatabaseHas('pedidos', [
            'cliente_email' => 'cliente@example.com',
            'status' => 'simulado',
            'total' => '199.98',
        ]);
        $this->assertDatabaseHas('itens_pedido', [
            'produto_id' => $product->id,
            'tamanho' => 39,
            'quantidade' => 2,
        ]);
        $this->assertSame(3, $product->fresh()->estoque);
        $this->assertSame(2, $product->fresh()->vendas);
        $this->assertSame(1, Pedido::query()->count());
        $this->assertSame([], session('cart', []));
    }

    public function test_admin_product_form_stores_reprocessed_image_and_thumbnail(): void
    {
        Storage::fake('public');
        $category = Categoria::query()->create([
            'nome' => 'Casual',
            'slug' => 'casual',
            'ativa' => true,
        ]);
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->post(route('admin.produtos.store'), [
            'nome' => 'Tênis casual DUNO',
            'descricao' => 'Conforto para o dia a dia.',
            'categoria_id' => $category->id,
            'preco' => '149.90',
            'preco_promocional' => '',
            'tamanhos' => ['38', '39'],
            'estoque' => 7,
            'ativo' => 1,
            'imagens' => [UploadedFile::fake()->image('calcado.png', 800, 600)],
        ])->assertRedirect();

        $product = Produto::query()->where('slug', 'tenis-casual-duno')->firstOrFail();
        $this->assertDatabaseHas('imagens_produto', ['produto_id' => $product->id]);
        $this->assertCount(1, $product->imagens);
        Storage::disk('public')->assertExists($product->imagens->first()->caminho);
        Storage::disk('public')->assertExists($product->imagens->first()->miniatura_caminho);
        $this->get(route('vitrine', ['tamanho' => 38]))
            ->assertOk()
            ->assertSee($product->nome);
    }

    public function test_admin_can_update_a_product(): void
    {
        $product = $this->createProduct();
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->put(route('admin.produtos.update', $product), [
            'nome' => $product->nome,
            'descricao' => 'Descrição atualizada para o produto.',
            'categoria_id' => $product->categoria_id,
            'preco' => '119.90',
            'preco_promocional' => '',
            'tamanhos' => [39, 40],
            'estoque' => 9,
            'ativo' => 1,
        ])->assertRedirect(route('admin.produtos.edit', $product));

        $this->assertDatabaseHas('produtos', [
            'id' => $product->id,
            'slug' => $product->slug,
            'preco' => '119.90',
            'estoque' => 9,
        ]);
    }

    public function test_public_registration_creates_a_customer_not_an_admin(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Nova Cliente',
            'email' => 'NOVA@example.com',
            'password' => 'SenhaForte123',
            'password_confirmation' => 'SenhaForte123',
            'is_admin' => 1,
        ])->assertRedirect(route('home'));

        $user = User::query()->where('email', 'nova@example.com')->firstOrFail();
        $this->assertFalse($user->isAdmin());
        $this->assertNotSame('SenhaForte123', $user->password);
    }

    public function test_database_seeder_creates_initial_categories_and_products(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(3, Categoria::query()->count());
        $this->assertSame(4, Produto::query()->count());
    }

    public function test_customer_can_only_see_their_own_orders(): void
    {
        $customer = User::factory()->create();
        $ownOrder = Pedido::query()->create([
            'codigo' => (string) Str::uuid(),
            'user_id' => $customer->id,
            'cliente_nome' => $customer->name,
            'cliente_email' => $customer->email,
            'status' => Pedido::STATUS_SIMULADO,
            'total' => '120.00',
        ]);
        Pedido::query()->create([
            'codigo' => '9be5cc94-8b60-4c75-9645-30f90123ab47',
            'cliente_nome' => 'Outro cliente',
            'cliente_email' => 'outro@example.com',
            'status' => Pedido::STATUS_SIMULADO,
            'total' => '999.00',
        ]);
        $product = $this->createProduct();
        $ownOrder->itens()->create([
            'produto_id' => $product->id,
            'produto_nome' => $product->nome,
            'tamanho' => 39,
            'quantidade' => 1,
            'preco_unitario' => '120.00',
        ]);

        $this->actingAs($customer)
            ->get(route('conta.pedidos'))
            ->assertOk()
            ->assertSee(Str::limit($ownOrder->codigo, 8, ''))
            ->assertSee($product->nome)
            ->assertDontSee('9be5cc94');
    }

    public function test_admin_can_advance_order_status_but_cannot_reverse_it(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $order = Pedido::query()->create([
            'codigo' => (string) Str::uuid(),
            'cliente_nome' => 'Pessoa Compradora',
            'cliente_email' => 'cliente@example.com',
            'status' => Pedido::STATUS_SIMULADO,
            'total' => '120.00',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.pedidos.status', $order), ['status' => Pedido::STATUS_ENVIADO])
            ->assertRedirect(route('admin.pedidos.index'));

        $this->assertSame(Pedido::STATUS_ENVIADO, $order->fresh()->status);

        $this->patch(route('admin.pedidos.status', $order), ['status' => Pedido::STATUS_SIMULADO])
            ->assertSessionHasErrors('status');

        $this->patch(route('admin.pedidos.status', $order), ['status' => Pedido::STATUS_ENTREGUE])
            ->assertRedirect(route('admin.pedidos.index'));

        $this->assertSame(Pedido::STATUS_ENTREGUE, $order->fresh()->status);
    }

    public function test_admin_can_filter_orders_without_selecting_a_status(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)
            ->get(route('admin.pedidos.index', ['busca' => '', 'status' => '']))
            ->assertOk();
    }

    public function test_customer_cannot_add_more_than_ten_units_of_the_same_size(): void
    {
        $product = $this->createProduct(stock: 20);

        $this->post(route('carrinho.add'), [
            'produto_id' => $product->id,
            'tamanho' => 39,
            'quantidade' => 6,
        ])->assertRedirect(route('carrinho.index'));

        $this->from(route('carrinho.index'))
            ->post(route('carrinho.add'), [
                'produto_id' => $product->id,
                'tamanho' => 39,
                'quantidade' => 5,
            ])
            ->assertRedirect(route('carrinho.index'))
            ->assertSessionHasErrors('quantidade');

        $this->assertSame(6, session('cart')[$product->id.':39']['quantidade']);
    }

    public function test_blank_catalog_filters_do_not_fail_validation(): void
    {
        $this->get(route('vitrine', [
            'busca' => '',
            'categoria' => '',
            'preco_min' => '',
            'preco_max' => '',
            'tamanho' => '',
            'ordem' => '',
        ]))->assertOk();
    }

    public function test_product_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $category = Categoria::query()->create([
            'nome' => 'Casual',
            'slug' => 'casual',
            'ativa' => true,
        ]);
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->post(route('admin.produtos.store'), [
            'nome' => 'Produto com arquivo inválido',
            'descricao' => 'Descrição para testar validação de upload.',
            'categoria_id' => $category->id,
            'preco' => '149.90',
            'tamanhos' => ['39'],
            'estoque' => 3,
            'imagens' => [UploadedFile::fake()->create('script.php', 2, 'text/plain')],
        ])->assertSessionHasErrors('imagens.0');

        $this->assertDatabaseMissing('produtos', ['nome' => 'Produto com arquivo inválido']);
        $this->assertSame([], Storage::disk('public')->allFiles('produtos'));
    }

    public function test_product_update_cannot_exceed_eight_total_images(): void
    {
        Storage::fake('public');
        $category = Categoria::query()->create([
            'nome' => 'Esportivo',
            'slug' => 'esportivo',
            'ativa' => true,
        ]);
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $images = array_map(
            fn (int $index) => UploadedFile::fake()->image("calcado-{$index}.png", 64, 64),
            range(1, 8),
        );

        $this->actingAs($admin)->post(route('admin.produtos.store'), [
            'nome' => 'DUNO com oito fotos',
            'descricao' => 'Produto que já possui oito fotos.',
            'categoria_id' => $category->id,
            'preco' => '149.90',
            'tamanhos' => ['39'],
            'estoque' => 3,
            'imagens' => $images,
        ])->assertRedirect();

        $product = Produto::query()->where('slug', 'duno-com-oito-fotos')->firstOrFail();
        $this->put(route('admin.produtos.update', $product), [
            'nome' => $product->nome,
            'descricao' => $product->descricao,
            'categoria_id' => $category->id,
            'preco' => $product->preco,
            'tamanhos' => ['39'],
            'estoque' => $product->estoque,
            'imagens' => [UploadedFile::fake()->image('nona-foto.png', 64, 64)],
        ])->assertSessionHasErrors('imagens');

        $this->assertCount(8, $product->fresh()->imagens);
        $this->assertSame(16, count(Storage::disk('public')->allFiles('produtos')));
    }

    public function test_customer_cannot_add_a_size_not_offered_by_the_product(): void
    {
        $product = $this->createProduct();

        $this->from(route('produto.show', $product->slug))
            ->post(route('carrinho.add'), [
                'produto_id' => $product->id,
                'tamanho' => 40,
                'quantidade' => 1,
            ])
            ->assertRedirect(route('produto.show', $product->slug))
            ->assertSessionHasErrors('tamanho');
    }

    private function createProduct(int $stock = 5): Produto
    {
        $category = Categoria::query()->create([
            'nome' => 'Esportivo',
            'slug' => 'esportivo',
            'ativa' => true,
        ]);

        return Produto::query()->create([
            'categoria_id' => $category->id,
            'nome' => 'Tênis DUNO Corrida',
            'slug' => 'tenis-duno-corrida',
            'descricao' => 'Tênis leve para o dia a dia.',
            'preco' => 99.99,
            'tamanhos' => [39],
            'estoque' => $stock,
            'ativo' => true,
        ]);
    }
}
