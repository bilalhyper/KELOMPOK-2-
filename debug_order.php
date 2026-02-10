<?php
use App\Models\Order;

$order = Order::latest()->first();
if ($order) {
    echo "ID: " . $order->id . "\n";
    echo "Status: " . $order->status . "\n";
    echo "Snap Token: " . ($order->snap_token ?? 'NULL') . "\n";
} else {
    echo "No orders found.\n";
}
