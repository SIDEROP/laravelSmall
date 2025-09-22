<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function get(Request $request)
    {
        try {
            $userId = $request->user_id;
            $orders = Order::where('user_id', $userId)->get();

            return response()->json([
                'status' => 200,
                'data' => $orders,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to fetch orders',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getAll(Request $request)
    {
        try {
            $orders = Order::where('user_id', $request->user_id)->get();

            return response()->json([
                'status' => 200,
                'data' => $orders,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to fetch orders',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function create(Request $request)
    {
        try {
            $userId = $request->user_id;

            $order = new Order();
            $order->user_id = $userId;
            $order->fill($request->all());
            $order->save();

            return response()->json([
                'status' => 201,
                'message' => 'Order created successfully',
                'data' => $order,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to create order',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $userId = $request->user_id;
            $order = Order::where('id', $id)->where('user_id', $userId)->first();

            if (!$order) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Order not found',
                ], 404);
            }

            $order->fill($request->all());
            $order->save();

            return response()->json([
                'status' => 200,
                'message' => 'Order updated successfully',
                'data' => $order,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to update order',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function delete(Request $request, $id)
    {
        try {
            $userId = $request->user_id;
            $order = Order::where('id', $id)->where('user_id', $userId)->first();

            if (!$order) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Order not found',
                ], 404);
            }

            $order->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Order deleted successfully',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to delete order',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
