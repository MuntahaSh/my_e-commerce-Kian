<?php

namespace App\Livewire;

use App\Helpers\CartMangement;
use App\Mail\OrderPlaced;
use App\Models\Address;
use App\Models\User;

use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session;
use Livewire\Attributes\Title;
use Livewire\Component;
use Stripe\Stripe;

#[Title('Checkout Page-checkout')]
class CheckoutPage extends Component
{
    public $first_name;
    public $last_name;
    public $phone;
    public $street_address;
    public $city;
    public $state;
    public $zip_code;
    public $payment_method;

    // if cart is empty there is no checkout button in the cart image so you can not go to /checkout page
    //so lets do it  ==> i need when user want to visit checkout page by write this  ( /checkout )  you direct go to (/product)
    public function mount()
    {
        $cart_items = CartMangement::validateCartItems();
        if (count($cart_items) == 0) {
            return redirect('/products');
        }
    }

public function placeOrder()
{
    $this->validate([
        'first_name' => 'required|max:255',
        'last_name' => 'required|max:255',
        'phone' => 'required|max:10',
        'street_address' => 'required|max:255',
        'city' => 'required|max:255',
        'state' => 'required|max:255',
        'zip_code' => 'required|max:255',
        'payment_method' => 'required|in:bank,palpay,jawwalpay'
    ]);

    $cart_items = CartMangement::validateCartItems();
    if (count($cart_items) == 0) {
        session()->flash('error', 'Your cart is empty or contains invalid items.');
        return;
    }

    // Create Order
    $order = new Order();

    $order->user_id = auth()->user()->id;
    $order->grand_total = CartMangement::calculateGrandTotal($cart_items);
    $order->payment_method = $this->payment_method;
    $order->payment_status = 'pending';
    $order->status = 'new';
    $order->currency = 'ils';
    $order->shipping_amount = 0;
    $order->shipping_method = 'none';
    $order->notes = 'Order placed by ' . auth()->user()->name;

    $order->save();

    // Create Address
    $address = new Address();

    $address->order_id = $order->id;
    $address->first_name = $this->first_name;
    $address->last_name = $this->last_name;
    $address->phone = $this->phone;
    $address->street_address = $this->street_address;
    $address->city = $this->city;
    $address->state = $this->state;
    $address->zip_code = $this->zip_code;

    $address->save();

    // Create Order Items
    $orderItems = [];

    foreach ($cart_items as $item) {

        $orderItems[] = [
            'product_id'   => $item['product_id'],
            'quantity'     => $item['quantity'],
            'unite_amount' => $item['unit_amount'],
            'total_amount' => $item['unit_amount'] * $item['quantity'],
        ];
    }

    $order->items()->createMany($orderItems);

    // Clear Cart
    CartMangement::clearCartItems();

    // Send Email
    // Mail::to(request()->user())->send(new OrderPlaced($order));

    // Redirect to upload receipt page
    return redirect()->route('upload-receipt', $order->id);
}

    public function render()
    {
        // Validate and get cart items
        $cart_items = CartMangement::validateCartItems();

        $grand_total = CartMangement::calculateGrandTotal($cart_items);
        //pass these data in the view checkout page
        return view('livewire.checkout-page', [
            'cart_items' => $cart_items,
            "grand_total" => $grand_total,
        ]);
    }
}



