<?php 
    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsToMany;

    class PedidoAbastecimento extends Model{
        use BelongsToMany;

        protected $table = 'pedido_abastecimento';
        protected $primarykey = 'id_pedido_abastecimento';

        protected $fillable = [
            'idFornecedor',
            'idEpi',
            'quantidade',
            'data_limite',
            'local_entrega',
            'status',
        ];

        public function fornecedor(): BelongsTo{
            return $this->BelongsTo(Fornecedor::class, 'idFornecedor', 'id_fornecedor');
        }

        public function epi(): BelongsTo{
            return $this->BelongsTo(Epi::class, 'idEpi', 'id_epi');
        }
    }






?>