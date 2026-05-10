<?php

namespace App\Livewire\Admin;

use App\Models\AccountData;
use App\Models\Product;
use App\Services\AccountImportService;
use Livewire\Component;
use Livewire\WithPagination;

class ManageAccountDelivery extends Component
{
    use WithPagination;

    public $product_id;
    public $delivery_status = '';
    public $sortBy = 'created_at';
    public $sortDir = 'desc';
    public $search = '';

    protected $queryString = ['product_id', 'delivery_status', 'search', 'page'];

    public function mount(Product $product = null)
    {
        if ($product) {
            $this->product_id = $product->id;
        }
    }

    public function markAsFailed($accountId)
    {
        $account = AccountData::findOrFail($accountId);
        
        if ($account->delivery_status !== 'pending') {
            session()->flash('error', 'Hanya akun dengan status pending yang dapat ditandai failed');
            return;
        }

        $account->update(['delivery_status' => 'failed']);
        session()->flash('message', 'Akun berhasil ditandai sebagai failed');
    }

    public function retryDelivery($accountId)
    {
        $account = AccountData::findOrFail($accountId);
        
        if ($account->delivery_status !== 'failed') {
            session()->flash('error', 'Hanya akun dengan status failed yang dapat di-retry');
            return;
        }

        $account->update(['delivery_status' => 'pending']);
        session()->flash('message', 'Akun berhasil di-reset ke pending');
    }

    public function getStats()
    {
        $product = $this->product_id ? Product::find($this->product_id) : null;
        
        if (!$product) {
            return [];
        }

        return [
            'total' => AccountData::where('product_id', $product->id)->count(),
            'pending' => AccountData::where('product_id', $product->id)->where('delivery_status', 'pending')->count(),
            'sent' => AccountData::where('product_id', $product->id)->where('delivery_status', 'sent')->count(),
            'failed' => AccountData::where('product_id', $product->id)->where('delivery_status', 'failed')->count(),
        ];
    }

    public function render()
    {
        $query = AccountData::query();

        if ($this->product_id) {
            $query->where('product_id', $this->product_id);
        }

        if ($this->delivery_status) {
            $query->where('delivery_status', $this->delivery_status);
        }

        if ($this->search) {
            $query->where('source_batch_code', 'like', "%{$this->search}%")
                ->orWhere('delivery_file_name', 'like', "%{$this->search}%")
                ->orWhere('additional_info', 'like', "%{$this->search}%");
        }

        $accounts = $query->orderBy($this->sortBy, $this->sortDir)->paginate(15);

        return view('livewire.admin.manage-account-delivery', [
            'accounts' => $accounts,
            'products' => Product::all(),
            'stats' => $this->getStats(),
        ]);
    }
}
