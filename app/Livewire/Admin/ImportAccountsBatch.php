<?php

namespace App\Livewire\Admin;

use App\Models\AccountData;
use App\Models\Product;
use App\Services\AccountImportService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class ImportAccountsBatch extends Component
{
    use WithFileUploads;

    public $product_id;
    public $batchCode;
    public $file;
    public $progress = 0;
    public $message = '';
    public $isProcessing = false;
    public $importResults = null;
    public $accounts = [];

    protected $rules = [
        'product_id' => 'required|exists:products,id',
        'batchCode' => 'required|string|max:100',
        'file' => 'required|file|mimes:txt|max:10240' // Max 10MB
    ];

    public function mount(Product $product = null)
    {
        if ($product) {
            $this->product_id = $product->id;
        }
    }

    public function import()
    {
        $this->validate();

        try {
            $this->isProcessing = true;
            $this->message = 'Parsing file...';

            $product = Product::findOrFail($this->product_id);
            $accountImportService = app(AccountImportService::class);

            // Parse file
            $filePath = $this->file->store('temp');
            $fullPath = storage_path('app/' . $filePath);

            $this->message = 'Processing accounts...';
            $parsedAccounts = $accountImportService->parseTxtFile($fullPath);

            if (empty($parsedAccounts)) {
                $this->message = 'File tidak mengandung data yang valid';
                $this->isProcessing = false;
                return;
            }

            // Import accounts
            $this->message = 'Importing accounts...';
            $this->importResults = $accountImportService->importAccountsBatch(
                $product,
                $parsedAccounts,
                $this->batchCode,
                $this->file->getClientOriginalName()
            );

            $this->message = sprintf(
                'Import selesai! Imported: %d, Skipped: %d, Errors: %d',
                $this->importResults['imported'] ?? 0,
                $this->importResults['skipped'] ?? 0,
                count($this->importResults['errors'] ?? [])
            );

            // Clean up temp file
            @unlink($fullPath);

            // Reset form
            $this->resetExcept('importResults', 'message');

        } catch (\Exception $e) {
            $this->message = 'Error: ' . $e->getMessage();
        } finally {
            $this->isProcessing = false;
        }
    }

    public function resetForm()
    {
        $this->reset();
        $this->importResults = null;
    }

    public function generateBatchCode()
    {
        $this->batchCode = 'batch_' . Str::slug(Product::find($this->product_id)?->title ?? 'account') . '_' . now()->format('Ymd');
    }

    public function render()
    {
        return view('livewire.admin.import-accounts-batch', [
            'products' => Product::where('status', 'active')->get(),
        ]);
    }
}
