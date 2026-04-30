<?php

use Livewire\Component;
use App\Models\Producto;

new class extends Component
{
    public $productos;
    public $nombre;
    public $descripcion;
    public $precio;

    public function mount(){
        $this -> productos = Producto::all();
    }

        public function store()
        {
            try {


            $producto = Producto::create([
                'nombre' => $this->nombre,
                'descripcion' => $this->descripcion,
                'precio' => $this->precio,
            ]);
            $this->productos->push($producto);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Error al crear el producto', 'message' => $e->getMessage()], 500);
            }
        }
};

?>
<div class="border-2 border-white ">
    <h1 class="text-2xl w-full text-center text-white">Mis productos</h1>
<div class="flex gap-2 justify-center" >
    @forelse ( $productos as $producto )
        <h1 class="text-white">{{ $producto->nombre }}</h1>
        <br>
    @empty
        <h1>No hay productos</h1>
    @endforelse
</div>


    <input class="bg-white rounded text-accent-foreground" type="text" name="nombre" placeholder="Nombre del producto" wire:model="nombre"></input>
    <input class="bg-white px-5 rounded text-accent-foreground" type="text" name="descripcion" placeholder="Descripcion del producto" wire:model="descripcion">
    <input class="bg-white rounded text-accent-foreground" type="number" name="precio" placeholder="Precio del producto" wire:model="precio">
    <button class="bg-blue-500 px-5 p-5" wire:click="store" type="submit">Crear producto</button>



</div>