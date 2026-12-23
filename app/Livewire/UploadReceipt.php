<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Order;

class UploadReceipt extends Component
{
    use WithFileUploads;

    public $orderId;
    public $receipt;
    public $order;

    protected $rules = [
        'receipt' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
    ];

    public function mount($orderId)
    {
        $this->orderId = $orderId;

        $this->order = Order::with('orderItems.product')
            ->findOrFail($orderId);
    }

    public function uploadReceipt()
    {
        $this->validate();

        $path = $this->receipt->store('payment_receipts','public');

        $this->order->payment_receipt = $path;
        $this->order->payment_status = 'uploaded';
        $this->order->save();

        session()->flash('success','تم رفع إيصال الدفع بنجاح');

        return redirect()->route('success');
    }

    public function render()
    {
        return view('livewire.upload-receipt');
    }
}
