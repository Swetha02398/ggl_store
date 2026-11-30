<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCouponRequest;
use App\Http\Requests\Admin\UpdateCouponRequest;
use App\Models\Shared\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(Request $request): View
    {
        $query = Coupon::query();

        if ($request->filled('search')) {
            $query->where('code', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $coupons = $query->latest()->paginate(10)->withQueryString();

        return view('admin.coupons.index', compact('coupons'));
    }

    public function store(StoreCouponRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = $request->boolean('is_active', true);

        if (array_key_exists('min_order_amount', $data)) {
            $data['min_order_value'] = !empty($data['min_order_amount']) ? $data['min_order_amount'] : 0;
            unset($data['min_order_amount']);
        }
        if (array_key_exists('max_discount_amount', $data)) {
            $data['max_discount'] = !empty($data['max_discount_amount']) ? $data['max_discount_amount'] : null;
            unset($data['max_discount_amount']);
        }

        Coupon::create($data);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon code ' . $data['code'] . ' created successfully.');
    }

    public function update(UpdateCouponRequest $request, $coupon): RedirectResponse
    {
        $couponModel = $coupon instanceof Coupon ? $coupon : Coupon::findOrFail($coupon);

        $data = $request->validated();
        $data['code'] = strtoupper(trim($data['code']));
        $data['is_active'] = $request->boolean('is_active', false);

        if (array_key_exists('min_order_amount', $data)) {
            $data['min_order_value'] = !empty($data['min_order_amount']) ? $data['min_order_amount'] : 0;
            unset($data['min_order_amount']);
        }
        if (array_key_exists('max_discount_amount', $data)) {
            $data['max_discount'] = !empty($data['max_discount_amount']) ? $data['max_discount_amount'] : null;
            unset($data['max_discount_amount']);
        }

        $couponModel->update($data);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon ' . $couponModel->code . ' updated successfully.');
    }

    public function destroy($coupon): RedirectResponse
    {
        $couponModel = $coupon instanceof Coupon ? $coupon : Coupon::findOrFail($coupon);
        $code = $couponModel->code;
        $couponModel->delete();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon ' . $code . ' deleted successfully.');
    }

    public function toggleStatus(int $id, Request $request)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->is_active = !$coupon->is_active;
        $coupon->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $coupon->is_active,
                'status' => $coupon->is_active ? 'active' : 'inactive',
                'label' => $coupon->is_active ? 'Active' : 'Inactive',
                'message' => "Coupon {$coupon->code} status set to " . ($coupon->is_active ? 'Active' : 'Inactive') . "."
            ]);
        }

        return back()->with('success', "Coupon {$coupon->code} is now " . ($coupon->is_active ? 'Active' : 'Inactive') . ".");
    }
}
