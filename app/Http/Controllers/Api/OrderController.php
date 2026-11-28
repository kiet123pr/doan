<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\OrderMail;
use App\Models\history;
use App\Models\product;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function order(Request $request)
    {
        $cart = $request->cart;
        if (empty($cart)) {
            return response()->json([
                'error' => ['cart' => 'giỏ hàng đang rỗng']
            ], 422);
        }
        $user = Auth::user();               // khách đang đăng nhập (lấy từ token)
        $items = [];
        $total = 0;
        foreach ($cart as $id => $qty) {
            $p = product::find($id);
            if ($p) {
                $line = $p->price * $qty;
                $total += $line;
                $items[] = [
                    'id' => $p->id,
                    'name' => $p->name,
                    'price' => $p->price,
                    'qty' => $qty,
                    'total' => $line,
                ];
            }
        }
        if (empty($items)) {
            return response()->json([
                'error' => ['cart' => 'khong co san pham hop le']
            ], 422);
        }

        history::create([
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'id_user' => $user->id,
            'price' => $total,
        ]);

        try {
            Mail::to($user->email)->send(new OrderMail($items, $total, $user));
            return response()->json(['success' => 'success', 'message' => 'dat hang thanh cong']);
        } catch (Exception $e) {
            return response()->json(['success' => 'success', 'message' => 'Dat hang thanh cong nhung gui mail loi', 'mail_error' => $e->getMessage()]);
        }
    }
}
