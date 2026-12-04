<?php

namespace Tests\Feature;

use App\Models\Categoria;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductosControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::create('categorias', function ($table) {
            $table->id();
            $table->integer('categoriaPadre_id')->default(0);
            $table->string('categoria');
            $table->string('slug')->unique();
            $table->string('imagen')->nullable();
            $table->integer('orden')->default(0);
            $table->tinyInteger('estado')->default(1);
            $table->timestamps();
        });
    }

    public function test_inactive_categories_are_not_listed_as_subcategories(): void
    {
        $root = Categoria::create([
            'categoria' => 'Raiz',
            'slug' => 'raiz',
            'estado' => 1,
        ]);

        Categoria::create([
            'categoriaPadre_id' => $root->id,
            'categoria' => 'Visible',
            'slug' => 'visible',
            'estado' => 1,
        ]);

        Categoria::create([
            'categoriaPadre_id' => $root->id,
            'categoria' => 'Oculta',
            'slug' => 'oculta',
            'estado' => 0,
        ]);

        $this->get('/productos/raiz')
            ->assertOk()
            ->assertSee('Visible')
            ->assertDontSee('Oculta');
    }

    public function test_inactive_categories_cannot_be_opened_directly(): void
    {
        Categoria::create([
            'categoria' => 'Oculta',
            'slug' => 'oculta',
            'estado' => 0,
        ]);

        $this->get('/productos/oculta')->assertNotFound();
    }
}
